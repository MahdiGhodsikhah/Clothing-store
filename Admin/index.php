<?php
session_start();
if (!isset($_SESSION['user']) || strtolower($_SESSION['user']['role']) !== 'admin') {
    header('Location: ../');
    exit;
}
require_once 'c:/xampp/htdocs/Project/front_web/Config/db.php';

$section = isset($_GET['section']) ? $_GET['section'] : 'brands';
$allowed = ['brands', 'products', 'news', 'comments', 'offers', 'users', 'slider', 'category'];
if (!in_array($section, $allowed)) $section = 'brands';

?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل ادمین</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="adminstyle.css?v=<?php echo time(); ?>">
</head>

<body>
    <div class="admin-layout container-fluid">
        <aside class="sidebar">
            <div class="admin-info">
                <div class="d-flex align-items-center">
                    <img src="../<?php echo $_SESSION['user']['image']; ?>?v=<?php echo time(); ?>" class="rounded-circle me-2" style="width:36px;height:36px;object-fit:cover" alt="">
                    <div>
                        <div class="fw-bold"><?php echo $_SESSION['user']['name']; ?></div>
                        <small class="text-muted">خوش آمدید به پنل ادمین</small>
                    </div>
                </div>
            </div>
            <nav>
                <a href="?section=brands" class="<?php echo $section   === 'brands'   ? 'active' : ''; ?>">Brands</a>
                <a href="?section=products" class="<?php echo $section === 'products' ? 'active' : ''; ?>">Products</a>
                <a href="?section=category" class="<?php echo $section === 'category' ? 'active' : ''; ?>">Category</a>
                <a href="?section=slider" class="<?php echo $section   === 'slider'   ? 'active' : ''; ?>">Slider</a>
                <a href="?section=news" class="<?php echo $section     === 'news'     ? 'active' : ''; ?>">News</a>
                <a href="?section=comments" class="<?php echo $section === 'comments' ? 'active' : ''; ?>">Comments</a>
                <a href="?section=offers" class="<?php echo $section   === 'offers'   ? 'active' : ''; ?>">Offers</a>
                <a href="?section=users" class="<?php echo $section    === 'users'    ? 'active' : ''; ?>">Users</a>
                <hr>
                <a href="../" class="text-danger">بازگشت به سایت</a>
                <a href="../Auth/logout.php" class="text-danger">خروج</a>
            </nav>
        </aside>
        <main class="content">
            <div class="header-bar d-flex justify-content-between align-items-center">
                <div>مدیریت: <?php echo strtoupper($section); ?></div>
                <div><?php echo date('Y-m-d H:i'); ?></div>
            </div>
            <div class="card border-0 rounded-3 shadow-sm p-3">
                <?php
                $map = [
                    'brands'   => __DIR__ . '/brands.php',
                    'products' => __DIR__ . '/products.php',
                    'category' => __DIR__ . '/category.php',
                    'slider'   => __DIR__ . '/slider.php',
                    'news'     => __DIR__ . '/news.php',
                    'comments' => __DIR__ . '/comments.php',
                    'offers'   => __DIR__ . '/offers.php',
                    'users'    => __DIR__ . '/users.php',
                ];
                $file = $map[$section];
                if (file_exists($file)) {
                    include $file;
                } else {
                    echo '<div class="alert alert-warning">فایل بخش موردنظر یافت نشد.</div>';
                }
                ?>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
