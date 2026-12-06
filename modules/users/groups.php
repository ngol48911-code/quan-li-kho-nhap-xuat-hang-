<?php
include_once(__DIR__ . '/../../includes/load.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ./index.php");
    exit();
}

$sql = "SELECT * FROM `user_groups` ORDER BY group_level ASC";
$result = mysqli_query($con, $sql);
?>

<?php include_once(__DIR__ . '/../../layout/header.php'); ?>

<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
            <h5 class="mb-0 fw-bold">NHÓM NGƯỜI DÙNG</h5>
            <a href="add_group.php" class="btn btn-primary btn-sm">+ Thêm nhóm mới</a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light text-center">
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
                                    <td class="text-center"><?php echo $stt++; ?></td>
                                    <td><?php echo htmlspecialchars($row['group_name']); ?></td>
                                    <td class="text-center"><?php echo $row['group_level']; ?></td>
                                    <td class="text-center">
                                        <?php
                                        if ($row['group_status'] == 1) {
                                            echo '<span class="badge bg-success">Hoạt động</span>';
                                        } else {
                                            echo '<span class="badge bg-danger">Không hoạt động</span>';
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="edit_group.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Sửa</a>
                                        <a href="delete_group.php?id=<?php echo $row['id']; ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa nhóm này?');">Xóa</a>
                                    </td>
                                </tr>
                        <?php
                            } // Đóng vòng while ở ĐÂY (sau thẻ </tr>)
                        } else {
                        ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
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
</div>

<?php include_once(__DIR__ . '/../../layout/footer.php'); ?>