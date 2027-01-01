<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Generate Student Certificate', 'institution' => $institution)); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        :root {
            --brand-primary: #f59e0b;
            --brand-primary-hover: #d97706;
            --brand-primary-light: #fffbeb;
            --brand-primary-soft: #fef3c7;
            --brand-dark: #0f172a;
            --text-heading: #1e293b;
            --text-body: #334155;
            --text-muted: #64748b;
            --border-soft: #e2e8f0;
            --bg-page: #f8fafc;
            --card-bg: #ffffff;
            --radius-md: 10px;
            --radius-lg: 14px;
            --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --shadow-hover: 0 10px 25px -3px rgba(15, 23, 42, 0.08);
        }

        body.dashboard-body {
            background-color: var(--bg-page);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* Top Page Header */
        .page-header-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin: 4px 0 0 0;
        }

        .btn-top-print {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border: none;
            padding: 10px 22px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.28);
            transition: all 0.2s ease;
        }

        .btn-top-print:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.38);
        }

        /* KPI Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .stat-icon-amber { background: #fffbeb; color: #d97706; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-purple { background: #faf5ff; color: #7c3aed; }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Filter Panel */
        .filter-panel-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            padding: 20px 24px;
            margin-bottom: 24px;
        }

        .filter-form-grid {
            display: flex;
            flex-wrap: nowrap;
            align-items: flex-end;
            gap: 16px;
        }

        .form-group-filter {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1 1 0;
            min-width: 0;
        }

        .filter-form-grid .filter-btn-wrap {
            flex: 0 0 auto;
        }

        @media (max-width: 768px) {
            .filter-form-grid {
                flex-wrap: wrap;
            }
            .form-group-filter,
            .filter-form-grid .filter-btn-wrap {
                flex: 1 1 100%;
                width: 100%;
            }
            .btn-filter-submit {
                width: 100%;
            }
        }

        .form-label-filter {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-heading);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filter-control {
            width: 100%;
            padding: 9.5px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--text-heading);
            outline: none;
            background: #ffffff;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .filter-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-filter-submit {
            background: #0f172a;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            height: 42px;
        }

        .btn-filter-submit:hover {
            background: #1e293b;
        }

        /* Output Panel */
        .output-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .output-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .output-card-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-heading);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .active-template-badge {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Certificate Document Styles */
        .cert-container {
            display: flex;
            flex-direction: column;
            gap: 36px;
            padding: 24px;
        }

        .certificate-sheet {
            width: 100%;
            max-width: 880px;
            margin: 0 auto;
            background: #ffffff;
            position: relative;
            box-shadow: 0 15px 35px -5px rgba(15, 23, 42, 0.08), 0 5px 15px rgba(15, 23, 42, 0.04);
            border-radius: 12px;
            padding: 36px;
            box-sizing: border-box;
            page-break-after: always;
            transition: transform 0.2s;
        }

        .certificate-sheet:hover {
            box-shadow: 0 20px 40px -5px rgba(15, 23, 42, 0.12);
        }

        /* Royal Gold Border Style */
        .border-gold-border {
            border: 8px double #d97706;
            outline: 2px solid #b45309;
            outline-offset: -12px;
            background: radial-gradient(circle at center, #ffffff 0%, #fffdfa 100%);
        }
        /* Classic Navy Style */
        .border-classic-navy {
            border: 8px double #1e3a8a;
            outline: 2px solid #1e40af;
            outline-offset: -12px;
            background: radial-gradient(circle at center, #ffffff 0%, #f8fafc 100%);
        }
        /* Modern Emerald Style */
        .border-modern-emerald {
            border: 8px double #047857;
            outline: 2px solid #065f46;
            outline-offset: -12px;
            background: radial-gradient(circle at center, #ffffff 0%, #f0fdf4 100%);
        }

        .cert-inner {
            padding: 16px 20px;
            text-align: center;
            position: relative;
        }

        .cert-corner-decor {
            position: absolute;
            font-size: 26px;
            color: #d97706;
            opacity: 0.7;
        }
        .border-classic-navy .cert-corner-decor { color: #1e3a8a; }
        .border-modern-emerald .cert-corner-decor { color: #047857; }
        .corner-tl { top: 0; left: 0; }
        .corner-tr { top: 0; right: 0; }
        .corner-bl { bottom: 0; left: 0; }
        .corner-br { bottom: 0; right: 0; }

        .cert-logo-wrap {
            margin: 0 auto 6px auto;
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cert-logo-wrap img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .cert-institution-name {
            font-size: 25px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .cert-institution-sub {
            font-size: 13px;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .cert-ribbon {
            display: inline-block;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            font-size: 17px;
            font-weight: 800;
            padding: 8px 34px;
            border-radius: 30px;
            letter-spacing: 2px;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(217, 119, 6, 0.3);
            margin-bottom: 12px;
        }

        .border-classic-navy .cert-ribbon {
            background: linear-gradient(135deg, #2563eb, #1e3a8a);
            box-shadow: 0 4px 10px rgba(30, 58, 138, 0.3);
        }

        .border-modern-emerald .cert-ribbon {
            background: linear-gradient(135deg, #10b981, #047857);
            box-shadow: 0 4px 10px rgba(4, 120, 87, 0.3);
        }

        .cert-present-to {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #94a3b8;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .cert-recipient-name {
            font-size: 29px;
            font-weight: 900;
            color: #1e293b;
            font-family: Georgia, 'Times New Roman', serif;
            border-bottom: 2px dashed #cbd5e1;
            display: inline-block;
            padding: 0 32px 4px 32px;
            margin-bottom: 14px;
        }

        .cert-body-text {
            font-size: 14.5px;
            line-height: 1.8;
            color: #334155;
            max-width: 680px;
            margin: 0 auto 18px auto;
        }

        .cert-meta-grid {
            display: inline-flex;
            gap: 20px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 7px 20px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 20px;
        }

        .cert-signatures {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 24px;
            padding: 0 30px;
        }

        .cert-sig-block {
            text-align: center;
            width: 180px;
        }

        .cert-sig-line {
            border-bottom: 1.5px solid #475569;
            margin-bottom: 6px;
            height: 35px;
        }

        .cert-sig-title {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
        }

        /* Recipient Photo Badge */
        .cert-photo-badge {
            position: absolute;
            top: 14px;
            right: 20px;
            width: 64px;
            height: 76px;
            border: 2px solid #d97706;
            border-radius: 6px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 5;
        }
        .border-classic-navy .cert-photo-badge { border-color: #1e3a8a; }
        .border-modern-emerald .cert-photo-badge { border-color: #047857; }
        .cert-photo-badge img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .cert-photo-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 10px;
            font-weight: 700;
        }
        .cert-photo-placeholder i {
            font-size: 22px;
            margin-bottom: 2px;
        }

        /* Print Tips Banner */
        .print-tip-banner {
            background: linear-gradient(135deg, #eff6ff 0%, #e0f2fe 100%);
            border: 1px solid #bae6fd;
            border-radius: var(--radius-md);
            padding: 12px 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            color: #0369a1;
            font-size: 13px;
        }
        .print-tip-banner strong {
            color: #0c4a6e;
        }

        .empty-state {
            text-align: center;
            padding: 56px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 46px;
            color: #cbd5e1;
            margin-bottom: 12px;
            display: block;
        }

        .single-card-actions {
            width: 100%;
            display: flex;
            justify-content: flex-end;
            margin-bottom: 8px;
        }

        .btn-single-print {
            background: #ffffff;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            transition: all 0.15s ease;
        }

        .btn-single-print:hover {
            background: #10b981;
            color: #ffffff;
            border-color: #059669;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);
        }

        .empty-welcome-box {
            padding: 48px 24px;
            text-align: center;
            background: #ffffff;
            border-radius: 12px;
            border: 2px dashed #cbd5e1;
            margin: 12px 0;
        }

        .empty-welcome-icon {
            width: 68px;
            height: 68px;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: #fef3c7;
            color: #d97706;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        /* High-Fidelity Print Engine for A4 Landscape */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            @page {
                size: A4 landscape;
                margin: 0;
            }

            html, body {
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
                width: 297mm !important;
                height: 210mm !important;
            }

            .sidebar,
            aside.sidebar,
            .top-header,
            header.top-header,
            .main-wrapper > header,
            .page-header-wrap,
            .stats-grid,
            .filter-panel-card,
            .output-card-header,
            footer,
            .btn-top-print,
            .print-tip-banner,
            .single-card-actions,
            .btn-single-print,
            .empty-welcome-box,
            .no-print {
                display: none !important;
            }

            /* Single Certificate Print Mode */
            body.printing-single-mode .certificate-sheet:not(.single-print-active) {
                display: none !important;
            }
            body.printing-single-mode .certificate-sheet.single-print-active {
                display: flex !important;
                margin: 0 auto !important;
            }

            .main-wrapper,
            .content-container,
            .content-wrapper,
            .output-card {
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                box-shadow: none !important;
                background: transparent !important;
                position: static !important;
                width: 100% !important;
            }

            .cert-container {
                padding: 0 !important;
                margin: 0 !important;
                gap: 0 !important;
                display: block !important;
            }

            .certificate-sheet {
                width: 283mm !important;
                height: 196mm !important;
                max-width: 283mm !important;
                max-height: 196mm !important;
                margin: 7mm auto !important;
                padding: 12mm 18mm !important;
                box-sizing: border-box !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                page-break-after: always !important;
                break-after: page !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                overflow: hidden !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: center !important;
                transform: none !important;
            }

            .certificate-sheet:last-child {
                page-break-after: auto !important;
                break-after: auto !important;
            }

            .border-gold-border,
            .border-classic-navy,
            .border-modern-emerald,
            .cert-ribbon,
            .cert-meta-grid,
            .cert-photo-badge {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body class="dashboard-body">
    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <!-- Main Content -->
        <main class="content-container">
            <div class="content-wrapper">

                <!-- Page Header -->
                <div class="page-header-wrap">
                    <div>
                        <h1 class="page-title">
                            <i class="fa-solid fa-graduation-cap" style="color: #f59e0b;"></i>
                            <span>Generate Student Certificate</span>
                        </h1>
                        <p class="page-subtitle">
                            Batch print academic, merit, and character certificates for students in <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </p>
                    </div>
                    <?php if (!empty($students) && !empty($active_template)): ?>
                        <button type="button" class="btn-top-print" onclick="window.print()">
                            <i class="fa-solid fa-print"></i> Print Certificates
                        </button>
                    <?php endif; ?>
                </div>

                <!-- KPI Metric Stats -->
                <?php
                $total_students_rendered = count($students ?? []);
                $active_classes_count = count($classes ?? []);
                $total_templates_available = count($templates ?? []);
                ?>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-amber">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_students_rendered; ?></div>
                            <div class="stat-label">Students Ready to Print</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-blue">
                            <i class="fa-solid fa-school"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $active_classes_count; ?></div>
                            <div class="stat-label">Academic Classes</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-purple">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_templates_available; ?></div>
                            <div class="stat-label">Certificate Layouts</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-stamp"></i>
                        </div>
                        <div>
                            <div class="stat-value" style="font-size: 15px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 150px;">
                                <?php echo htmlspecialchars($active_template->name ?? 'Standard'); ?>
                            </div>
                            <div class="stat-label">Active Template</div>
                        </div>
                    </div>
                </div>

                <!-- Filter Controls Panel -->
                <div class="filter-panel-card">
                    <form method="GET" action="<?php echo site_url('institution/certificate_student'); ?>" class="filter-form-grid">
                        <input type="hidden" name="generate" value="1">

                        <div class="form-group-filter">
                            <label class="form-label-filter">Select Class</label>
                            <select name="class_id" id="filter_class_id" class="filter-control">
                                <option value="">All Classes</option>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo $c->id; ?>" <?php echo ($class_id == $c->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group-filter">
                            <label class="form-label-filter">Select Section</label>
                            <select name="section_id" id="filter_section_id" class="filter-control">
                                <option value="">All Sections</option>
                                <?php foreach ($sections as $s): ?>
                                    <option value="<?php echo $s->id; ?>" data-class="<?php echo intval($s->class_id); ?>" <?php echo ($section_id == $s->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($s->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group-filter">
                            <label class="form-label-filter">Student (All বা নির্দিষ্ট শিক্ষার্থী)</label>
                            <select name="student_id" id="filter_student_id" class="filter-control">
                                <option value="">-- All Students (সকল শিক্ষার্থী) --</option>
                                <?php if (!empty($filter_students)): ?>
                                    <?php foreach ($filter_students as $fs): ?>
                                        <option value="<?php echo $fs->id; ?>"
                                                data-class-id="<?php echo $fs->class_id ?? ''; ?>"
                                                data-section-id="<?php echo $fs->section_id ?? ''; ?>"
                                                <?php echo (!empty($student_id) && $student_id == $fs->id) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars((!empty($fs->roll_no) ? 'Roll ' . $fs->roll_no . ' - ' : '') . trim(($fs->first_name ?? '') . ' ' . ($fs->last_name ?? '')) . ' (' . ($fs->class_name ?? 'Class') . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group-filter">
                            <label class="form-label-filter">Certificate Format</label>
                            <select name="template_id" class="filter-control">
                                <?php if (!empty($templates)): ?>
                                    <?php foreach ($templates as $tmpl): ?>
                                        <option value="<?php echo $tmpl->id; ?>" <?php echo ($active_template && $active_template->id == $tmpl->id) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars((string)($tmpl->name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="">Default Template</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="filter-btn-wrap">
                            <button type="submit" class="btn-filter-submit" style="background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> Generate Certificates
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Print Tips Banner -->
                <?php if (!empty($students) && !empty($active_template)): ?>
                    <div class="print-tip-banner">
                        <div>
                            <i class="fa-solid fa-circle-info" style="font-size: 15px; margin-right: 6px;"></i>
                            <strong>প্রিন্ট নির্দেশিকা (A4 Landscape):</strong> প্রিন্ট উইন্ডোতে <strong>Destination:</strong> প্রিন্টার বা PDF নির্বাচন করুন, <strong>Layout:</strong> Landscape (আড়াআড়ি), <strong>Paper size:</strong> A4, <strong>Margins:</strong> None / Default, এবং <strong>Background graphics:</strong> টিকচিহ্ন (Checked) রাখুন যাতে ফ্রেম, রিবন ও সিল শতভাগ নিখুঁত আসে।
                        </div>
                        <button type="button" class="btn-top-print" onclick="window.print()" style="padding: 7px 18px; font-size: 13px;">
                            <i class="fa-solid fa-print"></i> সার্টিফিকেট প্রিন্ট করুন
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Generated Certificates Output Panel -->
                <div class="output-card">
                    <div class="output-card-header">
                        <h2 class="output-card-title">
                            <i class="fa-solid fa-file-certificate" style="color: #f59e0b;"></i>
                            Generated Student Certificates (<?php echo $total_students_rendered; ?>)
                        </h2>
                        <span class="active-template-badge">
                            <i class="fa-solid fa-ribbon"></i>
                            Format: <?php echo htmlspecialchars($active_template->name ?? 'Standard Certificate'); ?>
                        </span>
                    </div>

                    <?php if (empty($is_generated)): ?>
                        <div class="empty-welcome-box">
                            <div class="empty-welcome-icon">
                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                            </div>
                            <h3 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">সার্টিফিকেট এখনো তৈরি করা হয়নি</h3>
                            <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px 0; max-width: 520px; margin-inline: auto; line-height: 1.6;">
                                সার্টিফিকেট প্রিভিউ দেখতে ও প্রিন্ট করতে উপরের ফিল্টার থেকে শ্রেণি, শাখা অথবা নির্দিষ্ট কোনো শিক্ষার্থী নির্বাচন করে <strong>"Generate Certificates"</strong> বাটনে ক্লিক করুন।
                            </p>
                        </div>
                    <?php elseif (empty($students)): ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-user-graduate"></i>
                            <h3 style="font-size: 15px; font-weight: 700; color: #475569; margin: 0 0 4px 0;">কোনো শিক্ষার্থীর তথ্য পাওয়া যায়নি</h3>
                            <p style="font-size: 13px; color: #94a3b8; margin: 0;">অন্য কোনো শ্রেণি বা শাখা নির্বাচন করুন অথবা ফিল্টার পরিবর্তন করুন।</p>
                        </div>
                    <?php else: ?>
                        <div class="cert-container">
                            <?php 
                            $borderClass = 'border-gold-border';
                            if ($active_template) {
                                if ($active_template->bg_style === 'classic-navy') $borderClass = 'border-classic-navy';
                                if ($active_template->bg_style === 'modern-emerald') $borderClass = 'border-modern-emerald';
                            }
                            $inst_logo = !empty($institution->logo) ? $institution->logo : (!empty($institution->favicon) ? $institution->favicon : '');
                            ?>

                            <?php foreach ($students as $stu): ?>
                                <div class="certificate-sheet <?php echo $borderClass; ?>">
                                    <div class="cert-inner">
                                        <div class="single-card-actions no-print">
                                            <button type="button" class="btn-single-print" onclick="printSingleCard(this)" title="শুধু এই শিক্ষার্থীর সার্টিফিকেট প্রিন্ট করুন">
                                                <i class="fa-solid fa-print"></i> এই সার্টিফিকেট প্রিন্ট
                                            </button>
                                        </div>
                                        <!-- Corner Emblems -->
                                        <i class="fa-solid fa-certificate cert-corner-decor corner-tl"></i>
                                        <i class="fa-solid fa-certificate cert-corner-decor corner-tr"></i>
                                        <i class="fa-solid fa-certificate cert-corner-decor corner-bl"></i>
                                        <i class="fa-solid fa-certificate cert-corner-decor corner-br"></i>

                                        <!-- Recipient Photo Badge (if enabled in template) -->
                                        <?php if (!empty($active_template->show_photo)): ?>
                                            <div class="cert-photo-badge">
                                                <?php 
                                                $photo_path = !empty($stu->photo) ? $stu->photo : '';
                                                $has_real_photo = false;
                                                $photo_url = '';
                                                if (!empty($photo_path)) {
                                                    if (file_exists(FCPATH . $photo_path)) {
                                                        $has_real_photo = true;
                                                        $photo_url = base_url($photo_path);
                                                    } elseif (file_exists(FCPATH . 'uploads/' . $photo_path)) {
                                                        $has_real_photo = true;
                                                        $photo_url = base_url('uploads/' . $photo_path);
                                                    }
                                                }
                                                ?>
                                                <?php if ($has_real_photo): ?>
                                                    <img src="<?php echo $photo_url; ?>" alt="Student Photo">
                                                <?php else: ?>
                                                    <div class="cert-photo-placeholder">
                                                        <i class="fa-solid fa-user"></i>
                                                        <span>PHOTO</span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>

                                        <!-- Institution Logo -->
                                        <?php if (!empty($inst_logo)): ?>
                                            <?php 
                                            $logo_url = '';
                                            if (file_exists(FCPATH . 'uploads/' . $inst_logo)) {
                                                $logo_url = base_url('uploads/' . $inst_logo);
                                            } elseif (file_exists(FCPATH . $inst_logo)) {
                                                $logo_url = base_url($inst_logo);
                                            }
                                            ?>
                                            <?php if (!empty($logo_url)): ?>
                                                <div class="cert-logo-wrap">
                                                    <img src="<?php echo $logo_url; ?>" alt="Logo">
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <!-- Institution Header -->
                                        <div class="cert-institution-name">
                                            <?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?>
                                        </div>
                                        <div class="cert-institution-sub">
                                            <?php echo htmlspecialchars(!empty($active_template->institution_subtitle) ? $active_template->institution_subtitle : 'Academic Excellence & Character Development'); ?>
                                        </div>

                                        <!-- Certificate Banner Title -->
                                        <div>
                                            <span class="cert-ribbon">
                                                <?php echo htmlspecialchars($active_template->header_title ?? 'CERTIFICATE OF EXCELLENCE'); ?>
                                            </span>
                                        </div>

                                        <div class="cert-present-to">
                                            <?php echo htmlspecialchars($active_template->sub_title ?? 'THIS IS PROUDLY PRESENTED TO'); ?>
                                        </div>

                                        <!-- Recipient Name -->
                                        <div>
                                            <span class="cert-recipient-name">
                                                <?php echo htmlspecialchars(trim(($stu->first_name ?? '') . ' ' . ($stu->last_name ?? '')) ?: 'Student Name'); ?>
                                            </span>
                                        </div>

                                        <!-- Student Details Badge -->
                                        <div>
                                            <div class="cert-meta-grid">
                                                <span><strong>Class:</strong> <?php echo htmlspecialchars($stu->class_name ?: 'General'); ?></span>
                                                <span><strong>Section:</strong> <?php echo htmlspecialchars($stu->section_name ?: 'A'); ?></span>
                                                <span><strong>Roll No:</strong> #<?php echo htmlspecialchars($stu->roll_no ?: '-'); ?></span>
                                                <span><strong>Student ID:</strong> <?php echo htmlspecialchars($stu->admission_no ?? $stu->id); ?></span>
                                                <span><strong>Year:</strong> <?php echo date('Y'); ?></span>
                                            </div>
                                        </div>

                                        <!-- Body Text -->
                                        <div class="cert-body-text">
                                            <?php 
                                             $body = $active_template->body_text ?? 'For outstanding academic performance, exemplary character, and meritorious participation in school activities during this academic year.';
                                             echo nl2br(htmlspecialchars($body));
                                            ?>
                                        </div>

                                        <!-- Signatures Section -->
                                        <?php
                                            $cert_serial = 'CERT-' . date('Y') . '-' . intval($active_template->id ?? 1) . '-' . str_pad(intval($stu->id), 4, '0', STR_PAD_LEFT);
                                            $cert_qr_data = $cert_serial . ' | ' . trim(($stu->first_name ?? '') . ' ' . ($stu->last_name ?? '')) . ' | Class: ' . ($stu->class_name ?: 'General') . ' | Roll: ' . ($stu->roll_no ?: '-') . ' | ' . date('Y-m-d');
                                        ?>
                                        <div style="display:flex; justify-content:space-between; align-items:center; font-size:11px; color:#475569; margin-top:8px; margin-bottom:6px; padding:0 6px;">
                                            <span style="font-family:monospace; font-weight:800; color:#0f172a;">Serial No: <?php echo htmlspecialchars($cert_serial); ?></span>
                                            <span>Issued: <?php echo date('d M, Y'); ?></span>
                                        </div>
                                        <div class="cert-signatures">
                                            <div class="cert-sig-block">
                                                <div class="cert-sig-line"></div>
                                                <div class="cert-sig-title"><?php echo htmlspecialchars($active_template->left_signature_title ?? 'Class Teacher'); ?></div>
                                            </div>

                                            <div style="text-align: center; display:flex; align-items:center; gap:14px;">
                                                <div>
                                                    <div style="display: inline-flex; align-items: center; justify-content: center; width: 62px; height: 62px; border-radius: 50%; border: 2px dashed #d97706; color: #d97706; font-size: 11px; font-weight: 800; text-transform: uppercase;">
                                                        <?php echo htmlspecialchars(!empty($active_template->seal_text) ? $active_template->seal_text : 'OFFICIAL SEAL'); ?>
                                                    </div>
                                                    <?php if (!empty($active_template->seal_subtext)): ?>
                                                        <div style="font-size: 9px; font-weight: 700; color: #b45309; text-transform: uppercase; margin-top: 2px; letter-spacing: 0.5px;"><?php echo htmlspecialchars((string)($active_template->seal_subtext ?? '')); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                                <div style="text-align:center;">
                                                    <div class="cert-qr-box" data-qr="<?php echo htmlspecialchars($cert_qr_data, ENT_QUOTES); ?>" style="width:58px; height:58px; background:#fff; padding:2px; border:1px solid #cbd5e1; border-radius:4px;"></div>
                                                    <div style="font-size:8px; color:#64748b; font-weight:700; margin-top:2px;">VERIFY QR</div>
                                                </div>
                                            </div>

                                            <div class="cert-sig-block">
                                                <div class="cert-sig-line"></div>
                                                <div class="cert-sig-title"><?php echo htmlspecialchars($active_template->right_signature_title ?? 'Principal'); ?></div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </main>
        <?php $this->load->view('institution/includes/footer'); ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof QRCode !== 'undefined') {
                document.querySelectorAll('.cert-qr-box').forEach(el => {
                    const txt = el.getAttribute('data-qr') || '';
                    if (txt) {
                        new QRCode(el, { text: txt, width: 54, height: 54, correctLevel: QRCode.CorrectLevel.M });
                    }
                });
            }
        });
        // Print Single Certificate
        function printSingleCard(btn) {
            const certItem = btn.closest('.certificate-sheet');
            if (!certItem) return;

            document.querySelectorAll('.single-print-active').forEach(el => el.classList.remove('single-print-active'));
            document.body.classList.add('printing-single-mode');
            certItem.classList.add('single-print-active');

            window.print();

            setTimeout(() => {
                document.body.classList.remove('printing-single-mode');
                certItem.classList.remove('single-print-active');
            }, 1200);
        }

        // Dynamic Student filter dropdown synced with Class & Section
        document.addEventListener('DOMContentLoaded', function () {
            const classSelect = document.getElementById('filter_class_id');
            const sectionSelect = document.getElementById('filter_section_id');
            const studentSelect = document.getElementById('filter_student_id');

            if (classSelect && studentSelect) {
                function filterStudentDropdown() {
                    const selClass = classSelect.value;
                    const selSection = sectionSelect ? sectionSelect.value : '';
                    const options = studentSelect.querySelectorAll('option');

                    options.forEach(opt => {
                        if (!opt.value) { // All option
                            opt.style.display = '';
                            return;
                        }
                        const optClass = opt.getAttribute('data-class-id');
                        const optSection = opt.getAttribute('data-section-id');

                        let match = true;
                        if (selClass && optClass && optClass !== selClass) match = false;
                        if (selSection && optSection && optSection !== selSection) match = false;

                        opt.style.display = match ? '' : 'none';
                    });
                }
                classSelect.addEventListener('change', filterStudentDropdown);
                if (sectionSelect) sectionSelect.addEventListener('change', filterStudentDropdown);
            }
        });
    </script>
</body>
</html>
