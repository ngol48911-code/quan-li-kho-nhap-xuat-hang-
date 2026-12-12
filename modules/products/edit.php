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

// Lấy danh sách danh mục và ảnh
$categories = mysqli_query($con, "SELECT * FROM categories");
$medias = mysqli_query($con, "SELECT * FROM media ORDER BY id DESC");

// Cập nhật sản phẩm
if (isset($_POST['edit_product'])) {
    $name = trim($_POST['name']);
    $quantity = (int)$_POST['quantity'];
    $buy_price = (float)$_POST['buy_price'];
    $sale_price = (float)$_POST['sale_price'];
    $categorie_id = (int)$_POST['categorie_id'];
    $media_id = (int)$_POST['media_id'];

    if (
        $name == '' ||
        $quantity < 0 ||
        $buy_price < 0 ||
        $sale_price <= 0 ||
        $categorie_id <= 0 ||
        $media_id <= 0
    ) {
        $error = "Vui lòng nhập đầy đủ và chính xác thông tin!";
    } else {
        $sql = "UPDATE products
                SET name = ?, quantity = ?, buy_price = ?,
                    sale_price = ?, categorie_id = ?, media_id = ?
                WHERE id = ?";

        $stmt_update = mysqli_prepare($con, $sql);

        mysqli_stmt_bind_param(
            $stmt_update,
            "siddiii",
            $name,
            $quantity,
            $buy_price,
            $sale_price,
            $categorie_id,
            $media_id,
            $id
        );

        if (mysqli_stmt_execute($stmt_update)) {
            mysqli_stmt_close($stmt_update);
            header("Location: index.php?page=products");
            exit();
        } else {
            $error = "Không thể cập nhật sản phẩm. Tên sản phẩm có thể đã tồn tại!";
        }

        mysqli_stmt_close($stmt_update);
    }
}
?>

<?php include_once(__DIR__ . '/../../layout/header.php'); ?>
<?php include_once(__DIR__ . '/../../layout/sidebar.php'); ?>

<div class="main-content">

    <?php include_once(__DIR__ . '/../../layout/topbar.php'); ?>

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

                    <!-- Chọn ảnh sản phẩm -->
                    <div class="mb-3">
                        <label class="form-label">Ảnh sản phẩm</label>

                        <select name="media_id" id="media_id" class="form-select" required>
                            <option value="">-- Chọn ảnh sản phẩm --</option>

                            <?php while ($media = mysqli_fetch_assoc($medias)) { ?>
                                <?php
                                $selected_media = $_POST['media_id'] ?? $product['media_id'];
                                ?>

                                <option value="<?php echo $media['id']; ?>"
                                    data-image="/quan-li-kho-nhap-xuat-hang-/uploads/products/<?php echo rawurlencode($media['file_name']); ?>"
                                    <?php if ($selected_media == $media['id']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($media['file_name']); ?>
                                </option>
                            <?php } ?>
                        </select>

                        <div style="margin-top: 15px;">
                            <img id="preview_image"
                                 src=""
                                 alt="Ảnh sản phẩm"
                                 style="display:none; width:150px; height:150px; object-fit:contain; border:1px solid #ddd; padding:5px;">
                        </div>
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

<script>
document.getElementById('media_id').addEventListener('change', function () {
    const selectedOption = this.options[this.selectedIndex];
    const image = selectedOption.getAttribute('data-image');
    const preview = document.getElementById('preview_image');

    if (image) {
        preview.src = image;
        preview.style.display = 'block';
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
});

// Hiển thị ảnh hiện tại khi mở trang
document.getElementById('media_id').dispatchEvent(new Event('change'));
</script>

<?php include_once(__DIR__ . '/../../layout/footer.php'); ?>

<?php
if ($categories) {
    mysqli_free_result($categories);
}

if ($medias) {
    mysqli_free_result($medias);
}

mysqli_stmt_close($stmt);
?>