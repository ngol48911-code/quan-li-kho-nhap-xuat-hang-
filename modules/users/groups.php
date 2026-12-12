<?php
include_once(__DIR__ . '/../../includes/load.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

$sql = "SELECT * FROM `user_groups` ORDER BY group_level ASC";
$result = mysqli_query($con, $sql);
?>

<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php include __DIR__ . '/../../layout/sidebar.php'; ?>

<style>
    .khung_card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }
    .khung_header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        border-bottom: 1px solid #dee2e6;
    }
    .khung_header h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
    }
    .khung_bang {
        overflow-x: auto;
    }
    .bang_du_lieu {
        width: 100%;
        border-collapse: collapse;
    }
    .bang_du_lieu th,
    .bang_du_lieu td {
        border: 1px solid #dee2e6;
        padding: 10px 12px;
        vertical-align: middle;
    }
    .bang_du_lieu thead th {
        background-color: #f8f9fa;
        text-align: center;
        font-weight: 600;
    }
    .bang_du_lieu tbody tr:hover {
        background-color: #f5f5f5;
    }
    .can_giua {
        text-align: center;
    }
    .trong_du_lieu {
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
        color: #ffffff;
    }
    .nhan_xanh {
        background-color: #198754;
    }
    .nhan_do {
        background-color: #dc3545;
    }
    .nut {
        display: inline-block;
        padding: 5px 10px;
        font-size: 13px;
        border-radius: 5px;
        text-decoration: none;
        cursor: pointer;
    }
    .nut_them {
        background-color: #0d6efd;
        color: #ffffff;
    }
    .nut_them:hover {
        background-color: #0b5ed7;
    }
    .nut_sua {
        background-color: #ffc107;
        color: #000000;
    }
    .nut_sua:hover {
        background-color: #ffca2c;
    }
    .nut_xoa {
        background-color: #dc3545;
        color: #ffffff;
    }
    .nut_xoa:hover {
        background-color: #bb2d3b;
    }
</style>

<div class="main-content">
    <?php include __DIR__ . '/../../layout/topbar.php'; ?>

    <div class="dashboard-heading">
        <h2>Quản Lý Nhóm Người Dùng</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Nhóm người dùng</span>
        </div>
    </div>

    <div class="khung_card">
        <div class="khung_header">
            <h5>NHÓM NGƯỜI DÙNG</h5>
            <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=add_group" class="nut nut_them">+ Thêm nhóm mới</a>
        </div>

        <div class="khung_bang">
            <table class="bang_du_lieu">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Tên nhóm</th>
                        <th style="width: 150px;">Cấp độ (Level)</th>
                        <th style="width: 150px;">Trạng thái</th>
                        <th style="width: 150px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stt = 1;
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                            <tr>
                                <td class="can_giua"><?php echo $stt++; ?></td>
                                <td><?php echo htmlspecialchars($row['group_name']); ?></td>
                                <td class="can_giua"><?php echo $row['group_level']; ?></td>
                                <td class="can_giua">
                                    <?php
                                    if ($row['group_status'] == 1) {
                                        echo '<span class="nhan nhan_xanh">Hoạt động</span>';
                                    } else {
                                        echo '<span class="nhan nhan_do">Không hoạt động</span>';
                                    }
                                    ?>
                                </td>
                                <td class="can_giua">
                                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=edit_group&id=<?php echo $row['id']; ?>" class="nut nut_sua">Sửa</a>
                                    <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=delete_group&id=<?php echo $row['id']; ?>"
                                       class="nut nut_xoa"
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa nhóm này?');">Xóa</a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="5" class="trong_du_lieu">
                                Chưa có dữ liệu nhóm người dùng.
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