<?php
require_once(__DIR__ . '/../../includes/load.php');
page_require_level(1);

// Lấy sản phẩm, danh mục và ảnh tương ứng
$sql = "SELECT products.*,
               categories.name AS category_name,
               media.file_name
        FROM products
        LEFT JOIN categories
            ON products.categorie_id = categories.id
        LEFT JOIN media
            ON products.media_id = media.id
        ORDER BY products.id DESC";

$result = mysqli_query($con, $sql);

if (!$result) {
    die("Lỗi truy vấn: " . mysqli_error($con));
}
?>

<?php include_once(__DIR__ . '/../../layout/header.php'); ?>
<?php include_once(__DIR__ . '/../../layout/sidebar.php'); ?>

<style>
/* Khu vực quản lý sản phẩm */
.product-page {
    padding: 25px;
    width: 100%;
}

/* Tiêu đề danh sách */
.product-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 15px;
}

.product-header h3 {
    font-size: 22px;
    margin: 0;
    color: #333;
}

/* Nút thêm sản phẩm */
.product-btn-add {
    display: inline-block;
    padding: 10px 18px;
    background-color: #2563eb;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    transition: 0.2s;
}

.product-btn-add:hover {
    background-color: #1d4ed8;
    color: white;
}

/* Khung bảng */
.product-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    width: 100%;
}

/* Cuộn ngang khi màn hình nhỏ */
.product-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

/* Bảng sản phẩm */
.product-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}

.product-table th,
.product-table td {
    padding: 13px 12px;
    border: 1px solid #e5e7eb;
    text-align: center;
    font-size: 14px;
}

.product-table th {
    background-color: #f3f4f6;
    color: #333;
    font-weight: 600;
}

.product-table tbody tr:hover {
    background-color: #f9fafb;
}

/* Ảnh sản phẩm */
.product-image {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 6px;
}

/* Trạng thái */
.product-status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.product-out {
    background-color: #fee2e2;
    color: #dc2626;
}

.product-in {
    background-color: #dcfce7;
    color: #15803d;
}

/* Nút thao tác */
.product-action {
    display: inline-block;
    padding: 7px 12px;
    margin: 2px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    color: white;
    transition: 0.2s;
}

.product-btn-edit {
    background-color: #f59e0b;
}

.product-btn-edit:hover {
    background-color: #d97706;
    color: white;
}

.product-btn-delete {
    background-color: #dc2626;
}

.product-btn-delete:hover {
    background-color: #b91c1c;
    color: white;
}

/* Khi chưa có sản phẩm */
.product-empty {
    padding: 25px;
    text-align: center !important;
    color: #777;
}

/* Responsive */
@media (max-width: 768px) {
    .product-page {
        padding: 15px;
    }

    .product-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .product-card {
        padding: 12px;
    }
}
</style>

<div class="main-content">

    <?php include_once(__DIR__ . '/../../layout/topbar.php'); ?>

    <div class="dashboard-heading">
        <h2>Quản lý sản phẩm</h2>

        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Quản lý sản phẩm</span>
        </div>
    </div>

    <div class="product-page">

        <div class="product-header">
            <h3>Danh sách sản phẩm</h3>

            <a href="index.php?page=add_product"
               class="product-btn-add">
                + Thêm sản phẩm
            </a>
        </div>

        <div class="product-card">

            <div class="product-table-wrapper">

                <table class="product-table">

                    <thead>
                        <tr>
                            <th>Mã SP</th>
                            <th>Ảnh</th>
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
                                    <td>
                                        <?php echo $product['id']; ?>
                                    </td>

                                    <td>
                                        <img
                                            class="product-image"
                                            src="/quan-li-kho-nhap-xuat-hang-/uploads/products/<?php echo htmlspecialchars($product['file_name'] ?: 'no_image.jpg'); ?>"
                                            alt="Ảnh sản phẩm">
                                    </td>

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

                                    <td>
                                        <?php echo $product['quantity']; ?>
                                    </td>

                                    <td>
                                        <?php if ($product['quantity'] <= 0) { ?>

                                            <span class="product-status product-out">
                                                Hết hàng
                                            </span>

                                        <?php } else { ?>

                                            <span class="product-status product-in">
                                                Còn hàng
                                            </span>

                                        <?php } ?>
                                    </td>

                                    <td>
                                        <a href="index.php?page=edit_product&id=<?php echo $product['id']; ?>"
                                           class="product-action product-btn-edit">
                                            Sửa
                                        </a>

                                        <a href="index.php?page=delete_product&id=<?php echo $product['id']; ?>"
                                           class="product-action product-btn-delete"
                                           onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này không?')">
                                            Xóa
                                        </a>
                                    </td>
                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="9" class="product-empty">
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

<?php include_once(__DIR__ . '/../../layout/footer.php'); ?>

<?php
mysqli_free_result($result);
?>