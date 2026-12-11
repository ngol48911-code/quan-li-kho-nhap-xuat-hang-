<?php
$page = isset($_GET['page']) ? $_GET['page'] : '';
$url = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
?>
<ul class="sidebar-menu">
    <li>
        <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=dashboard"
           class="<?php if ($page == 'dashboard' || strpos($url, 'modules/dashboard') !== false) echo 'active'; ?>">
            <span class="menu-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            </span>
            <span>Bảng điều khiển</span>
        </a>
    </li>

    <li>
        <a href="javascript:void(0)" onclick="toggleMenu('menu-nguoi-dung')">
            <span class="menu-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </span>
            <span>Quản lý người dùng</span>
            <span class="arrow">&#9662;</span>
        </a>
        <ul id="menu-nguoi-dung" class="submenu <?php if ($page == 'groups' || $page == 'add_group' || $page == 'edit_group' || $page == 'users' || $page == 'add_user' || $page == 'edit_user' || strpos($url, 'modules/users') !== false) echo 'open'; ?>">
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=groups" class="<?php if ($page == 'groups' || $page == 'add_group' || $page == 'edit_group') echo 'active'; ?>">
                    &#8226; Nhóm người dùng
                </a>
            </li>
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=users" class="<?php if ($page == 'users' || $page == 'add_user' || $page == 'edit_user') echo 'active'; ?>">
                    &#8226; Danh sách người dùng
                </a>
            </li>
        </ul>
    </li>

    <li>
        <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=categories"
           class="<?php if ($page == 'categories' || $page == 'add_category' || $page == 'edit_category') echo 'active'; ?>">
            <span class="menu-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>
            </span>
            <span>Danh mục sản phẩm</span>
        </a>
    </li>

    <li>
        <a href="javascript:void(0)" onclick="toggleMenu('menu-san-pham')">
            <span class="menu-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            </span>
            <span>Quản lý sản phẩm</span>
            <span class="arrow">&#9662;</span>
        </a>
        <ul id="menu-san-pham" class="submenu <?php if ($page == 'products' || $page == 'add_product' || $page == 'edit_product') echo 'open'; ?>">
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=products" class="<?php if ($page == 'products') echo 'active'; ?>">
                    &#8226; Danh sách sản phẩm
                </a>
            </li>
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=add_product" class="<?php if ($page == 'add_product') echo 'active'; ?>">
                    &#8226; Thêm sản phẩm
                </a>
            </li>
        </ul>
    </li>

    <li>
        <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=media"
           class="<?php if ($page == 'media' || strpos($url, 'modules/media') !== false) echo 'active'; ?>">
            <span class="menu-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
            </span>
            <span>Thư viện hình ảnh</span>
        </a>
    </li>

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
