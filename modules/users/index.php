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

<style>
    .khung-card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }
    .khung-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        border-bottom: 1px solid #dee2e6;
    }
    .khung-header h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
    }
    .khung-bang {
        overflow-x: auto;
    }
    .bang-du-lieu {
        width: 100%;
        border-collapse: collapse;
    }
    .bang-du-lieu th,
    .bang-du-lieu td {
        border: 1px solid #dee2e6;
        padding: 10px 12px;
        vertical-align: middle;
    }
    .bang-du-lieu thead th {
        background-color: #f8f9fa;
        text-align: center;
        font-weight: 600;
    }
    .bang-du-lieu tbody tr:hover {
        background-color: #f5f5f5;
    }
    .can-giua {
        text-align: center;
    }
    .trong-du-lieu {
        text-align: center;
        padding: 24px;
        color: #6c757d;
    }
    .nhan {
        display: inline-block;
        padding: 4px 8px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 5px;
    }
    .nhan-quyen {
        background-color: #0dcaf0;
        color: #000000;
    }
    .nhan-xanh {
        background-color: #198754;
        color: #ffffff;
    }
    .nhan-do {
        background-color: #dc3545;
        color: #ffffff;
    }
    .nut {
        display: inline-block;
        padding: 5px 10px;
        font-size: 13px;
        border-radius: 5px;
        text-decoration: none;
        cursor: pointer;
    }
    .nut-them {
        background-color: #0d6efd;
        color: #ffffff;
    }
    .nut-them:hover {
        background-color: #0b5ed7;
    }
    .nut-sua {
        background-color: #ffc107;
        color: #000000;
    }
    .nut-sua:hover {
        background-color: #ffca2c;
    }
    .nut-xoa {
        background-color: #dc3545;
        color: #ffffff;
    }
    .nut-xoa:hover {
        background-color: #bb2d3b;
    }
</style>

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

    <div class="khung-card">
        <div class="khung-header">
            <h5>DANH SÁCH NGƯỜI DÙNG</h5>
            <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=add_user" class="nut nut-them">+ Thêm người dùng</a>
        </div>

        <div class="khung-bang">
            <table class="bang-du-lieu">
                <thead>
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
                                <td class="can-giua"><?php echo $stt++; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['username']; ?></td>
                                <td class="can-giua">
                                    <span class="nhan nhan-quyen">
                                        <?php echo $row['group_name'] ? $row['group_name'] : 'Cấp ' . $row['user_level']; ?>
                                    </span>
                                </td>
                                <td class="can-giua">
                                    <?php
                                    if ($row['status'] == 1) {
                                        echo '<span class="nhan nhan-xanh">Hoạt động</span>';
                                    } else {
                                        echo '<span class="nhan nhan-do">Bị khóa</span>';
                                    }
                                    ?>
                                </td>
                                <td class="can-giua">
                                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=edit_user&id=<?php echo $row['id']; ?>" class="nut nut-sua">Sửa</a>
                                    <?php if ($row['id'] != $_SESSION['user_id']) { ?>
                                        <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=delete_user&id=<?php echo $row['id']; ?>"
                                           class="nut nut-xoa"
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này?');">Xóa</a>
                                    <?php } ?>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="6" class="trong-du-lieu">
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

<?php include __DIR__ . '/../../layout/footer.php'; ?>
