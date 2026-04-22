<?php
/**
 * Модель адміністратора
 * 
 * @package Models
 * @since 1.0
 */
class Admin {
    /** @var PDO Підключення до БД */
    private PDO $conn;
    
    /** @var string Назва таблиці */
    private string $table = 'admin';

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
     * Встановити логін адміністратора
     * 
     * @param string $username
     * @return self
     */
    public function setUsername(string $username): self {
        $this->username = $username;
        return $this;
    }

    /**
     * Встановити пароль адміністратора (автоматично хешується)
     * 
     * @param string $password
     * @return self
     */
    public function setPassword(string $password): self {
        $this->password = password_hash($password, PASSWORD_DEFAULT);
        return $this;
    }

    // Знайти адміна за логіном
    /**
     * Знайти адміна за логіном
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
}
