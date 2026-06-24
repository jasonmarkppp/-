<?php
/**
 * 公共头部导航栏
 * 作者：赵贺
 */
$functions_file = __DIR__ . '/functions.php';
if (is_file($functions_file)) {
    require_once $functions_file;
}
if (!function_exists('static_img')) {
    function static_img($filename)
    {
        $filename = basename(str_replace('\\', '/', (string) $filename));
        return 'images/' . $filename;
    }
    function product_img($picture)
    {
        return 'images/product/' . basename(str_replace('\\', '/', (string) $picture));
    }
    function news_img($picture)
    {
        return 'images/news/' . basename(str_replace('\\', '/', (string) $picture));
    }
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : '赵贺个人数码店'; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="wrapper">
    <!-- 顶部导航栏 -->
    <header class="site-header">
        <div class="header-inner">
            <div class="logo">
                <a href="index.php">
                    <img src="<?php echo static_img('logo.webp'); ?>" alt="赵贺数码店Logo">
                    <span class="logo-text">赵贺数码店</span>
                </a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php">首页</a></li>
                    <li><a href="xpss.php">新品上市</a></li>
                    <li><a href="newszy.php">新闻动态</a></li>
                    <li><a href="showcart.php">购物车</a></li>
                    <?php if (isset($_SESSION['username'])): ?>
                    <li><a href="welcome.php">会员中心</a></li>
                    <li><a href="logout.php">退出</a></li>
                    <?php else: ?>
                    <li><a href="user.php">登录/注册</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <div class="search-box">
                <form action="searchresult.php" method="get">
                    <input type="text" name="keyword" placeholder="搜索商品..." value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
                    <button type="submit">搜索</button>
                </form>
            </div>
        </div>
    </header>
    <main class="main-content">
