<?php
require_once __DIR__ . "/../core/Controller.php";
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/Admin.php";
require_once __DIR__ . "/../core/Validator.php";
require_once __DIR__ . "/../core/CSRF.php";

/**
 * Контролер аутентифікації - управління входом та реєстрацією
 * 
 * @package Controllers
 * @since 1.0
 */
class AuthController extends Controller {
    private $user;
    private $admin;

    public function __construct($db) {
        $this->user = new User($db);
        $this->admin = new Admin($db);
    }

    /**
     * Обробити вхід користувача/адміна
     * 
     * @return void
     */
    public function login() {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verifyToken()) {
                $error = "Невалідний токен безпеки";
            } else {
                $username = trim($_POST['username'] ?? '');
                $password = $_POST['password'] ?? '';

                $validator = new Validator();
                $validator->required($username, 'username')
                         ->required($password, 'password');

                if ($validator->hasErrors()) {
                    $error = $validator->getFirstError();
                } else {
                    // Перевірка адміна
                    $adminData = $this->admin->findByUsername($username);
                    if ($adminData && $this->admin->verifyPassword($password, $adminData['password'])) {
                        $_SESSION['admin'] = $adminData['username'];
                        $_SESSION['role'] = 'admin';
                        header("Location: /movies_project/index.php?controller=movie&action=index");
                        exit;
                    }

                    // Перевірка користувача
                    $userData = $this->user->findByUsername($username);
                    if ($userData && $this->user->verifyPassword($password, $userData['password'])) {
                        $_SESSION['user'] = $userData['username'];
                        $_SESSION['role'] = 'user';
                        header("Location: /movies_project/index.php?controller=user&action=viewMovies");
                        exit;
                    }

                    $error = "Невірний логін або пароль";
                }
            }
        }

        $this->view("auth/login", ['error' => $error]);
    }

    /**
     * Обробити реєстрацію нового користувача
     * 
     * @return void
     */
    public function register() {
        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verifyToken()) {
                $error = "Невалідний токен безпеки";
            } else {
                $username = trim($_POST['username'] ?? '');
                $password = $_POST['password'] ?? '';
                $passwordConfirm = $_POST['password_confirm'] ?? '';

                $validator = new Validator();
                $validator->required($username, 'username')
                         ->minLength($username, 3, 'username')
                         ->maxLength($username, 20, 'username')
                         ->required($password, 'password')
                         ->minLength($password, 6, 'password')
                         ->required($passwordConfirm, 'password_confirm');

                if ($validator->hasErrors()) {
                    $error = $validator->getFirstError();
                } elseif ($password !== $passwordConfirm) {
                    $error = "Паролі не збігаються";
                } elseif ($this->user->exists($username)) {
                    $error = "Користувач з таким логіном вже існує";
                } else {
                    $this->user->setUsername($username)
                              ->setPassword($password);

                    if ($this->user->create()) {
                        $success = "Реєстрація успішна! Тепер увійдіть у систему.";
                    } else {
                        $error = "Помилка при реєстрації";
                    }
                }
            }
        }

        $this->view("auth/register", [
            'error' => $error,
            'success' => $success
        ]);
    }

    /**
     * Вийти з системи та знищити сесію
     * 
     * @return void
     */
    public function logout() {
        session_destroy();
        header("Location: /movies_project/index.php?controller=auth&action=login");
        exit;
    }
}
