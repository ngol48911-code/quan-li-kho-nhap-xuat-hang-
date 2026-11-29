<?php
require_once('../../includes/load.php');
page_require_level(1);

// Đếm tổng sản phẩm
$sql = "SELECT COUNT(*) AS tong FROM products";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
$tong_san_pham = $row['tong'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <h1 class="mb-4">DASHBOARD</h1>

    <div class="row">

        <!-- Tổng sản phẩm -->
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Tổng sản phẩm</h5>
                    <h2><?php echo $tong_san_pham; ?></h2>
                </div>
            </div>
        </div>

        <!-- Danh mục -->
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Danh mục</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>

        <!-- Phiếu nhập -->
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h5>Phiếu nhập</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>

        <!-- Phiếu xuất -->
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5>Phiếu xuất</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>