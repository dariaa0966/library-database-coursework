<?php
require 'db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $author_id   = (int)($_POST['author_id'] ?? 0);
    $genre_id    = (int)($_POST['genre_id'] ?? 0);
    $year        = (int)($_POST['year'] ?? 0);
    $publisher   = trim($_POST['publisher'] ?? '');
    $pages       = (int)($_POST['pages'] ?? 0);
    $isbn        = trim($_POST['isbn'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageName   = null;

    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if (in_array($ext, $allowed)) {
            $imageName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $_FILES['image']['name']);
            $target = __DIR__ . '/uploads/' . $imageName;
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        }
    }

    if ($title === '') {
        $message = "Введіть назву книги.";
    } else {
        $stmt = $conn->prepare("
            INSERT INTO books (title, author_id, genre_id, year, description, image, publisher, pages, isbn)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "siiisssis",
            $title, $author_id, $genre_id, $year, $description,
            $imageName, $publisher, $pages, $isbn
        );

        if ($stmt->execute()) {
            $message = "Книгу успішно додано!";
        } else {
            $message = "Помилка додавання книги: " . $conn->error;
        }
    }
}

$authors = $conn->query("SELECT id, name FROM authors ORDER BY name");
$genres  = $conn->query("SELECT id, name FROM genres ORDER BY name");
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Додати книгу</title>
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
    <h1 class="page-title">Додати книгу</h1>

    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <div class="form-box">
        <form method="post" enctype="multipart/form-data">
            <label>Назва</label>
            <input type="text" name="title" required>

            <label>Автор</label>
            <select name="author_id">
                <option value="0">— Виберіть автора —</option>
                <?php while ($a = $authors->fetch_assoc()): ?>
                    <option value="<?php echo $a['id']; ?>">
                        <?php echo htmlspecialchars($a['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Жанр</label>
            <select name="genre_id">
                <option value="0">— Виберіть жанр —</option>
                <?php while ($g = $genres->fetch_assoc()): ?>
                    <option value="<?php echo $g['id']; ?>">
                        <?php echo htmlspecialchars($g['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Рік</label>
            <input type="number" name="year">

            <label>Видавництво</label>
            <input type="text" name="publisher">

            <label>Кількість сторінок</label>
            <input type="number" name="pages">

            <label>ISBN</label>
            <input type="text" name="isbn">

            <label>Опис</label>
            <textarea name="description" rows="4"></textarea>

            <label>Обкладинка книги</label>
            <input type="file" name="image">

            <button type="submit" class="btn">Зберегти</button>
        </form>
    </div>
</div>

</body>
</html>
