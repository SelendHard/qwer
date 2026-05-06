<?php
// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    
    if ($new_pass !== $confirm_pass) {
        $error = 'Новый пароль и подтверждение не совпадают';
    } else {
        // Определяем, кто меняет пароль (студент или сотрудник)
        if ($_SESSION['user_status'] == 'студент') {
            $user_id = $_SESSION['student_id'];
            $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ? AND password = ?");
            $stmt->execute(array($user_id, $old_pass));
            
            if ($stmt->fetch()) {
                $update = $pdo->prepare("UPDATE students SET password = ? WHERE id = ?");
                $update->execute(array($new_pass, $user_id));
                $message = 'Пароль успешно изменён!';
            } else {
                $error = 'Неверный старый пароль';
            }
        } else {
            $user_id = $_SESSION['user_id'];
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND password = ?");
            $stmt->execute(array($user_id, $old_pass));
            
            if ($stmt->fetch()) {
                $update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $update->execute(array($new_pass, $user_id));
                $message = 'Пароль успешно изменён!';
            } else {
                $error = 'Неверный старый пароль';
            }
        }
    }
}

// Определяем страницу для возврата
$back_page = ($_SESSION['user_status'] == 'студент') ? 'profile' : 'dashboard';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Настройки | Куратор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="logo">Куратор</div>
        <div class="nav">
            <a href="index.php?page=<?php echo $back_page; ?>">Главная</a>
            <a href="index.php?page=settings" class="active">Настройки</a>
        </div>
        <div class="user">
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <a href="index.php?page=logout"><button class="logout-btn"><img class="icon-small" src="img/logout.svg" alt="Выйти"> Выйти</button></a>
        </div>
    </div>
    
    <div class="container">
        <div class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="index.php?page=<?php echo $back_page; ?>"><img class="icon" src="img/home.svg" alt="Главная"> <span>Главная</span></a></li>
                <li class="active"><a href="index.php?page=settings"><img class="icon" src="img/settings.svg" alt="Настройки"> <span>Настройки</span></a></li>
            </ul>
        </div>
        
        <div class="content">
            <div class="form-card" style="max-width: 500px; margin: 0;">
                <div class="form-title">
                    <h2>Смена пароля</h2>
                    <p>Измените пароль для входа в систему</p>
                </div>
                <?php if($message): ?>
                    <div class="alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Старый пароль</label>
                        <input type="password" name="old_password" required>
                    </div>
                    <div class="form-group">
                        <label>Новый пароль</label>
                        <input type="password" name="new_password" required>
                    </div>
                    <div class="form-group">
                        <label>Подтверждение пароля</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">Сменить пароль</button>
                        <a href="index.php?page=<?php echo $back_page; ?>" class="btn btn-outline">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <div>© 2026 Информационная система «Куратор»</div>
        <div class="footer-links">
            <a href="mailto:support@kurator.ru">support@kurator.ru</a>
            <a href="#">Документация</a>
            <a href="tel:+74951234567">+7 (495) 123-45-67</a>
        </div>
    </div>
</body>
</html>