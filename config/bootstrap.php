<?php
$envFile = dirname(__DIR__) . '/.env';
$envData = [];
if (file_exists($envFile)) {
    $envData = parse_ini_file($envFile, false, INI_SCANNER_TYPED) ?: [];
}
if (!function_exists('appEnv')) {
    function appEnv(string $key, $default = null)
    {
        global $envData;
        if (array_key_exists($key, $envData)) {
            return $envData[$key];
        }
        $value = getenv($key);
        if ($value === false) {
            return $default;
        }
        return $value;
    }
}
