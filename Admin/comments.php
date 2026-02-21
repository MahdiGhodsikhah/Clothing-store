<?php
// Manage comments: list, edit text, delete; manage likes and replies (delete)

// Edit comment text
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='edit_comment') {
    $commentId = (int)$_POST['id'];
    $commentText = trim($_POST['text']);
    mysqli_query($conn, "UPDATE comments SET text='$commentText' WHERE id=$commentId");
}

// Delete comment
if (isset($_GET['delete_comment'])) {
    $commentId = (int)$_GET['delete_comment'];
    mysqli_query($conn, "DELETE FROM comments WHERE id=$commentId");
    mysqli_query($conn, "DELETE FROM comment_likes WHERE comment_id=$commentId");
    mysqli_query($conn, "DELETE FROM comment_replies WHERE comment_id=$commentId");
}

// Delete like
if (isset($_GET['delete_like'])) {
    $likeId = (int)$_GET['delete_like'];
    mysqli_query($conn, "DELETE FROM comment_likes WHERE id=$likeId");
}

// Delete reply
if (isset($_GET['delete_reply'])) {
    $replyId = (int)$_GET['delete_reply'];
    mysqli_query($conn, "DELETE FROM comment_replies WHERE id=$replyId");
}

$comments = [];
$commentsResult = mysqli_query($conn, "SELECT c.id, c.text, c.image, c.created_at, u.username, u.image AS user_image FROM comments c JOIN users u ON u.id=c.user_id ORDER BY c.id DESC");
if ($commentsResult) {
    while ($commentRow=mysqli_fetch_assoc($commentsResult)) {
        $comments[]=$commentRow;
    }
}
?>
<div class="row">
    <div class="col-12">
        <h5 class="mb-3">مدیریت کامنت‌ها</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th>#</th><th>کاربر</th><th>تصویر</th><th>متن</th><th>لایک‌ها</th><th>نظرها</th><th>عملیات</th></tr></thead>
                <tbody>
                <?php foreach ($comments as $comment): ?>
                    <?php
                    $commentId = (int)$comment['id'];
                    $likes = [];
                    $likesResult = mysqli_query($conn, "SELECT cl.id, u.username, u.image FROM comment_likes cl JOIN users u ON u.id=cl.user_id WHERE cl.comment_id=$commentId ORDER BY cl.id DESC");
                    if ($likesResult) {
                        while($likeRow=mysqli_fetch_assoc($likesResult)) {
                            $likes[]=$likeRow;
                        }
                    }
                    $replies = [];
                    $repliesResult = mysqli_query($conn, "SELECT cr.id, cr.text, u.username, u.image FROM comment_replies cr JOIN users u ON u.id=cr.user_id WHERE cr.comment_id=$commentId ORDER BY cr.id DESC");
                    if ($repliesResult) {
                        while($replyRow=mysqli_fetch_assoc($repliesResult)) {
                            $replies[]=$replyRow;
                        }
                    }
                    ?>
                    <tr>
                        <td><?php echo $comment['id']; ?></td>
                        <td class="d-flex align-items-center">
                            <img src="../<?php echo $comment['user_image']; ?>?v=<?php echo time(); ?>" class="rounded-circle me-2" style="width:28px;height:28px;object-fit:cover">
                            <?php echo $comment['username']; ?>
                        </td>
                        <td style="width:80px"><img src="../<?php echo $comment['image']; ?>?v=<?php echo time(); ?>" style="width:60px;height:40px;object-fit:cover"></td>
                        <td><?php echo $comment['text']; ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#likes<?php echo $commentId; ?>">مشاهده (<?php echo count($likes); ?>)</button>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#replies<?php echo $commentId; ?>">مشاهده (<?php echo count($replies); ?>)</button>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#edit<?php echo $commentId; ?>">ویرایش</button>
                            <a class="btn btn-sm btn-danger" href="?section=comments&delete_comment=<?php echo $commentId; ?>">حذف</a>
                        </td>
                    </tr>
                    <div class="modal fade" id="edit<?php echo $commentId; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog"><div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title">ویرایش متن کامنت</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                            <form method="post">
                                <input type="hidden" name="action" value="edit_comment">
                                <input type="hidden" name="id" value="<?php echo $commentId; ?>">
                                <div class="modal-body">
                                    <textarea name="text" class="form-control" rows="4"><?php echo $comment['text']; ?></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-primary">ذخیره</button>
                                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">بستن</button>
                                </div>
                            </form>
                        </div></div>
                    </div>
                    <div class="modal fade" id="likes<?php echo $commentId; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog"><div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title">لیست لایک‌ها</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <?php if (count($likes)===0): ?>
                                    <p class="text-muted">لایکی ثبت نشده است.</p>
                                <?php else: foreach ($likes as $likeRow): ?>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center">
                                            <img src="../<?php echo $likeRow['image']; ?>?v=<?php echo time(); ?>" class="rounded-circle me-2" style="width:28px;height:28px;object-fit:cover">
                                            <span><?php echo $likeRow['username']; ?></span>
                                        </div>
                                        <a class="btn btn-sm btn-danger" href="?section=comments&delete_like=<?php echo $likeRow['id']; ?>">حذف</a>
                                    </div>
                                <?php endforeach; endif; ?>
                            </div>
                        </div></div>
                    </div>
                    <div class="modal fade" id="replies<?php echo $commentId; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog"><div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title">نظرها</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <?php if (count($replies)===0): ?>
                                    <p class="text-muted">نظری ثبت نشده است.</p>
                                <?php else: foreach ($replies as $replyRow): ?>
                                    <div class="d-flex align-items-start justify-content-between mb-2">
                                        <div class="d-flex align-items-start">
                                            <img src="../<?php echo $replyRow['image']; ?>?v=<?php echo time(); ?>" class="rounded-circle me-2" style="width:28px;height:28px;object-fit:cover">
                                            <div>
                                                <div class="fw-bold"><?php echo $replyRow['username']; ?></div>
                                                <div><?php echo $replyRow['text']; ?></div>
                                            </div>
                                        </div>
                                        <a class="btn btn-sm btn-danger" href="?section=comments&delete_reply=<?php echo $replyRow['id']; ?>">حذف</a>
                                    </div>
                                <?php endforeach; endif; ?>
                            </div>
                        </div></div>
                    </div>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
