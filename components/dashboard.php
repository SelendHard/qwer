<?php
if ($_SESSION['user_status'] != 'куратор') {
    header('Location: index.php?page=login');
    exit;
}

$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM students");
$row = $stmt->fetch();
$students_count = $row ? $row['cnt'] : 0;

$stmt = $pdo->query("SELECT AVG(ocenka) as avg FROM uspev");
$row = $stmt->fetch();
$avg_score = $row ? round($row['avg'], 1) : 0;

$stmt = $pdo->query("SELECT SUM(chasi) as total FROM posesh");
$row = $stmt->fetch();
$total_misses = $row ? $row['total'] : 0;

$events = array();

$stmt = $pdo->query("SELECT p.*, s.name FROM posesh p JOIN students s ON p.id_stud = s.id ORDER BY p.data DESC LIMIT 5");
while ($row = $stmt->fetch()) {
    $events[] = array(
        'date' => $row['data'],
        'type' => 'Посещаемость',
        'desc' => $row['prichina'] . ' (' . $row['chasi'] . ' ч)',
        'student' => $row['name']
    );
}

$stmt = $pdo->query("SELECT u.*, s.name, d.name as dis FROM uspev u JOIN students s ON u.id_stud = s.id JOIN dis d ON u.id_dis = d.id ORDER BY u.id DESC LIMIT 3");
while ($row = $stmt->fetch()) {
    $events[] = array(
        'date' => '-',
        'type' => 'Успеваемость',
        'desc' => $row['dis'] . ' - ' . $row['ocenka'],
        'student' => $row['name']
    );
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Куратор | Главная</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="logo">Куратор</div>
        <div class="nav">
            <a href="index.php?page=dashboard" class="active">Главная</a>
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
                <li class="active"><a href="index.php?page=dashboard"><img class="icon" src="img/students.svg" alt="Мои студенты"> <span>Мои студенты</span></a></li>
                <li><a href="index.php?page=students"><img class="icon" src="img/success.svg" alt="Успеваемость"> <span>Успеваемость</span></a></li>
                <li><a href="index.php?page=attendance"><img class="icon" src="img/attendance.svg" alt="Посещаемость"> <span>Посещаемость</span></a></li>
                <li><a href="index.php?page=reports"><img class="icon" src="img/stats.svg" alt="Статистика"> <span>Статистика</span></a></li>
            </ul>
        </div>
        
        <div class="content">
            <h1>Добро пожаловать, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            
            <div class="stats-cards">
                <div class="stat-card">
                    <h4>Всего студентов</h4>
                    <div class="number"><?php echo $students_count; ?></div>
                </div>
                <div class="stat-card">
                    <h4>Активных групп</h4>
                    <div class="number">2</div>
                </div>
                <div class="stat-card">
                    <h4>Средний балл</h4>
                    <div class="number"><?php echo $avg_score; ?></div>
                </div>
                <div class="stat-card">
                    <h4>Всего пропусков (ч)</h4>
                    <div class="number"><?php echo $total_misses; ?></div>
                </div>
            </div>
            
            <div class="btn-group">
                <a href="index.php?page=add_student" class="btn btn-primary"><img class="icon-small" src="img/add.svg" alt="Добавить"> Добавить студента</a>
                <a href="index.php?page=add_attendance" class="btn btn-outline"><img class="icon-small" src="img/add.svg" alt="Добавить"> Добавить пропуск</a>
                <a href="index.php?page=reports" class="btn btn-outline"><img class="icon-small" src="img/export.svg" alt="Экспорт"> Экспорт отчётов</a>
            </div>
            
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr><th>Дата</th><th>Тип</th><th>Описание</th><th>Студент</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($events as $e): ?>
                        <tr>
                            <td><?php echo $e['date']; ?></td>
                            <td><span class="badge badge-success"><?php echo $e['type']; ?></span></td>
                            <td><?php echo htmlspecialchars($e['desc']); ?></td>
                            <td><?php echo htmlspecialchars($e['student']); ?></td>
                        </tr>
                        <?php endforeach; ?>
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