    <!-- Sidebar -->
    <aside class="sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <h4>
                <span> MERVZ </span> PLACE
                <small> Beach Resort Management </small>
            </h4>
        </div>

        <div class="sidebar-menu">
            <div class="menu-label"> Main Menu </div>
            <a href="dashboard.php" class="sidebar-link <?= $page === 'dashboard' ? 'active' : ''; ?>">
                <i class="bi bi-grid-1x2"></i>
                Dashboard
            </a>

            <div class="menu-label"> Management </div>
            <a href="reservations.php" class="sidebar-link <?= $page === 'reservations' ? 'active' : ''; ?>">
                <i class="bi bi-calendar-check"></i> 
                Reservation
            </a>

            <a href="accommodations.php" class="sidebar-link <?= $page === 'accommodations' ? 'active' : ''; ?>">
                <i class="bi bi-grid"></i>
                Resort Facilities
            </a>

            <a href="customers.php" class="sidebar-link <?= $page === 'customers' ? 'active' : ''; ?>">
                <i class="bi bi-people"></i> 
                Customers
            </a>

            <div class="menu-label"> System </div>
            <a href="settings.php" class="sidebar-link <?= $page === 'settings' ? 'active' : ''; ?>">
                <i class="bi bi-gear"></i> 
                Settings
            </a>
        </div>

        <div class="sidebar-footer">
            <a href="../logout.php">
                <i class="bi bi-box-arrow-left me-2"></i>
                Logout
            </a>
        </div>
    </aside>
