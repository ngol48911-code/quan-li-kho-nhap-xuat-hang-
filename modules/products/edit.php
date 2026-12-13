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

<style>
/* Khu vực sửa sản phẩm */
.edit-product-page {
    padding: 25px;
    width: 100%;
}

/* Khung form */
.edit-product-card {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    max-width: 850px;
}

/* Các trường nhập liệu */
.edit-product-group {
    margin-bottom: 20px;
}

/* Nhãn */
.edit-product-label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #333;
}

/* Ô nhập và danh sách chọn */
.edit-product-input,
.edit-product-select {
    width: 100%;
    padding: 11px 13px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
    color: #333;
    background: #fff;
    outline: none;
    box-sizing: border-box;
    transition: 0.2s;
}

.edit-product-input:focus,
.edit-product-select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

/* Khung xem trước ảnh */
.edit-product-preview {
    margin-top: 15px;
    width: 160px;
    height: 160px;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 5px;
    background: #f9fafb;
    display: flex;
    justify-content: center;
    align-items: center;
}

.edit-product-preview img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

/* Thông báo lỗi */
.edit-product-alert {
    padding: 13px 16px;
    margin-bottom: 20px;
    border-radius: 6px;
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fecaca;
    font-size: 14px;
}

/* Khu vực nút */
.edit-product-actions {
    display: flex;
    gap: 10px;
    margin-top: 25px;
}

/* Nút cập nhật */
.edit-product-btn {
    display: inline-block;
    padding: 11px 20px;
    border: none;
    border-radius: 6px;
    background: #2563eb;
    color: white;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: 0.2s;
}

.edit-product-btn:hover {
    background: #1d4ed8;
    color: white;
}

/* Nút quay lại */
.edit-product-back {
    display: inline-block;
    padding: 11px 20px;
    border-radius: 6px;
    background: #6b7280;
    color: white;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s;
}

.edit-product-back:hover {
    background: #4b5563;
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .edit-product-page {
        padding: 15px;
    }

    .edit-product-card {
        padding: 18px;
    }

    .edit-product-actions {
        flex-wrap: wrap;
    }
}
</style>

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

    <div class="edit-product-page">

        <?php if (isset($error)) { ?>
            <div class="edit-product-alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <div class="edit-product-card">

            <form method="POST">

                <!-- Tên sản phẩm -->
                <div class="edit-product-group">
                    <label class="edit-product-label">
                        Tên sản phẩm
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="edit-product-input"
                        value="<?php echo htmlspecialchars($_POST['name'] ?? $product['name']); ?>"
                        required>
                </div>

                <!-- Danh mục -->
                <div class="edit-product-group">
                    <label class="edit-product-label">
                        Danh mục
                    </label>

                    <select
                        name="categorie_id"
                        class="edit-product-select"
                        required>

                        <option value="">-- Chọn danh mục --</option>

                        <?php while ($category = mysqli_fetch_assoc($categories)) { ?>

                            <?php
                            $selected = $_POST['categorie_id'] ?? $product['categorie_id'];
                            ?>

                            <option
                                value="<?php echo $category['id']; ?>"
                                <?php if ($selected == $category['id']) echo 'selected'; ?>>

                                <?php echo htmlspecialchars($category['name']); ?>

                            </option>

                        <?php } ?>

                    </select>
                </div>

                <!-- Ảnh sản phẩm -->
                <div class="edit-product-group">
                    <label class="edit-product-label">
                        Ảnh sản phẩm
                    </label>

                    <select
                        name="media_id"
                        id="media_id"
                        class="edit-product-select"
                        required>

                        <option value="">-- Chọn ảnh sản phẩm --</option>

                        <?php while ($media = mysqli_fetch_assoc($medias)) { ?>

                            <?php
                            $selected_media = $_POST['media_id'] ?? $product['media_id'];
                            ?>

                            <option
                                value="<?php echo $media['id']; ?>"
                                data-image="/quan-li-kho-nhap-xuat-hang-/uploads/products/<?php echo rawurlencode($media['file_name']); ?>"
                                <?php if ($selected_media == $media['id']) echo 'selected'; ?>>

                                <?php echo htmlspecialchars($media['file_name']); ?>

                            </option>

                        <?php } ?>

                    </select>

                    <div
                        id="preview_container"
                        class="edit-product-preview"
                        style="display: none;">

                        <img
                            id="preview_image"
                            src=""
                            alt="Ảnh sản phẩm">

                    </div>
                </div>

                <!-- Giá mua -->
                <div class="edit-product-group">
                    <label class="edit-product-label">
                        Giá mua
                    </label>

                    <input
                        type="number"
                        name="buy_price"
                        class="edit-product-input"
                        min="0"
                        step="0.01"
                        value="<?php echo htmlspecialchars($_POST['buy_price'] ?? $product['buy_price']); ?>"
                        required>
                </div>

                <!-- Giá bán -->
                <div class="edit-product-group">
                    <label class="edit-product-label">
                        Giá bán
                    </label>

                    <input
                        type="number"
                        name="sale_price"
                        class="edit-product-input"
                        min="0.01"
                        step="0.01"
                        value="<?php echo htmlspecialchars($_POST['sale_price'] ?? $product['sale_price']); ?>"
                        required>
                </div>

                <!-- Số lượng -->
                <div class="edit-product-group">
                    <label class="edit-product-label">
                        Số lượng tồn kho
                    </label>

                    <input
                        type="number"
                        name="quantity"
                        class="edit-product-input"
                        min="0"
                        value="<?php echo htmlspecialchars($_POST['quantity'] ?? $product['quantity']); ?>"
                        required>
                </div>

                <!-- Nút thao tác -->
                <div class="edit-product-actions">

                    <button
                        type="submit"
                        name="edit_product"
                        class="edit-product-btn">

                        Cập nhật

                    </button>

                    <a
                        href="index.php?page=products"
                        class="edit-product-back">

                        Quay lại

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
// Lấy các phần tử cần thiết
const mediaSelect = document.getElementById('media_id');
const previewImage = document.getElementById('preview_image');
const previewContainer = document.getElementById('preview_container');

// Thay đổi ảnh xem trước khi chọn ảnh
mediaSelect.addEventListener('change', function () {

    const selectedOption = this.options[this.selectedIndex];
    const image = selectedOption.getAttribute('data-image');

    if (image) {
        previewImage.src = image;
        previewContainer.style.display = 'flex';
    } else {
        previewImage.src = '';
        previewContainer.style.display = 'none';
    }

});

// Hiển thị ảnh hiện tại khi mở trang
mediaSelect.dispatchEvent(new Event('change'));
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