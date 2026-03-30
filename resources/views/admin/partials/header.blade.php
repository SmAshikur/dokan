<nav class="top-nav">
    <div style="display: flex; align-items: center; gap: 1.5rem;">
        <button onclick="toggleSidebar()" style="background: var(--surface); border: 1px solid var(--surface-accent); color: white; width: 45px; height: 45px; border-radius: 12px; cursor: pointer; transition: all 0.3s;">
            <i class="fa-solid fa-bars-staggered" id="toggle-icon"></i>
        </button>
        <div class="search-container">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Search commands, data or users...">
        </div>
    </div>
    <div class="user-meta">
        <!-- Theme Switcher -->
        <div style="position: relative;">
            <div class="icon-trigger" onclick="toggleThemeDropdown(event)" title="Change Theme">
                <i class="fa-solid fa-palette"></i>
            </div>
            <div class="theme-dropdown" id="theme-dropdown">
                <div style="padding-bottom: 0.75rem; font-size: 0.7rem; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Themes</div>
                <div class="theme-grid">
                    <div class="theme-dot" onclick="setTheme('dark')" style="background: #030712;" title="Dark"></div>
                    <div class="theme-dot" onclick="setTheme('white')" style="background: #ffffff; border: 1px solid #ddd;" title="White"></div>
                    <div class="theme-dot" onclick="setTheme('bluedeep')" style="background: #1e40af;" title="Deep Blue"></div>
                    <div class="theme-dot" onclick="setTheme('bluelite')" style="background: #93c5fd;" title="Lite Blue"></div>
                    <div class="theme-dot" onclick="setTheme('greendeep')" style="background: #064e3b;" title="Deep Green"></div>
                    <div class="theme-dot" onclick="setTheme('greenlite')" style="background: #4ade80;" title="Lite Green"></div>
                    <div class="theme-dot" onclick="setTheme('reddeep')" style="background: #7f1d1d;" title="Deep Red"></div>
                    <div class="theme-dot" onclick="setTheme('redlite')" style="background: #fca5a5;" title="Lite Red"></div>
                    <div class="theme-dot" onclick="setTheme('yellow')" style="background: #f59e0b;" title="Yellow"></div>
                    <div class="theme-dot" onclick="setTheme('purple')" style="background: #7c3aed;" title="Purple"></div>
                    <div class="theme-dot" onclick="setTheme('goldel')" style="background: #eab308;" title="Gold Edition"></div>
                </div>
            </div>
        </div>

        <div class="icon-trigger" title="Notifications">
            <i class="fa-regular fa-bell"></i>
            <div class="notification-badge"></div>
        </div>

        <div class="profile-pill" onclick="toggleProfileDropdown(event)">
            <div class="avatar-circle" id="admin-init">A</div>
            <div style="padding-right: 0.5rem;" class="secure-logout-text">
                <div style="font-size: 0.85rem; font-weight: 600;" id="admin-name-text">Neo Admin</div>
                <div style="font-size: 0.7rem; color: var(--text-secondary);">Enterprise Plan</div>
            </div>
            <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem; color: var(--text-secondary);"></i>
            
            <!-- Dropdown -->
            <div class="profile-dropdown" id="profile-dropdown">
                <a href="#" class="dropdown-item">
                    <i class="fa-regular fa-user"></i>
                    <span>My Profile</span>
                </a>
                <a href="#" class="dropdown-item">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </a>
                <hr style="border: 0; border-top: 1px solid var(--surface-accent); margin: 0.5rem 0;">
                <a href="javascript:void(0)" onclick="logout()" class="dropdown-item" style="color: #ef4444;">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </div>
</nav>
