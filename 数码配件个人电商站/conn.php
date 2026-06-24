<?php
/**
 * 数据库连接文件
 * 作者：赵贺
 * 兼容 PHP 7.x / 8.x（phpStudy 默认环境）
 */

// 图片路径辅助函数（内联，无需额外文件）
if (!function_exists('_resolve_image')) {

function _resolve_image($subdir, $filename)
{
    $filename = trim((string) $filename);
    if ($filename === '') {
        return 'images/' . ($subdir ? $subdir . '/' : '') . 'p1.webp';
    }

    $filename = str_replace('\\', '/', $filename);
    if (strpos($filename, 'images/') === 0) {
        $filename = substr($filename, 7);
    }
    if ($subdir !== '' && strpos($filename, $subdir . '/') === 0) {
        $filename = substr($filename, strlen($subdir) + 1);
    }
    $filename = basename($filename);

    $base_dir = __DIR__ . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR;
    if ($subdir !== '') {
        $base_dir .= $subdir . DIRECTORY_SEPARATOR;
    }
    $web_base = 'images/' . ($subdir !== '' ? $subdir . '/' : '');

    if (is_file($base_dir . $filename)) {
        return $web_base . $filename;
    }

    $stem = pathinfo($filename, PATHINFO_FILENAME);
    $exts = array('webp', 'jpg', 'jpeg', 'png', 'gif');
    foreach ($exts as $ext) {
        $try = $stem . '.' . $ext;
        if (is_file($base_dir . $try)) {
            return $web_base . $try;
        }
    }

    return $web_base . $filename;
}

function product_img($picture)
{
    return _resolve_image('product', $picture);
}

function news_img($picture)
{
    return _resolve_image('news', $picture);
}

function static_img($filename)
{
    return _resolve_image('', $filename);
}

}

$host = "localhost";
$user = "root";
$pass = "root";
$dbname = "mysite";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("数据库连接失败：" . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");
