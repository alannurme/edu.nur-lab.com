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
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-soft: #eff6ff;
            --secondary: #0f172a;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
            --white: #ffffff;
            --border: #e2e8f0;
            --accent: #0ea5e9;
            --success: #059669;
        }
        body { background-color: var(--bg-light); color: var(--text-dark); line-height: 1.6; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border);
            padding: 14px 0;
        }
        .nav-wrapper { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .logo { font-size: 22px; font-weight: 800; color: var(--secondary); text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .logo-badge {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 16px;
        }
        .logo span { color: var(--primary); }
        .nav-links { display: flex; gap: 26px; list-style: none; }
        .nav-links a { text-decoration: none; color: var(--text-muted); font-size: 14px; font-weight: 600; transition: color 0.2s; }
        .nav-links a:hover { color: var(--primary); }
        .nav-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 10px 20px; border-radius: 10px; font-size: 14px; font-weight: 600;
            text-decoration: none; transition: all 0.2s ease; cursor: pointer; white-space: nowrap;
        }
        .btn-outline { border: 1px solid var(--border); color: var(--text-dark); background: var(--white); }
        .btn-outline:hover { background: #f1f5f9; border-color: #cbd5e1; }
        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8); color: var(--white);
            border: none; box-shadow: 0 6px 18px rgba(37, 99, 235, 0.25);
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 10px 22px rgba(37, 99, 235, 0.32); }

        /* Hero */
        .hero-section {
            background: radial-gradient(circle at 85% 20%, rgba(37, 99, 235, 0.08), transparent 45%),
                        radial-gradient(circle at 10% 80%, rgba(14, 165, 233, 0.07), transparent 40%),
                        var(--bg-light);
            padding: 72px 0 64px;
        }
        .hero { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 48px; align-items: center; }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--primary-soft); color: var(--primary);
            border: 1px solid #dbeafe;
            padding: 6px 14px; border-radius: 999px; font-size: 13px; font-weight: 700; margin-bottom: 18px;
        }
        .hero-title { font-size: 46px; font-weight: 800; color: var(--secondary); line-height: 1.14; margin-bottom: 18px; letter-spacing: -0.02em; }
        .hero-subtitle { font-size: 17px; color: var(--text-muted); margin-bottom: 28px; max-width: 560px; }
        .hero-buttons { display: flex; gap: 12px; flex-wrap: wrap; }
        .hero-image-wrapper {
            position: relative; border-radius: 20px; overflow: hidden;
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.12);
            border: 1px solid var(--border); background: #fff;
        }
        .hero-image-wrapper img { width: 100%; height: auto; display: block; object-fit: cover; }

        /* Stats Strip */
        .stats-bar { margin-top: -28px; position: relative; z-index: 10; }
        .stats-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px;
            background: var(--white); border: 1px solid var(--border);
            border-radius: 16px; padding: 24px 28px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.05);
        }
        .stat-item { display: flex; align-items: center; gap: 16px; }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;
        }
        .stat-value { font-size: 28px; font-weight: 800; color: var(--secondary); line-height: 1.1; }
        .stat-label { font-size: 13px; font-weight: 600; color: var(--text-muted); margin-top: 2px; }

        /* Shared Sections */
        .section { padding: 76px 0; }
        .section-white { background: var(--white); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
        .section-header { text-align: center; max-width: 660px; margin: 0 auto 48px; }
        .section-tag {
            display: inline-block; font-size: 12px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.08em; color: var(--primary); background: var(--primary-soft);
            padding: 5px 12px; border-radius: 999px; margin-bottom: 12px;
        }
        .section-header h2 { font-size: 32px; font-weight: 800; color: var(--secondary); margin-bottom: 10px; letter-spacing: -0.015em; }
        .section-header p { font-size: 15.5px; color: var(--text-muted); }

        /* Quick Portals */
        .portals-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 20px; }
        .portal-card {
            background: var(--white); border: 1px solid var(--border); border-radius: 14px;
            padding: 24px; text-decoration: none; color: inherit; transition: all 0.2s;
            display: flex; flex-direction: column; gap: 10px;
        }
        .portal-card:hover { transform: translateY(-3px); border-color: #93c5fd; box-shadow: 0 12px 26px rgba(37, 99, 235, 0.08); }
        .portal-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .portal-card h3 { font-size: 17px; font-weight: 700; color: var(--secondary); }
        .portal-card p { font-size: 13.5px; color: var(--text-muted); flex: 1; }
        .portal-link { font-size: 13px; font-weight: 700; color: var(--primary); display: inline-flex; align-items: center; gap: 6px; }

        /* Features */
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }
        .feature-card {
            padding: 28px; border-radius: 14px; background: var(--bg-light);
            border: 1px solid var(--border); transition: transform 0.2s, box-shadow 0.2s;
        }
        .feature-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(15, 23, 42, 0.05); }
        .feature-icon {
            width: 48px; height: 48px; background: #dbeafe; color: var(--primary);
            border-radius: 12px; display: flex; align-items: center; justify-content: center;
            font-size: 20px; margin-bottom: 18px;
        }
        .feature-card h3 { font-size: 19px; font-weight: 700; margin-bottom: 10px; color: var(--secondary); }
        .feature-card p { font-size: 14px; color: var(--text-muted); }

        /* Institutions */
        .inst-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .inst-card {
            background: var(--white); border: 1px solid var(--border); border-radius: 14px;
            padding: 22px; display: flex; align-items: center; gap: 16px;
            text-decoration: none; color: inherit; transition: all 0.2s;
        }
        .inst-card:hover { border-color: #93c5fd; transform: translateY(-2px); box-shadow: 0 10px 22px rgba(15, 23, 42, 0.05); }
        .inst-logo {
            width: 54px; height: 54px; border-radius: 12px; background: var(--primary-soft);
            color: var(--primary); display: flex; align-items: center; justify-content: center;
            font-size: 20px; font-weight: 800; overflow: hidden; flex-shrink: 0; border: 1px solid #dbeafe;
        }
        .inst-logo img { width: 100%; height: 100%; object-fit: cover; }
        .inst-name { font-size: 16px; font-weight: 700; color: var(--secondary); }
        .inst-meta { font-size: 12.5px; color: var(--text-muted); margin-top: 2px; }

        /* Pricing */
        .plans-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px; }
        .plan-card {
            background: var(--white); border: 1px solid var(--border); border-radius: 16px;
            padding: 30px; display: flex; flex-direction: column; gap: 14px; transition: all 0.2s;
        }
        .plan-card:hover { transform: translateY(-4px); box-shadow: 0 14px 30px rgba(15, 23, 42, 0.06); border-color: #93c5fd; }
        .plan-name { font-size: 19px; font-weight: 800; color: var(--secondary); }
        .plan-price { font-size: 34px; font-weight: 800; color: var(--primary); line-height: 1.1; }
        .plan-price small { font-size: 14px; font-weight: 600; color: var(--text-muted); }
        .plan-desc { font-size: 13.5px; color: var(--text-muted); flex: 1; }

        /* Testimonials */
        .testimonials-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 24px; }
        .testi-card { background: var(--bg-light); border: 1px solid var(--border); border-radius: 14px; padding: 26px; display: flex; flex-direction: column; gap: 14px; }
        .testi-stars { color: #f59e0b; font-size: 13px; }
        .testi-text { font-size: 14.5px; color: var(--text-dark); font-style: italic; flex: 1; }
        .testi-author { font-size: 14px; font-weight: 700; color: var(--secondary); }
        .testi-role { font-size: 12.5px; color: var(--text-muted); }

        /* FAQ */
        .faq-list { max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 12px; }
        .faq-item { background: var(--white); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }
        .faq-item summary {
            padding: 18px 22px; font-size: 15px; font-weight: 700; color: var(--secondary);
            cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center;
        }
        .faq-item summary::-webkit-details-marker { display: none; }
        .faq-item summary::after { content: '+'; font-size: 20px; color: var(--primary); font-weight: 700; }
        .faq-item[open] summary::after { content: '−'; }
        .faq-answer { padding: 0 22px 18px; font-size: 14px; color: var(--text-muted); }

        /* Footer */
        .footer { background: var(--secondary); color: #cbd5e1; padding: 48px 0 28px; }
        .footer-top { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; padding-bottom: 28px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .footer-brand { font-size: 20px; font-weight: 800; color: #fff; text-decoration: none; }
        .footer-brand span { color: #60a5fa; }
        .footer-links { display: flex; gap: 20px; flex-wrap: wrap; }
        .footer-links a { color: #cbd5e1; text-decoration: none; font-size: 13.5px; font-weight: 500; }
        .footer-links a:hover { color: #fff; }
        .footer-bottom { text-align: center; padding-top: 20px; font-size: 13px; color: #94a3b8; }

        @media (max-width: 900px) {
            .hero { grid-template-columns: 1fr; text-align: center; }
            .hero-subtitle { margin-left: auto; margin-right: auto; }
            .hero-title { font-size: 34px; }
            .hero-buttons { justify-content: center; }
            .nav-links { display: none; }
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- Header Navigation -->
    <nav class="navbar">
        <div class="container nav-wrapper">
            <a href="<?php echo base_url(); ?>" class="logo">
                <span class="logo-badge"><i class="fa-solid fa-graduation-cap"></i></span>
                Edu <span>Nur-Lab</span>
            </a>
            <ul class="nav-links">
                <li><a href="#features">Features</a></li>
                <li><a href="#portals">Portals</a></li>
                <?php if (!empty($active_institutions)): ?><li><a href="#institutions">Institutions</a></li><?php endif; ?>
                <?php if (!empty($plans)): ?><li><a href="#plans">Plans</a></li><?php endif; ?>
                <?php if (!empty($faqs)): ?><li><a href="#faq">FAQ</a></li><?php endif; ?>
            </ul>
            <div class="nav-actions">
                <a href="<?php echo site_url('login'); ?>" class="btn btn-outline"><i class="fa-solid fa-building-columns"></i> Institute Login</a>
                <a href="<?php echo site_url('admin/login'); ?>" class="btn btn-primary"><i class="fa-solid fa-shield-halved"></i> Super Admin</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section (Managed via Super Admin -> CMS -> Hero Banner) -->
    <?php
        $hero_title = !empty($hero->title) ? $hero->title : 'Empowering Education with Intelligent Management';
        $hero_subtitle = !empty($hero->subtitle) ? $hero->subtitle : 'All-in-one comprehensive school and institution management solution. Streamline attendance, fees, exams, and student performance effortlessly.';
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
    <section class="hero-section">
        <div class="container hero">
            <div>
                <div class="hero-badge"><i class="fa-solid fa-sparkles"></i> Smart Education ERP Platform</div>
                <h1 class="hero-title"><?php echo htmlspecialchars($hero_title, ENT_QUOTES, 'UTF-8'); ?></h1>
                <p class="hero-subtitle"><?php echo htmlspecialchars($hero_subtitle, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="hero-buttons">
                    <a href="<?php echo htmlspecialchars($hero_btn_url, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary">
                        <?php echo htmlspecialchars($hero_btn_text, ENT_QUOTES, 'UTF-8'); ?> <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="#features" class="btn btn-outline">Explore Features</a>
                </div>
            </div>
            <div class="hero-image-wrapper">
                <img src="<?php echo htmlspecialchars($hero_banner_url, ENT_QUOTES, 'UTF-8'); ?>" alt="Education Management Platform" loading="eager" decoding="async" fetchpriority="high">
            </div>
        </div>
    </section>

    <!-- Live Platform Stats -->
    <div class="container stats-bar">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-icon" style="background: #eff6ff; color: #2563eb;"><i class="fa-solid fa-school"></i></div>
                <div>
                    <div class="stat-value"><?php echo number_format((int)($stats['institutions'] ?? 0)); ?>+</div>
                    <div class="stat-label">Active Institutions</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon" style="background: #ecfdf5; color: #059669;"><i class="fa-solid fa-user-graduate"></i></div>
                <div>
                    <div class="stat-value"><?php echo number_format((int)($stats['students'] ?? 0)); ?>+</div>
                    <div class="stat-label">Students Managed</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon" style="background: #fef3c7; color: #d97706;"><i class="fa-solid fa-chalkboard-user"></i></div>
                <div>
                    <div class="stat-value"><?php echo number_format((int)($stats['employees'] ?? 0)); ?>+</div>
                    <div class="stat-label">Teachers & Staff</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Portal Access -->
    <section id="portals" class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Quick Access</span>
                <h2>Dedicated Portals for Everyone</h2>
                <p>Seamless role-based login portals for administrators, teachers, students, and parents.</p>
            </div>
            <div class="portals-grid">
                <a href="<?php echo site_url('admin/login'); ?>" class="portal-card">
                    <div class="portal-icon" style="background: #eff6ff; color: #2563eb;"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3>Super Admin</h3>
                    <p>Manage institutions, plans, CMS content, SMS gateway, and platform billing.</p>
                    <span class="portal-link">Open Portal <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="<?php echo site_url('login'); ?>" class="portal-card">
                    <div class="portal-icon" style="background: #ecfdf5; color: #059669;"><i class="fa-solid fa-building-columns"></i></div>
                    <h3>Institution Panel</h3>
                    <p>Run admissions, attendance, fees, exams, payroll, and school website.</p>
                    <span class="portal-link">Login Now <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="<?php echo site_url('student'); ?>" class="portal-card">
                    <div class="portal-icon" style="background: #f0f9ff; color: #0284c7;"><i class="fa-solid fa-user-graduate"></i></div>
                    <h3>Student Portal</h3>
                    <p>Check class routine, homework, exam results, attendance, and fee invoices.</p>
                    <span class="portal-link">Enter Portal <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="<?php echo site_url('parent'); ?>" class="portal-card">
                    <div class="portal-icon" style="background: #fef3c7; color: #d97706;"><i class="fa-solid fa-users"></i></div>
                    <h3>Parent Portal</h3>
                    <p>Monitor children's attendance, academic progress, notices, and online payments.</p>
                    <span class="portal-link">Enter Portal <i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section (Managed via Super Admin -> CMS -> Features) -->
    <section id="features" class="section section-white">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Features</span>
                <h2>Why Choose Edu Nur-Lab?</h2>
                <p>Designed for modern educational institutes with powerful tools tailored for administrators, teachers, and students.</p>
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
                        <p>Track academic progress, attendance stats, and financial reports in real-time with clean visual charts.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-credit-card"></i></div>
                        <h3>Automated Fee System</h3>
                        <p>Manage student fee structures, generate invoices, and integrate online payment gateways seamlessly.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-bolt"></i></div>
                        <h3>Multi-Branch Management</h3>
                        <p>Seamlessly control multiple campus branches, user permissions, and staff accounts from one central panel.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Active Institutions Directory (Managed via Super Admin -> Institutions) -->
    <?php if (!empty($active_institutions)): ?>
    <section id="institutions" class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Trusted Campuses</span>
                <h2>Active Institutions on Edu Nur-Lab</h2>
                <p>Explore institutions already powering their campus operations with our platform.</p>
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
                            <div class="inst-meta">
                                <?php echo htmlspecialchars($inst->branch_name ?: ($inst->address ?: 'Verified Campus'), ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Pricing Plans (Managed via Super Admin -> Plans) -->
    <?php if (!empty($plans)): ?>
    <section id="plans" class="section section-white">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Pricing</span>
                <h2>Flexible Plans for Every Campus</h2>
                <p>Choose a subscription plan managed directly from the Super Admin panel.</p>
            </div>
            <div class="plans-grid">
                <?php foreach ($plans as $plan): ?>
                    <div class="plan-card">
                        <div class="plan-name"><?php echo htmlspecialchars((string)($plan->name ?? 'Plan'), ENT_QUOTES, 'UTF-8'); ?></div>
                        <div class="plan-price">
                            ৳<?php echo number_format((float)($plan->price ?? 0)); ?>
                            <small>/ <?php echo htmlspecialchars((string)($plan->billing_cycle ?? 'period'), ENT_QUOTES, 'UTF-8'); ?></small>
                        </div>
                        <div class="plan-desc"><?php echo htmlspecialchars((string)($plan->description ?? 'Complete ERP features included.'), ENT_QUOTES, 'UTF-8'); ?></div>
                        <a href="<?php echo site_url('login'); ?>" class="btn btn-primary">Get Started</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Testimonials (Managed via Super Admin -> CMS -> Testimonials) -->
    <?php if (!empty($testimonials)): ?>
    <section id="testimonials" class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Testimonials</span>
                <h2>What Institutions Say</h2>
                <p>Feedback from school leaders using Edu Nur-Lab every day.</p>
            </div>
            <div class="testimonials-grid">
                <?php foreach ($testimonials as $t): ?>
                    <div class="testi-card">
                        <div class="testi-stars">
                            <?php echo str_repeat('<i class="fa-solid fa-star"></i>', max(1, min(5, (int)($t->rating ?? 5)))); ?>
                        </div>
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

    <!-- FAQ Section (Managed via Super Admin -> CMS -> FAQ) -->
    <?php if (!empty($faqs)): ?>
    <section id="faq" class="section section-white">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">FAQ</span>
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers to common questions about the platform.</p>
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

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-top">
                <a href="<?php echo base_url(); ?>" class="footer-brand">Edu <span>Nur-Lab</span></a>
                <div class="footer-links">
                    <a href="#features">Features</a>
                    <a href="#portals">Portals</a>
                    <a href="<?php echo site_url('login'); ?>">Institute Login</a>
                    <a href="<?php echo site_url('student'); ?>">Student Portal</a>
                    <a href="<?php echo site_url('parent'); ?>">Parent Portal</a>
                    <a href="<?php echo site_url('admin/login'); ?>">Super Admin</a>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
