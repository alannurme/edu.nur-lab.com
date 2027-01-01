<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Generate Admit Card', 'institution' => $institution)); ?>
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

        /* Main Output Panel */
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
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Admit Card Layout Container */
        .admit-card-container {
            display: flex;
            flex-direction: column;
            gap: 32px;
            padding: 24px;
        }

        .admit-card {
            border: 2px solid #1e293b;
            border-radius: 14px;
            overflow: hidden;
            background: #ffffff;
            page-break-inside: avoid;
            box-shadow: 0 4px 15px -2px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s;
        }

        .admit-card:hover {
            box-shadow: 0 8px 25px -4px rgba(15, 23, 42, 0.1);
        }

        .admit-header {
            background: #0f172a;
            color: #ffffff;
            padding: 18px 24px;
            text-align: center;
            position: relative;
        }

        .admit-inst-name {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            line-height: 1.25;
        }

        .admit-sub-title {
            font-size: 12.5px;
            letter-spacing: 1px;
            color: #f59e0b;
            font-weight: 800;
            margin-top: 5px;
            text-transform: uppercase;
        }

        .admit-body {
            padding: 20px 24px;
            display: grid;
            grid-template-columns: 1fr 130px;
            gap: 24px;
            align-items: start;
        }

        .admit-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admit-table td {
            padding: 7px 10px;
            font-size: 13px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-body);
        }

        .admit-table td:first-child {
            font-weight: 700;
            color: #475569;
            width: 160px;
        }

        .admit-photo-box {
            width: 120px;
            height: 130px;
            border: 2px dashed #94a3b8;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #f8fafc;
            margin-top: 4px;
        }

        .admit-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .admit-instructions {
            padding: 14px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
            color: #334155;
            line-height: 1.6;
            white-space: pre-line;
        }

        .admit-footer {
            padding: 22px 24px 18px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 11.5px;
            color: #64748b;
        }

        .admit-sig-line {
            border-top: 1.5px solid #0f172a;
            padding-top: 5px;
            font-weight: 700;
            text-align: center;
            width: 150px;
            color: #0f172a;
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
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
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

        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            @page {
                size: A4 portrait;
                margin: 8mm 6mm;
            }

            html, body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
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

            /* Single Admit Card Print Mode */
            body.printing-single-mode .admit-card:not(.single-print-active) {
                display: none !important;
            }
            body.printing-single-mode .admit-card.single-print-active {
                display: block !important;
                margin: 0 auto !important;
            }

            .main-wrapper,
            .content-container,
            .content-wrapper,
            .output-card {
                position: static !important;
                left: auto !important;
                top: auto !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
                overflow: visible !important;
            }

            .admit-card-container {
                display: block !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
            }

            .admit-card {
                box-shadow: none !important;
                border: 1.5px solid #1e293b !important;
                border-radius: 10px !important;
                margin: 0 auto 12mm auto !important;
                max-width: 196mm !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                page-break-after: always !important;
                break-after: page !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                overflow: hidden !important;
            }

            .admit-card:last-child {
                page-break-after: auto !important;
                break-after: auto !important;
                margin-bottom: 0 !important;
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
                            <i class="fa-solid fa-file-invoice" style="color: #f59e0b;"></i>
                            <span>Generate Examination Admit Cards</span>
                        </h1>
                        <p class="page-subtitle">
                            Batch print official examination hall tickets for registered students in <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </p>
                    </div>
                    <button type="button" onclick="window.print()" class="btn-top-print">
                        <i class="fa-solid fa-print"></i> Print Admit Cards
                    </button>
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
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_students_rendered; ?></div>
                            <div class="stat-label">Examinees Ready to Print</div>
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
                            <i class="fa-solid fa-file-invoice"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_templates_available; ?></div>
                            <div class="stat-label">Admit Card Formats</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <div>
                            <div class="stat-value" style="font-size: 15px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 150px;">
                                <?php
                                    $real_exam_name = (!empty($exams) && !empty($exams[0]->name)) ? $exams[0]->name : '';
                                    $admit_exam_label = $real_exam_name !== '' ? $real_exam_name : 'No active exam';
                                    echo htmlspecialchars($admit_exam_label);
                                ?>
                            </div>
                            <div class="stat-label">Active Examination</div>
                        </div>
                    </div>
                </div>

                <!-- Filter Controls Panel -->
                <div class="filter-panel-card">
                    <form method="GET" action="<?php echo site_url('institution/card_generate_admit'); ?>" class="filter-form-grid">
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
                            <label class="form-label-filter">Admit Card Format</label>
                            <select name="template_id" class="filter-control">
                                <?php foreach ($templates as $tmpl): ?>
                                    <option value="<?php echo $tmpl->id; ?>" <?php echo ($template_id == $tmpl->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($tmpl->template_name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="filter-btn-wrap">
                            <button type="submit" class="btn-filter-submit" style="background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> Generate Hall Tickets
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Print Tips Banner -->
                <?php if (!empty($students) && !empty($active_template)): ?>
                    <div class="print-tip-banner">
                        <div>
                            <i class="fa-solid fa-circle-info" style="font-size: 15px; margin-right: 6px;"></i>
                            <strong>প্রিন্ট নির্দেশিকা (A4 Portrait):</strong> প্রিন্ট উইন্ডোতে <strong>Destination:</strong> প্রিন্টার বা Save as PDF, <strong>Layout:</strong> Portrait (লম্বালম্বি), <strong>Paper size:</strong> A4, <strong>Margins:</strong> None / Default, এবং <strong>Background graphics:</strong> টিকচিহ্ন (Checked) রাখুন যাতে এডমিট কার্ডের হেডার কালার ও বর্ডার নিখুঁত আসে।
                        </div>
                        <button type="button" class="btn-top-print" onclick="window.print()" style="padding: 7px 18px; font-size: 13px;">
                            <i class="fa-solid fa-print"></i> এডমিট কার্ড প্রিন্ট করুন
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Generated Admit Cards Output Panel -->
                <div class="output-card">
                    <div class="output-card-header">
                        <h2 class="output-card-title">
                            <i class="fa-solid fa-file-contract" style="color: #f59e0b;"></i>
                            Generated Exam Hall Tickets (<?php echo $total_students_rendered; ?>)
                        </h2>
                        <span class="active-template-badge">
                            <i class="fa-solid fa-award"></i>
                            Exam: <?php echo htmlspecialchars(!empty($exams[0]->name) ? $exams[0]->name : 'No active exam'); ?>
                        </span>
                    </div>

                    <?php if (empty($is_generated)): ?>
                        <div class="empty-welcome-box">
                            <div class="empty-welcome-icon">
                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                            </div>
                            <h3 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">এডমিট কার্ড এখনো তৈরি করা হয়নি</h3>
                            <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px 0; max-width: 520px; margin-inline: auto; line-height: 1.6;">
                                পরীক্ষার এডমিট কার্ড দেখতে ও প্রিন্ট করতে উপরের ফিল্টার থেকে শ্রেণি, শাখা অথবা নির্দিষ্ট কোনো শিক্ষার্থী নির্বাচন করে <strong>"Generate Hall Tickets"</strong> বাটনে ক্লিক করুন।
                            </p>
                        </div>
                    <?php elseif (empty($students)): ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-file-invoice"></i>
                            <h3 style="font-size: 15px; font-weight: 700; color: #475569; margin: 0 0 4px 0;">কোনো শিক্ষার্থীর তথ্য পাওয়া যায়নি</h3>
                            <p style="font-size: 13px; color: #94a3b8; margin: 0;">অন্য কোনো শ্রেণি বা শাখা নির্বাচন করুন অথবা ফিল্টার পরিবর্তন করুন।</p>
                        </div>
                    <?php else: ?>
                        <div class="admit-card-container">
                            <?php 
                            $admit_logo = !empty($active_template->logo_img) ? $active_template->logo_img : (!empty($institution->logo) ? $institution->logo : (!empty($institution->favicon) ? $institution->favicon : ''));
                            $has_logo = false;
                            $admit_logo_url = '';
                            if (!empty($admit_logo)) {
                                if (file_exists(FCPATH . 'uploads/' . $admit_logo)) {
                                    $has_logo = true;
                                    $admit_logo_url = base_url('uploads/' . $admit_logo);
                                } elseif (file_exists(FCPATH . $admit_logo)) {
                                    $has_logo = true;
                                    $admit_logo_url = base_url($admit_logo);
                                }
                            }
                            ?>
                            <?php foreach ($students as $stu): ?>
                                <div class="admit-card">
                                    <div class="single-card-actions no-print">
                                        <button type="button" class="btn-single-print" onclick="printSingleCard(this)" title="শুধু এই শিক্ষার্থীর এডমিট কার্ডটি প্রিন্ট করুন">
                                            <i class="fa-solid fa-print"></i> এই এডমিট কার্ড প্রিন্ট
                                        </button>
                                    </div>
                                    <div class="admit-header" style="background: <?php echo htmlspecialchars($active_template->header_bg ?? '#0f172a'); ?>;">
                                        <div style="display: flex; align-items: center; justify-content: center; gap: 14px;">
                                            <?php if ($has_logo): ?>
                                                <div style="width: 44px; height: 44px; background: #ffffff; border-radius: 50%; padding: 2px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.25);">
                                                    <img src="<?php echo $admit_logo_url; ?>" alt="Logo" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="admit-inst-name">
                                                    <?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?? 'School Name')); ?>
                                                </div>
                                                <div class="admit-sub-title">
                                                    <?php echo htmlspecialchars($active_template->heading_title ?? 'OFFICIAL EXAMINATION ADMIT CARD'); ?><?php if (!empty($exams[0]->name)): ?> &bull; <?php echo htmlspecialchars($exams[0]->name); ?><?php endif; ?>
                                                    <?php if (!empty($active_template->sub_title)): ?>
                                                        <br><span style="font-size: 11px; opacity: 0.9; font-weight: 600;"><?php echo htmlspecialchars((string)($active_template->sub_title ?? '')); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="admit-body">
                                        <table class="admit-table">
                                            <tr>
                                                <td>Student Name:</td>
                                                <td style="font-weight: 800; color: #0f172a; font-size: 14.5px;">
                                                    <?php echo htmlspecialchars(trim(($stu->first_name ?? '') . ' ' . ($stu->last_name ?? ''))); ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Admission / ID No:</td>
                                                <td style="font-family: monospace; font-weight: 800; color: #d97706; font-size: 13.5px;">
                                                    <?php echo htmlspecialchars($stu->admission_no ?? $stu->id); ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Class & Section:</td>
                                                <td style="font-weight: 700; color: #1e293b;">
                                                    <?php echo htmlspecialchars($stu->class_name ?: 'General'); ?> <?php echo !empty($stu->section_name) ? '('.htmlspecialchars((string)($stu->section_name ?? '')).')' : ''; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Examinee Roll No:</td>
                                                <td style="font-family: monospace; font-weight: 800; color: #0f172a; font-size: 14px;">
                                                    <?php echo htmlspecialchars($stu->roll_no ?: '-'); ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Guardian / Father:</td>
                                                <td style="font-weight: 600; color: #334155;">
                                                    <?php echo htmlspecialchars($stu->guardian_name ?: ($stu->father_name ?: '-')); ?>
                                                </td>
                                            </tr>
                                        </table>
                                        
                                        <?php if (!isset($active_template->show_photo) || !empty($active_template->show_photo)): ?>
                                            <div class="admit-photo-box">
                                                <?php if (!empty($stu->photo)): ?>
                                                    <img src="<?php echo base_url($stu->photo); ?>" alt="Photo">
                                                <?php else: ?>
                                                    <div style="text-align: center; padding: 10px; font-size: 10px; color: #94a3b8; font-weight: 700; line-height: 1.3;">
                                                        <i class="fa-regular fa-image" style="font-size: 20px; margin-bottom: 4px; display: block;"></i>
                                                        AFFIX RECENT PHOTO
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <?php
                                        $stu_routine = $exam_routines[intval($stu->class_id)] ?? array();
                                        if (!empty($stu_routine)):
                                    ?>
                                        <div style="padding: 0 24px 12px 24px;">
                                            <div style="font-size: 11px; font-weight: 800; color: #0f172a; text-transform: uppercase; margin-bottom: 5px; letter-spacing: 0.4px;">
                                                <i class="fa-solid fa-calendar-days" style="color: #f59e0b; margin-right: 4px;"></i> Examination Routine
                                            </div>
                                            <table style="width: 100%; border-collapse: collapse; font-size: 11px; border: 1px solid #cbd5e1;">
                                                <thead>
                                                    <tr style="background: #f1f5f9;">
                                                        <th style="padding: 4px 8px; border: 1px solid #cbd5e1; text-align: left;">Date</th>
                                                        <th style="padding: 4px 8px; border: 1px solid #cbd5e1; text-align: left;">Subject</th>
                                                        <th style="padding: 4px 8px; border: 1px solid #cbd5e1; text-align: left;">Time</th>
                                                        <th style="padding: 4px 8px; border: 1px solid #cbd5e1; text-align: left;">Room</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($stu_routine as $sr): ?>
                                                        <tr>
                                                            <td style="padding: 3px 8px; border: 1px solid #cbd5e1;"><?php echo !empty($sr->exam_date) ? date('d M, Y (D)', strtotime($sr->exam_date)) : '-'; ?></td>
                                                            <td style="padding: 3px 8px; border: 1px solid #cbd5e1; font-weight: 700;"><?php echo htmlspecialchars($sr->subject_name ?: 'Subject'); ?></td>
                                                            <td style="padding: 3px 8px; border: 1px solid #cbd5e1;"><?php echo htmlspecialchars(trim(($sr->start_time ?? '') . (!empty($sr->end_time) ? ' - ' . $sr->end_time : ''))); ?></td>
                                                            <td style="padding: 3px 8px; border: 1px solid #cbd5e1;"><?php echo htmlspecialchars($sr->room_no ?: '-'); ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>

                                    <div class="admit-instructions">
                                        <div style="font-weight: 800; color: #0f172a; margin-bottom: 4px; text-transform: uppercase; font-size: 11.5px;">
                                            <i class="fa-solid fa-circle-exclamation" style="color: #f59e0b; margin-right: 4px;"></i> Examination Rules & Instructions:
                                        </div>
                                        <?php echo htmlspecialchars($active_template->instructions ?: "1. Bring this admit card to the examination hall.\n2. Cellphones and programmable calculators are strictly prohibited.\n3. Occupy designated seat 15 minutes before exam commencement."); ?>
                                        <?php if (!empty($active_template->footer_notice)): ?>
                                            <div style="font-size: 10px; color: #64748b; font-style: italic; margin-top: 5px; border-top: 1px dashed #cbd5e1; padding-top: 3px;">
                                                <i class="fa-solid fa-bell" style="color: #f59e0b; margin-right: 3px;"></i> <?php echo htmlspecialchars((string)($active_template->footer_notice ?? '')); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="admit-footer">
                                        <div><i class="fa-regular fa-clock" style="margin-right: 3px;"></i> Generated On: <?php echo date('d M, Y'); ?></div>
                                        <div class="admit-sig-line"><?php echo htmlspecialchars(!empty($active_template->left_signature_title) ? $active_template->left_signature_title : 'Class Teacher Signature'); ?></div>
                                        <?php if (!isset($active_template->show_signature) || !empty($active_template->show_signature)): ?>
                                            <div style="display: flex; flex-direction: column; align-items: center; width: 150px;">
                                                <?php if (!empty($active_template->signature_img) && file_exists(FCPATH . 'uploads/' . $active_template->signature_img)): ?>
                                                    <img src="<?php echo base_url('uploads/' . $active_template->signature_img); ?>" alt="Signature" style="max-height: 28px; max-width: 120px; object-fit: contain; margin-bottom: 2px;">
                                                <?php endif; ?>
                                                <div class="admit-sig-line" style="width: 100%;"><?php echo htmlspecialchars(!empty($active_template->right_signature_title) ? $active_template->right_signature_title : 'Head of Institution'); ?></div>
                                            </div>
                                        <?php endif; ?>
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
        // Print Single Specific Admit Card
        function printSingleCard(btn) {
            const cardItem = btn.closest('.admit-card');
            if (!cardItem) return;

            document.querySelectorAll('.single-print-active').forEach(el => el.classList.remove('single-print-active'));
            document.body.classList.add('printing-single-mode');
            cardItem.classList.add('single-print-active');

            window.print();

            setTimeout(() => {
                document.body.classList.remove('printing-single-mode');
                cardItem.classList.remove('single-print-active');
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
