<?php
if ($_SESSION['user_status'] != 'куратор' && $_SESSION['user_status'] != 'админ') {
    header('Location: index.php?page=login');
    exit;
}

$students = $pdo->query("SELECT id, name FROM students")->fetchAll();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $date = $_POST['date'];
    $reason = $_POST['reason'];
    $hours = $_POST['hours'];
    
    $date_int = (int)str_replace('-', '', $date);
    
    $stmt = $pdo->prepare("INSERT INTO posesh (id_stud, data, prichina, chasi) VALUES (?, ?, ?, ?)");
    if ($stmt->execute(array($student_id, $date_int, $reason, $hours))) {
        $message = 'Запись добавлена!';
        header('refresh:2;url=index.php?page=attendance');
    } else {
        $error = 'Ошибка при добавлении';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавление пропуска | Куратор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="logo">Куратор</div>
        <div class="nav">
            <a href="index.php?page=dashboard">Главная</a>
            <a href="index.php?page=attendance" class="active">Посещаемость</a>
        </div>
        <div class="user">
            <span class="user-name"> <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <a href="index.php?page=logout"><button class="logout-btn"><img class="icon-small" src="img/logout.svg" alt="Выйти"> Выйти</button></a>
        </div>
    </div>
    
    <div class="container">
        <div class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="index.php?page=dashboard"><img class="icon" src="img/students.svg" alt="Мои студенты"> <span>Мои студенты</span></a></li>
                <li><a href="index.php?page=students"><img class="icon" src="img/success.svg" alt="Успеваемость"> <span>Успеваемость</span></a></li>
                <li class="active"><a href="index.php?page=attendance"><img class="icon" src="img/attendance.svg" alt="Посещаемость"> <span>Посещаемость</span></a></li>
            </ul>
        </div>
        
        <div class="content">
            <div class="form-card">
                <div class="form-title">
                    <h2>Добавление записи о пропуске</h2>
                </div>
                <?php if($message): ?>
                    <div class="alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Студент</label>
                        <select name="student_id" required>
                            <option value="">Выберите студента</option>
                            <?php foreach($students as $s): ?>
                            <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Дата</label>
                        <input type="date" name="date" required>
                    </div>
                    <div class="form-group">
                        <label>Причина</label>
                        <select name="reason" required>
                            <option value="уважительная">Уважительная</option>
                            <option value="неуважительная">Неуважительная</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество часов</label>
                        <input type="number" name="hours" required min="1" max="8">
                    </div>
                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                        <a href="index.php?page=attendance" class="btn btn-outline">Отмена</a>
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