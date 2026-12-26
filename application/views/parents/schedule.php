<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('parents/includes/head', array('page_title' => 'Child Class Routine', 'institution' => $institution)); ?>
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
    </style>
</head>
<body>

    <?php $this->load->view('parents/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('parents/includes/header'); ?>

        <main class="content-container">

            <div style="margin-bottom: 22px;">
                <h2 style="font-size: 20px; font-weight: 800; color: #0f172a;">
                    Class Routine: <?php echo htmlspecialchars($selected_child ? (trim(($selected_child->first_name ?? '') . ' ' . ($selected_child->last_name ?? '')) ?: $selected_child->admission_no) : 'Child'); ?>
                </h2>
                <p style="font-size: 13px; color: #64748b;">
                    Weekly schedule for <?php echo htmlspecialchars($child_class->name ?? 'Student Class'); ?> (Roll: <?php echo htmlspecialchars($selected_child->roll_no ?? 'N/A'); ?>)
                </p>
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

            <div class="portal-card" style="padding: 0; overflow: hidden;">
                <div style="overflow-x: auto;">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Day</th>
                                <th>Time Interval</th>
                                <th>Subject</th>
                                <th>Teacher</th>
                                <th>Room No</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($schedules)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 40px 20px; color: #94a3b8;">
                                        <i class="fa-regular fa-calendar-xmark" style="font-size: 36px; color: #cbd5e1; margin-bottom: 10px; display: block;"></i>
                                        No routine or timetable has been assigned for this class yet.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $i = 1; foreach ($schedules as $sch): ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td style="font-weight: 700; color: #0f172a; text-transform: capitalize;">
                                            <span style="display: inline-flex; align-items: center; gap: 6px;">
                                                <i class="fa-regular fa-calendar-check" style="color: #0284c7; font-size: 13px;"></i>
                                                <?php echo htmlspecialchars(ucfirst((string)($sch->day ?? ''))); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span style="background: #f0f9ff; color: #0284c7; padding: 4px 10px; border-radius: 6px; font-weight: 700; font-size: 12px; display: inline-flex; align-items: center; gap: 5px;">
                                                <i class="fa-regular fa-clock" style="font-size: 11px;"></i>
                                                <?php echo htmlspecialchars($sch->start_time ?? ''); ?> - <?php echo htmlspecialchars($sch->end_time ?? ''); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong style="color: #0f172a;"><?php echo htmlspecialchars($sch->subject_name ?: ('Subject #' . $sch->subject_id)); ?></strong>
                                            <?php if (!empty($sch->subject_code)): ?>
                                                <span style="font-size: 11px; color: #64748b; background: #f1f5f9; padding: 2px 6px; border-radius: 4px; margin-left: 4px;"><?php echo htmlspecialchars((string)($sch->subject_code ?? '')); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="color: #475569; font-weight: 600;">
                                            <?php echo htmlspecialchars($sch->teacher_name ?? '-'); ?>
                                        </td>
                                        <td>
                                            <span style="background: #f8fafc; border: 1px solid #e2e8f0; color: #334155; padding: 3px 8px; border-radius: 6px; font-size: 12px; font-weight: 700;">
                                                Room <?php echo htmlspecialchars($sch->room_no ?? 'TBA'); ?>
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

</body>
</html>
