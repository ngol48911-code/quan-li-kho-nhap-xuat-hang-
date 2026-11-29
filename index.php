<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
session_start();
ob_start();

include './includes/config.php';

$page = isset($_GET['page']) ? $_GET['page'] : '';

if ($page == 'dashboard') {
    require_once './modules/dashboard/index.php';
} else {
    require_once './modules/auth/login.php';
}
?>