<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

// Chỉ Admin (1) và Special (2) mới được vào Thư viện ảnh
if ($_SESSION['user_level'] != 1 && $_SESSION['user_level'] != 2) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php?page=sales");
    exit();
}

$thong_bao = "";

// Xử lý sửa tên ảnh
if (isset($_POST['btn_sua'])) {
    $id = (int)$_POST['id'];
    $ten_moi = trim(basename($_POST['ten_moi']));

    // Lấy tên file cũ trực tiếp từ CSDL (không lấy từ form)
    $sql_cu = "SELECT file_name FROM media WHERE id = $id";
    $res_cu = mysqli_query($con, $sql_cu);

    if ($res_cu && mysqli_num_rows($res_cu) > 0) {
        $row_cu = mysqli_fetch_assoc($res_cu);
        $ten_cu = $row_cu['file_name'];

        $duoi_moi = strtolower(pathinfo($ten_moi, PATHINFO_EXTENSION));
        $cho_phep = array('jpg', 'jpeg', 'png', 'gif', 'webp');

        if ($id == 1) {
            $thong_bao = "<div class='media-alert media-alert-warn'>Không thể sửa tên ảnh mặc định của hệ thống!</div>";
        } elseif ($ten_moi == "" || !in_array($duoi_moi, $cho_phep)) {
            $thong_bao = "<div class='media-alert media-alert-err'>Tên file không hợp lệ hoặc sai đuôi ảnh (jpg, jpeg, png, gif, webp)!</div>";
        } else {
            $duong_dan_cu = __DIR__ . '/../../uploads/products/' . $ten_cu;
            $duong_dan_moi = __DIR__ . '/../../uploads/products/' . $ten_moi;

            if ($ten_cu == $ten_moi) {
                $thong_bao = "<div class='media-alert media-alert-warn'>Tên ảnh mới giống tên cũ!</div>";
            } elseif (file_exists($duong_dan_moi)) {
                $thong_bao = "<div class='media-alert media-alert-err'>Tên file mới đã tồn tại trong thư mục!</div>";
            } elseif (!file_exists($duong_dan_cu)) {
                $thong_bao = "<div class='media-alert media-alert-err'>Không tìm thấy file ảnh gốc trên thư mục!</div>";
            } elseif (rename($duong_dan_cu, $duong_dan_moi)) {
                // Chỉ cập nhật CSDL khi đổi tên file trên ổ đĩa thành công
                $ten_moi_sql = mysqli_real_escape_string($con, $ten_moi);
                $sql_update = "UPDATE media SET file_name = '$ten_moi_sql' WHERE id = $id";
                if (mysqli_query($con, $sql_update)) {
                    $thong_bao = "<div class='media-alert media-alert-ok'>Cập nhật tên ảnh thành công!</div>";
                } else {
                    // Nếu lỗi SQL thì trả lại tên cũ
                    rename($duong_dan_moi, $duong_dan_cu);
                    $thong_bao = "<div class='media-alert media-alert-err'>Cập nhật cơ sở dữ liệu thất bại!</div>";
                }
            } else {
                $thong_bao = "<div class='media-alert media-alert-err'>Đổi tên file trên thư mục thất bại!</div>";
            }
        }
    } else {
        $thong_bao = "<div class='media-alert media-alert-err'>Không tìm thấy ảnh cần sửa!</div>";
    }
}

// Hiển thị thông báo sau khi thêm hoặc xóa
if (isset($_GET['thongbao'])) {
    if ($_GET['thongbao'] == 'them_ok') {
        $thong_bao = "<div class='media-alert media-alert-ok'>Tải ảnh lên thành công!</div>";
    } elseif ($_GET['thongbao'] == 'xoa_ok') {
        $thong_bao = "<div class='media-alert media-alert-ok'>Đã xóa ảnh thành công!</div>";
    } elseif ($_GET['thongbao'] == 'khong_the_xoa') {
        $thong_bao = "<div class='media-alert media-alert-warn'>Không thể xóa ảnh mặc định của hệ thống!</div>";
    } elseif ($_GET['thongbao'] == 'loi_file') {
        $thong_bao = "<div class='media-alert media-alert-err'>File không phải là ảnh hợp lệ (chỉ nhận jpg, jpeg, png, gif, webp)!</div>";
    } elseif ($_GET['thongbao'] == 'loi_upload') {
        $thong_bao = "<div class='media-alert media-alert-err'>Có lỗi xảy ra khi tải ảnh lên!</div>";
    }
}

// Lấy thông tin ảnh cần sửa nếu bấm nút Sửa
$anh_sua = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $sql_edit = "SELECT * FROM media WHERE id = $edit_id";
    $res_edit = mysqli_query($con, $sql_edit);
    if ($res_edit && mysqli_num_rows($res_edit) > 0) {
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
        <div class="media-box">
            <div class="media-box-header">
                Sửa Tên Ảnh (ID: <?php echo $anh_sua['id']; ?>)
            </div>
            <div class="media-box-body">
                <form action="/quan-li-kho-nhap-xuat-hang-/index.php?page=media" method="POST" class="media-form">
                    <input type="hidden" name="id" value="<?php echo $anh_sua['id']; ?>">
                    <input type="text" name="ten_moi" class="media-input" value="<?php echo htmlspecialchars($anh_sua['file_name']); ?>" required>
                    <button type="submit" name="btn_sua" class="media-btn">Lưu thay đổi</button>
                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=media" class="media-btn media-btn-gray">Hủy</a>
                </form>
            </div>
        </div>
    <?php } ?>

    <!-- Form tải ảnh mới lên -->
    <div class="media-box">
        <div class="media-box-header">
            TẢI ẢNH MỚI LÊN
        </div>
        <div class="media-box-body">
            <form action="/quan-li-kho-nhap-xuat-hang-/modules/media/upload.php" method="POST" enctype="multipart/form-data" class="media-form">
                <input type="file" name="file_upload" class="media-input" accept="image/*" required>
                <button type="submit" name="submit" class="media-btn">+ Tải ảnh lên</button>
            </form>
        </div>
    </div>

    <!-- Bảng danh sách ảnh -->
    <div class="table-box">
        <div class="table-header">
            <h3>DANH SÁCH HÌNH ẢNH</h3>
        </div>
        <div class="table-responsive">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Hình ảnh</th>
                        <th>Tên file</th>
                        <th>Định dạng</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        $stt = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                            <tr>
                                <td><?php echo $stt++; ?></td>
                                <td>
                                    <img src="/quan-li-kho-nhap-xuat-hang-/uploads/products/<?php echo htmlspecialchars($row['file_name']); ?>"
                                         alt="<?php echo htmlspecialchars($row['file_name']); ?>"
                                         class="media-thumb">
                                </td>
                                <td><?php echo htmlspecialchars($row['file_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['file_type']); ?></td>
                                <td>
                                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=media&edit_id=<?php echo $row['id']; ?>" class="media-btn media-btn-warning">Sửa</a>
                                    <a href="/quan-li-kho-nhap-xuat-hang-/modules/media/delete.php?id=<?php echo $row['id']; ?>"
                                       class="media-btn media-btn-danger"
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa ảnh này không?');">Xóa</a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='5' class='empty-data'>Chưa có hình ảnh nào trong thư viện.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
