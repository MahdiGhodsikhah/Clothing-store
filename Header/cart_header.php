<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['remove_id'])) {
    $removeId = (int)$_GET['remove_id'];
    if ($removeId > 0 && isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $index => $cartItem) {
            if (isset($cartItem['id']) && (int)$cartItem['id'] === $removeId) {
                unset($_SESSION['cart'][$index]);
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header('Location: cart_header.php');
    exit;
}

$cartPageStyles = [
    '../style.css',
    'headerstyle.css',
    '../Main/includes/slider/sliderstyle.css',
    '../Main/includes/category/categorystyle.css',
    '../Main/includes/products/productstyle.css',
    '../Main/includes/offers/offerstyle.css',
    '../Main/includes/brands/brandstyle.css',
    '../Main/includes/comments/commentsstyle.css',
    '../Main/includes/news/newsstyle.css',
    '../Footer/footerstyle.css',
];
$cartItems = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];
$totalItems = 0;
$totalPrice = 0;
foreach ($cartItems as $cartItem) {
    $quantity = isset($cartItem['quantity']) ? (int)$cartItem['quantity'] : 0;
    $price = isset($cartItem['price']) ? (int)$cartItem['price'] : 0;
    if ($quantity > 0 && $price >= 0) {
        $totalItems += $quantity;
        $totalPrice += $quantity * $price;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سبد خرید | هپی شاپ</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.8.0/fonts/remixicon.css" rel="stylesheet">

    <?php foreach ($cartPageStyles as $stylePath): ?>
        <link rel="stylesheet" href="<?php echo $stylePath; ?>?v=<?php echo time(); ?>">
    <?php endforeach; ?>
</head>
<body>

<?php require_once __DIR__ . '/header.php'; ?>

<main class="py-5" style="background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 40%, #ffffff 100%); min-height: 70vh;">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8 text-center">
                <h1 class="fw-bold mb-3" style="font-size: 2rem;">سبد خرید</h1>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-12">
                <div class="card border-0 shadow-sm h-100 mx-auto" style="max-width: 720px;">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <h5 class="mb-2">آیتم‌های سبد خرید</h5>
                        </div>

                        <?php if (empty($cartItems) || $totalItems === 0): ?>
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="ri-shopping-bag-3-line" style="font-size: 3.5rem; color: #9ca3af;"></i>
                                </div>
                                <h5 class="mb-2">سبد خرید خالی است</h5>
                                <p class="text-muted mb-4">
                                    به فروشگاه برگردید و محصولات مورد علاقه‌تان را اضافه کنید.
                                </p>
                                <a href="../index.php" class="btn btn-outline-primary px-4">
                                    بازگشت به فروشگاه
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="mb-4">
                                <?php foreach ($cartItems as $cartItem): ?>
                                    <?php
                                    $itemQuantity = isset($cartItem['quantity']) ? (int)$cartItem['quantity'] : 0;
                                    $itemPrice = isset($cartItem['price']) ? (int)$cartItem['price'] : 0;
                                    if ($itemQuantity <= 0) {
                                        continue;
                                    }
                                    $itemTotal = $itemQuantity * $itemPrice;
                                    ?>
                                    <div class="d-flex align-items-center justify-content-between py-3 border-bottom">
                                        <div class="d-flex align-items-center">
                                            <div style="width:64px;height:64px;border-radius:12px;overflow:hidden;margin-left:12px;">
                                                <img src="<?php echo '../' . htmlspecialchars(ltrim($cartItem['image'], '/')); ?>?v=<?php echo time(); ?>" alt="<?php echo htmlspecialchars($cartItem['name']); ?>" style="width:100%;height:100%;object-fit:cover;">
                                            </div>
                                            <div>
                                                <div class="fw-semibold mb-1">
                                                    <?php echo htmlspecialchars($cartItem['name']); ?>
                                                </div>
                                                <div class="text-muted" style="font-size:0.85rem;">
                                                    قیمت واحد:
                                                    <?php echo number_format($itemPrice, 0, '.', ','); ?>
                                                    تومان
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div>تعداد: <?php echo $itemQuantity; ?></div>
                                            <div class="fw-semibold mb-2">
                                                <?php echo number_format($itemTotal, 0, '.', ','); ?> تومان
                                            </div>
                                            <a href="?remove_id=<?php echo (int)$cartItem['id']; ?>" class="btn btn-sm btn-outline-danger">
                                                حذف
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">تعداد آیتم‌ها</span>
                                    <span class="fw-semibold"><?php echo $totalItems; ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted">جمع کل</span>
                                    <span class="fw-semibold"><?php echo number_format($totalPrice, 0, '.', ','); ?> تومان</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <a href="../index.php" class="btn btn-outline-secondary">
                                        ادامه خرید
                                    </a>
                                    <button class="btn btn-primary" disabled>
                                        ادامه پرداخت
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../Footer/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
