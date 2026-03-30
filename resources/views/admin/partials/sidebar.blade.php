<aside class="sidebar">
    <div class="brand">
        <div class="brand-logo">D</div>
        <h2 style="font-weight: 800; font-size: 1.5rem; letter-spacing: -1px;">DOKAN.</h2>
    </div>
    
    <ul class="nav-list">
        <li class="nav-item">
            <a href="/admin/dashboard" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" onclick="closeSidebarOnMobile()">
                <i class="fa-solid fa-house-chimney"></i>
                <span>Overview</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link" onclick="closeSidebarOnMobile()">
                <i class="fa-solid fa-layer-group"></i>
                <span>Inventory</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link" onclick="closeSidebarOnMobile()">
                <i class="fa-solid fa-cart-shopping"></i>
                <span>Orders</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link" onclick="closeSidebarOnMobile()">
                <i class="fa-solid fa-user-group"></i>
                <span>Customers</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link" onclick="closeSidebarOnMobile()">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Analytics</span>
            </a>
        </li>
    </ul>

    <div style="margin-top: auto; padding: 0 0.5rem;">
        <a href="javascript:void(0)" onclick="logout()" class="nav-link" style="color: #ef4444;">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <span class="secure-logout-text">Secure Logout</span>
        </a>
    </div>
</aside>
