<?php
session_start();
require 'db.php';

$search_title  = $_GET['title']  ?? '';
$search_author = $_GET['author'] ?? '';
$search_genre  = $_GET['genre']  ?? '';

$sql = "
    SELECT b.id, b.title, b.year, b.image, b.price, b.stock,
           a.name AS author,
           g.name AS genre
    FROM books b
    LEFT JOIN authors a ON b.author_id = a.id
    LEFT JOIN genres g  ON b.genre_id  = g.id
    WHERE 1=1
";

if ($search_title !== '') {
    $title = $conn->real_escape_string($search_title);
    $sql .= " AND b.title LIKE '%$title%'";
}

if ($search_author !== '') {
    $author = $conn->real_escape_string($search_author);
    $sql .= " AND a.name LIKE '%$author%'";
}

if ($search_genre !== '') {
    $genre = $conn->real_escape_string($search_genre);
    $sql .= " AND g.name LIKE '%$genre%'";
}

$sql .= " ORDER BY b.title ASC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Бібліотека — каталог</title>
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
        <a href="cart.php">Кошик</a>
        <a href="login.php">Вхід працівника</a>
    </div>
</nav>

<div class="container">
    <h1 class="page-title">Каталог книг</h1>

    <div class="form-box search-box">
        <form method="get">
            <div>
                <label>Назва</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($search_title); ?>">
            </div>

            <div>
                <label>Автор</label>
                <input type="text" name="author" value="<?php echo htmlspecialchars($search_author); ?>">
            </div>

            <div>
                <label>Жанр</label>
                <input type="text" name="genre" value="<?php echo htmlspecialchars($search_genre); ?>">
            </div>

            <div style="margin-top: 10px;">
                <button type="submit" class="btn">Шукати</button>
                <a href="index.php" class="btn-link">Скинути</a>
            </div>
        </form>
    </div>

    <div class="books-grid">

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
            
                <div class="book-card">

                    <?php if (!empty($row['image']) && file_exists(__DIR__ . '/uploads/' . $row['image'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="book-img" alt="">
                    <?php else: ?>
                        <div class="book-img"></div>
                    <?php endif; ?>

                    <div class="book-info">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>

                        <div class="book-meta">
                            Автор: <?php echo htmlspecialchars($row['author'] ?? 'Невідомий'); ?><br>
                            Жанр: <?php echo htmlspecialchars($row['genre'] ?? 'Невідомий'); ?><br>
                            Рік: <?php echo htmlspecialchars($row['year'] ?? '-'); ?><br>
                            Ціна: <strong><?php echo number_format($row['price'], 2, ',', ' '); ?> грн</strong><br>
                            Кількість: <strong><?php echo (int)$row['stock']; ?></strong> шт.
                        </div>

                        <a class="btn-link" href="book.php?id=<?php echo $row['id']; ?>">Детальніше</a>

                        <form method="post" action="add_to_cart.php" style="margin-top: 8px;">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            <button class="btn" type="submit">Додати в кошик</button>
                        </form>
                    </div>
                </div>

            <?php endwhile; ?>
        <?php else: ?>
            <p>Книг не знайдено.</p>
        <?php endif; ?>

    </div>
</div>

</body>
</html>
