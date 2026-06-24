<?php
/**
 * 新闻添加页（后台）
 * 作者：赵贺
 */
include("conn.php");

$msg = '';

if (isset($_POST['submit'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $picture = trim($_POST['picture']);
    $addtime = date('Y-m-d H:i:s');

    if ($title == '' || $content == '') {
        $msg = '标题和内容不能为空';
    } else {
        $title_esc = mysqli_real_escape_string($conn, $title);
        $content_esc = mysqli_real_escape_string($conn, $content);
        $pic_esc = mysqli_real_escape_string($conn, $picture);

        $sql = "INSERT INTO news (title, content, picture, addtime) VALUES ('$title_esc', '$content_esc', '$pic_esc', '$addtime')";

        if (mysqli_query($conn, $sql)) {
            header("Location: htwhnews.php");
            exit;
        } else {
            $msg = '添加失败';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>添加新闻 - 后台管理</title>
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
    <h2 class="page-title">添加新闻</h2>
    <?php if ($msg): ?><div class="msg-box msg-error"><?php echo $msg; ?></div><?php endif; ?>
    <form class="admin-form" action="newsadd.php" method="post">
        <div class="form-group">
            <label>新闻标题：</label>
            <input type="text" name="title" required maxlength="50">
        </div>
        <div class="form-group">
            <label>配图文件名：</label>
            <input type="text" name="picture" maxlength="50" placeholder="如：n1.webp（放在images/news/目录）">
        </div>
        <div class="form-group">
            <label>新闻内容：</label>
            <textarea name="content" required style="height:200px;"></textarea>
        </div>
        <button type="submit" name="submit" class="btn-primary">提交添加</button>
        <a href="htwhnews.php" class="btn-primary" style="margin-left:10px;">返回列表</a>
    </form>
</div>
</body>
</html>
<?php mysqli_close($conn); ?>
