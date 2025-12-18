<?php
session_start();
require 'db.php';

$conn->query("
    UPDATE orders
    SET archived = 1
    WHERE status = 'approved'
");

header("Location: staff_panel.php");
exit;

