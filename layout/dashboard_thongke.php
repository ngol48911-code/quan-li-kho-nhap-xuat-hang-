<?php
$result_users = mysqli_query($con, "SELECT COUNT(*) AS total FROM users");
$total_users = $result_users ? mysqli_fetch_assoc($result_users)['total'] : 0;

// Số danh mục
$result_categories = mysqli_query($con, "SELECT COUNT(*) AS total FROM categories");
$total_categories = $result_categories ? mysqli_fetch_assoc($result_categories)['total'] : 0;

// Số sản phẩm
$result_products = mysqli_query($con, "SELECT COUNT(*) AS total FROM products");
$total_products = $result_products ? mysqli_fetch_assoc($result_products)['total'] : 0;

// Số đơn hàng
$result_orders = mysqli_query($con, "SELECT COUNT(*) AS total FROM sales");
$total_orders = $result_orders ? mysqli_fetch_assoc($result_orders)['total'] : 0;
?>
<div class="dashboard-stats">
  <div class="stat-card stat-users">
    <div class="stat-icon">👥</div>

    <div class="stat-info">
      <h3><?php echo $total_users; ?></h3>
      <p>NGƯỜI DÙNG</p>
    </div>
  </div>

  <div class="stat-card stat-categories">
    <div class="stat-icon">🏷️</div>

    <div class="stat-info">
      <h3><?php echo $total_categories; ?></h3>
      <p>DANH MỤC</p>
    </div>
  </div>

  <div class="stat-card stat-products">
    <div class="stat-icon">📦</div>

    <div class="stat-info">
      <h3><?php echo $total_products; ?></h3>
      <p>SẢN PHẨM</p>
    </div>
  </div>

  <div class="stat-card stat-orders">
    <div class="stat-icon">🛒</div>

    <div class="stat-info">
      <h3><?php echo $total_orders; ?></h3>
      <p>ĐƠN HÀNG</p>
    </div>
  </div>
</div>
