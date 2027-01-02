<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Examination & Merit Tabulation Reports', 'institution' => $institution)); ?>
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
            --radius-lg: 16px;
            --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --shadow-hover: 0 10px 25px -3px rgba(15, 23, 42, 0.08);
        }

        body.dashboard-body {
            background-color: var(--bg-page);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--text-body);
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

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-action-outline {
            background: #ffffff;
            color: var(--text-body);
            border: 1px solid var(--border-soft);
            padding: 9px 16px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-action-outline:hover {
            background: #f1f5f9;
            color: var(--brand-dark);
        }

        .btn-print-primary {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.2);
            transition: all 0.2s ease;
        }

        .btn-print-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.3);
        }

        /* KPI Metric Cards */
        .kpi-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .kpi-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .kpi-icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .kpi-metric-info {
            flex: 1;
        }

        .kpi-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .kpi-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.1;
        }

        /* Card Container */
        .dashboard-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
        }

        .card-header-clean {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: #ffffff;
            flex-wrap: wrap;
        }

        .card-header-clean h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Filter Toolbar */
        .filter-toolbar-wrap {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border-soft);
            background: #fafbfc;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .filter-form-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            flex: 1;
        }

        .filter-select-custom {
            padding: 9px 14px;
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-heading);
            outline: none;
            transition: all 0.2s ease;
        }

        .filter-select-custom:focus {
            border-color: var(--brand-primary);
        }

        .search-box-custom {
            position: relative;
            min-width: 240px;
            flex: 1;
            max-width: 320px;
        }

        .search-box-custom input {
            width: 100%;
            padding: 9px 14px 9px 36px;
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            font-size: 13px;
            background: #ffffff;
            box-sizing: border-box;
            outline: none;
        }

        .search-box-custom input:focus {
            border-color: var(--brand-primary);
        }

        .search-box-custom i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 13px;
        }

        .btn-filter-submit {
            padding: 9px 18px;
            border-radius: 8px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-filter-submit:hover {
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
        }

        .btn-reset-link {
            font-size: 13px;
            color: #ef4444;
            font-weight: 600;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
            transition: background 0.2s;
        }

        .btn-reset-link:hover {
            background: #fee2e2;
        }

        /* Table Design */
        .custom-data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
        }

        .custom-data-table th {
            background: #f8fafc;
            padding: 12px 18px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-soft);
        }

        .custom-data-table td {
            padding: 14px 18px;
            font-size: 13px;
            border-bottom: 1px solid var(--border-soft);
            vertical-align: middle;
            color: var(--text-heading);
        }

        .custom-data-table tr:last-child td {
            border-bottom: none;
        }

        .custom-data-table tbody tr:hover td {
            background-color: #fafbfc;
        }

        /* Student Cell & Badges */
        .student-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #fef3c7, #fed7aa);
            color: #d97706;
            font-weight: 800;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .roll-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 24px;
            height: 24px;
            border-radius: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-weight: 700;
            font-size: 12px;
            color: #0f172a;
        }

        .merit-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 800;
        }

        .merit-top1 {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .merit-standard {
            background: #f1f5f9;
            color: #475569;
        }

        .grade-badge {
            background: #ecfdf5;
            color: #059669;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid #a7f3d0;
        }

        /* Print Mode Optimization */
        @media print {
            .page-header-wrap .header-actions,
            .filter-toolbar-wrap,
            .app-sidebar,
            .app-header,
            .kpi-row,
            .btn-action-outline {
                display: none !important;
            }
            .dashboard-card {
                box-shadow: none !important;
                border: 1px solid #000 !important;
            }
            .page-content {
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="dashboard-body">

<div class="app-layout">
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>
    
    <div class="main-content-wrapper">
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <div class="page-content" style="padding: 28px;">
            
            <!-- Breadcrumb & Top Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <span style="display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:10px; background:linear-gradient(135deg, #fef3c7, #fed7aa); color:#d97706;">
                            <i class="fa-solid fa-square-poll-vertical"></i>
                        </span>
                        Examination & Merit Tabulation Reports
                    </h1>
                    <p class="page-subtitle">Term-wise academic evaluation scores, class merit rankings, GPA distribution, and tabulation summaries</p>
                </div>
                <div class="header-actions" style="display:flex; gap:8px; flex-wrap:wrap;">
                    <button type="button" class="btn-print-primary" style="background:#059669;" onclick="var b=document.querySelector('.uni-export-csv'); if(b) b.click();">
                        <i class="fa-solid fa-file-csv"></i> Export CSV
                    </button>
                    <button type="button" class="btn-print-primary" style="background:#15803d;" onclick="var b=document.querySelector('.uni-export-xls'); if(b) b.click();">
                        <i class="fa-solid fa-file-excel"></i> Excel
                    </button>
                    <button type="button" class="btn-print-primary" onclick="window.print()">
                        <i class="fa-solid fa-print"></i> Print Report
                    </button>
                </div>
            </div>

            <?php
                $total_results = !empty($results) ? count($results) : 0;
                $unique_students = array();
                $gpa_sum = 0;
                $gpa_count = 0;
                $pass_count = 0;
                if (!empty($results)) {
                    foreach ($results as $r) {
                        $unique_students[intval($r->student_id)] = true;
                        $gpa_val = floatval($r->gpa ?? 0);
                        $gpa_sum += $gpa_val;
                        $gpa_count++;
                        $g_up = strtoupper(trim((string)($r->grade ?? '')));
                        if ($g_up !== '' && $g_up !== 'F') {
                            $pass_count++;
                        }
                    }
                }
                $avg_gpa = $gpa_count > 0 ? number_format($gpa_sum / $gpa_count, 2) : '—';
                $pass_rate = $total_results > 0 ? round(($pass_count / $total_results) * 100, 1) . '%' : '—';
                $selected_class_id = intval($class_id ?? 0);
                $selected_exam_id = intval($exam_id ?? 0);
                $active_report_mode = (($report_mode ?? 'single') === 'final') ? 'final' : 'single';
                $sel_exam_ids_arr = is_array($selected_exam_ids ?? null) ? array_map('intval', $selected_exam_ids) : array();
                $sel_exams_meta_arr = is_array($selected_exams_meta ?? null) ? $selected_exams_meta : array();
                $combined_list = is_array($combined_rows ?? null) ? $combined_rows : array();
            ?>

            <!-- KPI Metric Summary Row -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef3c7; color: #d97706;">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Evaluated Students</div>
                        <div class="kpi-value"><?php echo count($unique_students); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Pass Rate</div>
                        <div class="kpi-value" style="color: #059669;"><?php echo $pass_rate; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Average GPA</div>
                        <div class="kpi-value" style="color: #2563eb;"><?php echo $avg_gpa; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #f1f5f9; color: #475569;">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Total Marks Records</div>
                        <div class="kpi-value"><?php echo $total_results; ?></div>
                    </div>
                </div>
            </div>

            <!-- Report Card -->
            <div class="dashboard-card">
                <div class="card-header-clean">
                    <h3>
                        <i class="fa-solid fa-table-list" style="color: var(--brand-primary);"></i>
                        <?php echo ($active_report_mode === 'final') ? 'Final Combined Result &amp; Merit Sheet' : 'Examination Results &amp; Merit Sheet'; ?>
                    </h3>
                    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                        <a href="<?php echo site_url('institution/report_examination?mode=single' . ($selected_class_id > 0 ? '&class_id=' . $selected_class_id : '')); ?>"
                           style="padding:6px 12px; border-radius:8px; font-size:12px; font-weight:700; text-decoration:none; border:1px solid <?php echo ($active_report_mode === 'single') ? '#f59e0b; background:#fffbeb; color:#b45309;' : '#cbd5e1; background:#ffffff; color:#475569;'; ?>">
                            <i class="fa-solid fa-file-lines"></i> Single / All Exams
                        </a>
                        <a href="<?php echo site_url('institution/report_examination?mode=final' . ($selected_class_id > 0 ? '&class_id=' . $selected_class_id : '')); ?>"
                           style="padding:6px 12px; border-radius:8px; font-size:12px; font-weight:700; text-decoration:none; border:1px solid <?php echo ($active_report_mode === 'final') ? '#059669; background:#ecfdf5; color:#047857;' : '#cbd5e1; background:#ffffff; color:#475569;'; ?>">
                            <i class="fa-solid fa-award"></i> Final Combined Result
                        </a>
                        <span style="font-size: 12.5px; font-weight: 700; color: var(--text-muted); margin-left:4px;">
                            <?php echo ($active_report_mode === 'final') ? ('Students: ' . count($combined_list)) : ('Total Records: ' . $total_results); ?>
                        </span>
                    </div>
                </div>

                <!-- Filter Toolbar -->
                <div class="filter-toolbar-wrap">
                    <form method="GET" action="<?php echo base_url('institution/report_examination'); ?>" class="filter-form-bar">
                        <input type="hidden" name="mode" value="<?php echo $active_report_mode; ?>">
                        <?php if ($active_report_mode !== 'final'): ?>
                        <select name="exam_id" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Exams --</option>
                            <?php if (!empty($exams)): ?>
                                <?php foreach ($exams as $ex): ?>
                                    <option value="<?php echo intval($ex->id); ?>" <?php echo ($selected_exam_id === intval($ex->id)) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($ex->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <?php endif; ?>

                        <select name="class_id" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Classes --</option>
                            <?php if (!empty($classes)): ?>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo intval($c->id); ?>" <?php echo ($selected_class_id === intval($c->id)) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>

                        <?php
                            $re_secs = !empty($sections) ? $sections : ($this->db->table_exists('academic_sections') ? $this->db->where('institution_id', intval($institution->id ?? 0))->order_by('name', 'ASC')->get('academic_sections')->result() : array());
                            $re_sec_sel = intval($this->input->get('section_id') ?: ($section_id ?? 0));
                        ?>
                        <select name="section_id" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Sections --</option>
                            <?php foreach ($re_secs as $sec): ?>
                                <option value="<?php echo intval($sec->id); ?>" data-class="<?php echo intval($sec->class_id ?? 0); ?>" <?php echo ($re_sec_sel === intval($sec->id)) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars((string)($sec->name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div class="search-box-custom">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="examReportSearch" placeholder="Search candidate, subject, exam...">
                        </div>

                        <button type="submit" class="btn-filter-submit">
                            <i class="fa-solid fa-filter"></i> <?php echo ($active_report_mode === 'final') ? 'Calculate' : 'Apply'; ?>
                        </button>

                        <?php if ($selected_class_id > 0 || $selected_exam_id > 0 || $active_report_mode === 'final'): ?>
                            <a href="<?php echo base_url('institution/report_examination'); ?>" class="btn-reset-link">
                                <i class="fa-solid fa-rotate-left"></i> Reset
                            </a>
                        <?php endif; ?>

                        <?php if ($active_report_mode === 'final'): ?>
                        <div style="width:100%; margin-top:10px; padding:12px 14px; background:#ffffff; border:1px solid #d1fae5; border-radius:10px;">
                            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
                                <span style="font-size:12px; font-weight:800; color:#065f46;">
                                    <i class="fa-solid fa-list-check"></i> Select Exams to Combine in Final Result (শুধু টিক দেওয়া পরীক্ষাগুলো যোগ হবে)
                                </span>
                                <span style="font-size:11px; color:#64748b; font-weight:600;">
                                    Exam Master-এ যেগুলো <strong>Final Result</strong> হিসেবে সেট করা আছে সেগুলো অটো সিলেক্ট থাকে।
                                </span>
                            </div>
                            <div style="display:flex; flex-wrap:wrap; gap:8px;">
                                <?php foreach (($exams ?? array()) as $ex_chk): ?>
                                    <?php
                                        $eid_c = intval($ex_chk->id);
                                        $is_checked = in_array($eid_c, $sel_exam_ids_arr, true);
                                        $is_final_flag = (!isset($ex_chk->include_in_final) || intval($ex_chk->include_in_final) === 1);
                                    ?>
                                    <label style="display:inline-flex; align-items:center; gap:6px; padding:6px 10px; border-radius:8px; font-size:12px; font-weight:700; cursor:pointer; border:1px solid <?php echo $is_checked ? '#059669' : '#cbd5e1'; ?>; background:<?php echo $is_checked ? '#ecfdf5' : '#f8fafc'; ?>; color:<?php echo $is_checked ? '#065f46' : '#475569'; ?>;">
                                        <input type="checkbox" name="exam_ids[]" value="<?php echo $eid_c; ?>" <?php echo $is_checked ? 'checked' : ''; ?> style="width:15px; height:15px; accent-color:#059669;">
                                        <span><?php echo htmlspecialchars((string)($ex_chk->name ?? '')); ?></span>
                                        <?php if (!$is_final_flag): ?>
                                            <span style="font-size:10px; background:#e2e8f0; color:#475569; padding:1px 5px; border-radius:4px;">Excluded</span>
                                        <?php endif; ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Table Content -->
                <div style="overflow-x: auto;">
                    <?php if ($active_report_mode === 'final'): ?>
                    <table class="custom-data-table" id="examReportTable">
                        <thead>
                            <tr>
                                <th style="text-align: center; width: 70px;">Merit</th>
                                <th>Student Details</th>
                                <th style="text-align: center;">Roll #</th>
                                <th>Class</th>
                                <?php foreach ($sel_exams_meta_arr as $sm_ex): ?>
                                    <th style="text-align: center;"><?php echo htmlspecialchars((string)($sm_ex->name ?? 'Exam')); ?></th>
                                <?php endforeach; ?>
                                <th style="text-align: center;">Total Marks</th>
                                <th style="text-align: center;">Avg %</th>
                                <th style="text-align: center;">Final GPA / Grade</th>
                                <th style="text-align: center;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($combined_list)): ?>
                                <?php foreach ($combined_list as $idx => $cr): ?>
                                    <?php $initial = strtoupper(mb_substr($cr['student_name'], 0, 1)); ?>
                                    <tr>
                                        <td style="text-align: center;">
                                            <?php if (!$cr['passed']): ?>
                                                <span class="merit-badge" style="background:#fef2f2; color:#dc2626;">—</span>
                                            <?php elseif ($idx === 0): ?>
                                                <span class="merit-badge merit-top1"><i class="fa-solid fa-crown"></i> 1st</span>
                                            <?php elseif ($idx === 1): ?>
                                                <span class="merit-badge" style="background:#e0f2fe; color:#0284c7;"><i class="fa-solid fa-medal"></i> 2nd</span>
                                            <?php elseif ($idx === 2): ?>
                                                <span class="merit-badge" style="background:#fef3c7; color:#d97706;"><i class="fa-solid fa-medal"></i> 3rd</span>
                                            <?php else: ?>
                                                <span class="merit-badge merit-standard">#<?php echo $idx + 1; ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="student-cell">
                                                <div class="student-avatar"><?php echo htmlspecialchars($initial); ?></div>
                                                <div style="font-weight:700; color:#0f172a;"><?php echo htmlspecialchars($cr['student_name']); ?></div>
                                            </div>
                                        </td>
                                        <td style="text-align: center; font-weight:700;"><?php echo htmlspecialchars($cr['roll_no'] !== '' ? $cr['roll_no'] : '—'); ?></td>
                                        <td><?php echo htmlspecialchars($cr['class_name'] !== '' ? $cr['class_name'] : '—'); ?></td>
                                        <?php foreach ($sel_exams_meta_arr as $sm_ex): ?>
                                            <?php $eid_k = intval($sm_ex->id); $et = $cr['exam_totals'][$eid_k] ?? null; ?>
                                            <td style="text-align: center; font-weight:600; color:#334155;">
                                                <?php echo $et ? (number_format($et['marks'], 1) . ' / ' . number_format($et['full'], 0)) : '—'; ?>
                                            </td>
                                        <?php endforeach; ?>
                                        <td style="text-align: center; font-weight:800; color:#0f172a;">
                                            <?php echo number_format($cr['total_marks'], 1); ?> / <?php echo number_format($cr['total_full'], 0); ?>
                                        </td>
                                        <td style="text-align: center; font-weight:700; color:#2563eb;">
                                            <?php echo number_format($cr['percentage'], 1); ?>%
                                        </td>
                                        <td style="text-align: center;">
                                            <span style="font-weight:800; color:<?php echo $cr['passed'] ? '#047857' : '#dc2626'; ?>;">
                                                <?php echo htmlspecialchars($cr['final_grade']); ?> (<?php echo number_format($cr['final_gpa'], 2); ?>)
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            <?php if ($cr['passed']): ?>
                                                <span style="display:inline-flex; align-items:center; gap:4px; padding:3px 9px; border-radius:999px; font-size:11.5px; font-weight:700; background:#ecfdf5; color:#047857;">Passed</span>
                                            <?php else: ?>
                                                <span style="display:inline-flex; align-items:center; gap:4px; padding:3px 9px; border-radius:999px; font-size:11.5px; font-weight:700; background:#fef2f2; color:#dc2626;">Failed (<?php echo intval($cr['fail_count']); ?>)</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?php echo 8 + count($sel_exams_meta_arr); ?>" style="text-align:center; padding:42px; color:#64748b; font-weight:600;">
                                        <i class="fa-solid fa-circle-info" style="font-size:20px; color:#f59e0b; display:block; margin-bottom:8px;"></i>
                                        নির্বাচিত পরীক্ষাগুলোর জন্য এখনো কোনো নম্বর এন্ট্রি পাওয়া যায়নি।
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <table class="custom-data-table" id="examReportTable">
                        <thead>
                            <tr>
                                <th style="text-align: center; width: 70px;">Rank</th>
                                <th>Student Details</th>
                                <th style="text-align: center;">Roll #</th>
                                <th>Exam &amp; Class</th>
                                <th>Subject</th>
                                <th style="text-align: center;">Marks</th>
                                <th>Grade / GPA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($results)): ?>
                                <?php foreach ($results as $idx => $r): ?>
                                    <?php
                                        $full_name = trim(($r->first_name ?? '') . ' ' . ($r->last_name ?? ''));
                                        if ($full_name === '') $full_name = 'Student #' . intval($r->student_id);
                                        $initial = strtoupper(mb_substr($full_name, 0, 1));
                                        $grade_str = trim((string)($r->grade ?? ''));
                                        $gpa_num = isset($r->gpa) ? number_format(floatval($r->gpa), 2) : null;
                                        $is_fail = (strtoupper($grade_str) === 'F');
                                    ?>
                                    <tr>
                                        <td style="text-align: center;">
                                            <?php if ($idx === 0): ?>
                                                <span class="merit-badge merit-top1"><i class="fa-solid fa-crown"></i> 1st</span>
                                            <?php elseif ($idx === 1): ?>
                                                <span class="merit-badge" style="background:#e0f2fe; color:#0284c7;"><i class="fa-solid fa-medal"></i> 2nd</span>
                                            <?php elseif ($idx === 2): ?>
                                                <span class="merit-badge" style="background:#fef3c7; color:#d97706;"><i class="fa-solid fa-medal"></i> 3rd</span>
                                            <?php else: ?>
                                                <span class="merit-badge merit-standard">#<?php echo $idx + 1; ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="student-cell">
                                                <div class="student-avatar"><?php echo htmlspecialchars($initial); ?></div>
                                                <div>
                                                    <div style="font-weight: 700; color: var(--brand-dark);">
                                                        <?php echo htmlspecialchars($full_name); ?>
                                                    </div>
                                                    <div style="font-size: 11px; font-family: monospace; color: var(--text-muted);">
                                                        #STU-<?php echo str_pad(intval($r->student_id), 4, '0', STR_PAD_LEFT); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="roll-pill"><?php echo htmlspecialchars((string)(($r->roll_no ?? '') !== '' ? $r->roll_no : '-')); ?></span>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: var(--text-heading);">
                                                <?php echo htmlspecialchars((string)(($r->exam_name ?? '') !== '' ? $r->exam_name : '—')); ?>
                                            </div>
                                            <div style="font-size: 11.5px; color: var(--text-muted);">
                                                <?php echo htmlspecialchars((string)(($r->class_name ?? '') !== '' ? $r->class_name : '—')); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span style="font-weight: 600; color: var(--text-heading);">
                                                <?php echo htmlspecialchars((string)(($r->subject_name ?? '') !== '' ? $r->subject_name : '—')); ?>
                                            </span>
                                        </td>
                                        <td style="text-align: center; font-weight: 800;">
                                            <?php echo htmlspecialchars((string)($r->obtained_marks ?? '—')); ?>
                                        </td>
                                        <td>
                                            <?php if ($grade_str !== '' || $gpa_num !== null): ?>
                                                <span class="grade-badge" style="<?php echo $is_fail ? 'background:#fef2f2; color:#dc2626; border-color:#fecaca;' : ''; ?>">
                                                    <?php echo htmlspecialchars($grade_str !== '' ? $grade_str : '—'); ?><?php echo $gpa_num !== null ? ' (GPA ' . $gpa_num . ')' : ''; ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: var(--text-muted);">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                                        <div style="width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94a3b8; font-size: 22px;">
                                            <i class="fa-solid fa-square-poll-vertical"></i>
                                        </div>
                                        <div style="font-size: 15px; font-weight: 700; color: var(--brand-dark); margin-bottom: 4px;">No data</div>
                                        <p style="font-size: 13px; margin: 0; color: var(--text-muted);">No examination marks recorded yet for the selected filters.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Client-side quick filter
    document.getElementById('examReportSearch')?.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#examReportTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ss = <?php echo json_encode($subject_stats ?? [], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    const anchor = document.querySelector('table');
    if (!anchor || !ss.length) return;
    const box = document.createElement('div');
    box.style.cssText = 'background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:14px 18px;margin-bottom:18px;overflow-x:auto;';
    box.innerHTML = `<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
        <h4 style="margin:0;font-size:13.5px;font-weight:800;"><?php echo html_escape($institution->school_name ?: 'School'); ?> — Subject-wise Average &amp; Pass %</h4>
        <button type="button" onclick="window.print()" style="background:#2563eb;color:#fff;border:none;padding:5px 12px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;">Print / PDF</button>
    </div>
    <table style="width:100%;border-collapse:collapse;font-size:12.5px;"><thead><tr style="background:#f8fafc;"><th style="padding:6px 10px;text-align:left;border:1px solid #e2e8f0;">Subject</th><th style="padding:6px 10px;border:1px solid #e2e8f0;">Students</th><th style="padding:6px 10px;border:1px solid #e2e8f0;">Avg Marks</th><th style="padding:6px 10px;border:1px solid #e2e8f0;">Pass %</th></tr></thead><tbody>`
        + ss.map(r => { const avg = r.count ? (r.sum / r.count).toFixed(1) : '0.0'; const pp = r.count ? ((r.pass / r.count) * 100).toFixed(1) : '0.0'; return `<tr><td style="padding:6px 10px;border:1px solid #e2e8f0;font-weight:700;">${r.subject}</td><td style="padding:6px 10px;border:1px solid #e2e8f0;text-align:center;">${r.count}</td><td style="padding:6px 10px;border:1px solid #e2e8f0;text-align:center;color:#2563eb;font-weight:700;">${avg}</td><td style="padding:6px 10px;border:1px solid #e2e8f0;text-align:center;color:#059669;font-weight:800;">${pp}%</td></tr>`; }).join('')
        + `</tbody></table>`;
    anchor.parentNode.insertBefore(box, anchor);
});
</script>
</body>
</html>
