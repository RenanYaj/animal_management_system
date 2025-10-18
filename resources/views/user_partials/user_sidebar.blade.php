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
            <li class="{{ Request::is('user/dashboard') ? 'active' : '' }}">
                <a href="{{ route('user.dashboard') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2">
                    <i class="fas fa-home me-3"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="{{ Request::is('user/new-survey') ? 'active' : '' }}">
                <a href="{{ route('survey.create') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2">
                    <i class="fas fa-plus-circle me-3"></i>
                    <span class="nav-text">New Survey</span>
                </a>
            </li>
            <li class="{{ Request::is('user/my-surveys') ? 'active' : '' }}">
                <a href="{{ route('user.mysurvey') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2">
                    <i class="fas fa-clipboard-list me-3"></i>
                    <span class="nav-text">My Survey</span>
                </a>
            </li>
            <li class="{{ Request::is('user/pending-survey') ? 'active' : '' }}">
                <a href="{{ route('pending.survey') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2">
                    <i class="fas fa-clock me-3"></i>
                    <span class="nav-text">Pending Survey</span>
                </a>
            </li>
            <li class="{{ Request::is('user/reports') ? 'active' : '' }}">
                <a href="{{ route('user.reports') }}" class="d-flex align-items-center text-white text-decoration-none p-3 rounded-3 mb-2">
                    <i class="fas fa-chart-bar me-3"></i>
                    <span class="nav-text">Reports</span>
                </a>
            </li>
            <li class="mt-auto">
                <form method="POST" action="{{ route('logout') }}" id="userLogoutForm">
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

<!-- Remove modal and related JS -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inventoryToggle = document.getElementById('inventoryToggle');
    const inventoryDropdown = document.getElementById('inventoryDropdown');
    const chevron = inventoryToggle.querySelector('.fa-chevron-down');

    // Initialize based on current URL
    if (window.location.pathname.includes('/admin/category') || 
        window.location.pathname.includes('/admin/supply') || 
        window.location.pathname.includes('/admin/supplier') || 
        window.location.pathname.includes('/admin/transaction')) {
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

    // Logout modal for user
    const userLogoutBtn = document.getElementById('userLogoutBtn');
    const userLogoutForm = document.getElementById('userLogoutForm');
    const logoutModalUserEl = document.getElementById('logoutModalUser');
    let logoutModalUser = null;
    if (window.bootstrap && window.bootstrap.Modal) {
        logoutModalUser = new bootstrap.Modal(logoutModalUserEl);
    } else if (window.$ && window.$.fn.modal) {
        logoutModalUser = $(logoutModalUserEl);
    }
    const confirmUserLogout = document.getElementById('confirmUserLogout');
    if (userLogoutBtn && logoutModalUser) {
        userLogoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (window.bootstrap && window.bootstrap.Modal) {
                logoutModalUser.show();
            } else if (window.$ && window.$.fn.modal) {
                logoutModalUser.modal('show');
            }
        });
    }
    if (confirmUserLogout) {
        confirmUserLogout.addEventListener('click', function() {
            userLogoutForm.submit();
        });
    }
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
    .sidebar.active .nav-text,
    .sidebar.active .sidebar-title {
        display: inline-block !important;
    }
    .sidebar.active {
        width: 260px !important;
    }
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

<!-- Bootstrap Bundle with Popper (ensure this is present before </body>) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



