<?php
// Đếm số người dùng
$result_users = mysqli_query($con, "SELECT COUNT(*) AS total FROM users");
$total_users = $result_users ? mysqli_fetch_assoc($result_users)['total'] : 0;

// Đếm số danh mục
$result_categories = mysqli_query($con, "SELECT COUNT(*) AS total FROM categories");
$total_categories = $result_categories ? mysqli_fetch_assoc($result_categories)['total'] : 0;

// Đếm số sản phẩm
$result_products = mysqli_query($con, "SELECT COUNT(*) AS total FROM products");
$total_products = $result_products ? mysqli_fetch_assoc($result_products)['total'] : 0;

// Đếm số đơn hàng
$result_orders = mysqli_query($con, "SELECT COUNT(*) AS total FROM sales");
$total_orders = $result_orders ? mysqli_fetch_assoc($result_orders)['total'] : 0;
?>

<style>
    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 30px;
        margin: 25px 20px 35px;
    }

    .stat-card {
        display: flex;
        align-items: stretch;
        min-height: 180px;
        background: #ffffff;
        border: 1px solid #d9e1ec;
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 7px 18px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 35%;
        min-width: 100px;
        font-size: 42px;
    }

    .stat-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-end;
        padding: 20px 25px;
    }

    .stat-info h3 {
        margin: 0 0 8px;
        color: #243b5a;
        font-size: 42px;
        font-weight: 700;
    }

    .stat-info p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
        font-weight: 500;
    }

    /* Màu sắc từng thẻ */
    .stat-users .stat-icon {
        background-color: #27ae60;
    }

    .stat-categories .stat-icon {
        background-color: #e74c3c;
    }

    .stat-products .stat-icon {
        background-color: #3498db;
    }

    .stat-orders .stat-icon {
        background-color: #f39c12;
    }

    /* Responsive cho màn hình nhỏ */
    @media (max-width: 1100px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .dashboard-stats {
            grid-template-columns: 1fr;
            gap: 15px;
            margin: 15px 10px;
        }

        .stat-card {
            min-height: 130px;
        }

        .stat-info h3 {
            font-size: 32px;
        }
    }
</style>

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