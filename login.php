<?php
session_start();
require 'db.php';

$accounts = [
    'admin1'    => ['password' => 'admin123', 'role' => 'admin',          'employee_id' => 1],
    'manager1'  => ['password' => '12345',    'role' => 'manager',        'employee_id' => 2],
    'seller1'   => ['password' => '12345',    'role' => 'seller',         'employee_id' => 3],
    'content1'  => ['password' => '12345',    'role' => 'content_manager','employee_id' => 4],
];

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (isset($accounts[$username]) && $accounts[$username]['password'] === $password) {
        $acc = $accounts[$username];

        $emp_id = (int)$acc['employee_id'];
        $res = $conn->query("SELECT * FROM employees WHERE id = $emp_id LIMIT 1");
        $emp = $res ? $res->fetch_assoc() : null;

        $_SESSION['staff'] = [
            'username'   => $username,
            'role'       => $acc['role'],
            'employee_id'=> $emp_id,
            'first_name' => $emp['first_name']  ?? '',
            'last_name'  => $emp['last_name']   ?? '',
            'patronymic' => $emp['patronymic']  ?? '',
            'position'   => $emp['position']    ?? '',
        ];
        $_SESSION['user'] = $_SESSION['staff'];

        header("Location: staff_panel.php");
        exit;
    } else {
        $message = "Невірний логін або пароль.";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід для працівників</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">📚 Бібліотека</div>
    <div>
        <a href="index.php">Головна</a>
    </div>
</nav>

<div class="container">
    <h1 class="page-title">Вхід для працівників</h1>

    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <div class="form-box">
        <form method="post">
            <label>Логін</label>
            <input type="text" name="username" required>

            <label>Пароль</label>
            <input type="password" name="password" required>

            <button class="btn" type="submit">Увійти</button>
        </form>
    </div>
</div>

</body>
</html>
