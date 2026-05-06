<?php
if ($_SESSION['user_status'] != 'куратор' && $_SESSION['user_status'] != 'админ') {
    header('Location: index.php?page=login');
    exit;
}

$student_id = isset($_GET['student_id']) ? $_GET['student_id'] : 0;
$dis_id = isset($_GET['dis_id']) ? $_GET['dis_id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute(array($student_id));
$student = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM dis WHERE id = ?");
$stmt->execute(array($dis_id));
$discipline = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM uspev WHERE id_stud = ? AND id_dis = ?");
$stmt->execute(array($student_id, $dis_id));
$grade_data = $stmt->fetch();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ocenka = $_POST['ocenka'];
    $att_id = $_POST['att_id'];
    
    if ($grade_data) {
        $stmt = $pdo->prepare("UPDATE uspev SET ocenka = ?, id_att = ? WHERE id_stud = ? AND id_dis = ?");
        if ($stmt->execute(array($ocenka, $att_id, $student_id, $dis_id))) {
            $message = 'Оценка обновлена!';
            header('refresh:2;url=index.php?page=students');
        } else {
            $error = 'Ошибка при обновлении';
        }
    } else {
        $stmt = $pdo->prepare("INSERT INTO uspev (id_stud, id_dis, id_att, ocenka) VALUES (?, ?, ?, ?)");
        if ($stmt->execute(array($student_id, $dis_id, $att_id, $ocenka))) {
            $message = 'Оценка добавлена!';
            header('refresh:2;url=index.php?page=students');
        } else {
            $error = 'Ошибка при добавлении';
        }
    }
}

$attestations = $pdo->query("SELECT * FROM att")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование оценки | Куратор</title>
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
                <li class="active"><a href="index.php?page=students"><img class="icon" src="img/students.svg" alt="Успеваемость"> <span>Успеваемость</span></a></li>
                <li><a href="index.php?page=attendance"><img class="icon" src="img/students.svg" alt="Посещаемость"> <span>Посещаемость</span></a></li>
            </ul>
        </div>
        
        <div class="content">
            <div class="form-card">
                <div class="form-title">
                    <h2>Редактирование оценки</h2>
                    <p>Студент: <?php echo htmlspecialchars($student['name']); ?></p>
                    <p>Дисциплина: <?php echo htmlspecialchars($discipline['name']); ?></p>
                </div>
                <?php if($message): ?>
                    <div class="alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Оценка</label>
                        <select name="ocenka" required>
                            <option value="2" <?php echo ($grade_data && $grade_data['ocenka'] == 2) ? 'selected' : ''; ?>>2</option>
                            <option value="3" <?php echo ($grade_data && $grade_data['ocenka'] == 3) ? 'selected' : ''; ?>>3</option>
                            <option value="4" <?php echo ($grade_data && $grade_data['ocenka'] == 4) ? 'selected' : ''; ?>>4</option>
                            <option value="5" <?php echo ($grade_data && $grade_data['ocenka'] == 5) ? 'selected' : ''; ?>>5</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Тип аттестации</label>
                        <select name="att_id" required>
                            <?php foreach($attestations as $a): ?>
                            <option value="<?php echo $a['id']; ?>" <?php echo ($grade_data && $grade_data['id_att'] == $a['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($a['vid']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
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