<?php
/**
 * 登录/注册入口页
 * 作者：赵贺
 */
$page_title = "用户中心 - 赵贺个人数码店";
include("conn.php");
include("include/header.php");
?>

<h1 class="page-title">用户中心</h1>

<div class="entry-box">
    <div class="entry-card">
        <h3>用户登录</h3>
        <p>已有账号？请登录访问会员中心</p>
        <a href="login.php" class="btn-primary">立即登录</a>
    </div>
    <div class="entry-card">
        <h3>新用户注册</h3>
        <p>还没有账号？注册成为会员</p>
        <a href="register.php" class="btn-primary">立即注册</a>
    </div>
</div>

<?php include("include/footer.php"); ?>
