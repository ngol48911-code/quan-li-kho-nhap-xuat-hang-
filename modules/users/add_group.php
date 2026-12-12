<?php
require_once(__DIR__ . '/../../includes/load.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}
$thong_bao="";
if(isset($_POST['btn_add_group'])){
    $group_name=trim($_POST['group_name']);
    $group_level  = (int)$_POST['group_level'];
    $group_status = (int)$_POST['group_status'];
    if($group_name == ""){
        $thong_bao = "Vui lòng nhập tên nhóm!";
    }elseif ($group_level < 1 || $group_level > 3){
        $thong_bao = "Cấp độ chỉ được phép chọn từ 1 đến 3!";
    }else{
        $sql_check = "SELECT * FROM user_groups WHERE group_name = '$group_name' OR group_level = $group_level";
        $res_check = mysqli_query($con, $sql_check);
        if (mysqli_num_rows($res_check) > 0){
            $thong_bao = "Tên nhóm hoặc cấp độ này đã tồn tại!";
        }else{
            $sql_insert = "INSERT INTO user_groups (group_name, group_level, group_status) VALUES ('$group_name', $group_level, $group_status)";
            if(mysqli_query($con, $sql_insert)){
                echo "<script>
                alert('Thêm nhóm người dùng thành công!');
                window.location.href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=groups';
                </script>";
                  exit();
            }else{
                $thong_bao = "Lỗi khi thêm: " . mysqli_error($con);
            }
    
        }
    }

}
?>

<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php include __DIR__ . '/../../layout/sidebar.php'; ?>

<style>
    .khung_form {
        max-width: 550px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        overflow: hidden;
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
    .loi_thong_bao {
        background-color: #f8d7da;
        color: #842029;
        border: 1px solid #f5c2c7;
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
        font-size: 14px;
        font-weight: 500;
    }
    .o_nhap {
        width: 100%;
        padding: 8px 12px;
        font-size: 15px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        background-color: #ffffff;
    }
    .o_nhap:focus {
        outline: none;
        border-color: #86b7fe;
    }
    .hang_nut {
        display: flex;
        gap: 8px;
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
    .nut_luu {
        background-color: #0d6efd;
        color: #ffffff;
    }
    .nut_luu:hover {
        background-color: #0b5ed7;
    }
    .nut_quay_lai {
        background-color: #6c757d;
        color: #ffffff;
    }
    .nut_quay_lai:hover {
        background-color: #5c636a;
    }
</style>

<div class="main-content">
    <?php include __DIR__ . '/../../layout/topbar.php'; ?>
    <div class="dashboard-heading">
        <h2>Thêm Nhóm Người Dùng</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Nhóm người dùng</span>
            <span>/</span>
            <span>Thêm mới</span>
        </div>
    </div>
    <div class="khung_form">
        <div class="khung_form_header">
            <h5>THÊM NHÓM NGƯỜI DÙNG</h5>
        </div>
        <div class="khung_form_body">
            <?php
            if($thong_bao !=""){
            ?>
            <div class="loi_thong_bao">
                <?php echo $thong_bao;?>
            </div>
            <?php }?>
            <form action="" method="post">
                <div class="nhom_input">
                    <label>Tên nhóm</label>
                    <input type="text" class="o_nhap" name="group_name" placeholder="Nhập tên nhóm..." required>
                </div>
                <div class="nhom_input">
                    <label>Cấp độ (Level)</label>
                    <select name="group_level" class="o_nhap" required>
                        <option value="1">Cấp 1 (Admin)</option>
                        <option value="2">Cấp 2 (Special / Quản lý)</option>
                        <option value="3" selected>Cấp 3 (User / Nhân viên)</option>
                    </select>
                </div>
                <div class="nhom_input">
                    <label>Trạng thái</label>
                    <select name="group_status" class="o_nhap">
                        <option value="1">Hoạt động</option>
                        <option value="0">Không hoạt động</option>
                    </select>
                </div>
                <div class="hang_nut">
                    <button class="nut nut_luu" type="submit" name="btn_add_group">
                        Lưu nhóm
                    </button>
                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=groups" class="nut nut_quay_lai">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../layout/footer.php'; ?>