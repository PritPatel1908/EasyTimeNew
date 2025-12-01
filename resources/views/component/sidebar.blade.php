<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <!-- Logo -->
    <div class="sidebar-logo">
        <a href="{{ route('dashboard') }}" class="logo logo-normal">
            <img src="{{ asset('assets/images/easytimepro.svg') }}" alt="Logo">
        </a>
        <a href="{{ route('dashboard') }}" class="logo-small">
            <img src="{{ asset('assets/images/favicon.svg') }}"
                alt="Logo">
        </a>
        {{-- <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/index" class="dark-logo">
            <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/logo-white.svg"
                alt="Logo">
        </a> --}}
    </div>
    <!-- /Logo -->
    <div class="modern-profile p-3 pb-0">
        <div class="text-center rounded bg-light p-3 mb-4 user-profile">
            <div class="avatar avatar-lg online mb-3">
                <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/profiles/avatar-02.jpg"
                    alt="Img" class="img-fluid rounded-circle">
            </div>
            <h6 class="fs-12 fw-normal mb-1">Adrian Herman</h6>
            <p class="fs-10">System Admin</p>
        </div>
        <div class="sidebar-nav mb-3">
            <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified bg-transparent" role="tablist">
                <li class="nav-item"><a class="nav-link active border-0" href="#">Menu</a></li>
                <li class="nav-item"><a class="nav-link border-0"
                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/chat">Chats</a>
                </li>
                <li class="nav-item"><a class="nav-link border-0"
                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/email">Inbox</a>
                </li>
            </ul>
        </div>
    </div>
    <div class="sidebar-header p-3 pb-0 pt-2">
        <div class="text-center rounded bg-light p-2 mb-4 sidebar-profile d-flex align-items-center">
            <div class="avatar avatar-md onlin">
                <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/profiles/avatar-02.jpg"
                    alt="Img" class="img-fluid rounded-circle">
            </div>
            <div class="text-start sidebar-profile-info ms-2">
                <h6 class="fs-12 fw-normal mb-1">Adrian Herman</h6>
                <p class="fs-10">System Admin</p>
            </div>
        </div>
        <div class="input-group input-group-flat d-inline-flex mb-4">
            <span class="input-icon-addon">
                <i class="ti ti-search"></i>
            </span>
            <input type="text" class="form-control" placeholder="Search in HRMS">
            <span class="input-group-text">
                <kbd>CTRL + / </kbd>
            </span>
        </div>
        <div class="d-flex align-items-center justify-content-between menu-item mb-3">
            <div class="me-3">
                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/calendar"
                    class="btn btn-menubar">
                    <i class="ti ti-layout-grid-remove"></i>
                </a>
            </div>
            <div class="me-3">
                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chat"
                    class="btn btn-menubar position-relative">
                    <i class="ti ti-brand-hipchat"></i>
                    <span
                        class="badge bg-info rounded-pill d-flex align-items-center justify-content-center header-badge">5</span>
                </a>
            </div>
            <div class="me-3 notification-item">
                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/activity"
                    class="btn btn-menubar position-relative me-1">
                    <i class="ti ti-bell"></i>
                    <span class="notification-status-dot"></span>
                </a>
            </div>
            <div class="me-0">
                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email" class="btn btn-menubar">
                    <i class="ti ti-message"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                {{-- <li class="menu-title"><span>MAIN MENU</span></li> --}}

                <!-- Dashboard Menu -->
                <li id="dashboard-menu-title" class="menu-title" style="display: none;"><span>DASHBOARD</span></li>
                <li id="dashboard-menu" class="menu-section" style="display: none;">
                    <ul>
                        <li class="{{ isActiveRoute('dashboard', 'active') }}">
                            <a href="{{ route('dashboard') }}">
                                <i class="ti ti-smart-home"></i><span>Dashboard</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Masters Menu -->
                <li id="masters-menu-title" class="menu-title" style="display: none;"><span>MASTERS</span></li>
                <li id="masters-menu" class="menu-section" style="display: none;">
                    <ul>
                        <li class="menu-subtitle"><span>Company Structure</span></li>
                        <li class="{{ request()->routeIs('locations*') ? 'active' : '' }}"><a href="{{ route('locations') }}"><i class="ti ti-map-pin"></i><span>Locations</span></a></li>
                        <li class="{{ request()->routeIs('companies*') ? 'active' : '' }}"><a href="{{ route('companies') }}"><i class="ti ti-building"></i><span>Companies</span></a></li>
                        <li class="{{ request()->routeIs('departments*') ? 'active' : '' }}"><a href="{{ route('departments') }}"><i class="ti ti-binary-tree"></i><span>Departments</span></a></li>
                        <li class="{{ request()->routeIs('sub-departments*') ? 'active' : '' }}"><a href="{{ route('sub-departments') }}"><i class="ti ti-brand-stackshare"></i><span>Sub Departments</span></a></li>
                        <li class="{{ request()->routeIs('units*') ? 'active' : '' }}"><a href="{{ route('units') }}"><i class="ti ti-building-community"></i><span>Unit (Mill)</span></a></li>

                        <li class="menu-subtitle"><span>Employee Structure</span></li>
                        <li class="{{ request()->routeIs('categories*') ? 'active' : '' }}"><a href="{{ route('categories') }}"><i class="ti ti-user-pin"></i><span>Categories</span></a></li>
                        <li class="{{ request()->routeIs('designations*') ? 'active' : '' }}"><a href="{{ route('designations') }}"><i class="ti ti-device-ipad-pin"></i><span>Designations</span></a></li>
                        <li><a href="#"><i class="ti ti-users"></i><span>Employees</span></a></li>
                        <li><a href="#"><i class="ti ti-users-group"></i><span>Employee Groups</span></a></li>
                        <li><a href="#"><i class="ti ti-id-badge"></i><span>Endorsement Flows</span></a></li>
                        <li><a href="#"><i class="ti ti-id-badge"></i><span>Emp Endorsement Flows</span></a></li>
                    </ul>
                </li>

                <!-- Attendances Menu -->
                <li id="attendances-menu-title" class="menu-title" style="display: none;"><span>ATTENDANCES</span></li>
                <li id="attendances-menu" class="menu-section" style="display: none;">
                    <ul>
                        <li class="menu-subtitle"><span>Timing Structure</span></li>
                        <li class="{{ request()->routeIs('shifts*') ? 'active' : '' }}"><a href="{{ route('shifts') }}"><i class="ti ti-stopwatch"></i><span>Shifts</span></a></li>
                        <li class="{{ request()->routeIs('half-day-rules*') ? 'active' : '' }}"><a href="{{ route('half-day-rules') }}"><i class="ti ti-clock-hour-4"></i><span>Half Day Rules</span></a></li>
                        <li class="{{ request()->routeIs('shift-rotations*') ? 'active' : '' }}"><a href="{{ route('shift-rotations') }}"><i class="ti ti-clock-play"></i><span>Shift Rotations</span></a></li>
                        <li><a href="#"><i class="ti ti-calendar-dollar"></i><span>Week Offs</span></a></li>
                        <li class="{{ request()->routeIs('holidays*') ? 'active' : '' }}"><a href="{{ route('holidays') }}"><i class="ti ti-calendar"></i><span>Holidays</span></a></li>
                        <li class="{{ request()->routeIs('financial_years*') ? 'active' : '' }}"><a href="{{ route('financial_years') }}"><i class="ti ti-calendar-stats"></i><span>Financial Year</span></a></li>

                        <li class="menu-subtitle"><span>Timing Rule Structure</span></li>
                        <li class="{{ request()->routeIs('absent-rules*') ? 'active' : '' }}"><a href="{{ route('absent-rules') }}"><i class="ti ti-user-x"></i><span>Absent Rules</span></a></li>
                        <li class="{{ request()->routeIs('half-day-rules*') ? 'active' : '' }}"><a href="{{ route('half-day-rules') }}"><i class="ti ti-user-off"></i><span>Half Day Rules</span></a></li>
                        <li><a href="#"><i class="ti ti-user-down"></i><span>Late Coming Rules</span></a></li>
                        <li><a href="#"><i class="ti ti-user-up"></i><span>Early Going Rules</span></a></li>
                        <li><a href="#"><i class="ti ti-user-plus"></i><span>Overtime Rules</span></a></li>

                        <li class="menu-subtitle"><span>Timing Application Structure</span></li>
                        <li><a href="#"><i class="ti ti-stopwatch"></i><span>Shift Changes</span></a></li>
                        <li><a href="#"><i class="ti ti-stopwatch"></i><span>Shift Change Applications</span></a></li>
                        <li><a href="#"><i class="ti ti-calendar-dollar"></i><span>Week Off Changes</span></a></li>
                        <li><a href="#"><i class="ti ti-calendar-dollar"></i><span>Week Off Change Applications</span></a></li>
                        <li><a href="#"><i class="ti ti-replace-user"></i><span>Week Off Swaps</span></a></li>
                        <li><a href="#"><i class="ti ti-replace-user"></i><span>Week Off Swap Applications</span></a></li>

                        <li class="menu-subtitle"><span>Manual Application Structure</span></li>
                        <li><a href="#"><i class="ti ti-device-imac-plus"></i><span>Manual Attendances</span></a></li>
                        <li><a href="#"><i class="ti ti-device-imac-plus"></i><span>Manual Attendance Applications</span></a></li>
                        <li><a href="#"><i class="ti ti-device-mobile-up"></i><span>Manual Punches</span></a></li>
                        <li><a href="#"><i class="ti ti-device-mobile-up"></i><span>Manual Punch Applications</span></a></li>
                    </ul>
                </li>

                <!-- Leave Menu -->
                <li id="leave-menu-title" class="menu-title" style="display: none;"><span>LEAVE</span></li>
                <li id="leave-menu" class="menu-section" style="display: none;">
                    <ul>
                        <li class="menu-subtitle"><span>Leave Structure</span></li>
                        <li><a href="#"><i class="ti ti-calendar-plus"></i><span>Leave Groups</span></a></li>
                        <li><a href="#"><i class="ti ti-calendar-search"></i><span>Leave Types</span></a></li>
                        <li><a href="#"><i class="ti ti-message-user"></i><span>Leave Reasons</span></a></li>
                        <li><a href="#"><i class="ti ti-calendar-user"></i><span>Coffs</span></a></li>
                        <li><a href="#"><i class="ti ti-briefcase"></i><span>Out Duties</span></a></li>

                        <li class="menu-subtitle"><span>Leave Application Structure</span></li>
                        <li><a href="#"><i class="ti ti-calendar-plus"></i><span>Leave Applications</span></a></li>
                        <li><a href="#"><i class="ti ti-calendar-plus"></i><span>Short Leave Applications</span></a></li>
                    </ul>
                </li>

                <!-- Account Menu -->
                <li id="account-menu-title" class="menu-title" style="display: none;"><span>ACCOUNT</span></li>
                <li id="account-menu" class="menu-section" style="display: none;">
                    <ul>
                        <li class="menu-subtitle"><span>Account Structure</span></li>
                        <li><a href="#"><i class="ti ti-file-invoice"></i><span>Leave Accounts</span></a></li>
                        <li><a href="#"><i class="ti ti-library"></i><span>Transactions</span></a></li>
                        <li><a href="#"><i class="ti ti-viewport-wide"></i><span>Manual Leave Balances</span></a></li>
                    </ul>
                </li>

                <!-- Reports Menu -->
                <li id="reports-menu-title" class="menu-title" style="display: none;"><span>REPORTS</span></li>
                <li id="reports-menu" class="menu-section" style="display: none;">
                    <ul>
                        <li class="menu-subtitle"><span>Report Structure</span></li>
                        <li><a href="#"><i class="ti ti-checkup-list"></i><span>Reports</span></a></li>
                        <li><a href="#"><i class="ti ti-id"></i><span>Time Card</span></a></li>
                        <li><a href="#"><i class="ti ti-calendar"></i><span>Attendances</span></a></li>

                        <li class="menu-subtitle"><span>Log Structure</span></li>
                        <li><a href="#"><i class="ti ti-calendar-stats"></i><span>Punch Logs</span></a></li>
                        <li class="{{ request()->routeIs('activity-logs*') ? 'active' : '' }}"><a href="{{ route('activity-logs') }}"><i
                                    class="ti ti-align-box-center-stretch"></i><span>Activity Logs</span></a></li>
                    </ul>
                </li>

                <!-- Settings Menu -->
                <li id="settings-menu-title" class="menu-title" style="display: none;"><span>SETTINGS</span></li>
                <li id="settings-menu" class="menu-section" style="display: none;">
                    <ul>
                        <li><a href="#"><i class="ti ti-settings"></i><span>General Settings</span></a></li>
                        <li><a href="#"><i class="ti ti-user-cog"></i><span>User Management</span></a></li>
                        <li><a href="#"><i class="ti ti-shield"></i><span>Permissions</span></a></li>
                        <li><a href="#"><i class="ti ti-database"></i><span>System Settings</span></a></li>
                        <li><a href="#"><i class="ti ti-bell"></i><span>Notifications</span></a></li>
                    </ul>
                </li>

                {{-- <li class="menu-title"><span>LAYOUT</span></li>
                <li>
                    <ul>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal">
                                <i class="ti ti-layout-navbar"></i><span>Horizontal</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-detached">
                                <i class="ti ti-details"></i><span>Detached</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-modern">
                                <i class="ti ti-layout-board-split"></i><span>Modern</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-two-column">
                                <i class="ti ti-columns-2"></i><span>Two Column </span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-hovered">
                                <i class="ti ti-column-insert-left"></i><span>Hovered</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-box">
                                <i class="ti ti-layout-align-middle"></i><span>Boxed</span>
                            </a>
                        </li>
                        <li class="">
                            <a
                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-single">
                                <i class="ti ti-layout-navbar-inactive"></i><span>Horizontal Single</span>
                            </a>
                        </li>
                        <li class="">
                            <a
                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-overlay">
                                <i class="ti ti-layout-collage"></i><span>Horizontal Overlay</span>
                            </a>
                        </li>
                        <li class="">
                            <a
                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-box">
                                <i class="ti ti-layout-board"></i><span>Horizontal Box</span>
                            </a>
                        </li>
                        <li class="">
                            <a
                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-sidemenu">
                                <i class="ti ti-table"></i><span>Menu Aside</span>
                            </a>
                        </li>
                        <li class="">
                            <a
                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-vertical-transparent">
                                <i class="ti ti-layout"></i><span>Transparent</span>
                            </a>
                        </li>
                        <li class="">
                            <a
                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-without-header">
                                <i class="ti ti-layout-sidebar"></i><span>Without Header</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-rtl">
                                <i class="ti ti-text-direction-rtl"></i><span>RTL</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-dark">
                                <i class="ti ti-moon"></i><span>Dark</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-title"><span>PROJECTS</span></li>
                <li>
                    <ul>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/clients-grid">
                                <i class="ti ti-users-group"></i><span>Clients</span>
                            </a>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-box"></i><span>Projects</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/projects-grid"
                                        class="">Projects</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tasks"
                                        class="">Tasks</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/task-board"
                                        class="">Task Board</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="menu-title"><span>CRM</span></li>
                <li>
                    <ul>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/contacts-grid">
                                <i class="ti ti-user-shield"></i><span>Contacts</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/companies-grid">
                                <i class="ti ti-building"></i><span>Companies</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/deals-grid">
                                <i class="ti ti-heart-handshake"></i><span>Deals</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leads-grid">
                                <i class="ti ti-user-check"></i><span>Leads</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/pipeline">
                                <i class="ti ti-timeline-event-text"></i><span>Pipeline</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/analytics">
                                <i class="ti ti-graph"></i><span>Analytics</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/activity">
                                <i class="ti ti-activity"></i><span>Activities</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-title"><span>HRM</span></li>
                <li>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-users"></i><span>Employees</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employees"
                                        class="">Employee Lists</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employees-grid"
                                        class="">Employee Grid</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-details"
                                        class="">Employee Details</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/departments"
                                        class="">Departments</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/designations"
                                        class="">Designations</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/policy"
                                        class="">Policies</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-ticket"></i><span>Tickets</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tickets"
                                        class="">Tickets</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ticket-details"
                                        class="">Ticket Details</a></li>
                            </ul>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/holidays">
                                <i class="ti ti-calendar-event"></i><span>Holidays</span>
                            </a>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-file-time"></i><span>Attendance</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li class="submenu submenu-two">
                                    <a href="javascript:void(0);" class="">Leaves<span
                                            class="menu-arrow inside-submenu"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leaves"
                                                class="">Leaves (Admin)</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leaves-employee"
                                                class="">Leave (Employee)</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leave-settings"
                                                class="">Leave Settings</a></li>
                                    </ul>
                                </li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-admin"
                                        class="">Attendance (Admin)</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-employee"
                                        class="">Attendance (Employee)</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/timesheets"
                                        class="">Timesheets</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/schedule-timing"
                                        class="">Shift & Schedule</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/overtime"
                                        class="">Overtime</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-school"></i><span>Performance</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-indicator"
                                        class="">Performance Indicator</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-review"
                                        class="">Performance Review</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-appraisal"
                                        class="">Performance Appraisal</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/goal-tracking"
                                        class="">Goal List</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/goal-type"
                                        class="">Goal Type</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-edit"></i><span>Training</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/training"
                                        class="">Training List</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/trainers"
                                        class="">Trainers</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/training-type"
                                        class="">Training Type</a></li>
                            </ul>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/promotion">
                                <i class="ti ti-speakerphone"></i><span>Promotion</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/resignation">
                                <i class="ti ti-external-link"></i><span>Resignation</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/termination">
                                <i class="ti ti-circle-x"></i><span>Termination</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-title"><span>RECRUITMENT</span></li>
                <li>
                    <ul>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/job-grid">
                                <i class="ti ti-timeline"></i><span>Jobs</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/candidates-grid">
                                <i class="ti ti-user-shield"></i><span>Candidates</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/refferals">
                                <i class="ti ti-ux-circle"></i><span>Referrals</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-title"><span>FINANCE & ACCOUNTS</span></li>
                <li>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-shopping-cart-dollar"></i><span>Sales</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/estimates"
                                        class="">Estimates</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoice"
                                        class="">Invoices</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payments"
                                        class="">Payments</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/expenses"
                                        class="">Expenses</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/provident-fund"
                                        class="">Provident Fund</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/taxes"
                                        class="">Taxes</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-file-dollar"></i><span>Accounting</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/categories"
                                        class="">Categories</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/budgets"
                                        class="">Budgets</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/budget-expenses"
                                        class="">Budget Expenses</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/budget-revenues"
                                        class="">Budget Revenues</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-cash"></i><span>Payroll</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-salary"
                                        class="">Employee Salary</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payslip"
                                        class="">Payslip</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payroll"
                                        class="">Payroll Items</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="menu-title"><span>ADMINISTRATION</span></li>
                <li>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-cash"></i><span>Assets</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/assets"
                                        class="">Assets</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/asset-categories"
                                        class="">Asset Categories</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-headset"></i><span>Help & Supports</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/knowledgebase"
                                        class="">Knowledge Base</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/activity"
                                        class="">Activities</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-user-star"></i><span>User Management</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/users"
                                        class="">Users</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/roles-permissions"
                                        class="">Roles & Permissions</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-user-star"></i><span>Reports</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/expenses-report"
                                        class="">Expense Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoice-report"
                                        class="">Invoice Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payment-report"
                                        class="">Payment Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/project-report"
                                        class="">Project Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/task-report"
                                        class="">Task Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/user-report"
                                        class="">User Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-report"
                                        class="">Employee Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payslip-report"
                                        class="">Payslip Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-report"
                                        class="">Attendance Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leave-report"
                                        class="">Leave Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/daily-report"
                                        class="">Daily Report</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-settings"></i><span>Settings</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li class="submenu submenu-two">
                                    <a href="javascript:void(0);" class="">General Settings<span
                                            class="menu-arrow inside-submenu"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/profile-settings"
                                                class="">Profile</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/security-settings"
                                                class="">Security</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/notification-settings"
                                                class="">Notifications</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/connected-apps"
                                                class="">Connected Apps</a></li>
                                    </ul>
                                </li>
                                <li class="submenu submenu-two">
                                    <a href="javascript:void(0);" class="">Website Settings<span
                                            class="menu-arrow inside-submenu"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/bussiness-settings"
                                                class="">Business Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/seo-settings"
                                                class="">SEO Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/localization-settings"
                                                class="">Localization</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/prefixes"
                                                class="">Prefixes</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/preferences"
                                                class="">Preferences</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-appraisal"
                                                class="">Appearance</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/language"
                                                class="">Language</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/authentication-settings"
                                                class="">Authentication</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ai-settings"
                                                class="">AI Settings</a></li>
                                    </ul>
                                </li>
                                <li class="submenu submenu-two">
                                    <a href="javascript:void(0);" class="">App Settings<span
                                            class="menu-arrow inside-submenu"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/salary-settings"
                                                class="">Salary Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/approval-settings"
                                                class="">Approval Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoice-settings"
                                                class="">Invoice Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leave-type"
                                                class="">Leave Type</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/custom-fields"
                                                class="">Custom Fields</a></li>
                                    </ul>
                                </li>
                                <li class="submenu submenu-two">
                                    <a href="javascript:void(0);" class="">System Settings<span
                                            class="menu-arrow inside-submenu"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-settings"
                                                class="">Email Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-template"
                                                class="">Email Templates</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/sms-settings"
                                                class="">SMS Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/sms-template"
                                                class="">SMS Templates</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/otp-settings"
                                                class="">OTP</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/gdpr"
                                                class="">GDPR Cookies</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/maintenance-mode"
                                                class="">Maintenance Mode</a></li>
                                    </ul>
                                </li>
                                <li class="submenu submenu-two">
                                    <a href="javascript:void(0);" class="">Financial Settings<span
                                            class="menu-arrow inside-submenu"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payment-gateways"
                                                class="">Payment Gateways</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tax-rates"
                                                class="">Tax Rate</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/currencies"
                                                class="">Currencies</a></li>
                                    </ul>
                                </li>
                                <li class="submenu submenu-two">
                                    <a href="javascript:void(0);" class="">Other Settings<span
                                            class="menu-arrow inside-submenu"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/custom-css"
                                                class="">Custom CSS</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/custom-js"
                                                class="">Custom JS</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/cronjob"
                                                class="">Cronjob</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/storage-settings"
                                                class="">Storage</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ban-ip-address"
                                                class="">Ban IP Address</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/backup"
                                                class="">Backup</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/clear-cache"
                                                class="">Clear Cache</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="menu-title"><span>CONTENT</span></li>
                <li>
                    <ul>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/pages">
                                <i class="ti ti-box-multiple"></i><span>Pages</span>
                            </a>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-brand-blogger"></i><span>Blogs</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/blogs"
                                        class="">All Blogs</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/blog-categories"
                                        class="">Categories</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/blog-comments"
                                        class="">Comments</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/blog-tags"
                                        class="">Blog Tags</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-map-pin-check"></i><span>Locations</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/countries"
                                        class="">Countries</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/states"
                                        class="">States</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/cities"
                                        class="">Cities</a></li>
                            </ul>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/testimonials">
                                <i class="ti ti-message-2"></i><span>Testimonials</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/faq">
                                <i class="ti ti-question-mark"></i><span>FAQ’S</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-title"><span>PAGES</span></li>
                <li>
                    <ul>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/starter">
                                <i class="ti ti-layout-sidebar"></i><span>Starter</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/profile">
                                <i class="ti ti-user-circle"></i><span>Profile</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/gallery">
                                <i class="ti ti-photo"></i><span>Gallery</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/search-result">
                                <i class="ti ti-list-search"></i><span>Search Results</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/timeline">
                                <i class="ti ti-timeline"></i><span>Timeline</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/pricing">
                                <i class="ti ti-file-dollar"></i><span>Pricing</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/coming-soon">
                                <i class="ti ti-progress-bolt"></i><span>Coming Soon</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/under-maintenance">
                                <i class="ti ti-alert-octagon"></i><span>Under Maintenance</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/under-construction">
                                <i class="ti ti-barrier-block"></i><span>Under Construction</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/api-keys">
                                <i class="ti ti-api"></i><span>API Keys</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/privacy-policy">
                                <i class="ti ti-file-description"></i><span>Privacy Policy</span>
                            </a>
                        </li>
                        <li class="">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/terms-condition">
                                <i class="ti ti-file-check"></i><span>Terms & Conditions</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-title"><span>AUTHENTICATION</span></li>
                <li>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);">
                                <i class="ti ti-login"></i><span>Login</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/login"
                                        class="">Cover</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/login-2"
                                        class="">Illustration</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/login-3"
                                        class="">Basic</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);">
                                <i class="ti ti-forms"></i><span>Register</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/register"
                                        class="">Cover</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/register-2"
                                        class="">Illustration</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/register-3"
                                        class="">Basic</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);">
                                <i class="ti ti-help-triangle"></i><span>Forgot Password</span><span
                                    class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/forgot-password"
                                        class="">Cover</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/forgot-password-2"
                                        class="">Illustration</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/forgot-password-3"
                                        class="">Basic</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);">
                                <i class="ti ti-restore"></i><span>Reset Password</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/reset-password"
                                        class="">Cover</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/reset-password-2"
                                        class="">Illustration</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/reset-password-3"
                                        class="">Basic</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);">
                                <i class="ti ti-mail-exclamation"></i><span>Email Verification</span><span
                                    class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-verification"
                                        class="">Cover</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-verification-2"
                                        class="">Illustration</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-verification-3"
                                        class="">Basic</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);">
                                <i class="ti ti-password"></i><span>2 Step Verification</span><span
                                    class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/two-step-verification"
                                        class="">Cover</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/two-step-verification-2"
                                        class="">Illustration</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/two-step-verification-3"
                                        class="">Basic</a></li>
                            </ul>
                        </li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/lock-screen"
                                class=""><i class="ti ti-lock-square"></i><span>Lock Screen</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/error-404"
                                class=""><i class="ti ti-error-404"></i><span>404 Error</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/error-500"
                                class=""><i class="ti ti-server"></i><span>500 Error</span></a></li>
                    </ul>
                </li>
                <li class="menu-title"><span>UI INTERFACE</span></li>
                <li>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-hierarchy-2"></i>
                                <span>Base UI</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-alerts"
                                        class="">Alerts</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-accordion"
                                        class="">Accordion</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-avatar"
                                        class="">Avatar</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-badges"
                                        class="">Badges</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-borders"
                                        class="">Border</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-buttons"
                                        class="">Buttons</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-buttons-group"
                                        class="">Button Group</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-breadcrumb"
                                        class="">Breadcrumb</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-cards"
                                        class="">Card</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-carousel"
                                        class="">Carousel</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-colors"
                                        class="">Colors</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-dropdowns"
                                        class="">Dropdowns</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-grid"
                                        class="">Grid</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-images"
                                        class="">Images</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-lightbox"
                                        class="">Lightbox</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-media"
                                        class="">Media</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-modals"
                                        class="">Modals</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-offcanvas"
                                        class="">Offcanvas</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-pagination"
                                        class="">Pagination</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-popovers"
                                        class="">Popovers</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-progress"
                                        class="">Progress</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-placeholders"
                                        class="">Placeholders</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-spinner"
                                        class="">Spinner</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-sweetalerts"
                                        class="">Sweet Alerts</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-nav-tabs"
                                        class="">Tabs</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-toasts"
                                        class="">Toasts</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-tooltips"
                                        class="">Tooltips</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-typography"
                                        class="">Typography</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-video"
                                        class="">Video</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-sortable"
                                        class="">Sortable</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-swiperjs"
                                        class="">Swiperjs</a>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-hierarchy-3"></i>
                                <span>Advanced UI</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-ribbon"
                                        class="">Ribbon</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-clipboard"
                                        class="">Clipboard</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-drag-drop"
                                        class="">Drag & Drop</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-rangeslider"
                                        class="">Range Slider</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-rating"
                                        class="">Rating</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-text-editor"
                                        class="">Text Editor</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-counter"
                                        class="">Counter</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-scrollbar"
                                        class="">Scrollbar</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-stickynote"
                                        class="">Sticky Note</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-timeline"
                                        class="">Timeline</a>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-input-search"></i>
                                <span>Forms</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li class="submenu submenu-two">
                                    <a href="javascript:void(0);" class="">Form Elements <span
                                            class="menu-arrow inside-submenu"></span>
                                    </a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-basic-inputs"
                                                class="">Basic Inputs</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-checkbox-radios"
                                                class="">Checkbox & Radios</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-input-groups"
                                                class="">Input Groups</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-grid-gutters"
                                                class="">Grid & Gutters</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-select"
                                                class="">Form Select</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-mask"
                                                class="">Input Masks</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-fileupload"
                                                class="">File Uploads</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu submenu-two">
                                    <a href="javascript:void(0);" class="">Layouts <span
                                            class="menu-arrow inside-submenu"></span>
                                    </a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-horizontal"
                                                class="">Horizontal Form</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-vertical"
                                                class="">Vertical Form</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-floating-labels"
                                                class="">Floating Labels</a>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-validation"
                                        class="">Form Validation</a>
                                </li>

                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-select2"
                                        class="">Select2</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-wizard"
                                        class="">Form Wizard</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-pickers"
                                        class="">Form Picker</a>
                                </li>

                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-table-plus"></i>
                                <span>Tables</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tables-basic"
                                        class="">Basic Tables </a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/data-tables"
                                        class="">Data Table </a>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-chart-line"></i>
                                <span>Charts</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-apex"
                                        class="">Apex Charts</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-c3"
                                        class="">Chart C3</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-js"
                                        class="">Chart Js</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-morris"
                                        class="">Morris Charts</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-flot"
                                        class="">Flot Charts</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-peity"
                                        class="">Peity Charts</a>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-icons"></i>
                                <span>Icons</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-fontawesome"
                                        class="">Fontawesome Icons</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-tabler"
                                        class="">Tabler Icons</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-bootstrap"
                                        class="">Bootstrap Icons</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-remix"
                                        class="">Remix Icons</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-feather"
                                        class="">Feather Icons</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-ionic"
                                        class="">Ionic Icons</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-material"
                                        class="">Material Icons</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-pe7"
                                        class="">Pe7 Icons</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-simpleline"
                                        class="">Simpleline Icons</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-themify"
                                        class="">Themify Icons</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-weather"
                                        class="">Weather Icons</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-typicon"
                                        class="">Typicon Icons</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-flag"
                                        class="">Flag Icons</a>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-table-plus"></i>
                                <span>Maps</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/maps-vector"
                                        class="">Vector</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/maps-leaflet"
                                        class="">Leaflet</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="menu-title"><span>Extras</span></li>
                <li>
                    <ul>
                        <li>
                            <a href="javascript:void(0);"><i class="ti ti-file-text"></i><span>Documentation</span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0);"><i class="ti ti-exchange"></i><span>Changelog</span><span
                                    class="badge bg-pink badge-xs text-white fs-10 ms-s">v1.7.7</span></a>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);"><i class="ti ti-menu-2"></i><span>Multi
                                    Level</span><span class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="javascript:void(0);">Multilevel 1</a></li>
                                <li class="submenu submenu-two">
                                    <a href="javascript:void(0);">Multilevel 2<span
                                            class="menu-arrow inside-submenu"></span></a>
                                    <ul>
                                        <li><a href="javascript:void(0);">Multilevel 2.1</a></li>
                                        <li class="submenu submenu-two submenu-three">
                                            <a href="javascript:void(0);">Multilevel 2.2<span
                                                    class="menu-arrow inside-submenu inside-submenu-two"></span></a>
                                            <ul>
                                                <li><a href="javascript:void(0);">Multilevel 2.2.1</a></li>
                                                <li><a href="javascript:void(0);">Multilevel 2.2.2</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li><a href="javascript:void(0);">Multilevel 3</a></li>
                            </ul>
                        </li>
                    </ul>
                </li> --}}
            </ul>
        </div>
    </div>
