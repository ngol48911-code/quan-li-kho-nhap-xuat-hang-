
<div class="topbar">
    <div class="topbar-left">

        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" placeholder="Tìm kiếm sản phẩm, đơn hàng...">
        </div>

        <div class="date-box">
            <span>📅</span>
            <span>Hôm nay: <?php echo date('d/m/Y'); ?></span>
        </div>

    </div>

    <div class="topbar-right">
        <div class="user-name">
            <?php
            echo isset($_SESSION['name'])
                ? htmlspecialchars($_SESSION['name'])
                : 'Admin User';
            ?>
        </div>
    </div>
</div>
