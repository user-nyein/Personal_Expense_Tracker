<?php include 'header.php'; ?>

<aside class="dashboard-sidebar">

        <div class="sidebar-brand">
            <div class="sidebar-logo">
                <i class="bi bi-graph-up-arrow"></i>
            </div>

            <span class="sidebar-title">Tally</span>
        </div>

        <span class="sidebar-label">MENU</span>

        <nav class="sidebar-menu">

            <a href="../user/dashboard.php" class="sidebar-link  <?= ($currentPage === 'dashboard') ? 'active' : '' ?>">
                <i class="bi bi-grid"></i>
                Dashboard
            </a>

            <a href="../user/transactions.php" class="sidebar-link <?= ($currentPage === 'transactions') ? 'active' : '' ?>">
                <i class="bi bi-arrow-left-right"></i>
                Transactions
            </a>

            <a href="../user/budgets.php" class="sidebar-link <?= ($currentPage === 'budgets') ? 'active' : '' ?>">
                <i class="bi bi-wallet2"></i>
                Budgets
            </a>

            <a href="../user/saving_goals.php" class="sidebar-link <?= ($currentPage === 'saving_goals') ? 'active' : '' ?>">
                <i class="bi bi-bullseye"></i>
                Saving Goals
            </a>

            <a href="../user/notification.php" class="sidebar-link <?= ($currentPage === 'notifications') ? 'active' : '' ?>">
                <i class="bi bi-bell"></i>
                Notifications
            </a>

            <a href="../user/categories.php" class="sidebar-link <?= ($currentPage === 'categories') ? 'active' : '' ?>">
                <i class="bi bi-tags"></i>
                Categories
            </a>

            <a href="../user/profile.php" class="sidebar-link <?= ($currentPage === 'profile') ? 'active' : '' ?>">
                <i class="bi bi-person"></i>
                Profile & Settings
            </a>

        </nav>

    </aside>