</div>
<!-- /Sidebar -->

<!-- Horizontal Menu -->
<div class="sidebar sidebar-horizontal" id="horizontal-menu">
    <div class="sidebar-menu">
        <div class="main-menu">
            <ul class="nav-menu">
                <li class="menu-title">
                    <span>Main</span>
                </li>
                <li class="submenu">
                    <a href="#" class="active subdrop">
                        <i class="ti ti-smart-home"></i><span>Dashboard</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/index"
                                class="active">Admin Dashboard</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-dashboard"
                                class="">Employee Dashboard</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/deals-dashboard"
                                class="">Deals Dashboard</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leads-dashboard"
                                class="">Leads Dashboard</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#" class="">
                        <i class="ti ti-user-star"></i><span>Super Admin</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/dashboard"
                                class="">Dashboard</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/companies"
                                class="">Companies</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/subscription"
                                class="">Subscriptions</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/packages"
                                class="">Packages</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/domain"
                                class="">Domain</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/purchase-transaction"
                                class="">Purchase Transaction</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#" class="">
                        <i class="ti ti-layout-grid-add"></i><span>Applications</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chat"
                                class="">Chat</a></li>
                        <li class="submenu submenu-two">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/call"
                                class="">Calls<span class="menu-arrow inside-submenu"></span></a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/voice-call"
                                        class="">Voice Call</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/video-call"
                                        class="">Video Call</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/outgoing-call"
                                        class="">Outgoing Call</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/incoming-call"
                                        class="">Incoming Call</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/call-history"
                                        class="">Call History</a></li>
                            </ul>
                        </li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/calendar"
                                class="">Calendar</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email"
                                class="">Email</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/todo" class="">To
                                Do</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/notes"
                                class="">Notes</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/social-feed"
                                class="">Social Feed</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/file-manager"
                                class="">File Manager</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/kanban-view"
                                class="">Kanban</a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoices"
                                class="">Invoices</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#" class="">
                        <i class="ti ti-layout-board-split"></i><span>Layouts</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal"
                                class="">
                                <span>Horizontal</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-detached"
                                class="">
                                <span>Detached</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-modern"
                                class="">
                                <span>Modern</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-two-column"
                                class="">
                                <span>Two Column </span>
                            </a>
                        </li>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-hovered"
                                class="">
                                <span>Hovered</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-box"
                                class="">
                                <span>Boxed</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-single"
                                class="">
                                <span>Horizontal Single</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-overlay"
                                class="">
                                <span>Horizontal Overlay</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-box"
                                class="">
                                <span>Horizontal Box</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-sidemenu"
                                class="">
                                <span>Menu Aside</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-vertical-transparent"
                                class="">
                                <span>Transparent</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-without-header"
                                class="">
                                <span>Without Header</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-rtl"
                                class="">
                                <span>RTL</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-dark"
                                class="">
                                <span>Dark</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#" class="">
                        <i class="ti ti-user-star"></i><span>Projects</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li>
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/clients-grid"
                                class=""><span>Clients</span>
                            </a>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>Projects</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/projects-grid"
                                        class="">Projects</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tasks"
                                        class="">Tasks</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/task-board"
                                        class="">Task Board</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/call"
                                class="">Crm<span class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/contacts-grid"
                                        class=""><span>Contacts</span></a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/companies-grid"
                                        class=""><span>Companies</span></a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/deals-grid"
                                        class=""><span>Deals</span></a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leads-grid"
                                        class=""><span>Leads</span></a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/pipeline"
                                        class=""><span>Pipeline</span></a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/analytics"
                                        class=""><span>Analytics</span></a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/activity"
                                        class=""><span>Activities</span></a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>Employees</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employees"
                                        class="">Employee Lists</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employees-grid"
                                        class="">Employee Grid</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-details"
                                        class="">Employee Details</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/departments"
                                        class="">Departments</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/designations"
                                        class="">Designations</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/policy"
                                        class="">Policies</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>Tickets</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tickets"
                                        class="">Tickets</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ticket-details"
                                        class="">Ticket Details</a></li>
                            </ul>
                        </li>
                        <li class=""><a
                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/holidays"><span>Holidays</span></a>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>Attendance</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Leaves<span class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leaves"
                                                class="">Leaves (Admin)</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leaves-employee"
                                                class="">Leave (Employee)</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leave-settings"
                                                class="">Leave Settings</a></li>
                                    </ul>
                                </li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-admin"
                                        class="">Attendance (Admin)</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-employee"
                                        class="">Attendance (Employee)</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/timesheets"
                                        class="">Timesheets</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/schedule-timing"
                                        class="">Shift & Schedule</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/overtime"
                                        class="">Overtime</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>Performance</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-indicator"
                                        class="">Performance Indicator</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-review"
                                        class="">Performance Review</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-appraisal"
                                        class="">Performance Appraisal</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/goal-tracking"
                                        class="">Goal List</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/goal-type"
                                        class="">Goal Type</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>Training</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/training"
                                        class="">Training List</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/trainers"
                                        class="">Trainers</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/training-type"
                                        class="">Training Type</a></li>
                            </ul>
                        </li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/promotion"
                                class=""><span>Promotion</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/resignation"
                                class=""><span>Resignation</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/termination"
                                class=""><span>Termination</span></a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#" class="">
                        <i class="ti ti-user-star"></i><span>Administration</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>Sales</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/estimates"
                                        class="">Estimates</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoice"
                                        class="">Invoices</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payments"
                                        class="">Payments</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/expenses"
                                        class="">Expenses</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/provident-fund"
                                        class="">Provident Fund</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/taxes"
                                        class="">Taxes</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>Accounting</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/categories"
                                        class="">Categories</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/budgets"
                                        class="">Budgets</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/budget-expenses"
                                        class="">Budget Expenses</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/budget-revenues"
                                        class="">Budget Revenues</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>Payroll</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-salary"
                                        class="">Employee Salary</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payslip"
                                        class="">Payslip</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payroll"
                                        class="">Payroll Items</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>Assets</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/assets"
                                        class="">Assets</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/asset-categories"
                                        class="">Asset Categories</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>Help & Supports</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/knowledgebase"
                                        class="">Knowledge Base</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/activity"
                                        class="">Activities</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>User Management</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/users"
                                        class="">Users</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/roles-permissions"
                                        class="">Roles & Permissions</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>Reports</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/expenses-report"
                                        class="">Expense Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoice-report"
                                        class="">Invoice Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payment-report"
                                        class="">Payment Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/project-report"
                                        class="">Project Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/task-report"
                                        class="">Task Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/user-report"
                                        class="">User Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-report"
                                        class="">Employee Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payslip-report"
                                        class="">Payslip Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-report"
                                        class="">Attendance Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leave-report"
                                        class="">Leave Report</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/daily-report"
                                        class="">Daily Report</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class=""><span>Settings</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">General Settings<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/profile-settings"
                                                class="">Profile</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/security-settings"
                                                class="">Security</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/notification-settings"
                                                class="">Notifications</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/connected-apps"
                                                class="">Connected Apps</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Website Settings<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/bussiness-settings"
                                                class="">Business Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/seo-settings"
                                                class="">SEO Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/localization-settings"
                                                class="">Localization</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/prefixes"
                                                class="">Prefixes</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/preferences"
                                                class="">Preferences</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-appraisal"
                                                class="">Appearance</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/language"
                                                class="">Language</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/authentication-settings"
                                                class="">Authentication</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ai-settings"
                                                class="">AI Settings</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">App Settings<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/salary-settings"
                                                class="">Salary Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/approval-settings"
                                                class="">Approval Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoice-settings"
                                                class="">Invoice Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leave-type"
                                                class="">Leave Type</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/custom-fields"
                                                class="">Custom Fields</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">System Settings<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-settings"
                                                class="">Email Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-template"
                                                class="">Email Templates</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/sms-settings"
                                                class="">SMS Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/sms-template"
                                                class="">SMS Templates</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/otp-settings"
                                                class="">OTP</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/gdpr"
                                                class="">GDPR Cookies</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/maintenance-mode"
                                                class="">Maintenance Mode</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Financial Settings<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payment-gateways"
                                                class="">Payment Gateways</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tax-rates"
                                                class="">Tax Rate</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/currencies"
                                                class="">Currencies</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Other Settings<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/custom-css"
                                                class="">Custom CSS</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/custom-js"
                                                class="">Custom JS</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/cronjob"
                                                class="">Cronjob</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/storage-settings"
                                                class="">Storage</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ban-ip-address"
                                                class="">Ban IP Address</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/backup"
                                                class="">Backup</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/clear-cache"
                                                class="">Clear Cache</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#" class="">
                        <i class="ti ti-page-break"></i><span>Pages</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/starter"
                                class=""><span>Starter</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/profile"
                                class=""><span>Profile</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/gallery"
                                class=""><span>Gallery</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/search-result"
                                class=""><span>Search Results</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/timeline"
                                class=""><span>Timeline</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/pricing"
                                class=""><span>Pricing</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/coming-soon"
                                class=""><span>Coming Soon</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/under-maintenance"
                                class=""><span>Under Maintenance</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/under-construction"
                                class=""><span>Under Construction</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/api-keys"
                                class=""><span>API Keys</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/privacy-policy"
                                class=""><span>Privacy Policy</span></a></li>
                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/terms-condition"
                                class=""><span>Terms & Conditions</span></a></li>
                        <li class="submenu">
                            <a href="#" class=""><span>Content</span> <span class="menu-arrow"></span></a>
                            <ul>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/pages">Pages</a>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Blogs<span class="menu-arrow"></span></a>
                                    <ul>
                                        <li class=""><a
                                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/blogs">All
                                                Blogs</a></li>
                                        <li class=""><a
                                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/blog-categories">Categories</a>
                                        </li>
                                        <li class=""><a
                                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/blog-comments">Comments</a>
                                        </li>
                                        <li class=""><a
                                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/blog-tags">Tags</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Locations<span class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/countries"
                                                class="">Countries</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/states"
                                                class="">States</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/cities"
                                                class="">Cities</a></li>
                                    </ul>
                                </li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/testimonials"
                                        class="">Testimonials</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/faq"
                                        class="">FAQ’S</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" class="">
                                <span>Authentication</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Login<span class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/login"
                                                class="">Cover</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/login-2"
                                                class="">Illustration</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/login-3"
                                                class="">Basic</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Register<span class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/register"
                                                class="">Cover</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/register-2"
                                                class="">Illustration</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/register-3"
                                                class="">Basic</a></li>
                                    </ul>
                                </li>
                                <li class="submenu"><a href="javascript:void(0);" class="">Forgot Password<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/forgot-password"
                                                class="">Cover</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/forgot-password-2"
                                                class="">Illustration</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/forgot-password-3"
                                                class="">Basic</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Reset Password<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/reset-password"
                                                class="">Cover</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/reset-password-2"
                                                class="">Illustration</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/reset-password-3"
                                                class="">Basic</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Email Verification<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-verification"
                                                class="">Cover</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-verification-2"
                                                class="">Illustration</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-verification-3"
                                                class="">Basic</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">2 Step Verification<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/two-step-verification"
                                                class="">Cover</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/two-step-verification-2"
                                                class="">Illustration</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/two-step-verification-3"
                                                class="">Basic</a></li>
                                    </ul>
                                </li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/lock-screen"
                                        class="">Lock Screen</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/error-404"
                                        class="">404 Error</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/error-500"
                                        class="">500 Error</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" class="">
                                <span>UI Interface</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">
                                        <i class="ti ti-hierarchy-2"></i>
                                        <span>Base UI</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-alerts"
                                                class="">Alerts</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-accordion"
                                                class="">Accordion</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-avatar"
                                                class="">Avatar</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-badges"
                                                class="">Badges</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-borders"
                                                class="">Border</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-buttons"
                                                class="">Buttons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-buttons-group"
                                                class="">Button Group</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-breadcrumb"
                                                class="">Breadcrumb</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-cards"
                                                class="">Card</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-carousel"
                                                class="">Carousel</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-colors"
                                                class="">Colors</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-dropdowns"
                                                class="">Dropdowns</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-grid"
                                                class="">Grid</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-images"
                                                class="">Images</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-lightbox"
                                                class="">Lightbox</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-media"
                                                class="">Media</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-modals"
                                                class="">Modals</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-offcanvas"
                                                class="">Offcanvas</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-pagination"
                                                class="">Pagination</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-popovers"
                                                class="">Popovers</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-progress"
                                                class="">Progress</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-placeholders"
                                                class="">Placeholders</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-spinner"
                                                class="">Spinner</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-sweetalerts"
                                                class="">Sweet Alerts</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-nav-tabs"
                                                class="">Tabs</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-toasts"
                                                class="">Toasts</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-tooltips"
                                                class="">Tooltips</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-typography"
                                                class="">Typography</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-video"
                                                class="">Video</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-sortable"
                                                class="">Sortable</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-swiperjs"
                                                class="">Swiperjs</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">
                                        <i class="ti ti-hierarchy-3"></i>
                                        <span>Advanced UI</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-ribbon"
                                                class="">Ribbon</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-clipboard"
                                                class="">Clipboard</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-drag-drop"
                                                class="">Drag & Drop</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-rangeslider"
                                                class="">Range Slider</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-rating"
                                                class="">Rating</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-text-editor"
                                                class="">Text Editor</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-counter"
                                                class="">Counter</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-scrollbar"
                                                class="">Scrollbar</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-stickynote"
                                                class="">Sticky Note</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-timeline"
                                                class="">Timeline</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">
                                        <i class="ti ti-input-search"></i>
                                        <span>Forms</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);" class="">Form Elements <span
                                                    class="menu-arrow inside-submenu"></span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-basic-inputs"
                                                        class="">Basic Inputs</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-checkbox-radios"
                                                        class="">Checkbox & Radios</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-input-groups"
                                                        class="">Input Groups</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-grid-gutters"
                                                        class="">Grid & Gutters</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-select"
                                                        class="">Form Select</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-mask"
                                                        class="">Input Masks</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-fileupload"
                                                        class="">File Uploads</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);" class="">Layouts <span
                                                    class="menu-arrow inside-submenu"></span>
                                            </a>
                                            <ul>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-horizontal"
                                                        class="">Horizontal Form</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-vertical"
                                                        class="">Vertical Form</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-floating-labels"
                                                        class="">Floating Labels</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-validation"
                                                class="">Form Validation</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-select2"
                                                class="">Select2</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-wizard"
                                                class="">Form Wizard</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-pickers"
                                                class="">Form Pickers</a>
                                        </li>

                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">
                                        <i class="ti ti-table-plus"></i>
                                        <span>Tables</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tables-basic"
                                                class="">Basic Tables </a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/data-tables"
                                                class="">Data Table </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">
                                        <i class="ti ti-chart-line"></i>
                                        <span>Charts</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-apex"
                                                class="">Apex Charts</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-c3"
                                                class="">Chart C3</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-js"
                                                class="">Chart Js</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-morris"
                                                class="">Morris Charts</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-flot"
                                                class="">Flot Charts</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-peity"
                                                class="">Peity Charts</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">
                                        <i class="ti ti-icons"></i>
                                        <span>Icons</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-fontawesome"
                                                class="">Fontawesome Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-tabler"
                                                class="">Tabler Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-bootstrap"
                                                class="">Bootstrap Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-remix"
                                                class="">Remix Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-feather"
                                                class="">Feather Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-ionic"
                                                class="">Ionic Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-material"
                                                class="">Material Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-pe7"
                                                class="">Pe7 Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-simpleline"
                                                class="">Simpleline Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-themify"
                                                class="">Themify Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-weather"
                                                class="">Weather Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-typicon"
                                                class="">Typicon Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-flag"
                                                class="">Flag Icons</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">
                                        <i class="ti ti-table-plus"></i>
                                        <span>Maps</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/maps-vector"
                                                class="">Vector</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/maps-leaflet"
                                                class="">Leaflet</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li><a href="#">Documentation</a></li>
                        <li><a href="#">Change Log</a></li>
                        <li class="submenu">
                            <a href="javascript:void(0);"><span>Multi Level</span><span class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="javascript:void(0);">Multilevel 1</a></li>
                                <li class="submenu submenu-two">
                                    <a href="javascript:void(0);">Multilevel 2<span
                                            class="menu-arrow inside-submenu"></span></a>
                                    <ul>
                                        <li><a href="javascript:void(0);">Multilevel 2.1</a></li>
                                        <li class="submenu submenu-two submenu-three">
                                            <a href="javascript:void(0);">Multilevel 2.2<span
                                                    class="menu-arrow inside-submenu inside-submenu-two"></span></a>
                                            <ul>
                                                <li><a href="javascript:void(0);">Multilevel 2.2.1</a></li>
                                                <li><a href="javascript:void(0);">Multilevel 2.2.2</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li><a href="javascript:void(0);">Multilevel 3</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
            </ul>
            <div class="d-xl-flex align-items-center d-none">
                <a href="#" class="me-3 avatar avatar-sm">
                    <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/profiles/avatar-07.jpg"
                        alt="profile" class="rounded-circle">
                </a>
                <a href="#" class="btn btn-icon btn-sm rounded-circle mode-toggle">
                    <i class="ti ti-sun"></i>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- /Horizontal Menu -->

