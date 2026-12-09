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

<style>
    .khung-form {
        max-width: 550px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        overflow: hidden;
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
        border: 1px solid #f5c2c7;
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
        font-size: 14px;
        font-weight: 500;
    }
    .o-nhap {
        width: 100%;
        padding: 8px 12px;
        font-size: 15px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        background-color: #ffffff;
    }
    .o-nhap:focus {
        outline: none;
        border-color: #86b7fe;
    }
    .hang-nut {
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
    .nut-cap-nhat {
        background-color: #ffc107;
        color: #000000;
    }
    .nut-cap-nhat:hover {
        background-color: #ffca2c;
    }
    .nut-quay-lai {
        background-color: #6c757d;
        color: #ffffff;
    }
    .nut-quay-lai:hover {
        background-color: #5c636a;
    }
</style>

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
    <div class="khung-form">
        <div class="khung-form-header">
            <h5>CẬP NHẬT NHÓM NGƯỜI DÙNG</h5>
        </div>
        <div class="khung-form-body">
            <?php if ($thong_bao != "") { ?>
                <div class="loi-thong-bao">
                    <?php echo $thong_bao; ?>
                </div>
            <?php } ?>
            <form action="" method="POST">
                <div class="nhom-input">
                    <label>Tên nhóm</label>
                    <input type="text" name="group_name" class="o-nhap"
                           value="<?php echo htmlspecialchars($group['group_name']); ?>" required>
                </div>
                <!-- Chỉ cho phép chọn 3 cấp độ 1, 2, 3 -->
                <div class="nhom-input">
                    <label>Cấp độ (Level)</label>
                    <select name="group_level" class="o-nhap" required>
                        <option value="1" <?php if ($group['group_level'] == 1) echo 'selected'; ?>>Cấp 1 (Admin)</option>
                        <option value="2" <?php if ($group['group_level'] == 2) echo 'selected'; ?>>Cấp 2 (Special / Quản lý)</option>
                        <option value="3" <?php if ($group['group_level'] == 3) echo 'selected'; ?>>Cấp 3 (User / Nhân viên)</option>
                    </select>
                </div>
                <div class="nhom-input">
                    <label>Trạng thái</label>
                    <select name="group_status" class="o-nhap">
                        <option value="1" <?php if ($group['group_status'] == 1) echo 'selected'; ?>>Hoạt động</option>
                        <option value="0" <?php if ($group['group_status'] == 0) echo 'selected'; ?>>Không hoạt động</option>
                    </select>
                </div>
                <div class="hang-nut">
                    <button type="submit" name="btn_update_group" class="nut nut-cap-nhat">Cập nhật</button>
                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=groups" class="nut nut-quay-lai">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../layout/footer.php'; ?>
