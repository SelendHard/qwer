<?php
require_once 'db.php';

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);
    
    if ($pass !== $confirm) {
        $error = 'Пароли не совпадают';
    } else {
        $stmt = $pdo->query("SELECT MAX(id_user) as max FROM students");
        $max = $stmt->fetch();
        $new_id_user = ($max['max'] ?? 2) + 1;
        
        $stmt = $pdo->prepare("INSERT INTO students (id_user, name, phone, `e-mail`, password) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$new_id_user, $name, $phone, $email, $pass])) {
            $msg = 'Регистрация успешна!';
            header('refresh:2;url=login.php');
        } else {
            $error = 'Ошибка при регистрации';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Регистрация | Куратор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: linear-gradient(135deg, #0B5E7E 0%, #1a7a9e 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div class="form-card">
        <h2 style="margin-bottom: 20px;">Регистрация студента</h2>
        <?php if($msg): ?>
            <p style="color: green; margin-bottom: 15px;"><?= htmlspecialchars($msg) ?></p>
        <?php endif; ?>
        <?php if($error): ?>
            <p style="color: red; margin-bottom: 15px;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>ФИО</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Телефон</label>
                <input type="text" name="phone" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Подтверждение</label>
                <input type="password" name="confirm" required>
            </div>
            <button type="submit" class="btn btn-blue" style="width: 100%; padding: 12px;">Зарегистрироваться</button>
        </form>
        <div style="margin-top: 20px; text-align: center;">
            Уже есть аккаунт? <a href="login.php" style="color: #0B5E7E;">Войти</a>
        </div>
    </div>
</body>
</html>