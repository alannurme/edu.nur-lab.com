<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Visitor Countries')); ?>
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
                <h2 style="font-size:22px; font-weight:800; color:#0f172a; margin:0;">Visitor Countries</h2>
                <p style="font-size:13.5px; color:#64748b; margin-top:4px;">Geographic distribution of visitors (automatically populated via Cloudflare/proxy country headers).</p>
            </div>
            <div class="card-panel">
                <div class="card-head">Country Breakdown</div>
                <div style="overflow-x:auto;">
                    <table>
                        <thead><tr><th>Country</th><th>Code</th><th style="text-align:right;">Total Visits</th><th style="text-align:right;">Unique IPs</th></tr></thead>
                        <tbody>
                            <?php if (empty($countries)): ?>
                                <tr><td colspan="4" style="text-align:center; padding:32px; color:#94a3b8;">No country data recorded yet.</td></tr>
                            <?php else: foreach ($countries as $c): ?>
                                <tr>
                                    <td style="font-weight:700; color:#0f172a;"><?php echo htmlspecialchars($c->country_name ?: 'Unknown'); ?></td>
                                    <td style="font-family:monospace; color:#64748b;"><?php echo htmlspecialchars($c->country_code ?: 'UNKNOWN'); ?></td>
                                    <td style="text-align:right; font-weight:800; color:#2563eb;"><?php echo number_format($c->visits); ?></td>
                                    <td style="text-align:right; font-weight:700; color:#059669;"><?php echo number_format($c->unique_ips); ?></td>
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
