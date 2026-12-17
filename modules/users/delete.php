<?php
include_once __DIR__ . '/../../includes/load.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: /quan-li-kho-nhap-xuat-hang-/index.php');
    exit();
}
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$sql_find = "SELECT * FROM users WHERE id = $id";
$res_find = mysqli_query($con, $sql_find);
$user = mysqli_fetch_assoc($res_find);
if (!$user) {
    header('Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=users');
    exit();
}
if ($id == $_SESSION['user_id']) {
    header('Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=users');
    exit();
}
$sql_delete = "DELETE FROM users WHERE id = $id";

mysqli_query($con, $sql_delete);
header('Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=users');
exit();
