<?php
session_start();
require 'db.php';

if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    header("Location: staff_panel.php");
    exit;
}

$res = $conn->query("SELECT * FROM restock_requests WHERE id = $id");
$req = $res->fetch_assoc();

if (!$req) {
    header("Location: staff_panel.php");
    exit;
}

if (isset($_POST['approve']) && $req['status'] === 'pending') {

    $book_id = (int)$req['book_id'];
    $qty     = (int)$req['quantity'];

    $conn->query("
        UPDATE books
        SET stock = stock + $qty
        WHERE id = $book_id
    ");

    $conn->query("
        UPDATE restock_requests
        SET status = 'approved'
        WHERE id = $id
    ");
}

if (isset($_POST['reject']) && $req['status'] === 'pending') {

    $conn->query("
        UPDATE restock_requests
        SET status = 'rejected'
        WHERE id = $id
    ");
}

if (isset($_POST['delete']) && $req['status'] !== 'pending') {

    $conn->query("
        DELETE FROM restock_requests
        WHERE id = $id
    ");
}

header("Location: staff_panel.php");
exit;
