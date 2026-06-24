<?php
/**
 * 注册页
 * 作者：赵贺
 */
$page_title = "用户注册 - 赵贺个人数码店";
include("conn.php");
include("include/header.php");

$msg = '';

// 处理注册提交
if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $password2 = trim($_POST['password2']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    // 基本验证
    if ($username == '' || $password == '') {
        $msg = '用户名和密码不能为空';
    } elseif ($password != $password2) {
        $msg = '两次密码输入不一致';
    } elseif (strlen($username) > 20) {
        $msg = '用户名不能超过20个字符';
    } else {
        // 检查用户名是否已存在
        $username_esc = mysqli_real_escape_string($conn, $username);
        $check_sql = "SELECT id FROM member WHERE username = '$username_esc'";
        $check_result = mysqli_query($conn, $check_sql);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $msg = '用户名已存在，请换一个';
        } else {
            // 写入数据库
            $password_md5 = md5($password);
            $phone_esc = mysqli_real_escape_string($conn, $phone);
            $email_esc = mysqli_real_escape_string($conn, $email);
            $regtime = date('Y-m-d H:i:s');

            $insert_sql = "INSERT INTO member (username, password, phone, email, regtime) VALUES ('$username_esc', '$password_md5', '$phone_esc', '$email_esc', '$regtime')";

            if (mysqli_query($conn, $insert_sql)) {
                $msg = 'success';
            } else {
                $msg = '注册失败，请稍后重试';
            }
        }
    }
}
?>

<div class="form-box">
    <h2>用户注册</h2>

    <?php if ($msg == 'success'): ?>
        <div class="msg-box msg-success">注册成功！<a href="login.php">立即登录</a></div>
    <?php elseif ($msg != ''): ?>
        <div class="msg-box msg-error"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form action="register.php" method="post">
        <div class="form-group">
            <label>用户名：</label>
            <input type="text" name="username" required placeholder="请输入用户名" maxlength="20">
        </div>
        <div class="form-group">
            <label>密码：</label>
            <input type="password" name="password" required placeholder="请输入密码">
        </div>
        <div class="form-group">
            <label>确认密码：</label>
            <input type="password" name="password2" required placeholder="请再次输入密码">
        </div>
        <div class="form-group">
            <label>手机号：</label>
            <input type="text" name="phone" placeholder="请输入手机号" maxlength="11">
        </div>
        <div class="form-group">
            <label>邮箱：</label>
            <input type="email" name="email" placeholder="请输入邮箱">
        </div>
        <div style="text-align:center;">
            <button type="submit" name="submit" class="btn-primary">注 册</button>
        </div>
    </form>
    <div class="form-links">
        <a href="login.php">已有账号？去登录</a>
        <a href="index.php">返回首页</a>
    </div>
</div>

<?php
mysqli_close($conn);
include("include/footer.php");
?>
