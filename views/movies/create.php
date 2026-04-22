<!DOCTYPE html>
<html>
<head>
    <title>Додати фільм</title>
    <link rel="stylesheet" href="/movies_project/public/style.css">
</head>
<body>
    <div class="container">
        <h2>Додати фільм</h2>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/movies_project/index.php?controller=movie&action=create">
            <?= CSRF::tokenField() ?>
            <label>Назва фільму:</label><br>
            <input type="text" name="title" placeholder="Введіть назву" required><br><br>

            <label>Опис:</label><br>
            <textarea name="description" placeholder="Введіть опис" required></textarea><br><br>

            <button type="submit">Додати</button>
            <a href="/movies_project/index.php?controller=movie&action=index" class="btn btn-secondary">Скасувати</a>
        </form>
    </div>
</body>
</html>