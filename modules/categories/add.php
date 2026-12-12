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
    .tieude{
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        border-bottom: 1px solid #cccccc;
    }
    .duongdan{ color: #6c757d; }

    .khung_form{
        max-width: 550px;
        background-color: #ffffff;
        padding: 20px;
        border-radius: 8px;
    }
    .khung_form h5{ margin: 0 0 16px 0; font-size: 18px; }
    .thong_bao{
        background-color: #d1e7dd;
        padding: 10px;
        margin-bottom: 16px;
    }
    .nhom_input{ margin-bottom: 16px; }
    .o_nhap{
        width: 100%;
        box-sizing: border-box;
        padding: 8px;
        border: 1px solid #ced4da;
    }
    .nut{
        padding: 8px 16px;
        border: none;
        text-decoration: none;
        cursor: pointer;
        color: #ffffff;
    }
    .nut_luu{ background-color: #0d6efd; }
    .nut_quay_lai{ background-color: #6c757d; }
</style>

<div class="main-content">
    <?php include __DIR__ . '/../../layout/topbar.php'; ?>

    <div class="tieude">
        <h2>Thêm Danh Mục</h2>
        <div class="duongdan">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Danh mục sản phẩm</span>
            <span>/</span>
            <span>Thêm mới</span>
        </div>
    </div>

    <div class="khung_form">
        <h5>THÊM DANH MỤC MỚI</h5>
            <?php if ($thong_bao != "") { echo "<div class = 'thong_bao'>$thong_bao</div>"; } ?>

            <form action = '' method = 'POST'>
                <div class = 'nhom_input'>
                    <label>Tên danh mục</label>
                    <input type = text value = '' name = 'name' class = 'o_nhap' required>
                </div>
                <input type = submit value = 'Tạo mới danh mục' name = 'insert' class = 'nut nut_luu'>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=categories" class="nut nut_quay_lai">Quay lại</a>
            </form>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
