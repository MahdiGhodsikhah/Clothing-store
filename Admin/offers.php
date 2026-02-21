<?php
// Edit single offer record (first one)
$currentOffer = null;
$offerResult = mysqli_query($conn, "SELECT * FROM offers LIMIT 1");
if ($offerResult && mysqli_num_rows($offerResult)>0) {
    $currentOffer = mysqli_fetch_assoc($offerResult);
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $offerTitle = trim($_POST['offers_name']);
    $offerSubtitle = trim($_POST['offers_subtitle']);
    $offerDescription = trim($_POST['offers_description']);
    $offerButtonText = trim($_POST['offers_button']);
    $imgSql = '';
    if (isset($_FILES['offers_img']) && $_FILES['offers_img']['error']===UPLOAD_ERR_OK) {
        $dir = 'c:/xampp/htdocs/Project/front_web/image/Offers/';
        if (!is_dir($dir)) { @mkdir($dir,0777,true); }
        $ext = strtolower(pathinfo($_FILES['offers_img']['name'], PATHINFO_EXTENSION));
        $offerFilename = 'offer_'.time().'.'.$ext;
        $target = $dir.$offerFilename;
        if (move_uploaded_file($_FILES['offers_img']['tmp_name'], $target)) {
            $imgPath = 'image/Offers/'.$offerFilename;
            $imgSql = ", offers_img='$imgPath'";
        }
    }
    if ($currentOffer) {
        $offerId = (int)$currentOffer['id'];
        mysqli_query($conn, "UPDATE offers SET offers_name='$offerTitle', offers_subtitle='$offerSubtitle', offers_description='$offerDescription', offers_button='$offerButtonText' $imgSql WHERE id=$offerId");
    } else {
        mysqli_query($conn, "INSERT INTO offers (offers_name, offers_subtitle, offers_description, offers_button".($imgSql!==''?", offers_img":"").") VALUES ('$offerTitle', '$offerSubtitle', '$offerDescription', '$offerButtonText'".($imgSql!==''?", '$imgPath'":"").")");
        $offerResult = mysqli_query($conn, "SELECT * FROM offers LIMIT 1");
        if ($offerResult && mysqli_num_rows($offerResult)>0) {
            $currentOffer = mysqli_fetch_assoc($offerResult);
        }
    }
}
?>
<div class="row">
    <div class="col-lg-8 mx-auto">
        <h5 class="mb-3 text-center">ویرایش پیشنهاد ویژه</h5>
        <form method="post" enctype="multipart/form-data" class="card p-3 border-0 rounded-3 shadow-sm">
            <div class="mb-3">
                <label class="form-label">عنوان</label>
                <input type="text" name="offers_name" class="form-control" value="<?php echo $currentOffer ? $currentOffer['offers_name'] : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">زیرعنوان</label>
                <input type="text" name="offers_subtitle" class="form-control" value="<?php echo $currentOffer ? $currentOffer['offers_subtitle'] : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">توضیحات</label>
                <textarea name="offers_description" rows="3" class="form-control" required><?php echo $currentOffer ? $currentOffer['offers_description'] : ''; ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">متن دکمه</label>
                <input type="text" name="offers_button" class="form-control" value="<?php echo $currentOffer ? $currentOffer['offers_button'] : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">تصویر (اختیاری)</label>
                <input type="file" name="offers_img" class="form-control" accept=".jpg,.jpeg,.png">
            </div>
            <button class="btn btn-primary w-100">ذخیره</button>
        </form>
    </div>
</div>
