<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
        $meta_title = !empty($seo->meta_title) ? $seo->meta_title : ($title ?? 'Edu Nur-Lab');
        $meta_desc  = !empty($seo->meta_description) ? $seo->meta_description : 'All-in-one smart education ERP platform for schools and institutions.';
        $ga_id      = trim((string)($integrations['seo_google_analytics'] ?? ''));
        $gsc_code   = trim((string)($integrations['seo_search_console'] ?? ''));
        $bing_code  = trim((string)($integrations['seo_bing_webmaster'] ?? ''));
        $custom_hdr = (string)($integrations['seo_custom_header_scripts'] ?? '');
        $site_name  = !empty($site_settings->site_name) ? $site_settings->site_name : 'Edu Nur-Lab';
        $site_logo_url = !empty($site_settings->site_logo) ? base_url('uploads/' . ltrim($site_settings->site_logo, '/')) : '';
        $stat_inst = (int)($stats['institutions'] ?? 0);
        $stat_stu  = (int)($stats['students'] ?? 0);
        $stat_emp  = (int)($stats['employees'] ?? 0);
    ?>
    <title><?php echo htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_desc, ENT_QUOTES, 'UTF-8'); ?>">
    <?php if (!empty($seo->meta_keywords)): ?>
    <meta name="keywords" content="<?php echo htmlspecialchars($seo->meta_keywords, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <?php if (!empty($seo->meta_author)): ?>
    <meta name="author" content="<?php echo htmlspecialchars($seo->meta_author, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <?php if (!empty($seo->meta_canonical_url)): ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($seo->meta_canonical_url, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <meta property="og:title" content="<?php echo htmlspecialchars(!empty($seo->og_title) ? $seo->og_title : $meta_title, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars(!empty($seo->og_description) ? $seo->og_description : $meta_desc, ENT_QUOTES, 'UTF-8'); ?>">
    <?php if (!empty($seo->og_image)): ?>
    <meta property="og:image" content="<?php echo htmlspecialchars($seo->og_image, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <?php if ($gsc_code !== ''): ?>
    <meta name="google-site-verification" content="<?php echo htmlspecialchars($gsc_code, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <?php if ($bing_code !== ''): ?>
    <meta name="msvalidate.01" content="<?php echo htmlspecialchars($bing_code, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <?php if ($ga_id !== ''): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo htmlspecialchars($ga_id, ENT_QUOTES, 'UTF-8'); ?>"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?php echo htmlspecialchars($ga_id, ENT_QUOTES, 'UTF-8'); ?>');</script>
    <?php endif; ?>
    <?php if (!empty($seo->schema_markup)): ?>
    <script type="application/ld+json"><?php echo $seo->schema_markup; ?></script>
    <?php endif; ?>
    <?php if ($custom_hdr !== ''): echo $custom_hdr; endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        html { scroll-behavior: smooth; }
        :root {
            --navy: #0b1120;
            --navy-2: #0f172a;
            --emerald: #10b981;
            --emerald-dark: #059669;
            --cyan: #06b6d4;
            --slate: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --bg-soft: #f8fafc;
            --white: #ffffff;
        }
        body { background: var(--white); color: var(--slate); line-height: 1.6; overflow-x: hidden; }
        .container { max-width: 1220px; margin: 0 auto; padding: 0 24px; }

        /* Dark Aurora Shell (Navbar + Hero) */
        .aurora-wrapper {
            position: relative;
            background-color: var(--navy);
            background-image:
                radial-gradient(circle at 18% 22%, rgba(16, 185, 129, 0.24), transparent 40%),
                radial-gradient(circle at 82% 18%, rgba(6, 182, 212, 0.22), transparent 42%),
                radial-gradient(circle at 60% 95%, rgba(16, 185, 129, 0.14), transparent 46%);
            color: var(--white);
            overflow: hidden;
        }
        .aurora-wrapper::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(148, 163, 184, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148, 163, 184, 0.06) 1px, transparent 1px);
            background-size: 56px 56px;
            mask-image: radial-gradient(ellipse at center, #000 35%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse at center, #000 35%, transparent 80%);
            pointer-events: none;
        }

        /* Glassmorphic Dark Navbar */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(11, 17, 32, 0.78);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(148, 163, 184, 0.14);
            padding: 15px 0;
        }
        .nav-wrapper { display: flex; align-items: center; justify-content: space-between; gap: 16px; position: relative; z-index: 2; }
        .logo { font-size: 21px; font-weight: 800; color: #fff; text-decoration: none; display: inline-flex; align-items: center; gap: 10px; }
        .logo-badge {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, var(--emerald), var(--cyan));
            color: #062118; display: inline-flex; align-items: center; justify-content: center; font-size: 16px;
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.35);
        }
        .logo span.brand-accent { background: linear-gradient(90deg, #34d399, #22d3ee); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .nav-links { display: flex; gap: 28px; list-style: none; }
        .nav-links a { text-decoration: none; color: #cbd5e1; font-size: 14px; font-weight: 600; transition: color 0.2s; }
        .nav-links a:hover { color: #34d399; }
        .nav-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 10px 20px; border-radius: 10px; font-size: 13.5px; font-weight: 700;
            text-decoration: none; transition: all 0.22s ease; cursor: pointer; white-space: nowrap;
        }
        .btn-emerald {
            background: linear-gradient(135deg, var(--emerald), var(--cyan));
            color: #04211b; border: none;
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.32);
        }
        .btn-emerald:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(16, 185, 129, 0.44); }
        .btn-glass {
            background: rgba(255, 255, 255, 0.06);
            color: #e2e8f0; border: 1px solid rgba(255, 255, 255, 0.16);
        }
        .btn-glass:hover { background: rgba(255, 255, 255, 0.12); border-color: rgba(52, 211, 153, 0.5); color: #fff; }
        .btn-dark { background: var(--navy-2); color: #fff; border: none; }
        .btn-dark:hover { background: var(--emerald-dark); }

        /* Hero */
        .hero {
            position: relative; z-index: 2;
            padding: 68px 0 104px;
            display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 52px; align-items: center;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(52, 211, 153, 0.32);
            color: #6ee7b7; padding: 6px 14px; border-radius: 999px;
            font-size: 12.5px; font-weight: 700; margin-bottom: 22px;
        }
        .hero-badge .dot { width: 7px; height: 7px; border-radius: 50%; background: #34d399; box-shadow: 0 0 10px #34d399; }
        .hero-title {
            font-size: 48px; font-weight: 800; line-height: 1.12; letter-spacing: -0.025em;
            color: #fff; margin-bottom: 18px;
        }
        .hero-title .glow-text {
            background: linear-gradient(90deg, #34d399 0%, #22d3ee 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .hero-subtitle { font-size: 16.5px; color: #94a3b8; margin-bottom: 30px; max-width: 540px; line-height: 1.68; }
        .hero-buttons { display: flex; gap: 14px; flex-wrap: wrap; align-items: center; }

        /* Floating Glassmorphic Dashboard Preview Card */
        .glass-preview {
            position: relative;
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.72), rgba(15, 23, 42, 0.85));
            border: 1px solid rgba(148, 163, 184, 0.22);
            border-radius: 22px;
            padding: 20px;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow: 0 30px 70px rgba(2, 6, 23, 0.65), 0 0 0 1px rgba(16, 185, 129, 0.14);
        }
        .glass-topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
        .window-dots { display: flex; gap: 6px; }
        .window-dots span { width: 10px; height: 10px; border-radius: 50%; }
        .live-pill {
            font-size: 11px; font-weight: 700; color: #6ee7b7;
            background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(52, 211, 153, 0.3);
            padding: 3px 10px; border-radius: 999px; display: inline-flex; align-items: center; gap: 6px;
        }
        .mini-kpi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 16px; }
        .mini-kpi {
            background: rgba(15, 23, 42, 0.72); border: 1px solid rgba(148, 163, 184, 0.15);
            border-radius: 12px; padding: 12px;
        }
        .mini-kpi-val { font-size: 20px; font-weight: 800; color: #fff; line-height: 1.1; }
        .mini-kpi-lbl { font-size: 11px; color: #94a3b8; margin-top: 3px; font-weight: 600; }
        .mini-chart-box {
            background: rgba(15, 23, 42, 0.72); border: 1px solid rgba(148, 163, 184, 0.14);
            border-radius: 14px; padding: 14px 16px; margin-bottom: 14px;
        }
        .mini-chart-head { display: flex; justify-content: space-between; font-size: 12px; color: #cbd5e1; font-weight: 700; margin-bottom: 12px; }
        .bar-row { display: flex; align-items: flex-end; gap: 8px; height: 76px; }
        .bar {
            flex: 1; border-radius: 6px 6px 2px 2px;
            background: linear-gradient(180deg, #34d399, rgba(6, 182, 212, 0.35));
            transition: transform 0.2s;
        }
        .bar:hover { transform: scaleY(1.06); }
        .preview-banner-thumb {
            border-radius: 12px; overflow: hidden; border: 1px solid rgba(148, 163, 184, 0.18);
            max-height: 115px; position: relative;
        }
        .preview-banner-thumb img { width: 100%; height: 115px; object-fit: cover; display: block; opacity: 0.92; }

        /* Overlapping Floating Stats Pill Bar */
        .stats-overlap { margin-top: -42px; position: relative; z-index: 20; }
        .stats-pill {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 26px 34px;
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
        }
        .stat-item { display: flex; align-items: center; gap: 16px; }
        .stat-item:not(:last-child) { border-right: 1px solid #f1f5f9; padding-right: 16px; }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;
        }
        .stat-val { font-size: 30px; font-weight: 800; color: var(--navy-2); line-height: 1.05; }
        .stat-lbl { font-size: 13px; font-weight: 600; color: var(--muted); margin-top: 3px; }

        /* Light Body Sections */
        .section { padding: 80px 0; }
        .section-soft { background: var(--bg-soft); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
        .section-header { text-align: center; max-width: 660px; margin: 0 auto 48px; }
        .section-tag {
            display: inline-block; font-size: 11.5px; font-weight: 800; text-transform: uppercase;
            letter-spacing: 0.09em; color: var(--emerald-dark);
            background: #ecfdf5; border: 1px solid #a7f3d0;
            padding: 5px 13px; border-radius: 999px; margin-bottom: 12px;
        }
        .section-header h2 { font-size: 34px; font-weight: 800; color: var(--navy-2); letter-spacing: -0.02em; margin-bottom: 10px; }
        .section-header p { font-size: 15.5px; color: var(--muted); }

        /* Portals Grid */
        .portals-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; }
        .portal-card {
            background: var(--white); border: 1px solid var(--border); border-radius: 16px;
            padding: 26px; text-decoration: none; color: inherit;
            display: flex; flex-direction: column; gap: 12px; transition: all 0.22s ease;
        }
        .portal-card:hover {
            transform: translateY(-4px); border-color: #6ee7b7;
            box-shadow: 0 18px 36px rgba(16, 185, 129, 0.1);
        }
        .portal-icon { width: 48px; height: 48px; border-radius: 13px; display: flex; align-items: center; justify-content: center; font-size: 19px; }
        .portal-card h3 { font-size: 18px; font-weight: 800; color: var(--navy-2); }
        .portal-card p { font-size: 13.5px; color: var(--muted); flex: 1; }
        .portal-cta { font-size: 13px; font-weight: 700; color: var(--emerald-dark); display: inline-flex; align-items: center; gap: 6px; }

        /* Features Grid */
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 22px; }
        .feature-card {
            background: var(--white); border: 1px solid var(--border); border-radius: 16px;
            padding: 28px; transition: all 0.22s ease;
        }
        .feature-card:hover { transform: translateY(-4px); border-color: #a5f3fc; box-shadow: 0 16px 30px rgba(6, 182, 212, 0.08); }
        .feature-icon {
            width: 48px; height: 48px; border-radius: 12px;
            background: linear-gradient(135deg, #ecfdf5, #ecfeff);
            border: 1px solid #a7f3d0; color: var(--emerald-dark);
            display: flex; align-items: center; justify-content: center; font-size: 19px; margin-bottom: 18px;
        }
        .feature-card h3 { font-size: 18.5px; font-weight: 800; color: var(--navy-2); margin-bottom: 8px; }
        .feature-card p { font-size: 14px; color: var(--muted); }

        /* Active Institutions */
        .inst-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px; }
        .inst-card {
            background: var(--white); border: 1px solid var(--border); border-radius: 14px;
            padding: 20px; display: flex; align-items: center; gap: 15px;
            text-decoration: none; color: inherit; transition: all 0.2s;
        }
        .inst-card:hover { border-color: #6ee7b7; transform: translateY(-2px); box-shadow: 0 12px 24px rgba(15, 23, 42, 0.06); }
        .inst-logo {
            width: 52px; height: 52px; border-radius: 12px; background: #ecfdf5; border: 1px solid #a7f3d0;
            color: var(--emerald-dark); display: flex; align-items: center; justify-content: center;
            font-size: 18px; font-weight: 800; overflow: hidden; flex-shrink: 0;
        }
        .inst-logo img { width: 100%; height: 100%; object-fit: cover; }
        .inst-name { font-size: 15.5px; font-weight: 700; color: var(--navy-2); }
        .inst-meta { font-size: 12.5px; color: var(--muted); margin-top: 2px; }

        /* Pricing Plans */
        .plans-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(265px, 1fr)); gap: 22px; }
        .plan-card {
            background: var(--white); border: 1px solid var(--border); border-radius: 18px;
            padding: 30px; display: flex; flex-direction: column; gap: 14px; transition: all 0.22s;
        }
        .plan-card:hover { transform: translateY(-4px); border-color: #34d399; box-shadow: 0 18px 36px rgba(16, 185, 129, 0.1); }
        .plan-name { font-size: 19px; font-weight: 800; color: var(--navy-2); }
        .plan-price { font-size: 36px; font-weight: 800; color: var(--emerald-dark); line-height: 1.05; }
        .plan-price small { font-size: 13.5px; font-weight: 600; color: var(--muted); }
        .plan-desc { font-size: 13.5px; color: var(--muted); flex: 1; }

        /* Testimonials */
        .testimonials-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 22px; }
        .testi-card {
            background: var(--white); border: 1px solid var(--border); border-radius: 16px;
            padding: 26px; display: flex; flex-direction: column; gap: 14px;
        }
        .testi-stars { color: #f59e0b; font-size: 13px; }
        .testi-text { font-size: 14.5px; color: var(--slate); font-style: italic; flex: 1; }
        .testi-author { font-size: 14px; font-weight: 800; color: var(--navy-2); }
        .testi-role { font-size: 12.5px; color: var(--muted); }

        /* FAQ */
        .faq-list { max-width: 820px; margin: 0 auto; display: flex; flex-direction: column; gap: 12px; }
        .faq-item { background: var(--white); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; }
        .faq-item summary {
            padding: 18px 22px; font-size: 15px; font-weight: 700; color: var(--navy-2);
            cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center;
        }
        .faq-item summary::-webkit-details-marker { display: none; }
        .faq-item summary::after { content: '+'; font-size: 20px; color: var(--emerald-dark); font-weight: 800; }
        .faq-item[open] summary::after { content: '−'; }
        .faq-answer { padding: 0 22px 18px; font-size: 14px; color: var(--muted); }

        /* Dark Footer */
        .footer { background: var(--navy); color: #94a3b8; padding: 52px 0 28px; border-top: 1px solid rgba(148,163,184,0.12); }
        .footer-top { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; padding-bottom: 28px; border-bottom: 1px solid rgba(148,163,184,0.12); }
        .footer-links { display: flex; gap: 22px; flex-wrap: wrap; }
        .footer-links a { color: #cbd5e1; text-decoration: none; font-size: 13.5px; font-weight: 600; transition: color 0.2s; }
        .footer-links a:hover { color: #34d399; }
        .footer-bottom { text-align: center; padding-top: 22px; font-size: 13px; color: #64748b; }

        @media (max-width: 960px) {
            .hero { grid-template-columns: 1fr; text-align: center; padding: 52px 0 92px; }
            .hero-subtitle { margin-left: auto; margin-right: auto; }
            .hero-buttons { justify-content: center; }
            .hero-title { font-size: 36px; }
            .nav-links { display: none; }
            .stats-pill { grid-template-columns: 1fr; padding: 22px; }
            .stat-item:not(:last-child) { border-right: none; border-bottom: 1px solid #f1f5f9; padding-right: 0; padding-bottom: 16px; }
        }
    </style>
</head>
<body>

    <div class="aurora-wrapper">
        <!-- Dark Glassmorphic Navbar -->
        <nav class="navbar">
            <div class="container nav-wrapper">
                <a href="<?php echo base_url(); ?>" class="logo">
                    <?php if ($site_logo_url !== ''): ?>
                        <img src="<?php echo htmlspecialchars($site_logo_url, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8'); ?>" style="max-height: 40px; max-width: 190px; width: auto; object-fit: contain; display: block;">
                    <?php else: ?>
                        <span class="logo-badge"><i class="fa-solid fa-graduation-cap"></i></span>
                        <span>Edu <span class="brand-accent">Nur-Lab</span></span>
                    <?php endif; ?>
                </a>
                <ul class="nav-links">
                    <li><a href="#portals">Portals</a></li>
                    <li><a href="#features">Features</a></li>
                    <?php if (!empty($active_institutions)): ?><li><a href="#institutions">Institutions</a></li><?php endif; ?>
                    <?php if (!empty($plans)): ?><li><a href="#plans">Pricing</a></li><?php endif; ?>
                    <?php if (!empty($faqs)): ?><li><a href="#faq">FAQ</a></li><?php endif; ?>
                </ul>
                <div class="nav-actions">
                    <a href="<?php echo site_url('login'); ?>" class="btn btn-glass"><i class="fa-solid fa-building-columns"></i> Institute Login</a>
                    <a href="<?php echo site_url('admin/login'); ?>" class="btn btn-emerald"><i class="fa-solid fa-shield-halved"></i> Super Admin</a>
                </div>
            </div>
        </nav>

        <!-- Aurora Split Hero -->
        <?php
            $hero_title = !empty($hero->title) ? $hero->title : 'Intelligent Education ERP for Modern Campuses';
            $hero_subtitle = !empty($hero->subtitle) ? $hero->subtitle : 'Manage admissions, attendance, fees, exams, payroll, SMS alerts, and custom school websites from one unified cloud platform.';
            $hero_btn_text = !empty($hero->button_text) ? $hero->button_text : 'Access Control Panel';
            $raw_btn_url = isset($hero->button_url) ? trim((string)$hero->button_url) : '';
            if ($raw_btn_url === '') {
                $hero_btn_url = site_url('admin/login');
            } elseif (preg_match('#^(https?://|mailto:|tel:|\#)#i', $raw_btn_url)) {
                $hero_btn_url = $raw_btn_url;
            } else {
                $hero_btn_url = site_url(ltrim($raw_btn_url, '/'));
            }
            $hero_banner_file = !empty($hero->banner_image) ? basename($hero->banner_image) : 'hero_banner.jpg';
            $hero_banner_url = base_url('uploads/' . $hero_banner_file);
        ?>
        <section class="container hero">
            <div>
                <div class="hero-badge"><span class="dot"></span> Smart Cloud Education ERP</div>
                <h1 class="hero-title"><?php echo htmlspecialchars($hero_title, ENT_QUOTES, 'UTF-8'); ?></h1>
                <p class="hero-subtitle"><?php echo htmlspecialchars($hero_subtitle, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="hero-buttons">
                    <a href="<?php echo htmlspecialchars($hero_btn_url, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-emerald">
                        <?php echo htmlspecialchars($hero_btn_text, ENT_QUOTES, 'UTF-8'); ?> <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="#portals" class="btn btn-glass">Explore Portals</a>
                </div>
            </div>

            <!-- Glowing Glassmorphic ERP Analytics Card -->
            <div class="glass-preview">
                <div class="glass-topbar">
                    <div class="window-dots">
                        <span style="background:#ef4444;"></span>
                        <span style="background:#f59e0b;"></span>
                        <span style="background:#10b981;"></span>
                    </div>
                    <span class="live-pill"><i class="fa-solid fa-circle" style="font-size:7px;"></i> Live Platform Overview</span>
                </div>
                <div class="mini-kpi-grid">
                    <div class="mini-kpi">
                        <div class="mini-kpi-val"><?php echo number_format($stat_inst); ?>+</div>
                        <div class="mini-kpi-lbl">Institutions</div>
                    </div>
                    <div class="mini-kpi">
                        <div class="mini-kpi-val" style="color:#34d399;"><?php echo number_format($stat_stu); ?>+</div>
                        <div class="mini-kpi-lbl">Students</div>
                    </div>
                    <div class="mini-kpi">
                        <div class="mini-kpi-val" style="color:#22d3ee;"><?php echo number_format($stat_emp); ?>+</div>
                        <div class="mini-kpi-lbl">Teachers &amp; Staff</div>
                    </div>
                </div>
                <div class="mini-chart-box">
                    <div class="mini-chart-head">
                        <span>Attendance &amp; Activity Pulse</span>
                        <span style="color:#34d399;">+24.8%</span>
                    </div>
                    <div class="bar-row">
                        <div class="bar" style="height:42%;"></div>
                        <div class="bar" style="height:64%;"></div>
                        <div class="bar" style="height:55%;"></div>
                        <div class="bar" style="height:82%;"></div>
                        <div class="bar" style="height:68%;"></div>
                        <div class="bar" style="height:94%;"></div>
                        <div class="bar" style="height:78%;"></div>
                    </div>
                </div>
                <div class="preview-banner-thumb">
                    <img src="<?php echo htmlspecialchars($hero_banner_url, ENT_QUOTES, 'UTF-8'); ?>" alt="Edu Nur-Lab ERP Preview" loading="eager" decoding="async" fetchpriority="high">
                </div>
            </div>
        </section>
    </div>

    <!-- Overlapping White Stats Pill Bar -->
    <div class="container stats-overlap">
        <div class="stats-pill">
            <div class="stat-item">
                <div class="stat-icon" style="background:#ecfdf5; color:#059669;"><i class="fa-solid fa-school"></i></div>
                <div>
                    <div class="stat-val"><?php echo number_format($stat_inst); ?>+</div>
                    <div class="stat-lbl">Active Institutions</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon" style="background:#ecfeff; color:#0891b2;"><i class="fa-solid fa-user-graduate"></i></div>
                <div>
                    <div class="stat-val"><?php echo number_format($stat_stu); ?>+</div>
                    <div class="stat-lbl">Students Managed</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon" style="background:#fef3c7; color:#d97706;"><i class="fa-solid fa-chalkboard-user"></i></div>
                <div>
                    <div class="stat-val"><?php echo number_format($stat_emp); ?>+</div>
                    <div class="stat-lbl">Teachers &amp; Staff</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dedicated Portals -->
    <section id="portals" class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Role-Based Access</span>
                <h2>Dedicated Portals for Every User</h2>
                <p>Instant, secure access designed separately for super admins, schools, students, and parents.</p>
            </div>
            <div class="portals-grid">
                <a href="<?php echo site_url('admin/login'); ?>" class="portal-card">
                    <div class="portal-icon" style="background:#ecfdf5; color:#059669;"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3>Super Admin</h3>
                    <p>Manage institutions, plans, CMS content, SEO, analytics, SMS gateway, and billing.</p>
                    <span class="portal-cta">Open Console <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="<?php echo site_url('login'); ?>" class="portal-card">
                    <div class="portal-icon" style="background:#ecfeff; color:#0891b2;"><i class="fa-solid fa-building-columns"></i></div>
                    <h3>Institution Panel</h3>
                    <p>Run admissions, attendance, fees, exams, payroll, notices, and school websites.</p>
                    <span class="portal-cta">Institute Login <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="<?php echo site_url('student'); ?>" class="portal-card">
                    <div class="portal-icon" style="background:#eff6ff; color:#2563eb;"><i class="fa-solid fa-user-graduate"></i></div>
                    <h3>Student Portal</h3>
                    <p>View routines, homework, results, attendance logs, library books, and fee invoices.</p>
                    <span class="portal-cta">Student Login <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="<?php echo site_url('parent'); ?>" class="portal-card">
                    <div class="portal-icon" style="background:#fef3c7; color:#d97706;"><i class="fa-solid fa-users"></i></div>
                    <h3>Parent Portal</h3>
                    <p>Track children's attendance, exam progress, notices, and pay tuition fees online.</p>
                    <span class="portal-cta">Parent Login <i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- Features (CMS Managed) -->
    <section id="features" class="section section-soft">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Core Modules</span>
                <h2>Built for Speed, Scale &amp; Simplicity</h2>
                <p>Every workflow modern educational institutions rely on—managed seamlessly in one place.</p>
            </div>
            <div class="features-grid">
                <?php if (!empty($features)): ?>
                    <?php foreach ($features as $f): ?>
                        <?php $f_icon = trim((string)($f->icon ?? '')); ?>
                        <div class="feature-card">
                            <div class="feature-icon">
                                <?php if ($f_icon !== '' && strpos($f_icon, 'fa-') !== false): ?>
                                    <i class="<?php echo htmlspecialchars($f_icon, ENT_QUOTES, 'UTF-8'); ?>"></i>
                                <?php else: ?>
                                    <?php echo htmlspecialchars($f_icon !== '' ? $f_icon : '★', ENT_QUOTES, 'UTF-8'); ?>
                                <?php endif; ?>
                            </div>
                            <h3><?php echo htmlspecialchars((string)($f->title ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?php echo htmlspecialchars((string)($f->description ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-chart-line"></i></div>
                        <h3>Smart Analytics</h3>
                        <p>Track academic performance, daily attendance, and financial summaries in real time.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-credit-card"></i></div>
                        <h3>Automated Fee System</h3>
                        <p>Generate invoices, collect online payments, and send automated SMS receipts effortlessly.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-bolt"></i></div>
                        <h3>Multi-Branch Cloud</h3>
                        <p>Operate multiple campuses with custom domains, role-based access, and instant backups.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Active Institutions -->
    <?php if (!empty($active_institutions)): ?>
    <section id="institutions" class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Trusted Campuses</span>
                <h2>Active Institutions on Edu Nur-Lab</h2>
                <p>Schools and colleges already transforming their operations with our cloud ERP.</p>
            </div>
            <div class="inst-grid">
                <?php foreach ($active_institutions as $inst): ?>
                    <?php
                        $inst_name = $inst->school_name ?: ($inst->branch_name ?: 'Institution');
                        $inst_url = !empty($inst->custom_domain)
                            ? 'https://' . ltrim($inst->custom_domain, '/')
                            : (!empty($inst->alias_url) ? site_url(ltrim($inst->alias_url, '/')) : site_url('login'));
                        $inst_initials = strtoupper(substr(trim($inst_name), 0, 2));
                    ?>
                    <a href="<?php echo htmlspecialchars($inst_url, ENT_QUOTES, 'UTF-8'); ?>" class="inst-card">
                        <div class="inst-logo">
                            <?php if (!empty($inst->logo)): ?>
                                <img src="<?php echo base_url('uploads/' . ltrim($inst->logo, '/')); ?>" alt="<?php echo htmlspecialchars($inst_name, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                            <?php else: ?>
                                <?php echo htmlspecialchars($inst_initials, ENT_QUOTES, 'UTF-8'); ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="inst-name"><?php echo htmlspecialchars($inst_name, ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="inst-meta"><?php echo htmlspecialchars($inst->branch_name ?: ($inst->address ?: 'Verified Campus'), ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Pricing Plans -->
    <?php if (!empty($plans)): ?>
    <section id="plans" class="section section-soft">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Pricing</span>
                <h2>Simple, Transparent Plans</h2>
                <p>Flexible subscription packages managed directly from the Super Admin panel.</p>
            </div>
            <div class="plans-grid">
                <?php foreach ($plans as $plan): ?>
                    <div class="plan-card">
                        <div class="plan-name"><?php echo htmlspecialchars((string)($plan->name ?? 'Plan'), ENT_QUOTES, 'UTF-8'); ?></div>
                        <div class="plan-price">
                            ৳<?php echo number_format((float)($plan->price ?? 0)); ?>
                            <small>/ <?php echo htmlspecialchars((string)($plan->billing_cycle ?? 'period'), ENT_QUOTES, 'UTF-8'); ?></small>
                        </div>
                        <div class="plan-desc"><?php echo htmlspecialchars((string)($plan->description ?? 'All core ERP modules included.'), ENT_QUOTES, 'UTF-8'); ?></div>
                        <a href="<?php echo site_url('login'); ?>" class="btn btn-dark">Get Started <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Testimonials -->
    <?php if (!empty($testimonials)): ?>
    <section id="testimonials" class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Testimonials</span>
                <h2>Loved by Educators &amp; Admins</h2>
                <p>Real stories from schools running daily operations on Edu Nur-Lab.</p>
            </div>
            <div class="testimonials-grid">
                <?php foreach ($testimonials as $t): ?>
                    <div class="testi-card">
                        <div class="testi-stars"><?php echo str_repeat('<i class="fa-solid fa-star"></i>', max(1, min(5, (int)($t->rating ?? 5)))); ?></div>
                        <p class="testi-text">"<?php echo htmlspecialchars((string)($t->comment ?? ''), ENT_QUOTES, 'UTF-8'); ?>"</p>
                        <div>
                            <div class="testi-author"><?php echo htmlspecialchars((string)($t->name ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="testi-role"><?php echo htmlspecialchars(trim((string)($t->designation ?? '') . (!empty($t->institute) ? ' · ' . $t->institute : '')), ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- FAQ -->
    <?php if (!empty($faqs)): ?>
    <section id="faq" class="section section-soft">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">FAQ</span>
                <h2>Frequently Asked Questions</h2>
                <p>Everything you need to know about getting started with Edu Nur-Lab.</p>
            </div>
            <div class="faq-list">
                <?php foreach ($faqs as $faq): ?>
                    <details class="faq-item">
                        <summary><?php echo htmlspecialchars((string)($faq->question ?? ''), ENT_QUOTES, 'UTF-8'); ?></summary>
                        <div class="faq-answer"><?php echo nl2br(htmlspecialchars((string)($faq->answer ?? ''), ENT_QUOTES, 'UTF-8')); ?></div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Dark Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-top">
                <a href="<?php echo base_url(); ?>" class="logo">
                    <?php if ($site_logo_url !== ''): ?>
                        <img src="<?php echo htmlspecialchars($site_logo_url, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8'); ?>" style="max-height: 36px; max-width: 180px; width: auto; object-fit: contain; display: block;">
                    <?php else: ?>
                        <span class="logo-badge"><i class="fa-solid fa-graduation-cap"></i></span>
                        <span>Edu <span class="brand-accent">Nur-Lab</span></span>
                    <?php endif; ?>
                </a>
                <div class="footer-links">
                    <a href="#portals">Portals</a>
                    <a href="#features">Features</a>
                    <a href="<?php echo site_url('login'); ?>">Institute Login</a>
                    <a href="<?php echo site_url('student'); ?>">Student Portal</a>
                    <a href="<?php echo site_url('parent'); ?>">Parent Portal</a>
                    <a href="<?php echo site_url('admin/login'); ?>">Super Admin</a>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8'); ?>. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
