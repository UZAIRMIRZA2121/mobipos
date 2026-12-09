<?php

/**
 * MobiPOS license key generator — FOR THE VENDOR ONLY. Never ship this folder.
 *
 *   php tools/license/keygen.php init
 *       One time. Makes your signing key pair, keeps the PRIVATE key in
 *       %USERPROFILE%\.mobipos-license\private.key and writes the PUBLIC key
 *       into app/Support/License.php. Back up private.key: without it you
 *       cannot issue keys for copies already built with its public key.
 *
 *   php tools/license/keygen.php issue <MACHINE-ID> "<Customer name>" [YYYY-MM-DD]
 *       Prints a license key for that computer. Leave the date out for a
 *       lifetime license.
 *
 * Set MOBIPOS_LICENSE_PRIVATE_KEY to use a different private key file.
 */

if (PHP_SAPI !== 'cli') {
    exit(1);
}

function privateKeyPath(): string
{
    $custom = getenv('MOBIPOS_LICENSE_PRIVATE_KEY');
    if ($custom) {
        return $custom;
    }

    $home = getenv('USERPROFILE') ?: getenv('HOME');

    return rtrim($home, '\\/') . DIRECTORY_SEPARATOR . '.mobipos-license' . DIRECTORY_SEPARATOR . 'private.key';
}

function b64url(string $bytes): string
{
    return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
}

function fail(string $message): never
{
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
}

$command = $argv[1] ?? '';

if ($command === 'init') {
    $path = privateKeyPath();
    $force = in_array('--force', $argv, true);

    if (file_exists($path) && ! $force) {
        $secret = base64_decode(trim(file_get_contents($path)), true);
        if ($secret === false || strlen($secret) !== SODIUM_CRYPTO_SIGN_SECRETKEYBYTES) {
            fail("Existing private key at $path is damaged.");
        }
        $public = sodium_crypto_sign_publickey_from_secretkey($secret);
        echo "Using the existing private key at $path\n";
    } else {
        $pair = sodium_crypto_sign_keypair();
        $secret = sodium_crypto_sign_secretkey($pair);
        $public = sodium_crypto_sign_publickey($pair);

        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0700, true);
        }
        file_put_contents($path, base64_encode($secret));
        echo "New private key saved to $path\n";
        echo "BACK THIS FILE UP and never share it.\n";
    }

    $publicB64 = base64_encode($public);
    $licenseClass = dirname(__DIR__, 2) . '/app/Support/License.php';
    $code = file_get_contents($licenseClass);
    $updated = preg_replace("/(const PUBLIC_KEY = ')[^']*(';)/", '${1}' . $publicB64 . '${2}', $code, 1, $count);

    if ($count !== 1) {
        fail("Could not find PUBLIC_KEY in $licenseClass. Put this public key there yourself: $publicB64");
    }

    file_put_contents($licenseClass, $updated);
    echo "Public key written to app/Support/License.php: $publicB64\n";
    exit(0);
}

if ($command === 'issue') {
    $machineId = strtoupper(trim($argv[2] ?? ''));
    $name = trim($argv[3] ?? '');
    $expires = trim($argv[4] ?? '');

    if (! preg_match('/^[0-9A-F]{4}(-[0-9A-F]{4}){4}$/', $machineId)) {
        fail('Machine ID should look like A1B2-C3D4-E5F6-0718-293A (copy it from the customer\'s Activate screen).');
    }
    if ($name === '') {
        fail('Give the customer / shop name, e.g. "Ali Mobiles".');
    }
    if ($expires !== '' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $expires)) {
        fail('Expiry date must be YYYY-MM-DD, or leave it out for lifetime.');
    }

    $path = privateKeyPath();
    if (! file_exists($path)) {
        fail("No private key at $path. Run: php tools/license/keygen.php init");
    }
    $secret = base64_decode(trim(file_get_contents($path)), true);
    if ($secret === false || strlen($secret) !== SODIUM_CRYPTO_SIGN_SECRETKEYBYTES) {
        fail("Private key at $path is damaged.");
    }

    $payload = [
        'p' => 'mobipos',
        'mid' => $machineId,
        'name' => $name,
        'exp' => $expires !== '' ? $expires : null,
        'iat' => date('Y-m-d'),
    ];

    $body = b64url(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    $signature = b64url(sodium_crypto_sign_detached($body, $secret));

    echo "\nLicense for {$name} ({$machineId}), " . ($payload['exp'] ? "valid until {$payload['exp']}" : 'lifetime') . ":\n\n";
    echo $body . '.' . $signature . "\n\n";
    exit(0);
}

echo "Usage:\n";
echo "  php tools/license/keygen.php init\n";
echo "  php tools/license/keygen.php issue <MACHINE-ID> \"<Customer name>\" [YYYY-MM-DD]\n";
exit(1);
