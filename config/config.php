<?php

define('APPROOT', dirname(__DIR__) . '/app');

$localConfig = __DIR__ . '/config.local.php';
if (file_exists($localConfig)) {
    require_once $localConfig;
}

if (!defined('URLROOT')) {
    define('URLROOT', getenv('APP_URL') ?: 'http://localhost/nextgen-mobile-care-main/public');
}
if (!defined('SITENAME')) {
    define('SITENAME', getenv('APP_NAME') ?: 'NextGen Mobile Care');
}
if (!defined('DB_HOST')) {
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
}
if (!defined('DB_USER')) {
    define('DB_USER', getenv('DB_USER') ?: 'root');
}
if (!defined('DB_PASS')) {
    $envPass = getenv('DB_PASS');
    define('DB_PASS', $envPass !== false ? $envPass : '');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', getenv('DB_NAME') ?: 'nextgen_mobile_care');
}
