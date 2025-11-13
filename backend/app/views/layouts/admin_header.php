<?php
/**
 * Admin Panel Header Layout
 *
 * Common header for all admin pages with sidebar navigation
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title ?? 'Admin Panel - ' . APP_NAME); ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Chart.js (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom Admin CSS -->
    <link href="<?php echo ASSETS_PATH; ?>/css/custom/admin.css" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo ASSETS_PATH; ?>/images/favicon.ico">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar">
                <div class="position-sticky pt-3">
                    <div class="sidebar-header px-3 mb-4">
                        <h5 class="text-white mb-0">
                            <i class="fas fa-school me-2"></i>
                            <span class="sidebar-title"><?php echo htmlspecialchars(APP_NAME); ?></span>
                        </h5>
                    </div>

                    <ul class="nav flex-column">
                        <!-- Dashboard -->
                        <li class="nav-item">
                            <a class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/dashboard') !== false) ? 'active' : ''; ?>" href="/admin/dashboard">
                                <i class="fas fa-tachometer-alt nav-icon"></i>
                                <span class="nav-text">Dashboard</span>
                            </a>
                        </li>

                        <!-- Students -->
                        <li class="nav-item">
                            <a class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/students') !== false) ? 'active' : ''; ?>" href="/admin/students">
                                <i class="fas fa-users nav-icon"></i>
                                <span class="nav-text">Students</span>
                            </a>
                        </li>

                        <!-- Teachers -->
                        <li class="nav-item">
                            <a class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/teachers') !== false) ? 'active' : ''; ?>" href="/admin/teachers">
                                <i class="fas fa-chalkboard-teacher nav-icon"></i>
                                <span class="nav-text">Teachers</span>
                            </a>
                        </li>

                        <!-- Academic Management -->
                        <li class="nav-item">
                            <a class="nav-link dropdown-toggle <?php echo (in_array(basename($_SERVER['REQUEST_URI']), ['classes', 'attendance', 'exams']) ? 'active' : ''); ?>" href="#" data-bs-toggle="collapse" data-bs-target="#academicSubmenu">
                                <i class="fas fa-graduation-cap nav-icon"></i>
                                <span class="nav-text">Academic</span>
                            </a>
                            <div class="collapse submenu" id="academicSubmenu">
                                <a class="nav-link submenu-item <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/classes') !== false) ? 'active' : ''; ?>" href="/admin/classes">
                                    <i class="fas fa-school nav-icon"></i>
                                    <span class="nav-text">Classes & Subjects</span>
                                </a>
                                <a class="nav-link submenu-item <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/attendance') !== false) ? 'active' : ''; ?>" href="/admin/attendance">
                                    <i class="fas fa-calendar-check nav-icon"></i>
                                    <span class="nav-text">Attendance</span>
                                </a>
                                <a class="nav-link submenu-item <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/exams') !== false) ? 'active' : ''; ?>" href="/admin/exams">
                                    <i class="fas fa-file-alt nav-icon"></i>
                                    <span class="nav-text">Exams & Results</span>
                                </a>
                            </div>
                        </li>

                        <!-- Financial Management -->
                        <li class="nav-item">
                            <a class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/fees') !== false) ? 'active' : ''; ?>" href="/admin/fees">
                                <i class="fas fa-money-bill nav-icon"></i>
                                <span class="nav-text">Fees</span>
                            </a>
                        </li>

                        <!-- Content Management -->
                        <li class="nav-item">
                            <a class="nav-link dropdown-toggle <?php echo (in_array(basename($_SERVER['REQUEST_URI']), ['events', 'gallery']) ? 'active' : ''); ?>" href="#" data-bs-toggle="collapse" data-bs-target="#contentSubmenu">
                                <i class="fas fa-newspaper nav-icon"></i>
                                <span class="nav-text">Content</span>
                            </a>
                            <div class="collapse submenu" id="contentSubmenu">
                                <a class="nav-link submenu-item <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/events') !== false) ? 'active' : ''; ?>" href="/admin/events">
                                    <i class="fas fa-calendar nav-icon"></i>
                                    <span class="nav-text">Events</span>
                                </a>
                                <a class="nav-link submenu-item <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/gallery') !== false) ? 'active' : ''; ?>" href="/admin/gallery">
                                    <i class="fas fa-images nav-icon"></i>
                                    <span class="nav-text">Gallery</span>
                                </a>
                            </div>
                        </li>

                        <!-- Reports -->
                        <li class="nav-item">
                            <a class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/reports') !== false) ? 'active' : ''; ?>" href="/admin/reports">
                                <i class="fas fa-chart-bar nav-icon"></i>
                                <span class="nav-text">Reports</span>
                            </a>
                        </li>

                        <!-- Settings -->
                        <li class="nav-item">
                            <a class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/settings') !== false) ? 'active' : ''; ?>" href="/admin/settings">
                                <i class="fas fa-cog nav-icon"></i>
                                <span class="nav-text">Settings</span>
                            </a>
                        </li>
                    </ul>

                    <hr class="text-white-50">

                    <div class="px-3">
                        <div class="d-flex align-items-center text-white text-decoration-none">
                            <i class="fas fa-user-circle me-2"></i>
                            <div>
                                <small class="d-block">Welcome,</small>
                                <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></strong>
                            </div>
                        </div>
                        <div class="mt-2">
                            <a href="/logout" class="btn btn-outline-light btn-sm w-100">
                                <i class="fas fa-sign-out-alt me-1"></i>
                                Logout
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Top navigation bar -->
                    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom mb-4">
                        <div class="container-fluid">
                            <!-- Hamburger Menu Button (Mobile) -->
                            <button class="btn btn-outline-secondary d-lg-none me-2" type="button" id="sidebarToggleMobile">
                                <i class="fas fa-bars"></i>
                            </button>
    
                            <!-- Sidebar Collapse Toggle (Desktop) -->
                            <button class="btn btn-outline-secondary d-none d-lg-block me-2" type="button" id="sidebarCollapse">
                                <i class="fas fa-angle-left"></i>
                            </button>
    
                            <!-- Page Title -->
                            <span class="navbar-brand mb-0 h1 d-lg-none">
                                <?php echo htmlspecialchars($title ?? 'Admin Panel'); ?>
                            </span>
    
                            <!-- Search Bar -->
                            <div class="d-flex flex-grow-1 mx-3" style="max-width: 400px;">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    <input type="text"
                                           class="form-control"
                                           id="globalSearch"
                                           placeholder="Search students, teachers, classes..."
                                           autocomplete="off">
                                    <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
    
                            <!-- Right side items -->
                            <div class="d-flex align-items-center">
                                <!-- Notifications -->
                                <div class="dropdown me-3">
                                    <button class="btn btn-outline-secondary position-relative" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-bell"></i>
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notificationBadge" style="display: none;">
                                            0
                                        </span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" id="notificationDropdown">
                                        <li><h6 class="dropdown-header">Notifications</h6></li>
                                        <li><a class="dropdown-item" href="#">No new notifications</a></li>
                                    </ul>
                                </div>
    
                                <!-- User Menu -->
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                                        <img src="<?php echo ASSETS_PATH; ?>/images/default-avatar.png"
                                             alt="Avatar"
                                             class="rounded-circle me-2"
                                             width="32"
                                             height="32"
                                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMTYiIGN5PSIxNiIgcj0iMTYiIGZpbGw9IiNFNUU3RUIiLz4KPHBhdGggZD0iTTE2IDE0QzE3LjEwNDYgMTQgMTggMTUuMTA0NiAxOCAxNkMxOCA5LjMzMzMgMTYuNjY2NyA4IDE2IDhDMTUuMzMzMyA4IDE0IDkuMzMzMyAxNCAxNkMxNCAxNS4xMDQ2IDE1LjEwNDYgMTYgMTYgMTZaTTE2IDIwQzE5LjMxMzcgMjAgMjIgMTYuNjg2MyAyMiAxM0MyMiA5LjMxMzcgMTkuMzEzNyA2IDE2IDZDNS42ODYzIDYgMyA5LjMxMzcgMyAxM0MzIDE2LjY4NjMgNS42ODYzIDIwIDE2IDIwWiIgZmlsbD0iIzlDQTNBRiIvPgo8L3N2Zz4K'">
                                        <span><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><h6 class="dropdown-header"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></h6></li>
                                        <li><a class="dropdown-item" href="/admin/profile">
                                            <i class="fas fa-user-edit me-2"></i>Profile
                                        </a></li>
                                        <li><a class="dropdown-item" href="/admin/settings">
                                            <i class="fas fa-cog me-2"></i>Settings
                                        </a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="/logout">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </nav>
    
                    <!-- Search Results Dropdown -->
                    <div class="search-results-container position-absolute" style="display: none; z-index: 1000; max-width: 500px;">
                        <div class="card shadow-lg border-0" id="searchResults">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0"><i class="fas fa-search me-2"></i>Search Results</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="list-group list-group-flush" id="searchResultsList">
                                    <!-- Search results will be populated here -->
                                </div>
                            </div>
                            <div class="card-footer text-center" id="searchFooter" style="display: none;">
                                <a href="#" class="btn btn-sm btn-outline-primary" id="viewAllResults">View All Results</a>
                            </div>
                        </div>
                    </div>

                <!-- Flash Messages -->
                <?php
                if (isset($_SESSION) && !empty($_SESSION['flash_messages'] ?? [])):
                    $flashMessages = $_SESSION['flash_messages'];
                    unset($_SESSION['flash_messages']);
                    foreach ($flashMessages as $message):
                ?>
                <div class="alert alert-<?php echo $message['type'] === 'error' ? 'danger' : $message['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($message['message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php
                    endforeach;
                endif;
                ?>