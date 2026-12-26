<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Domain & URL Requests')); ?>
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 18px 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.04);
        }
        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .card-panel {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03);
            margin-bottom: 24px;
        }
        
        .toolbar-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .filter-tabs {
            display: flex;
            gap: 6px;
            background: #f8fafc;
            padding: 4px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }
        .filter-tab {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            border: none;
            background: transparent;
            transition: all 0.2s;
        }
        .filter-tab.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .search-box {
            position: relative;
            min-width: 260px;
        }
        .search-box input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            outline: none;
            transition: border 0.2s;
        }
        .search-box input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .table-responsive { width: 100%; overflow-x: auto; }
        table { width: 100%; min-width: 950px; border-collapse: separate; border-spacing: 0; text-align: left; }
        th { font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; padding: 14px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
        td { padding: 16px; font-size: 13.5px; border-bottom: 1px solid #f1f5f9; color: #1e293b; vertical-align: top; }

        .status-badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; text-transform: capitalize; }
        .badge-pending { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
        .badge-approved { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-rejected { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
        .badge-none { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

        .btn-approve {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff; padding: 6px 12px; border: none; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2); transition: all 0.2s;
        }
        .btn-approve:hover { transform: translateY(-1px); box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3); }

        .btn-reject {
            background: #ffffff; color: #ef4444; border: 1px solid #fca5a5; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all 0.2s;
        }
        .btn-reject:hover { background: #fef2f2; }

        .btn-xs-approve { background: #10b981; color: #fff; border: none; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; cursor: pointer; }
        .btn-xs-reject { background: #fee2e2; color: #ef4444; border: 1px solid #fca5a5; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; cursor: pointer; }
        .btn-xs-approve:hover { background: #059669; }
        .btn-xs-reject:hover { background: #fecaca; }

        /* Modal Overlay */
        .modal-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6); display: none; align-items: center; justify-content: center;
            z-index: 9999; padding: 16px; backdrop-filter: blur(4px);
        }
        .modal-overlay.show { display: flex; }
        .modal-box { background: #ffffff; width: 100%; max-width: 480px; border-radius: 16px; padding: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); }
    </style>
</head>
<body>
    <?php $this->load->view('admin/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('admin/includes/header'); ?>

        <main class="content-container">
                <div style="margin-bottom: 24px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;">
                    <div>
                        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Domain & URL Alias Requests</h1>
                        <p style="color:#64748b; font-size:14px;">Review, approve, or reject institution custom domain and homepage URL slug requests.</p>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600; display:flex; align-items:center; gap:10px;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div style="background:#fee2e2; color:#b91c1c; border:1px solid #fca5a5; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600; display:flex; align-items:center; gap:10px;">
                        <i class="fa-solid fa-circle-exclamation"></i> <?php echo html_escape($error); ?>
                    </div>
                <?php endif; ?>

                <?php
                // Pre-calculate statistics
                $total_requests = count($requests ?? []);
                $pending_count = 0;
                $approved_count = 0;
                $rejected_count = 0;

                if (!empty($requests)) {
                    foreach ($requests as $req) {
                        $a_st = $req->alias_status ?? 'none';
                        $d_st = $req->custom_domain_status ?? 'none';
                        if ($a_st === 'pending' || $d_st === 'pending') {
                            $pending_count++;
                        } elseif ($a_st === 'approved' || $d_st === 'approved') {
                            $approved_count++;
                        } elseif ($a_st === 'rejected' || $d_st === 'rejected') {
                            $rejected_count++;
                        }
                    }
                }
                ?>

                <!-- Stat Summary Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div>
                            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Total Requests</div>
                            <div style="font-size:24px; font-weight:800; color:#0f172a; margin-top:2px;"><?php echo $total_requests; ?></div>
                        </div>
                        <div class="stat-icon" style="background:#eff6ff; color:#2563eb;">
                            <i class="fa-solid fa-globe"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div>
                            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Pending Review</div>
                            <div style="font-size:24px; font-weight:800; color:#d97706; margin-top:2px;"><?php echo $pending_count; ?></div>
                        </div>
                        <div class="stat-icon" style="background:#fffbeb; color:#d97706;">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div>
                            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Approved</div>
                            <div style="font-size:24px; font-weight:800; color:#16a34a; margin-top:2px;"><?php echo $approved_count; ?></div>
                        </div>
                        <div class="stat-icon" style="background:#dcfce7; color:#16a34a;">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div>
                            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Rejected</div>
                            <div style="font-size:24px; font-weight:800; color:#dc2626; margin-top:2px;"><?php echo $rejected_count; ?></div>
                        </div>
                        <div class="stat-icon" style="background:#fee2e2; color:#dc2626;">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </div>
                    </div>
                </div>

                <div class="card-panel">
                    <!-- Toolbar & Search -->
                    <div class="toolbar-box">
                        <div class="filter-tabs">
                            <button class="filter-tab active" onclick="filterRequests('all', this)">All (<?php echo $total_requests; ?>)</button>
                            <button class="filter-tab" onclick="filterRequests('pending', this)">Pending (<?php echo $pending_count; ?>)</button>
                            <button class="filter-tab" onclick="filterRequests('approved', this)">Approved (<?php echo $approved_count; ?>)</button>
                            <button class="filter-tab" onclick="filterRequests('rejected', this)">Rejected (<?php echo $rejected_count; ?>)</button>
                        </div>
                        <div class="search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="requestSearchInput" onkeyup="searchRequests()" placeholder="Search institution or domain...">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="requestsTable">
                            <thead>
                                <tr>
                                    <th>Institution</th>
                                    <th>Requested Homepage URL Slug</th>
                                    <th>Requested Custom Domain</th>
                                    <th>Overall Status</th>
                                    <th style="text-align:right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($requests)): ?>
                                    <?php foreach ($requests as $r): ?>
                                        <?php
                                        $a_status = $r->alias_status ?? 'none';
                                        $d_status = $r->custom_domain_status ?? 'none';
                                        
                                        $is_pending = ($a_status === 'pending' || $d_status === 'pending');
                                        $is_approved = ($a_status === 'approved' || $d_status === 'approved');
                                        $is_rejected = ($a_status === 'rejected' || $d_status === 'rejected');

                                        $row_group_status = 'other';
                                        if ($is_pending) {
                                            $row_group_status = 'pending';
                                        } elseif ($is_approved) {
                                            $row_group_status = 'approved';
                                        } elseif ($is_rejected) {
                                            $row_group_status = 'rejected';
                                        }
                                        ?>
                                        <tr class="request-row" data-status="<?php echo $row_group_status; ?>">
                                            <td>
                                                <strong class="searchable-name" style="display:block; font-size:14.5px; color:#0f172a;"><?php echo html_escape((string)($r->school_name ?? '')); ?></strong>
                                                <?php if (!empty($r->branch_name)): ?>
                                                    <span style="font-size:12px; color:#64748b; display:block;"><?php echo html_escape((string)($r->branch_name ?? '')); ?></span>
                                                <?php endif; ?>
                                                <span style="font-size:12px; color:#94a3b8;"><i class="fa-solid fa-envelope"></i> <?php echo html_escape((string)($r->email ?? '')); ?></span>
                                            </td>

                                            <!-- Requested Alias URL -->
                                            <td>
                                                <?php if (!empty($r->requested_alias_url)): ?>
                                                    <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                                                        <span class="searchable-alias" style="font-weight:700; color:#0f172a; font-family:monospace; background:#f1f5f9; padding:2px 8px; border-radius:6px;">
                                                            /<?php echo html_escape((string)($r->requested_alias_url ?? '')); ?>
                                                        </span>
                                                        <span class="status-badge badge-<?php echo strtolower($a_status); ?>">
                                                            <?php echo ucfirst($a_status); ?>
                                                        </span>
                                                    </div>

                                                    <?php if (!empty($r->alias_rejection_reason) && $a_status === 'rejected'): ?>
                                                        <div style="font-size:11.5px; color:#b91c1c; margin-top:4px; max-width:220px; background:#fef2f2; padding:4px 8px; border-radius:6px; border:1px solid #fecaca;">
                                                            <i class="fa-solid fa-circle-info"></i> Reason: <?php echo html_escape((string)($r->alias_rejection_reason ?? '')); ?>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($a_status === 'approved' && !empty($r->alias_url)): ?>
                                                        <a href="<?php echo base_url($r->alias_url); ?>" target="_blank" style="font-size:12px; color:#2563eb; text-decoration:none; font-weight:600; display:inline-block; margin-top:4px;">
                                                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Visit Homepage
                                                        </a>
                                                    <?php endif; ?>

                                                    <!-- Targeted Alias Action buttons -->
                                                    <?php if ($a_status === 'pending'): ?>
                                                        <div style="margin-top:6px; display:flex; gap:4px;">
                                                            <form action="<?php echo site_url('admin/domain_requests'); ?>" method="POST" style="display:inline;">
                                                                <input type="hidden" name="action" value="approve">
                                                                <input type="hidden" name="target" value="alias">
                                                                <input type="hidden" name="id" value="<?php echo $r->id; ?>">
                                                                <button type="submit" class="btn-xs-approve" title="Approve Alias Only"><i class="fa-solid fa-check"></i> Approve Alias</button>
                                                            </form>
                                                            <button type="button" class="btn-xs-reject" onclick="openRejectModal(<?php echo $r->id; ?>, '<?php echo html_escape(addslashes($r->school_name)); ?>', 'alias', '/<?php echo html_escape(addslashes($r->requested_alias_url)); ?>')">
                                                                <i class="fa-solid fa-xmark"></i> Reject
                                                            </button>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span style="color:#94a3b8; font-size:13px;">No alias requested</span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Requested Custom Domain -->
                                            <td>
                                                <?php if (!empty($r->requested_custom_domain)): ?>
                                                    <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                                                        <span class="searchable-domain" style="font-weight:700; color:#0f172a; font-family:monospace; background:#eff6ff; padding:2px 8px; border-radius:6px; border:1px solid #dbeafe;">
                                                            <?php echo html_escape((string)($r->requested_custom_domain ?? '')); ?>
                                                        </span>
                                                        <span class="status-badge badge-<?php echo strtolower($d_status); ?>">
                                                            <?php echo ucfirst($d_status); ?>
                                                        </span>
                                                    </div>

                                                    <?php if (!empty($r->custom_domain_rejection_reason) && $d_status === 'rejected'): ?>
                                                        <div style="font-size:11.5px; color:#b91c1c; margin-top:4px; max-width:220px; background:#fef2f2; padding:4px 8px; border-radius:6px; border:1px solid #fecaca;">
                                                            <i class="fa-solid fa-circle-info"></i> Reason: <?php echo html_escape((string)($r->custom_domain_rejection_reason ?? '')); ?>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($d_status === 'approved' && !empty($r->custom_domain)): ?>
                                                        <a href="http://<?php echo html_escape((string)($r->custom_domain ?? '')); ?>" target="_blank" style="font-size:12px; color:#2563eb; text-decoration:none; font-weight:600; display:inline-block; margin-top:4px;">
                                                            <i class="fa-solid fa-globe"></i> Visit Domain
                                                        </a>
                                                    <?php endif; ?>

                                                    <!-- Targeted Domain Action buttons -->
                                                    <?php if ($d_status === 'pending'): ?>
                                                        <div style="margin-top:6px; display:flex; gap:4px;">
                                                            <form action="<?php echo site_url('admin/domain_requests'); ?>" method="POST" style="display:inline;">
                                                                <input type="hidden" name="action" value="approve">
                                                                <input type="hidden" name="target" value="domain">
                                                                <input type="hidden" name="id" value="<?php echo $r->id; ?>">
                                                                <button type="submit" class="btn-xs-approve" title="Approve Domain Only"><i class="fa-solid fa-check"></i> Approve Domain</button>
                                                            </form>
                                                            <button type="button" class="btn-xs-reject" onclick="openRejectModal(<?php echo $r->id; ?>, '<?php echo html_escape(addslashes($r->school_name)); ?>', 'domain', '<?php echo html_escape(addslashes($r->requested_custom_domain)); ?>')">
                                                                <i class="fa-solid fa-xmark"></i> Reject
                                                            </button>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span style="color:#94a3b8; font-size:13px;">No domain requested</span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Overall Status -->
                                            <td>
                                                <?php if ($a_status === 'pending' || $d_status === 'pending'): ?>
                                                    <span class="status-badge badge-pending">
                                                        <i class="fa-solid fa-clock"></i> Pending Review
                                                    </span>
                                                <?php elseif ($a_status === 'approved' && $d_status === 'approved'): ?>
                                                    <span class="status-badge badge-approved">
                                                        <i class="fa-solid fa-circle-check"></i> Fully Approved
                                                    </span>
                                                <?php elseif ($a_status === 'approved' || $d_status === 'approved'): ?>
                                                    <span class="status-badge badge-approved">
                                                        <i class="fa-solid fa-circle-check"></i> Partially Approved
                                                    </span>
                                                <?php elseif ($a_status === 'rejected' || $d_status === 'rejected'): ?>
                                                    <span class="status-badge badge-rejected">
                                                        <i class="fa-solid fa-circle-xmark"></i> Rejected
                                                    </span>
                                                <?php else: ?>
                                                    <span class="status-badge badge-none">No Request</span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Actions -->
                                            <td style="text-align:right;">
                                                <div style="display:flex; justify-content:flex-end; gap:8px; flex-wrap:wrap;">
                                                    <?php if ($is_pending): ?>
                                                        <form action="<?php echo site_url('admin/domain_requests'); ?>" method="POST" onsubmit="return confirm('Approve pending request(s) for <?php echo html_escape(addslashes($r->school_name)); ?>?');">
                                                            <input type="hidden" name="action" value="approve">
                                                            <input type="hidden" name="id" value="<?php echo $r->id; ?>">
                                                            <button type="submit" class="btn-approve">
                                                                <i class="fa-solid fa-check"></i> Approve All Pending
                                                            </button>
                                                        </form>

                                                        <button type="button" class="btn-reject" onclick="openRejectModal(<?php echo $r->id; ?>, '<?php echo html_escape(addslashes($r->school_name)); ?>', 'all', 'All pending requests')">
                                                            <i class="fa-solid fa-xmark"></i> Reject
                                                        </button>
                                                    <?php else: ?>
                                                        <form action="<?php echo site_url('admin/domain_requests'); ?>" method="POST" onsubmit="return confirm('Re-approve domain request for <?php echo html_escape(addslashes($r->school_name)); ?>?');" style="display:inline;">
                                                            <input type="hidden" name="action" value="approve">
                                                            <input type="hidden" name="target" value="all">
                                                            <input type="hidden" name="id" value="<?php echo $r->id; ?>">
                                                            <button type="submit" class="btn-approve" style="background:#6366f1;" title="Force re-approve">
                                                                <i class="fa-solid fa-rotate-right"></i> Re-approve
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn-reject" onclick="openRejectModal(<?php echo $r->id; ?>, '<?php echo html_escape(addslashes($r->school_name)); ?>', 'all', 'Request')">
                                                            <i class="fa-solid fa-xmark"></i> Reject
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align:center; color:#94a3b8; padding:40px;">
                                            <i class="fa-solid fa-globe" style="font-size:32px; display:block; margin-bottom:10px; opacity:0.5;"></i>
                                            No domain or URL alias requests submitted yet.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
        </main>
        <?php $this->load->view('admin/includes/footer'); ?>
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="modal-overlay">
        <div class="modal-box">
            <h3 style="font-size:18px; font-weight:800; color:#0f172a; margin-bottom:12px;">Reject Domain / URL Request</h3>
            <p style="font-size:14px; color:#64748b; margin-bottom:16px;">Specify a reason for rejecting <strong id="rejectTargetLabel"></strong> for <strong id="rejectInstName"></strong>.</p>
            <form action="<?php echo site_url('admin/domain_requests'); ?>" method="POST">
                <input type="hidden" name="action" value="reject">
                <input type="hidden" name="id" id="rejectInstId">
                <input type="hidden" name="target" id="rejectTarget">
                <div style="margin-bottom:20px;">
                    <label style="font-size:13px; font-weight:700; color:#334155; display:block; margin-bottom:6px;">Rejection Reason (Optional)</label>
                    <textarea name="rejection_reason" class="form-control" rows="3" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:10px; outline:none;" placeholder="e.g. Domain DNS CNAME is not pointed to server IP yet."></textarea>
                </div>
                <div style="display:flex; justify-content:flex-end; gap:10px;">
                    <button type="button" onclick="closeRejectModal()" style="padding:10px 18px; background:#f1f5f9; color:#475569; border:none; border-radius:8px; font-weight:700; cursor:pointer;">Cancel</button>
                    <button type="submit" style="padding:10px 18px; background:#ef4444; color:#ffffff; border:none; border-radius:8px; font-weight:700; cursor:pointer;">Confirm Reject</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openRejectModal(id, name, target = 'all', label = '') {
            document.getElementById('rejectInstId').value = id;
            document.getElementById('rejectInstName').innerText = name;
            document.getElementById('rejectTarget').value = target;
            document.getElementById('rejectTargetLabel').innerText = label ? label : 'the request';
            document.getElementById('rejectModal').classList.add('show');
        }
        function closeRejectModal() {
            document.getElementById('rejectModal').classList.remove('show');
        }

        function filterRequests(status, btn) {
            document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const rows = document.querySelectorAll('.request-row');
            rows.forEach(row => {
                const rowStatus = row.getAttribute('data-status');
                if (status === 'all' || rowStatus === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function searchRequests() {
            const q = document.getElementById('requestSearchInput').value.toLowerCase().trim();
            const rows = document.querySelectorAll('.request-row');
            rows.forEach(row => {
                const name = row.querySelector('.searchable-name')?.innerText.toLowerCase() || '';
                const alias = row.querySelector('.searchable-alias')?.innerText.toLowerCase() || '';
                const domain = row.querySelector('.searchable-domain')?.innerText.toLowerCase() || '';

                if (name.includes(q) || alias.includes(q) || domain.includes(q)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
