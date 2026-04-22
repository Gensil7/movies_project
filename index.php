<?php
session_start();

require_once "config/Database.php";
require_once "core/Router.php";
require_once "core/CSRF.php";

// Ініціалізація БД
$db = Database::getInstance();

if (!$db) {
    die("Помилка з'єднання з БД");
}

// Маршрутизація
$router = new Router($db);
$router->handleRequest();
