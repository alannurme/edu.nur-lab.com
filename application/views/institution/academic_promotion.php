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

            <!-- Promotion Setup Panel -->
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
                                <th style="text-align: right;">Executed Timestamp</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($promotions)): ?>
                                <?php foreach ($promotions as $idx => $p): ?>
                                    <tr class="promotion-row-item">
                                        <td style="text-align: center; color: #94a3b8; font-weight: 700;">
                                            <?php echo $idx + 1; ?>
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
                                            <span class="flow-pill-to">
                                                <i class="fa-solid fa-graduation-cap"></i>
                                                <span><?php echo html_escape($p->to_class_name ?: 'Unknown'); ?></span>
                                                <span style="font-size: 11.5px; opacity: 0.75; font-weight: 600;">(<?php echo html_escape($p->to_session_name ?: 'N/A'); ?>)</span>
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="student-count-badge">
                                                <i class="fa-solid fa-user-graduate"></i>
                                                <?php echo number_format(floatval($p->total_students ?? 0)); ?> Students
                                            </span>
                                        </td>
                                        <td style="text-align: right; color: #64748b; font-size: 13px;">
                                            <i class="fa-regular fa-clock" style="margin-right: 4px;"></i>
                                            <?php echo !empty($p->promoted_at) ? date('M d, Y h:i A', strtotime($p->promoted_at)) : 'N/A'; ?>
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
