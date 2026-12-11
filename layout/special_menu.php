<?php
$page = isset($_GET['page']) ? $_GET['page'] : '';
$url = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
?>
<ul class="sidebar-menu">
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
</ul>
