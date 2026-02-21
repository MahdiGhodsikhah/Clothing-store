<?php
require_once 'c:/xampp/htdocs/Project/front_web/Config/db.php';

$sliderQuery = "SELECT * FROM slider";
$sliderResult = mysqli_query($conn, $sliderQuery);

if (mysqli_num_rows($sliderResult) > 0):

    $slides = [];
    while ($row = mysqli_fetch_assoc($sliderResult)) {
        $slides[] = $row;
    }
?>
<div id="myCarousel" class="carousel slide" data-bs-ride="carousel">

    <div class="carousel-indicators">
        <?php foreach ($slides as $i => $slide): ?>
            <button type="button"
                    data-bs-target="#myCarousel"
                    data-bs-slide-to="<?= $i ?>"
                    class="<?= $i === 0 ? 'active' : '' ?>"
                    aria-current="<?= $i === 0 ? 'true' : 'false' ?>"
                    aria-label="اسلاید <?= $i + 1 ?>">
            </button>
        <?php endforeach; ?>
    </div>

    <div class="carousel-inner">
        <?php foreach ($slides as $i => $slide): ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                <img src="<?= $slide['slider_img'] ?>?v=<?= time() ?>"
                     class="d-block w-100"
                     alt="<?= $slide['slider_name'] ?>">
            </div>
        <?php endforeach; ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">قبلی</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">بعدی</span>
    </button>
</div>
<?php endif; ?>