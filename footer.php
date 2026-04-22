<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/mouse-interaction.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {

    /* =====================
       SIDEBAR LOGIC (SAFE)
    ====================== */
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const overlay = document.getElementById('sidebarOverlay');

    // Use event delegation for the toggle button since it's inside #mainContent
    document.addEventListener('click', (e) => {
        const toggleBtn = e.target.closest('#toggleSidebar');
        if (toggleBtn && sidebar) {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('show');
                overlay && overlay.classList.toggle('show');
            } else {
                sidebar.classList.toggle('hide');
                mainContent && mainContent.classList.toggle('expanded');
            }
        }
    });

    if (overlay && sidebar) {
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    }

    window.addEventListener('resize', () => {
        if (window.innerWidth > 768 && sidebar && overlay) {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }
    });

    /* =====================
       ACTIVE LINK LOGIC
    ====================== */
    function updateActiveLinks() {
        const currentPath = window.location.pathname.split('/').pop() || 'index.php';
        document.querySelectorAll('.menu-item').forEach(link => {
            const href = link.getAttribute('href');
            if (href === currentPath) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }

    // Run on load and on page changes
    updateActiveLinks();
    window.addEventListener('pageChanged', updateActiveLinks);

    /* =====================
       CUSTOM CURSOR LOGIC
    ====================== */
    const cursorOutline = document.querySelector('[data-cursor-outline]');
    
    if (cursorOutline) {
        window.addEventListener('mousemove', e => {
            cursorOutline.style.left = e.clientX + 'px';
            cursorOutline.style.top = e.clientY + 'px';
        });

        // Use event delegation for hover effects
        document.addEventListener('mouseover', (e) => {
            if (e.target.closest('a, button, input, select, textarea, .btn-action, .card, .song-card, label')) {
                document.body.classList.add('hovering');
            }
        });

        document.addEventListener('mouseout', (e) => {
            if (e.target.closest('a, button, input, select, textarea, .btn-action, .card, .song-card, label')) {
                document.body.classList.remove('hovering');
            }
        });

        window.addEventListener('mousedown', () => document.body.classList.add('clicking'));
        window.addEventListener('mouseup', () => document.body.classList.remove('clicking'));
    }
});
</script>
</body>
</html>
