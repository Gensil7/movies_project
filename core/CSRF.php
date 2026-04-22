<?php
/**
 * Клас для захисту від CSRF атак
 * 
 * @package Core
 * @since 1.0
 */
class CSRF {
    /** @var string Назва сесії для токену */
    private const TOKEN_NAME = '_csrf_token';
    
    /** @var int Час життя токену в секундах */
    private const TOKEN_LIFETIME = 3600;

    /**
     * Генерувати новий CSRF токен
     * 
     * @return string
     */
    public static function generateToken(): string {
        if (!isset($_SESSION[self::TOKEN_NAME]) || !isset($_SESSION[self::TOKEN_NAME . '_time'])) {
            $_SESSION[self::TOKEN_NAME] = bin2hex(random_bytes(32));
            $_SESSION[self::TOKEN_NAME . '_time'] = time();
        }

        // Перевірити час життя токену
        if (time() - $_SESSION[self::TOKEN_NAME . '_time'] > self::TOKEN_LIFETIME) {
            $_SESSION[self::TOKEN_NAME] = bin2hex(random_bytes(32));
            $_SESSION[self::TOKEN_NAME . '_time'] = time();
        }

        return $_SESSION[self::TOKEN_NAME];
    }

    /**
     * Отримати HTML поле з CSRF токеном
     * 
     * @return string
     */
    public static function tokenField(): string {
        $token = self::generateToken();
        return '<input type="hidden" name="_csrf_token" value="' . htmlspecialchars($token) . '">';
    }

    /**
     * Перевірити CSRF токен
     * 
     * @return bool
     */
    public static function verifyToken(): bool {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return true;
        }

        if (!isset($_POST['_csrf_token']) || !isset($_SESSION[self::TOKEN_NAME])) {
            return false;
        }

        return hash_equals($_SESSION[self::TOKEN_NAME], $_POST['_csrf_token']);
    }

    /**
     * Викинути виключення, якщо токен невалідний
     * 
     * @throws Exception Якщо токен невалідний
     * @return void
     */
    public static function validateToken(): void {
        if (!self::verifyToken()) {
            throw new Exception('Invalid CSRF token');
        }
    }
}
