<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Kiểm tra người dùng có tồn tại không
$sql_find = "SELECT * FROM users WHERE id = $id";
$res_find = mysqli_query($con, $sql_find);
$user = mysqli_fetch_assoc($res_find);

if (!$user) {
    echo "<script>
            alert('Không tìm thấy người dùng cần xóa!');
            window.location.href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=users';
          </script>";
    exit();
}

// Không cho tự xóa chính mình đang đăng nhập
if ($id == $_SESSION['user_id']) {
    echo "<script>
            alert('Bạn không thể tự xóa tài khoản đang đăng nhập!');
            window.location.href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=users';
          </script>";
    exit();
}

$sql_delete = "DELETE FROM users WHERE id = $id";

if (mysqli_query($con, $sql_delete)) {
    echo "<script>
            alert('Xóa người dùng thành công!');
            window.location.href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=users';
          </script>";
} else {
    echo "<script>
            alert('Lỗi khi xóa: " . mysqli_error($con) . "');
            window.location.href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=users';
          </script>";
}
exit();
?>
