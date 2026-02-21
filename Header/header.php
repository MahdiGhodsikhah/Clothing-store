<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentScriptPath = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
$userImageBasePath = (strpos($currentScriptPath, '/Header/') !== false) ? '../' : '';
//card icon
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $cartItem) {
        if (isset($cartItem['quantity'])) {
            $cartCount += (int)$cartItem['quantity'];
        }
    }
}
?>

<header class="header">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/Project/front_web/index.php">هپی <span>شاپ</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 text-center">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">خانه</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">درباره ما</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">فروشگاه</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">محصولات جدید</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">تخفیف‌ها</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#">تماس با ما</a>
                    </li>
                </ul>

                <div class="search-icon">
                    <i class="ri-search-line"></i>
                </div>

                <div class="shop-icon">
                    <ul>
                        <li><a href="#"><i class="ri-heart-line"></i></a></li>
                        <!--icon card shopping -->
                        <li class="position-relative">
                            <a href="Header/cart_header.php" class="d-flex align-items-center justify-content-center position-relative">
                                <i class="ri-shopping-bag-line fs-5"></i>
                                <span class="cart-count badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle">
                                    <?php echo $cartCount; ?>
                                </span>
                            </a>
                        </li>

                        <?php if (isset($_SESSION['user'])): ?>
                            <?php if (strtolower($_SESSION['user']['role']) === 'admin'): ?>
                                <li><a href="Admin/index.php?section=brands"><i class="ri-admin-line"></i></a></li>
                            <?php endif; ?>
                            <li class="d-flex align-items-center">
                                <img src="<?= $userImageBasePath . ltrim($_SESSION['user']['image'], '/'); ?>" alt="<?= $_SESSION['user']['name'] ?>" class="rounded-circle" style="width:32px;height:32px;object-fit:cover;">
                                <span class="ms-2"><?= $_SESSION['user']['name'] ?></span>
                            </li>
                            <li><a href="Auth/logout.php"><i class="ri-logout-box-line"></i></a></li>
                        <?php else: ?>
                            <li><a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"><i class="ri-user-line"></i></a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>

<?php if (isset($_SESSION['flash']) && (!isset($_SESSION['flash']['modal']) || $_SESSION['flash']['type'] === 'success')): ?>
    <div class="container mt-3">
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show text-center" role="alert">
            <?= htmlspecialchars($_SESSION['flash']['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ورود</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="Auth/login.php">
                <div class="modal-body">
                    <?php if (isset($_SESSION['flash']) && isset($_SESSION['flash']['modal']) && $_SESSION['flash']['modal'] === 'login'): ?>
                        <div class="alert alert-<?= $_SESSION['flash']['type'] ?> mb-3" role="alert">
                            <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                        </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">نام کاربری</label>
                        <input type="text" name="username" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">رمز عبور</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="text-center">
                        <a href="#" data-bs-target="#registerModal" data-bs-toggle="modal" data-bs-dismiss="modal">ثبت‌نام</a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary w-100">ورود</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ثبت‌نام</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="Auth/register.php" enctype="multipart/form-data">
                <div class="modal-body">
                    <?php if (isset($_SESSION['flash']) && isset($_SESSION['flash']['modal']) && $_SESSION['flash']['modal'] === 'register'): ?>
                        <div class="alert alert-<?= $_SESSION['flash']['type'] ?> mb-3" role="alert">
                            <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                        </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">نام</label>
                        <input type="text" name="name" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">نام کاربری</label>
                        <input type="text" name="username" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ایمیل</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">رمز عبور</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">عکس (jpg یا png، حداکثر 2MB)</label>
                        <input type="file" name="user_image" class="form-control" accept=".jpg,.jpeg,.png">
                    </div>
                    <div class="text-center">
                        <a href="#" data-bs-target="#loginModal" data-bs-toggle="modal" data-bs-dismiss="modal">ورود</a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success w-100">ثبت‌نام</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php if (isset($_SESSION['flash']) && isset($_SESSION['flash']['modal'])): ?>
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            var m = '<?php echo $_SESSION['flash']['modal']; ?>';
            var id = m === 'login' ? 'loginModal' : (m === 'register' ? 'registerModal' : '');
            if (id) {
                var el = document.getElementById(id);
                if (el && typeof bootstrap !== 'undefined') {
                    var modal = new bootstrap.Modal(el);
                    modal.show();
                }
            }
        });
    </script>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>