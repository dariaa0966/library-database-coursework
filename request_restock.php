<?php
session_start();
require 'db.php';

if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'manager') {
    header("Location: login.php");
    exit;
}

$book_id  = (int)($_POST['book_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 0);
$manager_name = $_SESSION['user']['last_name'] . ' ' . $_SESSION['user']['first_name'];

if ($book_id > 0 && $quantity > 0) {
    $stmt = $conn->prepare("
        INSERT INTO restock_requests (book_id, requested_by, request_date, quantity)
        VALUES (?, ?, NOW(), ?)
    ");
    $stmt->bind_param("isi", $book_id, $manager_name, $quantity);
    $stmt->execute();
}

header("Location: staff_panel.php");
exit;
