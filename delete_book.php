<?php
require 'db.php';

$id = (int)($_GET['id'] ?? 0);

$book = $conn->query("SELECT image FROM books WHERE id = $id")->fetch_assoc();
if ($book && $book['image'] && file_exists(__DIR__ . "/uploads/" . $book['image'])) {
    unlink(__DIR__ . "/uploads/" . $book['image']);
}

$conn->query("DELETE FROM books WHERE id = $id");

header("Location: index.php");
exit;
