<?php
/**
 * 搜索结果页
 * 作者：赵贺
 */
$page_title = "搜索结果 - 赵贺个人数码店";
include("conn.php");
include("include/header.php");

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
?>

<h1 class="page-title">搜索结果</h1>

<?php if ($keyword == ''): ?>
    <div class="no-result">请输入搜索关键词</div>
<?php else: ?>
    <?php
    $keyword_esc = mysqli_real_escape_string($conn, $keyword);
    $sql = "SELECT * FROM product WHERE name LIKE '%$keyword_esc%' OR classification LIKE '%$keyword_esc%' ORDER BY ID DESC";
    $result = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($result);
    ?>
    <p class="search-info">搜索 "<strong><?php echo htmlspecialchars($keyword); ?></strong>" 共找到 <?php echo $count; ?> 个商品</p>

    <?php if ($count > 0): ?>
        <div class="product-grid">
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
        </div>
    <?php else: ?>
        <div class="no-result">没有找到相关商品，请换个关键词试试</div>
    <?php endif; ?>
<?php endif; ?>

<?php
mysqli_close($conn);
include("include/footer.php");
?>
