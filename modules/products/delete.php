<?php
require_once(__DIR__ . '/../../includes/load.php');
page_require_level(1);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php?page=products");
    exit();
}

$sql = "DELETE FROM products WHERE id = ?";
$stmt = mysqli_prepare($con, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php?page=products");
    exit();
} else {
    echo "Không thể xóa sản phẩm!";
}

mysqli_stmt_close($stmt);
?>
