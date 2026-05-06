<?php
if ($_SESSION['user_status'] != 'админ') {
    header('Location: index.php?page=login');
    exit;
}

$students = $pdo->query("SELECT * FROM students")->fetchAll();
$users = $pdo->query("SELECT * FROM users")->fetchAll();
$stat = $pdo->query("SELECT COUNT(*) as cnt FROM students")->fetch();
$students_count = $stat['cnt'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['delete_user'])) {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute(array($_POST['user_id']));
        header('Location: index.php?page=admin');
        exit;
    }
    if (isset($_POST['make_admin'])) {
        $pdo->prepare("UPDATE users SET status = 'админ' WHERE id = ?")->execute(array($_POST['user_id']));
        header('Location: index.php?page=admin');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Администратор | Куратор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="logo">Куратор (Админ)</div>
        <div class="nav">
            <a href="index.php?page=admin" class="active">Панель</a>
            <a href="index.php?page=students">Студенты</a>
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
                <li class="active"><a href="index.php?page=admin"><img class="icon" src="img/home.svg" alt="Панель"> <span>Панель управления</span></a></li>
                <li><a href="index.php?page=students"><img class="icon" src="img/students.svg" alt="Студенты"> <span>Список студентов</span></a></li>
                <li><a href="index.php?page=settings"><img class="icon" src="img/settings.svg" alt="Настройки"> <span>Настройки</span></a></li>
            </ul>
        </div>
        
        <div class="content">
            <h2>Панель администратора</h2>
            <p style="margin-bottom: 25px;">Управление пользователями и безопасностью системы</p>
            
            <div class="stats-cards">
                <div class="stat-card">
                    <h4>Всего студентов</h4>
                    <div class="number"><?php echo $students_count; ?></div>
                </div>
                <div class="stat-card">
                    <h4>Пользователей</h4>
                    <div class="number"><?php echo count($users); ?></div>
                </div>
            </div>
            
            <div class="btn-group">
                <a href="index.php?page=add_student" class="btn btn-primary"><img class="icon-small" src="img/add.svg" alt="Добавить"> Добавить студента</a>
                <a href="index.php?page=settings" class="btn btn-outline">Бэкап БД</a>
            </div>
            
            <h3 style="margin: 30px 0 15px;">Список студентов</h3>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>ID</th><th>ФИО</th><th>Email</th><th>Телефон</th></tr></thead>
                    <tbody>
                        <?php foreach($students as $s): ?>
                        <tr>
                            <td><?php echo $s['id']; ?></td>
                            <td><?php echo htmlspecialchars($s['name']); ?></td>
                            <td><?php echo htmlspecialchars($s['e-mail']); ?></td>
                            <td><?php echo htmlspecialchars($s['phone']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <h3 style="margin: 30px 0 15px;">Пользователи системы</h3>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>ID</th><th>Имя</th><th>Email</th><th>Статус</th><th>Действия</th></tr></thead>
                    <tbody>
                        <?php foreach($users as $u): ?>
                        <tr>
                            <td><?php echo $u['id']; ?></td>
                            <td><?php echo htmlspecialchars($u['name']); ?></td>
                            <td><?php echo htmlspecialchars($u['e-mail']); ?></td>
                            <td><span class="badge badge-success"><?php echo htmlspecialchars($u['status']); ?></span></td>
                            <td>>
                                <?php if($u['status'] == 'куратор'): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                    <button type="submit" name="make_admin" class="btn btn-outline" style="padding: 5px 10px;">Сделать админом</button>
                                </form>
                                <?php endif; ?>
                                <?php if($u['status'] != 'админ'): ?>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Удалить пользователя?')">
                                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                    <button type="submit" name="delete_user" class="btn btn-danger" style="padding: 5px 10px;">Удалить</button>
                                </form>
                                <?php endif; ?>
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