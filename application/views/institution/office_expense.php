<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'New Expense Voucher - Office Accounting', 'institution' => $institution)); ?>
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

        /* KPI Metric Cards */
        .kpi-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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

        .kpi-metric-info {
            flex: 1;
        }

        .kpi-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .kpi-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.1;
        }

        /* Main Workspace Split Grid */
        .expense-grid-layout {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .expense-grid-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Card Container */
        .dashboard-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
        }

        .card-header-clean {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
        }

        .card-header-clean h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body-padded {
            padding: 24px;
        }

        /* Form Inputs */
        .form-grid-inner {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        @media (max-width: 640px) {
            .form-grid-inner {
                grid-template-columns: 1fr;
            }
        }

        .form-group-custom {
            margin-bottom: 0;
        }

        .form-group-full {
            grid-column: span 2;
        }

        @media (max-width: 640px) {
            .form-group-full {
                grid-column: span 1;
            }
        }

        .form-group-custom label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-group-custom label .req {
            color: #ef4444;
            margin-left: 2px;
        }

        .form-control-custom {
            width: 100%;
            padding: 11px 14px;
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            color: var(--text-heading);
            font-size: 13.5px;
            transition: all 0.2s ease;
            box-sizing: border-box;
            outline: none;
        }

        .form-control-custom:focus {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
        }

        .form-hint {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 5px;
        }

        .btn-expense-submit {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #ffffff;
            border: none;
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.25);
            transition: all 0.2s ease;
        }

        .btn-expense-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(239, 68, 68, 0.35);
        }

        /* Account Quick List Sidebar */
        .account-quick-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid var(--border-soft);
            margin-bottom: 10px;
            background: #fafbfc;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .account-quick-item:hover {
            border-color: #ef4444;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.08);
        }

        .account-quick-item.selected {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .quick-acc-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--brand-dark);
        }

        .quick-acc-num {
            font-size: 11px;
            color: var(--text-muted);
            font-family: monospace;
        }

        .quick-acc-balance {
            font-size: 13.5px;
            font-weight: 800;
            color: #059669;
            text-align: right;
        }

        /* Alert Banners */
        .alert-banner {
            border-radius: var(--radius-md);
            padding: 14px 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13.5px;
            font-weight: 600;
        }

        .alert-banner.success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-banner.error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body class="dashboard-body">

