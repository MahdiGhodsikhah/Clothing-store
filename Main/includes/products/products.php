<?php

require_once 'c:/xampp/htdocs/Project/front_web/Config/db.php';
require_once 'Assets/jdf.php';

$productsQuery = "SELECT * FROM products";
$productsResult = mysqli_query($conn, $productsQuery);

if (mysqli_num_rows($productsResult) > 0) :

?>
    <section class="product-sec py-6">
        <div class="container">
            <div class="title text-center">
                <h6>محصولات</h6>
                <h2>محصولات <span>ویژه</span></h2>
            </div>

            <div class="row mt-5">
                <?php while ($item = mysqli_fetch_assoc($productsResult)): ?>
                    <?php
                    $hasDiscount = false;
                    $finalPrice = (int)$item['products_price'];
                    $remainingText = '';
                    if (isset($item['products_discount_percent']) && (int)$item['products_discount_percent'] > 0 && !empty($item['products_discount_end'])) {
                        $endTimestamp = strtotime($item['products_discount_end']);
                        $now = time();
                        if ($endTimestamp && $endTimestamp > $now) {
                            $hasDiscount = true;
                            $percent = (int)$item['products_discount_percent'];
                            if ($percent > 100) $percent = 100;
                            if ($percent < 0) $percent = 0;
                            $finalPrice = (int)($item['products_price'] * (100 - $percent) / 100);
                            $diff = $endTimestamp - $now;
                            $days = floor($diff / 86400);
                            $hours = floor(($diff % 86400) / 3600);
                            $minutes = floor(($diff % 3600) / 60);
                            $remainingText = 'تا پایان تخفیف: ';
                            if ($days > 0) {
                                $remainingText .= $days . ' روز ';
                            }
                            if ($hours > 0) {
                                $remainingText .= $hours . ' ساعت ';
                            }
                            if ($minutes > 0) {
                                $remainingText .= $minutes . ' دقیقه ';
                            }
                            if ($remainingText === 'تا پایان تخفیف: ') {
                                $remainingText .= 'کمتر از یک دقیقه';
                            }
                        }
                    }
                    ?>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="product-box">
                            <div class="pr-img">
                                <img src="<?php echo $item['products_img'] ?>?v=<?php echo time(); ?>"
                                    alt="<?php echo $item['products_name'] ?>">
                            </div>
                            <!--start icon-->
                            <div class="pr-icon">
                                <ul>
                                    <li><a href="#"><i class="ri-heart-line"></i></a></li>
                                    <li>
                                        <a href="#" class="add-to-cart"
                                            data-product-id="<?= $item['id'] ?>"
                                            data-name="<?= htmlspecialchars($item['products_name']) ?>"
                                            data-price="<?= $item['products_price'] ?>"
                                            data-image="<?= htmlspecialchars($item['products_img']) ?>">
                                            <i class="ri-shopping-cart-line"></i>
                                        </a>
                                    </li>
                                    <li><a href="#"><i class="ri-eye-line"></i></a></li>
                                </ul>
                            </div>
                            <!--end icon-->
                            <div class="pr-txt">
                                <h5><?php echo $item['products_name'] ?></h5>
                                <?php if ($hasDiscount): ?>
                                    <div>
                                        <span class="price text-muted text-decoration-line-through" style="font-size: 0.9rem;">
                                            <?= number_format($item['products_price'], 0, '.', ',') ?> تومان
                                        </span>
                                    </div>
                                    <div>
                                        <span class="price text-danger">
                                            <?= number_format($finalPrice, 0, '.', ',') ?> تومان
                                        </span>
                                        <span class="badge bg-success" style="font-size: 0.75rem;">
                                            <?php echo (int)$item['products_discount_percent']; ?>٪ تخفیف
                                        </span>
                                    </div>
                                    <div style="font-size: 0.8rem;" class="text-warning mt-1">
                                        <?php echo $remainingText; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="price"><?= number_format($item['products_price'], 0, '.', ',') ?> تومان</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
<?php
else:
?>
    <div class="container text-center py-5">
        <p>در حال حاضر محصولی موجود نیست.</p>
    </div>
<?php endif; ?>

<!-- حتماً jQuery رو لود کن (اگر هنوز نداری) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $(document).ready(function() {

        // جلوگیری از رفتار پیش‌فرض لینک
        $('.add-to-cart').on('click', function(e) {
            e.preventDefault();

            let $link = $(this);
            let productId = $link.data('product-id');

            // غیرفعال موقت + تغییر آیکون (اختیاری)
            $link.find('i').removeClass('ri-shopping-cart-line').addClass('ri-loader-4-line animate-spin');
            $link.css('pointer-events', 'none');

            $.ajax({
                url: 'add_to_cart.php', // فایل PHP که باید بسازی
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'add',
                    product_id: productId,
                    quantity: 1 // اگر تعداد انتخابی داری، اینجا مقدار input رو بذار
                },
                success: function(response) {
                    if (response.success) {
                        // موفقیت
                        showToast('محصول به سبد اضافه شد ✓', 'success');

                        // به‌روزرسانی تعداد سبد در هدر (اگر داری)
                        if (response.cart_count !== undefined) {
                            $('.cart-count').text(response.cart_count);
                        }

                        // تغییر ظاهر دکمه برای ۲ ثانیه (اختیاری)
                        $link.find('i').removeClass('ri-loader-4-line animate-spin').addClass('ri-check-line text-success');
                    } else {
                        showToast(response.message || 'خطایی رخ داد', 'danger');
                    }
                },
                error: function() {
                    showToast('خطا در ارتباط با سرور', 'danger');
                },
                complete: function() {
                    // برگرداندن حالت عادی بعد ۱.۵ ثانیه
                    setTimeout(() => {
                        $link.find('i').removeClass('ri-check-line text-success ri-loader-4-line animate-spin')
                            .addClass('ri-shopping-cart-line');
                        $link.css('pointer-events', 'auto');
                    }, 1500);
                }
            });
        });

        // تابع ساده toast (می‌تونی با SweetAlert2 یا toastr جایگزین کنی)
        function showToast(message, type = 'info') {
            const bg = type === 'success' ? 'bg-success' : type === 'danger' ? 'bg-danger' : 'bg-info';
            const toast = $(`
            <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
                <div class="toast align-items-center text-white ${bg} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">${message}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            </div>
        `);
            $('body').append(toast);
            new bootstrap.Toast(toast.find('.toast')).show();
            setTimeout(() => toast.remove(), 4000);
        }

    });
</script>