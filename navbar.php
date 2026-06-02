<?php
// Get current page file name
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-title">
            <i class="fa-solid fa-graduation-cap"></i> APEX CAMPUS
        </div>
        <div class="sidebar-role">Administrator Panel</div>
    </div>
    
    <ul class="sidebar-menu">
        <li class="sidebar-item">
            <a href="dashboard.php" class="sidebar-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
        </li>
        <li class="sidebar-item">
            <a href="register.php" class="sidebar-link <?php echo ($current_page == 'register.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-user-plus"></i> Register Student
            </a>
        </li>
        <li class="sidebar-item">
            <a href="search.php" class="sidebar-link <?php echo ($current_page == 'search.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-magnifying-glass"></i> Search Student
            </a>
        </li>
        <li class="sidebar-item">
            <a href="update.php" class="sidebar-link <?php echo ($current_page == 'update.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-user-pen"></i> Update Student
            </a>
        </li>
        <li class="sidebar-item">
            <a href="delete.php" class="sidebar-link <?php echo ($current_page == 'delete.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-user-minus"></i> Delete Student
            </a>
        </li>
    </ul>
    
    <div class="sidebar-footer">
        <div style="margin-bottom: 12px; font-size: 0.8rem; color: var(--text-muted); display: flex; align-items: center;">
            <i class="fa-solid fa-user-shield" style="margin-right: 8px;"></i>
            <span>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></strong></span>
        </div>
        <a href="logout.php" class="logout-btn">
            <i class="fa-solid fa-right-from-bracket" style="margin-right: 10px;"></i> Sign Out
        </a>
    </div>
</div>
