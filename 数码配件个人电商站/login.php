<?php
/**
 * 登录页
 * 作者：赵贺
 */
session_start();

// 先处理登录提交，避免header已输出无法跳转
if (isset($_POST['submit'])) {
    include("conn.php");

    $username = trim($_POST['username']);
    $password = md5(trim($_POST['password']));

    if ($username == '' || $password == '') {
        header("Location: loginfail.php");
        exit;
    }

    $username = mysqli_real_escape_string($conn, $username);
    $sql = "SELECT * FROM member WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['userid'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        mysqli_close($conn);
        header("Location: welcome.php");
        exit;
    } else {
        mysqli_close($conn);
        header("Location: loginfail.php");
        exit;
    }
}

$page_title = "用户登录 - 赵贺个人数码店";
include("conn.php");
include("include/header.php");
?>

<div class="form-box">
    <h2>用户登录</h2>
    <form action="login.php" method="post">
        <div class="form-group">
            <label>用户名：</label>
            <input type="text" name="username" required placeholder="请输入用户名">
        </div>
        <div class="form-group">
            <label>密码：</label>
            <input type="password" name="password" required placeholder="请输入密码">
        </div>
        <div style="text-align:center;">
            <button type="submit" name="submit" class="btn-primary">登 录</button>
        </div>
    </form>
    <div class="form-links">
        <a href="register.php">没有账号？去注册</a>
        <a href="index.php">返回首页</a>
    </div>
</div>

<?php include("include/footer.php"); ?>
