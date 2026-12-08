<?php


include './includes/config.php';

$page = isset($_GET['page']) ? $_GET['page'] : '';

// Điều hướng các trang trong hệ thống.
switch ($page) {
    case 'dashboard':
        require_once './modules/dashboard/index.php';
        break;
    case 'groups':
        require_once './modules/users/groups.php';
        break;
    case 'add_group':
        require_once './modules/users/add_group.php';
        break;
    case 'edit_group':
        require_once './modules/users/edit_group.php';
        break;
    case 'delete_group':
        require_once './modules/users/delete_group.php';
        break;
    case 'users':
        require_once './modules/users/index.php';
        break;
    case 'add_user':
        require_once './modules/users/add.php';
        break;
    case 'edit_user':
        require_once './modules/users/edit.php';
        break;
    case 'delete_user':
        require_once './modules/users/delete.php';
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
