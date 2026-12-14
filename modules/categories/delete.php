<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$sql3 = "DELETE FROM categories WHERE id = '$id'";
mysqli_query($con,$sql3);
unset($sql3);

header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=categories");
exit();
?>
