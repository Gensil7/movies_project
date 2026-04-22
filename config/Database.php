<?php
require_once __DIR__ . "/../core/Config.php";

/**
 * Клас для підключення до БД
 * 
 * @package Config
 * @since 1.0
 */
class Database {
    /** @var PDO|тnull Підключення */
    private ?PDO $conn = null;

    /**
     * Пристюпити до БД
     * 
     * @return PDO|тnull
     */
    public function connect(): ?PDO {

        try {
            $config = Config::get('db');
            
            $this->conn = new PDO(
                "mysql:host=" . $config['host'] . ";dbname=" . $config['db_name'],
                $config['username'],
                $config['password']
            );

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch(PDOException $e) {
            echo "Помилка з'єднання з БД: " . $e->getMessage();
        }

        return $this->conn;
    }

    /**
     * Отримати синглтон інстанці бази даних
     * 
     * @return PDO|тnull
     */
    public static function getInstance(): ?PDO {
        static $db = null;
        if ($db === null) {
            $database = new self();
            $db = $database->connect();
        }
        return $db;
    }
}