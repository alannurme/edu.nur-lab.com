<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'IP Ban Manager')); ?>
    <style>
        .content-container { padding: 30px; flex: 1; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 20px; }
        .alert-danger { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 20px; }
        .card-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; margin-bottom: 24px; }
        .form-row { display: grid; grid-template-columns: 1fr 2fr 1fr auto; gap: 12px; align-items: end; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; }
        .btn-ban { background: #dc2626; color: #fff; border: none; padding: 10px 18px; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer; }
        .btn-sm { padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-block; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 14px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
        th { background: #f8fafc; color: #475569; font-size: 11.5px; text-transform: uppercase; }
        @media (max-width: 900px) { .form-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php $this->load->view('admin/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('admin/includes/header'); ?>
        <main class="content-container">
            <?php if (!empty($success)): ?><div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?></div><?php endif; ?>
            <?php if (!empty($error)): ?><div class="alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

            <div style="margin-bottom: 24px;">
                <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 0;">IP Ban Manager</h2>
                <p style="font-size: 13.5px; color: #64748b; margin-top: 4px;">Restrict abusive IP addresses from accessing the frontend.</p>
            </div>

            <div class="card-panel">
                <form method="POST" action="<?php echo site_url('admin/ip_ban'); ?>">
                    <div class="form-row">
                        <div class="form-group">
                            <label>IP Address *</label>
                            <input type="text" name="ip_address" required placeholder="e.g. 123.45.67.89">
                        </div>
                        <div class="form-group">
                            <label>Reason</label>
                            <input type="text" name="reason" placeholder="Spam / abuse / scraping">
                        </div>
                        <div class="form-group">
                            <label>Expires At (Optional)</label>
                            <input type="datetime-local" name="expires_at">
                        </div>
                        <button type="submit" name="ban_ip" value="1" class="btn-ban"><i class="fa-solid fa-ban"></i> Ban IP</button>
                    </div>
                </form>
            </div>

            <div class="card-panel" style="padding:0; overflow:hidden;">
                <div style="overflow-x:auto;">
                    <table>
                        <thead><tr><th>IP Address</th><th>Reason</th><th>Blocked Hits</th><th>Status</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php if (empty($banned_ips)): ?>
                                <tr><td colspan="5" style="text-align:center; padding:32px; color:#94a3b8;">No banned IPs yet.</td></tr>
                            <?php else: foreach ($banned_ips as $b): ?>
                                <tr>
                                    <td style="font-family:monospace; font-weight:700;"><?php echo htmlspecialchars($b->ip_address); ?></td>
                                    <td><?php echo htmlspecialchars($b->reason ?? '-'); ?></td>
                                    <td><?php echo intval($b->blocked_attempts); ?></td>
                                    <td>
                                        <?php if (!empty($b->is_active)): ?>
                                            <span style="background:#fee2e2; color:#991b1b; padding:3px 9px; border-radius:999px; font-size:11.5px; font-weight:700;">Banned</span>
                                        <?php else: ?>
                                            <span style="background:#f1f5f9; color:#64748b; padding:3px 9px; border-radius:999px; font-size:11.5px; font-weight:700;">Unbanned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        <form method="POST" action="<?php echo site_url('admin/ip_ban'); ?>" style="display:inline;">
                                            <input type="hidden" name="toggle_ip_id" value="<?php echo intval($b->id); ?>">
                                            <button type="submit" class="btn-sm" style="background:#eff6ff; color:#1d4ed8; border:none; cursor:pointer;">
                                                <?php echo !empty($b->is_active) ? 'Unban' : 'Re-ban'; ?>
                                            </button>
                                        </form>
                                        <form method="POST" action="<?php echo site_url('admin/ip_ban'); ?>" style="display:inline;" onsubmit="return confirm('Remove this IP record?');">
                                            <input type="hidden" name="delete_ip_id" value="<?php echo intval($b->id); ?>">
                                            <button type="submit" class="btn-sm" style="background:#fef2f2; color:#991b1b; border:none; cursor:pointer;">Delete</button>
                                        </form>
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
