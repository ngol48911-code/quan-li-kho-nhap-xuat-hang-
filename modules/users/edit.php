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
        <h2>Cập Nhật Người Dùng</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Người dùng</span>
            <span>/</span>
            <span>Chỉnh sửa</span>
        </div>
    </div>

    <div class="khung-form">
        <div class="khung-form-header">
            <h5>CẬP NHẬT THÔNG TIN NGƯỜI DÙNG</h5>
        </div>

        <div class="khung-form-body">
            <?php if ($thong_bao != "") { ?>
                <div class="loi-thong-bao"><?php echo $thong_bao; ?></div>
            <?php } ?>

            <form action="" method="POST">
                <div class="nhom-input">
                    <label>Họ và tên</label>
                    <input type="text" name="name" class="o-nhap" value="<?php echo $user['name']; ?>" required>
                </div>

                <div class="nhom-input">
                    <label>Tên đăng nhập</label>
                    <input type="text" name="username" class="o-nhap" value="<?php echo $user['username']; ?>" required>
                </div>

                <div class="nhom-input">
                    <label>Mật khẩu mới (để trống nếu không đổi)</label>
                    <input type="password" name="password" class="o-nhap" placeholder="Nhập mật khẩu mới nếu muốn đổi...">
                </div>

                <div class="nhom-input">
                    <label>Nhóm quyền</label>
                    <select name="user_level" class="o-nhap" required>
                        <?php while ($g = mysqli_fetch_assoc($res_groups)) { ?>
                            <option value="<?php echo $g['group_level']; ?>" <?php if ($g['group_level'] == $user['user_level']) echo 'selected'; ?>>
                                <?php echo $g['group_name']; ?> (Cấp <?php echo $g['group_level']; ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="nhom-input">
                    <label>Trạng thái</label>
                    <select name="status" class="o-nhap">
                        <option value="1" <?php if ($user['status'] == 1) echo 'selected'; ?>>Hoạt động</option>
                        <option value="0" <?php if ($user['status'] == 0) echo 'selected'; ?>>Bị khóa</option>
                    </select>
                </div>

                <div class="hang-nut">
                    <button type="submit" name="btn_edit_user" class="nut nut-cap-nhat">Cập nhật</button>
                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=users" class="nut nut-quay-lai">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
