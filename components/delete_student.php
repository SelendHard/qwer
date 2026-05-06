<?php
if ($_SESSION['user_status'] != 'куратор' && $_SESSION['user_status'] != 'админ') {
    header('Location: index.php?page=login');
    exit;
}

$id = isset($_GET['id']) ? $_GET['id'] : 0;

$pdo->prepare("DELETE FROM uspev WHERE id_stud = ?")->execute(array($id));
$pdo->prepare("DELETE FROM posesh WHERE id_stud = ?")->execute(array($id));
$pdo->prepare("DELETE FROM students WHERE id = ?")->execute(array($id));

header('Location: index.php?page=students');
exit;
?>