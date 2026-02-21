<?php
// CRUD for slider: slider_name, slider_img (upload to image/Slider)

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='create') {
    $slideTitle = trim($_POST['slider_name']);
    $imgPath = '';
    if (isset($_FILES['slider_img']) && $_FILES['slider_img']['error']===UPLOAD_ERR_OK) {
        $dir = 'c:/xampp/htdocs/Project/front_web/image/Slider/';
        if (!is_dir($dir)) { @mkdir($dir,0777,true); }
        $ext = strtolower(pathinfo($_FILES['slider_img']['name'], PATHINFO_EXTENSION));
        $slideFilename = 'slider_'.time().'.'.$ext;
        $target = $dir.$slideFilename;
        if (move_uploaded_file($_FILES['slider_img']['tmp_name'], $target)) {
            $imgPath = 'image/Slider/'.$slideFilename;
        }
    }
    if ($slideTitle!=='' && $imgPath!=='') {
        mysqli_query($conn, "INSERT INTO slider (slider_name, slider_img) VALUES ('$slideTitle', '$imgPath')");
    }
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='update') {
    $slideId = (int)$_POST['id'];
    $slideTitle = trim($_POST['slider_name']);
    $imgSql = '';
    if (isset($_FILES['slider_img']) && $_FILES['slider_img']['error']===UPLOAD_ERR_OK) {
        $dir = 'c:/xampp/htdocs/Project/front_web/image/Slider/';
        if (!is_dir($dir)) { @mkdir($dir,0777,true); }
        $ext = strtolower(pathinfo($_FILES['slider_img']['name'], PATHINFO_EXTENSION));
        $slideFilename = 'slider_'.time().'.'.$ext;
        $target = $dir.$slideFilename;
        if (move_uploaded_file($_FILES['slider_img']['tmp_name'], $target)) {
            $imgPath = 'image/Slider/'.$slideFilename;
            $imgSql = ", slider_img='$imgPath'";
        }
    }
    mysqli_query($conn, "UPDATE slider SET slider_name='$slideTitle' $imgSql WHERE id=$slideId");
}

if (isset($_GET['delete'])) {
    $slideId = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM slider WHERE id=$slideId");
}

$slides = [];
$slidesResult = mysqli_query($conn, "SELECT * FROM slider ORDER BY id DESC");
if ($slidesResult) {
    while ($slideRow=mysqli_fetch_assoc($slidesResult)) {
        $slides[]=$slideRow;
    }
}
?>
<div class="row">
    <div class="col-lg-4">
        <h5 class="mb-3">افزودن اسلاید</h5>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="create">
            <div class="mb-3">
                <label class="form-label">عنوان اسلاید</label>
                <input type="text" name="slider_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">تصویر اسلاید</label>
                <input type="file" name="slider_img" class="form-control" accept=".jpg,.jpeg,.png" required>
            </div>
            <button class="btn btn-success w-100">ثبت</button>
        </form>
    </div>
    <div class="col-lg-8">
        <h5 class="mb-3">لیست اسلایدها</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th>#</th><th>تصویر</th><th>عنوان</th><th>عملیات</th></tr></thead>
                <tbody>
                <?php foreach ($slides as $slide): ?>
                    <tr>
                        <td><?php echo $slide['id']; ?></td>
                        <td style="width:80px"><img src="../<?php echo $slide['slider_img']; ?>?v=<?php echo time(); ?>" style="width:60px;height:40px;object-fit:cover"></td>
                        <td><?php echo $slide['slider_name']; ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editSlider<?php echo $slide['id']; ?>">ویرایش</button>
                            <a class="btn btn-sm btn-danger" href="?section=slider&delete=<?php echo $slide['id']; ?>">حذف</a>
                        </td>
                    </tr>
                    <div class="modal fade" id="editSlider<?php echo $slide['id']; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">ویرایش اسلاید</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                <form method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="<?php echo $slide['id']; ?>">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">عنوان اسلاید</label>
                                            <input type="text" name="slider_name" class="form-control" value="<?php echo $slide['slider_name']; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">تصویر جدید (اختیاری)</label>
                                            <input type="file" name="slider_img" class="form-control" accept=".jpg,.jpeg,.png">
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
