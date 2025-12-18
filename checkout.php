<?php
session_start();
require 'db.php';

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$conn->begin_transaction();

try {
    foreach ($_SESSION['cart'] as $book_id => $qty) {

        $book_id = (int)$book_id;
        $qty = (int)$qty;
        
        $res = $conn->query("
            SELECT price, stock 
            FROM books 
            WHERE id = $book_id 
            FOR UPDATE
        ");
        $book = $res->fetch_assoc();

        if (!$book) {
            throw new Exception("Книга не знайдена");
        }

        if ($book['stock'] < $qty) {
            throw new Exception("Недостатньо книг на складі");
        }

        $newStock = $book['stock'] - $qty;
        $conn->query("
            UPDATE books 
            SET stock = $newStock 
            WHERE id = $book_id
        ");

        $stmt = $conn->prepare("
            INSERT INTO sales (book_id, quantity, price)
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param("iid", $book_id, $qty, $book['price']);
        $stmt->execute();
    }

    $_SESSION['cart'] = [];

    $conn->commit();

} catch (Exception $e) {
    $conn->rollback();
    die("Помилка оформлення замовлення: " . $e->getMessage());
}

header("Location: cart.php?success=1");
exit;
