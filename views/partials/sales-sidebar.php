<!-- Sales Sidebar -->
<aside class="sales-sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-shopping-cart"></i>
            <span>Sales Panel</span>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <h3 class="nav-section-title">Dashboard</h3>
            <a href="../sales/dashboard.php" class="nav-link" data-page="dashboard">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h3 class="nav-section-title">Orders</h3>
            <a href="../sales/orders.php" class="nav-link" data-page="orders">
                <i class="fas fa-receipt"></i>
                <span>All Orders</span>
            </a>
            <a href="../sales/order-details.php" class="nav-link" data-page="details">
                <i class="fas fa-list-ul"></i>
                <span>Order Details</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h3 class="nav-section-title">Actions</h3>
            <a href="../sales/update-status.php" class="nav-link" data-page="status">
                <i class="fas fa-sync-alt"></i>
                <span>Update Status</span>
            </a>
        </div>
    </nav>
    
    <div class="sidebar-footer">
        <button class="sidebar-logout-btn" id="salesLogout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </button>
    </div>
</aside>

<style>
.sales-sidebar {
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

.sales-sidebar .sidebar-header {
    padding: 24px 16px;
    border-bottom: 2px solid rgba(255, 255, 255, 0.1);
}

.sales-sidebar .sidebar-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 18px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.sales-sidebar .sidebar-logo i {
    font-size: 24px;
}

.sales-sidebar .sidebar-nav {
    flex: 1;
    padding: 16px 0;
    overflow-y: auto;
}

.sales-sidebar .nav-section {
    margin-bottom: 24px;
}

.sales-sidebar .nav-section-title {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: rgba(255, 255, 255, 0.6);
    padding: 12px 16px;
    margin: 0;
}

.sales-sidebar .nav-link {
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

.sales-sidebar .nav-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border-left-color: white;
}

.sales-sidebar .nav-link.active {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    border-left-color: white;
    font-weight: 500;
}

.sales-sidebar .nav-link i {
    width: 20px;
    text-align: center;
    font-size: 16px;
}

.sales-sidebar .sidebar-footer {
    padding: 16px;
    border-top: 2px solid rgba(255, 255, 255, 0.1);
    margin-top: auto;
}

.sales-sidebar .sidebar-logout-btn {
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

.sales-sidebar .sidebar-logout-btn:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.5);
}

@media (max-width: 768px) {
    .sales-sidebar {
        width: 100%;
        height: auto;
        position: static;
        flex-direction: row;
    }
    
    .sales-sidebar .sidebar-nav {
        display: none;
    }
}
</style>
