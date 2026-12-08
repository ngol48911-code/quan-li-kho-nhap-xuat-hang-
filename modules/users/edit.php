<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Lấy thông tin người dùng cần sửa
$sql_find = "SELECT * FROM users WHERE id = $id";
$res_find = mysqli_query($con, $sql_find);
$user = mysqli_fetch_assoc($res_find);

if (!$user) {
    echo "<script>
            alert('Không tìm thấy người dùng!');
            window.location.href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=users';
          </script>";
    exit();
}

// Lấy danh sách nhóm quyền
$sql_groups = "SELECT * FROM user_groups ORDER BY group_level ASC";
$res_groups = mysqli_query($con, $sql_groups);

$thong_bao = "";

if (isset($_POST['btn_edit_user'])) {
    $name       = trim($_POST['name']);
    $username   = trim($_POST['username']);
    $password   = trim($_POST['password']);
    $user_level = (int)$_POST['user_level'];
    $status     = (int)$_POST['status'];

    if ($name == "" || $username == "") {
        $thong_bao = "Vui lòng nhập đầy đủ họ tên và tên đăng nhập!";
    } else {
        // Kiểm tra trùng tên đăng nhập với người khác (id != $id)
        $sql_check = "SELECT * FROM users WHERE username = '$username' AND id != $id";
        $res_check = mysqli_query($con, $sql_check);

        if (mysqli_num_rows($res_check) > 0) {
            $thong_bao = "Tên đăng nhập này đã thuộc về người dùng khác!";
        } else {
            // Nếu có nhập mật khẩu mới thì cập nhật, để trống thì giữ nguyên mật khẩu cũ
            if ($password != "") {
                $sql_update = "UPDATE users 
                               SET name = '$name', 
                                   username = '$username', 
                                   password = '$password', 
                                   user_level = $user_level, 
                                   status = $status 
                               WHERE id = $id";
            } else {
                $sql_update = "UPDATE users 
                               SET name = '$name', 
                                   username = '$username', 
                                   user_level = $user_level, 
                                   status = $status 
                               WHERE id = $id";
            }

            if (mysqli_query($con, $sql_update)) {
                echo "<script>
                        alert('Cập nhật người dùng thành công!');
                        window.location.href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=users';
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
        <h2>Cập Nhật Người Dùng</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Người dùng</span>
            <span>/</span>
            <span>Chỉnh sửa</span>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="max-width: 550px;">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">CẬP NHẬT THÔNG TIN NGƯỜI DÙNG</h5>
        </div>

        <div class="card-body">
            <?php if ($thong_bao != "") { ?>
                <div class="alert alert-danger"><?php echo $thong_bao; ?></div>
            <?php } ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Họ và tên</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" value="<?php echo $user['username']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mật khẩu mới (để trống nếu không đổi)</label>
                    <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu mới nếu muốn đổi...">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nhóm quyền</label>
                    <select name="user_level" class="form-select" required>
                        <?php while ($g = mysqli_fetch_assoc($res_groups)) { ?>
                            <option value="<?php echo $g['group_level']; ?>" <?php if ($g['group_level'] == $user['user_level']) echo 'selected'; ?>>
                                <?php echo $g['group_name']; ?> (Cấp <?php echo $g['group_level']; ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="1" <?php if ($user['status'] == 1) echo 'selected'; ?>>Hoạt động</option>
                        <option value="0" <?php if ($user['status'] == 0) echo 'selected'; ?>>Bị khóa</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="btn_edit_user" class="btn btn-warning">Cập nhật</button>
                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=users" class="btn btn-secondary">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
