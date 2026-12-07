<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
session_start();
ob_start();

include './includes/config.php';

$page = isset($_GET['page']) ? $_GET['page'] : '';

// Điều hướng các trang trong hệ thống.
switch ($page) {
    case 'dashboard':
        require_once './modules/dashboard/index.php';
        break;
    case 'sales':
        require_once './modules/sales/index.php';
        break;
    case 'sale_add':
        require_once './modules/sales/add.php';
        break;
    case 'sale_edit':
        require_once './modules/sales/edit.php';
        break;
    case 'sale_delete':
        require_once './modules/sales/delete.php';
        break;
    default:
        require_once './modules/auth/login.php';
        break;
}
?>
