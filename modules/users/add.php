<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}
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
        $sql_check = "SELECT * FROM users WHERE username = '$username'";
        $res_check = mysqli_query($con, $sql_check);

        if (mysqli_num_rows($res_check) > 0) {
            $thong_bao = "Tên đăng nhập này đã tồn tại!";
        } else {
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
    .nut-luu {
        background-color: #0d6efd;
        color: #ffffff;
    }
    .nut-luu:hover {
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
        <h2>Thêm Người Dùng</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Người dùng</span>
            <span>/</span>
            <span>Thêm mới</span>
        </div>
    </div>
    <div class="khung-form">
        <div class="khung-form-header">
            <h5>THÊM NGƯỜI DÙNG MỚI</h5>
        </div>
        <div class="khung-form-body">
            <?php if ($thong_bao != "") { ?>
                <div class="loi-thong-bao"><?php echo $thong_bao; ?></div>
            <?php } ?>
            <form action="" method="POST">
                <div class="nhom-input">
                    <label>Họ và tên</label>
                    <input type="text" name="name" class="o-nhap" placeholder="Nhập họ và tên..." required>
                </div>
                <div class="nhom-input">
                    <label>Tên đăng nhập</label>
                    <input type="text" name="username" class="o-nhap" placeholder="Nhập tên đăng nhập..." required>
                </div>
                <div class="nhom-input">
                    <label>Mật khẩu</label>
                    <input type="password" name="password" class="o-nhap" placeholder="Nhập mật khẩu..." required>
                </div>
                <div class="nhom-input">
                    <label>Nhóm quyền</label>
                    <select name="user_level" class="o-nhap" required>
                        <?php while ($g = mysqli_fetch_assoc($res_groups)) { ?>
                            <option value="<?php echo $g['group_level']; ?>">
                                <?php echo $g['group_name']; ?> (Cấp <?php echo $g['group_level']; ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="nhom-input">
                    <label>Trạng thái</label>
                    <select name="status" class="o-nhap">
                        <option value="1">Hoạt động</option>
                        <option value="0">Bị khóa</option>
                    </select>
                </div>

                <div class="hang-nut">
                    <button type="submit" name="btn_add_user" class="nut nut-luu">Lưu người dùng</button>
                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=users" class="nut nut-quay-lai">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../layout/footer.php'; ?>
