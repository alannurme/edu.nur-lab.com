<?php
// Retrieve site settings dynamically from database if not present
if (!isset($site_settings) || empty($site_settings)) {
    $site_settings = $this->db->get_where('site_settings', array('id' => 1))->row();
}
$site_name = (!empty($site_settings) && !empty($site_settings->site_name)) ? $site_settings->site_name : 'EDU NUR-LAB';
$site_favicon = (!empty($site_settings) && !empty($site_settings->favicon)) ? $site_settings->favicon : '';
$current_title = isset($page_title) ? $page_title . ' | ' . $site_name : $site_name;
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($current_title); ?></title>

<?php if (!empty($site_favicon) && file_exists(FCPATH . 'uploads/' . $site_favicon)): ?>
    <link rel="shortcut icon" href="<?php echo base_url('uploads/' . $site_favicon); ?>" type="image/x-icon">
    <link rel="icon" href="<?php echo base_url('uploads/' . $site_favicon); ?>">
<?php endif; ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Bengali:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    :root {
        --primary: #2563eb;
        --secondary: #0f172a;
        --bg-main: #f8fafc;
        --card-bg: #ffffff;
        --border-color: #e2e8f0;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --sidebar-width: 260px;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', 'Noto Serif Bengali', serif, sans-serif; }
    html, body { background-color: var(--bg-main) !important; color: var(--text-main); min-height: 100vh; margin: 0; padding: 0; }
    body { display: flex; }

    .sidebar { width: var(--sidebar-width); background: #ffffff; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; position: fixed; top: 60px; bottom: 0; left: 0; z-index: 100; padding: 16px; }
    .main-wrapper,
    .main-content { margin-left: var(--sidebar-width); margin-top: 60px; flex: 1; display: flex; flex-direction: column; min-height: calc(100vh - 60px); width: calc(100% - var(--sidebar-width)); }
    .top-header { height: 60px; background: linear-gradient(90deg, #a5f3fc 0%, #e0f2fe 15%, #ffffff 40%, #ffffff 100%); border-bottom: 1px solid #cbd5e1; display: flex; align-items: center; justify-content: space-between; padding: 0 20px; position: fixed; top: 0; left: 0; right: 0; width: 100%; z-index: 110; }

    .top-header-left { display: flex; align-items: center; gap: 16px; }
    .header-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
    .header-brand-badge { width: 38px; height: 38px; background: linear-gradient(135deg, #dc2626, #991b1b); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 20px; font-weight: 800; box-shadow: 0 3px 8px rgba(220, 38, 38, 0.3); }
    .header-brand-text { display: flex; flex-direction: column; }
    .header-brand-text .sub { font-size: 9px; font-weight: 800; color: #b91c1c; letter-spacing: 0.8px; text-transform: uppercase; }
    .header-brand-text .main { font-size: 19px; font-weight: 900; color: #991b1b; line-height: 1; font-family: 'Times New Roman', serif; letter-spacing: 0.5px; }
    .top-diamond-group { display: flex; align-items: center; gap: 10px; }
    .diamond-btn { width: 32px; height: 32px; background: #ffffff; border: 1px solid #cbd5e1; transform: rotate(45deg); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; box-shadow: 0 2px 5px rgba(0,0,0,0.04); text-decoration: none; }
    .diamond-btn i { transform: rotate(-45deg); font-size: 13px; color: #475569; }
    .diamond-btn:hover { border-color: #2563eb; background: #eff6ff; }
    .diamond-btn:hover i { color: #2563eb; }
    .header-search-bar { position: relative; margin-left: 10px; }
    .header-search-bar input { width: 220px; height: 32px; padding: 4px 30px 4px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 13px; outline: none; background: #ffffff; }
    .header-search-bar input:focus { border-color: #2563eb; box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1); }
    .header-search-bar i { position: absolute; right: 10px; top: 9px; font-size: 12px; color: #94a3b8; }
    .header-divider { width: 1px; height: 24px; background-color: #cbd5e1; margin: 0 4px; }

    /* Sidebar Navigation Component CSS */
    .sidebar-search { position: relative; margin-bottom: 16px; }
    .sidebar-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; }
    .sidebar-search input { width: 100%; padding: 8px 12px 8px 34px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; outline: none; color: #1e293b; }

    .menu-list { list-style: none; flex: 1; overflow-y: auto; }
    .menu-item { margin-bottom: 2px; }
    .menu-link { display: flex; align-items: center; justify-content: space-between; padding: 10px 12px; color: #475569; text-decoration: none; font-size: 14px; font-weight: 600; border-radius: 8px; transition: all 0.15s; }
    .menu-link:hover, .menu-item.active .menu-link { background: #f1f5f9; color: #0f172a; }
    .menu-link-left { display: flex; align-items: center; gap: 10px; }
    .menu-link-left i { font-size: 15px; width: 18px; color: #64748b; }
    .menu-item.active .menu-link-left i { color: #0f172a; }

    .submenu { list-style: none; padding-left: 28px; display: none; margin-top: 4px; margin-bottom: 6px; }
    .menu-item.open .submenu { display: block; }
    .submenu-link { display: flex; align-items: center; padding: 8px 10px; color: #64748b; font-size: 13px; font-weight: 600; text-decoration: none; border-radius: 6px; transition: all 0.15s; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .submenu-link:hover, .submenu-link.active { color: #2563eb; background: #eff6ff; }

    .sidebar-user { display: flex; align-items: center; justify-content: space-between; padding: 8px 10px; border-radius: 10px; background: #f8fafc; border: 1px solid #e2e8f0; position: relative; cursor: pointer; }
    .sidebar-user:hover { background: #f1f5f9; }
    .user-left { display: flex; align-items: center; gap: 10px; }
    .user-left img { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; }
    .user-left-info h5 { font-size: 13px; font-weight: 700; color: #0f172a; }
    .user-left-info p { font-size: 11px; color: #64748b; }

    .user-popup-menu { position: absolute; bottom: 54px; left: 0; right: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); padding: 8px; display: none; z-index: 200; }
    .user-popup-menu.show { display: block; }
    .popup-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; color: #334155; font-size: 13px; font-weight: 600; text-decoration: none; border-radius: 8px; transition: background 0.15s; }
    .popup-item:hover { background: #f1f5f9; color: #0f172a; }
    .popup-item.logout { color: #dc2626; }
    .popup-item.logout:hover { background: #fef2f2; }
    .popup-divider { height: 1px; background: #e2e8f0; margin: 6px 0; }

    .content-container { padding: 32px; flex: 1; }
    .admin-footer { padding: 20px 32px; background: #ffffff; border-top: 1px solid #e2e8f0; text-align: center; font-size: 13px; color: #64748b; }

    /* Desktop Collapsed Sidebar Styles */
    @media (min-width: 993px) {
        .sidebar {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar.collapsed {
            transform: translateX(-260px);
        }
        .sidebar.collapsed ~ .main-wrapper,
        .sidebar.collapsed ~ .main-content,
        body.sidebar-collapsed .main-wrapper,
        body.sidebar-collapsed .main-content {
            margin-left: 0 !important;
            width: 100% !important;
        }
    }

    /* Mobile Responsive CSS Breakpoints */
    @media (max-width: 992px) {
        .sidebar {
            left: -260px;
            transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            z-index: 1000 !important;
        }
        .sidebar.mobile-open {
            left: 0 !important;
        }
        .main-wrapper,
        .main-content {
            margin-left: 0 !important;
            width: 100% !important;
        }
        .content-container {
            padding: 20px !important;
        }
        .header-search-bar input {
            width: 140px;
        }
    }

    @media (max-width: 768px) {
        .desktop-only-icon {
            display: none !important;
        }
    }

    @media (max-width: 576px) {
        .header-brand-text {
            display: none;
        }
        .header-search-bar {
            display: none;
        }
        .top-header {
            padding: 0 10px;
        }
        .top-header-left {
            gap: 6px;
        }
        .top-diamond-group {
            gap: 4px;
        }
        .diamond-btn {
            width: 28px;
            height: 28px;
        }
        .diamond-btn i {
            font-size: 11px;
        }
        .content-container {
            padding: 14px !important;
        }
    }

    /* Pulse Type Preloader Styles */
    #page-preloader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #ffffff;
        z-index: 999999;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transition: opacity 0.35s ease, visibility 0.35s ease;
    }
    #page-preloader.fade-out {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }
    .pulse-preloader-box {
        position: relative;
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .pulse-ring {
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: rgba(37, 99, 235, 0.2);
        animation: pulseEffect 1.6s cubic-bezier(0.24, 0, 0.38, 1) infinite;
    }
    .pulse-ring:nth-child(2) {
        animation-delay: 0.4s;
        background: rgba(37, 99, 235, 0.15);
    }
    .pulse-ring:nth-child(3) {
        animation-delay: 0.8s;
        background: rgba(37, 99, 235, 0.1);
    }
    .pulse-center-dot {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 18px;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        z-index: 2;
        animation: pulseHeartbeat 1.6s ease-in-out infinite;
    }
    .pulse-preloader-text {
        margin-top: 18px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        animation: pulseText 1.6s ease-in-out infinite;
    }
    @keyframes pulseEffect {
        0% { transform: scale(0.6); opacity: 0.9; }
        100% { transform: scale(1.6); opacity: 0; }
    }
    @keyframes pulseHeartbeat {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.08); }
    }
    @keyframes pulseText {
        0%, 100% { opacity: 0.6; }
        50% { opacity: 1; }
    }
</style>

<div id="page-preloader">
    <div class="pulse-preloader-box">
        <div class="pulse-ring"></div>
        <div class="pulse-ring"></div>
        <div class="pulse-ring"></div>
        <div class="pulse-center-dot">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
    </div>
    <div class="pulse-preloader-text"><?php echo htmlspecialchars($site_name); ?></div>
</div>

<script>
    (function() {
        function removePreloader() {
            var loader = document.getElementById('page-preloader');
            if (loader && !loader.classList.contains('fade-out')) {
                loader.classList.add('fade-out');
                setTimeout(function() {
                    if (loader.parentNode) {
                        loader.parentNode.removeChild(loader);
                    }
                }, 400);
            }
        }
        window.addEventListener('load', removePreloader);
        setTimeout(removePreloader, 1500); // safety fallback
    })();
</script>
