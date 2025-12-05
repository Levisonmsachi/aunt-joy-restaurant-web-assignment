<!-- Manager Sidebar -->
<aside class="manager-sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-chart-bar"></i>
            <span>Manager Panel</span>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <h3 class="nav-section-title">Dashboard</h3>
            <a href="../manager/dashboard.php" class="nav-link" data-page="dashboard">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h3 class="nav-section-title">Reports</h3>
            <a href="../manager/reports.php" class="nav-link" data-page="reports">
                <i class="fas fa-file-alt"></i>
                <span>All Reports</span>
            </a>
            <a href="../manager/monthly-report.php" class="nav-link" data-page="monthly">
                <i class="fas fa-calendar-alt"></i>
                <span>Monthly Report</span>
            </a>
            <a href="../manager/bestsellers.php" class="nav-link" data-page="bestsellers">
                <i class="fas fa-star"></i>
                <span>Best Sellers</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h3 class="nav-section-title">Export</h3>
            <a href="../manager/export-excel.php" class="nav-link" data-page="excel">
                <i class="fas fa-file-excel"></i>
                <span>Export Excel</span>
            </a>
            <a href="../manager/export-pdf.php" class="nav-link" data-page="pdf">
                <i class="fas fa-file-pdf"></i>
                <span>Export PDF</span>
            </a>
        </div>
    </nav>
    
    <div class="sidebar-footer">
        <button class="sidebar-logout-btn" id="managerLogout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </button>
    </div>
</aside>

<style>
.manager-sidebar {
    width: 260px;
    background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
    color: white;
    display: flex;
    flex-direction: column;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
    overflow-y: auto;
    z-index: 100;
}

.manager-sidebar .sidebar-header {
    padding: 24px 16px;
    border-bottom: 2px solid rgba(255, 255, 255, 0.1);
}

.manager-sidebar .sidebar-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 18px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.manager-sidebar .sidebar-logo i {
    font-size: 24px;
}

.manager-sidebar .sidebar-nav {
    flex: 1;
    padding: 16px 0;
    overflow-y: auto;
}

.manager-sidebar .nav-section {
    margin-bottom: 24px;
}

.manager-sidebar .nav-section-title {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: rgba(255, 255, 255, 0.6);
    padding: 12px 16px;
    margin: 0;
}

.manager-sidebar .nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: all 0.2s;
    border-left: 3px solid transparent;
    position: relative;
}

.manager-sidebar .nav-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border-left-color: white;
}

.manager-sidebar .nav-link.active {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    border-left-color: white;
    font-weight: 500;
}

.manager-sidebar .nav-link i {
    width: 20px;
    text-align: center;
    font-size: 16px;
}

.manager-sidebar .sidebar-footer {
    padding: 16px;
    border-top: 2px solid rgba(255, 255, 255, 0.1);
    margin-top: auto;
}

.manager-sidebar .sidebar-logout-btn {
    width: 100%;
    padding: 12px;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s;
}

.manager-sidebar .sidebar-logout-btn:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.5);
}

@media (max-width: 768px) {
    .manager-sidebar {
        width: 100%;
        height: auto;
        position: static;
        flex-direction: row;
    }
    
    .manager-sidebar .sidebar-nav {
        display: none;
    }
}
</style>
