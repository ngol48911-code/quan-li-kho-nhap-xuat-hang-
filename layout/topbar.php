<style>
    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 25px;
        background-color: #ffffff;
        border-bottom: 1px solid #e5e7eb;
        min-height: 65px;
    }

    .topbar-left,
    .topbar-right {
        display: flex;
        align-items: center;
    }

    .date-box {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #555;
        font-size: 14px;
    }

    .user-dropdown {
        position: relative;
    }

    .user-name {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        background-color: #ffffff;
        color: #333;
        font-size: 14px;
        cursor: pointer;
    }

    .user-name:hover {
        background-color: #f5f5f5;
    }

    .dropdown-menu {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        min-width: 180px;
        padding: 6px 0;
        margin: 0;
        list-style: none;
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        z-index: 1000;
    }

    .dropdown-menu.show {
        display: block;
    }

    .dropdown-item {
        display: block;
        padding: 10px 15px;
        color: #333;
        font-size: 14px;
        text-decoration: none;
    }

    .dropdown-item:hover {
        background-color: #f3f4f6;
    }

    .dropdown-divider {
        height: 1px;
        margin: 6px 0;
        border: none;
        background-color: #e5e7eb;
    }
</style>

<div class="topbar">

    <div class="topbar-left">
        <div class="date-box">
            <span>📅</span>
            <span>Hôm nay: <?php echo date('d/m/Y'); ?></span>
        </div>
    </div>

    <div class="topbar-right">

        <div class="user-dropdown">

            <button class="user-name"
                    type="button"
                    id="userDropdownButton"
                    aria-expanded="false">

                <span>👤</span>

                User:
                <?php
                    echo isset($_SESSION['username'])
                        ? htmlspecialchars($_SESSION['username'])
                        : 'admin';
                ?>

                <span>⌄</span>
            </button>

            <ul class="dropdown-menu" id="userDropdownMenu">

                <li>
                    <a class="dropdown-item" href="index.php?page=profile">
                        👤 Profile
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="index.php?page=account">
                        ⚙️ Settings
                    </a>
                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>

                <li>
                    <a class="dropdown-item"
                       href="/quan-li-kho-nhap-xuat-hang-/modules/auth/logout.php">
                        ⏻ Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>

</div>

<script>
    const dropdownButton = document.getElementById('userDropdownButton');
    const dropdownMenu = document.getElementById('userDropdownMenu');

    dropdownButton.addEventListener('click', function () {
        dropdownMenu.classList.toggle('show');

        const isOpen = dropdownMenu.classList.contains('show');

        dropdownButton.setAttribute('aria-expanded', isOpen);
    });

    document.addEventListener('click', function (event) {
        if (!dropdownButton.contains(event.target) &&
            !dropdownMenu.contains(event.target)) {

            dropdownMenu.classList.remove('show');
            dropdownButton.setAttribute('aria-expanded', 'false');
        }
    });
</script>