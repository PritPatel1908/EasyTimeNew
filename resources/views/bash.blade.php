<!DOCTYPE html>
<html lang="en">
    <meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
        <meta name="description" content="EasyTime Pro">
        <meta name="keywords" content="EasyTime Pro">
        <meta name="author" content="EasyTime Pro">
        <meta name="robots" content="noindex, nofollow">
        <title>EasyTime Pro - @stack('meta_title')</title>

        <!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.svg') }}">

        <!-- Apple Touch Icon -->
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicon.svg') }}">

        <!-- Theme Script js -->
        <script src="{{ asset('assets/js/theme-script.js') }}" type="facee6a57ed865f1e74761b5-text/javascript"></script>

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

        <!-- Feather CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/feather.css') }}">

        <!-- Tabler Icon CSS -->
        {{--
        <link rel="stylesheet" href="{{ asset('assets/css/tabler-icons.css') }}"> --}}
        <link rel="stylesheet" href="{{ asset('assets/css/tabler-icons.css') }}"/>

        <!-- Select2 CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/select2.min.css') }}">

        <!-- Fix for select2 flash issue -->
        <style>
            /* Hide select elements with select2 class initially to prevent flash */
            select.select2 {
                display: none !important;
            }

            /* Show select2 container after initialization */
            .select2-container {
                display: block !important;
            }
        </style>

        <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">

        <!-- Color Picker Css -->
        <link rel="stylesheet" href="{{ asset('assets/css/flatpickr.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/nano.min.css') }}">

        <!-- Daterangepikcer CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/daterangepicker.css') }}">

        <!-- Datatable CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/dataTables.bootstrap5.min.css') }}">

        <!-- Summernote CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/summernote-lite.min.css') }}">

        <!-- Datetimepicker CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}">

        <!-- Bootstrap Tagsinput CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-tagsinput.css') }}">

        <!-- Main CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    </head>

    <body>
        <!-- Main Wrapper -->
        <div class="main-wrapper">
            {{-- Header loded --}}
            @include('component.header')

            {{-- Sidebar Loded --}}
            @include('component.sidebar')

            <!-- Page Wrapper -->
            <div class="page-wrapper">
                @yield('content')

                @include('component.footer')
            </div>
            <!-- /Page Wrapper -->

            {{-- Modal Loded --}}
            @include('component.modal')
        </div>
        <!-- /Main Wrapper -->

        <!-- jQuery -->
        <script data-cfasync="false" src="{{ asset('assets/js/email-decode.min.js') }}"></script>

        <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}" type="text/javascript"></script>

        <!-- Bootstrap Core JS -->
        <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}" type="text/javascript"></script>

        <!-- Feather Icon JS -->
        <script src="{{ asset('assets/js/feather.min.js') }}" type="text/javascript"></script>

        <!-- Slimscroll JS -->
        <script src="{{ asset('assets/js/jquery.slimscroll.min.js') }}" type="text/javascript"></script>

        <!-- Summernote JS -->
        <script src="{{ asset('assets/js/summernote-lite.min.js') }}" type="text/javascript"></script>

        <!-- Daterangepikcer JS -->
        <script src="{{ asset('assets/js/moment.min.js') }}" type="text/javascript"></script>

        <script src="{{ asset('assets/js/daterangepicker.js') }}" type="text/javascript"></script>

        <!-- Color Picker JS -->
        <script src="{{ asset('assets/js/pickr.es5.min.js') }}" type="text/javascript"></script>

        <!-- Datatable JS -->
        <script src="{{ asset('assets/js/jquery.dataTables.min.js') }}" type="text/javascript"></script>

        <script src="{{ asset('assets/js/dataTables.bootstrap5.min.js') }}" type="text/javascript"></script>

        <!-- Bootstrap Tagsinput JS -->
        <script src="{{ asset('assets/js/bootstrap-tagsinput.js') }}" type="text/javascript"></script>

        <!-- Datetimepicker JS -->
        <script src="{{ asset('assets/js/bootstrap-datetimepicker.min.js') }}" type="text/javascript"></script>

        <!-- Select2 JS -->
        <script src="{{ asset('assets/js/select2.min.js') }}" type="text/javascript"></script>

        <!-- SweetAlert2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- Chart JS -->
        <script src="{{ asset('assets/js/apexcharts.min.js') }}" type="text/javascript"></script>

        <script src="{{ asset('assets/js/chart-data.js') }}" type="text/javascript"></script>

        <!-- Chart JS -->
        <script src="{{ asset('assets/js/chart.min.js') }}" type="text/javascript"></script>

        <!-- Sticky Sidebar JS -->
        <script src="{{ asset('assets/js/ResizeSensor.js') }}" type="text/javascript"></script>

        <script src="{{ asset('assets/js/theia-sticky-sidebar.js') }}" type="text/javascript"></script>

        <!-- Todo JS -->
        <script src="{{ asset('assets/js/todo.js') }}" type="text/javascript"></script>

        <!-- Theme Color JS -->
        <script src="{{ asset('assets/js/theme-colorpicker.js') }}" type="text/javascript"></script>

        <!-- Custom JS -->
        <script src="{{ asset('assets/js/script.js') }}" type="text/javascript"></script>

        <!-- Header Navigation Styles -->
        {{-- <style>
            /* Main Header Layout */
            .main-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                height: 50px;
                padding: 0 20px;
            }

            .header-left {
                flex-shrink: 0;
                display: flex;
                align-items: center;
            }

            .header-user {
                flex: 1;
                display: flex;
                align-items: center;
                justify-content: space-between;
                min-width: 0; /* Allow flex item to shrink */
            }

            .header-right-controls {
                display: flex;
                align-items: center;
                gap: 8px;
                flex-shrink: 0; /* Prevent shrinking */
            }

            /* Main Navigation Menu */
            .header-nav {
                display: flex;
                align-items: center;
                flex: 1;
                min-width: 0; /* Allow flex item to shrink */
                overflow: hidden;
            }

            .nav-scroll-container {
                width: 100%;
                overflow-x: auto;
                overflow-y: hidden;
                scrollbar-width: none; /* Firefox */
                -ms-overflow-style: none; /* Internet Explorer 10+ */
            }

            .nav-scroll-container::-webkit-scrollbar {
                display: none; /* WebKit browsers */
            }

            .header-nav .nav {
                margin: 0;
                padding: 0;
                display: flex;
                align-items: center;
                gap: 8px;
                min-width: max-content;
            }

            .header-nav .nav-item {
                margin: 0;
            }

            .header-nav .nav-link {
                padding: 6px 12px;
                border-radius: 6px;
                color: #6c757d;
                text-decoration: none;
                font-weight: 500;
                font-size: 13px;
                transition: all 0.3s ease;
                border: 1px solid transparent;
                white-space: nowrap;
                display: flex;
                align-items: center;
                gap: 4px;
            }

            .header-nav .nav-link:hover {
                color: #F26522;
                background-color: rgba(242, 101, 34, 0.1);
                border-color: rgba(242, 101, 34, 0.2);
                transform: translateY(-1px);
            }

            .header-nav .nav-link.active {
                color: #F26522;
                background-color: rgba(242, 101, 34, 0.15);
                border-color: rgba(242, 101, 34, 0.3);
                box-shadow: 0 2px 4px rgba(242, 101, 34, 0.1);
            }

            .header-nav .nav-link i {
                font-size: 14px;
                width: 16px;
                text-align: center;
            }

            /* Mobile Responsive */
            @media (max-width: 1200px) {
                .header-nav .nav-link {
                    padding: 6px 8px;
                    font-size: 12px;
                }

                .header-nav .nav-link span {
                    display: none;
                }

                .header-nav .nav-link i {
                    font-size: 16px;
                }
            }

            @media (max-width: 992px) {
                .header-nav .nav-link {
                    padding: 4px 6px;
                    font-size: 11px;
                }
            }

            @media (max-width: 768px) {
                .header-nav {
                    display: none;
                }

                .main-header {
                    padding: 0 15px;
                }

                .header-right-controls {
                    gap: 4px;
                }
            }

            /* Smooth scrolling for menu */
            .nav-scroll-container {
                scroll-behavior: smooth;
            }

            /* Logo Animation Fix */
            .sidebar .sidebar-logo {
                transition: all 0.5s ease;
                -webkit-transition: all 0.5s ease;
                -ms-transition: all 0.5s ease;
            }

            .sidebar .sidebar-logo .logo {
                transition: all 0.5s ease;
                -webkit-transition: all 0.5s ease;
                -ms-transition: all 0.5s ease;
            }

            .sidebar .sidebar-logo .logo img {
                transition: all 0.5s ease;
                -webkit-transition: all 0.5s ease;
                -ms-transition: all 0.5s ease;
            }

            .sidebar .sidebar-logo .logo-small {
                transition: all 0.5s ease;
                -webkit-transition: all 0.5s ease;
                -ms-transition: all 0.5s ease;
            }

            .sidebar .sidebar-logo .logo-small img {
                transition: all 0.5s ease;
                -webkit-transition: all 0.5s ease;
                -ms-transition: all 0.5s ease;
            }

            /* Ensure smooth logo transitions during sidebar collapse/expand */
            .mini-sidebar .sidebar .sidebar-logo {
                transition: width 0.5s ease;
                -webkit-transition: width 0.5s ease;
                -ms-transition: width 0.5s ease;
            }

            .mini-sidebar .sidebar .sidebar-logo .logo {
                transition: opacity 0.3s ease, transform 0.3s ease;
                -webkit-transition: opacity 0.3s ease, transform 0.3s ease;
                -ms-transition: opacity 0.3s ease, transform 0.3s ease;
            }

            .mini-sidebar .sidebar .sidebar-logo .logo-small {
                transition: opacity 0.3s ease, transform 0.3s ease;
                -webkit-transition: opacity 0.3s ease, transform 0.3s ease;
                -ms-transition: opacity 0.3s ease, transform 0.3s ease;
            }

            /* Override existing transitions to ensure smooth animation */
            .sidebar .sidebar-logo,
            .sidebar .sidebar-logo .logo,
            .sidebar .sidebar-logo .logo img,
            .sidebar .sidebar-logo .logo-small,
            .sidebar .sidebar-logo .logo-small img {
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
                -webkit-transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
                -ms-transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
            }

            /* Ensure logo container has proper transition timing */
            .sidebar .sidebar-logo {
                transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1), padding 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
                -webkit-transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1), padding 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
                -ms-transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1), padding 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
            }

            /* Ensure proper spacing */
            .header .header-user {
                padding: 0;
            }

            .header .header-user .user-menu {
                height: 50px;
                display: flex;
                align-items: center;
            }

            /* Mobile button positioning */
            .mobile_btn {
                display: none;
                margin-right: 15px;
            }

            @media (max-width: 991.98px) {
                .mobile_btn {
                    display: block;
                }

                .header-left {
                    display: flex;
                    align-items: center;
                }

                .header-left .logo {
                    margin-left: 10px;
                }
            }

            /* Hide logo on desktop when sidebar is visible */
            @media (min-width: 992px) {
                .header-left .logo,
                .header-left .dark-logo {
                    display: none;
                }
            }
        </style> --}}

        <!-- Dynamic Menu Switching CSS -->
        <style>
            .crm-link.active {
                background-color: rgba(255, 255, 255, 0.15) !important;
                border-radius: 8px;
                border-left: 3px solid #007bff;
                box-shadow: 0 2px 8px rgba(0, 123, 255, 0.2);
                transform: translateX(2px);
            }

            .crm-link.active span {
                color: #007bff !important;
                font-weight: 600;
            }

            .crm-link.active i {
                color: #007bff !important;
            }

            .crm-link:hover {
                background-color: rgba(255, 255, 255, 0.08);
                border-radius: 8px;
                transition: all 0.3s ease;
                transform: translateX(1px);
            }

            .crm-link {
                transition: all 0.3s ease;
                cursor: pointer;
            }

            /* Smooth scrolling for menu */
            .nav-scroll-container {
            scroll-behavior: smooth;
            }

            /* Logo Animation Fix */
            .sidebar .sidebar-logo {
            transition: all 0.5s ease;
            -webkit-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            }

            .sidebar .sidebar-logo .logo {
            transition: all 0.5s ease;
            -webkit-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            }

            .sidebar .sidebar-logo .logo img {
            transition: all 0.5s ease;
            -webkit-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            }

            .sidebar .sidebar-logo .logo-small {
            transition: all 0.5s ease;
            -webkit-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            }

            .sidebar .sidebar-logo .logo-small img {
            transition: all 0.5s ease;
            -webkit-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            }

            /* Ensure smooth logo transitions during sidebar collapse/expand */
            .mini-sidebar .sidebar .sidebar-logo {
            transition: width 0.5s ease;
            -webkit-transition: width 0.5s ease;
            -ms-transition: width 0.5s ease;
            }

            .mini-sidebar .sidebar .sidebar-logo .logo {
            transition: opacity 0.3s ease, transform 0.3s ease;
            -webkit-transition: opacity 0.3s ease, transform 0.3s ease;
            -ms-transition: opacity 0.3s ease, transform 0.3s ease;
            }

            .mini-sidebar .sidebar .sidebar-logo .logo-small {
            transition: opacity 0.3s ease, transform 0.3s ease;
            -webkit-transition: opacity 0.3s ease, transform 0.3s ease;
            -ms-transition: opacity 0.3s ease, transform 0.3s ease;
            }

            /* Override existing transitions to ensure smooth animation */
            .sidebar .sidebar-logo,
            .sidebar .sidebar-logo .logo,
            .sidebar .sidebar-logo .logo img,
            .sidebar .sidebar-logo .logo-small,
            .sidebar .sidebar-logo .logo-small img {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
            -webkit-transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
            -ms-transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
            }

            /* Ensure logo container has proper transition timing */
            .sidebar .sidebar-logo {
            transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1), padding 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
            -webkit-transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1), padding 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
            -ms-transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1), padding 0.5s cubic-bezier(0.4, 0, 0.2, 1) !important;
            }
        </style>

        <!-- Dynamic Menu Switching JS -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Get all header menu links
                const headerMenuLinks = document.querySelectorAll('.crm-link');
                const sidebarMenus = document.querySelectorAll('.menu-section');
                const sidebarMenuTitles = document.querySelectorAll('.menu-title');

                // Route to menu mapping
                const routeMenuMap = {
                    'dashboard': 'dashboard',
                    'locations': 'masters',
                    'companies': 'masters',
                    'departments': 'masters',
                    'sub-departments': 'masters',
                    'units': 'masters',
                    'categories': 'masters',
                    'designations': 'masters',
                    'employees': 'masters',
                    'employee-groups': 'masters',
                    'endorsement-flows': 'masters',
                    'emp-endorsement-flows': 'masters',
                    'shifts': 'attendances',
                    'half-day-rules': 'attendances',
                    'shift-rotations': 'attendances',
                    'holidays': 'attendances',
                    'financial_years': 'attendances',
                    'absent-rules': 'attendances',
                    'attendance': 'attendances',
                    'punch-logs': 'attendances',
                    'manual-attendance': 'attendances',
                    'shift-changes': 'attendances',
                    'week-off-changes': 'attendances',
                    'leave-groups': 'leave',
                    'leave-types': 'leave',
                    'leave-reasons': 'leave',
                    'coffs': 'leave',
                    'out-duties': 'leave',
                    'leave-applications': 'leave',
                    'short-leave-applications': 'leave',
                    'leave-accounts': 'account',
                    'transactions': 'account',
                    'manual-leave-balances': 'account',
                    'reports': 'reports',
                    'time-card': 'reports',
                    'attendances-report': 'reports',
                    'punch-logs-report': 'reports',
                    'activity-logs': 'reports',
                    'general-settings': 'settings',
                    'user-management': 'settings',
                    'permissions': 'settings',
                    'system-settings': 'settings',
                    'notifications': 'settings'
                };

                // Function to get current route name
                function getCurrentRoute() {
                    const path = window.location.pathname;
                    const segments = path.split('/').filter(segment => segment !== '');

                    if (segments.length === 0) return 'dashboard';
                    if (segments[0] === 'dashboard') return 'dashboard';

                    // For routes like /locations, /companies, etc.
                    return segments[0];
                }

                // Function to determine active menu based on current route
                function getActiveMenuFromRoute() {
                    const currentRoute = getCurrentRoute();
                    return routeMenuMap[currentRoute] || 'dashboard';
                }

                // Function to show specific menu and hide others
                function showMenu(menuId) {
                    // Add loading state
                    const activeLink = document.querySelector(`[data-menu="${menuId}"]`);
                    if (activeLink) {
                        activeLink.style.opacity = '0.7';
                    }

                    // Hide all menu sections and titles with fade effect
                    sidebarMenus.forEach(menu => {
                        menu.style.opacity = '0';
                        menu.style.transition = 'opacity 0.3s ease';
                        setTimeout(() => {
                            menu.style.display = 'none';
                        }, 150);
                    });

                    sidebarMenuTitles.forEach(title => {
                        title.style.opacity = '0';
                        title.style.transition = 'opacity 0.3s ease';
                        setTimeout(() => {
                            title.style.display = 'none';
                        }, 150);
                    });

                    // Show the selected menu and title with fade effect
                    setTimeout(() => {
                        const targetMenu = document.getElementById(menuId + '-menu');
                        const targetTitle = document.getElementById(menuId + '-menu-title');

                        if (targetMenu) {
                            targetMenu.style.display = 'block';
                            targetMenu.style.opacity = '0';
                            setTimeout(() => {
                                targetMenu.style.opacity = '1';
                            }, 50);
                        }

                        if (targetTitle) {
                            targetTitle.style.display = 'block';
                            targetTitle.style.opacity = '0';
                            setTimeout(() => {
                                targetTitle.style.opacity = '1';
                            }, 50);
                        }
                    }, 150);

                    // Update active state for header links
                    headerMenuLinks.forEach(link => {
                        link.classList.remove('active');
                    });

                    // Add active class to clicked link
                    if (activeLink) {
                        activeLink.classList.add('active');
                        activeLink.style.opacity = '1';
                        // Add a small animation effect
                        activeLink.style.transform = 'translateX(2px)';
                    }

                    // Store current menu in localStorage for persistence
                    localStorage.setItem('activeMenu', menuId);
                }

                // Add click event listeners to header menu links
                headerMenuLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const menuId = this.getAttribute('data-menu');
                        showMenu(menuId);

                        // Override route-based menu when user manually clicks
                        localStorage.setItem('activeMenu', menuId);
                    });
                });

                // Initialize with route-based menu or saved menu
                const routeBasedMenu = getActiveMenuFromRoute();
                const savedMenu = localStorage.getItem('activeMenu');

                // Use route-based menu if no saved menu, or if saved menu doesn't match current route
                const activeMenu = savedMenu && routeBasedMenu === savedMenu ? savedMenu : routeBasedMenu;

                // Hide all menus initially to prevent flicker
                sidebarMenus.forEach(menu => {
                    menu.style.display = 'none';
                });
                sidebarMenuTitles.forEach(title => {
                    title.style.display = 'none';
                });

                // Show the active menu immediately without animation
                const targetMenu = document.getElementById(activeMenu + '-menu');
                const targetTitle = document.getElementById(activeMenu + '-menu-title');

                if (targetMenu) {
                    targetMenu.style.display = 'block';
                    targetMenu.style.opacity = '1';
                }

                if (targetTitle) {
                    targetTitle.style.display = 'block';
                    targetTitle.style.opacity = '1';
                }

                // Set active header link
                // First remove active class from all links
                headerMenuLinks.forEach(link => {
                    link.classList.remove('active');
                });

                // Then add active class to the active menu
                const activeLink = document.querySelector(`[data-menu="${activeMenu}"]`);
                if (activeLink) {
                    activeLink.classList.add('active');
                }

                // Update localStorage with the active menu
                localStorage.setItem('activeMenu', activeMenu);
            });
        </script>

        <script src="{{ asset('assets/js/rocket-loader.min.js') }}" data-cf-settings="4c61ba6bd777c103d820abde-|49" defer>
        </script>

        <script src="{{ asset('assets/js/all.min.js') }}"></script>

        @stack('scripts')
        {{-- <script defer src="{{ asset('assets/js/beacon.min.js') }}"
            integrity="sha512-3bpnCAMmS7tFhwEOqDR1IiX1V5VtV96f7LYGvPsuMxqBEJACxra3fTKvJy/basnIr2B6SZCeOZhDUyP7vMyptQ=="
            data-cf-beacon='{"version":"2024.11.0","token":"3ca157e612a14eccbb30cf6db6691c29","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
            crossorigin="anonymous"></script> --}}
    </body>
</html>
