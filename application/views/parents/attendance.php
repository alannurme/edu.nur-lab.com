<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('parents/includes/head', array('page_title' => 'Child Attendance', 'institution' => $institution)); ?>
    <style>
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
        .badge-present { background: #dcfce7; color: #15803d; padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 12px; }
        .badge-absent { background: #fee2e2; color: #b91c1c; padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 12px; }
        .badge-late { background: #fef3c7; color: #d97706; padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 12px; }
    </style>
</head>
<body>

    <?php $this->load->view('parents/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('parents/includes/header'); ?>

        <main class="content-container">

            <div style="margin-bottom: 22px;">
                <h2 style="font-size: 20px; font-weight: 800; color: #0f172a;">
                    Attendance Records: <?php echo htmlspecialchars($selected_child ? (trim(($selected_child->first_name ?? '') . ' ' . ($selected_child->last_name ?? '')) ?: $selected_child->admission_no) : 'Child'); ?>
                </h2>
                <p style="font-size: 13px; color: #64748b;">Daily presence and absence summary for your child.</p>
            </div>

            <div class="portal-card" style="padding: 0; overflow: hidden;">
                <div style="overflow-x: auto;">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Status</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($attendance_list)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 30px; color: #94a3b8;">
                                        No attendance records found for this student.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $i = 1; foreach ($attendance_list as $att): ?>
                                    <?php $att_date = !empty($att->attendance_date) ? $att->attendance_date : (!empty($att->date) ? $att->date : ''); ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td style="font-weight: 700; color: #0f172a;"><?php echo !empty($att_date) ? date('d M, Y', strtotime($att_date)) : '-'; ?></td>
                                        <td><?php echo !empty($att_date) ? date('l', strtotime($att_date)) : '-'; ?></td>
                                        <td>
                                            <?php if (($att->status ?? '') === 'present'): ?>
                                                <span class="badge-present"><i class="fa-solid fa-check"></i> Present</span>
                                            <?php elseif (($att->status ?? '') === 'absent'): ?>
                                                <span class="badge-absent"><i class="fa-solid fa-xmark"></i> Absent</span>
                                            <?php else: ?>
                                                <span class="badge-late"><?php echo htmlspecialchars(ucfirst($att->status ?? '')); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="color: #64748b;"><?php echo htmlspecialchars($att->remarks ?? '-'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>
</html>
