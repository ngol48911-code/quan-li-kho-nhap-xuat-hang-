<?php
require_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /quan-li-kho-nhap-xuat-hang-/index.php');
    exit;
}
$url_groups = '/quan-li-kho-nhap-xuat-hang-/index.php?page=groups';
$id = (int) ($_GET['id'] ?? 0);
$sql_find = "SELECT * FROM user_groups WHERE id = $id";
$res_find = mysqli_query($con, $sql_find);
$group = mysqli_fetch_assoc($res_find);
if (!$group) {
    header('Location: ' . $url_groups);
    exit;
}
if ((int) $group['group_level'] === 1) {
    header('Location: ' . $url_groups);
    exit;
}
$level = (int) $group['group_level'];
$sql_check_user = "SELECT * FROM users WHERE user_level = $level";
$res_check_user = mysqli_query($con, $sql_check_user);

if (mysqli_num_rows($res_check_user) > 0) {
    header('Location: ' . $url_groups);
    exit;
}
$sql_delete = "DELETE FROM user_groups WHERE id = $id";
mysqli_query($con, $sql_delete);

header('Location: ' . $url_groups);
exit;