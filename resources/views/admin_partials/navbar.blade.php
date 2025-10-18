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
                    <span class="notification-badge" id="notificationBadge" style="display: none; position: absolute; top: -5px; right: -5px; background-color: red; color: white; border-radius: 50%; padding: 2px 6px; font-size: 12px;">0</span>
                </button>
            </div>
            
            <!-- Archive Icon -->
            <div class="archive-bucket me-3 position-relative">
                <button class="btn" type="button" id="adminArchiveBell" style="color: white; border: none; background: none; font-size: 20px;">
                    <i class="fas fa-box-archive"></i>
                </button>
            </div>

            <div class="d-flex align-items-center text-white text-decoration-none">
                <img src="{{ Auth::user()->profile_picture ? asset(Auth::user()->profile_picture) : asset('images/profile.jpg') }}" alt="Profile" class="rounded-circle me-2" style="width: 35px; height: 35px; border: 2px solid white;">
                <span>{{ Auth::user()->name }}</span>
            </div>
        </div>
    </div>
</nav>

<!-- Admin Archive Modal -->
<div class="modal fade" id="adminArchiveModal" tabindex="-1" aria-labelledby="adminArchiveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header justify-content-between align-items-center archive-header" style="background-color: var(--primary-color); color: #fff;">
                <h5 class="modal-title archive-title" id="adminArchiveModalLabel" style="color:#fff;">Archive</h5>
                <div class="d-flex align-items-center gap-2 ms-auto archive-controls">
                    <div>
                        <select class="form-select form-select-sm" id="adminArchiveSortSelect" style="min-width: 140px;">
                            <option value="newest">Newest</option>
                            <option value="oldest">Oldest</option>
                        </select>
                    </div>
                    <div class="input-group" style="max-width: 260px;">
                        <input type="text" class="form-control" id="adminArchiveSearchInput" placeholder="Search archive...">
                        <span class="input-group-text" id="adminArchiveSearchBtn" role="button" style="cursor:pointer;"><i class="fas fa-search"></i></span>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body">
                <div id="adminArchiveList"></div>
                <div class="d-flex justify-content-center mt-3">
                    <nav aria-label="Archive pagination">
                        <ul class="pagination" id="adminArchivePagination"></ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Admin Archive Details Modal -->
<div class="modal fade" id="adminArchiveDetailsModal" tabindex="-1" aria-labelledby="adminArchiveDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adminArchiveDetailsModalLabel">Archived Item Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="adminArchiveDetailsContent">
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

<!-- Notification Modal -->
<div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="notificationModalLabel">Notifications</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="notificationsList">
                    <!-- Notifications will be loaded here -->
                </div>
                <div class="d-flex justify-content-center mt-3">
                    <nav aria-label="Notifications pagination">
                        <ul class="pagination" id="notificationsPagination"></ul>
                    </nav>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="markAllReadBtn">Mark all as read</button>
            </div>
        </div>
    </div>
</div>





