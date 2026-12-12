<?php
require_once(__DIR__ . '/../../includes/load.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit();
}
if ($_SESSION['user_level'] != 1 && $_SESSION['user_level'] != 3) {
    header("Location: ../../index.php?page=dashboard");
    exit();
}

$date = "";
$sql = "SELECT sales.*, products.name
        FROM sales
        JOIN products ON sales.product_id = products.id";

if (!empty($_POST['date'])) {
    $date = $_POST['date'];
    $sql = $sql . " WHERE sales.date = '$date'";
}

$result = mysqli_query($con, $sql);
$total = 0;
?>

<?php include_once(__DIR__ . '/../../layout/header.php'); ?>
<?php include_once(__DIR__ . '/../../layout/sidebar.php'); ?>

<style>
    .khung{
        padding: 25px;
        border: 1px solid #dddddd;
        border-radius: 8px;
        background-color: white;
        box-shadow: 0 2px 5px #dddddd;
    }
    .nhom{
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }
    .ten{
        width: 100px;
        font-weight: bold;
    }
    .nhap{
        padding: 10px;
        border: 1px solid #cccccc;
        border-radius: 5px;
    }
    .nut{
        padding: 9px 18px;
        margin-left: 10px;
        border: none;
        border-radius: 5px;
        color: white;
        cursor: pointer;
    }
    .luu{
        background-color: #0d6efd;
    }
    .bang{
        width: 100%;
        border-collapse: collapse;
    }
    .cot{
        padding: 10px;
        border: 1px solid #cccccc;
        text-align: left;
    }
    .dau{
        background-color: #f2f2f2;
    }
    .tong{
        margin-top: 15px;
        font-weight: bold;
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
</style>

<div class="main-content">
    <?php include_once(__DIR__ . '/../../layout/topbar.php'); ?>

    <div class="tieude">
        <h2>Doanh Số Theo Ngày</h2>
        <div class="duongdan">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Doanh Số Theo Ngày</span>
        </div>
    </div>

    <div class="khung">
    <form action="" method="post" class="nhom">
        <label class="ten">Ngày bán</label>
        <input type="date" name="date" value="<?php echo $date; ?>" class="nhap">
        <input type="submit" value="Xem" class="nut luu">
    </form>

    <table class="bang">
        <tr>
            <th class="cot dau">Mã đơn</th>
            <th class="cot dau">Sản phẩm</th>
            <th class="cot dau">Số lượng</th>
            <th class="cot dau">Đơn giá</th>
            <th class="cot dau">Thành tiền</th>
        </tr>
        <?php while ($row = mysqli_fetch_array($result)) { ?>
            <?php $money = $row['qty'] * $row['price']; $total = $total + $money; ?>
            <tr>
                <td class="cot"><?php echo $row['id']; ?></td>
                <td class="cot"><?php echo $row['name']; ?></td>
                <td class="cot"><?php echo $row['qty']; ?></td>
                <td class="cot"><?php echo number_format($row['price']); ?> đ</td>
                <td class="cot"><?php echo number_format($money); ?> đ</td>
            </tr>
        <?php } ?>
    </table>

    <div class="tong">Tổng doanh số: <?php echo number_format($total); ?> đ</div>
    </div>
</div>

<?php include_once(__DIR__ . '/../../layout/footer.php'); ?>
