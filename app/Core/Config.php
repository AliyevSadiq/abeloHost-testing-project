<?php



namespace App\Core;

class Config
{
    private static array $cache = [];

    
    public static function get(string $key, mixed $default = null): mixed
    {
        [$file, $setting] = array_pad(explode('.', $key, 2), 2, null);

        if (!isset(self::$cache[$file])) {
            $path = BASE_PATH . "/config/{$file}.php";
            self::$cache[$file] = file_exists($path) ? require $path : [];
        }

        if ($setting === null) {
            return self::$cache[$file] ?? $default;
        }

        return self::$cache[$file][$setting] ?? $default;
    }
}
