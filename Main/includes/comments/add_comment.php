<?php
session_start();
require_once 'c:/xampp/htdocs/Project/front_web/Config/db.php';

if (!isset($_SESSION['user'])) {
    $_SESSION['flash'] = ['type' => 'warning', 'message' => 'برای ثبت نظر ابتدا وارد شوید.'];
    header('Location: ../../../');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../../');
    exit;
}

$commentText = isset($_POST['text']) ? trim($_POST['text']) : '';
if ($commentText === '') {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'متن نظر الزامی است.'];
    header('Location: ../../../');
    exit;
}

if (!isset($_FILES['comment_image']) || $_FILES['comment_image']['error'] !== UPLOAD_ERR_OK) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'آپلود تصویر نظر الزامی است.'];
    header('Location: ../../../');
    exit;
}

$uploadFile = $_FILES['comment_image'];
$allowedMimeTypes = ['image/jpeg', 'image/png'];
$maxFileSize = 2 * 1024 * 1024;
if (!in_array($uploadFile['type'], $allowedMimeTypes)) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'فرمت تصویر باید jpg یا png باشد.'];
    header('Location: ../../../');
    exit;
}
if ($uploadFile['size'] > $maxFileSize) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'حجم تصویر نباید بیشتر از 2MB باشد.'];
    header('Location: ../../../');
    exit;
}

$uploadDirectory = 'c:/xampp/htdocs/Project/front_web/image/commentimage/';
if (!is_dir($uploadDirectory)) {
    @mkdir($uploadDirectory, 0777, true);
}
$fileExtension = strtolower(pathinfo($uploadFile['name'], PATHINFO_EXTENSION));
$newFileName = 'cmt_' . $_SESSION['user']['id'] . '_' . time() . '.' . $fileExtension;
$targetFilePath = $uploadDirectory . $newFileName;
$relativeFilePath = 'image/commentimage/' . $newFileName;

if (!move_uploaded_file($uploadFile['tmp_name'], $targetFilePath)) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'آپلود تصویر انجام نشد.'];
    header('Location: ../../../');
    exit;
}

$userId = (int)$_SESSION['user']['id'];
$insertCommentQuery = "INSERT INTO comments (user_id, text, image, created_at) VALUES ($userId, '$commentText', '$relativeFilePath', NOW())";
$insertCommentResult = mysqli_query($conn, $insertCommentQuery);
if ($insertCommentResult) {
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'نظر شما ثبت شد.'];
} else {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'ثبت نظر انجام نشد.'];
}
header('Location: ../../../');
exit;
