<?php
/**
 * 加入购物车逻辑页
 * 作者：赵贺
 */
session_start();
include("conn.php");

// 获取商品ID和数量
$id = isset($_POST['id']) ? intval($_POST['id']) : (isset($_GET['id']) ? intval($_GET['id']) : 0);
$qty = isset($_POST['qty']) ? intval($_POST['qty']) : 1;

if ($id <= 0 || $qty <= 0) {
    header("Location: index.php");
    exit;
}

// 查询商品是否存在
$sql = "SELECT * FROM product WHERE ID = $id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    header("Location: index.php");
    exit;
}

// 检查库存
if ($qty > $product['number']) {
    $qty = $product['number'];
}

// 初始化购物车Session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// 如果购物车中已有该商品，累加数量
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id] += $qty;
} else {
    $_SESSION['cart'][$id] = $qty;
}

// 不超过库存
if ($_SESSION['cart'][$id] > $product['number']) {
    $_SESSION['cart'][$id] = $product['number'];
}

mysqli_close($conn);

// 跳转到购物车页面
header("Location: showcart.php");
exit;
?>