<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sidebar toggle functionality
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mainNavbar = document.getElementById('mainNavbar');
    const mainContent = document.querySelector('.main-content');
    const body = document.body;
    let isMobile = window.innerWidth <= 768;

    function toggleSidebar() {
        if (isMobile) {
            sidebar.classList.toggle('active');
            body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
        } else {
            sidebar.classList.toggle('collapsed');
            body.classList.toggle('sidebar-collapsed');
            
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

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }

    // Removed mobileOverlay usage (element no longer exists)

    window.addEventListener('resize', function() {
        const wasIsMobile = isMobile;
        isMobile = window.innerWidth <= 768;

        if (wasIsMobile !== isMobile) {
            sidebar.classList.remove('active', 'collapsed');
            body.classList.remove('sidebar-collapsed');
            body.style.overflow = '';
            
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
    });

    // Notification functionality
    const notificationBell = document.getElementById('notificationBell');
    const notificationModal = new bootstrap.Modal(document.getElementById('notificationModal'));

    notificationBell.addEventListener('click', function() {
        loadNotifications();
        loadSupplyAlerts();
        loadRecentActivities();
        notificationModal.show();
    });

    // Mark all as read: hide badge and close modal
    const markAllBtn = document.getElementById('markAllReadBtn');
    if (markAllBtn) {
        markAllBtn.addEventListener('click', function() {
            const badge = document.getElementById('notificationBadge');
            if (badge) {
                badge.style.display = 'none';
                badge.textContent = '';
            }
            try { localStorage.setItem('notifBadgeHidden', '1'); } catch(e) {}
            window.__notifOverrideHidden = true;
            notificationModal.hide();
        });
    }

    // Load notifications every 30 seconds
    setInterval(() => { loadNotifications(); loadSupplyAlerts(); loadRecentActivities(); }, 30000);
    
    // Initial load of notifications
    // Respect persisted badge hidden state
    try {
        if (localStorage.getItem('notifBadgeHidden') === '1') {
            const badge = document.getElementById('notificationBadge');
            if (badge) badge.style.display = 'none';
            window.__notifOverrideHidden = true;
        }
    } catch(e) {}
    loadNotifications();
    loadSupplyAlerts();
    loadRecentActivities();

    // ---------------- Admin Archive Logic ----------------
    const adminArchiveBtn = document.getElementById('adminArchiveBell');
    const adminArchiveModalEl = document.getElementById('adminArchiveModal');
    const adminArchiveModal = adminArchiveModalEl ? new bootstrap.Modal(adminArchiveModalEl) : null;
    const adminArchiveList = document.getElementById('adminArchiveList');
    const adminArchivePagination = document.getElementById('adminArchivePagination');
    const adminArchiveSearchInput = document.getElementById('adminArchiveSearchInput');
    const adminArchiveSearchBtn = document.getElementById('adminArchiveSearchBtn');
    let adminArchivePage = 1;

    function renderAdminArchivePagination(meta, search) {
        adminArchivePagination.innerHTML = '';
        if (!meta || meta.last_page <= 1) return;
        const buildItem = (label, page, disabled, active) => {
            const li = document.createElement('li');
            li.className = 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
            const a = document.createElement('a');
            a.className = 'page-link';
            a.href = '#';
            a.textContent = label;
            a.onclick = function(e){ e.preventDefault(); if (!disabled) { adminArchivePage = page; loadAdminArchive(search); } };
            li.appendChild(a);
            adminArchivePagination.appendChild(li);
        };
        buildItem('«', Math.max(1, meta.current_page - 1), meta.current_page === 1, false);
        const start = Math.max(1, meta.current_page - 2);
        const end = Math.min(meta.last_page, meta.current_page + 2);
        for (let i = start; i <= end; i++) buildItem(String(i), i, false, i === meta.current_page);
        buildItem('»', Math.min(meta.last_page, meta.current_page + 1), meta.current_page === meta.last_page, false);
    }

    function adminRowHtml(item) {
        const when = item.deleted_at ? new Date(item.deleted_at).toLocaleString() : '';
        const typeBadge = getTypeBadge(item.type);
        return `
            <div class="notification-item mb-3 p-3 border rounded">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-box-archive text-secondary me-2"></i>
                            <h6 class="mb-0">${item.title}</h6>
                            ${typeBadge}
                        </div>
                        <p class="mb-1">${item.description}</p>
                        <small class="text-muted">Deleted: ${when}</small>
                    </div>
                    <div class="d-flex ms-3 gap-2">
                        <button class="btn btn-sm btn-info" data-action="view" data-id="${item.id}" data-model-type="${item.model_type}" data-model-id="${item.model_id}" title="View"><i class="fas fa-eye"></i> <span class="d-none d-sm-inline ms-1">View</span></button>
                        <button class="btn btn-sm btn-primary" data-action="restore" data-id="${item.id}" data-model-type="${item.model_type}" data-model-id="${item.model_id}" title="Restore"><i class="fas fa-rotate-left"></i> <span class="d-none d-sm-inline ms-1">Restore</span></button>
                        <button class="btn btn-sm btn-danger" data-action="delete" data-id="${item.id}" data-model-type="${item.model_type}" data-model-id="${item.model_id}" title="Delete"><i class="fas fa-trash"></i> <span class="d-none d-sm-inline ms-1">Delete</span></button>
                    </div>
                </div>
            </div>`;
    }

    function getTypeBadge(type) {
        const badges = {
            'Animal Survey': '<span class="badge bg-primary ms-2">Animal Survey</span>',
            'Service': '<span class="badge bg-success ms-2">Service</span>',
            'Category': '<span class="badge bg-info ms-2">Category</span>',
            'Supplier': '<span class="badge bg-warning ms-2">Supplier</span>',
            'Supply': '<span class="badge bg-secondary ms-2">Supply</span>',
            'User': '<span class="badge bg-dark ms-2">User</span>'
        };
        return badges[type] || '<span class="badge bg-light text-dark ms-2">Unknown</span>';
    }

    function attachAdminArchiveRowHandlers() {
        if (!adminArchiveList) return;
        adminArchiveList.querySelectorAll('button[data-action]')?.forEach(btn => {
            btn.addEventListener('click', function(){
                const id = this.getAttribute('data-id');
                const action = this.getAttribute('data-action');
                const modelType = this.getAttribute('data-model-type');
                const modelId = this.getAttribute('data-model-id');
                const token = document.querySelector('meta[name="csrf-token"]').content;
                
                if (action === 'view') {
                    // Load details and show in modal
                    const details = document.getElementById('adminArchiveDetailsContent');
                    if (details) {
                        details.innerHTML = '<div class="text-center p-3"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>';
                    }
                    
                    const item = window.adminArchiveItems?.find(i => i.id == id);
                    if (item) {
                        let html = '';
                        if (item.type === 'Animal Survey') {
                            const barangay = item.barangay || {};
                            const owner = item.owner || {};
                            const household = item.household || {};
                            const animals = item.animals || [];
                            
                            const ownerName = owner.name || 'N/A';
                            const barangayName = barangay.barangay_name || 'N/A';
                            const zipcode = barangay.zipcode || 'N/A';
                            const city = barangay.city || 'N/A';
                            const province = barangay.province || 'N/A';
                            
                            html = `
                                <div class="mb-3">
                                    <h6>Barangay Information</h6>
                                    <div><strong>Barangay:</strong> ${barangayName}</div>
                                    <div><strong>Zipcode:</strong> ${zipcode}</div>
                                    <div><strong>City:</strong> ${city}</div>
                                    <div><strong>Province:</strong> ${province}</div>
                                </div>
                                <div class="mb-3">
                                    <h6>Owner Information</h6>
                                    <div><strong>Name:</strong> ${ownerName}</div>
                                    ${owner.contact_number ? `<div><strong>Contact:</strong> ${owner.contact_number}</div>` : ''}
                                </div>
                                <div class="mb-3">
                                    <h6>Household Information</h6>
                                    ${household.household_number ? `<div><strong>Number:</strong> ${household.household_number}</div>` : ''}
                                    ${household.household_type ? `<div><strong>Type:</strong> ${household.household_type}</div>` : ''}
                                    ${household.purok ? `<div><strong>Purok:</strong> ${household.purok}</div>` : ''}
                                    ${household.survey_date ? `<div><strong>Survey Date:</strong> ${household.survey_date}</div>` : ''}
                                </div>
                                <div>
                                    <h6>Animals</h6>
                                    ${animals.length > 0 ? animals.map(animal => `
                                        <div class="mb-2 p-2 border rounded">
                                            ${animal.name ? `<div><strong>Name:</strong> ${animal.name}</div>` : ''}
                                            <div><strong>Type:</strong> ${animal.type || ''}</div>
                                            ${animal.breed ? `<div><strong>Breed:</strong> ${animal.breed}</div>` : ''}
                                            ${animal.age ? `<div><strong>Age:</strong> ${animal.age}</div>` : ''}
                                            ${animal.gender ? `<div><strong>Gender:</strong> ${animal.gender}</div>` : ''}
                                            <div><strong>Quantity:</strong> ${animal.quantity ?? ''}</div>
                                            ${animal.vaccination_status ? `<div><strong>Vaccination Status:</strong> ${animal.vaccination_status}</div>` : ''}
                                            ${animal.vaccination_date ? `<div><strong>Vaccination Date:</strong> ${animal.vaccination_date}</div>` : ''}
                                            ${animal.birthdate ? `<div><strong>Birthdate:</strong> ${animal.birthdate}</div>` : ''}
                                        </div>
                                    `).join('') : '<div class="text-muted">No animals</div>'}
                                </div>`;
                        } else {
                            // For other item types, show basic info
                            html = `<h6>${item.title}</h6><p>${item.description}</p>`;
                        }
                        
                        if (details) details.innerHTML = html;
                        const m = new bootstrap.Modal(document.getElementById('adminArchiveDetailsModal'));
                        m.show();
                    }
                } else if (action === 'restore') {
                    if (!confirm('Are you sure you want to restore this item?')) return;
                    fetch(`/admin/archive/${id}/restore`, { 
                        method: 'POST', 
                        headers: { 
                            'X-CSRF-TOKEN': token, 
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            model_type: modelType,
                            model_id: modelId
                        })
                    })
                    .then(r => r.json()).then(data => {
                        if (data.status === 'success') {
                            loadAdminArchive(adminArchiveSearchInput ? adminArchiveSearchInput.value : '');
                            // Show success alert inside the Admin Archive modal
                            const modalBody = document.querySelector('#adminArchiveModal .modal-body');
                            if (modalBody) {
                                const alertDiv = document.createElement('div');
                                alertDiv.className = 'alert alert-success alert-dismissible fade show';
                                alertDiv.role = 'alert';
                                alertDiv.innerHTML = 'Item restored successfully!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                                modalBody.insertBefore(alertDiv, modalBody.firstChild);
                                setTimeout(function(){
                                    try { bootstrap.Alert.getOrCreateInstance(alertDiv).close(); } catch(_) {}
                                }, 2000);
                            }
                        } else {
                            alert('Error: ' + (data.message || 'Failed to restore item'));
                        }
                    })
                    .catch(error => {
                        console.error('Restore error:', error);
                        alert('Error: Failed to restore item');
                    });
                } else if (action === 'delete') {
                    if (!confirm('Are you sure you want to delete this item permanently?')) return;
                    fetch(`/admin/archive/${id}`, { 
                        method: 'DELETE', 
                        headers: { 
                            'X-CSRF-TOKEN': token, 
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            model_type: modelType,
                            model_id: modelId
                        })
                    })
                    .then(r => r.json()).then(data => {
                        if (data.status === 'success') {
                            loadAdminArchive(adminArchiveSearchInput ? adminArchiveSearchInput.value : '');
                            // Show success alert inside the Admin Archive modal
                            const modalBody = document.querySelector('#adminArchiveModal .modal-body');
                            if (modalBody) {
                                const alertDiv = document.createElement('div');
                                alertDiv.className = 'alert alert-success alert-dismissible fade show';
                                alertDiv.role = 'alert';
                                alertDiv.innerHTML = 'Item permanently deleted!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                                modalBody.insertBefore(alertDiv, modalBody.firstChild);
                                setTimeout(function(){
                                    try { bootstrap.Alert.getOrCreateInstance(alertDiv).close(); } catch(_) {}
                                }, 2000);
                            }
                        } else {
                            alert('Error: ' + (data.message || 'Failed to delete item'));
                        }
                    })
                    .catch(error => {
                        console.error('Delete error:', error);
                        alert('Error: Failed to delete item');
                    });
                }
            });
        });
    }

    function loadAdminArchive(search) {
        const params = new URLSearchParams({ page: String(adminArchivePage) });
        if (search) params.set('search', search);
        const sort = document.getElementById('adminArchiveSortSelect')?.value || 'newest';
        params.set('sort', sort);
        
        console.log('Loading admin archive with params:', params.toString());
        
        fetch(`/admin/archive?${params.toString()}`, { headers: { 'Accept': 'application/json' }})
            .then(r => r.json())
            .then(data => {
                console.log('Admin archive response:', data);
                if (data.status === 'success') {
                    const items = data.data || [];
                    window.adminArchiveItems = items;
                    console.log('Admin archive items count:', items.length);
                    adminArchiveList.innerHTML = items.length ? items.map(adminRowHtml).join('') : '<div class="text-center p-3">No archived items</div>';
                    renderAdminArchivePagination(data.meta, search);
                    if (data.meta && data.meta.sort) {
                        const sel = document.getElementById('adminArchiveSortSelect');
                        if (sel) sel.value = data.meta.sort;
                    }
                    attachAdminArchiveRowHandlers();
                } else {
                    adminArchiveList.innerHTML = '<div class="text-center p-3 text-danger">Failed to load archive</div>';
                }
            })
            .catch(error => {
                console.error('Admin archive load error:', error);
                adminArchiveList.innerHTML = '<div class="text-center p-3 text-danger">Failed to load archive</div>';
            })
    }


    if (adminArchiveBtn && adminArchiveModal) {
        adminArchiveBtn.addEventListener('click', function(){
            adminArchivePage = 1;
            loadAdminArchive(adminArchiveSearchInput ? adminArchiveSearchInput.value : '');
            adminArchiveModal.show();
        });
    }
    
    function maybeResetAdminArchiveToAll() {
        if (adminArchiveSearchInput && adminArchiveSearchInput.value.trim() === '') {
            adminArchivePage = 1;
            loadAdminArchive('');
        }
    }
    
    if (adminArchiveSearchBtn) adminArchiveSearchBtn.addEventListener('click', function(){ adminArchivePage = 1; loadAdminArchive(adminArchiveSearchInput ? adminArchiveSearchInput.value : ''); });
    if (adminArchiveSearchInput) adminArchiveSearchInput.addEventListener('keydown', function(e){ if (e.key === 'Enter') { e.preventDefault(); adminArchivePage = 1; loadAdminArchive(adminArchiveSearchInput.value); }});
    if (adminArchiveSearchInput) adminArchiveSearchInput.addEventListener('input', maybeResetAdminArchiveToAll);
    const adminArchiveSortSelect = document.getElementById('adminArchiveSortSelect');
    if (adminArchiveSortSelect) adminArchiveSortSelect.addEventListener('change', function(){ adminArchivePage = 1; loadAdminArchive(adminArchiveSearchInput ? adminArchiveSearchInput.value : ''); });
});

