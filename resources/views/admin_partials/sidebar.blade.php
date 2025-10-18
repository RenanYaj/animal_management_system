<!-- Sidebar -->
<div class="sidebar position-fixed start-0 top-0 h-100" id="sidebar" style="width: 250px; background-color: var(--primary-color); transition: all 0.3s ease; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.3); z-index: 1000; overflow-y: auto; max-height: 100vh;">
    <div class="sidebar-header p-4 border-bottom border-white border-opacity-25">
        <div class="d-flex align-items-center gap-4">
            <img src="{{ asset('images/logo1.png') }}" alt="Logo" class="logo" style="width: 45px; height: 45px; object-fit: contain;">
            <span class="sidebar-title text-white fw-bold fs-4">FurEver Care</span>
        </div>
    </div>
    <nav class="sidebar-nav p-2">
        <ul class="list-unstyled mb-0">
            <li class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2">
                    <i class="fas fa-home me-3"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="{{ Request::is('admin/animals') || Request::is('admin/petanimals') || Request::is('admin/petanimals/*') || Request::is('admin/livestock') || Request::is('admin/livestock/*') || Request::is('admin/poultry') || Request::is('admin/poultry/*') || Request::is('admin/others') || Request::is('admin/others/*') ? 'active' : '' }}">
                <a href="{{ route('admin.animals') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2">
                    <i class="fas fa-paw me-3"></i>
                    <span class="nav-text">Animals</span>
                </a>
            </li>
            <li class="{{ Request::is('admin/services') ? 'active' : '' }}">
                <a href="{{ route('admin.services') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2">
                    <i class="fas fa-stethoscope me-3"></i>
                    <span class="nav-text">Services</span>
                </a>
            </li>
            <li>
                <a class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2" id="inventoryToggle" role="button">
                    <i class="fas fa-box me-3"></i>
                    <span class="nav-text">Inventory</span>
                    <i class="fas fa-chevron-down ms-auto transition-chevron"></i>
                </a>
                <div class="inventory-dropdown" id="inventoryDropdown" style="display: none;">
                    <ul class="list-unstyled ps-4">
                        <li class="{{ Request::is('admin/category') ? 'active' : '' }}">
                            <a href="{{ route('admin.category.index') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2 {{ Request::is('admin/category') ? 'bg-secondary' : '' }}">
                                <i class="fas fa-plus-circle me-3"></i>
                                <span class="nav-text">Add Category</span>
                            </a>
                        </li>
                        <li class="{{ Request::is('admin/supplier') ? 'active' : '' }}">
                            <a href="{{ route('admin.supplier.index') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2 {{ Request::is('admin/supplier') ? 'bg-secondary' : '' }}">
                                <i class="fas fa-truck me-3"></i>
                                <span class="nav-text">Suppliers</span>
                            </a>
                        </li>
                        <li class="{{ Request::is('admin/supply') ? 'active' : '' }}">
                            <a href="{{ route('admin.supply.index') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2 {{ Request::is('admin/supply') ? 'bg-secondary' : '' }}">
                                <i class="fas fa-boxes me-3"></i>
                                <span class="nav-text">Add Supply</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="{{ Request::is('admin/add-user') ? 'active' : '' }}">
                <a href="{{ route('admin.users.create') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2">
                    <i class="fas fa-users me-3"></i>
                    <span class="nav-text">Users</span>
                </a>
            </li>
            <li class="{{ Request::is('admin/analytics') ? 'active' : '' }}">
                <a href="{{ route('admin.analytics') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2">
                    <i class="fas fa-chart-line me-3"></i>
                    <span class="nav-text">Analytics</span>
                </a>
            </li>
            <li class="{{ Request::is('admin/reports') ? 'active' : '' }}">
                <a href="{{ route('admin.reports.index') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2">
                    <i class="fas fa-file-alt me-3"></i>
                    <span class="nav-text">Reports</span>
                </a>
            </li>
            <li class="{{ Request::is('admin/decision-support') ? 'active' : '' }}">
                <a href="{{ route('admin.decision_support') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2">
                    <i class="fas fa-lightbulb me-3"></i>
                    <span class="nav-text">Decision Support</span>
                </a>
            </li>
            <li>
                
            </li>
            <li class="mt-auto">
                <form method="POST" action="{{ route('logout') }}" class="m-0" id="adminLogoutForm">
                    @csrf
                    <button type="submit" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2 w-100 border-0 bg-transparent">
                        <i class="fas fa-sign-out-alt me-3"></i>
                        <span class="nav-text">Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </nav>
</div>

