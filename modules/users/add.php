<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

// Lấy danh sách nhóm quyền để hiển thị trong ô chọn
$sql_groups = "SELECT * FROM user_groups WHERE group_status = 1 ORDER BY group_level ASC";
$res_groups = mysqli_query($con, $sql_groups);

$thong_bao = "";

if (isset($_POST['btn_add_user'])) {
    $name       = trim($_POST['name']);
    $username   = trim($_POST['username']);
    $password   = trim($_POST['password']);
    $user_level = (int)$_POST['user_level'];
    $status     = (int)$_POST['status'];

    if ($name == "" || $username == "" || $password == "") {
        $thong_bao = "Vui lòng nhập đầy đủ họ tên, tên đăng nhập và mật khẩu!";
    } else {
        // Kiểm tra trùng tên đăng nhập
        $sql_check = "SELECT * FROM users WHERE username = '$username'";
        $res_check = mysqli_query($con, $sql_check);

        if (mysqli_num_rows($res_check) > 0) {
            $thong_bao = "Tên đăng nhập này đã tồn tại!";
        } else {
            // Lưu mật khẩu trực tiếp (không mã hóa theo quy ước bài tập)
            $sql_insert = "INSERT INTO users (name, username, password, user_level, status) 
                           VALUES ('$name', '$username', '$password', $user_level, $status)";

            if (mysqli_query($con, $sql_insert)) {
                echo "<script>
                        alert('Thêm người dùng thành công!');
                        window.location.href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=users';
                      </script>";
                exit();
            } else {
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
        <h2>Thêm Người Dùng</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Người dùng</span>
            <span>/</span>
            <span>Thêm mới</span>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="max-width: 550px;">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">THÊM NGƯỜI DÙNG MỚI</h5>
        </div>

        <div class="card-body">
            <?php if ($thong_bao != "") { ?>
                <div class="alert alert-danger"><?php echo $thong_bao; ?></div>
            <?php } ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Họ và tên</label>
                    <input type="text" name="name" class="form-control" placeholder="Nhập họ và tên..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" placeholder="Nhập tên đăng nhập..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nhóm quyền</label>
                    <select name="user_level" class="form-select" required>
                        <?php while ($g = mysqli_fetch_assoc($res_groups)) { ?>
                            <option value="<?php echo $g['group_level']; ?>">
                                <?php echo $g['group_name']; ?> (Cấp <?php echo $g['group_level']; ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="1">Hoạt động</option>
                        <option value="0">Bị khóa</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="btn_add_user" class="btn btn-primary">Lưu người dùng</button>
                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=users" class="btn btn-secondary">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
