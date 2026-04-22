<!DOCTYPE html>
<html>
<head>
    <title>Фільми</title>
    <link rel="stylesheet" href="/movies_project/public/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Фільми</h2>
            <a href="/movies_project/index.php?controller=auth&action=logout" class="btn btn-logout">Вийти</a>
        </div>

        <?php if (empty($movies) || $movies->rowCount() === 0): ?>
            <p>Немає фільмів</p>
        <?php else: ?>
            <?php foreach ($movies as $movie): ?>
                <div class="movie-card">
                    <h3><?= htmlspecialchars($movie['title']) ?></h3>
                    <p><?= htmlspecialchars($movie['description']) ?></p>
                    <small>Дата: <?= htmlspecialchars($movie['created_at']) ?></small>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
