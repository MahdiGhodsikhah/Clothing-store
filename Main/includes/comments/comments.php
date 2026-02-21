<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'c:/xampp/htdocs/Project/front_web/Config/db.php';

$commentsList = [];
$commentsQuery = "SELECT c.id, c.text, c.image, c.created_at, u.username, u.image AS user_image
      FROM comments c
      JOIN users u ON u.id = c.user_id
      ORDER BY c.id DESC";
$commentsResult = mysqli_query($conn, $commentsQuery);
if ($commentsResult) {
    while ($commentRow = mysqli_fetch_assoc($commentsResult)) {
        $commentsList[] = $commentRow;
    }
}
?>

<section class="comments-section py-5">
    <div class="container">
        <div class="title text-center">
            <h6>نظرات کاربران</h6>
            <h2>نظر خود را با تصویر ثبت کنید</h2>
        </div>

        <div class="d-flex justify-content-center mt-5">
            <div class="addcomment">
                <?php if (isset($_SESSION['user'])): ?>
                    <form method="post" action="Main/includes/comments/add_comment.php" enctype="multipart/form-data" class="card border-0 rounded-3 shadow-sm p-4">
                        <h5 class="mb-3 text-center">ثبت نظر جدید</h5>
                        <div class="d-flex align-items-center mb-3">
                            <img src="<?php echo $_SESSION['user']['image']; ?>?v=<?php echo time(); ?>" class="rounded-circle me-2" style="width:36px;height:36px;object-fit:cover;" alt="">
                            <span class="fw-semibold"><?php echo $_SESSION['user']['username']; ?></span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">تصویر</label>
                            <input type="file" name="comment_image" class="form-control" accept=".jpg,.jpeg,.png" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">متن نظر</label>
                            <textarea name="text" class="form-control" rows="3" placeholder="نظر خود را بنویسید..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">ارسال نظر</button>
                    </form>
                <?php else: ?>
                    <div class="card border-0 rounded-3 shadow-sm p-4 text-center">
                        <div class="mb-2">
                            <i class="ri-user-line" style="font-size:32px;"></i>
                        </div>
                        <div class="mb-3">برای ثبت نظر ابتدا وارد شوید</div>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="btn btn-primary">ورود</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row mt-5">
            <?php foreach ($commentsList as $commentItem): ?>
                <?php
                $commentId = (int)$commentItem['id'];
                $likesCount = 0;
                $likesCountResult = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM comment_likes WHERE comment_id=$commentId");
                if ($likesCountResult) {
                    $likesCount = (int)mysqli_fetch_assoc($likesCountResult)['cnt'];
                }

                $repliesList = [];
                $repliesResult = mysqli_query($conn, "SELECT r.text, u.username, u.image AS user_image FROM comment_replies r JOIN users u ON u.id=r.user_id WHERE r.comment_id=$commentId ORDER BY r.id DESC");
                if ($repliesResult) {
                    while ($replyRow = mysqli_fetch_assoc($repliesResult)) {
                        $repliesList[] = $replyRow;
                    }
                }
                ?>
                <div class="col-sm-6 col-lg-3 mb-4">
                    <div class="card h-100">
                        <img src="<?php echo $commentItem['image']; ?>?v=<?php echo time(); ?>" class="card-img-top" alt="">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <img src="<?php echo $commentItem['user_image']; ?>?v=<?php echo time(); ?>" class="rounded-circle me-2" style="width:32px;height:32px;object-fit:cover;" alt="">
                                <strong><?php echo $commentItem['username']; ?></strong>
                            </div>
                            <p class="card-text"><?php echo $commentItem['text']; ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <?php if (isset($_SESSION['user'])): ?>
                                        <form method="post" action="Main/includes/comments/like.php" class="me-2">
                                            <input type="hidden" name="comment_id" value="<?php echo $commentId; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                <i class="ri-thumb-up-line"></i> <?php echo $likesCount; ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted"><i class="ri-thumb-up-line"></i> <?php echo $likesCount; ?></span>
                                    <?php endif; ?>
                                    <a href="#" class="ms-2" data-bs-toggle="modal" data-bs-target="#likesModal-<?php echo $commentId; ?>">like</a>
                                </div>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#repliesModal-<?php echo $commentId; ?>">مشاهده نظرها</a>
                            </div>
                        </div>
                        <?php if (isset($_SESSION['user'])): ?>
                            <div class="card-footer">
                                <form method="post" action="Main/includes/comments/reply.php" class="d-flex">
                                    <input type="hidden" name="comment_id" value="<?php echo $commentId; ?>">
                                    <input type="text" name="text" class="form-control me-2" placeholder="نظر شما..." required>
                                    <button type="submit" class="btn btn-outline-secondary">ارسال</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="modal fade" id="likesModal-<?php echo $commentId; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">افرادی که لایک کردند</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <?php
                                $likersList = [];
                                $likersResult = mysqli_query($conn, "SELECT u.username, u.image AS user_image FROM comment_likes cl JOIN users u ON u.id=cl.user_id WHERE cl.comment_id=$commentId ORDER BY cl.id DESC");
                                if ($likersResult) {
                                    while ($likerRow = mysqli_fetch_assoc($likersResult)) {
                                        $likersList[] = $likerRow;
                                    }
                                }
                                if (count($likersList) === 0): ?>
                                    <p class="text-center text-muted">هنوز کسی لایک نکرده است.</p>
                                    <?php else: foreach ($likersList as $likerItem): ?>
                                        <div class="d-flex align-items-center mb-2">
                                            <img src="<?php echo $likerItem['user_image']; ?>?v=<?php echo time(); ?>" class="rounded-circle me-2" style="width:32px;height:32px;object-fit:cover;" alt="">
                                            <span><?php echo $likerItem['username']; ?></span>
                                        </div>
                                <?php endforeach;
                                endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="repliesModal-<?php echo $commentId; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">نظرهای ثبت شده</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <?php if (count($repliesList) === 0): ?>
                                    <p class="text-center text-muted">هنوز نظری ثبت نشده است.</p>
                                    <?php else: foreach ($repliesList as $replyItem): ?>
                                        <div class="d-flex align-items-start mb-3">
                                            <img src="<?php echo $replyItem['user_image']; ?>?v=<?php echo time(); ?>" class="rounded-circle me-2" style="width:32px;height:32px;object-fit:cover;" alt="">
                                            <div>
                                                <strong><?php echo $replyItem['username']; ?></strong>
                                                <div><?php echo $replyItem['text']; ?></div>
                                            </div>
                                        </div>
                                <?php endforeach;
                                endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>
    </div>
</section>