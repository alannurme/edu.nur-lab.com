<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restore Points - <?php echo htmlspecialchars($institution->school_name ?? 'Institution'); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #0f172a; margin: 0; }
        .main-wrapper { display: flex; min-height: 100vh; }
        .content-area { flex: 1; padding: 24px 28px; min-width: 0; }
        .page-hdr { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
        .page-hdr h2 { margin: 0; font-size: 22px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 2px 8px rgba(15,23,42,0.04); overflow: hidden; }
        .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13px; font-weight: 600; }
        .alert-ok { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-err { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .create-bar { padding: 16px 20px; background: #eff6ff; border-bottom: 1px solid #bfdbfe; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
        .create-bar input { flex: 1; min-width: 240px; padding: 9px 12px; border: 1px solid #93c5fd; border-radius: 8px; font-size: 13px; }
        .btn-primary { background: #2563eb; color: #fff; border: none; padding: 9px 16px; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; }
        .btn-restore { background: #f59e0b; color: #fff; border: none; padding: 6px 12px; border-radius: 7px; font-weight: 700; font-size: 12px; cursor: pointer; }
        .btn-del { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; padding: 6px 10px; border-radius: 7px; font-weight: 700; font-size: 12px; cursor: pointer; }
        table.rp-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
        table.rp-tbl th { background: #f1f5f9; color: #475569; font-weight: 700; text-transform: uppercase; font-size: 11px; padding: 11px 14px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        table.rp-tbl td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .pill { display: inline-block; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 700; background: #e0f2fe; color: #0369a1; text-transform: uppercase; }
    </style>
</head>
<body>
<div class="main-wrapper">
    <?php $this->load->view('institution/includes/sidebar'); ?>
    <div class="content-area">
        <?php $this->load->view('institution/includes/header'); ?>
        <div class="page-hdr">
            <div>
                <h2><i class="fa-solid fa-shield-halved" style="color:#059669;"></i> Restore Points &amp; Auto Backups</h2>
                <div style="font-size:13px; color:#64748b; margin-top:4px;">Automatic snapshots are saved before bulk promotion, year-end session transitions, or manually before bulk edits.</div>
            </div>
            <a href="<?php echo site_url('institution/audit_logs'); ?>" class="btn-primary" style="background:#0f172a; text-decoration:none;"><i class="fa-solid fa-clock-rotate-left"></i> Audit Log</a>
        </div>

        <?php if (!empty($success)): ?><div class="alert alert-ok"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?></div><?php endif; ?>
        <?php if (!empty($error)): ?><div class="alert alert-err"><i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

        <div class="card">
            <form method="POST" action="<?php echo site_url('institution/restore_points'); ?>" class="create-bar">
                <input type="hidden" name="action" value="create_manual">
                <input type="text" name="note" placeholder="Optional note (e.g. Before Class 5 bulk update or import)">
                <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Create Restore Point Now</button>
            </form>

            <div style="overflow-x:auto;">
                <table class="rp-tbl">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Created At</th>
                            <th>Operation</th>
                            <th>Note / Tables</th>
                            <th>Rows</th>
                            <th>Created By</th>
                            <th>Status</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($points)): ?>
                            <tr><td colspan="8" style="text-align:center; padding:42px; color:#94a3b8;">No restore points saved yet. Click "Create Restore Point Now" or run a promotion / year-end wizard.</td></tr>
                        <?php else: foreach ($points as $rp): ?>
                            <tr>
                                <td style="font-weight:700; color:#475569;">#<?php echo intval($rp->id); ?></td>
                                <td style="white-space:nowrap; font-weight:600;"><?php echo date('d M Y, h:i A', strtotime($rp->created_at)); ?></td>
                                <td><span class="pill"><?php echo htmlspecialchars($rp->operation); ?></span></td>
                                <td>
                                    <div style="font-weight:600; color:#0f172a;"><?php echo htmlspecialchars($rp->note); ?></div>
                                    <div style="font-size:11px; color:#64748b; font-family:monospace;"><?php echo htmlspecialchars($rp->tables_json); ?></div>
                                </td>
                                <td style="font-weight:700;"><?php echo number_format(intval($rp->row_count)); ?></td>
                                <td><?php echo htmlspecialchars($rp->created_by); ?></td>
                                <td>
                                    <?php if (!empty($rp->restored_at)): ?>
                                        <span style="color:#5b21b6; font-size:11.5px; font-weight:700;"><i class="fa-solid fa-rotate-left"></i> Restored <?php echo date('d M, h:i A', strtotime($rp->restored_at)); ?></span>
                                    <?php else: ?>
                                        <span style="color:#059669; font-size:11.5px; font-weight:700;"><i class="fa-solid fa-circle-check"></i> Ready</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align:right; white-space:nowrap;">
                                    <form method="POST" action="<?php echo site_url('institution/restore_points'); ?>" style="display:inline;" onsubmit="return confirm('Restore snapshot #<?php echo intval($rp->id); ?>? Current data in those tables will be replaced with this backup.');">
                                        <input type="hidden" name="action" value="restore">
                                        <input type="hidden" name="id" value="<?php echo intval($rp->id); ?>">
                                        <button type="submit" class="btn-restore"><i class="fa-solid fa-rotate-left"></i> Restore</button>
                                    </form>
                                    <form method="POST" action="<?php echo site_url('institution/restore_points'); ?>" style="display:inline;" onsubmit="return confirm('Delete restore point #<?php echo intval($rp->id); ?>?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo intval($rp->id); ?>">
                                        <button type="submit" class="btn-del" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
