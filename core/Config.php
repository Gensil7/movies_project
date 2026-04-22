<?php
/**
 * Клас конфігурації додатку
 * 
 * @package Core
 * @since 1.0
 */
class Config {
    /** @var array Конфігураційні параметри */
    private static array $config = [
        'db' => [
            'host' => 'localhost',
            'db_name' => 'movies_db',
            'username' => 'root',
            'password' => ''
        ]
    ];

    /**
     * Отримати конфігураційний параметр
     * 
     * @param string $key Ключ параметра (напр. 'db.host')
     * @return mixed Значення параметра або null
     */
    public static function get(string $key): mixed {
        $keys = explode('.', $key);
        $value = self::$config;

        foreach ($keys as $k) {
            if (isset($value[$k])) {
                $value = $value[$k];
            } else {
                return null;
            }
        }

        return $value;
    }
}
