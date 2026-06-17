<?php
session_start();
require_once 'data.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php?action=login");
    exit();
}

$user_id = $_SESSION['user_id'];

// Получаем данные клиента
$clients = readData('clients');
$client = null;
foreach ($clients as $c) {
    if ($c['id'] == $user_id) $client = $c;
}

// Получаем телефон пользователя
$users = readData('users');
$user = null;
foreach ($users as $u) {
    if ($u['id'] == $user_id) $user = $u;
}

// Получаем заказы клиента
$orders = readData('orders');
$user_orders = [];
foreach ($orders as $order) {
    if ($order['client_id'] == $user_id) {
        $user_orders[] = $order;
    }
}
$user_orders = array_reverse($user_orders);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .header { background: #ffaa00; padding: 15px 0; }
        .container { max-width: 1000px; margin: 0 auto; padding: 0 20px; }
        .header-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: bold; color: #1a1a2e; text-decoration: none; }
        .nav a { color: #1a1a2e; text-decoration: none; margin-left: 15px; }
        .main { padding: 40px 0; }
        .profile-card { background: white; border-radius: 15px; padding: 25px; margin-bottom: 30px; }
        .btn-new { background: #ffaa00; padding: 10px 20px; border-radius: 8px; text-decoration: none; color: #1a1a2e; font-weight: bold; display: inline-block; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 15px; overflow: hidden; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #ffaa00; }
        .footer { background: #1a1a2e; color: white; padding: 20px 0; margin-top: 40px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">🚕 Служба Такси</a>
                <div class="nav">
                    <a href="index.php">Главная</a>
                    <a href="profile.php">Личный кабинет</a>
                    <a href="auth.php?action=logout">Выход</a>
                </div>
            </div>
        </div>
    </div>

    <div class="main">
        <div class="container">
            <div class="profile-card">
                <h2>👤 Личный кабинет</h2>
                <p><strong>ФИО:</strong> <?php echo htmlspecialchars($client['full_name'] ?? 'Гость'); ?></p>
                <p><strong>Телефон:</strong> <?php echo htmlspecialchars($user['phone'] ?? ''); ?></p>
            </div>
            
            <a href="index.php" class="btn-new">🚕 Новый заказ</a>
            
            <h3>📋 История поездок</h3>
            <?php if(empty($user_orders)): ?>
                <p style="background:white; padding:20px; text-align:center;">У вас пока нет заказов</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr><th>Дата</th><th>Откуда</th><th>Куда</th><th>Тариф</th><th>Статус</th><th>Стоимость</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($user_orders as $order): ?>
                        <tr>
                            <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                            <td><?php echo htmlspecialchars($order['from_address']); ?></td>
                            <td><?php echo htmlspecialchars($order['to_address']); ?></td>
                            <td><?php echo $order['tariff_name']; ?></td>
                            <td><?php echo $order['status'] == 'searching' ? 'Поиск' : 'Назначен'; ?></td>
                            <td><?php echo $order['price']; ?> ₽</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>