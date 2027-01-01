<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Log - <?php echo htmlspecialchars($institution->school_name ?? 'Institution'); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #0f172a; margin: 0; }
        .main-wrapper { display: flex; min-height: 100vh; }
        .content-area { flex: 1; padding: 24px 28px; min-width: 0; }
        .page-hdr { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
        .page-hdr h2 { margin: 0; font-size: 22px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 2px 8px rgba(15,23,42,0.04); overflow: hidden; }
        .filter-bar { padding: 14px 18px; background: #fafbfc; border-bottom: 1px solid #e2e8f0; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
        .filter-bar input, .filter-bar select { padding: 8px 11px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #fff; }
        .btn-dark { background: #0f172a; color: #fff; border: none; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-green { background: #059669; color: #fff; border: none; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        table.audit-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
        table.audit-tbl th { background: #f1f5f9; color: #475569; font-weight: 700; text-transform: uppercase; font-size: 11px; letter-spacing: 0.4px; padding: 11px 14px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        table.audit-tbl td { padding: 11px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
        .act-badge { display: inline-block; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .act-create { background: #dcfce7; color: #166534; }
        .act-update { background: #dbeafe; color: #1e40af; }
        .act-delete { background: #fee2e2; color: #991b1b; }
        .act-bulk, .act-archive { background: #fef3c7; color: #92400e; }
        .act-restore { background: #ede9fe; color: #5b21b6; }
        .pager { padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-top: 1px solid #e2e8f0; background: #fafbfc; font-size: 12.5px; }
        .pager a { padding: 6px 11px; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; color: #0f172a; font-weight: 600; background: #fff; }
        .pager a.active { background: #2563eb; color: #fff; border-color: #2563eb; }
    </style>
</head>
<body>
<div class="main-wrapper">
    <?php $this->load->view('institution/includes/sidebar'); ?>
    <div class="content-area">
        <?php $this->load->view('institution/includes/header'); ?>
        <div class="page-hdr">
            <div>
                <h2><i class="fa-solid fa-clock-rotate-left" style="color:#2563eb;"></i> Audit Log</h2>
                <div style="font-size:13px; color:#64748b; margin-top:4px;">Track who changed, deleted, archived, or restored records across the panel (Total: <?php echo number_format($total_rows); ?>)</div>
            </div>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <a href="<?php echo site_url('institution/restore_points'); ?>" class="btn-dark"><i class="fa-solid fa-shield-halved"></i> Restore Points</a>
                <a href="<?php echo site_url('institution/audit_logs?' . http_build_query(array_filter(array('action_type'=>$action_filter,'module'=>$module_filter,'date_from'=>$date_from,'date_to'=>$date_to,'search'=>$search,'export'=>'csv')))); ?>" class="btn-green"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
            </div>
        </div>

        <div class="card">
            <form method="GET" action="<?php echo site_url('institution/audit_logs'); ?>" class="filter-bar">
                <select name="action_type">
                    <option value="">All Actions</option>
                    <?php foreach (array('create','update','delete','bulk','archive','restore') as $ac): ?>
                        <option value="<?php echo $ac; ?>" <?php echo ($action_filter === $ac) ? 'selected' : ''; ?>><?php echo ucfirst($ac); ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="module">
                    <option value="">All Modules</option>
                    <?php foreach ($modules as $m): ?>
                        <option value="<?php echo htmlspecialchars($m->module); ?>" <?php echo ($module_filter === $m->module) ? 'selected' : ''; ?>><?php echo htmlspecialchars($m->module); ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="date" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>" title="From Date">
                <input type="date" name="date_to" value="<?php echo htmlspecialchars($date_to); ?>" title="To Date">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search actor, summary, module..." style="min-width:220px;">
                <button type="submit" class="btn-dark"><i class="fa-solid fa-filter"></i> Filter</button>
                <a href="<?php echo site_url('institution/audit_logs'); ?>" style="font-size:12.5px; color:#64748b; text-decoration:none; font-weight:600;">Reset</a>
            </form>

            <div style="overflow-x:auto;">
                <table class="audit-tbl">
                    <thead>
                        <tr>
                            <th>Date &amp; Time</th>
                            <th>Actor</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Summary</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($logs)): ?>
                            <tr><td colspan="6" style="text-align:center; padding:42px; color:#94a3b8;">No audit records found yet.</td></tr>
                        <?php else: foreach ($logs as $l): ?>
                            <tr>
                                <td style="white-space:nowrap; font-weight:600; color:#334155;"><?php echo date('d M Y, h:i A', strtotime($l->created_at)); ?></td>
                                <td>
                                    <div style="font-weight:700; color:#0f172a;"><?php echo htmlspecialchars($l->actor_name); ?></div>
                                    <div style="font-size:11px; color:#64748b;"><?php echo htmlspecialchars($l->actor_role); ?></div>
                                </td>
                                <td><span class="act-badge act-<?php echo htmlspecialchars($l->action_type); ?>"><?php echo htmlspecialchars($l->action_type); ?></span></td>
                                <td style="font-family:monospace; font-size:12px; color:#475569;"><?php echo htmlspecialchars($l->module); ?><?php echo $l->record_id ? ' #' . intval($l->record_id) : ''; ?></td>
                                <td style="color:#1e293b;"><?php echo htmlspecialchars($l->summary); ?></td>
                                <td style="font-family:monospace; font-size:11.5px; color:#64748b;"><?php echo htmlspecialchars($l->ip_address ?? ''); ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($tot_pages > 1): ?>
            <div class="pager">
                <span>Page <strong><?php echo $cur_page; ?></strong> of <strong><?php echo $tot_pages; ?></strong></span>
                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                    <?php for ($p = 1; $p <= $tot_pages; $p++):
                        $qs = http_build_query(array_filter(array('action_type'=>$action_filter,'module'=>$module_filter,'date_from'=>$date_from,'date_to'=>$date_to,'search'=>$search,'page'=>$p)));
                    ?>
                        <a href="<?php echo site_url('institution/audit_logs?' . $qs); ?>" class="<?php echo ($p === $cur_page) ? 'active' : ''; ?>"><?php echo $p; ?></a>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
