<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

$id = (int)$_SESSION['user_id'];
$url_profile = '/quan-li-kho-nhap-xuat-hang-/index.php?page=profile';

// Lấy thông tin người dùng hiện tại
$stmt_find = mysqli_prepare($con, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt_find, "i", $id);
mysqli_stmt_execute($stmt_find);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_find));
mysqli_stmt_close($stmt_find);

if (!$user) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/modules/auth/logout.php");
    exit();
}

$loi_thong_tin = "";
$loi_mat_khau = "";

//CẬP NHẬT THÔNG TIN CÁ NHÂN
if (isset($_POST['btn_update_profile'])) {
    $name     = trim($_POST['name']);
    $username = trim($_POST['username']);

    // giữ lại giá trị vừa nhập nếu có lỗi
    $user['name'] = $name;
    $user['username'] = $username;

    if ($name == "" || $username == "") {
        $loi_thong_tin = "Vui lòng nhập đầy đủ họ tên và tên đăng nhập!";
    } elseif (mb_strlen($name) > 60 || mb_strlen($username) > 50) {
        $loi_thong_tin = "Họ tên tối đa 60 ký tự, tên đăng nhập tối đa 50 ký tự!";
    } else {
        // Kiểm tra trùng tên đăng nhập với người khác
        $stmt_check = mysqli_prepare($con, "SELECT id FROM users WHERE username = ? AND id != ?");
        mysqli_stmt_bind_param($stmt_check, "si", $username, $id);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);
        $da_ton_tai = mysqli_stmt_num_rows($stmt_check) > 0;
        mysqli_stmt_close($stmt_check);

        if ($da_ton_tai) {
            $loi_thong_tin = "Tên đăng nhập này đã thuộc về người dùng khác!";
        } else {
            $stmt = mysqli_prepare($con, "UPDATE users SET name = ?, username = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $name, $username, $id);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                // Cập nhật lại session để topbar hiển thị tên mới
                $_SESSION['name'] = $name;
                $_SESSION['username'] = $username;
                echo "<script>
                        alert('Cập nhật thông tin cá nhân thành công!');
                        window.location.href = '$url_profile';
                      </script>";
                exit();
            } else {
                $loi_thong_tin = "Lỗi cập nhật: " . mysqli_error($con);
            }
            mysqli_stmt_close($stmt);
        }
    }
}

//ĐỔI MẬT KHẨU
if (isset($_POST['btn_change_password'])) {
    $mat_khau_cu   = $_POST['old_password'];
    $mat_khau_moi  = $_POST['new_password'];
    $nhap_lai      = $_POST['confirm_password'];

    if ($mat_khau_cu == "" || $mat_khau_moi == "" || $nhap_lai == "") {
        $loi_mat_khau = "Vui lòng nhập đầy đủ các ô mật khẩu!";
    } elseif ($mat_khau_cu !== $user['password']) {
        $loi_mat_khau = "Mật khẩu hiện tại không đúng!";
    } elseif (strlen($mat_khau_moi) < 6) {
        $loi_mat_khau = "Mật khẩu mới phải có ít nhất 6 ký tự!";
    } elseif ($mat_khau_moi !== $nhap_lai) {
        $loi_mat_khau = "Mật khẩu nhập lại không khớp!";
    } elseif ($mat_khau_moi === $mat_khau_cu) {
        $loi_mat_khau = "Mật khẩu mới phải khác mật khẩu hiện tại!";
    } else {
        $stmt = mysqli_prepare($con, "UPDATE users SET password = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $mat_khau_moi, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            echo "<script>
                    alert('Đổi mật khẩu thành công!');
                    window.location.href = '$url_profile';
                  </script>";
            exit();
        } else {
            $loi_mat_khau = "Lỗi đổi mật khẩu: " . mysqli_error($con);
        }
        mysqli_stmt_close($stmt);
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
        box-sizing: border-box;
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
    .nut-doi-mat-khau {
        background-color: #0d6efd;
        color: #ffffff;
    }
    .nut-doi-mat-khau:hover {
        background-color: #0b5ed7;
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
            <?php if ($loi_thong_tin != "") { ?>
                <div class="loi-thong-bao"><?php echo htmlspecialchars($loi_thong_tin); ?></div>
            <?php } ?>

            <form action="" method="POST">
                <div class="nhom-input">
                    <label>Họ và tên</label>
                    <input type="text" name="name" class="o-nhap" maxlength="60"
                           value="<?php echo htmlspecialchars($user['name']); ?>" required>
                </div>

                <div class="nhom-input">
                    <label>Tên đăng nhập</label>
                    <input type="text" name="username" class="o-nhap" maxlength="50"
                           value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>

                <div class="hang-nut">
                    <button type="submit" name="btn_update_profile" class="nut nut-cap-nhat">Cập nhật thông tin</button>
                    <a href="<?php echo $url_profile; ?>" class="nut nut-quay-lai">Quay lại</a>
                </div>
            </form>
        </div>
    </div>

    <!-- ĐỔI MẬT KHẨU -->
    <div class="khung-form">
        <div class="khung-form-header">
            <h5>ĐỔI MẬT KHẨU</h5>
        </div>

        <div class="khung-form-body">
            <?php if ($loi_mat_khau != "") { ?>
                <div class="loi-thong-bao"><?php echo htmlspecialchars($loi_mat_khau); ?></div>
            <?php } ?>

            <form action="" method="POST">
                <div class="nhom-input">
                    <label>Mật khẩu hiện tại</label>
                    <input type="password" name="old_password" class="o-nhap" required>
                </div>

                <div class="nhom-input">
                    <label>Mật khẩu mới (tối thiểu 6 ký tự)</label>
                    <input type="password" name="new_password" class="o-nhap" required>
                </div>

                <div class="nhom-input">
                    <label>Nhập lại mật khẩu mới</label>
                    <input type="password" name="confirm_password" class="o-nhap" required>
                </div>

                <div class="hang-nut">
                    <button type="submit" name="btn_change_password" class="nut nut-doi-mat-khau">Đổi mật khẩu</button>
                    <a href="<?php echo $url_profile; ?>" class="nut nut-quay-lai">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
