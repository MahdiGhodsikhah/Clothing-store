<?php
// CRUD for products: products_name, products_price, products_img (upload to image/Products)

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $productName     = trim($_POST['products_name']);
    $productPrice    = (int)$_POST['products_price'];
    $discountPercent = isset($_POST['products_discount_percent']) ? (int)$_POST['products_discount_percent'] : 0;
    $discountEnd     = isset($_POST['products_discount_end']) ? trim($_POST['products_discount_end']) : '';
    if ($discountPercent < 0) $discountPercent = 0;
    if ($discountPercent > 100) $discountPercent = 100;
    if ($discountEnd !== '') {
        $discountEnd = str_replace('T', ' ', $discountEnd);
    } else {
        $discountEnd = null;
    }
    $productImagePath = '';
    if (isset($_FILES['products_img']) && $_FILES['products_img']['error'] === UPLOAD_ERR_OK) {
        $productsImageDirectory = 'c:/xampp/htdocs/Project/front_web/image/Products/';
        if (!is_dir($productsImageDirectory)) {
            @mkdir($productsImageDirectory, 0777, true);
        }
        $productsImageExtension = strtolower(pathinfo($_FILES['products_img']['name'], PATHINFO_EXTENSION));
        $productsImageFilename  = 'product_' . time() . '.' . $productsImageExtension;
        $productsImageTarget    = $productsImageDirectory . $productsImageFilename;
        if (move_uploaded_file($_FILES['products_img']['tmp_name'], $productsImageTarget)) {
            $productImagePath = 'image/Products/' . $productsImageFilename;
        }
    }
    if ($productName !== '' && $productPrice > 0 && $productImagePath !== '') {
        $discountEndSql = $discountEnd ? "'$discountEnd'" : "NULL";
        mysqli_query($conn, "INSERT INTO products (products_name, products_price, products_img, products_discount_percent, products_discount_end) VALUES ('$productName', $productPrice, '$productImagePath', $discountPercent, $discountEndSql)");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $productId       = (int)$_POST['id'];
    $productName     = trim($_POST['products_name']);
    $productPrice    = (int)$_POST['products_price'];
    $discountPercent = isset($_POST['products_discount_percent']) ? (int)$_POST['products_discount_percent'] : 0;
    $discountEnd     = isset($_POST['products_discount_end']) ? trim($_POST['products_discount_end']) : '';
    if ($discountPercent < 0) $discountPercent = 0;
    if ($discountPercent > 100) $discountPercent = 100;
    if ($discountEnd !== '') {
        $discountEnd = str_replace('T', ' ', $discountEnd);
        $discountEndSql = ", products_discount_end='$discountEnd'";
    } else {
        $discountEndSql = ", products_discount_end=NULL";
    }
    $productImageSql = '';
    if (isset($_FILES['products_img']) && $_FILES['products_img']['error'] === UPLOAD_ERR_OK) {
        $productsImageDirectory = 'c:/xampp/htdocs/Project/front_web/image/Products/';
        if (!is_dir($productsImageDirectory)) {
            @mkdir($productsImageDirectory, 0777, true);
        }
        $productsImageExtension = strtolower(pathinfo($_FILES['products_img']['name'], PATHINFO_EXTENSION));
        $productsImageFilename = 'product_' . time() . '.' . $productsImageExtension;
        $productsImageTarget = $productsImageDirectory . $productsImageFilename;
        if (move_uploaded_file($_FILES['products_img']['tmp_name'], $productsImageTarget)) {
            $productImagePath = 'image/Products/' . $productsImageFilename;
            $productImageSql = ", products_img='$productImagePath'";
        }
    }
    mysqli_query($conn, "UPDATE products SET products_name='$productName', products_price=$productPrice, products_discount_percent=$discountPercent $discountEndSql $productImageSql WHERE id=$productId");
}

if (isset($_GET['delete'])) {
    $productId = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$productId");
}

$products = [];
$productsResult = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
if ($productsResult) {
    while ($productRow = mysqli_fetch_assoc($productsResult)) {
        $products[] = $productRow;
    }
}
?>
<div class="row">
    <div class="col-lg-4">
        <h5 class="mb-3">افزودن محصول</h5>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="create">
            <div class="mb-3">
                <label class="form-label">نام محصول</label>
                <input type="text" name="products_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">قیمت (تومان)</label>
                <input type="number" name="products_price" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">درصد تخفیف (%)</label>
                <input type="number" name="products_discount_percent" class="form-control" min="0" max="100">
            </div>
            <div class="mb-3">
                <label class="form-label">زمان پایان تخفیف</label>
                <input type="datetime-local" name="products_discount_end" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">تصویر محصول</label>
                <input type="file" name="products_img" class="form-control" accept=".jpg,.jpeg,.png" required>
            </div>
            <button class="btn btn-success w-100">ثبت</button>
        </form>
    </div>
    <div class="col-lg-8">
        <h5 class="mb-3">لیست محصولات</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>تصویر</th>
                        <th>نام</th>
                        <th>قیمت</th>
                        <th>تخفیف (%)</th>
                        <th>پایان تخفیف</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td style="width:80px"><img src="../<?php echo $product['products_img']; ?>?v=<?php echo time(); ?>" style="width:60px;height:40px;object-fit:cover"></td>
                            <td><?php echo $product['products_name']; ?></td>
                            <td><?php echo number_format($product['products_price']); ?></td>
                            <td><?php echo isset($product['products_discount_percent']) ? (int)$product['products_discount_percent'] : 0; ?></td>
                            <td><?php echo isset($product['products_discount_end']) ? $product['products_discount_end'] : ''; ?></td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editProduct<?php echo $product['id']; ?>">ویرایش</button>
                                <a class="btn btn-sm btn-danger" href="?section=products&delete=<?php echo $product['id']; ?>">حذف</a>
                            </td>
                        </tr>
                        <div class="modal fade" id="editProduct<?php echo $product['id']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">ویرایش محصول</h5><button class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="post" enctype="multipart/form-data">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">نام محصول</label>
                                                <input type="text" name="products_name" class="form-control" value="<?php echo $product['products_name']; ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">قیمت</label>
                                                <input type="number" name="products_price" class="form-control" value="<?php echo $product['products_price']; ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">درصد تخفیف (%)</label>
                                                <input type="number" name="products_discount_percent" class="form-control" min="0" max="100" value="<?php echo isset($product['products_discount_percent']) ? (int)$product['products_discount_percent'] : 0; ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">زمان پایان تخفیف</label>
                                                <?php
                                                $endValue = '';
                                                if (!empty($product['products_discount_end'])) {
                                                    $endValue = str_replace(' ', 'T', substr($product['products_discount_end'], 0, 16));
                                                }
                                                ?>
                                                <input type="datetime-local" name="products_discount_end" class="form-control" value="<?php echo $endValue; ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">تصویر جدید (اختیاری)</label>
                                                <input type="file" name="products_img" class="form-control" accept=".jpg,.jpeg,.png">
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