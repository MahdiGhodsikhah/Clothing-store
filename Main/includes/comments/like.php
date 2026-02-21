<?php
session_start();
require_once 'c:/xampp/htdocs/Project/front_web/Config/db.php';

if (!isset($_SESSION['user'])) {
    $_SESSION['flash'] = ['type' => 'warning', 'message' => 'برای لایک ابتدا وارد شوید.'];
    header('Location: ../../../');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../../');
    exit;
}

$commentId = isset($_POST['comment_id']) ? (int)$_POST['comment_id'] : 0;
if ($commentId <= 0) {
    header('Location: ../../../');
    exit;
}

$userId = (int)$_SESSION['user']['id'];
$existingLikeResult = mysqli_query($conn, "SELECT id FROM comment_likes WHERE comment_id=$commentId AND user_id=$userId LIMIT 1");
if ($existingLikeResult && mysqli_num_rows($existingLikeResult) === 0) {
    mysqli_query($conn, "INSERT INTO comment_likes (comment_id, user_id, created_at) VALUES ($commentId, $userId, NOW())");
}

header('Location: ../../../');
exit;
