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

$commentId = isset($_POST['comment_id']) ? (int)$_POST['comment_id'] : 0;
$replyText = isset($_POST['text']) ? trim($_POST['text']) : '';
if ($commentId <= 0 || $replyText === '') {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'متن نظر لازم است.'];
    header('Location: ../../../');
    exit;
}

$userId = (int)$_SESSION['user']['id'];
mysqli_query($conn, "INSERT INTO comment_replies (comment_id, user_id, text, created_at) VALUES ($commentId, $userId, '$replyText', NOW())");

header('Location: ../../../');
exit;
