<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Position Generate - Online Exam', 'institution' => $institution)); ?>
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

        .btn-generate {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-generate:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.4);
            color: #ffffff;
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

        /* KPI Metric Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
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
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 3px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Filter Controls Panel */
        .filter-panel {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 20px 24px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-card);
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 16px;
            align-items: flex-end;
        }

        @media (max-width: 640px) {
            .filter-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--text-heading);
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
            background: #ffffff;
        }

        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-filter {
            background: linear-gradient(135deg, #f59e0b, #d97706);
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
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
        }

        .btn-filter:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }

        /* Content Card / Table */
        .card-main {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 28px;
        }

        .card-header-bar {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            background: #ffffff;
        }

        .card-header-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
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

        .search-box-input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .search-box-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.12);
        }

        /* Custom Table Styling */
        .table-responsive {
            overflow-x: auto;
        }

        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .custom-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-soft);
            text-align: left;
            white-space: nowrap;
        }

        .custom-table td {
            padding: 16px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-body);
            font-size: 13.5px;
            vertical-align: middle;
        }

        .custom-table tr:hover td {
            background: #fafaf9;
        }

        .custom-table tr:last-child td {
            border-bottom: none;
        }

        /* Rank Badges */
        .rank-badge {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 13px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }
        .rank-1 { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #b45309; border: 2px solid #f59e0b; }
        .rank-2 { background: linear-gradient(135deg, #f1f5f9, #e2e8f0); color: #475569; border: 2px solid #cbd5e1; }
        .rank-3 { background: linear-gradient(135deg, #ffedd5, #fed7aa); color: #c2410c; border: 2px solid #fb923c; }
        .rank-other { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }

        /* Student Identity Profile */
        .student-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #b45309;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 13px;
            flex-shrink: 0;
            border: 1px solid #fcd34d;
        }

        .student-name {
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.3;
        }

        .student-roll {
            font-size: 11.5px;
            font-weight: 700;
            color: #3b82f6;
            margin-top: 2px;
        }

        .marks-val {
            font-size: 15px;
            font-weight: 800;
            color: var(--brand-dark);
        }

        .percentage-badge {
            font-weight: 800;
            color: #15803d;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
            display: inline-block;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 14px;
            opacity: 0.4;
            color: #f59e0b;
        }

        .empty-state h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0 0 6px 0;
        }

        .empty-state p {
            font-size: 13.5px;
            margin: 0;
        }

        @media print {
            .page-header-wrap .header-actions,
            .filter-panel,
            .search-box-wrap,
            .sidebar,
            header {
                display: none !important;
            }
            .card-main {
                box-shadow: none !important;
                border: 1px solid #ccc !important;
            }
            body {
                background: #ffffff !important;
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
            
            <!-- Notification Alert -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 18px; border-radius: var(--radius-md); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span style="font-weight: 600;"><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 18px; border-radius: var(--radius-md); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                    <span style="font-weight: 600;"><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-trophy text-amber-500"></i>
                        Merit Position Generator
                    </h1>
                    <p class="page-subtitle">Calculate student merit rankings, assign merit positions and print standing list for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong></p>
                </div>
                <div class="header-actions">
                    <?php if (!empty($positions)): ?>
                        <form method="POST" action="<?php echo site_url('institution/online_position_generate'); ?>" style="display:inline; margin:0;" onsubmit="return confirm('Clear ALL online exam position/result records? This cannot be undone.');">
                            <input type="hidden" name="action" value="clear_results">
                            <button type="submit" class="btn-action-outline" style="background:#fef2f2; color:#dc2626; border-color:#fecaca;">
                                <i class="fa-solid fa-trash-can"></i> Clear Results
                            </button>
                        </form>
                    <?php endif; ?>
                    <button type="button" onclick="window.print()" class="btn-action-outline">
                        <i class="fa-solid fa-print"></i> Print Standings
                    </button>
                    <?php if (!empty($exam_id)): ?>
                        <form method="POST" action="<?php echo site_url('institution/online_position_generate'); ?>" style="margin: 0;">
                            <input type="hidden" name="action" value="generate">
                            <input type="hidden" name="exam_id" value="<?php echo htmlspecialchars($exam_id); ?>">
                            <button type="submit" class="btn-generate">
                                <i class="fa-solid fa-calculator"></i> Re-Calculate Merit Positions
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- KPI Metric Summary Cards -->
            <?php 
                $total_students_ranked = count($positions);
                $top_score = 0;
                $total_marks_accum = 0;

                foreach ($positions as $p) {
                    $score = floatval($p->obtained_marks);
                    if ($score > $top_score) $top_score = $score;
                    $total_marks_accum += $score;
                }
                $avg_score = $total_students_ranked > 0 ? round($total_marks_accum / $total_students_ranked, 1) : 0;
            ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-trophy"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $total_students_ranked; ?></div>
                        <div class="stat-label">Students Ranked</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-crown"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $top_score; ?></div>
                        <div class="stat-label">Highest Score</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $avg_score; ?></div>
                        <div class="stat-label">Class Average Score</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo !empty($positions[0]->class_name) ? htmlspecialchars($positions[0]->class_name) : 'All Classes'; ?></div>
                        <div class="stat-label">Academic Group</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form method="GET" action="<?php echo site_url('institution/online_position_generate'); ?>">
                    <div class="filter-grid">
                        <div>
                            <label class="form-label"><i class="fa-solid fa-laptop-code text-amber-500 mr-1"></i> Select Online Exam *</label>
                            <select name="exam_id" class="form-control" required onchange="this.form.submit()">
                                <option value="">-- Choose Online Exam --</option>
                                <?php foreach ($exams as $ex): ?>
                                    <option value="<?php echo $ex->id; ?>" <?php echo ($exam_id == $ex->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($ex->title . ' (' . date('d M, Y', strtotime($ex->exam_date)) . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <button type="submit" class="btn-filter">
                                <i class="fa-solid fa-list-ol"></i> View Standings
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Position Standings Table Card -->
            <div class="card-main">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-medal text-amber-500"></i>
                        Merit Position Standings
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                            <?php echo count($positions); ?> Ranked Candidates
                        </span>
                    </h2>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="positionSearchInput" class="search-box-input" placeholder="Search student name, roll..." onkeyup="filterPositionTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table" id="positionTable">
                        <thead>
                            <tr>
                                <th>Merit Rank</th>
                                <th>Student Information</th>
                                <th>Class</th>
                                <th>Correct / Total</th>
                                <th>Obtained Marks</th>
                                <th>Percentage</th>
                                <th>Performance Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($positions)): ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-trophy"></i>
                                            <h4>No Position Records Found</h4>
                                            <p>Please select an online exam above to view or calculate merit ranking positions.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($positions as $p): ?>
                                    <?php 
                                        $full_name = trim(($p->first_name ?? '') . ' ' . ($p->last_name ?? ''));
                                        if (empty($full_name)) {
                                            $full_name = !empty($p->student_name) ? $p->student_name : 'Student #' . $p->student_id;
                                        }
                                        $initials = strtoupper(substr($full_name, 0, 1));
                                    ?>
                                    <tr>
                                        <td>
                                            <?php 
                                            $pos = $p->position;
                                            $badge_cls = 'rank-other';
                                            if ($pos == 1) $badge_cls = 'rank-1';
                                            elseif ($pos == 2) $badge_cls = 'rank-2';
                                            elseif ($pos == 3) $badge_cls = 'rank-3';
                                            ?>
                                            <span class="rank-badge <?php echo $badge_cls; ?>">
                                                <?php echo $pos; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="student-cell">
                                                <div class="student-avatar"><?php echo $initials; ?></div>
                                                <div>
                                                    <div class="student-name"><?php echo htmlspecialchars($full_name); ?></div>
                                                    <div class="student-roll">Roll No: #<?php echo htmlspecialchars($p->roll_no ?? 'N/A'); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: #1e293b;"><?php echo htmlspecialchars($p->class_name ?? 'Class #' . $p->class_id); ?></div>
                                        </td>
                                        <td>
                                            <span style="font-weight: 700; color: #0284c7; background: #e0f2fe; padding: 4px 10px; border-radius: 6px; font-size: 12px;">
                                                <?php echo $p->correct_answers; ?> / <?php echo $p->total_questions; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="marks-val">
                                                <?php echo number_format(floatval($p->obtained_marks ?? 0), 1); ?> <span style="font-size: 11.5px; font-weight: 600; color: #94a3b8;">/ <?php echo number_format(floatval($p->total_marks ?? 0), 0); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="percentage-badge">
                                                <?php echo number_format(floatval($p->percentage ?? 0), 1); ?>%
                                            </span>
                                        </td>
                                        <td>
                                            <span style="font-size: 12.5px; color: #64748b; font-style: italic;">
                                                <?php echo htmlspecialchars($p->remarks ?? 'Evaluated'); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <script>
        function filterPositionTable() {
            var input = document.getElementById("positionSearchInput");
            var filter = input.value.toLowerCase();
            var table = document.getElementById("positionTable");
            var trs = table.getElementsByTagName("tr");

            for (var i = 1; i < trs.length; i++) {
                var row = trs[i];
                var text = row.textContent || row.innerText;
                if (text.toLowerCase().indexOf(filter) > -1) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            }
        }
    </script>
</body>
</html>
