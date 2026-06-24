<?php
/**
 * 登录失败页
 * 作者：赵贺
 */
$page_title = "登录失败 - 赵贺个人数码店";
include("conn.php");
include("include/header.php");
?>

<div class="form-box">
    <h2>登录失败</h2>
    <div class="msg-box msg-error">
        用户名或密码错误，请重新登录！
    </div>
    <div style="text-align:center;">
        <a href="login.php" class="btn-primary">返回登录</a>
        <a href="register.php" class="btn-primary" style="margin-left:10px;">去注册</a>
    </div>
</div>

<?php include("include/footer.php"); ?>
