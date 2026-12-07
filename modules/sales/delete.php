<?php
require_once(__DIR__ . '/../../includes/load.php');
page_require_level(1);

// Chỉ cho phép xóa bằng phương thức POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?page=sales');
    exit();
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
if ($id <= 0) {
    header('Location: index.php?page=sales&status=not_found');
    exit();
}

$statement = mysqli_prepare($con, "DELETE FROM sales WHERE id = ?");
mysqli_stmt_bind_param($statement, 'i', $id);
mysqli_stmt_execute($statement);

$status = mysqli_stmt_affected_rows($statement) > 0 ? 'deleted' : 'not_found';
header('Location: index.php?page=sales&status=' . $status);
exit();
?>
