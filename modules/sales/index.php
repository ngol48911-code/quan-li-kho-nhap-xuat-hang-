<?php
require_once(__DIR__ . '/../../includes/load.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
if ($_SESSION['user_level'] != 1 && $_SESSION['user_level'] != 3) {
    header("Location: index.php?page=dashboard");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        h2{
            color: #333;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .tieude{
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #cccccc;
        }

        .duongdan{
            color: #6c757d;
        }

        .bang-don-hang{
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: white;
        }

        .bang-don-hang th,
        .bang-don-hang td{
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        .bang-don-hang th{
            background: #f2f2f2;
        }

        .them{
            display: inline-block;
            padding: 8px 12px;
            border: 1px solid #1677ff;
            background-color: #1677ff;
            border-radius: 10px;
            text-decoration: none;
            color: white;
        }

        .sua,
        .xoa{
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
        }

        .sua{
            color: black;
            border-radius: 10px;
            background-color: yellow;
        }

        .xoa{
            color: white;
            border-radius: 10px;
            background-color: red;

        }
    </style>
</head>
<body>
    <?php include_once(__DIR__ . '/../../layout/header.php'); ?>
    <?php include_once(__DIR__ . '/../../layout/sidebar.php'); ?>
    <div class="main-content">
        <header>
        <!-- TOPBAR -->
        <?php include_once(__DIR__ . '/../../layout/topbar.php'); ?>
        <!-- PAGE TITLE -->
        <div class="tieude">
            <h2>Danh Sách Đơn Hàng</h2>
            <div class="duongdan">
                <span>Trang chủ</span>
                <span>/</span>
                <span>Danh Sách Đơn Hàng</span>
            </div>
        </div>
        </header>

        <main>
        <a class="them" href="index.php?page=sale_add">Thêm đơn hàng</a>

        <table class="bang-don-hang">
            <tr>
                <th>Mã đơn</th>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
                <th>Khách hàng</th>
                <th>Ngày bán</th>
                <th>Thao tác</th>
            </tr>
            <?php
            $sql = "SELECT sales.*, products.name
                    FROM sales
                    JOIN products ON sales.product_id = products.id";
            $result = mysqli_query($con, $sql);

            while ($row = mysqli_fetch_array($result)) {
            ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['qty']; ?></td>
                    <td><?php echo number_format($row['price']); ?> đ</td>
                    <td><?php echo number_format($row['qty'] * $row['price']); ?> đ</td>
                    <td><?php echo $row['customer']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td>
                        <a class="sua" href="index.php?page=sale_edit&id=<?php echo $row['id']; ?>">Sửa</a>
                        <a class="xoa" href="index.php?page=sale_delete&id=<?php echo $row['id']; ?>">Xóa</a>
                    </td>
                </tr>
            <?php
            }
            ?>
        </table>
        </main>
    </div>
    <?php include_once(__DIR__ . '/../../layout/footer.php'); ?>
</body>
</html>
