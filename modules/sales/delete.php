<?php
require_once(__DIR__ . '/../../includes/load.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM sales WHERE id = $id";
    mysqli_query($con, $sql);
}

header("Location: index.php?page=sales");
?>
