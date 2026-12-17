
<?php

include './includes/config.php';

$page = isset($_GET['page']) ? $_GET['page'] : '';

switch ($page) {
    case 'dashboard':
        require_once './modules/dashboard/index.php';
        break;
    case 'logout':
        require_once './modules/auth/logout.php';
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
    
    //SALES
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

    // PRODUCT
    case 'products':
        require_once './modules/products/index.php';
        break;
    case 'add_product':
        require_once './modules/products/add.php';
        break;
    case 'edit_product':
        require_once './modules/products/edit.php';
        break;
    case 'delete_product':
        require_once './modules/products/delete.php';
        break;

    case 'categories':
        require_once './modules/categories/index.php';
        break;
    case 'add_category':
        require_once './modules/categories/add.php';
        break;
    case 'edit_category':
        require_once './modules/categories/edit.php';
        break;
    case 'delete_category':
        require_once './modules/categories/delete.php';
        break;

    // MEDIA
    case 'media':
        require_once './modules/media/index.php';
        break;

    // PROFILE
    case 'profile':
        require_once './modules/users/profile.php';
        break;
    case 'account':
        require_once './modules/users/account.php';
        break;

    default:
        require_once './modules/auth/login.php';
        break;
}
?>
