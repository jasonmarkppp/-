<?php
/**
 * 商品修改页（后台）
 * 作者：赵贺
 */
include("conn.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$msg = '';

if ($id <= 0) {
    header("Location: htwh.php");
    exit;
}

// 查询原有商品信息
$sql = "SELECT * FROM product WHERE ID = $id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    header("Location: htwh.php");
    exit;
}

// 处理修改提交
if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $classification = trim($_POST['classification']);
    $number = intval($_POST['number']);
    $picture = trim($_POST['picture']);
    $introduce = trim($_POST['introduce']);

    $name_esc = mysqli_real_escape_string($conn, $name);
    $class_esc = mysqli_real_escape_string($conn, $classification);
    $pic_esc = mysqli_real_escape_string($conn, $picture);
    $intro_esc = mysqli_real_escape_string($conn, $introduce);

    $update_sql = "UPDATE product SET picture='$pic_esc', name='$name_esc', price=$price, introduce='$intro_esc', classification='$class_esc', number=$number WHERE ID=$id";

    if (mysqli_query($conn, $update_sql)) {
        header("Location: htwh.php");
        exit;
    } else {
        $msg = '修改失败';
    }

    // 重新查询
    $result = mysqli_query($conn, $sql);
    $product = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>修改商品 - 后台管理</title>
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
    <h2 class="page-title">修改商品</h2>
    <?php if ($msg): ?><div class="msg-box msg-error"><?php echo $msg; ?></div><?php endif; ?>
    <form class="admin-form" action="update.php?id=<?php echo $id; ?>" method="post">
        <div class="form-group">
            <label>商品名称：</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required maxlength="10">
        </div>
        <div class="form-group">
            <label>商品价格：</label>
            <input type="number" name="price" value="<?php echo $product['price']; ?>" required step="0.01">
        </div>
        <div class="form-group">
            <label>商品分类：</label>
            <input type="text" name="classification" value="<?php echo htmlspecialchars($product['classification']); ?>" maxlength="10">
        </div>
        <div class="form-group">
            <label>库存数量：</label>
            <input type="number" name="number" value="<?php echo $product['number']; ?>" required min="0">
        </div>
        <div class="form-group">
            <label>图片文件名：</label>
            <input type="text" name="picture" value="<?php echo htmlspecialchars($product['picture']); ?>" maxlength="10">
        </div>
        <div class="form-group">
            <label>商品详情介绍：</label>
            <textarea name="introduce" required><?php echo htmlspecialchars($product['introduce']); ?></textarea>
        </div>
        <button type="submit" name="submit" class="btn-primary">保存修改</button>
        <a href="htwh.php" class="btn-primary" style="margin-left:10px;">返回列表</a>
    </form>
</div>
</body>
</html>
<?php mysqli_close($conn); ?>