// Relative time helper (e.g., "1 min ago", "3 days ago")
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

function loadNotifications() {
    fetch('{{ route("admin.password.reset.requests") }}', {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(requests => {
        const notificationsList = document.getElementById('notificationsList');
        const badge = document.getElementById('notificationBadge');
        
        const items = (requests || []).map(request => `
                <div class="notification-item mb-3 p-3 border rounded">
                <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-key text-warning me-2"></i>
                                <h6 class="mb-0">Password Reset Request</h6>
                            </div>
                            <p class="mb-1"><strong>User:</strong> ${request.name}</p>
                            <p class="mb-1"><strong>Email:</strong> ${request.email}</p>
                            <p class="mb-1"><strong>Reason:</strong> ${request.reason || 'No reason provided'}</p>
                    </div>
                    <div class="text-muted ms-3 align-self-center"><small>${timeAgo(new Date(request.requested_at))}</small></div>
                </div>
            </div>
        `);

        // Merge with supply alerts (loaded separately) in loadSupplyAlerts()
        window.__passwordResetItems = items;
        mergeAndRenderNotifications();
    })
    .catch(error => {
        console.error('Error loading notifications:', error);
        const notificationsList = document.getElementById('notificationsList');
        if (notificationsList) notificationsList.innerHTML = '<div class="text-center p-3 text-danger">Error loading notifications. Please try again later.</div>';
    });
}

function loadSupplyAlerts() {
    fetch('{{ route("admin.supply.expiring_alerts") }}', {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(r => r.json())
    .then(alerts => {
        // localStorage store for first-seen timestamps per alert key
        function getNotifStore() {
            try { return JSON.parse(localStorage.getItem('notifStore') || '{}'); } catch(e) { return {}; }
        }
        function saveNotifStore(store) { try { localStorage.setItem('notifStore', JSON.stringify(store)); } catch(e) {} }
        const store = getNotifStore();
        const now = Date.now();
        const fiveDaysMs = 5 * 24 * 60 * 60 * 1000;

        const legend = {
            critical: { color: 'text-danger', label: 'Expires Today' },
            high: { color: 'text-warning', label: '7 Days Left' },
            medium: { color: 'text-warning', label: '30 Days Left' }
        };

        let newItemsFound = false;
        const items = (alerts || []).map(a => {
            // Build a unique key per alert (type:id:date)
            const key = `supply:${a.id}:${a.expiration_date}`;
            // Auto-remove after 5 days from first seen
            if (store[key] && (now - store[key].firstSeen) > fiveDaysMs) {
                return null; // skip rendering
            }
            const isNew = !store[key];
            if (isNew) {
                store[key] = { firstSeen: now };
                newItemsFound = true;
            }
            const cfg = legend[a.severity] || legend.medium;
            const iconClass = a.severity === 'critical' ? 'fa-triangle-exclamation' : (a.severity === 'high' ? 'fa-exclamation-circle' : 'fa-bell');
            const daysText = a.days_left === 0 ? 'Today' : `${a.days_left} day${a.days_left === 1 ? '' : 's'}`;
            const badgeText = a.days_left === 0 ? 'Today' : `${a.days_left} day${a.days_left === 1 ? '' : 's'} left`;
            const seenAgo = timeAgo(store[key].firstSeen);
            return `
                <div class="notification-item mb-3 p-3 border rounded"${isNew ? ' style="background-color: #f1f3f5;"' : ''}>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas ${iconClass} ${cfg.color} me-2"></i>
                                <h6 class="mb-0">Supply Expiration</h6>
                            </div>
                            <p class="mb-1"><strong>Supply:</strong> ${a.name}</p>
                            <p class="mb-1"><strong>Expires:</strong> ${a.expiration_date} <span class="badge ${a.severity === 'critical' ? 'bg-danger' : 'bg-warning text-dark'}" style="margin-left:6px;">${badgeText}</span></p>
                        </div>
                        <div class="text-muted ms-3 align-self-center"><small>${seenAgo}</small></div>
                    </div>
                </div>
            `;
        });

        // Persist store updates
        saveNotifStore(store);

        // Remove nulls from skipped items
        window.__supplyAlertItems = items.filter(Boolean);
        // If there are new items, allow badge to reappear on next render
        if (newItemsFound) {
            try { localStorage.removeItem('notifBadgeHidden'); } catch(e) {}
            try { window.__notifOverrideHidden = false; } catch(e) {}
        }
        mergeAndRenderNotifications();
    })
    .catch(e => {
        console.error('Error loading supply alerts:', e);
    });
}

function loadRecentActivities() {
    fetch('{{ route("admin.recent_activities") }}', {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(activities => {
        const items = (activities || []).map(activity => {
            const iconClass = getActivityIcon(activity.type);
            return `
                <div class="notification-item mb-3 p-3 border rounded">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas ${iconClass} text-info me-2"></i>
                                <h6 class="mb-0">Recent Activity</h6>
                            </div>
                            <p class="mb-1">${activity.message}</p>
                        </div>
                        <div class="text-muted ms-3 align-self-center"><small>${activity.time}</small></div>
                    </div>
                </div>
            `;
        });

        window.__recentActivityItems = items;
        mergeAndRenderNotifications();
    })
    .catch(error => {
        console.error('Error loading recent activities:', error);
    });
}

function getActivityIcon(type) {
    switch(type) {
        case 'new_user': return 'fa-user-plus';
        case 'new_service': return 'fa-stethoscope';
        case 'new_category': return 'fa-tags';
        case 'new_supplier': return 'fa-truck';
        case 'new_supply': return 'fa-box';
        default: return 'fa-info-circle';
    }
}

function mergeAndRenderNotifications() {
    const notificationsList = document.getElementById('notificationsList');
    const badge = document.getElementById('notificationBadge');
    const allItems = [
        ...(window.__supplyAlertItems || []),
        ...(window.__passwordResetItems || []),
        ...(window.__recentActivityItems || [])
    ];

    // Pagination (5 per page)
    const pageSize = 5;
    const pagination = document.getElementById('notificationsPagination');
    const totalPages = Math.max(1, Math.ceil(allItems.length / pageSize));
    const currentPage = window.__notifCurrentPage || 1;
    const page = Math.min(Math.max(1, currentPage), totalPages);
    window.__notifCurrentPage = page;

    function renderPage(p) {
        const start = (p - 1) * pageSize;
        const end = start + pageSize;
        const pageItems = allItems.slice(start, end);
        notificationsList.innerHTML = pageItems.length ? pageItems.join('') : '<div class="text-center p-3">No new notifications</div>';
        // Badge: show '1' if any (unless user marked all as read)
        let hideBadge = false;
        try { hideBadge = (localStorage.getItem('notifBadgeHidden') === '1') || window.__notifOverrideHidden; } catch(e) {}
        if (allItems.length > 0 && !hideBadge) {
            badge.textContent = '1';
            badge.style.display = 'inline';
        } else {
            badge.style.display = 'none';
        }

        // Render pagination controls
        pagination.innerHTML = '';
        if (totalPages > 1) {
            const prevLi = document.createElement('li');
            prevLi.className = 'page-item' + (p === 1 ? ' disabled' : '');
            prevLi.innerHTML = '<a class="page-link" href="#">&laquo;</a>';
            prevLi.onclick = function(e){ e.preventDefault(); if (p > 1) { window.__notifCurrentPage = p - 1; renderPage(p - 1); } };
            pagination.appendChild(prevLi);

            for (let i = 1; i <= totalPages; i++) {
                const li = document.createElement('li');
                li.className = 'page-item' + (i === p ? ' active' : '');
                li.innerHTML = '<a class="page-link" href="#">' + i + '</a>';
                li.onclick = function(e){ e.preventDefault(); window.__notifCurrentPage = i; renderPage(i); };
                pagination.appendChild(li);
            }

            const nextLi = document.createElement('li');
            nextLi.className = 'page-item' + (p === totalPages ? ' disabled' : '');
            nextLi.innerHTML = '<a class="page-link" href="#">&raquo;</a>';
            nextLi.onclick = function(e){ e.preventDefault(); if (p < totalPages) { window.__notifCurrentPage = p + 1; renderPage(p + 1); } };
            pagination.appendChild(nextLi);
        }
    }

    renderPage(page);
}






</script>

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

.sidebar {
    transition: all 0.3s ease-in-out !important;
}

.sidebar.collapsed {
    width: 70px !important;
}

.main-content {
    transition: all 0.3s ease-in-out !important;
}

/* Admin Archive modal header controls responsive behavior */
@media (max-width: 576px) {
    .archive-controls { width: 100%; margin-top: 8px; gap: 8px; }
    .archive-controls > div,
    .archive-controls .input-group { flex: 1 1 0; min-width: 0; max-width: none !important; }
    .archive-controls select { width: 100%; }
    .archive-header { flex-direction: column; align-items: flex-start !important; }
    .archive-title { width: 100%; margin-bottom: 6px; }
}




</style> 