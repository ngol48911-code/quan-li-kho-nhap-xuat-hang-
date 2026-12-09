<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

$thong_bao = "";

if (isset($_POST['btn_add_category'])) {
    $name = trim($_POST['name']);

    if ($name == "") {
        $thong_bao = "Vui lòng nhập tên danh mục!";
    } else {
        $stmt = mysqli_prepare($con, "SELECT id FROM categories WHERE name = ?");
        mysqli_stmt_bind_param($stmt, "s", $name);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $da_ton_tai = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        if ($da_ton_tai) {
            $thong_bao = "Tên danh mục này đã tồn tại!";
        } else {
            $stmt = mysqli_prepare($con, "INSERT INTO categories (name) VALUES (?)");
            mysqli_stmt_bind_param($stmt, "s", $name);

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>
                        alert('Thêm danh mục thành công!');
                        window.location.href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=categories';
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
    .nut-luu     { background-color: #0d6efd; color: #ffffff; }
    .nut-quay-lai { background-color: #6c757d; color: #ffffff; }
</style>

<div class="main-content">
    <?php include __DIR__ . '/../../layout/topbar.php'; ?>

    <div class="dashboard-heading">
        <h2>Thêm Danh Mục</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Danh mục sản phẩm</span>
            <span>/</span>
            <span>Thêm mới</span>
        </div>
    </div>

    <div class="khung-form">
        <div class="khung-form-header">
            <h5>THÊM DANH MỤC MỚI</h5>
        </div>

        <div class="khung-form-body">
            <?php if ($thong_bao != "") { ?>
                <div class="loi-thong-bao"><?php echo htmlspecialchars($thong_bao); ?></div>
            <?php } ?>

            <form action="" method="POST">
                <div class="nhom-input">
                    <label>Tên danh mục</label>
                    <input type="text" name="name" class="o-nhap" maxlength="100"
                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                </div>

                <button type="submit" name="btn_add_category" class="nut nut-luu">Lưu danh mục</button>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=categories" class="nut nut-quay-lai">Quay lại</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
