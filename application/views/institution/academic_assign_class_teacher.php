<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Assign Class Teacher', 'institution' => $institution)); ?>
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
            --border-focus: #cbd5e1;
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

        .btn-add-assign {
            background: linear-gradient(135deg, #f59e0b, #d97706);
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
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-add-assign:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4);
            color: #ffffff;
        }

        /* KPI Metric Cards */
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

        /* Card Container */
        .content-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .card-header-bar {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            background: #ffffff;
        }

        .card-title-text {
            font-size: 15px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        /* Table */
        .table-responsive {
            overflow-x: auto;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .custom-table th {
            background: #f8fafc;
            padding: 12px 18px;
            font-size: 11.5px;
            font-weight: 800;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .custom-table td {
            padding: 14px 18px;
            font-size: 13px;
            color: var(--text-body);
            border-bottom: 1px solid var(--border-soft);
            vertical-align: middle;
        }

        .custom-table tr:hover td {
            background: #f8fafc;
        }

        .teacher-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .teacher-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            font-weight: 800;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .teacher-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .teacher-meta-name {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--brand-dark);
        }

        .teacher-meta-sub {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 2px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .class-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        .section-all-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .btn-edit-assign {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
            font-size: 13px;
        }

        .btn-edit-assign:hover {
            background: #2563eb;
            color: #ffffff;
            border-color: #2563eb;
            transform: scale(1.05);
        }

        .btn-delete-assign {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
            font-size: 13px;
        }

        .btn-delete-assign:hover {
            background: #dc2626;
            color: #ffffff;
            border-color: #dc2626;
            transform: scale(1.05);
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .modal-card {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 520px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: slideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .modal-header-custom {
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-soft);
        }

        .modal-title-custom {
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close-btn {
            background: #f1f5f9;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
        }

        .modal-close-btn:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        .modal-body-custom {
            padding: 24px;
        }

        .form-group-custom {
            margin-bottom: 18px;
        }

        .form-label-custom {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--brand-dark);
            margin-bottom: 6px;
        }

        .form-control-custom {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--brand-dark);
            background: #ffffff;
            outline: none;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }

        .form-control-custom:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .modal-footer-custom {
            padding: 16px 24px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn-cancel-modal {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            color: var(--text-muted);
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-submit-modal {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 9px 22px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
        }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #fef3c7;
            color: #d97706;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body class="dashboard-body">

    <?php $this->load->view('institution/includes/header'); ?>

    <div class="app-layout">
        <?php $this->load->view('institution/includes/sidebar'); ?>

        <main class="main-content">
            <div class="content-container">

                <!-- Alert Messages -->
                <?php if (!empty($success)): ?>
                    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 13.5px;">
                        <i class="fa-solid fa-circle-check" style="font-size: 16px; color: #10b981;"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 13.5px;">
                        <i class="fa-solid fa-circle-exclamation" style="font-size: 16px; color: #ef4444;"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <!-- Top Page Header -->
                <div class="page-header-wrap">
                    <div>
                        <h1 class="page-title">
                            <i class="fa-solid fa-user-tie" style="color: #f59e0b;"></i>
                            Assign Class Teacher
                        </h1>
                        <p class="page-subtitle">
                            Assign teachers to classes and sections. Assigned teachers will only have access to manage students within their permitted classes.
                        </p>
                    </div>
                    <div class="header-actions">
                        <button type="button" class="btn-add-assign" onclick="openAssignModal()">
                            <i class="fa-solid fa-plus"></i> Assign New Teacher
                        </button>
                    </div>
                </div>

                <!-- KPI Metric Stats -->
                <?php
                $assigned_teachers_set = array();
                $covered_classes_set   = array();
                foreach ($assignments as $a) {
                    $assigned_teachers_set[$a->teacher_id] = true;
                    $covered_classes_set[$a->class_id]     = true;
                }
                ?>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-amber">
                            <i class="fa-solid fa-clipboard-check"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo count($assignments); ?></div>
                            <div class="stat-label">Total Assignments</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-blue">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo count($assigned_teachers_set); ?></div>
                            <div class="stat-label">Assigned Teachers</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo count($covered_classes_set); ?> / <?php echo count($classes); ?></div>
                            <div class="stat-label">Covered Classes</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-purple">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo count($teachers); ?></div>
                            <div class="stat-label">Total Faculty Staff</div>
                        </div>
                    </div>
                </div>

                <!-- Assignments Table -->
                <!-- Matrix Grid: Class x Section Teacher Assignment (Save All) -->
            <?php
                $matrix_assign = array();
                foreach (($assignments ?? []) as $asg) {
                    $matrix_assign[intval($asg->class_id)][intval($asg->section_id)] = intval($asg->teacher_id);
                }
                $secs_by_cls_m = array();
                foreach (($sections ?? []) as $sc_m) {
                    $secs_by_cls_m[intval($sc_m->class_id)][] = $sc_m;
                }
            ?>
            <?php if (!empty($classes)): ?>
                <div class="content-card" style="margin-bottom:20px;">
                    <form method="POST" action="<?php echo site_url('institution/academic_assign_class_teacher'); ?>">
                        <input type="hidden" name="action" value="save_all_matrix">
                        <div style="padding:14px 20px; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; background:#fffbeb;">
                            <div>
                                <h3 style="margin:0; font-size:15px; font-weight:800; color:#92400e;"><i class="fa-solid fa-table-cells"></i> Bulk Class Teacher Matrix (Save All)</h3>
                                <p style="margin:2px 0 0; font-size:12px; color:#78350f;">Assign teachers per Class &times; Section in one screen. Use "Apply to All" to set the same teacher across A, B, C in one click.</p>
                            </div>
                            <button type="submit" style="padding:9px 20px; border:none; border-radius:9px; background:#f59e0b; color:#fff; font-size:13px; font-weight:700; cursor:pointer;"><i class="fa-solid fa-floppy-disk"></i> Save All</button>
                        </div>
                        <div style="padding:16px 20px; overflow-x:auto;">
                            <table style="width:100%; border-collapse:collapse; font-size:13px;" class="no-auto-enhance">
                                <thead>
                                    <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                                        <th style="padding:10px 12px; text-align:left; width:170px;">Class</th>
                                        <th style="padding:10px 12px; text-align:left;">Sections &amp; Assigned Teachers</th>
                                        <th style="padding:10px 12px; text-align:right; width:210px;">1-Click Apply to All</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($classes as $mc): $c_secs = $secs_by_cls_m[intval($mc->id)] ?? array(); ?>
                                        <tr style="border-bottom:1px solid #f1f5f9;">
                                            <td style="padding:10px 12px; font-weight:800; color:#0f172a; vertical-align:middle;"><?php echo htmlspecialchars((string)($mc->name ?? '')); ?></td>
                                            <td style="padding:10px 12px;">
                                                <div style="display:flex; flex-wrap:wrap; gap:10px;">
                                                    <?php if (!empty($c_secs)): foreach ($c_secs as $ms): $cur_tid = $matrix_assign[intval($mc->id)][intval($ms->id)] ?? 0; ?>
                                                        <label style="display:flex; flex-direction:column; gap:3px; min-width:170px; background:#f8fafc; border:1px solid #e2e8f0; padding:7px 9px; border-radius:8px;">
                                                            <span style="font-size:11px; font-weight:800; color:#475569;">Section: <?php echo htmlspecialchars((string)($ms->name ?? '')); ?></span>
                                                            <select name="matrix[<?php echo intval($mc->id); ?>][<?php echo intval($ms->id); ?>]" class="matrix-sel-<?php echo intval($mc->id); ?>" style="padding:5px 7px; border:1px solid #cbd5e1; border-radius:6px; font-size:12px; background:#fff;">
                                                                <option value="0">-- None --</option>
                                                                <?php foreach (($teachers ?? []) as $mt): $mtn = trim(($mt->first_name ?? '') . ' ' . ($mt->last_name ?? '')); ?>
                                                                    <option value="<?php echo intval($mt->id); ?>" <?php echo ($cur_tid === intval($mt->id)) ? 'selected' : ''; ?>><?php echo htmlspecialchars($mtn); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </label>
                                                    <?php endforeach; else: $cur_tid = $matrix_assign[intval($mc->id)][0] ?? 0; ?>
                                                        <select name="matrix[<?php echo intval($mc->id); ?>][0]" class="matrix-sel-<?php echo intval($mc->id); ?>" style="padding:6px 10px; border:1px solid #cbd5e1; border-radius:6px; font-size:12px; background:#fff;">
                                                            <option value="0">-- None --</option>
                                                            <?php foreach (($teachers ?? []) as $mt): $mtn = trim(($mt->first_name ?? '') . ' ' . ($mt->last_name ?? '')); ?>
                                                                <option value="<?php echo intval($mt->id); ?>" <?php echo ($cur_tid === intval($mt->id)) ? 'selected' : ''; ?>><?php echo htmlspecialchars($mtn); ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td style="padding:10px 12px; text-align:right; vertical-align:middle;">
                                                <?php if (count($c_secs) > 1): ?>
                                                    <button type="button" onclick="(function(){var list=document.querySelectorAll('.matrix-sel-<?php echo intval($mc->id); ?>'); if(!list.length) return; var v=list[0].value; list.forEach(function(s){s.value=v;});})()" style="padding:6px 10px; border:1px solid #fde68a; background:#fffbeb; color:#b45309; border-radius:7px; font-size:11.5px; font-weight:700; cursor:pointer; white-space:nowrap;">
                                                        <i class="fa-solid fa-clone"></i> Copy 1st to All
                                                    </button>
                                                <?php else: ?>
                                                    <span style="font-size:11px; color:#94a3b8;">—</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <div class="content-card">
                    <div class="card-header-bar">
                        <h2 class="card-title-text">
                            <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                            Active Class Teacher Allocations
                        </h2>
                        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                            <form method="POST" action="<?php echo site_url('institution/academic_assign_class_teacher'); ?>" id="bulkDeleteAssignForm" style="display:none; align-items:center; gap:8px;" onsubmit="return confirm('Delete selected class teacher assignments?');">
                                <input type="hidden" name="action" value="bulk_delete">
                                <div id="bulkDeleteIdsContainer"></div>
                                <span id="bulkSelectedCount" style="font-size:12px; font-weight:700; color:#dc2626;">0 selected</span>
                                <button type="submit" style="background:#dc2626; color:#fff; border:none; padding:6px 12px; border-radius:8px; font-size:12px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                                    <i class="fa-solid fa-trash-can"></i> Delete Selected
                                </button>
                            </form>
                            <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 4px 10px; border-radius: 20px;">
                                <?php echo count($assignments); ?> Records
                            </span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th style="width: 42px; text-align:center;">
                                        <input type="checkbox" id="selectAllAssign" onchange="toggleSelectAllAssign(this)" style="width:15px; height:15px; cursor:pointer;">
                                    </th>
                                    <th style="width: 50px;">#</th>
                                    <th>Teacher</th>
                                    <th>Assigned Class</th>
                                    <th>Assigned Section</th>
                                    <th>Employee ID</th>
                                    <th>Contact</th>
                                    <th>Date Assigned</th>
                                    <th style="width: 110px; text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($assignments)): ?>
                                    <?php $sl = 1; foreach ($assignments as $asgn): ?>
                                        <?php
                                        $t_name = trim(($asgn->first_name ?? '') . ' ' . ($asgn->last_name ?? ''));
                                        if (empty($t_name)) $t_name = $asgn->username ?? 'Unknown Teacher';
                                        $initial = strtoupper(substr($t_name, 0, 1));
                                        ?>
                                        <tr>
                                            <td style="text-align:center;">
                                                <input type="checkbox" class="assign-row-check" value="<?php echo $asgn->id; ?>" onchange="updateBulkDeleteBar()" style="width:15px; height:15px; cursor:pointer;">
                                            </td>
                                            <td style="font-weight: 700; color: #94a3b8;"><?php echo $sl++; ?></td>
                                            <td>
                                                <div class="teacher-cell">
                                                    <div class="teacher-avatar">
                                                        <?php if (!empty($asgn->photo) && file_exists(FCPATH . 'uploads/' . $asgn->photo)): ?>
                                                            <img src="<?php echo base_url('uploads/' . $asgn->photo); ?>" alt="<?php echo htmlspecialchars($t_name); ?>">
                                                        <?php else: ?>
                                                            <?php echo $initial; ?>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <div class="teacher-meta-name"><?php echo htmlspecialchars($t_name); ?></div>
                                                        <div class="teacher-meta-sub">
                                                            <span><i class="fa-solid fa-briefcase"></i> <?php echo htmlspecialchars(ucfirst($asgn->emp_role ?? 'Teacher')); ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="class-badge">
                                                    <i class="fa-solid fa-graduation-cap"></i>
                                                    <?php echo htmlspecialchars($asgn->class_name ?? ('Class #' . $asgn->class_id)); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if (!empty($asgn->section_name)): ?>
                                                    <span class="section-badge">
                                                        <i class="fa-solid fa-layer-group"></i>
                                                        Section <?php echo htmlspecialchars((string)($asgn->section_name ?? '')); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="section-all-badge">
                                                        <i class="fa-solid fa-asterisk" style="font-size: 8px;"></i>
                                                        All Sections
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span style="font-family: monospace; font-size: 12px; background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-weight: 700; color: #334155;">
                                                    <?php echo htmlspecialchars(!empty($asgn->employee_id) ? $asgn->employee_id : ('#EMP-' . $asgn->teacher_id)); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div style="font-size: 12px; color: #334155; font-weight: 600;">
                                                    <?php echo htmlspecialchars($asgn->phone ?: ($asgn->email ?: 'N/A')); ?>
                                                </div>
                                            </td>
                                            <td style="font-size: 12px; color: #64748b;">
                                                <?php echo !empty($asgn->created_at) ? date('d M, Y', strtotime($asgn->created_at)) : '-'; ?>
                                            </td>
                                            <td style="text-align: center; white-space: nowrap;">
                                                <button type="button" class="btn-edit-assign" title="Edit Assignment" onclick="openEditAssignModal(<?php echo intval($asgn->id); ?>, <?php echo intval($asgn->teacher_id); ?>, <?php echo intval($asgn->class_id); ?>, <?php echo intval($asgn->section_id); ?>)" style="margin-right: 4px;">
                                                    <i class="fa-solid fa-pencil"></i>
                                                </button>
                                                <form method="POST" action="<?php echo site_url('institution/academic_assign_class_teacher'); ?>" onsubmit="return confirm('Are you sure you want to remove this teacher assignment?');" style="display: inline-block;">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $asgn->id; ?>">
                                                    <button type="submit" class="btn-delete-assign" title="Remove Assignment">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9">
                                            <div class="empty-state">
                                                <div class="empty-icon">
                                                    <i class="fa-solid fa-user-xmark"></i>
                                                </div>
                                                <h3 style="font-size: 16px; font-weight: 800; color: #1e293b; margin-bottom: 6px;">No Teachers Assigned Yet</h3>
                                                <p style="font-size: 13px; color: #64748b; max-width: 420px; margin: 0 auto 18px;">
                                                    Start assigning your teachers to specific classes and sections. Once assigned, teachers will be scoped to access and manage students belonging only to their designated classes.
                                                </p>
                                                <button type="button" class="btn-add-assign" onclick="openAssignModal()">
                                                    <i class="fa-solid fa-plus"></i> Assign First Teacher
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Modal: Assign Teacher to Class & Section -->
    <div class="modal-overlay" id="assignModalOverlay">
        <div class="modal-card">
            <div class="modal-header-custom">
                <h3 class="modal-title-custom" id="assignModalTitle">
                    <i class="fa-solid fa-user-plus" style="color: #f59e0b;"></i>
                    Assign Class Teacher
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeAssignModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/academic_assign_class_teacher'); ?>">
                <input type="hidden" name="action" id="assignFormAction" value="add">
                <input type="hidden" name="id" id="assignFormId" value="">
                <div class="modal-body-custom">
                    
                    <!-- Select Teacher -->
                    <div class="form-group-custom">
                        <label class="form-label-custom">Select Faculty / Teacher <span style="color: #dc2626;">*</span></label>
                        <select name="teacher_id" id="assignTeacherSelect" required class="form-control-custom">
                            <option value="">-- Choose Teacher --</option>
                            <?php foreach ($teachers as $t): ?>
                                <?php
                                $emp_label = trim(($t->first_name ?? '') . ' ' . ($t->last_name ?? ''));
                                if (empty($emp_label)) $emp_label = $t->username;
                                $emp_code = !empty($t->employee_id) ? " (#{$t->employee_id})" : " (#{$t->id})";
                                ?>
                                <option value="<?php echo $t->id; ?>">
                                    <?php echo htmlspecialchars($emp_label . $emp_code . ' - ' . ucfirst($t->role ?? 'Teacher')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Select Class -->
                    <div class="form-group-custom">
                        <label class="form-label-custom">Select Class <span style="color: #dc2626;">*</span></label>
                        <select name="class_id" id="assignClassSelect" required class="form-control-custom" onchange="filterSectionsForClass(this.value)">
                            <option value="">-- Choose Class --</option>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?php echo $c->id; ?>">
                                    <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Select Section -->
                    <div class="form-group-custom">
                        <label class="form-label-custom">Select Section (Optional)</label>
                        <select name="section_id" id="assignSectionSelect" class="form-control-custom">
                            <option value="0">All Sections (Entire Class)</option>
                            <?php foreach ($sections as $s): ?>
                                <option value="<?php echo $s->id; ?>" data-class-id="<?php echo $s->class_id; ?>">
                                    <?php echo htmlspecialchars((string)($s->name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small style="font-size: 11px; color: #64748b; margin-top: 4px; display: block;">
                            Select "All Sections" to grant access to all students of this class, or select a specific section.
                        </small>
                    </div>

                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel-modal" onclick="closeAssignModal()">Cancel</button>
                    <button type="submit" class="btn-submit-modal">
                        <i class="fa-solid fa-check"></i> Save Assignment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php $this->load->view('institution/includes/footer'); ?>

    <script>
        const allSections = [
            <?php foreach ($sections as $s): ?>
                { id: "<?php echo intval($s->id); ?>", class_id: "<?php echo intval($s->class_id); ?>", name: <?php echo json_encode((string)($s->name ?? ''), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?> },
            <?php endforeach; ?>
        ];

        function openAssignModal() {
            document.getElementById('assignFormAction').value = 'add';
            document.getElementById('assignFormId').value = '';
            document.getElementById('assignModalTitle').innerHTML = '<i class="fa-solid fa-user-plus" style="color: #f59e0b;"></i> Assign Class Teacher';
            document.getElementById('assignTeacherSelect').value = '';
            document.getElementById('assignClassSelect').value = '';
            filterSectionsForClass('');
            document.getElementById('assignModalOverlay').style.display = 'flex';
        }

        function openEditAssignModal(id, teacherId, classId, sectionId) {
            document.getElementById('assignFormAction').value = 'edit';
            document.getElementById('assignFormId').value = id;
            document.getElementById('assignModalTitle').innerHTML = '<i class="fa-solid fa-pencil" style="color: #2563eb;"></i> Edit Class Teacher Assignment';
            document.getElementById('assignTeacherSelect').value = String(teacherId);
            document.getElementById('assignClassSelect').value = String(classId);
            filterSectionsForClass(classId);
            document.getElementById('assignSectionSelect').value = String(sectionId || 0);
            document.getElementById('assignModalOverlay').style.display = 'flex';
        }

        function toggleSelectAllAssign(master) {
            document.querySelectorAll('.assign-row-check').forEach(cb => { cb.checked = master.checked; });
            updateBulkDeleteBar();
        }

        function updateBulkDeleteBar() {
            const checks = Array.from(document.querySelectorAll('.assign-row-check:checked'));
            const form = document.getElementById('bulkDeleteAssignForm');
            const box = document.getElementById('bulkDeleteIdsContainer');
            const cnt = document.getElementById('bulkSelectedCount');
            const all = document.querySelectorAll('.assign-row-check');
            const master = document.getElementById('selectAllAssign');
            if (master && all.length > 0) master.checked = (checks.length === all.length);
            box.innerHTML = '';
            checks.forEach(cb => {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'ids[]';
                inp.value = cb.value;
                box.appendChild(inp);
            });
            cnt.textContent = checks.length + ' selected';
            form.style.display = checks.length > 0 ? 'inline-flex' : 'none';
        }

        function closeAssignModal() {
            document.getElementById('assignModalOverlay').style.display = 'none';
        }

        function filterSectionsForClass(classId) {
            const sectionSelect = document.getElementById('assignSectionSelect');
            if (!sectionSelect) return;

            sectionSelect.innerHTML = '<option value="0">All Sections (Entire Class)</option>';
            if (!classId) return;

            const filtered = allSections.filter(s => String(s.class_id) === String(classId));
            filtered.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = 'Section ' + s.name;
                sectionSelect.appendChild(opt);
            });
        }

        // Close modal on Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeAssignModal();
        });

        // Close on backdrop click
        document.getElementById('assignModalOverlay').addEventListener('click', function(e) {
            if (e.target === this) closeAssignModal();
        });
    </script>
</body>
</html>
