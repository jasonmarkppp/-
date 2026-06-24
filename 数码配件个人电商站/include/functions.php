<?php
/**
 * 公共辅助函数（不依赖数据库）
 * 作者：赵贺
 */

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

    $root = dirname(__DIR__);
    $base_dir = $root . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR;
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
