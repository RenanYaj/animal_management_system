<!-- Navbar -->
<!-- Add Font Awesome CSS link -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<!-- Add Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Current user meta for per-user notifications -->
<meta name="current-user-id" content="{{ Auth::id() }}">
<meta name="current-user-email" content="{{ Auth::user()->email }}">

<nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar" style="background-color: var(--primary-color); height: 60px; margin-left: 250px; width: calc(100% - 250px); transition: all 0.3s ease; z-index: 1001;">
    <div class="container-fluid px-3">
        <button class="btn" type="button" id="sidebarToggle" style="color: white; border: none; background: none; font-size: 24px; z-index: 1002;">
            <i class="fas fa-bars"></i>
        </button>

        <div class="ms-auto d-flex align-items-center">
            <!-- Notification Bell -->
            <div class="notification-bell me-3 position-relative">
                <button class="btn" type="button" id="notificationBell" style="color: white; border: none; background: none; font-size: 20px;">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge" id="userNotificationBadge" style="display: none;">0</span>
                </button>
            </div>
            <!-- Archive Icon -->
            <div class="archive-bucket me-3 position-relative">
                <button class="btn" type="button" id="archiveBell" style="color: white; border: none; background: none; font-size: 20px;">
                    <i class="fas fa-box-archive"></i>
                </button>
            </div>

            <div class="d-flex align-items-center text-white text-decoration-none">
                <img src="{{ auth()->user()->profile_picture ? asset('storage/' . auth()->user()->profile_picture) : asset('images/profile.jpg') }}" alt="User" class="rounded-circle me-2" style="width: 35px; height: 35px; border: 2px solid white; object-fit: cover;">
                <span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
            </div>
        </div>
    </div>
</nav>

<!-- Notification Modal -->
<div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="notificationModalLabel">Notifications</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="userNotificationsList"></div>
                <div class="d-flex justify-content-center mt-3">
                    <nav aria-label="Notifications pagination">
                        <ul class="pagination" id="userNotificationsPagination"></ul>
                    </nav>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="userMarkAllRead">Mark all as read</button>
            </div>
        </div>
    </div>
</div>

<!-- Archive Modal -->
<div class="modal fade" id="archiveModal" tabindex="-1" aria-labelledby="archiveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header justify-content-between align-items-center archive-header" style="background-color: var(--primary-color); color: #fff;">
                <h5 class="modal-title archive-title" id="archiveModalLabel" style="color:#fff;">Archive</h5>
                <div class="d-flex align-items-center gap-2 ms-auto archive-controls">
                    <div>
                        <select class="form-select form-select-sm" id="archiveSortSelect" style="min-width: 140px;">
                            <option value="newest">Newest</option>
                            <option value="oldest">Oldest</option>
                        </select>
                    </div>
                    <div class="input-group" style="max-width: 260px;">
                        <input type="text" class="form-control" id="archiveSearchInput" placeholder="Search archive...">
                        <span class="input-group-text" id="archiveSearchBtn" role="button" style="cursor:pointer;"><i class="fas fa-search"></i></span>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body">
                <div id="archiveList"></div>
                <div class="d-flex justify-content-center mt-3">
                    <nav aria-label="Archive pagination">
                        <ul class="pagination" id="archivePagination"></ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    </div>

<!-- Archive Details Modal -->
<div class="modal fade" id="archiveDetailsModal" tabindex="-1" aria-labelledby="archiveDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="archiveDetailsModalLabel">Archived Survey Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="archiveDetailsContent">
                    <div class="text-center p-3">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

<!-- Overlay for mobile -->
<div class="mobile-overlay" id="mobileOverlay"></div>

<!-- Add Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
#mainNavbar {
    transition: all 0.3s ease;
    position: fixed;
    top: 0;
    right: 0;
    background-color: var(--primary-color) !important;
}

