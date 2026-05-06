<?php
if ($_SESSION['user_status'] != 'куратор' && $_SESSION['user_status'] != 'админ') {
    header('Location: index.php?page=login');
    exit;
}

$students = $pdo->query("SELECT * FROM students ORDER BY id")->fetchAll();

$uspev_data = array();
$stmt = $pdo->query("SELECT u.*, s.name, d.name as dis FROM uspev u JOIN students s ON u.id_stud = s.id JOIN dis d ON u.id_dis = d.id");
while ($row = $stmt->fetch()) {
    if (!isset($uspev_data[$row['id_stud']])) {
        $uspev_data[$row['id_stud']] = array('name' => $row['name'], 'grades' => array());
    }
    $uspev_data[$row['id_stud']]['grades'][$row['dis']] = $row['ocenka'];
}

$disciplines = $pdo->query("SELECT id, name FROM dis")->fetchAll();

// Расчет среднего балла для каждого студента
$avg_grades = array();
foreach ($students as $s) {
    $stmt = $pdo->prepare("SELECT AVG(ocenka) as avg FROM uspev WHERE id_stud = ?");
    $stmt->execute(array($s['id']));
    $row = $stmt->fetch();
    $avg_grades[$s['id']] = $row && $row['avg'] ? round($row['avg'], 1) : '-';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Куратор | Успеваемость</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="logo">Куратор</div>
        <div class="nav">
            <a href="index.php?page=dashboard">Главная</a>
            <a href="index.php?page=students" class="active">Студенты</a>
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
                <li class="active"><a href="index.php?page=students"><img class="icon" src="img/success.svg" alt="Успеваемость"> <span>Успеваемость</span></a></li>
                <li><a href="index.php?page=attendance"><img class="icon" src="img/attendance.svg" alt="Посещаемость"> <span>Посещаемость</span></a></li>
                <li><a href="index.php?page=reports"><img class="icon" src="img/stats.svg" alt="Статистика"> <span>Статистика</span></a></li>
            </ul>
        </div>
        
        <div class="content">
            <h2>Список студентов</h2>
            
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ФИО</th>
                            <th>Email</th>
                            <th>Телефон</th>
                            <th>Ср. балл</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($students as $s): ?>
                        <tr>
                            <td><?php echo $s['id']; ?></td>
                            <td><?php echo htmlspecialchars($s['name']); ?></td>
                            <td><?php echo htmlspecialchars($s['e-mail']); ?></td>
                            <td><?php echo htmlspecialchars($s['phone']); ?></td>
                            <td><?php echo $avg_grades[$s['id']]; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <h3 style="margin: 30px 0 15px;">Успеваемость по дисциплинам</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Студент</th>
                            <?php foreach($disciplines as $d): ?>
                                <th><?php echo htmlspecialchars($d['name']); ?></th>
                            <?php endforeach; ?>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($students as $s): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($s['name']); ?></td>
                            <?php foreach($disciplines as $d): ?>
                                <?php
                                $grade = '-';
                                if (isset($uspev_data[$s['id']]['grades'][$d['name']])) {
                                    $grade = $uspev_data[$s['id']]['grades'][$d['name']];
                                }
                                ?>
                                <td>
                                    <?php echo $grade; ?>
                                    <?php if($grade != '-'): ?>
                                    <a href="index.php?page=edit_grade&student_id=<?php echo $s['id']; ?>&dis_id=<?php echo $d['id']; ?>" class="edit-grade-link">✎</a>
                                    <?php endif; ?>
                                 </div>
                            <?php endforeach; ?>
                            <td>
                                <a href="index.php?page=add_grade&student_id=<?php echo $s['id']; ?>" class="add-grade-btn">+ оценка</a>
                             </div>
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