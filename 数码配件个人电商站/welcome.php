<?php
/**
 * 会员中心页
 * 作者：赵贺
 */
$page_title = "会员中心 - 赵贺个人数码店";
session_start();

// 检查是否登录
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include("conn.php");
include("include/header.php");

// 查询当前用户信息
$userid = intval($_SESSION['userid']);
$sql = "SELECT * FROM member WHERE id = $userid";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<h1 class="page-title">会员中心</h1>

<div class="user-info-box">
    <h2 style="text-align:center;color:#1a3a5c;margin-bottom:20px;">欢迎，<?php echo htmlspecialchars($user['username']); ?>！</h2>
    <p><span>用户名：</span><?php echo htmlspecialchars($user['username']); ?></p>
    <p><span>手机号：</span><?php echo htmlspecialchars($user['phone']); ?></p>
    <p><span>邮箱：</span><?php echo htmlspecialchars($user['email']); ?></p>
    <p><span>注册时间：</span><?php echo $user['regtime']; ?></p>
    <div class="user-actions">
        <a href="userupdate.php" class="btn-primary">修改资料</a>
        <a href="logout.php" class="btn-danger">退出登录</a>
        <a href="index.php" class="btn-primary">返回首页</a>
    </div>
</div>

<?php
mysqli_close($conn);
include("include/footer.php");
?>
