(function () {
    const style = document.createElement('style');
    style.id = 'sidebarSharpStyle';
    style.textContent = `
        .sidebar, .sidebar-menu a, .sidebar-section-title {
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }
        .sidebar-menu a {
            color: #1e293b !important;
            font-weight: 600 !important;
        }
        .sidebar-menu a i {
            color: #334155 !important;
        }
        .sidebar-menu a:hover {
            background: #f1f5f9 !important;
            color: #0f172a !important;
        }
        .sidebar-menu a.active {
            background: #e0e7ff !important;
            color: #1d4ed8 !important;
            font-weight: 700 !important;
        }
        .sidebar-menu a.active i {
            color: #1d4ed8 !important;
        }
    `;
    document.head.appendChild(style);
})();
(function () {
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar');
        const mainWrapper = document.getElementById('mainWrapper');
        const closeSidebarBtn = document.getElementById('closeSidebarBtn');
        const openSidebarBtn = document.getElementById('openSidebarBtn');

        if (!sidebar || !mainWrapper) return;

        let isPinnedOpen = !sidebar.classList.contains('collapsed');
        let isHoverOpened = false;

        function setSidebarState(open, { hover = false } = {}) {
            if (open) {
                sidebar.classList.remove('collapsed');
                sidebar.classList.add('open');
                mainWrapper.classList.remove('expanded');
                if (!hover && openSidebarBtn) {
                    openSidebarBtn.classList.remove('visible');
                }
            } else {
                sidebar.classList.add('collapsed');
                sidebar.classList.remove('open');
                mainWrapper.classList.add('expanded');
                if (openSidebarBtn) {
                    openSidebarBtn.classList.add('visible');
                }
                isHoverOpened = false;
            }
        }

        if (closeSidebarBtn) {
            closeSidebarBtn.addEventListener('click', function () {
                isPinnedOpen = false;
                isHoverOpened = false;
                setSidebarState(false);
            });
        }

        if (openSidebarBtn) {
            openSidebarBtn.addEventListener('click', function () {
                isPinnedOpen = true;
                isHoverOpened = false;
                setSidebarState(true);
            });
        }

        document.addEventListener('mousemove', function (e) {
            if (window.innerWidth <= 900 || isPinnedOpen) return;
            if (e.clientX <= 18 && sidebar.classList.contains('collapsed')) {
                isHoverOpened = true;
                setSidebarState(true, { hover: true });
            }
        });

        sidebar.addEventListener('mouseleave', function () {
            if (window.innerWidth <= 900 || isPinnedOpen || !isHoverOpened) return;
            setSidebarState(false);
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 900 && isPinnedOpen) {
                setSidebarState(true);
            }
        });
    });
})();

