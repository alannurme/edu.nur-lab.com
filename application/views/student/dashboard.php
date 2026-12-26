<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('student/includes/head', array('page_title' => 'Dashboard', 'institution' => $institution)); ?>
    <style>
        .welcome-banner {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-radius: 18px;
            padding: 24px 28px;
            color: #ffffff;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            position: relative;
            overflow: hidden;
        }

        .welcome-banner::after {
            content: '';
            position: absolute;
            right: -30px;
            top: -30px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.25) 0%, transparent 70%);
            border-radius: 50%;
        }

        .welcome-info {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .welcome-avatar {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #ffffff;
            border: 2px solid rgba(255, 255, 255, 0.2);
            flex-shrink: 0;
        }

        .stats-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        @media (max-width: 992px) { .stats-grid-4 { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px) { .stats-grid-4 { grid-template-columns: 1fr; } }

        .stat-widget {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .stat-icon-wrap {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .content-split-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }

        @media (max-width: 860px) { .content-split-2 { grid-template-columns: 1fr; } }

        .item-list-row {
            padding: 12px 14px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
    </style>
</head>
<body>

    <?php $this->load->view('student/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('student/includes/header'); ?>

        <main class="content-container">

            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <div class="welcome-info">
                    <div class="welcome-avatar">
                        <?php if (!empty($student->photo) && file_exists(FCPATH . 'uploads/' . $student->photo)): ?>
                            <img src="<?php echo base_url('uploads/' . $student->photo); ?>" style="width: 100%; height: 100%; border-radius: 14px; object-fit: cover;">
                        <?php else: ?>
                            <i class="fa-solid fa-user-graduate"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #38bdf8; margin-bottom: 4px;">
                            Student Profile Overview
                        </div>
                        <h2 style="font-size: 22px; font-weight: 800; margin: 0;">
                            Welcome back, <?php echo htmlspecialchars(trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')) ?: $student->username); ?>!
                        </h2>
                        <p style="font-size: 13px; color: #94a3b8; margin-top: 4px;">
                            Class: <strong><?php echo htmlspecialchars($class->name ?? 'Unassigned'); ?></strong> | 
                            Roll: <strong><?php echo htmlspecialchars($student->roll_no ?? 'N/A'); ?></strong> | 
                            ID: <strong><?php echo htmlspecialchars($student->admission_no ?? ''); ?></strong>
                        </p>
                    </div>
                </div>

                <div>
                    <a href="<?php echo site_url('student/profile'); ?>" style="background: rgba(255, 255, 255, 0.15); border: 1px solid rgba(255, 255, 255, 0.25); color: #fff; padding: 9px 16px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-id-card"></i> View Full Profile
                    </a>
                </div>
            </div>

            <!-- Stats 4 Grid -->
            <div class="stats-grid-4">
                <div class="stat-widget">
                    <div class="stat-icon-wrap" style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe;">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div>
                        <div style="font-size: 20px; font-weight: 800; color: #0f172a;"><?php echo $attendance_rate; ?>%</div>
                        <div style="font-size: 12px; font-weight: 600; color: #64748b;">Attendance Rate</div>
                    </div>
                </div>

                <div class="stat-widget">
                    <div class="stat-icon-wrap" style="background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0;">
                        <i class="fa-solid fa-book"></i>
                    </div>
                    <div>
                        <div style="font-size: 20px; font-weight: 800; color: #0f172a;"><?php echo count($homeworks); ?></div>
                        <div style="font-size: 12px; font-weight: 600; color: #64748b;">Active Homeworks</div>
                    </div>
                </div>

                <div class="stat-widget">
                    <div class="stat-icon-wrap" style="background: #fffbeb; color: #d97706; border: 1px solid #fde68a;">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <div>
                        <div style="font-size: 20px; font-weight: 800; color: #0f172a;"><?php echo count($invoices); ?></div>
                        <div style="font-size: 12px; font-weight: 600; color: #64748b;">Fee Invoices</div>
                    </div>
                </div>

                <div class="stat-widget">
                    <div class="stat-icon-wrap" style="background: #faf5ff; color: #9333ea; border: 1px solid #e9d5ff;">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <div style="font-size: 20px; font-weight: 800; color: #0f172a;"><?php echo count($schedules); ?></div>
                        <div style="font-size: 12px; font-weight: 600; color: #64748b;">Classes Today</div>
                    </div>
                </div>
            </div>

            <!-- Two Columns: Today's Schedule & Recent Homework -->
            <div class="content-split-2">

                <!-- Today's Schedule -->
                <div class="portal-card">
                    <div class="portal-card-header">
                        <div class="portal-card-title">
                            <i class="fa-solid fa-calendar-day" style="color: #2563eb;"></i> Today's Schedule (<?php echo date('l'); ?>)
                        </div>
                        <a href="<?php echo site_url('student/schedule'); ?>" style="font-size: 12px; font-weight: 700; color: #2563eb; text-decoration: none;">View All</a>
                    </div>

                    <?php if (empty($schedules)): ?>
                        <div style="text-align: center; padding: 30px; color: #94a3b8;">
                            <i class="fa-regular fa-calendar-xmark" style="font-size: 30px; margin-bottom: 8px; display: block;"></i>
                            No classes scheduled for today.
                        </div>
                    <?php else: ?>
                        <?php foreach ($schedules as $sch): ?>
                            <div class="item-list-row">
                                <div>
                                    <div style="font-weight: 700; color: #0f172a; font-size: 13.5px;">
                                        Subject ID #<?php echo htmlspecialchars((string)($sch->subject_id ?? '')); ?>
                                    </div>
                                    <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                        Room: <?php echo htmlspecialchars($sch->room_no ?? 'N/A'); ?>
                                    </div>
                                </div>
                                <div>
                                    <span style="font-size: 12px; font-weight: 700; background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; padding: 4px 10px; border-radius: 8px;">
                                        <i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($sch->start_time ?? ''); ?> - <?php echo htmlspecialchars($sch->end_time ?? ''); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Recent Homework -->
                <div class="portal-card">
                    <div class="portal-card-header">
                        <div class="portal-card-title">
                            <i class="fa-solid fa-book-bookmark" style="color: #16a34a;"></i> Assigned Homework
                        </div>
                        <a href="<?php echo site_url('student/homework'); ?>" style="font-size: 12px; font-weight: 700; color: #2563eb; text-decoration: none;">View All</a>
                    </div>

                    <?php if (empty($homeworks)): ?>
                        <div style="text-align: center; padding: 30px; color: #94a3b8;">
                            <i class="fa-regular fa-clipboard" style="font-size: 30px; margin-bottom: 8px; display: block;"></i>
                            No pending homework assigned.
                        </div>
                    <?php else: ?>
                        <?php foreach ($homeworks as $hw): ?>
                            <div class="item-list-row">
                                <div>
                                    <div style="font-weight: 700; color: #0f172a; font-size: 13.5px;">
                                        <?php echo htmlspecialchars($hw->title ?? 'Homework'); ?>
                                    </div>
                                    <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                                        Due Date: <?php echo htmlspecialchars($hw->submission_date ?? $hw->created_at ?? 'N/A'); ?>
                                    </div>
                                </div>
                                <div>
                                    <span style="font-size: 11px; font-weight: 700; background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; padding: 3px 8px; border-radius: 6px;">
                                        Assigned
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

            </div>

        </main>
    </div>

</body>
</html>
