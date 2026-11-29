<?php
require_once(__DIR__ . '/../../includes/load.php');
page_require_level(1);
?>

<?php include_once(__DIR__ . '/../../layout/header.php'); ?>
<?php include_once(__DIR__ . '/../../layout/sidebar.php'); ?>

<div class="main-content">

    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-left">
            <h5>Dashboard</h5>
            <p>Chào mừng bạn đến với hệ thống quản lý kho hàng</p>
        </div>

        <div class="topbar-right">
            <span><?php echo date('d/m/Y'); ?></span>
            <span class="user-name">
                <?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'Admin'; ?>
            </span>
        </div>
    </div>

    <!-- Dashboard Introduction -->
    <div class="dashboard-intro">

        <h1>Chào mừng đến với hệ thống quản lý kho hàng!</h1>

        <p>
            Hệ thống giúp bạn quản lý sản phẩm, danh mục hàng hóa,
            nhập xuất kho và theo dõi hoạt động kho hàng một cách thuận tiện.
        </p>

    </div>

</div>

<?php include_once(__DIR__ . '/../../layout/footer.php'); ?>