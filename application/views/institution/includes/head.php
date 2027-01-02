<?php
$inst_name = !empty($institution->school_name) ? $institution->school_name : 'Institution Portal';
$inst_favicon = !empty($institution->favicon) ? $institution->favicon : '';
$current_title = isset($page_title) ? $page_title . ' | ' . $inst_name : $inst_name;
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($current_title); ?></title>

<?php if (!empty($inst_favicon) && file_exists(FCPATH . 'uploads/' . $inst_favicon)): ?>
    <link rel="shortcut icon" href="<?php echo base_url('uploads/' . $inst_favicon); ?>" type="image/x-icon">
    <link rel="icon" href="<?php echo base_url('uploads/' . $inst_favicon); ?>">
<?php endif; ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Bengali:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    :root {
        --primary: #2563eb;
        --primary-hover: #1d4ed8;
        --primary-light: #eff6ff;
        --secondary: #0f172a;
        --bg-main: #f8fafc;
        --card-bg: #ffffff;
        --border-color: #e2e8f0;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --sidebar-width: 260px;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', 'Noto Serif Bengali', serif, sans-serif; }
    html, body { background-color: var(--bg-main) !important; color: var(--text-main); min-height: 100vh; margin: 0; padding: 0; overflow-x: hidden; width: 100%; max-width: 100vw; -webkit-font-smoothing: antialiased; }
    body { display: block; }
    .content-container > * { visibility: visible !important; opacity: 1 !important; }

    /* Top Header Bar - Premium Glassmorphism Design */
    .top-header {
        height: 68px;
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 24px;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        width: 100%;
        z-index: 130;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04), 0 1px 2px -1px rgba(0, 0, 0, 0.02);
        transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1), width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .top-header-left { display: flex; align-items: center; gap: 16px; }
    .header-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
    .header-brand-badge {
        width: 38px;
        height: 38px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 18px;
        font-weight: 800;
        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.25);
    }
    .header-brand-text { display: flex; align-items: center; justify-content: center; }
    .header-brand-text .main { font-size: 18px; font-weight: 800; color: #0f172a; line-height: 1; letter-spacing: 0.2px; display: inline-block; }

    /* Modern Luxury Diamond Buttons */
    .top-diamond-group { display: flex; align-items: center; gap: 12px; }
    .diamond-btn {
        width: 34px;
        height: 34px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        transform: rotate(45deg);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 5px rgba(15, 23, 42, 0.05);
        text-decoration: none;
        border-radius: 6px;
    }
    .diamond-btn i {
        transform: rotate(-45deg);
        font-size: 13.5px;
        color: #475569;
        transition: color 0.2s ease, transform 0.25s ease;
    }
    .diamond-btn:hover {
        border-color: #3b82f6;
        background: #eff6ff;
        transform: rotate(45deg) scale(1.08);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
    }
    .diamond-btn:hover i {
        color: #1d4ed8;
    }

    /* Impersonation Banner */
    .impersonate-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }
    .sidebar-superadmin-return-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff;
        padding: 9px 12px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 3px 8px rgba(15, 23, 42, 0.15);
        transition: all 0.2s ease;
        box-sizing: border-box;
    }
    .sidebar-superadmin-return-btn:hover {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(15, 23, 42, 0.22);
    }
    .sidebar-superadmin-return-btn i {
        font-size: 12px;
        transition: transform 0.2s ease;
    }
    .sidebar-superadmin-return-btn:hover i {
        transform: translateX(-2px);
    }

    /* Sidebar Navigation Component CSS (Light Theme) */
    .sidebar {
        width: var(--sidebar-width);
        background: #ffffff;
        border-right: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 68px;
        bottom: 0;
        left: 0;
        height: calc(100vh - 68px);
        z-index: 120;
        padding: 16px;
    }

    /* Sidebar Brand & Navigation Header (Desktop & Mobile) */
    .sidebar-brand-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 12px;
        margin-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .sidebar-brand-link {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        min-width: 0;
        flex: 1;
        overflow: hidden;
    }
    .sidebar-brand-img-wrap {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        width: 100%;
        max-width: 100%;
        min-height: 48px;
        overflow: hidden;
    }
    .sidebar-brand-img {
        max-height: 52px;
        width: 100%;
        max-width: 100%;
        height: auto;
        object-fit: contain;
        object-position: left center;
        display: block;
    }
    .sidebar-brand-logo {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 800;
        overflow: hidden;
        flex-shrink: 0;
        padding: 2px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }
    .sidebar-brand-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }
    .sidebar-brand-info {
        min-width: 0;
        flex: 1;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .sidebar-brand-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.3;
        letter-spacing: 0.2px;
        margin: 0;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    }
    .sidebar-brand-subtitle {
        font-size: 10.5px;
        color: #64748b;
        font-weight: 600;
        margin: 2px 0 0 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.2;
    }
    /* Modern Floating Edge Toggle Button on Sidebar Border */
    .sidebar-edge-toggle-btn {
        position: absolute;
        top: 18px;
        right: -14px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        cursor: pointer;
        z-index: 130;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 0;
        outline: none;
    }
    .sidebar-edge-toggle-btn i {
        font-size: 11px;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .sidebar-edge-toggle-btn:hover {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
        transform: scale(1.12);
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
    }
    .sidebar.collapsed .sidebar-edge-toggle-btn {
        right: -32px;
        top: 14px;
        width: 32px;
        height: 36px;
        border-radius: 0 10px 10px 0;
        background: #ffffff;
        border-left: none;
        border-color: #cbd5e1;
        box-shadow: 4px 2px 12px rgba(15, 23, 42, 0.15);
    }
    .sidebar.collapsed .sidebar-edge-toggle-btn:hover {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
        transform: none;
    }
    .sidebar.collapsed .sidebar-edge-toggle-btn i {
        transform: rotate(180deg);
    }
    .sidebar-brand-header .mobile-sidebar-close-btn {
        display: none;
    }
    .sidebar-inst-card {
        display: none;
    }
    .header-sidebar-toggle-wrap {
        display: none;
        align-items: center;
    }
    .header-sidebar-toggle-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #1e293b;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
        outline: none;
        padding: 0;
    }
    .header-sidebar-toggle-btn:hover {
        background: #eff6ff;
        border-color: #3b82f6;
        color: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.15);
    }
    .header-sidebar-toggle-btn:active {
        transform: translateY(0);
        background: #dbeafe;
    }

    /* Mobile Sidebar Backdrop */
    .sidebar-backdrop {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 1040;
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
    }
    .sidebar-backdrop.active {
        display: block;
        opacity: 1;
        pointer-events: auto;
    }

    .sidebar-search { position: relative; margin-bottom: 14px; }
    .sidebar-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; }
    .sidebar-search input {
        width: 100%;
        padding: 8px 12px 8px 34px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        outline: none;
        color: #1e293b;
        transition: border-color 0.2s;
    }
    .sidebar-search input:focus {
        border-color: #f59e0b;
        background: #ffffff;
    }
    .sidebar-search input::placeholder {
        color: #94a3b8;
    }

    .menu-list { list-style: none; flex: 1; overflow-y: auto; scrollbar-width: none; }
    .menu-list::-webkit-scrollbar { display: none; }
    .menu-category-title {
        font-size: 10px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 8px 12px 4px 12px;
        margin-top: 6px;
    }
    .menu-item { margin-bottom: 3px; }
    .menu-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 10px;
        color: #334155;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 700;
        border-radius: 8px;
        transition: all 0.15s ease;
    }
    .menu-link:hover, .menu-item.active .menu-link { 
        background: #fff7ed; 
        color: #d97706; 
    }
    .menu-link-left { 
        display: flex; 
        align-items: center; 
        gap: 10px; 
    }
    /* Clean Icons Without Surrounding Box */
    .menu-link-left > i { 
        font-size: 15px !important;
        width: 20px !important;
        text-align: center !important;
        color: #f59e0b !important;
        flex-shrink: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
        display: inline-block !important;
        transition: transform 0.15s ease;
    }
    .menu-link:hover .menu-link-left > i,
    .menu-item.active .menu-link-left > i { 
        color: #d97706 !important;
        transform: scale(1.1);
    }
    .menu-link > i.fa-chevron-down {
        font-size: 10px;
        color: #94a3b8;
        transition: transform 0.2s ease;
    }
    .menu-item.open > .menu-link > i.fa-chevron-down {
        transform: rotate(180deg);
        color: #f59e0b;
    }

    .submenu { list-style: none; padding-left: 28px; display: none; margin-top: 2px; margin-bottom: 6px; }
    .menu-item.open .submenu { display: block; }
    .submenu-link {
        display: block;
        padding: 7px 12px;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border-radius: 6px;
        transition: all 0.15s;
    }
    .submenu-link:hover, .submenu-link.active { 
        color: #2563eb; 
        background: #eff6ff; 
    }

    /* Sidebar User Footer */
    .sidebar-user {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 10px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        position: relative;
        cursor: pointer;
        transition: background 0.15s;
    }
    .sidebar-user:hover { background: #f1f5f9; }
    .user-left { display: flex; align-items: center; gap: 10px; }
    .user-avatar-badge {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #4f46e5;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
    }
    .user-left-info h5 { font-size: 13px; font-weight: 700; color: #0f172a; }
    .user-left-info p { font-size: 11px; color: #64748b; }

    .user-popup-menu {
        position: absolute;
        bottom: 54px;
        left: 0;
        right: 0;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        padding: 8px;
        display: none;
        z-index: 200;
    }
    .user-popup-menu.show { display: block; }
    .popup-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border-radius: 8px;
        transition: background 0.15s;
    }
    .popup-item:hover { background: #f1f5f9; color: #0f172a; }
    .popup-item.logout { color: #dc2626; }
    .popup-item.logout:hover { background: #fef2f2; }
    .popup-divider { height: 1px; background: #e2e8f0; margin: 6px 0; }

    /* Layout Wrapper */
    .app-container,
    .app-layout,
    .dashboard-wrapper {
        display: block;
        min-height: 100vh;
        width: 100%;
        position: relative;
    }
    .main-wrapper,
    .main-content,
    .main-content-wrapper,
    .main-content-wrap {
        margin-left: var(--sidebar-width);
        margin-top: 68px;
        min-height: calc(100vh - 68px);
        width: calc(100% - var(--sidebar-width));
        position: relative;
        z-index: 1;
        background: var(--bg-main);
        overflow: visible;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .main-wrapper .main-content,
    .main-wrapper .main-content-wrapper,
    .main-wrapper .main-content-wrap,
    .main-content-wrapper .main-content {
        margin-left: 0 !important;
        margin-top: 0 !important;
        width: 100% !important;
    }
    .content-container,
    .content-body {
        padding: 30px;
        width: 100%;
        box-sizing: border-box;
        overflow: visible;
        flex: 1;
    }
    .inst-footer {
        padding: 20px 30px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        text-align: center;
        font-size: 13px;
        color: #64748b;
        width: 100%;
        box-sizing: border-box;
    }

    /* Top Header Center & Brand */
    .header-brand-logo {
        max-height: 38px;
        width: auto;
        object-fit: contain;
        border-radius: 8px;
        display: block;
    }
    .top-header-center {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        text-align: center;
        pointer-events: none;
        max-width: 82%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .header-center-title {
        font-size: 28px;
        font-weight: 800;
        background: linear-gradient(135deg, #091e42 0%, #1e3a8a 55%, #1d4ed8 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-family: 'Outfit', 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        display: inline-block;
        letter-spacing: 1.1px;
        text-transform: uppercase;
        padding: 6px 28px;
        border-radius: 40px;
        background-color: rgba(241, 245, 249, 0.75);
        border: 1.5px solid rgba(203, 213, 225, 0.9);
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.06);
        transition: all 0.25s ease;
    }
    .top-header-center a:hover .header-center-title {
        background-color: #eff6ff;
        border-color: #93c5fd;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.18);
    }

    /* Branch Switcher Component */
    .top-header-right {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-left: auto;
    }
    .branch-switcher-container {
        position: relative;
    }
    .branch-switcher-btn {
        background: #ffffff;
        border: 1.5px solid #2563eb;
        color: #0f172a;
        padding: 6px 14px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.12);
        transition: all 0.2s;
        max-width: 240px;
    }
    .branch-icon { color: #2563eb; }
    .branch-current-name { color: #1d4ed8; }
    .branch-arrow { font-size: 10px; color: #64748b; }
    .branch-switcher-menu {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 8px);
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15);
        width: 280px;
        max-width: calc(100vw - 20px);
        z-index: 1000;
        overflow: hidden;
    }

    /* Impersonation Return Button */
    .impersonate-return-btn {
        background: #0f172a;
        color: #ffffff;
        padding: 7px 14px;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.15);
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s;
    }
    .impersonate-return-btn:hover { background: #334155; color: #fff; }

    /* Mobile Drawer Backdrop Overlay */
    .sidebar-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 1040;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: none;
    }
    .sidebar-backdrop.active {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }
    .sidebar-mobile-header {
        display: none;
    }

    /* Desktop Collapsed Sidebar */
    @media (min-width: 993px) {
        .sidebar-brand-header {
            display: none !important;
        }
        .sidebar {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar.collapsed,
        body.sidebar-collapsed .sidebar {
            transform: translateX(-260px);
        }
        body.sidebar-collapsed .top-header,
        .sidebar.collapsed ~ .top-header,
        .sidebar.collapsed ~ * .top-header {
            left: 0 !important;
            width: 100% !important;
        }
        body.sidebar-collapsed .main-wrapper,
        body.sidebar-collapsed .main-content,
        body.sidebar-collapsed .main-content-wrapper,
        body.sidebar-collapsed .main-content-wrap,
        .sidebar.collapsed ~ .main-wrapper,
        .sidebar.collapsed ~ .main-content,
        .sidebar.collapsed ~ .main-content-wrapper,
        .sidebar.collapsed ~ .main-content-wrap {
            margin-left: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        body.sidebar-collapsed .header-sidebar-toggle-wrap {
            display: flex !important;
        }
    }

    /* Comprehensive Mobile Responsive Styles (Tablet & Mobile Breakpoints) */
    @media (max-width: 992px) {
        .top-header {
            left: 0 !important;
            width: 100% !important;
        }
        .header-sidebar-toggle-wrap {
            display: flex !important;
        }
        body.sidebar-open-mobile {
            overflow: hidden !important;
            touch-action: none;
        }
        .sidebar {
            left: -290px;
            width: 280px;
            max-width: 85vw;
            top: 0 !important;
            bottom: 0;
            height: 100vh;
            height: 100dvh;
            position: fixed;
            z-index: 1050 !important;
            box-shadow: 4px 0 30px rgba(15, 23, 42, 0.25);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 16px 14px;
        }
        .sidebar.mobile-open {
            left: 0 !important;
        }
        .sidebar-brand-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 12px;
            margin-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .sidebar-edge-toggle-btn {
            display: none !important;
        }
        .sidebar-brand-header .mobile-sidebar-close-btn {
            display: flex !important;
        }
        .mobile-sidebar-close-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.2s;
        }
        .mobile-sidebar-close-btn:hover {
            background: #fee2e2;
            color: #dc2626;
            border-color: #fca5a5;
        }

        .top-header-center {
            display: flex !important;
            position: static !important;
            transform: none !important;
            flex: 1 1 0% !important;
            min-width: 0 !important;
            max-width: none !important;
            pointer-events: auto !important;
            align-items: center !important;
            justify-content: flex-start !important;
            padding: 0 8px !important;
            margin: 0 !important;
            overflow: hidden !important;
        }
        .header-center-title {
            font-size: 17px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            display: block !important;
            max-width: 100% !important;
            line-height: 1.2 !important;
            letter-spacing: -0.2px !important;
        }
        .main-wrapper,
        .main-content,
        .main-content-wrapper,
        .main-content-wrap {
            margin-left: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .content-container,
        .content-body {
            padding: 20px 16px !important;
        }
    }

    @media (max-width: 768px) {
        .desktop-only-icon {
            display: none !important;
        }
        .top-header {
            padding: 0 14px 0 10px !important;
            gap: 6px !important;
            box-sizing: border-box;
            width: 100%;
            max-width: 100vw;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
        }
        .top-header-left {
            gap: 6px !important;
            min-width: 0 !important;
            flex-shrink: 0 !important;
        }
        .header-brand {
            display: none !important;
        }
        .top-header-center {
            display: flex !important;
            position: static !important;
            transform: none !important;
            flex: 1 1 0% !important;
            min-width: 0 !important;
            max-width: none !important;
            pointer-events: auto !important;
            align-items: center !important;
            justify-content: flex-start !important;
            padding: 0 6px !important;
            margin: 0 !important;
            overflow: hidden !important;
        }
        .header-center-title {
            font-size: 14.5px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            display: block !important;
            max-width: 100% !important;
            line-height: 1.2 !important;
            padding: 5px 12px !important;
        }
        .header-sidebar-toggle-btn {
            width: 34px !important;
            height: 34px !important;
            font-size: 14.5px !important;
        }
        .top-header-right {
            gap: 6px !important;
            flex-shrink: 0 !important;
            margin-left: auto !important;
            display: flex !important;
            align-items: center !important;
        }
        .top-diamond-group {
            gap: 8px !important;
            flex-shrink: 0 !important;
            padding-right: 4px !important;
        }
        .diamond-btn {
            width: 28px !important;
            height: 28px !important;
            flex-shrink: 0 !important;
        }
        .diamond-btn i {
            font-size: 11.5px !important;
        }
        .branch-switcher-container {
            flex-shrink: 0 !important;
        }
        .branch-switcher-btn {
            padding: 4px 10px !important;
            font-size: 12px !important;
            gap: 6px !important;
            max-width: 160px !important;
            border-radius: 8px !important;
            flex-shrink: 0 !important;
        }
        .branch-btn-label {
            display: inline-flex;
            align-items: center;
            min-width: 0;
            overflow: hidden;
        }
        .branch-prefix {
            display: none !important;
        }
        .branch-current-name {
            max-width: 110px !important;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: inline-block;
            vertical-align: middle;
        }
        .impersonate-text {
            display: none !important;
        }
        .impersonate-return-btn {
            width: 28px !important;
            height: 28px !important;
            padding: 0 !important;
            border-radius: 8px !important;
            font-size: 11px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin-left: 0 !important;
            flex-shrink: 0 !important;
        }
        .content-container,
        .content-body {
            padding: 16px 12px !important;
        }

        /* KPI & Metric Statistics Grids */
        .stats-grid,
        .metrics-grid-4,
        .financial-strip,
        .kpi-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 10px !important;
            margin-bottom: 20px !important;
        }
        .stat-card,
        .metric-card,
        .fin-card {
            padding: 14px 12px !important;
            border-radius: 12px !important;
        }
        .stat-icon,
        .metric-icon-box {
            width: 38px !important;
            height: 38px !important;
            font-size: 16px !important;
            border-radius: 10px !important;
        }
        .stat-value,
        .metric-val {
            font-size: 18px !important;
        }
        .stat-label,
        .metric-card-title {
            font-size: 11px !important;
        }

        /* Multi-column Grid Layouts */
        .grid-col-4,
        .grid-col-3,
        .grid-col-2,
        .action-cards-grid,
        .dash-row-grid,
        .actions-tile-grid,
        .form-row {
            grid-template-columns: 1fr !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 14px !important;
        }

        /* Filter Grids */
        .filter-panel-card {
            padding: 14px 14px !important;
            border-radius: 12px !important;
            margin-bottom: 18px !important;
        }
        .filter-grid {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 10px !important;
        }
        .filter-col-class,
        .filter-col-section,
        .filter-col-keyword,
        .filter-col-actions,
        .filter-item {
            flex: 1 1 100% !important;
            width: 100% !important;
        }
        .filter-col-actions {
            display: flex !important;
            gap: 8px !important;
            margin-top: 4px;
        }
        .filter-col-actions > * {
            flex: 1 !important;
            text-align: center;
            justify-content: center;
        }

        /* Page Headers & Action Bars */
        .page-header-wrap,
        .student-page-header,
        .admission-page-header,
        .students-card-header,
        .panel-header {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 12px !important;
            margin-bottom: 18px !important;
        }
        .page-title,
        .student-page-title,
        .admission-page-title {
            font-size: 18px !important;
        }
        .header-actions,
        .page-actions {
            width: 100% !important;
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
        }
        .header-actions > *,
        .page-actions > * {
            flex: 1 1 auto;
            text-align: center;
            justify-content: center;
        }

        /* Universal Responsive Tables */
        .table-responsive,
        .table-scroll-wrapper,
        .table-container {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
            display: block !important;
            border-radius: 12px;
        }
        table.custom-student-table,
        table.dash-table,
        table.table {
            min-width: 580px;
            font-size: 12.5px !important;
        }
        table th,
        table td {
            padding: 10px 10px !important;
            font-size: 12.5px !important;
        }

        /* Hero Welcome Banner on Dashboard */
        .dash-hero-banner {
            padding: 20px 18px !important;
            border-radius: 14px !important;
            margin-bottom: 18px !important;
        }
        .hero-left h1 {
            font-size: 20px !important;
        }
        .hero-left p {
            font-size: 12.5px !important;
        }
        .hero-content-wrap {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 12px !important;
        }
        .hero-right {
            width: 100% !important;
            justify-content: flex-start !important;
            gap: 8px !important;
        }
        .hero-meta-badge {
            padding: 6px 12px !important;
            border-radius: 10px !important;
            text-align: left !important;
        }

        /* Modals & Dialogs */
        .modal,
        .modal-dialog,
        .modal-content,
        .modal-card,
        .modal-box {
            max-width: 95vw !important;
            width: 95% !important;
            margin: 10px auto !important;
            border-radius: 14px !important;
        }
        .modal-body {
            max-height: calc(85vh - 110px) !important;
            overflow-y: auto !important;
            padding: 14px !important;
        }
        .modal-footer {
            flex-wrap: wrap !important;
            gap: 8px !important;
        }
        .modal-footer > * {
            flex: 1 1 auto;
            text-align: center;
            justify-content: center;
        }

        /* Horizontal Scrollable Tabs */
        .nav-tabs,
        .tabs-nav,
        .nav-pills {
            display: flex !important;
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
            scrollbar-width: none !important;
            padding-bottom: 4px !important;
            gap: 6px !important;
        }
        .nav-tabs::-webkit-scrollbar,
        .tabs-nav::-webkit-scrollbar {
            display: none !important;
        }
        .nav-tabs > *,
        .tabs-nav > * {
            white-space: nowrap !important;
            flex-shrink: 0 !important;
        }

        /* Floating / Sticky Bottom Action Bar */
        .floating-action-bar {
            padding: 10px 14px !important;
            bottom: 10px !important;
            flex-direction: column-reverse !important;
            gap: 8px !important;
            border-radius: 12px !important;
        }
        .floating-action-bar > * {
            width: 100% !important;
            justify-content: center !important;
            text-align: center !important;
            padding: 10px 16px !important;
        }
    }

    @media (max-width: 576px) {
        .top-header {
            padding: 0 12px 0 8px !important;
            gap: 5px !important;
        }
        .top-header-left {
            gap: 5px !important;
            flex-shrink: 0 !important;
        }
        .header-sidebar-toggle-btn {
            width: 30px !important;
            height: 30px !important;
            font-size: 13.5px !important;
            border-radius: 8px !important;
        }
        .top-header-center {
            display: flex !important;
            position: static !important;
            transform: none !important;
            flex: 1 1 0% !important;
            min-width: 0 !important;
            padding: 0 4px !important;
            margin: 0 !important;
            overflow: hidden !important;
        }
        .header-center-title {
            font-size: 12.5px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            display: block !important;
            max-width: 100% !important;
            padding: 4px 8px !important;
        }
        .top-diamond-group {
            gap: 6px !important;
            padding-right: 4px !important;
        }
        .diamond-btn {
            width: 28px !important;
            height: 28px !important;
        }
        .diamond-btn i {
            font-size: 11.5px !important;
        }
        .top-header-right {
            gap: 6px !important;
            flex-shrink: 0 !important;
        }
        .branch-switcher-btn {
            padding: 4px 7px !important;
            font-size: 11px !important;
            gap: 4px !important;
            max-width: 125px !important;
            border-radius: 8px !important;
        }
        .branch-icon {
            font-size: 10.5px !important;
        }
        .branch-current-name {
            max-width: 75px !important;
            font-size: 11px !important;
        }
        .branch-arrow {
            font-size: 8px !important;
        }
        .branch-switcher-menu {
            width: 260px !important;
            max-width: calc(100vw - 20px) !important;
            right: 0 !important;
            left: auto !important;
        }
        .impersonate-return-btn {
            width: 28px !important;
            height: 28px !important;
            border-radius: 7px !important;
            font-size: 11px !important;
            padding: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        .content-container,
        .content-body {
            padding: 12px 10px !important;
        }
    }

    @media (max-width: 480px) {
        .top-header {
            padding: 0 10px 0 6px !important;
            gap: 4px !important;
        }
        .top-header-left {
            gap: 4px !important;
            flex-shrink: 0 !important;
        }
        .header-sidebar-toggle-btn {
            width: 28px !important;
            height: 28px !important;
            font-size: 12.5px !important;
            border-radius: 7px !important;
        }
        .top-header-center {
            padding: 0 3px !important;
        }
        .header-center-title {
            font-size: 11.5px !important;
            padding: 3px 6px !important;
        }
        .top-diamond-group {
            gap: 5px !important;
            padding-right: 3px !important;
        }
        .diamond-btn {
            width: 26px !important;
            height: 26px !important;
        }
        .diamond-btn i {
            font-size: 11px !important;
        }
        .top-header-right {
            gap: 5px !important;
        }
        .branch-switcher-btn {
            padding: 3px 6px !important;
            max-width: 105px !important;
            font-size: 10.5px !important;
            gap: 3px !important;
            border-radius: 7px !important;
        }
        .branch-icon {
            font-size: 9.5px !important;
        }
        .branch-current-name {
            max-width: 60px !important;
            font-size: 10.5px !important;
        }
        .branch-arrow {
            font-size: 7.5px !important;
        }
        .impersonate-text {
            display: none !important;
        }
        .impersonate-return-btn {
            width: 26px !important;
            height: 26px !important;
            font-size: 10.5px !important;
            border-radius: 6px !important;
            padding: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        .stats-grid,
        .metrics-grid-4,
        .financial-strip {
            grid-template-columns: 1fr 1fr !important;
            gap: 8px !important;
        }
        .stat-card {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 8px !important;
            padding: 10px 10px !important;
        }
        .stat-icon,
        .metric-icon-box {
            width: 32px !important;
            height: 32px !important;
            font-size: 13px !important;
            border-radius: 8px !important;
        }
        .stat-value,
        .metric-val {
            font-size: 16px !important;
        }
        .stat-label,
        .metric-card-title {
            font-size: 10.5px !important;
        }
        .page-title,
        .student-page-title,
        .admission-page-title {
            font-size: 17px !important;
        }
    }

    @media (max-width: 380px) {
        .top-header {
            padding: 0 8px 0 5px !important;
            gap: 3px !important;
        }
        .top-header-left {
            gap: 3px !important;
        }
        .header-center-title {
            font-size: 10.5px !important;
        }
        .top-diamond-group {
            gap: 4px !important;
            padding-right: 3px !important;
        }
        .diamond-btn {
            width: 24px !important;
            height: 24px !important;
        }
        .diamond-btn i {
            font-size: 10px !important;
        }
        .top-header-right {
            gap: 4px !important;
        }
        .branch-switcher-btn {
            padding: 2.5px 5px !important;
            max-width: 90px !important;
            font-size: 9.5px !important;
            gap: 2.5px !important;
        }
        .branch-icon {
            font-size: 9px !important;
        }
        .branch-current-name {
            max-width: 50px !important;
            font-size: 9.5px !important;
        }
        .branch-arrow {
            font-size: 7px !important;
        }
        .impersonate-return-btn {
            width: 24px !important;
            height: 24px !important;
            font-size: 10px !important;
            border-radius: 5px !important;
        }
    }

    @media print {
        @page {
            size: A4;
            margin: 10mm;
        }

        html, body {
            background: #ffffff !important;
            color: #000000 !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            overflow: visible !important;
            -webkit-print-color-adjust: economy;
            print-color-adjust: economy;
        }

        /* Hide all dashboard chrome, headers, sidebars, footers, filters, KPIs, buttons & modals */
        .top-header,
        header,
        .sidebar,
        #sidebar,
        .sidebar-overlay,
        .mobile-menu-toggle,
        .bottom-nav,
        .app-footer,
        footer,
        .impersonate-badge,
        .header-actions,
        .page-header-actions,
        .page-subtitle,
        .btn-top-add,
        .btn-action-outline,
        .btn-print-primary,
        .btn-filter,
        .btn-filter-submit,
        .btn-reset,
        .btn-reset-link,
        .btn-add-subject,
        .btn-schedule-link,
        .btn-list-option,
        .filter-panel,
        .filter-panel-card,
        .filter-toolbar-wrap,
        .header-filter-tools,
        .search-box-wrap,
        .search-box-custom,
        .uni-list-toolbar,
        .uni-pager-bar,
        .uni-cb-cell,
        .stats-grid,
        .kpi-row,
        .kpi-grid,
        .breadcrumb,
        .alert,
        .no-print,
        .action-btn-group,
        .action-btn,
        .act-btn,
        .btn-subject-edit,
        .btn-subject-delete,
        .btn-edit,
        .btn-delete,
        .modal-overlay,
        .custom-modal-backdrop,
        .doc-modal-overlay,
        #toast-container,
        .swal2-container,
        input[type="checkbox"],
        [data-print-hide-col="1"] {
            display: none !important;
        }

        /* Full-width clean layout */
        .app-layout,
        .main-wrapper,
        .main-content-wrapper,
        .content-container,
        .page-content {
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            min-height: 0 !important;
            position: static !important;
            left: 0 !important;
            top: 0 !important;
            background: #ffffff !important;
            box-shadow: none !important;
            border: none !important;
        }

        .page-header-wrap {
            display: block !important;
            margin: 0 0 10px 0 !important;
            padding: 0 0 6px 0 !important;
            border-bottom: 1.5px solid #000000 !important;
        }

        .page-title {
            font-size: 16px !important;
            font-weight: 800 !important;
            color: #000000 !important;
            margin: 0 !important;
            gap: 0 !important;
        }

        .page-title i,
        .page-title span:has(> i),
        .card-header-clean i,
        .card-header-bar i,
        .student-avatar,
        .exam-badge-icon,
        .subject-badge-icon,
        .stat-icon,
        .kpi-icon-wrap {
            display: none !important;
        }

        /* Strip decorative cards, shadows, gradients & rounded corners */
        .dashboard-card,
        .card-main,
        .content-card,
        .card,
        .table-card {
            background: #ffffff !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            margin: 0 0 12px 0 !important;
            padding: 0 !important;
            overflow: visible !important;
        }

        .card-header-clean,
        .card-header-bar,
        .content-card-header {
            background: #ffffff !important;
            border: none !important;
            padding: 4px 0 6px 0 !important;
            margin: 0 !important;
            box-shadow: none !important;
        }

        .card-header-clean h3,
        .card-header-bar h2,
        .card-header-title,
        h1, h2, h3, h4 {
            color: #000000 !important;
            background: none !important;
            page-break-after: avoid !important;
            break-after: avoid !important;
        }

        /* Flatten badges/pills/chips into clean plain text */
        [class*="badge"],
        [class*="-pill"],
        [class*="-chip"],
        .code-tag,
        .merit-badge,
        .grade-badge,
        .type-badge,
        .class-pill,
        .term-pill,
        .session-pill {
            background: transparent !important;
            background-image: none !important;
            border: none !important;
            box-shadow: none !important;
            color: #000000 !important;
            padding: 0 !important;
            margin: 0 !important;
            font-weight: 600 !important;
            font-size: inherit !important;
        }

        /* Expand scrollable table containers */
        .table-responsive,
        .uni-table-scroll,
        div[style*="overflow-x"],
        div[style*="overflow:auto"] {
            overflow: visible !important;
            max-height: none !important;
            width: 100% !important;
        }

        /* Crisp black-and-white bordered grid tables (ছক কাটা আকারে) */
        table {
            width: 100% !important;
            border-collapse: collapse !important;
            border-spacing: 0 !important;
            background: #ffffff !important;
            color: #000000 !important;
            font-size: 11px !important;
            margin: 0 !important;
            box-shadow: none !important;
        }

        table thead {
            display: table-header-group !important;
        }

        table tr {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            background: #ffffff !important;
        }

        table th,
        table td {
            border: 1px solid #000000 !important;
            padding: 5px 7px !important;
            background: #ffffff !important;
            background-image: none !important;
            color: #000000 !important;
            box-shadow: none !important;
            text-shadow: none !important;
            vertical-align: middle !important;
            font-size: 11px !important;
            line-height: 1.35 !important;
        }

        table thead th {
            background: #f2f2f2 !important;
            font-weight: 700 !important;
            text-transform: none !important;
            letter-spacing: 0 !important;
            color: #000000 !important;
        }

        /* Hide buttons & forms inside table cells while keeping plain text values */
        table td button,
        table td form,
        table td a.act-btn,
        table td a.action-btn {
            display: none !important;
        }

        table td input[type="number"],
        table td input[type="text"],
        table td select {
            border: none !important;
            background: transparent !important;
            padding: 0 !important;
            color: #000000 !important;
            font-size: 11px !important;
            box-shadow: none !important;
            appearance: none !important;
            -webkit-appearance: none !important;
        }

        /* Remove shadows/backgrounds from any remaining non-table wrappers */
        .main-wrapper *,
        .main-content-wrapper * {
            box-shadow: none !important;
            text-shadow: none !important;
        }
    }

</style>
<script>
    (function() {
        function markPrintHiddenColumns() {
            document.querySelectorAll('table').forEach(function(tbl) {
                var ths = tbl.querySelectorAll('thead tr th');
                if (!ths.length) return;
                var hideIdx = [];
                ths.forEach(function(th, idx) {
                    var txt = (th.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
                    var hasCb = !!th.querySelector('input[type="checkbox"]');
                    if (hasCb || txt === 'action' || txt === 'actions' || txt === 'order') {
                        th.setAttribute('data-print-hide-col', '1');
                        hideIdx.push(idx);
                    }
                });
                if (!hideIdx.length) return;
                tbl.querySelectorAll('tbody tr').forEach(function(tr) {
                    var cells = tr.children;
                    hideIdx.forEach(function(ci) {
                        if (cells[ci] && !cells[ci].hasAttribute('colspan')) {
                            cells[ci].setAttribute('data-print-hide-col', '1');
                        }
                    });
                });
            });
        }
        function clearPrintHiddenColumns() {
            document.querySelectorAll('[data-print-hide-col="1"]').forEach(function(el) {
                el.removeAttribute('data-print-hide-col');
            });
        }
        window.addEventListener('beforeprint', markPrintHiddenColumns);
        window.addEventListener('afterprint', clearPrintHiddenColumns);
    })();
</script>

