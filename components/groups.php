<?php
if ($_SESSION['user_status'] != 'куратор' && $_SESSION['user_status'] != 'админ') {
    header('Location: index.php?page=login');
    exit;
}

$materials = $pdo->query("SELECT * FROM mater")->fetchAll();

if (!isset($_SESSION['announcements'])) {
    $_SESSION['announcements'] = array(
        array('group' => 'И-23-1', 'text' => 'Завтра всем быть на 4 паре', 'date' => date('d.m.Y')),
        array('group' => 'О-25-1', 'text' => 'Сдача курсовых работ до 20.05', 'date' => date('d.m.Y'))
    );
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_announcement'])) {
    $group = $_POST['group'];
    $text = $_POST['text'];
    $_SESSION['announcements'][] = array('group' => $group, 'text' => $text, 'date' => date('d.m.Y'));
    $message = 'Объявление добавлено';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Куратор | Группы</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="logo">Куратор</div>
        <div class="nav">
            <a href="index.php?page=dashboard">Главная</a>
            <a href="index.php?page=students">Студенты</a>
            <a href="index.php?page=groups" class="active">Группы</a>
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
                <li><a href="index.php?page=attendance"><img class="icon" src="img/attendance.svg" alt="Посещаемость"> <span>Посещаемость</span></a></li>
                <li><a href="index.php?page=reports"><img class="icon" src="img/stats.svg" alt="Статистика"> <span>Статистика</span></a></li>
            </ul>
        </div>
        
        <div class="content">
            <h2>Группы</h2>
            
            <div class="stats-cards">
                <div class="stat-card">
                    <h4>Группа И-23-1</h4>
                    <div class="number">3 студента</div>
                </div>
                <div class="stat-card">
                    <h4>Группа О-25-1</h4>
                    <div class="number">2 студента</div>
                </div>
            </div>
            
            <h3 style="margin: 20px 0 15px;">Объявления</h3>
            <?php foreach($_SESSION['announcements'] as $a): ?>
            <div class="announcement-card">
                <h4>Группа <?php echo $a['group']; ?></h4>
                <p><?php echo htmlspecialchars($a['text']); ?></p>
                <div class="announcement-date"><?php echo $a['date']; ?></div>
            </div>
            <?php endforeach; ?>
            
            <div class="btn-group">
                <button class="btn btn-outline" onclick="document.getElementById('addAnnForm').style.display='block'"><img class="icon-small" src="img/add.svg" alt="Добавить"> Добавить объявление</button>
            </div>
            
            <div id="addAnnForm" style="display: none;" class="form-card" style="margin: 20px 0;">
                <h3>Новое объявление</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Группа</label>
                        <select name="group">
                            <option>И-23-1</option>
                            <option>О-25-1</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Текст</label>
                        <textarea name="text" rows="3" required></textarea>
                    </div>
                    <button type="submit" name="add_announcement" class="btn btn-primary">Опубликовать</button>
                    <button type="button" class="btn btn-outline" onclick="document.getElementById('addAnnForm').style.display='none'">Отмена</button>
                </form>
            </div>
            
            <h3 style="margin: 30px 0 15px;">Учебные материалы</h3>
            <?php foreach($materials as $m): ?>
            <div class="material-card">
                <h4><?php echo htmlspecialchars($m['file']); ?></h4>
                <a href="#" class="btn btn-outline" style="padding: 5px 15px;" onclick="alert('Скачивание: <?php echo $m['file']; ?>')">Скачать</a>
            </div>
            <?php endforeach; ?>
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