<?php
require 'db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);

    if ($name === '') {
        $message = "Введіть ім'я автора.";
    } else {
        $stmt = $conn->prepare("INSERT INTO authors (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $message = "Автора додано!";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Додати автора</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">📚 Бібліотека</div>
    <div>
        <a href="index.php">Головна</a>
        <a href="authors.php">Автори</a>
    </div>
</nav>

<div class="container">
    <h1 class="page-title">Додати автора</h1>

    <?php if ($message) echo "<p>$message</p>"; ?>

    <div class="form-box">
        <form method="post">
            <label>Ім'я автора</label>
            <input type="text" name="name" required>
            <button class="btn" type="submit">Зберегти</button>
        </form>
    </div>
</div>

</body>
</html>
