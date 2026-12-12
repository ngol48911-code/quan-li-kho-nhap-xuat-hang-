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

$id = $_GET['id'];
$thongbao = "";

$sql = "SELECT * FROM sales WHERE id = $id";
$result = mysqli_query($con, $sql);
$sale = mysqli_fetch_array($result);

if (!empty($_POST['product_id']) &&
    !empty($_POST['qty']) &&
    !empty($_POST['customer']) &&
    !empty($_POST['date'])) {

    $product_id = $_POST['product_id'];
    $qty = $_POST['qty'];
    $customer = $_POST['customer'];
    $date = $_POST['date'];

    $sql = "SELECT * FROM products WHERE id = '$product_id'";
    $result = mysqli_query($con, $sql);
    $product = mysqli_fetch_array($result);
    $price = $product['sale_price'];

    $quantity = $product['quantity'];

    if ($product_id == $sale['product_id']) {
        $quantity = $quantity + $sale['qty'];
    }

    if ($qty <= 0 || $qty > $quantity) {
        $thongbao = "Số lượng không hợp lệ hoặc trong kho không đủ";
    } else {
        if ($product_id == $sale['product_id']) {
            $quantity = $quantity - $qty;
            $sql = "UPDATE products SET quantity = $quantity
                    WHERE id = $product_id";
            mysqli_query($con, $sql);
        } else {
            $sql = "UPDATE products SET quantity = quantity + " . $sale['qty'] . "
                    WHERE id = " . $sale['product_id'];
            mysqli_query($con, $sql);

            $sql = "UPDATE products SET quantity = quantity - $qty
                    WHERE id = $product_id";
            mysqli_query($con, $sql);
        }

        $sql = "UPDATE sales SET
                product_id = '$product_id',
                qty = '$qty',
                price = '$price',
                customer = '$customer',
                date = '$date'
                WHERE id = '$id'";

        if (mysqli_query($con, $sql)) {
            header("Location: index.php?page=sales");
        } else {
            echo "Lỗi SQL " . mysqli_error($con);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật đơn bán hàng</title>
    <style>
        .khung{
            width: 600px;
            padding: 25px;
            border: 1px solid #dddddd;
            border-radius: 8px;
            background-color: white;
            box-shadow: 0 2px 5px #dddddd;
        }

        .nhom{
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .ten{
            width: 150px;
            font-weight: bold;
        }

        .nhap{
            width: 400px;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 5px;
            font-size: 15px;
        }

        .form_sumit{
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .nut{
            padding: 9px 18px;
            margin-left: 10px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .luu{
            background-color: #0d6efd;
        }

        .quaylai{
            background-color: #6c757d;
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

        .thongbao{
            margin-bottom: 15px;
        }

    </style>
</head>
<body>
    <?php include_once(__DIR__ . '/../../layout/header.php'); ?>
    <?php include_once(__DIR__ . '/../../layout/sidebar.php'); ?>

    <div class="main-content">
        <header>
            <?php include_once(__DIR__ . '/../../layout/topbar.php'); ?>
            <div class="tieude">
                <h2>Cập Nhật Đơn Bán Hàng</h2>
                <div class="duongdan">
                    <span>Trang chủ</span>
                    <span>/</span>
                    <span>Cập Nhật Đơn Bán Hàng</span>
                </div>
            </div>
        </header>

        <main>
            <div class="body">
                <div class="khung">
                    <?php if ($thongbao != "") { ?>
                        <div class="thongbao"><?php echo $thongbao; ?></div>
                    <?php } ?>
                    <form action="" method="post">
                        <div class="nhom">
                            <label for="" class="ten">Sản phẩm</label>
                            <select name="product_id" id="" class="nhap">
                                <?php
                                $sql = "SELECT * FROM products";
                                $result = mysqli_query($con, $sql);
                                while ($row = mysqli_fetch_array($result)) {
                                ?>
                                    <option value="<?php echo $row['id']; ?>"
                                        <?php if ($sale['product_id'] == $row['id']) { echo "selected"; } ?>>
                                        <?php echo $row['name']; ?> - Còn <?php echo $row['quantity']; ?> sản phẩm
                                    </option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>

                        <div class="nhom">
                            <label for="" class="ten">Số lượng</label>
                            <input type="number" name="qty" min="1" value="<?php echo $sale['qty']; ?>" class="nhap">
                        </div>

                        <div class="nhom">
                            <label for="" class="ten">Khách hàng</label>
                            <input type="text" name="customer" value="<?php echo $sale['customer']; ?>" class="nhap">
                        </div>

                        <div class="nhom">
                            <label for="" class="ten">Ngày bán</label>
                            <input type="date" name="date" value="<?php echo $sale['date']; ?>" class="nhap">
                        </div>

                        <div class="form_sumit">
                            <input type="submit" value="Cập nhật" class="nut luu">
                            <a href="index.php?page=sales" class="nut quaylai">Quay lại</a>
                        </div>
                    </form>
                </div>
            </div>

        </main>
    </div>

    <?php include_once(__DIR__ . '/../../layout/footer.php'); ?>
</body>
</html>
