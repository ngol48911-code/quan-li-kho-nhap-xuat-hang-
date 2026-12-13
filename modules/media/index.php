<?php
include_once __DIR__ . '/../../includes/load.php';

// Kiểm tra đăng nhập và quyền (chỉ Admin 1 và Special 2 được vào)
if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}
if ($_SESSION['user_level'] != 1 && $_SESSION['user_level'] != 2) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=sales");
    exit();
}

$thong_bao = "";

// Xử lý sửa tên ảnh
if (isset($_POST['btn_sua'])) {
    $id = (int)$_POST['id'];
    $ten_moi = trim($_POST['ten_moi']);

    // Lấy tên file cũ từ CSDL (không lấy từ form)
    $sql_cu = "SELECT file_name FROM media WHERE id = $id";
    $res_cu = mysqli_query($con, $sql_cu);
    $row_cu = mysqli_fetch_assoc($res_cu);
    $ten_cu = $row_cu['file_name'];

    $thu_muc = __DIR__ . '/../../uploads/products/';

    if ($ten_moi != "") {
        rename($thu_muc . $ten_cu, $thu_muc . $ten_moi);
        $sql_sua = "UPDATE media SET file_name = '$ten_moi' WHERE id = $id";
        mysqli_query($con, $sql_sua);
        $thong_bao = "<div class='media-alert media-alert-ok'>Đổi tên ảnh thành công!</div>";
    }
}

// Hiện thông báo sau khi thêm hoặc xóa
if (isset($_GET['tb'])) {
    if ($_GET['tb'] == 'them_ok') {
        $thong_bao = "<div class='media-alert media-alert-ok'>Tải ảnh lên thành công!</div>";
    } elseif ($_GET['tb'] == 'xoa_ok') {
        $thong_bao = "<div class='media-alert media-alert-ok'>Xóa ảnh thành công!</div>";
    } elseif ($_GET['tb'] == 'loi') {
        $thong_bao = "<div class='media-alert media-alert-err'>Có lỗi xảy ra, vui lòng thử lại!</div>";
    }
}

// Lấy thông tin ảnh cần sửa khi bấm nút Sửa
$anh_sua = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $res_edit = mysqli_query($con, "SELECT * FROM media WHERE id = $edit_id");
    $anh_sua = mysqli_fetch_assoc($res_edit);
}

// Lấy danh sách ảnh từ CSDL
$sql = "SELECT * FROM media ORDER BY id DESC";
$result = mysqli_query($con, $sql);
?>

<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php include __DIR__ . '/../../layout/sidebar.php'; ?>

<div class="main-content">
    <?php include __DIR__ . '/../../layout/topbar.php'; ?>

    <div class="dashboard-heading">
        <h2>Thư Viện Hình Ảnh</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Thư viện hình ảnh</span>
        </div>
    </div>

    <?php echo $thong_bao; ?>

    <?php if ($anh_sua) { ?>
        <div class="media-box">
            <div class="media-box-header">Sửa tên ảnh</div>
            <div class="media-box-body">
                <form action="/quan-li-kho-nhap-xuat-hang-/index.php?page=media" method="POST" class="media-form">
                    <input type="hidden" name="id" value="<?php echo $anh_sua['id']; ?>">
                    <input type="text" name="ten_moi" class="media-input" value="<?php echo $anh_sua['file_name']; ?>" required>
                    <button type="submit" name="btn_sua" class="media-btn">Lưu lại</button>
                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=media" class="media-btn media-btn-gray">Hủy</a>
                </form>
            </div>
        </div>
    <?php } ?>

    <div class="media-box">
        <div class="media-box-header">Tải ảnh mới lên</div>
        <div class="media-box-body">
            <form action="/quan-li-kho-nhap-xuat-hang-/modules/media/upload.php" method="POST" enctype="multipart/form-data" class="media-form">
                <input type="file" name="file_upload" class="media-input" accept="image/*" required>
                <button type="submit" name="submit" class="media-btn">+ Tải ảnh lên</button>
            </form>
        </div>
    </div>

    <div class="table-box">
        <div class="table-header">
            <h3>Danh sách hình ảnh</h3>
        </div>
        <div class="media-table-wrap">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Hình ảnh</th>
                        <th>Tên file</th>
                        <th>Loại file</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        $stt = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                            <tr>
                                <td><?php echo $stt++; ?></td>
                                <td>
                                    <img src="/quan-li-kho-nhap-xuat-hang-/uploads/products/<?php echo $row['file_name']; ?>" class="media-thumb">
                                </td>
                                <td><?php echo $row['file_name']; ?></td>
                                <td><?php echo $row['file_type']; ?></td>
                                <td>
                                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=media&edit_id=<?php echo $row['id']; ?>" class="media-btn media-btn-warning">Sửa</a>
                                    <a href="/quan-li-kho-nhap-xuat-hang-/modules/media/delete.php?id=<?php echo $row['id']; ?>"
                                       class="media-btn media-btn-danger"
                                       onclick="return confirm('Bạn có chắc muốn xóa ảnh này không?');">Xóa</a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='5' class='empty-data'>Chưa có hình ảnh nào.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
