<!DOCTYPE html>
<html>
<head>
    <title>Редагувати фільм</title>
    <link rel="stylesheet" href="/movies_project/public/style.css">
</head>
<body>
    <div class="container">
        <h2>Редагувати фільм</h2>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($movie): ?>
            <form method="POST" action="/movies_project/index.php?controller=movie&action=update">
                <?= CSRF::tokenField() ?>
                <input type="hidden" name="id" value="<?= htmlspecialchars($movie['id']) ?>">
                
                <label>Назва фільму:</label><br>
                <input type="text" name="title" value="<?= htmlspecialchars($movie['title']) ?>" required><br><br>

                <label>Опис:</label><br>
                <textarea name="description" required><?= htmlspecialchars($movie['description']) ?></textarea><br><br>

                <button type="submit">Зберегти</button>
                <a href="/movies_project/index.php?controller=movie&action=index" class="btn btn-secondary">Скасувати</a>
            </form>
        <?php else: ?>
            <p>Фільм не знайдено</p>
            <a href="/movies_project/index.php?controller=movie&action=index" class="btn">Назад</a>
        <?php endif; ?>
    </div>
</body>
</html>