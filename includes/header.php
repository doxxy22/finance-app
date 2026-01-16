<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$currentRole = getCurrentUserRole();
$currentUserId = getCurrentUserId();
$conn = getDBConnection();

// Get user info
$stmt = $conn->prepare("SELECT full_name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $currentUserId);
$stmt->execute();
$userResult = $stmt->get_result();
$user = $userResult->fetch_assoc();
$stmt->close();
closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="mobile-web-app-capable" content="yes">
    <title><?php echo $pageTitle ?? 'DompetKita'; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #8b5cf6;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #3b82f6;
            --dark-color: #1f2937;
            --light-color: #f9fafb;
        }
        
        * {
            -webkit-tap-highlight-color: transparent;
        }
        
        body {
            background-color: #f3f4f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
            -webkit-text-size-adjust: 100%;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 260px;
            top: 0;
            left: 0;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
        }
        
        .sidebar .logo {
            padding: 1.5rem;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            position: sticky;
            top: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            z-index: 10;
        }
        
        @media (max-width: 768px) {
            .sidebar .logo {
                padding: 1.25rem 1rem;
                font-size: 1.25rem;
            }
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.9);
            padding: 0.75rem 1.5rem;
            margin: 0.25rem 0.5rem;
            border-radius: 0.5rem;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            text-decoration: none;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            color: white;
        }
        
        .sidebar .nav-link:active {
            background-color: rgba(255,255,255,0.3);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            margin-right: 10px;
            flex-shrink: 0;
        }
        
        @media (max-width: 768px) {
            .sidebar .nav-link {
                padding: 1rem 1.5rem;
                font-size: 1rem;
                min-height: 48px; /* Touch target size */
            }
        }
        
        .main-content {
            margin-left: 260px;
            padding: 2rem;
        }
        
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem 2rem;
            margin-bottom: 2rem;
            border-radius: 0.5rem;
        }
        
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.15);
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 1rem 1rem 0 0 !important;
            padding: 1.25rem;
            font-weight: 600;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 0.5rem;
            padding: 0.5rem 1.5rem;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(102, 126, 234, 0.4);
        }
        
        .stat-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .stat-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .stat-card.income .icon {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        
        .stat-card.expense .icon {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }
        
        .stat-card.balance .icon {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }
        
        .progress {
            height: 10px;
            border-radius: 0.5rem;
        }
        
        .table {
            border-radius: 0.5rem;
            overflow: hidden;
        }
        
        .table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .badge {
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
        }
        
        /* Form responsive */
        .form-control, .form-select {
            border-radius: 0.5rem;
            border: 1px solid #e5e7eb;
            padding: 0.75rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        /* Modal responsive */
        @media (max-width: 768px) {
            .modal-dialog {
                margin: 0.5rem;
                max-width: calc(100% - 1rem);
            }
            
            .modal-header, .modal-body, .modal-footer {
                padding: 1rem;
            }
        }
        
        /* Chart responsive */
        canvas {
            max-width: 100%;
            height: auto !important;
        }
        
        #trendChart {
            max-height: 400px;
        }
        
        @media (max-width: 768px) {
            #trendChart {
                max-height: 250px;
            }
        }
        
        /* Better spacing for mobile */
        @media (max-width: 768px) {
            .row {
                margin-left: -0.5rem;
                margin-right: -0.5rem;
            }
            
            .row > * {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            
            /* Table mobile view */
            .table-responsive {
                -webkit-overflow-scrolling: touch;
            }
            
            .table {
                font-size: 0.85rem;
            }
            
            .table th,
            .table td {
                padding: 0.5rem;
                white-space: nowrap;
            }
            
            /* Stack table on very small screens */
            @media (max-width: 576px) {
                .table thead {
                    display: none;
                }
                
                .table,
                .table tbody,
                .table tr,
                .table td {
                    display: block;
                    width: 100%;
                }
                
                .table tr {
                    margin-bottom: 1rem;
                    border: 1px solid #e5e7eb;
                    border-radius: 0.5rem;
                    padding: 0.75rem;
                    background: white;
                }
                
                .table td {
                    text-align: right;
                    padding: 0.5rem;
                    border: none;
                    position: relative;
                    padding-left: 50%;
                }
                
                .table td:before {
                    content: attr(data-label);
                    position: absolute;
                    left: 0.5rem;
                    font-weight: bold;
                    text-align: left;
                }
            }
            
            /* Card improvements */
            .card-body {
                padding: 1rem;
            }
            
            /* Progress bar mobile */
            .progress {
                height: 8px;
            }
            
            /* Alert mobile */
            .alert {
                padding: 0.75rem;
                font-size: 0.9rem;
            }
        }
        
        /* Print styles */
        @media print {
            .sidebar,
            .menu-toggle,
            .navbar-custom,
            .btn {
                display: none !important;
            }
            
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }
        }
        
        /* Mobile Menu Toggle Button */
        .menu-toggle {
            display: none;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-size: 1.5rem;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            cursor: pointer;
            margin-right: 1rem;
            min-width: 44px;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            -webkit-tap-highlight-color: transparent;
            position: relative;
            z-index: 1001;
        }
        
        .menu-toggle:hover {
            background: linear-gradient(135deg, #5568d3 0%, #6a3d8f 100%);
        }
        
        .menu-toggle:active {
            transform: scale(0.95);
            opacity: 0.8;
        }
        
        .menu-toggle i {
            pointer-events: none;
        }
        
        @media (max-width: 768px) {
            .menu-toggle {
                display: flex !important;
                visibility: visible !important;
                opacity: 1 !important;
                pointer-events: auto !important;
                z-index: 1001 !important;
                position: relative !important;
            }
        }
        
        /* Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 998;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
        }
        
        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
                z-index: 1001;
                position: relative;
            }
            
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                width: 280px;
                max-width: 85vw;
                z-index: 1000;
                box-shadow: 4px 0 20px rgba(0,0,0,0.3);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
                width: 100%;
                position: relative;
                z-index: 1;
            }
            
            /* Prevent content scroll when sidebar is open */
            body.sidebar-open {
                overflow: hidden;
                position: fixed;
                width: 100%;
                height: 100%;
            }
            
            /* Ensure main content is not blocked */
            body.sidebar-open .main-content {
                pointer-events: none;
            }
            
            body.sidebar-open .main-content * {
                pointer-events: none;
            }
            
            /* But allow sidebar and menu toggle to be interactive */
            body.sidebar-open .sidebar {
                pointer-events: auto;
            }
            
            body.sidebar-open .sidebar * {
                pointer-events: auto;
            }
            
            body.sidebar-open .menu-toggle {
                pointer-events: auto !important;
                z-index: 1002 !important;
            }
            
            .navbar-custom {
                padding: 1rem;
                margin-bottom: 1rem;
            }
            
            .navbar-custom h4 {
                font-size: 1.25rem;
            }
            
            .navbar-custom .d-flex {
                flex-wrap: wrap;
            }
            
            .navbar-custom .me-3 {
                margin-top: 0.5rem;
                font-size: 0.9rem;
            }
            
            .card {
                margin-bottom: 1rem;
            }
            
            .stat-card {
                padding: 1rem;
                margin-bottom: 1rem;
            }
            
            .stat-card .icon {
                width: 50px;
                height: 50px;
                font-size: 1.25rem;
            }
            
            .stat-card h3 {
                font-size: 1.5rem;
            }
            
            .stat-card h5 {
                font-size: 0.9rem;
            }
            
            .table-responsive {
                font-size: 0.85rem;
                -webkit-overflow-scrolling: touch;
                border-radius: 0.5rem;
            }
            
            /* Better card header for mobile */
            .card-header {
                padding: 1rem;
                font-size: 1rem;
            }
            
            .card-header i {
                font-size: 1rem;
            }
            
            /* Better spacing */
            .mb-4 {
                margin-bottom: 1rem !important;
            }
            
            .mb-3 {
                margin-bottom: 0.75rem !important;
            }
            
            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }
            
            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.8rem;
            }
            
            .modal-dialog {
                margin: 0.5rem;
            }
            
            .modal-content {
                border-radius: 0.5rem;
            }
        }
        
        /* Tablet Responsive */
        @media (min-width: 769px) and (max-width: 1024px) {
            .sidebar {
                width: 240px;
            }
            
            .main-content {
                margin-left: 240px;
                padding: 1.5rem;
            }
            
            .stat-card {
                padding: 1.25rem;
            }
        }
        
        /* Touch-friendly for mobile */
        @media (max-width: 768px) {
            .nav-link {
                padding: 1rem 1.5rem;
                font-size: 1rem;
            }
            
            .nav-link i {
                width: 24px;
                font-size: 1.1rem;
            }
            
            input, select, textarea {
                font-size: 16px !important; /* Prevents zoom on iOS */
            }
            
            /* Better button spacing */
            .btn-group {
                display: flex;
                flex-wrap: wrap;
                gap: 0.25rem;
            }
            
            .btn-group .btn {
                flex: 1 1 auto;
                min-width: 80px;
            }
            
            /* Better modal for mobile */
            .modal {
                padding: 0 !important;
            }
            
            .modal-dialog {
                margin: 0;
                max-width: 100%;
                height: 100%;
            }
            
            .modal-content {
                height: 100%;
                border-radius: 0;
                border: none;
            }
            
            .modal-body {
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
            }
        }
        
        /* Very small screens */
        @media (max-width: 375px) {
            .stat-card h3 {
                font-size: 1.25rem;
            }
            
            .stat-card h5 {
                font-size: 0.85rem;
            }
            
            .navbar-custom h4 {
                font-size: 1.1rem;
            }
            
            .card-header {
                font-size: 0.9rem;
                padding: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo d-flex justify-content-between align-items-center">
            <span>
                <i class="bi bi-wallet2"></i> DompetKita
            </span>
            <button class="btn-close btn-close-white d-md-none" id="closeSidebar" style="display: none;" aria-label="Tutup menu"></button>
        </div>
        <nav class="nav flex-column mt-3">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            
            <?php if (hasRole('Admin')): ?>
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'users.php') ? 'active' : ''; ?>" href="users.php">
                <i class="bi bi-people"></i> Manajemen Pengguna
            </a>
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'categories.php') ? 'active' : ''; ?>" href="categories.php">
                <i class="bi bi-tags"></i> Manajemen Kategori
            </a>
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'transactions.php') ? 'active' : ''; ?>" href="transactions.php">
                <i class="bi bi-arrow-left-right"></i> Manajemen Transaksi
            </a>
            <?php endif; ?>
            
            <?php if (hasRole('User')): ?>
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'my_categories.php') ? 'active' : ''; ?>" href="my_categories.php">
                <i class="bi bi-tag"></i> Kategori Saya
            </a>
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'my_transactions.php') ? 'active' : ''; ?>" href="my_transactions.php">
                <i class="bi bi-receipt"></i> Transaksi Saya
            </a>
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'budget.php') ? 'active' : ''; ?>" href="budget.php">
                <i class="bi bi-piggy-bank"></i> Anggaran
            </a>
            <?php endif; ?>
            
            <?php if (hasRole('Auditor')): ?>
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'all_transactions.php') ? 'active' : ''; ?>" href="all_transactions.php">
                <i class="bi bi-list-check"></i> Semua Transaksi
            </a>
            <?php endif; ?>
            
            <a class="nav-link" href="logout.php">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </nav>
    </div>
    
    <div class="main-content">
        <nav class="navbar-custom">
            <div class="d-flex justify-content-between align-items-center w-100 flex-wrap">
                <div class="d-flex align-items-center flex-grow-1">
                    <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka menu" onclick="void(0)">
                        <i class="bi bi-list"></i>
                    </button>
                    <h4 class="mb-0 ms-2"><?php echo $pageTitle ?? 'Dashboard'; ?></h4>
                </div>
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-person-circle"></i> 
                        <strong class="d-none d-sm-inline"><?php echo htmlspecialchars($user['full_name']); ?></strong>
                        <span class="badge bg-secondary ms-2"><?php echo htmlspecialchars($currentRole); ?></span>
                    </div>
                </div>
            </div>
        </nav>

