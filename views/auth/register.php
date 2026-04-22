<!DOCTYPE html>
<html>
<head>
    <title>Реєстрація</title>
    <link rel="stylesheet" href="/movies_project/public/style.css">
</head>
<body>
    <div class="container">
        <h2>Реєстрація</h2>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="/movies_project/index.php?controller=auth&action=register">
            <?= CSRF::tokenField() ?>
            <input type="text" name="username" placeholder="Логін (3-20 символів)" required><br><br>
            <input type="password" name="password" placeholder="Пароль (мінімум 6 символів)" required><br><br>
            <input type="password" name="password_confirm" placeholder="Підтвердіть пароль" required><br><br>
            <button type="submit">Зареєструватись</button>
        </form>

        <p><a href="/movies_project/index.php?controller=auth&action=login">Вже є акаунт?</a></p>
    </div>
</body>
</html>
