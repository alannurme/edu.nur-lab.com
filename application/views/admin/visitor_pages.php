<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Visited Pages')); ?>
    <style>
        .content-container { padding: 30px; flex: 1; }
        .card-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; margin-bottom: 24px; }
        .card-head { padding: 16px 20px; border-bottom: 1px solid #f1f5f9; font-weight: 800; font-size: 15px; color: #0f172a; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 14px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
        th { background: #f8fafc; color: #475569; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.04em; }
    </style>
</head>
<body>
    <?php $this->load->view('admin/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('admin/includes/header'); ?>
        <main class="content-container">
            <div style="margin-bottom:24px;">
                <h2 style="font-size:22px; font-weight:800; color:#0f172a; margin:0;">Visited Pages</h2>
                <p style="font-size:13.5px; color:#64748b; margin-top:4px;">Frontend URLs ranked by total hits and unique visitor IPs.</p>
            </div>
            <div class="card-panel">
                <div class="card-head">Pages Breakdown (<?php echo count($pages ?? array()); ?>)</div>
                <div style="overflow-x:auto;">
                    <table>
                        <thead><tr><th>Request Path</th><th style="text-align:right;">Total Hits</th><th style="text-align:right;">Unique IPs</th><th>Last Visited</th></tr></thead>
                        <tbody>
                            <?php if (empty($pages)): ?>
                                <tr><td colspan="4" style="text-align:center; padding:32px; color:#94a3b8;">No page visits recorded yet.</td></tr>
                            <?php else: foreach ($pages as $p): ?>
                                <tr>
                                    <td style="font-family:monospace; font-weight:700; color:#0f172a;"><?php echo htmlspecialchars($p->request_path); ?></td>
                                    <td style="text-align:right; font-weight:800; color:#2563eb;"><?php echo number_format($p->hits); ?></td>
                                    <td style="text-align:right; font-weight:700; color:#059669;"><?php echo number_format($p->unique_ips); ?></td>
                                    <td style="font-size:12px; color:#64748b; white-space:nowrap;"><?php echo date('d M Y, h:i A', strtotime($p->last_visit)); ?></td>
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