<!-- Mobile Overlay -->
<div class="mobile-overlay" id="mobileOverlay" style="z-index: 999;"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inventoryToggle = document.getElementById('inventoryToggle');
    const inventoryDropdown = document.getElementById('inventoryDropdown');
    const chevron = inventoryToggle.querySelector('.fa-chevron-down');

    // Initialize based on current URL
    if (window.location.pathname.includes('/admin/category') || 
        window.location.pathname.includes('/admin/supply') || 
        window.location.pathname.includes('/admin/supplier')) {
        inventoryDropdown.style.display = 'block';
        chevron.classList.add('rotate-chevron');
    }

    inventoryToggle.addEventListener('click', function() {
        const isOpen = inventoryDropdown.style.display === 'block';
        
        if (isOpen) {
            inventoryDropdown.style.display = 'none';
            chevron.classList.remove('rotate-chevron');
        } else {
            inventoryDropdown.style.display = 'block';
            chevron.classList.add('rotate-chevron');
        }
    });
});
</script>

<style>
:root {
    --primary-color: #cc5121;
    --secondary-color: #80381D;
    --background-color: #FFC396;
}

/* Active state styles */
.sidebar-nav li.active > a,
.sidebar-nav .has-dropdown.active > a {
    background-color: var(--secondary-color) !important;
}

/* Hover styles */
.sidebar-nav a:hover {
    background-color: var(--secondary-color) !important;
}

/* Dropdown menu styles */
.sidebar-nav .dropdown-menu.show {
    max-height: 300px !important;
    transition: max-height 0.3s ease-in !important;
}

/* Dropdown icon rotation */
.dropdown-icon {
    transition: transform 0.3s ease;
}

.has-dropdown.dropdown-active .dropdown-icon {
    transform: rotate(180deg);
}

/* Desktop styles */
@media (min-width: 769px) {
    .sidebar.collapsed {
        width: 70px !important;
    }

    .sidebar.collapsed .nav-text,
    .sidebar.collapsed .sidebar-title,
    .sidebar.collapsed .dropdown-icon {
        display: none !important;
    }

    .sidebar.collapsed .sidebar-nav a {
        justify-content: center !important;
        padding: 12px !important;
        margin: 0 5px !important;
        width: calc(100% - 10px) !important;
    }

    .sidebar.collapsed .sidebar-nav a i {
        margin-right: 0 !important;
        font-size: 20px !important;
    }

    .sidebar.collapsed .has-dropdown .dropdown-menu {
        position: absolute;
        left: 70px;
        top: 0;
        width: 200px;
        background-color: var(--primary-color);
        border-radius: 0 4px 4px 0;
        display: none;
        z-index: 1001;
        box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
    }

    .sidebar.collapsed .has-dropdown:hover .dropdown-menu {
        display: block;
    }
}

/* Mobile styles */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        width: 260px !important;
    }

    .sidebar.active {
        transform: translateX(0);
    }

    .sidebar-nav a {
        padding: 12px 16px !important;
        margin: 4px 8px !important;
    }

    .sidebar-nav a i {
        font-size: 20px !important;
        width: 24px !important;
        text-align: center !important;
        display: inline-block !important;
    }

    .sidebar-nav .nav-text {
        font-size: 16px !important;
        margin-left: 12px !important;
        display: inline-block !important;
    }

    .sidebar-header {
        padding: 16px !important;
    }

    .sidebar-header img {
        width: 40px !important;
        height: 40px !important;
    }

    .sidebar-title {
        font-size: 20px !important;
    }

    .mobile-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 999;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .mobile-overlay.active {
        display: block;
        opacity: 1;
    }
}

.sidebar {
    transition: all 0.3s ease;
}

.sidebar.collapsed {
    width: 70px !important;
}

.sidebar.collapsed .nav-text,
.sidebar.collapsed .sidebar-title,
.sidebar.collapsed .dropdown-icon {
    display: none !important;
}

.sidebar.collapsed .sidebar-nav a {
    justify-content: center !important;
    padding: 12px !important;
}

.sidebar.collapsed .sidebar-nav a i {
    margin-right: 0 !important;
}

.sidebar .dropdown-menu {
    background: var(--primary-color) !important;
    color: #fff !important;
    border: none !important;
    box-shadow: none !important;
    margin-left: 0 !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
}
.sidebar .dropdown-menu .active > a,
.sidebar .dropdown-menu a:hover {
    background: var(--secondary-color) !important;
    color: #fff !important;
}

.transition-chevron {
    transition: transform 0.3s ease;
}
.rotate-chevron {
    transform: rotate(180deg);
}
</style>

