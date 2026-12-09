<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($con, "SELECT * FROM categories WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$category = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$category) {
    echo "<script>
            alert('Không tìm thấy danh mục!');
            window.location.href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=categories';
          </script>";
    exit();
}

$thong_bao = "";

if (isset($_POST['btn_edit_category'])) {
    $name = trim($_POST['name']);
    $category['name'] = $name;

    if ($name == "") {
        $thong_bao = "Vui lòng nhập tên danh mục!";
    } else {
        $stmt = mysqli_prepare($con, "SELECT id FROM categories WHERE name = ? AND id != ?");
        mysqli_stmt_bind_param($stmt, "si", $name, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $da_ton_tai = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        if ($da_ton_tai) {
            $thong_bao = "Tên danh mục này đã tồn tại!";
        } else {
            $stmt = mysqli_prepare($con, "UPDATE categories SET name = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "si", $name, $id);

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>
                        alert('Cập nhật danh mục thành công!');
                        window.location.href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=categories';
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
    .nut-cap-nhat { background-color: #ffc107; color: #000000; }
    .nut-quay-lai { background-color: #6c757d; color: #ffffff; }
</style>

<div class="main-content">
    <?php include __DIR__ . '/../../layout/topbar.php'; ?>

    <div class="dashboard-heading">
        <h2>Cập Nhật Danh Mục</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Danh mục sản phẩm</span>
            <span>/</span>
            <span>Chỉnh sửa</span>
        </div>
    </div>

    <div class="khung-form">
        <div class="khung-form-header">
            <h5>CẬP NHẬT THÔNG TIN DANH MỤC</h5>
        </div>

        <div class="khung-form-body">
            <?php if ($thong_bao != "") { ?>
                <div class="loi-thong-bao"><?php echo htmlspecialchars($thong_bao); ?></div>
            <?php } ?>

            <form action="" method="POST">
                <div class="nhom-input">
                    <label>Tên danh mục</label>
                    <input type="text" name="name" class="o-nhap" maxlength="100"
                           value="<?php echo htmlspecialchars($category['name']); ?>" required>
                </div>

                <button type="submit" name="btn_edit_category" class="nut nut-cap-nhat">Cập nhật</button>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=categories" class="nut nut-quay-lai">Quay lại</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
