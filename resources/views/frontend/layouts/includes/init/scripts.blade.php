<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.querySelector('.page-sidebar');
        const overlay = document.querySelector('.overlay');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const mobileToggle = document.getElementById('mobile-toggle');

        // Toggle sidebar collapse
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');

            // Change icon based on state
            const icon = sidebarToggle.querySelector('i');
            if (sidebar.classList.contains('collapsed')) {
                icon.className = 'fas fa-arrow-right';
            } else {
                icon.className = 'fas fa-arrow-left';
            }
        });

        // Handle submenu toggling
        const sidebarLinks = document.querySelectorAll('.sidebar-link');

        sidebarLinks.forEach(link => {
            if (link.nextElementSibling && link.nextElementSibling.classList.contains('sidebar-submenu')) {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const parent = this.parentElement;

                    // Close other open menus
                    document.querySelectorAll('.sidebar-list.active').forEach(item => {
                        if (item !== parent) {
                            item.classList.remove('active');
                        }
                    });

                    // Toggle current menu
                    parent.classList.toggle('active');
                });
            }
        });

        // Mobile sidebar toggle
        function checkMobile() {
            if (window.innerWidth < 992) {
                mobileToggle.style.display = 'block';
                sidebar.classList.remove('collapsed');
            } else {
                mobileToggle.style.display = 'none';
                overlay.classList.remove('show');
            }
        }

        // Initial check
        checkMobile();

        // Listen for resize events
        window.addEventListener('resize', checkMobile);

        // Mobile toggle handler
        mobileToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        // Close sidebar when clicking overlay
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    });
</script>
