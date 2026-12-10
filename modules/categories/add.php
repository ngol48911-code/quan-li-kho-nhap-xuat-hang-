<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

//INSERT VÀO CSDL
//Bước 1: Kết nối đã có sẵn ($con trong load.php)
$thong_bao = "";
if(isset($_POST['insert']) && isset($_POST['name'])){
    $name = trim($_POST['name']);
    //Bước 2: Tạo truy vấn và thực hiện truy vấn
    $sql2 = "INSERT INTO categories(name) VALUES ('$name')";
    //echo $sql2;
    if(mysqli_query($con,$sql2)){
        //Bước 3: Xử lý kết quả trả về
        $thong_bao = "Thêm thành công";
    }
}
//Bước 4: Xoá các biến có liên quan
unset($sql2);
?>

<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php include __DIR__ . '/../../layout/sidebar.php'; ?>

<style>
    .khung-form {
        max-width: 550px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }
    .khung-form-header {
        padding: 16px 20px;
        border-bottom: 1px solid #dee2e6;
    }
    .khung-form-header h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
    }
    .khung-form-body {
        padding: 20px;
    }
    .thong-bao {
        background-color: #d1e7dd;
        color: #0f5132;
        border-radius: 6px;
        padding: 10px 14px;
        margin-bottom: 16px;
    }
    .nhom-input {
        margin-bottom: 16px;
    }
    .nhom-input label {
        display: block;
        margin-bottom: 6px;
    }
    .o-nhap {
        width: 100%;
        box-sizing: border-box;
        padding: 8px 12px;
        font-size: 15px;
        border: 1px solid #ced4da;
        border-radius: 6px;
    }
    .nut {
        display: inline-block;
        padding: 8px 16px;
        font-size: 14px;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
    }
    .nut-luu      { background-color: #0d6efd; color: #ffffff; }
    .nut-quay-lai { background-color: #6c757d; color: #ffffff; }
</style>

<div class="main-content">
    <?php include __DIR__ . '/../../layout/topbar.php'; ?>

    <div class="dashboard-heading">
        <h2>Thêm Danh Mục</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Danh mục sản phẩm</span>
            <span>/</span>
            <span>Thêm mới</span>
        </div>
    </div>

    <div class="khung-form">
        <div class="khung-form-header">
            <h5>THÊM DANH MỤC MỚI</h5>
        </div>

        <div class="khung-form-body">
            <?php if ($thong_bao != "") { echo "<div class = 'thong-bao'>$thong_bao</div>"; } ?>

            <form action = '' method = 'POST'>
                <div class = 'nhom-input'>
                    <label>Tên danh mục</label>
                    <input type = text value = '' name = 'name' class = 'o-nhap' required>
                </div>
                <input type = submit value = 'Tạo mới danh mục' name = 'insert' class = 'nut nut-luu'>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=categories" class="nut nut-quay-lai">Quay lại</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
