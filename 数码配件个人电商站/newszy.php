<?php
/**
 * 新闻动态列表页
 * 作者：赵贺
 */
$page_title = "新闻动态 - 赵贺个人数码店";
include("conn.php");
include("include/header.php");

// 按时间倒序查询所有新闻
$sql = "SELECT * FROM news ORDER BY addtime DESC";
$result = mysqli_query($conn, $sql);
?>

<h1 class="page-title">新闻动态</h1>

<div class="news-list">
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($news = mysqli_fetch_assoc($result)): ?>
        <div class="news-item">
            <img src="<?php echo news_img($news['picture']); ?>" alt="">
            <div class="news-item-content">
                <h3><a href="newsdetail.php?id=<?php echo $news['id']; ?>"><?php echo htmlspecialchars($news['title']); ?></a></h3>
                <p class="time">发布时间：<?php echo $news['addtime']; ?></p>
                <p class="summary"><?php echo mb_substr(strip_tags($news['content']), 0, 100, 'utf-8'); ?>...</p>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center;padding:30px;color:#718096;">暂无新闻</p>
    <?php endif; ?>
</div>

<?php
mysqli_close($conn);
include("include/footer.php");
?>
