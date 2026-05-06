<?php
if ($_SESSION['user_status'] != 'студент') {
    header('Location: index.php?page=login');
    exit;
}

$student_id = $_SESSION['student_id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute(array($student_id));
$student = $stmt->fetch();

$stmt = $pdo->prepare("SELECT u.*, d.name as dis, a.vid as att_type FROM uspev u JOIN dis d ON u.id_dis = d.id JOIN att a ON u.id_att = a.id WHERE u.id_stud = ?");
$stmt->execute(array($student_id));
$grades = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT * FROM posesh WHERE id_stud = ? ORDER BY data DESC");
$stmt->execute(array($student_id));
$attendance = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT AVG(ocenka) as avg FROM uspev WHERE id_stud = ?");
$stmt->execute(array($student_id));
$avg = $stmt->fetch();
$avg_score = $avg && $avg['avg'] ? round($avg['avg'], 1) : '-';

$total_hours = 0;
foreach ($attendance as $a) {
    $total_hours += $a['chasi'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой профиль | Куратор</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .grade-badge {
            display: inline-block;
            background: #e8f8f5;
            padding: 4px 12px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 13px;
            color: #0B5E7E;
        }
        .attendance-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 30px;
            font-weight: 500;
            font-size: 12px;
        }
        .attendance-good {
            background: #e6f4ea;
            color: #27ae60;
        }
        .attendance-bad {
            background: #fee8e7;
            color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Куратор</div>
        <div class="nav">
            <a href="index.php?page=profile" class="active">Главная</a>
            <a href="index.php?page=settings">Настройки</a>
        </div>
        <div class="user">
            <span class="user-name"><?php echo htmlspecialchars($student['name']); ?></span>
            <a href="index.php?page=logout"><button class="logout-btn"><img class="icon-small" src="img/logout.svg" alt="Выйти"> Выйти</button></a>
        </div>
    </div>
    
    <div class="container">
        <div class="sidebar">
            <ul class="sidebar-menu">
                <li class="active"><a href="index.php?page=profile"><img class="icon" src="img/home.svg" alt="Главная"> <span>Главная</span></a></li>
                <li><a href="index.php?page=settings"><img class="icon" src="img/settings.svg" alt="Настройки"> <span>Настройки</span></a></li>
            </ul>
        </div>
        
        <div class="content">
            <h1>Добро пожаловать, <?php echo htmlspecialchars($student['name']); ?>!</h1>
            
            <div class="stats-cards">
                <div class="stat-card">
                    <h4>Средний балл</h4>
                    <div class="number"><?php echo $avg_score; ?></div>
                </div>
                <div class="stat-card">
                    <h4>Всего пропусков (ч)</h4>
                    <div class="number"><?php echo $total_hours; ?></div>
                </div>
                <div class="stat-card">
                    <h4>Количество пропусков</h4>
                    <div class="number"><?php echo count($attendance); ?></div>
                </div>
            </div>
            
            <h3 style="margin: 30px 0 15px;">Моя успеваемость</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Дисциплина</th>
                            <th>Аттестация</th>
                            <th>Оценка</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($grades) > 0): ?>
                            <?php foreach($grades as $g): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($g['dis']); ?></td>
                                <td><?php echo htmlspecialchars($g['att_type']); ?></td>
                                <td><span class="grade-badge"><?php echo $g['ocenka']; ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" style="text-align: center;">Нет данных об успеваемости</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <h3 style="margin: 30px 0 15px;">Моя посещаемость</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Причина</th>
                            <th>Часы</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($attendance) > 0): ?>
                            <?php foreach($attendance as $a): ?>
                            <tr>
                                <td><?php echo $a['data']; ?></td>
                                <td>
                                    <span class="attendance-badge <?php echo $a['prichina'] == 'уважительная' ? 'attendance-good' : 'attendance-bad'; ?>">
                                        <?php echo htmlspecialchars($a['prichina']); ?>
                                    </span>
                                 </div>
                                <td><?php echo $a['chasi']; ?> ч</td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" style="text-align: center;">Нет пропусков</td></tr>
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