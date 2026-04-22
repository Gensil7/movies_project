<!DOCTYPE html>
<html>
<head>
    <title>Вхід</title>
    <link rel="stylesheet" href="/movies_project/public/style.css">
</head>
<body>
    <div class="container">
        <h2>Вхід в систему</h2>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/movies_project/index.php?controller=auth&action=login">
            <?= CSRF::tokenField() ?>
            <input type="text" name="username" placeholder="Логін" required><br><br>
            <input type="password" name="password" placeholder="Пароль" required><br><br>
            <button type="submit">Увійти</button>
        </form>

        <p><a href="/movies_project/index.php?controller=auth&action=register">Немає акаунту?</a></p>
    </div>
</body>
</html>
