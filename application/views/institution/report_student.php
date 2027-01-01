<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Student Demographic & Enrollment Reports', 'institution' => $institution)); ?>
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
            min-width: 260px;
            flex: 1;
            max-width: 340px;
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

        /* Student Avatar & Badges */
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

        .student-name-bold {
            font-weight: 700;
            color: var(--brand-dark);
            font-size: 13.5px;
        }

        .student-id-sub {
            font-size: 11px;
            font-family: monospace;
            color: var(--text-muted);
        }

        .class-badge {
            background: #f1f5f9;
            color: #334155;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .gender-badge {
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .gender-male {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }

        .gender-female {
            background: #fdf2f8;
            color: #db2777;
            border: 1px solid #fbcfe8;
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
                            <i class="fa-solid fa-graduation-cap"></i>
                        </span>
                        Student Reports
                    </h1>
                    <p class="page-subtitle">Comprehensive demographic breakdown, academic enrollment logs, and guardian contacts</p>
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
            // Calculate demographic metrics
            $total_students = !empty($students) ? count($students) : 0;
            $male_count = 0;
            $female_count = 0;
            $unique_classes = array();

            if (!empty($students)) {
                foreach ($students as $s) {
                    if (strcasecmp($s->gender ?? '', 'male') === 0) $male_count++;
                    elseif (strcasecmp($s->gender ?? '', 'female') === 0) $female_count++;
                    if (!empty($s->class_name)) $unique_classes[$s->class_name] = true;
                }
            }
            ?>

            <!-- KPI Metric Summary Row -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef3c7; color: #d97706;">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Report Students</div>
                        <div class="kpi-value"><?php echo $total_students; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-mars"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Male Students</div>
                        <div class="kpi-value" style="color: #2563eb;"><?php echo $male_count; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fdf2f8; color: #db2777;">
                        <i class="fa-solid fa-venus"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Female Students</div>
                        <div class="kpi-value" style="color: #db2777;"><?php echo $female_count; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-school"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Active Classes Enrolled</div>
                        <div class="kpi-value"><?php echo count($unique_classes); ?></div>
                    </div>
                </div>
            </div>

            <!-- Report Card -->
            <div class="dashboard-card">
                <div class="card-header-clean">
                    <h3>
                        <i class="fa-solid fa-clipboard-list" style="color: var(--brand-primary);"></i>
                        Student Master Registry
                    </h3>
                    <span style="font-size: 12.5px; font-weight: 700; color: var(--text-muted);">
                        Filter Result: <?php echo $total_students; ?> Students
                    </span>
                </div>

                <!-- Filter Toolbar -->
                <div class="filter-toolbar-wrap">
                    <form method="GET" action="<?php echo base_url('institution/report_student'); ?>" class="filter-form-bar">
                        <select name="class_id" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Classes --</option>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?php echo $c->id; ?>" <?php echo ($class_id == $c->id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <?php
                            $rs_secs = !empty($sections) ? $sections : ($this->db->table_exists('academic_sections') ? $this->db->where('institution_id', intval($institution->id ?? 0))->order_by('name', 'ASC')->get('academic_sections')->result() : array());
                            $rs_sec_sel = intval($this->input->get('section_id') ?: ($section_id ?? 0));
                        ?>
                        <select name="section_id" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Sections --</option>
                            <?php foreach ($rs_secs as $sec): ?>
                                <option value="<?php echo intval($sec->id); ?>" data-class="<?php echo intval($sec->class_id ?? 0); ?>" <?php echo ($rs_sec_sel === intval($sec->id)) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars((string)($sec->name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <select name="gender" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Genders --</option>
                            <option value="Male" <?php echo ($gender == 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($gender == 'Female') ? 'selected' : ''; ?>>Female</option>
                        </select>

                        <div class="search-box-custom">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="studentReportSearch" placeholder="Search student name, roll, guardian...">
                        </div>

                        <button type="submit" class="btn-filter-submit">
                            <i class="fa-solid fa-filter"></i> Apply
                        </button>

                        <?php if (!empty($class_id) || !empty($gender)): ?>
                            <a href="<?php echo base_url('institution/report_student'); ?>" class="btn-reset-link">
                                <i class="fa-solid fa-rotate-left"></i> Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Table Content -->
                <div style="overflow-x: auto;">
                    <table class="custom-data-table" id="studentReportTable">
                        <thead>
                            <tr>
                                <th>Student Details</th>
                                <th>Class & Section</th>
                                <th style="text-align: center;">Roll #</th>
                                <th>Gender</th>
                                <th>Guardian / Contact</th>
                                <th>Date of Birth</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($students)): ?>
                                <?php foreach ($students as $s): ?>
                                    <?php 
                                        $full_name = trim(($s->first_name ?? '') . ' ' . ($s->last_name ?? ''));
                                        if (empty($full_name)) $full_name = 'Student #' . $s->id;
                                        $initial = strtoupper(mb_substr($full_name, 0, 1));
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="student-cell">
                                                <div class="student-avatar"><?php echo $initial; ?></div>
                                                <div>
                                                    <div class="student-name-bold"><?php echo htmlspecialchars($full_name); ?></div>
                                                    <div class="student-id-sub">#STU-<?php echo str_pad($s->id, 4, '0', STR_PAD_LEFT); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="class-badge">
                                                <i class="fa-solid fa-chalkboard-user"></i>
                                                <?php echo htmlspecialchars($s->class_name ?: 'Unassigned'); ?> 
                                                <?php echo !empty($s->section_name) ? ' - Sec ' . htmlspecialchars((string)($s->section_name ?? '')) : ''; ?>
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="roll-pill"><?php echo htmlspecialchars($s->roll_no ?: '-'); ?></span>
                                        </td>
                                        <td>
                                            <?php 
                                            $g_lower = strtolower($s->gender ?? '');
                                            if ($g_lower === 'male'): ?>
                                                <span class="gender-badge gender-male"><i class="fa-solid fa-mars"></i> Male</span>
                                            <?php elseif ($g_lower === 'female'): ?>
                                                <span class="gender-badge gender-female"><i class="fa-solid fa-venus"></i> Female</span>
                                            <?php else: ?>
                                                <span style="color: var(--text-muted); font-size: 12px;"><?php echo htmlspecialchars($s->gender ?: 'N/A'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div style="font-weight: 600; color: var(--brand-dark);">
                                                <?php echo htmlspecialchars($s->guardian_name ?? $s->father_name ?? 'N/A'); ?>
                                            </div>
                                            <?php if (!empty($s->contact_no ?? $s->phone)): ?>
                                                <div style="font-size: 11.5px; color: var(--text-muted); font-family: monospace;">
                                                    <i class="fa-solid fa-phone" style="font-size: 10px; margin-right: 2px;"></i>
                                                    <?php echo htmlspecialchars($s->contact_no ?? $s->phone); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($s->dob)): ?>
                                                <div style="font-weight: 500;">
                                                    <i class="fa-regular fa-calendar" style="color: var(--text-muted); margin-right: 4px; font-size: 12px;"></i>
                                                    <?php echo date('d M, Y', strtotime($s->dob)); ?>
                                                </div>
                                            <?php else: ?>
                                                <span style="color: #cbd5e1;">--</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                                        <div style="width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94a3b8; font-size: 22px;">
                                            <i class="fa-solid fa-graduation-cap"></i>
                                        </div>
                                        <div style="font-size: 15px; font-weight: 700; color: var(--brand-dark); margin-bottom: 4px;">No Student Records Found</div>
                                        <p style="font-size: 13px; margin: 0; color: var(--text-muted);">No students match your selected class and gender filters.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Client-side quick filter
    document.getElementById('studentReportSearch')?.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#studentReportTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const data = <?php echo json_encode($cs_matrix ?? [], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    const anchor = document.querySelector('table');
    if (!anchor || !data.length) return;
    const box = document.createElement('div');
    box.style.cssText = 'background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:14px 18px;margin-bottom:18px;overflow-x:auto;';
    box.innerHTML = `<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
        <h4 style="margin:0;font-size:14px;font-weight:800;color:#0f172a;"><?php echo html_escape($institution->school_name ?: 'School'); ?> — Class × Section × Gender Summary</h4>
        <button type="button" onclick="window.print()" style="background:#2563eb;color:#fff;border:none;padding:5px 12px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;">Print / PDF</button>
    </div>
    <table style="width:100%;border-collapse:collapse;font-size:12.5px;"><thead><tr style="background:#f8fafc;text-align:left;"><th style="padding:7px 10px;border:1px solid #e2e8f0;">Class</th><th style="padding:7px 10px;border:1px solid #e2e8f0;">Section</th><th style="padding:7px 10px;border:1px solid #e2e8f0;">Boys</th><th style="padding:7px 10px;border:1px solid #e2e8f0;">Girls</th><th style="padding:7px 10px;border:1px solid #e2e8f0;">Total</th></tr></thead><tbody>`
        + data.map(r => `<tr><td style="padding:6px 10px;border:1px solid #e2e8f0;font-weight:700;">${r.class}</td><td style="padding:6px 10px;border:1px solid #e2e8f0;">${r.section}</td><td style="padding:6px 10px;border:1px solid #e2e8f0;color:#1d4ed8;font-weight:700;">${r.male}</td><td style="padding:6px 10px;border:1px solid #e2e8f0;color:#be185d;font-weight:700;">${r.female}</td><td style="padding:6px 10px;border:1px solid #e2e8f0;font-weight:800;">${r.total}</td></tr>`).join('')
        + `</tbody></table>`;
    anchor.parentNode.insertBefore(box, anchor);
});
</script>
</body>
</html>
