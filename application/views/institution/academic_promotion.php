<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Student Promotion', 'institution' => $institution)); ?>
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
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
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

        /* Promotion Process Panel */
        .process-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            padding: 24px;
            margin-bottom: 24px;
        }

        .process-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .process-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .transfer-grid {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 20px;
            align-items: center;
            margin-bottom: 22px;
        }

        @media (max-width: 860px) {
            .transfer-grid {
                grid-template-columns: 1fr;
            }
            .transfer-divider {
                display: flex;
                justify-content: center;
                transform: rotate(90deg);
                margin: 10px 0;
            }
        }

        .transfer-box {
            border-radius: 14px;
            padding: 20px;
            border: 1px solid var(--border-soft);
            transition: all 0.2s ease;
        }

        .transfer-origin {
            background: #f8fafc;
            border-color: #e2e8f0;
        }

        .transfer-dest {
            background: #fffbeb;
            border-color: #fef3c7;
        }

        .transfer-box-title {
            font-size: 13.5px;
            font-weight: 800;
            margin: 0 0 14px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .origin-title { color: #475569; }
        .dest-title { color: #d97706; }

        .transfer-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #fef3c7;
            color: #d97706;
            font-size: 18px;
            box-shadow: 0 2px 8px rgba(245, 158, 11, 0.15);
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-control-custom {
            width: 100%;
            height: 42px;
            padding: 8px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--brand-dark);
            background: #ffffff;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-execute-promotion {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 12px 26px;
            border-radius: var(--radius-md);
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);
            transition: all 0.2s ease;
        }

        .btn-execute-promotion:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.45);
            color: #ffffff;
        }

        /* Promotion History Content Card */
        .content-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .content-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            background: #ffffff;
        }

        .card-title-group h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title-group p {
            font-size: 12.5px;
            color: var(--text-muted);
            margin: 3px 0 0 0;
        }

        .search-box-wrap {
            position: relative;
            min-width: 260px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .search-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* History Table */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .promotion-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .promotion-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .promotion-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: var(--brand-dark);
            vertical-align: middle;
        }

        .promotion-table tr:hover {
            background-color: #fafbfc;
        }

        .flow-pill-from {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f1f5f9;
            color: #334155;
            padding: 5px 12px;
            border-radius: 8px;
            font-weight: 800;
            border: 1px solid #e2e8f0;
        }

        .flow-pill-to {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fffbeb;
            color: #b45309;
            padding: 5px 12px;
            border-radius: 8px;
            font-weight: 800;
            border: 1px solid #fef3c7;
        }

        .student-count-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ecfdf5;
            color: #047857;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            border: 1px solid #a7f3d0;
        }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #fffbeb;
            color: #d97706;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body class="dashboard-body">
    <?php $this->load->view('institution/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('institution/includes/header'); ?>
        <main class="content-container">

            <!-- Top Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-angles-up" style="color: #f59e0b;"></i>
                        Student Promotion Workflow
                    </h1>
                    <p class="page-subtitle">Promote student cohorts from their current academic session grade to the next session grade level.</p>
                </div>
            </div>

            <!-- Flash Notifications -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #10b981;"></i>
                    <span><?php echo html_escape($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 18px; color: #ef4444;"></i>
                    <span><?php echo html_escape($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Calculated KPI Metrics -->
            <?php
            $total_promotions = !empty($promotions) ? count($promotions) : 0;
            $total_students_promoted = 0;
            $sessions_active = !empty($sessions) ? count($sessions) : 0;
            $classes_count = !empty($classes) ? count($classes) : 0;
            if (!empty($promotions)) {
                foreach ($promotions as $p) {
                    $total_students_promoted += intval($p->total_students);
                }
            }
            ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_students_promoted); ?></div>
                        <div class="stat-label">Students Promoted</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_promotions); ?></div>
                        <div class="stat-label">Promotion Batches</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-calendar-alt"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $sessions_active; ?></div>
                        <div class="stat-label">Academic Sessions</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-school"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $classes_count; ?></div>
                        <div class="stat-label">Academic Grade Levels</div>
                    </div>
                </div>
            </div>

            <!-- Whole-School Bulk Promotion Wizard -->
            <div class="process-card" style="border: 1.5px solid #fde68a; background: linear-gradient(135deg, #fffbeb 0%, #ffffff 45%);">
                <div class="process-header">
                    <div>
                        <h3 class="process-title" style="color:#92400e;">
                            <i class="fa-solid fa-wand-magic-sparkles" style="color:#d97706;"></i>
                            Whole-School Bulk Promotion Wizard
                        </h3>
                        <div style="font-size:12px; color:#b45309; margin-top:3px;">Promote all classes at once (Play → Nursery → ... → Class Five → Auto Alumni), map sections (A→A, B→B), auto-roll by previous roll or merit, exclude repeaters, preview before confirm, and undo anytime.</div>
                    </div>
                    <span style="font-size:11.5px; color:#92400e; background:#fef3c7; padding:4px 10px; border-radius:20px; font-weight:800;">
                        With Full Undo Snapshot
                    </span>
                </div>

                <form action="<?php echo site_url('institution/academic_promotion'); ?>" method="POST" id="wizForm">
                    <input type="hidden" name="action" value="bulk_wizard_promote">

                    <!-- Step 1: Sessions, Roll Mode, Fee Category -->
                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:14px; margin-bottom:18px; background:#fff; border:1px solid #fde68a; border-radius:12px; padding:16px;">
                        <div>
                            <label class="form-label">From Session</label>
                            <select name="from_session_id" id="wizFromSession" class="form-control-custom" onchange="wizBuildPreview()">
                                <?php foreach (($sessions ?? []) as $s): ?>
                                    <option value="<?php echo $s->id; ?>" <?php echo (!empty($s->is_current) ? 'selected' : ''); ?>>
                                        <?php echo html_escape($s->session_name . (!empty($s->is_current) ? ' (Active)' : '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label" style="display:flex; justify-content:space-between; align-items:center;">
                                <span>To Next Session</span>
                                <a href="<?php echo site_url('institution/sessions'); ?>" style="font-size:11px; font-weight:700; color:#2563eb; text-decoration:none;"><i class="fa-solid fa-plus"></i> Create New Session</a>
                            </label>
                            <select name="to_session_id" id="wizToSession" class="form-control-custom">
                                <?php foreach (($sessions ?? []) as $s): ?>
                                    <option value="<?php echo $s->id; ?>"><?php echo html_escape((string)$s->session_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div id="sameSessionWarn" style="display:none; color:#dc2626; font-size:11px; font-weight:700; margin-top:4px;"><i class="fa-solid fa-triangle-exclamation"></i> From ও To session একই হতে পারবে না! পরের session তৈরি বা বাছুন।</div>
                        </div>
                        <div>
                            <label class="form-label">New Roll Assignment</label>
                            <select name="roll_mode" id="wizRollMode" class="form-control-custom" onchange="wizBuildPreview()">
                                <option value="keep_roll">Keep Previous Roll</option>
                                <option value="merit">By Merit (Exam Marks High → Low)</option>
                            </select>
                        </div>
                        <div style="display:flex; align-items:flex-end; padding-bottom:10px;">
                            <label style="display:inline-flex; align-items:center; gap:8px; font-size:12.5px; font-weight:700; color:#0f172a; cursor:pointer;">
                                <input type="checkbox" name="carry_fee_category" value="1" checked>
                                Carry Fee Category (Discounts)
                            </label>
                        </div>
                    </div>

                    <!-- Step 2: Class Progression Chain + Auto Section Mapping -->
                    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; margin-bottom:16px;">
                        <div style="padding:12px 16px; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-size:13px; font-weight:800; color:#0f172a;">
                            <i class="fa-solid fa-route" style="color:#f59e0b;"></i> Class Progression Chain &amp; Section Mapping (Auto-Filled)
                        </div>
                        <div class="table-responsive">
                            <table class="promotion-table">
                                <thead>
                                    <tr>
                                        <th>From Class</th>
                                        <th style="width:80px; text-align:center;">Students</th>
                                        <th style="width:40px;"></th>
                                        <th>To Target Class / Alumni</th>
                                        <th>Section Mapping (A → A, B → B)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $cls_list = $classes ?? [];
                                        $cls_total = count($cls_list);
                                        $sec_by_class = array();
                                        foreach (($sections ?? []) as $sc) {
                                            $sec_by_class[intval($sc->class_id)][] = $sc;
                                        }
                                        foreach ($cls_list as $ci => $c):
                                            $std_cnt = intval($class_student_counts[$c->id] ?? 0);
                                            $default_target = ($ci + 1 < $cls_total) ? strval($cls_list[$ci + 1]->id) : 'ALUMNI';
                                            $src_secs = $sec_by_class[intval($c->id)] ?? [];
                                    ?>
                                    <tr>
                                        <td><strong><?php echo html_escape($c->name); ?></strong></td>
                                        <td style="text-align:center;"><span class="student-count-badge" style="padding:2px 9px; font-size:12px;"><?php echo $std_cnt; ?></span></td>
                                        <td style="text-align:center; color:#f59e0b;"><i class="fa-solid fa-arrow-right"></i></td>
                                        <td>
                                            <select name="to_class_map[<?php echo $c->id; ?>]" class="form-control-custom wiz-to-class" data-from="<?php echo $c->id; ?>" style="height:36px; font-size:12.5px;" onchange="wizRenderSectionMaps(this); wizBuildPreview();">
                                                <option value="SKIP">-- Skip Class --</option>
                                                <?php foreach ($cls_list as $tc): ?>
                                                    <option value="<?php echo $tc->id; ?>" <?php echo ($default_target === strval($tc->id)) ? 'selected' : ''; ?>><?php echo html_escape($tc->name); ?></option>
                                                <?php endforeach; ?>
                                                <option value="ALUMNI" <?php echo ($default_target === 'ALUMNI') ? 'selected' : ''; ?>>🎓 Graduate → Auto Alumni</option>
                                            </select>
                                        </td>
                                        <td>
                                            <div id="wizSecMap_<?php echo $c->id; ?>" style="display:flex; flex-wrap:wrap; gap:6px; font-size:11.5px;"></div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                        <button type="button" class="btn-execute-promotion" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);" onclick="wizBuildPreview(true)">
                            <i class="fa-solid fa-eye"></i> Preview All Students &amp; Exceptions
                        </button>
                        <div style="font-size:12.5px; color:#475569; font-weight:700;" id="wizSummaryBadge">Click "Preview" to inspect exact class, section, roll &amp; alumni changes before confirming.</div>
                    </div>

                    <!-- Step 3: Live Preview & Repeaters/Exceptions -->
                    <div id="wizPreviewWrap" style="display:none; background:#fff; border:1.5px solid #bfdbfe; border-radius:12px; overflow:hidden;">
                        <div style="padding:12px 16px; background:#eff6ff; border-bottom:1px solid #bfdbfe; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                            <div style="font-size:13px; font-weight:800; color:#1e3a8a;">
                                <i class="fa-solid fa-users-viewfinder"></i> Promotion Preview — Uncheck / Mark "Repeat" to exclude any student
                            </div>
                            <input type="text" id="wizPreviewSearch" class="search-input" style="width:220px; padding:6px 10px;" placeholder="Filter student name/roll..." oninput="wizFilterPreview()">
                        </div>
                        <div class="table-responsive" style="max-height:360px; overflow-y:auto;">
                            <table class="promotion-table">
                                <thead>
                                    <tr>
                                        <th style="width:90px;">Repeat?</th>
                                        <th>Student</th>
                                        <th>Current (Class / Sec / Roll)</th>
                                        <th>Destination (Class / Sec / New Roll)</th>
                                        <th>Fee Category</th>
                                        <th>Marks</th>
                                    </tr>
                                </thead>
                                <tbody id="wizPreviewBody"></tbody>
                            </table>
                        </div>
                        <div style="padding:14px 18px; background:#f8fafc; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                            <div style="font-size:12.5px; color:#334155; font-weight:700;" id="wizConfirmSummary"></div>
                            <button type="submit" class="btn-execute-promotion" onclick="return confirm('Confirm whole-school bulk promotion? A full snapshot will be saved so you can Undo if needed.');">
                                <i class="fa-solid fa-check-double"></i> Confirm &amp; Promote School
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Single-Class Promotion Setup Panel -->
            <div class="process-card">
                <div class="process-header">
                    <h3 class="process-title">
                        <i class="fa-solid fa-bolt" style="color: #f59e0b;"></i>
                        Batch Student Promotion Setup
                    </h3>
                    <span style="font-size: 12px; color: var(--text-muted); background: #f8fafc; padding: 4px 10px; border-radius: 6px; border: 1px solid #e2e8f0; font-weight: 700;">
                        Year-End Transition
                    </span>
                </div>

                <form action="<?php echo site_url('institution/academic_promotion'); ?>" method="POST" onsubmit="return confirm('Confirm batch student promotion? This will record the transition from origin class to destination class.');">
                    <input type="hidden" name="action" value="execute_promotion">

                    <div class="transfer-grid">
                        <!-- Origin Box -->
                        <div class="transfer-box transfer-origin">
                            <h4 class="transfer-box-title origin-title">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                Current Academic Origin (From)
                            </h4>
                            <div style="margin-bottom: 14px;">
                                <label class="form-label">Current Academic Session *</label>
                                <select name="from_session_id" class="form-control-custom" required>
                                    <?php if (!empty($sessions)): ?>
                                        <?php foreach ($sessions as $s): ?>
                                            <option value="<?php echo $s->id; ?>" <?php echo (!empty($s->is_current) ? 'selected' : ''); ?>>
                                                <?php echo html_escape($s->session_name . (!empty($s->is_current) ? ' (Active)' : '')); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Promoting From Class *</label>
                                <select name="from_class_id" id="selFromClass" class="form-control-custom" required onchange="onOriginClassChange(this)">
                                    <option value="">-- Choose Origin Class --</option>
                                    <?php if (!empty($classes)): ?>
                                        <?php foreach ($classes as $c): ?>
                                            <?php $std_cnt = isset($class_student_counts[$c->id]) ? $class_student_counts[$c->id] : 0; ?>
                                            <option value="<?php echo $c->id; ?>" data-count="<?php echo $std_cnt; ?>">
                                                <?php echo html_escape((string)($c->name ?? '')); ?> (<?php echo $std_cnt; ?> Enrolled Students)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Divider Arrow -->
                        <div class="transfer-divider">
                            <i class="fa-solid fa-arrow-right"></i>
                        </div>

                        <!-- Destination Box -->
                        <div class="transfer-box transfer-dest">
                            <h4 class="transfer-box-title dest-title">
                                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                                Target Academic Destination (To)
                            </h4>
                            <div style="margin-bottom: 14px;">
                                <label class="form-label">Next Academic Session *</label>
                                <select name="to_session_id" class="form-control-custom" required>
                                    <?php if (!empty($sessions)): ?>
                                        <?php foreach ($sessions as $s): ?>
                                            <option value="<?php echo $s->id; ?>">
                                                <?php echo html_escape((string)($s->session_name ?? '')); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Promoting To Class *</label>
                                <select name="to_class_id" class="form-control-custom" required>
                                    <option value="">-- Choose Target Class --</option>
                                    <?php if (!empty($classes)): ?>
                                        <?php foreach ($classes as $c): ?>
                                            <option value="<?php echo $c->id; ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px 20px;">
                        <div>
                            <label class="form-label">Total Number of Eligible Students</label>
                            <input type="number" name="total_students" id="inputTotalStudents" class="form-control-custom" style="width: 220px; font-weight: 700; color: #d97706;" value="0" min="1" required>
                            <div style="font-size: 11.5px; color: #64748b; margin-top: 4px;">Auto-calculated from enrolled student records in origin class</div>
                        </div>
                        <div>
                            <button type="submit" class="btn-execute-promotion">
                                <i class="fa-solid fa-angles-up"></i> Process Student Batch Promotion
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Promotion Logs Card -->
            <div class="content-card">
                <div class="content-card-header">
                    <div class="card-title-group">
                        <h3>
                            <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                            Historical Promotion Batch Logs
                        </h3>
                        <p>Complete audit log of completed student promotion batches and session migrations</p>
                    </div>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="promotionSearchInput" class="search-input" placeholder="Search batch, class, session..." onkeyup="filterPromotions()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="promotion-table" id="promotionTable">
                        <thead>
                            <tr>
                                <th style="width: 50px; text-align: center;">#</th>
                                <th>Source (From Session & Class)</th>
                                <th style="text-align: center; width: 60px;">Transfer</th>
                                <th>Target (To Session & Class)</th>
                                <th style="text-align: center;">Promoted Students</th>
                                <th style="text-align: right;">Executed / Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($promotions)): ?>
                                <?php foreach ($promotions as $idx => $p):
                                    $is_undone = !empty($p->is_undone);
                                    $is_alumni_batch = (intval($p->to_class_id) === 0 || !empty($p->alumni_count));
                                ?>
                                    <tr class="promotion-row-item" style="<?php echo $is_undone ? 'opacity:0.55;' : ''; ?>">
                                        <td style="text-align: center; color: #94a3b8; font-weight: 700;">
                                            <?php echo $idx + 1; ?>
                                            <?php if (!empty($p->batch_code)): ?>
                                                <div style="font-size:9.5px; font-family:monospace; color:#64748b;"><?php echo html_escape($p->batch_code); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="flow-pill-from">
                                                <i class="fa-solid fa-school"></i>
                                                <span><?php echo html_escape($p->from_class_name ?: 'Unknown'); ?></span>
                                                <span style="font-size: 11.5px; opacity: 0.75; font-weight: 600;">(<?php echo html_escape($p->from_session_name ?: 'N/A'); ?>)</span>
                                            </span>
                                        </td>
                                        <td style="text-align: center; color: #f59e0b; font-size: 16px;">
                                            <i class="fa-solid fa-arrow-right-long"></i>
                                        </td>
                                        <td>
                                            <span class="flow-pill-to" style="<?php echo ($is_alumni_batch && intval($p->to_class_id) === 0) ? 'background:#ede9fe; color:#6d28d9; border-color:#ddd6fe;' : ''; ?>">
                                                <i class="fa-solid fa-graduation-cap"></i>
                                                <span><?php echo (intval($p->to_class_id) === 0) ? 'Alumni (Graduated)' : html_escape($p->to_class_name ?: 'Unknown'); ?></span>
                                                <?php if (intval($p->to_class_id) > 0): ?>
                                                    <span style="font-size: 11.5px; opacity: 0.75; font-weight: 600;">(<?php echo html_escape($p->to_session_name ?: 'N/A'); ?>)</span>
                                                <?php endif; ?>
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="student-count-badge">
                                                <i class="fa-solid fa-user-graduate"></i>
                                                <?php echo number_format(floatval($p->total_students ?? 0)); ?> Students
                                            </span>
                                            <?php if (!empty($p->excluded_count)): ?>
                                                <div style="font-size:10.5px; color:#b45309; margin-top:2px;"><?php echo intval($p->excluded_count); ?> repeated/excluded</div>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right; color: #64748b; font-size: 12.5px;">
                                            <div><i class="fa-regular fa-clock" style="margin-right: 4px;"></i><?php echo !empty($p->promoted_at) ? date('M d, Y h:i A', strtotime($p->promoted_at)) : 'N/A'; ?></div>
                                            <?php if ($is_undone): ?>
                                                <span style="display:inline-block; margin-top:4px; background:#fee2e2; color:#991b1b; font-size:10.5px; font-weight:800; padding:2px 8px; border-radius:10px;">Undone</span>
                                            <?php else: ?>
                                                <form method="POST" action="<?php echo site_url('institution/academic_promotion'); ?>" style="display:inline; margin-top:4px;" onsubmit="return confirm('Undo this promotion batch? All students in this batch will return to their previous class, section, roll and status.');">
                                                    <input type="hidden" name="action" value="undo_batch">
                                                    <input type="hidden" name="batch_code" value="<?php echo html_escape((string)($p->batch_code ?? '')); ?>">
                                                    <input type="hidden" name="promotion_id" value="<?php echo $p->id; ?>">
                                                    <button type="submit" style="margin-top:4px; background:#fff; color:#dc2626; border:1px solid #fecaca; border-radius:6px; padding:3px 9px; font-size:11px; font-weight:700; cursor:pointer;">
                                                        <i class="fa-solid fa-rotate-left"></i> Undo Batch
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <i class="fa-solid fa-clipboard-check"></i>
                                            </div>
                                            <h4 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">No Promotion Logs Recorded</h4>
                                            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px 0;">Execute your first student cohort promotion batch using the setup tool above.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <?php $this->load->view('institution/includes/footer'); ?>

    <script>
        const WIZ_CLASSES = <?php echo json_encode(array_map(function($c){ return array('id'=>intval($c->id),'name'=>$c->name); }, $classes ?? []), JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
        const WIZ_SECTIONS = <?php echo json_encode(array_map(function($s){ return array('id'=>intval($s->id),'class_id'=>intval($s->class_id),'name'=>$s->name); }, $sections ?? []), JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
        const WIZ_STUDENTS = <?php echo json_encode($wizard_students ?? [], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
        const WIZ_EXCLUDED = new Set();

        function wizEsc(s) {
            return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }
        function wizClassName(id) {
            const c = WIZ_CLASSES.find(x => x.id === parseInt(id, 10));
            return c ? c.name : '';
        }
        function wizSecName(id) {
            const s = WIZ_SECTIONS.find(x => x.id === parseInt(id, 10));
            return s ? s.name : '';
        }
        function wizSecsForClass(cid) {
            return WIZ_SECTIONS.filter(s => s.class_id === parseInt(cid, 10));
        }

        function wizRenderSectionMaps(sel) {
            const fromCid = parseInt(sel.dataset.from, 10);
            const toVal = sel.value;
            const wrap = document.getElementById('wizSecMap_' + fromCid);
            if (!wrap) return;
            if (toVal === 'ALUMNI') {
                wrap.innerHTML = '<span style="background:#ede9fe; color:#6d28d9; padding:3px 8px; border-radius:6px; font-weight:700;">Auto Alumni Record</span>';
                return;
            }
            if (toVal === 'SKIP' || !toVal) {
                wrap.innerHTML = '<span style="color:#94a3b8;">Skipped</span>';
                return;
            }
            const srcSecs = wizSecsForClass(fromCid);
            const dstSecs = wizSecsForClass(parseInt(toVal, 10));
            if (!srcSecs.length || !dstSecs.length) {
                wrap.innerHTML = '<span style="color:#64748b;">Default / 1st Section</span>';
                return;
            }
            wrap.innerHTML = srcSecs.map(ss => {
                const autoMatch = dstSecs.find(ds => ds.name.trim().toLowerCase() === ss.name.trim().toLowerCase()) || dstSecs[0];
                const opts = dstSecs.map(ds => `<option value="${ds.id}" ${ds.id === autoMatch.id ? 'selected' : ''}>${wizEsc(ds.name)}</option>`).join('');
                return `<span style="display:inline-flex; align-items:center; gap:4px; background:#f8fafc; border:1px solid #cbd5e1; border-radius:6px; padding:2px 6px;">
                    <strong>${wizEsc(ss.name)}</strong> → <select name="section_map[${ss.id}]" data-src="${ss.id}" class="wiz-sec-sel" style="border:none; background:transparent; font-size:11.5px; font-weight:700; color:#1d4ed8;" onchange="wizBuildPreview()">${opts}</select>
                </span>`;
            }).join('');
        }

        function wizToggleExclude(sid, checked) {
            if (checked) WIZ_EXCLUDED.add(sid);
            else WIZ_EXCLUDED.delete(sid);
            wizUpdateCounts();
        }

        function wizUpdateCounts() {
            const totalRows = document.querySelectorAll('#wizPreviewBody tr').length;
            let excl = 0;
            document.querySelectorAll('.wiz-excl-chk:checked').forEach(() => excl++);
            const promo = Math.max(0, totalRows - excl);
            document.getElementById('wizConfirmSummary').innerHTML = `Promoting: <strong style="color:#059669;">${promo}</strong> | Repeaters Excluded: <strong style="color:#b45309;">${excl}</strong>`;
        }

        function wizBuildPreview(showWrap) {
            const rollMode = document.getElementById('wizRollMode').value;
            const fromSess = parseInt(document.getElementById('wizFromSession').value || 0, 10);
            const classMap = {};
            document.querySelectorAll('.wiz-to-class').forEach(s => classMap[parseInt(s.dataset.from, 10)] = s.value);
            const secMap = {};
            document.querySelectorAll('.wiz-sec-sel').forEach(s => secMap[parseInt(s.dataset.src, 10)] = parseInt(s.value, 10));

            let rowsHtml = '';
            let totPromo = 0, totAlumni = 0, totExcl = 0;

            Object.keys(classMap).forEach(fcKey => {
                const fc = parseInt(fcKey, 10);
                const tv = classMap[fc];
                if (!tv || tv === 'SKIP') return;
                const isAl = (tv === 'ALUMNI');
                const tc = isAl ? 0 : parseInt(tv, 10);
                const dstSecs = isAl ? [] : wizSecsForClass(tc);

                let list = WIZ_STUDENTS.filter(st => st.class_id === fc && (!fromSess || !st.session_id || st.session_id === fromSess));
                if (!list.length) return;

                // Group by target section
                const groups = {};
                list.forEach(st => {
                    const ns = isAl ? 0 : (secMap[st.section_id] || (dstSecs[0] ? dstSecs[0].id : 0));
                    if (!groups[ns]) groups[ns] = [];
                    groups[ns].push(st);
                });

                Object.keys(groups).forEach(gk => {
                    const glist = groups[gk];
                    glist.sort((a, b) => {
                        if (rollMode === 'merit' && a.total_marks !== b.total_marks) return b.total_marks - a.total_marks;
                        const ra = parseInt(a.roll_no, 10) || 999999;
                        const rb = parseInt(b.roll_no, 10) || 999999;
                        return ra - rb;
                    });
                    let seq = 1;
                    glist.forEach(st => {
                        const isEx = WIZ_EXCLUDED.has(st.id);
                        const newRoll = (rollMode === 'merit' || !st.roll_no) ? seq : st.roll_no;
                        if (!isEx) {
                            seq++;
                            if (isAl) totAlumni++;
                            else totPromo++;
                        } else {
                            totExcl++;
                        }
                        const dstLabel = isAl
                            ? '<span style="color:#6d28d9; font-weight:800;">🎓 Auto Alumni</span>'
                            : `<strong style="color:#059669;">${wizEsc(wizClassName(tc))}</strong>${gk !== '0' ? ' / ' + wizEsc(wizSecName(gk)) : ''} / Roll <strong>#${wizEsc(newRoll)}</strong>`;
                        rowsHtml += `<tr class="wiz-prev-row">
                            <td><label style="cursor:pointer; font-size:12px; font-weight:700; color:#b45309;"><input type="checkbox" name="exclude_ids[]" value="${st.id}" class="wiz-excl-chk" ${isEx ? 'checked' : ''} onchange="wizToggleExclude(${st.id}, this.checked)"> Repeat</label></td>
                            <td><strong>${wizEsc(st.name)}</strong></td>
                            <td style="font-size:12px;">${wizEsc(wizClassName(st.class_id))}${st.section_id ? ' / ' + wizEsc(wizSecName(st.section_id)) : ''} / #${wizEsc(st.roll_no || '-')}</td>
                            <td style="font-size:12px;">${dstLabel}</td>
                            <td style="font-size:11.5px; color:#475569;">${wizEsc(st.category_name || 'Standard')}</td>
                            <td style="font-size:12px; font-weight:700;">${st.total_marks ? Number(st.total_marks).toFixed(1) : '-'}</td>
                        </tr>`;
                    });
                });
            });

            document.getElementById('wizPreviewBody').innerHTML = rowsHtml || '<tr><td colspan="6" style="text-align:center; padding:18px; color:#64748b;">No eligible students found for the selected session and class mappings.</td></tr>';
            document.getElementById('wizSummaryBadge').innerHTML = `Ready: <strong style="color:#059669;">${totPromo}</strong> Promote | <strong style="color:#6d28d9;">${totAlumni}</strong> Auto-Alumni | <strong style="color:#b45309;">${totExcl}</strong> Repeaters`;
            wizUpdateCounts();
            if (showWrap) document.getElementById('wizPreviewWrap').style.display = 'block';
        }

        function wizFilterPreview() {
            const q = (document.getElementById('wizPreviewSearch').value || '').toLowerCase();
            document.querySelectorAll('#wizPreviewBody .wiz-prev-row').forEach(tr => {
                tr.style.display = tr.innerText.toLowerCase().includes(q) ? '' : 'none';
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.wiz-to-class').forEach(sel => wizRenderSectionMaps(sel));
            wizBuildPreview(false);
        });

        // Auto-fill student count based on selected origin class
        function onOriginClassChange(selectEl) {
            const selectedOpt = selectEl.options[selectEl.selectedIndex];
            const count = selectedOpt ? (parseInt(selectedOpt.getAttribute('data-count')) || 0) : 0;
            const inputTotal = document.getElementById('inputTotalStudents');
            if (inputTotal) {
                inputTotal.value = count;
            }
        }

        // Client-side search for promotion history
        function filterPromotions() {
            const query = document.getElementById('promotionSearchInput').value.toLowerCase().trim();
            const rows = document.querySelectorAll('#promotionTable tbody tr.promotion-row-item');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
