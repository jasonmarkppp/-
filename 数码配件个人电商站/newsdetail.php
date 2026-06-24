<?php
/**
 * 新闻详情页
 * 作者：赵贺
 */
$page_title = "新闻详情 - 赵贺个人数码店";
include("conn.php");
include("include/header.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo '<div class="msg-box msg-error">新闻不存在</div>';
    include("include/footer.php");
    exit;
}

$sql = "SELECT * FROM news WHERE id = $id";
$result = mysqli_query($conn, $sql);
$news = mysqli_fetch_assoc($result);

if (!$news) {
    echo '<div class="msg-box msg-error">未找到该新闻</div>';
    include("include/footer.php");
    exit;
}
?>

<div class="news-detail">
    <h1><?php echo htmlspecialchars($news['title']); ?></h1>
    <p class="news-meta">发布时间：<?php echo $news['addtime']; ?></p>
    <?php if ($news['picture']): ?>
    <img class="news-img" src="<?php echo news_img($news['picture']); ?>" alt="">
    <?php endif; ?>
    <div class="news-body">
        <?php echo nl2br(htmlspecialchars($news['content'])); ?>
    </div>
    <p style="margin-top:20px;"><a href="newszy.php" class="btn-primary">返回新闻列表</a></p>
</div>

<?php
mysqli_close($conn);
include("include/footer.php");
?>
