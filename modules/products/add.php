
<?php
require_once(__DIR__ . '/../../includes/load.php');
page_require_level(1);

$categories = mysqli_query($con, "SELECT * FROM categories");

if (isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $quantity = (int)$_POST['quantity'];
    $buy_price = (float)$_POST['buy_price'];
    $sale_price = (float)$_POST['sale_price'];
    $categorie_id = (int)$_POST['categorie_id'];

    if ($name == '' || $quantity < 0 || $buy_price < 0 || $sale_price <= 0 || $categorie_id <= 0) {
        $error = "Vui lòng nhập đầy đủ và chính xác thông tin!";
    } else {
        $sql = "INSERT INTO products (name, quantity, buy_price, sale_price, categorie_id)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "siddi", $name, $quantity, $buy_price, $sale_price, $categorie_id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php?page=products");
            exit();
        } else {
            $error = "Không thể thêm sản phẩm. Tên sản phẩm có thể đã tồn tại!";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<?php include_once(__DIR__ . '/../../layout/header.php'); ?>
<?php include_once(__DIR__ . '/../../layout/sidebar.php'); ?>

<div class="main-content">

    <?php include_once(__DIR__ . '/../../layout/topbar.php'); ?>

    <div class="dashboard-heading">
        <h2>Thêm sản phẩm</h2>

        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Quản lý sản phẩm</span>
            <span>/</span>
            <span>Thêm sản phẩm</span>
        </div>
    </div>

    <div class="container-fluid p-4">

        <?php if (isset($error)) { ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <div class="card">
            <div class="card-body">

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Tên sản phẩm</label>
                        <input type="text" name="name" class="form-control"
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Danh mục</label>
                        <select name="categorie_id" class="form-select" required>
                            <option value="">-- Chọn danh mục --</option>

                            <?php while ($category = mysqli_fetch_assoc($categories)) { ?>
                                <option value="<?php echo $category['id']; ?>"
                                    <?php if (($_POST['categorie_id'] ?? '') == $category['id']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Giá mua</label>
                        <input type="number" name="buy_price" class="form-control"
                               min="0" step="0.01"
                               value="<?php echo htmlspecialchars($_POST['buy_price'] ?? ''); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Giá bán</label>
                        <input type="number" name="sale_price" class="form-control"
                               min="0.01" step="0.01"
                               value="<?php echo htmlspecialchars($_POST['sale_price'] ?? ''); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Số lượng tồn kho</label>
                        <input type="number" name="quantity" class="form-control"
                               min="0"
                               value="<?php echo htmlspecialchars($_POST['quantity'] ?? '0'); ?>"
                               required>
                    </div>

                    <button type="submit" name="add_product" class="btn btn-primary">
                        Lưu sản phẩm
                    </button>

                    <a href="index.php?page=products" class="btn btn-secondary">
                        Quay lại
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>

<?php include_once(__DIR__ . '/../../layout/footer.php'); ?>

<?php
if ($categories) {
    mysqli_free_result($categories);
}
?>
