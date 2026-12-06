<?php
include_once __DIR__ . '/../../includes/load.php';
$sql = "SELECT * FROM categories ORDER BY id DESC";
$data = mysqli_query($con, $sql);
include_once __DIR__ . '/../../layout/header.php';
?>
    <div class="container mt-4">
        <h2>Danh sách Danh mục</h2>
        <a href="add.php" class="btn btn-primary mb-3">+ Thêm danh mục</a>
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>ID</th>
                <th>Tên danh mục</th>
                <th>Hành động</th>
            </tr>
            </thead>
            <tbody>
            <?php
            if (mysqli_num_rows($data) > 0) {
                while ($row = mysqli_fetch_assoc($data)) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>
                            <a href='edit.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm'>Sửa</a>
                            <a href='delete.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm'>Xóa</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>Chưa có dữ liệu</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
<?php include_once __DIR__ . '/../../layout/footer.php'; ?>