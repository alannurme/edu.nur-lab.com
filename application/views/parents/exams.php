<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('parents/includes/head', array('page_title' => 'Child Exams & Results', 'institution' => $institution)); ?>
    <style>
        .child-switcher-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 22px;
            background: #ffffff;
            border: 1px solid var(--border-color);
            padding: 12px 16px;
            border-radius: 14px;
        }
        .child-pill {
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }
        .child-pill:hover, .child-pill.active {
            background: #f0f9ff;
            border-color: #0284c7;
            color: #0284c7;
        }
        .custom-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }
        .custom-table th {
            background: #f8fafc;
            padding: 12px 16px;
            font-weight: 700;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }
        .custom-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
        }
        .grade-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            font-weight: 800;
            font-size: 12px;
            text-align: center;
            min-width: 32px;
        }
        .grade-aplus { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .grade-a { background: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .grade-b { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
        .grade-c { background: #ffedd5; color: #c2410c; border: 1px solid #fed7aa; }
        .grade-f { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        .summary-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .summary-icon-box {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .tab-btn {
            padding: 10px 18px;
            border: none;
            background: none;
            font-size: 14px;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }
        .tab-btn.active {
            color: #0284c7;
            border-bottom-color: #0284c7;
        }
    </style>
</head>
<body>

    <?php $this->load->view('parents/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('parents/includes/header'); ?>

        <main class="content-container">

            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 22px;">
                <div>
                    <h2 style="font-size: 20px; font-weight: 800; color: #0f172a;">
                        Examination Results: <?php echo htmlspecialchars($selected_child ? (trim(($selected_child->first_name ?? '') . ' ' . ($selected_child->last_name ?? '')) ?: $selected_child->admission_no) : 'Child'); ?>
                    </h2>
                    <p style="font-size: 13px; color: #64748b;">
                        Marksheets and examination schedules for <?php echo htmlspecialchars($child_class->name ?? 'Student Class'); ?>
                    </p>
                </div>

                <?php if (!empty($exams)): ?>
                    <form method="GET" action="<?php echo site_url('parents/exams'); ?>" style="display: flex; align-items: center; gap: 8px;">
                        <label for="examSelect" style="font-size: 13px; font-weight: 700; color: #475569;">Select Exam:</label>
                        <select name="exam_id" id="examSelect" onchange="this.form.submit()" style="padding: 8px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-weight: 700; font-size: 13px; color: #0f172a; background: #fff; outline: none; cursor: pointer;">
                            <?php foreach ($exams as $ex): ?>
                                <option value="<?php echo $ex->id; ?>" <?php echo ($selected_exam_id == $ex->id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars((string)($ex->name ?? '')); ?> (<?php echo htmlspecialchars($ex->term ?? 'Regular'); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                <?php endif; ?>
            </div>

            <?php if (!empty($children) && count($children) > 1): ?>
                <div class="child-switcher-bar">
                    <span style="font-size: 13px; font-weight: 800; color: #475569; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-children" style="color: #0284c7;"></i> Select Child:
                    </span>
                    <?php foreach ($children as $c): ?>
                        <a href="<?php echo site_url('parents/select_child/' . $c->id); ?>" class="child-pill <?php echo ($selected_child && $selected_child->id == $c->id) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-user-graduate"></i>
                            <span><?php echo htmlspecialchars(trim(($c->first_name ?? '') . ' ' . ($c->last_name ?? '')) ?: $c->admission_no); ?></span>
                            <small style="opacity: 0.7;">(Roll: <?php echo htmlspecialchars($c->roll_no ?? 'N/A'); ?>)</small>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php
                $total_obtained = 0;
                $total_full = 0;
                $gpa_sum = 0;
                $marks_count = count($marks ?? []);
                $has_fail = false;

                foreach (($marks ?? []) as $m) {
                    $total_obtained += floatval($m->obtained_marks);
                    $full_m = !empty($m->full_marks) ? floatval($m->full_marks) : 100;
                    $total_full += $full_m;
                    $gpa_sum += floatval($m->gpa);
                    if (strtoupper(trim($m->grade ?? '')) === 'F' || (!empty($m->pass_marks) && floatval($m->obtained_marks) < floatval($m->pass_marks))) {
                        $has_fail = true;
                    }
                }
                $avg_pct = ($total_full > 0) ? round(($total_obtained / $total_full) * 100, 1) : 0;
                $avg_gpa = ($marks_count > 0) ? round($gpa_sum / $marks_count, 2) : 0.00;
            ?>

            <?php if (!empty($marks)): ?>
                <!-- Score Summary Grid -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px;">
                    <div class="summary-card">
                        <div class="summary-icon-box" style="background: #f0f9ff; color: #0284c7;">
                            <i class="fa-solid fa-calculator"></i>
                        </div>
                        <div>
                            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b;">Total Marks</div>
                            <div style="font-size: 19px; font-weight: 800; color: #0f172a;"><?php echo $total_obtained; ?> <span style="font-size: 13px; font-weight: 600; color: #94a3b8;">/ <?php echo $total_full; ?></span></div>
                        </div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-icon-box" style="background: #fdf4ff; color: #9333ea;">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <div>
                            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b;">Average Score</div>
                            <div style="font-size: 19px; font-weight: 800; color: #0f172a;"><?php echo $avg_pct; ?>%</div>
                        </div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-icon-box" style="background: #f0fdf4; color: #16a34a;">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <div>
                            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b;">Overall GPA</div>
                            <div style="font-size: 19px; font-weight: 800; color: #0f172a;"><?php echo number_format($avg_gpa, 2); ?> <span style="font-size: 12px; font-weight: 600; color: #94a3b8;">/ 5.00</span></div>
                        </div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-icon-box" style="<?php echo $has_fail ? 'background: #fee2e2; color: #dc2626;' : 'background: #dcfce7; color: #15803d;'; ?>">
                            <i class="fa-solid <?php echo $has_fail ? 'fa-triangle-exclamation' : 'fa-circle-check'; ?>"></i>
                        </div>
                        <div>
                            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b;">Result Status</div>
                            <div style="font-size: 17px; font-weight: 800; color: <?php echo $has_fail ? '#dc2626' : '#15803d'; ?>;">
                                <?php echo $has_fail ? 'Needs Improvement' : 'Passed / Promoted'; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="portal-card" style="padding: 0; overflow: hidden;">
                <!-- Card Tabs -->
                <div style="display: flex; align-items: center; border-bottom: 1px solid #f1f5f9; padding: 0 16px; background: #fafbfc;">
                    <button type="button" class="tab-btn active" id="tabBtnMarks" onclick="switchExamTab('marks')">
                        <i class="fa-solid fa-file-lines"></i>
                        <span>Detailed Marksheet</span>
                        <span style="background: #e2e8f0; color: #475569; font-size: 11px; padding: 2px 7px; border-radius: 10px;"><?php echo count($marks ?? []); ?></span>
                    </button>
                    <button type="button" class="tab-btn" id="tabBtnSchedule" onclick="switchExamTab('schedule')">
                        <i class="fa-solid fa-calendar-days"></i>
                        <span>Exam Timetable</span>
                        <span style="background: #e2e8f0; color: #475569; font-size: 11px; padding: 2px 7px; border-radius: 10px;"><?php echo count($schedules ?? []); ?></span>
                    </button>
                </div>

                <!-- 1. Marksheet Tab Content -->
                <div id="tabMarksContent">
                    <div style="overflow-x: auto;">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Subject</th>
                                    <th>Full Mark</th>
                                    <th>Pass Mark</th>
                                    <th>Obtained</th>
                                    <th>Grade</th>
                                    <th>GPA</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($marks)): ?>
                                    <tr>
                                        <td colspan="8" style="text-align: center; padding: 40px 20px; color: #94a3b8;">
                                            <i class="fa-solid fa-clipboard-question" style="font-size: 32px; color: #cbd5e1; margin-bottom: 8px; display: block;"></i>
                                            No mark entries published yet for this examination.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $i = 1; foreach ($marks as $m): ?>
                                        <?php
                                            $grd = strtoupper(trim($m->grade ?? ''));
                                            $grd_class = 'grade-b';
                                            if ($grd === 'A+' || $grd === 'A*') $grd_class = 'grade-aplus';
                                            elseif ($grd === 'A' || $grd === 'A-') $grd_class = 'grade-a';
                                            elseif ($grd === 'B') $grd_class = 'grade-b';
                                            elseif ($grd === 'C' || $grd === 'D') $grd_class = 'grade-c';
                                            elseif ($grd === 'F') $grd_class = 'grade-f';
                                        ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td>
                                                <strong style="color: #0f172a;"><?php echo htmlspecialchars($m->subject_name ?: ('Subject #' . $m->subject_id)); ?></strong>
                                                <?php if (!empty($m->subject_code)): ?>
                                                    <span style="font-size: 11px; color: #64748b; background: #f1f5f9; padding: 2px 6px; border-radius: 4px;"><?php echo htmlspecialchars((string)($m->subject_code ?? '')); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($m->full_marks ?? '100'); ?></td>
                                            <td><?php echo htmlspecialchars($m->pass_marks ?? '33'); ?></td>
                                            <td>
                                                <strong style="font-size: 15px; color: #0f172a;"><?php echo htmlspecialchars((string)($m->obtained_marks ?? '')); ?></strong>
                                            </td>
                                            <td>
                                                <span class="grade-badge <?php echo $grd_class; ?>">
                                                    <?php echo htmlspecialchars($m->grade ?? '-'); ?>
                                                </span>
                                            </td>
                                            <td style="font-weight: 700; color: #334155;">
                                                <?php echo htmlspecialchars($m->gpa ?? '-'); ?>
                                            </td>
                                            <td style="color: #64748b; font-size: 13px;">
                                                <?php echo htmlspecialchars($m->remarks ?? '-'); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 2. Exam Timetable Tab Content -->
                <div id="tabScheduleContent" style="display: none;">
                    <div style="overflow-x: auto;">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Subject</th>
                                    <th>Room</th>
                                    <th>Full Marks</th>
                                    <th>Pass Marks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($schedules)): ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 40px 20px; color: #94a3b8;">
                                            <i class="fa-regular fa-calendar-xmark" style="font-size: 32px; color: #cbd5e1; margin-bottom: 8px; display: block;"></i>
                                            No routine or timetable announced yet for this examination.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $i = 1; foreach ($schedules as $s): ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td style="font-weight: 700; color: #0f172a;">
                                                <i class="fa-regular fa-calendar" style="color: #0284c7; font-size: 12px; margin-right: 4px;"></i>
                                                <?php echo !empty($s->exam_date) ? date('d M, Y', strtotime($s->exam_date)) : 'TBA'; ?>
                                                <div style="font-size: 11px; color: #64748b; font-weight: normal; margin-top: 2px;">
                                                    <?php echo !empty($s->exam_date) ? date('l', strtotime($s->exam_date)) : ''; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span style="background: #f0f9ff; color: #0284c7; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 12px;">
                                                    <?php echo htmlspecialchars($s->start_time ?? ''); ?> - <?php echo htmlspecialchars($s->end_time ?? ''); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <strong style="color: #0f172a;"><?php echo htmlspecialchars($s->subject_name ?: ('Subject #' . $s->subject_id)); ?></strong>
                                                <?php if (!empty($s->subject_code)): ?>
                                                    <span style="font-size: 11px; color: #64748b; background: #f1f5f9; padding: 2px 6px; border-radius: 4px;"><?php echo htmlspecialchars((string)($s->subject_code ?? '')); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span style="background: #f8fafc; border: 1px solid #e2e8f0; color: #334155; padding: 3px 8px; border-radius: 6px; font-size: 12px; font-weight: 700;">
                                                    Room <?php echo htmlspecialchars($s->room_no ?? 'TBA'); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($s->full_marks ?? '100'); ?></td>
                                            <td><?php echo htmlspecialchars($s->pass_marks ?? '33'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </main>
    </div>

    <script>
        function switchExamTab(tab) {
            const marksTab = document.getElementById('tabMarksContent');
            const schedTab = document.getElementById('tabScheduleContent');
            const btnMarks = document.getElementById('tabBtnMarks');
            const btnSched = document.getElementById('tabBtnSchedule');

            if (tab === 'marks') {
                marksTab.style.display = 'block';
                schedTab.style.display = 'none';
                btnMarks.classList.add('active');
                btnSched.classList.remove('active');
            } else {
                marksTab.style.display = 'none';
                schedTab.style.display = 'block';
                btnMarks.classList.remove('active');
                btnSched.classList.add('active');
            }
        }
    </script>

</body>
</html>
