<?php
$page = isset($_GET['page']) ? $_GET['page'] : '';
$url = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
?>
<ul class="nav flex-column sidebar-menu py-2">
    <li class="nav-item">
        <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=dashboard" class="nav-link d-flex align-items-center <?php if ($page == 'dashboard' || strpos($url, 'modules/dashboard') !== false) echo 'active'; ?>">
            <span class="menu-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            </span>
            <span>Bảng điều khiển</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="#menu-ban-hang" data-bs-toggle="collapse" class="nav-link d-flex align-items-center">
            <span class="menu-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
            </span>
            <span>Quản lý bán hàng</span>
            <span class="arrow ms-auto">&#9662;</span>
        </a>
        <ul id="menu-ban-hang" class="collapse list-unstyled submenu <?php if ($page == 'sales' || $page == 'sale_add' || $page == 'sale_edit' || strpos($url, 'modules/sales') !== false) echo 'show'; ?>">
            <li><a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=sales" class="nav-link <?php if ($page == 'sales') echo 'active'; ?>">&#8226; Danh sách đơn hàng</a></li>
            <li><a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=sale_add" class="nav-link <?php if ($page == 'sale_add') echo 'active'; ?>">&#8226; Tạo đơn hàng mới</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a href="#menu-bao-cao" data-bs-toggle="collapse" class="nav-link d-flex align-items-center">
            <span class="menu-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
            </span>
            <span>Báo cáo bán hàng</span>
            <span class="arrow ms-auto">&#9662;</span>
        </a>
        <ul id="menu-bao-cao" class="collapse list-unstyled submenu">
            <li><a href="/quan-li-kho-nhap-xuat-hang-/modules/sales/sales_report.php" class="nav-link">&#8226; Doanh số theo ngày</a></li>
            <li><a href="/quan-li-kho-nhap-xuat-hang-/modules/sales/monthly_sales.php" class="nav-link">&#8226; Doanh số theo tháng</a></li>
            <li><a href="/quan-li-kho-nhap-xuat-hang-/modules/sales/daily_sales.php" class="nav-link">&#8226; Doanh số hàng ngày</a></li>
        </ul>
    </li>
</ul>
