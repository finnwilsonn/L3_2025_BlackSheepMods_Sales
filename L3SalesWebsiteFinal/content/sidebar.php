<?php
// get the current page name to set active class
$currentPage = basename($_SERVER['PHP_SELF']); 
?>

<aside>
    <div class="top">
        <div class="logo">
            <img src="../images/logo.png">
            <h2>Black Sheep Mods</h2>
        </div>
        <!-- close button for phone sidebar -->
        <div class="close" id="close-btn">
            <span class="material-symbols-sharp">close</span>
        </div>
    </div>

    <!-- sidebar links -->
    <div class="sidebar">
        <a href="/3DIG/finn.wilson/upload_dir/L3SalesWebsiteFinal/content/home.php" class="<?= $currentPage === 'home.php' ? 'active' : '' ?>">
            <span class="material-symbols-sharp">home</span>
            <h3>Home</h3>
        </a>

<!-- show these links only if user is logged in -->
    <?php if (isset($_SESSION['role'])): ?>

        <a href="/3DIG/finn.wilson/upload_dir/L3SalesWebsiteFinal/content/dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <span class="material-symbols-sharp">grid_view</span>
            <h3>Dashboard</h3>
        </a>

        <a href="/3DIG/finn.wilson/upload_dir/L3SalesWebsiteFinal/content/territory.php" class="<?= $currentPage === 'territory.php' ? 'active' : '' ?>">
            <span class="material-symbols-sharp">globe_uk</span>
            <h3>Territories</h3>
        </a>

        <a href="/3DIG/finn.wilson/upload_dir/L3SalesWebsiteFinal/content/customers.php" class="<?= $currentPage === 'customers.php' ? 'active' : '' ?>">
            <span class="material-symbols-sharp">person</span>
            <h3>Customers</h3>
        </a>

        <a href="/3DIG/finn.wilson/upload_dir/L3SalesWebsiteFinal/content/leads.php" class="<?= $currentPage === 'leads.php' ? 'active' : '' ?>">
            <span class="material-symbols-sharp">person_search</span>
            <h3>Leads</h3>
        </a>

        <?php endif; ?>

        <!-- show reports only if user is admin or manager -->
        <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Manager')): ?>

        <a href="/3DIG/finn.wilson/upload_dir/L3SalesWebsiteFinal/content/reports.php" class="<?= $currentPage === 'reports.php' ? 'active' : '' ?>">
                <span class="material-symbols-sharp">analytics</span>
                <h3>Reports</h3>
            </a>

        <?php endif; ?>

        <!-- login/logout -->
        <?php if (!isset($_SESSION['role'])): ?>
            <a href="../admin/login.php" class="log-btn">
                <span class="material-symbols-sharp">login</span>
                <h3>Login</h3>
            </a>
        <?php else: ?>
                <a href="../admin/logout.php" class="log-btn">
                    <span class="material-symbols-sharp">logout</span>
                    <h3>Logout</h3>
                </a>
        <?php endif; ?>
    </div>
</aside>
