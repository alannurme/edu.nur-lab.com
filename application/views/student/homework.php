<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('student/includes/head', array('page_title' => 'Homework', 'institution' => $institution)); ?>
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
    </style>
</head>
<body>

    <?php $this->load->view('student/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('student/includes/header'); ?>

        <main class="content-container">

            <div style="margin-bottom: 22px;">
                <h2 style="font-size: 20px; font-weight: 800; color: #0f172a;">Assigned Homework</h2>
                <p style="font-size: 13px; color: #64748b;">Class tasks, assignments, and submission deadlines.</p>
            </div>

            <div class="portal-card" style="padding: 0; overflow: hidden;">
                <div style="overflow-x: auto;">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Homework Title</th>
                                <th>Subject</th>
                                <th>Assigned Date</th>
                                <th>Submission Deadline</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($homeworks)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 30px; color: #94a3b8;">
                                        No homework assigned at the moment.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $i = 1; foreach ($homeworks as $hw): ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td style="font-weight: 800; color: #0f172a;">
                                            <?php echo htmlspecialchars($hw->title ?? 'Untitled Task'); ?>
                                        </td>
                                        <td>
                                            <strong style="color: #0f172a;"><?php echo htmlspecialchars($hw->subject_name ?: ('Subject #' . ($hw->subject_id ?? 'N/A'))); ?></strong>
                                            <?php if (!empty($hw->subject_code)): ?>
                                                <span style="font-size: 11px; color: #64748b; background: #f1f5f9; padding: 2px 6px; border-radius: 4px;"><?php echo htmlspecialchars((string)($hw->subject_code ?? '')); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($hw->homework_date ?? $hw->created_at ?? 'N/A'); ?></td>
                                        <td>
                                            <span style="background: #fef3c7; color: #b45309; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 12px;">
                                                <?php echo htmlspecialchars($hw->submission_date ?? 'N/A'); ?>
                                            </span>
                                        </td>
                                        <td style="color: #64748b; max-width: 260px;">
                                            <?php echo htmlspecialchars($hw->description ?? '-'); ?>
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

</body>
</html>
