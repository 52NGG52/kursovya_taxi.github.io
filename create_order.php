<?php
session_start();
require_once 'data.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php?action=login");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.php");
    exit();
}

$from_address = $_POST['from_address'];
$to_address = $_POST['to_address'];
$tariff_id = (int)$_POST['tariff_id'];

// Получаем тариф
$tariffs = readData('tariffs');
$tariff = null;
foreach ($tariffs as $t) {
    if ($t['id'] == $tariff_id) $tariff = $t;
}

$client_id = $_SESSION['user_id'];

// Получаем всех свободных водителей
$drivers = readData('drivers');
$free_drivers = [];
foreach ($drivers as $driver) {
    if ($driver['is_online']) {
        $free_drivers[] = $driver;
    }
}

// Выбираем случайного водителя
$driver_id = null;
if (!empty($free_drivers)) {
    $random_driver = $free_drivers[array_rand($free_drivers)];
    $driver_id = $random_driver['id'];
}

// Создаем заказ
$order_id = getNextId('order');
$orders = readData('orders');
$orders[] = [
    'id' => $order_id,
    'client_id' => $client_id,
    'driver_id' => $driver_id,
    'tariff_id' => $tariff_id,
    'tariff_name' => $tariff['name'],
    'from_address' => $from_address,
    'to_address' => $to_address,
    'price' => $tariff['min_price'],
    'status' => $driver_id ? 'driver_assigned' : 'searching',
    'created_at' => date('Y-m-d H:i:s')
];
writeData('orders', $orders);

header("Location: active_order.php?id=" . $order_id);
exit();
?>