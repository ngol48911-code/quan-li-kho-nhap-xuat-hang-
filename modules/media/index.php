<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

$thong_bao = "";

// Xử lý sửa tên ảnh
if (isset($_POST['btn_sua'])) {
    $id = (int)$_POST['id'];
    $ten_cu = trim($_POST['ten_cu']);
    $ten_moi = trim($_POST['ten_moi']);

    if ($ten_moi == "") {
        $thong_bao = "<div class='alert alert-danger'>Tên file không được để trống!</div>";
    } else {
        $duong_dan_cu = __DIR__ . '/../../uploads/products/' . $ten_cu;
        $duong_dan_moi = __DIR__ . '/../../uploads/products/' . $ten_moi;

        // Đổi tên file thật trong thư mục nếu tồn tại
        if (file_exists($duong_dan_cu) && $ten_cu != $ten_moi) {
            rename($duong_dan_cu, $duong_dan_moi);
        }

        $ten_moi_sql = mysqli_real_escape_string($con, $ten_moi);
        $sql_update = "UPDATE media SET file_name = '$ten_moi_sql' WHERE id = $id";
        if (mysqli_query($con, $sql_update)) {
            $thong_bao = "<div class='alert alert-success'>Cập nhật tên ảnh thành công!</div>";
        } else {
            $thong_bao = "<div class='alert alert-danger'>Cập nhật thất bại!</div>";
        }
    }
}

// Hiển thị thông báo sau khi thêm hoặc xóa
if (isset($_GET['thongbao'])) {
    if ($_GET['thongbao'] == 'them_ok') {
        $thong_bao = "<div class='alert alert-success'>Tải ảnh lên thành công!</div>";
    } elseif ($_GET['thongbao'] == 'xoa_ok') {
        $thong_bao = "<div class='alert alert-success'>Đã xóa ảnh thành công!</div>";
    } elseif ($_GET['thongbao'] == 'khong_the_xoa') {
        $thong_bao = "<div class='alert alert-warning'>Không thể xóa ảnh mặc định của hệ thống!</div>";
    } elseif ($_GET['thongbao'] == 'loi_file') {
        $thong_bao = "<div class='alert alert-danger'>Chỉ cho phép tải lên file ảnh (jpg, jpeg, png, gif)!</div>";
    } elseif ($_GET['thongbao'] == 'loi_upload') {
        $thong_bao = "<div class='alert alert-danger'>Có lỗi xảy ra khi tải ảnh lên!</div>";
    }
}

// Lấy thông tin ảnh cần sửa nếu người dùng bấm nút Sửa
$anh_sua = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $sql_edit = "SELECT * FROM media WHERE id = $edit_id";
    $res_edit = mysqli_query($con, $sql_edit);
    if (mysqli_num_rows($res_edit) > 0) {
        $anh_sua = mysqli_fetch_assoc($res_edit);
    }
}

// Lấy toàn bộ danh sách ảnh trong CSDL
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

    <!-- Form sửa tên ảnh (chỉ hiện khi bấm nút Sửa) -->
    <?php if ($anh_sua != null) { ?>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-warning text-dark fw-bold">
                Sửa Tên Ảnh (ID: <?php echo $anh_sua['id']; ?>)
            </div>
            <div class="card-body">
                <form action="/quan-li-kho-nhap-xuat-hang-/modules/media/index.php" method="POST" class="row g-3 align-items-center">
                    <input type="hidden" name="id" value="<?php echo $anh_sua['id']; ?>">
                    <input type="hidden" name="ten_cu" value="<?php echo htmlspecialchars($anh_sua['file_name']); ?>">
                    <div class="col-md-6">
                        <input type="text" name="ten_moi" class="form-control" value="<?php echo htmlspecialchars($anh_sua['file_name']); ?>" required>
                    </div>
                    <div class="col-auto">
                        <button type="submit" name="btn_sua" class="btn btn-primary">Lưu thay đổi</button>
                        <a href="/quan-li-kho-nhap-xuat-hang-/modules/media/index.php" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    <?php } ?>

    <!-- Form tải ảnh mới lên -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">TẢI ẢNH MỚI LÊN</h5>
        </div>
        <div class="card-body">
            <form action="/quan-li-kho-nhap-xuat-hang-/modules/media/upload.php" method="POST" enctype="multipart/form-data" class="row g-3 align-items-center">
                <div class="col-md-6">
                    <input type="file" name="file_upload" class="form-control" accept="image/*" required>
                </div>
                <div class="col-auto">
                    <button type="submit" name="submit" class="btn btn-primary">+ Tải ảnh lên</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bảng danh sách ảnh -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">DANH SÁCH HÌNH ẢNH</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0 text-center">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th style="width: 140px;">Hình ảnh</th>
                            <th>Tên file</th>
                            <th>Định dạng</th>
                            <th style="width: 160px;">Hành động</th>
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
                                        <img src="/quan-li-kho-nhap-xuat-hang-/uploads/products/<?php echo htmlspecialchars($row['file_name']); ?>"
                                             alt="<?php echo htmlspecialchars($row['file_name']); ?>"
                                             style="width: 70px; height: 70px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd;">
                                    </td>
                                    <td class="text-start"><?php echo htmlspecialchars($row['file_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['file_type']); ?></td>
                                    <td>
                                        <a href="/quan-li-kho-nhap-xuat-hang-/modules/media/index.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Sửa</a>
                                        <a href="/quan-li-kho-nhap-xuat-hang-/modules/media/delete.php?id=<?php echo $row['id']; ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa ảnh này không?');">Xóa</a>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='5'>Chưa có hình ảnh nào trong thư viện.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
