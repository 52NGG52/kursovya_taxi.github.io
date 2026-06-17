<?php
session_start();
require_once 'data.php';

$action = $_GET['action'] ?? 'login';

// РЕГИСТРАЦИЯ
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'register') {
    $login = $_POST['login'];
    $password = md5($_POST['password']);
    $phone = $_POST['phone'];
    $full_name = $_POST['full_name'];
    
    $users = readData('users');
    $login_exists = false;
    foreach ($users as $user) {
        if ($user['login'] == $login) $login_exists = true;
    }
    
    if (!$login_exists) {
        $user_id = getNextId('user');
        $users[] = ['id' => $user_id, 'login' => $login, 'password' => $password, 'phone' => $phone, 'role' => 'client'];
        writeData('users', $users);
        
        $clients = readData('clients');
        $clients[] = ['id' => $user_id, 'full_name' => $full_name, 'bonus_balance' => 0];
        writeData('clients', $clients);
        
        $success = "Регистрация успешна! Теперь войдите.";
        $action = 'login';
    } else {
        $error = "Логин уже занят";
    }
}

// ВХОД
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'login') {
    $login = $_POST['login'];
    $password = md5($_POST['password']);
    
    $users = readData('users');
    foreach ($users as $user) {
        if ($user['login'] == $login && $user['password'] == $password) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit();
        }
    }
    $error = "Неверный логин или пароль";
}

// ВЫХОД
if ($action == 'logout') {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo $action == 'login' ? 'Вход' : 'Регистрация'; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .form-card { background: white; padding: 40px; border-radius: 15px; width: 400px; }
        h1 { text-align: center; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; }
        button { width: 100%; padding: 12px; background: #ffaa00; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; }
        .error { color: red; text-align: center; margin-bottom: 15px; }
        .success { color: green; text-align: center; margin-bottom: 15px; }
        .link { text-align: center; margin-top: 15px; }
        a { color: #ffaa00; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-card">
        <h1><?php echo $action == 'login' ? '🚕 Вход' : '🚕 Регистрация'; ?></h1>
        <?php if(isset($error)) echo '<div class="error">'.$error.'</div>'; ?>
        <?php if(isset($success)) echo '<div class="success">'.$success.'</div>'; ?>
        
        <?php if($action == 'login'): ?>
        <form method="POST" action="?action=login">
            <input type="text" name="login" placeholder="Логин" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit">Войти</button>
        </form>
        <div class="link"><a href="?action=register">Нет аккаунта? Зарегистрироваться</a></div>
        <?php else: ?>
        <form method="POST" action="?action=register">
            <input type="text" name="full_name" placeholder="Ваше ФИО" required>
            <input type="text" name="login" placeholder="Логин" required>
            <input type="tel" name="phone" placeholder="Телефон" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit">Зарегистрироваться</button>
        </form>
        <div class="link"><a href="?action=login">Уже есть аккаунт? Войти</a></div>
        <?php endif; ?>
    </div>
</body>
</html>