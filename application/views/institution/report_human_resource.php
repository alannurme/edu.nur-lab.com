<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Human Resource & Faculty Roster Reports', 'institution' => $institution)); ?>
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

        /* Staff Avatar & Badges */
        .staff-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .staff-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            color: #2563eb;
            font-weight: 800;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .role-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .role-teacher {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .role-accountant {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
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
                            <i class="fa-solid fa-users-gear"></i>
                        </span>
                        Human Resource Reports
                    </h1>
                    <p class="page-subtitle">Faculty staff directory, role hierarchies, department assignments, and contact records</p>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn-print-primary" onclick="window.print()">
                        <i class="fa-solid fa-print"></i> Print Report
                    </button>
                </div>
            </div>

            <?php
                $total_employees = !empty($employees) ? count($employees) : 0;
                $teacher_count = 0;
                $staff_count = 0;
                $accountant_count = 0;

                if (!empty($employees)) {
                    foreach ($employees as $e) {
                        $r = strtolower(trim((string)($e->role_name ?? $e->designation_name ?? '')));
                        if (strpos($r, 'teach') !== false || strpos($r, 'faculty') !== false) $teacher_count++;
                        elseif (strpos($r, 'acc') !== false) $accountant_count++;
                        else $staff_count++;
                    }
                }
                $selected_dept_id = intval($dept_filter ?? 0);
            ?>

            <!-- KPI Metric Summary Row -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef3c7; color: #d97706;">
                        <i class="fa-solid fa-id-card-clip"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Total Staff Roster</div>
                        <div class="kpi-value"><?php echo $total_employees; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Teachers & Faculty</div>
                        <div class="kpi-value" style="color: #059669;"><?php echo $teacher_count; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-calculator"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Finance & Accounts</div>
                        <div class="kpi-value" style="color: #2563eb;"><?php echo $accountant_count; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #f1f5f9; color: #475569;">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Other Staff</div>
                        <div class="kpi-value"><?php echo $staff_count; ?></div>
                    </div>
                </div>
            </div>

            <!-- Report Card -->
            <div class="dashboard-card">
                <div class="card-header-clean">
                    <h3>
                        <i class="fa-solid fa-table-list" style="color: var(--brand-primary);"></i>
                        Staff Employment Directory
                    </h3>
                    <span style="font-size: 12.5px; font-weight: 700; color: var(--text-muted);">
                        Filter Result: <?php echo $total_employees; ?> Members
                    </span>
                </div>

                <!-- Filter Toolbar -->
                <div class="filter-toolbar-wrap">
                    <form method="GET" action="<?php echo base_url('institution/report_human_resource'); ?>" class="filter-form-bar">
                        <select name="department_id" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Departments --</option>
                            <?php if (!empty($departments)): ?>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?php echo intval($d->id); ?>" <?php echo ($selected_dept_id === intval($d->id)) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($d->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>

                        <select name="role" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Employee Roles --</option>
                            <?php if (!empty($roles)): ?>
                                <?php foreach ($roles as $rl): ?>
                                    <option value="<?php echo intval($rl->id); ?>" <?php echo ((string)$role_filter === (string)$rl->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($rl->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>

                        <div class="search-box-custom">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="hrReportSearch" placeholder="Search staff name, designation, dept...">
                        </div>

                        <button type="submit" class="btn-filter-submit">
                            <i class="fa-solid fa-filter"></i> Apply
                        </button>

                        <?php if (!empty($role_filter) || $selected_dept_id > 0): ?>
                            <a href="<?php echo base_url('institution/report_human_resource'); ?>" class="btn-reset-link">
                                <i class="fa-solid fa-rotate-left"></i> Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Table Content -->
                <div style="overflow-x: auto;">
                    <table class="custom-data-table" id="hrReportTable">
                        <thead>
                            <tr>
                                <th>Staff Details</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Contact Information</th>
                                <th>Joining Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($employees)): ?>
                                <?php foreach ($employees as $e): ?>
                                    <?php
                                        $full_name = trim(($e->first_name ?? '') . ' ' . ($e->last_name ?? ''));
                                        if ($full_name === '') $full_name = 'Employee #' . intval($e->id);
                                        $initial = strtoupper(mb_substr($full_name, 0, 1));
                                        $desig_str = trim((string)($e->designation_name ?? ''));
                                        $role_str = trim((string)($e->role_name ?? ''));
                                        $dept_str = trim((string)($e->department_name ?? ''));
                                        $emp_code = trim((string)($e->employee_id ?? ''));
                                        $join_date = !empty($e->joining_date) ? $e->joining_date : ($e->created_at ?? '');
                                        $r_low = strtolower($desig_str !== '' ? $desig_str : $role_str);
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="staff-cell">
                                                <div class="staff-avatar"><?php echo htmlspecialchars($initial); ?></div>
                                                <div>
                                                    <div style="font-weight: 700; color: var(--brand-dark);">
                                                        <?php echo htmlspecialchars($full_name); ?>
                                                    </div>
                                                    <div style="font-size: 11px; font-family: monospace; color: var(--text-muted);">
                                                        <?php echo htmlspecialchars($emp_code !== '' ? $emp_code : '#EMP-' . str_pad(intval($e->id), 4, '0', STR_PAD_LEFT)); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($desig_str !== ''): ?>
                                                <?php if (strpos($r_low, 'teach') !== false): ?>
                                                    <span class="role-pill role-teacher"><i class="fa-solid fa-chalkboard-user"></i> <?php echo htmlspecialchars($desig_str); ?></span>
                                                <?php elseif (strpos($r_low, 'acc') !== false): ?>
                                                    <span class="role-pill role-accountant"><i class="fa-solid fa-calculator"></i> <?php echo htmlspecialchars($desig_str); ?></span>
                                                <?php else: ?>
                                                    <span class="role-pill"><i class="fa-solid fa-user-tie"></i> <?php echo htmlspecialchars($desig_str); ?></span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span style="color: var(--text-muted);">—</span>
                                            <?php endif; ?>
                                            <?php if ($role_str !== '' && strcasecmp($role_str, $desig_str) !== 0): ?>
                                                <div style="font-size: 11px; color: var(--text-muted); margin-top: 3px;"><?php echo htmlspecialchars($role_str); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span style="font-weight: 600; color: var(--text-heading);">
                                                <?php echo htmlspecialchars($dept_str !== '' ? $dept_str : '—'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                <?php if (!empty($e->phone)): ?>
                                                    <div style="font-size: 12.5px; font-family: monospace; color: var(--text-heading);">
                                                        <i class="fa-solid fa-phone" style="font-size: 11px; color: var(--text-muted); margin-right: 3px;"></i>
                                                        <?php echo htmlspecialchars((string)$e->phone); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if (!empty($e->email)): ?>
                                                    <div style="font-size: 11.5px; color: var(--text-muted);">
                                                        <i class="fa-regular fa-envelope" style="font-size: 10px; margin-right: 3px;"></i>
                                                        <?php echo htmlspecialchars((string)$e->email); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if (empty($e->phone) && empty($e->email)): ?>
                                                    <span style="color: #cbd5e1;">—</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if (!empty($join_date)): ?>
                                                <span style="font-size: 12px; font-weight: 500;">
                                                    <i class="fa-regular fa-calendar" style="color: var(--text-muted); margin-right: 4px; font-size: 11px;"></i>
                                                    <?php echo date('d M, Y', strtotime($join_date)); ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #cbd5e1;">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                                        <div style="width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94a3b8; font-size: 22px;">
                                            <i class="fa-solid fa-users"></i>
                                        </div>
                                        <div style="font-size: 15px; font-weight: 700; color: var(--brand-dark); margin-bottom: 4px;">No data</div>
                                        <p style="font-size: 13px; margin: 0; color: var(--text-muted);">No employees found matching the selected filters.</p>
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
    document.getElementById('hrReportSearch')?.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#hrReportTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>

</body>
</html>
