
<?php
require_once(__DIR__ . '/../../includes/load.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
// Số người dùng
?>

<?php include_once(__DIR__ . '/../../layout/header.php'); ?>
<?php include_once(__DIR__ . '/../../layout/sidebar.php'); ?>

<div class="main-content">

    <!-- TOPBAR -->
    <?php include_once(__DIR__ . '/../../layout/topbar.php'); ?>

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
    <?php include_once(__DIR__ . '/../../layout/dashboard_intro.php'); ?>

    <!-- STATISTICS -->
    <?php include_once(__DIR__ . '/../../layout/dashboard_thongke.php'); ?>
    <!-- TABLE SECTION -->
    <?php include_once(__DIR__ . '/../../layout/dashboard_tables.php'); ?>

</div>
<?php include_once(__DIR__ . '/../../layout/footer.php'); ?>
