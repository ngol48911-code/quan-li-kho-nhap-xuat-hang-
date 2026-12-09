<?php
require_once(__DIR__ . '/../../includes/load.php');
page_require_level(1);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($con, $sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Không tìm thấy sản phẩm!");
}

$categories = mysqli_query($con, "SELECT * FROM categories");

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

        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "siddii",
            $name,
            $quantity,
            $buy_price,
            $sale_price,
            $categorie_id,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?page=products");
            exit();
        } else {
            $error = "Không thể cập nhật sản phẩm. Tên sản phẩm có thể đã tồn tại!";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<div class="main-content">
    <div class="container-fluid p-4">

        <h2 class="mb-4">Sửa sản phẩm</h2>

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
                               value="<?php echo htmlspecialchars($_POST['name'] ?? $product['name']); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Danh mục</label>
                        <select name="categorie_id" class="form-select" required>
                            <?php while ($category = mysqli_fetch_assoc($categories)) { ?>
                                <option value="<?php echo $category['id']; ?>"
                                    <?php
                                    $selected = $_POST['categorie_id'] ?? $product['categorie_id'];
                                    if ($selected == $category['id']) echo 'selected';
                                    ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Giá mua</label>
                        <input type="number" name="buy_price" class="form-control"
                               min="0" step="0.01"
                               value="<?php echo $_POST['buy_price'] ?? $product['buy_price']; ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Giá bán</label>
                        <input type="number" name="sale_price" class="form-control"
                               min="0.01" step="0.01"
                               value="<?php echo $_POST['sale_price'] ?? $product['sale_price']; ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Số lượng tồn kho</label>
                        <input type="number" name="quantity" class="form-control"
                               min="0"
                               value="<?php echo $_POST['quantity'] ?? $product['quantity']; ?>"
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

<?php
mysqli_free_result($categories);
mysqli_free_result($result);
?>
