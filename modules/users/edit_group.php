<?php
require_once(__DIR__ . '/../../includes/load.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
} else {
    $id = 0;
}
$sql_find = "SELECT * FROM user_groups WHERE id = $id";
$res_find = mysqli_query($con, $sql_find);
$group = mysqli_fetch_assoc($res_find);
if (!$group) {
    echo "<script>
            alert('Không tìm thấy nhóm người dùng');
            window.location.href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=groups';
          </script>";
    exit();
}
$thong_bao = "";
if (isset($_POST['btn_update_group'])) {
    $group_name   = trim($_POST['group_name']);
    $group_level  = (int)$_POST['group_level'];
    $group_status = (int)$_POST['group_status'];
    if ($group_name == "") {
        $thong_bao = "Vui lòng nhập tên nhóm";
    } elseif ($group_level < 1 || $group_level > 3) {
        $thong_bao = "Cấp độ chỉ được phép chọn từ 1 đến 3";
    } else {
        $sql_check = "SELECT * FROM user_groups 
                      WHERE (group_name = '$group_name' OR group_level = $group_level) 
                      AND id != $id";
        $res_check = mysqli_query($con, $sql_check);
        if (mysqli_num_rows($res_check) > 0) {
            $thong_bao = "Tên nhóm hoặc cấp độ này đã thuộc về nhóm khác";
        } else {
            $sql_update = "UPDATE user_groups 
                           SET group_name = '$group_name', 
                               group_level = $group_level, 
                               group_status = $group_status 
                           WHERE id = $id";
            if (mysqli_query($con, $sql_update)) {
                echo "<script>
                        alert('Cập nhật nhóm người dùng thành công');
                        window.location.href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=groups';
                      </script>";
                exit();
            } else {
                $thong_bao = "Lỗi cập nhật: " . mysqli_error($con);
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
        <h2>Cập Nhật Nhóm Người Dùng</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Nhóm người dùng</span>
            <span>/</span>
            <span>Chỉnh sửa</span>
        </div>
    </div>
    <div class="card border-0 shadow-sm" style="max-width: 550px;">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">CẬP NHẬT NHÓM NGƯỜI DÙNG</h5>
        </div>
        <div class="card-body">
            <?php if ($thong_bao != "") { ?>
                <div class="alert alert-danger">
                    <?php echo $thong_bao; ?>
                </div>
            <?php } ?>
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Tên nhóm</label>
                    <input type="text" name="group_name" class="form-control"
                           value="<?php echo htmlspecialchars($group['group_name']); ?>" required>
                </div>
                <!-- Chỉ cho phép chọn 3 cấp độ 1, 2, 3 -->
                <div class="mb-3">
                    <label class="form-label">Cấp độ (Level)</label>
                    <select name="group_level" class="form-select" required>
                        <option value="1" <?php if ($group['group_level'] == 1) echo 'selected'; ?>>Cấp 1 (Admin)</option>
                        <option value="2" <?php if ($group['group_level'] == 2) echo 'selected'; ?>>Cấp 2 (Special / Quản lý)</option>
                        <option value="3" <?php if ($group['group_level'] == 3) echo 'selected'; ?>>Cấp 3 (User / Nhân viên)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>
                    <select name="group_status" class="form-select">
                        <option value="1" <?php if ($group['group_status'] == 1) echo 'selected'; ?>>Hoạt động</option>
                        <option value="0" <?php if ($group['group_status'] == 0) echo 'selected'; ?>>Không hoạt động</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" name="btn_update_group" class="btn btn-warning">Cập nhật</button>
                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=groups" class="btn btn-secondary">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../layout/footer.php'; ?>
