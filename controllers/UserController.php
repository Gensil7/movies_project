<?php
require_once __DIR__ . "/../core/Controller.php";
require_once __DIR__ . "/../models/Movie.php";

/**
 * Контролер для звичайних користувачів
 * Дозволяє переглядати список фільмів (тільки читання)
 * 
 * @package Controllers
 * @since 1.0
 */
class UserController extends Controller {
    private $movie;

    public function __construct($db) {
        $this->movie = new Movie($db);
    }

    /**
     * Показати список фільмів для користувача (доступ тільки на читання)
     * 
     * @return void
     */
    public function viewMovies() {
        if (!isset($_SESSION['user'])) {
            header("Location: /movies_project/index.php?controller=auth&action=login");
            exit;
        }

        $movies = $this->movie->getAll();
        $this->view("user/movies", ['movies' => $movies]);
    }
}
