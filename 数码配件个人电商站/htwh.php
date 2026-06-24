<?php
/**
 * 商品管理主页（后台）
 * 作者：赵贺
 */
include("conn.php");

// 查询所有商品
$sql = "SELECT * FROM product ORDER BY ID DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>商品管理 - 赵贺数码店后台</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="admin-header">
    <h1>赵贺数码店 - 后台管理</h1>
    <a href="index.php" style="color:#4299e1;text-decoration:none;">返回前台</a>
</div>
<div class="admin-nav">
    <a href="htwh.php" class="active">商品管理</a>
    <a href="htwhnews.php">新闻管理</a>
</div>
<div class="admin-content">
    <h2 class="page-title">商品管理</h2>
    <div class="admin-toolbar">
        <a href="insert.php" class="btn-success">+ 添加商品</a>
    </div>
    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>图片</th>
            <th>名称</th>
            <th>价格</th>
            <th>分类</th>
            <th>库存</th>
            <th>操作</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['ID']; ?></td>
            <td><img src="<?php echo product_img($row['picture']); ?>" alt=""></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td>&yen;<?php echo number_format($row['price'], 2); ?></td>
            <td><?php echo htmlspecialchars($row['classification']); ?></td>
            <td><?php echo $row['number']; ?></td>
            <td>
                <a href="update.php?id=<?php echo $row['ID']; ?>" class="btn-warning">修改</a>
                <a href="delete.php?id=<?php echo $row['ID']; ?>" class="btn-danger" onclick="return confirm('确定删除该商品？');">删除</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
<?php mysqli_close($conn); ?>
