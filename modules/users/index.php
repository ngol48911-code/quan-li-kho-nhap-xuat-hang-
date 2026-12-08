<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

// Lấy danh sách người dùng kèm tên nhóm quyền
$sql = "SELECT users.*, user_groups.group_name 
        FROM users 
        LEFT JOIN user_groups ON users.user_level = user_groups.group_level 
        ORDER BY users.id ASC";
$result = mysqli_query($con, $sql);
?>

<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php include __DIR__ . '/../../layout/sidebar.php'; ?>

<div class="main-content">
    <?php include __DIR__ . '/../../layout/topbar.php'; ?>

    <div class="dashboard-heading">
        <h2>Quản Lý Người Dùng</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Danh sách người dùng</span>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
            <h5 class="mb-0 fw-bold">DANH SÁCH NGƯỜI DÙNG</h5>
            <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=add_user" class="btn btn-primary btn-sm">+ Thêm người dùng</a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Họ và tên</th>
                            <th>Tên đăng nhập</th>
                            <th style="width: 170px;">Nhóm quyền</th>
                            <th style="width: 150px;">Trạng thái</th>
                            <th style="width: 160px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stt = 1;
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                                <tr>
                                    <td class="text-center"><?php echo $stt++; ?></td>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['username']; ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-info text-dark">
                                            <?php echo $row['group_name'] ? $row['group_name'] : 'Cấp ' . $row['user_level']; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        if ($row['status'] == 1) {
                                            echo '<span class="badge bg-success">Hoạt động</span>';
                                        } else {
                                            echo '<span class="badge bg-danger">Bị khóa</span>';
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=edit_user&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Sửa</a>
                                        <?php if ($row['id'] != $_SESSION['user_id']) { ?>
                                            <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=delete_user&id=<?php echo $row['id']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này?');">Xóa</a>
                                        <?php } ?>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Chưa có người dùng nào.
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
