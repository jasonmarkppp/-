<?php
/**
 * 商品添加页（后台）
 * 作者：赵贺
 */
include("conn.php");

$msg = '';

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $classification = trim($_POST['classification']);
    $number = intval($_POST['number']);
    $picture = trim($_POST['picture']);
    $introduce = trim($_POST['introduce']);

    if ($name == '' || $price <= 0) {
        $msg = '请填写完整的商品信息';
    } else {
        $name_esc = mysqli_real_escape_string($conn, $name);
        $class_esc = mysqli_real_escape_string($conn, $classification);
        $pic_esc = mysqli_real_escape_string($conn, $picture);
        $intro_esc = mysqli_real_escape_string($conn, $introduce);

        $sql = "INSERT INTO product (picture, name, price, introduce, classification, number) VALUES ('$pic_esc', '$name_esc', $price, '$intro_esc', '$class_esc', $number)";

        if (mysqli_query($conn, $sql)) {
            header("Location: htwh.php");
            exit;
        } else {
            $msg = '添加失败：' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>添加商品 - 后台管理</title>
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
    <h2 class="page-title">添加商品</h2>
    <?php if ($msg): ?><div class="msg-box msg-error"><?php echo $msg; ?></div><?php endif; ?>
    <form class="admin-form" action="insert.php" method="post">
        <div class="form-group">
            <label>商品名称：</label>
            <input type="text" name="name" required maxlength="10" placeholder="最多10个字符">
        </div>
        <div class="form-group">
            <label>商品价格：</label>
            <input type="number" name="price" required step="0.01" min="0.01">
        </div>
        <div class="form-group">
            <label>商品分类：</label>
            <input type="text" name="classification" maxlength="10" placeholder="如：数据线">
        </div>
        <div class="form-group">
            <label>库存数量：</label>
            <input type="number" name="number" required min="0" value="100">
        </div>
        <div class="form-group">
            <label>图片文件名：</label>
            <input type="text" name="picture" maxlength="10" placeholder="如：p1.webp（放在images/product/目录）">
        </div>
        <div class="form-group">
            <label>商品详情介绍：</label>
            <textarea name="introduce" required></textarea>
        </div>
        <button type="submit" name="submit" class="btn-primary">提交添加</button>
        <a href="htwh.php" class="btn-primary" style="margin-left:10px;">返回列表</a>
    </form>
</div>
</body>
</html>
<?php mysqli_close($conn); ?>
