<?php
$page = isset($_GET['page']) ? $_GET['page'] : '';
?>
<ul class="sidebar-menu">
    <li>
        <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=sales">
            <span class="menu-icon"><img src="/quan-li-kho-nhap-xuat-hang-/assets/images/sales.png" width="16" height="16" alt=""></span>
            <span>Quản lý bán hàng</span>
        </a>
        <ul class="submenu">
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=sales"
                   class="<?php if ($page == 'sales') echo 'active'; ?>">
                    Danh sách đơn hàng
                </a>
            </li>
            <li>
                <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=sale_add"
                   class="<?php if ($page == 'sale_add') echo 'active'; ?>">
                    Tạo đơn hàng mới
                </a>
            </li>
        </ul>
    </li>
</ul>
