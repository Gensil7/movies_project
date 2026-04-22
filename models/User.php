<?php
/**
 * Модель користувача
 * 
 * @package Models
 * @since 1.0
 */
class User {
    /** @var PDO Підключення до БД */
    private PDO $conn;
    
    /** @var string Назва таблиці */
    private string $table = 'users';

    private $id;
    private $username;
    private $password;

    /**
     * Конструктор
     * 
     * @param PDO $db
     */
    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    // Геттери
    public function getId() {
        return $this->id;
    }

    public function getUsername() {
        return $this->username;
    }

    // Сеттери
    /**
     * Встановити логін користувача
     * 
     * @param string $username
     * @return self
     */
    public function setUsername(string $username): self {
        $this->username = $username;
        return $this;
    }

    /**
     * Встановити пароль (автоматично хешується)
     * 
     * @param string $password
     * @return self
     */
    public function setPassword(string $password): self {
        $this->password = password_hash($password, PASSWORD_DEFAULT);
        return $this;
    }

    // Знайти користувача за логіном
    /**
     * Знайти користувача за логіном
     * 
     * @param string $username Логін
     * @return array|null
     */
    public function findByUsername(string $username): ?array {
        $sql = "SELECT * FROM " . $this->table . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    // Перевірити пароль
    /**
     * Перевірити пароль
     * 
     * @param string $password Пароль
     * @param string $hash Хеш
     * @return bool
     */
    public function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    // Створити користувача
    /**
     * Створити користувача
     * 
     * @return bool
     */
    public function create(): bool {
        $sql = "INSERT INTO " . $this->table . " (username, password) VALUES (:username, :password)";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':password', $this->password);

        return $stmt->execute();
    }

    // Перевірити чи існує користувач
    /**
     * Користувач вже існує
     * 
     * @param string $username Логін
     * @return bool
     */
    public function exists(string $username): bool {
        $sql = "SELECT id FROM " . $this->table . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
