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
        $contact_email = !empty($site_settings->contact_email) ? $site_settings->contact_email : '';
        $contact_phone = !empty($site_settings->contact_phone) ? $site_settings->contact_phone : '';
        $stat_inst = (int)($stats['institutions'] ?? 0);
        $stat_stu  = (int)($stats['students'] ?? 0);
        $stat_emp  = (int)($stats['employees'] ?? 0);
    ?>
    <title><?php echo htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_desc, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="robots" content="<?php echo htmlspecialchars(!empty($seo->robots_meta) ? $seo->robots_meta : 'index, follow', ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars(!empty($seo->og_title) ? $seo->og_title : $meta_title, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars(!empty($seo->og_description) ? $seo->og_description : $meta_desc, ENT_QUOTES, 'UTF-8'); ?>">
    <?php if (!empty($seo->og_image)): ?>
    <meta name="twitter:image" content="<?php echo htmlspecialchars($seo->og_image, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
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
    <?php
        // Auto-generated Rich Schema: SoftwareApplication + Organization
        $auto_app_schema = array(
            '@context'            => 'https://schema.org',
            '@type'               => 'SoftwareApplication',
            'name'                => $site_name,
            'applicationCategory' => 'EducationalApplication',
            'operatingSystem'     => 'Web',
            'url'                 => rtrim(base_url(), '/'),
            'description'         => $meta_desc
        );
        if (!empty($plans)) {
            $offers = array();
            foreach ($plans as $pl) {
                $offers[] = array(
                    '@type'         => 'Offer',
                    'name'          => (string)($pl->name ?? 'Plan'),
                    'price'         => (float)($pl->price ?? 0),
                    'priceCurrency' => 'BDT'
                );
            }
            $auto_app_schema['offers'] = $offers;
        }
    ?>
    <script type="application/ld+json"><?php echo json_encode($auto_app_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP); ?></script>
    <?php if (!empty($faqs)):
        $faq_entities = array();
        foreach ($faqs as $fq) {
            $faq_entities[] = array(
                '@type' => 'Question',
                'name'  => (string)($fq->question ?? ''),
                'acceptedAnswer' => array(
                    '@type' => 'Answer',
                    'text'  => (string)($fq->answer ?? '')
                )
            );
        }
        $auto_faq_schema = array(
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => $faq_entities
        );
    ?>
    <script type="application/ld+json"><?php echo json_encode($auto_faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP); ?></script>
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
            --navy-3: #1e293b;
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
        .container { max-width: 1380px; margin: 0 auto; padding: 0 28px; }

        /* Dark Aurora Shell */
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

        /* Navbar */
        .navbar {
            position: sticky; top: 0; z-index: 1000;
            background: rgba(11, 17, 32, 0.8);
            backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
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
        .brand-accent { background: linear-gradient(90deg, #34d399, #22d3ee); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .nav-links { display: flex; gap: 28px; list-style: none; }
        .nav-links a { text-decoration: none; color: #cbd5e1; font-size: 14px; font-weight: 600; transition: color 0.2s; }
        .nav-links a:hover { color: #34d399; }
        .nav-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 11px 22px; border-radius: 11px; font-size: 13.5px; font-weight: 700;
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
        .btn-dark:hover { background: var(--emerald-dark); transform: translateY(-1px); }

        /* Hero */
        .hero {
            position: relative; z-index: 2;
            padding: 68px 0 108px;
            display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 52px; align-items: center;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(52, 211, 153, 0.32);
            color: #6ee7b7; padding: 6px 14px; border-radius: 999px;
            font-size: 12.5px; font-weight: 700; margin-bottom: 22px;
        }
        .hero-badge .dot { width: 7px; height: 7px; border-radius: 50%; background: #34d399; box-shadow: 0 0 10px #34d399; }
        .hero-title { font-size: 48px; font-weight: 800; line-height: 1.12; letter-spacing: -0.025em; color: #fff; margin-bottom: 18px; }
        .hero-subtitle { font-size: 16.5px; color: #94a3b8; margin-bottom: 30px; max-width: 540px; line-height: 1.68; }
        .hero-buttons { display: flex; gap: 14px; flex-wrap: wrap; align-items: center; }

        /* Glass Dashboard Preview */
        .glass-preview {
            position: relative;
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.72), rgba(15, 23, 42, 0.85));
            border: 1px solid rgba(148, 163, 184, 0.22);
            border-radius: 22px; padding: 20px;
            backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);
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
        .mini-kpi { background: rgba(15, 23, 42, 0.72); border: 1px solid rgba(148, 163, 184, 0.15); border-radius: 12px; padding: 12px; }
        .mini-kpi-val { font-size: 20px; font-weight: 800; color: #fff; line-height: 1.1; }
        .mini-kpi-lbl { font-size: 11px; color: #94a3b8; margin-top: 3px; font-weight: 600; }
        .mini-chart-box { background: rgba(15, 23, 42, 0.72); border: 1px solid rgba(148, 163, 184, 0.14); border-radius: 14px; padding: 14px 16px; margin-bottom: 14px; }
        .mini-chart-head { display: flex; justify-content: space-between; font-size: 12px; color: #cbd5e1; font-weight: 700; margin-bottom: 12px; }
        .bar-row { display: flex; align-items: flex-end; gap: 8px; height: 76px; }
        .bar { flex: 1; border-radius: 6px 6px 2px 2px; background: linear-gradient(180deg, #34d399, rgba(6, 182, 212, 0.35)); }
        .preview-banner-thumb { border-radius: 12px; overflow: hidden; border: 1px solid rgba(148, 163, 184, 0.18); max-height: 115px; }
        .preview-banner-thumb img { width: 100%; height: 115px; object-fit: cover; display: block; opacity: 0.92; }

        /* Overlapping Floating Stats Pill Bar */
        .stats-overlap { margin-top: -44px; position: relative; z-index: 20; }
        .stats-pill {
            background: var(--white); border: 1px solid var(--border); border-radius: 20px;
            padding: 28px 36px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.09);
        }
        .stat-item { display: flex; align-items: center; gap: 16px; }
        .stat-item:not(:last-child) { border-right: 1px solid #f1f5f9; padding-right: 16px; }
        .stat-icon { width: 54px; height: 54px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 21px; flex-shrink: 0; }
        .stat-val { font-size: 30px; font-weight: 800; color: var(--navy-2); line-height: 1.05; }
        .stat-lbl { font-size: 13px; font-weight: 600; color: var(--muted); margin-top: 3px; }

        /* Section Base */
        .section { padding: 88px 0; position: relative; }
        .section-soft {
            background:
                radial-gradient(circle at 12% 15%, rgba(16, 185, 129, 0.05), transparent 36%),
                radial-gradient(circle at 88% 85%, rgba(6, 182, 212, 0.05), transparent 36%),
                var(--bg-soft);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }
        .section-header { text-align: center; max-width: 680px; margin: 0 auto 54px; }
        .section-tag {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 11.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.09em;
            color: var(--emerald-dark); background: #ecfdf5; border: 1px solid #a7f3d0;
            padding: 5px 14px; border-radius: 999px; margin-bottom: 14px;
        }
        .section-header h2 { font-size: 36px; font-weight: 800; color: var(--navy-2); letter-spacing: -0.025em; line-height: 1.18; margin-bottom: 12px; }
        .section-header p { font-size: 15.5px; color: var(--muted); }

        /* Portals Grid */
        .portals-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .portal-card {
            position: relative; overflow: hidden;
            background: var(--white); border: 1px solid var(--border); border-radius: 18px;
            padding: 28px 24px; text-decoration: none; color: inherit;
            display: flex; flex-direction: column; gap: 12px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.03);
            transition: all 0.25s ease;
        }
        .portal-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
            background: var(--card-accent, linear-gradient(90deg, #10b981, #06b6d4));
            opacity: 0.85;
        }
        .portal-card:hover {
            transform: translateY(-6px);
            border-color: #6ee7b7;
            box-shadow: 0 22px 44px rgba(15, 23, 42, 0.09);
        }
        .portal-icon {
            width: 52px; height: 52px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center; font-size: 21px;
            margin-bottom: 4px;
        }
        .portal-card h3 { font-size: 18.5px; font-weight: 800; color: var(--navy-2); }
        .portal-card p { font-size: 13.5px; color: var(--muted); flex: 1; line-height: 1.6; }
        .portal-cta {
            margin-top: 6px; padding-top: 14px; border-top: 1px solid #f1f5f9;
            font-size: 13px; font-weight: 700; color: var(--emerald-dark);
            display: flex; align-items: center; justify-content: space-between;
        }

        /* Bento Features Grid */
        .features-bento { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .feature-card {
            position: relative; overflow: hidden;
            background: var(--white); border: 1px solid var(--border); border-radius: 20px;
            padding: 30px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
            transition: all 0.25s ease;
        }
        .feature-card:hover { transform: translateY(-4px); border-color: #67e8f9; box-shadow: 0 18px 36px rgba(6, 182, 212, 0.1); }
        .feature-card.featured {
            grid-column: span 2;
            background: linear-gradient(135deg, #0b1120 0%, #0f172a 65%, #0d2b2b 100%);
            border-color: rgba(52, 211, 153, 0.28);
            color: #fff;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .feature-card.featured h3 { color: #fff; font-size: 24px; }
        .feature-card.featured p { color: #cbd5e1; font-size: 15px; max-width: 520px; }
        .feature-card.featured .feature-icon {
            background: linear-gradient(135deg, rgba(16,185,129,0.22), rgba(6,182,212,0.22));
            border-color: rgba(52, 211, 153, 0.4); color: #34d399;
        }
        .feature-icon {
            width: 52px; height: 52px; border-radius: 14px;
            background: linear-gradient(135deg, #ecfdf5, #ecfeff);
            border: 1px solid #a7f3d0; color: var(--emerald-dark);
            display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 20px;
        }
        .feature-card h3 { font-size: 19px; font-weight: 800; color: var(--navy-2); margin-bottom: 10px; }
        .feature-card p { font-size: 14px; color: var(--muted); line-height: 1.65; }
        .feature-pill-row { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 20px; }
        .feature-pill {
            font-size: 11.5px; font-weight: 700; color: #6ee7b7;
            background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(52, 211, 153, 0.28);
            padding: 4px 12px; border-radius: 999px;
        }
        .all-modules-wrap { margin-top: 46px; }
        .all-modules-head {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
            margin-bottom: 20px;
        }
        .all-modules-head h3 { font-size: 20px; font-weight: 800; color: var(--navy-2); }
        .all-modules-head span {
            font-size: 12px; font-weight: 700; color: var(--emerald-dark);
            background: #ecfdf5; border: 1px solid #a7f3d0; padding: 4px 12px; border-radius: 999px;
        }
        .all-modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(195px, 1fr));
            gap: 12px;
        }
        .mod-chip {
            background: var(--white); border: 1px solid var(--border); border-radius: 12px;
            padding: 13px 15px; display: flex; align-items: center; gap: 11px;
            font-size: 13px; font-weight: 700; color: var(--slate);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.025);
            transition: all 0.2s ease;
        }
        .mod-chip:hover {
            border-color: #34d399; transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(16, 185, 129, 0.1);
            color: var(--navy-2);
        }
        .mod-chip i {
            width: 30px; height: 30px; border-radius: 8px;
            background: linear-gradient(135deg, #ecfdf5, #ecfeff);
            border: 1px solid #a7f3d0; color: var(--emerald-dark);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 13px; flex-shrink: 0;
        }

        /* Active Institutions */
        .inst-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .inst-card {
            background: var(--white); border: 1px solid var(--border); border-radius: 16px;
            padding: 22px; display: flex; align-items: center; gap: 16px;
            text-decoration: none; color: inherit;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
            transition: all 0.22s ease;
        }
        .inst-card:hover { border-color: #34d399; transform: translateY(-3px); box-shadow: 0 14px 28px rgba(16, 185, 129, 0.1); }
        .inst-logo {
            width: 56px; height: 56px; border-radius: 14px; background: #ecfdf5; border: 1px solid #a7f3d0;
            color: var(--emerald-dark); display: flex; align-items: center; justify-content: center;
            font-size: 18px; font-weight: 800; overflow: hidden; flex-shrink: 0;
        }
        .inst-logo img { width: 100%; height: 100%; object-fit: cover; }
        .inst-info { flex: 1; min-width: 0; }
        .inst-name { font-size: 15.5px; font-weight: 800; color: var(--navy-2); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .inst-meta { font-size: 12.5px; color: var(--muted); margin-top: 2px; display: flex; align-items: center; gap: 5px; }
        .verified-dot { color: var(--emerald); font-size: 12px; }
        .inst-arrow { color: #94a3b8; font-size: 13px; transition: transform 0.2s, color 0.2s; }
        .inst-card:hover .inst-arrow { color: var(--emerald-dark); transform: translateX(3px); }

        /* Pricing Plans */
        .plans-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 24px; align-items: stretch; }
        .plan-card {
            position: relative; background: var(--white); border: 1px solid var(--border);
            border-radius: 22px; padding: 34px 30px; display: flex; flex-direction: column; gap: 16px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04); transition: all 0.25s ease;
        }
        .plan-card:hover { transform: translateY(-5px); box-shadow: 0 22px 44px rgba(15, 23, 42, 0.08); }
        .plan-card.popular {
            background: linear-gradient(160deg, #0b1120 0%, #0f172a 70%, #0d2b2b 100%);
            border: 1.5px solid rgba(52, 211, 153, 0.55);
            color: #fff;
            box-shadow: 0 28px 60px rgba(11, 17, 32, 0.26);
        }
        .popular-badge {
            position: absolute; top: -13px; left: 50%; transform: translateX(-50%);
            background: linear-gradient(90deg, var(--emerald), var(--cyan));
            color: #04211b; font-size: 11px; font-weight: 800; text-transform: uppercase;
            letter-spacing: 0.08em; padding: 4px 14px; border-radius: 999px;
        }
        .plan-name { font-size: 20px; font-weight: 800; color: var(--navy-2); }
        .plan-card.popular .plan-name { color: #fff; }
        .plan-price { font-size: 42px; font-weight: 800; color: var(--emerald-dark); line-height: 1.05; letter-spacing: -0.02em; }
        .plan-card.popular .plan-price { color: #34d399; }
        .plan-price small { font-size: 14px; font-weight: 600; color: var(--muted); }
        .plan-card.popular .plan-price small { color: #94a3b8; }
        .plan-desc { font-size: 14px; color: var(--muted); }
        .plan-card.popular .plan-desc { color: #cbd5e1; }
        .plan-features { list-style: none; display: flex; flex-direction: column; gap: 10px; margin: 6px 0 12px; flex: 1; }
        .plan-features li { font-size: 13.5px; color: var(--slate); display: flex; align-items: center; gap: 10px; font-weight: 500; }
        .plan-card.popular .plan-features li { color: #e2e8f0; }
        .plan-features i { color: var(--emerald); font-size: 13px; flex-shrink: 0; }
        .plan-limits {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px;
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px;
            font-size: 12px; color: var(--slate); font-weight: 600;
        }
        .plan-card.popular .plan-limits { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.12); color: #e2e8f0; }
        .billing-toggle-wrap { display: flex; justify-content: center; margin: -24px auto 40px; }
        .billing-toggle {
            display: inline-flex; align-items: center; gap: 4px;
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 999px;
            padding: 5px; box-shadow: 0 6px 18px rgba(15,23,42,0.06);
        }
        .billing-btn {
            border: none; background: transparent; color: #475569; font-size: 13.5px; font-weight: 700;
            padding: 9px 22px; border-radius: 999px; cursor: pointer; transition: all 0.2s ease;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .billing-btn.active {
            background: linear-gradient(135deg, #10b981, #06b6d4); color: #04211b;
            box-shadow: 0 4px 14px rgba(16,185,129,0.28);
        }
        .save-pill {
            background: #fef3c7; color: #b45309; font-size: 10.5px; font-weight: 800;
            padding: 2px 7px; border-radius: 999px;
        }
        .plan-discount-tag {
            display: inline-block; font-size: 11px; font-weight: 800;
            background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;
            padding: 2px 9px; border-radius: 999px; margin-left: 6px;
        }
        .plan-card.popular .plan-discount-tag { background: rgba(16,185,129,0.18); color: #6ee7b7; border-color: rgba(52,211,153,0.35); }
        .plan-modules-title {
            font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em;
            color: #64748b; margin-top: 6px; margin-bottom: 8px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .plan-card.popular .plan-modules-title { color: #94a3b8; }
        .plan-modules-grid {
            display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px 12px; margin-bottom: 10px;
        }
        .plan-mod-item {
            display: flex; align-items: center; gap: 7px;
            font-size: 12.5px; font-weight: 600; color: #334155;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .plan-mod-item i { color: var(--emerald); font-size: 11px; flex-shrink: 0; }
        .plan-card.popular .plan-mod-item { color: #e2e8f0; }
        .plan-card.popular .plan-mod-item i { color: #34d399; }
        .plan-mod-extra { display: none; }
        .plan-modules-wrap.expanded .plan-mod-extra { display: flex; }
        .btn-toggle-mods {
            background: transparent; border: 1px dashed #cbd5e1; color: #475569;
            font-size: 12px; font-weight: 700; border-radius: 8px;
            padding: 7px 12px; cursor: pointer; width: 100%; margin-bottom: 14px;
            transition: all 0.2s ease;
        }
        .btn-toggle-mods:hover { border-color: var(--emerald); color: var(--emerald-dark); background: #ecfdf5; }
        .plan-card.popular .btn-toggle-mods { border-color: rgba(148,163,184,0.3); color: #94a3b8; }
        .plan-card.popular .btn-toggle-mods:hover { border-color: #34d399; color: #6ee7b7; background: rgba(16,185,129,0.12); }

        /* Testimonials */
        .testimonials-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .testi-card {
            position: relative; background: var(--white); border: 1px solid var(--border);
            border-radius: 20px; padding: 30px; display: flex; flex-direction: column; gap: 16px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.035); transition: all 0.22s ease;
        }
        .testi-card:hover { transform: translateY(-4px); border-color: #a7f3d0; box-shadow: 0 18px 34px rgba(15, 23, 42, 0.07); }
        .testi-quote-mark { position: absolute; top: 18px; right: 24px; font-size: 42px; color: #e2e8f0; font-family: Georgia, serif; line-height: 1; }
        .testi-stars { color: #f59e0b; font-size: 13px; display: flex; gap: 3px; }
        .testi-text { font-size: 14.5px; color: var(--slate); line-height: 1.7; flex: 1; }
        .testi-footer { display: flex; align-items: center; gap: 12px; padding-top: 14px; border-top: 1px solid #f1f5f9; }
        .testi-avatar {
            width: 42px; height: 42px; border-radius: 50%;
            background: linear-gradient(135deg, var(--emerald), var(--cyan));
            color: #04211b; font-weight: 800; font-size: 14px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .testi-author { font-size: 14px; font-weight: 800; color: var(--navy-2); }
        .testi-role { font-size: 12px; color: var(--muted); }

        /* FAQ Two-Column Layout */
        .faq-layout { display: grid; grid-template-columns: 0.85fr 1.15fr; gap: 48px; align-items: start; }
        .faq-side-card {
            background: linear-gradient(145deg, #0b1120, #0f172a);
            border-radius: 22px; padding: 34px; color: #fff;
            border: 1px solid rgba(52, 211, 153, 0.2);
            box-shadow: 0 22px 48px rgba(11, 17, 32, 0.16);
        }
        .faq-side-card h2 { font-size: 30px; font-weight: 800; line-height: 1.18; margin: 12px 0; }
        .faq-side-card p { font-size: 14.5px; color: #94a3b8; margin-bottom: 24px; }
        .faq-list { display: flex; flex-direction: column; gap: 12px; }
        .faq-item {
            background: var(--white); border: 1px solid var(--border); border-radius: 16px;
            overflow: hidden; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.025); transition: border-color 0.2s;
        }
        .faq-item[open] { border-color: #6ee7b7; }
        .faq-item summary {
            padding: 20px 22px; font-size: 15px; font-weight: 700; color: var(--navy-2);
            cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 12px;
        }
        .faq-item summary::-webkit-details-marker { display: none; }
        .faq-item summary::after {
            content: '+'; width: 28px; height: 28px; border-radius: 8px;
            background: #ecfdf5; color: var(--emerald-dark); font-size: 18px; font-weight: 800;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .faq-item[open] summary::after { content: '−'; background: var(--emerald); color: #04211b; }
        .faq-answer { padding: 0 22px 20px; font-size: 14px; color: var(--muted); line-height: 1.7; }

        /* Final Dark Aurora CTA Banner */
        .cta-band {
            padding: 0 0 88px;
        }
        .cta-box {
            position: relative; overflow: hidden;
            background: linear-gradient(135deg, #0b1120 0%, #0f172a 55%, #063b33 100%);
            border-radius: 26px; padding: 62px 48px; text-align: center; color: #fff;
            border: 1px solid rgba(52, 211, 153, 0.28);
            box-shadow: 0 30px 70px rgba(11, 17, 32, 0.22);
        }
        .cta-box h2 { font-size: 36px; font-weight: 800; letter-spacing: -0.02em; margin-bottom: 14px; }
        .cta-box p { font-size: 16px; color: #cbd5e1; max-width: 580px; margin: 0 auto 30px; }
        .cta-actions { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }

        /* Rich Multi-Column Dark Footer */
        .footer { background: var(--navy); color: #94a3b8; padding: 68px 0 30px; border-top: 1px solid rgba(148,163,184,0.12); }
        .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1.1fr; gap: 40px; padding-bottom: 42px; border-bottom: 1px solid rgba(148,163,184,0.12); }
        .footer-desc { font-size: 13.5px; color: #94a3b8; margin-top: 14px; max-width: 320px; line-height: 1.7; }
        .footer-col h4 { font-size: 13px; font-weight: 800; color: #fff; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 16px; }
        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .footer-col a { color: #94a3b8; text-decoration: none; font-size: 13.5px; font-weight: 500; transition: color 0.2s; }
        .footer-col a:hover { color: #34d399; }
        .footer-contact-item { display: flex; align-items: center; gap: 9px; font-size: 13.5px; color: #cbd5e1; margin-bottom: 10px; }
        .footer-contact-item i { color: #34d399; width: 16px; }
        .footer-bottom {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;
            padding-top: 24px; font-size: 13px; color: #64748b;
        }

        @media (max-width: 1024px) {
            .portals-grid { grid-template-columns: repeat(2, 1fr); }
            .features-bento { grid-template-columns: repeat(2, 1fr); }
            .feature-card.featured { grid-column: span 2; }
            .inst-grid, .testimonials-grid { grid-template-columns: repeat(2, 1fr); }
            .faq-layout { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .hero { grid-template-columns: 1fr; text-align: center; padding: 48px 0 92px; }
            .hero-subtitle { margin-left: auto; margin-right: auto; }
            .hero-buttons { justify-content: center; }
            .hero-title { font-size: 34px; }
            .section-header h2, .cta-box h2 { font-size: 28px; }
            .nav-links { display: none; }
            .stats-pill, .portals-grid, .features-bento, .inst-grid, .testimonials-grid, .footer-grid { grid-template-columns: 1fr; }
            .feature-card.featured { grid-column: span 1; }
            .stat-item:not(:last-child) { border-right: none; border-bottom: 1px solid #f1f5f9; padding-right: 0; padding-bottom: 16px; }
            .cta-box { padding: 42px 24px; }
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
                <span class="section-tag"><i class="fa-solid fa-layer-group"></i> Role-Based Access</span>
                <h2>Dedicated Portals for Every User</h2>
                <p>Instant, secure dashboards designed specifically for super admins, schools, students, and parents.</p>
            </div>
            <div class="portals-grid">
                <a href="<?php echo site_url('login'); ?>" class="portal-card" style="--card-accent: linear-gradient(90deg, #10b981, #059669);">
                    <div class="portal-icon" style="background:#ecfdf5; color:#059669;"><i class="fa-solid fa-chalkboard-user"></i></div>
                    <h3>Teacher &amp; Staff</h3>
                    <p>Take daily attendance, publish exam marks, manage classes, and view payroll details.</p>
                    <span class="portal-cta"><span>Staff Login</span> <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="<?php echo site_url('login'); ?>" class="portal-card" style="--card-accent: linear-gradient(90deg, #06b6d4, #0891b2);">
                    <div class="portal-icon" style="background:#ecfeff; color:#0891b2;"><i class="fa-solid fa-building-columns"></i></div>
                    <h3>Institution Panel</h3>
                    <p>Run admissions, attendance, fees, exams, payroll, notices, and school websites.</p>
                    <span class="portal-cta" style="color:#0891b2;"><span>Institute Login</span> <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="<?php echo site_url('student'); ?>" class="portal-card" style="--card-accent: linear-gradient(90deg, #3b82f6, #2563eb);">
                    <div class="portal-icon" style="background:#eff6ff; color:#2563eb;"><i class="fa-solid fa-user-graduate"></i></div>
                    <h3>Student Portal</h3>
                    <p>View routines, homework, results, attendance logs, library books, and fee invoices.</p>
                    <span class="portal-cta" style="color:#2563eb;"><span>Student Login</span> <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="<?php echo site_url('parent'); ?>" class="portal-card" style="--card-accent: linear-gradient(90deg, #f59e0b, #d97706);">
                    <div class="portal-icon" style="background:#fef3c7; color:#d97706;"><i class="fa-solid fa-users"></i></div>
                    <h3>Parent Portal</h3>
                    <p>Track children's attendance, exam progress, notices, and pay tuition fees online.</p>
                    <span class="portal-cta" style="color:#d97706;"><span>Parent Login</span> <i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- Bento Features (CMS Managed) -->
    <section id="features" class="section section-soft">
        <div class="container">
            <div class="section-header">
                <span class="section-tag"><i class="fa-solid fa-sparkles"></i> Core Modules</span>
                <h2>Built for Speed, Scale &amp; Simplicity</h2>
                <p>Every workflow modern educational institutions rely on—managed seamlessly in one cloud suite.</p>
            </div>
            <div class="features-bento">
                <?php if (!empty($features)): ?>
                    <?php $is_bento_span = (count($features) !== 3); ?>
                    <?php foreach ($features as $idx => $f): ?>
                        <?php $f_icon = trim((string)($f->icon ?? '')); ?>
                        <div class="feature-card <?php echo ($idx === 0 && $is_bento_span) ? 'featured' : ''; ?>">
                            <div>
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
                            <?php if ($idx === 0 && $is_bento_span): ?>
                                <div class="feature-pill-row">
                                    <span class="feature-pill"><i class="fa-solid fa-check"></i> Real-Time Sync</span>
                                    <span class="feature-pill"><i class="fa-solid fa-check"></i> Multi-Branch Ready</span>
                                    <span class="feature-pill"><i class="fa-solid fa-check"></i> Automated SMS</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="feature-card featured">
                        <div>
                            <div class="feature-icon"><i class="fa-solid fa-chart-line"></i></div>
                            <h3>All-in-One Smart Campus Command Center</h3>
                            <p>Monitor admissions, daily attendance, fee collections, exams, and teacher payroll across every branch in real time.</p>
                        </div>
                        <div class="feature-pill-row">
                            <span class="feature-pill"><i class="fa-solid fa-check"></i> Live Analytics</span>
                            <span class="feature-pill"><i class="fa-solid fa-check"></i> Role Permissions</span>
                            <span class="feature-pill"><i class="fa-solid fa-check"></i> Cloud Backup</span>
                        </div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-credit-card"></i></div>
                        <h3>Automated Fee &amp; Billing</h3>
                        <p>Generate invoices, accept online payments, and dispatch instant SMS payment receipts.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-comment-sms"></i></div>
                        <h3>Automated SMS Alerts</h3>
                        <p>Send attendance, result, and fee-reminder SMS messages automatically via cron queues.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-globe"></i></div>
                        <h3>Custom School Websites</h3>
                        <p>Every institution gets its own custom domain, notices, gallery, and admission portal.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fa-solid fa-bolt"></i></div>
                        <h3>Fast &amp; Secure Architecture</h3>
                        <p>Built with role-based security, visitor tracking, IP ban controls, and full SEO tools.</p>
                    </div>
                <?php endif; ?>
            </div>

            <?php
                $all_erp_modules = array(
                    'Academic' => 'fa-book-open',
                    'Admission' => 'fa-user-plus',
                    'Alumni' => 'fa-user-graduate',
                    'Attachments Book' => 'fa-paperclip',
                    'Attendance' => 'fa-calendar-check',
                    'Bulk Sms And Email' => 'fa-comment-sms',
                    'Card Management' => 'fa-id-card',
                    'Certificate' => 'fa-certificate',
                    'Custom Domain' => 'fa-globe',
                    'Employee' => 'fa-user-tie',
                    'Events' => 'fa-calendar-days',
                    'Exam Master' => 'fa-award',
                    'File Manager' => 'fa-folder-open',
                    'Homework' => 'fa-pen-to-square',
                    'Hostel' => 'fa-bed',
                    'Human Resource' => 'fa-users-gear',
                    'Inventory' => 'fa-boxes-stacked',
                    'Library' => 'fa-book',
                    'Live Class' => 'fa-video',
                    'Message' => 'fa-envelope',
                    'Office Accounting' => 'fa-calculator',
                    'Online Exam' => 'fa-laptop-code',
                    'Parents' => 'fa-people-roof',
                    'Reception' => 'fa-bell-concierge',
                    'Reports' => 'fa-chart-pie',
                    'Settings' => 'fa-sliders',
                    'Student Accounting' => 'fa-receipt',
                    'Student List' => 'fa-list-ul',
                    'Transport' => 'fa-bus',
                    'Website' => 'fa-browser'
                );
            ?>
            <div class="all-modules-wrap">
                <div class="all-modules-head">
                    <h3>Complete ERP Modules Included</h3>
                    <span><?php echo count($all_erp_modules); ?> Built-in Modules</span>
                </div>
                <div class="all-modules-grid">
                    <?php foreach ($all_erp_modules as $mod_name => $mod_icon): ?>
                        <div class="mod-chip">
                            <i class="fa-solid <?php echo $mod_icon === 'fa-browser' ? 'fa-window-maximize' : $mod_icon; ?>"></i>
                            <span><?php echo htmlspecialchars($mod_name, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Active Institutions -->
    <?php if (!empty($active_institutions)): ?>
    <section id="institutions" class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag"><i class="fa-solid fa-circle-check"></i> Trusted Campuses</span>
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
                        <div class="inst-info">
                            <div class="inst-name"><?php echo htmlspecialchars($inst_name, ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="inst-meta">
                                <i class="fa-solid fa-badge-check verified-dot"></i>
                                <?php echo htmlspecialchars($inst->branch_name ?: ($inst->address ?: 'Verified Campus'), ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        </div>
                        <i class="fa-solid fa-arrow-right inst-arrow"></i>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Pricing Plans (Dynamic Monthly/Yearly Toggle + Full Features & Modules) -->
    <?php if (!empty($plans)): ?>
    <?php
        $max_discount = 0;
        foreach ($plans as $pl) {
            if (!empty($pl->discount_percent) && floatval($pl->discount_percent) > $max_discount) {
                $max_discount = floatval($pl->discount_percent);
            }
        }
    ?>
    <section id="plans" class="section section-soft">
        <div class="container">
            <div class="section-header">
                <span class="section-tag"><i class="fa-solid fa-tags"></i> Pricing</span>
                <h2>Simple, Transparent Plans</h2>
                <p>Flexible subscription packages managed directly from the Super Admin panel.</p>
            </div>

            <div class="billing-toggle-wrap">
                <div class="billing-toggle" role="tablist" aria-label="Billing cycle toggle">
                    <button type="button" class="billing-btn active" id="btnMonthly" onclick="switchBilling('monthly')">Monthly</button>
                    <button type="button" class="billing-btn" id="btnYearly" onclick="switchBilling('yearly')">
                        Yearly <?php if ($max_discount > 0): ?><span class="save-pill">Save up to <?php echo rtrim(rtrim(number_format($max_discount, 1), '0'), '.'); ?>%</span><?php endif; ?>
                    </button>
                </div>
            </div>

            <div class="plans-grid">
                <?php
                    $popular_idx = null;
                    foreach ($plans as $k => $pl_chk) {
                        if (!empty($pl_chk->is_recommended)) { $popular_idx = $k; break; }
                    }
                    if ($popular_idx === null && count($plans) >= 2) { $popular_idx = 1; }
                ?>
                <?php foreach ($plans as $idx => $plan): ?>
                    <?php
                        $is_popular = ($idx === $popular_idx);
                        $monthly = floatval($plan->monthly_price ?? $plan->price ?? 0);
                        $yearly  = floatval($plan->yearly_price ?? ($monthly * 12));
                        $discount = floatval($plan->discount_percent ?? 0);
                        $features_list = array();
                        if (!empty($plan->features)) {
                            $parts = preg_split('/\r\n|\r|\n|,/', (string)$plan->features);
                            foreach ($parts as $pt) {
                                $pt = trim($pt);
                                if ($pt !== '') { $features_list[] = $pt; }
                            }
                        }
                        $modules_list = array();
                        if (!empty($plan->modules)) {
                            $decoded = json_decode((string)$plan->modules, true);
                            if (is_array($decoded)) {
                                foreach ($decoded as $mk => $mv) {
                                    $label = is_string($mv) ? $mv : (is_string($mk) ? $mk : '');
                                    $label = trim($label);
                                    if ($label !== '' && $mv !== false && $mv !== 0 && $mv !== '0') {
                                        $modules_list[] = ucwords(str_replace(array('_', '-'), ' ', $label));
                                    }
                                }
                            }
                        }
                        $fmt_limit = function($val) {
                            $v = intval($val ?? 0);
                            return $v > 0 ? number_format($v) : 'Unlimited';
                        };
                    ?>
                    <div class="plan-card <?php echo $is_popular ? 'popular' : ''; ?>">
                        <?php if ($is_popular): ?><span class="popular-badge">Most Popular</span><?php endif; ?>
                        <div class="plan-name">
                            <?php echo htmlspecialchars((string)($plan->name ?? 'Plan'), ENT_QUOTES, 'UTF-8'); ?>
                            <?php if ($discount > 0): ?>
                                <span class="plan-discount-tag yearly-only" style="display:none;">-<?php echo rtrim(rtrim(number_format($discount, 1), '0'), '.'); ?>%</span>
                            <?php endif; ?>
                        </div>
                        <div class="plan-price">
                            <span class="price-val" data-monthly="<?php echo number_format($monthly); ?>" data-yearly="<?php echo number_format($yearly); ?>">৳<?php echo number_format($monthly); ?></span>
                            <small class="price-cycle">/ month</small>
                        </div>

                        <div class="plan-limits">
                            <div><i class="fa-solid fa-user-graduate" style="color:var(--emerald);"></i> Students: <?php echo $fmt_limit($plan->student_limit ?? 0); ?></div>
                            <div><i class="fa-solid fa-chalkboard-user" style="color:var(--emerald);"></i> Teachers: <?php echo $fmt_limit($plan->teacher_limit ?? 0); ?></div>
                            <div><i class="fa-solid fa-users" style="color:var(--emerald);"></i> Parents: <?php echo $fmt_limit($plan->parents_limit ?? 0); ?></div>
                            <div><i class="fa-solid fa-user-tie" style="color:var(--emerald);"></i> Staff: <?php echo $fmt_limit($plan->staff_limit ?? 0); ?></div>
                            <div style="grid-column:span 2;"><i class="fa-solid fa-code-branch" style="color:var(--emerald);"></i> Branches: <?php echo $fmt_limit($plan->branch_limit ?? 0); ?></div>
                        </div>

                        <?php if (!empty($features_list)): ?>
                            <div class="plan-modules-title">Included Features</div>
                            <ul class="plan-features" style="flex:0 0 auto;">
                                <?php foreach ($features_list as $feat): ?>
                                    <li><i class="fa-solid fa-circle-check"></i> <span><?php echo htmlspecialchars($feat, ENT_QUOTES, 'UTF-8'); ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <?php if (!empty($modules_list)): ?>
                            <?php $mod_preview_count = 8; $has_more_mods = count($modules_list) > $mod_preview_count; ?>
                            <div class="plan-modules-wrap" id="planMods-<?php echo $idx; ?>">
                                <div class="plan-modules-title">
                                    <span>Included Modules</span>
                                    <span><?php echo count($modules_list); ?> Total</span>
                                </div>
                                <div class="plan-modules-grid">
                                    <?php foreach ($modules_list as $m_idx => $mod): ?>
                                        <div class="plan-mod-item <?php echo ($m_idx >= $mod_preview_count) ? 'plan-mod-extra' : ''; ?>" title="<?php echo htmlspecialchars($mod, ENT_QUOTES, 'UTF-8'); ?>">
                                            <i class="fa-solid fa-check"></i>
                                            <span><?php echo htmlspecialchars($mod, ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php if ($has_more_mods): ?>
                                    <button type="button" class="btn-toggle-mods" onclick="togglePlanMods(<?php echo $idx; ?>, this, <?php echo count($modules_list) - $mod_preview_count; ?>)">
                                        + Show <?php echo count($modules_list) - $mod_preview_count; ?> more modules
                                    </button>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <div style="flex:1;"></div>

                        <a href="<?php echo site_url('login'); ?>" class="btn <?php echo $is_popular ? 'btn-emerald' : 'btn-dark'; ?>" style="width:100%; margin-top:auto;">
                            Get Started <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <script>
        function switchBilling(cycle) {
            const isYearly = cycle === 'yearly';
            document.getElementById('btnMonthly').classList.toggle('active', !isYearly);
            document.getElementById('btnYearly').classList.toggle('active', isYearly);
            document.querySelectorAll('.price-val').forEach(el => {
                el.textContent = '৳' + (isYearly ? el.dataset.yearly : el.dataset.monthly);
            });
            document.querySelectorAll('.price-cycle').forEach(el => {
                el.textContent = isYearly ? '/ year' : '/ month';
            });
            document.querySelectorAll('.yearly-only').forEach(el => {
                el.style.display = isYearly ? 'inline-block' : 'none';
            });
        }
        function togglePlanMods(idx, btn, extraCount) {
            const wrap = document.getElementById('planMods-' + idx);
            if (!wrap) return;
            const expanded = wrap.classList.toggle('expanded');
            btn.textContent = expanded ? '− Show fewer modules' : '+ Show ' + extraCount + ' more modules';
        }
    </script>
    <?php endif; ?>

    <!-- Testimonials -->
    <?php if (!empty($testimonials)): ?>
    <section id="testimonials" class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag"><i class="fa-solid fa-quote-left"></i> Testimonials</span>
                <h2>Loved by Educators &amp; Admins</h2>
                <p>Real feedback from schools running their daily operations on Edu Nur-Lab.</p>
            </div>
            <div class="testimonials-grid">
                <?php foreach ($testimonials as $t): ?>
                    <?php $t_name = (string)($t->name ?? 'User'); $t_init = strtoupper(substr(trim($t_name), 0, 2)); ?>
                    <div class="testi-card">
                        <span class="testi-quote-mark">&rdquo;</span>
                        <div class="testi-stars"><?php echo str_repeat('<i class="fa-solid fa-star"></i>', max(1, min(5, (int)($t->rating ?? 5)))); ?></div>
                        <p class="testi-text">"<?php echo htmlspecialchars((string)($t->comment ?? ''), ENT_QUOTES, 'UTF-8'); ?>"</p>
                        <div class="testi-footer">
                            <div class="testi-avatar"><?php echo htmlspecialchars($t_init, ENT_QUOTES, 'UTF-8'); ?></div>
                            <div>
                                <div class="testi-author"><?php echo htmlspecialchars($t_name, ENT_QUOTES, 'UTF-8'); ?></div>
                                <div class="testi-role"><?php echo htmlspecialchars(trim((string)($t->designation ?? '') . (!empty($t->institute) ? ' · ' . $t->institute : '')), ENT_QUOTES, 'UTF-8'); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Two-Column FAQ Section -->
    <?php if (!empty($faqs)): ?>
    <section id="faq" class="section section-soft">
        <div class="container">
            <div class="faq-layout">
                <div class="faq-side-card">
                    <span class="section-tag" style="background:rgba(16,185,129,0.14); border-color:rgba(52,211,153,0.3); color:#6ee7b7;">FAQ</span>
                    <h2>Questions? We've got answers.</h2>
                    <p>Everything schools, teachers, and administrators need to know before launching on Edu Nur-Lab.</p>
                    <a href="<?php echo site_url('login'); ?>" class="btn btn-emerald">Open Institute Portal <i class="fa-solid fa-arrow-right"></i></a>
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
        </div>
    </section>
    <?php endif; ?>

    <!-- Final Dark Aurora CTA Banner -->
    <section class="section cta-band">
        <div class="container">
            <div class="cta-box">
                <span class="section-tag" style="background:rgba(16,185,129,0.14); border-color:rgba(52,211,153,0.32); color:#6ee7b7;">Get Started Today</span>
                <h2>Ready to Upgrade Your Campus Management?</h2>
                <p>Join modern institutions automating admissions, attendance, fees, exams, and communication with <?php echo htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8'); ?>.</p>
                <div class="cta-actions">
                    <a href="<?php echo site_url('login'); ?>" class="btn btn-emerald"><i class="fa-solid fa-rocket"></i> Launch Institute Panel</a>
                    <a href="<?php echo site_url('admin/login'); ?>" class="btn btn-glass"><i class="fa-solid fa-shield-halved"></i> Super Admin Console</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Rich Multi-Column Dark Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="<?php echo base_url(); ?>" class="logo">
                        <?php if ($site_logo_url !== ''): ?>
                            <img src="<?php echo htmlspecialchars($site_logo_url, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8'); ?>" style="max-height: 38px; max-width: 190px; width: auto; object-fit: contain; display: block;">
                        <?php else: ?>
                            <span class="logo-badge"><i class="fa-solid fa-graduation-cap"></i></span>
                            <span>Edu <span class="brand-accent">Nur-Lab</span></span>
                        <?php endif; ?>
                    </a>
                    <p class="footer-desc">Complete cloud-based education management ERP built for schools, madrasas, and multi-branch institutions.</p>
                </div>
                <div class="footer-col">
                    <h4>Platform</h4>
                    <ul>
                        <li><a href="#features">Core Features</a></li>
                        <li><a href="#portals">Dedicated Portals</a></li>
                        <?php if (!empty($active_institutions)): ?><li><a href="#institutions">Institutions</a></li><?php endif; ?>
                        <?php if (!empty($plans)): ?><li><a href="#plans">Pricing Plans</a></li><?php endif; ?>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Portals</h4>
                    <ul>
                        <li><a href="<?php echo site_url('login'); ?>">Institution Login</a></li>
                        <li><a href="<?php echo site_url('student'); ?>">Student Portal</a></li>
                        <li><a href="<?php echo site_url('parent'); ?>">Parent Portal</a></li>
                        <li><a href="<?php echo site_url('admin/login'); ?>">Super Admin</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <?php if ($contact_email !== ''): ?>
                        <div class="footer-contact-item"><i class="fa-solid fa-envelope"></i> <?php echo htmlspecialchars($contact_email, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                    <?php if ($contact_phone !== ''): ?>
                        <div class="footer-contact-item"><i class="fa-solid fa-phone"></i> <?php echo htmlspecialchars($contact_phone, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                    <?php if ($contact_email === '' && $contact_phone === ''): ?>
                        <div class="footer-contact-item"><i class="fa-solid fa-globe"></i> <?php echo htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'edu.nur-lab.com', ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8'); ?>. All rights reserved.</span>
                <span>Powered by Smart Cloud Education ERP</span>
            </div>
        </div>
    </footer>

</body>
</html>
