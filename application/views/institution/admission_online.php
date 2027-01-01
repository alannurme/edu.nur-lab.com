<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Online Admissions', 'institution' => $institution)); ?>
    <style>
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }
        .page-title {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
        }
        .page-subtitle {
            font-size: 13.5px;
            color: #64748b;
            margin-top: 2px;
        }
        .card-panel {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            margin-bottom: 24px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .stat-val {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }
        .stat-lbl {
            font-size: 12.5px;
            color: #64748b;
            font-weight: 600;
            margin-top: 2px;
        }
        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .custom-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 18px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }
        .custom-table td {
            padding: 16px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 13.5px;
            vertical-align: middle;
        }
        .custom-table tr:hover td {
            background: #f8fafc;
        }
        .badge-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-block;
        }
        .badge-pending { background: #fef3c7; color: #b45309; }
        .badge-approved { background: #dcfce7; color: #15803d; }
        .badge-rejected { background: #fee2e2; color: #b91c1c; }
        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-approve {
            background: #ecfdf5;
            color: #059669;
            border-color: #a7f3d0;
        }
        .btn-approve:hover {
            background: #059669;
            color: #ffffff;
        }
        .btn-reject {
            background: #fff1f2;
            color: #e11d48;
            border-color: #fecdd3;
        }
        .btn-reject:hover {
            background: #e11d48;
            color: #ffffff;
        }
        .btn-delete {
            background: #f8fafc;
            color: #64748b;
            border-color: #e2e8f0;
        }
        .btn-delete:hover {
            background: #fee2e2;
            color: #b91c1c;
            border-color: #fca5a5;
        }
        .alert-box {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #94a3b8;
        }
        .empty-state i {
            font-size: 48px;
            color: #cbd5e1;
            margin-bottom: 12px;
        }
    </style>
</head>
<body class="dashboard-body">
    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <!-- Main Content -->
        <main class="content-container">
                    <!-- Page Header -->
                    <div class="page-header">
                        <div>
                            <h1 class="page-title flex items-center gap-3">
                                <i class="fas fa-globe text-amber-500"></i>
                                Online Admission Applications
                            </h1>
                            <p class="page-subtitle">Review, approve, or reject student online admission requests for <strong><?= htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')) ?></strong></p>
                        </div>
                    </div>

                    <?php if (!empty($success)): ?>
                        <div class="alert-box alert-success">
                            <i class="fas fa-check-circle text-lg"></i>
                            <span><?= htmlspecialchars($success) ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Stats -->
                    <?php 
                        $total_apps = count($applications);
                        $pending_apps = 0;
                        $approved_apps = 0;
                        $rejected_apps = 0;
                        foreach ($applications as $app) {
                            if ($app->status === 'approved') $approved_apps++;
                            elseif ($app->status === 'rejected') $rejected_apps++;
                            else $pending_apps++;
                        }
                    ?>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon" style="background:#eff6ff; color:#3b82f6;">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div>
                                <div class="stat-val"><?= $total_apps ?></div>
                                <div class="stat-lbl">Total Applications</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background:#fef3c7; color:#d97706;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <div class="stat-val"><?= $pending_apps ?></div>
                                <div class="stat-lbl">Pending Review</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background:#dcfce7; color:#16a34a;">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <div class="stat-val"><?= $approved_apps ?></div>
                                <div class="stat-lbl">Approved</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background:#fee2e2; color:#dc2626;">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div>
                                <div class="stat-val"><?= $rejected_apps ?></div>
                                <div class="stat-lbl">Rejected</div>
                            </div>
                        </div>
                    </div>

                    <!-- Applications Table -->
                    <div class="card-panel p-0 overflow-hidden">
                        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                            <div class="font-bold text-slate-800 text-base">Online Applicant List</div>
                        </div>

                        <?php if (!empty($class_seats)): ?>
                            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:12px 16px; margin-bottom:16px; display:flex; flex-wrap:wrap; gap:8px; align-items:center;">
                                <span style="font-size:12px; font-weight:800; color:#475569; margin-right:6px;"><i class="fas fa-chair text-amber-500 mr-1"></i> Class Seats:</span>
                                <?php foreach ($class_seats as $cs): ?>
                                    <span style="font-size:11.5px; font-weight:700; padding:3px 10px; border-radius:20px; background:<?php echo ($cs['available'] !== null && $cs['available'] <= 3) ? '#fee2e2; color:#991b1b;' : '#f1f5f9; color:#334155;'; ?>">
                                        <?= htmlspecialchars($cs['name']) ?>:
                                        <?php if ($cs['available'] !== null): ?>
                                            <?= $cs['available'] ?> free / <?= $cs['capacity'] ?>
                                        <?php else: ?>
                                            <?= $cs['enrolled'] ?> enrolled
                                        <?php endif; ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (empty($applications)): ?>
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h3 class="text-base font-bold text-slate-700">No Online Applications</h3>
                                <p class="text-sm mt-1">There are currently no online admission applications for this branch.</p>
                            </div>
                        <?php else: ?>
                            <form method="POST" action="<?= site_url('institution/admission_online') ?>" id="bulkApproveForm" style="margin:0;">
                                <input type="hidden" name="action" value="bulk_approve">
                                <div style="padding:10px 16px; background:#eff6ff; border-bottom:1px solid #bfdbfe; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                                    <span style="font-size:12px; font-weight:700; color:#1e3a8a;"><span id="oaSelCnt">0</span> application(s) selected</span>
                                    <button type="submit" class="btn-action btn-approve" onclick="return confirm('Bulk approve selected applications? Credentials & welcome SMS will be sent automatically.');"><i class="fas fa-check-double"></i> Bulk Approve Selected</button>
                                </div>
                            </form>
                            <div class="overflow-x-auto">
                                <table class="custom-table">
                                    <thead>
                                        <tr>
                                            <th style="width:36px;"><input type="checkbox" onchange="document.querySelectorAll('.oa-chk').forEach(c=>{c.checked=this.checked;}); oaUpdateCnt();"></th>
                                            <th>Application No</th>
                                            <th>Applicant Name</th>
                                            <th>Class / Cat</th>
                                            <th>Gender / DOB</th>
                                            <th>Guardian & Phone</th>
                                            <th>Apply Date</th>
                                            <th>Status</th>
                                            <th style="text-align: right;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($applications as $app): ?>
                                            <tr>
                                                <td>
                                                    <?php if ($app->status !== 'approved'): ?>
                                                        <input type="checkbox" form="bulkApproveForm" name="app_ids[]" value="<?= $app->id ?>" class="oa-chk" onchange="oaUpdateCnt()">
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="font-mono font-bold text-amber-600 bg-amber-50 px-2.5 py-1 rounded-md text-xs border border-amber-200">
                                                        <?= htmlspecialchars((string)($app->admission_no ?? '')) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="font-bold text-slate-900"><?= htmlspecialchars($app->first_name . ' ' . $app->last_name) ?></div>
                                                    <div class="text-xs text-slate-400"><?= htmlspecialchars($app->email ?: 'No email') ?></div>
                                                </td>
                                                <td>
                                                    <div class="font-medium text-slate-800"><?= htmlspecialchars($app->class_name ?: 'General') ?></div>
                                                    <div class="text-xs text-slate-400"><?= htmlspecialchars($app->category_name ?: 'Regular') ?></div>
                                                </td>
                                                <td>
                                                    <span class="capitalize text-slate-700"><?= htmlspecialchars($app->gender ?: '-') ?></span>
                                                    <div class="text-xs text-slate-400"><?= !empty($app->dob) ? date('d M Y', strtotime($app->dob)) : (!empty($app->date_of_birth) ? date('d M Y', strtotime($app->date_of_birth)) : '-') ?></div>
                                                </td>
                                                <td>
                                                    <div class="font-semibold text-slate-800"><?= htmlspecialchars($app->guardian_name ?: '-') ?></div>
                                                    <div class="text-xs text-blue-600 font-mono"><i class="fas fa-phone-alt text-[10px] mr-1"></i><?= htmlspecialchars($app->phone ?: $app->guardian_phone ?: '-') ?></div>
                                                </td>
                                                <td>
                                                    <div class="text-xs text-slate-600"><?= date('d M Y', strtotime($app->admission_date ?: $app->created_at)) ?></div>
                                                </td>
                                                <td>
                                                    <?php if ($app->status === 'approved'): ?>
                                                        <span class="badge-status badge-approved"><i class="fas fa-check text-[10px] mr-1"></i>Approved</span>
                                                    <?php elseif ($app->status === 'rejected'): ?>
                                                        <span class="badge-status badge-rejected"><i class="fas fa-times text-[10px] mr-1"></i>Rejected</span>
                                                    <?php else: ?>
                                                        <span class="badge-status badge-pending"><i class="fas fa-hourglass-half text-[10px] mr-1"></i>Pending</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td style="text-align: right; white-space: nowrap; width: 1%; min-width: 220px;">
                                                    <div style="display: inline-flex; flex-direction: row; flex-wrap: nowrap; align-items: center; justify-content: flex-end; gap: 6px;">
                                                        <?php if ($app->status !== 'approved'): ?>
                                                            <form method="POST" action="<?= site_url('institution/admission_online') ?>" style="display: inline-block; margin: 0; vertical-align: middle;" onsubmit="return confirm('Approve this online application?');">
                                                                <input type="hidden" name="action" value="approve">
                                                                <input type="hidden" name="id" value="<?= $app->id ?>">
                                                                <button type="submit" class="btn-action btn-approve" title="Approve Student" style="white-space: nowrap;">
                                                                    <i class="fas fa-check"></i> Approve
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>

                                                        <?php if ($app->status !== 'rejected'): ?>
                                                            <form method="POST" action="<?= site_url('institution/admission_online') ?>" style="display: inline-block; margin: 0; vertical-align: middle;" onsubmit="return confirm('Reject this application?');">
                                                                <input type="hidden" name="action" value="reject">
                                                                <input type="hidden" name="id" value="<?= $app->id ?>">
                                                                <button type="submit" class="btn-action btn-reject" title="Reject Application" style="white-space: nowrap;">
                                                                    <i class="fas fa-times"></i> Reject
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>

                                                        <form method="POST" action="<?= site_url('institution/admission_online') ?>" style="display: inline-block; margin: 0; vertical-align: middle;" onsubmit="return confirm('Delete this application permanently?');">
                                                            <input type="hidden" name="action" value="delete">
                                                            <input type="hidden" name="id" value="<?= $app->id ?>">
                                                            <button type="submit" class="btn-action btn-delete" title="Delete" style="white-space: nowrap;">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </main>
    </div>
<script>
function oaUpdateCnt() {
    const n = document.querySelectorAll('.oa-chk:checked').length;
    const el = document.getElementById('oaSelCnt');
    if (el) el.textContent = n;
}
</script>
</body>
</html>
