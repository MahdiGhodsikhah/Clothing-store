<?php
// CRUD برای اخبار: فیلدهای news_name, news_img (آپلود در image/News)

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='create') {
    $newsTitle = trim($_POST['news_name']);
    $imgPath = '';
    if (isset($_FILES['news_img']) && $_FILES['news_img']['error']===UPLOAD_ERR_OK) {
        $dir = 'c:/xampp/htdocs/Project/front_web/image/News/';
        if (!is_dir($dir)) { @mkdir($dir,0777,true); }
        $ext = strtolower(pathinfo($_FILES['news_img']['name'], PATHINFO_EXTENSION));
        $newsFilename = 'news_'.time().'.'.$ext;
        $target = $dir.$newsFilename;
        if (move_uploaded_file($_FILES['news_img']['tmp_name'], $target)) {
            $imgPath = 'image/News/'.$newsFilename;
        }
    }
    if ($newsTitle!=='' && $imgPath!=='') {
        mysqli_query($conn, "INSERT INTO news (news_name, news_img) VALUES ('$newsTitle', '$imgPath')");
    }
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='update') {
    $newsId = (int)$_POST['id'];
    $newsTitle = trim($_POST['news_name']);
    $imgSql = '';
    if (isset($_FILES['news_img']) && $_FILES['news_img']['error']===UPLOAD_ERR_OK) {
        $dir = 'c:/xampp/htdocs/Project/front_web/image/News/';
        if (!is_dir($dir)) { @mkdir($dir,0777,true); }
        $ext = strtolower(pathinfo($_FILES['news_img']['name'], PATHINFO_EXTENSION));
        $newsFilename = 'news_'.time().'.'.$ext;
        $target = $dir.$newsFilename;
        if (move_uploaded_file($_FILES['news_img']['tmp_name'], $target)) {
            $imgPath = 'image/News/'.$newsFilename;
            $imgSql = ", news_img='$imgPath'";
        }
    }
    mysqli_query($conn, "UPDATE news SET news_name='$newsTitle' $imgSql WHERE id=$newsId");
}

if (isset($_GET['delete'])) {
    $newsId = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM news WHERE id=$newsId");
}

$newsList = [];
$newsResult = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC");
if ($newsResult) {
    while ($newsRow=mysqli_fetch_assoc($newsResult)) {
        $newsList[]=$newsRow;
    }
}
?>
<div class="row">
    <div class="col-lg-4">
        <h5 class="mb-3">افزودن خبر</h5>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="create">
            <div class="mb-3">
                <label class="form-label">عنوان</label>
                <input type="text" name="news_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">تصویر</label>
                <input type="file" name="news_img" class="form-control" accept=".jpg,.jpeg,.png" required>
            </div>
            <button class="btn btn-success w-100">ثبت</button>
        </form>
    </div>
    <div class="col-lg-8">
        <h5 class="mb-3">لیست اخبار</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th>#</th><th>تصویر</th><th>عنوان</th><th>توضیحات</th><th>عملیات</th></tr></thead>
                <tbody>
                <?php foreach ($newsList as $newsItem): ?>
                    <tr>
                        <td><?php echo $newsItem['id']; ?></td>
                        <td style="width:80px"><img src="../<?php echo $newsItem['news_img']; ?>?v=<?php echo time(); ?>" style="width:60px;height:40px;object-fit:cover"></td>
                        <td><?php echo $newsItem['news_name']; ?></td>
                        <td><?php echo isset($newsItem['news_created_at']) ? $newsItem['news_created_at'] : ''; ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editNews<?php echo $newsItem['id']; ?>">ویرایش</button>
                            <a class="btn btn-sm btn-danger" href="?section=news&delete=<?php echo $newsItem['id']; ?>">حذف</a>
                        </td>
                    </tr>
                    <div class="modal fade" id="editNews<?php echo $newsItem['id']; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">ویرایش خبر</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                <form method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="<?php echo $newsItem['id']; ?>">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">عنوان</label>
                                            <input type="text" name="news_name" class="form-control" value="<?php echo $newsItem['news_name']; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">تصویر جدید (اختیاری)</label>
                                            <input type="file" name="news_img" class="form-control" accept=".jpg,.jpeg,.png">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary">ذخیره</button>
                                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">بستن</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
