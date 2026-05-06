<?php
if ($_SESSION['user_status'] != 'куратор' && $_SESSION['user_status'] != 'админ') {
    header('Location: index.php?page=login');
    exit;
}

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute(array($id));
$student = $stmt->fetch();

if (!$student) {
    header('Location: index.php?page=students');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    $stmt = $pdo->prepare("UPDATE students SET name = ?, `e-mail` = ?, phone = ? WHERE id = ?");
    if ($stmt->execute(array($name, $email, $phone, $id))) {
        $message = 'Данные обновлены!';
        header('refresh:2;url=index.php?page=students');
    } else {
        $error = 'Ошибка при обновлении';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование | Куратор</title>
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
            <span class="user-name"><img class="icon" src="img/user.svg" alt="Профиль"> <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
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
                    <h2>Редактирование студента</h2>
                </div>
                <?php if($message): ?>
                    <div class="alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>ФИО</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($student['e-mail']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Телефон</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>" required>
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