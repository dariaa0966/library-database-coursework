<?php
require 'db.php';
$genres = $conn->query("SELECT * FROM genres ORDER BY name");
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Жанри</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">📚 Бібліотека</div>
    <div>
        <a href="index.php">Головна</a>
        <a href="add_book.php">Додати книгу</a>
    </div>
</nav>

<div class="container">
    <h1 class="page-title">Жанри</h1>

    <p><a href="add_genre.php" class="btn-link">Додати жанр</a></p>

    <ul class="simple-list">
        <?php while ($g = $genres->fetch_assoc()): ?>
            <li><?php echo htmlspecialchars($g['name']); ?></li>
        <?php endwhile; ?>
    </ul>
</div>

</body>
</html>
