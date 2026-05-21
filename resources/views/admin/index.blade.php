<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HealthMate Admin Portal</title>
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Supabase, Firebase & Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-auth-compat.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom Premium Styling -->
    <style>
        :root {
            --font-display: 'Outfit', sans-serif;
            --font-body: 'Inter', sans-serif;
            
            /* Color Palette */
            --bg-body: #f4f6fa;
            --bg-sidebar: #0f172a;
            --sidebar-hover: rgba(255, 255, 255, 0.05);
            --sidebar-active: #3b82f6;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --card-bg: rgba(255, 255, 255, 0.85);
            --border-color: rgba(226, 232, 240, 0.8);
            
            /* Status Colors */
            --primary: #3b82f6;
            --primary-rgb: 59, 130, 246;
            --primary-light: rgba(59, 130, 246, 0.1);
            --success: #10b981;
            --success-rgb: 16, 185, 129;
            --success-light: rgba(16, 185, 129, 0.1);
            --warning: #f59e0b;
            --warning-rgb: 245, 158, 11;
            --warning-light: rgba(245, 158, 11, 0.1);
            --danger: #ef4444;
            --danger-rgb: 239, 68, 68;
            --danger-light: rgba(239, 68, 68, 0.1);
            
            /* Shadows & Transitions */
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.04), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
            --shadow-hover: 0 8px 20px rgba(0, 0, 0, 0.08);
            --shadow-glow: 0 0 20px rgba(59, 130, 246, 0.15);
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Basic Resets */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: var(--font-body);
            background-color: var(--bg-body);
            color: var(--text-main);
            height: 100vh;
            overflow: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* -------------------------------------------------------------
           LOGIN SCREEN STYLE
           ------------------------------------------------------------- */
        .login-wrapper {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 10% 20%, rgb(59, 130, 246) 0%, rgb(16, 185, 129) 100.2%);
            padding: 20px;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.4);
            text-align: center;
            animation: slideUp 0.6s ease-out;
        }
        .login-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 24px;
        }
        .login-logo-icon {
            background: var(--primary);
            color: white;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-logo-text {
            font-family: var(--font-display);
            font-size: 24px;
            font-weight: 800;
            color: var(--bg-sidebar);
        }
        .login-title {
            font-family: var(--font-display);
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #0f172a;
        }
        .login-subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 32px;
        }
        .input-group {
            position: relative;
            margin-bottom: 20px;
            text-align: left;
        }
        .input-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 8px;
            display: block;
        }
        .input-control {
            width: 100%;
            padding: 14px 16px 14px 44px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            background: white;
            font-size: 14px;
            font-family: var(--font-body);
            color: var(--text-main);
            transition: var(--transition);
        }
        .input-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }
        .input-icon {
            position: absolute;
            left: 14px;
            bottom: 15px;
            color: var(--text-muted);
            width: 18px;
            height: 18px;
        }
        .login-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            font-family: var(--font-display);
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }
        .login-btn:hover {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
        }
        .login-btn:active {
            transform: translateY(0);
        }
        .login-alert {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            padding: 12px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
            display: none;
            border: 1px solid rgba(239, 68, 68, 0.2);
            text-align: left;
        }

        /* -------------------------------------------------------------
           MAIN SYSTEM CONTAINER LAYOUT
           ------------------------------------------------------------- */
        .app-container {
            display: none; /* Initially hidden */
            height: 100vh;
            grid-template-columns: 260px 1fr;
        }
        
        /* Sidebar Styles */
        .sidebar {
            background-color: var(--bg-sidebar);
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
            z-index: 10;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px;
            margin-bottom: 36px;
        }
        .sidebar-logo-icon {
            background: var(--primary);
            color: white;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sidebar-brand-text {
            font-family: var(--font-display);
            font-size: 20px;
            font-weight: 800;
            color: white;
        }
        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
            list-style: none;
            flex-grow: 1;
        }
        .menu-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 10px;
            transition: var(--transition);
            cursor: pointer;
        }
        .menu-item a:hover {
            color: white;
            background-color: var(--sidebar-hover);
        }
        .menu-item.active a {
            color: white;
            background-color: var(--sidebar-active);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.35);
        }
        .menu-item-icon {
            width: 18px;
            height: 18px;
        }
        .sidebar-user {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #10b981);
            color: white;
            font-weight: 700;
            font-family: var(--font-display);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(255,255,255,0.2);
        }
        .user-details {
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .user-name {
            color: white;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .user-role {
            color: #64748b;
            font-size: 11px;
            font-weight: 500;
        }
        .logout-btn {
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 4px;
            border-radius: 6px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            margin-left: auto;
        }
        .logout-btn:hover {
            color: var(--danger);
            background: rgba(239, 68, 68, 0.1);
        }

        /* Workspace Layout */
        .workspace {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background-color: var(--bg-body);
        }
        .header {
            height: 70px;
            background: white;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            flex-shrink: 0;
        }
        .header-title {
            font-family: var(--font-display);
            font-size: 22px;
            font-weight: 700;
            color: var(--bg-sidebar);
        }
        .header-meta {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .system-date {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            background: #f1f5f9;
            padding: 6px 12px;
            border-radius: 8px;
        }

        /* Content space */
        .content-area {
            flex-grow: 1;
            padding: 32px;
            overflow-y: auto;
            position: relative;
        }
        .panel {
            display: none; /* Switch panels dynamic */
            animation: fadeIn 0.4s ease-out;
        }
        .panel.active {
            display: block;
        }

        /* -------------------------------------------------------------
           UI ELEMENTS (Cards, Tables, Badges, Modals, Forms)
           ------------------------------------------------------------- */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }
        .stat-icon-wrapper {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .stat-info {
            display: flex;
            flex-direction: column;
        }
        .stat-val {
            font-family: var(--font-display);
            font-size: 28px;
            font-weight: 700;
            color: var(--bg-sidebar);
            line-height: 1;
            margin-bottom: 6px;
        }
        .stat-lbl {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
        }

        /* Section Layouts */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .section-title {
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 700;
            color: var(--bg-sidebar);
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 10px;
            font-family: var(--font-display);
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        .btn-primary:hover {
            background-color: #2563eb;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        }
        .btn-outline {
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-main);
        }
        .btn-outline:hover {
            background: #f1f5f9;
        }
        .btn-danger {
            background-color: var(--danger);
            color: white;
        }
        .btn-danger:hover {
            background-color: #dc2626;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }
        .btn-success {
            background-color: var(--success);
            color: white;
        }
        .btn-success:hover {
            background-color: #059669;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 8px;
        }

        /* Glass Cards & Grids */
        .glass-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 18px;
            box-shadow: var(--shadow-md);
            padding: 24px;
            margin-bottom: 24px;
            backdrop-filter: blur(10px);
        }
        .columns-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
        }

        /* Filter Row */
        .filter-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
            background: white;
            padding: 16px 20px;
            border-radius: 14px;
            border: 1px solid var(--border-color);
        }
        .search-box {
            position: relative;
            flex-grow: 1;
            max-width: 320px;
        }
        .search-input {
            width: 100%;
            padding: 8px 12px 8px 36px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            font-size: 13px;
        }
        .search-icon {
            position: absolute;
            left: 10px;
            top: 9px;
            width: 16px;
            height: 16px;
            color: var(--text-muted);
        }
        .filter-chips {
            display: flex;
            gap: 8px;
        }
        .chip {
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
            background: #f1f5f9;
            color: var(--text-muted);
            border: 1px solid transparent;
            cursor: pointer;
            transition: var(--transition);
        }
        .chip:hover {
            background: #e2e8f0;
        }
        .chip.active {
            background: var(--primary-light);
            color: var(--primary);
            border-color: rgba(59, 130, 246, 0.2);
        }

        /* Tables & Lists */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        .custom-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .custom-table th {
            padding: 14px 16px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--border-color);
        }
        .custom-table td {
            padding: 16px;
            font-size: 13.5px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
            color: var(--text-main);
        }
        .custom-table tr:last-child td {
            border-bottom: none;
        }
        .custom-table tr:hover td {
            background-color: rgba(248, 250, 252, 0.6);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 700;
        }
        .badge-primary {
            background: var(--primary-light);
            color: var(--primary);
        }
        .badge-success {
            background: var(--success-light);
            color: var(--success);
        }
        .badge-warning {
            background: var(--warning-light);
            color: var(--warning);
        }
        .badge-danger {
            background: var(--danger-light);
            color: var(--danger);
        }

        /* Action Menu & Buttons */
        .actions-cell {
            display: flex;
            gap: 6px;
            align-items: center;
        }
        .icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            color: var(--text-muted);
        }
        .icon-btn:hover {
            color: var(--primary);
            border-color: var(--primary);
            background: var(--primary-light);
        }
        .icon-btn-danger:hover {
            color: var(--danger);
            border-color: var(--danger);
            background: var(--danger-light);
        }

        /* Modal Dialogues */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(4px);
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: var(--transition);
        }
        .modal-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }
        .modal {
            background: white;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 520px;
            border: 1px solid var(--border-color);
            transform: scale(0.95);
            transition: var(--transition);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            max-height: 90vh;
        }
        .modal-overlay.active .modal {
            transform: scale(1);
        }
        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .modal-title {
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 700;
            color: var(--bg-sidebar);
        }
        .modal-close {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-muted);
            transition: var(--transition);
        }
        .modal-close:hover {
            color: var(--danger);
        }
        .modal-body {
            padding: 24px;
            overflow-y: auto;
        }
        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--border-color);
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        /* Forms in Modal */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }
        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            font-family: var(--font-body);
            font-size: 13.5px;
            transition: var(--transition);
        }
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }
        textarea.form-control {
            resize: vertical;
            min-height: 80px;
        }

        /* -------------------------------------------------------------
           CALENDAR LAYOUT
           ------------------------------------------------------------- */
        .calendar-card {
            background: white;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            padding: 20px;
            box-shadow: var(--shadow-sm);
        }
        .calendar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .calendar-nav-btn {
            background: none;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--text-muted);
            transition: var(--transition);
        }
        .calendar-nav-btn:hover {
            background: #f1f5f9;
            color: var(--text-main);
        }
        .calendar-month-title {
            font-family: var(--font-display);
            font-size: 15px;
            font-weight: 700;
            color: var(--bg-sidebar);
        }
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
            text-align: center;
        }
        .calendar-weekday {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            padding: 8px 0;
            text-transform: uppercase;
        }
        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            position: relative;
            transition: var(--transition);
            border: 1px solid transparent;
        }
        .calendar-day:hover:not(.empty) {
            background: #f1f5f9;
        }
        .calendar-day.empty {
            cursor: default;
        }
        .calendar-day.selected {
            background: var(--primary) !important;
            color: white !important;
        }
        .calendar-day.has-shifts::after {
            content: '';
            position: absolute;
            bottom: 4px;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: var(--success);
        }
        .calendar-day.selected.has-shifts::after {
            background: white;
        }
        .calendar-legend {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 16px;
            justify-content: center;
        }
        .legend-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--success);
        }

        /* -------------------------------------------------------------
           NOTIFICATION TOAST
           ------------------------------------------------------------- */
        .toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #0f172a;
            color: white;
            padding: 16px 20px;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 1000;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 13.5px;
            font-weight: 500;
            max-width: 380px;
        }
        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }
        .toast-icon-success {
            color: var(--success);
        }
        .toast-icon-error {
            color: var(--danger);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media(max-width: 900px) {
            .app-container {
                grid-template-columns: 1fr;
            }
            .sidebar {
                display: none; /* Mobile navigation would require toggle, keeping dashboard clean for desktop */
            }
            .columns-layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- -------------------------------------------------------------
       1. LOGIN WRAPPER
       ------------------------------------------------------------- -->
    <div id="login-section" class="login-wrapper">
        <div class="login-card">
            <div class="login-logo">
                <div class="login-logo-icon">
                    <i data-lucide="activity"></i>
                </div>
                <div class="login-logo-text">HealthMate Admin</div>
            </div>
            <h2 class="login-title">Đăng nhập Admin</h2>
            <p class="login-subtitle">Vui lòng sử dụng tài khoản Admin hệ thống</p>
            
            <div id="login-alert" class="login-alert">Sai thông tin đăng nhập hoặc bạn không có quyền Admin.</div>
            
            <div class="input-group">
                <label class="input-label">Email hoặc Số điện thoại</label>
                <input type="text" id="login-identity" class="input-control" placeholder="admin@gmail.com" value="admin@gmail.com">
                <i data-lucide="mail" class="input-icon"></i>
            </div>
            
            <div class="input-group">
                <label class="input-label">Mật khẩu</label>
                <input type="password" id="login-password" class="input-control" placeholder="••••••••" value="123456">
                <i data-lucide="lock" class="input-icon"></i>
            </div>
            
            <button id="login-submit-btn" class="login-btn" onclick="handleLogin()">
                Xác thực & Kết nối
            </button>
        </div>
    </div>

    <!-- -------------------------------------------------------------
       2. SYSTEM VIEW CONTAINER
       ------------------------------------------------------------- -->
    <div id="app-section" class="app-container">
        
        <!-- Sidebar Menu -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="sidebar-logo-icon">
                    <i data-lucide="activity"></i>
                </div>
                <div class="sidebar-brand-text">HealthMate</div>
            </div>
            
            <ul class="sidebar-menu">
                <li class="menu-item active" data-target="dashboard">
                    <a>
                        <i data-lucide="layout-dashboard" class="menu-item-icon"></i>
                        <span>Tổng quan</span>
                    </a>
                </li>
                <li class="menu-item" data-target="doctors">
                    <a>
                        <i data-lucide="stethoscope" class="menu-item-icon"></i>
                        <span>Bác sĩ</span>
                    </a>
                </li>
                <li class="menu-item" data-target="departments">
                    <a>
                        <i data-lucide="building" class="menu-item-icon"></i>
                        <span>Chuyên khoa</span>
                    </a>
                </li>
                <li class="menu-item" data-target="rooms">
                    <a>
                        <i data-lucide="door-open" class="menu-item-icon"></i>
                        <span>Phòng khám</span>
                    </a>
                </li>
                <li class="menu-item" data-target="patients">
                    <a>
                        <i data-lucide="users" class="menu-item-icon"></i>
                        <span>Bệnh nhân</span>
                    </a>
                </li>
                <li class="menu-item" data-target="schedules">
                    <a>
                        <i data-lucide="calendar" class="menu-item-icon"></i>
                        <span>Lịch trực</span>
                    </a>
                </li>
                <li class="menu-item" data-target="appointments">
                    <a>
                        <i data-lucide="clock" class="menu-item-icon"></i>
                        <span>Lịch khám</span>
                    </a>
                </li>
            </ul>
            
            <div class="sidebar-user">
                <div class="user-avatar" id="avatar-initials">AD</div>
                <div class="user-details">
                    <span class="user-name" id="admin-name">Admin</span>
                    <span class="user-role">Quản trị viên</span>
                </div>
                <button class="logout-btn" onclick="handleLogout()" title="Đăng xuất">
                    <i data-lucide="log-out" style="width: 18px; height: 18px;"></i>
                </button>
            </div>
        </aside>
        
        <!-- Workspace -->
        <main class="workspace">
            <header class="header">
                <div class="header-title" id="page-title">Tổng quan hệ thống</div>
                <div class="header-meta">
                    <div class="system-date" id="live-date">Thứ Năm, 21/05/2026</div>
                </div>
            </header>
            
            <div class="content-area">
                
                <!-- -------------------------------------------------------------
                   PANEL: DASHBOARD
                   ------------------------------------------------------------- -->
                <div id="panel-dashboard" class="panel active">
                    <!-- Quick Stats Cards -->
                    <div class="dashboard-grid">
                        <div class="stat-card">
                            <div class="stat-icon-wrapper" style="background: rgba(59, 130, 246, 0.1); color: var(--primary);">
                                <i data-lucide="stethoscope"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-val" id="stat-doctors">0</span>
                                <span class="stat-lbl">Bác sĩ</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon-wrapper" style="background: rgba(16, 185, 129, 0.1); color: var(--success);">
                                <i data-lucide="users"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-val" id="stat-patients">0</span>
                                <span class="stat-lbl">Bệnh nhân</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon-wrapper" style="background: rgba(245, 158, 11, 0.1); color: var(--warning);">
                                <i data-lucide="door-open"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-val" id="stat-rooms">0</span>
                                <span class="stat-lbl">Phòng</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon-wrapper" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
                                <i data-lucide="calendar"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-val" id="stat-appointments">0</span>
                                <span class="stat-lbl">Lịch hẹn</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="columns-layout">
                        <!-- Left: Chart & Recent appointments -->
                        <div>
                            <div class="glass-card">
                                <div class="section-header">
                                    <h3 class="section-title">Thống kê dịch vụ khám</h3>
                                </div>
                                <div style="height: 280px; position: relative;">
                                    <canvas id="appointments-chart"></canvas>
                                </div>
                            </div>
                            
                            <div class="glass-card">
                                <div class="section-header">
                                    <h3 class="section-title">Lịch khám mới đặt</h3>
                                    <button class="btn btn-outline btn-sm" onclick="switchTab('appointments')">Xem tất cả</button>
                                </div>
                                <div class="table-responsive">
                                    <table class="custom-table">
                                        <thead>
                                            <tr>
                                                <th>Bệnh nhân</th>
                                                <th>Bác sĩ</th>
                                                <th>Ngày & Khung giờ</th>
                                                <th>Trạng thái</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dashboard-appointments-list">
                                            <tr><td colspan="4" style="text-align: center; color: var(--text-muted);">Đang tải...</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right: Action checklist & pending approvals -->
                        <div>
                            <div class="glass-card" style="border: 1px solid rgba(239, 68, 68, 0.15);">
                                <div class="section-header">
                                    <h3 class="section-title" style="color: var(--danger); display: flex; align-items: center; gap: 8px;">
                                        <i data-lucide="alert-circle" style="width: 18px; height: 18px;"></i>
                                        Yêu cầu duyệt trực
                                    </h3>
                                    <span class="badge badge-danger" id="badge-pending-shifts">0</span>
                                </div>
                                <div id="dashboard-pending-shifts" style="display: flex; flex-direction: column; gap: 12px; max-height: 480px; overflow-y: auto;">
                                    <div style="text-align: center; padding: 20px; color: var(--text-muted);">Không có yêu cầu chờ duyệt.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- -------------------------------------------------------------
                   PANEL: DOCTORS
                   ------------------------------------------------------------- -->
                <div id="panel-doctors" class="panel">
                    <div class="filter-row">
                        <div class="search-box">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" id="doctor-search" class="search-input" placeholder="Tìm tên bác sĩ..." oninput="filterDoctors()">
                        </div>
                        <button class="btn btn-primary" onclick="openAddDoctorModal()">
                            <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Thêm Bác sĩ
                        </button>
                    </div>
                    
                    <div class="glass-card">
                        <div class="table-responsive">
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th>Bác sĩ</th>
                                        <th>Khoa</th>
                                        <th>Học vị</th>
                                        <th>Kinh nghiệm</th>
                                        <th>Tài khoản</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="doctors-list-body">
                                    <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Đang tải...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- -------------------------------------------------------------
                   PANEL: DEPARTMENTS
                   ------------------------------------------------------------- -->
                <div id="panel-departments" class="panel">
                    <div class="filter-row">
                        <div class="search-box">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" id="dept-search" class="search-input" placeholder="Tìm tên chuyên khoa..." oninput="filterDepartments()">
                        </div>
                        <button class="btn btn-primary" style="background-color: var(--warning);" onclick="openAddDeptModal()">
                            <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Thêm Khoa
                        </button>
                    </div>
                    
                    <div class="glass-card">
                        <div class="table-responsive">
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th>Mã khoa</th>
                                        <th>Tên chuyên khoa</th>
                                        <th>Mô tả</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="dept-list-body">
                                    <tr><td colspan="4" style="text-align: center; color: var(--text-muted);">Đang tải...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- -------------------------------------------------------------
                   PANEL: CLINIC ROOMS
                   ------------------------------------------------------------- -->
                <div id="panel-rooms" class="panel">
                    <div class="filter-row">
                        <div class="search-box">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" id="room-search" class="search-input" placeholder="Tìm tên phòng..." oninput="filterRooms()">
                        </div>
                        <button class="btn btn-primary" onclick="openAddRoomModal()">
                            <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Thêm Phòng
                        </button>
                    </div>
                    
                    <div class="glass-card">
                        <div class="table-responsive">
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th>Mã phòng</th>
                                        <th>Tên phòng</th>
                                        <th>Vị trí</th>
                                        <th>Khoa trực thuộc</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="rooms-list-body">
                                    <tr><td colspan="5" style="text-align: center; color: var(--text-muted);">Đang tải...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- -------------------------------------------------------------
                   PANEL: PATIENTS
                   ------------------------------------------------------------- -->
                <div id="panel-patients" class="panel">
                    <div class="filter-row">
                        <div class="search-box">
                            <i data-lucide="search" class="search-icon"></i>
                            <input type="text" id="patient-search" class="search-input" placeholder="Tìm tên hoặc SĐT..." oninput="filterPatients()">
                        </div>
                        <button class="btn btn-primary" style="background-color: var(--success);" onclick="openAddPatientModal()">
                            <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Thêm Bệnh nhân
                        </button>
                    </div>
                    
                    <div class="glass-card">
                        <div class="table-responsive">
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th>Họ & tên</th>
                                        <th>Số điện thoại</th>
                                        <th>Email</th>
                                        <th>Địa chỉ</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="patients-list-body">
                                    <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Đang tải...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- -------------------------------------------------------------
                   PANEL: SCHEDULES
                   ------------------------------------------------------------- -->
                <div id="panel-schedules" class="panel">
                    <div class="columns-layout">
                        <!-- Left: Calendar select -->
                        <div>
                            <div class="calendar-card">
                                <div class="calendar-header">
                                    <button class="calendar-nav-btn" onclick="navigateMonth(-1)"><i data-lucide="chevron-left"></i></button>
                                    <span class="calendar-month-title" id="calendar-month-year">Tháng 05, 2026</span>
                                    <button class="calendar-nav-btn" onclick="navigateMonth(1)"><i data-lucide="chevron-right"></i></button>
                                </div>
                                <div class="calendar-grid" id="calendar-grid">
                                    <!-- Dynamic content -->
                                </div>
                                <div class="calendar-legend">
                                    <span class="legend-dot"></span> Có bác sĩ trực
                                </div>
                            </div>
                            
                            <div class="glass-card" style="margin-top: 24px;">
                                <div class="section-header">
                                    <h3 class="section-title" id="selected-date-title">Lịch trực ngày 21/05/2026</h3>
                                    <span class="badge badge-success" id="selected-date-shifts-count">0 ca</span>
                                </div>
                                <div id="selected-date-shifts-list" style="display: flex; flex-direction: column; gap: 12px;">
                                    <div style="text-align: center; padding: 20px; color: var(--text-muted);">Không có ca trực nào trong ngày này.</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right: Shift approval requests list -->
                        <div>
                            <div class="glass-card">
                                <div class="section-header">
                                    <h3 class="section-title" style="color: var(--warning); display: flex; align-items: center; gap: 8px;">
                                        <i data-lucide="pending-actions" style="width: 20px; height: 20px;"></i>
                                        Yêu cầu chờ duyệt
                                    </h3>
                                </div>
                                <div id="schedules-pending-shifts" style="display: flex; flex-direction: column; gap: 16px;">
                                    <div style="text-align: center; padding: 20px; color: var(--text-muted);">Không có yêu cầu chờ duyệt.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- -------------------------------------------------------------
                   PANEL: APPOINTMENTS
                   ------------------------------------------------------------- -->
                <div id="panel-appointments" class="panel">
                    <div class="filter-row">
                        <div class="filter-chips" id="appointment-status-chips">
                            <span class="chip active" onclick="filterAppointmentsStatus('Tất cả')">Tất cả</span>
                            <span class="chip" onclick="filterAppointmentsStatus('Đang chờ')">Đang chờ</span>
                            <span class="chip" onclick="filterAppointmentsStatus('Đã duyệt')">Đã duyệt</span>
                            <span class="chip" onclick="filterAppointmentsStatus('Đã khám')">Đã khám</span>
                            <span class="chip" onclick="filterAppointmentsStatus('Từ chối')">Từ chối</span>
                            <span class="chip" onclick="filterAppointmentsStatus('Vắng mặt')">Vắng mặt</span>
                        </div>
                    </div>
                    
                    <div class="glass-card">
                        <div class="table-responsive">
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th>Ngày khám</th>
                                        <th>Khung giờ</th>
                                        <th>Bệnh nhân</th>
                                        <th>Bác sĩ</th>
                                        <th>Triệu chứng</th>
                                        <th>Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody id="appointments-list-body">
                                    <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Đang tải...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- -------------------------------------------------------------
       MODAL: DOCTOR ADD & EDIT
       ------------------------------------------------------------- -->
    <div id="doctor-modal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title" id="doctor-modal-title">Thêm Bác sĩ mới</h3>
                <button class="modal-close" onclick="closeModal('doctor-modal')"><i data-lucide="x"></i></button>
            </div>
            <div class="modal-body">
                <form id="doctor-form" onsubmit="saveDoctor(event)">
                    <input type="hidden" id="doctor-form-id">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="input-label">Họ và Tên bác sĩ <span style="color:var(--danger)">*</span></label>
                            <input type="text" id="doctor-form-name" class="form-control" placeholder="Ví dụ: Nguyễn Văn A" required>
                        </div>
                        <div class="form-row-2">
                            <div class="form-group">
                                <label class="input-label">Chuyên khoa trực thuộc <span style="color:var(--danger)">*</span></label>
                                <select id="doctor-form-dept" class="form-control" required>
                                    <option value="">-- Chọn khoa --</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="input-label">Học vị / Học hàm <span style="color:var(--danger)">*</span></label>
                                <input type="text" id="doctor-form-degree" class="form-control" placeholder="ThS.BS, TS.BS..." required>
                            </div>
                        </div>
                        <div class="form-row-2">
                            <div class="form-group">
                                <label class="input-label">Kinh nghiệm làm việc</label>
                                <input type="text" id="doctor-form-experience" class="form-control" placeholder="Ví dụ: 10 năm kinh nghiệm">
                            </div>
                            <div class="form-group">
                                <label class="input-label">Phòng khám chính</label>
                                <select id="doctor-form-room" class="form-control">
                                    <option value="">-- Chọn phòng --</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="input-label">Chi tiết chuyên môn</label>
                            <textarea id="doctor-form-details" class="form-control" placeholder="Chẩn đoán, điều trị bệnh lý..."></textarea>
                        </div>
                    </div>
                    <!-- Submit button handled in footer via triggers -->
                    <button type="submit" id="doctor-form-hidden-submit" style="display: none;"></button>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal('doctor-modal')">Hủy</button>
                <button class="btn btn-primary" onclick="document.getElementById('doctor-form-hidden-submit').click()">Lưu thông tin</button>
            </div>
        </div>
    </div>

    <!-- -------------------------------------------------------------
       MODAL: DOCTOR ACCOUNT GRANT
       ------------------------------------------------------------- -->
    <div id="doctor-account-modal" class="modal-overlay">
        <div class="modal" style="max-width: 460px;">
            <div class="modal-header">
                <h3 class="modal-title">Cấp tài khoản Bác sĩ</h3>
                <button class="modal-close" onclick="closeModal('doctor-account-modal')"><i data-lucide="x"></i></button>
            </div>
            <div class="modal-body">
                <div style="background: var(--warning-light); color: var(--warning); padding: 12px 16px; border-radius: 10px; font-size: 12.5px; font-weight: 500; margin-bottom: 20px; border: 1px solid rgba(245,158,11,0.2);">
                    Tài khoản được đăng ký trên Firebase Auth và liên kết với hồ sơ bác sĩ bằng số điện thoại và UID.
                </div>
                <form id="doctor-account-form" onsubmit="grantDoctorAccount(event)">
                    <input type="hidden" id="grant-doc-id">
                    <input type="hidden" id="grant-doc-name">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="input-label">Số điện thoại đăng nhập <span style="color:var(--danger)">*</span></label>
                            <input type="tel" id="grant-doc-phone" class="form-control" placeholder="Ví dụ: 0987654321" required>
                        </div>
                        <div class="form-group">
                            <label class="input-label">Email đăng nhập <span style="color:var(--danger)">*</span></label>
                            <input type="email" id="grant-doc-email" class="form-control" placeholder="bacsi@gmail.com" required>
                        </div>
                        <div class="form-group">
                            <label class="input-label">Mật khẩu khởi tạo <span style="color:var(--danger)">*</span></label>
                            <input type="password" id="grant-doc-password" class="form-control" placeholder="Tối thiểu 6 ký tự" minlength="6" required>
                        </div>
                    </div>
                    <button type="submit" id="grant-form-hidden-submit" style="display: none;"></button>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal('doctor-account-modal')">Hủy</button>
                <button class="btn btn-primary" onclick="document.getElementById('grant-form-hidden-submit').click()">Đăng ký tài khoản</button>
            </div>
        </div>
    </div>

    <!-- -------------------------------------------------------------
       MODAL: DEPARTMENT ADD & EDIT
       ------------------------------------------------------------- -->
    <div id="dept-modal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title" id="dept-modal-title">Thêm Chuyên khoa</h3>
                <button class="modal-close" onclick="closeModal('dept-modal')"><i data-lucide="x"></i></button>
            </div>
            <div class="modal-body">
                <form id="dept-form" onsubmit="saveDepartment(event)">
                    <input type="hidden" id="dept-form-id">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="input-label">Tên chuyên khoa <span style="color:var(--danger)">*</span></label>
                            <input type="text" id="dept-form-name" class="form-control" placeholder="Ví dụ: Khoa Tai Mũi Họng" required>
                        </div>
                        <div class="form-group">
                            <label class="input-label">Icon URL (tùy chọn)</label>
                            <input type="text" id="dept-form-icon" class="form-control" placeholder="https://cdn-icons-png.flaticon.com/...">
                        </div>
                        <div class="form-group">
                            <label class="input-label">Mô tả chuyên khoa</label>
                            <textarea id="dept-form-desc" class="form-control" placeholder="Chi tiết mô tả về các bệnh lý chẩn đoán..."></textarea>
                        </div>
                    </div>
                    <button type="submit" id="dept-form-hidden-submit" style="display: none;"></button>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal('dept-modal')">Hủy</button>
                <button class="btn btn-primary" style="background-color: var(--warning);" onclick="document.getElementById('dept-form-hidden-submit').click()">Lưu khoa</button>
            </div>
        </div>
    </div>

    <!-- -------------------------------------------------------------
       MODAL: CLINIC ROOM ADD & EDIT
       ------------------------------------------------------------- -->
    <div id="room-modal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title" id="room-modal-title">Thêm Phòng khám</h3>
                <button class="modal-close" onclick="closeModal('room-modal')"><i data-lucide="x"></i></button>
            </div>
            <div class="modal-body">
                <form id="room-form" onsubmit="saveRoom(event)">
                    <input type="hidden" id="room-form-id">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="input-label">Tên phòng khám <span style="color:var(--danger)">*</span></label>
                            <input type="text" id="room-form-name" class="form-control" placeholder="Ví dụ: Phòng khám Nội 1" required>
                        </div>
                        <div class="form-group">
                            <label class="input-label">Vị trí phòng <span style="color:var(--danger)">*</span></label>
                            <input type="text" id="room-form-location" class="form-control" placeholder="Ví dụ: Tầng 2 - Khu B" required>
                        </div>
                        <div class="form-group">
                            <label class="input-label">Khoa trực thuộc <span style="color:var(--danger)">*</span></label>
                            <select id="room-form-dept" class="form-control" required>
                                <option value="">-- Chọn khoa --</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" id="room-form-hidden-submit" style="display: none;"></button>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal('room-modal')">Hủy</button>
                <button class="btn btn-primary" onclick="document.getElementById('room-form-hidden-submit').click()">Lưu phòng</button>
            </div>
        </div>
    </div>

    <!-- -------------------------------------------------------------
       MODAL: PATIENT ADD & EDIT
       ------------------------------------------------------------- -->
    <div id="patient-modal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title" id="patient-modal-title">Thêm Bệnh nhân mới</h3>
                <button class="modal-close" onclick="closeModal('patient-modal')"><i data-lucide="x"></i></button>
            </div>
            <div class="modal-body">
                <form id="patient-form" onsubmit="savePatient(event)">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="input-label">Họ và Tên bệnh nhân <span style="color:var(--danger)">*</span></label>
                            <input type="text" id="patient-form-name" class="form-control" placeholder="Ví dụ: Trần Văn B" required>
                        </div>
                        <div class="form-group">
                            <label class="input-label">Số điện thoại (Không thể sửa sau khi thêm) <span style="color:var(--danger)">*</span></label>
                            <input type="tel" id="patient-form-phone" class="form-control" placeholder="Ví dụ: 0912345678" required>
                        </div>
                        <div class="form-group">
                            <label class="input-label">Email</label>
                            <input type="email" id="patient-form-email" class="form-control" placeholder="patient@gmail.com">
                        </div>
                    </div>
                    <button type="submit" id="patient-form-hidden-submit" style="display: none;"></button>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal('patient-modal')">Hủy</button>
                <button class="btn btn-primary" style="background-color: var(--success);" onclick="document.getElementById('patient-form-hidden-submit').click()">Lưu thông tin</button>
            </div>
        </div>
    </div>

    <!-- -------------------------------------------------------------
       MODAL: SHIFT APPROVAL (CHỌN PHÒNG KHÁM)
       ------------------------------------------------------------- -->
    <div id="approve-shift-modal" class="modal-overlay">
        <div class="modal" style="max-width: 440px;">
            <div class="modal-header">
                <h3 class="modal-title">Duyệt đăng ký trực bác sĩ</h3>
                <button class="modal-close" onclick="closeModal('approve-shift-modal')"><i data-lucide="x"></i></button>
            </div>
            <div class="modal-body">
                <form id="approve-shift-form" onsubmit="submitApproveShift(event)">
                    <input type="hidden" id="approve-shift-id">
                    <input type="hidden" id="approve-shift-date">
                    <input type="hidden" id="approve-shift-ca">
                    <input type="hidden" id="approve-shift-start">
                    <div class="form-grid">
                        <div style="font-size: 13.5px; color: var(--text-main); margin-bottom: 10px;">
                            <p style="margin-bottom: 6px;"><strong>Bác sĩ:</strong> <span id="approve-shift-doc-name">N/A</span></p>
                            <p style="margin-bottom: 6px;"><strong>Ngày đăng ký:</strong> <span id="approve-shift-date-lbl">N/A</span></p>
                            <p><strong>Ca trực:</strong> <span id="approve-shift-ca-lbl">N/A</span></p>
                        </div>
                        <div class="form-group">
                            <label class="input-label">Chọn phòng làm việc <span style="color:var(--danger)">*</span></label>
                            <select id="approve-shift-room-select" class="form-control" required>
                                <option value="">-- Chọn phòng trống trong khoa --</option>
                            </select>
                            <span style="font-size: 11.5px; color: var(--text-muted); display: block; margin-top: 6px;">
                                LƯU Ý: Tối đa 2 bác sĩ được phép trực chung một phòng trong cùng một ca.
                            </span>
                        </div>
                    </div>
                    <button type="submit" id="approve-shift-hidden-submit" style="display: none;"></button>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal('approve-shift-modal')">Hủy</button>
                <button class="btn btn-success" onclick="document.getElementById('approve-shift-hidden-submit').click()">Phê duyệt trực</button>
            </div>
        </div>
    </div>

    <!-- Notification Toast -->
    <div id="toast-notify" class="toast">
        <i data-lucide="check-circle" class="toast-icon-success" id="toast-success-icon" style="width: 20px; height: 20px;"></i>
        <i data-lucide="alert-triangle" class="toast-icon-error" id="toast-error-icon" style="width: 20px; height: 20px; display: none;"></i>
        <span id="toast-message">Hành động thành công!</span>
    </div>

    <!-- -------------------------------------------------------------
       3. SYSTEM CORE JAVASCRIPT
       ------------------------------------------------------------- -->
    <script>
        // Supabase Configuration
        const supabaseUrl = 'https://gqgrfvgzfnafnzsbiiid.supabase.co';
        const supabaseKey = 'sb_publishable_6OlExV_Ud7ovoRKADXFY1Q_VqUFOQjv';
        const _supabase = supabase.createClient(supabaseUrl, supabaseKey);
        
        // Firebase Client Configuration
        const firebaseConfig = {
            apiKey: "AIzaSyDqjF4hb0CiRzsXcg6-yLox3HLyU0TiTO4",
            authDomain: "dacs3healthmate.firebaseapp.com",
            projectId: "dacs3healthmate",
            storageBucket: "dacs3healthmate.firebasestorage.app",
        };
        firebase.initializeApp(firebaseConfig);
        const _auth = firebase.auth();

        // System Data State
        const state = {
            doctors: [],
            patients: [],
            departments: [],
            rooms: [],
            shifts: [],
            appointments: [],
            pendingShifts: [],
            selectedDate: new Date("2026-05-21"), // Match current metadata local time
            calendarYear: 2026,
            calendarMonth: 4, // 0-indexed: May is 4
            selectedApptStatus: 'Tất cả',
            chartInstance: null
        };

        // Initialize Lucide Icons on load
        window.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
            
            // Set live clock
            const dtOptions = { weekday: 'long', year: 'numeric', month: 'numeric', day: 'numeric' };
            document.getElementById('live-date').innerText = state.selectedDate.toLocaleDateString('vi-VN', dtOptions);

            // Bind change listener for dynamic doctor room filtering
            document.getElementById('doctor-form-dept').addEventListener('change', (e) => {
                updateDoctorRoomsDropdown(e.target.value);
            });
            
            // Check session
            _auth.onAuthStateChanged(async (user) => {
                if (user) {
                    // Check if role is admin in database
                    try {
                        const { data, error } = await _supabase
                            .from('nguoi_dung')
                            .select('*')
                            .eq('ma_dinh_danh', user.uid)
                            .single();
                        
                        if (error || !data || data.vai_tro !== 'admin') {
                            showLoginAlert();
                            _auth.signOut();
                        } else {
                            // User is valid admin
                            document.getElementById('admin-name').innerText = data.ho_ten;
                            document.getElementById('avatar-initials').innerText = getInitials(data.ho_ten);
                            hideLoginWrapper();
                            await bootstrapSystem();
                        }
                    } catch (e) {
                        showLoginAlert();
                        _auth.signOut();
                    }
                } else {
                    showLoginWrapper();
                }
            });
        });

        function getInitials(name) {
            if(!name) return "AD";
            const parts = name.split(" ");
            if (parts.length >= 2) {
                return (parts[parts.length - 2][0] + parts[parts.length - 1][0]).toUpperCase();
            }
            return name.substring(0, 2).toUpperCase();
        }

        function showLoginWrapper() {
            document.getElementById('login-section').style.display = 'flex';
            document.getElementById('app-section').style.display = 'none';
        }

        function hideLoginWrapper() {
            document.getElementById('login-section').style.display = 'none';
            document.getElementById('app-section').style.display = 'grid';
        }

        function showLoginAlert() {
            const alert = document.getElementById('login-alert');
            alert.style.display = 'block';
            setTimeout(() => { alert.style.display = 'none'; }, 6000);
        }

        // Login Handler
        async function handleLogin() {
            const btn = document.getElementById('login-submit-btn');
            const identity = document.getElementById('login-identity').value.trim();
            const pass = document.getElementById('login-password').value;
            
            btn.innerText = "Đang xác thực...";
            btn.disabled = true;
            
            try {
                let email = identity;
                // If it is a phone number, get email from Supabase nguoi_dung table first
                if (!identity.includes('@')) {
                    const { data, error } = await _supabase
                        .from('nguoi_dung')
                        .select('email')
                        .eq('so_dien_thoai', identity)
                        .single();
                    if (!error && data && data.email) {
                        email = data.email;
                    } else {
                        throw new Error("Không tìm thấy số điện thoại");
                    }
                }
                
                await _auth.signInWithEmailAndPassword(email, pass);
            } catch (err) {
                showLoginAlert();
                btn.innerText = "Xác thực & Kết nối";
                btn.disabled = false;
            }
        }

        // Logout Handler
        async function handleLogout() {
            await _auth.signOut();
            showLoginWrapper();
        }

        // -------------------------------------------------------------
        // DATABASE BOOTSTRAPPER (Fetch all data)
        // -------------------------------------------------------------
        async function bootstrapSystem() {
            try {
                // Fetch basic tables parallel
                const [docsRes, patientsRes, deptsRes, roomsRes, apptsRes, shiftsRes] = await Promise.all([
                    _supabase.from('bac_si').select('*'),
                    _supabase.from('nguoi_dung').select('*'),
                    _supabase.from('chuyen_khoa').select('*'),
                    _supabase.from('phong').select('*'),
                    _supabase.from('lich_hen').select('*'),
                    _supabase.from('lich_truc').select('*')
                ]);

                if(deptsRes.error) throw deptsRes.error;
                
                state.departments = deptsRes.data || [];
                state.rooms = roomsRes.data || [];
                state.doctors = docsRes.data || [];
                state.patients = (patientsRes.data || []).filter(u => u.vai_tro === 'patient' || u.vai_tro === 'suspended');
                state.appointments = apptsRes.data || [];
                state.shifts = shiftsRes.data || [];
                
                // Keep tracks of doctor user accounts
                state.doctorAccounts = (patientsRes.data || []).filter(u => u.vai_tro === 'doctor' || u.vai_tro === 'suspended_doctor');
                
                // Parse pending shifts
                state.pendingShifts = state.shifts.filter(s => s.trang_thai_duyet === 'Chờ duyệt');

                // Populating Select Dropdowns in Modals
                populateSelects();

                // Render Views
                renderDashboard();
                renderDoctors();
                renderDepartments();
                renderRooms();
                renderPatients();
                renderSchedulesTab();
                renderAppointments();
                
                // Setup Menu Switching
                setupMenuListeners();
                
            } catch (e) {
                console.error(e);
                showToast("Lỗi đồng bộ dữ liệu: " + e.message, true);
            }
        }

        function updateDoctorRoomsDropdown(selectedDeptId, selectedRoomId = null) {
            const docRoom = document.getElementById('doctor-form-room');
            if (!selectedDeptId) {
                docRoom.innerHTML = '<option value="">-- Vui lòng chọn chuyên khoa trước --</option>';
                return;
            }
            
            const filteredRooms = state.rooms.filter(r => r.ma_khoa === parseInt(selectedDeptId));
            let roomHtml = '<option value="">-- Chọn phòng chính --</option>';
            filteredRooms.forEach(r => {
                roomHtml += `<option value="${r.ma_phong}" ${selectedRoomId && parseInt(selectedRoomId) === r.ma_phong ? 'selected' : ''}>${r.ten_phong}</option>`;
            });
            docRoom.innerHTML = roomHtml;
        }

        function populateSelects() {
            // Doctors Form Department
            const docDept = document.getElementById('doctor-form-dept');
            const roomDept = document.getElementById('room-form-dept');
            
            let deptHtml = '<option value="">-- Chọn khoa --</option>';
            state.departments.forEach(d => {
                deptHtml += `<option value="${d.ma_khoa}">${d.ten_khoa}</option>`;
            });
            docDept.innerHTML = deptHtml;
            roomDept.innerHTML = deptHtml;

            // Clear doctor room select initially
            updateDoctorRoomsDropdown("");
        }

        // Toast Messages
        function showToast(msg, isError = false) {
            const toast = document.getElementById('toast-notify');
            const succIcon = document.getElementById('toast-success-icon');
            const errIcon = document.getElementById('toast-error-icon');
            const msgSpan = document.getElementById('toast-message');

            msgSpan.innerText = msg;
            if(isError) {
                succIcon.style.display = 'none';
                errIcon.style.display = 'block';
            } else {
                succIcon.style.display = 'block';
                errIcon.style.display = 'none';
            }

            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Modal triggers
        function openModal(id) {
            document.getElementById(id).classList.add('active');
        }
        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        // -------------------------------------------------------------
        // TABS SWITCHING
        // -------------------------------------------------------------
        function setupMenuListeners() {
            document.querySelectorAll('.sidebar-menu .menu-item').forEach(item => {
                item.addEventListener('click', (e) => {
                    const target = item.getAttribute('data-target');
                    switchTab(target);
                });
            });
        }

        function switchTab(target) {
            // Update Menu Active
            document.querySelectorAll('.sidebar-menu .menu-item').forEach(mi => {
                if(mi.getAttribute('data-target') === target) mi.classList.add('active');
                else mi.classList.remove('active');
            });

            // Update Header Page Title
            const titles = {
                dashboard: "Tổng quan hệ thống",
                doctors: "Quản lý Bác sĩ",
                departments: "Quản lý Chuyên khoa",
                rooms: "Quản lý Phòng khám",
                patients: "Quản lý Bệnh nhân",
                schedules: "Lịch trực Bác sĩ",
                appointments: "Danh sách Lịch khám"
            };
            document.getElementById('page-title').innerText = titles[target] || "HealthMate";

            // Update Panel Visibility
            document.querySelectorAll('.panel').forEach(p => {
                p.classList.remove('active');
            });
            const activePanel = document.getElementById(`panel-${target}`);
            if(activePanel) activePanel.classList.add('active');

            // Tab-specific re-renders
            if(target === 'dashboard') {
                renderDashboard();
            }
        }

        // -------------------------------------------------------------
        // 1. DASHBOARD COMPONENT RENDER
        // -------------------------------------------------------------
        function renderDashboard() {
            // Set stats values
            document.getElementById('stat-doctors').innerText = state.doctors.length;
            document.getElementById('stat-patients').innerText = state.patients.length;
            document.getElementById('stat-rooms').innerText = state.rooms.length;
            document.getElementById('stat-appointments').innerText = state.appointments.length;
            document.getElementById('badge-pending-shifts').innerText = state.pendingShifts.length;

            // Render Recent Appointments (Take 5)
            const recentAppts = [...state.appointments].sort((a,b) => b.ma_lich_hen - a.ma_lich_hen).slice(0, 5);
            const apptBody = document.getElementById('dashboard-appointments-list');
            if(recentAppts.length === 0) {
                apptBody.innerHTML = `<tr><td colspan="4" style="text-align: center; color: var(--text-muted);">Không có lịch khám nào.</td></tr>`;
            } else {
                let html = '';
                recentAppts.forEach(appt => {
                    const pt = state.patients.find(p => p.so_dien_thoai === appt.so_dien_thoai_bn)?.ho_ten || appt.so_dien_thoai_bn;
                    const doc = state.doctors.find(d => d.ma_bac_si === appt.ma_bac_si)?.ho_ten || `Bác sĩ #${appt.ma_bac_si}`;
                    
                    let badgeClass = 'badge-warning';
                    if (appt.trang_thai === 'Đã khám') badgeClass = 'badge-success';
                    else if (appt.trang_thai === 'Đã duyệt') badgeClass = 'badge-primary';
                    else if (appt.trang_thai === 'Từ chối' || appt.trang_thai === 'Vắng mặt') badgeClass = 'badge-danger';

                    html += `
                        <tr>
                            <td><strong>${pt}</strong></td>
                            <td>${doc}</td>
                            <td>${appt.ngay_kham} · <span style="color:var(--primary); font-weight:600;">${appt.khung_gio.substring(0,5)}</span></td>
                            <td><span class="badge ${badgeClass}">${appt.trang_thai || 'Đang chờ'}</span></td>
                        </tr>
                    `;
                });
                apptBody.innerHTML = html;
            }

            // Render Dashboard Pending Shifts (Take 3)
            const dPendingShifts = document.getElementById('dashboard-pending-shifts');
            if(state.pendingShifts.length === 0) {
                dPendingShifts.innerHTML = `<div style="text-align: center; padding: 20px; color: var(--text-muted);">Không có yêu cầu chờ duyệt.</div>`;
            } else {
                let html = '';
                state.pendingShifts.slice(0, 3).forEach(s => {
                    const doc = state.doctors.find(d => d.ma_bac_si === s.ma_bac_si)?.ho_ten || `Bác sĩ #${s.ma_bac_si}`;
                    html += `
                        <div class="glass-card" style="padding: 16px; margin-bottom: 0; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); display: flex; flex-direction: column; gap: 8px;">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <strong style="font-size:14px; color:var(--bg-sidebar);">${doc}</strong>
                                <span class="badge badge-warning">Chờ duyệt</span>
                            </div>
                            <div style="font-size:12.5px; color:var(--text-muted);">
                                Đăng ký trực ngày: <strong>${s.ngay_truc}</strong>
                            </div>
                            <div style="font-size:12px; color:var(--text-muted); display:flex; justify-content:space-between; align-items:center; margin-top:4px;">
                                <span>Ca: ${s.ca_truc || 'Ca trống'} (${s.gio_bat_dau.substring(0,5)} - ${s.gio_ket_thuc.substring(0,5)})</span>
                                <button class="btn btn-success btn-sm" onclick="openApproveShiftModal(${s.ma_lich_truc}, '${s.ngay_truc}', '${s.ca_truc || ''}', '${s.gio_bat_dau}', ${s.ma_bac_si})">Duyệt</button>
                            </div>
                        </div>
                    `;
                });
                dPendingShifts.innerHTML = html;
            }

            // Render Chart
            renderChart();
        }

        function renderChart() {
            const ctx = document.getElementById('appointments-chart').getContext('2d');
            
            // Group appointments by status
            const statusCounts = {
                'Đang chờ': 0,
                'Đã duyệt': 0,
                'Đã khám': 0,
                'Từ chối': 0,
                'Vắng mặt': 0
            };
            
            state.appointments.forEach(a => {
                const status = a.trang_thai || 'Đang chờ';
                if(statusCounts[status] !== undefined) {
                    statusCounts[status]++;
                }
            });

            if (state.chartInstance) {
                state.chartInstance.destroy();
            }

            state.chartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: Object.keys(statusCounts),
                    datasets: [{
                        label: 'Số ca khám',
                        data: Object.values(statusCounts),
                        backgroundColor: [
                            'rgba(245, 158, 11, 0.7)',
                            'rgba(59, 130, 246, 0.7)',
                            'rgba(16, 185, 129, 0.7)',
                            'rgba(239, 68, 68, 0.7)',
                            'rgba(100, 116, 139, 0.7)'
                        ],
                        borderColor: [
                            '#f59e0b',
                            '#3b82f6',
                            '#10b981',
                            '#ef4444',
                            '#64748b'
                        ],
                        borderWidth: 1.5,
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        }

        // -------------------------------------------------------------
        // 2. DOCTORS PANEL
        // -------------------------------------------------------------
        function renderDoctors(filtered = null) {
            const list = filtered || state.doctors;
            const tbody = document.getElementById('doctors-list-body');
            
            if(list.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Không tìm thấy bác sĩ nào.</td></tr>`;
                return;
            }

            let html = '';
            list.forEach(doc => {
                const dept = state.departments.find(d => d.ma_khoa === doc.ma_khoa)?.ten_khoa || 'Chưa rõ';
                
                // Check account existence
                // Match by phone/name check
                const account = state.doctorAccounts.find(acc => {
                    return acc.ho_ten.toLowerCase().includes(doc.ho_ten.replace("BS.", "").trim().toLowerCase()) ||
                           doc.ho_ten.toLowerCase().includes(acc.ho_ten.replace("BS.", "").trim().toLowerCase());
                });

                let accountHtml = '';
                if(account) {
                    const isSuspended = account.vai_tro === 'suspended_doctor';
                    accountHtml = `
                        <span class="badge ${isSuspended ? 'badge-danger' : 'badge-success'}" style="cursor:pointer;" onclick="toggleAccountLock('${account.so_dien_thoai}', '${account.vai_tro}')">
                            ${isSuspended ? 'Bị khóa' : 'Hoạt động'}
                        </span>
                    `;
                } else {
                    accountHtml = `
                        <button class="btn btn-outline btn-sm" onclick="openGrantAccountModal(${doc.ma_bac_si}, '${doc.ho_ten}')">
                            Cấp TK
                        </button>
                    `;
                }

                html += `
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div class="user-avatar" style="width:34px; height:34px; font-size:12px;">${getInitials(doc.ho_ten)}</div>
                                <strong>${doc.ho_ten}</strong>
                            </div>
                        </td>
                        <td><span class="badge badge-primary">${dept}</span></td>
                        <td>${doc.hoc_vi || 'BS'}</td>
                        <td>${doc.kinh_nghiem || 'Chưa rõ'}</td>
                        <td>${accountHtml}</td>
                        <td>
                            <div class="actions-cell">
                                <button class="icon-btn" onclick="openEditDoctorModal(${doc.ma_bac_si})" title="Sửa thông tin">
                                    <i data-lucide="edit-3" style="width:14px; height:14px;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
            lucide.createIcons();
        }

        function filterDoctors() {
            const val = document.getElementById('doctor-search').value.toLowerCase().trim();
            const filtered = state.doctors.filter(d => d.ho_ten.toLowerCase().includes(val));
            renderDoctors(filtered);
        }

        function openAddDoctorModal() {
            document.getElementById('doctor-modal-title').innerText = "Thêm Bác sĩ mới";
            document.getElementById('doctor-form-id').value = '';
            document.getElementById('doctor-form-name').value = '';
            document.getElementById('doctor-form-dept').value = '';
            document.getElementById('doctor-form-degree').value = '';
            document.getElementById('doctor-form-experience').value = '';
            
            // Clear rooms
            updateDoctorRoomsDropdown("");
            
            document.getElementById('doctor-form-details').value = '';
            openModal('doctor-modal');
        }

        function openEditDoctorModal(id) {
            const doc = state.doctors.find(d => d.ma_bac_si === id);
            if(!doc) return;

            document.getElementById('doctor-modal-title').innerText = "Chỉnh sửa thông tin Bác sĩ";
            document.getElementById('doctor-form-id').value = doc.ma_bac_si;
            document.getElementById('doctor-form-name').value = doc.ho_ten;
            document.getElementById('doctor-form-dept').value = doc.ma_khoa || '';
            document.getElementById('doctor-form-degree').value = doc.hoc_vi || '';
            document.getElementById('doctor-form-experience').value = doc.kinh_nghiem || '';
            
            // Load and filter rooms for selected dept, then select the doctor's room
            updateDoctorRoomsDropdown(doc.ma_khoa || "", doc.ma_phong_chinh || null);
            
            document.getElementById('doctor-form-details').value = doc.chi_tiet_chuyen_mon || '';
            
            openModal('doctor-modal');
        }

        async function saveDoctor(e) {
            e.preventDefault();
            const id = document.getElementById('doctor-form-id').value;
            const ho_ten = document.getElementById('doctor-form-name').value.trim();
            const ma_khoa = parseInt(document.getElementById('doctor-form-dept').value);
            const hoc_vi = document.getElementById('doctor-form-degree').value.trim();
            const kinh_nghiem = document.getElementById('doctor-form-experience').value.trim();
            const ma_phong_chinh = document.getElementById('doctor-form-room').value ? parseInt(document.getElementById('doctor-form-room').value) : null;
            const chi_tiet_chuyen_mon = document.getElementById('doctor-form-details').value.trim();

            const docData = {
                ho_ten,
                ma_khoa,
                hoc_vi,
                kinh_nghiem,
                ma_phong_chinh,
                chi_tiet_chuyen_mon,
                danh_gia: 5.0,
                ten_benh_vien: "Bệnh viện HealthMate"
            };

            try {
                if(id) {
                    // Update
                    const { error } = await _supabase
                        .from('bac_si')
                        .update(docData)
                        .eq('ma_bac_si', id);
                    if(error) throw error;
                    showToast("Cập nhật bác sĩ thành công!");
                } else {
                    // Create
                    const { error } = await _supabase
                        .from('bac_si')
                        .insert([docData]);
                    if(error) throw error;
                    showToast("Thêm bác sĩ mới thành công!");
                }
                closeModal('doctor-modal');
                await bootstrapSystem();
            } catch (err) {
                showToast("Lỗi lưu bác sĩ: " + err.message, true);
            }
        }

        // Grant Account Modal
        function openGrantAccountModal(maBacSi, hoTen) {
            document.getElementById('grant-doc-id').value = maBacSi;
            document.getElementById('grant-doc-name').value = hoTen;
            document.getElementById('grant-doc-phone').value = '';
            document.getElementById('grant-doc-email').value = '';
            document.getElementById('grant-doc-password').value = '';
            openModal('doctor-account-modal');
        }

        // Secondary Firebase Register helper without losing Admin login session
        async function registerFirebaseUserWithoutSignout(email, password) {
            // Initialize secondary app
            const secApp = firebase.initializeApp(firebaseConfig, "SecondaryAppInstance");
            const secAuth = firebase.auth(secApp);
            try {
                const userCred = await secAuth.createUserWithEmailAndPassword(email, password);
                const uid = userCred.user.uid;
                await secAuth.signOut();
                await secApp.delete();
                return uid;
            } catch (e) {
                await secApp.delete();
                throw e;
            }
        }

        async function grantDoctorAccount(e) {
            e.preventDefault();
            const id = document.getElementById('grant-doc-id').value;
            const name = document.getElementById('grant-doc-name').value;
            const phone = document.getElementById('grant-doc-phone').value.trim();
            const email = document.getElementById('grant-doc-email').value.trim();
            const password = document.getElementById('grant-doc-password').value;

            try {
                // 1. Create Firebase Auth account
                showToast("Đang tạo tài khoản Firebase...");
                const uid = await registerFirebaseUserWithoutSignout(email, password);
                
                // 2. Insert into nguoi_dung table
                showToast("Đang tạo thông tin người dùng trong DB...");
                const { error: userError } = await _supabase
                    .from('nguoi_dung')
                    .insert([{
                        so_dien_thoai: phone,
                        ho_ten: name,
                        vai_tro: 'doctor',
                        email: email,
                        ma_dinh_danh: uid,
                        anh_dai_dien_url: ''
                    }]);
                
                if (userError) throw userError;

                showToast("Cấp tài khoản Bác sĩ thành công!");
                closeModal('doctor-account-modal');
                await bootstrapSystem();
            } catch (err) {
                showToast("Lỗi cấp tài khoản: " + err.message, true);
            }
        }

        // Account Lock/Unlock toggle
        async function toggleAccountLock(phone, currentRole) {
            let nextRole = '';
            if (currentRole === 'doctor') nextRole = 'suspended_doctor';
            else if (currentRole === 'suspended_doctor') nextRole = 'doctor';
            else if (currentRole === 'patient') nextRole = 'suspended';
            else if (currentRole === 'suspended') nextRole = 'patient';
            else return;

            const textConfirm = nextRole.includes('suspended') ? 'Khóa tài khoản này?' : 'Mở khóa tài khoản này?';
            if(!confirm(textConfirm)) return;

            try {
                const { error } = await _supabase
                    .from('nguoi_dung')
                    .update({ vai_tro: nextRole })
                    .eq('so_dien_thoai', phone);
                
                if(error) throw error;
                showToast("Cập nhật trạng thái tài khoản thành công!");
                await bootstrapSystem();
            } catch (e) {
                showToast("Lỗi cập nhật: " + e.message, true);
            }
        }

        // -------------------------------------------------------------
        // 3. DEPARTMENTS PANEL
        // -------------------------------------------------------------
        function renderDepartments(filtered = null) {
            const list = filtered || state.departments;
            const tbody = document.getElementById('dept-list-body');
            
            if(list.length === 0) {
                tbody.innerHTML = `<tr><td colspan="4" style="text-align: center; color: var(--text-muted);">Không tìm thấy chuyên khoa nào.</td></tr>`;
                return;
            }

            let html = '';
            list.forEach(dept => {
                html += `
                    <tr>
                        <td><strong>#${dept.ma_khoa}</strong></td>
                        <td>
                            <div style="display:flex; align-items:center; gap:8px;">
                                ${dept.anh_icon_url ? `<img src="${dept.anh_icon_url}" style="width:24px; height:24px; object-fit:contain;">` : `<i data-lucide="building" style="width:20px; height:20px; color:var(--warning);"></i>`}
                                <strong style="color:var(--bg-sidebar);">${dept.ten_khoa}</strong>
                            </div>
                        </td>
                        <td style="max-width:320px; text-overflow:ellipsis; overflow:hidden; white-space:nowrap;">${dept.mo_ta || 'Không có mô tả'}</td>
                        <td>
                            <div class="actions-cell">
                                <button class="icon-btn" onclick="openEditDeptModal(${dept.ma_khoa})" title="Sửa">
                                    <i data-lucide="edit-3" style="width:14px; height:14px;"></i>
                                </button>
                                <button class="icon-btn icon-btn-danger" onclick="deleteDept(${dept.ma_khoa}, '${dept.ten_khoa}')" title="Xóa">
                                    <i data-lucide="trash-2" style="width:14px; height:14px;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
            lucide.createIcons();
        }

        function filterDepartments() {
            const val = document.getElementById('dept-search').value.toLowerCase().trim();
            const filtered = state.departments.filter(d => d.ten_khoa.toLowerCase().includes(val));
            renderDepartments(filtered);
        }

        function openAddDeptModal() {
            document.getElementById('dept-modal-title').innerText = "Thêm Chuyên khoa mới";
            document.getElementById('dept-form-id').value = '';
            document.getElementById('dept-form-name').value = '';
            document.getElementById('dept-form-icon').value = '';
            document.getElementById('dept-form-desc').value = '';
            openModal('dept-modal');
        }

        function openEditDeptModal(id) {
            const dept = state.departments.find(d => d.ma_khoa === id);
            if(!dept) return;

            document.getElementById('dept-modal-title').innerText = "Chỉnh sửa Chuyên khoa";
            document.getElementById('dept-form-id').value = dept.ma_khoa;
            document.getElementById('dept-form-name').value = dept.ten_khoa;
            document.getElementById('dept-form-icon').value = dept.anh_icon_url || '';
            document.getElementById('dept-form-desc').value = dept.mo_ta || '';
            
            openModal('dept-modal');
        }

        async function saveDepartment(e) {
            e.preventDefault();
            const id = document.getElementById('dept-form-id').value;
            const ten_khoa = document.getElementById('dept-form-name').value.trim();
            const anh_icon_url = document.getElementById('dept-form-icon').value.trim();
            const mo_ta = document.getElementById('dept-form-desc').value.trim();

            const deptData = { ten_khoa, anh_icon_url, mo_ta };

            try {
                if(id) {
                    const { error } = await _supabase
                        .from('chuyen_khoa')
                        .update(deptData)
                        .eq('ma_khoa', id);
                    if(error) throw error;
                    showToast("Cập nhật chuyên khoa thành công!");
                } else {
                    const { error } = await _supabase
                        .from('chuyen_khoa')
                        .insert([deptData]);
                    if(error) throw error;
                    showToast("Thêm chuyên khoa mới thành công!");
                }
                closeModal('dept-modal');
                await bootstrapSystem();
            } catch (err) {
                showToast("Lỗi lưu chuyên khoa: " + err.message, true);
            }
        }

        async function deleteDept(id, name) {
            if(!confirm(`Xác nhận xóa chuyên khoa: "${name}"? Thao tác này có thể ảnh hưởng đến phòng ban và bác sĩ.`)) return;
            try {
                const { error } = await _supabase
                    .from('chuyen_khoa')
                    .delete()
                    .eq('ma_khoa', id);
                if(error) throw error;
                showToast("Xóa chuyên khoa thành công!");
                await bootstrapSystem();
            } catch (e) {
                showToast("Lỗi khi xóa: " + e.message, true);
            }
        }

        // -------------------------------------------------------------
        // 4. CLINIC ROOMS PANEL
        // -------------------------------------------------------------
        function renderRooms(filtered = null) {
            const list = filtered || state.rooms;
            const tbody = document.getElementById('rooms-list-body');
            
            if(list.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" style="text-align: center; color: var(--text-muted);">Không tìm thấy phòng khám nào.</td></tr>`;
                return;
            }

            let html = '';
            list.forEach(room => {
                const dept = state.departments.find(d => d.ma_khoa === room.ma_khoa)?.ten_khoa || 'Chưa rõ';
                html += `
                    <tr>
                        <td><strong>#${room.ma_phong}</strong></td>
                        <td><strong>${room.ten_phong}</strong></td>
                        <td>${room.vi_tri || 'N/A'}</td>
                        <td><span class="badge badge-primary">${dept}</span></td>
                        <td>
                            <div class="actions-cell">
                                <button class="icon-btn" onclick="openEditRoomModal(${room.ma_phong})" title="Sửa">
                                    <i data-lucide="edit-3" style="width:14px; height:14px;"></i>
                                </button>
                                <button class="icon-btn icon-btn-danger" onclick="deleteRoom(${room.ma_phong}, '${room.ten_phong}')" title="Xóa">
                                    <i data-lucide="trash-2" style="width:14px; height:14px;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
            lucide.createIcons();
        }

        function filterRooms() {
            const val = document.getElementById('room-search').value.toLowerCase().trim();
            const filtered = state.rooms.filter(r => r.ten_phong.toLowerCase().includes(val));
            renderRooms(filtered);
        }

        function openAddRoomModal() {
            document.getElementById('room-modal-title').innerText = "Thêm Phòng khám mới";
            document.getElementById('room-form-id').value = '';
            document.getElementById('room-form-name').value = '';
            document.getElementById('room-form-location').value = '';
            document.getElementById('room-form-dept').value = '';
            openModal('room-modal');
        }

        function openEditRoomModal(id) {
            const room = state.rooms.find(r => r.ma_phong === id);
            if(!room) return;

            document.getElementById('room-modal-title').innerText = "Chỉnh sửa Phòng khám";
            document.getElementById('room-form-id').value = room.ma_phong;
            document.getElementById('room-form-name').value = room.ten_phong;
            document.getElementById('room-form-location').value = room.vi_tri || '';
            document.getElementById('room-form-dept').value = room.ma_khoa;
            
            openModal('room-modal');
        }

        async function saveRoom(e) {
            e.preventDefault();
            const id = document.getElementById('room-form-id').value;
            const ten_phong = document.getElementById('room-form-name').value.trim();
            const vi_tri = document.getElementById('room-form-location').value.trim();
            const ma_khoa = parseInt(document.getElementById('room-form-dept').value);

            const roomData = { ten_phong, vi_tri, ma_khoa };

            try {
                if(id) {
                    const { error } = await _supabase
                        .from('phong')
                        .update(roomData)
                        .eq('ma_phong', id);
                    if(error) throw error;
                    showToast("Cập nhật phòng khám thành công!");
                } else {
                    const { error } = await _supabase
                        .from('phong')
                        .insert([roomData]);
                    if(error) throw error;
                    showToast("Thêm phòng khám mới thành công!");
                }
                closeModal('room-modal');
                await bootstrapSystem();
            } catch (err) {
                showToast("Lỗi lưu phòng: " + err.message, true);
            }
        }

        async function deleteRoom(id, name) {
            if(!confirm(`Xác nhận xóa phòng: "${name}"?`)) return;
            try {
                const { error } = await _supabase
                    .from('phong')
                    .delete()
                    .eq('ma_phong', id);
                if(error) throw error;
                showToast("Xóa phòng khám thành công!");
                await bootstrapSystem();
            } catch (e) {
                showToast("Lỗi khi xóa: " + e.message, true);
            }
        }

        // -------------------------------------------------------------
        // 5. PATIENTS PANEL
        // -------------------------------------------------------------
        function renderPatients(filtered = null) {
            const list = filtered || state.patients;
            const tbody = document.getElementById('patients-list-body');
            
            if(list.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Không tìm thấy bệnh nhân nào.</td></tr>`;
                return;
            }

            let html = '';
            list.forEach(pt => {
                const isSuspended = pt.vai_tro === 'suspended';
                html += `
                    <tr>
                        <td><strong>${pt.ho_ten}</strong></td>
                        <td>${pt.so_dien_thoai}</td>
                        <td>${pt.email || 'N/A'}</td>
                        <td>${pt.dia_chi || 'N/A'}</td>
                        <td>
                            <span class="badge ${isSuspended ? 'badge-danger' : 'badge-success'}" style="cursor:pointer;" onclick="toggleAccountLock('${pt.so_dien_thoai}', '${pt.vai_tro}')">
                                ${isSuspended ? 'Đã khóa' : 'Hoạt động'}
                            </span>
                        </td>
                        <td>
                            <div class="actions-cell">
                                <button class="icon-btn" onclick="openEditPatientModal('${pt.so_dien_thoai}')" title="Sửa">
                                    <i data-lucide="edit-3" style="width:14px; height:14px;"></i>
                                </button>
                                <button class="icon-btn icon-btn-danger" onclick="deletePatient('${pt.so_dien_thoai}', '${pt.ho_ten}')" title="Xóa">
                                    <i data-lucide="trash-2" style="width:14px; height:14px;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
            lucide.createIcons();
        }

        function filterPatients() {
            const val = document.getElementById('patient-search').value.toLowerCase().trim();
            const filtered = state.patients.filter(p => p.ho_ten.toLowerCase().includes(val) || p.so_dien_thoai.includes(val));
            renderPatients(filtered);
        }

        function openAddPatientModal() {
            document.getElementById('patient-modal-title').innerText = "Thêm Bệnh nhân mới";
            document.getElementById('patient-form-phone').readOnly = false;
            document.getElementById('patient-form-phone').value = '';
            document.getElementById('patient-form-name').value = '';
            document.getElementById('patient-form-email').value = '';
            openModal('patient-modal');
        }

        function openEditPatientModal(phone) {
            const pt = state.patients.find(p => p.so_dien_thoai === phone);
            if(!pt) return;

            document.getElementById('patient-modal-title').innerText = "Chỉnh sửa thông tin Bệnh nhân";
            document.getElementById('patient-form-phone').value = pt.so_dien_thoai;
            document.getElementById('patient-form-phone').readOnly = true;
            document.getElementById('patient-form-name').value = pt.ho_ten;
            document.getElementById('patient-form-email').value = pt.email || '';
            
            openModal('patient-modal');
        }

        async function savePatient(e) {
            e.preventDefault();
            const phone = document.getElementById('patient-form-phone').value.trim();
            const isReadOnly = document.getElementById('patient-form-phone').readOnly;
            const ho_ten = document.getElementById('patient-form-name').value.trim();
            const email = document.getElementById('patient-form-email').value.trim();

            const ptData = { ho_ten, email };

            try {
                if(isReadOnly) {
                    // Edit (update)
                    const { error } = await _supabase
                        .from('nguoi_dung')
                        .update(ptData)
                        .eq('so_dien_thoai', phone);
                    if(error) throw error;
                    showToast("Cập nhật thông tin bệnh nhân thành công!");
                } else {
                    // Add new patient (insert)
                    const { error } = await _supabase
                        .from('nguoi_dung')
                        .insert([{
                            so_dien_thoai: phone,
                            ho_ten: ho_ten,
                            email: email,
                            vai_tro: 'patient',
                            ngay_dang_ky: new Date().toISOString()
                        }]);
                    if(error) throw error;
                    showToast("Thêm bệnh nhân mới thành công!");
                }
                closeModal('patient-modal');
                await bootstrapSystem();
            } catch (err) {
                showToast("Lỗi lưu bệnh nhân: " + err.message, true);
            }
        }

        async function deletePatient(phone, name) {
            if(!confirm(`Xác nhận xóa bệnh nhân: "${name}" (${phone})?`)) return;
            try {
                const { error } = await _supabase
                    .from('nguoi_dung')
                    .delete()
                    .eq('so_dien_thoai', phone);
                if(error) throw error;
                showToast("Xóa bệnh nhân thành công!");
                await bootstrapSystem();
            } catch (e) {
                showToast("Lỗi khi xóa: " + e.message, true);
            }
        }

        // -------------------------------------------------------------
        // 6. SHIFTS/SCHEDULES PANEL (Calendar & Approvals)
        // -------------------------------------------------------------
        function renderSchedulesTab() {
            renderCalendar();
            renderSelectedDateShifts();
            renderPendingShiftsList();
        }

        function renderCalendar() {
            const grid = document.getElementById('calendar-grid');
            const title = document.getElementById('calendar-month-year');
            
            // Set Title
            const monthNames = ["Tháng 01", "Tháng 02", "Tháng 03", "Tháng 04", "Tháng 05", "Tháng 06", "Tháng 07", "Tháng 08", "Tháng 09", "Tháng 10", "Tháng 11", "Tháng 12"];
            title.innerText = `${monthNames[state.calendarMonth]}, ${state.calendarYear}`;

            // Get first day of month & total days
            const firstDay = new Date(state.calendarYear, state.calendarMonth, 1).getDay();
            // JS Sunday is 0. Convert so Monday is 0? Let's use default Sunday=0:
            // Sun Mon Tue Wed Thu Fri Sat
            const totalDays = new Date(state.calendarYear, state.calendarMonth + 1, 0).getDate();
            
            let gridHtml = '';
            
            // Weekday headers
            const weekdays = ["CN", "T2", "T3", "T4", "T5", "T6", "T7"];
            weekdays.forEach(w => {
                gridHtml += `<div class="calendar-weekday">${w}</div>`;
            });

            // Empty slots before first day
            for(let i=0; i<firstDay; i++) {
                gridHtml += `<div class="calendar-day empty"></div>`;
            }

            // Days of the month
            for(let d=1; d<=totalDays; d++) {
                const dateStr = `${state.calendarYear}-${String(state.calendarMonth + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
                
                // Check if this date has approved shifts
                const hasShifts = state.shifts.some(s => s.ngay_truc === dateStr && s.trang_thai_duyet === 'Đã duyệt');
                
                // Check if selected
                const isSelected = state.selectedDate.getFullYear() === state.calendarYear && 
                                   state.selectedDate.getMonth() === state.calendarMonth && 
                                   state.selectedDate.getDate() === d;

                const classes = [
                    'calendar-day',
                    isSelected ? 'selected' : '',
                    hasShifts ? 'has-shifts' : ''
                ].filter(Boolean).join(' ');

                gridHtml += `<div class="${classes}" onclick="selectCalendarDate(${d})">${d}</div>`;
            }

            grid.innerHTML = gridHtml;
        }

        function navigateMonth(dir) {
            state.calendarMonth += dir;
            if(state.calendarMonth > 11) {
                state.calendarMonth = 0;
                state.calendarYear++;
            } else if(state.calendarMonth < 0) {
                state.calendarMonth = 11;
                state.calendarYear--;
            }
            renderCalendar();
        }

        function selectCalendarDate(day) {
            state.selectedDate = new Date(state.calendarYear, state.calendarMonth, day);
            
            // Format Live Date label
            const dtOptions = { weekday: 'long', year: 'numeric', month: 'numeric', day: 'numeric' };
            document.getElementById('live-date').innerText = state.selectedDate.toLocaleDateString('vi-VN', dtOptions);
            
            renderCalendar();
            renderSelectedDateShifts();
        }

        function renderSelectedDateShifts() {
            const dateStr = `${state.selectedDate.getFullYear()}-${String(state.selectedDate.getMonth() + 1).padStart(2, '0')}-${String(state.selectedDate.getDate()).padStart(2, '0')}`;
            document.getElementById('selected-date-title').innerText = `Lịch trực ngày ${String(state.selectedDate.getDate()).padStart(2,'0')}/${String(state.selectedDate.getMonth()+1).padStart(2,'0')}/${state.selectedDate.getFullYear()}`;
            
            // Filter approved shifts on this day
            const approvedShifts = state.shifts.filter(s => s.ngay_truc === dateStr && s.trang_thai_duyet === 'Đã duyệt');
            document.getElementById('selected-date-shifts-count').innerText = `${approvedShifts.length} ca`;

            const container = document.getElementById('selected-date-shifts-list');
            if(approvedShifts.length === 0) {
                container.innerHTML = `<div style="text-align: center; padding: 20px; color: var(--text-muted);">Không có bác sĩ nào trực ngày này.</div>`;
                return;
            }

            let html = '';
            approvedShifts.forEach(s => {
                const doc = state.doctors.find(d => d.ma_bac_si === s.ma_bac_si)?.ho_ten || `Bác sĩ #${s.ma_bac_si}`;
                const room = state.rooms.find(r => r.ma_phong === s.ma_phong)?.ten_phong || `Phòng #${s.ma_phong}`;
                html += `
                    <div class="glass-card" style="padding: 16px; margin-bottom:0; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); display:flex; justify-content:space-between; align-items:center;">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div class="user-avatar" style="width:36px; height:36px; font-size:12px; background:var(--success-light); color:var(--success); border:1px solid rgba(16,185,129,0.2);">${getInitials(doc)}</div>
                            <div>
                                <strong style="font-size:14px; color:var(--bg-sidebar);">${doc}</strong>
                                <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">
                                    Phòng trực: <strong style="color:var(--primary);">${room}</strong>
                                </div>
                            </div>
                        </div>
                        <div style="text-align:right;">
                            <span class="badge badge-primary">${s.ca_truc || 'N/A'}</span>
                            <div style="font-size:11.5px; color:var(--text-muted); margin-top:4px;">
                                ${s.gio_bat_dau.substring(0,5)} - ${s.gio_ket_thuc.substring(0,5)}
                            </div>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        }

        function renderPendingShiftsList() {
            const container = document.getElementById('schedules-pending-shifts');
            if(state.pendingShifts.length === 0) {
                container.innerHTML = `<div style="text-align: center; padding: 20px; color: var(--text-muted);">Không có yêu cầu chờ duyệt.</div>`;
                return;
            }

            let html = '';
            state.pendingShifts.forEach(s => {
                const doc = state.doctors.find(d => d.ma_bac_si === s.ma_bac_si)?.ho_ten || `Bác sĩ #${s.ma_bac_si}`;
                html += `
                    <div class="glass-card" style="padding: 18px; margin-bottom: 0; border: 1px solid var(--border-color); box-shadow: var(--shadow-md); display:flex; flex-direction:column; gap:12px;">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <div class="user-avatar" style="width:40px; height:40px; font-size:13px; background:var(--warning-light); color:var(--warning); border:1px solid rgba(245,158,11,0.2);">${getInitials(doc)}</div>
                                <div>
                                    <strong style="font-size:15px; color:var(--bg-sidebar);">${doc}</strong>
                                    <div style="font-size:11.5px; color:var(--text-muted); margin-top:2px;">Yêu cầu đăng ký trực</div>
                                </div>
                            </div>
                            <span class="badge badge-warning">Chờ duyệt</span>
                        </div>
                        
                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; background:#f8fafc; padding:10px 14px; border-radius:8px; border:1px solid var(--border-color); font-size:12.5px;">
                            <div>
                                <span style="color:var(--text-muted);">Ngày đăng ký:</span><br>
                                <strong>${s.ngay_truc}</strong>
                            </div>
                            <div>
                                <span style="color:var(--text-muted);">Ca & Giờ trực:</span><br>
                                <strong>${s.ca_truc || 'N/A'}</strong> (${s.gio_bat_dau.substring(0,5)} - ${s.gio_ket_thuc.substring(0,5)})
                            </div>
                        </div>

                        <div style="display:flex; gap:10px; margin-top:4px;">
                            <button class="btn btn-success btn-sm" style="flex-grow:1; justify-content:center;" onclick="openApproveShiftModal(${s.ma_lich_truc}, '${s.ngay_truc}', '${s.ca_truc || ''}', '${s.gio_bat_dau}', ${s.ma_bac_si})">Duyệt lịch</button>
                            <button class="btn btn-outline btn-sm" style="color:var(--danger); border-color:var(--danger); background:transparent; flex-grow:1; justify-content:center;" onclick="rejectShift(${s.ma_lich_truc})">Từ chối</button>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        }

        // Open Shift Approval Modal
        function openApproveShiftModal(maLichTruc, ngayTruc, caTruc, gioBatDau, maBacSi) {
            const doc = state.doctors.find(d => d.ma_bac_si === maBacSi);
            if(!doc) return;

            document.getElementById('approve-shift-id').value = maLichTruc;
            document.getElementById('approve-shift-date').value = ngayTruc;
            document.getElementById('approve-shift-ca').value = caTruc;
            document.getElementById('approve-shift-start').value = gioBatDau;

            document.getElementById('approve-shift-doc-name').innerText = doc.ho_ten;
            document.getElementById('approve-shift-date-lbl').innerText = ngayTruc;
            document.getElementById('approve-shift-ca-lbl').innerText = `${caTruc || 'Chưa rõ'} (${gioBatDau.substring(0,5)})`;

            // Filter Room Selection: Show rooms in the Doctor's Department only
            const roomsSelect = document.getElementById('approve-shift-room-select');
            const availableRooms = state.rooms.filter(r => r.ma_khoa === doc.ma_khoa);
            
            let roomsHtml = '<option value="">-- Chọn phòng trống trong khoa --</option>';
            availableRooms.forEach(room => {
                // Capacity Check: Count how many approved shifts on this date, ca, and room
                const count = state.shifts.filter(s => {
                    return s.ngay_truc === ngayTruc && 
                           (s.ca_truc === caTruc || s.gio_bat_dau === gioBatDau) && 
                           s.trang_thai_duyet === 'Đã duyệt' && 
                           s.ma_phong === room.ma_phong;
                }).length;
                
                const isFull = count >= 2;
                roomsHtml += `
                    <option value="${room.ma_phong}" ${isFull ? 'disabled style="color:var(--text-muted);"' : ''}>
                        ${room.ten_phong} ${isFull ? '(ĐÃ ĐẦY: 2/2)' : `(${count}/2 Bác sĩ)`}
                    </option>
                `;
            });
            roomsSelect.innerHTML = roomsHtml;

            openModal('approve-shift-modal');
        }

        async function submitApproveShift(e) {
            e.preventDefault();
            const maLichTruc = parseInt(document.getElementById('approve-shift-id').value);
            const ma_phong = parseInt(document.getElementById('approve-shift-room-select').value);

            try {
                const { error } = await _supabase
                    .from('lich_truc')
                    .update({
                        ma_phong: ma_phong,
                        trang_thai_duyet: 'Đã duyệt',
                        trang_thai: true
                    })
                    .eq('ma_lich_truc', maLichTruc);

                if(error) throw error;
                showToast("Duyệt lịch trực thành công!");
                closeModal('approve-shift-modal');
                await bootstrapSystem();
            } catch (err) {
                showToast("Lỗi duyệt lịch: " + err.message, true);
            }
        }

        async function rejectShift(maLichTruc) {
            if(!confirm("Bạn có chắc chắn muốn từ chối đăng ký trực này không?")) return;
            try {
                const { error } = await _supabase
                    .from('lich_truc')
                    .update({
                        trang_thai_duyet: 'Từ chối',
                        trang_thai: false
                    })
                    .eq('ma_lich_truc', maLichTruc);

                if(error) throw error;
                showToast("Đã từ chối lịch trực!");
                await bootstrapSystem();
            } catch (err) {
                showToast("Lỗi từ chối: " + err.message, true);
            }
        }

        // -------------------------------------------------------------
        // 7. APPOINTMENTS PANEL
        // -------------------------------------------------------------
        function renderAppointments() {
            const tbody = document.getElementById('appointments-list-body');
            
            // Filter by status
            const filtered = state.selectedApptStatus === 'Tất cả' ? 
                state.appointments : 
                state.appointments.filter(a => (a.trang_thai || 'Đang chờ') === state.selectedApptStatus);

            if(filtered.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Không tìm thấy lịch khám nào.</td></tr>`;
                return;
            }

            let html = '';
            // Sort by ID descending (newest first)
            [...filtered].sort((a,b) => b.ma_lich_hen - a.ma_lich_hen).forEach(appt => {
                const pt = state.patients.find(p => p.so_dien_thoai === appt.so_dien_thoai_bn)?.ho_ten || appt.so_dien_thoai_bn;
                const doc = state.doctors.find(d => d.ma_bac_si === appt.ma_bac_si)?.ho_ten || `Bác sĩ #${appt.ma_bac_si}`;
                
                let badgeClass = 'badge-warning';
                if (appt.trang_thai === 'Đã khám') badgeClass = 'badge-success';
                else if (appt.trang_thai === 'Đã duyệt') badgeClass = 'badge-primary';
                else if (appt.trang_thai === 'Từ chối' || appt.trang_thai === 'Vắng mặt') badgeClass = 'badge-danger';

                html += `
                    <tr>
                        <td><strong>${appt.ngay_kham}</strong></td>
                        <td><span style="color:var(--primary); font-weight:600;">${appt.khung_gio.substring(0,5)}</span></td>
                        <td>
                            <div><strong>${pt}</strong></div>
                            <div style="font-size:11.5px; color:var(--text-muted); margin-top:2px;">SĐT: ${appt.so_dien_thoai_bn}</div>
                        </td>
                        <td>${doc}</td>
                        <td style="max-width:260px; text-overflow:ellipsis; overflow:hidden; white-space:nowrap;">${appt.trieu_chung || 'N/A'}</td>
                        <td><span class="badge ${badgeClass}">${appt.trang_thai || 'Đang chờ'}</span></td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
        }

        function filterAppointmentsStatus(status) {
            state.selectedApptStatus = status;
            
            // Update chip active
            document.querySelectorAll('#appointment-status-chips .chip').forEach(c => {
                if(c.innerText === status) c.classList.add('active');
                else c.classList.remove('active');
            });

            renderAppointments();
        }
    </script>
</body>
</html>
