<?php
declare(strict_types=1);

$localConfigPath = __DIR__ . '/config.local.php';
$localConfig = is_file($localConfigPath) ? require $localConfigPath : [];
$localConfig = is_array($localConfig) ? $localConfig : [];

$setting = static function (string $environmentKey, string $localKey, string $default) use ($localConfig): string {
    $environmentValue = getenv($environmentKey);
    if ($environmentValue !== false) {
        return $environmentValue;
    }

    $localValue = $localConfig[$localKey] ?? $default;
    return is_string($localValue) ? $localValue : $default;
};

return [
    'host' => $setting('MAMA_DB_HOST', 'host', '127.0.0.1'),
    'database' => $setting('MAMA_DB_NAME', 'database', 'mama_njeri_kitchen'),
    'username' => $setting('MAMA_DB_USER', 'username', 'root'),
    'password' => $setting('MAMA_DB_PASSWORD', 'password', ''),
];
