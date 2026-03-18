<?php
/**
 * DB stub for future CMS/content blocks.
 * Replace DSN and credentials when ready.
 */
function db(): ?PDO
{
    static $pdo = false;
    if ($pdo !== false) {
        return $pdo;
    }

    $dsn = getenv('HONEYBADGERZ_DSN') ?: '';
    $user = getenv('HONEYBADGERZ_DB_USER') ?: '';
    $pass = getenv('HONEYBADGERZ_DB_PASS') ?: '';

    if ($dsn === '') {
        $pdo = null;
        return $pdo;
    }

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}
