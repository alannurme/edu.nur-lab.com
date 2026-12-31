<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Visitor IP List')); ?>
    <style>
        .content-container { padding: 30px; flex: 1; }
        .card-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; margin-bottom: 24px; }
        .card-head { padding: 16px 20px; border-bottom: 1px solid #f1f5f9; font-weight: 800; font-size: 15px; color: #0f172a; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 14px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
        th { background: #f8fafc; color: #475569; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.04em; }
        .badge { padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .badge-bot { background: #fee2e2; color: #991b1b; }
        .badge-human { background: #ecfdf5; color: #047857; }
        .btn-sm { padding: 5px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 700; text-decoration: none; display: inline-block; }
    </style>
</head>
<body>
    <?php $this->load->view('admin/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('admin/includes/header'); ?>
        <main class="content-container">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:24px;">
                <div>
                    <h2 style="font-size:22px; font-weight:800; color:#0f172a; margin:0;">Visitor IP List</h2>
                    <p style="font-size:13.5px; color:#64748b; margin-top:4px;">All unique visitor IPs recorded across the frontend with device, browser &amp; visit counts.</p>
                </div>
                <a href="<?php echo site_url('admin/ip_ban'); ?>" class="btn-sm" style="background:#fef2f2; color:#991b1b; border:1px solid #fecaca; padding:9px 14px;"><i class="fa-solid fa-ban"></i> IP Ban Tracking</a>
            </div>
            <div class="card-panel">
                <div class="card-head">
                    <span>Unique IPs (<?php echo count($ips ?? array()); ?>)</span>
                    <input type="text" id="ipFilter" placeholder="Filter IP / browser..." onkeyup="document.querySelectorAll('#ipTable tbody tr').forEach(r=>{r.style.display=r.textContent.toLowerCase().includes(this.value.toLowerCase())?'':'none';})" style="padding:7px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px;">
                </div>
                <div style="overflow-x:auto;">
                    <table id="ipTable">
                        <thead>
                            <tr><th>IP Address</th><th>Visits</th><th>Device / Browser / OS</th><th>Last Page</th><th>First Seen</th><th>Last Seen</th><th>Type</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($ips)): ?>
                                <tr><td colspan="8" style="text-align:center; padding:32px; color:#94a3b8;">No visitor IPs recorded yet.</td></tr>
                            <?php else: foreach ($ips as $row): ?>
                                <tr>
                                    <td style="font-family:monospace; font-weight:700; color:#0f172a;"><?php echo htmlspecialchars($row->ip_address); ?></td>
                                    <td style="font-weight:800; color:#2563eb;"><?php echo number_format($row->total_visits); ?></td>
                                    <td style="font-size:12.5px; color:#475569;"><?php echo htmlspecialchars($row->device_type . ' · ' . $row->browser . ' / ' . $row->os); ?></td>
                                    <td style="font-family:monospace; font-size:12px; color:#64748b;"><?php echo htmlspecialchars($row->last_page ?? '/'); ?></td>
                                    <td style="font-size:12px; color:#64748b; white-space:nowrap;"><?php echo date('d M Y, h:i A', strtotime($row->first_seen)); ?></td>
                                    <td style="font-size:12px; color:#64748b; white-space:nowrap;"><?php echo date('d M Y, h:i A', strtotime($row->last_seen)); ?></td>
                                    <td><?php echo !empty($row->is_bot) ? '<span class="badge badge-bot">Bot</span>' : '<span class="badge badge-human">Human</span>'; ?></td>
                                    <td style="white-space:nowrap;">
                                        <a href="<?php echo site_url('admin/visitor_details?ip=' . urlencode($row->ip_address)); ?>" class="btn-sm" style="background:#eff6ff; color:#1d4ed8;">Logs</a>
                                        <a href="<?php echo site_url('admin/ip_ban?prefill=' . urlencode($row->ip_address)); ?>" class="btn-sm" style="background:#fef2f2; color:#991b1b;">Ban</a>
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
