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

    // Không cho xóa ảnh mặc định (id = 1)
    if ($id == 1) {
        header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=media&thongbao=khong_the_xoa");
        exit();
    }

    // Lấy thông tin file ảnh để xóa file thật trên thư mục
    $sql_tim = "SELECT * FROM media WHERE id = $id";
    $result = mysqli_query($con, $sql_tim);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $duong_dan_file = __DIR__ . '/../../uploads/products/' . $row['file_name'];

        // Xóa file trên ổ đĩa nếu tồn tại
        if (file_exists($duong_dan_file)) {
            unlink($duong_dan_file);
        }

        // Chuyển các sản phẩm đang dùng ảnh này về ảnh mặc định (media_id = 1)
        mysqli_query($con, "UPDATE products SET media_id = 1 WHERE media_id = $id");

        // Xóa bản ghi trong bảng media
        mysqli_query($con, "DELETE FROM media WHERE id = $id");

        header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=media&thongbao=xoa_ok");
        exit();
    }
}

header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=media");
exit();
?>
