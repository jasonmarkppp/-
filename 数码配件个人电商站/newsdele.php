<?php
/**
 * 新闻删除页（后台）
 * 作者：赵贺
 */
include("conn.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $sql = "DELETE FROM news WHERE id = $id";
    mysqli_query($conn, $sql);
}

mysqli_close($conn);
header("Location: htwhnews.php");
exit;
?>
