<?php
/**
 * 新闻修改页（后台）
 * 作者：赵贺
 */
include("conn.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$msg = '';

if ($id <= 0) {
    header("Location: htwhnews.php");
    exit;
}

$sql = "SELECT * FROM news WHERE id = $id";
$result = mysqli_query($conn, $sql);
$news = mysqli_fetch_assoc($result);

if (!$news) {
    header("Location: htwhnews.php");
    exit;
}

if (isset($_POST['submit'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $picture = trim($_POST['picture']);

    $title_esc = mysqli_real_escape_string($conn, $title);
    $content_esc = mysqli_real_escape_string($conn, $content);
    $pic_esc = mysqli_real_escape_string($conn, $picture);

    $update_sql = "UPDATE news SET title='$title_esc', content='$content_esc', picture='$pic_esc' WHERE id=$id";

    if (mysqli_query($conn, $update_sql)) {
        header("Location: htwhnews.php");
        exit;
    } else {
        $msg = '修改失败';
    }

    $result = mysqli_query($conn, $sql);
    $news = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>修改新闻 - 后台管理</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="admin-header">
    <h1>赵贺数码店 - 后台管理</h1>
    <a href="index.php" style="color:#4299e1;text-decoration:none;">返回前台</a>
</div>
<div class="admin-nav">
    <a href="htwh.php">商品管理</a>
    <a href="htwhnews.php" class="active">新闻管理</a>
</div>
<div class="admin-content">
    <h2 class="page-title">修改新闻</h2>
    <?php if ($msg): ?><div class="msg-box msg-error"><?php echo $msg; ?></div><?php endif; ?>
    <form class="admin-form" action="newsupd.php?id=<?php echo $id; ?>" method="post">
        <div class="form-group">
            <label>新闻标题：</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($news['title']); ?>" required maxlength="50">
        </div>
        <div class="form-group">
            <label>配图文件名：</label>
            <input type="text" name="picture" value="<?php echo htmlspecialchars($news['picture']); ?>" maxlength="50">
        </div>
        <div class="form-group">
            <label>新闻内容：</label>
            <textarea name="content" required style="height:200px;"><?php echo htmlspecialchars($news['content']); ?></textarea>
        </div>
        <button type="submit" name="submit" class="btn-primary">保存修改</button>
        <a href="htwhnews.php" class="btn-primary" style="margin-left:10px;">返回列表</a>
    </form>
</div>
</body>
</html>
<?php mysqli_close($conn); ?>
