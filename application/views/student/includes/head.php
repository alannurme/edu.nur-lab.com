<?php
$inst_name = !empty($institution->school_name) ? $institution->school_name : 'Institution Portal';
$inst_favicon = !empty($institution->favicon) ? $institution->favicon : '';
$current_title = isset($page_title) ? $page_title . ' | Student Portal' : 'Student Portal | ' . $inst_name;
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($current_title); ?></title>

<?php if (!empty($inst_favicon) && file_exists(FCPATH . 'uploads/' . $inst_favicon)): ?>
    <link rel="shortcut icon" href="<?php echo base_url('uploads/' . $inst_favicon); ?>" type="image/x-icon">
<?php endif; ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Bengali:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
        --sidebar-width: 250px;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', 'Noto Serif Bengali', sans-serif; }
    html, body { background-color: var(--bg-main) !important; color: var(--text-main); min-height: 100vh; margin: 0; padding: 0; }
    
    .top-header {
        height: 60px;
        background: #ffffff;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 100;
    }

    .main-sidebar {
        width: var(--sidebar-width);
        position: fixed;
        top: 60px;
        bottom: 0;
        left: 0;
        background: #ffffff;
        border-right: 1px solid var(--border-color);
        overflow-y: auto;
        z-index: 90;
        padding: 16px 10px;
    }

    .main-wrapper {
        margin-left: var(--sidebar-width);
        padding-top: 60px;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .content-container {
        padding: 24px;
        flex-grow: 1;
    }

    @media (max-width: 768px) {
        .main-sidebar { left: -100%; transition: left 0.3s ease; }
        .main-sidebar.show { left: 0; }
        .main-wrapper { margin-left: 0; }
    }

    /* Common Card Styles */
    .portal-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        padding: 22px;
        margin-bottom: 24px;
    }

    .portal-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    .portal-card-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--secondary);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Menu Link */
    .student-menu-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        color: #475569;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
        border-radius: 10px;
        margin-bottom: 4px;
        transition: all 0.2s ease;
    }

    .student-menu-link:hover, .student-menu-link.active {
        background: #eff6ff;
        color: #2563eb;
    }

    .student-menu-link i {
        font-size: 15px;
        width: 18px;
        text-align: center;
    }

    .student-menu-link.active i {
        color: #2563eb;
    }
</style>
