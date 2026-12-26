<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('parents/includes/head', array('page_title' => 'Parents Dashboard', 'institution' => $institution)); ?>
    <style>
        .parent-welcome-banner {
            background: linear-gradient(135deg, #0c4a6e 0%, #075985 50%, #0284c7 100%);
            border-radius: 18px;
            padding: 24px 28px;
            color: #ffffff;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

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

        .stats-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        @media (max-width: 768px) { .stats-grid-3 { grid-template-columns: 1fr; } }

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
    </style>
</head>
<body>

    <?php $this->load->view('parents/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('parents/includes/header'); ?>

        <main class="content-container">

            <!-- Banner -->
            <div class="parent-welcome-banner">
                <div>
                    <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #7dd3fc; margin-bottom: 4px;">
                        Guardian Overview
                    </div>
                    <h2 style="font-size: 22px; font-weight: 800; margin: 0;">
                        Welcome, <?php echo htmlspecialchars($parent->father_name ?: ($parent->guardian_name ?: $parent->username)); ?>!
                    </h2>
                    <p style="font-size: 13px; color: #bae6fd; margin-top: 4px;">
                        Family Code: <strong><?php echo htmlspecialchars((string)($parent->parent_code ?? '')); ?></strong> | 
                        Enrolled Children: <strong><?php echo count($children); ?></strong>
                    </p>
                </div>
            </div>

            <!-- Children Switcher -->
            <div class="child-switcher-bar">
                <span style="font-size: 13px; font-weight: 700; color: #475569;">Select Child:</span>
                <?php if (empty($children)): ?>
                    <span style="font-size: 13px; color: #94a3b8;">No student records currently linked to this parent profile.</span>
                <?php else: ?>
                    <?php foreach ($children as $c): ?>
                        <?php $is_sel = ($selected_child && $selected_child->id == $c->id); ?>
                        <a href="<?php echo site_url('parents/select_child/' . $c->id); ?>" class="child-pill <?php echo $is_sel ? 'active' : ''; ?>">
                            <i class="fa-solid fa-child-reaching"></i>
                            <span><?php echo htmlspecialchars(trim(($c->first_name ?? '') . ' ' . ($c->last_name ?? '')) ?: $c->admission_no); ?></span>
                            <?php if ($is_sel): ?>
                                <i class="fa-solid fa-circle-check" style="font-size: 12px;"></i>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php if ($selected_child): ?>
                <!-- Stats for selected child -->
                <div class="stats-grid-3">
                    <div class="stat-widget">
                        <div class="stat-icon-wrap" style="background: #f0f9ff; color: #0284c7; border: 1px solid #bae6fd;">
                            <i class="fa-solid fa-clipboard-check"></i>
                        </div>
                        <div>
                            <div style="font-size: 20px; font-weight: 800; color: #0f172a;"><?php echo $child_attendance_rate; ?>%</div>
                            <div style="font-size: 12px; font-weight: 600; color: #64748b;">Attendance Rate</div>
                        </div>
                    </div>

                    <div class="stat-widget">
                        <div class="stat-icon-wrap" style="background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0;">
                            <i class="fa-solid fa-book-open"></i>
                        </div>
                        <div>
                            <div style="font-size: 20px; font-weight: 800; color: #0f172a;"><?php echo count($child_homeworks); ?></div>
                            <div style="font-size: 12px; font-weight: 600; color: #64748b;">Assigned Homework</div>
                        </div>
                    </div>

                    <div class="stat-widget">
                        <div class="stat-icon-wrap" style="background: #fffbeb; color: #d97706; border: 1px solid #fde68a;">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>
                        <div>
                            <div style="font-size: 20px; font-weight: 800; color: #0f172a;"><?php echo count($child_invoices); ?></div>
                            <div style="font-size: 12px; font-weight: 600; color: #64748b;">Fee Invoices</div>
                        </div>
                    </div>
                </div>

                <!-- Child Information Card -->
                <div class="portal-card">
                    <div class="portal-card-header">
                        <div class="portal-card-title">
                            <i class="fa-solid fa-user-graduate" style="color: #0284c7;"></i>
                            Selected Child: <?php echo htmlspecialchars(trim(($selected_child->first_name ?? '') . ' ' . ($selected_child->last_name ?? '')) ?: $selected_child->admission_no); ?>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                        <div>
                            <div style="font-size: 12px; color: #64748b; font-weight: 600;">Admission No</div>
                            <div style="font-size: 14px; font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars((string)($selected_child->admission_no ?? '')); ?></div>
                        </div>
                        <div>
                            <div style="font-size: 12px; color: #64748b; font-weight: 600;">Class</div>
                            <div style="font-size: 14px; font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars($child_class->name ?? 'Unassigned'); ?></div>
                        </div>
                        <div>
                            <div style="font-size: 12px; color: #64748b; font-weight: 600;">Roll Number</div>
                            <div style="font-size: 14px; font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars($selected_child->roll_no ?? 'N/A'); ?></div>
                        </div>
                        <div>
                            <div style="font-size: 12px; color: #64748b; font-weight: 600;">Gender / Blood Group</div>
                            <div style="font-size: 14px; font-weight: 700; color: #0f172a;">
                                <?php echo htmlspecialchars(ucfirst($selected_child->gender ?? '-')); ?> / <?php echo htmlspecialchars($selected_child->blood_group ?? '-'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </main>
    </div>

</body>
</html>
