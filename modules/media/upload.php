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

if (isset($_POST['submit']) && isset($_FILES['file_upload'])) {
    $file = $_FILES['file_upload'];

    // Kiểm tra có lỗi khi chọn file không
    if ($file['error'] != 0) {
        header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=media&thongbao=loi_upload");
        exit();
    }

    $ten_file = basename($file['name']);
    $duong_dan_tam = $file['tmp_name'];

    // Kiểm tra đuôi file hợp lệ
    $duoi_file = strtolower(pathinfo($ten_file, PATHINFO_EXTENSION));
    $cho_phep = array('jpg', 'jpeg', 'png', 'gif', 'webp');

    // Dùng getimagesize() kiểm tra file thực sự là ảnh (không chỉ tin trình duyệt gửi)
    $thong_tin_anh = getimagesize($duong_dan_tam);

    if (!in_array($duoi_file, $cho_phep) || $thong_tin_anh === false) {
        header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=media&thongbao=loi_file");
        exit();
    }

    // Lấy kiểu ảnh thật từ getimagesize thay vì từ trình duyệt gửi
    $loai_file = $thong_tin_anh['mime'];

    // Nếu trùng tên file thì thêm thời gian vào trước tên để tránh ghi đè
    $thu_muc_luu = __DIR__ . '/../../uploads/products/';
    if (file_exists($thu_muc_luu . $ten_file)) {
        $ten_file = time() . '_' . $ten_file;
    }

    // Di chuyển file vào thư mục uploads/products/ và lưu vào CSDL
    if (move_uploaded_file($duong_dan_tam, $thu_muc_luu . $ten_file)) {
        $ten_file_sql = mysqli_real_escape_string($con, $ten_file);
        $loai_file_sql = mysqli_real_escape_string($con, $loai_file);

        $sql = "INSERT INTO media (file_name, file_type) VALUES ('$ten_file_sql', '$loai_file_sql')";
        if (mysqli_query($con, $sql)) {
            header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=media&thongbao=them_ok");
            exit();
        }
    }
}

header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=media&thongbao=loi_upload");
exit();
?>
