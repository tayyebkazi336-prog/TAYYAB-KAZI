<?php
$current_page = basename($_SERVER['PHP_SELF']);
$is_logged_in = isset($_SESSION['parent_id']);
?>
<div class="container navbar-wrap">
    <nav class="navbar">
        <a href="index.php" class="brand">
            <div class="brand-icon">+</div>
            <span>VaxCare</span>
        </a>
        <div class="nav-links">
            <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Home</a>
            <a href="how_it_works.php" class="<?= $current_page == 'how_it_works.php' ? 'active' : '' ?>">How It Works</a>
            <a href="vaccines.php" class="<?= $current_page == 'vaccines.php' ? 'active' : '' ?>">Vaccines</a>
            <a href="schedule.php" class="<?= $current_page == 'schedule.php' ? 'active' : '' ?>">Schedule</a>
            <?php if ($is_logged_in): ?>
                <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
            <?php endif; ?>
        </div>
        <div class="nav-actions">
            <?php if ($is_logged_in): ?>
                <span style="font-size:0.88rem;color:#52525b;font-weight:600;">Hi, <?= htmlspecialchars($_SESSION['parent_name']) ?></span>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline">Log In</a>
                <a href="register_parent.php" class="btn btn-primary">Get Started</a>
            <?php endif; ?>
        </div>
    </nav>
</div>