<!-- Two Col Sidebar -->
<div class="two-col-sidebar" id="two-col-sidebar">
    <div class="sidebar sidebar-twocol">
        <div class="twocol-mini">
            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/index" class="logo-small">
                <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/logo-small.svg"
                    alt="Logo">
            </a>
            <div class="sidebar-left slimscroll">
                <div class="nav flex-column align-items-center nav-pills" id="sidebar-tabs" role="tablist"
                    aria-orientation="vertical">
                    <a href="#" class="nav-link  show active " title="Dashboard" data-bs-toggle="tab"
                        data-bs-target="#dashboard">
                        <i class="ti ti-smart-home"></i>
                    </a>
                    <a href="#" class="nav-link " title="Apps" data-bs-toggle="tab" data-bs-target="#application">
                        <i class="ti ti-layout-grid-add"></i>
                    </a>
                    <a href="#" class="nav-link " title="Super Admin" data-bs-toggle="tab"
                        data-bs-target="#super-admin">
                        <i class="ti ti-user-star"></i>
                    </a>
                    <a href="#" class="nav-link " title="Layout" data-bs-toggle="tab" data-bs-target="#layout">
                        <i class="ti ti-layout-board-split"></i>
                    </a>
                    <a href="#" class="nav-link " title="Projects" data-bs-toggle="tab" data-bs-target="#projects">
                        <i class="ti ti-users-group"></i>
                    </a>
                    <a href="#" class="nav-link " title="Crm" data-bs-toggle="tab" data-bs-target="#crm">
                        <i class="ti ti-user-shield"></i>
                    </a>
                    <a href="#" class="nav-link " title="Hrm" data-bs-toggle="tab" data-bs-target="#hrm">
                        <i class="ti ti-user"></i>
                    </a>
                    <a href="#" class="nav-link " title="Finance" data-bs-toggle="tab" data-bs-target="#finance">
                        <i class="ti ti-shopping-cart-dollar"></i>
                    </a>
                    <a href="#" class="nav-link " title="Administration" data-bs-toggle="tab"
                        data-bs-target="#administration">
                        <i class="ti ti-cash"></i>
                    </a>
                    <a href="#" class="nav-link " title="Content" data-bs-toggle="tab" data-bs-target="#content">
                        <i class="ti ti-license"></i>
                    </a>
                    <a href="#" class="nav-link " title="Pages" data-bs-toggle="tab" data-bs-target="#pages">
                        <i class="ti ti-page-break"></i>
                    </a>
                    <a href="#" class="nav-link  " title="Authentication" data-bs-toggle="tab"
                        data-bs-target="#authentication">
                        <i class="ti ti-lock-check"></i>
                    </a>
                    <a href="#" class="nav-link " title="UI Elements" data-bs-toggle="tab"
                        data-bs-target="#ui-elements">
                        <i class="ti ti-ux-circle"></i>
                    </a>
                    <a href="#" class="nav-link " title="Extras" data-bs-toggle="tab" data-bs-target="#extras">
                        <i class="ti ti-vector-triangle"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="sidebar-right">
            <div class="sidebar-logo mb-4">
                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/index" class="logo logo-normal">
                    <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/logo.svg"
                        alt="Logo">
                </a>
                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/index" class="dark-logo">
                    <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/logo-white.svg"
                        alt="Logo">
                </a>
            </div>
            <div class="sidebar-scroll">
                <h6 class="mb-3">Welcome to SmartHR</h6>
                <div class="text-center rounded bg-light p-3 mb-4">
                    <div class="avatar avatar-lg online mb-3">
                        <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/profiles/avatar-02.jpg"
                            alt="Img" class="img-fluid rounded-circle">
                    </div>
                    <h6 class="fs-12 fw-normal mb-1">Adrian Herman</h6>
                    <p class="fs-10">System Admin</p>
                </div>
                <div class="tab-content" id="v-pills-tabContent">
                    <div class="tab-pane fade  show active " id="dashboard">
                        <ul>
                            <li class="menu-title"><span>MAIN MENU</span></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/index"
                                    class="active">Admin Dashboard</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-dashboard"
                                    class="">Employee Dashboard</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/deals-dashboard"
                                    class="">Deals Dashboard</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leads-dashboard"
                                    class="">Leads Dashboard</a></li>
                        </ul>
                    </div>
                    <div class="tab-pane fade " id="application">
                        <ul>
                            <li class="menu-title"><span>APPLICATION</span></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/voice-call"
                                    class="">Voice Call</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/video-call"
                                    class="">Video Call</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/outgoing-call"
                                    class="">Outgoing Call</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/incoming-call"
                                    class="">Incoming Call</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/call-history"
                                    class="">Call History</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/calendar"
                                    class="">Calendar</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email"
                                    class="">Email</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/todo"
                                    class="">To Do</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/notes"
                                    class="">Notes</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/social-active"
                                    class="">File Manager</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/file-manager"
                                    class="">File Manager</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/kanban-view"
                                    class="">Kanban</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoices"
                                    class="">Invoices</a></li>
                        </ul>
                    </div>
                    <div class="tab-pane fade " id="super-admin">
                        <ul>
                            <li class="menu-title"><span>SUPER ADMIN</span></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/dashboard"
                                    class="">Dashboard</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/companies"
                                    class="">Companies</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/subscription"
                                    class="">Subscriptions</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/packages"
                                    class="">Packages</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/domain"
                                    class="">Domain</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/purchase-transaction"
                                    class="">Purchase Transaction</a></li>
                        </ul>
                    </div>
                    <div class="tab-pane fade " id="layout">
                        <ul>
                            <li class="menu-title"><span>LAYOUT</span></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal"
                                    class=""><span>Horizontal</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-detached"
                                    class=""><span>Detached</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-modern"
                                    class=""><span>Modern</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-two-column"
                                    class=""><span>Two Column </span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-hovered"
                                    class=""><span>Hovered</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-box"
                                    class=""><span>Boxed</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-single"
                                    class=""><span>Horizontal Single</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-overlay"
                                    class=""><span>Horizontal Overlay</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-box"
                                    class=""><span>Horizontal Box</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-sidemenu"
                                    class=""><span>Menu Aside</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-vertical-transparent"
                                    class=""><span>Transparent</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-without-header"
                                    class=""><span>Without Header</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-rtl"
                                    class=""><span>RTL</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-dark"
                                    class=""><span>Dark</span></a></li>
                        </ul>
                    </div>
                    <div class="tab-pane fade " id="projects">
                        <ul>
                            <li class="menu-title"><span>PROJECTS</span></li>
                            <li class=""><a
                                    href="https://smarthr.dreamstechnologies.com/laravel/template/public/clients-grid">Clients</a>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);"><span>Projects</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/projects-grid"
                                            class="">Projects</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tasks"
                                            class="">Tasks</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/task-board"
                                            class="">Task Board</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-pane fade " id="crm">
                        <ul>
                            <li class="menu-title"><span>CRM</span></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/contacts-grid"
                                    class=""><span>Contacts</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/companies-grid"
                                    class=""><span>Companies</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/deals-grid"
                                    class=""><span>Deals</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leads-grid"
                                    class=""><span>Leads</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/pipeline"
                                    class=""><span>Pipeline</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/analytics"
                                    class=""><span>Analytics</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/activity"
                                    class=""><span>Activities</span></a></li>
                        </ul>
                    </div>
                    <div class="tab-pane fade " id="hrm">
                        <ul>
                            <li class="menu-title"><span>HRM</span></li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""><span>Employees</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employees"
                                            class="">Employee Lists</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employees-grid"
                                            class="">Employee Grid</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-details"
                                            class="">Employee Details</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/departments"
                                            class="">Departments</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/designations"
                                            class="">Designations</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/policy"
                                            class="">Policies</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""><span>Tickets</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tickets"
                                            class="">Tickets</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ticket-details"
                                            class="">Ticket Details</a></li>
                                </ul>
                            </li>
                            <li class=""><a
                                    href="https://smarthr.dreamstechnologies.com/laravel/template/public/holidays"><span>Holidays</span></a>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""><span>Attendance</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li class="submenu submenu-two">
                                        <a href="javascript:void(0);" class="">Leaves<span
                                                class="menu-arrow inside-submenu"></span></a>
                                        <ul>
                                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leaves"
                                                    class="">Leaves (Admin)</a></li>
                                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leaves-employee"
                                                    class="">Leave (Employee)</a></li>
                                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leave-settings"
                                                    class="">Leave Settings</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-admin"
                                            class="">Attendance (Admin)</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-employee"
                                            class="">Attendance (Employee)</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/timesheets"
                                            class="">Timesheets</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/schedule-timing"
                                            class="">Shift & Schedule</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/overtime"
                                            class="">Overtime</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""><span>Performance</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-indicator"
                                            class="">Performance Indicator</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-review"
                                            class="">Performance Review</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-appraisal"
                                            class="">Performance Appraisal</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/goal-tracking"
                                            class="">Goal List</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/goal-type"
                                            class="">Goal Type</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""><span>Training</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/training"
                                            class="">Training List</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/trainers"
                                            class="">Trainers</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/training-type"
                                            class="">Training Type</a></li>
                                </ul>
                            </li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/promotion"
                                    class=""><span>Promotion</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/resignation"
                                    class=""><span>Resignation</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/termination"
                                    class=""><span>Termination</span></a></li>
                        </ul>
                    </div>
                    <div class="tab-pane fade " id="finance">
                        <ul>
                            <li class="menu-title"><span>FINANCE & ACCOUNTS</span></li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""><span>Sales</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/estimates"
                                            class="">Estimates</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoice"
                                            class="">Invoices</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payments"
                                            class="">Payments</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/expenses"
                                            class="">Expenses</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/provident-fund"
                                            class="">Provident Fund</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/taxes"
                                            class="">Taxes</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""><span>Accounting</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/categories"
                                            class="">Categories</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/budgets"
                                            class="">Budgets</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/budget-expenses"
                                            class="">Budget Expenses</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/budget-revenues"
                                            class="">Budget Revenues</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""><span>Payroll</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-salary"
                                            class="">Employee Salary</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payslip"
                                            class="">Payslip</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payroll"
                                            class="">Payroll Items</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-pane fade " id="administration">
                        <ul>
                            <li class="menu-title"><span>ADMINISTRATION</span></li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""><span>Assets</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/assets"
                                            class="">Assets</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/asset-categories"
                                            class="">Asset Categories</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""><span>Help & Supports</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/knowledgebase"
                                            class="">Knowledge Base</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/activity"
                                            class="">Activities</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""><span>User Management</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/users"
                                            class="">Users</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/roles-permissions"
                                            class="">Roles & Permissions</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""><span>Reports</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/expenses-report"
                                            class="">Expense Report</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoice-report"
                                            class="">Invoice Report</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payment-report"
                                            class="">Payment Report</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/project-report"
                                            class="">Project Report</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/task-report"
                                            class="">Task Report</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/user-report"
                                            class="">User Report</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-report"
                                            class="">Employee Report</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payslip-report"
                                            class="">Payslip Report</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-report"
                                            class="">Attendance Report</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leave-report"
                                            class="">Leave Report</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/daily-report"
                                            class="">Daily Report</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    General Settings
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/profile-settings"
                                            class="">Profile</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/security-settings"
                                            class="">Security</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/notification-settings"
                                            class="">Notifications</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/connected-apps"
                                            class="">Connected Apps</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    Website Settings
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/bussiness-settings"
                                            class="">Business Settings</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/seo-settings"
                                            class="">SEO Settings</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/localization-settings"
                                            class="">Localization</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/prefixes"
                                            class="">Prefixes</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/preferences"
                                            class="">Preferences</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-appraisal"
                                            class="">Appearance</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/language"
                                            class="">Language</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/authentication-settings"
                                            class="">Authentication</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ai-settings"
                                            class="">AI Settings</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">App Settings<span class="menu-arrow"></span></a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/salary-settings"
                                            class="">Salary Settings</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/approval-settings"
                                            class="">Approval Settings</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoice-settings"
                                            class="">Invoice Settings</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leave-type"
                                            class="">Leave Type</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/custom-fields"
                                            class="">Custom Fields</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    System Settings
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-settings"
                                            class="">Email Settings</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-template"
                                            class="">Email Templates</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/sms-settings"
                                            class="">SMS Settings</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/sms-template"
                                            class="">SMS Templates</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/otp-settings"
                                            class="">OTP</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/gdpr"
                                            class="">GDPR Cookies</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/maintenance-mode"
                                            class="">Maintenance Mode</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    Financial Settings
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payment-gateways"
                                            class="">Payment Gateways</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tax-rates"
                                            class="">Tax Rate</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/currencies"
                                            class="">Currencies</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">Other Settings<span
                                        class="menu-arrow"></span></a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/custom-css"
                                            class="">Custom CSS</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/custom-js"
                                            class="">Custom JS</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/cronjob"
                                            class="">Cronjob</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/storage-settings"
                                            class="">Storage</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ban-ip-address"
                                            class="">Ban IP Address</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/backup"
                                            class="">Backup</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/clear-cache"
                                            class="">Clear Cache</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-pane fade " id="content">
                        <ul>
                            <li class="menu-title"><span>CONTENT</span></li>
                            <li class=""><a
                                    href="https://smarthr.dreamstechnologies.com/laravel/template/public/pages">Pages</a>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    Blogs
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/blogs"
                                            class="">All Blogs</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/blog-categories"
                                            class="">Categories</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/blog-comments"
                                            class="">Comments</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/blog-tags"
                                            class="">Blog Tags</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    Locations
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/countries"
                                            class="">Countries</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/states"
                                            class="">States</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/cities"
                                            class="">Cities</a></li>
                                </ul>
                            </li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/testimonials"
                                    class="">Testimonials</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/faq"
                                    class="">FAQ’S</a></li>
                        </ul>
                    </div>
                    <div class="tab-pane fade  " id="pages">
                        <ul>
                            <li class="menu-title"><span>PAGES</span></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/starter"
                                    class=""><span>Starter</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/profile"
                                    class=""><span>Profile</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/gallery"
                                    class=""><span>Gallery</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/search-result"
                                    class=""><span>Search Results</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/timeline"
                                    class=""><span>Timeline</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/pricing"
                                    class=""><span>Pricing</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/coming-soon"
                                    class=""><span>Coming Soon</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/under-maintenance"
                                    class=""><span>Under Maintenance</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/under-construction"
                                    class=""><span>Under Construction</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/api-keys"
                                    class=""><span>API Keys</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/privacy-policy"
                                    class=""><span>Privacy Policy</span></a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/terms-condition"
                                    class=""><span>Terms & Conditions</span></a></li>
                        </ul>
                    </div>
                    <div class="tab-pane fade  " id="authentication">
                        <ul>
                            <li class="menu-title"><span>AUTHENTICATION</span></li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    Login<span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/login"
                                            class="">Cover</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/login-2"
                                            class="">Illustration</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/login-3"
                                            class="">Basic</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    Register<span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/register"
                                            class="">Cover</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/register-2"
                                            class="">Illustration</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/register-3"
                                            class="">Basic</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    Forgot Password<span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/forgot-password"
                                            class="">Cover</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/forgot-password-2"
                                            class="">Illustration</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/forgot-password-3"
                                            class="">Basic</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    Reset Password<span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/reset-password"
                                            class="">Cover</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/reset-password-2"
                                            class="">Illustration</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/reset-password-3"
                                            class="">Basic</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    Email Verification<span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-verification"
                                            class="">Cover</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-verification-2"
                                            class="">Illustration</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-verification-3"
                                            class="">Basic</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    2 Step Verification<span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/two-step-verification"
                                            class="">Cover</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/two-step-verification-2"
                                            class="">Illustration</a></li>
                                    <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/two-step-verification-3"
                                            class="">Basic</a></li>
                                </ul>
                            </li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/lock-screen"
                                    class="">Lock Screen</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/error-404"
                                    class="">404 Error</a></li>
                            <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/error-500"
                                    class="">500 Error</a></li>
                        </ul>
                    </div>
                    <div class="tab-pane fade " id="ui-elements">
                        <ul>
                            <li class="menu-title"><span>UI INTERFACE</span></li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">Base UI<span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-alerts"
                                            class="">Alerts</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-accordion"
                                            class="">Accordion</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-avatar"
                                            class="">Avatar</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-badges"
                                            class="">Badges</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-borders"
                                            class="">Border</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-buttons"
                                            class="">Buttons</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-buttons-group"
                                            class="">Button Group</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-breadcrumb"
                                            class="">Breadcrumb</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-cards"
                                            class="">Card</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-carousel"
                                            class="">Carousel</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-colors"
                                            class="">Colors</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-dropdowns"
                                            class="">Dropdowns</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-grid"
                                            class="">Grid</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-images"
                                            class="">Images</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-lightbox"
                                            class="">Lightbox</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-media"
                                            class="">Media</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-modals"
                                            class="">Modals</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-offcanvas"
                                            class="">Offcanvas</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-pagination"
                                            class="">Pagination</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-popovers"
                                            class="">Popovers</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-progress"
                                            class="">Progress</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-placeholders"
                                            class="">Placeholders</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-spinner"
                                            class="">Spinner</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-sweetalerts"
                                            class="">Sweet Alerts</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-nav-tabs"
                                            class="">Tabs</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-toasts"
                                            class="">Toasts</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-tooltips"
                                            class="">Tooltips</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-typography"
                                            class="">Typography</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-video"
                                            class="">Video</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-sortable"
                                            class="">Sortable</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-swiperjs"
                                            class="">Swiperjs</a>
                                    </li>
                                </ul>

                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""> Advanced UI <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-ribbon"
                                            class="">Ribbon</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-clipboard"
                                            class="">Clipboard</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-drag-drop"
                                            class="">Drag & Drop</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-rangeslider"
                                            class="">Range Slider</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-rating"
                                            class="">Rating</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-text-editor"
                                            class="">Text Editor</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-counter"
                                            class="">Counter</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-scrollbar"
                                            class="">Scrollbar</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-stickynote"
                                            class="">Sticky Note</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-timeline"
                                            class="">Timeline</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class=""> Forms <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li class="submenu submenu-two">
                                        <a href="javascript:void(0);" class="">Form Elements<span
                                                class="menu-arrow inside-submenu"></span></a>
                                        <ul>
                                            <li>
                                                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-basic-inputs"
                                                    class="">Basic Inputs</a>
                                            </li>
                                            <li>
                                                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-checkbox-radios"
                                                    class="">Checkbox & Radios</a>
                                            </li>
                                            <li>
                                                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-input-groups"
                                                    class="">Input Groups</a>
                                            </li>
                                            <li>
                                                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-grid-gutters"
                                                    class="">Grid & Gutters</a>
                                            </li>
                                            <li>
                                                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-select"
                                                    class="">Form Select</a>
                                            </li>
                                            <li>
                                                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-mask"
                                                    class="">Input Masks</a>
                                            </li>
                                            <li>
                                                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-fileupload"
                                                    class="">File Uploads</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="submenu submenu-two">
                                        <a href="javascript:void(0);" class="">Layouts<span
                                                class="menu-arrow inside-submenu"></span></a>
                                        <ul>
                                            <li>
                                                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-horizontal"
                                                    class="">Horizontal Form</a>
                                            </li>
                                            <li>
                                                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-vertical"
                                                    class="">Vertical Form</a>
                                            </li>
                                            <li>
                                                <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-floating-labels"
                                                    class="">Floating Labels</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-validation"
                                            class="">Form Validation</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-select2"
                                            class="">Select2</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-wizard"
                                            class="">Form Wizard</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-pickers"
                                            class="">Form Pickers</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">Tables <span class="menu-arrow"></span></a>
                                <ul>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tables-basic"
                                            class="">Basic Tables </a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/data-tables"
                                            class="">Data Table </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">Charts<span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-apex"
                                            class="">Apex Charts</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-c3"
                                            class="">Chart C3</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-js"
                                            class="">Chart Js</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-morris"
                                            class="">Morris Charts</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-flot"
                                            class="">Flot Charts</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-peity"
                                            class="">Peity Charts</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">Icons<span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-fontawesome"
                                            class="">Fontawesome Icons</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-tabler"
                                            class="">Tabler Icons</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-bootstrap"
                                            class="">Bootstrap Icons</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-remix"
                                            class="">Remix Icons</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-feather"
                                            class="">Feather Icons</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-ionic"
                                            class="">Ionic Icons</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-material"
                                            class="">Material Icons</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-pe7"
                                            class="">Pe7 Icons</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-simpleline"
                                            class="">Simpleline Icons</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-themify"
                                            class="">Themify Icons</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-weather"
                                            class="">Weather Icons</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-typicon"
                                            class="">Typicon Icons</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-flag"
                                            class="">Flag Icons</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    <i class="ti ti-table-plus"></i>
                                    <span>Maps</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/maps-vector"
                                            class="">Vector</a>
                                    </li>
                                    <li>
                                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/maps-leaflet"
                                            class="">Leaflet</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-pane fade" id="extras">
                        <ul>
                            <li class="menu-title"><span>EXTRAS</span></li>
                            <li><a href="#">Documentation</a></li>
                            <li><a href="#">Change Log</a></li>
                            <li class="submenu">
                                <a href="javascript:void(0);"><span>Multi Level</span><span
                                        class="menu-arrow"></span></a>
                                <ul>
                                    <li><a href="javascript:void(0);">Multilevel 1</a></li>
                                    <li class="submenu submenu-two">
                                        <a href="javascript:void(0);">Multilevel 2<span
                                                class="menu-arrow inside-submenu"></span></a>
                                        <ul>
                                            <li><a href="javascript:void(0);">Multilevel 2.1</a></li>
                                            <li class="submenu submenu-two submenu-three">
                                                <a href="javascript:void(0);">Multilevel 2.2<span
                                                        class="menu-arrow inside-submenu inside-submenu-two"></span></a>
                                                <ul>
                                                    <li><a href="javascript:void(0);">Multilevel 2.2.1</a></li>
                                                    <li><a href="javascript:void(0);">Multilevel 2.2.2</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                    <li><a href="javascript:void(0);">Multilevel 3</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Two Col Sidebar -->

