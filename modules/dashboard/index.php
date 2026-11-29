<?php
require_once(__DIR__ . '/../../includes/load.php');
page_require_level(1);

// ==========================
// THỐNG KÊ
// ==========================

// Số người dùng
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

<?php include_once(__DIR__ . '/../../layout/header.php'); ?>
<?php include_once(__DIR__ . '/../../layout/sidebar.php'); ?>

<div class="main-content">

    <!-- TOPBAR -->
    <div class="topbar">

        <div class="topbar-left">

            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" placeholder="Tìm kiếm sản phẩm, đơn hàng...">
            </div>

            <div class="date-box">
                <span>📅</span>
                <span>Hôm nay: <?php echo date('d/m/Y'); ?></span>
            </div>

        </div>

        <div class="topbar-right">
            <div class="user-name">
                <?php
                echo isset($_SESSION['name'])
                    ? htmlspecialchars($_SESSION['name'])
                    : 'Admin User';
                ?>
            </div>
        </div>

    </div>

    <!-- PAGE TITLE -->
    <div class="dashboard-heading">
        <h2>Bảng Điều Khiển</h2>

        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Bảng điều khiển</span>
        </div>
    </div>

    <!-- DASHBOARD INTRO -->
    <div class="dashboard-intro">

        <h2>
            <span class="intro-icon">📦</span>
            Hệ thống Quản lý Kho hàng Lộc Phụ Hồ
        </h2>

        <p>
            Theo dõi số lượng hàng hóa tồn kho, sản phẩm bán chạy nhất
            và danh sách các giao dịch đơn hàng gần đây.
        </p>

    </div>

    <!-- STATISTICS -->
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

    <!-- TABLE SECTION -->
    <div class="dashboard-tables">

        <!-- PRODUCTS -->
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
                        <tr>
                            <td colspan="3" class="empty-data">
                                Chưa tích hợp dữ liệu sản phẩm
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>

        <!-- ORDERS -->
        <div class="table-box">

            <div class="table-header">
                <h3>🛒 Đơn hàng gần đây</h3>
            </div>

            <div class="table-responsive">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td colspan="3" class="empty-data">
                                Chưa tích hợp dữ liệu đơn hàng
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>

    </div>

</div>

<?php include_once(__DIR__ . '/../../layout/footer.php'); ?>