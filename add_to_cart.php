<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

$response = ['success' => false, 'message' => ''];

$action = isset($_POST['action']) ? $_POST['action'] : '';
if ($action !== 'add') {
    $response['message'] = 'درخواست نامعتبر است.';
    echo json_encode($response);
    exit;
}

$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($productId <= 0 || $quantity <= 0) {
    $response['message'] = 'اطلاعات محصول نامعتبر است.';
    echo json_encode($response);
    exit;
}

require_once 'c:/xampp/htdocs/Project/front_web/Config/db.php';

$productIdSql = (int)$productId;
$productQuery = "SELECT id, products_name, products_price, products_img FROM products WHERE id = $productIdSql LIMIT 1";
$productResult = mysqli_query($conn, $productQuery);

if (!$productResult || mysqli_num_rows($productResult) === 0) {
    $response['message'] = 'محصول یافت نشد.';
    echo json_encode($response);
    exit;
}

$productRow = mysqli_fetch_assoc($productResult);

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$productAdded = false;
foreach ($_SESSION['cart'] as $index => $cartItem) {
    if (isset($cartItem['id']) && (int)$cartItem['id'] === (int)$productRow['id']) {
        $currentQuantity = isset($cartItem['quantity']) ? (int)$cartItem['quantity'] : 0;
        $_SESSION['cart'][$index]['quantity'] = $currentQuantity + $quantity;
        $productAdded = true;
        break;
    }
}

if (!$productAdded) {
    $_SESSION['cart'][] = [
        'id'       => (int)$productRow['id'],
        'name'     => $productRow['products_name'],
        'price'    => (int)$productRow['products_price'],
        'image'    => $productRow['products_img'],
        'quantity' => $quantity
    ];
}

$cartCount = 0;
foreach ($_SESSION['cart'] as $cartItem) {
    if (isset($cartItem['quantity'])) {
        $cartCount += (int)$cartItem['quantity'];
    }
}

$response['success'] = true;
$response['message'] = 'به سبد خرید اضافه شد.';
$response['cart_count'] = $cartCount;

echo json_encode($response);
exit;
