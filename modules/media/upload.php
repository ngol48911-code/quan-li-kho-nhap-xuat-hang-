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
    $ten_file = $_FILES['file_upload']['name'];
    $loai_file = $_FILES['file_upload']['type'];
    $tam = $_FILES['file_upload']['tmp_name'];

    $thu_muc = __DIR__ . '/../../uploads/products/';

    if (move_uploaded_file($tam, $thu_muc . $ten_file)) {
        $sql = "INSERT INTO media (file_name, file_type) VALUES ('$ten_file', '$loai_file')";
        mysqli_query($con, $sql);

        header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=media&tb=them_ok");
        exit();
    }
}

header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=media&tb=loi");
exit();
?>
