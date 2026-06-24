<?php
/**
 * 删除购物车商品页
 * 作者：赵贺
 */
session_start();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0 && isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

header("Location: showcart.php");
exit;
?>
