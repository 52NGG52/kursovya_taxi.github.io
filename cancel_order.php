<?php
session_start();
require_once 'data.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php?action=login");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'])) {
    $order_id = (int)$_POST['order_id'];
    
    $orders = readData('orders');
    foreach ($orders as $key => $order) {
        if ($order['id'] == $order_id && $order['status'] == 'searching') {
            $orders[$key]['status'] = 'cancelled';
            break;
        }
    }
    writeData('orders', $orders);
    
    header("Location: profile.php");
    exit();
}

header("Location: index.php");
exit();
?>