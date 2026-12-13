<?php
$page = isset($_GET['page']) ? $_GET['page'] : '';
?>
<ul class="sidebar-menu">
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
