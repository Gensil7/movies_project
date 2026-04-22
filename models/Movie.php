<?php
/**
 * Модель фільму
 * 
 * @package Models
 * @since 1.0
 */
class Movie {
    /** @var PDO Підключення до БД */
    private PDO $conn;
    
    /** @var string Назва таблиці */
    private string $table = "movies";

    private $id;
    private $title;
    private $description;
    private $created_at;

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

    public function getTitle() {
        return $this->title;
    }

    public function getDescription() {
        return $this->description;
    }

    public function getCreatedAt() {
        return $this->created_at;
    }

    // Сеттери
    public function setTitle($title) {
        $this->title = $title;
        return $this;
    }

    public function setDescription($description) {
        $this->description = $description;
        return $this;
    }

    // Отримати всі фільми
    /**
     * Отримати всі фільми
     * 
     * @return PDOStatement
     */
    public function getAll(): PDOStatement {
        $sql = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt;
    }

    // Додати фільм
    /**
     * Виконати фільм
     * 
     * @param string $title Назва
     * @param string $description Опис
     * @return bool
     */
    public function create(string $title, string $description): bool {
        if (empty($title) || empty($description)) {
            return false;
        }

        $sql = "INSERT INTO " . $this->table . " (title, description) VALUES (:title, :description)";
        
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);

        return $stmt->execute();
    }

    // Видалити фільм
    /**
     * Видалити фільм
     * 
     * @param int $id ID фільму
     * @return bool
     */
    public function delete(int $id): bool {
        if (empty($id)) {
            return false;
        }

        $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
    
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    // Отримати один фільм
    /**
     * Отримати один фільм
     * 
     * @param int $id ID фільму
     * @return array|null
     */
    public function getById(int $id): ?array {
        if (empty($id)) {
            return null;
        }

        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    // Оновити фільм
    /**
     * Оновити фільм
     * 
     * @param int $id ID фільму
     * @param string $title Нова назва
     * @param string $description Новий опис
     * @return bool
     */
    public function update(int $id, string $title, string $description): bool {
        if (empty($id) || empty($title) || empty($description)) {
            return false;
        }

        $sql = "UPDATE " . $this->table . " 
                SET title = :title, description = :description 
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);

        return $stmt->execute();
    }   

}