<!-- Stacked Sidebar -->
<div class="stacked-sidebar" id="stacked-sidebar">
    <div class="sidebar sidebar-stacked" style="display: flex !important;">
        <div class="stacked-mini">
            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/index" class="logo-small">
                <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/logo-small.svg"
                    alt="Logo">
            </a>
            <div class="sidebar-left slimscroll">
                <div class="d-flex align-items-center flex-column">
                    <div class="mb-1 notification-item">
                        <a href="#" class="btn btn-menubar position-relative">
                            <i class="ti ti-bell"></i>
                            <span class="notification-status-dot"></span>
                        </a>
                    </div>
                    <div class="mb-1">
                        <a href="#" class="btn btn-menubar btnFullscreen">
                            <i class="ti ti-maximize"></i>
                        </a>
                    </div>
                    <div class="mb-1">
                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/calendar"
                            class="btn btn-menubar">
                            <i class="ti ti-layout-grid-remove"></i>
                        </a>
                    </div>
                    <div class="mb-1">
                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chat"
                            class="btn btn-menubar position-relative">
                            <i class="ti ti-brand-hipchat"></i>
                            <span
                                class="badge bg-info rounded-pill d-flex align-items-center justify-content-center header-badge">5</span>
                        </a>
                    </div>
                    <div class="mb-1">
                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email"
                            class="btn btn-menubar">
                            <i class="ti ti-mail"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="sidebar-right d-flex justify-content-between flex-column">
            <div class="sidebar-scroll">
                <h6 class="mb-3">Welcome to SmartHR</h6>
                <div class="sidebar-profile text-center rounded bg-light p-3 mb-4">
                    <div class="avatar avatar-lg online mb-3">
                        <img src="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/profiles/avatar-02.jpg"
                            alt="Img" class="img-fluid rounded-circle">
                    </div>
                    <h6 class="fs-12 fw-normal mb-1">Adrian Herman</h6>
                    <p class="fs-10">System Admin</p>
                </div>
                <div class="stack-menu">
                    <div class="nav flex-column align-items-center nav-pills" role="tablist"
                        aria-orientation="vertical">
                        <div class="row g-2">
                            <div class="col-6">
                                <a href="#menu-dashboard" role="tab" class="nav-link  show active " title="Dashboard"
                                    data-bs-toggle="tab" data-bs-target="#menu-dashboard" aria-selected="true">
                                    <span><i class="ti ti-smart-home"></i></span>
                                    <p>Dashboard</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#menu-application" role="tab" class="nav-link  " title="Apps"
                                    data-bs-toggle="tab" data-bs-target="#menu-application" aria-selected="false">
                                    <span><i class="ti ti-layout-grid-add"></i></span>
                                    <p>Applications</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#menu-superadmin" role="tab" class="nav-link " title="Apps"
                                    data-bs-toggle="tab" data-bs-target="#menu-superadmin" aria-selected="false">
                                    <span><i class="ti ti-user-star"></i></span>
                                    <p>Super Admin</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#menu-layout" role="tab" class="nav-link " title="Layout" data-bs-toggle="tab"
                                    data-bs-target="#menu-layout" aria-selected="false">
                                    <span><i class="ti ti-layout-board-split"></i></span>
                                    <p>Layouts</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#menu-project" role="tab" class="nav-link " title="Projects"
                                    data-bs-toggle="tab" data-bs-target="#menu-project" aria-selected="false">
                                    <span><i class="ti ti-folder"></i></span>
                                    <p>Projects</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#menu-crm" role="tab" class="nav-link " title="CRM" data-bs-toggle="tab"
                                    data-bs-target="#menu-crm" aria-selected="false">
                                    <span><i class="ti ti-user-shield"></i></span>
                                    <p>Crm</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#menu-hrm" role="tab" class="nav-link " title="HRM" data-bs-toggle="tab"
                                    data-bs-target="#menu-hrm" aria-selected="false">
                                    <span><i class="ti ti-users"></i></span>
                                    <p>Hrm</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#menu-finance" role="tab" class="nav-link " title="Finance & Accounts"
                                    data-bs-toggle="tab" data-bs-target="#menu-finance" aria-selected="false">
                                    <span><i class="ti ti-shopping-cart-dollar"></i></span>
                                    <p>Finance & Accounts</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#menu-administration" role="tab" class="nav-link " title="Administration"
                                    data-bs-toggle="tab" data-bs-target="#menu-administration" aria-selected="false">
                                    <span><i class="ti ti-cash"></i></span>
                                    <p>Administration</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#menu-content" role="tab" class="nav-link " title="Content"
                                    data-bs-toggle="tab" data-bs-target="#menu-content" aria-selected="false">
                                    <span><i class="ti ti-license"></i></span>
                                    <p>Contents</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#menu-pages" role="tab" class="nav-link " title="Pages" data-bs-toggle="tab"
                                    data-bs-target="#menu-pages" aria-selected="false">
                                    <span><i class="ti ti-page-break"></i></span>
                                    <p>Pages</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#menu-authentication" role="tab" class="nav-link  " title="Authentication"
                                    data-bs-toggle="tab" data-bs-target="#menu-authentication" aria-selected="false">
                                    <span><i class="ti ti-lock-check"></i></span>
                                    <p>Authentication</p>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#menu-ui-elements" role="tab" class="nav-link " title="UI Elements"
                                    data-bs-toggle="tab" data-bs-target="#menu-ui-elements" aria-selected="false">
                                    <span><i class="ti ti-ux-circle"></i></span>
                                    <p>Basic UI</p>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane fade  show active " id="menu-dashboard">
                            <ul class="stack-submenu">
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/index"
                                        class="active">Admin Dashboard</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-dashboard"
                                        class="">Employee Dashboard</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/deals-dashboard"
                                        class="">Deals Dashboard</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leads-dashboard"
                                        class="">Leads Dashboard</a></li>
                            </ul>
                        </div>
                        <div class="tab-pane fade " id="menu-superadmin">
                            <ul class="stack-submenu">
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/dashboard"
                                        class="">Dashboard</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/companies"
                                        class="">Companies</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/subscription"
                                        class="">Subscriptions</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/packages"
                                        class="">Packages</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/domain"
                                        class="">Domain</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/purchase-transaction"
                                        class="">Purchase Transaction</a></li>

                            </ul>
                        </div>
                        <div class="tab-pane fade " id="menu-application">
                            <ul class="stack-submenu">
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chat"
                                        class="">Chat</a></li>
                                <li class="submenu submenu-two">
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/call"
                                        class="">Calls<span class="menu-arrow inside-submenu"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/voice-call"
                                                class="">Voice Call</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/video-call"
                                                class="">Video Call</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/outgoing-call"
                                                class="">Outgoing Call</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/incoming-call"
                                                class="">Incoming Call</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/call-history"
                                                class="">Call History</a></li>

                                    </ul>
                                </li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/calendar"
                                        class="">Calendar</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email"
                                        class="">Email</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/todo"
                                        class="">To Do</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/notes"
                                        class="">Notes</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/file-manager"
                                        class="">File Manager</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/kanban-view"
                                        class="">Kanban</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoices"
                                        class="">Invoices</a></li>
                            </ul>
                        </div>
                        <div class="tab-pane fade " id="menu-layout">
                            <ul class="stack-submenu">
                                <li class="">
                                    <a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal">
                                        <span>Horizontal</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-detached">
                                        <span>Detached</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-modern">
                                        <span>Modern</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-two-column">
                                        <span>Two Column </span>
                                    </a>
                                </li>
                                <li class="">
                                    <a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-hovered">
                                        <span>Hovered</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-box">
                                        <span>Boxed</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-single">
                                        <span>Horizontal Single</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-overlay">
                                        <span>Horizontal Overlay</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-box">
                                        <span>Horizontal Box</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-horizontal-sidemenu">
                                        <span>Menu Aside</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-vertical-transparent">
                                        <span>Transparent</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-without-header">
                                        <span>Without Header</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-rtl">
                                        <span>RTL</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/layout-dark">
                                        <span>Dark</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane fade " id="menu-project">
                            <ul class="stack-submenu">
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/clients-grid"><span>Clients</span></a>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""><span>Projects</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/projects-grid"
                                                class="">Projects</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tasks"
                                                class="">Tasks</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/task-board"
                                                class="">Task Board</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane fade " id="menu-crm">
                            <ul class="stack-submenu">
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/contacts-grid"><span>Contacts</span></a>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/companies-grid"><span>Companies</span></a>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/deals-grid"><span>Deals</span></a>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/leads-grid"><span>Leads</span></a>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/pipeline"><span>Pipeline</span></a>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/analytics"><span>Analytics</span></a>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/activity"><span>Activities</span></a>
                                </li>

                            </ul>
                        </div>
                        <div class="tab-pane fade " id="menu-hrm">
                            <ul class="stack-submenu">
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""><span>Employees</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employees"
                                                class="">Employee Lists</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employees-grid"
                                                class="">Employee Grid</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-details"
                                                class="">Employee Details</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/departments"
                                                class="">Departments</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/designations"
                                                class="">Designations</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/policy"
                                                class="">Policies</a></li>

                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""><span>Tickets</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tickets"
                                                class="">Tickets</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ticket-details"
                                                class="">Ticket Details</a></li>
                                    </ul>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/holidays"><span>Holidays</span></a>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""><span>Attendance</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);" class="">Leaves<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leaves"
                                                        class="">Leaves (Admin)</a></li>
                                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leaves-employee"
                                                        class="">Leave (Employee)</a></li>
                                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leave-settings"
                                                        class="">Leave Settings</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-admin"
                                                class="">Attendance (Admin)</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-employee"
                                                class="">Attendance (Employee)</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/timesheets"
                                                class="">Timesheets</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/schedule-timing"
                                                class="">Shift & Schedule</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/overtime"
                                                class="">Overtime</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""><span>Performance</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-indicator"
                                                class="">Performance Indicator</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-review"
                                                class="">Performance Review</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-appraisal"
                                                class="">Performance Appraisal</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/goal-tracking"
                                                class="">Goal List</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/goal-type"
                                                class="">Goal Type</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""><span>Training</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/training"
                                                class="">Training List</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/trainers"
                                                class="">Trainers</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/training-type"
                                                class="">Training Type</a></li>
                                    </ul>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/promotion"><span>Promotion</span></a>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/resignation"><span>Resignation</span></a>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/termination"><span>Termination</span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane fade " id="menu-finance">
                            <ul class="stack-submenu">
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""><span>Sales</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/estimates"
                                                class="">Estimates</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoice"
                                                class="">Invoices</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payments"
                                                class="">Payments</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/expenses"
                                                class="">Expenses</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/provident-fund"
                                                class="">Provident Fund</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/taxes"
                                                class="">Taxes</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""><span>Accounting</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/categories"
                                                class="">Categories</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/budgets"
                                                class="">Budgets</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/budget-expenses"
                                                class="">Budget Expenses</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/budget-revenues"
                                                class="">Budget Revenues</a></li>

                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""><span>Payroll</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-salary"
                                                class="">Employee Salary</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payslip"
                                                class="">Payslip</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payroll"
                                                class="">Payroll Items</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane fade " id="menu-administration">
                            <ul class="stack-submenu">
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""><span>Assets</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/assets"
                                                class="">Assets</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/asset-categories"
                                                class="">Asset Categories</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""><span>Help & Supports</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/knowledgebase"
                                                class="">Knowledge Base</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/activity"
                                                class="">Activities</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""><span>User Management</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/users"
                                                class="">Users</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/roles-permissions"
                                                class="">Roles & Permissions</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""><span>Reports</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/expenses-report"
                                                class="">Expense Report</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoice-report"
                                                class="">Invoice Report</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payment-report"
                                                class="">Payment Report</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/project-report"
                                                class="">Project Report</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/task-report"
                                                class="">Task Report</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/user-report"
                                                class="">User Report</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-report"
                                                class="">Employee Report</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payslip-report"
                                                class="">Payslip Report</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-report"
                                                class="">Attendance Report</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leave-report"
                                                class="">Leave Report</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/daily-report"
                                                class="">Daily Report</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">
                                        General Settings
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/profile-settings"
                                                class="">Profile</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/security-settings"
                                                class="">Security</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/notification-settings"
                                                class="">Notifications</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/connected-apps"
                                                class="">Connected Apps</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">
                                        Website Settings
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/bussiness-settings"
                                                class="">Business Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/seo-settings"
                                                class="">SEO Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/localization-settings"
                                                class="">Localization</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/prefixes"
                                                class="">Prefixes</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/preferences"
                                                class="">Preferences</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/performance-appraisal"
                                                class="">Appearance</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/language"
                                                class="">Language</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/authentication-settings"
                                                class="">Authentication</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ai-settings"
                                                class="">AI Settings</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">App Settings<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/salary-settings"
                                                class="">Salary Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/approval-settings"
                                                class="">Approval Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/invoice-settings"
                                                class="">Invoice Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leave-type"
                                                class="">Leave Type</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/custom-fields"
                                                class="">Custom Fields</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">
                                        System Settings
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-settings"
                                                class="">Email Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-template"
                                                class="">Email Templates</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/sms-settings"
                                                class="">SMS Settings</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/sms-template"
                                                class="">SMS Templates</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/otp-settings"
                                                class="">OTP</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/gdpr"
                                                class="">GDPR Cookies</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/maintenance-mode"
                                                class="">Maintenance Mode</a></li>

                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">
                                        Financial Settings
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payment-gateways"
                                                class="">Payment Gateways</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tax-rates"
                                                class="">Tax Rate</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/currencies"
                                                class="">Currencies</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Other Settings<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/custom-css"
                                                class="">Custom CSS</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/custom-js"
                                                class="">Custom JS</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/cronjob"
                                                class="">Cronjob</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/storage-settings"
                                                class="">Storage</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ban-ip-address"
                                                class="">Ban IP Address</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/backup"
                                                class="">Backup</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/clear-cache"
                                                class="">Clear Cache</a></li>
                                    </ul>

                            </ul>
                        </div>
                        <div class="tab-pane fade " id="menu-content">
                            <ul class="stack-submenu">
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Blogs<span class="menu-arrow"></span></a>
                                    <ul>
                                        <li class=""><a
                                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/blogs">All
                                                Blogs</a></li>
                                        <li class=""><a
                                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/blog-categories">Categories</a>
                                        </li>
                                        <li class=""><a
                                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/blog-comments">Comments</a>
                                        </li>
                                        <li class=""><a
                                                href="https://smarthr.dreamstechnologies.com/laravel/template/public/blog-tags">Tags</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Locations<span class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/countries"
                                                class="">Countries</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/states"
                                                class="">States</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/cities"
                                                class="">Cities</a></li>

                                    </ul>
                                </li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/testimonials"
                                        class="">Testimonials</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/faq"
                                        class="">FAQ’S</a></li>

                            </ul>
                        </div>
                        <div class="tab-pane fade " id="menu-pages">
                            <ul class="stack-submenu">
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/starter"><span>Starter</span></a>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/profile"><span>Profile</span></a>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/gallery"><span>Gallery</span></a>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/search-result"><span>Search
                                            Results</span></a></li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/timeline"><span>Timeline</span></a>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/pricing"><span>Pricing</span></a>
                                </li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/coming-soon"><span>Coming
                                            Soon</span></a></li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/under-maintenance"><span>Under
                                            Maintenance</span></a></li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/under-construction"><span>Under
                                            Construction</span></a></li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/api-keys"><span>API
                                            Keys</span></a></li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/privacy-policy"><span>Privacy
                                            Policy</span></a></li>
                                <li class=""><a
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/terms-condition"><span>Terms
                                            & Conditions</span></a></li>
                            </ul>
                        </div>
                        <div class="tab-pane fade  " id="menu-authentication">
                            <ul class="stack-submenu">
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Login<span class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/login"
                                                class="">Cover</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/login-2"
                                                class="">Illustration</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/login-3"
                                                class="">Basic</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Register<span class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/register"
                                                class="">Cover</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/register-2"
                                                class="">Illustration</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/register-3"
                                                class="">Basic</a></li>

                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Reset Password<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/reset-password"
                                                class="">Cover</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/reset-password-2"
                                                class="">Illustration</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/reset-password-3"
                                                class="">Basic</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Email Verification<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-verification"
                                                class="">Cover</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-verification-2"
                                                class="">Illustration</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/email-verification-3"
                                                class="">Basic</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">2 Step Verification<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/two-step-verification"
                                                class="">Cover</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/two-step-verification-2"
                                                class="">Illustration</a></li>
                                        <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/two-step-verification-3"
                                                class="">Basic</a></li>
                                    </ul>
                                </li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/lock-screen"
                                        class="">Lock Screen</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/error-404"
                                        class="">404 Error</a></li>
                                <li><a href="https://smarthr.dreamstechnologies.com/laravel/template/public/error-500"
                                        class="">500 Error</a></li>
                            </ul>
                        </div>
                        <div class="tab-pane fade " id="menu-ui-elements">
                            <ul class="stack-submenu">
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Base UI<span class="menu-arrow"></span></a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-alerts"
                                                class="">Alerts</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-accordion"
                                                class="">Accordion</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-avatar"
                                                class="">Avatar</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-badges"
                                                class="">Badges</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-borders"
                                                class="">Border</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-buttons"
                                                class="">Buttons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-buttons-group"
                                                class="">Button Group</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-breadcrumb"
                                                class="">Breadcrumb</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-cards"
                                                class="">Card</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-carousel"
                                                class="">Carousel</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-colors"
                                                class="">Colors</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-dropdowns"
                                                class="">Dropdowns</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-grid"
                                                class="">Grid</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-images"
                                                class="">Images</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-lightbox"
                                                class="">Lightbox</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-media"
                                                class="">Media</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-modals"
                                                class="">Modals</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-offcanvas"
                                                class="">Offcanvas</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-pagination"
                                                class="">Pagination</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-popovers"
                                                class="">Popovers</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-progress"
                                                class="">Progress</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-placeholders"
                                                class="">Placeholders</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-spinner"
                                                class="">Spinner</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-sweetalerts"
                                                class="">Sweet Alerts</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-nav-tabs"
                                                class="">Tabs</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-toasts"
                                                class="">Toasts</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-tooltips"
                                                class="">Tooltips</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-typography"
                                                class="">Typography</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-video"
                                                class="">Video</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-sortable"
                                                class="">Sortable</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-swiperjs"
                                                class="">Swiperjs</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class=""> Advanced UI<span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-ribbon"
                                                class="">Ribbon</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-clipboard"
                                                class="">Clipboard</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-drag-drop"
                                                class="">Drag & Drop</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-rangeslider"
                                                class="">Range Slider</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-rating"
                                                class="">Rating</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-text-editor"
                                                class="">Text Editor</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-counter"
                                                class="">Counter</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-scrollbar"
                                                class="">Scrollbar</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-stickynote"
                                                class="">Sticky Note</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/ui-timeline"
                                                class="">Timeline</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Forms<span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);" class="">Form Elements<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-basic-inputs"
                                                        class="">Basic Inputs</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-checkbox-radios"
                                                        class="">Checkbox & Radios</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-input-groups"
                                                        class="">Input Groups</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-grid-gutters"
                                                        class="">Grid & Gutters</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-select"
                                                        class="">Form Select</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-mask"
                                                        class="">Input Masks</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-fileupload"
                                                        class="">File Uploads</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);" class="">Layouts<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-horizontal"
                                                        class="">Horizontal Form</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-vertical"
                                                        class="">Vertical Form</a>
                                                </li>
                                                <li>
                                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-floating-labels"
                                                        class="">Floating Labels</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-validation"
                                                class="">Form Validation</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-select2"
                                                class="">Select2</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-wizard"
                                                class="">Form Wizard</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/form-pickers"
                                                class="">Form Pickers</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Tables<span class="menu-arrow"></span></a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/tables-basic"
                                                class="">Basic Tables </a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/data-tables"
                                                class="">Data Table </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Charts<span class="menu-arrow"></span> </a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-apex"
                                                class="">Apex Charts</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-c3"
                                                class="">Chart C3</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-js"
                                                class="">Chart Js</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-morris"
                                                class="">Morris Charts</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-flot"
                                                class="">Flot Charts</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/chart-peity"
                                                class="">Peity Charts</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">Icons<span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-fontawesome"
                                                class="">Fontawesome Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-tabler"
                                                class="">Tabler Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-bootstrap"
                                                class="">Bootstrap Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-remix"
                                                class="">Remix Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-feather"
                                                class="">Feather Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-ionic"
                                                class="">Ionic Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-material"
                                                class="">Material Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-pe7"
                                                class="">Pe7 Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-simpleline"
                                                class="">Simpleline Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-themify"
                                                class="">Themify Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-weather"
                                                class="">Weather Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-typicon"
                                                class="">Typicon Icons</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/icon-flag"
                                                class="">Flag Icons</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="">
                                        <i class="ti ti-table-plus"></i>
                                        <span>Maps</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/maps-vector"
                                                class="">Vector</a>
                                        </li>
                                        <li>
                                            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/maps-leaflet"
                                                class="">Leaflet</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <a href="javascript:void(0);" class="d-flex align-items-center fs-12 mb-3">Documentation</a>
                <a href="javascript:void(0);" class="d-flex align-items-center fs-12">Change Log<span
                        class="badge bg-pink badge-xs text-white fs-10 ms-2">v1.7.7</span></a>
            </div>
        </div>
    </div>
</div>
<!-- /Stacked Sidebar -->
