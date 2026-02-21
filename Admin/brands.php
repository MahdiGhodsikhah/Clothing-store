<?php
// CRUD for brands: fields brands_name, brands_img (upload to image/Brands)

// Create brand
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']==='create') {
    $brandName = isset($_POST['brands_name']) ? trim($_POST['brands_name']) : '';
    $imgPath = '';
    if (isset($_FILES['brands_img']) && $_FILES['brands_img']['error']===UPLOAD_ERR_OK) {
        $dir = 'c:/xampp/htdocs/Project/front_web/image/Brands/';
        if (!is_dir($dir)) { @mkdir($dir,0777,true); }
        $ext = strtolower(pathinfo($_FILES['brands_img']['name'], PATHINFO_EXTENSION));
        $brandFilename = 'brand_'.time().'.'.$ext;
        $target = $dir.$brandFilename;
        if (move_uploaded_file($_FILES['brands_img']['tmp_name'], $target)) {
            $imgPath = 'image/Brands/'.$brandFilename;
        }
    }
    if ($brandName !== '' && $imgPath !== '') {
        mysqli_query($conn, "INSERT INTO brands (brands_name, brands_img) VALUES ('$brandName', '$imgPath')");
    }
}

// Update brand
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']==='update') {
    $brandId = (int)$_POST['id'];
    $brandName = isset($_POST['brands_name']) ? trim($_POST['brands_name']) : '';
    $imgSql = '';
    if (isset($_FILES['brands_img']) && $_FILES['brands_img']['error']===UPLOAD_ERR_OK) {
        $dir = 'c:/xampp/htdocs/Project/front_web/image/Brands/';
        if (!is_dir($dir)) { @mkdir($dir,0777,true); }
        $ext = strtolower(pathinfo($_FILES['brands_img']['name'], PATHINFO_EXTENSION));
        $brandFilename = 'brand_'.time().'.'.$ext;
        $target = $dir.$brandFilename;
        if (move_uploaded_file($_FILES['brands_img']['tmp_name'], $target)) {
            $imgPath = 'image/Brands/'.$brandFilename;
            $imgSql = ", brands_img='$imgPath'";
        }
    }
    mysqli_query($conn, "UPDATE brands SET brands_name='$brandName' $imgSql WHERE id=$brandId");
}

// Delete brand
if (isset($_GET['delete'])) {
    $brandId = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM brands WHERE id=$brandId");
}

$brands = [];
$brandsResult = mysqli_query($conn, "SELECT * FROM brands ORDER BY id DESC");
if ($brandsResult) {
    while ($brandRow = mysqli_fetch_assoc($brandsResult)) {
        $brands[] = $brandRow;
    }
}
?>
<div class="row">
    <div class="col-lg-4">
        <h5 class="mb-3">افزودن برند</h5>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="create">
            <div class="mb-3">
                <label class="form-label">نام برند</label>
                <input type="text" name="brands_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">تصویر برند</label>
                <input type="file" name="brands_img" class="form-control" accept=".jpg,.jpeg,.png" required>
            </div>
            <button class="btn btn-success w-100">ثبت</button>
        </form>
    </div>
    <div class="col-lg-8">
        <h5 class="mb-3">لیست برندها</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th><th>تصویر</th><th>نام</th><th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($brands as $brand): ?>
                    <tr>
                        <td><?php echo $brand['id']; ?></td>
                        <td style="width:80px"><img src="../<?php echo $brand['brands_img']; ?>?v=<?php echo time(); ?>" style="width:60px;height:40px;object-fit:cover"></td>
                        <td><?php echo $brand['brands_name']; ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editBrand<?php echo $brand['id']; ?>">ویرایش</button>
                            <a class="btn btn-sm btn-danger" href="?section=brands&delete=<?php echo $brand['id']; ?>">حذف</a>
                        </td>
                    </tr>
                    <div class="modal fade" id="editBrand<?php echo $brand['id']; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">ویرایش برند</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                <form method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="<?php echo $brand['id']; ?>">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">نام برند</label>
                                            <input type="text" name="brands_name" class="form-control" value="<?php echo $brand['brands_name']; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">تصویر جدید (اختیاری)</label>
                                            <input type="file" name="brands_img" class="form-control" accept=".jpg,.jpeg,.png">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary">ذخیره</button>
                                        <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">بستن</button>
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
