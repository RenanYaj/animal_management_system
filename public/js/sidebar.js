document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mainNavbar = document.getElementById('mainNavbar');
    const mainContent = document.querySelector('.main-content');
    const body = document.body;

    function toggleSidebar() {
        sidebar.classList.toggle('collapsed');
        body.classList.toggle('sidebar-collapsed');
        
        // Update navbar margin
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

    // Toggle button click handler
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }

    // Handle window resize
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            const isMobile = window.innerWidth <= 768;
            
            if (isMobile) {
                // Reset to default state on mobile
                sidebar.classList.remove('collapsed');
                body.classList.remove('sidebar-collapsed');
                mainNavbar.style.marginLeft = '0';
                mainNavbar.style.width = '100%';
                mainContent.style.marginLeft = '0';
                mainContent.style.width = '100%';
            } else {
                // Restore previous state on desktop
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
        }, 250);
    });
}); 