<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}
if ($_SESSION['user_level'] != 1 && $_SESSION['user_level'] != 2) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=sales");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Tìm tên file ảnh để xóa file trong thư mục
    $result = mysqli_query($con, "SELECT * FROM media WHERE id = $id");
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $duong_dan = __DIR__ . '/../../uploads/products/' . $row['file_name'];

        if (file_exists($duong_dan)) {
            unlink($duong_dan);
        }

        // Xóa dữ liệu ảnh trong bảng media
        mysqli_query($con, "DELETE FROM media WHERE id = $id");

        header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=media&tb=xoa_ok");
        exit();
    }
}

header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=media");
exit();
?>
