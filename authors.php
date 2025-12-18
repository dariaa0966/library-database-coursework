<?php
require 'db.php';
$authors = $conn->query("SELECT * FROM authors ORDER BY name");
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Автори</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">📚 Бібліотека</div>
    <div>
        <a href="index.php">Головна</a>
        <a href="add_book.php">Додати книгу</a>
        <a href="authors.php">Автори</a>
    </div>
</nav>

<div class="container">
    <h1 class="page-title">Автори</h1>

    <p><a href="add_author.php" class="btn-link">Додати автора</a></p>

    <ul class="simple-list">
        <?php while ($a = $authors->fetch_assoc()): ?>
            <li><?php echo htmlspecialchars($a['name']); ?></li>
        <?php endwhile; ?>
    </ul>
</div>

</body>
</html>
