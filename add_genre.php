<?php
require 'db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);

    if ($name === '') {
        $message = "Введіть жанр.";
    } else {
        $stmt = $conn->prepare("INSERT INTO genres (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $message = "Жанр додано!";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Додати жанр</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">📚 Бібліотека</div>
    <div>
        <a href="index.php">Головна</a>
        <a href="genres.php">Жанри</a>
    </div>
</nav>

<div class="container">
    <h1 class="page-title">Додати жанр</h1>

    <?php if ($message) echo "<p>$message</p>"; ?>

    <div class="form-box">
        <form method="post">
            <label>Назва жанру</label>
            <input type="text" name="name" required>
            <button class="btn" type="submit">Зберегти</button>
        </form>
    </div>
</div>

</body>
</html>
