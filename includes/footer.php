    </div> <!-- End main-content -->
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Mobile Sidebar Toggle - Improved Version with DOM Ready
        (function() {
            'use strict';
            
            let sidebar, sidebarOverlay, menuToggle, closeSidebar;
            let isSidebarOpen = false;
            let touchStartX = 0;
            let touchEndX = 0;
            let savedScrollPosition = 0;
            
            // Wait for DOM to be ready
            function initSidebar() {
                // Get elements
                sidebar = document.getElementById('sidebar');
                sidebarOverlay = document.getElementById('sidebarOverlay');
                menuToggle = document.getElementById('menuToggle');
                closeSidebar = document.getElementById('closeSidebar');
                
                // Check if all elements exist
                if (!sidebar || !sidebarOverlay || !menuToggle) {
                    console.warn('Sidebar elements not found');
                    return;
                }
                
                // Check if mobile
                function isMobile() {
                    return window.innerWidth <= 768;
                }
                
                // Open sidebar
                function openSidebar() {
                    if (!sidebar || !sidebarOverlay) return;
                    
                    try {
                        sidebar.classList.add('show');
                        sidebarOverlay.classList.add('show');
                        document.body.classList.add('sidebar-open');
                        isSidebarOpen = true;
                        
                        if (isMobile() && closeSidebar) {
                            closeSidebar.style.display = 'block';
                        }
                        
                        // Prevent body scroll
                        if (isMobile()) {
                            savedScrollPosition = window.pageYOffset || document.documentElement.scrollTop;
                            document.body.style.position = 'fixed';
                            document.body.style.top = `-${savedScrollPosition}px`;
                            document.body.style.width = '100%';
                            document.body.style.overflow = 'hidden';
                        }
                    } catch (e) {
                        console.error('Error opening sidebar:', e);
                    }
                }
                
                // Close sidebar
                function closeSidebarFunc() {
                    if (!sidebar || !sidebarOverlay) return;
                    
                    try {
                        sidebar.classList.remove('show');
                        sidebarOverlay.classList.remove('show');
                        document.body.classList.remove('sidebar-open');
                        isSidebarOpen = false;
                        
                        if (closeSidebar) {
                            closeSidebar.style.display = 'none';
                        }
                        
                        // Restore body scroll
                        if (isMobile()) {
                            document.body.style.position = '';
                            document.body.style.top = '';
                            document.body.style.width = '';
                            document.body.style.overflow = '';
                            window.scrollTo(0, savedScrollPosition);
                            savedScrollPosition = 0;
                        }
                    } catch (e) {
                        console.error('Error closing sidebar:', e);
                    }
                }
                
                // Toggle sidebar
                function toggleSidebar() {
                    if (isSidebarOpen) {
                        closeSidebarFunc();
                    } else {
                        openSidebar();
                    }
                }
                
                // Event listeners
                if (menuToggle) {
                    menuToggle.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        openSidebar();
                    }, false);
                }
                
                if (closeSidebar) {
                    closeSidebar.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        closeSidebarFunc();
                    }, false);
                }
                
                if (sidebarOverlay) {
                    sidebarOverlay.addEventListener('click', function(e) {
                        e.preventDefault();
                        closeSidebarFunc();
                    }, false);
                    
                    // Prevent sidebar close when clicking inside sidebar
                    if (sidebar) {
                        sidebar.addEventListener('click', function(e) {
                            e.stopPropagation();
                        }, false);
                    }
                }
                
                // Close sidebar when clicking nav links on mobile
                const navLinks = document.querySelectorAll('.sidebar .nav-link');
                navLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        if (isMobile()) {
                            // Small delay to allow navigation
                            setTimeout(function() {
                                closeSidebarFunc();
                            }, 150);
                        }
                    }, false);
                });
                
                // Handle window resize
                let resizeTimer;
                window.addEventListener('resize', function() {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(function() {
                        if (window.innerWidth > 768) {
                            closeSidebarFunc();
                        }
                    }, 250);
                }, false);
                
                // Swipe gesture support
                if (sidebar) {
                    sidebar.addEventListener('touchstart', function(e) {
                        touchStartX = e.changedTouches[0].screenX;
                    }, { passive: true });
                    
                    sidebar.addEventListener('touchend', function(e) {
                        touchEndX = e.changedTouches[0].screenX;
                        handleSwipe();
                    }, { passive: true });
                }
                
                function handleSwipe() {
                    if (!isMobile() || !isSidebarOpen) return;
                    
                    const swipeThreshold = 50;
                    const diff = touchStartX - touchEndX;
                    
                    // Swipe left to close
                    if (diff > swipeThreshold) {
                        closeSidebarFunc();
                    }
                }
                
                // Close on ESC key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && isSidebarOpen && isMobile()) {
                        closeSidebarFunc();
                    }
                }, false);
                
                // Initialize - ensure sidebar is closed on mobile load
                if (isMobile()) {
                    setTimeout(function() {
                        closeSidebarFunc();
                    }, 100);
                }
            }
            
            // Initialize when DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSidebar);
            } else {
                // DOM already loaded
                initSidebar();
            }
            
            // Also try after a short delay as fallback
            setTimeout(initSidebar, 100);
        })();
    </script>
</body>
</html>

