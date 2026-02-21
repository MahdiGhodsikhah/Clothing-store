<?php

require_once 'c:/xampp/htdocs/Project/front_web/Config/db.php';
require_once 'Assets/jdf.php';

$newsQuery = "SELECT * FROM news";
$newsResult = mysqli_query($conn, $newsQuery);

if (mysqli_num_rows($newsResult) > 0) :


?>
    <!-- lets make blog  -->

    <!-- START section.blog-sec -->
    <section class="blog-sec py-6">
        <!-- START div.container -->
        <div class="container">
            <!-- START div.title.text-center -->
            <div class="title text-center">
                <!-- START h6 -->
                <h6>اخبار مد</h6>
                <!-- END h6 -->

                <!-- START h2 -->
                <h2>مطالعه <span>اخبار دنیای مد</span></h2>
                <!-- END h2 -->

            </div>
            <!-- END div.title -->

            <!-- START div.row.mt-5 -->
            <div class="row mt-5">
                <!-- START foreach -->
                <?php while ($item = mysqli_fetch_assoc($newsResult)): ?>
                    <!-- START div.col-sm-6.col-md-4 -->
                    <div class="col-sm-6 col-md-4">
                        <!-- START div.blog-box -->
                        <div class="blog-box">
                            <!-- START div.blog-img -->
                            <div class="blog-img">
                                <!-- START img -->
                                <img src="<?php echo $item['news_img']; ?>?v=<?php echo time(); ?>" alt="<?php echo $item['news_name']; ?>">
                                <!-- END img -->
                                <!-- END a.blog-arr -->
                            </div>
                            <!-- END div.blog-img -->

                            <!-- START a.blog-arr -->
                            <a href="#" class="blog-arr">
                                <!-- START i.ri-arrow-right-line -->
                                <i class="ri-arrow-right-line"></i>
                                <!-- END i.ri-arrow-right-line -->
                            </a>

                            <!-- START div.blog-text -->
                            <div class="blog-text">
                                <!-- START div.date -->
                                <div class="date"><?php echo jdate('Y F j', strtotime($item['news_created_at'])); ?></div>
                                <!-- END div.date -->

                                <!-- START h3 -->
                                <h3><?php echo $item['news_name']; ?></h3>
                                <!-- END h3 -->

                                <!-- START hr -->
                                <hr>
                                <!-- END hr -->

                                <!-- START div.blog-read -->
                                <div class="blog-read">
                                    <!-- START a -->
                                    <a href="#">
                                        <!-- text -->
                                        مطالعه بیشتر
                                        <!-- START i.ri-arrow-left-line -->
                                        <i class="ri-arrow-left-line"></i>
                                        <!-- END i.ri-arrow-left-line -->
                                    </a>
                                    <!-- END a -->
                                </div>
                                <!-- END div.blog-read -->
                            </div>
                            <!-- END div.blog-text -->
                        </div>
                        <!-- END div.blog-box -->
                    </div>
                <?php endwhile; ?>
                <!-- END div.col-sm-6.col-md-4 -->
            </div>
            <!-- END div.row -->
        </div>
        <!-- END div.container -->
    </section>
    <!-- END section.blog-sec -->
<?php
endif;
?>