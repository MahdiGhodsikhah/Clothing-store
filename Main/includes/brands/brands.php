  <?php

    require_once 'c:/xampp/htdocs/Project/front_web/Config/db.php';

    $brandQuery = "SELECT * FROM brands";
    $brandResult = mysqli_query($conn, $brandQuery);

    if (mysqli_num_rows($brandResult) > 0) :

    ?>

      <!-- lets make new section  -->
      <!-- START section.latest-product -->
      <section class="latest-product py-6">
          <!-- START div.container -->
          <div class="container">
              <!-- START div.title.text-center -->
              <div class="title text-center">
                  <!-- START h6 -->
                  <h6>برندهای منتخب</h6>
                  <!-- END h6 -->
                  <!-- START h2 -->
                  <h2>همکاری با برندهای معتبر پوشاک</h2>
                  <!-- END h2 -->
              </div>
              <!-- END div.title -->

              <div class="brands-slider mt-5">
                  <!-- START div.row -->
                  <div class="row">
                      <!-- START div.slide-box.col-6.col-sm-4.col-md-2 -->
                      <?php while ($brand = mysqli_fetch_assoc($brandResult)) : ?>
                          <div class="slide-box col-6 col-sm-4 col-md-2">
                              <!-- START img -->
                              <img src="<?php echo $brand['brands_img']; ?>" alt="<?php echo $brand['brands_name']; ?>">
                              <!-- END img -->
                          </div>
                      <?php endwhile; ?>
                      <!-- END div.slide-box.col-6.col-sm-4.col-md-2 -->
                  </div>
                  <!-- END div.row -->
              </div>
              <!-- END div.row.slider -->
          </div>
          <!-- END div.container -->
      </section>
      <!-- END section.latest-product -->
  <?php
    endif;
    ?>