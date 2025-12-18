<?php
session_start();
require 'db.php';

$cart = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {

    foreach ($_POST['qty'] as $id => $qty) {
        $id  = (int)$id;
        $qty = (int)$qty;

        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }

    header("Location: cart.php");
    exit;
}

$books = [];
$total = 0;

if (!empty($cart)) {

    $ids = implode(',', array_keys($cart));

    $result = $conn->query("
        SELECT id, title, price, stock
        FROM books
        WHERE id IN ($ids)
    ");

    while ($row = $result->fetch_assoc()) {

        $id  = $row['id'];
        $qty = $cart[$id];

        if ($qty > $row['stock']) {
            $qty = $row['stock'];
            $_SESSION['cart'][$id] = $qty;
        }

        $row['qty'] = $qty;
        $row['sum'] = $qty * $row['price'];
        $total += $row['sum'];

        $books[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Кошик</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">🛒 Кошик</div>
    <div>
        <a href="index.php">Головна</a>
    </div>
</nav>

<div class="container">
    <h1 class="page-title">Ваш кошик</h1>

<?php if (empty($books)): ?>

    <p>Кошик порожній.</p>

<?php else: ?>

    <form method="post">
        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <th style="text-align:left;">Назва</th>
                <th>Ціна</th>
                <th>Кількість</th>
                <th>Макс.</th>
                <th>Сума</th>
            </tr>

            <?php foreach ($books as $b): ?>
                <tr>
                    <td><?php echo htmlspecialchars($b['title']); ?></td>
                    <td><?php echo number_format($b['price'], 2, ',', ' '); ?> грн</td>

                    <td>
                        <input type="number"
                               name="qty[<?php echo $b['id']; ?>]"
                               value="<?php echo $b['qty']; ?>"
                               min="1"
                               max="<?php echo $b['stock']; ?>"
                               style="width:60px;">
                    </td>

                    <td><?php echo $b['stock']; ?></td>

                    <td><?php echo number_format($b['sum'], 2, ',', ' '); ?> грн</td>
                </tr>
            <?php endforeach; ?>

            <tr>
                <td colspan="4" style="text-align:right;"><strong>Разом:</strong></td>
                <td><strong><?php echo number_format($total, 2, ',', ' '); ?> грн</strong></td>
            </tr>
        </table>

        <button class="btn" type="submit" name="update_cart" style="margin-top:10px;">
            Оновити кошик
        </button>
    </form>

    <h2 style="margin-top:40px;">Оформлення замовлення</h2>

    <form action="checkout.php" method="post" class="form-box">

        <?php foreach ($books as $b): ?>
            <input type="hidden"
                   name="qty[<?php echo $b['id']; ?>]"
                   value="<?php echo $b['qty']; ?>">
        <?php endforeach; ?>

        <label>Імʼя</label>
        <input type="text" name="first_name" required>

        <label>Прізвище</label>
        <input type="text" name="last_name" required>

        <label>Телефон</label>
        <input type="text" name="phone" required>

        <label>Адреса доставки</label>
        <input type="text" name="address" required>

        <label>Коментар</label>
        <textarea name="comment" rows="3"></textarea>

        <button class="btn" type="submit">
            Підтвердити покупку
        </button>
    </form>

<?php endif; ?>

</div>

</body>
</html>
