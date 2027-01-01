<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Faculty & Staff Birthday Celebrations', 'institution' => $institution)); ?>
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

        /* KPI Metric Summary Cards */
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

        .kpi-icon-amber  { background: #fef3c7; color: #d97706; }
        .kpi-icon-purple { background: #f3e8ff; color: #9333ea; }
        .kpi-icon-green  { background: #dcfce7; color: #15803d; }
        .kpi-icon-blue   { background: #eff6ff; color: #2563eb; }

        .kpi-details .kpi-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .kpi-details .kpi-val {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        /* Main Content Card */
        .content-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
        }

        .card-header-bar {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            background: #ffffff;
        }

        .card-header-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        /* Filter Toolbar */
        .filter-form-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .month-select-input {
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            font-weight: 600;
            background: #f8fafc;
            color: var(--text-heading);
            min-width: 170px;
        }

        .month-select-input:focus {
            outline: none;
            border-color: var(--brand-primary);
            background: #ffffff;
        }

        .btn-filter-action {
            padding: 8px 16px;
            border-radius: 8px;
            background: var(--brand-dark);
            color: #ffffff;
            border: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-filter-action:hover {
            background: #1e293b;
        }

        /* Search Filter Toolbar */
        .table-search-bar {
            padding: 14px 22px;
            border-bottom: 1px solid var(--border-soft);
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-box-wrap {
            position: relative;
            flex: 1;
            min-width: 240px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input-box {
            width: 100%;
            padding: 8px 12px 8px 34px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            box-sizing: border-box;
            background: #f8fafc;
        }

        .search-input-box:focus {
            outline: none;
            border-color: var(--brand-primary);
            background: #ffffff;
        }

        /* Table */
        .table-responsive-box {
            width: 100%;
            overflow-x: auto;
        }

        .custom-tbl {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .custom-tbl th {
            background: #f8fafc;
            padding: 13px 20px;
            font-size: 11.5px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .custom-tbl td {
            padding: 14px 20px;
            font-size: 13px;
            color: var(--text-body);
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .custom-tbl tr:hover td {
            background: #f8fafc;
        }

        .staff-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f3e8ff, #ddd6fe);
            color: #6b21a8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
        }

        .staff-meta-block {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .staff-name-text {
            font-weight: 700;
            color: var(--brand-dark);
            font-size: 13.5px;
        }

        .birthday-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            background: #f3e8ff;
            color: #7e22ce;
        }

        .birthday-tag.today {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(245, 158, 11, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.04); }
            100% { transform: scale(1); }
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-pill.wished {
            background: #dcfce7;
            color: #15803d;
        }

        .status-pill.pending {
            background: #fef3c7;
            color: #b45309;
        }

        .btn-wish-action {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 7px 16px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 8px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
        }

        .btn-wish-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35);
        }

        /* Modal Styles */
        .custom-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .custom-modal-card {
            background: #ffffff;
            width: 100%;
            max-width: 520px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: modalFadeIn 0.2s ease-out;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header-bar {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
        }

        .modal-header-bar h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-content-form {
            padding: 22px 24px;
        }

        .form-group-modal {
            margin-bottom: 16px;
        }

        .form-group-modal label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-control-modal {
            width: 100%;
            padding: 10px 14px;
            border-radius: var(--radius-md);
            border: 1px solid #cbd5e1;
            font-size: 13.5px;
            color: var(--brand-dark);
            box-sizing: border-box;
            background: #ffffff;
            font-family: inherit;
        }

        .form-control-modal:focus {
            outline: none;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .modal-footer-bar {
            padding: 16px 24px;
            border-top: 1px solid var(--border-soft);
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-modal-cancel {
            padding: 9px 18px;
            border-radius: var(--radius-md);
            background: #e2e8f0;
            color: #334155;
            font-weight: 600;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .btn-modal-send {
            padding: 9px 22px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            font-weight: 700;
            font-size: 13px;
            border: none;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(245, 158, 11, 0.25);
        }

        .empty-placeholder {
            text-align: center;
            padding: 50px 20px;
            color: var(--text-muted);
        }

        .empty-placeholder i {
            font-size: 44px;
            color: #cbd5e1;
            margin-bottom: 12px;
        }
    </style>
</head>
<body class="dashboard-body">
    <!-- Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Workspace Container -->
    <div class="main-wrapper">
        <!-- Top App Header -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <div class="content-body" style="padding: 24px; flex: 1;">
            
            <!-- Breadcrumbs / Top Actions -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-cake-candles" style="color: #f59e0b;"></i>
                        Faculty & Staff Birthday Celebrations
                    </h1>
                    <p class="page-subtitle">Acknowledge and honor esteemed faculty and team members with institutional greetings</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/comm_student_birthdays'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-graduation-cap"></i> Student Birthdays
                    </a>
                    <a href="<?php echo site_url('institution/comm_send'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-paper-plane"></i> Send Mass SMS
                    </a>
                </div>
            </div>

            <!-- Flash Alerts -->
            <?php if (!empty($success)): ?>
                <div style="background: #dcfce7; border: 1px solid #bbf7d0; color: #166534; padding: 12px 18px; border-radius: 12px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div style="background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 18px; border-radius: 12px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 16px;"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php 
                $filtered_employees = [];
                $wished_count = 0;
                $today_count = 0;
                $today_md = date('m-d');

                foreach (($employees ?? []) as $em) {
                    $raw_dob = '';
                    if (!empty($em->dob) && $em->dob !== '0000-00-00') {
                        $raw_dob = (string)$em->dob;
                    } elseif (!empty($em->date_of_birth) && $em->date_of_birth !== '0000-00-00') {
                        $raw_dob = (string)$em->date_of_birth;
                    }
                    $dob_ts = ($raw_dob !== '') ? strtotime($raw_dob) : false;
                    if ($dob_ts === false) {
                        if (!empty($month_filter)) {
                            continue;
                        }
                        $em->display_dob = '';
                        $filtered_employees[] = $em;
                        if (isset($wished[$em->id])) {
                            $wished_count++;
                        }
                        continue;
                    }
                    $em_m = date('m', $dob_ts);
                    if ($em_m == $month_filter || empty($month_filter)) {
                        $em->display_dob = $raw_dob;
                        $filtered_employees[] = $em;

                        if (isset($wished[$em->id])) {
                            $wished_count++;
                        }
                        if (date('m-d', $dob_ts) === $today_md) {
                            $today_count++;
                        }
                    }
                }
                $total_in_month = count($filtered_employees);
                $pending_wishes = max(0, $total_in_month - $wished_count);
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-purple">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Month Birthdays</div>
                        <div class="kpi-val"><?php echo number_format($total_in_month); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-amber">
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Today Celebrating</div>
                        <div class="kpi-val"><?php echo number_format($today_count); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-green">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Wished in <?php echo date('Y'); ?></div>
                        <div class="kpi-val"><?php echo number_format($wished_count); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-blue">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Pending Greetings</div>
                        <div class="kpi-val"><?php echo number_format($pending_wishes); ?></div>
                    </div>
                </div>
            </div>

            <!-- Content Card -->
            <div class="content-card">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-calendar-days" style="color: #f59e0b;"></i>
                        Staff Birthday Directory (<?php echo count($filtered_employees); ?>)
                    </h2>
                    <form class="filter-form-wrap" method="GET" action="<?php echo site_url('institution/comm_staff_birthdays'); ?>">
                        <select name="month" class="month-select-input">
                            <?php 
                            $months = [
                                '01'=>'January', '02'=>'February', '03'=>'March', '04'=>'April',
                                '05'=>'May', '06'=>'June', '07'=>'July', '08'=>'August',
                                '09'=>'September', '10'=>'October', '11'=>'November', '12'=>'December'
                            ];
                            foreach ($months as $k => $mname):
                            ?>
                                <option value="<?php echo $k; ?>" <?php echo ($month_filter == $k) ? 'selected' : ''; ?>>
                                    Month: <?php echo $mname; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn-filter-action">
                            <i class="fa-solid fa-filter"></i> Apply Month
                        </button>
                    </form>
                </div>

                <!-- Table Search Toolbar -->
                <div class="table-search-bar">
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="staffBdaySearchBox" class="search-input-box" placeholder="Search staff member name, employee ID, or phone..." onkeyup="filterStaffBdayTable()">
                    </div>
                    <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">
                        Showing: <span id="visibleStaffBdayCount" style="color: var(--brand-dark); font-weight: 800;"><?php echo count($filtered_employees); ?></span> employees
                    </div>
                </div>

                <div class="table-responsive-box">
                    <table class="custom-tbl" id="staffBdayTable">
                        <thead>
                            <tr>
                                <th style="width: 30%;">Staff Member Profile</th>
                                <th style="width: 15%;">Employee Code</th>
                                <th style="width: 18%;">Birthday Date</th>
                                <th style="width: 17%;">Contact Phone</th>
                                <th style="width: 10%;">Year Status</th>
                                <th style="width: 10%; text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($filtered_employees)): ?>
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-placeholder">
                                            <i class="fa-solid fa-cake-candles"></i>
                                            <h4 style="margin: 0 0 6px 0; font-size: 15px; color: var(--brand-dark);">No Staff Birthdays Found</h4>
                                            <p style="margin: 0; font-size: 12.5px;">No faculty or staff members have birthdays recorded in the selected month.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($filtered_employees as $em): 
                                    $ename = trim(($em->first_name ?? '') . ' ' . ($em->last_name ?? ''));
                                    if (empty($ename)) { $ename = 'Employee #' . $em->id; }
                                    $dob_ts = (!empty($em->display_dob)) ? strtotime((string)$em->display_dob) : false;
                                    $is_today = ($dob_ts !== false && date('m-d', $dob_ts) === $today_md);
                                    $is_wished = isset($wished[$em->id]);
                                    $initial = strtoupper(mb_substr($ename, 0, 1));
                                    $contact_num = trim((string)($em->mobile ?? ''));
                                    if ($contact_num === '') $contact_num = trim((string)($em->phone ?? ''));
                                    $designation = trim((string)($em->designation_name ?? ''));
                                ?>
                                    <tr class="staff-bday-row-item">
                                        <td>
                                            <div class="staff-meta-block">
                                                <div class="staff-avatar"><?php echo $initial; ?></div>
                                                <div>
                                                    <div class="staff-name-text"><?php echo htmlspecialchars($ename); ?></div>
                                                    <div style="font-size: 11px; color: var(--text-muted);">
                                                        <?php echo htmlspecialchars($designation); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <strong style="color: var(--brand-dark); font-size: 13px;">
                                                <?php echo htmlspecialchars($em->employee_id ?: 'EMP-'.$em->id); ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <?php if ($dob_ts !== false): ?>
                                                <span class="birthday-tag <?php echo $is_today ? 'today' : ''; ?>">
                                                    <i class="fa-solid fa-cake-candles"></i> 
                                                    <?php echo date('d M', $dob_ts); ?>
                                                    <?php if ($is_today): ?>
                                                        <strong style="margin-left: 3px;">(TODAY!)</strong>
                                                    <?php endif; ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #94a3b8;">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($contact_num !== ''): ?>
                                                <span style="font-family: monospace; font-size: 12px; font-weight: 600; color: #475569;">
                                                    <i class="fa-solid fa-phone" style="font-size: 10px; color: #94a3b8; margin-right: 4px;"></i>
                                                    <?php echo htmlspecialchars($contact_num); ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #94a3b8;">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($is_wished): ?>
                                                <span class="status-pill wished">
                                                    <i class="fa-solid fa-circle-check"></i> Wished (<?php echo date('Y'); ?>)
                                                </span>
                                            <?php else: ?>
                                                <span class="status-pill pending">
                                                    <i class="fa-solid fa-hourglass-half"></i> Pending
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <button type="button" class="btn-wish-action" onclick='openStaffWishModal(<?php echo json_encode($em, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                <i class="fa-solid fa-paper-plane"></i> Send Wish
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

<!-- Modal: Send Staff Birthday Wish -->
<div id="staffWishModal" class="custom-modal-backdrop">
    <div class="custom-modal-card">
        <div class="modal-header-bar">
            <h3><i class="fa-solid fa-gift" style="color: #f59e0b;"></i> Send Staff Birthday Greetings</h3>
            <button type="button" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;" onclick="closeStaffWishModal()">&times;</button>
        </div>
        <form method="POST" action="<?php echo site_url('institution/comm_staff_birthdays'); ?>">
            <input type="hidden" name="employee_id" id="modalEmpId" value="">
            <input type="hidden" name="employee_name" id="modalEmpName" value="">
            <input type="hidden" name="channel" value="sms">

            <div class="modal-content-form">
                <div class="form-group-modal">
                    <label>Recipient Faculty / Staff</label>
                    <input type="text" id="displayEmpName" class="form-control-modal" readonly style="background: #f8fafc; font-weight: 700; color: var(--brand-dark);">
                </div>
                <div class="form-group-modal">
                    <label>Recipient Phone / Mobile <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="contact" id="modalEmpContact" class="form-control-modal" required placeholder="019xxxxxxxx">
                </div>
                <div class="form-group-modal">
                    <label>Greeting Message <span style="color: #ef4444;">*</span></label>
                    <textarea name="message" id="modalEmpMsg" class="form-control-modal" rows="4" required></textarea>
                    <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">
                        Will be dispatched via SMS gateway and logged in delivery records.
                    </div>
                </div>
            </div>

            <div class="modal-footer-bar">
                <button type="button" class="btn-modal-cancel" onclick="closeStaffWishModal()">Cancel</button>
                <button type="submit" class="btn-modal-send">
                    <i class="fa-solid fa-paper-plane"></i> Send Wish Now
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openStaffWishModal(em) {
    const fullName = ((em.first_name || '') + ' ' + (em.last_name || '')).trim() || ('Employee #' + em.id);
    const instName = '<?php echo addslashes($institution->name ?? "School Management"); ?>';

    document.getElementById('modalEmpId').value = em.id;
    document.getElementById('modalEmpName').value = fullName;
    document.getElementById('displayEmpName').value = fullName + ' (ID: ' + (em.employee_id || 'EMP-' + em.id) + ')';
    document.getElementById('modalEmpContact').value = em.mobile || em.phone || '';
    document.getElementById('modalEmpMsg').value = 'Happy Birthday Respected ' + fullName + '! Wishing you robust health, joy, happiness and continued success in shaping the future of our students! - ' + instName;
    
    document.getElementById('staffWishModal').style.display = 'flex';
}

function closeStaffWishModal() {
    document.getElementById('staffWishModal').style.display = 'none';
}

function filterStaffBdayTable() {
    const q = document.getElementById('staffBdaySearchBox').value.toLowerCase();
    const rows = document.querySelectorAll('.staff-bday-row-item');
    let visible = 0;

    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        if (text.includes(q)) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });

    document.getElementById('visibleStaffBdayCount').textContent = visible;
}

// Close on outside click
window.onclick = function(event) {
    const modal = document.getElementById('staffWishModal');
    if (event.target === modal) {
        closeStaffWishModal();
    }
}
</script>

</body>
</html>
