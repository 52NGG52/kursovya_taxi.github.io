<?php
session_start();
require_once 'data.php';

// ЕСЛИ НЕ АВТОРИЗОВАН - ПЕРЕБРАСЫВАЕМ НА ВХОД
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php?action=login");
    exit();
}

$tariffs = readData('tariffs');
$drivers = readData('drivers');

// Считаем свободных водителей
$free_drivers = 0;
foreach ($drivers as $driver) {
    if ($driver['is_online']) $free_drivers++;
}

// Получаем данные пользователя
$users = readData('users');
$current_user = null;
foreach ($users as $u) {
    if ($u['id'] == $_SESSION['user_id']) $current_user = $u;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Служба такси</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: linear-gradient(135deg, #f0f2f5 0%, #e0e5ec 100%); min-height: 100vh; }
        .header { background: linear-gradient(90deg, #ffaa00, #ffcc44); padding: 15px 0; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .container { max-width: 800px; margin: 0 auto; padding: 0 20px; }
        .header-content { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .logo { font-size: 28px; font-weight: bold; color: #1a1a2e; display: flex; align-items: center; gap: 8px; }
        .nav a { color: #1a1a2e; text-decoration: none; margin-left: 20px; font-weight: 600; transition: 0.3s; }
        .nav a:hover { color: #fff; }
        .main { padding: 50px 0; }
        .slogan { text-align: center; margin-bottom: 30px; animation: fadeIn 0.8s ease; }
        .slogan h1 { font-size: 36px; color: #1a1a2e; margin-bottom: 10px; }
        .slogan p { font-size: 18px; color: #555; }
        .stats { background: white; border-radius: 15px; padding: 20px; text-align: center; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .stats:hover { transform: translateY(-3px); }
        .stats span { font-size: 32px; font-weight: bold; color: #ffaa00; display: inline-block; animation: pulse 2s infinite; }
        .form-card { background: white; border-radius: 20px; padding: 35px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); transition: transform 0.3s; }
        .form-card:hover { transform: translateY(-5px); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        .form-group input, .form-group select { width: 100%; padding: 14px; border: 2px solid #ddd; border-radius: 12px; font-size: 16px; transition: 0.3s; }
        .form-group input:focus, .form-group select:focus { border-color: #ffaa00; outline: none; }
        .btn { width: 100%; padding: 15px; background: linear-gradient(90deg, #ffaa00, #ffcc44); border: none; border-radius: 12px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(255,170,0,0.3); }
        .user-greeting { background: #fff3e0; border-radius: 12px; padding: 12px 20px; margin-bottom: 25px; text-align: center; }
        .footer { background: #1a1a2e; color: white; padding: 25px 0; margin-top: 50px; text-align: center; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        @media (max-width: 600px) { .header-content { flex-direction: column; } .nav a { margin: 0 10px; } .slogan h1 { font-size: 26px; } }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">🚕 Служба Такси</div>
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
            <div class="user-greeting">
                👋 Здравствуйте, <strong><?php echo htmlspecialchars($current_user['login'] ?? 'Пользователь'); ?></strong>! Рады видеть вас снова.
            </div>

            <div class="slogan">
                <h1>🚕 Быстрая подача автомобиля</h1>
                <p>Прозрачные тарифы | Профессиональные водители | Онлайн-отслеживание</p>
            </div>

            <div class="stats">
                🚗 Свободных автомобилей прямо сейчас: <span><?php echo $free_drivers; ?></span>
            </div>

            <div class="form-card">
                <h2 style="margin-bottom: 25px; text-align: center;">📝 Заказать такси</h2>
                <form action="create_order.php" method="POST">
                    <div class="form-group">
                        <label>📍 Откуда</label>
                        <input type="text" name="from_address" placeholder="Например: ул. Ленина, д.10" required>
                    </div>
                    <div class="form-group">
                        <label>📍 Куда</label>
                        <input type="text" name="to_address" placeholder="Например: пр. Победы, д.25" required>
                    </div>
                    <div class="form-group">
                        <label>🚙 Тариф</label>
                        <select name="tariff_id">
                            <?php foreach($tariffs as $tariff): ?>
                                <option value="<?php echo $tariff['id']; ?>">
                                    <?php echo $tariff['name']; ?> — от <?php echo $tariff['min_price']; ?> ₽
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn">🚖 Заказать автомобиль</button>
                </form>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <p>📞 Техподдержка: 8-800-123-45-67 | 📧 support@taxi.ru</p>
            <p>© 2025 Служба Такси — Быстро, удобно, безопасно</p>
        </div>
    </div>
</body>
</html>