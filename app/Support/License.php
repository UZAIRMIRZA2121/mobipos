<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Machine-locked offline license.
 *
 * A license key is   base64url(json payload) . "." . base64url(Ed25519 signature)
 * signed with the vendor's private key (kept only on the vendor's PC, see
 * tools/license/keygen.php). The app holds only the public key, so it can check a
 * key but can never make one. The payload names the Machine ID it was issued
 * for, so a copied install on another PC asks for activation again.
 */
class License
{
    /** Ed25519 public key (base64). Replaced by `php tools/license/keygen.php init`. */
    public const PUBLIC_KEY = 'cgVQ2tCHF0/g6mg85PmRza3qJrr3ebwMALfX+x/CpUs=';

    private const CACHE_KEY = 'mobipos.license.state';
    private const CACHE_MINUTES = 10;

    public static function enforced(): bool
    {
        return (bool) config('license.enforce');
    }

    public static function path(): string
    {
        return storage_path('app/license.key');
    }

    /**
     * Short, readable ID of this PC, e.g. "A1B2-C3D4-E5F6-0718-293A".
     * Built from the Windows MachineGuid and the system drive's volume serial.
     */
    public static function machineId(): string
    {
        $parts = [];

        if (PHP_OS_FAMILY === 'Windows') {
            $reg = (string) @shell_exec('reg query HKLM\\SOFTWARE\\Microsoft\\Cryptography /v MachineGuid 2>NUL');
            if (preg_match('/MachineGuid\s+REG_SZ\s+(\S+)/i', $reg, $m)) {
                $parts[] = strtolower($m[1]);
            }

            $vol = (string) @shell_exec('vol %SystemDrive% 2>NUL');
            if (preg_match('/([0-9A-F]{4}-[0-9A-F]{4})\s*$/i', trim($vol), $m)) {
                $parts[] = strtoupper($m[1]);
            }
        } else {
            foreach (['/etc/machine-id', '/var/lib/dbus/machine-id'] as $file) {
                if (is_readable($file)) {
                    $parts[] = trim((string) file_get_contents($file));
                    break;
                }
            }
        }

        if (! $parts) {
            $parts[] = php_uname('n');
        }

        $hash = strtoupper(substr(hash('sha256', 'mobipos|' . implode('|', $parts)), 0, 20));

        return implode('-', str_split($hash, 4));
    }

    /**
     * ['valid' => bool, 'reason' => string|null, 'name' => string|null, 'expires' => string|null]
     */
    public static function state(bool $fresh = false): array
    {
        if (! $fresh) {
            $cached = Cache::store('file')->get(self::CACHE_KEY);
            if (is_array($cached)) {
                return $cached;
            }
        }

        $state = self::check(@file_get_contents(self::path()) ?: '', self::machineId());

        if ($state['valid']) {
            self::guardClock($state);
            Cache::store('file')->put(self::CACHE_KEY, $state, now()->addMinutes(self::CACHE_MINUTES));
        } else {
            Cache::store('file')->forget(self::CACHE_KEY);
        }

        return $state;
    }

    public static function valid(): bool
    {
        return self::state()['valid'];
    }

    /** Check a key and, if it is good for this PC, save it. */
    public static function activate(string $key): array
    {
        $key = preg_replace('/\s+/', '', $key);
        $state = self::check($key, self::machineId());

        if ($state['valid']) {
            @mkdir(dirname(self::path()), 0755, true);
            file_put_contents(self::path(), $key);
            @unlink(self::seenPath());
            Cache::store('file')->forget(self::CACHE_KEY);
            $state = self::state(true);
        }

        return $state;
    }

    /** Pure check of a key string against a Machine ID. */
    public static function check(string $key, string $machineId): array
    {
        $fail = fn (string $reason) => ['valid' => false, 'reason' => $reason, 'name' => null, 'expires' => null];

        $key = trim($key);
        if ($key === '') {
            return $fail('This copy of MobiPOS is not activated yet.');
        }

        $pieces = explode('.', $key);
        if (count($pieces) !== 2) {
            return $fail('The license key is not valid.');
        }

        [$body, $sig] = $pieces;
        $payloadJson = self::b64decode($body);
        $signature = self::b64decode($sig);
        $publicKey = base64_decode(self::PUBLIC_KEY, true);

        if ($payloadJson === false || $signature === false || $publicKey === false
            || strlen($publicKey) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES
            || strlen($signature) !== SODIUM_CRYPTO_SIGN_BYTES) {
            return $fail('The license key is not valid.');
        }

        if (! sodium_crypto_sign_verify_detached($signature, $body, $publicKey)) {
            return $fail('The license key is not valid.');
        }

        $payload = json_decode($payloadJson, true);
        if (! is_array($payload) || ($payload['p'] ?? null) !== 'mobipos') {
            return $fail('The license key is not valid.');
        }

        if (! hash_equals((string) ($payload['mid'] ?? ''), $machineId)) {
            return $fail('This license key belongs to a different computer.');
        }

        $expires = $payload['exp'] ?? null;
        if ($expires && now()->startOfDay()->gt(\Carbon\Carbon::parse($expires)->endOfDay())) {
            return ['valid' => false, 'reason' => 'Your license expired on ' . $expires . '.', 'name' => $payload['name'] ?? null, 'expires' => $expires];
        }

        return ['valid' => true, 'reason' => null, 'name' => $payload['name'] ?? null, 'expires' => $expires];
    }

    /**
     * Stops "turn the Windows date back" for time-limited keys: remember the
     * latest date seen and refuse if the clock jumps more than 2 days behind it.
     */
    private static function guardClock(array &$state): void
    {
        if (! $state['expires']) {
            return;
        }

        $seen = (int) @file_get_contents(self::seenPath());
        $now = time();

        if ($seen && $now < $seen - 2 * 86400) {
            $state = ['valid' => false, 'reason' => 'The computer date looks wrong. Please set the correct date and time.', 'name' => $state['name'], 'expires' => $state['expires']];

            return;
        }

        if ($now > $seen) {
            @file_put_contents(self::seenPath(), (string) $now);
        }
    }

    private static function seenPath(): string
    {
        return storage_path('app/license.seen');
    }

    private static function b64decode(string $value): string|false
    {
        return base64_decode(strtr($value, '-_', '+/') . str_repeat('=', (4 - strlen($value) % 4) % 4), true);
    }
}