@media (max-width: 768px) {
    #mainNavbar {
        margin-left: 0 !important;
        width: 100% !important;
        transition: all 0.3s ease;
    }

    .sidebar.active + #mainNavbar {
        margin-left: 260px !important;
        width: calc(100% - 260px) !important;
    }
}

@media (min-width: 769px) {
    .sidebar.collapsed + #mainNavbar {
        margin-left: 70px !important;
        width: calc(100% - 70px) !important;
    }
}

/* Add smooth transition for sidebar */
.sidebar {
    transition: all 0.3s ease-in-out !important;
}

.sidebar.collapsed {
    width: 70px !important;
}

.main-content {
    transition: all 0.3s ease-in-out !important;
}

/* Mobile overlay styles */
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

/* Notification Styles */
.notification-bell {
    position: relative;
    cursor: pointer;
}

.notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background-color: #ff4444;
    color: white;
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 12px;
    font-weight: bold;
}

/* Responsive styles */
@media (max-width: 768px) {
    .modal-dialog {
        margin: 10px;
        max-width: calc(100% - 20px);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mainNavbar = document.getElementById('mainNavbar');
    const mainContent = document.querySelector('.main-content');
    const mobileOverlay = document.getElementById('mobileOverlay');
    const body = document.body;
    let isMobile = window.innerWidth <= 768;

    function toggleSidebar() {
        if (isMobile) {
            // Mobile behavior
            sidebar.classList.toggle('active');
            mobileOverlay.classList.toggle('active');
            body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
        } else {
            // Desktop behavior
            sidebar.classList.toggle('collapsed');
            body.classList.toggle('sidebar-collapsed');
            
            // Update navbar and main content
            if (sidebar.classList.contains('collapsed')) {
                mainNavbar.style.marginLeft = '70px';
                mainNavbar.style.width = 'calc(100% - 70px)';
                mainContent.style.marginLeft = '70px';
                mainContent.style.width = 'calc(100% - 70px)';
            } else {
                mainNavbar.style.marginLeft = '250px';
                mainNavbar.style.width = 'calc(100% - 250px)';
                mainContent.style.marginLeft = '250px';
                mainContent.style.width = 'calc(100% - 250px)';
            }
        }
    }

    // Toggle button click handler
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }

    // Handle overlay click
    mobileOverlay.addEventListener('click', function() {
        if (sidebar.classList.contains('active')) {
            toggleSidebar();
        }
    });

    // Handle window resize
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            const wasIsMobile = isMobile;
            isMobile = window.innerWidth <= 768;

            // Only reset if switching between mobile and desktop modes
            if (wasIsMobile !== isMobile) {
                // Reset all states
                sidebar.classList.remove('active', 'collapsed');
                mobileOverlay.classList.remove('active');
                body.classList.remove('sidebar-collapsed');
                body.style.overflow = '';
                
                // Reset navbar and main content
                if (isMobile) {
                    mainNavbar.style.marginLeft = '0';
                    mainNavbar.style.width = '100%';
                    mainContent.style.marginLeft = '0';
                    mainContent.style.width = '100%';
                } else {
                    mainNavbar.style.marginLeft = '250px';
                    mainNavbar.style.width = 'calc(100% - 250px)';
                    mainContent.style.marginLeft = '250px';
                    mainContent.style.width = 'calc(100% - 250px)';
                }
            }
        }, 250);
    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e) {
        if (isMobile && sidebar && 
            sidebar.classList.contains('active') && 
            !sidebar.contains(e.target) && 
            !(sidebarToggle && sidebarToggle.contains(e.target))) {
            toggleSidebar();
        }
    });

    // ---------------- User Notifications Logic ----------------
    const notificationBell = document.getElementById('notificationBell');
    const notificationModalEl = document.getElementById('notificationModal');
    const notificationModal = notificationModalEl ? new bootstrap.Modal(notificationModalEl) : null;
    const notificationsList = document.getElementById('userNotificationsList');
    const pagination = document.getElementById('userNotificationsPagination');
    const badge = document.getElementById('userNotificationBadge');
    const markAllBtn = document.getElementById('userMarkAllRead');

    const currentUserId = document.querySelector('meta[name="current-user-id"]')?.content || 'guest';

    function getStoreKey(base) { return base + '_user_' + currentUserId; }

    function getNotifStore() {
        try { return JSON.parse(localStorage.getItem(getStoreKey('userNotifStore')) || '{}'); } catch(e) { return {}; }
    }
    function saveNotifStore(store) { try { localStorage.setItem(getStoreKey('userNotifStore'), JSON.stringify(store)); } catch(e) {} }

    function isBadgeHidden() {
        try { return localStorage.getItem(getStoreKey('notifBadgeHidden')) === '1'; } catch(e) { return false; }
    }
    function hideBadgePersist() {
        try { localStorage.setItem(getStoreKey('notifBadgeHidden'), '1'); } catch(e) {}
        badge.style.display = 'none';
        badge.textContent = '';
    }
    function showBadgeIfAny(hasAny) {
        if (hasAny && !isBadgeHidden()) {
            badge.textContent = '1';
            badge.style.display = 'inline';
        } else {
            badge.style.display = 'none';
        }
    }

    // Relative time helper
    function timeAgo(input) {
        const now = Date.now();
        const then = input instanceof Date ? input.getTime() : (typeof input === 'number' ? input : Date.parse(input));
        const diffSec = Math.max(0, Math.floor((now - then) / 1000));
        if (diffSec < 60) return diffSec <= 1 ? 'Just now' : diffSec + ' secs ago';
        const mins = Math.floor(diffSec / 60);
        if (mins < 60) return mins === 1 ? '1 min ago' : mins + ' mins ago';
        const hours = Math.floor(mins / 60);
        if (hours < 24) return hours === 1 ? '1 hour ago' : hours + ' hours ago';
        const days = Math.floor(hours / 24);
        if (days < 30) return days === 1 ? '1 day ago' : days + ' days ago';
        const months = Math.floor(days / 30);
        if (months < 12) return months === 1 ? '1 month ago' : months + ' months ago';
        const years = Math.floor(months / 12);
        return years === 1 ? '1 year ago' : years + ' years ago';
    }

    function buildPendingSurveyItems(pending) {
        const store = getNotifStore();
        const now = Date.now();
        const fiveDaysMs = 5 * 24 * 60 * 60 * 1000;
        const items = [];

        (pending || []).forEach(survey => {
            const ownerFirst = survey.ownerInfo?.firstname || survey.firstname || '';
            const ownerLast = survey.ownerInfo?.lastname || survey.lastname || '';
            const ownerName = (ownerFirst + ' ' + ownerLast).trim() || 'Unknown Owner';
            const key = 'pending:' + (survey.id || Math.random());

            // Expire after 5 days from first seen
            if (store[key] && (now - store[key].firstSeen) > fiveDaysMs) return;
            const isNew = !store[key];
            if (isNew) store[key] = { firstSeen: now };

            const seenAgo = timeAgo(store[key].firstSeen);
            const title = 'Pending survey to sync';
            const text = `Please sync (${ownerName})`;

            const html = `
                <div class="notification-item mb-3 p-3 border rounded"${isNew ? ' style="background-color: #f1f3f5;"' : ''}>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-cloud-upload-alt text-warning me-2"></i>
                                <h6 class="mb-0">${title}</h6>
                            </div>
                            <p class="mb-1">${text}</p>
                        </div>
                        <div class="text-muted ms-3 align-self-center"><small>${seenAgo}</small></div>
                    </div>
                </div>`;
            items.push({ key, html });
        });

        saveNotifStore(store);
        return items;
    }

    function buildConnectivityItems(onlineNow, hasPending) {
        const store = getNotifStore();
        const now = Date.now();
        const fiveDaysMs = 5 * 24 * 60 * 60 * 1000;
        const items = [];
        if (!onlineNow || !hasPending) return items;
        const key = 'conn:online-back';
        if (store[key] && (now - store[key].firstSeen) > fiveDaysMs) {
            // expired -> forget
            delete store[key];
        }
        if (!store[key]) {
            store[key] = { firstSeen: now };
        }
        const seenAgo = timeAgo(store[key].firstSeen);
        const html = `
            <div class="notification-item mb-3 p-3 border rounded" style="background-color: #f1f3f5;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-wifi text-success me-2"></i>
                            <h6 class="mb-0">Internet is back</h6>
                        </div>
                        <p class="mb-1">You can sync your pending surveys now.</p>
                    </div>
                    <div class="text-muted ms-3 align-self-center"><small>${seenAgo}</small></div>
                </div>
            </div>`;
        saveNotifStore(store);
        return [{ key, html }];
    }

    function renderUserNotifications() {
        const store = getNotifStore();
        const allItems = window.__userNotifItems || [];
        // Pagination (5 per page)
        const pageSize = 5;
        const totalPages = Math.max(1, Math.ceil(allItems.length / pageSize));
        const currentPage = window.__userNotifPage || 1;
        const page = Math.min(Math.max(1, currentPage), totalPages);
        window.__userNotifPage = page;

        function renderPage(p) {
            const start = (p - 1) * pageSize;
            const end = start + pageSize;
            const pageItems = allItems.slice(start, end);
            notificationsList.innerHTML = pageItems.length ? pageItems.map(i => i.html).join('') : '<div class="text-center p-3">No notifications</div>';
            // Badge: show if any unless hidden
            showBadgeIfAny(allItems.length > 0);

            // Render pagination controls
            pagination.innerHTML = '';
            if (totalPages > 1) {
                const prevLi = document.createElement('li');
                prevLi.className = 'page-item' + (p === 1 ? ' disabled' : '');
                prevLi.innerHTML = '<a class="page-link" href="#">&laquo;</a>';
                prevLi.onclick = function(e){ e.preventDefault(); if (p > 1) { window.__userNotifPage = p - 1; renderPage(p - 1); } };
                pagination.appendChild(prevLi);

                for (let i = 1; i <= totalPages; i++) {
                    const li = document.createElement('li');
                    li.className = 'page-item' + (i === p ? ' active' : '');
                    li.innerHTML = '<a class="page-link" href="#">' + i + '</a>';
                    li.onclick = function(e){ e.preventDefault(); window.__userNotifPage = i; renderPage(i); };
                    pagination.appendChild(li);
                }

                const nextLi = document.createElement('li');
                nextLi.className = 'page-item' + (p === totalPages ? ' disabled' : '');
                nextLi.innerHTML = '<a class="page-link" href="#">&raquo;</a>';
                nextLi.onclick = function(e){ e.preventDefault(); if (p < totalPages) { window.__userNotifPage = p + 1; renderPage(p + 1); } };
                pagination.appendChild(nextLi);
            }
        }

        renderPage(page);
    }

    async function loadUserNotifications() {
        const store = getNotifStore();
        const now = Date.now();
        const fiveDaysMs = 5 * 24 * 60 * 60 * 1000;

        // Clean up expired entries
        Object.keys(store).forEach(k => { if ((now - store[k].firstSeen) > fiveDaysMs) delete store[k]; });
        saveNotifStore(store);

        let surveys = [];
        try {
            if (window.offlineStorage && window.offlineStorage.getPendingSurveys) {
                const all = await window.offlineStorage.getPendingSurveys();
                surveys = (all || []).filter(s => String(s.user?.id || '') === String(currentUserId));
            }
        } catch (e) {
            console.error('Error loading offline surveys for notifications:', e);
        }

        const pendingItems = buildPendingSurveyItems(surveys.filter(s => s.status === 'offline' || s.status === 'failed'));
        const connectivityItems = buildConnectivityItems(navigator.onLine, surveys.length > 0);

        window.__userNotifItems = [...pendingItems, ...connectivityItems];
        renderUserNotifications();
    }

    // Events
    if (notificationBell && notificationModal) {
        notificationBell.addEventListener('click', function() {
            loadUserNotifications().then(() => notificationModal.show());
        });
    }

    if (markAllBtn) {
        markAllBtn.addEventListener('click', function() {
            hideBadgePersist();
            notificationModal.hide();
        });
    }

    // Initialize badge state on load
    loadUserNotifications();

    // Update on connectivity changes
    window.addEventListener('online', () => loadUserNotifications());
    window.addEventListener('offline', () => loadUserNotifications());

    // ---------------- Archive Logic ----------------
    const archiveBtn = document.getElementById('archiveBell');
    const archiveModalEl = document.getElementById('archiveModal');
    const archiveModal = archiveModalEl ? new bootstrap.Modal(archiveModalEl) : null;
    const archiveList = document.getElementById('archiveList');
    const archivePagination = document.getElementById('archivePagination');
    const archiveSearchInput = document.getElementById('archiveSearchInput');
    const archiveSearchBtn = document.getElementById('archiveSearchBtn');
    let archivePage = 1;

    function renderArchivePagination(meta, search) {
        archivePagination.innerHTML = '';
        if (!meta || meta.last_page <= 1) return;
        const buildItem = (label, page, disabled, active) => {
            const li = document.createElement('li');
            li.className = 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
            const a = document.createElement('a');
            a.className = 'page-link';
            a.href = '#';
            a.textContent = label;
            a.onclick = function(e){ e.preventDefault(); if (!disabled) { archivePage = page; loadArchive(search); } };
            li.appendChild(a);
            archivePagination.appendChild(li);
        };
        buildItem('«', Math.max(1, meta.current_page - 1), meta.current_page === 1, false);
        // Keep page range compact if many pages
        const start = Math.max(1, meta.current_page - 2);
        const end = Math.min(meta.last_page, meta.current_page + 2);
        for (let i = start; i <= end; i++) buildItem(String(i), i, false, i === meta.current_page);
        buildItem('»', Math.min(meta.last_page, meta.current_page + 1), meta.current_page === meta.last_page, false);
    }

    function rowHtml(item) {
        const owner = item.owner?.name || '';
        const bgy = item.barangay?.barangay_name || '';
        const when = item.deleted_at ? new Date(item.deleted_at).toLocaleString() : '';
        return `
            <div class="notification-item mb-3 p-3 border rounded">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-box-archive text-secondary me-2"></i>
                            <h6 class="mb-0">${owner || 'Archived Survey'}</h6>
                        </div>
                        <p class="mb-1">Barangay: ${bgy}</p>
                        <small class="text-muted">Deleted: ${when}</small>
                    </div>
                    <div class="d-flex ms-3 gap-2">
                        <button class="btn btn-sm btn-info" data-action="view" data-id="${item.id}" title="View"><i class="fas fa-eye"></i> <span class="d-none d-sm-inline ms-1">View</span></button>
                        <button class="btn btn-sm btn-primary" data-action="restore" data-id="${item.id}" title="Restore"><i class="fas fa-rotate-left"></i> <span class="d-none d-sm-inline ms-1">Restore</span></button>
                        <button class="btn btn-sm btn-danger" data-action="delete" data-id="${item.id}" title="Delete"><i class="fas fa-trash"></i> <span class="d-none d-sm-inline ms-1">Delete</span></button>
                    </div>
                </div>
            </div>`;
    }

    function attachArchiveRowHandlers() {
        if (!archiveList) return;
        archiveList.querySelectorAll('button[data-action]')?.forEach(btn => {
            btn.addEventListener('click', function(){
                const id = this.getAttribute('data-id');
                const action = this.getAttribute('data-action');
                const token = document.querySelector('meta[name="csrf-token"]').content;
                if (action === 'view') {
                    // Load details and show in modal
                    const details = document.getElementById('archiveDetailsContent');
                    if (details) {
                        details.innerHTML = '<div class="text-center p-3"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>';
                    }
                    fetch(`/user/archive/${id}`, { headers: { 'Accept': 'application/json' }})
                        .then(r => r.json())
                        .then(data => {
                            if (data.status === 'success' && data.survey) {
                                const s = data.survey;
                                const barangay = s.barangayInfo || {};
                                const owner = s.ownerInfo || {};
                                const household = s.householdInfo || {};
                                const animals = Array.isArray(s.animalInfo) ? s.animalInfo : [];
                                const ownerName = [owner.firstname, owner.middlename, owner.lastname, owner.suffix].filter(Boolean).join(' ');
                                const animalsHtml = animals.length ? animals.map((a, i) => `
                                    <div class="mb-2">
                                        ${a.name ? `<div><strong>Name:</strong> ${a.name}</div>` : ''}
                                        <div><strong>Type:</strong> ${a.type || ''}</div>
                                        ${a.breed ? `<div><strong>Breed:</strong> ${a.breed}</div>` : ''}
                                        ${a.age ? `<div><strong>Age:</strong> ${a.age}</div>` : ''}
                                        ${a.gender ? `<div><strong>Gender:</strong> ${a.gender}</div>` : ''}
                                        <div><strong>Quantity:</strong> ${a.quantity ?? ''}</div>
                                        ${a.vaccination_status ? `<div><strong>Vaccination Status:</strong> ${a.vaccination_status}</div>` : ''}
                                        ${a.vaccination_date ? `<div><strong>Vaccination Date:</strong> ${a.vaccination_date}</div>` : ''}
                                        ${a.birthdate ? `<div><strong>Birthdate:</strong> ${a.birthdate}</div>` : ''}
                                    </div>`).join('') : '<div class="text-muted">No animals</div>';
                                const html = `
                                    <div class="mb-3">
                                        <h6>Barangay Information</h6>
                                        <div>Barangay: ${barangay.barangay_name || ''}</div>
                                        <div>Zipcode: ${barangay.zipcode || ''}</div>
                                        <div>City: ${barangay.city || ''}</div>
                                        <div>Province: ${barangay.province || ''}</div>
                                    </div>
                                    <div class="mb-3">
                                        <h6>Owner Information</h6>
                                        <div>Name: ${ownerName || ''}</div>
                                        ${owner.contact_number ? `<div>Contact: ${owner.contact_number}</div>` : ''}
                                    </div>
                                    <div class="mb-3">
                                        <h6>Household Information</h6>
                                        ${household.household_number ? `<div>Number: ${household.household_number}</div>` : ''}
                                        ${household.household_type ? `<div>Type: ${household.household_type}</div>` : ''}
                                        ${household.purok ? `<div>Purok: ${household.purok}</div>` : ''}
                                        ${household.survey_date ? `<div>Survey Date: ${household.survey_date}</div>` : ''}
                                    </div>
                                    <div>
                                        <h6>Animals</h6>
                                        ${animalsHtml}
                                    </div>`;
                                if (details) details.innerHTML = html;
                                const m = new bootstrap.Modal(document.getElementById('archiveDetailsModal'));
                                m.show();
                            } else {
                                if (details) details.innerHTML = '<div class="text-danger">Failed to load details</div>';
                            }
                        })
                        .catch(() => { if (details) details.innerHTML = '<div class="text-danger">Failed to load details</div>'; });
                } else if (action === 'restore') {
                    if (!confirm('Are you sure you want to restore this survey?')) return;
                    fetch(`/user/archive/${id}/restore`, { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' } })
                        .then(r => r.json()).then(() => {
                            loadArchive(archiveSearchInput.value);
                            // Show success alert inside the Archive modal
                            const modalBody = document.querySelector('#archiveModal .modal-body');
                            if (modalBody) {
                                const alertDiv = document.createElement('div');
                                alertDiv.className = 'alert alert-success alert-dismissible fade show';
                                alertDiv.role = 'alert';
                                alertDiv.innerHTML = 'Survey restored successfully!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                                modalBody.insertBefore(alertDiv, modalBody.firstChild);
                                setTimeout(function(){
                                    try { bootstrap.Alert.getOrCreateInstance(alertDiv).close(); } catch(_) {}
                                }, 2000);
                            }
                        });
                } else if (action === 'delete') {
                    if (!confirm('Are you sure you want to delete this survey permanently?')) return;
                    fetch(`/user/archive/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' } })
                        .then(r => r.json()).then(() => {
                            loadArchive(archiveSearchInput.value);
                            const container = document.querySelector('.main-content') || document.body;
                            const alertDiv = document.createElement('div');
                            alertDiv.className = 'alert alert-success alert-dismissible fade show';
                            alertDiv.role = 'alert';
                            alertDiv.innerHTML = 'Survey deleted permanently!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                            if (container.firstChild) {
                                container.insertBefore(alertDiv, container.firstChild.nextSibling);
                            } else {
                                container.appendChild(alertDiv);
                            }
                            setTimeout(function(){
                                try { bootstrap.Alert.getOrCreateInstance(alertDiv).close(); } catch(_) {}
                            }, 2000);
                        });
                }
            });
        });
    }

    function loadArchive(search) {
        const params = new URLSearchParams({ page: String(archivePage) });
        if (search) params.set('search', search);
        const sort = document.getElementById('archiveSortSelect')?.value || 'newest';
        params.set('sort', sort);
        fetch(`/user/archive?${params.toString()}`, { headers: { 'Accept': 'application/json' }})
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    const items = data.data || [];
                    archiveList.innerHTML = items.length ? items.map(rowHtml).join('') : '<div class="text-center p-3">No archived items</div>';
                    renderArchivePagination(data.meta, search);
                    // reflect current sort from server if provided
                    if (data.meta && data.meta.sort) {
                        const sel = document.getElementById('archiveSortSelect');
                        if (sel) sel.value = data.meta.sort;
                    }
                    attachArchiveRowHandlers();
                } else {
                    archiveList.innerHTML = '<div class="text-center p-3 text-danger">Failed to load archive</div>';
                }
            })
            .catch(() => archiveList.innerHTML = '<div class="text-center p-3 text-danger">Failed to load archive</div>')
    }

    if (archiveBtn && archiveModal) {
        archiveBtn.addEventListener('click', function(){
            archivePage = 1;
            loadArchive(archiveSearchInput ? archiveSearchInput.value : '');
            archiveModal.show();
        });
    }
    function maybeResetToAll() {
        if (archiveSearchInput && archiveSearchInput.value.trim() === '') {
            archivePage = 1;
            loadArchive('');
        }
    }
    if (archiveSearchBtn) archiveSearchBtn.addEventListener('click', function(){ archivePage = 1; loadArchive(archiveSearchInput ? archiveSearchInput.value : ''); });
    if (archiveSearchInput) archiveSearchInput.addEventListener('keydown', function(e){ if (e.key === 'Enter') { e.preventDefault(); archivePage = 1; loadArchive(archiveSearchInput.value); }});
    if (archiveSearchInput) archiveSearchInput.addEventListener('input', maybeResetToAll);
    const archiveSortSelect = document.getElementById('archiveSortSelect');
    if (archiveSortSelect) archiveSortSelect.addEventListener('change', function(){ archivePage = 1; loadArchive(archiveSearchInput ? archiveSearchInput.value : ''); });
});
</script> 

<style>
/* Archive modal header controls responsive behavior */
@media (max-width: 576px) {
    .archive-controls { width: 100%; margin-top: 8px; gap: 8px; }
    .archive-controls > div,
    .archive-controls .input-group { flex: 1 1 0; min-width: 0; max-width: none !important; }
    .archive-controls select { width: 100%; }
    .archive-header { flex-direction: column; align-items: flex-start !important; }
    .archive-title { width: 100%; margin-bottom: 6px; }
}
</style>