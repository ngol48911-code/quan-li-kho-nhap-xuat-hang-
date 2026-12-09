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
    <div class="card border-0 shadow-sm" style="max-width:550px" >
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">THÊM NHÓM NGƯỜI DÙNG</h5>
        </div>
        <div class="card-body">
            <?php
            if($thong_bao !=""){
            ?>
            <div class="alert-danger alert">
                <?php echo $thong_bao;?>
            </div>
            <?php }?>
            <form action="" method="post">
                <div class="mb-3">
                    <label for="" class="form-label">Tên nhóm</label>
                    <input type="text" class="form-control" name="group_name" placeholder="Nhập tên nhóm người " required>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Cấp độ (Level)</label>
                    <select name="group_level" class="form-select" required>
                        <option value="1">Cấp 1 (Admin)</option>
                        <option value="2">Cấp 2 (Special / Quản lý)</option>
                        <option value="3" selected>Cấp 3 (User / Nhân viên)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Trạng thái</label>
                    <select name="group_status" class="form-select">
                        <option value="1">Hoạt động</option>
                        <option value="0">Không hoạt động</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary" type="submit" name="btn_add_group">
                        Lưu nhóm
                    </button>
                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=groups" class="btn btn-secondary">Quay lại</a>
                </div>
            </form>
        </div>

    </div>
</div>
<?php include __DIR__ . '/../../layout/footer.php'; ?>