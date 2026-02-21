<?php

require_once 'c:/xampp/htdocs/Project/front_web/Config/db.php';

$categoryQuery = "SELECT * FROM category";
$categoryResult = mysqli_query($conn, $categoryQuery);

if (mysqli_num_rows($categoryResult) > 0) :


?>

    <section class="py-8 category-showcase">
        <div class="container">
            <div class="row g-4">
                <?php while ($item = mysqli_fetch_assoc($categoryResult)): ?>
                    <div class="col-md-6 col-lg-4">
                        <a href="#" class="category-card text-decoration-none">
                            <div class="card-inner">
                                <img
                                    src="<?= $item['category_img'] ?>?v=<?= time() ?>"
                                    alt="<?= $item['category_name'] ?>"
                                    class="card-img">

                                <div class="card-overlay"></div>

                                <div class="card-content">
                                    <h3 class="card-title"><?= $item['category_name'] ?></h3>
                                    <span class="shop-btn">
                                        <?php echo $item['category_button'] ?>
                                        <i class="ri-arrow-left-line"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
<?php
endif;
?>