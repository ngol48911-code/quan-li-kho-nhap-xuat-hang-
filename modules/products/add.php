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

<style>
/* Khu vực thêm sản phẩm */
.add-product-page {
    padding: 25px;
    width: 100%;
}

/* Khung form */
.add-product-card {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    max-width: 850px;
}

/* Khoảng cách giữa các trường */
.add-product-group {
    margin-bottom: 20px;
}

/* Nhãn */
.add-product-label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #333;
}

/* Ô nhập liệu và danh sách chọn */
.add-product-input,
.add-product-select {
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

.add-product-input:focus,
.add-product-select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

/* Khung xem trước ảnh */
.add-product-preview {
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

.add-product-preview img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

/* Thông báo lỗi */
.add-product-alert {
    padding: 13px 16px;
    margin-bottom: 20px;
    border-radius: 6px;
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fecaca;
    font-size: 14px;
}

/* Khu vực nút */
.add-product-actions {
    display: flex;
    gap: 10px;
    margin-top: 25px;
}

/* Nút lưu */
.add-product-btn {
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

.add-product-btn:hover {
    background: #1d4ed8;
    color: white;
}

/* Nút quay lại */
.add-product-back {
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

.add-product-back:hover {
    background: #4b5563;
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .add-product-page {
        padding: 15px;
    }

    .add-product-card {
        padding: 18px;
    }

    .add-product-actions {
        flex-wrap: wrap;
    }
}
</style>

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

    <div class="add-product-page">

        <?php if (isset($error)) { ?>
            <div class="add-product-alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <div class="add-product-card">

            <form method="POST">

                <!-- Tên sản phẩm -->
                <div class="add-product-group">
                    <label class="add-product-label">
                        Tên sản phẩm
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="add-product-input"
                        value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                        required>
                </div>

                <!-- Danh mục -->
                <div class="add-product-group">
                    <label class="add-product-label">
                        Danh mục
                    </label>

                    <select
                        name="categorie_id"
                        class="add-product-select"
                        required>

                        <option value="">-- Chọn danh mục --</option>

                        <?php while ($category = mysqli_fetch_assoc($categories)) { ?>
                            <option
                                value="<?php echo $category['id']; ?>"
                                <?php echo (($_POST['categorie_id'] ?? '') == $category['id']) ? 'selected' : ''; ?>>

                                <?php echo htmlspecialchars($category['name']); ?>

                            </option>
                        <?php } ?>

                    </select>
                </div>

                <!-- Ảnh sản phẩm -->
                <div class="add-product-group">
                    <label class="add-product-label">
                        Ảnh sản phẩm
                    </label>

                    <select
                        name="media_id"
                        id="media_id"
                        class="add-product-select"
                        required>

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

                    <div
                        id="preview_container"
                        class="add-product-preview"
                        style="display: none;">

                        <img
                            id="preview_image"
                            src=""
                            alt="Ảnh xem trước">

                    </div>
                </div>

                <!-- Giá mua -->
                <div class="add-product-group">
                    <label class="add-product-label">
                        Giá mua
                    </label>

                    <input
                        type="number"
                        name="buy_price"
                        class="add-product-input"
                        min="0"
                        step="0.01"
                        value="<?php echo htmlspecialchars($_POST['buy_price'] ?? ''); ?>"
                        required>
                </div>

                <!-- Giá bán -->
                <div class="add-product-group">
                    <label class="add-product-label">
                        Giá bán
                    </label>

                    <input
                        type="number"
                        name="sale_price"
                        class="add-product-input"
                        min="0.01"
                        step="0.01"
                        value="<?php echo htmlspecialchars($_POST['sale_price'] ?? ''); ?>"
                        required>
                </div>

                <!-- Số lượng -->
                <div class="add-product-group">
                    <label class="add-product-label">
                        Số lượng tồn kho
                    </label>

                    <input
                        type="number"
                        name="quantity"
                        class="add-product-input"
                        min="0"
                        value="<?php echo htmlspecialchars($_POST['quantity'] ?? '0'); ?>"
                        required>
                </div>

                <!-- Nút thao tác -->
                <div class="add-product-actions">

                    <button
                        type="submit"
                        name="add_product"
                        class="add-product-btn">

                        Lưu sản phẩm

                    </button>

                    <a
                        href="index.php?page=products"
                        class="add-product-back">

                        Quay lại

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
// Lấy phần tử chọn ảnh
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

// Hiển thị ảnh đã chọn khi tải trang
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
?>