<div class="app-layout">
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>
    
    <div class="main-content-wrapper">
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <div class="page-content" style="padding: 28px;">
            
            <!-- Breadcrumb & Top Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <span style="display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:10px; background:linear-gradient(135deg, #fee2e2, #fecaca); color:#dc2626;">
                            <i class="fa-solid fa-receipt"></i>
                        </span>
                        New Office Expense
                    </h1>
                    <p class="page-subtitle">Record daily campus operating bills, utility payments, faculty refreshments, or vendor disbursements</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/office_account'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-building-columns"></i> Office Accounts
                    </a>
                    <a href="<?php echo site_url('institution/office_deposit'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-arrow-down" style="color: #10b981;"></i> New Deposit
                    </a>
                    <a href="<?php echo site_url('institution/office_transactions'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-list-check"></i> Transaction Logs
                    </a>
                </div>
            </div>

            <!-- Alerts -->
            <?php if (!empty($success)): ?>
                <div class="alert-banner success">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
                    <span><?php echo $success; ?></span>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert-banner error">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 16px;"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>

            <?php
            // Calculate active ledgers summary
            $active_accounts_count = !empty($accounts) ? count($accounts) : 0;
            $active_heads_count    = !empty($voucher_heads) ? count($voucher_heads) : 0;
            $total_liquid_balance  = 0.00;
            if (!empty($accounts)) {
                foreach ($accounts as $acc) {
                    $total_liquid_balance += floatval($acc->current_balance ?? 0);
                }
            }
            ?>

            <!-- KPI Metric Summary Row -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Disbursement Accounts</div>
                        <div class="kpi-value"><?php echo $active_accounts_count; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef2f2; color: #dc2626;">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Expense Heads Configured</div>
                        <div class="kpi-value"><?php echo $active_heads_count; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-vault"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Available Treasury Balance</div>
                        <div class="kpi-value" style="color: #059669;">৳<?php echo number_format($total_liquid_balance, 2); ?></div>
                    </div>
                </div>
            </div>

            <!-- Main Layout: Expense Voucher Form (Left) + Quick Accounts Balance List (Right) -->
            <div class="expense-grid-layout">
                
                <!-- Expense Voucher Form -->
                <div class="dashboard-card">
                    <div class="card-header-clean">
                        <h3>
                            <i class="fa-solid fa-file-invoice" style="color: #ef4444;"></i>
                            Expense Voucher Entry
                        </h3>
                        <span style="font-size: 12px; font-weight: 700; background: #fee2e2; color: #dc2626; padding: 4px 10px; border-radius: 12px;">
                            Auto Voucher ID
                        </span>
                    </div>

                    <div class="card-body-padded">
                        <form method="POST" action="<?php echo base_url('institution/office_expense'); ?>" id="expenseForm">
                            <div class="form-grid-inner">
                                
                                <div class="form-group-custom">
                                    <label>Pay From Account <span class="req">*</span></label>
                                    <select name="account_id" id="accountSelect" class="form-control-custom" required>
                                        <option value="">-- Choose Source Account --</option>
                                        <?php if (!empty($accounts)): ?>
                                            <?php foreach ($accounts as $acc): ?>
                                                <option value="<?php echo $acc->id; ?>" data-balance="<?php echo $acc->current_balance; ?>">
                                                    <?php echo htmlspecialchars((string)($acc->account_name ?? '')); ?> 
                                                    (৳<?php echo number_format(floatval($acc->current_balance ?? 0), 2); ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <div class="form-hint">Selected bank or cash account will be debited.</div>
                                </div>

                                <div class="form-group-custom">
                                    <label>Expense Head (Category) <span class="req">*</span></label>
                                    <select name="voucher_head_id" class="form-control-custom" required>
                                        <option value="">-- Select Expense Purpose --</option>
                                        <?php if (!empty($voucher_heads)): ?>
                                            <?php foreach ($voucher_heads as $vh): ?>
                                                <option value="<?php echo $vh->id; ?>"><?php echo htmlspecialchars((string)($vh->name ?? '')); ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <div class="form-hint">Operating expense category for audit reports.</div>
                                </div>

                                <div class="form-group-custom">
                                    <label>Expense Amount (৳) <span class="req">*</span></label>
                                    <input type="number" step="0.01" min="1" name="amount" id="expenseAmount" class="form-control-custom" placeholder="e.g. 3500.00" required>
                                </div>

                                <div class="form-group-custom">
                                    <label>Expense Date <span class="req">*</span></label>
                                    <input type="date" name="date" class="form-control-custom" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>

                                <div class="form-group-custom">
                                    <label>Payment Method</label>
                                    <select name="pay_via" class="form-control-custom">
                                        <option value="Cash">Cash In Hand</option>
                                        <option value="Cheque">Bank Cheque</option>
                                        <option value="Bank Transfer">Bank Transfer / BEFTN</option>
                                        <option value="bKash">bKash</option>
                                        <option value="Nagad">Nagad</option>
                                        <option value="Rocket">Rocket</option>
                                    </select>
                                </div>

                                <div class="form-group-custom">
                                    <label>Bill / Voucher / Memo #</label>
                                    <input type="text" name="reference" class="form-control-custom" placeholder="e.g. Bill #8394 or Memo #">
                                </div>

                                <div class="form-group-custom form-group-full">
                                    <label>Expense Description / Justification</label>
                                    <textarea name="description" class="form-control-custom" rows="3" placeholder="Provide items purchased, vendor details, or justification for this payment..."></textarea>
                                </div>

                            </div>

                            <div style="margin-top: 24px; display: flex; align-items: center; justify-content: space-between; border-top: 1px solid var(--border-soft); padding-top: 20px;">
                                <div style="font-size: 13px; color: var(--text-muted);">
                                    <i class="fa-solid fa-shield-halved" style="margin-right: 4px;"></i> Balance will be deducted immediately.
                                </div>
                                <button type="submit" class="btn-expense-submit">
                                    <i class="fa-solid fa-check"></i> Post & Debit Expense
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right: Active Accounts Quick Card -->
                <div class="dashboard-card">
                    <div class="card-header-clean">
                        <h3>
                            <i class="fa-solid fa-vault" style="color: var(--brand-primary);"></i>
                            Disbursement Source
                        </h3>
                    </div>
                    <div class="card-body-padded">
                        <div style="font-size: 12.5px; color: var(--text-muted); margin-bottom: 14px;">
                            Click any ledger to select it as the payment source:
                        </div>
                        <?php if (!empty($accounts)): ?>
                            <?php foreach ($accounts as $acc): ?>
                                <div class="account-quick-item" onclick="selectSourceAccount(<?php echo $acc->id; ?>)">
                                    <div>
                                        <div class="quick-acc-title"><?php echo htmlspecialchars((string)($acc->account_name ?? '')); ?></div>
                                        <div class="quick-acc-num"><?php echo htmlspecialchars($acc->account_number ?: 'Petty Cash'); ?></div>
                                    </div>
                                    <div class="quick-acc-balance" style="color: <?php echo ($acc->current_balance > 0) ? '#059669' : '#dc2626'; ?>;">
                                        ৳<?php echo number_format(floatval($acc->current_balance ?? 0), 2); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="text-align: center; padding: 24px 10px; color: var(--text-muted); font-size: 13px;">
                                No active accounts found.
                                <div style="margin-top: 8px;">
                                    <a href="<?php echo site_url('institution/office_account'); ?>" style="color: var(--brand-primary); font-weight: 700; text-decoration: none;">Create an account &rarr;</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<script>
    function selectSourceAccount(accountId) {
        const select = document.getElementById('accountSelect');
        if (select) {
            select.value = accountId;
            document.querySelectorAll('.account-quick-item').forEach(item => item.classList.remove('selected'));
            event.currentTarget?.classList.add('selected');
        }
    }
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const amtEl = document.getElementById('expenseAmount');
    const form = amtEl ? amtEl.closest('form') : null;
    if (!form) return;
    form.setAttribute('enctype', 'multipart/form-data');
    const words = document.createElement('div');
    words.style.cssText = 'font-size:11.5px;color:#dc2626;font-weight:700;margin-top:4px;';
    amtEl.parentNode.appendChild(words);
    const toWords = n => {
        n = Math.floor(Number(n) || 0); if (!n) return '';
        const a=['','One','Two','Three','Four','Five','Six','Seven','Eight','Nine','Ten','Eleven','Twelve','Thirteen','Fourteen','Fifteen','Sixteen','Seventeen','Eighteen','Nineteen'], b=['','','Twenty','Thirty','Forty','Fifty','Sixty','Seventy','Eighty','Ninety'];
        const f = x => x<20?a[x]:x<100?b[Math.floor(x/10)]+(x%10?' '+a[x%10]:''):x<1000?a[Math.floor(x/100)]+' Hundred'+(x%100?' '+f(x%100):''):x<100000?f(Math.floor(x/1000))+' Thousand'+(x%1000?' '+f(x%1000):''):x<10000000?f(Math.floor(x/100000))+' Lakh'+(x%100000?' '+f(x%100000):''):f(Math.floor(x/10000000))+' Crore'+(x%10000000?' '+f(x%10000000):'');
        return 'In Words: ' + f(n) + ' Taka Only';
    };
    amtEl.addEventListener('input', () => { words.textContent = toWords(amtEl.value); });

    const heads = <?php echo json_encode(array_map(function($h){ return array('id'=>intval($h->id),'name'=>$h->name); }, $voucher_heads ?? []), JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    const extra = document.createElement('div');
    extra.style.cssText = 'margin:12px 0;padding:12px;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;font-size:12px;';
    extra.innerHTML = `<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
        <strong><i class="fa-solid fa-hashtag"></i> Auto Voucher: <span style="color:#dc2626;"><?php echo html_escape($auto_voucher ?? ''); ?></span></strong>
        <button type="button" id="addExpLineBtn" style="padding:4px 10px;font-size:11.5px;font-weight:700;border-radius:6px;border:1px solid #dc2626;background:#fff;color:#dc2626;cursor:pointer;">+ Add Extra Head Line</button>
    </div>
    <input type="hidden" name="voucher_no" value="<?php echo html_escape($auto_voucher ?? ''); ?>">
    <div id="expExtraLines"></div>
    <div style="margin-top:8px;"><label style="font-weight:700;">Attachment (Bill/Scan):</label> <input type="file" name="voucher_file" accept=".pdf,.jpg,.jpeg,.png,.webp"></div>`;
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) submitBtn.parentNode.insertBefore(extra, submitBtn);
    document.getElementById('addExpLineBtn').onclick = () => {
        const row = document.createElement('div');
        row.style.cssText = 'display:grid;grid-template-columns:1.4fr 1fr 1.2fr auto;gap:6px;margin-bottom:6px;';
        row.innerHTML = `<select name="line_head_ids[]" style="padding:5px;border:1px solid #cbd5e1;border-radius:6px;"><option value="">Head…</option>${heads.map(h=>`<option value="${h.id}">${h.name}</option>`).join('')}</select>
            <input type="number" step="0.01" name="line_amounts[]" placeholder="Amount" style="padding:5px;border:1px solid #cbd5e1;border-radius:6px;">
            <input type="text" name="line_descs[]" placeholder="Note" style="padding:5px;border:1px solid #cbd5e1;border-radius:6px;">
            <button type="button" onclick="this.parentNode.remove()" style="background:#fee2e2;color:#991b1b;border:none;border-radius:6px;padding:0 8px;cursor:pointer;">×</button>`;
        document.getElementById('expExtraLines').appendChild(row);
    };
});
</script>
</body>
</html>
