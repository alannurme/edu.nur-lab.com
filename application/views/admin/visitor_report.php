<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Visitor Tracking Report')); ?>
    <style>
        .content-container { padding: 30px; flex: 1; }
        .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .kpi-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 20px; display: flex; align-items: center; gap: 14px; }
        .kpi-icon { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .kpi-val { font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1.1; }
        .kpi-lbl { font-size: 12px; font-weight: 600; color: #64748b; margin-top: 3px; }
        .card-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; margin-bottom: 24px; }
        .card-head { padding: 16px 20px; border-bottom: 1px solid #f1f5f9; font-weight: 800; font-size: 15px; color: #0f172a; display: flex; justify-content: space-between; align-items: center; }
        .grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; margin-bottom: 24px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 11px 14px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
        th { background: #f8fafc; color: #475569; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.04em; }
        .badge { padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .badge-bot { background: #fee2e2; color: #991b1b; }
        .badge-human { background: #ecfdf5; color: #047857; }
        @media (max-width: 900px) { .grid-2 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php $this->load->view('admin/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('admin/includes/header'); ?>
        <main class="content-container">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom: 24px;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 0;">Visitor Tracking Report</h2>
                    <p style="font-size: 13.5px; color: #64748b; margin-top: 4px;">Real-time frontend page visits, unique IPs, devices, browsers &amp; bot traffic.</p>
                </div>
                <a href="<?php echo site_url('admin/ip_ban'); ?>" style="background:#fef2f2; color:#991b1b; border:1px solid #fecaca; padding:9px 16px; border-radius:8px; font-weight:700; font-size:13px; text-decoration:none;">
                    <i class="fa-solid fa-ban"></i> Manage IP Bans
                </a>
            </div>

            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-icon" style="background:#eff6ff; color:#2563eb;"><i class="fa-solid fa-eye"></i></div>
                    <div><div class="kpi-val"><?php echo number_format($kpi['today_visits'] ?? 0); ?></div><div class="kpi-lbl">Visits Today</div></div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon" style="background:#ecfdf5; color:#059669;"><i class="fa-solid fa-users"></i></div>
                    <div><div class="kpi-val"><?php echo number_format($kpi['today_unique'] ?? 0); ?></div><div class="kpi-lbl">Unique IPs Today</div></div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon" style="background:#fef3c7; color:#d97706;"><i class="fa-solid fa-chart-column"></i></div>
                    <div><div class="kpi-val"><?php echo number_format($kpi['total_visits'] ?? 0); ?></div><div class="kpi-lbl">Total Logged Visits</div></div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon" style="background:#f3e8ff; color:#7c3aed;"><i class="fa-solid fa-globe"></i></div>
                    <div><div class="kpi-val"><?php echo number_format($kpi['total_unique'] ?? 0); ?></div><div class="kpi-lbl">Total Unique IPs</div></div>
                </div>
            </div>

            <div class="grid-2">
                <div class="card-panel" style="margin-bottom:0;">
                    <div class="card-head"><span>Top Visited Pages</span></div>
                    <div style="overflow-x:auto;">
                        <table>
                            <thead><tr><th>Path</th><th style="text-align:right;">Hits</th></tr></thead>
                            <tbody>
                                <?php if (empty($top_pages)): ?>
                                    <tr><td colspan="2" style="text-align:center; padding:24px; color:#94a3b8;">No visits yet.</td></tr>
                                <?php else: foreach ($top_pages as $tp): ?>
                                    <tr>
                                        <td style="font-family:monospace; font-size:12.5px;"><?php echo htmlspecialchars($tp->request_path); ?></td>
                                        <td style="text-align:right; font-weight:700;"><?php echo number_format($tp->hits); ?></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-panel" style="margin-bottom:0;">
                    <div class="card-head"><span>Top Visitor IPs</span></div>
                    <div style="overflow-x:auto;">
                        <table>
                            <thead><tr><th>IP Address</th><th>Device / Browser</th><th style="text-align:right;">Visits</th></tr></thead>
                            <tbody>
                                <?php if (empty($top_ips)): ?>
                                    <tr><td colspan="3" style="text-align:center; padding:24px; color:#94a3b8;">No IPs logged yet.</td></tr>
                                <?php else: foreach ($top_ips as $tip): ?>
                                    <tr>
                                        <td style="font-family:monospace; font-weight:700;"><?php echo htmlspecialchars($tip->ip_address); ?></td>
                                        <td style="color:#64748b; font-size:12px;"><?php echo htmlspecialchars($tip->device_type . ' · ' . $tip->browser); ?></td>
                                        <td style="text-align:right; font-weight:700;"><?php echo number_format($tip->total_visits); ?></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card-panel">
                <div class="card-head"><span>Recent Visitor Logs (Last 50)</span></div>
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr><th>Time</th><th>IP Address</th><th>Path</th><th>Browser / OS</th><th>Device</th><th>Type</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_logs)): ?>
                                <tr><td colspan="6" style="text-align:center; padding:32px; color:#94a3b8;">No visitor logs recorded yet.</td></tr>
                            <?php else: foreach ($recent_logs as $log): ?>
                                <tr>
                                    <td style="white-space:nowrap; font-size:12px; color:#64748b;"><?php echo date('d M, h:i A', strtotime($log->visited_at)); ?></td>
                                    <td style="font-family:monospace; font-weight:700;"><?php echo htmlspecialchars($log->ip_address); ?></td>
                                    <td style="font-family:monospace; font-size:12.5px;"><?php echo htmlspecialchars($log->request_path); ?></td>
                                    <td style="font-size:12.5px;"><?php echo htmlspecialchars($log->browser . ' / ' . $log->os); ?></td>
                                    <td><?php echo htmlspecialchars($log->device_type); ?></td>
                                    <td>
                                        <?php if (!empty($log->is_bot)): ?>
                                            <span class="badge badge-bot">Bot</span>
                                        <?php else: ?>
                                            <span class="badge badge-human">Human</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <footer class="admin-footer">&copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.</footer>
    </div>
</body>
</html>
