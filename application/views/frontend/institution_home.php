<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo html_escape($title); ?></title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <?php
    if (!function_exists('get_inst_img')) {
        function get_inst_img($path) {
            if (empty($path)) return '';
            if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) return $path;
            return base_url('uploads/' . ltrim($path, '/'));
        }
    }

    // Automatic SEO for every institution
    $seo_inst_name  = trim((string)($institution->school_name ?? $title ?? 'Institution'));
    $seo_branch     = trim((string)($institution->branch_name ?? ''));
    $seo_address    = trim((string)($institution->address ?? ''));
    $seo_phone      = trim((string)($institution->phone ?? ''));
    $seo_email      = trim((string)($institution->email ?? ''));
    $seo_full_title = $seo_inst_name . ($seo_branch !== '' ? ' - ' . $seo_branch : '') . ' | Official Website';
    $seo_desc       = trim((string)($frontend_settings->about_text ?? ($frontend_settings->about_description ?? '')));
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
    $ga_id     = trim((string)($integrations['seo_google_analytics'] ?? ''));
    $gsc_code  = trim((string)($integrations['seo_search_console'] ?? ''));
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
    <script type="application/ld+json"><?php echo json_encode($seo_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP); ?></script>
    <?php if ($ga_id !== ''): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo html_escape($ga_id); ?>"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?php echo html_escape($ga_id); ?>');</script>
    <?php endif; ?>

    <?php
    // ---- All content editable from Institution Panel (frontend_setting + menus/sections/sliders/features/services/testimonials/faqs/galleries/news/classes) ----
    $ex = array();
    if (!empty($frontend_settings->extra_content)) {
        $dec = json_decode((string)$frontend_settings->extra_content, true);
        if (is_array($dec)) { $ex = $dec; }
    }
    $exv = function ($k, $default = '') use ($ex) {
        return (isset($ex[$k]) && trim((string)$ex[$k]) !== '') ? trim((string)$ex[$k]) : $default;
    };

    $inst_name   = trim((string)($institution->school_name ?? ''));
    $inst_branch = trim((string)($institution->branch_name ?? ''));
    $inst_addr   = trim((string)($institution->address ?? ''));
    $inst_phone  = trim((string)($institution->phone ?? ''));
    $inst_email  = trim((string)($institution->email ?? ''));
    $inst_logo   = !empty($institution->logo) ? get_inst_img($institution->logo) : '';

    $hero_title = !empty($frontend_settings->hero_title) ? $frontend_settings->hero_title : $inst_name;
    $hero_sub   = !empty($frontend_settings->hero_subtitle) ? $frontend_settings->hero_subtitle : 'Exam-focused preparation, regular evaluation, and guidance from experienced teachers to build a strong foundation.';
    $hero_btn   = !empty($frontend_settings->hero_button_text) ? $frontend_settings->hero_button_text : 'Apply Now';
    $hero_img   = !empty($frontend_settings->hero_image) ? get_inst_img($frontend_settings->hero_image) : (!empty($sliders[0]->image) ? get_inst_img($sliders[0]->image) : '');

    $nav_login_text       = $exv('nav_login_text', 'Portal Login');
    $hero_pill_text       = $exv('hero_pill_text', $inst_name);
    $hero_ribbon_text     = $exv('hero_ribbon_text', $inst_branch);
    $hero_call_label      = $exv('hero_call_label', 'Call Us');
    $hero_explore_btn     = $exv('hero_explore_btn_text', 'Portal Login');
    $hero_badge_1         = $exv('hero_badge_1', 'Exam Preparation');
    $hero_badge_2         = $exv('hero_badge_2', 'Regular Model Tests');
    $hero_badge_3         = $exv('hero_badge_3', 'Small Batch Care');
    $hero_float_badge     = $exv('hero_float_badge', !empty($frontend_settings->stat_result) ? $frontend_settings->stat_result . ' Success' : 'Quality Education');

    $res_card_title  = $exv('result_card_title', 'Exam Results');
    $res_card_badge  = $exv('result_card_badge', 'A+');
    $res_card_footer = $exv('result_card_footer', 'Check Result Online');
    $res_card_url    = $exv('result_card_url', 'institution/login');
    if (!preg_match('~^(https?://|#|\./|/)~i', $res_card_url)) { $res_card_url = site_url($res_card_url); }
    $res_rows_raw = $exv('result_card_rows', "Bangla | A+\nEnglish | A+\nMathematics | A+\nScience | A+");
    $res_rows = array();
    foreach (preg_split('/\r\n|\r|\n/', $res_rows_raw) as $rl) {
        $rl = trim($rl);
        if ($rl === '') continue;
        $parts = array_map('trim', explode('|', $rl, 2));
        $res_rows[] = array($parts[0], isset($parts[1]) ? $parts[1] : 'A+');
    }

    $prog1_kicker   = $exv('prog1_kicker', 'Kindergarten & Primary');
    $prog1_title    = $exv('prog1_title', 'Play to Class 5');
    $prog1_desc     = $exv('prog1_desc', 'Caring foundation-building learning for young minds');
    $prog1_btn_text = $exv('prog1_btn_text', 'Learn More');
    $prog1_btn_url  = $exv('prog1_btn_url', '#academic-section');
    $prog1_img      = !empty($ex['prog1_image']) ? get_inst_img($ex['prog1_image']) : (!empty($sliders[0]->image) ? get_inst_img($sliders[0]->image) : $hero_img);

    $prog2_kicker   = $exv('prog2_kicker', 'Coaching Program');
    $prog2_title    = $exv('prog2_title', 'Class 6 to 10');
    $prog2_desc     = $exv('prog2_desc', 'Focused academic coaching & exam preparation');
    $prog2_btn_text = $exv('prog2_btn_text', 'Enroll Now');
    $prog2_btn_url  = $exv('prog2_btn_url', '#admission');
    $prog2_chips_raw = $exv('prog2_chips', 'Math, Science, English');
    $prog2_chips     = array_values(array_filter(array_map('trim', explode(',', $prog2_chips_raw))));
    $academic_visible = ($exv('academic_visible', '1') !== '0');
    $footer_col3_raw = $exv('footer_col3_links', "Online Admission | #admission\nOnline Result | #result\nStudent / Parent Portal | institution/login\nNotice Board | #notice-section");
    $footer_col3_links = array();
    foreach (preg_split('/\r\n|\r|\n/', $footer_col3_raw) as $fl) {
        $fl = trim($fl);
        if ($fl === '') continue;
        $parts = array_map('trim', explode('|', $fl, 2));
        $footer_col3_links[] = array($parts[0], isset($parts[1]) ? $parts[1] : '#');
    }

    $about_title        = !empty($frontend_settings->about_title) ? $frontend_settings->about_title : 'Building Strong Foundations for Bright Futures';
    $about_desc         = !empty($frontend_settings->about_description) ? $frontend_settings->about_description : 'We provide a caring, safe, and technology-driven learning environment for students from Play to Class 10.';
    $about_img          = !empty($frontend_settings->about_image) ? get_inst_img($frontend_settings->about_image) : '';
    $about_sub_img      = !empty($ex['about_sub_image']) ? get_inst_img($ex['about_sub_image']) : (!empty($galleries[0]->image) ? get_inst_img($galleries[0]->image) : '');
    $about_badge        = $exv('about_badge', 'About Us');
    $about_btn_text     = $exv('about_btn_text', 'More About Us');
    $about_btn_url      = $exv('about_btn_url', '#academic-section');
    $about_quote        = $exv('about_quote', '');
    $about_quote_author = $exv('about_quote_author', '');

    $prog2_img = !empty($ex['prog2_image']) ? get_inst_img($ex['prog2_image']) : (!empty($sliders[1]->image) ? get_inst_img($sliders[1]->image) : ($about_img !== '' ? $about_img : $hero_img));

    $academic_badge    = $exv('academic_badge', 'Our Academics');
    $academic_title    = $exv('academic_title', 'Class-wise Academic Programs');
    $academic_subtitle = $exv('academic_subtitle', 'Structured teaching and regular assessment at every stage from Play to Class 10.');
    $kg_band_title     = $exv('kg_band_title', 'KINDERGARTEN & PRIMARY');
    $kg_band_subtitle  = $exv('kg_band_subtitle', 'Play to Class 5');
    $sec_band_title    = $exv('sec_band_title', 'COACHING PROGRAM');
    $sec_band_subtitle = $exv('sec_band_subtitle', 'Class 6 to Class 10');
    $kg_card_desc      = $exv('kg_card_desc', 'Strong foundation & regular assessment');
    $sec_card_desc     = $exv('sec_card_desc', 'Regular tests, suggestions & revision');
    $class_more_text   = $exv('class_more_text', 'Details');

    $notice_badge     = $exv('notice_badge', 'Notice Board');
    $notice_all_text  = $exv('notice_all_text', 'View All Notices');
    $gallery_all_text = $exv('gallery_all_text', 'View All Photos');

    $faq_badge         = $exv('faq_badge', 'FAQ');
    $faq_title         = $exv('faq_title', 'Frequently Asked Questions');
    $faq_subtitle      = $exv('faq_subtitle', 'Find answers to common questions about admission, classes, results, and the portal.');
    $faq_call_label    = $exv('faq_call_label', 'Need more help? Call us');
    $faq_call_btn_text = $exv('faq_call_btn_text', 'Contact Directly');
    $contact_note      = $exv('contact_note', 'Visit our campus office or reach out by phone or email.');
    $contact_btn_text  = $exv('contact_btn_text', 'Send Message');

    $footer_col2_title = $exv('footer_col2_title', 'Quick Links');
    $footer_col3_title = $exv('footer_col3_title', 'Our Services');
    $footer_col4_title = $exv('footer_col4_title', 'Contact Us');
    $office_hours      = $exv('office_hours', '');
    $footer_copyright  = $exv('footer_copyright', 'All rights reserved.');
    $privacy_text      = $exv('privacy_text', 'Privacy Policy');
    $privacy_url       = $exv('privacy_url', '#');
    $terms_text        = $exv('terms_text', 'Terms of Use');
    $terms_url         = $exv('terms_url', '#');

    $map_embed   = trim((string)($frontend_settings->map_embed_url ?? ''));
    $footer_note = trim((string)($frontend_settings->footer_note ?? ''));
    $notice_text = !empty($frontend_settings->notice_text) ? trim((string)$frontend_settings->notice_text) : '';

    // Split classes into Kindergarten/Primary (numeric <= 5) and Coaching/Secondary (numeric >= 6)
    $kg_classes = array();
    $sec_classes = array();
    if (!empty($classes)) {
        foreach ($classes as $c) {
            $num = isset($c->numeric_name) ? intval($c->numeric_name) : -1;
            if ($num >= 6) {
                $sec_classes[] = $c;
            } else {
                $kg_classes[] = $c;
            }
        }
    }
    $kg_colors  = array('#f97316', '#2563eb', '#10b981', '#7c3aed', '#f59e0b');
    $sec_colors = array('#2563eb', '#f97316', '#10b981', '#7c3aed', '#ea580c');
    $feature_icon_colors = array('#2563eb', '#f97316', '#0ea5e9', '#7c3aed');
    $service_icon_colors = array('#38bdf8', '#f97316', '#60a5fa', '#fb923c');

    $visible_sections = array();
    if (!empty($sections)) {
        foreach ($sections as $s) {
            if ($s->is_visible == 1) {
                $visible_sections[$s->section_name] = $s;
            }
        }
    }
    $has_sec = function ($name) use ($visible_sections, $sections) {
        if (empty($sections)) return true;
        return isset($visible_sections[$name]);
    };
    $sec_title_of = function ($name, $fallback) use ($visible_sections) {
        if (isset($visible_sections[$name]) && !empty($visible_sections[$name]->section_title)) {
            return $visible_sections[$name]->section_title;
        }
        return $fallback;
    };
    ?>

    <style>
        :root {
            --navy: #0a2a6b;
            --navy-dark: #071e4d;
            --navy-mid: #103a8f;
            --orange: #f97316;
            --orange-dark: #ea580c;
            --sky: #e8f1ff;
            --bg-soft: #f4f8ff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --white: #ffffff;
        }

        html { scroll-behavior: smooth; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        [id$="-section"] { scroll-margin-top: 86px; }

        body {
            font-family: 'Hind Siliguri', 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            background: #ffffff;
            line-height: 1.58;
            font-size: 16px;
            overflow-x: hidden;
        }

        a { color: inherit; text-decoration: none; }

        .container {
            width: 100%;
            max-width: 1480px;
            margin: 0 auto;
            padding: 0 28px;
        }

        /* ========== TOP BAR ========== */
        .topbar {
            background: var(--navy-dark);
            color: #dbeafe;
            font-size: 12.5px;
            padding: 7px 0;
        }
        .topbar-inner {
            display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap;
        }
        .topbar-left, .topbar-right {
            display: flex; align-items: center; gap: 18px; flex-wrap: wrap;
        }
        .topbar i { color: var(--orange); margin-right: 5px; }
        .topbar a:hover { color: #ffffff; }
        .topbar-branch {
            border-left: 1px solid rgba(255,255,255,0.2);
            padding-left: 14px;
            color: #93c5fd;
            font-weight: 600;
        }

        /* ========== NAVBAR ========== */
        .header-navbar {
            background: #ffffff;
            position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 4px 18px rgba(10, 42, 107, 0.07);
            border-bottom: 1px solid #eef2f7;
        }
        .nav-inner {
            display: flex; align-items: center; justify-content: space-between;
            gap: 18px; height: 74px;
        }
        .brand-link { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .brand-logo-img { max-height: 50px; max-width: 190px; object-fit: contain; }
        .brand-avatar {
            width: 44px; height: 44px; border-radius: 50%;
            background: linear-gradient(135deg, var(--navy), var(--navy-mid));
            color: #fff; font-weight: 800; font-size: 19px;
            display: flex; align-items: center; justify-content: center;
            border: 2px solid var(--orange);
            flex-shrink: 0;
        }
        .brand-text strong {
            display: block; color: var(--navy); font-size: 15.5px; font-weight: 700; line-height: 1.2;
            white-space: normal;
        }
        .brand-text span {
            display: block; font-size: 11.5px; color: var(--muted);
            white-space: normal;
        }

        .nav-links {
            display: flex; align-items: center; gap: 18px; list-style: none;
        }
        .nav-links a {
            font-size: 15.5px; font-weight: 600; color: #1e293b;
            padding: 6px 2px; position: relative; white-space: nowrap;
            transition: color 0.2s;
        }
        .nav-links a:hover, .nav-links a.active { color: var(--orange); }
        .nav-links a.active::after {
            content: ''; position: absolute; left: 0; right: 0; bottom: -2px;
            height: 2.5px; border-radius: 4px; background: var(--orange);
        }

        .nav-actions { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .btn-nav-login {
            display: inline-flex; align-items: center; gap: 6px;
            border: 1.5px solid #cbd5e1; background: #fff; color: var(--navy);
            padding: 7px 16px; border-radius: 999px;
            font-size: 13px; font-weight: 700; transition: all 0.2s; white-space: nowrap;
        }
        .btn-nav-login:hover { border-color: var(--navy); background: #f8fafc; }
        .btn-nav-apply {
            display: inline-flex; align-items: center; gap: 6px;
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            color: #fff; border: none; cursor: pointer;
            padding: 8px 18px; border-radius: 999px;
            font-family: inherit; font-size: 13.5px; font-weight: 700;
            box-shadow: 0 6px 16px rgba(249, 115, 22, 0.3);
            transition: transform 0.2s; white-space: nowrap;
        }
        .btn-nav-apply:hover { transform: translateY(-1px); }

        .mobile-menu-toggle {
            display: none; align-items: center; justify-content: center;
            width: 40px; height: 40px; border-radius: 10px;
            border: 1.5px solid #cbd5e1; background: #fff; color: var(--navy);
            font-size: 18px; cursor: pointer; flex-shrink: 0;
        }
        .mobile-drawer {
            display: none; background: #fff;
            border-top: 1px solid #e2e8f0;
            box-shadow: 0 14px 28px rgba(10,42,107,0.12);
            padding: 12px 18px 18px;
        }
        .mobile-drawer.open { display: block; }
        .mobile-drawer ul { list-style: none; display: flex; flex-direction: column; gap: 4px; margin-bottom: 12px; }
        .mobile-drawer a {
            display: block; padding: 10px 12px; border-radius: 8px;
            font-size: 15.5px; font-weight: 600; color: var(--navy);
        }
        .mobile-drawer a:hover { background: #eff6ff; color: var(--orange); }

        /* ========== HERO ========== */
        .hero-wrap {
            position: relative;
            background: linear-gradient(155deg, #f0f6ff 0%, #dceaff 48%, #f7fbff 100%);
            padding: 28px 0 26px;
            overflow: hidden;
        }
        .hero-wrap::before {
            content: ''; position: absolute; right: -8%; top: -22%;
            width: 58%; height: 118%; border-radius: 50%;
            background: radial-gradient(circle, rgba(10,42,107,0.16) 0%, rgba(16,58,143,0.06) 55%, transparent 72%);
            pointer-events: none;
        }
        .hero-wrap::after {
            content: ''; position: absolute; left: -120px; bottom: -140px;
            width: 420px; height: 420px; border-radius: 50%;
            background: radial-gradient(circle, rgba(59,130,246,0.16), transparent 68%);
            pointer-events: none;
        }
        .hero-dots {
            position: absolute; width: 92px; height: 92px; opacity: 0.55; pointer-events: none;
            background-image: radial-gradient(var(--orange) 2.2px, transparent 2.2px);
            background-size: 16px 16px;
        }
        .hero-dots.tl { left: 10px; top: 22px; }
        .hero-dots.br { right: 14px; bottom: 26px; background-image: radial-gradient(var(--navy) 2.2px, transparent 2.2px); }

        .hero-grid {
            display: grid; grid-template-columns: 1fr 1.05fr;
            gap: clamp(24px, 3vw, 56px); align-items: center; position: relative; z-index: 2;
        }
        .hero-pill {
            display: inline-flex; align-items: center; gap: 8px;
            background: #ffffff; border: 1px solid #dbeafe;
            border-radius: 999px; padding: 5px 14px 5px 6px;
            font-size: 13px; font-weight: 700; color: var(--navy);
            box-shadow: 0 4px 12px rgba(10,42,107,0.06);
            margin-bottom: 16px;
        }
        .hero-pill .pill-ico {
            width: 26px; height: 26px; border-radius: 50%;
            background: var(--orange); color: #fff;
            display: inline-flex; align-items: center; justify-content: center; font-size: 12px;
        }
        .hero-title {
            font-size: 52px; font-weight: 700; color: var(--navy);
            line-height: 1.12; margin-bottom: 12px; letter-spacing: -0.4px;
        }
        .hero-ribbon {
            display: inline-block;
            background: linear-gradient(135deg, var(--navy), var(--navy-mid));
            color: #ffffff;
            font-size: 31px; font-weight: 700;
            padding: 8px 24px; border-radius: 10px;
            transform: skewX(-6deg);
            margin-bottom: 16px;
            box-shadow: 0 10px 22px rgba(10, 42, 107, 0.22);
            border-right: 6px solid var(--orange);
        }
        .hero-ribbon span { display: inline-block; transform: skewX(6deg); }
        .hero-sub {
            font-size: 17px; color: #334155; max-width: 560px;
            margin-bottom: 22px; line-height: 1.65;
        }
        .hero-ctas { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }
        .btn-cta-orange {
            display: inline-flex; align-items: center; gap: 8px;
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            color: #fff; border: none; cursor: pointer; font-family: inherit;
            padding: 12px 24px; border-radius: 999px;
            font-size: 14.5px; font-weight: 700;
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.34);
            transition: transform 0.2s;
        }
        .btn-cta-orange:hover { transform: translateY(-2px); }
        .btn-cta-outline {
            display: inline-flex; align-items: center; gap: 7px;
            background: #fff; border: 1.5px solid #cbd5e1; color: var(--navy);
            padding: 11px 20px; border-radius: 999px;
            font-size: 14px; font-weight: 700; transition: all 0.2s;
        }
        .btn-cta-outline:hover { border-color: var(--navy); }
        .hero-ctas .btn-cta-orange { padding: 9px 16px; font-size: 13px; gap: 5px; }
        .hero-ctas .btn-cta-orange i { font-size: 11px; }
        .hero-ctas .btn-cta-outline { padding: 8px 13px; font-size: 12.5px; gap: 5px; }
        .hero-ctas .btn-cta-outline i { font-size: 12px; }
        .hero-call {
            display: inline-flex; align-items: center; gap: 5px;
            color: var(--navy); font-weight: 700; font-size: 13px;
            white-space: nowrap;
        }
        .hero-call .call-ico {
            width: 28px; height: 28px; border-radius: 50%;
            background: var(--navy); color: #fff;
            display: flex; align-items: center; justify-content: center; font-size: 11px;
            flex-shrink: 0;
        }
        .hero-call small { display: block; font-size: 9.5px; color: var(--muted); font-weight: 600; line-height: 1.1; }

        .hero-badges { display: flex; gap: 18px; flex-wrap: wrap; }
        .hero-mini-badge {
            display: inline-flex; align-items: center; gap: 7px;
            font-size: 13px; font-weight: 600; color: #334155;
        }
        .hero-mini-badge i { color: var(--navy); }

        .hero-visual { position: relative; padding: 16px 22px 26px 14px; }
        .hero-visual::before {
            content: '';
            position: absolute; z-index: 5; top: 4px; left: 60%;
            width: 18px; height: 56px;
            background: linear-gradient(180deg, #fb923c 0%, #f97316 45%, #ea580c 100%);
            clip-path: polygon(0 0, 100% 0, 100% 100%, 50% 76%, 0 100%);
            pointer-events: none;
        }
        .hero-photo-ring {
            position: relative; z-index: 1;
            border-radius: 5px;
            overflow: hidden;
            border: 12px solid #fdfbf7;
            box-shadow:
                0 0 0 1px rgba(10, 42, 107, 0.55),
                5px 5px 0 0 #f1ece1,
                6px 6px 0 0 rgba(10, 42, 107, 0.5),
                10px 12px 0 0 #e6e0d2,
                11px 13px 0 0 rgba(10, 42, 107, 0.45),
                14px 16px 0 0 var(--navy),
                0 30px 54px rgba(10, 42, 107, 0.26);
            aspect-ratio: 16 / 10;
            background: linear-gradient(135deg, #103a8f, #0a2a6b);
            display: flex; align-items: center; justify-content: center;
        }
        .hero-photo-ring::before {
            content: '';
            position: absolute; inset: 0; z-index: 3; pointer-events: none;
            background: linear-gradient(90deg,
                rgba(10,42,107,0.14) 0%,
                transparent 11%,
                transparent 47.4%,
                rgba(10,42,107,0.24) 49.6%,
                rgba(255,255,255,0.6) 50%,
                rgba(10,42,107,0.24) 50.4%,
                transparent 52.6%,
                transparent 89%,
                rgba(10,42,107,0.14) 100%);
        }
        .hero-photo-ring::after {
            content: '';
            position: absolute; right: 0; bottom: 0; z-index: 4; pointer-events: none;
            width: 46px; height: 46px;
            background: linear-gradient(135deg, #fffdf8 0%, #f1ece1 42%, #cfc7b6 100%);
            clip-path: polygon(100% 0, 100% 100%, 0 100%);
        }
        .hero-book-pageno {
            position: absolute; bottom: 8px; z-index: 5; pointer-events: none;
            font-size: 10.5px; font-weight: 700; letter-spacing: 0.3px;
            color: var(--navy); background: rgba(255, 255, 255, 0.88);
            padding: 1px 8px; border-radius: 999px; line-height: 1.5;
        }
        .hero-book-pageno-l { left: 10px; }
        .hero-book-pageno-r { right: 56px; }
        .hero-photo-ring img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .hero-slide-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0; transition: opacity 0.6s ease; pointer-events: none; }
        .hero-slide-img.active { opacity: 1; }
        .hero-slider-btn {
            position: absolute; top: 50%; transform: translateY(-50%); z-index: 4;
            width: 36px; height: 36px; border-radius: 50%; border: none; cursor: pointer;
            background: rgba(10,42,107,0.72); color: #fff; font-size: 13px;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.2s;
        }
        .hero-slider-btn:hover { background: var(--orange); }
        .hero-slider-btn.prev { left: 12px; }
        .hero-slider-btn.next { right: 12px; }
        .hero-slider-dots {
            position: absolute; bottom: 12px; right: 18px; z-index: 4;
            display: flex; gap: 6px;
        }
        .hero-slider-dot {
            width: 9px; height: 9px; border-radius: 999px; border: none; cursor: pointer;
            background: rgba(255,255,255,0.6); transition: all 0.2s;
        }
        .hero-slider-dot.active { width: 22px; background: var(--orange); }

        /* ========== TESTIMONIALS ========== */
        .testi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .testi-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
            padding: 20px; box-shadow: 0 8px 22px rgba(10,42,107,0.06);
            display: flex; flex-direction: column; justify-content: space-between;
            transition: transform 0.2s, border-color 0.2s;
        }
        .testi-card:hover { transform: translateY(-3px); border-color: #fdba74; }
        .testi-stars { color: #f59e0b; font-size: 12.5px; margin-bottom: 10px; letter-spacing: 2px; }
        .testi-quote { font-size: 14px; color: #334155; line-height: 1.65; margin-bottom: 16px; font-style: italic; }
        .testi-person { display: flex; align-items: center; gap: 11px; border-top: 1px solid #f1f5f9; padding-top: 12px; }
        .testi-avatar {
            width: 42px; height: 42px; border-radius: 50%; flex-shrink: 0;
            background: linear-gradient(135deg, var(--navy), var(--navy-mid));
            color: #fff; font-weight: 800; font-size: 16px;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; border: 2px solid #fed7aa;
        }
        .testi-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .testi-person strong { display: block; font-size: 14px; color: var(--navy); line-height: 1.2; }
        .testi-person span { display: block; font-size: 12px; color: var(--muted); }
        @media (max-width: 1024px) { .testi-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 640px) { .testi-grid { grid-template-columns: 1fr; } }
        .hero-photo-empty { color: rgba(255,255,255,0.65); text-align: center; padding: 20px; }
        .hero-photo-empty i { font-size: 48px; margin-bottom: 10px; display: block; color: var(--orange); }

        .hero-float-top {
            position: absolute; top: 16px; right: 16px; z-index: 3;
            background: #fff; border-radius: 999px;
            padding: 8px 16px; font-size: 13px; font-weight: 700; color: var(--navy);
            box-shadow: 0 12px 26px rgba(10,42,107,0.18);
            border: 1px solid #e2e8f0;
            display: flex; align-items: center; gap: 7px;
        }
        .hero-float-top i { color: var(--orange); }

        .hero-cta-result-row {
            display: flex; align-items: flex-start; justify-content: space-between;
            gap: 20px; flex-wrap: wrap;
        }
        .hero-cta-col { flex: 1; min-width: 260px; }
        .hero-result-card {
            position: relative; z-index: 2; flex-shrink: 0;
            width: 230px; margin-top: -64px;
            background: #fff; border-radius: 16px;
            box-shadow: 0 16px 34px rgba(10, 42, 107, 0.16);
            border: 1px solid #e2e8f0; overflow: hidden;
        }
        @media (max-width: 640px) {
            .hero-result-card { width: 100%; max-width: 100%; }
        }
        .hero-result-head {
            background: var(--navy); color: #fff;
            padding: 10px 14px; display: flex; align-items: center; justify-content: space-between;
            font-size: 13px; font-weight: 700;
        }
        .hero-result-head .gpa-chip {
            background: #10b981; color: #fff; font-size: 11px; font-weight: 800;
            padding: 2px 9px; border-radius: 999px;
        }
        .hero-result-body { padding: 8px 14px; }
        .res-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 5px 0; border-bottom: 1px dashed #eef2f7; font-size: 13px; font-weight: 600;
            color: var(--navy);
        }
        .res-row:last-child { border-bottom: none; }
        .res-grade {
            background: var(--orange); color: #fff; font-size: 10.5px; font-weight: 800;
            min-width: 26px; height: 20px; padding: 0 6px; border-radius: 5px;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .hero-result-foot {
            display: block; text-align: center; background: #f1f5f9;
            padding: 9px 12px; font-size: 12.5px; font-weight: 700; color: var(--navy);
            border-top: 1px solid #e2e8f0;
        }
        .hero-result-foot:hover { background: #e2e8f0; }

        /* ========== DUAL PROGRAM CARDS ========== */
        .program-cards-row {
            display: grid; grid-template-columns: 1fr 1fr; gap: 18px;
            margin-top: 32px; position: relative; z-index: 3;
        }
        .prog-card {
            border-radius: 18px; overflow: hidden;
            display: grid; grid-template-columns: 0.92fr 1.08fr;
            min-height: 176px;
            box-shadow: 0 12px 28px rgba(10, 42, 107, 0.11);
            border: 1px solid #dbeafe;
        }
        .prog-card.light { background: linear-gradient(135deg, #ffffff 0%, #eaf2ff 100%); }
        .prog-card.dark {
            background: linear-gradient(135deg, #061c47 0%, #0b2e75 62%, #1344a6 100%);
            color: #fff; border-color: var(--navy);
            grid-template-columns: 1.08fr 0.92fr;
        }
        .prog-card-chips { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 12px; }
        .prog-chip {
            background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.22);
            color: #e0f2fe; font-size: 11px; font-weight: 700;
            padding: 3px 9px; border-radius: 999px;
            display: inline-flex; align-items: center; gap: 4px;
        }
        .prog-chip i { color: #fb923c; font-size: 10px; }
        .prog-card-img { background: #dbeafe; overflow: hidden; position: relative; }
        .prog-card-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .prog-card-img .img-ph {
            width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;
            color: var(--navy); font-size: 38px; opacity: 0.4;
        }
        .prog-card.dark .prog-card-img .img-ph { color: #fff; }
        .prog-card-body { padding: 20px; display: flex; flex-direction: column; justify-content: center; }
        .prog-kicker {
            font-size: 10.5px; font-weight: 800; letter-spacing: 0.6px; text-transform: uppercase;
            color: var(--muted); margin-bottom: 4px;
        }
        .prog-card.dark .prog-kicker {
            display: inline-block; align-self: flex-start;
            background: var(--orange); color: #fff; padding: 2px 9px; border-radius: 999px;
        }
        .prog-card h3 { font-size: 24px; font-weight: 700; color: var(--navy); line-height: 1.2; margin-bottom: 4px; }
        .prog-card.dark h3 { color: #fb923c; }
        .prog-card p { font-size: 14px; color: var(--muted); margin-bottom: 12px; }
        .prog-card.dark p { color: #cbd5e1; }
        .prog-btn-light {
            align-self: flex-start; display: inline-flex; align-items: center; gap: 6px;
            border: 1.5px solid #cbd5e1; border-radius: 999px; padding: 6px 14px;
            font-size: 12.5px; font-weight: 700; color: var(--navy);
        }
        .prog-btn-light:hover { border-color: var(--navy); }
        .prog-btn-dark {
            align-self: flex-start; display: inline-flex; align-items: center; gap: 6px;
            background: var(--orange); color: #fff; border: none; cursor: pointer; font-family: inherit;
            border-radius: 999px; padding: 7px 16px; font-size: 12.5px; font-weight: 700;
        }

        /* ========== 4 FEATURE TILES ========== */
        .feature-strip {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px;
            margin: 18px 0 14px;
        }
        .feat-tile {
            background: #fff; border: 1px solid #e5edf8; border-radius: 14px;
            padding: 14px 16px; display: flex; align-items: center; gap: 12px;
            box-shadow: 0 4px 14px rgba(10,42,107,0.04);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .feat-tile:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(10,42,107,0.09); }
        .feat-ico {
            width: 44px; height: 44px; border-radius: 12px; color: #fff;
            display: flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0;
        }
        .feat-tile strong { display: block; font-size: 15.5px; color: var(--navy); line-height: 1.25; }
        .feat-tile span { display: block; font-size: 13px; color: var(--muted); }

        /* ========== DARK NAVY SERVICE BAR ========== */
        .service-bar {
            background: linear-gradient(135deg, var(--navy-dark), var(--navy-mid));
            border-radius: 14px; padding: 16px 20px;
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px;
            box-shadow: 0 12px 26px rgba(10, 42, 107, 0.2);
            margin-bottom: 10px;
        }
        .srv-item {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            padding: 4px 12px; border-right: 1px solid rgba(255,255,255,0.14);
            color: #fff; transition: opacity 0.2s;
        }
        .srv-item:last-child { border-right: none; }
        .srv-item:hover { opacity: 0.88; }
        .srv-left { display: flex; align-items: center; gap: 11px; }
        .srv-ico {
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 17px; flex-shrink: 0;
        }
        .srv-item strong { display: block; font-size: 13.5px; line-height: 1.2; }
        .srv-item small { display: block; font-size: 11.5px; color: #bfdbfe; }
        .srv-item > i { font-size: 12px; color: rgba(255,255,255,0.65); }

        /* ========== NOTICE TICKER ========== */
        .ticker-bar {
            background: #fff7ed; border: 1px solid #fed7aa; border-radius: 12px;
            padding: 8px 14px; margin: 16px 0 0;
            display: flex; align-items: center; gap: 12px;
        }
        .ticker-pill {
            background: var(--orange); color: #fff; font-size: 11.5px; font-weight: 700;
            padding: 3px 12px; border-radius: 999px; flex-shrink: 0;
        }
        .ticker-bar marquee { font-size: 13.5px; font-weight: 600; color: var(--navy); }

        /* ========== SECTION SHARED ========== */
        .section-pad { padding: 44px 0; position: relative; }
        .sec-head-center { text-align: center; margin-bottom: 24px; }
        .sec-pill {
            display: inline-block; padding: 4px 16px; border-radius: 999px;
            font-size: 12.5px; font-weight: 700; margin-bottom: 10px;
        }
        .sec-pill.blue { background: #eaf2ff; color: var(--navy); border: 1px solid #cfe0ff; }
        .sec-pill.orange { background: var(--orange); color: #fff; }
        .sec-head-center h2 {
            font-size: 38px; font-weight: 700; color: var(--navy);
            display: inline-block; position: relative; padding-bottom: 8px;
        }
        .sec-head-center h2::after {
            content: ''; position: absolute; left: 10%; right: 10%; bottom: 0;
            height: 3.5px; border-radius: 4px; background: var(--orange);
        }
        .sec-head-center p { color: var(--muted); font-size: 16px; margin-top: 8px; }

        /* ========== ABOUT ========== */
        .about-bg {
            background: radial-gradient(700px 360px at 8% 50%, #e4efff 0%, transparent 70%), #f8fbff;
        }
        .about-grid {
            display: grid; grid-template-columns: 1fr 1.08fr; gap: 36px; align-items: center;
        }
        .about-collage { position: relative; min-height: 310px; }
        .collage-main {
            width: 82%; aspect-ratio: 4/3; border-radius: 26px; overflow: hidden;
            border: 5px solid #fff; box-shadow: 0 20px 44px rgba(10,42,107,0.16);
            background: #dbeafe; display: flex; align-items: center; justify-content: center;
        }
        .collage-main img { width: 100%; height: 100%; object-fit: cover; }
        .collage-main i { font-size: 56px; color: var(--navy); opacity: 0.35; }
        .collage-sub {
            position: absolute; right: 0; bottom: 0; width: 46%; aspect-ratio: 4/3;
            border-radius: 20px; overflow: hidden;
            border: 5px solid #fff; box-shadow: 0 14px 30px rgba(10,42,107,0.16);
            background: #e2e8f0;
        }
        .collage-sub img { width: 100%; height: 100%; object-fit: cover; }
        .collage-badge {
            position: absolute; left: 8px; bottom: 16px;
            background: #fff; border-radius: 12px; padding: 9px 14px;
            box-shadow: 0 10px 24px rgba(10,42,107,0.14);
            display: flex; align-items: center; gap: 9px; max-width: 230px;
        }
        .collage-badge img { width: 34px; height: 34px; object-fit: contain; }
        .collage-badge strong { display: block; font-size: 12px; color: var(--navy); line-height: 1.2; }
        .collage-badge span { display: block; font-size: 10.5px; color: var(--muted); }

        .about-copy h2 { font-size: 40px; font-weight: 700; color: var(--navy); line-height: 1.2; margin-bottom: 14px; }
        .about-copy h2 span { color: var(--navy-mid); border-bottom: 3px solid var(--orange); }
        .about-copy > p { font-size: 16.5px; color: #334155; margin-bottom: 20px; line-height: 1.72; }
        .about-bottom { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 18px; align-items: center; }
        .about-checks { list-style: none; display: flex; flex-direction: column; gap: 9px; margin-bottom: 18px; }
        .about-checks li { display: flex; align-items: center; gap: 9px; font-size: 14px; font-weight: 600; color: #1e293b; }
        .about-checks li i { color: var(--orange); font-size: 15px; }
        .quote-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
            padding: 18px 14px; text-align: center;
            box-shadow: 0 10px 24px rgba(10,42,107,0.08);
        }
        .quote-card .q-avatar {
            width: 58px; height: 58px; border-radius: 50%; margin: 0 auto 10px;
            background: linear-gradient(135deg, var(--navy), var(--navy-mid));
            color: #fff; font-weight: 800; font-size: 22px;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; border: 3px solid #fed7aa;
        }
        .quote-card .q-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .quote-card p { font-size: 12.5px; color: #334155; font-style: italic; margin-bottom: 6px; }
        .quote-card strong { font-size: 12px; color: var(--navy); }

        /* ========== ACADEMIC CLASSES ========== */
        .class-band-head {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 7px 18px 7px 8px; border-radius: 10px;
            font-size: 15px; font-weight: 700; margin-bottom: 16px;
        }
        .class-band-head.light { background: #fff; border: 1px solid #e2e8f0; color: var(--navy); box-shadow: 0 4px 12px rgba(10,42,107,0.05); }
        .class-band-head.dark { background: var(--navy); color: #fff; padding-left: 18px; }
        .class-band-head .band-ico {
            width: 30px; height: 30px; border-radius: 8px;
            background: var(--orange); color: #fff;
            display: flex; align-items: center; justify-content: center; font-size: 14px;
        }
        .class-grid-5 {
            display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px;
            margin-bottom: 20px;
        }
        .class-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 14px;
            overflow: hidden; text-align: center;
            box-shadow: 0 6px 18px rgba(10,42,107,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex; flex-direction: column;
        }
        .class-card:hover { transform: translateY(-4px); box-shadow: 0 14px 30px rgba(10,42,107,0.12); }
        .class-card-top {
            height: 112px; position: relative; overflow: hidden;
            background: #dbeafe; display: flex; align-items: center; justify-content: center;
        }
        .class-card-top img { width: 100%; height: 100%; object-fit: cover; }
        .class-card-top .c-ph { font-size: 32px; color: var(--navy); opacity: 0.35; }
        .class-num-badge {
            position: absolute; top: 8px; left: 8px;
            width: 30px; height: 30px; border-radius: 8px;
            color: #fff; font-weight: 800; font-size: 14px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .class-card-body { padding: 14px 12px 12px; flex: 1; display: flex; flex-direction: column; }
        .class-card-body h4 { font-size: 17px; font-weight: 700; margin-bottom: 4px; }
        .class-card-body p { font-size: 12px; color: var(--muted); flex: 1; margin-bottom: 10px; }
        .class-more {
            display: block; border-top: 1px solid #f1f5f9; padding-top: 8px;
            font-size: 12.5px; font-weight: 700; color: var(--navy);
        }
        .class-more:hover { color: var(--orange); }

        /* ========== NOTICE & GALLERY ========== */
        .notice-gallery-bg {
            background: linear-gradient(180deg, #e2eeff 0%, #f3f8ff 52%, #ffffff 100%);
            border-radius: 56px 56px 0 0;
            border-top: 3px solid rgba(10,42,107,0.08);
            position: relative;
        }
        /* ========== WAVE TOP ========== */
        .wave-top { line-height: 0; margin-top: 26px; background: #fff; }
        .wave-top svg { width: 100%; height: 60px; display: block; }
        .ng-head-row {
            display: flex; align-items: flex-end; justify-content: space-between;
            gap: 12px; margin-bottom: 16px; flex-wrap: wrap;
        }
        .ng-links a {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 13.5px; font-weight: 700; color: var(--navy); margin-left: 16px;
        }
        .ng-links a:hover { color: var(--orange); }
        .notice-cards-row {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 18px;
        }
        .notice-card {
            background: #fff; border: 1px solid #dbeafe; border-radius: 14px;
            padding: 16px; cursor: pointer;
            box-shadow: 0 6px 16px rgba(10,42,107,0.05);
            transition: transform 0.2s, border-color 0.2s;
        }
        .notice-card:hover { transform: translateY(-3px); border-color: var(--orange); }
        .notice-card .n-meta {
            display: flex; align-items: center; gap: 8px;
            font-size: 11.5px; font-weight: 700; color: var(--orange); margin-bottom: 6px;
        }
        .notice-card .n-meta span.n-date { color: var(--muted); }
        .notice-card h4 { font-size: 15.5px; font-weight: 700; color: var(--navy); margin-bottom: 5px; }
        .notice-card p { font-size: 12.5px; color: var(--muted); }

        .gallery-grid-3 {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;
        }
        .gal-tile {
            position: relative; border-radius: 14px; overflow: hidden;
            height: 205px; cursor: pointer;
            border: 3px solid #fff;
            box-shadow: 0 10px 24px rgba(10,42,107,0.1);
            background: #dbeafe;
        }
        .gal-tile img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.35s; }
        .gal-tile:hover img { transform: scale(1.06); }
        .gal-cap {
            position: absolute; left: 10px; bottom: 10px;
            background: var(--navy); color: #fff;
            font-size: 12px; font-weight: 700; padding: 4px 12px; border-radius: 999px;
        }

        /* ========== FAQ ========== */
        .faq-grid { display: grid; grid-template-columns: 0.78fr 1.22fr; gap: 30px; align-items: start; }
        .faq-side h2 { font-size: 32px; font-weight: 700; color: var(--navy); margin-bottom: 8px; line-height: 1.2; }
        .faq-side > p { font-size: 14px; color: var(--muted); margin-bottom: 18px; }
        .faq-call-card {
            background: linear-gradient(135deg, var(--navy-dark), var(--navy-mid));
            border-radius: 16px; padding: 18px; color: #fff;
            box-shadow: 0 14px 28px rgba(10,42,107,0.22);
        }
        .faq-call-top { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
        .faq-call-top i { font-size: 26px; color: #fff; }
        .faq-call-top small { display: block; font-size: 12px; color: #bfdbfe; }
        .faq-call-top strong { font-size: 20px; font-weight: 700; letter-spacing: 0.3px; }
        .faq-call-btn {
            display: flex; align-items: center; justify-content: center; gap: 7px;
            width: 100%; background: var(--orange); color: #fff;
            border-radius: 999px; padding: 9px 14px; font-size: 13.5px; font-weight: 700;
        }

        .faq-item {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 12px;
            margin-bottom: 10px; overflow: hidden; transition: all 0.2s;
        }
        .faq-item.active { border-color: #fb923c; background: #fff7ed; box-shadow: 0 8px 20px rgba(249,115,22,0.1); }
        .faq-q {
            padding: 15px 18px; display: flex; align-items: center; justify-content: space-between; gap: 12px;
            cursor: pointer; font-weight: 700; font-size: 16px; color: var(--navy); user-select: none;
        }
        .faq-q .q-num { color: var(--navy); margin-right: 6px; }
        .faq-q .q-ico {
            width: 26px; height: 26px; border-radius: 50%; flex-shrink: 0;
            background: #eff6ff; color: var(--navy);
            display: flex; align-items: center; justify-content: center; font-size: 11px;
            transition: transform 0.2s, background 0.2s;
        }
        .faq-item.active .faq-q .q-ico { background: var(--orange); color: #fff; transform: rotate(180deg); }
        .faq-a { padding: 0 18px 14px; font-size: 15px; color: #475569; display: none; line-height: 1.65; }
        .faq-item.active .faq-a { display: block; }

        /* ========== MAP + CONTACT CARD ========== */
        .contact-card {
            display: grid; grid-template-columns: 1fr 1.1fr; gap: 18px;
            background: #fff; border: 1px solid #e2e8f0; border-radius: 18px;
            padding: 12px; box-shadow: 0 12px 30px rgba(10,42,107,0.08);
            margin-top: 24px;
        }
        .map-box {
            border-radius: 12px; overflow: hidden; min-height: 220px; background: #e8f1ff;
            display: flex; align-items: center; justify-content: center;
        }
        .map-box iframe { width: 100%; height: 100%; min-height: 220px; border: 0; display: block; }
        .map-fallback { padding: 24px; text-align: center; color: var(--navy); }
        .map-fallback i { font-size: 32px; color: var(--orange); margin-bottom: 8px; display: block; }
        .contact-form-wrap { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 16px; align-items: center; padding: 6px 8px 6px 0; }
        .cf-input {
            width: 100%; border: 1px solid #cbd5e1; border-radius: 8px;
            padding: 9px 12px; font-family: inherit; font-size: 13.5px;
            margin-bottom: 9px; outline: none;
        }
        .cf-input:focus { border-color: var(--orange); }
        .cf-submit {
            width: 100%; background: var(--orange); color: #fff; border: none; cursor: pointer;
            padding: 10px; border-radius: 8px; font-family: inherit; font-size: 14px; font-weight: 700;
        }
        .cf-note { font-size: 13px; color: var(--muted); border-left: 1px solid #e2e8f0; padding-left: 14px; line-height: 1.6; }

        /* ========== FOOTER ========== */
        .main-footer { background: var(--navy-dark); color: #cbd5e1; padding: 26px 0 18px; }
        .footer-grid {
            display: grid; grid-template-columns: 1.3fr 1fr 1fr 1.1fr; gap: 28px;
            padding-bottom: 24px; border-bottom: 1px solid rgba(255,255,255,0.12);
        }
        .f-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .f-brand strong { color: #fff; font-size: 14.5px; display: block; line-height: 1.2; }
        .f-brand span { color: #93c5fd; font-size: 11px; }
        .f-about { font-size: 12.5px; color: #cbd5e1; margin-bottom: 12px; line-height: 1.6; }
        .f-social { display: flex; gap: 8px; }
        .f-social a {
            width: 30px; height: 30px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 13px; background: rgba(255,255,255,0.14);
        }
        .f-social a.fb { background: #1877f2; }
        .f-social a.yt { background: #ef4444; }
        .f-social a.tw { background: #0f172a; border: 1px solid rgba(255,255,255,0.2); }
        .footer-grid h4 { color: #fff; font-size: 14px; font-weight: 700; margin-bottom: 10px; }
        .f-links { list-style: none; display: flex; flex-direction: column; gap: 7px; font-size: 13px; }
        .f-links a:hover { color: var(--orange); }
        .f-contact { list-style: none; display: flex; flex-direction: column; gap: 8px; font-size: 13px; }
        .f-contact li { display: flex; align-items: flex-start; gap: 8px; }
        .f-contact i { color: var(--orange); margin-top: 3px; }
        .footer-bottom {
            display: flex; align-items: center; justify-content: space-between;
            padding-top: 14px; font-size: 12px; color: #93c5fd; flex-wrap: wrap; gap: 8px;
        }

        /* ========== MODALS ========== */
        .modal-backdrop {
            position: fixed; inset: 0; background: rgba(7, 30, 77, 0.78);
            backdrop-filter: blur(5px); z-index: 99999; display: none;
            align-items: center; justify-content: center; padding: 20px;
        }
        .modal-box {
            background: #fff; border-radius: 18px; width: 100%; max-width: 680px;
            max-height: 88vh; overflow-y: auto; position: relative; padding: 28px;
            box-shadow: 0 24px 50px rgba(0,0,0,0.3);
        }
        .modal-close {
            position: absolute; top: 14px; right: 14px; width: 34px; height: 34px;
            border-radius: 50%; border: none; background: #f1f5f9; color: #64748b;
            cursor: pointer; font-size: 15px;
        }
        .modal-close:hover { background: #fee2e2; color: #ef4444; }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .nav-links { display: none; }
            .mobile-menu-toggle { display: inline-flex; }
            .hero-grid { grid-template-columns: 1fr; }
            .hero-result-card { left: 10px; bottom: 10px; margin-top: 0; }
            .program-cards-row { grid-template-columns: 1fr; }
            .feature-strip { grid-template-columns: repeat(2, 1fr); }
            .service-bar { grid-template-columns: repeat(2, 1fr); }
            .srv-item { border-right: none; }
            .about-grid, .faq-grid, .contact-card { grid-template-columns: 1fr; }
            .class-grid-5 { grid-template-columns: repeat(2, 1fr); }
            .notice-cards-row, .gallery-grid-3 { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 640px) {
            .container { padding: 0 14px; }
            .hero-title { font-size: 32px; }
            .hero-ribbon { font-size: 20px; }
            .hero-result-card { display: none; }
            .prog-card { grid-template-columns: 1fr; }
            .prog-card-img { height: 150px; }
            .feature-strip, .service-bar, .class-grid-5, .notice-cards-row, .gallery-grid-3, .about-bottom, .contact-form-wrap, .footer-grid { grid-template-columns: 1fr; }
            .cf-note { border-left: none; padding-left: 0; border-top: 1px solid #e2e8f0; padding-top: 10px; }
            .btn-nav-login { display: none; }
        }
    </style>
</head>
<body>

    <!-- Top Info Bar -->
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="topbar-left">
                <?php if ($inst_addr !== ''): ?><span><i class="fa-solid fa-location-dot"></i><?php echo html_escape($inst_addr); ?></span><?php endif; ?>
                <?php if ($inst_email !== ''): ?><a href="mailto:<?php echo html_escape($inst_email); ?>"><i class="fa-solid fa-envelope"></i><?php echo html_escape($inst_email); ?></a><?php endif; ?>
            </div>
            <div class="topbar-right">
                <?php if ($inst_phone !== ''): ?><a href="tel:<?php echo html_escape($inst_phone); ?>"><i class="fa-solid fa-phone"></i><?php echo html_escape($inst_phone); ?></a><?php endif; ?>
                <?php if ($inst_branch !== ''): ?><span class="topbar-branch"><?php echo html_escape($inst_branch); ?></span><?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Header Navbar -->
    <header class="header-navbar">
        <div class="container nav-inner">
            <a href="<?php echo base_url($institution->alias_url ? $institution->alias_url : ''); ?>" class="brand-link">
                <?php if ($inst_logo !== ''): ?>
                    <img src="<?php echo $inst_logo; ?>" alt="<?php echo html_escape($inst_name); ?>" class="brand-logo-img">
                <?php else: ?>
                    <div class="brand-avatar"><?php echo strtoupper(substr($inst_name, 0, 1)); ?></div>
                <?php endif; ?>
                <div class="brand-text">
                    <strong><?php echo html_escape($inst_name); ?></strong>
                    <?php if ($inst_branch !== '' || $inst_addr !== ''): ?>
                        <span><?php echo html_escape($inst_branch !== '' ? $inst_branch : $inst_addr); ?></span>
                    <?php endif; ?>
                </div>
            </a>

            <?php if (!empty($menus)): ?>
                <ul class="nav-links">
                    <?php foreach (array_slice($menus, 0, 8) as $idx => $m): ?>
                        <li><a href="<?php echo html_escape((string)($m->link ?? '#')); ?>" class="<?php echo $idx === 0 ? 'active' : ''; ?>"><?php echo html_escape((string)($m->title ?? '')); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <div class="nav-actions">
                <a href="<?php echo site_url('institution/login'); ?>" class="btn-nav-login"><i class="fa-solid fa-user"></i> <?php echo html_escape($nav_login_text); ?></a>
                <button type="button" onclick="openAdmissionModal()" class="btn-nav-apply"><?php echo html_escape($hero_btn); ?> <i class="fa-solid fa-arrow-right"></i></button>
                <button type="button" class="mobile-menu-toggle" onclick="toggleMobileDrawer()" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
            </div>
        </div>
        <div class="mobile-drawer" id="mobileDrawer">
            <?php if (!empty($menus)): ?>
                <ul>
                    <?php foreach ($menus as $m): ?>
                        <li><a href="<?php echo html_escape((string)($m->link ?? '#')); ?>" onclick="toggleMobileDrawer(false)"><?php echo html_escape((string)($m->title ?? '')); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <a href="<?php echo site_url('institution/login'); ?>" class="btn-nav-login" style="width:100%; justify-content:center;"><i class="fa-solid fa-user"></i> <?php echo html_escape($nav_login_text); ?></a>
        </div>
    </header>

    <!-- HERO SECTION -->
    <?php if ($has_sec('hero')): ?>
    <section class="hero-wrap" id="heroSlider">
        <div class="hero-dots tl"></div>
        <div class="hero-dots br"></div>
        <div class="container">
            <div class="hero-grid">
                <div>
                    <div class="hero-pill">
                        <span class="pill-ico"><i class="fa-solid fa-book-open"></i></span>
                        <span><?php echo html_escape($hero_pill_text); ?></span>
                    </div>
                    <h1 class="hero-title" id="heroSlideTitle"><?php echo html_escape($hero_title); ?></h1>
                    <?php if ($hero_ribbon_text !== ''): ?>
                        <div class="hero-ribbon"><span><?php echo html_escape($hero_ribbon_text); ?></span></div>
                    <?php endif; ?>
                    <p class="hero-sub" id="heroSlideSub"><?php echo html_escape($hero_sub); ?></p>
                    <div class="hero-cta-result-row">
                        <div class="hero-cta-col">
                            <div class="hero-ctas">
                                <button type="button" onclick="openAdmissionModal()" class="btn-cta-orange"><?php echo html_escape($hero_btn); ?> <i class="fa-solid fa-arrow-right"></i></button>
                                <a href="<?php echo site_url('institution/login'); ?>" class="btn-cta-outline"><i class="fa-solid fa-graduation-cap"></i> <?php echo html_escape($hero_explore_btn); ?></a>
                                <?php if ($inst_phone !== ''): ?>
                                    <a href="tel:<?php echo html_escape($inst_phone); ?>" class="hero-call">
                                        <span class="call-ico"><i class="fa-solid fa-phone"></i></span>
                                        <span><small><?php echo html_escape($hero_call_label); ?></small><?php echo html_escape($inst_phone); ?></span>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <div class="hero-badges">
                                <span class="hero-mini-badge"><i class="fa-solid fa-bullseye"></i> <?php echo html_escape($hero_badge_1); ?></span>
                                <span class="hero-mini-badge"><i class="fa-solid fa-clipboard-check"></i> <?php echo html_escape($hero_badge_2); ?></span>
                                <span class="hero-mini-badge"><i class="fa-solid fa-users"></i> <?php echo html_escape($hero_badge_3); ?></span>
                            </div>
                        </div>

                        <div class="hero-result-card">
                            <div class="hero-result-head">
                                <span><i class="fa-solid fa-trophy" style="color:#fbbf24; margin-right:5px;"></i> <?php echo html_escape($res_card_title); ?></span>
                                <span class="gpa-chip"><?php echo html_escape($res_card_badge); ?></span>
                            </div>
                            <div class="hero-result-body">
                                <?php foreach ($res_rows as $rr): ?>
                                    <div class="res-row"><span><?php echo html_escape($rr[0]); ?></span><span class="res-grade"><?php echo html_escape($rr[1]); ?></span></div>
                                <?php endforeach; ?>
                            </div>
                            <a href="<?php echo html_escape($res_card_url); ?>" class="hero-result-foot" <?php if (empty($ex['result_card_url']) || $ex['result_card_url'] === 'institution/login' || $ex['result_card_url'] === '#result'): ?>onclick="openResultModal(); return false;"<?php endif; ?>><?php echo html_escape($res_card_footer); ?> &rarr;</a>
                        </div>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="hero-photo-ring" id="heroCarousel">
                        <?php
                        $hero_slides_data = array();
                        if (!empty($sliders)) {
                            foreach ($sliders as $sl) {
                                $s_img = !empty($sl->image) ? get_inst_img($sl->image) : $hero_img;
                                $hero_slides_data[] = array(
                                    'image'    => $s_img,
                                    'title'    => !empty($sl->title) ? (string)$sl->title : $hero_title,
                                    'subtitle' => !empty($sl->subtitle) ? (string)$sl->subtitle : $hero_sub
                                );
                            }
                        }
                        ?>
                        <?php if (!empty($hero_slides_data)): ?>
                            <?php foreach ($hero_slides_data as $si => $hs): ?>
                                <?php if (!empty($hs['image'])): ?>
                                    <img src="<?php echo $hs['image']; ?>" alt="<?php echo html_escape($hs['title']); ?>" class="hero-slide-img <?php echo $si === 0 ? 'active' : ''; ?>" data-title="<?php echo html_escape($hs['title']); ?>" data-sub="<?php echo html_escape($hs['subtitle']); ?>">
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <?php if (count($hero_slides_data) > 1): ?>
                                <button type="button" class="hero-slider-btn prev" onclick="stepHeroSlide(-1)" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
                                <button type="button" class="hero-slider-btn next" onclick="stepHeroSlide(1)" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
                                <div class="hero-slider-dots">
                                    <?php foreach ($hero_slides_data as $si => $hs): ?>
                                        <button type="button" class="hero-slider-dot <?php echo $si === 0 ? 'active' : ''; ?>" onclick="goHeroSlide(<?php echo $si; ?>)" aria-label="Slide <?php echo $si + 1; ?>"></button>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        <?php elseif ($hero_img !== ''): ?>
                            <img src="<?php echo $hero_img; ?>" alt="<?php echo html_escape($inst_name); ?>">
                        <?php else: ?>
                            <div class="hero-photo-empty">
                                <i class="fa-solid fa-school"></i>
                                <span>Add Hero Image from Institution Panel</span>
                            </div>
                        <?php endif; ?>
                        <div class="hero-float-top"><i class="fa-solid fa-bullseye"></i> <?php echo html_escape($hero_float_badge); ?></div>
                        <span class="hero-book-pageno hero-book-pageno-l">12</span>
                        <span class="hero-book-pageno hero-book-pageno-r">13</span>
                    </div>
                </div>
            </div>

            <!-- Dual Program Cards -->
            <div class="program-cards-row">
                <div class="prog-card light">
                    <div class="prog-card-img">
                        <?php if ($prog1_img !== ''): ?>
                            <img src="<?php echo $prog1_img; ?>" alt="<?php echo html_escape($prog1_title); ?>">
                        <?php else: ?>
                            <div class="img-ph"><i class="fa-solid fa-child-reaching"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="prog-card-body">
                        <span class="prog-kicker"><?php echo html_escape($prog1_kicker); ?></span>
                        <h3><?php echo html_escape($prog1_title); ?></h3>
                        <p><?php echo html_escape($prog1_desc); ?></p>
                        <a href="<?php echo html_escape($prog1_btn_url); ?>" class="prog-btn-light"><?php echo html_escape($prog1_btn_text); ?> &rarr;</a>
                    </div>
                </div>

                <div class="prog-card dark">
                    <div class="prog-card-body">
                        <span class="prog-kicker"><?php echo html_escape($prog2_kicker); ?></span>
                        <h3><?php echo html_escape($prog2_title); ?></h3>
                        <p><?php echo html_escape($prog2_desc); ?></p>
                        <?php if (!empty($prog2_chips)): $chip_icons = array('fa-solid fa-square-root-variable', 'fa-solid fa-flask', 'fa-solid fa-language', 'fa-solid fa-book'); ?>
                        <div class="prog-card-chips">
                            <?php foreach ($prog2_chips as $ci => $chip_label): ?>
                                <span class="prog-chip"><i class="<?php echo $chip_icons[$ci % count($chip_icons)]; ?>"></i> <?php echo html_escape($chip_label); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        <?php if ($prog2_btn_url === '#admission'): ?>
                            <button type="button" onclick="openAdmissionModal()" class="prog-btn-dark"><?php echo html_escape($prog2_btn_text); ?> &rarr;</button>
                        <?php else: ?>
                            <a href="<?php echo html_escape($prog2_btn_url); ?>" class="prog-btn-dark"><?php echo html_escape($prog2_btn_text); ?> &rarr;</a>
                        <?php endif; ?>
                    </div>
                    <div class="prog-card-img">
                        <?php if ($prog2_img !== ''): ?>
                            <img src="<?php echo $prog2_img; ?>" alt="<?php echo html_escape($prog2_title); ?>">
                        <?php else: ?>
                            <div class="img-ph"><i class="fa-solid fa-user-graduate"></i></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- 4 Feature Tiles -->
            <div class="feature-strip" id="features-section" <?php if (empty($features)): ?>style="display:block; height:0; margin:0; padding:0; overflow:hidden;"<?php endif; ?>>
                <?php if (!empty($features)): foreach (array_slice($features, 0, 4) as $fi => $feat): ?>
                    <div class="feat-tile">
                        <div class="feat-ico" style="background: <?php echo $feature_icon_colors[$fi % 4]; ?>;"><i class="<?php echo html_escape($feat->icon ?: 'fa-solid fa-star'); ?>"></i></div>
                        <div>
                            <strong><?php echo html_escape((string)($feat->title ?? '')); ?></strong>
                            <span><?php echo html_escape(mb_substr((string)($feat->description ?? ''), 0, 42)); ?></span>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>

            <!-- Dark Navy Service Bar -->
            <div class="service-bar" id="services-section" <?php if (empty($services)): ?>style="display:block; height:0; margin:0; padding:0; overflow:hidden; background:none; box-shadow:none;"<?php endif; ?>>
                <?php if (!empty($services)): foreach (array_slice($services, 0, 4) as $si => $srv): ?>
                    <a href="<?php echo site_url('institution/login'); ?>" class="srv-item">
                        <div class="srv-left">
                            <div class="srv-ico" style="background: <?php echo $service_icon_colors[$si % 4]; ?>;"><i class="<?php echo html_escape($srv->icon ?: 'fa-solid fa-bolt'); ?>"></i></div>
                            <div>
                                <strong><?php echo html_escape((string)($srv->title ?? '')); ?></strong>
                                <small><?php echo html_escape(mb_substr((string)($srv->description ?? ''), 0, 32)); ?></small>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                <?php endforeach; endif; ?>
            </div>

            <?php if ($notice_text !== ''): ?>
                <div class="ticker-bar">
                    <span class="ticker-pill">Notice</span>
                    <marquee behavior="scroll" direction="left" scrollamount="5"><?php echo html_escape($notice_text); ?></marquee>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- ABOUT SECTION -->
    <?php if ($has_sec('about')): ?>
    <section class="section-pad about-bg" id="about-section">
        <div class="container about-grid">
            <div class="about-collage">
                <div class="collage-main">
                    <?php if ($about_img !== ''): ?>
                        <img src="<?php echo $about_img; ?>" alt="About Campus">
                    <?php elseif ($hero_img !== ''): ?>
                        <img src="<?php echo $hero_img; ?>" alt="About Campus">
                    <?php else: ?>
                        <i class="fa-solid fa-building-columns"></i>
                    <?php endif; ?>
                </div>
                <?php if ($about_sub_img !== ''): ?>
                    <div class="collage-sub"><img src="<?php echo $about_sub_img; ?>" alt="Campus"></div>
                <?php endif; ?>
                <div class="collage-badge">
                    <?php if ($inst_logo !== ''): ?><img src="<?php echo $inst_logo; ?>" alt="Logo"><?php endif; ?>
                    <div>
                        <strong><?php echo html_escape($inst_name); ?></strong>
                        <?php if ($inst_branch !== ''): ?><span><?php echo html_escape($inst_branch); ?></span><?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="about-copy">
                <span class="sec-pill orange"><?php echo html_escape($about_badge); ?></span>
                <h2><?php echo html_escape($about_title); ?></h2>
                <p><?php echo nl2br(html_escape($about_desc)); ?></p>
                <div class="about-bottom">
                    <div>
                        <?php if (!empty($features)): ?>
                            <ul class="about-checks">
                                <?php foreach (array_slice($features, 0, 4) as $af): ?>
                                    <li><i class="fa-regular fa-circle-check"></i> <?php echo html_escape((string)($af->title ?? '')); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <a href="<?php echo html_escape($about_btn_url); ?>" class="btn-cta-orange"><?php echo html_escape($about_btn_text); ?> <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <?php $lead_t = !empty($testimonials[0]) ? $testimonials[0] : null; ?>
                    <div class="quote-card">
                        <div class="q-avatar">
                            <?php if ($lead_t && !empty($lead_t->avatar)): ?>
                                <img src="<?php echo get_inst_img($lead_t->avatar); ?>" alt="">
                            <?php else: ?>
                                <?php echo strtoupper(substr($lead_t ? (string)($lead_t->name ?? 'A') : $inst_name, 0, 1)); ?>
                            <?php endif; ?>
                        </div>
                        <p>"<?php echo html_escape($about_quote !== '' ? $about_quote : ($lead_t ? (string)($lead_t->quote ?? '') : 'We nurture every child\'s potential with care and responsibility.')); ?>"</p>
                        <strong>— <?php echo html_escape($about_quote_author !== '' ? $about_quote_author : ($lead_t ? (string)($lead_t->designation ?: $lead_t->name) : 'Founder & Principal')); ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ACADEMIC CLASSES -->
    <?php if ($academic_visible && !empty($classes)): ?>
    <section class="section-pad" id="academic-section">
        <div class="container">
            <div class="sec-head-center">
                <span class="sec-pill blue"><?php echo html_escape($academic_badge); ?></span><br>
                <h2><?php echo html_escape($academic_title); ?></h2>
                <p><?php echo html_escape($academic_subtitle); ?></p>
            </div>

            <?php if (!empty($kg_classes)): ?>
                <div class="class-band-head light">
                    <span class="band-ico"><i class="fa-solid fa-book-open"></i></span>
                    <span><?php echo html_escape($kg_band_title); ?> <small style="font-weight:500; color:var(--muted);"><?php echo html_escape($kg_band_subtitle); ?></small></span>
                </div>
                <div class="class-grid-5">
                    <?php foreach (array_slice($kg_classes, 0, 5) as $ci => $c): ?>
                        <?php $g_img = !empty($galleries[$ci]->image) ? get_inst_img($galleries[$ci]->image) : ''; ?>
                        <div class="class-card">
                            <div class="class-card-top">
                                <?php if ($g_img !== ''): ?>
                                    <img src="<?php echo $g_img; ?>" alt="<?php echo html_escape((string)($c->name ?? '')); ?>" loading="lazy">
                                <?php else: ?>
                                    <i class="fa-solid fa-book-open-reader c-ph"></i>
                                <?php endif; ?>
                            </div>
                            <div class="class-card-body">
                                <h4 style="color: <?php echo $kg_colors[$ci % 5]; ?>;"><?php echo html_escape((string)($c->name ?? '')); ?></h4>
                                <p><?php echo html_escape($kg_card_desc); ?></p>
                                <a href="#contact-section" class="class-more" onclick="openAdmissionModal(); return false;"><?php echo html_escape($class_more_text); ?> &rarr;</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($sec_classes)): ?>
                <div class="class-band-head dark" id="coaching-section">
                    <span><?php echo html_escape($sec_band_title); ?> <small style="font-weight:400; color:#bfdbfe;"><?php echo html_escape($sec_band_subtitle); ?></small></span>
                </div>
                <div class="class-grid-5">
                    <?php foreach (array_slice($sec_classes, 0, 5) as $ci => $c): ?>
                        <?php $g_img = !empty($galleries[($ci + 5) % max(1, count($galleries))]->image) ? get_inst_img($galleries[($ci + 5) % max(1, count($galleries))]->image) : ''; ?>
                        <div class="class-card">
                            <div class="class-card-top">
                                <?php if ($g_img !== ''): ?>
                                    <img src="<?php echo $g_img; ?>" alt="<?php echo html_escape((string)($c->name ?? '')); ?>" loading="lazy">
                                <?php else: ?>
                                    <i class="fa-solid fa-chalkboard-user c-ph"></i>
                                <?php endif; ?>
                                <span class="class-num-badge" style="background: <?php echo $sec_colors[$ci % 5]; ?>;"><?php echo html_escape((string)($c->numeric_name ?? ($ci + 6))); ?></span>
                            </div>
                            <div class="class-card-body">
                                <h4 style="color: var(--navy);"><?php echo html_escape((string)($c->name ?? '')); ?></h4>
                                <p><?php echo html_escape($sec_card_desc); ?></p>
                                <a href="#contact-section" class="class-more" onclick="openAdmissionModal(); return false;"><?php echo html_escape($class_more_text); ?> &rarr;</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- NOTICE BOARD & GALLERY -->
    <?php if ($has_sec('notice') || $has_sec('gallery')): ?>
    <section class="section-pad notice-gallery-bg" id="notice-section">
        <div class="container">
            <div class="sec-head-center" style="margin-bottom:20px;">
                <span class="sec-pill blue"><?php echo html_escape($notice_badge); ?></span><br>
                <h2><?php echo html_escape($sec_title_of('notice', 'Latest Notices & Announcements')); ?></h2>
            </div>

            <div class="ng-head-row">
                <div></div>
                <div class="ng-links">
                    <?php if (!empty($news_list)): ?><a href="#notice-section"><?php echo html_escape($notice_all_text); ?> &rarr;</a><?php endif; ?>
                    <?php if (!empty($galleries)): ?><a href="#gallery-section"><?php echo html_escape($gallery_all_text); ?> &rarr;</a><?php endif; ?>
                </div>
            </div>

            <div id="news-section">
            <?php if (!empty($news_list)): ?>
                <div class="notice-cards-row">
                    <?php foreach (array_slice($news_list, 0, 3) as $news): ?>
                        <div class="notice-card" onclick='openNewsModal(<?php echo htmlspecialchars(json_encode((string)($news->title ?? '')), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode((string)($news->category ?? '')), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode((string)($news->publish_date ?? '')), ENT_QUOTES, "UTF-8"); ?>, <?php echo htmlspecialchars(json_encode((string)($news->content ?? '')), ENT_QUOTES, "UTF-8"); ?>)'>
                            <div class="n-meta">
                                <span><?php echo html_escape($news->category ?: 'Notice'); ?></span>
                                <span class="n-date">&bull; <?php echo html_escape((string)($news->publish_date ?? '')); ?></span>
                            </div>
                            <h4><?php echo html_escape((string)($news->title ?? '')); ?></h4>
                            <p><?php echo html_escape(mb_substr(strip_tags((string)($news->content ?? '')), 0, 85)) . '...'; ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            </div>

            <div class="gallery-grid-3" id="gallery-section" <?php if (empty($galleries)): ?>style="display:block; height:0; overflow:hidden;"<?php endif; ?>>
                <?php if (!empty($galleries)): foreach (array_slice($galleries, 0, 6) as $g): ?>
                    <div class="gal-tile" onclick="openLightbox('<?php echo get_inst_img($g->image); ?>', '<?php echo html_escape(addslashes((string)($g->title ?? ''))); ?>')">
                        <?php if (!empty($g->image)): ?>
                            <img src="<?php echo get_inst_img($g->image); ?>" alt="<?php echo html_escape((string)($g->title ?? 'Gallery')); ?>" loading="lazy">
                        <?php endif; ?>
                        <?php if (!empty($g->title)): ?>
                            <span class="gal-cap"><?php echo html_escape((string)$g->title); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- TESTIMONIALS SECTION -->
    <?php if ($has_sec('testimonials') && !empty($testimonials)): ?>
    <section class="section-pad" id="testimonials-section" style="background: #f8fbff;">
        <div class="container">
            <div class="sec-head-center">
                <span class="sec-pill blue">Testimonials</span><br>
                <h2><?php echo html_escape($sec_title_of('testimonials', 'What Parents & Students Say')); ?></h2>
            </div>
            <div class="testi-grid">
                <?php foreach ($testimonials as $t): ?>
                    <div class="testi-card">
                        <div>
                            <div class="testi-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                            <p class="testi-quote">"<?php echo html_escape((string)($t->quote ?? '')); ?>"</p>
                        </div>
                        <div class="testi-person">
                            <div class="testi-avatar">
                                <?php if (!empty($t->avatar)): ?>
                                    <img src="<?php echo get_inst_img($t->avatar); ?>" alt="<?php echo html_escape((string)($t->name ?? '')); ?>">
                                <?php else: ?>
                                    <?php echo strtoupper(substr((string)($t->name ?? 'A'), 0, 1)); ?>
                                <?php endif; ?>
                            </div>
                            <div>
                                <strong><?php echo html_escape((string)($t->name ?? '')); ?></strong>
                                <span><?php echo html_escape((string)($t->designation ?? '')); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- FAQ + MAP/CONTACT -->
    <section class="section-pad" id="faq-section">
        <div class="container">
            <?php if ($has_sec('faq')): ?>
            <div class="faq-grid">
                <div class="faq-side">
                    <span class="sec-pill blue"><?php echo html_escape($faq_badge); ?></span>
                    <h2><?php echo html_escape($faq_title); ?></h2>
                    <p><?php echo html_escape($faq_subtitle); ?></p>
                    <div class="faq-call-card">
                        <div class="faq-call-top">
                            <i class="fa-solid fa-phone-volume"></i>
                            <div>
                                <small><?php echo html_escape($faq_call_label); ?></small>
                                <strong><?php echo html_escape($inst_phone !== '' ? $inst_phone : 'Contact Us'); ?></strong>
                            </div>
                        </div>
                        <a href="<?php echo $inst_phone !== '' ? 'tel:' . html_escape($inst_phone) : '#contact-section'; ?>" class="faq-call-btn"><?php echo html_escape($faq_call_btn_text); ?> &rarr;</a>
                    </div>
                </div>

                <div>
                    <?php if (!empty($faqs)): ?>
                        <?php foreach ($faqs as $idx => $f): ?>
                            <div class="faq-item <?php echo $idx === 0 ? 'active' : ''; ?>">
                                <div class="faq-q" onclick="toggleFaq(this)">
                                    <span><span class="q-num"><?php echo ($idx + 1) . '.'; ?></span><?php echo html_escape((string)($f->question ?? '')); ?></span>
                                    <span class="q-ico"><i class="fa-solid fa-chevron-down"></i></span>
                                </div>
                                <div class="faq-a"><?php echo html_escape((string)($f->answer ?? '')); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Map + Contact Form -->
            <div class="contact-card" id="contact-section">
                <div class="map-box">
                    <?php if ($map_embed !== ''): ?>
                        <iframe src="<?php echo html_escape($map_embed); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Campus Map"></iframe>
                    <?php else: ?>
                        <div class="map-fallback">
                            <i class="fa-solid fa-map-location-dot"></i>
                            <strong><?php echo html_escape($inst_name); ?></strong><br>
                            <span style="font-size:13px; color:var(--muted);"><?php echo html_escape($inst_addr); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="contact-form-wrap">
                    <form method="GET" onsubmit="openAdmissionModal(); return false;">
                        <input type="text" class="cf-input" placeholder="Your Name" required>
                        <input type="text" class="cf-input" placeholder="Phone Number" required>
                        <textarea class="cf-input" rows="2" placeholder="Your Message"></textarea>
                        <button type="submit" class="cf-submit"><?php echo html_escape($contact_btn_text); ?> &rarr;</button>
                    </form>
                    <div class="cf-note">
                        <?php echo html_escape($contact_note); ?>
                        <?php if ($inst_phone !== ''): ?><br><strong style="color:var(--navy);"><?php echo html_escape($inst_phone); ?></strong><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Wave + Footer -->
    <div class="wave-top">
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,48 C300,6 640,74 1020,28 C1220,4 1360,22 1440,38 L1440,80 L0,80 Z" fill="#f97316"/>
            <path d="M0,58 C340,18 680,78 1060,36 C1250,14 1370,30 1440,46 L1440,80 L0,80 Z" fill="#071e4d"/>
        </svg>
    </div>
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="f-brand">
                        <?php if ($inst_logo !== ''): ?>
                            <img src="<?php echo $inst_logo; ?>" alt="Logo" style="width:40px; height:40px; object-fit:contain; background:#fff; border-radius:50%; padding:3px;">
                        <?php else: ?>
                            <div class="brand-avatar" style="width:40px; height:40px; font-size:17px;"><?php echo strtoupper(substr($inst_name, 0, 1)); ?></div>
                        <?php endif; ?>
                        <div>
                            <strong><?php echo html_escape($inst_name); ?></strong>
                            <span><?php echo html_escape($inst_branch !== '' ? $inst_branch : 'Official Website'); ?></span>
                        </div>
                    </div>
                    <p class="f-about"><?php echo html_escape($footer_note !== '' ? $footer_note : mb_substr(strip_tags($about_desc), 0, 130)); ?></p>
                    <div class="f-social">
                        <?php if (!empty($frontend_settings->facebook_url)): ?><a class="fb" href="<?php echo html_escape((string)$frontend_settings->facebook_url); ?>" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a><?php endif; ?>
                        <?php if (!empty($frontend_settings->youtube_url)): ?><a class="yt" href="<?php echo html_escape((string)$frontend_settings->youtube_url); ?>" target="_blank" rel="noopener"><i class="fa-brands fa-youtube"></i></a><?php endif; ?>
                        <?php if (!empty($frontend_settings->twitter_url)): ?><a class="tw" href="<?php echo html_escape((string)$frontend_settings->twitter_url); ?>" target="_blank" rel="noopener"><i class="fa-brands fa-x-twitter"></i></a><?php endif; ?>
                    </div>
                </div>

                <div>
                    <h4><?php echo html_escape($footer_col2_title); ?></h4>
                    <ul class="f-links">
                        <?php if (!empty($menus)): foreach (array_slice($menus, 0, 5) as $m): ?>
                            <li><a href="<?php echo html_escape((string)($m->link ?? '#')); ?>"><?php echo html_escape((string)($m->title ?? '')); ?></a></li>
                        <?php endforeach; endif; ?>
                    </ul>
                </div>

                <div>
                    <h4><?php echo html_escape($footer_col3_title); ?></h4>
                    <ul class="f-links">
                        <?php foreach ($footer_col3_links as $fl):
                            $fl_label = $fl[0];
                            $fl_url   = $fl[1];
                            if ($fl_url === '#admission'): ?>
                                <li><a href="#" onclick="openAdmissionModal(); return false;"><?php echo html_escape($fl_label); ?></a></li>
                            <?php elseif ($fl_url === '#result'): ?>
                                <li><a href="#" onclick="openResultModal(); return false;"><?php echo html_escape($fl_label); ?></a></li>
                            <?php else:
                                $fl_href = preg_match('~^(https?://|#|\./|/)~i', $fl_url) ? $fl_url : site_url($fl_url); ?>
                                <li><a href="<?php echo html_escape($fl_href); ?>"><?php echo html_escape($fl_label); ?></a></li>
                            <?php endif;
                        endforeach; ?>
                    </ul>
                </div>

                <div>
                    <h4><?php echo html_escape($footer_col4_title); ?></h4>
                    <ul class="f-contact">
                        <?php if ($inst_addr !== ''): ?><li><i class="fa-solid fa-location-dot"></i> <span><?php echo html_escape($inst_addr); ?></span></li><?php endif; ?>
                        <?php if ($inst_phone !== ''): ?><li><i class="fa-solid fa-phone"></i> <span><?php echo html_escape($inst_phone); ?></span></li><?php endif; ?>
                        <?php if ($inst_email !== ''): ?><li><i class="fa-solid fa-envelope"></i> <span><?php echo html_escape($inst_email); ?></span></li><?php endif; ?>
                        <?php if ($office_hours !== ''): ?><li><i class="fa-solid fa-clock"></i> <span><?php echo html_escape($office_hours); ?></span></li><?php endif; ?>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; <?php echo date('Y'); ?> <?php echo html_escape($inst_name); ?>। <?php echo html_escape($footer_copyright); ?></span>
                <span><a href="<?php echo html_escape($privacy_url); ?>"><?php echo html_escape($privacy_text); ?></a> &nbsp;|&nbsp; <a href="<?php echo html_escape($terms_url); ?>"><?php echo html_escape($terms_text); ?></a></span>
            </div>
        </div>
    </footer>

    <!-- Lightbox Modal -->
    <div id="lightboxModal" class="modal-backdrop" onclick="closeModal('lightboxModal')">
        <div class="modal-box" onclick="event.stopPropagation()" style="text-align:center; max-width:780px;">
            <button type="button" class="modal-close" onclick="closeModal('lightboxModal')"><i class="fa-solid fa-xmark"></i></button>
            <img id="lightboxImg" src="" alt="" style="width:100%; max-height:500px; object-fit:contain; border-radius:12px; margin-bottom:12px;">
            <h3 id="lightboxTitle" style="font-size:18px; color:var(--navy);"></h3>
        </div>
    </div>

    <!-- News Modal -->
    <div id="newsModal" class="modal-backdrop" onclick="closeModal('newsModal')">
        <div class="modal-box" onclick="event.stopPropagation()">
            <button type="button" class="modal-close" onclick="closeModal('newsModal')"><i class="fa-solid fa-xmark"></i></button>
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                <span id="modalCategory" style="background:#fff7ed; color:var(--orange); font-weight:700; padding:2px 10px; border-radius:999px; font-size:12px;"></span>
                <span id="modalDate" style="font-size:12.5px; color:var(--muted);"></span>
            </div>
            <h2 id="modalTitle" style="font-size:22px; color:var(--navy); margin-bottom:12px;"></h2>
            <div id="modalContent" style="font-size:14.5px; color:#334155; line-height:1.8;"></div>
        </div>
    </div>

    <!-- Online Admission Modal -->
    <div id="admissionModal" class="modal-backdrop" onclick="closeModal('admissionModal')">
        <div class="modal-box" onclick="event.stopPropagation()">
            <button type="button" class="modal-close" onclick="closeModal('admissionModal')"><i class="fa-solid fa-xmark"></i></button>
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:18px;">
                <div style="width:44px; height:44px; border-radius:12px; background:#fff7ed; color:var(--orange); display:flex; align-items:center; justify-content:center; font-size:20px;">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <div>
                    <h2 style="font-size:19px; color:var(--navy); margin:0;">Online Admission Application</h2>
                    <p style="font-size:12.5px; color:var(--muted); margin:0;"><?php echo html_escape($inst_name . ($inst_branch !== '' ? ' - ' . $inst_branch : '')); ?></p>
                </div>
            </div>

            <div id="admissionAlertBox" style="display:none; padding:12px 14px; border-radius:8px; margin-bottom:14px; font-size:13.5px; font-weight:600;"></div>

            <form id="onlineAdmissionForm" method="POST" onsubmit="handleAdmissionSubmit(event)">
                <input type="hidden" name="institution_id" value="<?php echo $institution->id; ?>">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
                    <div>
                        <label style="display:block; font-size:12.5px; font-weight:700; margin-bottom:4px;">First Name *</label>
                        <input type="text" name="first_name" required class="cf-input" style="margin:0;">
                    </div>
                    <div>
                        <label style="display:block; font-size:12.5px; font-weight:700; margin-bottom:4px;">Last Name *</label>
                        <input type="text" name="last_name" required class="cf-input" style="margin:0;">
                    </div>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px; margin-bottom:12px;">
                    <div>
                        <label style="display:block; font-size:12.5px; font-weight:700; margin-bottom:4px;">Gender *</label>
                        <select name="gender" required class="cf-input" style="margin:0; background:#fff;">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label style="display:block; font-size:12.5px; font-weight:700; margin-bottom:4px;">Date of Birth</label>
                        <input type="date" name="dob" class="cf-input" style="margin:0;">
                    </div>
                    <div>
                        <label style="display:block; font-size:12.5px; font-weight:700; margin-bottom:4px;">Target Class *</label>
                        <select name="class_id" required class="cf-input" style="margin:0; background:#fff;">
                            <option value="">Select Class</option>
                            <?php if (!empty($classes)): foreach ($classes as $c): ?>
                                <option value="<?php echo $c->id; ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
                    <div>
                        <label style="display:block; font-size:12.5px; font-weight:700; margin-bottom:4px;">Contact Phone *</label>
                        <input type="text" name="phone" required placeholder="017xxxxxxxx" class="cf-input" style="margin:0;">
                    </div>
                    <div>
                        <label style="display:block; font-size:12.5px; font-weight:700; margin-bottom:4px;">Email</label>
                        <input type="email" name="email" class="cf-input" style="margin:0;">
                    </div>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
                    <div>
                        <label style="display:block; font-size:12.5px; font-weight:700; margin-bottom:4px;">Guardian Name *</label>
                        <input type="text" name="guardian_name" required class="cf-input" style="margin:0;">
                    </div>
                    <div>
                        <label style="display:block; font-size:12.5px; font-weight:700; margin-bottom:4px;">Relation</label>
                        <select name="guardian_relation" class="cf-input" style="margin:0; background:#fff;">
                            <option value="Father">Father</option>
                            <option value="Mother">Mother</option>
                            <option value="Guardian">Guardian</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <div style="margin-bottom:16px;">
                    <label style="display:block; font-size:12.5px; font-weight:700; margin-bottom:4px;">Address</label>
                    <textarea name="address" rows="2" class="cf-input" style="margin:0; resize:vertical;"></textarea>
                </div>
                <div style="display:flex; justify-content:flex-end; gap:10px;">
                    <button type="button" onclick="closeModal('admissionModal')" class="btn-nav-login" style="cursor:pointer;">Cancel</button>
                    <button type="submit" id="admissionSubmitBtn" class="btn-nav-apply"><i class="fa-solid fa-paper-plane"></i> Submit Application</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Online Result Lookup Modal -->
    <div id="resultModal" class="modal-backdrop" onclick="closeModal('resultModal')">
        <div class="modal-box" onclick="event.stopPropagation()" style="max-width:620px;">
            <button type="button" class="modal-close" onclick="closeModal('resultModal')"><i class="fa-solid fa-xmark"></i></button>
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
                <div style="width:44px; height:44px; border-radius:12px; background:#eff6ff; color:var(--navy); display:flex; align-items:center; justify-content:center; font-size:20px;">
                    <i class="fa-solid fa-square-poll-vertical"></i>
                </div>
                <div>
                    <h2 style="font-size:19px; color:var(--navy); margin:0;">Check Result Online</h2>
                    <p style="font-size:12.5px; color:var(--muted); margin:0;"><?php echo html_escape($inst_name); ?></p>
                </div>
            </div>
            <form id="onlineResultForm" method="POST" onsubmit="handleResultLookup(event)">
                <input type="hidden" name="institution_id" value="<?php echo $institution->id; ?>">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
                    <div>
                        <label style="display:block; font-size:12.5px; font-weight:700; margin-bottom:4px;">Class</label>
                        <select name="class_id" class="cf-input" style="margin:0; background:#fff;">
                            <option value="">All Classes</option>
                            <?php if (!empty($classes)): foreach ($classes as $c): ?>
                                <option value="<?php echo $c->id; ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                    <div>
                        <label style="display:block; font-size:12.5px; font-weight:700; margin-bottom:4px;">Exam</label>
                        <select name="exam_id" class="cf-input" style="margin:0; background:#fff;">
                            <option value="">Latest Exam</option>
                            <?php if (!empty($exams)): foreach ($exams as $exm): ?>
                                <option value="<?php echo $exm->id; ?>"><?php echo html_escape((string)($exm->name ?? '')); ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                </div>
                <div style="display:flex; gap:10px; margin-bottom:14px;">
                    <input type="text" name="roll_no" required placeholder="Enter Student Roll Number" class="cf-input" style="margin:0; flex:1;">
                    <button type="submit" id="resultSearchBtn" class="btn-nav-apply" style="flex-shrink:0;"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                </div>
            </form>
            <div id="resultOutputBox"></div>
        </div>
    </div>

    <script>
        function openResultModal() {
            const m = document.getElementById('resultModal');
            if (m) { m.style.display = 'flex'; }
        }
        function handleResultLookup(e) {
            e.preventDefault();
            const form = document.getElementById('onlineResultForm');
            const btn = document.getElementById('resultSearchBtn');
            const out = document.getElementById('resultOutputBox');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Searching...';
            out.innerHTML = '';
            fetch('<?php echo site_url("home/lookup_result"); ?>', { method: 'POST', body: new FormData(form) })
                .then(r => r.json())
                .then(d => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-magnifying-glass"></i> Search';
                    if (d.status !== 'success') {
                        out.innerHTML = '<div style="background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; padding:12px 14px; border-radius:10px; font-size:13.5px; font-weight:600;">' + (d.message || 'No result found.') + '</div>';
                        return;
                    }
                    let rowsHtml = '';
                    (d.marks || []).forEach(m => {
                        rowsHtml += '<tr><td style="padding:8px 10px; border-bottom:1px solid #e2e8f0;">' + m.subject + '</td><td style="padding:8px 10px; border-bottom:1px solid #e2e8f0; text-align:center;">' + m.marks + '</td><td style="padding:8px 10px; border-bottom:1px solid #e2e8f0; text-align:center; font-weight:700; color:#f97316;">' + m.grade + '</td><td style="padding:8px 10px; border-bottom:1px solid #e2e8f0; text-align:center;">' + m.gpa + '</td></tr>';
                    });
                    out.innerHTML =
                        '<div style="border:1px solid #dbeafe; border-radius:12px; overflow:hidden;">' +
                        '<div style="background:#0a2a6b; color:#fff; padding:12px 16px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px;">' +
                        '<div><strong>' + d.student.name + '</strong><br><small style="color:#bfdbfe;">Roll: ' + d.student.roll_no + (d.student.class ? ' • ' + d.student.class : '') + '</small></div>' +
                        '<div style="text-align:right;"><strong>GPA: ' + d.avg_gpa + '</strong><br><small style="color:#fed7aa;">Total Marks: ' + d.total_marks + '</small></div>' +
                        '</div>' +
                        '<table style="width:100%; border-collapse:collapse; font-size:13.5px;"><thead><tr style="background:#f1f5f9;"><th style="padding:8px 10px; text-align:left;">Subject</th><th style="padding:8px 10px;">Marks</th><th style="padding:8px 10px;">Grade</th><th style="padding:8px 10px;">GPA</th></tr></thead><tbody>' + rowsHtml + '</tbody></table>' +
                        '</div>';
                })
                .catch(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-magnifying-glass"></i> Search';
                    out.innerHTML = '<div style="background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; padding:12px 14px; border-radius:10px; font-size:13.5px; font-weight:600;">Server error. Please try again.</div>';
                });
        }
        function openAdmissionModal() {
            const m = document.getElementById('admissionModal');
            if (m) {
                const a = document.getElementById('admissionAlertBox');
                if (a) a.style.display = 'none';
                m.style.display = 'flex';
            }
        }
        function handleAdmissionSubmit(e) {
            e.preventDefault();
            const form = document.getElementById('onlineAdmissionForm');
            const btn = document.getElementById('admissionSubmitBtn');
            const box = document.getElementById('admissionAlertBox');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';
            fetch('<?php echo site_url("institution/submit_online_admission"); ?>', { method: 'POST', body: new FormData(form) })
                .then(r => r.json())
                .then(d => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Submit Application';
                    box.style.display = 'block';
                    if (d.status === 'success') {
                        box.style.background = '#dcfce7'; box.style.color = '#15803d'; box.style.border = '1px solid #bbf7d0';
                        box.textContent = d.message || 'Application submitted successfully.';
                        form.reset();
                        setTimeout(() => closeModal('admissionModal'), 3500);
                    } else {
                        box.style.background = '#fee2e2'; box.style.color = '#b91c1c'; box.style.border = '1px solid #fecaca';
                        box.textContent = d.message || 'Submission failed.';
                    }
                })
                .catch(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Submit Application';
                    box.style.display = 'block';
                    box.style.background = '#fee2e2'; box.style.color = '#b91c1c'; box.style.border = '1px solid #fecaca';
                    box.textContent = 'Submission error. Please try again.';
                });
        }
        function toggleFaq(el) {
            const item = el.parentElement;
            const active = item.classList.contains('active');
            document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));
            if (!active) item.classList.add('active');
        }
        function openLightbox(url, title) {
            document.getElementById('lightboxImg').src = url;
            document.getElementById('lightboxTitle').innerText = title;
            document.getElementById('lightboxModal').style.display = 'flex';
        }
        function openNewsModal(title, category, date, content) {
            document.getElementById('modalTitle').innerText = title || '';
            document.getElementById('modalCategory').innerText = category || '';
            document.getElementById('modalDate').innerText = date || '';
            document.getElementById('modalContent').innerText = content || '';
            document.getElementById('newsModal').style.display = 'flex';
        }
        function closeModal(id) { document.getElementById(id).style.display = 'none'; }
        function toggleMobileDrawer(force) {
            const d = document.getElementById('mobileDrawer');
            if (!d) return;
            if (typeof force === 'boolean') { d.classList.toggle('open', force); }
            else { d.classList.toggle('open'); }
        }

        // Hero Carousel Auto-Slider
        (function () {
            const imgs = document.querySelectorAll('#heroCarousel .hero-slide-img');
            const dots = document.querySelectorAll('#heroCarousel .hero-slider-dot');
            const titleEl = document.getElementById('heroSlideTitle');
            const subEl = document.getElementById('heroSlideSub');
            let idx = 0;
            window.goHeroSlide = function (n) {
                if (!imgs.length) return;
                idx = (n + imgs.length) % imgs.length;
                imgs.forEach((im, i) => im.classList.toggle('active', i === idx));
                dots.forEach((dt, i) => dt.classList.toggle('active', i === idx));
                if (titleEl && imgs[idx].dataset.title) titleEl.textContent = imgs[idx].dataset.title;
                if (subEl && imgs[idx].dataset.sub) subEl.textContent = imgs[idx].dataset.sub;
            };
            window.stepHeroSlide = function (d) { window.goHeroSlide(idx + d); };
            if (imgs.length > 1) {
                setInterval(() => window.stepHeroSlide(1), 5000);
            }
        })();
    </script>
</body>
</html>
