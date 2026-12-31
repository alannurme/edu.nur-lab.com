<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo html_escape($title); ?></title>

    <!-- Google Fonts & Font Awesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php
    if (!function_exists('get_inst_img')) {
        function get_inst_img($path) {
            if (empty($path)) return '';
            if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) return $path;
            return base_url('uploads/' . ltrim($path, '/'));
        }
    }

    $theme_primary = !empty($frontend_settings->primary_color) ? $frontend_settings->primary_color : '#dc2626';

    // Automatic SEO for every institution
    $seo_inst_name = trim((string)($institution->school_name ?? $title ?? 'Institution'));
    $seo_branch    = trim((string)($institution->branch_name ?? ''));
    $seo_address   = trim((string)($institution->address ?? ''));
    $seo_phone     = trim((string)($institution->phone ?? ''));
    $seo_email     = trim((string)($institution->email ?? ''));
    $seo_full_title = $seo_inst_name . ($seo_branch !== '' ? ' - ' . $seo_branch : '') . ' | Official Website';
    $seo_desc = trim((string)($frontend_settings->about_text ?? ''));
    if ($seo_desc === '') {
        $seo_desc = $seo_inst_name . ($seo_branch !== '' ? ' (' . $seo_branch . ')' : '') . ' — Official school website, admission portal, notice board, exam results, and online student services' . ($seo_address !== '' ? ' in ' . $seo_address : '') . '.';
    } else {
        $seo_desc = mb_substr(trim(strip_tags($seo_desc)), 0, 160);
    }
    $seo_keywords = implode(', ', array_filter(array($seo_inst_name, $seo_branch, $seo_address, 'school', 'admission', 'notice board', 'result', 'education portal')));
    $seo_canonical = !empty($institution->custom_domain)
        ? 'https://' . rtrim(preg_replace('#^https?://#i', '', trim((string)$institution->custom_domain)), '/') . '/'
        : (!empty($institution->alias_url) ? site_url(ltrim((string)$institution->alias_url, '/')) : current_url());
    $seo_og_img = !empty($institution->logo)
        ? get_inst_img($institution->logo)
        : (!empty($sliders[0]->image) ? get_inst_img($sliders[0]->image) : base_url('uploads/hero_banner.jpg'));
    $seo_schema = array(
        '@context' => 'https://schema.org',
        '@type'    => 'EducationalOrganization',
        'name'     => $seo_inst_name,
        'url'      => $seo_canonical,
        'description' => $seo_desc
    );
    if ($seo_og_img !== '') { $seo_schema['logo'] = $seo_og_img; }
    if ($seo_phone !== '') { $seo_schema['telephone'] = $seo_phone; }
    if ($seo_email !== '') { $seo_schema['email'] = $seo_email; }
    if ($seo_address !== '') { $seo_schema['address'] = array('@type' => 'PostalAddress', 'streetAddress' => $seo_address); }
    $ga_id    = trim((string)($integrations['seo_google_analytics'] ?? ''));
    $gsc_code = trim((string)($integrations['seo_search_console'] ?? ''));
    $bing_code = trim((string)($integrations['seo_bing_webmaster'] ?? ''));
    ?>
    <meta name="description" content="<?php echo html_escape($seo_desc); ?>">
    <meta name="keywords" content="<?php echo html_escape($seo_keywords); ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo html_escape($seo_canonical); ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo html_escape($seo_full_title); ?>">
    <meta property="og:description" content="<?php echo html_escape($seo_desc); ?>">
    <meta property="og:url" content="<?php echo html_escape($seo_canonical); ?>">
    <meta property="og:image" content="<?php echo html_escape($seo_og_img); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo html_escape($seo_full_title); ?>">
    <meta name="twitter:description" content="<?php echo html_escape($seo_desc); ?>">
    <meta name="twitter:image" content="<?php echo html_escape($seo_og_img); ?>">
    <?php if ($gsc_code !== ''): ?><meta name="google-site-verification" content="<?php echo html_escape($gsc_code); ?>"><?php endif; ?>
    <?php if ($bing_code !== ''): ?><meta name="msvalidate.01" content="<?php echo html_escape($bing_code); ?>"><?php endif; ?>
    <script type="application/ld+json"><?php echo json_encode($seo_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
    <?php if ($ga_id !== ''): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo html_escape($ga_id); ?>"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?php echo html_escape($ga_id); ?>');</script>
    <?php endif; ?>

    <style>
        :root {
            --primary: <?php echo html_escape($theme_primary); ?>;
            --primary-hover: #b91c1c;
            --secondary: #0f172a;
            --dark-footer: #0b1a2d;
            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
            --bg-alt: #eff4f9;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --radius-xl: 18px;
            --radius-lg: 14px;
            --radius-md: 10px;
        }

        html { scroll-behavior: smooth; }
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: var(--text-body);
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
            color: var(--text-heading);
            letter-spacing: -0.02em;
        }

        .container {
            max-width: 1540px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* Navbar Header */
        .header-navbar {
            background: #ffffff;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid var(--border-color);
        }

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 84px;
            gap: 20px;
        }

        .brand-logo-link {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            flex-shrink: 0;
            max-width: 280px;
        }

        .brand-logo-img {
            max-height: 52px;
            max-width: 210px;
            object-fit: contain;
        }

        .brand-logo-fallback {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), #991b1b);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 20px;
            font-family: 'Outfit', sans-serif;
            flex-shrink: 0;
        }

        .brand-titles h1 {
            font-size: 17px;
            font-weight: 900;
            color: var(--text-heading);
            line-height: 1.1;
            text-transform: uppercase;
            letter-spacing: -0.3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
        }

        .brand-titles span {
            font-size: 11.5px;
            color: var(--text-muted);
            font-weight: 700;
            letter-spacing: 0.5px;
            display: block;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
        }

        .nav-menu-links {
            display: flex;
            align-items: center;
            gap: 22px;
            list-style: none;
            flex-shrink: 1;
            margin: 0;
            padding: 0;
        }

        .nav-menu-links li {
            white-space: nowrap;
            flex-shrink: 0;
        }

        .nav-menu-links a {
            color: var(--text-heading);
            font-weight: 700;
            font-size: 14.5px;
            text-decoration: none;
            transition: color 0.2s ease;
            white-space: nowrap;
        }

        .nav-menu-links a:hover,
        .nav-menu-links a.active {
            color: var(--primary);
        }

        .nav-buttons-group {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .btn-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 22px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
        }

        .btn-apply-now {
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
        }

        .btn-apply-now:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            color: #ffffff;
        }

        .btn-student-login {
            background: #0f172a;
            color: #ffffff;
        }

        .btn-student-login:hover {
            background: #1e293b;
            transform: translateY(-1px);
            color: #ffffff;
        }

        /* Hero Slider Section - Pure Clean Modern Gradient (No Image) */
        .hero-banner-wrap {
            position: relative;
            background: linear-gradient(135deg, #0b1528 0%, #112240 50%, #0f172a 100%);
            overflow: hidden;
            min-height: 480px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Subtle animated background shapes */
        .hero-banner-wrap::before {
            content: '';
            position: absolute;
            top: -120px;
            right: -80px;
            width: 480px;
            height: 480px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(220, 38, 38, 0.18) 0%, transparent 70%);
            pointer-events: none;
            z-index: 1;
        }

        .hero-banner-wrap::after {
            content: '';
            position: absolute;
            bottom: -150px;
            left: -100px;
            width: 520px;
            height: 520px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.12) 0%, transparent 70%);
            pointer-events: none;
            z-index: 1;
        }

        .hero-slide-item {
            position: relative;
            width: 100%;
            min-height: 480px;
            display: none;
            z-index: 2;
        }

        .hero-slide-item.active {
            display: flex;
            align-items: center;
            animation: fadeIn 0.45s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-slide-content {
            width: 100%;
            padding: 70px 0;
            color: #ffffff;
            position: relative;
            z-index: 5;
        }

        .hero-content-inner {
            max-width: 860px;
        }

        .hero-badge-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #fca5a5;
            font-size: 12.5px;
            font-weight: 800;
            padding: 6px 16px;
            border-radius: 20px;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .hero-slide-title {
            font-size: 46px;
            font-weight: 900;
            color: #ffffff;
            line-height: 1.22;
            margin-bottom: 18px;
            letter-spacing: -0.5px;
        }

        .hero-slide-subtitle {
            font-size: 18px;
            color: #cbd5e1;
            font-weight: 500;
            margin-bottom: 32px;
            line-height: 1.7;
            max-width: 780px;
        }

        .hero-slide-ctas {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn-hero-learn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: #ffffff;
            backdrop-filter: blur(10px);
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14.5px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-hero-learn:hover {
            background: #ffffff;
            color: #0f172a;
        }

        .btn-hero-admission {
            background: var(--primary);
            color: #ffffff;
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14.5px;
            text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.4);
        }

        .btn-hero-admission:hover {
            background: var(--primary-hover);
        }

        .slider-arrow-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: all 0.2s;
            font-size: 16px;
        }

        .slider-arrow-btn:hover {
            background: var(--primary);
            border-color: var(--primary);
        }

        .slider-arrow-btn.prev { left: 24px; }
        .slider-arrow-btn.next { right: 24px; }

        .slider-dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 8px;
            z-index: 10;
        }

        .dot-item {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            transition: all 0.2s;
        }

        .dot-item.active {
            background: var(--primary);
            width: 24px;
            border-radius: 10px;
        }

        /* Latest Notices Ticker Bar (Below Slider) */
        .notices-ticker-bar {
            background: #f1f5f9;
            border-bottom: 1px solid var(--border-color);
            padding: 12px 0;
            display: flex;
            align-items: center;
        }

        .ticker-badge-red {
            background: var(--primary);
            color: #ffffff;
            font-weight: 800;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 11.5px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            flex-shrink: 0;
            margin-right: 20px;
        }

        .ticker-marquee-wrapper {
            flex: 1;
            overflow: hidden;
            white-space: nowrap;
            font-weight: 600;
            color: #334155;
            font-size: 14px;
        }

        /* Section Title Styling - Left Accent Bar (Style 2) */
        .section-block-padding {
            padding: 70px 0;
        }

        .sec-heading-wrapper.header-style-2 {
            text-align: left;
            margin-bottom: 44px;
            padding-left: 20px;
            border-left: 5px solid var(--primary);
            position: relative;
        }

        .sec-heading-wrapper.header-style-2 .sec-badge-pill {
            display: inline-block;
            font-size: 12.5px;
            font-weight: 800;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 4px;
        }

        .sec-heading-wrapper.header-style-2 h2 {
            font-size: 32px;
            font-weight: 900;
            color: var(--text-heading);
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }

        .sec-heading-wrapper.header-style-2 p {
            color: var(--text-muted);
            font-size: 15px;
        }

        /* Facilities Grid */
        .facilities-grid-4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
        }

        .facility-card-item {
            background: #ffffff;
            border-radius: var(--radius-xl);
            border: 1.5px solid var(--border-color);
            padding: 32px 24px;
            text-align: left;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
        }

        .facility-card-item:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.06);
        }

        .facility-icon-outline {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: #fff1f2;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 20px;
            border: 1px solid #fecdd3;
        }

        .facility-card-item h3 {
            font-size: 19px;
            font-weight: 800;
            color: var(--text-heading);
            margin-bottom: 8px;
        }

        .facility-card-item p {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* Welcome / Principal's Message Section */
        .welcome-block-bg {
            background: var(--bg-alt);
            padding: 70px 0;
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .welcome-grid {
            display: grid;
            grid-template-columns: 0.7fr 1.3fr;
            gap: 44px;
            align-items: center;
            background: #ffffff;
            border-radius: var(--radius-xl);
            padding: 40px;
            border: 1px solid var(--border-color);
            box-shadow: 0 8px 20px rgba(0,0,0,0.03);
        }

        .welcome-portrait-img {
            width: 100%;
            max-height: 360px;
            object-fit: cover;
            border-radius: 14px;
            border: 1px solid var(--border-color);
        }

        .welcome-text-content h2 {
            font-size: 30px;
            font-weight: 800;
            color: var(--text-heading);
            margin-bottom: 14px;
        }

        .welcome-text-content p {
            font-size: 15px;
            color: var(--text-body);
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .principal-sign-title {
            font-weight: 800;
            font-size: 15px;
            color: var(--text-heading);
            margin-top: 10px;
        }

        .principal-designation {
            font-size: 13px;
            color: var(--text-muted);
            display: block;
        }

        /* Photo Gallery / Latest Events Grid */
        .events-photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 20px;
        }

        .event-tile-item {
            position: relative;
            border-radius: 14px;
            overflow: hidden;
            height: 220px;
            border: 1px solid var(--border-color);
            cursor: pointer;
            background: #0f172a;
        }

        .event-tile-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease, opacity 0.25s ease;
        }

        .event-tile-item:hover img {
            transform: scale(1.06);
            opacity: 0.88;
        }

        .event-tile-overlay {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(15, 23, 42, 0.9) 100%);
            padding: 16px;
            color: #ffffff;
            font-weight: 700;
            font-size: 14.5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* FAQ Accordion */
        .faq-accordion-box {
            max-width: 880px;
            margin: 0 auto;
        }

        .faq-item {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            margin-bottom: 14px;
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .faq-item.active {
            border-color: var(--primary);
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.08);
        }

        .faq-question {
            padding: 20px 26px;
            font-weight: 800;
            font-size: 17px;
            color: var(--text-heading);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            user-select: none;
        }

        .faq-answer {
            padding: 0 26px 22px;
            color: var(--text-muted);
            font-size: 15px;
            line-height: 1.7;
            display: none;
        }

        /* Footer */
        .main-footer {
            background: var(--dark-footer);
            color: #cbd5e1;
            padding: 60px 0 30px;
            border-top: 1px solid #1e293b;
        }

        .footer-cols {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 44px;
            margin-bottom: 40px;
        }

        .footer-col h4 {
            color: #ffffff;
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .footer-info-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-info-list li {
            font-size: 14px;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-nav-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .footer-nav-list a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }

        .footer-nav-list a:hover {
            color: #ffffff;
        }

        .social-btns {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .social-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s;
        }

        .social-btn:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }

        .footer-bottom-bar {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 24px;
            text-align: center;
            font-size: 13.5px;
            color: #64748b;
        }

        /* Modals */
        .modal-backdrop {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(6px);
            z-index: 99999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .modal-dialog-box {
            background: #ffffff;
            border-radius: var(--radius-xl);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 720px;
            max-height: 88vh;
            overflow-y: auto;
            position: relative;
            padding: 36px;
        }

        .modal-close-btn {
            position: absolute;
            top: 20px; right: 20px;
            border: none;
            background: #f1f5f9;
            width: 38px; height: 38px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 16px;
        }

        .modal-close-btn:hover {
            background: #fee2e2;
            color: #ef4444;
        }

        @media (max-width: 992px) {
            .nav-menu-links { display: none; }
            .hero-slide-title { font-size: 34px; }
            .welcome-grid { grid-template-columns: 1fr; text-align: center; }
            .footer-cols { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- Header Navbar -->
    <header class="header-navbar">
        <div class="container nav-container">
            <a href="<?php echo base_url($institution->alias_url ? $institution->alias_url : ''); ?>" class="brand-logo-link">
                <?php if (!empty($institution->logo)): ?>
                    <img src="<?php echo get_inst_img($institution->logo); ?>" alt="<?php echo html_escape((string)($institution->school_name ?? '')); ?>" class="brand-logo-img">
                <?php else: ?>
                    <div class="brand-logo-fallback">
                        <div class="brand-avatar"><?php echo strtoupper(substr((string)($institution->school_name ?? ''), 0, 1)); ?></div>
                        <div class="brand-titles">
                            <h1><?php echo html_escape((string)($institution->school_name ?? '')); ?></h1>
                            <?php if (!empty($institution->branch_name)): ?>
                                <span><?php echo html_escape((string)($institution->branch_name ?? '')); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </a>

            <?php if (!empty($menus)): ?>
                <ul class="nav-menu-links">
                    <?php foreach ($menus as $idx => $m): ?>
                        <li><a href="<?php echo html_escape((string)($m->link ?? '')); ?>" class="<?php echo ($idx === 0) ? 'active' : ''; ?>"><?php echo html_escape((string)($m->title ?? '')); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <div class="nav-buttons-group">
                <button type="button" onclick="openAdmissionModal()" class="btn-pill btn-apply-now"><?php echo html_escape(!empty($frontend_settings->hero_button_text) ? $frontend_settings->hero_button_text : 'Apply Now'); ?></button>
                <a href="<?php echo site_url('institution/login'); ?>" class="btn-pill btn-student-login">Login</a>
            </div>
        </div>
    </header>

    <?php
    $visible_map = array();
    if (!empty($sections)) {
        foreach ($sections as $s) {
            if ($s->is_visible == 1) {
                $visible_map[] = $s;
            }
        }
    } else {
        $defaults = array(
            'hero' => 'Hero Banner',
            'features' => 'Features & Highlights',
            'about' => 'About Campus Information',
            'services' => 'Campus Digital Services',
            'notice' => 'Notice & Announcements',
            'testimonials' => 'Testimonials & Reviews',
            'faq' => 'Frequently Asked Questions (FAQ)',
            'gallery' => 'Photo Gallery',
            'news' => 'Latest News & Events'
        );
        foreach ($defaults as $k => $t) {
            $visible_map[] = (object) array('section_name' => $k, 'section_title' => $t, 'is_visible' => 1);
        }
    }
    ?>

    <!-- DYNAMIC HOMEPAGE SECTIONS LOOP -->
    <?php foreach ($visible_map as $sec): ?>
        <?php 
        $sec_name  = $sec->section_name;
        $sec_title = !empty($sec->section_title) ? $sec->section_title : '';
        ?>

        <!-- 1. HERO SLIDER BANNER -->
        <?php if ($sec_name === 'hero'): ?>
            <section class="hero-banner-wrap" id="heroSlider">
                <?php if (!empty($sliders)): ?>
                    <?php foreach ($sliders as $idx => $slide): ?>
                        <div class="hero-slide-item <?php echo ($idx === 0) ? 'active' : ''; ?>">
                            <div class="hero-slide-content">
                                <div class="container hero-content-inner">
                                    <div class="hero-badge-tag"><i class="fa-solid fa-graduation-cap"></i> <?php echo html_escape((string)($institution->school_name ?? '')); ?></div>
                                    <h1 class="hero-slide-title"><?php echo html_escape((string)($slide->title ?? '')); ?></h1>
                                    <p class="hero-slide-subtitle"><?php echo html_escape((string)($slide->subtitle ?? '')); ?></p>
                                    <div class="hero-slide-ctas">
                                        <a href="#about-section" class="btn-hero-learn">Learn More</a>
                                        <?php if (!empty($slide->button_text)): ?>
                                            <button type="button" onclick="openAdmissionModal()" class="btn-hero-admission"><?php echo html_escape((string)($slide->button_text ?? '')); ?></button>
                                        <?php else: ?>
                                            <button type="button" onclick="openAdmissionModal()" class="btn-hero-admission">Admission Form</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (count($sliders) > 1): ?>
                        <button type="button" class="slider-arrow-btn prev" onclick="prevSlide()"><i class="fa-solid fa-chevron-left"></i></button>
                        <button type="button" class="slider-arrow-btn next" onclick="nextSlide()"><i class="fa-solid fa-chevron-right"></i></button>
                        <div class="slider-dots">
                            <?php foreach ($sliders as $idx => $s): ?>
                                <span class="dot-item <?php echo ($idx === 0) ? 'active' : ''; ?>" onclick="showSlide(<?php echo $idx; ?>)"></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <!-- Fallback Hero Slide using institution's DB frontend_settings -->
                    <div class="hero-slide-item active">
                        <div class="hero-slide-content">
                            <div class="container hero-content-inner">
                                <div class="hero-badge-tag"><i class="fa-solid fa-graduation-cap"></i> <?php echo html_escape((string)($institution->school_name ?? '')); ?></div>
                                <h1 class="hero-slide-title"><?php echo html_escape(!empty($frontend_settings->hero_title) ? $frontend_settings->hero_title : $institution->school_name); ?></h1>
                                <p class="hero-slide-subtitle"><?php echo html_escape(!empty($frontend_settings->hero_subtitle) ? $frontend_settings->hero_subtitle : 'Empowering students through knowledge, character, and academic excellence.'); ?></p>
                                <div class="hero-slide-ctas">
                                    <a href="#about-section" class="btn-hero-learn">Learn More</a>
                                    <button type="button" onclick="openAdmissionModal()" class="btn-hero-admission"><?php echo html_escape(!empty($frontend_settings->hero_button_text) ? $frontend_settings->hero_button_text : 'Admission Form'); ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

            <!-- LATEST NOTICES TICKER (Below Slider) -->
            <div class="notices-ticker-bar">
                <div class="container" style="display:flex; align-items:center;">
                    <span class="ticker-badge-red">LATEST NOTICES</span>
                    <div class="ticker-marquee-wrapper">
                        <marquee behavior="scroll" direction="left" scrollamount="5">
                            <?php if (!empty($frontend_settings->notice_text)): ?>
                                <?php echo html_escape((string)($frontend_settings->notice_text ?? '')); ?>
                            <?php elseif (!empty($news_list)): ?>
                                <?php 
                                $n_titles = array();
                                foreach (array_slice($news_list, 0, 5) as $nl) {
                                    $n_titles[] = html_escape((string)($nl->title ?? '')) . ' (' . html_escape((string)($nl->publish_date ?? '')) . ')';
                                }
                                echo implode(' &nbsp;|&nbsp; ', $n_titles);
                                ?>
                            <?php else: ?>
                                Welcome to <?php echo html_escape((string)($institution->school_name ?? '')); ?> digital portal &nbsp;|&nbsp; Admission notice and session guidelines published &nbsp;|&nbsp; Check notice board for exam routines
                            <?php endif; ?>
                        </marquee>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- 2. WHY CHOOSE US / FEATURES -->
        <?php if ($sec_name === 'features'): ?>
            <section id="features-section" class="section-block-padding container">
                <div class="facilities-grid-4">
                    <?php if (!empty($features)): ?>
                        <?php foreach ($features as $feat): ?>
                            <div class="facility-card-item">
                                <div class="facility-icon-outline"><i class="<?php echo html_escape($feat->icon ?: 'fa-solid fa-star'); ?>"></i></div>
                                <h3><?php echo html_escape((string)($feat->title ?? '')); ?></h3>
                                <p><?php echo html_escape((string)($feat->description ?? '')); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- 3. WELCOME / ABOUT CAMPUS -->
        <?php if ($sec_name === 'about'): ?>
            <section id="about-section" class="welcome-block-bg">
                <div class="container">
                    <div class="welcome-grid">
                        <div>
                            <?php if (!empty($frontend_settings->about_image)): ?>
                                <img src="<?php echo get_inst_img($frontend_settings->about_image); ?>" class="welcome-portrait-img" alt="About Campus">
                            <?php else: ?>
                                <div class="welcome-portrait-img" style="background:#cbd5e1; height:340px; display:flex; align-items:center; justify-content:center; color:#475569; font-weight:800; font-size:24px;">
                                    <i class="fa-solid fa-school" style="font-size:48px;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="welcome-text-content">
                            <span class="sec-badge-pill" style="display:inline-block; font-size:12px; font-weight:800; color:var(--primary); text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">About Us</span>
                            <h2><?php echo html_escape(!empty($frontend_settings->about_title) ? $frontend_settings->about_title : 'Welcome to ' . $institution->school_name); ?></h2>
                            <p>
                                <?php echo nl2br(html_escape(!empty($frontend_settings->about_description) ? $frontend_settings->about_description : 'Welcome to our official digital campus. We foster academic excellence, moral discipline, and digital innovation to help every student reach their full potential.')); ?>
                            </p>
                            <div class="principal-sign-title"><?php echo html_escape((string)($institution->school_name ?? '')); ?></div>
                            <span class="principal-designation">Academic Management</span>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- 4. CAMPUS DIGITAL SERVICES -->
        <?php if ($sec_name === 'services'): ?>
            <section id="services-section" class="section-block-padding container">
                <div class="sec-heading-wrapper header-style-2">
                    <span class="sec-badge-pill">Digital Portal</span>
                    <h2><?php echo html_escape($sec_title ?: 'Campus Digital Services'); ?></h2>
                    <p>Integrated portal features for academic and administrative operations</p>
                </div>
                <div class="facilities-grid-4">
                    <?php if (!empty($services)): ?>
                        <?php foreach ($services as $srv): ?>
                            <div class="facility-card-item">
                                <div class="facility-icon-outline"><i class="<?php echo html_escape($srv->icon ?: 'fa-solid fa-cubes'); ?>"></i></div>
                                <h3><?php echo html_escape((string)($srv->title ?? '')); ?></h3>
                                <p><?php echo html_escape((string)($srv->description ?? '')); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- 5. NOTICE BOARD -->
        <?php if ($sec_name === 'notice'): ?>
            <section id="notice-section" class="section-block-padding container" style="background:#f8fafc; border-top:1px solid #e2e8f0; border-bottom:1px solid #e2e8f0;">
                <div class="sec-heading-wrapper header-style-2">
                    <span class="sec-badge-pill">Announcements</span>
                    <h2><?php echo html_escape($sec_title ?: 'Notice & Circulars'); ?></h2>
                    <p>Official notices and academic announcements</p>
                </div>
                <?php if (!empty($news_list)): ?>
                    <div class="facilities-grid-4">
                        <?php foreach (array_slice($news_list, 0, 4) as $news): ?>
                            <div class="facility-card-item" onclick='openNewsModal(<?php echo htmlspecialchars(json_encode((string)($news->title ?? '')), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode((string)($news->category ?? '')), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode((string)($news->publish_date ?? '')), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode((string)($news->content ?? '')), ENT_QUOTES, "UTF-8"); ?>)' style="cursor:pointer;">
                                <div style="font-size:12px; color:var(--primary); font-weight:800; margin-bottom:6px;"><?php echo html_escape($news->category ?: 'Notice'); ?> &bull; <?php echo html_escape((string)($news->publish_date ?? '')); ?></div>
                                <h3><?php echo html_escape((string)($news->title ?? '')); ?></h3>
                                <p><?php echo html_escape(substr(strip_tags((string)($news->content ?? '')), 0, 90)) . '...'; ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <!-- 6. PHOTO GALLERY / LATEST EVENTS -->
        <?php if ($sec_name === 'gallery'): ?>
            <section id="gallery-section" class="section-block-padding container">
                <div class="sec-heading-wrapper header-style-2">
                    <span class="sec-badge-pill">Campus Moments</span>
                    <h2><?php echo html_escape($sec_title ?: 'LATEST EVENTS'); ?></h2>
                    <p>Photo gallery of campus celebrations and activities</p>
                </div>
                <?php if (!empty($galleries)): ?>
                    <div class="events-photo-grid">
                        <?php foreach ($galleries as $g): ?>
                            <div class="event-tile-item" onclick="openLightbox('<?php echo get_inst_img($g->image); ?>', '<?php echo html_escape(addslashes($g->title)); ?>')">
                                <?php if (!empty($g->image)): ?>
                                    <img src="<?php echo get_inst_img($g->image); ?>" alt="Gallery">
                                <?php endif; ?>
                                <div class="event-tile-overlay">
                                    <span><?php echo html_escape((string)($g->title ?? '')); ?></span>
                                    <i class="fa-solid fa-expand"></i>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <!-- 7. REVIEWS & TESTIMONIALS -->
        <?php if ($sec_name === 'testimonials'): ?>
            <section id="testimonials-section" class="section-block-padding container" style="background:#f8fafc; border-top:1px solid #e2e8f0;">
                <div class="sec-heading-wrapper header-style-2">
                    <span class="sec-badge-pill">Feedback</span>
                    <h2><?php echo html_escape($sec_title ?: 'Testimonials & Reviews'); ?></h2>
                    <p>Feedback from our students and parent community</p>
                </div>
                <?php if (!empty($testimonials)): ?>
                    <div class="facilities-grid-4">
                        <?php foreach ($testimonials as $t): ?>
                            <div class="facility-card-item">
                                <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px;">
                                    <?php if (!empty($t->avatar)): ?>
                                        <img src="<?php echo get_inst_img($t->avatar); ?>" style="width:42px; height:42px; border-radius:50%; object-fit:cover;">
                                    <?php else: ?>
                                        <div style="width:42px; height:42px; border-radius:50%; background:var(--primary); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:800;">
                                            <?php echo strtoupper(substr((string)($t->name ?? ''), 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <strong style="font-size:15px; color:var(--text-heading); display:block;"><?php echo html_escape((string)($t->name ?? '')); ?></strong>
                                        <span style="font-size:12px; color:var(--text-muted);"><?php echo html_escape((string)($t->designation ?? '')); ?></span>
                                    </div>
                                </div>
                                <p style="font-style:italic;">"<?php echo html_escape((string)($t->quote ?? '')); ?>"</p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <!-- 8. FREQUENTLY ASKED QUESTIONS -->
        <?php if ($sec_name === 'faq'): ?>
            <section id="faq-section" class="section-block-padding container">
                <div class="sec-heading-wrapper header-style-2">
                    <span class="sec-badge-pill">FAQ</span>
                    <h2><?php echo html_escape($sec_title ?: 'Frequently Asked Questions (FAQ)'); ?></h2>
                    <p>Find answers to common queries</p>
                </div>
                <?php if (!empty($faqs)): ?>
                    <div class="faq-accordion-box">
                        <?php foreach ($faqs as $f): ?>
                            <div class="faq-item">
                                <div class="faq-question" onclick="toggleFaq(this)">
                                    <span><?php echo html_escape((string)($f->question ?? '')); ?></span>
                                    <i class="fa-solid fa-chevron-down" style="color:var(--primary);"></i>
                                </div>
                                <div class="faq-answer">
                                    <?php echo html_escape((string)($f->answer ?? '')); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>

    <?php endforeach; ?>

    <!-- Footer -->
    <footer id="contact-section" class="main-footer">
        <div class="container">
            <div class="footer-cols">
                <div>
                    <h4>Contact Info</h4>
                    <ul class="footer-info-list">
                        <?php if (!empty($institution->address)): ?>
                            <li><i class="fa-solid fa-location-dot" style="color:var(--primary);"></i> <?php echo html_escape((string)($institution->address ?? '')); ?></li>
                        <?php endif; ?>
                        <?php if (!empty($institution->phone)): ?>
                            <li><i class="fa-solid fa-phone" style="color:var(--primary);"></i> <?php echo html_escape((string)($institution->phone ?? '')); ?></li>
                        <?php endif; ?>
                        <?php if (!empty($institution->email)): ?>
                            <li><i class="fa-solid fa-envelope" style="color:var(--primary);"></i> <?php echo html_escape((string)($institution->email ?? '')); ?></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div>
                    <h4>Quick Links</h4>
                    <?php if (!empty($menus)): ?>
                        <ul class="footer-nav-list">
                            <?php foreach (array_slice($menus, 0, 5) as $m): ?>
                                <li><a href="<?php echo html_escape((string)($m->link ?? '')); ?>"><?php echo html_escape((string)($m->title ?? '')); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <div>
                    <h4>Social Networks</h4>
                    <div class="social-btns">
                        <?php if (!empty($frontend_settings->facebook_url)): ?>
                            <a href="<?php echo html_escape((string)($frontend_settings->facebook_url ?? '')); ?>" target="_blank" class="social-btn"><i class="fa-brands fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($frontend_settings->youtube_url)): ?>
                            <a href="<?php echo html_escape((string)($frontend_settings->youtube_url ?? '')); ?>" target="_blank" class="social-btn"><i class="fa-brands fa-youtube"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($frontend_settings->twitter_url)): ?>
                            <a href="<?php echo html_escape((string)($frontend_settings->twitter_url ?? '')); ?>" target="_blank" class="social-btn"><i class="fa-brands fa-twitter"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="footer-bottom-bar">
                <p>&copy; <?php echo date('Y'); ?> <strong><?php echo html_escape((string)($institution->school_name ?? '')); ?></strong>. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Lightbox Modal -->
    <div id="lightboxModal" class="modal-backdrop" onclick="closeModal('lightboxModal')">
        <div class="modal-dialog-box" onclick="event.stopPropagation()" style="text-align: center; max-width: 760px;">
            <button type="button" class="modal-close-btn" onclick="closeModal('lightboxModal')"><i class="fa-solid fa-xmark"></i></button>
            <img id="lightboxImg" src="" style="width: 100%; max-height: 500px; object-fit: contain; border-radius: 12px; margin-bottom: 16px;">
            <h3 id="lightboxTitle" style="font-size: 19px; font-weight: 800; color: var(--text-heading);"></h3>
        </div>
    </div>

    <!-- Article Modal -->
    <div id="newsModal" class="modal-backdrop" onclick="closeModal('newsModal')">
        <div class="modal-dialog-box" onclick="event.stopPropagation()" style="max-width: 700px;">
            <button type="button" class="modal-close-btn" onclick="closeModal('newsModal')"><i class="fa-solid fa-xmark"></i></button>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                <span id="modalCategory" style="background:#eff6ff; color:var(--primary); font-weight:800; padding:2px 8px; border-radius:6px; font-size:12px;">Category</span>
                <span id="modalDate" style="font-size: 13px; color: var(--text-muted);"><i class="fa-regular fa-calendar"></i> Date</span>
            </div>
            <h2 id="modalTitle" style="font-size: 24px; font-weight: 900; color: var(--text-heading); margin-bottom: 16px; line-height: 1.3;">Article Title</h2>
            <div id="modalContent" style="color: var(--text-body); font-size: 15px; line-height: 1.8;">Full article content text...</div>
        </div>
    </div>

    <!-- Online Admission Modal -->
    <div id="admissionModal" class="modal-backdrop" onclick="closeModal('admissionModal')">
        <div class="modal-dialog-box" onclick="event.stopPropagation()" style="max-width: 680px; padding: 32px;">
            <button type="button" class="modal-close-btn" onclick="closeModal('admissionModal')"><i class="fa-solid fa-xmark"></i></button>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(220, 38, 38, 0.1); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 20px;">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <div>
                    <h2 style="font-size: 20px; font-weight: 800; color: var(--text-heading); margin: 0;">Online Admission Application</h2>
                    <p style="font-size: 13px; color: var(--text-muted); margin: 2px 0 0;"><?php echo html_escape((string)($institution->school_name ?? '')); ?><?php echo !empty($institution->branch_name) ? (' - ' . html_escape((string)($institution->branch_name ?? ''))) : ''; ?></p>
                </div>
            </div>

            <div id="admissionAlertBox" style="display: none; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13.5px; font-weight: 600;"></div>

            <form id="onlineAdmissionForm" onsubmit="handleAdmissionSubmit(event)">
                <input type="hidden" name="institution_id" value="<?php echo $institution->id; ?>">

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div>
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">First Name <span style="color: #ef4444;">*</span></label>
                        <input type="text" name="first_name" required placeholder="Student First Name" style="width: 100%; padding: 10px 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; outline: none; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">Last Name <span style="color: #ef4444;">*</span></label>
                        <input type="text" name="last_name" required placeholder="Student Last Name" style="width: 100%; padding: 10px 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; outline: none; box-sizing: border-box;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div>
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">Gender <span style="color: #ef4444;">*</span></label>
                        <select name="gender" required style="width: 100%; padding: 10px 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; outline: none; background: #ffffff; box-sizing: border-box;">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">Date of Birth</label>
                        <input type="date" name="dob" style="width: 100%; padding: 9px 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13px; outline: none; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">Target Class <span style="color: #ef4444;">*</span></label>
                        <select name="class_id" required style="width: 100%; padding: 10px 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; outline: none; background: #ffffff; box-sizing: border-box;">
                            <option value="">Select Class</option>
                            <?php if (!empty($classes)): ?>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo $c->id; ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div>
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">Contact Phone <span style="color: #ef4444;">*</span></label>
                        <input type="text" name="phone" required placeholder="017xxxxxxxx" style="width: 100%; padding: 10px 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; outline: none; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">Email Address</label>
                        <input type="email" name="email" placeholder="student@example.com" style="width: 100%; padding: 10px 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; outline: none; box-sizing: border-box;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div>
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">Guardian Name <span style="color: #ef4444;">*</span></label>
                        <input type="text" name="guardian_name" required placeholder="Guardian / Parent Name" style="width: 100%; padding: 10px 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; outline: none; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">Guardian Relation</label>
                        <select name="guardian_relation" style="width: 100%; padding: 10px 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; outline: none; background: #ffffff; box-sizing: border-box;">
                            <option value="Father">Father</option>
                            <option value="Mother">Mother</option>
                            <option value="Guardian">Guardian</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>

                <div style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">Address</label>
                    <textarea name="address" rows="2" placeholder="Present Address / Location" style="width: 100%; padding: 10px 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; outline: none; box-sizing: border-box; resize: vertical;"></textarea>
                </div>

                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                    <button type="button" onclick="closeModal('admissionModal')" style="padding: 10px 18px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #475569; font-weight: 700; font-size: 13.5px; cursor: pointer;">Cancel</button>
                    <button type="submit" id="admissionSubmitBtn" style="padding: 10px 24px; border-radius: 8px; border: none; background: var(--primary); color: #ffffff; font-weight: 700; font-size: 13.5px; cursor: pointer; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);">
                        <i class="fa-solid fa-paper-plane" style="margin-right: 5px;"></i> Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Admission Modal Open/Close
        function openAdmissionModal() {
            const modal = document.getElementById('admissionModal');
            if (modal) {
                const alertBox = document.getElementById('admissionAlertBox');
                if (alertBox) alertBox.style.display = 'none';
                modal.style.display = 'flex';
            }
        }

        function handleAdmissionSubmit(e) {
            e.preventDefault();
            const form = document.getElementById('onlineAdmissionForm');
            const submitBtn = document.getElementById('admissionSubmitBtn');
            const alertBox = document.getElementById('admissionAlertBox');
            const formData = new FormData(form);

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';

            fetch('<?php echo site_url("institution/submit_online_admission"); ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane" style="margin-right: 5px;"></i> Submit Application';

                if (data.status === 'success') {
                    alertBox.style.display = 'block';
                    alertBox.style.background = '#dcfce7';
                    alertBox.style.color = '#15803d';
                    alertBox.style.border = '1px solid #bbf7d0';
                    alertBox.innerHTML = '<i class="fa-solid fa-circle-check" style="margin-right: 6px;"></i> ';
                    alertBox.appendChild(document.createTextNode(data.message || ''));
                    form.reset();
                    setTimeout(() => {
                        closeModal('admissionModal');
                    }, 4000);
                } else {
                    alertBox.style.display = 'block';
                    alertBox.style.background = '#fee2e2';
                    alertBox.style.color = '#b91c1c';
                    alertBox.style.border = '1px solid #fecaca';
                    alertBox.innerHTML = '<i class="fa-solid fa-circle-exclamation" style="margin-right: 6px;"></i> ' + data.message;
                }
            })
            .catch(err => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane" style="margin-right: 5px;"></i> Submit Application';
                alertBox.style.display = 'block';
                alertBox.style.background = '#fee2e2';
                alertBox.style.color = '#b91c1c';
                alertBox.style.border = '1px solid #fecaca';
                alertBox.innerHTML = '<i class="fa-solid fa-circle-exclamation" style="margin-right: 6px;"></i> Submission error. Please try again.';
            });
        }

        // Hero Slider Logic
        let slideIdx = 0;
        const slides = document.querySelectorAll('#heroSlider .hero-slide-item');
        const dots = document.querySelectorAll('#heroSlider .dot-item');

        function showSlide(index) {
            if (!slides || slides.length === 0) return;
            slides.forEach(s => s.classList.remove('active'));
            if (dots && dots.length > 0) dots.forEach(d => d.classList.remove('active'));
            
            slideIdx = (index + slides.length) % slides.length;
            slides[slideIdx].classList.add('active');
            if (dots && dots[slideIdx]) dots[slideIdx].classList.add('active');
        }

        function nextSlide() { showSlide(slideIdx + 1); }
        function prevSlide() { showSlide(slideIdx - 1); }

        if (slides.length > 1) {
            setInterval(nextSlide, 5000);
        }

        // FAQ Toggle
        function toggleFaq(element) {
            const item = element.parentElement;
            const answer = item.querySelector('.faq-answer');
            const isActive = item.classList.contains('active');

            document.querySelectorAll('.faq-item').forEach(i => {
                i.classList.remove('active');
                i.querySelector('.faq-answer').style.display = 'none';
            });

            if (!isActive) {
                item.classList.add('active');
                answer.style.display = 'block';
            }
        }

        function openLightbox(url, title) {
            document.getElementById('lightboxImg').src = url;
            document.getElementById('lightboxTitle').innerText = title;
            document.getElementById('lightboxModal').style.display = 'flex';
        }

        function openNewsModal(title, category, date, content) {
            document.getElementById('modalTitle').innerText = title || '';
            document.getElementById('modalCategory').innerText = category || '';
            const dateEl = document.getElementById('modalDate');
            dateEl.innerHTML = '<i class="fa-regular fa-calendar"></i> ';
            dateEl.appendChild(document.createTextNode(date || ''));
            document.getElementById('modalContent').innerText = content || '';
            document.getElementById('newsModal').style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Live Header Slider Design Switcher
        function switchSliderStyle(styleNum) {
            document.querySelectorAll('.btn-slider-style').forEach((btn, idx) => {
                if (idx + 1 === styleNum) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });

            const slider = document.getElementById('heroSlider');
            if (slider) {
                slider.className = 'hero-banner-wrap slider-design-' + styleNum;
            }
        }
    </script>
</body>
</html>
