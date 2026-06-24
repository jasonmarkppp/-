<?php
/**
 * 商品详情页
 * 作者：赵贺
 */
$page_title = "商品详情 - 赵贺个人数码店";
include("conn.php");
include("include/header.php");

// 获取商品ID参数
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo '<div class="msg-box msg-error">商品不存在</div>';
    echo '<p style="text-align:center;"><a href="index.php" class="btn-primary">返回首页</a></p>';
    include("include/footer.php");
    exit;
}

// 查询商品信息
$sql = "SELECT * FROM product WHERE ID = $id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo '<div class="msg-box msg-error">未找到该商品</div>';
    echo '<p style="text-align:center;"><a href="index.php" class="btn-primary">返回首页</a></p>';
    include("include/footer.php");
    exit;
}
?>

<h1 class="page-title">商品详情</h1>

<div class="product-detail">
    <div class="detail-img">
        <img src="<?php echo product_img($product['picture']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
    </div>
    <div class="detail-info">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <p class="detail-price">&yen;<?php echo number_format($product['price'], 2); ?></p>
        <p class="detail-stock">库存：<?php echo $product['number']; ?> 件</p>
        <p class="detail-category">分类：<?php echo htmlspecialchars($product['classification']); ?></p>
        <div class="detail-intro">
            <strong>商品介绍：</strong><br>
            <?php echo nl2br(htmlspecialchars($product['introduce'])); ?>
        </div>
        <!-- 加入购物车表单 -->
        <form class="add-cart-form" action="addgouwuche.php" method="post">
            <input type="hidden" name="id" value="<?php echo $product['ID']; ?>">
            <label>数量：</label>
            <input type="number" name="qty" value="1" min="1" max="<?php echo $product['number']; ?>">
            <button type="submit" class="btn-primary">加入购物车</button>
        </form>
    </div>
</div>

<?php
mysqli_close($conn);
include("include/footer.php");
?>
