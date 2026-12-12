<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="turbo-cache-control" content="no-cache">
    <link rel="icon" type="image/jpeg" href="<?php echo e(asset('images/logo.jpg')); ?>?v=20261020">
    <title>MTCGS-EMS - <?php echo $__env->yieldContent('title'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        /* ===== Base ===== */
        :root {
            --sidebar-width: 252px;
            --navbar-height: 64px;
            --content-bg: #f6f4fa;
            --card-bg: #ffffff;
            --border-color: #e4deed;
            --text-color: #30293d;
            --muted-color: #746d80;
            --primary: #7048a5;
            --primary-hover: #5d398f;
            --sidebar-surface: #2e2440;
            --transition: all 0.25s ease;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { min-height: 100%; }
        body {
            font-family: 'DM Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--content-bg);
            color: var(--text-color);
            transition: background-color 0.3s ease, color 0.3s ease;
            line-height: 1.5;
        }
        .main-content h1, .main-content h2, .main-content h3,
        .main-content h4, .main-content h5, .main-content h6 {
            color: #352c43;
            line-height: 1.3;
        }
        .main-content .text-muted { color: var(--muted-color) !important; }

        /* ===== Sidebar ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-surface);
            transition: transform 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            box-shadow: 6px 0 20px rgba(22, 47, 43, 0.1);
        }
        .sidebar.is-collapsed { transform: translateX(-100%); }

        .sidebar-header {
            padding: 1rem 0.9rem 0.85rem;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.14);
        }
        .sidebar-header img {
            display: block;
            width: 52px;
            height: 52px;
            margin: 0 auto;
            object-fit: contain;
            border-radius: 10px;
            background: rgba(255,255,255,0.08);
            padding: 5px;
        }
        .sidebar-header h5 {
            color: #fff;
            margin: 0.7rem 0 0;
            font-weight: 700;
            letter-spacing: 0.3px;
            font-size: 1.05rem;
        }
        .sidebar-header small { color: rgba(255,255,255,0.72); font-size: 0.72rem; }

        .sidebar-header .branch-switcher-toggle {
            width: 100%;
            min-height: 38px;
            padding: 0.45rem 2rem 0.45rem 0.65rem;
            border: 1px solid #b89ae2;
            border-radius: 6px;
            background-color: #ffffff;
            color: #2e2440;
            font-size: 0.78rem;
            font-weight: 700;
            text-overflow: ellipsis;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.18);
            text-align: left;
            white-space: nowrap;
            overflow: hidden;
        }

        .sidebar-header .branch-switcher-toggle:focus {
            border-color: #d7c5ef;
            box-shadow: 0 0 0 0.18rem rgba(199, 175, 232, 0.28);
        }

        .sidebar-header .branch-switcher-menu {
            width: 100%;
            max-height: min(40vh, 15rem);
            overflow-y: auto;
        }

        .sidebar-header .branch-switcher-menu .dropdown-item {
            white-space: normal;
            overflow-wrap: anywhere;
            line-height: 1.35;
        }

        .sidebar-nav { padding: 0.7rem 0.7rem; flex: 1; }
        .nav-section { margin: 0.35rem 0 0.55rem; }
        .nav-section-label {
            color: rgba(255,255,255,0.62);
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.55rem 0.75rem 0.4rem;
        }
        .nav-group-label {
            color: rgba(255,255,255,0.46);
            font-size: 0.58rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.7rem 0.8rem 0.25rem;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.82);
            padding: 0.6rem 0.75rem;
            margin: 1px 0;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            font-size: 0.9rem;
            font-weight: 500;
            line-height: 1.2;
            transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
            border: 1px solid transparent;
            position: relative;
        }
        .sidebar .nav-link i { width: 18px; font-size: 0.95rem; text-align: center; }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
            border-color: rgba(255,255,255,0.06);
        }
        .sidebar .nav-link.active {
            background: rgba(164, 132, 211, 0.2);
            color: #fff;
            border-color: rgba(199, 175, 232, 0.26);
            box-shadow: inset 3px 0 0 #b89ae2;
        }

        .sidebar-submenu { margin: 1px 0; }
        .sidebar-submenu summary {
            list-style: none;
            cursor: pointer;
        }
        .sidebar-submenu summary::-webkit-details-marker { display: none; }
        .sidebar-submenu summary::after {
            content: '\f078';
            margin-left: auto;
            font-family: 'Font Awesome 6 Free';
            font-size: 0.62rem;
            font-weight: 900;
            transition: transform 0.18s ease;
        }
        .sidebar-submenu[open] summary::after { transform: rotate(180deg); }
        .sidebar-submenu-links {
            margin: 2px 0 5px 1.35rem;
            padding-left: 0.5rem;
            border-left: 1px solid rgba(255,255,255,0.16);
        }
        .sidebar-submenu-links .nav-link {
            min-height: 36px;
            padding: 0.48rem 0.65rem;
            font-size: 0.82rem;
        }
        .sidebar .nav-section-label,
        .sidebar .nav-group-label {
            text-shadow: none;
        }
        .sidebar .badge {
            font-size: 0.68rem;
            padding: 0.28rem 0.45rem;
            line-height: 1.2;
        }
        .sidebar hr { border-color: rgba(255,255,255,0.12); margin: 0.75rem 0.5rem; }

        /* ===== Top Navbar ===== */
        .top-navbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--navbar-height);
            z-index: 999;
            background: #ffffff;
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 2px 6px rgba(20, 45, 40, 0.04);
            padding: 0 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            transition: left 0.3s ease;
        }
        .navbar-brand-text {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: #111827;
            min-width: 0;
            flex: 1 1 auto;
        }
        .navbar-brand-text i { color: var(--primary); flex-shrink: 0; }
        .brand-name {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: 0;
        }
        .brand-name-short { display: none; }
        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: nowrap;
            flex-shrink: 0;
            min-width: 0;
        }
        .navbar-actions .dropdown { position: relative; z-index: 1101; }
        .navbar-actions .dropdown-menu { z-index: 1102; }
        .notification-menu { width: min(360px, calc(100vw - 1rem)); min-width: min(320px, calc(100vw - 1rem)); max-width: calc(100vw - 1rem); }
        .notification-item { white-space: normal; }
        .notification-row { display: flex; align-items: flex-start; }
        .notification-row .notification-item { min-width: 0; flex: 1 1 auto; }
        .notification-delete-form { flex: 0 0 auto; padding: 0.45rem 0.5rem 0 0; }
        .notification-delete-button { color: var(--muted-color); }
        .notification-delete-button:hover,
        .notification-delete-button:focus-visible { color: #dc3545; }
        .notification-item.unread { background: rgba(13, 110, 253, 0.08); }
        .notification-item small { color: var(--muted-color); }
        .notification-menu .notification-item strong { color: var(--text-color); }
        .notification-menu .notification-item span { color: var(--text-color); }
        .notification-menu .notification-item small { color: var(--muted-color); }

        .app-toast-region {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 2100;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
            width: min(390px, calc(100vw - 2rem));
            pointer-events: none;
        }
        .app-toast {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.9rem 1rem;
            border: 1px solid #d1d5db;
            border-left: 4px solid #2563eb;
            border-radius: 0.75rem;
            background: #fff;
            color: #1f2937;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.18);
            pointer-events: auto;
            animation: app-toast-enter 0.18s ease-out;
        }
        .app-toast[data-type="success"] { border-left-color: #16a34a; }
        .app-toast[data-type="error"] { border-left-color: #dc2626; }
        .app-toast[data-type="warning"] { border-left-color: #d97706; }
        .app-toast-message { flex: 1; min-width: 0; overflow-wrap: anywhere; }
        .app-toast-close {
            border: 0;
            padding: 0;
            background: transparent;
            color: #6b7280;
            font-size: 1.2rem;
            line-height: 1;
            cursor: pointer;
        }
        .app-toast-close:hover { color: #111827; }
        @keyframes app-toast-enter {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .theme-toggle {
            border-radius: 10px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .bg-primary { background-color: var(--primary) !important; }
        .border-primary { border-color: var(--primary) !important; }
        .text-primary { color: var(--primary) !important; }
        .btn-primary { background-color: var(--primary); border-color: var(--primary); }
        .btn-primary:hover, .btn-primary:focus { background-color: var(--primary-hover); border-color: var(--primary-hover); }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary.active {
            color: #fff;
            background-color: var(--primary);
            border-color: var(--primary);
        }
        .btn-info { background-color: #168a91; border-color: #168a91; color: #fff; }
        .btn-success { background-color: #228b62; border-color: #228b62; color: #fff; }
        .btn-danger { background-color: #dc3545; border-color: #dc3545; }
        .progress-bar { background-color: #228b62; }
        .btn { border-radius: 6px; font-weight: 600; }
        .form-label { color: #493e59; font-weight: 600; }
        .form-control, .form-select { min-height: 40px; border-color: #d5cde0; border-radius: 6px; }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(112, 72, 165, 0.15);
        }
        .form-select { accent-color: var(--primary); }
        .form-select option:checked { background: var(--primary); color: #fff; }
        .dropdown-menu {
            padding: 0.35rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(48, 36, 67, 0.14);
        }
        .dropdown-item {
            padding: 0.55rem 0.7rem;
            border-radius: 5px;
            color: var(--text-color);
            font-weight: 500;
        }
        .dropdown-item:hover, .dropdown-item:focus {
            background: rgba(112, 72, 165, 0.1);
            color: var(--primary-hover);
        }
        .dropdown-item.active, .dropdown-item:active {
            background: var(--primary);
            color: #fff;
        }

        /* ===== Main Content ===== */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            padding: calc(var(--navbar-height) + 1.35rem) 1.35rem 1.25rem;
            transition: margin-left 0.3s ease, width 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .main-content main { flex: 1; }
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 999;
            background: rgba(15, 23, 42, 0.42);
        }
        .main-content > footer {
            margin-top: 2rem;
            padding: 1rem 0;
            border-top: 1px solid var(--border-color);
            text-align: center;
            color: var(--muted-color);
            background: transparent;
        }

        /* ===== Cards & Components ===== */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: var(--card-bg);
            box-shadow: 0 1px 3px rgba(48, 36, 67, 0.045);
            transition: box-shadow 0.18s ease, background-color 0.2s ease;
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 0.9rem 1.1rem;
            font-weight: 600;
        }
        .card-body { padding: 1.1rem; }

        .module-hero {
            background: #493267;
            border: 0;
            border-radius: 8px;
            color: #fff;
            box-shadow: 0 4px 12px rgba(48, 36, 67, 0.16);
        }
        .module-hero h1, .module-hero h2, .module-hero h3, .module-hero p { color: inherit; }
        .module-hero .module-hero-subtitle { color: rgba(255,255,255,0.78); }

        .module-stat-card {
            border: 1px solid transparent;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(62, 39, 88, 0.1);
            color: #fff;
        }
        .module-stat-card h1, .module-stat-card h2, .module-stat-card h3,
        .module-stat-card h4, .module-stat-card h5, .module-stat-card h6,
        .module-stat-card p, .module-stat-card small { color: inherit; }
        .main-content .module-stat-card .text-muted { color: inherit !important; opacity: 0.78; }
        .module-stat-total { background: #493267; border-color: #493267; }
        .module-stat-primary { background: #7048a5; border-color: #7048a5; }
        .module-stat-secondary { background: #8e6ab8; border-color: #8e6ab8; }
        .module-stat-soft { background: #eee6f7; border-color: #ded0ed; color: #493267; }
        .module-section-header { background: #7048a5 !important; border-color: #7048a5 !important; color: #fff !important; }
        .module-section-header-alt { background: #8e6ab8 !important; border-color: #8e6ab8 !important; color: #fff !important; }
        .bg-theme-purple { background-color: #7048a5 !important; color: #fff !important; }
        .module-section-header h1, .module-section-header h2, .module-section-header h3,
        .module-section-header h4, .module-section-header h5, .module-section-header h6 { color: inherit; }

        .dashboard-hero {
            border: 0;
            border-radius: 8px;
            background: #493267;
            background-image: none;
            color: #fff;
            box-shadow: 0 4px 12px rgba(48, 36, 67, 0.16);
            overflow: hidden;
            position: relative;
        }
        .dashboard-hero .card-body { padding: 1.5rem 1.75rem; position: relative; z-index: 1; }
        .dashboard-hero h1,
        .dashboard-hero h2,
        .dashboard-hero h3,
        .dashboard-hero h4,
        .dashboard-hero h5,
        .dashboard-hero h6,
        .dashboard-hero p,
        .dashboard-hero .welcome-title,
        .dashboard-hero .display-6,
        .dashboard-hero .opacity-90 {
            color: #ffffff !important;
            opacity: 1 !important;
            text-shadow: 0 1px 2px rgba(30, 20, 45, 0.35);
        }

        .dashboard-stat-card {
            border: 0;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(48, 36, 67, 0.06);
            transition: box-shadow 0.18s ease;
        }
        .dashboard-stat-card:hover {
            box-shadow: 0 4px 12px rgba(48, 36, 67, 0.12);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .stat-icon i { font-size: 1.25rem; }

        .table-responsive {
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: var(--card-bg);
            -webkit-overflow-scrolling: touch;
        }
        .table-responsive table { margin-bottom: 0; }
        .table thead th {
            background: #f3f7f5;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #52635e;
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--border-color);
        }
        .table tbody td {
            padding: 0.85rem 1rem;
            vertical-align: middle;
        }

        .employee-avatar {
            width: 38px; height: 38px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            flex-shrink: 0;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* ===== Menu Toggle ===== */
        .menu-toggle {
            position: fixed;
            top: 16px;
            left: 16px;
            z-index: 1100;
            background: var(--primary);
            border: none;
            color: white;
            width: 44px;
            height: 44px;
            border-radius: 10px;
            font-size: 1.1rem;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.35);
            display: none;
        }

        /* ===== Dark Mode ===== */
        body.dark-mode {
            --content-bg: #0f172a;
            --card-bg: #1e293b;
            --border-color: #334155;
            --text-color: #e2e8f0;
            --muted-color: #94a3b8;
            background-color: var(--content-bg);
            color: var(--text-color);
        }
        body.dark-mode .top-navbar { background: #1e293b; border-bottom-color: var(--border-color); }
        body.dark-mode .navbar-brand-text { color: var(--text-color); }
        body.dark-mode .top-navbar small { color: var(--muted-color); }
        body.dark-mode .card { background-color: var(--card-bg); border-color: var(--border-color); }
        body.dark-mode .module-stat-total { background: #39294c; border-color: #61477c; color: #fff; }
        body.dark-mode .module-stat-primary { background: #50366f; border-color: #76599a; color: #fff; }
        body.dark-mode .module-stat-secondary { background: #60477d; border-color: #80639d; color: #fff; }
        body.dark-mode .module-stat-soft { background: #30243c; border-color: #5c476e; color: #f2eafb; }
        body.dark-mode .module-section-header { background: #50366f !important; border-color: #76599a !important; color: #fff !important; }
        body.dark-mode .module-section-header-alt { background: #60477d !important; border-color: #80639d !important; color: #fff !important; }
        body.dark-mode .bg-theme-purple { background-color: #603c91 !important; color: #fff !important; }
        body.dark-mode .dashboard-hero { background: #39294c; background-image: none; }
        body.dark-mode .dashboard-hero h1,
        body.dark-mode .dashboard-hero h2,
        body.dark-mode .dashboard-hero h3,
        body.dark-mode .dashboard-hero h4,
        body.dark-mode .dashboard-hero h5,
        body.dark-mode .dashboard-hero h6,
        body.dark-mode .dashboard-hero p,
        body.dark-mode .dashboard-hero .welcome-title,
        body.dark-mode .dashboard-hero .display-6,
        body.dark-mode .dashboard-hero .opacity-90 {
            color: #ffffff !important;
            opacity: 1 !important;
        }
        body.dark-mode .dashboard-stat-card { color: var(--text-color); }
        body.dark-mode .profile-page .fw-semibold,
        body.dark-mode .profile-page .text-dark { color: var(--text-color) !important; }
        .dashboard-days-late-card { background: linear-gradient(135deg, #f59e0b, #f97316); border: 0; }
        body.dark-mode .dashboard-days-late-card { background: #DC95FF; }
        body.dark-mode .card-header,
        body.dark-mode .card-header h1,
        body.dark-mode .card-header h2,
        body.dark-mode .card-header h3,
        body.dark-mode .card-header h4,
        body.dark-mode .card-header h5,
        body.dark-mode .card-header h6,
        body.dark-mode main h1,
        body.dark-mode main h2,
        body.dark-mode main h3,
        body.dark-mode main h4,
        body.dark-mode main h5,
        body.dark-mode main h6,
        body.dark-mode main label { color: var(--text-color); }
        body.dark-mode .card-header { background-color: var(--card-bg); border-bottom-color: var(--border-color); }
        body.dark-mode .table { color: var(--text-color); }
        body.dark-mode .table thead th { background: #0f172a; color: var(--text-color); border-color: var(--border-color); }
        body.dark-mode .table-light thead th { background-color: #0f172a !important; color: var(--text-color) !important; border-color: var(--border-color) !important; }
        body.dark-mode .table tbody tr,
        body.dark-mode .table tbody td { background-color: #2a2d45; border-color: rgba(255,255,255,0.1); color: #e2e8f0; }
        body.dark-mode .table-hover tbody tr:hover,
        body.dark-mode .table-hover tbody tr:hover td { background-color: #3a3d55; color: #ffffff; }
        body.dark-mode .modal-content {
            background-color: #1e293b !important;
            border-color: var(--border-color) !important;
            color: var(--text-color) !important;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.45);
        }
        body.dark-mode .modal-header,
        body.dark-mode .modal-body,
        body.dark-mode .modal-footer {
            background-color: #1e293b !important;
            border-color: var(--border-color) !important;
            color: var(--text-color) !important;
        }
        body.dark-mode .modal-title,
        body.dark-mode .modal-body .card,
        body.dark-mode .modal-body .card-header,
        body.dark-mode .modal-body .card-body,
        body.dark-mode .modal-body table,
        body.dark-mode .modal-body th,
        body.dark-mode .modal-body td,
        body.dark-mode .modal-body p,
        body.dark-mode .modal-body label,
        body.dark-mode .modal-body strong {
            color: var(--text-color) !important;
        }
        body.dark-mode .modal-body .card {
            background-color: #ffffff !important;
            border-color: rgba(148, 163, 184, 0.28) !important;
            color: #111827 !important;
        }
        body.dark-mode .modal-body .card-header {
            background-color: #f8fafc !important;
            color: #111827 !important;
        }
        body.dark-mode .modal-body .card-body {
            background-color: #ffffff !important;
            color: #111827 !important;
        }
        body.dark-mode .modal-body .table td,
        body.dark-mode .modal-body .table th {
            color: #111827 !important;
            background-color: transparent !important;
        }
        body.dark-mode .modal-body .card-body table tbody tr,
        body.dark-mode .modal-body .card-body table tbody td,
        body.dark-mode .modal-body .card-body table tbody th {
            background-color: transparent !important;
        }
        body.dark-mode .dropdown-menu { background: var(--card-bg); border-color: var(--border-color); }
        body.dark-mode .dropdown-item { color: var(--text-color); }
        body.dark-mode .dropdown-item:hover,
        body.dark-mode .dropdown-item:focus { background: rgba(147, 112, 193, 0.2); color: #e7d8fa; }
        body.dark-mode .dropdown-item.active,
        body.dark-mode .dropdown-item:active { background: #603c91; color: #ffffff; }
        body.dark-mode .sidebar .nav-group-label { color: #a9cec2; }
        body.dark-mode .sidebar .nav-section-label { color: #d1e2db; }
        body.dark-mode .sidebar .nav-link { color: #e4efea; }
        body.dark-mode .sidebar .nav-link:hover,
        body.dark-mode .sidebar .nav-link:focus { background: rgba(255,255,255,0.12); color: #ffffff; }
        body.dark-mode .sidebar .nav-link.active { background: rgba(147, 112, 193, 0.32); color: #ffffff; box-shadow: inset 3px 0 0 #c0a3e8; }
        body.dark-mode .notification-menu { background: #1e293b; border-color: #475569; box-shadow: 0 16px 32px rgba(0,0,0,0.36); }
        body.dark-mode .notification-menu > div:first-child { background: #273449; border-color: #475569 !important; color: #f8fafc; }
        body.dark-mode .notification-menu > div:first-child strong { color: #f8fafc !important; }
        body.dark-mode .notification-menu > div:first-child .btn-link { color: #d8b4fe !important; }
        body.dark-mode .notification-menu .notification-item { color: #f8fafc !important; border-color: #334155; }
        body.dark-mode .notification-menu .notification-item strong,
        body.dark-mode .notification-menu .notification-item span { color: #f8fafc !important; }
        body.dark-mode .notification-menu .notification-item small { color: #cbd5e1 !important; }
        body.dark-mode .notification-menu .notification-item.unread { background: #3b2464; }
        body.dark-mode .notification-menu .notification-item:hover,
        body.dark-mode .notification-menu .notification-item:focus { background: #603c91 !important; color: #ffffff !important; }
        body.dark-mode .notification-menu .text-muted { color: #cbd5e1 !important; }
        body.dark-mode .form-control,
        body.dark-mode .form-select {
            background: #0f172a;
            color: var(--text-color);
            border-color: var(--border-color);
        }
        body.dark-mode .form-select option { background: #1e293b; color: #e2e8f0; }
        body.dark-mode .form-select option:checked { background: #603c91; color: #fff; }
        body.dark-mode .form-control.text-dark,
        body.dark-mode .form-select.text-dark { color: var(--text-color) !important; }
        body.dark-mode .form-control::placeholder,
        body.dark-mode .form-select::placeholder { color: #94a3b8; opacity: 1; }
        body.dark-mode .border { border-color: var(--border-color) !important; }
        body.dark-mode .btn-outline-primary { color: #d3b9f4; border-color: #a985d3; }
        body.dark-mode .btn-outline-primary:hover,
        body.dark-mode .btn-outline-primary:focus { background: #603c91; border-color: #a985d3; color: #ffffff; }
        body.dark-mode .btn-outline-danger { color: #fda4af; border-color: #fb7185; }
        body.dark-mode .btn-outline-danger:hover,
        body.dark-mode .btn-outline-danger:focus { background: #be123c; border-color: #fb7185; color: #ffffff; }
        body.dark-mode .alert {
            background-color: #1e293b;
            border-color: var(--border-color);
            color: var(--text-color);
        }
        body.dark-mode .btn-light {
            background: #1e293b;
            color: var(--text-color);
            border-color: var(--border-color);
        }
        body.dark-mode main > footer { color: var(--muted-color); border-top-color: var(--border-color); }
        body.dark-mode .text-muted { color: var(--muted-color) !important; }
        body.dark-mode .bg-white,
        body.dark-mode .card-header.bg-white { background-color: var(--card-bg) !important; }
        body.dark-mode .bg-light { background-color: #0f172a !important; color: var(--text-color); }
        body.dark-mode .border-top,
        body.dark-mode .border-bottom { border-color: var(--border-color) !important; }

        /* ===== Payroll dark-mode overrides ===== */
        body.dark-mode .payroll-summary-card,
        body.dark-mode .payroll-summary-card .card-body,
        body.dark-mode .payroll-section {
            background: #182233 !important;
            border-color: rgba(148, 163, 184, 0.45) !important;
            color: #f8fafc !important;
        }
        body.dark-mode .payroll-summary-label,
        body.dark-mode .payroll-section label,
        body.dark-mode .payroll-section .form-label,
        body.dark-mode .payroll-section-header h5,
        body.dark-mode .payroll-summary-value,
        body.dark-mode .payroll-readonly,
        body.dark-mode .payroll-field,
        body.dark-mode .payroll-field.form-control,
        body.dark-mode .payroll-field.form-select,
        body.dark-mode .payroll-amount,
        body.dark-mode .payroll-section p,
        body.dark-mode .text-muted,
        body.dark-mode p.text-muted {
            color: #f8fafc !important;
        }
        body.dark-mode .payroll-summary-label {
            opacity: 1 !important;
            color: #cbd5e1 !important;
        }
        body.dark-mode .payroll-readonly,
        body.dark-mode .payroll-field,
        body.dark-mode .payroll-field.form-control,
        body.dark-mode .payroll-field.form-select {
            background: #0f172a !important;
            border-color: rgba(148, 163, 184, 0.45) !important;
            -webkit-text-fill-color: #f8fafc !important;
        }
        body.dark-mode .payroll-section-header .badge {
            background: rgba(99, 102, 241, 0.18) !important;
            color: #e2e8f0 !important;
        }
        body.dark-mode .payroll-field:focus {
            box-shadow: 0 0 0 0.2rem rgba(167, 139, 250, 0.25) !important;
            border-color: #a78bfa !important;
        }

        /* ===== Responsive ===== */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.is-open { transform: translateX(0); }
            /* leave room for the fixed hamburger toggle on the left */
            .top-navbar { left: 0; width: 100%; padding-left: 72px; }
            .main-content { margin-left: 0; width: 100%; padding: calc(var(--navbar-height) + 1rem) 1rem 1rem; }
            .menu-toggle { display: flex; align-items: center; justify-content: center; }
            .sidebar.is-open + .sidebar-backdrop { display: block; }
            /* keep the theme toggle compact, icon-only */
            .theme-toggle .theme-label { display: none; }
            .theme-toggle { padding: 0.375rem 0.6rem; }
        }
        @media (max-width: 767.98px) {
            /* swap long school name for the short abbreviation */
            .brand-name-full { display: none; }
            .brand-name-short { display: inline; }
        }
        @media (max-width: 576px) {
            .top-navbar { padding: 0 0.75rem 0 60px; height: 64px; gap: 0.5rem; }
            .menu-toggle { top: 12px; left: 12px; width: 40px; height: 40px; }
            .main-content { padding-top: calc(64px + 1rem); }
            .navbar-brand-text { font-size: 0.9rem; gap: 0.35rem; }
            .navbar-actions { gap: 0.4rem; }
            .navbar-actions > .dropdown:last-child .badge { display: none; }
            .navbar-actions .btn { white-space: nowrap; }
            .notification-menu { min-width: 0; }
            .stat-value { font-size: 1.5rem !important; }
            .welcome-title { font-size: 1.25rem !important; }
        }
        @media (max-width: 768px) {
            .table-hide-mobile { display: none; }
            .table-responsive { font-size: 0.85rem; }
        }
        .demo-tour-card {
            position: fixed;
            right: 1rem;
            bottom: 1rem;
            z-index: 2100;
            width: min(440px, calc(100vw - 2rem));
            padding: 1rem 1.1rem;
            border: 1px solid var(--border-color);
            border-top: 4px solid #0f9f9a;
            border-radius: 8px;
            background: var(--card-bg);
            color: var(--text-color);
            box-shadow: 0 14px 40px rgba(20, 15, 30, 0.28);
        }
        .demo-tour-card h2 { margin: 0 0 0.4rem; font-size: 1.1rem; }
        .demo-tour-card p { margin: 0; color: var(--muted-color); }
        .demo-tour-card .demo-tour-actions { display: flex; justify-content: space-between; gap: 0.5rem; margin-top: 1rem; }
        .demo-tour-focus { outline: 3px solid #f59e0b !important; outline-offset: 3px; border-radius: 6px; }
        .calendar-widget {
            position: fixed;
            right: 1.25rem;
            bottom: 1.25rem;
            z-index: 1040;
            width: max-content;
        }
        .calendar-widget-toggle {
            position: relative;
            min-height: 48px;
            padding: 0.65rem 1rem;
            border: 0;
            border-radius: 6px;
            background: #087f8c;
            color: #fff;
            font-weight: 700;
            box-shadow: 0 8px 24px rgba(13, 55, 66, 0.28);
            cursor: grab;
            touch-action: none;
            user-select: none;
        }
        .calendar-widget-toggle:active { cursor: grabbing; }
        .calendar-widget.is-dragging,
        .calendar-widget.is-dragging * { cursor: grabbing !important; }
        .calendar-widget-toggle:hover,
        .calendar-widget-toggle:focus-visible { background: #066874; color: #fff; }
        .calendar-widget-panel {
            position: absolute;
            right: 0;
            bottom: calc(100% + 0.75rem);
            width: min(360px, calc(100vw - 2rem));
            max-height: min(500px, calc(100vh - 7rem));
            overflow-y: auto;
            border: 1px solid #d5e0e4;
            border-radius: 8px;
            background: #fff;
            color: #18343a;
            box-shadow: 0 16px 42px rgba(19, 49, 56, 0.24);
            transform-origin: bottom right;
            animation: calendar-widget-enter 160ms ease-out;
        }
        .calendar-widget-panel.is-below {
            top: calc(100% + 0.75rem);
            bottom: auto;
            transform-origin: top right;
        }
        .calendar-widget-panel[hidden] { display: none !important; }
        @keyframes calendar-widget-enter {
            from { opacity: 0; transform: translateY(8px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .calendar-widget-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #e4ecef;
        }
        .calendar-widget-header h2 {
            margin: 0;
            font-size: 1rem;
            color: #18343a;
            cursor: grab;
            touch-action: none;
            user-select: none;
        }
        .calendar-widget-month { display: flex; align-items: center; gap: 0.25rem; }
        .calendar-widget-month-label { min-width: 128px; text-align: center; font-weight: 700; }
        .calendar-widget-icon-button {
            display: inline-grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border: 1px solid transparent;
            border-radius: 5px;
            background: transparent;
            color: #315a62;
        }
        .calendar-widget-icon-button:hover { border-color: #c9dade; background: #edf5f6; }
        .calendar-widget-body { padding: 0.75rem 1rem 1rem; }
        .calendar-widget-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 3px;
        }
        .calendar-widget-weekday {
            padding: 0.3rem 0;
            color: #637a7f;
            font-size: 0.68rem;
            font-weight: 700;
            text-align: center;
        }
        .calendar-widget-day {
            display: flex;
            min-width: 0;
            min-height: 38px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            border: 1px solid transparent;
            border-radius: 5px;
            background: transparent;
            color: #18343a;
            font-size: 0.78rem;
        }
        .calendar-widget-day:hover { background: #edf5f6; }
        .calendar-widget-day.is-today { border-color: #087f8c; font-weight: 700; }
        .calendar-widget-day.is-selected { background: #087f8c; color: #fff; }
        .calendar-widget-dots { display: flex; height: 4px; gap: 2px; }
        .calendar-widget-dot { width: 4px; height: 4px; border-radius: 50%; background: #159a8c; }
        .calendar-widget-dot.type-holiday { background: #d89000; }
        .calendar-widget-dot.type-suspension { background: #cf4c4c; }
        .calendar-widget-dot.type-leave { background: #2a83bd; }
        .calendar-widget-dot.type-schedule { background: #7657a8; }
        .calendar-widget-day.is-selected .calendar-widget-dot { background: #fff; }
        .calendar-widget-legend { display: flex; flex-wrap: wrap; gap: 0.4rem 0.7rem; margin-top: 0.65rem; }
        .calendar-widget-legend-item { display: inline-flex; align-items: center; gap: 0.3rem; color: #637a7f; font-size: 0.66rem; }
        .calendar-widget-legend .calendar-widget-dot { flex: 0 0 5px; width: 5px; height: 5px; }
        .calendar-widget-events { margin-top: 0.75rem; border-top: 1px solid #e4ecef; }
        .calendar-widget-events h3 { margin: 0; padding: 0.7rem 0 0.35rem; font-size: 0.8rem; color: #315a62; }
        .calendar-widget-event { display: flex; gap: 0.55rem; padding: 0.45rem 0; border-bottom: 1px solid #edf1f2; font-size: 0.78rem; }
        .calendar-widget-event-mark { flex: 0 0 4px; border-radius: 3px; background: #159a8c; }
        .calendar-widget-event-mark.type-holiday { background: #d89000; }
        .calendar-widget-event-mark.type-suspension { background: #cf4c4c; }
        .calendar-widget-event-mark.type-leave { background: #2a83bd; }
        .calendar-widget-event-mark.type-schedule { background: #7657a8; }
        .calendar-widget-event-title { color: #18343a; font-weight: 600; }
        .calendar-widget-event-time,
        .calendar-widget-empty { color: #637a7f; font-size: 0.73rem; }
        .calendar-widget-footer { padding-top: 0.7rem; text-align: right; }
        .calendar-widget-footer a { color: #087f8c; font-size: 0.78rem; font-weight: 700; }
        .calendar-widget.is-dragging .calendar-widget-header h2 { cursor: grabbing; }
        body.dark-mode .calendar-widget-panel { border-color: #475569; background: #1e293b; color: #f8fafc; }
        body.dark-mode .calendar-widget-header,
        body.dark-mode .calendar-widget-events { border-color: #475569; }
        body.dark-mode .calendar-widget-header h2,
        body.dark-mode .calendar-widget-day,
        body.dark-mode .calendar-widget-event-title { color: #f8fafc; }
        body.dark-mode .calendar-widget-weekday,
        body.dark-mode .calendar-widget-events h3,
        body.dark-mode .calendar-widget-event-time,
        body.dark-mode .calendar-widget-empty { color: #cbd5e1; }
        body.dark-mode .calendar-widget-icon-button { color: #d7edf0; }
        body.dark-mode .calendar-widget-icon-button:hover,
        body.dark-mode .calendar-widget-day:hover { background: #334155; }
        body.dark-mode .calendar-widget-day.is-selected { background: #087f8c; }
        body.dark-mode .calendar-widget-footer a { color: #6ed6df; }
        @media (max-width: 576px) {
            .demo-tour-card { right: 0.75rem; bottom: 0.75rem; width: calc(100vw - 1.5rem); }
            .calendar-widget { right: 0.75rem; bottom: 0.75rem; }
            .calendar-widget-panel { width: min(360px, calc(100vw - 1.5rem)); }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body data-turbo="false">
    <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="sidebar"><i class="fas fa-bars"></i></button>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="<?php echo e(asset('images/logo.jpg')); ?>" alt="MTCGS" onerror="this.style.display='none'">
            <h5>MTCGS-EMS</h5>
            <small>v2.0</small>
            <?php if(Auth::user()->isBranchAdmin()): ?>
                <?php
                    $accessibleBranchIds = Auth::user()->getAccessibleBranchIds();
                    $accessibleBranches = \App\Models\Branch::whereIn('id', $accessibleBranchIds)->orderBy('branch_name')->get();
                ?>
                <?php if($accessibleBranches->count() > 1): ?>
                    <form method="POST" action="<?php echo e(route('active-branch.update')); ?>" class="mt-3 px-2">
                        <?php echo csrf_field(); ?>
                        <label id="active-branch-label" class="form-label text-white small mb-1">Working Branch</label>
                        <div class="dropdown branch-switcher">
                            <button id="active-branch-select" type="button" class="btn branch-switcher-toggle dropdown-toggle" data-bs-toggle="dropdown" aria-labelledby="active-branch-label" aria-expanded="false">
                                <?php echo e($accessibleBranches->firstWhere('id', Auth::user()->getEffectiveBranchId())?->branch_name ?? 'Select branch'); ?>

                            </button>
                            <div class="dropdown-menu branch-switcher-menu" aria-labelledby="active-branch-select">
                            <?php $__currentLoopData = $accessibleBranches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button type="submit" name="branch_id" value="<?php echo e($branch->id); ?>" class="dropdown-item <?php echo e(Auth::user()->getEffectiveBranchId() === (int) $branch->id ? 'active' : ''); ?>">
                                    <?php echo e($branch->branch_name); ?>

                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <nav class="sidebar-nav nav flex-column" data-turbo="true">
            <div class="nav-section">
                <div class="nav-section-label">Overview</div>
                <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <?php if(Auth::user()->role !== 'employee'): ?>
                    <a class="nav-link <?php echo e(request()->routeIs('analytics.*') ? 'active' : ''); ?>" href="<?php echo e(route('analytics.index')); ?>">
                        <i class="fas fa-chart-line"></i> Analytics
                    </a>
                <?php endif; ?>
            </div>

            <?php if(Auth::user()->role === 'admin'): ?>
                <div class="nav-section">
                    <div class="nav-section-label">Administration</div>
                    <div class="nav-group-label">Organization</div>
                    <?php if(Auth::user()->admin_type === 'super_admin'): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.branches*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.branches.index')); ?>">
                            <i class="fas fa-building"></i> Branches
                        </a>
                    <?php endif; ?>
                    <?php if(Auth::user()->admin_type === 'super_admin'): ?>
                        <details class="sidebar-submenu" <?php echo e(request()->routeIs('admin.user-management*') || request()->routeIs('admin.employees*') ? 'open' : ''); ?>>
                            <summary class="nav-link <?php echo e(request()->routeIs('admin.user-management*') || request()->routeIs('admin.employees*') ? 'active' : ''); ?>">
                                <i class="fas fa-users-cog"></i> Users &amp; Admin
                            </summary>
                            <div class="sidebar-submenu-links">
                                <a class="nav-link <?php echo e(request()->routeIs('admin.user-management*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.user-management')); ?>">
                                    <i class="fas fa-user-cog"></i> Users &amp; Admin
                                </a>
                                <a class="nav-link <?php echo e(request()->routeIs('admin.employees*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.employees')); ?>">
                                    <i class="fas fa-users"></i> Employee
                                </a>
                            </div>
                        </details>
                    <?php endif; ?>
                    <?php if(Auth::user()->admin_type !== 'super_admin'): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.employees*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.employees')); ?>">
                            <i class="fas fa-users"></i> Employee
                        </a>
                    <?php endif; ?>
                    <div class="nav-group-label">Attendance &amp; DTR</div>
                    <?php if(Auth::user()->admin_type === 'branch_admin' || Auth::user()->role === 'branch_head'): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('employee.dtr.*') ? 'active' : ''); ?>" href="<?php echo e(route('employee.dtr.index')); ?>">
                            <i class="fas fa-clock"></i> My DTR
                        </a>
                    <?php endif; ?>
                    <?php if(Auth::user()->admin_type === 'super_admin' || Auth::user()->admin_type === 'branch_admin' || Auth::user()->role === 'branch_head' || Auth::user()->role === 'finance_officer'): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.attendance-management.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.attendance-management.index')); ?>">
                            <i class="fas fa-user-clock"></i> Attendance Management
                            <?php
                                $pendingAttendanceAdjustments = Auth::user()->isSuperAdmin()
                                    ? \App\Models\AttendanceLog::whereIn('override_status', ['pending_branch', 'pending_system_admin'])->count()
                                    : (Auth::user()->role === 'finance_officer'
                                        ? \App\Models\AttendanceLog::where('employee_profile_id', Auth::user()->getFinanceProfile()?->employee_profile_id)
                                            ->where('override_status', 'pending_system_admin')->count()
                                        : \App\Models\AttendanceLog::where('override_status', 'pending_branch')
                                            ->whereHas('employeeProfile', fn($query) => $query->where('branch_id', Auth::user()->getEffectiveBranchId()))
                                            ->count());
                            ?>
                            <?php if($pendingAttendanceAdjustments > 0): ?>
                                <span class="badge bg-warning ms-auto"><?php echo e($pendingAttendanceAdjustments); ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                    <a class="nav-link <?php echo e(request()->routeIs('admin.dtr.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dtr.index')); ?>">
                        <i class="fas fa-clock"></i> DTR Management
                        <?php
                            $pendingDTRQuery = \App\Models\DTR::query();
                            if (Auth::user()->isBranchAdmin()) {
                                $branchId = Auth::user()->getEffectiveBranchId();
                                if ($branchId) {
                                    $pendingDTRQuery->where('status', 'submitted')
                                        ->whereHas('employeeProfile', fn ($query) => $query->where('branch_id', $branchId));
                                } else {
                                    $pendingDTRQuery->whereRaw('0 = 1');
                                }
                            } elseif (Auth::user()->isSuperAdmin()) {
                                $pendingDTRQuery->where('status', 'pending_system_admin');
                            } else {
                                $pendingDTRQuery->whereRaw('0 = 1');
                            }
                            $pendingDTRs = $pendingDTRQuery->count();
                        ?>
                        <?php if($pendingDTRs > 0): ?>
                            <span class="badge bg-warning ms-auto"><?php echo e($pendingDTRs); ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="nav-group-label">Payroll &amp; Benefits</div>
                    <a class="nav-link <?php echo e(request()->routeIs('admin.payroll*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.payroll.periods')); ?>">
                        <i class="fas fa-calculator"></i> Payroll
                    </a>
                    <?php if(Auth::user()->isSuperAdmin() || Auth::user()->role === 'branch_head' || (Auth::user()->role === 'admin' && in_array(Auth::user()->admin_type ?? '', ['hr', 'branch_admin'], true))): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.shifts.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.shifts.index')); ?>">
                            <i class="fas fa-calendar-days"></i> Shifts & Schedules
                        </a>
                    <?php endif; ?>
                    <a class="nav-link <?php echo e(request()->routeIs('employee.payslips') ? 'active' : ''); ?>" href="<?php echo e(route('employee.payslips')); ?>">
                        <i class="fas fa-file-invoice-dollar"></i> Payslip
                    </a>
                    <a class="nav-link <?php echo e(request()->routeIs('cash-advances.*') ? 'active' : ''); ?>" href="<?php echo e(route('cash-advances.index')); ?>">
                        <i class="fas fa-hand-holding-usd"></i> Cash Advance
                    </a>
                    <?php if(Auth::user()->isSuperAdmin() || Auth::user()->isBranchAdmin()): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('cash-advances.index') && request('view') === 'history' ? 'active' : ''); ?>" href="<?php echo e(route('cash-advances.index', ['view' => 'history'])); ?>">
                            <i class="fas fa-clock-rotate-left"></i> Cash Advance History
                        </a>
                    <?php endif; ?>
                    <?php if(Auth::user()->role === 'admin' && (Auth::user()->admin_type ?? '') === 'branch_admin'): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('cash-advances.*') && request('scope') === 'my' ? 'active' : ''); ?>" href="<?php echo e(route('cash-advances.index', ['scope' => 'my'])); ?>">
                            <i class="fas fa-user-check"></i> My Cash Advance
                        </a>
                    <?php endif; ?>
                    <?php if(Auth::user()->isSuperAdmin()): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.verifications') ? 'active' : ''); ?>" href="<?php echo e(route('admin.verifications')); ?>">
                            <i class="fas fa-id-card"></i> Account Creation Approval
                            <?php
                                $pendingApprovalCount = \App\Models\User::where('id_verification_status', 'pending')->count();
                            ?>
                            <?php if($pendingApprovalCount > 0): ?>
                                <span class="badge bg-warning ms-auto"><?php echo e($pendingApprovalCount); ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                    <?php if(Auth::user()->admin_type === 'super_admin'): ?>
                        <div class="nav-group-label">Permissions &amp; Audit</div>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.homepage.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.homepage.edit')); ?>">
                            <i class="fas fa-house-user"></i> Homepage Management
                        </a>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.permissions') ? 'active' : ''); ?>" href="<?php echo e(route('admin.permissions')); ?>">
                            <i class="fas fa-lock-open"></i> Admin Permissions
                        </a>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.authority') ? 'active' : ''); ?>" href="<?php echo e(route('admin.authority')); ?>">
                            <i class="fas fa-user-shield"></i> Employee Creation Authority
                        </a>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.leave-credits.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.leave-credits.index')); ?>">
                            <i class="fas fa-award"></i> Leave Credits Management
                        </a>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.audit-logs') ? 'active' : ''); ?>" href="<?php echo e(route('admin.audit-logs')); ?>">
                            <i class="fas fa-history"></i> Audit Trail
                        </a>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.login-history') ? 'active' : ''); ?>" href="<?php echo e(route('admin.login-history')); ?>">
                            <i class="fas fa-right-to-bracket"></i> Login History
                        </a>
                    <?php endif; ?>
                    <?php if(Auth::user()->admin_type === 'super_admin' || Auth::user()->role === 'branch_head' || (Auth::user()->role === 'admin' && Auth::user()->admin_type === 'branch_admin')): ?>
                        <div class="nav-group-label">Cash Management</div>
                        <details class="sidebar-submenu" <?php echo e(request()->routeIs('admin.cash-charges.*') ? 'open' : ''); ?>>
                            <summary class="nav-link <?php echo e(request()->routeIs('admin.cash-charges.*') ? 'active' : ''); ?>">
                                <i class="fas fa-wallet"></i> Cash Charges
                            </summary>
                            <div class="sidebar-submenu-links">
                                <a class="nav-link <?php echo e(request()->routeIs('admin.cash-charges.index') && !request('scope') ? 'active' : ''); ?>" href="<?php echo e(route('admin.cash-charges.index')); ?>">
                                    <i class="fas fa-list"></i> Cash Charges
                                </a>
                                <?php if(Auth::user()->admin_type !== 'super_admin' && Auth::user()->admin_type !== 'hr'): ?>
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.cash-charges.index') && request('scope') === 'my' ? 'active' : ''); ?>" href="<?php echo e(route('admin.cash-charges.index', ['scope' => 'my'])); ?>">
                                        <i class="fas fa-user"></i> My Charges
                                    </a>
                                <?php endif; ?>
                            </div>
                        </details>
                    <?php endif; ?>
                    <div class="nav-group-label">Biometric &amp; Devices</div>
                    <a class="nav-link <?php echo e(request()->routeIs('admin.biometric') ? 'active' : ''); ?>" href="<?php echo e(route('admin.biometric')); ?>">
                        <i class="fas fa-fingerprint"></i> Biometric Setup
                    </a>
                    <?php if(Auth::user()->admin_type === 'super_admin'): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.devices.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.devices.index')); ?>">
                            <i class="fas fa-desktop"></i> Device Access
                        </a>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.branch-heads.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.branch-heads.index')); ?>">
                            <i class="fas fa-user-tie"></i> Branch Admins
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if(in_array(Auth::user()->role, ['finance_officer', 'finance_head'], true)): ?>
                <div class="nav-section">
                    <div class="nav-section-label">Finance</div>
                    <a class="nav-link <?php echo e(request()->routeIs('finance.employees') ? 'active' : ''); ?>" href="<?php echo e(route('finance.employees')); ?>">
                        <i class="fas fa-users"></i> Branch Employees
                    </a>
                    <a class="nav-link <?php echo e(request()->routeIs('employee.dtr.*') ? 'active' : ''); ?>" href="<?php echo e(route('employee.dtr.index')); ?>">
                        <i class="fas fa-clock"></i> My DTR
                    </a>
                    <a class="nav-link <?php echo e(request()->routeIs('admin.payroll*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.payroll.periods')); ?>">
                        <i class="fas fa-calculator"></i> Payroll
                    </a>
                    <a class="nav-link <?php echo e(request()->routeIs('employee.payslips') ? 'active' : ''); ?>" href="<?php echo e(route('employee.payslips')); ?>">
                        <i class="fas fa-file-invoice-dollar"></i> Payslip
                    </a>
                    <a class="nav-link <?php echo e(request()->routeIs('cash-advances.*') ? 'active' : ''); ?>" href="<?php echo e(route('cash-advances.index')); ?>">
                        <i class="fas fa-hand-holding-usd"></i> Cash Advance
                    </a>
                    <a class="nav-link <?php echo e(request()->routeIs('cash-advances.index') && request('view') === 'history' ? 'active' : ''); ?>" href="<?php echo e(route('cash-advances.index', ['view' => 'history'])); ?>">
                        <i class="fas fa-clock-rotate-left"></i> Cash Advance History
                    </a>
                    <?php if(Auth::user()->role === 'finance_officer' && Auth::user()->canApplyForCashAdvance()): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('cash-advances.*') && request('scope') === 'my' ? 'active' : ''); ?>" href="<?php echo e(route('cash-advances.index', ['scope' => 'my'])); ?>">
                            <i class="fas fa-user-check"></i> My Cash Advance
                        </a>
                    <?php endif; ?>
                    <?php if(Auth::user()->role === 'finance_officer'): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.cash-charges.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.cash-charges.index', ['scope' => 'my'])); ?>">
                            <i class="fas fa-wallet"></i> Cash Charges
                        </a>
                    <?php endif; ?>
                    <?php if(Auth::user()->isFinanceHead()): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.dtr.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dtr.index')); ?>">
                            <i class="fas fa-clock"></i> DTR Management
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="nav-section">
                <div class="nav-section-label">Workspace</div>
                <a class="nav-link <?php echo e(request()->routeIs('leave.*') ? 'active' : ''); ?>" href="<?php echo e(route('leave.index')); ?>">
                    <i class="fas fa-calendar-alt"></i> Leave
                </a>

                <a class="nav-link <?php echo e(request()->routeIs('calendar.*') ? 'active' : ''); ?>" href="<?php echo e(route('calendar.index')); ?>">
                    <i class="fas fa-calendar-check"></i> Calendar
                </a>

                <?php if(in_array(Auth::user()->role, ['employee', 'branch_head'], true)): ?>
                    <a class="nav-link <?php echo e(request()->routeIs('employee.dtr.*') ? 'active' : ''); ?>" href="<?php echo e(route('employee.dtr.index')); ?>">
                        <i class="fas fa-clock"></i> DTR
                    </a>
                <?php endif; ?>

                <?php if(Auth::user()->role === 'employee'): ?>
                    <a class="nav-link <?php echo e(request()->routeIs('employee.payslips') ? 'active' : ''); ?>" href="<?php echo e(route('employee.payslips')); ?>">
                        <i class="fas fa-file-invoice-dollar"></i> My Payslips
                    </a>
                    <?php if(Auth::user()->canApplyForCashAdvance()): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('cash-advances.*') ? 'active' : ''); ?>" href="<?php echo e(route('cash-advances.index')); ?>">
                            <i class="fas fa-hand-holding-usd"></i> Cash Advance
                        </a>
                    <?php endif; ?>
                    <a class="nav-link <?php echo e(request()->routeIs('admin.cash-charges.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.cash-charges.index', ['scope' => 'my'])); ?>">
                        <i class="fas fa-wallet"></i> Cash Charges
                    </a>
                <?php endif; ?>
            </div>

            <hr>
            <form method="POST" action="<?php echo e(route('logout')); ?>" data-turbo="false">
                <?php echo csrf_field(); ?>
                <button type="submit" class="nav-link w-100 text-start" style="background: none; border: none; cursor: pointer;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </nav>
    </div>
    <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

    <div class="top-navbar">
        <div class="navbar-brand-text">
            <i class="fas fa-building"></i>
            <span class="brand-name brand-name-full">Mother Theresa Colegio Group of Schools</span>
            <span class="brand-name brand-name-short">MTCGS</span>
            <?php
                $showBranchBadge = !Auth::user()->isSuperAdmin() && !(Auth::user()->role === 'admin' && in_array(Auth::user()->admin_type ?? '', ['hr'], true)) && session('user_branch');
            ?>
            <?php if($showBranchBadge): ?>
                <span class="badge bg-info ms-2 d-none d-md-inline-flex align-items-center gap-1">
                    <i class="fas fa-location-dot"></i> <?php echo e(strtoupper(session('user_branch'))); ?> Branch
                </span>
            <?php endif; ?>
        </div>
        <div class="navbar-actions">
            <button id="startSystemDemo" class="btn btn-outline-primary btn-sm" type="button" title="Start the guided system demo" aria-label="Start the guided system demo">
                <i class="fas fa-play" aria-hidden="true"></i><span class="d-none d-md-inline ms-1">System Demo</span>
            </button>
            <?php
                $headerNotifications = Auth::user()->notifications()->latest()->limit(5)->get();
                $unreadNotificationCount = Auth::user()->unreadNotifications()->count();
            ?>
            <div class="dropdown">
                <button class="btn btn-light btn-sm position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
                    <i class="fas fa-bell"></i>
                    <span id="liveNotificationBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger <?php echo e($unreadNotificationCount > 0 ? '' : 'd-none'); ?>"><?php echo e($unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount); ?></span>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-0 notification-menu">
                    <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                        <strong>Notifications</strong>
                        <?php if($unreadNotificationCount > 0): ?>
                            <form method="POST" action="<?php echo e(route('notifications.read-all')); ?>" class="notification-mark-all-form">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-link btn-sm p-0">Mark all read</button>
                            </form>
                        <?php endif; ?>
                    </div>
                    <?php $__empty_1 = true; $__currentLoopData = $headerNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="notification-row border-bottom">
                            <a href="<?php echo e(route('notifications.read', $notification->id)); ?>" class="dropdown-item notification-item notification-read-link <?php echo e($notification->read_at ? '' : 'unread'); ?> py-2">
                                <strong class="d-block"><?php echo e($notification->data['title'] ?? 'Notification'); ?></strong>
                                <span class="d-block"><?php echo e($notification->data['message'] ?? ''); ?></span>
                                <small><?php echo e($notification->created_at->diffForHumans()); ?></small>
                            </a>
                            <form method="POST" action="<?php echo e(route('notifications.destroy', $notification->id)); ?>" class="notification-delete-form">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-link notification-delete-button p-1" aria-label="Delete notification" title="Delete notification">
                                    <i class="fas fa-trash-alt" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="px-3 py-4 text-center text-muted">No notifications yet.</div>
                    <?php endif; ?>
                </div>
            </div>
            <button id="themeToggle" class="btn btn-outline-secondary btn-sm theme-toggle">
                <i id="themeIcon" class="fas fa-moon"></i>
                <span id="themeLabel" class="theme-label">Dark Mode</span>
            </button>
            <?php
                $headerProfile = match (Auth::user()->role) {
                    'employee' => Auth::user()->getEmployeeProfile(),
                    'finance_officer', 'finance_head' => Auth::user()->getFinanceProfile(),
                    'admin' => Auth::user()->getAdminProfile(),
                    'branch_head' => Auth::user()->getBranchHeadProfile(),
                    default => Auth::user()->profile,
                };
                if ((!$headerProfile || !$headerProfile->profile_photo)
                    && $headerProfile
                    && in_array(Auth::user()->role, ['admin', 'finance_officer', 'finance_head'], true)
                    && $headerProfile->employee_profile_id) {
                    $headerProfile = \App\Models\EmployeeProfile::find($headerProfile->employee_profile_id);
                }
                $headerRoleLabel = match (Auth::user()->role) {
                    'admin' => match (Auth::user()->admin_type ?? '') {
                        'super_admin' => 'Super Admin',
                        'hr' => 'HR',
                        'branch_admin' => 'Branch Admin',
                        default => 'Admin',
                    },
                    'finance_officer' => 'Finance Officer',
                    'finance_head' => 'Finance Head',
                    'branch_head' => 'Branch Head',
                    default => str_replace('_', ' ', ucfirst(Auth::user()->role ?? 'User')),
                };
                $headerPhotoUrl = null;
                if ($headerProfile?->profile_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($headerProfile->profile_photo)) {
                    $headerPhotoUrl = route('profile.photo', [
                        strtolower(class_basename($headerProfile)),
                        $headerProfile->id,
                    ]) . '?v=' . $headerProfile->updated_at?->timestamp;
                }
                $defaultAvatarUrl = asset('images/default-avatar.svg');
            ?>
            <div class="dropdown">
                <button id="profileMenuToggle" class="btn btn-light btn-sm d-inline-flex align-items-center gap-2 text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Open account menu">
                    <?php if($headerPhotoUrl): ?>
                        <img src="<?php echo e($headerPhotoUrl); ?>" onerror="this.onerror=null;this.src='<?php echo e($defaultAvatarUrl); ?>';" alt="Profile photo" class="rounded-circle" style="width: 28px; height: 28px; object-fit: cover;">
                    <?php else: ?>
                        <img src="<?php echo e($defaultAvatarUrl); ?>" alt="Profile photo" class="rounded-circle" style="width: 28px; height: 28px; object-fit: cover;">
                    <?php endif; ?>
                    <span class="d-none d-sm-inline"><?php echo e(Auth::user()->name); ?></span>
                    <span class="badge bg-info ms-1"><?php echo e($headerRoleLabel); ?></span>
                    <i class="fas fa-chevron-down ms-2 small"></i>
                </button>
                <ul id="profileMenu" class="dropdown-menu dropdown-menu-end" data-turbo="true">
                    <li><a class="dropdown-item" href="<?php echo e(route('profile')); ?>"><i class="fas fa-user me-2"></i> Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" data-turbo="false">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="main-content" id="mainContent">
        <main>
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert" data-auto-dismiss="5000"><?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if(session('error') && !(in_array(Auth::user()->role, ['finance_officer', 'finance_head'], true) && session('error') === 'Employee profile not found')): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <footer>
            <small>&copy; <?php echo e(date('Y')); ?> MTCGS-EMS &nbsp;·&nbsp; Employee Management System with Biometric Attendance and Payroll Integration</small>
        </footer>
    </div>

    <script data-turbo-eval="false">
        (function () {
            const liveUpdatesUrl = <?php echo json_encode(route('live-updates'), 15, 512) ?>;
            let latestAttendanceId = 0;
            let workflowUpdatesSnapshot = null;
            let hasLiveUpdatesSnapshot = false;
            let liveRequestInFlight = false;
            let attendanceRefreshQueued = false;
            let livePollTimer = null;

            function scheduleSuccessAlertDismissal(root = document) {
                const selector = '.alert-success[data-auto-dismiss]';
                const alerts = Array.from(root.querySelectorAll(selector));
                if (root instanceof Element && root.matches(selector)) alerts.unshift(root);

                alerts.forEach((alert) => {
                    if (alert.dataset.dismissScheduled) return;
                    alert.dataset.dismissScheduled = 'true';
                    const delay = Number(alert.dataset.autoDismiss) || 5000;
                    window.setTimeout(() => {
                        if (!alert.isConnected) return;
                        alert.classList.remove('show');
                        window.setTimeout(() => alert.remove(), 150);
                    }, delay);
                });
            }

            const successAlertObserver = new MutationObserver((mutations) => {
                mutations.forEach((mutation) => {
                    mutation.addedNodes.forEach((node) => {
                        if (node instanceof Element) scheduleSuccessAlertDismissal(node);
                    });
                });
            });
            successAlertObserver.observe(document.documentElement, { childList: true, subtree: true });

            function showLiveArrival(arrival) {
                const toast = document.createElement('div');
                toast.className = 'alert alert-success shadow position-fixed';
                toast.style.cssText = 'right: 1rem; bottom: 1rem; z-index: 1200; max-width: 360px;';
                toast.innerHTML = `<strong><i class="fas fa-fingerprint me-1"></i> New attendance</strong><br>${arrival.employee} (${arrival.employee_number}) at ${arrival.time || 'now'}`;
                document.body.appendChild(toast);
                window.setTimeout(() => toast.remove(), 5000);
            }

            function updateNotificationMenu(notifications, unreadCount, markAllReadUrl) {
                const menu = document.querySelector('.notification-menu');
                if (!menu || !Array.isArray(notifications)) return;

                const snapshot = JSON.stringify({ notifications, unreadCount });
                if (menu.dataset.notificationSnapshot === snapshot) return;
                menu.dataset.notificationSnapshot = snapshot;

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                const menuHeader = document.createElement('div');
                menuHeader.className = 'd-flex justify-content-between align-items-center px-3 py-2 border-bottom';
                const heading = document.createElement('strong');
                heading.textContent = 'Notifications';
                menuHeader.appendChild(heading);

                if (unreadCount > 0) {
                    const markAllForm = document.createElement('form');
                    markAllForm.method = 'POST';
                    markAllForm.action = markAllReadUrl;
                    markAllForm.className = 'notification-mark-all-form';
                    if (csrfToken) {
                        const tokenInput = document.createElement('input');
                        tokenInput.type = 'hidden';
                        tokenInput.name = '_token';
                        tokenInput.value = csrfToken;
                        markAllForm.appendChild(tokenInput);
                    }
                    const markAllButton = document.createElement('button');
                    markAllButton.type = 'submit';
                    markAllButton.className = 'btn btn-link btn-sm p-0';
                    markAllButton.textContent = 'Mark all read';
                    markAllForm.appendChild(markAllButton);
                    menuHeader.appendChild(markAllForm);
                }

                menu.replaceChildren(menuHeader);
                if (notifications.length === 0) {
                    const emptyState = document.createElement('div');
                    emptyState.className = 'px-3 py-4 text-center text-muted';
                    emptyState.textContent = 'No notifications yet.';
                    menu.appendChild(emptyState);
                    return;
                }

                notifications.forEach((notification) => {
                    const row = document.createElement('div');
                    row.className = 'notification-row border-bottom';
                    const link = document.createElement('a');
                    link.href = notification.read_url;
                    link.className = `dropdown-item notification-item notification-read-link${notification.is_read ? '' : ' unread'} py-2`;

                    const title = document.createElement('strong');
                    title.className = 'd-block';
                    title.textContent = notification.title;
                    const message = document.createElement('span');
                    message.className = 'd-block';
                    message.textContent = notification.message;
                    const createdAt = document.createElement('small');
                    createdAt.textContent = notification.created_at || '';
                    link.append(title, message, createdAt);
                    row.appendChild(link);

                    const deleteForm = document.createElement('form');
                    deleteForm.method = 'POST';
                    deleteForm.action = notification.delete_url;
                    deleteForm.className = 'notification-delete-form';
                    if (csrfToken) {
                        const tokenInput = document.createElement('input');
                        tokenInput.type = 'hidden';
                        tokenInput.name = '_token';
                        tokenInput.value = csrfToken;
                        deleteForm.appendChild(tokenInput);
                    }
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    deleteForm.appendChild(methodInput);
                    const deleteButton = document.createElement('button');
                    deleteButton.type = 'submit';
                    deleteButton.className = 'btn btn-sm btn-link notification-delete-button p-1';
                    deleteButton.setAttribute('aria-label', 'Delete notification');
                    deleteButton.title = 'Delete notification';
                    const deleteIcon = document.createElement('i');
                    deleteIcon.className = 'fas fa-trash-alt';
                    deleteIcon.setAttribute('aria-hidden', 'true');
                    deleteButton.appendChild(deleteIcon);
                    deleteForm.appendChild(deleteButton);
                    row.appendChild(deleteForm);
                    menu.appendChild(row);
                });
            }

            async function pollLiveUpdates() {
                if (!liveUpdatesUrl || liveRequestInFlight || document.hidden) return;
                liveRequestInFlight = true;
                try {
                    const response = await fetch(`${liveUpdatesUrl}?since_id=${latestAttendanceId}`, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin',
                        cache: 'no-store'
                    });
                    if (!response.ok) {
                        console.debug('Live updates HTTP status:', response.status);
                        return;
                    }
                    const data = await response.json();
                    const badge = document.getElementById('liveNotificationBadge');
                    if (badge) {
                        const count = Number(data.unread_notifications || 0);
                        badge.textContent = count > 99 ? '99+' : count;
                        badge.classList.toggle('d-none', count === 0);
                    }
                    updateNotificationMenu(data.notifications, Number(data.unread_notifications || 0), data.mark_all_read_url);
                    const arrivals = Array.isArray(data.arrivals) ? data.arrivals : [];
                    const currentWorkflowUpdatesSnapshot = JSON.stringify(data.workflow_updates || {
                        attendance: data.latest_attendance_updated_at || null,
                        ownAttendance: data.own_attendance || null
                    });
                    const workflowWasUpdated = hasLiveUpdatesSnapshot
                        && currentWorkflowUpdatesSnapshot !== workflowUpdatesSnapshot;
                    const refreshOnAttendanceUrl = /(^|\/)(dashboard|dtr|attendance|attendance-management)(\/|$)|\/finance\/(employee|payroll)(\/|$)|\/admin\/dtr/i.test(window.location.pathname);
                    if (hasLiveUpdatesSnapshot) {
                        arrivals.slice().reverse().forEach(showLiveArrival);
                        if ((arrivals.length > 0 || workflowWasUpdated)
                            && refreshOnAttendanceUrl
                            && !attendanceRefreshQueued
                            && !hasUnsavedAttendanceCorrection()) {
                            attendanceRefreshQueued = true;
                            window.setTimeout(() => window.location.reload(), 1200);
                        }
                    }
                    latestAttendanceId = Math.max(latestAttendanceId, Number(data.latest_attendance_id || 0));
                    workflowUpdatesSnapshot = currentWorkflowUpdatesSnapshot;
                    hasLiveUpdatesSnapshot = true;
                    document.dispatchEvent(new CustomEvent('mtcgs:live-updates', { detail: data }));
                } catch (error) {
                    console.debug('Live updates unavailable:', error);
                } finally {
                    liveRequestInFlight = false;
                    scheduleLivePoll();
                }
            }

            function scheduleLivePoll() {
                if (livePollTimer) window.clearTimeout(livePollTimer);
                livePollTimer = window.setTimeout(() => {
                    if (!document.hidden) pollLiveUpdates();
                    else scheduleLivePoll();
                }, 10000);
            }

            function hasUnsavedAttendanceCorrection() {
                const hasUnsavedCorrection = Array.from(document.querySelectorAll(
                    'form[id^="attendance-correction-"] input, form[id^="attendance-correction-"] textarea, form[id^="attendance-correction-"] select, [form^="attendance-correction-"]'
                )).some((input) => input.value !== input.defaultValue);
                const manualForm = document.getElementById('manual-attendance-form');
                const hasUnsavedManualAttendance = manualForm && Array.from(manualForm.querySelectorAll('input, textarea, select'))
                    .some((input) => input.value !== input.defaultValue);

                return hasUnsavedCorrection || hasUnsavedManualAttendance;
            }

            if (liveUpdatesUrl) {
                pollLiveUpdates();
                document.addEventListener('visibilitychange', () => {
                    if (!document.hidden) pollLiveUpdates();
                });
                window.addEventListener('pageshow', pollLiveUpdates);
            }

            function updateNotificationBadge(count) {
                const notificationBadge = document.getElementById('liveNotificationBadge');
                if (!notificationBadge) return;
                const unreadCount = Number(count || 0);
                notificationBadge.textContent = unreadCount > 99 ? '99+' : unreadCount;
                notificationBadge.classList.toggle('d-none', unreadCount === 0);
            }

            async function requestNotificationJson(url, options = {}) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                const response = await fetch(url, {
                    credentials: 'same-origin',
                    ...options,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                        ...(options.headers || {})
                    }
                });
                if (!response.ok) throw new Error(`Notification request failed: ${response.status}`);
                return response.json();
            }

            document.addEventListener('submit', async (event) => {
                const form = event.target.closest('.notification-menu .notification-mark-all-form, .notification-menu .notification-delete-form');
                if (!form) return;
                event.preventDefault();

                try {
                    const result = await requestNotificationJson(form.action, {
                        method: 'POST',
                        body: new FormData(form)
                    });
                    if (!result.success) return;

                    const notificationMenu = form.closest('.notification-menu');
                    updateNotificationBadge(result.unread_count);
                    if (form.matches('.notification-mark-all-form')) {
                        notificationMenu.querySelectorAll('.notification-item.unread').forEach((item) => item.classList.remove('unread'));
                        form.remove();
                    } else {
                        form.closest('.notification-row')?.remove();
                        if (!notificationMenu.querySelector('.notification-row')) {
                            const emptyState = document.createElement('div');
                            emptyState.className = 'px-3 py-4 text-center text-muted';
                            emptyState.textContent = 'No notifications yet.';
                            notificationMenu.appendChild(emptyState);
                        }
                    }
                } catch (error) {
                    console.error(error);
                }
            });

            document.addEventListener('click', async (event) => {
                const link = event.target.closest('.notification-menu .notification-read-link');
                if (!link) return;
                event.preventDefault();

                try {
                    const result = await requestNotificationJson(link.href);
                    if (result.success) {
                        link.classList.remove('unread');
                        updateNotificationBadge(result.unread_count);
                        const destination = new URL(result.url || link.href, window.location.href);
                        if (destination.href !== window.location.href) {
                            Turbo.visit(destination.href);
                        }
                    }
                } catch (error) {
                    console.error(error);
                    Turbo.visit(link.href);
                }
            });

            const sidebarScrollKey = 'mtcgs-sidebar-scroll-y';

            function preserveSidebarScroll(event) {
                const link = event.target.closest('.sidebar a[href]:not([href="#"]):not([data-turbo="false"]), #sidebar a[href]:not([href="#"]):not([data-turbo="false"])');
                if (!link) return;
                sessionStorage.setItem(sidebarScrollKey, String(window.scrollY));
            }

            function restoreSidebarScroll() {
                const savedScroll = sessionStorage.getItem(sidebarScrollKey);
                if (savedScroll === null) return;

                sessionStorage.removeItem(sidebarScrollKey);
                window.requestAnimationFrame(() => {
                    window.requestAnimationFrame(() => {
                        window.scrollTo({ top: Number(savedScroll) || 0, left: 0, behavior: 'auto' });
                    });
                });
            }

            restoreSidebarScroll();
            document.addEventListener('click', preserveSidebarScroll);

            function closeSidebar() {
                const sidebar = document.getElementById('sidebar');
                if (window.innerWidth <= 992 && sidebar) {
                    sidebar.classList.remove('is-open');
                    document.getElementById('menuToggle')?.setAttribute('aria-expanded', 'false');
                }
            }

            document.addEventListener('turbo:before-visit', closeSidebar);
            document.addEventListener('turbo:load', function () {
                restoreSidebarScroll();
                closeSidebar();
            });

            document.addEventListener('click', function (event) {
                const menuToggle = event.target.closest('#menuToggle');
                const sidebar = document.getElementById('sidebar');
                if (menuToggle && sidebar) {
                    event.stopPropagation();
                    sidebar.classList.toggle('is-open');
                    menuToggle.setAttribute('aria-expanded', sidebar.classList.contains('is-open') ? 'true' : 'false');
                    return;
                }
                const currentSidebar = document.getElementById('sidebar');
                const currentToggle = document.getElementById('menuToggle');
                if (window.innerWidth <= 992 && currentSidebar?.classList.contains('is-open')) {
                    if (!currentSidebar.contains(event.target) && !currentToggle?.contains(event.target)) {
                        closeSidebar();
                    }
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key !== 'Escape') return;
                const sidebar = document.getElementById('sidebar');
                const menuToggle = document.getElementById('menuToggle');
                if (sidebar?.classList.contains('is-open')) {
                    sidebar.classList.remove('is-open');
                    menuToggle?.setAttribute('aria-expanded', 'false');
                }
            });

            function applyTheme(theme) {
                const themeToggle = document.getElementById('themeToggle');
                const themeIcon = document.getElementById('themeIcon');
                const themeLabel = document.getElementById('themeLabel');
                if (!themeToggle || !themeIcon || !themeLabel) return;
                if (theme === 'dark') {
                    document.body.classList.add('dark-mode');
                    themeIcon.classList.replace('fa-moon', 'fa-sun');
                    themeLabel.textContent = 'Light Mode';
                    themeToggle.classList.remove('btn-outline-secondary');
                    themeToggle.classList.add('btn-outline-light');
                } else {
                    document.body.classList.remove('dark-mode');
                    themeIcon.classList.replace('fa-sun', 'fa-moon');
                    themeLabel.textContent = 'Dark Mode';
                    themeToggle.classList.remove('btn-outline-light');
                    themeToggle.classList.add('btn-outline-secondary');
                }
                localStorage.setItem('mtcgsTheme', theme);
            }

            applyTheme(localStorage.getItem('mtcgsTheme') || 'light');
            scheduleSuccessAlertDismissal();
            document.addEventListener('click', function (event) {
                if (event.target.closest('#themeToggle')) {
                    applyTheme(document.body.classList.contains('dark-mode') ? 'light' : 'dark');
                }
            });
            document.addEventListener('turbo:load', function () {
                applyTheme(localStorage.getItem('mtcgsTheme') || 'light');
                scheduleSuccessAlertDismissal();
            });
        })();
    </script>
    <?php echo $__env->make('calendar.widget', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div id="appToastRegion" class="app-toast-region" aria-live="polite" aria-relevant="additions"></div>
    <script>
        window.showAppToast = function (message, type) {
            const region = document.getElementById('appToastRegion');
            if (!region) return;

            const normalizedType = ['success', 'error', 'warning'].includes(type) ? type : 'info';
            const toast = document.createElement('div');
            toast.className = 'app-toast';
            toast.dataset.type = normalizedType;
            toast.setAttribute('role', normalizedType === 'error' ? 'alert' : 'status');

            const text = document.createElement('span');
            text.className = 'app-toast-message';
            text.textContent = String(message ?? '');

            const closeButton = document.createElement('button');
            closeButton.className = 'app-toast-close';
            closeButton.type = 'button';
            closeButton.setAttribute('aria-label', 'Dismiss notification');
            closeButton.textContent = '×';
            closeButton.addEventListener('click', () => toast.remove());

            toast.append(text, closeButton);
            region.appendChild(toast);
            window.setTimeout(() => toast.remove(), normalizedType === 'error' ? 8000 : 5000);
        };
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
    <script>
        (() => {
            const setupSystemDemo = () => {
                const trigger = document.getElementById('startSystemDemo');
                const navigation = document.querySelector('.sidebar-nav');
                if (!trigger || !navigation || trigger.dataset.demoBound === 'true') return;
                trigger.dataset.demoBound = 'true';

                const links = Array.from(navigation.querySelectorAll('a.nav-link'));
                const findLink = (matches) => links.find((link) => {
                    const path = new URL(link.href, window.location.href).pathname.replace(/\/$/, '');
                    return matches(path, link);
                });
                const stepDefinitions = [
                    { target: document.querySelector('.sidebar-header'), title: 'Your workspace', text: 'Your signed-in role and working branch determine which tools and records are available.' },
                    { target: findLink((path) => path === '/dashboard'), title: 'Dashboard', text: 'Start here for the summaries and pending work available to your account.' },
                    { target: findLink((path) => path.includes('/employees')), title: 'Employee records', text: 'Use the employee area to view or manage staff records allowed by your role.' },
                    { target: findLink((path) => path.includes('attendance-management') || path.endsWith('/dtr')), title: 'Attendance and DTR', text: 'Review attendance activity and daily time records. Available pages vary by role.' },
                    { target: findLink((path) => path === '/leave'), title: 'Leave', text: 'File or review leave requests and follow their approval status.' },
                    { target: findLink((path) => path.includes('/payroll')), title: 'Payroll', text: 'Open payroll processing and review tasks available to your account.' },
                    { target: findLink((path) => path.includes('/calendar')), title: 'Calendar', text: 'Review calendar events and scheduled activities.' },
                    { target: document.getElementById('profileMenuToggle'), title: 'Account menu', text: 'Open your profile or sign out from this menu.' }
                ].filter((step) => step.target);

                if (!stepDefinitions.length) return;

                let activeIndex = 0;
                let activeTarget = null;
                let card = null;

                const closeTour = () => {
                    activeTarget?.classList.remove('demo-tour-focus');
                    card?.remove();
                    card = null;
                    document.removeEventListener('keydown', onKeyDown);
                    trigger.focus();
                };

                const onKeyDown = (event) => {
                    if (event.key === 'Escape' && card) closeTour();
                };

                const renderStep = () => {
                    const step = stepDefinitions[activeIndex];
                    activeTarget?.classList.remove('demo-tour-focus');
                    activeTarget = step.target;
                    const submenu = activeTarget.closest('details.sidebar-submenu');
                    if (submenu) submenu.open = true;
                    activeTarget.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                    activeTarget.classList.add('demo-tour-focus');

                    card.querySelector('[data-demo-progress]').textContent = `Step ${activeIndex + 1} of ${stepDefinitions.length}`;
                    card.querySelector('h2').textContent = step.title;
                    card.querySelector('[data-demo-description]').textContent = step.text;
                    card.querySelector('[data-demo-back]').disabled = activeIndex === 0;
                    card.querySelector('[data-demo-next]').textContent = activeIndex === stepDefinitions.length - 1 ? 'Finish' : 'Next';
                };

                const startTour = () => {
                    if (card) return;
                    card = document.createElement('section');
                    card.className = 'demo-tour-card';
                    card.setAttribute('role', 'dialog');
                    card.setAttribute('aria-label', 'Guided system demo');
                    card.innerHTML = '<div data-demo-progress class="small fw-semibold text-uppercase mb-2"></div><h2></h2><p data-demo-description></p><div class="demo-tour-actions"><button type="button" class="btn btn-outline-secondary btn-sm" data-demo-back>Back</button><div class="d-flex gap-2"><button type="button" class="btn btn-link btn-sm" data-demo-exit>Exit</button><button type="button" class="btn btn-primary btn-sm" data-demo-next>Next</button></div></div>';
                    document.body.appendChild(card);
                    activeIndex = 0;
                    card.querySelector('[data-demo-back]').addEventListener('click', () => {
                        if (activeIndex > 0) { activeIndex -= 1; renderStep(); }
                    });
                    card.querySelector('[data-demo-next]').addEventListener('click', () => {
                        if (activeIndex === stepDefinitions.length - 1) closeTour();
                        else { activeIndex += 1; renderStep(); }
                    });
                    card.querySelector('[data-demo-exit]').addEventListener('click', closeTour);
                    document.addEventListener('keydown', onKeyDown);
                    renderStep();
                    card.querySelector('[data-demo-next]').focus();
                };

                trigger.addEventListener('click', startTour);
            };

            setupSystemDemo();
            document.addEventListener('turbo:load', setupSystemDemo);
        })();
    </script>
    <script>
        document.querySelectorAll('.dashboard-hero .welcome-title').forEach((heading) => {
            window.setTimeout(() => {
                heading.textContent = 'Dashboard';
            }, 5000);
        });
    </script>
    <script>
        (() => {
            const idleTimeoutMs = <?php echo json_encode(config('session.lifetime') * 60 * 1000, 15, 512) ?>;
            const lastActivityKey = 'mtcgs:last-activity';
            const loginUrl = <?php echo json_encode(route('login'), 15, 512) ?>;
            const logoutUrl = <?php echo json_encode(route('logout'), 15, 512) ?>;
            let idleTimer;
            let logoutStarted = false;
            let lastActivityWrite = Date.now();

            function redirectToLogin() {
                window.location.replace(loginUrl);
            }

            function logoutAfterInactivity() {
                if (logoutStarted) return;
                logoutStarted = true;

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                const fallbackTimer = window.setTimeout(redirectToLogin, 3000);
                fetch(logoutUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {})
                    }
                }).catch((error) => {
                    console.error('Could not complete automatic logout:', error);
                }).finally(() => {
                    window.clearTimeout(fallbackTimer);
                    redirectToLogin();
                });
            }

            function scheduleIdleLogout() {
                window.clearTimeout(idleTimer);
                const lastActivity = Number(localStorage.getItem(lastActivityKey)) || Date.now();
                const remaining = idleTimeoutMs - (Date.now() - lastActivity);
                if (remaining <= 0) {
                    logoutAfterInactivity();
                    return;
                }
                idleTimer = window.setTimeout(logoutAfterInactivity, remaining);
            }

            function recordActivity() {
                const now = Date.now();
                if (now - lastActivityWrite < 5000) return;
                lastActivityWrite = now;
                localStorage.setItem(lastActivityKey, String(now));
                scheduleIdleLogout();
            }

            lastActivityWrite = Date.now();
            localStorage.setItem(lastActivityKey, String(lastActivityWrite));
            scheduleIdleLogout();
            ['click', 'keydown', 'mousemove', 'scroll', 'touchstart'].forEach((eventName) => {
                document.addEventListener(eventName, recordActivity, { passive: true });
            });
            window.addEventListener('storage', (event) => {
                if (event.key === lastActivityKey) {
                    lastActivityWrite = Number(event.newValue) || lastActivityWrite;
                    scheduleIdleLogout();
                }
            });
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) scheduleIdleLogout();
            });
        })();
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\MTCGS-EMS-TEAM-ENEGMA-BREAKERS\resources\views\layouts\app.blade.php ENDPATH**/ ?>