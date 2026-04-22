<?php
/**
 * Базовий клас контролера
 * 
 * @package Core
 * @since 1.0
 */
class Controller {
    /**
     * Завантажити та відобразити представлення
     * 
     * @param string $view Шлях до представлення
     * @param array $data Дані для представлення
     * @return void
     */
    public function view(string $view, array $data = []): void {
        extract($data);
        require_once __DIR__ . "/../views/" . $view . ".php";
    }
}