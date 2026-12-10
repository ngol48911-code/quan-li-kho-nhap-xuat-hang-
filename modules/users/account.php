<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

//Bước 1: Lấy id người dùng đang đăng nhập ($con đã được tạo trong load.php)
$id = $_SESSION['user_id'];
$url_profile = '/quan-li-kho-nhap-xuat-hang-/index.php?page=profile';
$loi_thong_tin = "";
$loi_mat_khau = "";

//Lấy thông tin hiện tại
$sql = "SELECT * FROM users WHERE id = '$id'";
$result = mysqli_query($con,$sql);
$user = mysqli_fetch_array($result);
if (!$user) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/modules/auth/logout.php");
    exit();
}

//UPDATE THÔNG TIN CÁ NHÂN
if(isset($_POST['btn_update_profile'])){
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    // giữ lại giá trị vừa nhập nếu có lỗi
    $user['name'] = $name;
    $user['username'] = $username;

    if($name == "" || $username == ""){
        $loi_thong_tin = "Vui lòng nhập đầy đủ họ tên và tên đăng nhập!";
    }else{
        //Bước 2: Kiểm tra trùng tên đăng nhập với người khác
        $sql_check = "SELECT id FROM users WHERE username = '$username' AND id != '$id'";
        $result_check = mysqli_query($con,$sql_check);

        if(mysqli_num_rows($result_check) > 0){
            $loi_thong_tin = "Tên đăng nhập này đã thuộc về người dùng khác!";
        }else{
            //Bước 3: Tạo truy vấn và thực hiện truy vấn
            $sql2 = "UPDATE users SET name = '$name', username = '$username' WHERE id = '$id'";
            //echo $sql2;
            if(mysqli_query($con,$sql2)){
                //Cập nhật lại session để topbar hiển thị tên mới
                $_SESSION['name'] = $name;
                $_SESSION['username'] = $username;
                echo "<script>
                        alert('Cập nhật thông tin cá nhân thành công!');
                        window.location.href = '$url_profile';
                      </script>";
                exit();
            }else{
                $loi_thong_tin = "Lỗi cập nhật: " . mysqli_error($con);
            }
        }
    }
}

//ĐỔI MẬT KHẨU
if(isset($_POST['btn_change_password'])){
    $mat_khau_cu = $_POST['old_password'];
    $mat_khau_moi = $_POST['new_password'];
    $nhap_lai = $_POST['confirm_password'];

    if($mat_khau_cu !== $user['password']){
        $loi_mat_khau = "Mật khẩu hiện tại không đúng!";
    }elseif(strlen($mat_khau_moi) < 6){
        $loi_mat_khau = "Mật khẩu mới phải có ít nhất 6 ký tự!";
    }elseif($mat_khau_moi !== $nhap_lai){
        $loi_mat_khau = "Mật khẩu nhập lại không khớp!";
    }elseif($mat_khau_moi === $mat_khau_cu){
        $loi_mat_khau = "Mật khẩu mới phải khác mật khẩu hiện tại!";
    }else{
        $sql3 = "UPDATE users SET password = '$mat_khau_moi' WHERE id = '$id'";
        //echo $sql3;
        if(mysqli_query($con,$sql3)){
            echo "<script>
                    alert('Đổi mật khẩu thành công!');
                    window.location.href = '$url_profile';
                  </script>";
            exit();
        }else{
            $loi_mat_khau = "Lỗi đổi mật khẩu: " . mysqli_error($con);
        }
    }
}
//Bước 4: Xoá các biến có liên quan
unset($sql, $sql2, $sql3, $sql_check);
?>

<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php include __DIR__ . '/../../layout/sidebar.php'; ?>

<style>
    .khung-form {
        max-width: 550px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        margin-bottom: 24px;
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
    .loi-thong-bao {
        background-color: #f8d7da;
        color: #842029;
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
    .nut-cap-nhat     { background-color: #ffc107; color: #000000; }
    .nut-doi-mat-khau { background-color: #0d6efd; color: #ffffff; }
    .nut-quay-lai     { background-color: #6c757d; color: #ffffff; }
</style>

<div class="main-content">
    <?php include __DIR__ . '/../../layout/topbar.php'; ?>

    <div class="dashboard-heading">
        <h2>Cài Đặt Tài Khoản</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Trang cá nhân</span>
            <span>/</span>
            <span>Cập nhật</span>
        </div>
    </div>

    <!-- CẬP NHẬT THÔNG TIN -->
    <div class="khung-form">
        <div class="khung-form-header">
            <h5>CẬP NHẬT THÔNG TIN CÁ NHÂN</h5>
        </div>

        <div class="khung-form-body">
            <?php
            if($loi_thong_tin != ""){
                echo "<div class = 'loi-thong-bao'>" . htmlspecialchars($loi_thong_tin) . "</div>";
            }
            echo "
            <form action = '' method = 'POST'>
                <div class = 'nhom-input'>
                    <label>Họ và tên</label>
                    <input type = text value = '" . htmlspecialchars($user['name']) . "' name = 'name' class = 'o-nhap' maxlength = '60' required>
                </div>
                <div class = 'nhom-input'>
                    <label>Tên đăng nhập</label>
                    <input type = text value = '" . htmlspecialchars($user['username']) . "' name = 'username' class = 'o-nhap' maxlength = '50' required>
                </div>
                <input type = submit value = 'Cập nhật thông tin' name = 'btn_update_profile' class = 'nut nut-cap-nhat'>
                <a href = '$url_profile' class = 'nut nut-quay-lai'>Quay lại</a>
            </form>";
            ?>
        </div>
    </div>

    <!-- ĐỔI MẬT KHẨU -->
    <div class="khung-form">
        <div class="khung-form-header">
            <h5>ĐỔI MẬT KHẨU</h5>
        </div>

        <div class="khung-form-body">
            <?php
            if($loi_mat_khau != ""){
                echo "<div class = 'loi-thong-bao'>" . htmlspecialchars($loi_mat_khau) . "</div>";
            }
            echo "
            <form action = '' method = 'POST'>
                <div class = 'nhom-input'>
                    <label>Mật khẩu hiện tại</label>
                    <input type = password name = 'old_password' class = 'o-nhap' required>
                </div>
                <div class = 'nhom-input'>
                    <label>Mật khẩu mới (tối thiểu 6 ký tự)</label>
                    <input type = password name = 'new_password' class = 'o-nhap' required>
                </div>
                <div class = 'nhom-input'>
                    <label>Nhập lại mật khẩu mới</label>
                    <input type = password name = 'confirm_password' class = 'o-nhap' required>
                </div>
                <input type = submit value = 'Đổi mật khẩu' name = 'btn_change_password' class = 'nut nut-doi-mat-khau'>
                <a href = '$url_profile' class = 'nut nut-quay-lai'>Quay lại</a>
            </form>";
            ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
