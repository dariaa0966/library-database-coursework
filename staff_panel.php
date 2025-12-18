<?php
session_start();
require 'db.php';

if (!isset($_SESSION['staff'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['staff'];
$role = $user['role'];
$employee_id = (int)$user['employee_id'];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Кабінет працівника</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">👔 Кабінет працівника</div>
    <div>
        <a href="index.php">Каталог</a>
        <a href="logout.php">Вийти</a>
    </div>
</nav>

<div class="container">

<h1>
    Вітаємо,
    <?= htmlspecialchars($user['last_name'].' '.$user['first_name'].' '.$user['patronymic']) ?>
</h1>
<p><strong>Посада:</strong> <?= htmlspecialchars($user['position']) ?></p>

<?php if ($role === 'manager'): ?>

<h2>🔔 Книги з малим залишком</h2>

<?php
$lowStock = $conn->query("SELECT title, stock FROM books WHERE stock <= 2 ORDER BY stock ASC");
if ($lowStock->num_rows === 0) {
    echo "<p>Критичних залишків немає</p>";
}
while ($b = $lowStock->fetch_assoc()):
?>
<div class="alert">
    ⚠ <b><?= htmlspecialchars($b['title']) ?></b> — залишилось <?= (int)$b['stock'] ?> шт.
</div>
<?php endwhile; ?>

<h2>📝 Створити заявку на поповнення</h2>

<div class="form-box">
<form method="post" action="request_restock.php">
    <label>Книга</label>
    <select name="book_id" required>
        <?php
        $books = $conn->query("SELECT id, title FROM books ORDER BY title");
        while ($bk = $books->fetch_assoc()):
        ?>
        <option value="<?= $bk['id'] ?>"><?= htmlspecialchars($bk['title']) ?></option>
        <?php endwhile; ?>
    </select>

    <label>Кількість</label>
    <input type="number" name="quantity" min="1" value="5" required>

    <button class="btn" type="submit">Створити заявку</button>
</form>
</div>

<?php endif; ?>

<?php if ($role === 'admin' || $role === 'manager'): ?>

<h2>📦 Заявки (очікують рішення)</h2>

<?php
$pending = $conn->query("
    SELECT r.id, r.quantity, r.request_date, r.status, b.title
    FROM restock_requests r
    JOIN books b ON b.id = r.book_id
    WHERE IFNULL(r.status,'pending') = 'pending'
    ORDER BY r.request_date DESC
");

if ($pending->num_rows === 0) {
    echo '<p>Немає нових заявок</p>';
}

while ($o = $pending->fetch_assoc()):
?>
<div class="order-box">
    <b><?= htmlspecialchars($o['title']) ?></b><br>
    Кількість: <?= (int)$o['quantity'] ?><br>
    Дата: <?= $o['request_date'] ?><br>
    Статус: <b><?= $o['status'] ?></b>

    <?php if ($role === 'admin'): ?>
    <form method="post" action="restock_action.php" style="display:inline;">
        <input type="hidden" name="id" value="<?= $o['id'] ?>">
        <button class="btn" name="approve">✅ Підтвердити</button>
    </form>

    <form method="post" action="restock_action.php" style="display:inline;">
        <input type="hidden" name="id" value="<?= $o['id'] ?>">
        <button class="btn danger" name="reject">❌ Відхилити</button>
    </form>
    <?php endif; ?>
</div>
<?php endwhile; ?>

<?php endif; ?>

<?php if ($role === 'admin'): ?>

<h2>✅ Підтверджені / відхилені заявки</h2>

<?php
$done = $conn->query("
    SELECT r.id, r.quantity, r.request_date, r.status, b.title
    FROM restock_requests r
    JOIN books b ON b.id = r.book_id
    WHERE r.status IN ('approved','rejected')
    ORDER BY r.request_date DESC
");

if ($done->num_rows === 0) {
    echo "<p>Оброблених заявок немає</p>";
}

while ($o = $done->fetch_assoc()):
?>
<div class="order-box approved">
    <b><?= htmlspecialchars($o['title']) ?></b><br>
    Кількість: <?= (int)$o['quantity'] ?><br>
    Статус: <b><?= $o['status'] ?></b>

    <form method="post" action="restock_action.php">
        <input type="hidden" name="id" value="<?= $o['id'] ?>">
        <button class="btn-link" name="delete"
            onclick="return confirm('Очистити заявку?')">🧹 Очистити</button>
    </form>
</div>
<?php endwhile; ?>

<?php endif; ?>

<?php if ($role === 'seller'): ?>

<h2>🧾 Продажі за сьогодні</h2>

<?php
$salesToday = $conn->query("
    SELECT b.title, SUM(s.quantity) qty
    FROM sales s
    JOIN books b ON b.id = s.book_id
    WHERE DATE(s.created_at) = CURDATE()
    GROUP BY s.book_id
    ORDER BY qty DESC
");

if ($salesToday->num_rows === 0) {
    echo "<p>Сьогодні продажів ще не було</p>";
}

while ($s = $salesToday->fetch_assoc()):
?>
<div class="order-box">
    <b><?= htmlspecialchars($s['title']) ?></b><br>
    Продано: <?= (int)$s['qty'] ?> шт.
</div>
<?php endwhile; ?>

<h2>🔥 Найкраще продаються</h2>

<?php
$top = $conn->query("
    SELECT b.title, SUM(s.quantity) total
    FROM sales s
    JOIN books b ON b.id = s.book_id
    GROUP BY s.book_id
    ORDER BY total DESC
    LIMIT 5
");

while ($t = $top->fetch_assoc()):
?>
<div class="order-box approved">
    ⭐ <?= htmlspecialchars($t['title']) ?> — <?= (int)$t['total'] ?> шт.
</div>
<?php endwhile; ?>

<h2>📦 Залишки на складі</h2>

<?php
$stock = $conn->query("SELECT title, stock FROM books ORDER BY stock ASC");
while ($b = $stock->fetch_assoc()):
?>
<div class="order-box">
    <b><?= htmlspecialchars($b['title']) ?></b><br>
    <?php if ($b['stock'] > 2): ?>
        <span style="color:green;">В наявності: <?= $b['stock'] ?></span>
    <?php elseif ($b['stock'] > 0): ?>
        <span style="color:orange;">Мало: <?= $b['stock'] ?></span>
    <?php else: ?>
        <span style="color:red;">Немає</span>
    <?php endif; ?>
</div>
<?php endwhile; ?>

<?php endif; ?>

<?php if ($role === 'content_manager'): ?>

<h2>📝 Панель контент-менеджера</h2>

<div class="form-box">
    <a class="btn" href="add_book.php">➕ Додати книгу</a>
    <a class="btn" href="add_author.php">➕ Додати автора</a>
    <a class="btn" href="add_genre.php">➕ Додати жанр</a>
</div>

<h3>⚠ Книги без опису</h3>

<?php
$noDescription = $conn->query("
    SELECT id, title
    FROM books
    WHERE description IS NULL OR description = ''
");

if ($noDescription->num_rows === 0) {
    echo "<p>Усі книги мають опис ✅</p>";
}

while ($b = $noDescription->fetch_assoc()):
?>
<div class="order-box">
    <b><?= htmlspecialchars($b['title']) ?></b><br>
    <a class="btn-link" href="edit_book.php?id=<?= $b['id'] ?>">
        ✏️ Додати / редагувати опис
    </a>
</div>
<?php endwhile; ?>

<h3>🖼 Книги без обкладинки</h3>

<?php
$noImage = $conn->query("
    SELECT id, title
    FROM books
    WHERE image IS NULL OR image = ''
");

if ($noImage->num_rows === 0) {
    echo "<p>Усі книги мають обкладинки ✅</p>";
}

while ($b = $noImage->fetch_assoc()):
?>
<div class="order-box">
    <b><?= htmlspecialchars($b['title']) ?></b><br>
    <a class="btn-link" href="edit_book.php?id=<?= $b['id'] ?>">
        🖼 Додати / змінити обкладинку
    </a>
</div>
<?php endwhile; ?>

<h3>📊 Статистика наповнення</h3>

<?php
$stats = $conn->query("
    SELECT
        SUM(description IS NULL OR description = '') AS no_desc,
        SUM(image IS NULL OR image = '') AS no_img,
        COUNT(*) AS total
    FROM books
");
$st = $stats->fetch_assoc();
?>

<div class="order-box approved">
    📚 Всього книг: <?= $st['total'] ?><br>
    📝 Без опису: <?= $st['no_desc'] ?><br>
    🖼 Без обкладинки: <?= $st['no_img'] ?>
</div>

<?php endif; ?>

<h2>🕒 Графік роботи</h2>

<?php
$schedule = $conn->prepare("
    SELECT day_of_week, start_time, end_time
    FROM work_schedule
    WHERE employee_id = ?
    ORDER BY id
");
$schedule->bind_param("i", $employee_id);
$schedule->execute();
$res = $schedule->get_result();

if ($res->num_rows === 0) {
    echo "<p>Графік не задано</p>";
}

while ($s = $res->fetch_assoc()):
?>
<div class="schedule-row">
    <?= htmlspecialchars($s['day_of_week']) ?> —
    <?= substr($s['start_time'],0,5) ?> –
    <?= substr($s['end_time'],0,5) ?>
</div>
<?php endwhile; ?>

</div>
</body>
</html>
