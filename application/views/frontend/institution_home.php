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

    $theme_primary = !empty($frontend_settings->primary_color) ? $frontend_settings->primary_color : '#10b981';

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

    <?php
    // ---- Homepage content (editable from Institution Panel > Frontend Settings / Sliders / Features / Services / Gallery / News / Testimonials / FAQ) ----
    $inst_name   = trim((string)($institution->school_name ?? ''));
    $inst_branch = trim((string)($institution->branch_name ?? ''));

    $hero_title = !empty($frontend_settings->hero_title) ? $frontend_settings->hero_title : $inst_name;
    $hero_sub   = !empty($frontend_settings->hero_subtitle) ? $frontend_settings->hero_subtitle : 'Empowering students through knowledge, character, and academic excellence.';
    $hero_btn   = !empty($frontend_settings->hero_button_text) ? $frontend_settings->hero_button_text : 'Apply Now';
    $hero_img   = !empty($frontend_settings->hero_image) ? get_inst_img($frontend_settings->hero_image) : (!empty($sliders[0]->image) ? get_inst_img($sliders[0]->image) : '');

    $about_title = !empty($frontend_settings->about_title) ? $frontend_settings->about_title : 'Welcome to ' . $inst_name;
    $about_desc  = !empty($frontend_settings->about_description) ? $frontend_settings->about_description : 'Welcome to our official digital campus. We foster academic excellence, moral discipline, and digital innovation to help every student reach their full potential.';
    $about_img   = !empty($frontend_settings->about_image) ? get_inst_img($frontend_settings->about_image) : '';

    $stats_items = array(
        array('value' => trim((string)($frontend_settings->stat_students ?? '')),   'label' => trim((string)($frontend_settings->stat_students_label ?? '')),   'icon' => 'fa-solid fa-user-graduate'),
        array('value' => trim((string)($frontend_settings->stat_faculty ?? '')),    'label' => trim((string)($frontend_settings->stat_faculty_label ?? '')),    'icon' => 'fa-solid fa-chalkboard-user'),
        array('value' => trim((string)($frontend_settings->stat_classrooms ?? '')), 'label' => trim((string)($frontend_settings->stat_classrooms_label ?? '')), 'icon' => 'fa-solid fa-school'),
        array('value' => trim((string)($frontend_settings->stat_result ?? '')),     'label' => trim((string)($frontend_settings->stat_result_label ?? '')),     'icon' => 'fa-solid fa-award')
    );
    $default_stat_labels = array('Students Enrolled', 'Expert Faculty', 'Smart Classrooms', 'Board Pass Rate');
    if ($stats_items[0]['value'] === '' && $stats_items[1]['value'] === '' && $stats_items[2]['value'] === '' && $stats_items[3]['value'] === '') {
        $stats_items = array();
    } else {
        foreach ($stats_items as $si => $sv) {
            if ($stats_items[$si]['label'] === '') { $stats_items[$si]['label'] = $default_stat_labels[$si]; }
        }
    }

    $map_embed   = trim((string)($frontend_settings->map_embed_url ?? ''));
    $footer_note = trim((string)($frontend_settings->footer_note ?? ''));

    $notice_text = !empty($frontend_settings->notice_text)
        ? $frontend_settings->notice_text
        : (!empty($news_list) ? implode('  |  ', array_map(function ($n) {
            return trim((string)($n->title ?? '')) . (!empty($n->publish_date) ? ' (' . $n->publish_date . ')' : '');
        }, array_slice($news_list, 0, 5))) : '');
    ?>

    <style>
        :root {
            --primary: <?php echo html_escape($theme_primary); ?>;
            --primary-dark: #047857;
            --navy: #0b1120;
            --navy-soft: #111c33;
            --emerald: #10b981;
            --cyan: #06b6d4;
            --text-heading: #0f172a;
            --text-body: #475569;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
            --bg-alt: #f1f5f9;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --radius-xl: 20px;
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

        a { color: inherit; }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 28px;
        }

        /* ================= NAVBAR ================= */
        .header-navbar {
            background: var(--navy);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 76px;
            gap: 20px;
        }

        .brand-logo-link {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            flex-shrink: 0;
            max-width: 300px;
        }

        .brand-logo-img {
            max-height: 46px;
            max-width: 200px;
            object-fit: contain;
        }

        .brand-logo-fallback { display: flex; align-items: center; gap: 12px; }

        .brand-avatar {
            width: 42px; height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--emerald), var(--cyan));
            color: #04121b;
            display: flex; align-items: center; justify-content: center;
            font-weight: 900; font-size: 19px;
            font-family: 'Outfit', sans-serif;
            flex-shrink: 0;
        }

        .brand-titles h1 {
            font-size: 16px; font-weight: 900;
            color: #ffffff; line-height: 1.15;
            text-transform: uppercase; letter-spacing: -0.2px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 220px;
        }

        .brand-titles span {
            font-size: 11.5px; color: #7dd3fc; font-weight: 700;
            letter-spacing: 0.6px; display: block; margin-top: 2px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 220px;
        }

        .nav-menu-links {
            display: flex; align-items: center; gap: 22px;
            list-style: none; flex-shrink: 1; margin: 0; padding: 0;
        }

        .nav-menu-links li { white-space: nowrap; flex-shrink: 0; }

        .nav-menu-links a {
            color: #cbd5e1; font-weight: 600; font-size: 14px;
            text-decoration: none; transition: color 0.2s ease; white-space: nowrap;
        }

        .nav-menu-links a:hover, .nav-menu-links a.active { color: var(--emerald); }

        .nav-buttons-group { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }

        .btn-pill {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 9px 20px; border-radius: 999px;
            font-size: 13.5px; font-weight: 700; text-decoration: none;
            transition: all 0.2s ease; cursor: pointer; border: none; white-space: nowrap;
        }

        .btn-apply-now {
            background: linear-gradient(135deg, var(--emerald), var(--cyan));
            color: #04121b;
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.28);
        }

        .btn-apply-now:hover { transform: translateY(-1px); color: #04121b; box-shadow: 0 10px 24px rgba(16, 185, 129, 0.36); }

        .btn-student-login {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #ffffff;
        }

        .btn-student-login:hover { background: rgba(255, 255, 255, 0.14); color: #ffffff; }

        /* ================= HERO ================= */
        .hero-banner-wrap {
            position: relative;
            background: radial-gradient(1200px 480px at 12% -10%, rgba(16, 185, 129, 0.22), transparent 60%),
                        radial-gradient(900px 420px at 88% 10%, rgba(6, 182, 212, 0.18), transparent 62%),
                        linear-gradient(160deg, #0b1120 0%, #0e1a2f 55%, #0b1120 100%);
            overflow: hidden;
            padding: 64px 0 96px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 48px;
            align-items: center;
            position: relative;
            z-index: 3;
        }

        .hero-badge-tag {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #6ee7b7; font-size: 12px; font-weight: 800;
            padding: 6px 15px; border-radius: 999px; margin-bottom: 20px;
            letter-spacing: 0.6px; text-transform: uppercase;
        }

        .hero-slide-title {
            font-size: 46px; font-weight: 900; color: #ffffff;
            line-height: 1.18; margin-bottom: 18px; letter-spacing: -0.8px;
        }

        .hero-slide-subtitle {
            font-size: 16.5px; color: #a9b8cc; font-weight: 500;
            margin-bottom: 30px; line-height: 1.75; max-width: 560px;
        }

        .hero-slide-ctas { display: flex; gap: 12px; flex-wrap: wrap; }

        .btn-hero-admission {
            background: linear-gradient(135deg, var(--emerald), var(--cyan));
            color: #04121b; padding: 13px 28px; border-radius: 999px;
            font-weight: 800; font-size: 14.5px; text-decoration: none;
            border: none; cursor: pointer;
            box-shadow: 0 10px 26px rgba(16, 185, 129, 0.3);
            transition: all 0.2s;
        }

        .btn-hero-admission:hover { transform: translateY(-2px); }

        .btn-hero-learn {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ffffff; padding: 13px 26px; border-radius: 999px;
            font-weight: 700; font-size: 14.5px; text-decoration: none;
            transition: all 0.2s;
        }

        .btn-hero-learn:hover { background: rgba(255, 255, 255, 0.16); color: #ffffff; }

        .hero-visual { position: relative; }

        .hero-visual-frame {
            border-radius: 24px; overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.04);
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.45);
            aspect-ratio: 4 / 3;
            display: flex; align-items: center; justify-content: center;
        }

        .hero-visual-frame img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .hero-visual-placeholder {
            width: 100%; height: 100%;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 12px; color: rgba(255, 255, 255, 0.45); font-size: 13px; font-weight: 700;
        }

        .hero-visual-placeholder i { font-size: 46px; color: rgba(16, 185, 129, 0.55); }

        .hero-quote-card {
            position: absolute; left: -18px; bottom: -26px;
            background: rgba(11, 17, 32, 0.92);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 16px; padding: 16px 18px;
            max-width: 280px;
            backdrop-filter: blur(14px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .hero-quote-card strong {
            display: flex; align-items: center; gap: 7px;
            color: #ffffff; font-size: 13px; font-weight: 800; margin-bottom: 8px;
        }

        .hero-quote-card strong i { color: var(--emerald); }

        .hero-quote-card ul { list-style: none; display: flex; flex-direction: column; gap: 6px; }

        .hero-quote-card li {
            font-size: 11.5px; color: #9fb0c6; font-weight: 600;
            display: flex; align-items: center; gap: 6px;
        }

        .hero-quote-card li i { color: var(--emerald); font-size: 10px; }

        /* ================= STATS STRIP ================= */
        .stats-strip-wrap { position: relative; z-index: 5; margin-top: -60px; }

        .stats-strip {
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid var(--border-color);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.09);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            overflow: hidden;
        }

        .stat-cell { padding: 24px 18px; text-align: center; border-right: 1px solid #eef2f7; }

        .stat-cell:last-child { border-right: none; }

        .stat-cell i { font-size: 20px; color: var(--emerald); margin-bottom: 8px; display: block; }

        .stat-cell .stat-value {
            font-family: 'Outfit', sans-serif;
            font-size: 28px; font-weight: 900; color: var(--text-heading);
            line-height: 1.1; letter-spacing: -0.5px;
        }

        .stat-cell .stat-label { font-size: 12.5px; color: var(--text-muted); font-weight: 700; margin-top: 4px; }

        /* ================= NOTICE TICKER ================= */
        .notices-ticker-bar { background: #0b1120; padding: 11px 0; }

        .notices-ticker-bar .container { display: flex; align-items: center; gap: 16px; }

        .ticker-badge-red {
            background: linear-gradient(135deg, var(--emerald), var(--cyan));
            color: #04121b; font-weight: 900;
            padding: 4px 13px; border-radius: 999px;
            font-size: 11px; letter-spacing: 0.6px; text-transform: uppercase;
            flex-shrink: 0;
        }

        .ticker-marquee-wrapper {
            flex: 1; overflow: hidden; white-space: nowrap;
            font-weight: 600; color: #cbd5e1; font-size: 13.5px;
        }

        /* ================= SECTION HEADINGS ================= */
        .section-block-padding { padding: 74px 0; }

        .sec-heading-wrapper { margin-bottom: 40px; }

        .sec-heading-wrapper.center { text-align: center; }

        .sec-badge-pill {
            display: inline-block; font-size: 11.5px; font-weight: 900;
            color: var(--emerald); text-transform: uppercase;
            letter-spacing: 1.6px; margin-bottom: 8px;
        }

        .sec-heading-wrapper h2 {
            font-size: 32px; font-weight: 900; color: var(--text-heading);
            margin-bottom: 8px; letter-spacing: -0.6px;
        }

        .sec-heading-wrapper p { color: var(--text-muted); font-size: 15px; }

        /* ================= ABOUT ================= */
        .about-grid { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 52px; align-items: center; }

        .about-text h2 { font-size: 32px; font-weight: 900; margin-bottom: 16px; letter-spacing: -0.6px; }

        .about-text p { font-size: 15px; color: var(--text-body); line-height: 1.85; margin-bottom: 18px; }

        .about-points { list-style: none; display: flex; flex-direction: column; gap: 10px; margin-bottom: 22px; }

        .about-points li {
            font-size: 14px; font-weight: 700; color: #334155;
            display: flex; align-items: flex-start; gap: 9px;
        }

        .about-points li i { color: var(--emerald); margin-top: 4px; font-size: 12px; }

        .about-visual-main {
            border-radius: 22px; overflow: hidden;
            border: 1px solid var(--border-color);
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.12);
            aspect-ratio: 4 / 3;
            display: flex; align-items: center; justify-content: center;
            background: var(--bg-alt);
        }

        .about-visual-main img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .about-visual-main i { font-size: 52px; color: #cbd5e1; }

        .about-sign { margin-top: 18px; padding-top: 16px; border-top: 1px dashed var(--border-color); }

        .principal-sign-title { font-weight: 900; font-size: 15px; color: var(--text-heading); }

        .principal-designation { font-size: 12.5px; color: var(--text-muted); display: block; margin-top: 2px; }

        .btn-soft-link {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 14px; font-weight: 800; color: var(--emerald);
            text-decoration: none;
        }

        .btn-soft-link:hover { color: var(--primary-dark); }

        /* ================= CARD GRIDS ================= */
        .facilities-grid-4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .facility-card-item {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
            padding: 24px 22px;
            transition: all 0.25s ease;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .facility-card-item:hover {
            transform: translateY(-4px);
            border-color: rgba(16, 185, 129, 0.5);
            box-shadow: 0 16px 34px rgba(16, 185, 129, 0.12);
        }

        .facility-icon-outline {
            width: 46px; height: 46px; border-radius: 12px;
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; margin-bottom: 16px;
            border: 1px solid rgba(16, 185, 129, 0.22);
        }

        .facility-card-item h3 { font-size: 16.5px; font-weight: 800; margin-bottom: 7px; }

        .facility-card-item p { font-size: 13px; color: var(--text-muted); line-height: 1.65; }

        .section-alt { background: var(--bg-light); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); }

        /* ================= GALLERY ================= */
        .events-photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 16px;
        }

        .event-tile-item {
            position: relative; border-radius: 14px; overflow: hidden;
            height: 200px; border: 1px solid var(--border-color);
            cursor: pointer; background: var(--navy);
        }

        .event-tile-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.35s ease, opacity 0.25s ease; }

        .event-tile-item:hover img { transform: scale(1.06); opacity: 0.86; }

        .event-tile-overlay {
            position: absolute; bottom: 0; left: 0; right: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(11, 17, 32, 0.92) 100%);
            padding: 14px; color: #ffffff; font-weight: 700; font-size: 13.5px;
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
        }

        /* ================= NEWS ================= */
        .news-card-item { cursor: pointer; }

        .news-meta {
            display: flex; align-items: center; gap: 8px;
            font-size: 11.5px; font-weight: 800; color: var(--emerald);
            margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.4px;
        }

        .news-meta .news-date { color: var(--text-muted); font-weight: 700; text-transform: none; letter-spacing: 0; }

        /* ================= TESTIMONIALS + FAQ ================= */
        .split-grid { display: grid; grid-template-columns: 0.9fr 1.1fr; gap: 44px; align-items: start; }

        .testimonial-card {
            background: #ffffff; border: 1px solid var(--border-color);
            border-radius: var(--radius-lg); padding: 20px; margin-bottom: 14px;
        }

        .testimonial-stars { color: #f59e0b; font-size: 12px; margin-bottom: 10px; letter-spacing: 2px; }

        .testimonial-card p { font-size: 13.5px; color: var(--text-body); font-style: italic; line-height: 1.7; }

        .testimonial-person { display: flex; align-items: center; gap: 10px; margin-top: 14px; }

        .testimonial-person img { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }

        .testimonial-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, var(--emerald), var(--cyan));
            color: #04121b; display: flex; align-items: center; justify-content: center;
            font-weight: 900; font-size: 14px; flex-shrink: 0;
        }

        .testimonial-person strong { font-size: 13.5px; color: var(--text-heading); display: block; }

        .testimonial-person span { font-size: 11.5px; color: var(--text-muted); }

        .faq-item {
            background: #ffffff; border: 1px solid var(--border-color);
            border-radius: 12px; margin-bottom: 10px; overflow: hidden;
        }

        .faq-item.active { border-color: rgba(16, 185, 129, 0.6); box-shadow: 0 6px 18px rgba(16, 185, 129, 0.1); }

        .faq-question {
            padding: 16px 20px; font-weight: 800; font-size: 14.5px;
            color: var(--text-heading); cursor: pointer;
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            user-select: none;
        }

        .faq-question i { color: var(--emerald); font-size: 12px; transition: transform 0.2s; }

        .faq-item.active .faq-question i { transform: rotate(180deg); }

        .faq-answer { padding: 0 20px 16px; color: var(--text-muted); font-size: 13.5px; line-height: 1.7; display: none; }

        /* ================= CTA BAND ================= */
        .cta-band {
            background: radial-gradient(900px 320px at 15% 0%, rgba(16, 185, 129, 0.28), transparent 60%),
                        linear-gradient(135deg, #0b1120, #0e1a2f);
            border-radius: 22px; padding: 40px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 24px; flex-wrap: wrap;
        }

        .cta-band h2 { color: #ffffff; font-size: 26px; font-weight: 900; margin-bottom: 6px; }

        .cta-band p { color: #9fb0c6; font-size: 14px; }

        /* ================= FOOTER ================= */
        .main-footer { background: var(--navy); color: #94a3b8; padding: 56px 0 26px; margin-top: 74px; }

        .footer-cols {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1.1fr;
            gap: 36px;
            margin-bottom: 36px;
        }

        .footer-brand { display: flex; align-items: center; gap: 11px; margin-bottom: 14px; }

        .footer-brand .brand-avatar { width: 38px; height: 38px; font-size: 17px; border-radius: 11px; }

        .footer-brand strong { color: #ffffff; font-size: 15px; font-weight: 900; display: block; line-height: 1.2; }

        .footer-brand span { font-size: 11px; color: #7dd3fc; font-weight: 700; }

        .footer-about-text { font-size: 13px; color: #8fa1b8; line-height: 1.7; margin-bottom: 16px; }

        .footer-col h4 {
            color: #ffffff; font-size: 14px; font-weight: 800;
            margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.6px;
        }

        .footer-info-list, .footer-nav-list { list-style: none; display: flex; flex-direction: column; gap: 10px; }

        .footer-info-list li {
            font-size: 13px; color: #8fa1b8;
            display: flex; align-items: flex-start; gap: 9px; line-height: 1.5;
        }

        .footer-info-list li i { color: var(--emerald); margin-top: 3px; font-size: 12px; }

        .footer-nav-list a { color: #8fa1b8; text-decoration: none; font-size: 13px; transition: color 0.2s; }

        .footer-nav-list a:hover { color: var(--emerald); }

        .social-btns { display: flex; gap: 9px; margin-top: 14px; }

        .social-btn {
            width: 34px; height: 34px; border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #ffffff; display: flex; align-items: center; justify-content: center;
            text-decoration: none; transition: all 0.2s; font-size: 13px;
        }

        .social-btn:hover { background: var(--emerald); color: #04121b; border-color: var(--emerald); }

        .footer-map-frame {
            border-radius: 12px; overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.12);
            margin-top: 12px; height: 130px;
        }

        .footer-map-frame iframe { width: 100%; height: 100%; border: 0; display: block; }

        .footer-bottom-bar {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 20px; text-align: center;
            font-size: 12.5px; color: #64748b;
        }

        /* ================= MODALS ================= */
        .modal-backdrop {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(11, 17, 32, 0.82);
            backdrop-filter: blur(6px);
            z-index: 99999; display: none;
            align-items: center; justify-content: center; padding: 24px;
        }

        .modal-dialog-box {
            background: #ffffff; border-radius: var(--radius-xl);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            width: 100%; max-width: 720px; max-height: 88vh;
            overflow-y: auto; position: relative; padding: 32px;
        }

        .modal-close-btn {
            position: absolute; top: 16px; right: 16px;
            border: none; background: #f1f5f9;
            width: 34px; height: 34px; border-radius: 50%;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            color: #64748b; font-size: 15px;
        }

        .modal-close-btn:hover { background: #fee2e2; color: #ef4444; }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 1024px) {
            .hero-grid { grid-template-columns: 1fr; gap: 36px; }
            .hero-visual { max-width: 560px; }
            .hero-quote-card { left: 0; bottom: -20px; }
            .about-grid { grid-template-columns: 1fr; gap: 32px; }
            .split-grid { grid-template-columns: 1fr; gap: 32px; }
            .footer-cols { grid-template-columns: 1fr 1fr; }
            .nav-menu-links { display: none; }
        }

        @media (max-width: 640px) {
            .container { padding: 0 18px; }
            .hero-slide-title { font-size: 31px; }
            .hero-banner-wrap { padding: 44px 0 84px; }
            .hero-quote-card { position: static; margin-top: 16px; max-width: 100%; }
            .sec-heading-wrapper h2, .about-text h2 { font-size: 25px; }
            .section-block-padding { padding: 52px 0; }
            .footer-cols { grid-template-columns: 1fr; }
            .cta-band { padding: 28px 22px; }
            .nav-buttons-group .btn-student-login { display: none; }
        }
    </style>
</head>
<body>

    <!-- Header Navbar -->
    <header class="header-navbar">
        <div class="container nav-container">
            <a href="<?php echo base_url($institution->alias_url ? $institution->alias_url : ''); ?>" class="brand-logo-link">
                <?php if (!empty($institution->logo)): ?>
                    <img src="<?php echo get_inst_img($institution->logo); ?>" alt="<?php echo html_escape($inst_name); ?>" class="brand-logo-img">
                <?php else: ?>
                    <div class="brand-logo-fallback">
                        <div class="brand-avatar"><?php echo strtoupper(substr($inst_name, 0, 1)); ?></div>
                        <div class="brand-titles">
                            <h1><?php echo html_escape($inst_name); ?></h1>
                            <?php if ($inst_branch !== ''): ?>
                                <span><?php echo html_escape($inst_branch); ?></span>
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
                <a href="<?php echo site_url('institution/login'); ?>" class="btn-pill btn-student-login">Portal Login</a>
                <button type="button" onclick="openAdmissionModal()" class="btn-pill btn-apply-now"><?php echo html_escape($hero_btn); ?></button>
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

        <!-- 1. HERO BANNER -->
        <?php if ($sec_name === 'hero'): ?>
            <section class="hero-banner-wrap" id="heroSlider">
                <div class="container hero-grid">
                    <div class="hero-copy">
                        <div class="hero-badge-tag"><i class="fa-solid fa-graduation-cap"></i> <?php echo html_escape($inst_name . ($inst_branch !== '' ? ' • ' . $inst_branch : '')); ?></div>
                        <h1 class="hero-slide-title"><?php echo html_escape($hero_title); ?></h1>
                        <p class="hero-slide-subtitle"><?php echo html_escape($hero_sub); ?></p>
                        <div class="hero-slide-ctas">
                            <button type="button" onclick="openAdmissionModal()" class="btn-hero-admission"><?php echo html_escape($hero_btn); ?></button>
                            <a href="#about-section" class="btn-hero-learn">Explore Campus</a>
                        </div>
                    </div>

                    <div class="hero-visual">
                        <div class="hero-visual-frame">
                            <?php if ($hero_img !== ''): ?>
                                <img src="<?php echo $hero_img; ?>" alt="<?php echo html_escape($inst_name); ?>">
                            <?php else: ?>
                                <div class="hero-visual-placeholder">
                                    <i class="fa-solid fa-school-flag"></i>
                                    <span>Hero image can be set from Institution Panel</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($features)): ?>
                            <div class="hero-quote-card">
                                <strong><i class="fa-solid fa-circle-check"></i> Why families choose us</strong>
                                <ul>
                                    <?php foreach (array_slice($features, 0, 3) as $hf): ?>
                                        <li><i class="fa-solid fa-check"></i> <?php echo html_escape((string)($hf->title ?? '')); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- STATS STRIP -->
            <?php if (!empty($stats_items)): ?>
                <div class="stats-strip-wrap">
                    <div class="container">
                        <div class="stats-strip">
                            <?php foreach ($stats_items as $st): ?>
                                <?php if ($st['value'] === '') continue; ?>
                                <div class="stat-cell">
                                    <i class="<?php echo html_escape($st['icon']); ?>"></i>
                                    <div class="stat-value"><?php echo html_escape($st['value']); ?></div>
                                    <div class="stat-label"><?php echo html_escape($st['label']); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- LATEST NOTICES TICKER -->
            <?php if ($notice_text !== ''): ?>
                <div class="notices-ticker-bar" style="margin-top:<?php echo !empty($stats_items) ? '34' : '0'; ?>px;">
                    <div class="container">
                        <span class="ticker-badge-red">Latest Notices</span>
                        <div class="ticker-marquee-wrapper">
                            <marquee behavior="scroll" direction="left" scrollamount="5"><?php echo html_escape($notice_text); ?></marquee>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- 2. ABOUT CAMPUS -->
        <?php if ($sec_name === 'about'): ?>
            <section id="about-section" class="section-block-padding">
                <div class="container about-grid">
                    <div class="about-text">
                        <span class="sec-badge-pill">About Us</span>
                        <h2><?php echo html_escape($about_title); ?></h2>
                        <p><?php echo nl2br(html_escape($about_desc)); ?></p>

                        <?php if (!empty($features)): ?>
                            <ul class="about-points">
                                <?php foreach (array_slice($features, 0, 4) as $af): ?>
                                    <li><i class="fa-solid fa-circle-check"></i> <span><strong><?php echo html_escape((string)($af->title ?? '')); ?></strong><?php echo !empty($af->description) ? ' — ' . html_escape((string)$af->description) : ''; ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <a href="#features-section" class="btn-soft-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>

                        <div class="about-sign">
                            <div class="principal-sign-title"><?php echo html_escape($inst_name); ?></div>
                            <span class="principal-designation">Academic Management<?php echo $inst_branch !== '' ? ' • ' . html_escape($inst_branch) : ''; ?></span>
                        </div>
                    </div>

                    <div class="about-visual">
                        <div class="about-visual-main">
                            <?php if ($about_img !== ''): ?>
                                <img src="<?php echo $about_img; ?>" alt="About Campus">
                            <?php else: ?>
                                <i class="fa-solid fa-building-columns"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- 3. FEATURES / FACILITIES -->
        <?php if ($sec_name === 'features'): ?>
            <section id="features-section" class="section-block-padding section-alt">
                <div class="container">
                    <div class="sec-heading-wrapper center">
                        <span class="sec-badge-pill">Our Campus</span>
                        <h2><?php echo html_escape($sec_title ?: 'Facilities & Features'); ?></h2>
                        <p>Everything a modern learner needs, under one roof</p>
                    </div>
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
                </div>
            </section>
        <?php endif; ?>

        <!-- 4. DIGITAL SERVICES -->
        <?php if ($sec_name === 'services'): ?>
            <section id="services-section" class="section-block-padding">
                <div class="container">
                    <div class="sec-heading-wrapper center">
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
                </div>
            </section>
        <?php endif; ?>

        <!-- 5. NOTICE BOARD -->
        <?php if ($sec_name === 'notice'): ?>
            <section id="notice-section" class="section-block-padding section-alt">
                <div class="container">
                    <div class="sec-heading-wrapper center">
                        <span class="sec-badge-pill">Announcements</span>
                        <h2><?php echo html_escape($sec_title ?: 'Notice & Circulars'); ?></h2>
                        <p>Official notices and academic announcements</p>
                    </div>
                    <?php if (!empty($news_list)): ?>
                        <div class="facilities-grid-4">
                            <?php foreach (array_slice($news_list, 0, 4) as $news): ?>
                                <div class="facility-card-item news-card-item" onclick='openNewsModal(<?php echo htmlspecialchars(json_encode((string)($news->title ?? '')), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode((string)($news->category ?? '')), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode((string)($news->publish_date ?? '')), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode((string)($news->content ?? '')), ENT_QUOTES, "UTF-8"); ?>)'>
                                    <div class="news-meta">
                                        <span><?php echo html_escape($news->category ?: 'Notice'); ?></span>
                                        <span class="news-date"><?php echo html_escape((string)($news->publish_date ?? '')); ?></span>
                                    </div>
                                    <h3><?php echo html_escape((string)($news->title ?? '')); ?></h3>
                                    <p><?php echo html_escape(substr(strip_tags((string)($news->content ?? '')), 0, 100)) . '...'; ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- 6. PHOTO GALLERY -->
        <?php if ($sec_name === 'gallery'): ?>
            <section id="gallery-section" class="section-block-padding">
                <div class="container">
                    <div class="sec-heading-wrapper center">
                        <span class="sec-badge-pill">Captured Moments</span>
                        <h2><?php echo html_escape($sec_title ?: 'Our Vibrant Campus Gallery'); ?></h2>
                        <p>Photo gallery of campus celebrations and activities</p>
                    </div>
                    <?php if (!empty($galleries)): ?>
                        <div class="events-photo-grid">
                            <?php foreach (array_slice($galleries, 0, 8) as $g): ?>
                                <div class="event-tile-item" onclick="openLightbox('<?php echo get_inst_img($g->image); ?>', '<?php echo html_escape(addslashes((string)($g->title ?? ''))); ?>')">
                                    <?php if (!empty($g->image)): ?>
                                        <img src="<?php echo get_inst_img($g->image); ?>" alt="<?php echo html_escape((string)($g->title ?? 'Gallery')); ?>" loading="lazy">
                                    <?php endif; ?>
                                    <div class="event-tile-overlay">
                                        <span><?php echo html_escape((string)($g->title ?? '')); ?></span>
                                        <i class="fa-solid fa-expand"></i>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- 7. NEWS & EVENTS -->
        <?php if ($sec_name === 'news'): ?>
            <section id="news-section" class="section-block-padding section-alt">
                <div class="container">
                    <div class="sec-heading-wrapper center">
                        <span class="sec-badge-pill">News & Events</span>
                        <h2><?php echo html_escape($sec_title ?: 'Latest News & Campus Events'); ?></h2>
                        <p>Stories, achievements and upcoming activities</p>
                    </div>
                    <?php if (!empty($news_list)): ?>
                        <div class="facilities-grid-4">
                            <?php foreach (array_slice($news_list, 0, 6) as $news): ?>
                                <div class="facility-card-item news-card-item" onclick='openNewsModal(<?php echo htmlspecialchars(json_encode((string)($news->title ?? '')), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode((string)($news->category ?? '')), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode((string)($news->publish_date ?? '')), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode((string)($news->content ?? '')), ENT_QUOTES, "UTF-8"); ?>)'>
                                    <div class="news-meta">
                                        <span><?php echo html_escape($news->category ?: 'Event'); ?></span>
                                        <span class="news-date"><?php echo html_escape((string)($news->publish_date ?? '')); ?></span>
                                    </div>
                                    <h3><?php echo html_escape((string)($news->title ?? '')); ?></h3>
                                    <p><?php echo html_escape(substr(strip_tags((string)($news->content ?? '')), 0, 110)) . '...'; ?></p>
                                    <span class="btn-soft-link" style="margin-top:12px;">Read More <i class="fa-solid fa-arrow-right"></i></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- 8. TESTIMONIALS -->
        <?php if ($sec_name === 'testimonials'): ?>
            <section id="testimonials-section" class="section-block-padding">
                <div class="container split-grid">
                    <div>
                        <div class="sec-heading-wrapper">
                            <span class="sec-badge-pill">Feedback</span>
                            <h2><?php echo html_escape($sec_title ?: 'What Parents Say'); ?></h2>
                        </div>
                        <?php if (!empty($testimonials)): ?>
                            <?php foreach (array_slice($testimonials, 0, 3) as $t): ?>
                                <div class="testimonial-card">
                                    <div class="testimonial-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                    <p>"<?php echo html_escape((string)($t->quote ?? '')); ?>"</p>
                                    <div class="testimonial-person">
                                        <?php if (!empty($t->avatar)): ?>
                                            <img src="<?php echo get_inst_img($t->avatar); ?>" alt="<?php echo html_escape((string)($t->name ?? '')); ?>">
                                        <?php else: ?>
                                            <div class="testimonial-avatar"><?php echo strtoupper(substr((string)($t->name ?? 'A'), 0, 1)); ?></div>
                                        <?php endif; ?>
                                        <div>
                                            <strong><?php echo html_escape((string)($t->name ?? '')); ?></strong>
                                            <span><?php echo html_escape((string)($t->designation ?? '')); ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div id="faq-section">
                        <div class="sec-heading-wrapper">
                            <span class="sec-badge-pill">FAQ</span>
                            <h2>Frequently Asked Questions</h2>
                        </div>
                        <?php if (!empty($faqs)): ?>
                            <div class="faq-accordion-box">
                                <?php foreach ($faqs as $f): ?>
                                    <div class="faq-item">
                                        <div class="faq-question" onclick="toggleFaq(this)">
                                            <span><?php echo html_escape((string)($f->question ?? '')); ?></span>
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </div>
                                        <div class="faq-answer">
                                            <?php echo html_escape((string)($f->answer ?? '')); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- 9. FAQ (standalone, only when testimonials section is hidden) -->
        <?php if ($sec_name === 'faq'): ?>
            <section id="faq-section" class="section-block-padding">
                <div class="container">
                    <div class="sec-heading-wrapper center">
                        <span class="sec-badge-pill">FAQ</span>
                        <h2><?php echo html_escape($sec_title ?: 'Frequently Asked Questions'); ?></h2>
                        <p>Find answers to common queries</p>
                    </div>
                    <?php if (!empty($faqs)): ?>
                        <div class="faq-accordion-box" style="max-width:820px; margin:0 auto;">
                            <?php foreach ($faqs as $f): ?>
                                <div class="faq-item">
                                    <div class="faq-question" onclick="toggleFaq(this)">
                                        <span><?php echo html_escape((string)($f->question ?? '')); ?></span>
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </div>
                                    <div class="faq-answer">
                                        <?php echo html_escape((string)($f->answer ?? '')); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

    <?php endforeach; ?>

    <!-- CTA BAND -->
    <section class="container" style="padding-bottom: 10px;">
        <div class="cta-band">
            <div>
                <h2>Admission Open for the New Session</h2>
                <p>Submit the online application form and our admission desk will contact you.</p>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="button" onclick="openAdmissionModal()" class="btn-hero-admission"><?php echo html_escape($hero_btn); ?></button>
                <a href="<?php echo site_url('institution/login'); ?>" class="btn-hero-learn">Portal Login</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact-section" class="main-footer">
        <div class="container">
            <div class="footer-cols">
                <div class="footer-col">
                    <div class="footer-brand">
                        <div class="brand-avatar"><?php echo strtoupper(substr($inst_name, 0, 1)); ?></div>
                        <div>
                            <strong><?php echo html_escape($inst_name); ?></strong>
                            <span><?php echo html_escape($inst_branch !== '' ? $inst_branch : 'Official Website'); ?></span>
                        </div>
                    </div>
                    <p class="footer-about-text"><?php echo html_escape($footer_note !== '' ? $footer_note : mb_substr(strip_tags($about_desc), 0, 140)); ?></p>
                    <div class="social-btns">
                        <?php if (!empty($frontend_settings->facebook_url)): ?>
                            <a href="<?php echo html_escape((string)$frontend_settings->facebook_url); ?>" target="_blank" rel="noopener" class="social-btn" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($frontend_settings->youtube_url)): ?>
                            <a href="<?php echo html_escape((string)$frontend_settings->youtube_url); ?>" target="_blank" rel="noopener" class="social-btn" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($frontend_settings->twitter_url)): ?>
                            <a href="<?php echo html_escape((string)$frontend_settings->twitter_url); ?>" target="_blank" rel="noopener" class="social-btn" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <?php if (!empty($menus)): ?>
                        <ul class="footer-nav-list">
                            <?php foreach (array_slice($menus, 0, 6) as $m): ?>
                                <li><a href="<?php echo html_escape((string)($m->link ?? '')); ?>"><?php echo html_escape((string)($m->title ?? '')); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <div class="footer-col">
                    <h4>Portals</h4>
                    <ul class="footer-nav-list">
                        <li><a href="<?php echo site_url('institution/login'); ?>">Student Portal</a></li>
                        <li><a href="<?php echo site_url('institution/login'); ?>">Parent Portal</a></li>
                        <li><a href="<?php echo site_url('institution/login'); ?>">Teacher Portal</a></li>
                        <li><a href="<?php echo site_url('institution/login'); ?>">Admin Panel</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <ul class="footer-info-list">
                        <?php if (!empty($institution->address)): ?>
                            <li><i class="fa-solid fa-location-dot"></i> <span><?php echo html_escape((string)$institution->address); ?></span></li>
                        <?php endif; ?>
                        <?php if (!empty($institution->phone)): ?>
                            <li><i class="fa-solid fa-phone"></i> <span><?php echo html_escape((string)$institution->phone); ?></span></li>
                        <?php endif; ?>
                        <?php if (!empty($institution->email)): ?>
                            <li><i class="fa-solid fa-envelope"></i> <span><?php echo html_escape((string)$institution->email); ?></span></li>
                        <?php endif; ?>
                    </ul>
                    <?php if ($map_embed !== ''): ?>
                        <div class="footer-map-frame">
                            <iframe src="<?php echo html_escape($map_embed); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Campus Location"></iframe>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="footer-bottom-bar">
                <p>&copy; <?php echo date('Y'); ?> <strong style="color:#cbd5e1;"><?php echo html_escape($inst_name); ?></strong>. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Lightbox Modal -->
    <div id="lightboxModal" class="modal-backdrop" onclick="closeModal('lightboxModal')">
        <div class="modal-dialog-box" onclick="event.stopPropagation()" style="text-align: center; max-width: 780px;">
            <button type="button" class="modal-close-btn" onclick="closeModal('lightboxModal')"><i class="fa-solid fa-xmark"></i></button>
            <img id="lightboxImg" src="" alt="" style="width: 100%; max-height: 500px; object-fit: contain; border-radius: 12px; margin-bottom: 14px;">
            <h3 id="lightboxTitle" style="font-size: 18px; font-weight: 800; color: var(--text-heading);"></h3>
        </div>
    </div>

    <!-- Article Modal -->
    <div id="newsModal" class="modal-backdrop" onclick="closeModal('newsModal')">
        <div class="modal-dialog-box" onclick="event.stopPropagation()" style="max-width: 700px;">
            <button type="button" class="modal-close-btn" onclick="closeModal('newsModal')"><i class="fa-solid fa-xmark"></i></button>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                <span id="modalCategory" style="background: rgba(16,185,129,0.12); color: var(--emerald); font-weight: 800; padding: 2px 9px; border-radius: 6px; font-size: 11.5px; text-transform: uppercase;">Category</span>
                <span id="modalDate" style="font-size: 12.5px; color: var(--text-muted);"><i class="fa-regular fa-calendar"></i> Date</span>
            </div>
            <h2 id="modalTitle" style="font-size: 23px; font-weight: 900; color: var(--text-heading); margin-bottom: 14px; line-height: 1.3;">Article Title</h2>
            <div id="modalContent" style="color: var(--text-body); font-size: 14.5px; line-height: 1.8;"></div>
        </div>
    </div>

    <!-- Online Admission Modal -->
    <div id="admissionModal" class="modal-backdrop" onclick="closeModal('admissionModal')">
        <div class="modal-dialog-box" onclick="event.stopPropagation()" style="max-width: 680px;">
            <button type="button" class="modal-close-btn" onclick="closeModal('admissionModal')"><i class="fa-solid fa-xmark"></i></button>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: var(--emerald); display: flex; align-items: center; justify-content: center; font-size: 19px;">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <div>
                    <h2 style="font-size: 19px; font-weight: 800; color: var(--text-heading); margin: 0;">Online Admission Application</h2>
                    <p style="font-size: 12.5px; color: var(--text-muted); margin: 2px 0 0;"><?php echo html_escape($inst_name . ($inst_branch !== '' ? ' - ' . $inst_branch : '')); ?></p>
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
                    <button type="submit" id="admissionSubmitBtn" style="padding: 10px 24px; border-radius: 8px; border: none; background: linear-gradient(135deg, #10b981, #06b6d4); color: #04121b; font-weight: 800; font-size: 13.5px; cursor: pointer; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);">
                        <i class="fa-solid fa-paper-plane" style="margin-right: 5px;"></i> Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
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
                    setTimeout(() => { closeModal('admissionModal'); }, 4000);
                } else {
                    alertBox.style.display = 'block';
                    alertBox.style.background = '#fee2e2';
                    alertBox.style.color = '#b91c1c';
                    alertBox.style.border = '1px solid #fecaca';
                    alertBox.innerHTML = '<i class="fa-solid fa-circle-exclamation" style="margin-right: 6px;"></i> ' + (data.message || 'Submission failed.');
                }
            })
            .catch(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane" style="margin-right: 5px;"></i> Submit Application';
                alertBox.style.display = 'block';
                alertBox.style.background = '#fee2e2';
                alertBox.style.color = '#b91c1c';
                alertBox.style.border = '1px solid #fecaca';
                alertBox.innerHTML = '<i class="fa-solid fa-circle-exclamation" style="margin-right: 6px;"></i> Submission error. Please try again.';
            });
        }

        function toggleFaq(element) {
            const item = element.parentElement;
            const answer = item.querySelector('.faq-answer');
            const isActive = item.classList.contains('active');

            document.querySelectorAll('.faq-item').forEach(i => {
                i.classList.remove('active');
                const a = i.querySelector('.faq-answer');
                if (a) a.style.display = 'none';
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
    </script>
</body>
</html>
