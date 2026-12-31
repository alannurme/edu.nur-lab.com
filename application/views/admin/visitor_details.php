<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Visitor Details')); ?>
    <style>
        .content-container { padding: 30px; flex: 1; }
        .card-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; margin-bottom: 24px; }
        .card-head { padding: 16px 20px; border-bottom: 1px solid #f1f5f9; font-weight: 800; font-size: 15px; color: #0f172a; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .filter-bar { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .filter-bar input, .filter-bar select { padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; }
        .btn-filter { background: #2563eb; color: #fff; border: none; padding: 7px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 11px 14px; border-bottom: 1px solid #f1f5f9; font-size: 12.5px; }
        th { background: #f8fafc; color: #475569; font-size: 11px; text-transform: uppercase; letter-spacing: 0.04em; }
        .badge { padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .badge-bot { background: #fee2e2; color: #991b1b; }
        .badge-human { background: #ecfdf5; color: #047857; }
    </style>
</head>
<body>
    <?php $this->load->view('admin/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('admin/includes/header'); ?>
        <main class="content-container">
            <div style="margin-bottom:24px;">
                <h2 style="font-size:22px; font-weight:800; color:#0f172a; margin:0;">Visitor Details</h2>
                <p style="font-size:13.5px; color:#64748b; margin-top:4px;">Detailed, filterable log of recent frontend requests, referrers, devices &amp; bots.</p>
            </div>
            <div class="card-panel">
                <div class="card-head">
                    <span>Detailed Logs (<?php echo count($logs ?? array()); ?>)</span>
                    <form method="GET" action="<?php echo site_url('admin/visitor_details'); ?>" class="filter-bar">
                        <input type="text" name="ip" value="<?php echo htmlspecialchars($filter_ip ?? ''); ?>" placeholder="Filter IP...">
                        <select name="type">
                            <option value="">All Traffic</option>
                            <option value="human" <?php echo ($filter_type ?? '') === 'human' ? 'selected' : ''; ?>>Humans Only</option>
                            <option value="bot" <?php echo ($filter_type ?? '') === 'bot' ? 'selected' : ''; ?>>Bots Only</option>
                        </select>
                        <button type="submit" class="btn-filter">Filter</button>
                    </form>
                </div>
                <div style="overflow-x:auto;">
                    <table>
                        <thead><tr><th>Time</th><th>IP Address</th><th>Country</th><th>Path</th><th>Browser / OS</th><th>Referrer</th><th>Type</th></tr></thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                                <tr><td colspan="7" style="text-align:center; padding:32px; color:#94a3b8;">No matching visitor logs found.</td></tr>
                            <?php else: foreach ($logs as $l): ?>
                                <tr>
                                    <td style="white-space:nowrap; color:#64748b;"><?php echo date('d M, h:i:s A', strtotime($l->visited_at)); ?></td>
                                    <td style="font-family:monospace; font-weight:700;"><?php echo htmlspecialchars($l->ip_address); ?></td>
                                    <td><?php echo htmlspecialchars($l->country_code ?: 'UNKNOWN'); ?></td>
                                    <td style="font-family:monospace;"><?php echo htmlspecialchars($l->request_path); ?></td>
                                    <td><?php echo htmlspecialchars($l->browser . ' / ' . $l->os . ' (' . $l->device_type . ')'); ?></td>
                                    <td style="max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; color:#64748b;"><?php echo htmlspecialchars($l->referrer ?: '-'); ?></td>
                                    <td><?php echo !empty($l->is_bot) ? '<span class="badge badge-bot">Bot</span>' : '<span class="badge badge-human">Human</span>'; ?></td>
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
