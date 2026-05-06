<?php
session_start();
require_once 'db.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'login';

$allowed_pages = array(
    'login', 'dashboard', 'students', 'attendance', 'groups', 
    'reports', 'settings', 'profile', 'admin', 'logout',
    'add_student', 'edit_student', 'delete_student', 'add_attendance',
    'edit_grade', 'add_grade'
);

if (!in_array($page, $allowed_pages)) {
    $page = 'login';
}

if ($page != 'login' && !isset($_SESSION['user_id'])) {
    $page = 'login';
}

include "components/{$page}.php";
?>