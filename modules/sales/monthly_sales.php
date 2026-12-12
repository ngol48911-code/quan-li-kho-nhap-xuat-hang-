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

$sql = "SELECT MONTH(date) AS month, YEAR(date) AS year,
        SUM(qty * price) AS total
        FROM sales
        GROUP BY YEAR(date), MONTH(date)
        ORDER BY year DESC, month DESC";
$result = mysqli_query($con, $sql);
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
        <h2>Doanh Số Theo Tháng</h2>
        <div class="duongdan">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Doanh Số Theo Tháng</span>
        </div>
    </div>

    <div class="khung">
    <table class="bang">
        <tr>
            <th class="cot dau">Tháng</th>
            <th class="cot dau">Tổng doanh số</th>
        </tr>
        <?php while ($row = mysqli_fetch_array($result)) { ?>
            <tr>
                <td class="cot"><?php echo $row['month']; ?>/<?php echo $row['year']; ?></td>
                <td class="cot"><?php echo number_format($row['total']); ?> đ</td>
            </tr>
        <?php } ?>
    </table>
    </div>
</div>

<?php include_once(__DIR__ . '/../../layout/footer.php'); ?>
