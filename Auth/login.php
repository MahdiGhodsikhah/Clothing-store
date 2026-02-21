<?php
session_start();
require_once 'c:/xampp/htdocs/Project/front_web/Config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../');
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if ($username === '' || $password === '') {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'نام کاربری و رمز عبور الزامی است.', 'modal' => 'login'];
    header('Location: ../');
    exit;
}

$query = "SELECT id, name, username, email, password, image, role, status FROM users WHERE username='$username' AND password='$password' LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);
    if ((int)$user['status'] !== 1) {
        $_SESSION['flash'] = ['type' => 'warning', 'message' => 'حساب شما غیرفعال است.', 'modal' => 'login'];
        header('Location: ../');
        exit;
    }
    $_SESSION['user'] = [
        'id'       => $user['id'],
        'name'     => $user['name'],
        'username' => $user['username'],
        'role'     => $user['role'],
        'image'    => $user['image'],
        'status'   => $user['status']
    ];
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'ورود موفقیت‌آمیز بود.'];
    if (strtolower($user['role']) === 'admin') {
        header('Location: ../Admin/index.php?section=brands');
    } else {
        header('Location: ../');
    }
    exit;
} else {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'نام کاربری یا رمز عبور اشتباه است.', 'modal' => 'login'];
    header('Location: ../');
    exit;
}
