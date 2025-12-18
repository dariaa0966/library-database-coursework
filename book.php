<?php
require 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "
    SELECT b.*, 
           a.name AS author,
           g.name AS genre
    FROM books b
    LEFT JOIN authors a ON b.author_id = a.id
    LEFT JOIN genres g  ON b.genre_id  = g.id
    WHERE b.id = $id
    LIMIT 1
";

$result = $conn->query($sql);
$book = $result ? $result->fetch_assoc() : null;
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title><?php echo $book ? htmlspecialchars($book['title']) : 'Книга не знайдена'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">📚 Бібліотека</div>
    <div>
        <a href="index.php">Головна</a>
        <a href="add_book.php">Додати книгу</a>
        <a href="authors.php">Автори</a>
        <a href="genres.php">Жанри</a>
    </div>
</nav>

<div class="container">
    <?php if ($book): ?>
        <div class="book-layout">
            <div>
                <?php if (!empty($book['image']) && file_exists(__DIR__ . '/uploads/' . $book['image'])): ?>
                    <img src="uploads/<?php echo htmlspecialchars($book['image']); ?>" class="book-cover-large" alt="">
                <?php else: ?>
                    <div class="book-cover-large"></div>
                <?php endif; ?>
            </div>
            <div class="book-details">
                <h1><?php echo htmlspecialchars($book['title']); ?></h1>
                <p><strong>Автор:</strong> <?php echo htmlspecialchars($book['author'] ?? 'Невідомий'); ?></p>
                <p><strong>Жанр:</strong> <?php echo htmlspecialchars($book['genre'] ?? 'Невідомий'); ?></p>
                <p><strong>Рік:</strong> <?php echo htmlspecialchars($book['year'] ?? '-'); ?></p>
                <p><strong>Видавництво:</strong> <?php echo htmlspecialchars($book['publisher'] ?? '-'); ?></p>
                <p><strong>Сторінок:</strong> <?php echo htmlspecialchars($book['pages'] ?? '-'); ?></p>
                <p><strong>ISBN:</strong> <?php echo htmlspecialchars($book['isbn'] ?? '-'); ?></p>

                <p><strong>Опис:</strong></p>
                <p><?php echo nl2br(htmlspecialchars($book['description'] ?? 'Опис відсутній.')); ?></p>

                <p style="margin-top: 15px;">
                    <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="btn-link">Редагувати</a>
                    <a href="delete_book.php?id=<?php echo $book['id']; ?>" class="btn-link"
                       onclick="return confirm('Видалити цю книгу?');">Видалити</a>
                </p>
            </div>
        </div>
    <?php else: ?>
        <h1>Книга не знайдена</h1>
        <p><a href="index.php" class="btn-link">Повернутися до каталогу</a></p>
    <?php endif; ?>
</div>

</body>
</html>
