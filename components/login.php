<?php
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_status'] == 'админ') {
        header('Location: index.php?page=admin');
    } elseif ($_SESSION['user_status'] == 'куратор') {
        header('Location: index.php?page=dashboard');
    } else {
        header('Location: index.php?page=profile');
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE `e-mail` = ? AND password = ?");
    $stmt->execute(array($email, $pass));
    $user = $stmt->fetch();
    
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_status'] = $user['status'];
        
        if ($user['status'] == 'админ') {
            header('Location: index.php?page=admin');
        } else {
            header('Location: index.php?page=dashboard');
        }
        exit;
    }
    
    $stmt = $pdo->prepare("SELECT * FROM students WHERE `e-mail` = ? AND password = ?");
    $stmt->execute(array($email, $pass));
    $student = $stmt->fetch();
    
    if ($student) {
        $_SESSION['user_id'] = $student['id'];
        $_SESSION['user_name'] = $student['name'];
        $_SESSION['user_status'] = 'студент';
        $_SESSION['student_id'] = $student['id'];
        header('Location: index.php?page=profile');
        exit;
    }
    
    $error = 'Неверный логин или пароль';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация | Куратор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <div class="form-card">
        <div class="form-title">
            <h1 style="color: #0B5E7E;">Куратор</h1>
            <p>Вход в информационную систему</p>
        </div>
        <?php if($error): ?>
            <p style="color: #e74c3c; text-align: center;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Логин</label>
                <input type="email" name="email" required placeholder="email@example.ru">
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Войти</button>
        </form>
    </div>
</body>
</html>