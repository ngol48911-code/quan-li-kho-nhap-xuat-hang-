<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        .dashboard-tables {
            display: flex;
            gap: 20px;
            padding: 5px;
        }

        .khung-bang {
            width: 50%;
            background: white;
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        .tieu-de-bang {
            padding: 8px;
            border-bottom: 1px solid #ccc;
            font-family: "Segoe UI", sans-serif;
        }

        .tieu-de-bang h3 {
            margin: 0;
        }

        .bang {
            width: 100%;
            border-collapse: collapse;
        }

        .bang th,
        .bang td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .bang th {
            background: #f2f2f2;
        }

        .du-lieu-trong {
            text-align: center !important;
        }
    </style>
</head>

<body>

    <div class="dashboard-tables">

        <div class="khung-bang">
            <div class="tieu-de-bang">
                <h3>📦 Sản phẩm</h3>
            </div>

            <table class="bang">
                <tr>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                </tr>

                <?php
                $sql = "SELECT * FROM products ORDER BY id DESC LIMIT 5";
                $result = mysqli_query($con, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                ?>
                        <tr>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['sale_price']; ?> đ</td>
                            <td><?php echo $row['quantity']; ?></td>
                        </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="3" class="du-lieu-trong">
                            Chưa có sản phẩm
                        </td>
                    </tr>
                <?php
                }
                ?>

            </table>
        </div>

        <div class="khung-bang">
            <div class="tieu-de-bang">
                <h3>🛒 Đơn hàng gần đây</h3>
            </div>

            <table class="bang">
                <tr>
                    <th>Mã đơn</th>
                    <th>Sản phẩm</th>
                    <th>Ngày</th>
                </tr>

                <?php
                $sql = "SELECT sales.id, sales.date, products.name
                        FROM sales
                        LEFT JOIN products ON sales.product_id = products.id
                        ORDER BY sales.date DESC, sales.id DESC LIMIT 5";
                $result = mysqli_query($con, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td>
                                <?php
                                if ($row['name']) {
                                    echo $row['name'];
                                } else {
                                    echo "Sản phẩm đã xóa";
                                }
                                ?>
                            </td>
                            <td><?php echo $row['date']; ?></td>
                        </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="3" class="du-lieu-trong">
                            Chưa có đơn hàng
                        </td>
                    </tr>
                <?php
                }
                ?>

            </table>
        </div>

    </div>

</body>
</html>
