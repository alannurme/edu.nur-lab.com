<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Offline Payments Verification Queue', 'institution' => $institution)); ?>
    <style>
        :root {
            --brand-primary: #f59e0b;
            --brand-primary-hover: #d97706;
            --brand-primary-light: #fffbeb;
            --brand-primary-soft: #fef3c7;
            --brand-dark: #0f172a;
            --text-heading: #1e293b;
            --text-body: #334155;
            --text-muted: #64748b;
            --border-soft: #e2e8f0;
            --bg-page: #f8fafc;
            --card-bg: #ffffff;
            --radius-md: 10px;
            --radius-lg: 16px;
            --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --shadow-hover: 0 10px 25px -3px rgba(15, 23, 42, 0.08);
        }

        body.dashboard-body {
            background-color: var(--bg-page);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--text-body);
        }

        /* Top Page Header */
        .page-header-wrap {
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
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin: 4px 0 0 0;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-action-outline {
            background: #ffffff;
            color: var(--text-body);
            border: 1px solid var(--border-soft);
            padding: 9px 16px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-action-outline:hover {
            background: #f1f5f9;
            color: var(--brand-dark);
        }

        .btn-compose-primary {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-compose-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.35);
            color: #ffffff;
        }

        /* KPI Metric Summary Cards */
        .kpi-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .kpi-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .kpi-icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .kpi-icon-amber  { background: #fef3c7; color: #d97706; }
        .kpi-icon-green  { background: #dcfce7; color: #15803d; }
        .kpi-icon-red    { background: #fee2e2; color: #dc2626; }
        .kpi-icon-blue   { background: #eff6ff; color: #2563eb; }

        .kpi-details .kpi-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .kpi-details .kpi-val {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        /* Main Content Card */
        .content-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
        }

        .card-header-bar {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            background: #ffffff;
        }

        .card-header-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        /* Filter Toolbar */
        .filter-form-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .status-select-input {
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            font-weight: 600;
            background: #f8fafc;
            color: var(--text-heading);
            min-width: 170px;
        }

        .status-select-input:focus {
            outline: none;
            border-color: var(--brand-primary);
            background: #ffffff;
        }

        .btn-filter-action {
            padding: 8px 16px;
            border-radius: 8px;
            background: var(--brand-dark);
            color: #ffffff;
            border: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-filter-action:hover {
            background: #1e293b;
        }

        /* Search Filter Toolbar */
        .table-search-bar {
            padding: 14px 22px;
            border-bottom: 1px solid var(--border-soft);
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-box-wrap {
            position: relative;
            flex: 1;
            min-width: 240px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input-box {
            width: 100%;
            padding: 8px 12px 8px 34px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            box-sizing: border-box;
            background: #f8fafc;
        }

        .search-input-box:focus {
            outline: none;
            border-color: var(--brand-primary);
            background: #ffffff;
        }

        /* Table */
        .table-responsive-box {
            width: 100%;
            overflow-x: auto;
        }

        .custom-tbl {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .custom-tbl th {
            background: #f8fafc;
            padding: 13px 20px;
            font-size: 11.5px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .custom-tbl td {
            padding: 14px 20px;
            font-size: 13px;
            color: var(--text-body);
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .custom-tbl tr:hover td {
            background: #f8fafc;
        }

        .student-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            color: #3730a3;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
        }

        .student-meta-block {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-name-text {
            font-weight: 700;
            color: var(--brand-dark);
            font-size: 13.5px;
        }

        .trx-ref-pill {
            font-size: 11.5px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-weight: 700;
            color: #1d4ed8;
            background: #eff6ff;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #bfdbfe;
            display: inline-block;
        }

        .amount-highlight {
            font-size: 15px;
            font-weight: 800;
            color: var(--brand-dark);
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pill.approved {
            background: #dcfce7;
            color: #15803d;
        }

        .status-pill.pending {
            background: #fef3c7;
            color: #b45309;
        }

        .status-pill.rejected {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-act-quick {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s ease;
        }

        .btn-approve-act {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .btn-approve-act:hover {
            background: #bbf7d0;
            color: #14532d;
        }

        .btn-reject-act {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .btn-reject-act:hover {
            background: #fecaca;
            color: #991b1b;
        }

        .empty-placeholder {
            text-align: center;
            padding: 50px 20px;
            color: var(--text-muted);
        }

        .empty-placeholder i {
            font-size: 44px;
            color: #cbd5e1;
            margin-bottom: 12px;
        }
    </style>
</head>
<body class="dashboard-body">

<div class="dashboard-wrapper" style="display: flex; min-height: 100vh;">
    <!-- Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Workspace Container -->
    <div class="main-content-wrap" style="flex: 1; display: flex; flex-direction: column; min-width: 0;">
        <!-- Top App Header -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <div class="content-body" style="padding: 24px; flex: 1;">
            
            <!-- Breadcrumbs / Top Actions -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-receipt" style="color: #f59e0b;"></i>
                        Offline Fee Payments Verification
                    </h1>
                    <p class="page-subtitle">Audit, verify and approve student offline bank slips, counter receipts and manual vouchers</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/accounting_offline_types'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-building-columns"></i> Manage Bank Channels
                    </a>
                    <a href="<?php echo site_url('institution/accounting_fees_invoice'); ?>" class="btn-compose-primary">
                        <i class="fa-solid fa-file-invoice-dollar"></i> Student Invoices
                    </a>
                </div>
            </div>

            <!-- Flash Alerts -->
            <?php if (!empty($success)): ?>
                <div style="background: #dcfce7; border: 1px solid #bbf7d0; color: #166534; padding: 12px 18px; border-radius: 12px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div style="background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 18px; border-radius: 12px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 16px;"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php
                $total_count = count($payments ?? []);
                $pending_count = 0;
                $approved_count = 0;
                $approved_amount = 0;
                $rejected_count = 0;

                foreach (($payments ?? []) as $p) {
                    if (($p->status ?? '') === 'approved') {
                        $approved_count++;
                        $approved_amount += floatval($p->amount ?? 0);
                    } elseif (($p->status ?? '') === 'rejected') {
                        $rejected_count++;
                    } else {
                        $pending_count++;
                    }
                }
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-amber">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Pending Verifications</div>
                        <div class="kpi-val"><?php echo number_format($pending_count); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-green">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Approved Slips</div>
                        <div class="kpi-val"><?php echo number_format($approved_count); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-blue">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Approved Volume</div>
                        <div class="kpi-val">৳<?php echo number_format($approved_amount, 2); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-red">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Rejected / Invalid</div>
                        <div class="kpi-val"><?php echo number_format($rejected_count); ?></div>
                    </div>
                </div>
            </div>

            <!-- Content Card -->
            <div class="content-card">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                        Offline Submissions Queue (<?php echo count($payments ?? []); ?>)
                    </h2>
                    <form class="filter-form-wrap" method="GET" action="<?php echo site_url('institution/accounting_offline_payments'); ?>">
                        <select name="status" class="status-select-input">
                            <option value="">All Verification Statuses</option>
                            <option value="pending" <?php echo ($status_filter == 'pending') ? 'selected' : ''; ?>>Pending Review Only</option>
                            <option value="approved" <?php echo ($status_filter == 'approved') ? 'selected' : ''; ?>>Approved Vouchers</option>
                            <option value="rejected" <?php echo ($status_filter == 'rejected') ? 'selected' : ''; ?>>Rejected Submissions</option>
                        </select>
                        <button type="submit" class="btn-filter-action">
                            <i class="fa-solid fa-filter"></i> Apply Filter
                        </button>
                    </form>
                </div>

                <!-- Table Search Toolbar -->
                <div class="table-search-bar">
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="paySearchBox" class="search-input-box" placeholder="Search student name, roll, trx reference or remarks..." onkeyup="filterPaymentTable()">
                    </div>
                    <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">
                        Showing: <span id="visiblePayCount" style="color: var(--brand-dark); font-weight: 800;"><?php echo count($payments ?? []); ?></span> payments
                    </div>
                </div>

                <div class="table-responsive-box">
                    <table class="custom-tbl" id="payTable">
                        <thead>
                            <tr>
                                <th style="width: 25%;">Student Details</th>
                                <th style="width: 18%;">Payment Channel</th>
                                <th style="width: 15%;">Transaction Ref</th>
                                <th style="width: 12%;">Amount</th>
                                <th style="width: 12%;">Deposit Date</th>
                                <th style="width: 10%;">Status</th>
                                <th style="width: 8%; text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($payments)): ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-placeholder">
                                            <i class="fa-solid fa-receipt"></i>
                                            <h4 style="margin: 0 0 6px 0; font-size: 15px; color: var(--brand-dark);">No Offline Payments Found</h4>
                                            <p style="margin: 0; font-size: 12.5px;">No offline payments found for the selected filter criteria.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($payments as $p): 
                                    $sname = trim(($p->first_name ?? '').' '.($p->last_name ?? ''));
                                    if (empty($sname)) { $sname = 'Student #' . ($p->student_id ?? 'N/A'); }
                                    $initial = strtoupper(substr($sname, 0, 1));
                                ?>
                                    <tr class="pay-row-item">
                                        <td>
                                            <div class="student-meta-block">
                                                <div class="student-avatar"><?php echo $initial; ?></div>
                                                <div>
                                                    <div class="student-name-text"><?php echo htmlspecialchars($sname); ?></div>
                                                    <div style="font-size: 11px; color: var(--text-muted);">
                                                        Roll: <strong><?php echo htmlspecialchars($p->roll_no ?: 'N/A'); ?></strong> &bull; Student ID: #<?php echo $p->student_id; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: var(--brand-dark); font-size: 13px;">
                                                <?php echo htmlspecialchars($p->payment_type_name ?: 'Bank Transfer'); ?>
                                            </div>
                                            <div style="font-size: 11px; color: var(--text-muted);">
                                                <?php echo htmlspecialchars($p->bank_name ?: 'Counter Deposit'); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="trx-ref-pill" title="Transaction / Slip Reference">
                                                <?php echo htmlspecialchars($p->transaction_reference ?: 'N/A'); ?>
                                            </span>
                                            <?php if (!empty($p->remarks)): ?>
                                                <div style="font-size: 11px; color: #64748b; margin-top: 3px;" title="<?php echo htmlspecialchars((string)($p->remarks ?? '')); ?>">
                                                    <?php echo htmlspecialchars(substr((string)($p->remarks ?? ''), 0, 30)); ?>...
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="amount-highlight">
                                                ৳<?php echo number_format(floatval($p->amount ?? 0), 2); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 600; color: var(--brand-dark); font-size: 12.5px;">
                                                <?php echo date('d M, Y', strtotime($p->payment_date)); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($p->status === 'approved'): ?>
                                                <span class="status-pill approved">
                                                    <i class="fa-solid fa-circle-check"></i> Approved
                                                </span>
                                            <?php elseif ($p->status === 'rejected'): ?>
                                                <span class="status-pill rejected">
                                                    <i class="fa-solid fa-circle-xmark"></i> Rejected
                                                </span>
                                            <?php else: ?>
                                                <span class="status-pill pending">
                                                    <i class="fa-solid fa-clock"></i> Pending
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <?php if ($p->status === 'pending'): ?>
                                                <form method="POST" action="<?php echo site_url('institution/accounting_offline_payments'); ?>" style="display: inline;" onsubmit="return confirm('Approve this fee deposit voucher?');">
                                                    <input type="hidden" name="action" value="status_update">
                                                    <input type="hidden" name="payment_id" value="<?php echo $p->id; ?>">
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="btn-act-quick btn-approve-act" title="Approve Payment">
                                                        <i class="fa-solid fa-check"></i> Approve
                                                    </button>
                                                </form>
                                                <form method="POST" action="<?php echo site_url('institution/accounting_offline_payments'); ?>" style="display: inline;" onsubmit="return confirm('Reject this payment request?');">
                                                    <input type="hidden" name="action" value="status_update">
                                                    <input type="hidden" name="payment_id" value="<?php echo $p->id; ?>">
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="btn-act-quick btn-reject-act" title="Reject Payment">
                                                        <i class="fa-solid fa-xmark"></i> Reject
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span style="font-size: 11.5px; font-weight: 700; color: #94a3b8; padding: 4px 8px; background: #f1f5f9; border-radius: 6px;">
                                                    Audited
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
function filterPaymentTable() {
    const q = document.getElementById('paySearchBox').value.toLowerCase();
    const rows = document.querySelectorAll('.pay-row-item');
    let visible = 0;

    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        if (text.includes(q)) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });

    document.getElementById('visiblePayCount').textContent = visible;
}
</script>

</body>
</html>
