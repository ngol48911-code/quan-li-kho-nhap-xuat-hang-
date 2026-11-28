<div class="sidebar d-flex flex-column">
    <div class="sidebar-logo d-flex align-items-center gap-2 px-3 text-white fw-bold">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
        <span>KHO HÀNG LỘC PHỤ HỒ</span>
    </div>

    <?php
    // Hiển thị menu theo quyền (mặc định hiển thị menu Admin)
    if (isset($_SESSION['user_level']) && $_SESSION['user_level'] == 2) {
        include 'special_menu.php';
    } elseif (isset($_SESSION['user_level']) && $_SESSION['user_level'] == 3) {
        include 'user_menu.php';
    } else {
        include 'admin_menu.php';
    }
    ?>
</div>
