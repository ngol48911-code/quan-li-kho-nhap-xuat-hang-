<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

//UPDATE CSDL
//Bước 1: Lấy id danh mục cần sửa
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$thong_bao = "";

if(isset($_POST['updated'])){
    $name = trim($_POST['name']);
    //Bước 2: Tạo truy vấn và thực hiện truy vấn
    $sql2 = "UPDATE categories SET name = '$name' WHERE id = '$id'";
    //echo $sql2;
    if(mysqli_query($con,$sql2)){
        //Bước 3: Xử lý kết quả trả về
        $thong_bao = "Update thành công";
    }
}

//Lấy dữ liệu hiện tại để đổ vào form
$sql = "SELECT * FROM categories WHERE id = '$id'";
$result = mysqli_query($con,$sql);
$row = mysqli_fetch_array($result);
//Bước 4: Xoá các biến có liên quan
unset($sql, $sql2);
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

    .khung_form {
        max-width: 550px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }
    .khung_form_header {
        padding: 16px 20px;
        border-bottom: 1px solid #dee2e6;
    }
    .khung_form_header h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
    }
    .khung_form_body {
        padding: 20px;
    }
    .thong_bao {
        background-color: #d1e7dd;
        color: #0f5132;
        border-radius: 6px;
        padding: 10px 14px;
        margin-bottom: 16px;
    }
    .nhom_input {
        margin-bottom: 16px;
    }
    .nhom_input label {
        display: block;
        margin-bottom: 6px;
    }
    .o_nhap {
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
    .nut_cap_nhat { background-color: #ffc107; color: #000000; }
    .nut_quay_lai { background-color: #6c757d; color: #ffffff; }
</style>

<div class="main-content">
    <?php include __DIR__ . '/../../layout/topbar.php'; ?>

    <div class="tieude">
        <h2>Cập Nhật Danh Mục</h2>
        <div class="duongdan">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Danh mục sản phẩm</span>
            <span>/</span>
            <span>Chỉnh sửa</span>
        </div>
    </div>

    <div class="khung_form">
        <div class="khung_form_header">
            <h5>CẬP NHẬT THÔNG TIN DANH MỤC</h5>
        </div>

        <div class="khung_form_body">
            <?php
            if ($thong_bao != "") { echo "<div class = 'thong_bao'>$thong_bao</div>"; }

            if($row){
                echo "
                <form action = '' method = 'POST'>
                    <div class = 'nhom_input'>
                        <label>ID</label>
                        <input type = text value = '{$row['id']}' readonly name = 'id' class = 'o_nhap'>
                    </div>
                    <div class = 'nhom_input'>
                        <label>Tên danh mục</label>
                        <input type = text value = '{$row['name']}' name = 'name' class = 'o_nhap' required>
                    </div>
                    <input type = submit value = 'Sửa' name = 'updated' class = 'nut nut_cap_nhat'>
                    <a href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=categories' class = 'nut nut_quay_lai'>Quay lại</a>
                </form>";
            }else{
                echo "<p>Không tìm thấy danh mục!</p>
                      <a href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=categories' class = 'nut nut_quay_lai'>Quay lại</a>";
            }
            ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
