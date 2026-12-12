<?php
$page = isset($_GET['page']) ? $_GET['page'] : '';
?>
<ul class="sidebar-menu">
    <li>
        <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=categories"
           class="<?php if ($page == 'categories' || $page == 'add_category' || $page == 'edit_category') echo 'active'; ?>">
            <span class="menu-icon"><img src="/quan-li-kho-nhap-xuat-hang-/assets/images/list.png" width="16" height="16" alt=""></span>
            <span>Danh mục sản phẩm</span>
        </a>
    </li>

    <li>
        <a href="javascript:void(0)" onclick="this.nextElementSibling.classList.toggle('open')">
            <span class="menu-icon"><img src="/quan-li-kho-nhap-xuat-hang-/assets/images/product.png" width="16" height="16" alt=""></span>
            <span>Quản lý sản phẩm</span>
            <span class="arrow">▾</span>
        </a>
        <ul class="submenu <?php if ($page == 'products' || $page == 'add_product' || $page == 'edit_product') echo 'open'; ?>">
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=products"
                   class="<?php if ($page == 'products') echo 'active'; ?>">
                    • Danh sách sản phẩm
                </a>
            </li>
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=add_product"
                   class="<?php if ($page == 'add_product') echo 'active'; ?>">
                    • Thêm sản phẩm
                </a>
            </li>
        </ul>
    </li>

    <li>
        <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=media"
           class="<?php if ($page == 'media') echo 'active'; ?>">
            <span class="menu-icon"><img src="/quan-li-kho-nhap-xuat-hang-/assets/images/image.png" width="16" height="16" alt=""></span>
            <span>Thư viện hình ảnh</span>
        </a>
    </li>
</ul>
