<?php

require_once 'c:/xampp/htdocs/Project/front_web/Config/db.php';

$offerQuery = "SELECT * FROM offers LIMIT 1";
$offerResult = mysqli_query($conn, $offerQuery);


if (mysqli_num_rows($offerResult) === 0) {
} else {
    $offerItem = mysqli_fetch_assoc($offerResult);
?>

    <!-- START section.offer-sec -->
    <section class="offer-sec">
        <!-- START div.container -->
        <div class="container">
            <!-- START div.row -->
            <div class="row">
                <!-- START div.col-lg-6 -->
                <div class="col-lg-6">
                    <!-- START div.offer-img -->
                    <div class="offer-img">
                        <!-- START img -->
                        <img src="<?php echo $offerItem['offers_img']; ?>?v=<?php echo time(); ?>" alt="<?php echo $offerItem['offers_name']; ?>">
                        <!-- END img -->
                    </div>
                    <!-- END div.offer-img -->
                </div>
                <!-- END div.col-lg-6 -->

                <!-- START div.col-lg-6 -->
                <div class="col-lg-6">
                    <!-- START div.offer-text.title -->
                    <div class="offer-text title">
                        <!-- START h6 -->
                        <h6><?php echo $offerItem['offers_name']; ?></h6>
                        <!-- END h6 -->

                        <!-- START h2 -->
                        <h2><?php echo $offerItem['offers_subtitle']; ?></h2>
                        <!-- END h2 -->

                        <!-- START p -->
                        <p><?php echo $offerItem['offers_description']; ?></p>
                        <!-- END p -->

                        <!-- START button.btn.btn-nav -->
                        <button class="btn btn-nav"><?php echo $offerItem['offers_button']; ?></button>
                        <!-- END button.btn.btn-nav -->
                    </div>
                    <!-- END div.offer-text.title -->
                </div>
                <!-- END div.col-lg-6 -->
            </div>
            <!-- END div.row -->
        </div>
        <!-- END div.container -->
    </section>
    <!-- END section.offer-sec -->

<?php
}
?>