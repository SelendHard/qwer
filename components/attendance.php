<?php
if ($_SESSION['user_status'] != 'куратор' && $_SESSION['user_status'] != 'админ') {
    header('Location: index.php?page=login');
    exit;
}

$attendance = $pdo->query("SELECT p.*, s.name FROM posesh p JOIN students s ON p.id_stud = s.id ORDER BY p.data DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Куратор | Посещаемость</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="logo">Куратор</div>
        <div class="nav">
            <a href="index.php?page=dashboard">Главная</a>
            <a href="index.php?page=students">Студенты</a>
            <a href="index.php?page=groups">Группы</a>
            <a href="index.php?page=reports">Отчёты</a>
            <a href="index.php?page=settings">Настройки</a>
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
                <li><a href="index.php?page=students"><img class="icon" src="img/success.svg" alt="Успеваемость"> <span>Успеваемость</span></a></li>
                <li class="active"><a href="index.php?page=attendance"><img class="icon" src="img/attendance.svg" alt="Посещаемость"> <span>Посещаемость</span></a></li>
                <li><a href="index.php?page=reports"><img class="icon" src="img/stats.svg" alt="Статистика"> <span>Статистика</span></a></li>
            </ul>
        </div>
        
        <div class="content">
            <h2>Посещаемость студентов</h2>
            
            <div class="btn-group">
                <a href="index.php?page=add_attendance" class="btn btn-primary"><img class="icon-small" src="img/add.svg" alt="Добавить"> Добавить запись</a>
            </div>
            
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr><th>Студент</th><th>Дата</th><th>Причина</th><th>Часы</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($attendance as $a): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($a['name']); ?></td>
                            <td><?php echo $a['data']; ?></td>
                            <td><?php echo htmlspecialchars($a['prichina']); ?></td>
                            <td><?php echo $a['chasi']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($attendance)): ?>
                        <tr><td colspan="4">Нет записей о посещаемости</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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