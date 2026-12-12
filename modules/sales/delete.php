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

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM sales WHERE id = $id";
    $result = mysqli_query($con, $sql);
    $sale = mysqli_fetch_array($result);

    $sql = "UPDATE products SET quantity = quantity + " . $sale['qty'] . "
            WHERE id = " . $sale['product_id'];
    mysqli_query($con, $sql);

    $sql = "DELETE FROM sales WHERE id = $id";
    mysqli_query($con, $sql);
}

header("Location: index.php?page=sales");
?>
