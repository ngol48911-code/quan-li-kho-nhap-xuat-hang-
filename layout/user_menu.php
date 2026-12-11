<?php
$page = isset($_GET['page']) ? $_GET['page'] : '';
$url = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
?>
<ul class="sidebar-menu">
    <li>
        <a href="javascript:void(0)" onclick="toggleMenu('menu-ban-hang')">
            <span class="menu-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
            </span>
            <span>Quản lý bán hàng</span>
            <span class="arrow">&#9662;</span>
        </a>
        <ul id="menu-ban-hang" class="submenu <?php if ($page == 'sales' || $page == 'sale_add' || $page == 'sale_edit') echo 'open'; ?>">
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=sales" class="<?php if ($page == 'sales') echo 'active'; ?>">
                    &#8226; Danh sách đơn hàng
                </a>
            </li>
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=sale_add" class="<?php if ($page == 'sale_add') echo 'active'; ?>">
                    &#8226; Tạo đơn hàng mới
                </a>
            </li>
        </ul>
    </li>

    <li>
        <a href="javascript:void(0)" onclick="toggleMenu('menu-bao-cao')">
            <span class="menu-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
            </span>
            <span>Báo cáo bán hàng</span>
            <span class="arrow">&#9662;</span>
        </a>
        <ul id="menu-bao-cao" class="submenu <?php if (strpos($url, 'sales_report') !== false || strpos($url, 'monthly_sales') !== false || strpos($url, 'daily_sales') !== false) echo 'open'; ?>">
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/modules/sales/sales_report.php" class="<?php if (strpos($url, 'sales_report') !== false) echo 'active'; ?>">
                    &#8226; Doanh số theo ngày
                </a>
            </li>
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/modules/sales/monthly_sales.php" class="<?php if (strpos($url, 'monthly_sales') !== false) echo 'active'; ?>">
                    &#8226; Doanh số theo tháng
                </a>
            </li>
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/modules/sales/daily_sales.php" class="<?php if (strpos($url, 'daily_sales') !== false) echo 'active'; ?>">
                    &#8226; Doanh số hàng ngày
                </a>
            </li>
        </ul>
    </li>
</ul>
