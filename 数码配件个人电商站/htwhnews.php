<?php
/**
 * 新闻管理主页（后台）
 * 作者：赵贺
 */
include("conn.php");

$sql = "SELECT * FROM news ORDER BY addtime DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>新闻管理 - 赵贺数码店后台</title>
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
    <h2 class="page-title">新闻管理</h2>
    <div class="admin-toolbar">
        <a href="newsadd.php" class="btn-success">+ 添加新闻</a>
    </div>
    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>标题</th>
            <th>配图</th>
            <th>发布时间</th>
            <th>操作</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><img src="<?php echo news_img($row['picture']); ?>" alt=""></td>
            <td><?php echo $row['addtime']; ?></td>
            <td>
                <a href="newsupd.php?id=<?php echo $row['id']; ?>" class="btn-warning">修改</a>
                <a href="newsdele.php?id=<?php echo $row['id']; ?>" class="btn-danger" onclick="return confirm('确定删除该新闻？');">删除</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
<?php mysqli_close($conn); ?>
