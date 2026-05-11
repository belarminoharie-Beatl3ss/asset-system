<?php include(__DIR__ . "/../config.php"); ?>

<div class="sidebar">
    <div class="brand">☰ ADMIN</div>

    <div class="menu">
        <a href="<?= BASE_URL ?>ADMIN_DASHBOARD/admindashboard.php">Dashboard</a>
        <a href="<?= BASE_URL ?>ADMIN_DASHBOARD/admin_users.php">Users</a>
        <a href="<?= BASE_URL ?>ADMIN_DASHBOARD/assets.php">Assets</a>
        <a href="<?= BASE_URL ?>ADMIN_DASHBOARD/transactions.php">Transactions</a>
        <a href="<?= BASE_URL ?>ADMIN_DASHBOARD/history.php">History</a>
        <a href="<?= BASE_URL ?>LOGIN_PAGES/login.php">Logout</a>
    </div>
</div>