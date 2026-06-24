<?php
/**
 * 首页
 * 作者：赵贺
 */
$page_title = "首页 - 赵贺个人数码店";
include("conn.php");
include("include/header.php");

// 查询热销商品（库存较少的视为热销，取前4条）
$sql_hot = "SELECT * FROM product ORDER BY number ASC LIMIT 4";
$result_hot = mysqli_query($conn, $sql_hot);

// 查询新品推荐（按ID倒序，最新上架）
$sql_new = "SELECT * FROM product ORDER BY ID DESC LIMIT 4";
$result_new = mysqli_query($conn, $sql_new);

// 查询新闻快讯（最新3条）
$sql_news = "SELECT * FROM news ORDER BY addtime DESC LIMIT 3";
$result_news = mysqli_query($conn, $sql_news);

// 查询所有分类
$sql_cat = "SELECT DISTINCT classification FROM product";
$result_cat = mysqli_query($conn, $sql_cat);
?>

<!-- 轮播Banner -->
<div class="banner" id="banner">
    <div class="banner-slide active">
        <img src="<?php echo static_img('banner1.webp'); ?>" alt="数码配件促销">
        <div class="banner-text">
            <h2>品质数码配件</h2>
            <p>精选好物，畅享科技生活</p>
        </div>
    </div>
    <div class="banner-slide">
        <img src="<?php echo static_img('banner2.webp'); ?>" alt="新品上市">
        <div class="banner-text">
            <h2>新品上市</h2>
            <p>最新配件，抢先体验</p>
        </div>
    </div>
    <div class="banner-slide">
        <img src="<?php echo static_img('banner3.webp'); ?>" alt="限时优惠">
        <div class="banner-text">
            <h2>限时优惠</h2>
            <p>满100减20，更多惊喜</p>
        </div>
    </div>
    <div class="banner-dots">
        <span class="active" onclick="showSlide(0)"></span>
        <span onclick="showSlide(1)"></span>
        <span onclick="showSlide(2)"></span>
    </div>
</div>

<!-- 商品分类导航 -->
<h2 class="section-title">商品分类</h2>
<div class="category-nav">
    <?php while ($cat = mysqli_fetch_assoc($result_cat)): ?>
    <a href="searchresult.php?keyword=<?php echo urlencode($cat['classification']); ?>"><?php echo htmlspecialchars($cat['classification']); ?></a>
    <?php endwhile; ?>
</div>

<!-- 热销商品 -->
<h2 class="section-title">热销商品</h2>
<div class="product-grid">
    <?php while ($row = mysqli_fetch_assoc($result_hot)): ?>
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

<!-- 新品推荐 -->
<h2 class="section-title">新品推荐</h2>
<div class="product-grid">
    <?php while ($row = mysqli_fetch_assoc($result_new)): ?>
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

<!-- 新闻快讯 -->
<h2 class="section-title">新闻快讯</h2>
<div class="news-list">
    <?php while ($news = mysqli_fetch_assoc($result_news)): ?>
    <div class="news-item">
        <img src="<?php echo news_img($news['picture']); ?>" alt="">
        <div class="news-item-content">
            <h3><a href="newsdetail.php?id=<?php echo $news['id']; ?>"><?php echo htmlspecialchars($news['title']); ?></a></h3>
            <p class="time"><?php echo $news['addtime']; ?></p>
            <p class="summary"><?php echo mb_substr(strip_tags($news['content']), 0, 60, 'utf-8'); ?>...</p>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<script>
// 轮播图切换
var slides = document.querySelectorAll('.banner-slide');
var dots = document.querySelectorAll('.banner-dots span');
var current = 0;

function showSlide(n) {
    slides[current].classList.remove('active');
    dots[current].classList.remove('active');
    current = n;
    slides[current].classList.add('active');
    dots[current].classList.add('active');
}

// 自动轮播，每4秒切换
setInterval(function() {
    var next = (current + 1) % slides.length;
    showSlide(next);
}, 4000);
</script>

<?php
mysqli_close($conn);
include("include/footer.php");
?>
