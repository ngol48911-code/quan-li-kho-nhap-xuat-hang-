
<?php
require_once(__DIR__ . '/../../includes/load.php');
page_require_level(1);

$sql = "SELECT products.*, categories.name AS category_name
        FROM products
        LEFT JOIN categories ON products.categorie_id = categories.id
        ORDER BY products.id DESC";

$result = mysqli_query($con, $sql);

if (!$result) {
    die("Lỗi truy vấn: " . mysqli_error($con));
}
?>

<?php include_once(__DIR__ . '/../../layout/header.php'); ?>
<?php include_once(__DIR__ . '/../../layout/sidebar.php'); ?>

<div class="main-content">

    <!-- TOPBAR -->
    <?php include_once(__DIR__ . '/../../layout/topbar.php'); ?>

    <!-- PAGE TITLE -->
    <div class="dashboard-heading">
        <h2>Quản lý sản phẩm</h2>

        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Quản lý sản phẩm</span>
        </div>
    </div>

    <!-- PRODUCT TABLE -->
    <div class="container-fluid p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Danh sách sản phẩm</h4>

            <a href="index.php?page=add_product" class="btn btn-primary">
                Thêm sản phẩm
            </a>
        </div>

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">

                        <thead class="table-light">
                            <tr>
                                <th>Mã SP</th>
                                <th>Tên sản phẩm</th>
                                <th>Danh mục</th>
                                <th>Giá mua</th>
                                <th>Giá bán</th>
                                <th>Số lượng</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0) { ?>

                                <?php while ($product = mysqli_fetch_assoc($result)) { ?>
                                    <tr>
                                        <td><?php echo $product['id']; ?></td>

                                        <td>
                                            <?php echo htmlspecialchars($product['name']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($product['category_name'] ?? 'Chưa phân loại'); ?>
                                        </td>

                                        <td>
                                            <?php echo number_format($product['buy_price']); ?> đ
                                        </td>

                                        <td>
                                            <?php echo number_format($product['sale_price']); ?> đ
                                        </td>

                                        <td><?php echo $product['quantity']; ?></td>

                                        <td>
                                            <?php if ($product['quantity'] <= 0) { ?>
                                                <span class="badge bg-danger">Hết hàng</span>
                                            <?php } else { ?>
                                                <span class="badge bg-success">Còn hàng</span>
                                            <?php } ?>
                                        </td>

                                        <td>
                                            <a href="index.php?page=edit_product&id=<?php echo $product['id']; ?>"
                                               class="btn btn-warning btn-sm">
                                                Sửa
                                            </a>

                                            <a href="index.php?page=delete_product&id=<?php echo $product['id']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này không?')">
                                                Xóa
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>

                            <?php } else { ?>

                                <tr>
                                    <td colspan="8" class="text-center">
                                        Chưa có sản phẩm nào!
                                    </td>
                                </tr>

                            <?php } ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
</div>

<?php include_once(__DIR__ . '/../../layout/footer.php'); ?>

<?php
mysqli_free_result($result);
?>
