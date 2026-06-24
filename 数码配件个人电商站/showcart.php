<?php
/**
 * 购物车页面
 * 作者：赵贺
 */
$page_title = "购物车 - 赵贺个人数码店";
session_start();
include("conn.php");
include("include/header.php");

// 处理修改数量
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    if (isset($_POST['qty']) && is_array($_POST['qty'])) {
        foreach ($_POST['qty'] as $pid => $quantity) {
            $pid = intval($pid);
            $quantity = intval($quantity);
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$pid]);
            } else {
                $_SESSION['cart'][$pid] = $quantity;
            }
        }
    }
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
$total = 0;
?>

<h1 class="page-title">我的购物车</h1>

<?php if (empty($cart)): ?>
    <div class="cart-empty">
        <p>购物车是空的，快去挑选心仪的商品吧！</p>
        <a href="index.php" class="btn-primary" style="margin-top:15px;">去购物</a>
    </div>
<?php else: ?>
    <form action="showcart.php" method="post">
        <table class="cart-table">
            <tr>
                <th>图片</th>
                <th>商品名称</th>
                <th>单价</th>
                <th>数量</th>
                <th>小计</th>
                <th>操作</th>
            </tr>
            <?php foreach ($cart as $pid => $qty): ?>
                <?php
                $sql = "SELECT * FROM product WHERE ID = " . intval($pid);
                $result = mysqli_query($conn, $sql);
                $item = mysqli_fetch_assoc($result);
                if (!$item) continue;
                $subtotal = $item['price'] * $qty;
                $total += $subtotal;
                ?>
                <tr>
                    <td><img src="<?php echo product_img($item['picture']); ?>" alt=""></td>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td>&yen;<?php echo number_format($item['price'], 2); ?></td>
                    <td>
                        <input type="number" name="qty[<?php echo $pid; ?>]" value="<?php echo $qty; ?>" min="1" max="<?php echo $item['number']; ?>" style="width:60px;padding:5px;text-align:center;">
                    </td>
                    <td>&yen;<?php echo number_format($subtotal, 2); ?></td>
                    <td><a href="removegwc.php?id=<?php echo $pid; ?>" class="btn-danger" onclick="return confirm('确定删除该商品？');">删除</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <div class="cart-total">
            合计：&yen;<?php echo number_format($total, 2); ?>
        </div>
        <div style="text-align:right;margin-top:15px;">
            <button type="submit" name="update_cart" class="btn-primary">更新数量</button>
            <a href="index.php" class="btn-primary" style="margin-left:10px;">继续购物</a>
        </div>
    </form>
<?php endif; ?>

<?php
mysqli_close($conn);
include("include/footer.php");
?>
