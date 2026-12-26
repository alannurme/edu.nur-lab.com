<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('parents/includes/head', array('page_title' => 'Notices & Events', 'institution' => $institution)); ?>
    <style>
        .notice-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 18px;
            transition: all 0.2s ease;
        }
        .notice-card:hover {
            border-color: #bae6fd;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
        }
        .date-badge {
            background: #f0f9ff;
            color: #0284c7;
            padding: 8px 14px;
            border-radius: 12px;
            text-align: center;
            font-weight: 800;
            min-width: 65px;
        }
    </style>
</head>
<body>

    <?php $this->load->view('parents/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('parents/includes/header'); ?>

        <main class="content-container">

            <div style="margin-bottom: 22px;">
                <h2 style="font-size: 20px; font-weight: 800; color: #0f172a;">Notice Board &amp; Events</h2>
                <p style="font-size: 13px; color: #64748b;">Important school circulars, holiday announcements, and parent-teacher meetings.</p>
            </div>

            <?php if (empty($events)): ?>
                <div class="portal-card" style="text-align: center; padding: 48px 20px; color: #94a3b8;">
                    <i class="fa-regular fa-bell" style="font-size: 40px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                    <h3 style="font-size: 16px; font-weight: 800; color: #475569; margin-bottom: 6px;">No Recent Notices</h3>
                    <p style="font-size: 13px; margin: 0;">There are currently no new circulars or events announced for parents.</p>
                </div>
            <?php else: ?>
                <div style="max-width: 900px;">
                    <?php foreach ($events as $ev): ?>
                        <div class="notice-card">
                            <div style="display: flex; align-items: flex-start; gap: 16px;">
                                <div class="date-badge">
                                    <div style="font-size: 18px; line-height: 1;"><?php echo !empty($ev->start_date) ? date('d', strtotime($ev->start_date)) : '15'; ?></div>
                                    <div style="font-size: 11px; text-transform: uppercase; margin-top: 2px; font-weight: 700;"><?php echo !empty($ev->start_date) ? date('M', strtotime($ev->start_date)) : 'OCT'; ?></div>
                                </div>
                                <div style="flex-grow: 1;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; margin-bottom: 6px;">
                                        <h3 style="font-size: 16.5px; font-weight: 800; color: #0f172a; margin: 0;">
                                            <?php echo htmlspecialchars((string)($ev->title ?? '')); ?>
                                        </h3>
                                        <span style="font-size: 11px; font-weight: 700; background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; padding: 3px 8px; border-radius: 6px;">
                                            <?php echo htmlspecialchars(ucfirst($ev->status ?? 'Active')); ?>
                                        </span>
                                    </div>

                                    <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap; font-size: 12px; color: #64748b; margin-bottom: 12px;">
                                        <?php if (!empty($ev->start_time)): ?>
                                            <span><i class="fa-regular fa-clock" style="color: #0284c7;"></i> <?php echo htmlspecialchars((string)($ev->start_time ?? '')); ?><?php echo !empty($ev->end_time) ? ' - ' . htmlspecialchars((string)($ev->end_time ?? '')) : ''; ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($ev->venue)): ?>
                                            <span><i class="fa-solid fa-location-dot" style="color: #ea580c;"></i> <?php echo htmlspecialchars((string)($ev->venue ?? '')); ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($ev->organizer)): ?>
                                            <span><i class="fa-regular fa-user" style="color: #9333ea;"></i> <?php echo htmlspecialchars((string)($ev->organizer ?? '')); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div style="font-size: 13.5px; color: #334155; line-height: 1.6;">
                                        <?php echo nl2br(htmlspecialchars($ev->description ?? '')); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </main>
    </div>

</body>
</html>
