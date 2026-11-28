<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
session_start();
ob_start();
include './includes/config.php';

if (isset($_GET['page']) && $_GET['page'] == 'dashboard') {
    header("Location: modules/dashboard/index.php");
    exit();
} else {
    require_once './modules/auth/login.php';
}
?>
