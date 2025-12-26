<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background-color: #f8f9fa;
        overflow-x: hidden;
        color: #333;
    }

    /* Compact wrapper styling */
    .page-wrapper.compact-wrapper {
        display: flex;
        min-height: 100vh;
    }

    /* Enhanced sidebar styles */
    .page-sidebar {
        width: 280px;
        background: linear-gradient(180deg, #4a6cf7 0%, #2c3e50 100%);
        color: #fff;
        height: 100vh;
        position: sticky;
        top: 0;
        overflow-y: auto;
        transition: all 0.3s ease;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
        z-index: 999;
    }

    .sidebar-header {
        padding: 20px 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        background-color: rgba(0, 0, 0, 0.1);
    }

    .sidebar-toggle {
        background: none;
        border: none;
        color: #fff;
        cursor: pointer;
        font-size: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 4px;
        transition: background-color 0.2s;
    }

    .sidebar-toggle:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }

    .sidebar-menu {
        padding: 15px 0;
        flex-grow: 1;
    }

    .sidebar-main-title {
        padding: 15px 20px 10px;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: rgba(255, 255, 255, 0.7);
        font-weight: 600;
        margin-top: 10px;
    }

    .sidebar-list {
        position: relative;
        margin: 2px 0;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        transition: all 0.3s;
        position: relative;
        font-weight: 500;
    }

    .sidebar-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: #fff;
    }

    .sidebar-link.active {
        background-color: rgba(255, 255, 255, 0.15);
        color: #fff;
    }

    .sidebar-icon {
        width: 18px;
        height: 18px;
        margin-right: 12px;
        text-align: center;
        transition: all 0.3s;
    }

    .sidebar-link:hover .sidebar-icon,
    .sidebar-link.active .sidebar-icon {
        color: #fff;
    }

    .sidebar-link span {
        flex-grow: 1;
    }

    .dropdown-icon {
        width: 16px;
        height: 16px;
        transition: transform 0.3s;
    }

    .sidebar-list.active .dropdown-icon {
        transform: rotate(90deg);
    }

    .badge {
        padding: 4px 8px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 600;
        margin-left: 8px;
    }

    .badge-primary {
        background-color: #ff6b6b;
        color: white;
    }

    .sidebar-submenu {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        background-color: rgba(0, 0, 0, 0.1);
    }

    .sidebar-list.active .sidebar-submenu {
        max-height: 500px;
    }

    .sidebar-submenu li {
        list-style: none;
    }

    .sidebar-submenu a {
        display: flex;
        align-items: center;
        padding: 10px 20px 10px 50px;
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: all 0.2s;
        font-size: 14px;
        position: relative;
    }

    .sidebar-submenu a:hover {
        color: #fff;
        background-color: rgba(255, 255, 255, 0.05);
    }

    .sidebar-submenu a::before {
        content: "";
        position: absolute;
        left: 35px;
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.5);
    }

    .submenu-icon {
        width: 14px;
        height: 14px;
        margin-right: 10px;
        opacity: 0.7;
    }

    .line {
        height: 1px;
        background: rgba(255, 255, 255, 0.1);
        margin: 10px 0;
    }

    .sidebar-footer {
        padding: 15px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        text-align: center;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.6);
    }

    /* Collapsed state */
    .page-sidebar.collapsed {
        width: 70px;
    }

    .page-sidebar.collapsed .sidebar-link span,
    .page-sidebar.collapsed .sidebar-main-title,
    .page-sidebar.collapsed .badge {
        display: none;
    }

    .page-sidebar.collapsed .sidebar-link {
        justify-content: center;
        padding: 15px;
    }

    .page-sidebar.collapsed .sidebar-icon {
        margin-right: 0;
    }

    .page-sidebar.collapsed .sidebar-submenu {
        display: none;
    }

    /* Scrollbar styling */
    .page-sidebar::-webkit-scrollbar {
        width: 5px;
    }

    .page-sidebar::-webkit-scrollbar-thumb {
        background-color: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
    }

    .page-sidebar::-webkit-scrollbar-track {
        background: transparent;
    }

    /* Page body wrapper adjustments */
    .page-body-wrapper {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    /* Main content area */
    .page-body {
        flex: 1;
        padding: 20px;
        transition: margin-left 0.3s ease;
    }

    /* When sidebar is collapsed */
    .page-sidebar.collapsed ~ .page-body-wrapper .page-body {
        margin-left: 70px;
    }

    /* Overlay for mobile */
    .overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 998;
    }

    /* Header styling */
    .page-header {
        background: white;
        padding: 15px 20px;
        box-shadow: 0 1px 8px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
    }

    .mobile-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 24px;
        margin-right: 15px;
        cursor: pointer;
    }

    /* Card styling */
    .card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }

    /* Footer styling */
    .page-footer {
        background: #2c3e50;
        color: white;
        padding: 15px 20px;
        text-align: center;
    }

    /* Responsive styles */
    @media (max-width: 991.98px) {
        .page-sidebar {
            position: fixed;
            left: -280px;
            z-index: 999;
        }

        .page-sidebar.show {
            left: 0;
        }

        .overlay.show {
            display: block;
        }

        .page-body {
            margin-left: 0 !important;
        }

        .mobile-toggle {
            display: block;
        }
    }

    /* Dashboard stats */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .stat-card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 24px;
        color: white;
    }

    .stat-content {
        flex: 1;
    }

    .stat-value {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .stat-label {
        color: #6c757d;
        font-size: 14px;
    }

    .icon-blue { background: #4a6cf7; }
    .icon-green { background: #34c759; }
    .icon-orange { background: #ff9500; }
    .icon-purple { background: #af52de; }

    /* Table styles */
    .table-container {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #eaeaea;
    }

    th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #495057;
    }

    tr:hover {
        background-color: #f8f9fa;
    }

    .action-btn {
        padding: 6px 12px;
        border-radius: 4px;
        border: none;
        cursor: pointer;
        margin-right: 5px;
        font-size: 13px;
    }

    .btn-view {
        background-color: #4a6cf7;
        color: white;
    }

    .btn-edit {
        background-color: #ff9500;
        color: white;
    }

    .btn-delete {
        background-color: #ff3b30;
        color: white;
    }

    /* Form styles */
    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #495057;
    }

    .form-input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 15px;
        transition: border-color 0.3s;
    }

    .form-input:focus {
        outline: none;
        border-color: #4a6cf7;
        box-shadow: 0 0 0 3px rgba(74, 108, 247, 0.1);
    }

    .form-select {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 15px;
        background-color: white;
    }

    .btn-primary {
        background-color: #4a6cf7;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 500;
        transition: background-color 0.3s;
    }

    .btn-primary:hover {
        background-color: #3a5cd8;
    }

    /* Tabs */
    .tabs {
        display: flex;
        border-bottom: 1px solid #ddd;
        margin-bottom: 20px;
    }

    .tab {
        padding: 10px 20px;
        cursor: pointer;
        border-bottom: 2px solid transparent;
    }

    .tab.active {
        border-bottom: 2px solid #4a6cf7;
        color: #4a6cf7;
        font-weight: 500;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }
</style>
