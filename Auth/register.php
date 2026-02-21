<?php
session_start();
require_once 'c:/xampp/htdocs/Project/front_web/Config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../');
    exit;
}

$name     = isset($_POST['name'])     ? trim($_POST['name'])     : '';
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$email    = isset($_POST['email'])    ? trim($_POST['email'])    : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if ($name === '' || $username === '' || $email === '' || $password === '') {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'همه فیلدها الزامی است.', 'modal' => 'register'];
    header('Location: ../');
    exit;
}

if (!isset($_FILES['user_image']) || $_FILES['user_image']['error'] !== UPLOAD_ERR_OK) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'آپلود تصویر الزامی است.', 'modal' => 'register'];
    header('Location: ../');
    exit;
}

$file = $_FILES['user_image'];
$allowedMime = ['image/jpeg', 'image/png'];
$maxSize = 2 * 1024 * 1024;

if (!in_array($file['type'], $allowedMime)) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'فرمت تصویر باید jpg یا png باشد.', 'modal' => 'register'];
    header('Location: ../');
    exit;
}

if ($file['size'] > $maxSize) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'حجم تصویر نباید بیشتر از 2MB باشد.', 'modal' => 'register'];
    header('Location: ../');
    exit;
}

$checkQuery = "SELECT id FROM users WHERE username='$username' OR email='$email' LIMIT 1";
$checkResult = mysqli_query($conn, $checkQuery);
if ($checkResult && mysqli_num_rows($checkResult) > 0) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'نام کاربری یا ایمیل قبلاً ثبت شده است.', 'modal' => 'register'];
    header('Location: ../');
    exit;
}

$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'فرمت تصویر باید jpg یا png باشد.', 'modal' => 'register'];
    header('Location: ../');
    exit;
}

$uploadDir = 'c:/xampp/htdocs/Project/front_web/image/Userimage/';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0777, true);
}
$filename = 'user_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $username) . '_' . time() . '.' . $ext;
$targetPath = $uploadDir . $filename;
$relativePath = 'image/Userimage/' . $filename;

if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'آپلود تصویر انجام نشد.', 'modal' => 'register'];
    header('Location: ../');
    exit;
}

$role = 'user';
$status = 1;
$insertQuery = "INSERT INTO users (name, username, email, password, image, role, status) VALUES ('$name', '$username', '$email', '$password', '$relativePath', '$role', $status)";
$insertResult = mysqli_query($conn, $insertQuery);

if ($insertResult) {
    $userId = mysqli_insert_id($conn);
    $_SESSION['user'] = [
        'id'       => $userId,
        'name'     => $name,
        'username' => $username,
        'role'     => $role,
        'image'    => $relativePath,
        'status'   => $status
    ];
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'ثبت‌نام با موفقیت انجام شد.'];
    header('Location: ../');
    exit;
} else {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'ثبت‌نام انجام نشد.', 'modal' => 'register'];
    header('Location: ../');
    exit;
}
