<?php
// Lấy dữ liệu thật từ database, chỉ hiển thị 5 dòng gần nhất.
$products = mysqli_query($con, "SELECT name, sale_price, quantity
                                FROM products
                                ORDER BY id DESC
                                LIMIT 5");

$recent_sales = mysqli_query($con, "SELECT sales.id, sales.date, products.name AS product_name
                                    FROM sales
                                    LEFT JOIN products ON products.id = sales.product_id
                                    ORDER BY sales.date DESC, sales.id DESC
                                    LIMIT 5");
?>

<!-- BẢNG SẢN PHẨM VÀ ĐƠN HÀNG GẦN ĐÂY -->
<div class="dashboard-tables">
    <div class="table-box">
        <div class="table-header">
            <h3>📦 Sản phẩm</h3>
        </div>
        <div class="table-responsive">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($products && mysqli_num_rows($products) > 0) { ?>
                        <?php while ($product = mysqli_fetch_assoc($products)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo number_format($product['sale_price'], 0, ',', '.'); ?> đ</td>
                                <td><?php echo $product['quantity']; ?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="3" class="empty-data">Chưa có sản phẩm</td>
                        </tr>
                    <?php } ?>
                </tbody>

            </table>
        </div>

    </div>
    <div class="table-box">
        <div class="table-header">
            <h3>🛒 Đơn hàng gần đây</h3>
        </div>
        <div class="table-responsive">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Sản phẩm</th>
                        <th>Ngày</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recent_sales && mysqli_num_rows($recent_sales) > 0) { ?>
                        <?php while ($sale = mysqli_fetch_assoc($recent_sales)) { ?>
                            <tr>
                                <td>#<?php echo $sale['id']; ?></td>
                                <td><?php echo htmlspecialchars($sale['product_name'] ?: 'Sản phẩm đã xóa'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($sale['date'])); ?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="3" class="empty-data">Chưa có đơn hàng</td>
                        </tr>
                    <?php } ?>
                </tbody>

            </table>
        </div>
    </div>
</div>
