<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Daily Attendance Reports & Roll Registry', 'institution' => $institution)); ?>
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
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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

        .filter-select-custom, .filter-date-input {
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

        .filter-select-custom:focus, .filter-date-input:focus {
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

        /* Badges & Student Cell */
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

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .badge-present {
            background: #ecfdf5;
            color: #059669;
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
                            <i class="fa-solid fa-clipboard-user"></i>
                        </span>
                        Daily Student Attendance Reports
                    </h1>
                    <p class="page-subtitle">Track day-to-day student attendance logs, roll-call percentages, and absenteeism patterns</p>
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
                $total_students = !empty($students) ? count($students) : 0;
                $att_logs = !empty($attendance_logs) ? $attendance_logs : array();
                $recorded_count = 0;
                $present_count = 0;
                $absent_count = 0;
                $late_count = 0;
                $other_count = 0;
                foreach ($students as $st_row) {
                    $sid = intval($st_row->id);
                    if (isset($att_logs[$sid])) {
                        $recorded_count++;
                        $st_status = strtolower(trim((string)($att_logs[$sid]->status ?? '')));
                        if ($st_status === 'present') $present_count++;
                        elseif ($st_status === 'absent') $absent_count++;
                        elseif ($st_status === 'late') $late_count++;
                        else $other_count++;
                    }
                }
                $att_rate = $recorded_count > 0 ? round((($present_count + $late_count) / $recorded_count) * 100, 1) . '%' : '—';
            ?>

            <!-- KPI Metric Summary Row -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-calendar-day"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Selected Date</div>
                        <div class="kpi-value" style="font-size: 18px; color: #2563eb;">
                            <?php echo date('d M, Y', strtotime($date)); ?>
                        </div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Present / Late</div>
                        <div class="kpi-value" style="color: #059669;"><?php echo $present_count . ($late_count > 0 ? ' (+' . $late_count . ' late)' : ''); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef2f2; color: #dc2626;">
                        <i class="fa-solid fa-user-xmark"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Absent</div>
                        <div class="kpi-value" style="color: #dc2626;"><?php echo $absent_count; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef3c7; color: #d97706;">
                        <i class="fa-solid fa-percent"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Attendance Rate</div>
                        <div class="kpi-value" style="color: #d97706;"><?php echo $att_rate; ?></div>
                    </div>
                </div>
            </div>

            <!-- Report Card -->
            <div class="dashboard-card">
                <div class="card-header-clean">
                    <h3>
                        <i class="fa-solid fa-table-list" style="color: var(--brand-primary);"></i>
                        Daily Attendance Registry
                    </h3>
                    <span style="font-size: 12.5px; font-weight: 700; color: var(--text-muted);">
                        Recorded: <?php echo $recorded_count; ?> / <?php echo $total_students; ?> Students
                    </span>
                </div>

                <!-- Filter Toolbar -->
                <div class="filter-toolbar-wrap">
                    <form method="GET" action="<?php echo base_url('institution/report_attendance'); ?>" class="filter-form-bar">
                        <input type="date" name="date" class="filter-date-input" value="<?php echo htmlspecialchars($date); ?>">
                        
                        <select name="class_id" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Classes --</option>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?php echo $c->id; ?>" <?php echo ($class_id == $c->id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <?php
                            $ra_secs = !empty($sections) ? $sections : ($this->db->table_exists('academic_sections') ? $this->db->where('institution_id', intval($institution->id ?? 0))->order_by('name', 'ASC')->get('academic_sections')->result() : array());
                            $ra_sec_sel = intval($this->input->get('section_id') ?: ($section_id ?? 0));
                        ?>
                        <select name="section_id" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Sections --</option>
                            <?php foreach ($ra_secs as $sec): ?>
                                <option value="<?php echo intval($sec->id); ?>" data-class="<?php echo intval($sec->class_id ?? 0); ?>" <?php echo ($ra_sec_sel === intval($sec->id)) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars((string)($sec->name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div class="search-box-custom">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="attendanceReportSearch" placeholder="Search student name, roll, ID...">
                        </div>

                        <button type="submit" class="btn-filter-submit">
                            <i class="fa-solid fa-filter"></i> Apply
                        </button>

                        <?php if (!empty($class_id) || $date !== date('Y-m-d')): ?>
                            <a href="<?php echo base_url('institution/report_attendance'); ?>" class="btn-reset-link">
                                <i class="fa-solid fa-rotate-left"></i> Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Table Content -->
                <div style="overflow-x: auto;">
                    <table class="custom-data-table" id="attendanceReportTable">
                        <thead>
                            <tr>
                                <th>Student Details</th>
                                <th>Class</th>
                                <th style="text-align: center;">Roll #</th>
                                <th>Log Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recorded_count > 0 && !empty($students)): ?>
                                <?php foreach ($students as $s): ?>
                                    <?php
                                        $sid = intval($s->id);
                                        $log = isset($att_logs[$sid]) ? $att_logs[$sid] : null;
                                        $status_raw = $log ? strtolower(trim((string)($log->status ?? ''))) : '';
                                        $full_name = trim(($s->first_name ?? '') . ' ' . ($s->last_name ?? ''));
                                        if ($full_name === '') $full_name = 'Student #' . $sid;
                                        $initial = strtoupper(mb_substr($full_name, 0, 1));
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="student-cell">
                                                <div class="student-avatar"><?php echo htmlspecialchars($initial); ?></div>
                                                <div>
                                                    <div style="font-weight: 700; color: var(--brand-dark);">
                                                        <?php echo htmlspecialchars($full_name); ?>
                                                    </div>
                                                    <div style="font-size: 11px; font-family: monospace; color: var(--text-muted);">
                                                        #STU-<?php echo str_pad($sid, 4, '0', STR_PAD_LEFT); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars((string)(($s->class_name ?? '') !== '' ? $s->class_name : '—')); ?>
                                            <?php if (!empty($s->section_name)): ?>
                                                <span style="color:var(--text-muted); font-size:12px;">(<?php echo htmlspecialchars((string)$s->section_name); ?>)</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="roll-pill"><?php echo htmlspecialchars((string)(($s->roll_no ?? '') !== '' ? $s->roll_no : '-')); ?></span>
                                        </td>
                                        <td>
                                            <span style="font-weight: 600; color: var(--text-heading);">
                                                <i class="fa-regular fa-calendar-check" style="color: var(--brand-primary); margin-right: 4px;"></i>
                                                <?php echo date('d M, Y', strtotime($date)); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($status_raw === 'present'): ?>
                                                <span class="badge-status badge-present"><i class="fa-solid fa-circle-check"></i> Present</span>
                                            <?php elseif ($status_raw === 'absent'): ?>
                                                <span class="badge-status" style="background:#fef2f2; color:#dc2626; border:1px solid #fecaca;"><i class="fa-solid fa-circle-xmark"></i> Absent</span>
                                            <?php elseif ($status_raw === 'late'): ?>
                                                <span class="badge-status" style="background:#fffbeb; color:#d97706; border:1px solid #fde68a;"><i class="fa-solid fa-clock"></i> Late</span>
                                            <?php elseif ($status_raw !== ''): ?>
                                                <span class="badge-status" style="background:#f1f5f9; color:#475569; border:1px solid #e2e8f0;"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $status_raw))); ?></span>
                                            <?php else: ?>
                                                <span class="badge-status" style="background:#f8fafc; color:#94a3b8; border:1px solid #e2e8f0;">Not Marked</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                                        <div style="width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94a3b8; font-size: 22px;">
                                            <i class="fa-solid fa-clipboard-user"></i>
                                        </div>
                                        <div style="font-size: 15px; font-weight: 700; color: var(--brand-dark); margin-bottom: 4px;">No data</div>
                                        <p style="font-size: 13px; margin: 0; color: var(--text-muted);">No attendance has been recorded for <?php echo date('d M, Y', strtotime($date)); ?>.</p>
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
    document.getElementById('attendanceReportSearch')?.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#attendanceReportTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>

</body>
</html>
