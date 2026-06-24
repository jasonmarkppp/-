<?php
/**
 * 修改用户信息页
 * 作者：赵贺
 */
$page_title = "修改资料 - 赵贺个人数码店";
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include("conn.php");
include("include/header.php");

$userid = intval($_SESSION['userid']);
$msg = '';

// 查询当前用户信息
$sql = "SELECT * FROM member WHERE id = $userid";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// 处理修改提交
if (isset($_POST['submit'])) {
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $phone_esc = mysqli_real_escape_string($conn, $phone);
    $email_esc = mysqli_real_escape_string($conn, $email);

    $update_sql = "UPDATE member SET phone = '$phone_esc', email = '$email_esc' WHERE id = $userid";

    if (mysqli_query($conn, $update_sql)) {
        $msg = 'success';
        // 重新查询
        $result = mysqli_query($conn, $sql);
        $user = mysqli_fetch_assoc($result);
    } else {
        $msg = '修改失败，请稍后重试';
    }
}
?>

<h1 class="page-title">修改个人资料</h1>

<div class="form-box">
    <?php if ($msg == 'success'): ?>
        <div class="msg-box msg-success">资料修改成功！</div>
    <?php elseif ($msg != ''): ?>
        <div class="msg-box msg-error"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form action="userupdate.php" method="post">
        <div class="form-group">
            <label>用户名：</label>
            <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
        </div>
        <div class="form-group">
            <label>手机号：</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" maxlength="11">
        </div>
        <div class="form-group">
            <label>邮箱：</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
        </div>
        <div style="text-align:center;">
            <button type="submit" name="submit" class="btn-primary">保存修改</button>
        </div>
    </form>
    <div class="form-links">
        <a href="welcome.php">返回会员中心</a>
    </div>
</div>

<?php
mysqli_close($conn);
include("include/footer.php");
?>
