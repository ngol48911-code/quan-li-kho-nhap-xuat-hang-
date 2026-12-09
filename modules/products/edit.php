
<?php
require_once(__DIR__ . '/../../includes/load.php');
page_require_level(1);

// Lấy mã sản phẩm
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php?page=products");
    exit();
}

// Lấy thông tin sản phẩm
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Không tìm thấy sản phẩm!");
}

// Cập nhật sản phẩm
if (isset($_POST['edit_product'])) {
    $name = trim($_POST['name']);
    $quantity = (int)$_POST['quantity'];
    $buy_price = (float)$_POST['buy_price'];
    $sale_price = (float)$_POST['sale_price'];
    $categorie_id = (int)$_POST['categorie_id'];

    if ($name == '' || $quantity < 0 || $buy_price < 0 || $sale_price <= 0 || $categorie_id <= 0) {
        $error = "Vui lòng nhập đầy đủ và chính xác thông tin!";
    } else {
        $sql = "UPDATE products
                SET name = ?, quantity = ?, buy_price = ?,
                    sale_price = ?, categorie_id = ?
                WHERE id = ?";

        $stmt_update = mysqli_prepare($con, $sql);

        mysqli_stmt_bind_param(
            $stmt_update,
            "siddii",
            $name,
            $quantity,
            $buy_price,
            $sale_price,
            $categorie_id,
            $id
        );

        if (mysqli_stmt_execute($stmt_update)) {
            header("Location: index.php?page=products");
            exit();
        } else {
            $error = "Không thể cập nhật sản phẩm. Tên sản phẩm có thể đã tồn tại!";
        }

        mysqli_stmt_close($stmt_update);
    }
}

// Lấy danh sách danh mục
$categories = mysqli_query($con, "SELECT * FROM categories");
?>

<?php include_once(__DIR__ . '/../../layout/header.php'); ?>
<?php include_once(__DIR__ . '/../../layout/sidebar.php'); ?>

<div class="main-content">

    <!-- TOPBAR -->
    <?php include_once(__DIR__ . '/../../layout/topbar.php'); ?>

    <!-- PAGE TITLE -->
    <div class="dashboard-heading">
        <h2>Sửa sản phẩm</h2>

        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Quản lý sản phẩm</span>
            <span>/</span>
            <span>Sửa sản phẩm</span>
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
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="<?php echo htmlspecialchars($_POST['name'] ?? $product['name']); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Danh mục</label>

                        <select name="categorie_id" class="form-select" required>
                            <option value="">-- Chọn danh mục --</option>

                            <?php while ($category = mysqli_fetch_assoc($categories)) { ?>
                                <?php
                                $selected = $_POST['categorie_id'] ?? $product['categorie_id'];
                                ?>

                                <option value="<?php echo $category['id']; ?>"
                                    <?php if ($selected == $category['id']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Giá mua</label>
                        <input type="number"
                               name="buy_price"
                               class="form-control"
                               min="0"
                               step="0.01"
                               value="<?php echo htmlspecialchars($_POST['buy_price'] ?? $product['buy_price']); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Giá bán</label>
                        <input type="number"
                               name="sale_price"
                               class="form-control"
                               min="0.01"
                               step="0.01"
                               value="<?php echo htmlspecialchars($_POST['sale_price'] ?? $product['sale_price']); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Số lượng tồn kho</label>
                        <input type="number"
                               name="quantity"
                               class="form-control"
                               min="0"
                               value="<?php echo htmlspecialchars($_POST['quantity'] ?? $product['quantity']); ?>"
                               required>
                    </div>

                    <button type="submit" name="edit_product" class="btn btn-primary">
                        Cập nhật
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
mysqli_free_result($categories);
mysqli_stmt_close($stmt);
?>
