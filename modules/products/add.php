<?php
require_once(__DIR__ . '/../../includes/load.php');
page_require_level(1);

// Lấy danh mục và danh sách ảnh
$categories = mysqli_query($con, "SELECT * FROM categories");
$medias = mysqli_query($con, "SELECT * FROM media ORDER BY id DESC");

if (isset($_POST['add_product'])) {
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
        // Kiểm tra ảnh có tồn tại trong thư viện không
        $check_media = mysqli_prepare($con, "SELECT id FROM media WHERE id = ?");
        mysqli_stmt_bind_param($check_media, "i", $media_id);
        mysqli_stmt_execute($check_media);
        $media_result = mysqli_stmt_get_result($check_media);

        if (mysqli_num_rows($media_result) == 0) {
            $error = "Ảnh sản phẩm không tồn tại trong thư viện!";
        } else {
            $sql = "INSERT INTO products
                    (name, quantity, buy_price, sale_price, categorie_id, media_id)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($con, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "siddii",
                $name,
                $quantity,
                $buy_price,
                $sale_price,
                $categorie_id,
                $media_id
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_stmt_close($check_media);
                header("Location: index.php?page=products");
                exit();
            } else {
                $error = "Không thể thêm sản phẩm. Tên sản phẩm có thể đã tồn tại!";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check_media);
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
                                    <?php echo (($_POST['categorie_id'] ?? '') == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ảnh sản phẩm</label>

                        <select name="media_id" id="media_id" class="form-select" required>
                            <option value="">-- Chọn ảnh sản phẩm --</option>

                            <?php while ($media = mysqli_fetch_assoc($medias)) { ?>
                                <option
                                    value="<?php echo $media['id']; ?>"
                                    data-image="/quan-li-kho-nhap-xuat-hang-/uploads/products/<?php echo rawurlencode($media['file_name']); ?>"
                                    <?php echo (($_POST['media_id'] ?? '') == $media['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($media['file_name']); ?>
                                </option>
                            <?php } ?>
                        </select>

                        <div style="margin-top: 15px;">
                            <img id="preview_image"
                                 src=""
                                 alt="Ảnh xem trước"
                                 style="display:none; width:150px; height:150px; object-fit:contain; border:1px solid #ddd; padding:5px;">
                        </div>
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

// Hiển thị ảnh đã chọn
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
?>