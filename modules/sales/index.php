<?php
require_once(__DIR__ . '/../../includes/load.php');
page_require_level(1);

// Lấy danh sách đơn bán hàng kèm tên sản phẩm.
$sql = "SELECT sales.*, products.name AS product_name
        FROM sales
        LEFT JOIN products ON products.id = sales.product_id
        ORDER BY sales.id DESC";
$sales = mysqli_query($con, $sql);

$messages = [
    'added' => 'Thêm đơn bán hàng thành công.',
    'updated' => 'Cập nhật đơn bán hàng thành công.',
    'deleted' => 'Xóa đơn bán hàng thành công.',
    'not_found' => 'Không tìm thấy đơn bán hàng.'
];
$status = isset($_GET['status']) ? $_GET['status'] : '';
?>

 <?php include_once(__DIR__ . '/../../layout/header.php'); ?> 
<?php include_once(__DIR__ . '/../../layout/sidebar.php'); ?>

<div class="main-content">
    <?php include_once(__DIR__ . '/../../layout/topbar.php'); ?>

    <div class="dashboard-heading">
        <h2>Quản Lý Bán Hàng</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span><span>/</span><span>Danh sách đơn hàng</span>
        </div>
    </div>

    <?php if (isset($messages[$status])) { ?>
        <div class="alert <?php echo $status === 'not_found' ? 'alert-warning' : 'alert-success'; ?>">
            <?php echo $messages[$status]; ?>
        </div>
    <?php } ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Danh sách đơn bán hàng</h5>
            <a href="index.php?page=sale_add" class="btn btn-primary">+ Thêm đơn hàng</a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Mã đơn</th>
                            <th>Sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Đơn giá</th>
                            <th>Thành tiền</th>
                            <th>Khách hàng</th>
                            <th>Ngày bán</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($sales && mysqli_num_rows($sales) > 0) { ?>
                            <?php while ($sale = mysqli_fetch_assoc($sales)) { ?>
                                <tr>
                                    <td class="ps-3">#<?php echo $sale['id']; ?></td>
                                    <td><?php echo htmlspecialchars($sale['product_name'] ?: 'Sản phẩm đã xóa'); ?></td>
                                    <td><?php echo $sale['qty']; ?></td>
                                    <td><?php echo number_format($sale['price'], 0, ',', '.'); ?> đ</td>
                                    <td class="fw-semibold text-primary">
                                        <?php echo number_format($sale['qty'] * $sale['price'], 0, ',', '.'); ?> đ
                                    </td>
                                    <td><?php echo htmlspecialchars($sale['customer']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($sale['date'])); ?></td>
                                    <td class="text-center text-nowrap">
                                        <a href="index.php?page=sale_edit&id=<?php echo $sale['id']; ?>"
                                           class="btn btn-sm btn-warning">Sửa</a>

                                        <form method="post" action="index.php?page=sale_delete" class="d-inline"
                                              onsubmit="return confirm('Bạn có chắc muốn xóa đơn hàng này?');">
                                            <input type="hidden" name="id" value="<?php echo $sale['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Chưa có đơn bán hàng.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include_once(__DIR__ . '/../../layout/footer.php'); ?>
