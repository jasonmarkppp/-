<?php
/**
 * 新品上市页
 * 作者：赵贺
 */
$page_title = "新品上市 - 赵贺个人数码店";
include("conn.php");
include("include/header.php");

// 按ID倒序展示最新上架商品
$sql = "SELECT * FROM product ORDER BY ID DESC";
$result = mysqli_query($conn, $sql);
?>

<h1 class="page-title">新品上市</h1>
<p style="color:#718096;margin-bottom:20px;">最新上架的数码配件，抢先体验科技新品</p>

<div class="product-grid">
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="product-card">
            <img src="<?php echo product_img($row['picture']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
            <div class="product-info">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p class="price">&yen;<?php echo number_format($row['price'], 2); ?></p>
                <p class="category"><?php echo htmlspecialchars($row['classification']); ?></p>
                <a href="xqym.php?id=<?php echo $row['ID']; ?>" class="btn">查看详情</a>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="no-result">暂无新品</p>
    <?php endif; ?>
</div>

<?php
mysqli_close($conn);
include("include/footer.php");
?>
