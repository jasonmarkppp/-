<?php
/**
 * 退出登录页
 * 作者：赵贺
 */
session_start();

// 清除用户Session
unset($_SESSION['userid']);
unset($_SESSION['username']);
session_destroy();

// 跳转回首页
header("Location: index.php");
exit;
?>
