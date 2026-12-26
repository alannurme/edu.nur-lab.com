<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('parents/includes/head', array('page_title' => 'My Children', 'institution' => $institution)); ?>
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

    <?php $this->load->view('parents/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('parents/includes/header'); ?>

        <main class="content-container">

            <div style="margin-bottom: 22px;">
                <h2 style="font-size: 20px; font-weight: 800; color: #0f172a;">My Children Records</h2>
                <p style="font-size: 13px; color: #64748b;">All children registered under this guardian account.</p>
            </div>

            <div class="portal-card" style="padding: 0; overflow: hidden;">
                <div style="overflow-x: auto;">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Admission No</th>
                                <th>Student Name</th>
                                <th>Roll No</th>
                                <th>Gender</th>
                                <th>Status</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($children)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 30px; color: #94a3b8;">
                                        No linked students found.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $i = 1; foreach ($children as $c): ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td style="font-weight: 700; color: #0284c7;"><?php echo htmlspecialchars((string)($c->admission_no ?? '')); ?></td>
                                        <td style="font-weight: 800; color: #0f172a;">
                                            <?php echo htmlspecialchars(trim(($c->first_name ?? '') . ' ' . ($c->last_name ?? '')) ?: $c->username); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($c->roll_no ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars(ucfirst($c->gender ?? 'N/A')); ?></td>
                                        <td>
                                            <span style="background: #dcfce7; color: #15803d; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 12px;">
                                                <?php echo htmlspecialchars(ucfirst($c->status ?? 'Active')); ?>
                                            </span>
                                        </td>
                                        <td style="text-align: right;">
                                            <a href="<?php echo site_url('parents/select_child/' . $c->id); ?>" style="background: #f0f9ff; color: #0284c7; border: 1px solid #bae6fd; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none;">
                                                View Dashboard
                                            </a>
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
