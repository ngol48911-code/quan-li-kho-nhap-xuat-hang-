<div class="sidebar">
    <div class="sidebar-logo">
        <img src="/quan-li-kho-nhap-xuat-hang-/assets/images/box.png" width="20" height="20" alt="">
        <span>KHO HÀNG HUMG</span>
    </div>

    <?php
    // Kiểm tra quyền tài khoản để hiển thị menu tương ứng
    if (isset($_SESSION['user_level']) && $_SESSION['user_level'] == 2) {
        include 'special_menu.php';
    } elseif (isset($_SESSION['user_level']) && $_SESSION['user_level'] == 3) {
        include 'user_menu.php';
    } else {
        include 'admin_menu.php';
    }
    ?>
</div>
