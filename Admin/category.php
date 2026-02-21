<?php
// CRUD for category: category_name, category_button, category_img (upload to image/Category)

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='create') {
    $categoryName       = trim($_POST['category_name']);
    $categoryButtonText = trim($_POST['category_button']);
    $imgPath = '';
    if (isset($_FILES['category_img']) && $_FILES['category_img']['error']===UPLOAD_ERR_OK) {
        $dir = 'c:/xampp/htdocs/Project/front_web/image/Category/';
        if (!is_dir($dir)) { @mkdir($dir,0777,true); }
        $ext = strtolower(pathinfo($_FILES['category_img']['name'], PATHINFO_EXTENSION));
        $categoryFilename = 'category_'.time().'.'.$ext;
        $target = $dir.$categoryFilename;
        if (move_uploaded_file($_FILES['category_img']['tmp_name'], $target)) {
            $imgPath = 'image/Category/'.$categoryFilename;
        }
    }
    if ($categoryName!=='' && $categoryButtonText!=='' && $imgPath!=='') {
        mysqli_query($conn, "INSERT INTO category (category_name, category_button, category_img) VALUES ('$categoryName', '$categoryButtonText', '$imgPath')");
    }
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='update') {
    $categoryId         = (int)$_POST['id'];
    $categoryName       = trim($_POST['category_name']);
    $categoryButtonText = trim($_POST['category_button']);
    $imgSql = '';
    if (isset($_FILES['category_img']) && $_FILES['category_img']['error']===UPLOAD_ERR_OK) {
        $dir = 'c:/xampp/htdocs/Project/front_web/image/Category/';
        if (!is_dir($dir)) { @mkdir($dir,0777,true); }
        $ext = strtolower(pathinfo($_FILES['category_img']['name'], PATHINFO_EXTENSION));
        $categoryFilename = 'category_'.time().'.'.$ext;
        $target = $dir.$categoryFilename;
        if (move_uploaded_file($_FILES['category_img']['tmp_name'], $target)) {
            $imgPath = 'image/Category/'.$categoryFilename;
            $imgSql = ", category_img='$imgPath'";
        }
    }
    mysqli_query($conn, "UPDATE category SET category_name='$categoryName', category_button='$categoryButtonText' $imgSql WHERE id=$categoryId");
}

if (isset($_GET['delete'])) {
    $categoryId = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM category WHERE id=$categoryId");
}

$categories = [];
$categoryResult = mysqli_query($conn, "SELECT * FROM category ORDER BY id DESC");
if ($categoryResult) {
    while ($categoryRow=mysqli_fetch_assoc($categoryResult)) {
        $categories[]=$categoryRow;
    }
}
?>
<div class="row">
    <div class="col-lg-4">
        <h5 class="mb-3">افزودن دسته‌بندی</h5>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="create">
            <div class="mb-3">
                <label class="form-label">نام دسته‌بندی</label>
                <input type="text" name="category_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">متن دکمه</label>
                <input type="text" name="category_button" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">تصویر</label>
                <input type="file" name="category_img" class="form-control" accept=".jpg,.jpeg,.png" required>
            </div>
            <button class="btn btn-success w-100">ثبت</button>
        </form>
    </div>
    <div class="col-lg-8">
        <h5 class="mb-3">لیست دسته‌بندی‌ها</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th>#</th><th>تصویر</th><th>نام</th><th>متن دکمه</th><th>عملیات</th></tr></thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?php echo $category['id']; ?></td>
                        <td style="width:80px"><img src="../<?php echo $category['category_img']; ?>?v=<?php echo time(); ?>" style="width:60px;height:40px;object-fit:cover"></td>
                        <td><?php echo $category['category_name']; ?></td>
                        <td><?php echo $category['category_button']; ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editCategory<?php echo $category['id']; ?>">ویرایش</button>
                            <a class="btn btn-sm btn-danger" href="?section=category&delete=<?php echo $category['id']; ?>">حذف</a>
                        </td>
                    </tr>
                    <div class="modal fade" id="editCategory<?php echo $category['id']; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">ویرایش دسته‌بندی</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                <form method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">نام دسته‌بندی</label>
                                            <input type="text" name="category_name" class="form-control" value="<?php echo $category['category_name']; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">متن دکمه</label>
                                            <input type="text" name="category_button" class="form-control" value="<?php echo $category['category_button']; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">تصویر جدید (اختیاری)</label>
                                            <input type="file" name="category_img" class="form-control" accept=".jpg,.jpeg,.png">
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
