<?php
if ($_SESSION['user_status'] != 'куратор' && $_SESSION['user_status'] != 'админ') {
    header('Location: index.php?page=login');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    
    if (empty($name) || empty($email)) {
        $error = 'Заполните все поля';
    } else {
        // Проверка на существование email
        $stmt = $pdo->prepare("SELECT * FROM students WHERE `e-mail` = ?");
        $stmt->execute(array($email));
        if ($stmt->fetch()) {
            $error = 'Студент с таким email уже существует';
        } else {
            // Автоматическая генерация телефона и пароля
            $stmt = $pdo->query("SELECT MAX(id_user) as max FROM students");
            $max = $stmt->fetch();
            $new_id_user = ($max['max'] ? $max['max'] : 2) + 1;
            
            // Генерация телефона по умолчанию
            $phone = '7' . rand(9000000000, 9999999999);
            
            // Генерация пароля (первые 8 букв email или 123456)
            $password = '123456';
            
            $stmt = $pdo->prepare("INSERT INTO students (id_user, name, phone, `e-mail`, password) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute(array($new_id_user, $name, $phone, $email, $password))) {
                $message = 'Студент успешно добавлен! Пароль: ' . $password;
                header('refresh:2;url=index.php?page=students');
            } else {
                $error = 'Ошибка при добавлении';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавление студента | Куратор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="logo">Куратор</div>
        <div class="nav">
            <a href="index.php?page=dashboard">Главная</a>
            <a href="index.php?page=students" class="active">Студенты</a>
        </div>
        <div class="user">
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <a href="index.php?page=logout"><button class="logout-btn"><img class="icon-small" src="img/logout.svg" alt="Выйти"> Выйти</button></a>
        </div>
    </div>
    
    <div class="container">
        <div class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="index.php?page=dashboard"><img class="icon" src="img/students.svg" alt="Мои студенты"> <span>Мои студенты</span></a></li>
                <li class="active"><a href="index.php?page=students"><img class="icon" src="img/success.svg" alt="Успеваемость"> <span>Успеваемость</span></a></li>
                <li><a href="index.php?page=attendance"><img class="icon" src="img/attendance.svg" alt="Посещаемость"> <span>Посещаемость</span></a></li>
            </ul>
        </div>
        
        <div class="content">
            <div class="form-card">
                <div class="form-title">
                    <h2>Добавление студента</h2>
                    <p>Заполните обязательные поля</p>
                </div>
                <?php if($message): ?>
                    <div class="alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>ФИО <span style="color: #e74c3c;">*</span></label>
                        <input type="text" name="name" required placeholder="Иванов Иван Иванович">
                    </div>
                    <div class="form-group">
                        <label>Email <span style="color: #e74c3c;">*</span></label>
                        <input type="email" name="email" required placeholder="student@mail.ru">
                    </div>
                    <div class="alert-info" style="background: #e3f2fd; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 13px;">
                        <strong>ℹ️ Информация:</strong><br>
                        Телефон и пароль будут сгенерированы автоматически.<br>
                        Пароль по умолчанию: <strong>123456</strong>
                    </div>
                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                        <a href="index.php?page=students" class="btn btn-outline">Отмена</a>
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