<?php
$page = isset($_GET['page']) ? $_GET['page'] : '';
?>
<ul class="sidebar-menu">
    <li>
        <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=dashboard"
           class="<?php if ($page == 'dashboard') echo 'active'; ?>">
            <span class="menu-icon"><img src="/quan-li-kho-nhap-xuat-hang-/assets/images/home.png" width="16" height="16" alt=""></span>
            <span>Bảng điều khiển</span>
        </a>
    </li>

    <li>
        <a href="javascript:void(0)" onclick="this.nextElementSibling.classList.toggle('open')">
            <span class="menu-icon"><img src="/quan-li-kho-nhap-xuat-hang-/assets/images/user.png" width="16" height="16" alt=""></span>
            <span>Quản lý người dùng</span>
            <span class="arrow">▾</span>
        </a>
        <ul class="submenu <?php if ($page == 'groups' || $page == 'add_group' || $page == 'edit_group' || $page == 'users' || $page == 'add_user' || $page == 'edit_user') echo 'open'; ?>">
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=groups"
                   class="<?php if ($page == 'groups' || $page == 'add_group' || $page == 'edit_group') echo 'active'; ?>">
                    • Nhóm người dùng
                </a>
            </li>
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=users"
                   class="<?php if ($page == 'users' || $page == 'add_user' || $page == 'edit_user') echo 'active'; ?>">
                    • Danh sách người dùng
                </a>
            </li>
        </ul>
    </li>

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

    <li>
        <a href="javascript:void(0)" onclick="this.nextElementSibling.classList.toggle('open')">
            <span class="menu-icon"><img src="/quan-li-kho-nhap-xuat-hang-/assets/images/sales.png" width="16" height="16" alt=""></span>
            <span>Quản lý bán hàng</span>
            <span class="arrow">▾</span>
        </a>
        <ul class="submenu <?php if ($page == 'sales' || $page == 'sale_add' || $page == 'sale_edit') echo 'open'; ?>">
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=sales"
                   class="<?php if ($page == 'sales') echo 'active'; ?>">
                    • Danh sách đơn hàng
                </a>
            </li>
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=sale_add"
                   class="<?php if ($page == 'sale_add') echo 'active'; ?>">
                    • Tạo đơn hàng mới
                </a>
            </li>
        </ul>
    </li>

<<<<<<< HEAD
    <li>
        <a href="javascript:void(0)" onclick="this.nextElementSibling.classList.toggle('open')">
            <span class="menu-icon"><img src="/quan-li-kho-nhap-xuat-hang-/assets/images/report.png" width="16" height="16" alt=""></span>
            <span>Báo cáo bán hàng</span>
            <span class="arrow">▾</span>
        </a>
        <ul class="submenu">
            <li><a href="/quan-li-kho-nhap-xuat-hang-/modules/sales/sales_report.php">• Doanh số theo ngày</a></li>
            <li><a href="/quan-li-kho-nhap-xuat-hang-/modules/sales/monthly_sales.php">• Doanh số theo tháng</a></li>
            <li><a href="/quan-li-kho-nhap-xuat-hang-/modules/sales/daily_sales.php">• Doanh số hàng ngày</a></li>
        </ul>
    </li>
=======
>>>>>>> c86b2cb9623208376cd9161d2c2bf013023cfd99
</ul>
