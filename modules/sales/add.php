<?php
require_once(__DIR__ . '/../../includes/load.php');
page_require_level(1);

$error = '';
$product_id = '';
$qty = 1;
$price = '';
$customer = 'Khách lẻ';
$date = date('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
    $qty = isset($_POST['qty']) ? (int) $_POST['qty'] : 0;
    $price = isset($_POST['price']) ? trim($_POST['price']) : '';
    $customer = isset($_POST['customer']) ? trim($_POST['customer']) : '';
    $date = isset($_POST['date']) ? trim($_POST['date']) : '';

    // Kiểm tra dữ liệu trước khi thêm.
    $valid_date = DateTime::createFromFormat('Y-m-d', $date);
    $product_check = mysqli_prepare($con, "SELECT id FROM products WHERE id = ?");
    mysqli_stmt_bind_param($product_check, 'i', $product_id);
    mysqli_stmt_execute($product_check);
    mysqli_stmt_store_result($product_check);

    if ($product_id <= 0 || mysqli_stmt_num_rows($product_check) === 0) {
        $error = 'Vui lòng chọn sản phẩm hợp lệ.';
    } elseif ($qty <= 0) {
        $error = 'Số lượng phải lớn hơn 0.';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'Đơn giá phải là số lớn hơn 0.';
    } elseif ($customer === '') {
        $error = 'Vui lòng nhập tên khách hàng.';
    } elseif (!$valid_date || $valid_date->format('Y-m-d') !== $date) {
        $error = 'Ngày bán không hợp lệ.';
    } else {
        $sql = "INSERT INTO sales (product_id, qty, price, customer, date) VALUES (?, ?, ?, ?, ?)";
        $statement = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($statement, 'iidss', $product_id, $qty, $price, $customer, $date);

        if (mysqli_stmt_execute($statement)) {
            header('Location: index.php?page=sales&status=added');
            exit();
        }
        $error = 'Không thể thêm đơn hàng. Vui lòng thử lại.';
    }
}

$products = mysqli_query($con, "SELECT id, name, sale_price FROM products ORDER BY name");
?>

<?php include_once(__DIR__ . '/../../layout/header.php'); ?>
<?php include_once(__DIR__ . '/../../layout/sidebar.php'); ?>

<div class="main-content">
    <?php include_once(__DIR__ . '/../../layout/topbar.php'); ?>

    <div class="dashboard-heading">
        <h2>Thêm Đơn Bán Hàng</h2>
        <div class="breadcrumb">
            <span>Quản lý bán hàng</span><span>/</span><span>Thêm mới</span>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <?php if ($error !== '') { ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php } ?>

            <form method="post" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Sản phẩm <span class="text-danger">*</span></label>
                    <select name="product_id" id="product_id" class="form-select" required>
                        <option value="">-- Chọn sản phẩm --</option>
                        <?php while ($product = mysqli_fetch_assoc($products)) { ?>
                            <option value="<?php echo $product['id']; ?>"
                                    data-price="<?php echo $product['sale_price']; ?>"
                                    <?php echo $product_id == $product['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($product['name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Số lượng <span class="text-danger">*</span></label>
                    <input type="number" name="qty" class="form-control" min="1"
                           value="<?php echo htmlspecialchars($qty); ?>" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Ngày bán <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control"
                           value="<?php echo htmlspecialchars($date); ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Khách hàng <span class="text-danger">*</span></label>
                    <input type="text" name="customer" class="form-control" maxlength="255"
                           value="<?php echo htmlspecialchars($customer); ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Đơn giá (VNĐ) <span class="text-danger">*</span></label>
                    <input type="number" name="price" id="price" class="form-control" min="1" step="1"
                           value="<?php echo htmlspecialchars($price); ?>" required>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Lưu đơn hàng</button>
                    <a href="index.php?page=sales" class="btn btn-secondary">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Tự điền giá bán tham khảo khi chọn sản phẩm.
document.getElementById('product_id').addEventListener('change', function () {
    var option = this.options[this.selectedIndex];
    if (option.dataset.price) {
        document.getElementById('price').value = Math.round(option.dataset.price);
    }
});
</script>

<?php include_once(__DIR__ . '/../../layout/footer.php'); ?>
