<?php

namespace App\Database;

use PDO;

/**
 * Adds the MySQL functions this app uses in raw SQL (LEAST, GREATEST, REGEXP,
 * DATE_FORMAT) to SQLite, so the same queries work on both databases.
 */
class SqliteFunctions
{
    public static function register(PDO $pdo): void
    {
        $pdo->sqliteCreateFunction('least', fn (...$args) => self::pick($args, -1), -1);
        $pdo->sqliteCreateFunction('greatest', fn (...$args) => self::pick($args, 1), -1);

        // "value REGEXP pattern" is evaluated by SQLite as regexp(pattern, value).
        $pdo->sqliteCreateFunction('regexp', function ($pattern, $value) {
            if ($pattern === null || $value === null) {
                return null;
            }

            return preg_match('~' . str_replace('~', '\~', $pattern) . '~iu', (string) $value) ? 1 : 0;
        }, 2);

        $pdo->sqliteCreateFunction('date_format', [self::class, 'dateFormat'], 2);
    }

    /** MySQL semantics: NULL if any argument is NULL, otherwise the smallest / largest. */
    private static function pick(array $args, int $direction)
    {
        $best = null;

        foreach ($args as $arg) {
            if ($arg === null) {
                return null;
            }

            $value = is_numeric($arg) ? $arg + 0 : $arg;

            if ($best === null || ($direction < 0 ? $value < $best : $value > $best)) {
                $best = $value;
            }
        }

        return $best;
    }

    public static function dateFormat($date, $format): ?string
    {
        if ($date === null || $format === null) {
            return null;
        }

        $timestamp = strtotime((string) $date);
        if ($timestamp === false) {
            return null;
        }

        $map = [
            'Y' => 'Y', 'y' => 'y', 'm' => 'm', 'c' => 'n', 'd' => 'd', 'e' => 'j',
            'H' => 'H', 'k' => 'G', 'h' => 'h', 'I' => 'h', 'l' => 'g', 'i' => 'i',
            's' => 's', 'S' => 's', 'p' => 'A', 'M' => 'F', 'b' => 'M', 'W' => 'l',
            'a' => 'D', 'j' => 'z', 'T' => 'H:i:s',
        ];

        return preg_replace_callback('/%(.)/', function ($m) use ($map, $timestamp) {
            if ($m[1] === '%') {
                return '%';
            }

            return isset($map[$m[1]]) ? date($map[$m[1]], $timestamp) : $m[1];
        }, (string) $format);
    }
}
