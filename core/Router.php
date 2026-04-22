<?php
/**
 * Маршрутизатор запитів до контролерів
 * 
 * @package Core
 * @since 1.0
 */
class Router {
    /** @var PDO Підключення до БД */
    private PDO $db;
    
    /** @var array Маппінг контролерів */
    private array $controllerMap = [
        'movie' => 'MovieController',
        'auth' => 'AuthController',
        'user' => 'UserController'
    ];

    /**
     * Конструктор Router
     * 
     * @param PDO $db Підключення до БД
     */
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Обробити запит та викликати відповідний контролер
     * 
     * @return void
     * @throws Exception Якщо контролер або метод не знайдено
     */
    public function handleRequest(): void {
        $controller = $_GET['controller'] ?? 'auth';
        $action = $_GET['action'] ?? 'login';

        // Перевірка маппінгу контролерів
        if (!isset($this->controllerMap[$controller])) {
            die("Контролер не знайдено: $controller");
        }

        $controllerClass = $this->controllerMap[$controller];
        $controllerFile = __DIR__ . "/../controllers/" . $controllerClass . ".php";

        if (!file_exists($controllerFile)) {
            die("Файл контролера не знайдено: $controllerFile");
        }

        require_once $controllerFile;

        if (!class_exists($controllerClass)) {
            die("Клас $controllerClass не знайдено");
        }

        $controllerInstance = new $controllerClass($this->db);

        if (!method_exists($controllerInstance, $action)) {
            die("Метод $action не знайдено в $controllerClass");
        }

        $controllerInstance->$action();
    }
}