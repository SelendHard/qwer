<?php
if ($_SESSION['user_status'] != 'куратор' && $_SESSION['user_status'] != 'админ') {
    header('Location: index.php?page=login');
    exit;
}

if (isset($_GET['export']) && $_GET['export'] == 'students') {
    $stmt = $pdo->query("SELECT id, name, `e-mail` as email, phone FROM students");
    $data = $stmt->fetchAll();
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="students_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($output, array('ID', 'ФИО', 'Email', 'Телефон'));
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

// Общее количество студентов
$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM students");
$students_count = $stmt->fetch()['cnt'];

// Количество записей о пропусках
$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM posesh");
$attendance_count = $stmt->fetch()['cnt'];

// Всего пропущено часов
$stmt = $pdo->query("SELECT SUM(chasi) as total FROM posesh");
$total_hours = $stmt->fetch()['total'];

// Статистика пропусков по причинам
$stmt = $pdo->query("SELECT prichina, COUNT(*) as cnt, SUM(chasi) as hours FROM posesh GROUP BY prichina");
$reasons = $stmt->fetchAll();

// Средний балл по каждому студенту
$stmt = $pdo->query("
    SELECT s.id, s.name, AVG(u.ocenka) as avg_grade 
    FROM students s 
    LEFT JOIN uspev u ON s.id = u.id_stud 
    GROUP BY s.id 
    ORDER BY avg_grade DESC
");
$avg_grades = $stmt->fetchAll();

// Общий средний балл по всем студентам
$stmt = $pdo->query("SELECT AVG(ocenka) as total_avg FROM uspev");
$total_avg = $stmt->fetch();
$total_avg_score = $total_avg && $total_avg['total_avg'] ? round($total_avg['total_avg'], 1) : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Куратор | Отчёты</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="logo">Куратор</div>
        <div class="nav">
            <a href="index.php?page=dashboard">Главная</a>
            <a href="index.php?page=students">Студенты</a>
            <a href="index.php?page=groups">Группы</a>
            <a href="index.php?page=reports" class="active">Отчёты</a>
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
                <li><a href="index.php?page=attendance"><img class="icon" src="img/attendance.svg" alt="Посещаемость"> <span>Посещаемость</span></a></li>
                <li class="active"><a href="index.php?page=reports"><img class="icon" src="img/stats.svg" alt="Статистика"> <span>Статистика</span></a></li>
            </ul>
        </div>
        
        <div class="content">
            <h2>Отчёты и статистика</h2>
            
            <div class="stats-cards">
                <div class="stat-card">
                    <h4>Всего студентов</h4>
                    <div class="number"><?php echo $students_count; ?></div>
                </div>
                <div class="stat-card">
                    <h4>Записей о пропусках</h4>
                    <div class="number"><?php echo $attendance_count; ?></div>
                </div>
                <div class="stat-card">
                    <h4>Всего пропущено часов</h4>
                    <div class="number"><?php echo $total_hours ? $total_hours : 0; ?></div>
                </div>
                <div class="stat-card">
                    <h4>Общий средний балл</h4>
                    <div class="number"><?php echo $total_avg_score; ?></div>
                </div>
            </div>
            
            <div class="btn-group">
                <a href="?page=reports&export=students" class="btn btn-primary"><img class="icon-small" src="img/export.svg" alt="Экспорт"> Экспорт студентов (CSV)</a>
                <button class="btn btn-outline" onclick="window.print()"><img class="icon-small" src="img/propal.svg" alt="Печать"> Печать</button>
            </div>
            
            <h3 style="margin: 30px 0 15px;">Средний балл студентов</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Студент</th>
                            <th>Средний балл</th>
                            <th>Оценка</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i = 1;
                        foreach($avg_grades as $a): 
                            $avg = $a['avg_grade'] ? round($a['avg_grade'], 1) : '-';
                            $grade_text = '';
                            $grade_color = '';
                            if ($avg != '-') {
                                if ($avg >= 4.5) {
                                    $grade_text = 'Отлично';
                                    $grade_color = '#27ae60';
                                } elseif ($avg >= 3.5) {
                                    $grade_text = 'Хорошо';
                                    $grade_color = '#0B5E7E';
                                } elseif ($avg >= 2.5) {
                                    $grade_text = 'Удовлетворительно';
                                    $grade_color = '#e67e22';
                                } else {
                                    $grade_text = 'Неудовлетворительно';
                                    $grade_color = '#e74c3c';
                                }
                            } else {
                                $grade_text = 'Нет оценок';
                                $grade_color = '#7f8c8d';
                            }
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($a['name']); ?></td>
                            <td><strong><?php echo $avg; ?></strong></td>
                            <td><span style="color: <?php echo $grade_color; ?>; font-weight: 500;"><?php echo $grade_text; ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($avg_grades)): ?>
                        </tr><td colspan="4">Нет данных об успеваемости</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <h3 style="margin: 30px 0 15px;">Статистика пропусков по причинам</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr><th>Причина</th><th>Количество записей</th><th>Всего часов</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($reasons as $r): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['prichina']); ?></td>
                            <td><?php echo $r['cnt']; ?></td>
                            <td><?php echo $r['hours']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($reasons)): ?>
                        <tr><td colspan="3">Нет записей о пропусках</td></tr>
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