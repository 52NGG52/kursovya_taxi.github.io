<?php
session_start();
require_once 'data.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php?action=login");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$order_id = (int)$_GET['id'];
$orders = readData('orders');

$order = null;
foreach ($orders as $o) {
    if ($o['id'] == $order_id) {
        $order = $o;
        break;
    }
}

if (!$order) {
    header("Location: index.php");
    exit();
}

$driver = null;
if ($order['driver_id']) {
    $drivers = readData('drivers');
    foreach ($drivers as $d) {
        if ($d['id'] == $order['driver_id']) $driver = $d;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Активный заказ</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: linear-gradient(135deg, #f0f2f5 0%, #e0e5ec 100%); min-height: 100vh; }
        .header { background: linear-gradient(90deg, #ffaa00, #ffcc44); padding: 15px 0; }
        .container { max-width: 800px; margin: 0 auto; padding: 0 20px; }
        .header-content { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .logo { font-size: 24px; font-weight: bold; color: #1a1a2e; text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .nav a { color: #1a1a2e; text-decoration: none; margin-left: 20px; font-weight: 600; }
        .main { padding: 50px 0; }
        .order-card { background: white; border-radius: 25px; padding: 35px; box-shadow: 0 15px 35px rgba(0,0,0,0.15); animation: slideIn 0.5s ease; }
        .status { display: inline-flex; align-items: center; gap: 10px; padding: 10px 25px; border-radius: 50px; font-weight: bold; margin-bottom: 25px; font-size: 16px; }
        .status.searching { background: #fff3cd; color: #856404; }
        .status.driver_assigned { background: #d4edda; color: #155724; animation: pulse 1.5s infinite; }
        .route { margin: 20px 0; padding: 20px; background: #f8f9fa; border-radius: 15px; }
        .driver-info { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 25px; border-radius: 20px; margin: 25px 0; transition: transform 0.3s; }
        .driver-info:hover { transform: translateY(-5px); }
        .driver-info h3 { margin-bottom: 15px; }
        .btn-cancel { background: #dc3545; color: white; border: none; padding: 12px 25px; border-radius: 12px; cursor: pointer; font-size: 16px; transition: 0.3s; }
        .btn-cancel:hover { transform: scale(1.05); background: #c82333; }
        .btn-back { background: #6c757d; color: white; padding: 12px 25px; border-radius: 12px; text-decoration: none; display: inline-block; transition: 0.3s; }
        .btn-back:hover { transform: scale(1.05); background: #5a6268; }
        .footer { background: #1a1a2e; color: white; padding: 25px 0; margin-top: 50px; text-align: center; }
        .loader { display: inline-block; width: 20px; height: 20px; border: 3px solid #f3f3f3; border-top: 3px solid #ffaa00; border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.02); } }
        @media (max-width: 600px) { .order-card { padding: 20px; } }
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
            <div class="order-card">
                <div class="status <?php echo $order['status']; ?>">
                    <?php if($order['status'] == 'searching'): ?>
                        <div class="loader"></div> 🔍 Ищем ближайшего водителя...
                    <?php else: ?>
                        ✅ Водитель назначен! Машина уже в пути
                    <?php endif; ?>
                </div>
                
                <div class="route">
                    <h3>📍 Маршрут поездки</h3>
                    <p><strong>Откуда:</strong> <?php echo htmlspecialchars($order['from_address']); ?></p>
                    <p><strong>Куда:</strong> <?php echo htmlspecialchars($order['to_address']); ?></p>
                    <p><strong>💰 Тариф:</strong> <?php echo $order['tariff_name']; ?></p>
                    <p><strong>💵 Стоимость:</strong> <strong style="color:#ffaa00; font-size:20px;"><?php echo $order['price']; ?> ₽</strong></p>
                </div>
                
                <?php if($driver): ?>
                <div class="driver-info">
                    <h3>🚗 Информация о водителе</h3>
                    <p><strong>👤 Водитель:</strong> <?php echo htmlspecialchars($driver['full_name']); ?></p>
                    <p><strong>🚙 Автомобиль:</strong> <?php echo htmlspecialchars($driver['car_model']); ?></p>
                    <p><strong>🔢 Госномер:</strong> <?php echo htmlspecialchars($driver['car_number']); ?></p>
                    <p><strong>⭐ Рейтинг:</strong> <?php echo $driver['rating']; ?> / 5.0</p>
                </div>
                <?php else: ?>
                <div class="driver-info" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <h3>⏳ Ищем водителя</h3>
                    <p>Пожалуйста, подождите. Водитель скоро будет назначен.</p>
                    <div class="loader" style="border-top-color: white;"></div>
                </div>
                <?php endif; ?>
                
                <div style="display: flex; gap: 15px; margin-top: 20px; flex-wrap: wrap;">
                    <?php if($order['status'] == 'searching'): ?>
                    <form action="cancel_order.php" method="POST" style="display:inline;">
                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                        <button type="submit" class="btn-cancel" onclick="return confirm('Отменить заказ?')">❌ Отменить заказ</button>
                    </form>
                    <?php endif; ?>
                    <a href="index.php" class="btn-back">← На главную</a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <p>🚕 Служба Такси — ваш надежный помощник на дорогах</p>
        </div>
    </div>

    <script>
        let status = '<?php echo $order['status']; ?>';
        if (status === 'searching') {
            setTimeout(function() { location.reload(); }, 4000);
        } else if (status === 'driver_assigned') {
            setTimeout(function() { location.reload(); }, 10000);
        }
    </script>
</body>
</html>