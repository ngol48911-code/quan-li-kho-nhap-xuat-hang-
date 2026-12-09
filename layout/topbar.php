<div class="topbar">
    <div class="topbar-left">
        <div class="date-box">
            <span>📅</span>
            <span>Hôm nay: <?php echo date('d/m/Y'); ?></span>
        </div>
    </div>

    <div class="topbar-right">
        <div class="dropdown">
            <button class="btn user-name dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">

                <span>👤</span>
                User: <?php
                    echo isset($_SESSION['username'])
                        ? htmlspecialchars($_SESSION['username'])
                        : 'admin';
                ?>
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="index.php?page=profile">
                        👤 Profile
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="index.php?page=settings">
                        ⚙️ Settings
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <a class="dropdown-item" href="modules/auth/logout.php">
                        ⏻ Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
