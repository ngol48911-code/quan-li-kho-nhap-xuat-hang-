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
        <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=categories" class="nav-link d-flex align-items-center <?php if (in_array($page, ['categories', 'add_category', 'edit_category'])) echo 'active'; ?>">
            <span class="menu-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>
            </span>
            <span>Danh mục sản phẩm</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="#menu-san-pham" data-bs-toggle="collapse" class="nav-link d-flex align-items-center">
            <span class="menu-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            </span>
            <span>Quản lý sản phẩm</span>
            <span class="arrow ms-auto">&#9662;</span>
        </a>
        <ul id="menu-san-pham" class="collapse list-unstyled submenu <?php if (strpos($url, 'modules/products') !== false) echo 'show'; ?>">
            <li><a href="/quan-li-kho-nhap-xuat-hang-/modules/products/index.php" class="nav-link <?php if (strpos($url, 'modules/products/index.php') !== false) echo 'active'; ?>">&#8226; Danh sách sản phẩm</a></li>
            <li><a href="/quan-li-kho-nhap-xuat-hang-/modules/products/add.php" class="nav-link <?php if (strpos($url, 'modules/products/add.php') !== false) echo 'active'; ?>">&#8226; Thêm sản phẩm</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a href="/quan-li-kho-nhap-xuat-hang-/modules/media/index.php" class="nav-link d-flex align-items-center <?php if (strpos($url, 'modules/media') !== false) echo 'active'; ?>">
            <span class="menu-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
            </span>
            <span>Thư viện hình ảnh</span>
        </a>
    </li>
</ul>
