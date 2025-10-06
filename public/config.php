<?php
// config.php - .env oku, hata/zon ayarları

function env($key, $default=null) {
    static $cache = null;
    if ($cache === null) {
        $envFile = __DIR__ . '/../.env';
        $cache = [];
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0) continue;
                if (!str_contains($line, '=')) continue;
                [$k, $v] = array_map('trim', explode('=', $line, 2));
                $cache[$k] = $v;
            }
        }
        foreach ($_ENV as $k => $v) { if (!isset($cache[$k])) $cache[$k] = $v; }
        foreach ($_SERVER as $k => $v) { if (!isset($cache[$k])) $cache[$k] = $v; }
        foreach ($cache as $ek => $ev) {
            if (!array_key_exists($ek, $_ENV)) {
                $_ENV[$ek] = $ev;
            }
            // getenv() çağrılarında görünsün
            if (getenv($ek) === false) {
                putenv($ek.'='.$ev);
            }
        }
    }
    return $cache[$key] ?? $default;
}

date_default_timezone_set('UTC');

define('APP_ENV', env('APP_ENV', 'dev'));
if (APP_ENV === 'prod') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    if (!ini_get('error_log')) {
        ini_set('error_log', '/var/log/php_errors.log');
    }
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}
