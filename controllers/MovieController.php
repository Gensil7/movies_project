<?php

if (!isset($_SESSION['admin'])) {
    header("Location: /movies_project/index.php?controller=auth&action=login");
    exit;
}

require_once __DIR__ . "/../models/Movie.php";
require_once __DIR__ . "/../core/Controller.php";
require_once __DIR__ . "/../core/Validator.php";
require_once __DIR__ . "/../core/CSRF.php";

/**
 * Контролер для керування фільмами (адміністратор)
 * Дозволяє створювати, читати, оновлювати, видаляти фільми
 * 
 * @package Controllers
 * @since 1.0
 */
class MovieController extends Controller {
    private $movie;

    public function __construct($db) {
        $this->movie = new Movie($db);
    }

    /**
     * Показати список всіх фільмів
     * 
     * @return void
     */
    public function index() {
        $movies = $this->movie->getAll();
        $this->view("movies/index", ['movies' => $movies]);
    }

    /**
     * Видалити фільм по ID
     * 
     * @return void
     */
    public function delete() {
        if (!isset($_GET['id'])) {
            die("ID не знайдено");
        }

        $this->movie->delete($_GET['id']);
        header("Location: /movies_project/index.php?controller=movie&action=index");
        exit;
    }

    /**
     * Показати форму для створення нового фільму
     * 
     * @return void
     */
    public function create() {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verifyToken()) {
                $error = "Невалідний токен безпеки";
            } else {
                $title = trim($_POST['title'] ?? '');
                $description = trim($_POST['description'] ?? '');

                $validator = new Validator();
                $validator->required($title, 'title')
                         ->required($description, 'description')
                         ->minLength($title, 3, 'title');

                if ($validator->hasErrors()) {
                    $error = $validator->getFirstError();
                } else {
                    if ($this->movie->create($title, $description)) {
                        header("Location: /movies_project/index.php?controller=movie&action=index");
                        exit;
                    } else {
                        $error = "Помилка при створенні фільму";
                    }
                }
            }
        }

        $this->view("movies/create", ['error' => $error]);
    }

    /**
     * Показати форму для редагування фільму
     * 
     * @return void
     */
    public function edit() {
        if (!isset($_GET['id'])) {
            die("ID не знайдено");
        }

        $id = $_GET['id'];
        $movie = $this->movie->getById($id);

        if (!$movie) {
            die("Фільм не знайдено");
        }

        $this->view("movies/edit", ['movie' => $movie]);
    }

    /**
     * Оновити дані фільму
     * 
     * @return void
     */
    public function update() {
        if (!CSRF::verifyToken()) {
            die("Невалідний токен безпеки");
        }

        if (!isset($_POST['id'])) {
            die("ID не знайдено");
        }

        $id = $_POST['id'];
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $validator = new Validator();
        $validator->required($title, 'title')
                 ->required($description, 'description')
                 ->minLength($title, 3, 'title');

        if ($validator->hasErrors()) {
            $error = $validator->getFirstError();
            $movie = $this->movie->getById($id);
            $this->view("movies/edit", [
                'movie' => $movie,
                'error' => $error
            ]);
        } else {
            if ($this->movie->update($id, $title, $description)) {
                header("Location: /movies_project/index.php?controller=movie&action=index");
                exit;
            } else {
                $error = "Помилка при оновленні фільму";
                $movie = $this->movie->getById($id);
                $this->view("movies/edit", [
                    'movie' => $movie,
                    'error' => $error
                ]);
            }
        }
    }

}