<?php
require 'db.php';

$id = (int)($_GET['id'] ?? 0);

$book_sql = $conn->query("SELECT * FROM books WHERE id = $id LIMIT 1");
$book = $book_sql ? $book_sql->fetch_assoc() : null;

if (!$book) {
    die("Книга не знайдена");
}

$authors = $conn->query("SELECT * FROM authors ORDER BY name");
$genres  = $conn->query("SELECT * FROM genres ORDER BY name");

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']);
    $author_id   = (int)$_POST['author_id'];
    $genre_id    = (int)$_POST['genre_id'];
    $year        = (int)$_POST['year'];
    $publisher   = trim($_POST['publisher']);
    $pages       = (int)$_POST['pages'];
    $isbn        = trim($_POST['isbn']);
    $description = trim($_POST['description']);

    $imageName = $book['image'];

    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if (in_array($ext, $allowed)) {
            $imageName = time() . "_" . $_FILES['image']['name'];
            $target = __DIR__ . "/uploads/" . $imageName;

            if (!empty($book['image']) && file_exists(__DIR__ . "/uploads/" . $book['image'])) {
                unlink(__DIR__ . "/uploads/" . $book['image']);
            }

            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        }
    }

    $stmt = $conn->prepare("
        UPDATE books
        SET title=?, author_id=?, genre_id=?, year=?, description=?, image=?, publisher=?, pages=?, isbn=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "siiisssisi",
        $title, $author_id, $genre_id, $year, $description,
        $imageName, $publisher, $pages, $isbn, $id
    );

    if ($stmt->execute()) {
        $message = "Книгу оновлено!";
    } else {
        $message = "Помилка: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагувати книгу</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">📚 Тепла бібліотека</div>
    <div>
        <a href="index.php">Головна</a>
        <a href="add_book.php">Додати книгу</a>
    </div>
</nav>

<div class="container">
    <h1 class="page-title">Редагувати книгу</h1>

    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <div class="form-box">
        <form method="post" enctype="multipart/form-data">

            <label>Назва</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($book['title']); ?>">

            <label>Автор</label>
            <select name="author_id">
                <?php while ($a = $authors->fetch_assoc()): ?>
                    <option value="<?php echo $a['id']; ?>" 
                        <?php if ($a['id'] == $book['author_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($a['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Жанр</label>
            <select name="genre_id">
                <?php while ($g = $genres->fetch_assoc()): ?>
                    <option value="<?php echo $g['id']; ?>" 
                        <?php if ($g['id'] == $book['genre_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($g['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Рік</label>
            <input type="number" name="year" value="<?php echo $book['year']; ?>">

            <label>Видавництво</label>
            <input type="text" name="publisher" value="<?php echo htmlspecialchars($book['publisher']); ?>">

            <label>Сторінки</label>
            <input type="number" name="pages" value="<?php echo $book['pages']; ?>">

            <label>ISBN</label>
            <input type="text" name="isbn" value="<?php echo htmlspecialchars($book['isbn']); ?>">

            <label>Опис</label>
            <textarea name="description" rows="4"><?php echo htmlspecialchars($book['description']); ?></textarea>

            <label>Обкладинка</label>
            <?php if (!empty($book['image'])): ?>
                <img src="uploads/<?php echo $book['image']; ?>" width="120" style="border-radius:8px; margin-bottom:10px;">
            <?php endif; ?>
            <input type="file" name="image">

            <button class="btn" type="submit">Зберегти зміни</button>

        </form>
    </div>
</div>

</body>
</html>
