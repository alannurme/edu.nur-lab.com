<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Book Issue & Return Desk - Library Management', 'institution' => $institution)); ?>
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

        .btn-primary-action {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 10px 22px;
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

        .btn-primary-action:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.35);
            color: #ffffff;
        }

        /* KPI Metric Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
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

        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-amber { background: #fffbeb; color: #d97706; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
        .stat-icon-rose { background: #fff1f2; color: #e11d48; }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 3px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Content Card / Table */
        .card-main {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 28px;
        }

        .card-header-bar {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            background: #ffffff;
        }

        .card-header-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-box-wrap {
            position: relative;
            min-width: 260px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-box-input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .search-box-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.12);
        }

        /* Custom Table Styling */
        .table-responsive {
            overflow-x: auto;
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
            letter-spacing: 0.6px;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-soft);
            text-align: left;
            white-space: nowrap;
        }

        .custom-table td {
            padding: 16px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-body);
            font-size: 13.5px;
            vertical-align: middle;
        }

        .custom-table tr:hover td {
            background: #fafaf9;
        }

        .custom-table tr:last-child td {
            border-bottom: none;
        }

        .book-id-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            background: #fff7ed;
            color: #c2410c;
            font-family: monospace;
            border: 1px solid #ffedd5;
        }

        .member-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
            margin-top: 3px;
        }

        .badge-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-issued { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .badge-returned { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-overdue { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        .btn-action-return {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-action-return:hover {
            background: #bbf7d0;
            transform: translateY(-1px);
        }

        .btn-action-delete {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s;
        }

        .btn-action-delete:hover {
            background: #fecdd3;
            color: #9f1239;
            transform: translateY(-1px);
        }

        .btn-clear-history {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
            padding: 9px 16px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-clear-history:hover {
            background: #fecdd3;
            color: #9f1239;
        }

        /* Modal styling */
        .custom-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-body-card {
            background: #ffffff;
            width: 100%;
            max-width: 620px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: 0 20px 45px rgba(0,0,0,0.2);
            overflow: hidden;
            animation: modalPopIn 0.2s ease-out;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes modalPopIn {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header-custom {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8fafc;
        }

        .modal-header-custom h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-close-modal {
            background: none;
            border: none;
            font-size: 20px;
            color: #94a3b8;
            cursor: pointer;
            transition: color 0.2s;
        }

        .btn-close-modal:hover {
            color: #0f172a;
        }

        .modal-content-form {
            padding: 22px 24px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-full {
            grid-column: span 2;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--text-heading);
            outline: none;
            transition: border-color 0.2s;
            box-sizing: border-box;
            background: #ffffff;
        }

        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .modal-footer-custom {
            padding: 16px 24px;
            border-top: 1px solid var(--border-soft);
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-secondary {
            padding: 9px 18px;
            border-radius: var(--radius-md);
            background: #e2e8f0;
            color: #334155;
            font-weight: 600;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .btn-modal-submit {
            padding: 10px 22px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            font-weight: 700;
            font-size: 13px;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 54px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 42px;
            color: #cbd5e1;
            margin-bottom: 14px;
        }

        .empty-state h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--brand-dark);
            margin: 0 0 6px 0;
        }

        .empty-state p {
            font-size: 13px;
            margin: 0;
        }

        /* Print styles */
        @media print {
            .main-wrapper > header,
            .content-container > .page-header-wrap .header-actions,
            .search-box-wrap,
            .sidebar-wrap,
            .sidebar-container,
            .btn-action-return,
            .btn-action-delete,
            .btn-clear-history,
            td:last-child, th:last-child {
                display: none !important;
            }
            .content-container {
                padding: 0 !important;
                margin: 0 !important;
            }
            .card-main {
                box-shadow: none !important;
                border: 1px solid #000 !important;
            }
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
        <main class="content-container" style="padding: 24px 30px;">
            
            <!-- Toast Alerts -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 20px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; box-shadow: 0 2px 10px rgba(16, 185, 129, 0.1);">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #10b981;"></i>
                    <span style="font-weight: 600; font-size: 13.5px;"><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 20px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px; color: #ef4444;"></i>
                    <span style="font-weight: 600; font-size: 13.5px;"><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 12px; background: #fffbeb; border: 1px solid #fde68a;">
                            <i class="fa-solid fa-hand-holding-hand" style="color: #f59e0b; font-size: 19px;"></i>
                        </span>
                        Library Book Issue & Return Desk
                    </h1>
                    <p class="page-subtitle">
                        Fast lending, check-in returns, barcode verification & fine collection for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                    </p>
                </div>
                <div class="header-actions">
                    <button type="button" onclick="window.print()" class="btn-action-outline">
                        <i class="fa-solid fa-print"></i> Print Desk Log
                    </button>
                    <a href="<?php echo site_url('institution/library_books'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-book"></i> Book Inventory
                    </a>
                    <?php if (!empty($issues)): ?>
                    <form method="POST" action="<?php echo site_url('institution/library_issue_return'); ?>" style="display: inline;" onsubmit="return confirm('Delete ALL issue/return history for this campus? Active issued copies will be restored to stock. This cannot be undone.');">
                        <input type="hidden" name="action" value="delete_all">
                        <button type="submit" class="btn-clear-history">
                            <i class="fa-solid fa-trash-can"></i> Clear All History
                        </button>
                    </form>
                    <?php endif; ?>
                    <button type="button" class="btn-primary-action" onclick="openIssueModal()">
                        <i class="fa-solid fa-plus-circle"></i> Issue New Book
                    </button>
                </div>
            </div>

            <?php
            $c_total = count($issues);
            $c_active = 0;
            $c_overdue = 0;
            $c_returned = 0;
            foreach ($issues as $iss) {
                if ($iss->status === 'returned') $c_returned++;
                elseif ($iss->status === 'overdue' || (strtotime($iss->due_date) < time() && $iss->status === 'issued')) $c_overdue++;
                else $c_active++;
            }
            ?>

            <!-- KPI Metric Cards Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($c_total); ?></div>
                        <div class="stat-label">Total Transactions</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($c_active); ?></div>
                        <div class="stat-label">Active Lendings</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-rose">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($c_overdue); ?></div>
                        <div class="stat-label">Overdue Returns</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($c_returned); ?></div>
                        <div class="stat-label">Returned Books</div>
                    </div>
                </div>
            </div>

            <!-- Circulation Desk Table Card -->
            <div class="card-main">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-list-check text-amber-500"></i>
                        Active Circulation Register
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                            <?php echo $c_total; ?> Entries
                        </span>
                    </h2>

                    <div class="search-box-wrap">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="liveSearchInput" class="search-box-input" placeholder="Search book, borrower, card..." onkeyup="filterIssueTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table" id="issuesTable">
                        <thead>
                            <tr>
                                <th>Book Information</th>
                                <th>Borrower Member</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Return Date</th>
                                <th>Fine (৳)</th>
                                <th>Circulation Status</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($issues)): ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-book-open"></i>
                                            <h4>No Book Circulations Recorded Yet</h4>
                                            <p>Click "Issue New Book" above to lend a book to a registered student or staff member.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($issues as $iss): 
                                    $is_overdue = (strtotime($iss->due_date) < time() && $iss->status !== 'returned');
                                ?>
                                    <tr class="issue-row">
                                        <td>
                                            <div style="font-weight: 800; color: #0f172a; font-size: 14px;">
                                                <?php echo htmlspecialchars($iss->book_title ?: 'Book #'.$iss->book_id); ?>
                                            </div>
                                            <div style="margin-top: 3px;">
                                                <span class="book-id-badge">
                                                    <?php echo htmlspecialchars($iss->book_number ?: 'N/A'); ?>
                                                </span>
                                                <?php if (!empty($iss->isbn_no)): ?>
                                                    <span style="font-size: 11px; color: #64748b; margin-left: 6px; font-family: monospace;">ISBN: <?php echo htmlspecialchars((string)($iss->isbn_no ?? '')); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($iss->member_type === 'employee'): ?>
                                                <div style="font-weight: 800; color: #0f172a; font-size: 13.5px;">
                                                    <i class="fa-solid fa-user-tie" style="color: #6366f1; margin-right: 4px;"></i>
                                                    <?php echo htmlspecialchars(trim(($iss->emp_first ?? '').' '.($iss->emp_last ?? '')) ?: 'Staff'); ?>
                                                </div>
                                                <span class="member-badge" style="background: #e0e7ff; color: #3730a3;">Staff: <?php echo htmlspecialchars($iss->member_id_card ?: ($iss->emp_code ?: 'N/A')); ?></span>
                                            <?php else: ?>
                                                <div style="font-weight: 800; color: #0f172a; font-size: 13.5px;">
                                                    <i class="fa-solid fa-graduation-cap" style="color: #0284c7; margin-right: 4px;"></i>
                                                    <?php echo htmlspecialchars(trim(($iss->stu_first ?? '').' '.($iss->stu_last ?? '')) ?: 'Student'); ?>
                                                </div>
                                                <span class="member-badge" style="background: #e0f2fe; color: #0369a1;">Roll: <?php echo htmlspecialchars($iss->member_id_card ?: ($iss->stu_roll ?: 'N/A')); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="font-weight: 600; color: #334155;">
                                            <?php echo date('d M, Y', strtotime($iss->issue_date)); ?>
                                        </td>
                                        <td>
                                            <span style="font-weight: 700; color: <?php echo $is_overdue ? '#dc2626' : '#0f172a'; ?>;">
                                                <?php echo date('d M, Y', strtotime($iss->due_date)); ?>
                                            </span>
                                            <?php if ($is_overdue): ?>
                                                <div style="font-size: 11px; color: #dc2626; font-weight: 700;">
                                                    <i class="fa-solid fa-clock-rotate-left mr-1"></i> Overdue
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($iss->return_date)): ?>
                                                <span style="color: #16a34a; font-weight: 700;">
                                                    <i class="fa-solid fa-check mr-1"></i><?php echo date('d M, Y', strtotime($iss->return_date)); ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-size: 12px; font-style: italic;">Active Lending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($iss->fine_amount > 0): ?>
                                                <span style="font-weight: 800; color: #dc2626; font-size: 13.5px;">৳<?php echo number_format(floatval($iss->fine_amount ?? 0), 2); ?></span>
                                            <?php else: ?>
                                                <span style="color: #64748b; font-size: 12.5px;">৳0.00</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($iss->status === 'returned'): ?>
                                                <span class="badge-status badge-returned"><i class="fa-solid fa-circle-check"></i> Returned</span>
                                            <?php elseif ($iss->status === 'overdue' || $is_overdue): ?>
                                                <span class="badge-status badge-overdue"><i class="fa-solid fa-triangle-exclamation"></i> Overdue</span>
                                            <?php else: ?>
                                                <span class="badge-status badge-issued"><i class="fa-solid fa-clock"></i> Issued</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                <?php if ($iss->status !== 'returned'): ?>
                                                    <button class="btn-action-return" onclick='openReturnModal(<?php echo json_encode($iss, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                        <i class="fa-solid fa-rotate-left"></i> Return Book
                                                    </button>
                                                <?php else: ?>
                                                    <span style="font-size: 12px; color: #16a34a; font-weight: 700; background: #f0fdf4; padding: 4px 10px; border-radius: 6px; border: 1px solid #bbf7d0;">
                                                        <i class="fa-solid fa-check-double mr-1"></i> Returned
                                                    </span>
                                                <?php endif; ?>
                                                <form method="POST" action="<?php echo site_url('institution/library_issue_return'); ?>" style="display: inline; margin: 0;" onsubmit="return confirm('Delete this issue/return history record? If the book is not returned, the copy will be restored to stock.');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="issue_id" value="<?php echo intval($iss->id); ?>">
                                                    <button type="submit" class="btn-action-delete" title="Delete History Record">
                                                        <i class="fa-solid fa-trash-can"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- Modal: Issue Book -->
    <div id="issueModal" class="custom-modal">
        <div class="modal-body-card">
            <div class="modal-header-custom">
                <h3><i class="fa-solid fa-hand-holding-hand text-amber-500"></i> Issue Book to Member</h3>
                <button class="btn-close-modal" onclick="closeIssueModal()">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/library_issue_return'); ?>">
                <input type="hidden" name="action" value="issue">
                <div class="modal-content-form">
                    <div class="form-grid">
                        <div class="form-group form-full">
                            <label>Select Book from Inventory <span style="color:red;">*</span></label>
                            <select name="book_id" class="form-control" required>
                                <option value="">-- Choose Available Book --</option>
                                <?php foreach ($books as $b): ?>
                                    <option value="<?php echo $b->id; ?>" <?php echo ($b->available_quantity <= 0) ? 'disabled' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($b->book_title ?? '')); ?> 
                                        (Code: <?php echo htmlspecialchars($b->book_number ?: 'N/A'); ?> | In Stock: <?php echo $b->available_quantity; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Borrower Type <span style="color:red;">*</span></label>
                            <select name="member_type" id="borrowerType" class="form-control" onchange="toggleBorrowerSelector()">
                                <option value="student">Student</option>
                                <option value="employee">Faculty & Staff</option>
                            </select>
                        </div>

                        <div class="form-group" id="studentSelectGroup">
                            <label>Select Student</label>
                            <select name="student_id" id="studentId" class="form-control" onchange="fillMemberCard('student')">
                                <option value="">-- Choose Student --</option>
                                <?php foreach ($students as $st): 
                                    $sname = trim(($st->first_name ?? '') . ' ' . ($st->last_name ?? ''));
                                    if (empty($sname)) $sname = $st->student_name ?? ('Student #' . $st->id);
                                    $roll = !empty($st->roll_no) ? $st->roll_no : $st->id;
                                ?>
                                    <option value="<?php echo $st->id; ?>" data-roll="<?php echo htmlspecialchars($roll); ?>">
                                        <?php echo htmlspecialchars($sname); ?> (Roll: <?php echo htmlspecialchars($roll); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group" id="employeeSelectGroup" style="display: none;">
                            <label>Select Staff Member</label>
                            <select name="employee_id" id="employeeId" class="form-control" onchange="fillMemberCard('employee')">
                                <option value="">-- Choose Staff / Teacher --</option>
                                <?php foreach ($employees as $em): 
                                    $ename = trim(($em->first_name ?? '') . ' ' . ($em->last_name ?? ''));
                                    if (empty($ename)) $ename = 'Staff #' . $em->id;
                                    $code = !empty($em->employee_id) ? $em->employee_id : ('EMP-' . $em->id);
                                ?>
                                    <option value="<?php echo $em->id; ?>" data-code="<?php echo htmlspecialchars($code); ?>">
                                        <?php echo htmlspecialchars($ename); ?> (ID: <?php echo htmlspecialchars($code); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group form-full">
                            <label>Member ID Card / Barcode</label>
                            <input type="text" name="member_id_card" id="memberIdCard" class="form-control" placeholder="Member card number or roll ID">
                        </div>

                        <div class="form-group">
                            <label>Issue Date <span style="color:red;">*</span></label>
                            <input type="date" name="issue_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Due Return Date <span style="color:red;">*</span></label>
                            <input type="date" name="due_date" class="form-control" value="<?php echo date('Y-m-d', strtotime('+14 days')); ?>" required>
                        </div>

                        <div class="form-group form-full">
                            <label>Remarks / Notes</label>
                            <textarea name="remarks" class="form-control" rows="2" placeholder="e.g. In good condition, semester reference book..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn-secondary" onclick="closeIssueModal()">Cancel</button>
                    <button type="submit" class="btn-modal-submit"><i class="fa-solid fa-check"></i> Complete Issue</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Return Book -->
    <div id="returnModal" class="custom-modal">
        <div class="modal-body-card">
            <div class="modal-header-custom">
                <h3><i class="fa-solid fa-rotate-left text-emerald-500"></i> Record Book Return</h3>
                <button class="btn-close-modal" onclick="closeReturnModal()">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/library_issue_return'); ?>">
                <input type="hidden" name="action" value="return">
                <input type="hidden" name="issue_id" id="returnIssueId" value="">
                <div class="modal-content-form">
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 18px; margin-bottom: 18px;">
                        <div style="font-weight: 800; color: #0f172a; font-size: 14px;" id="returnBookTitle">Selected Book Title</div>
                        <div style="font-size: 12.5px; color: #64748b; margin-top: 4px;" id="returnBorrowerDesc">Borrower: Student (Roll: 101)</div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>Return Date <span style="color:red;">*</span></label>
                            <input type="date" name="return_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Late Fine / Penalty (৳)</label>
                            <input type="number" step="0.01" name="fine_amount" id="fineAmount" class="form-control" value="0.00">
                        </div>

                        <div class="form-group form-full">
                            <label>Fine Settlement Status</label>
                            <select name="fine_status" class="form-control">
                                <option value="paid">Paid & Settled</option>
                                <option value="unpaid">Unpaid / Outstanding</option>
                                <option value="waived">Waived / Exempted</option>
                            </select>
                        </div>

                        <div class="form-group form-full">
                            <label>Book Condition Remarks</label>
                            <textarea name="remarks" class="form-control" rows="2" placeholder="e.g. Returned in good condition, no pages torn."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn-secondary" onclick="closeReturnModal()">Cancel</button>
                    <button type="submit" class="btn-modal-submit" style="background: linear-gradient(135deg, #10b981, #059669);"><i class="fa-solid fa-circle-check"></i> Confirm Return</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openIssueModal() {
        document.getElementById('issueModal').style.display = 'flex';
    }
    function closeIssueModal() {
        document.getElementById('issueModal').style.display = 'none';
    }

    function toggleBorrowerSelector() {
        const type = document.getElementById('borrowerType').value;
        if (type === 'employee') {
            document.getElementById('employeeSelectGroup').style.display = 'block';
            document.getElementById('studentSelectGroup').style.display = 'none';
        } else {
            document.getElementById('employeeSelectGroup').style.display = 'none';
            document.getElementById('studentSelectGroup').style.display = 'block';
        }
    }

    function fillMemberCard(type) {
        if (type === 'student') {
            const sel = document.getElementById('studentId');
            const opt = sel.options[sel.selectedIndex];
            if (opt && opt.dataset.roll) {
                document.getElementById('memberIdCard').value = 'ROLL-' + opt.dataset.roll;
            }
        } else {
            const sel = document.getElementById('employeeId');
            const opt = sel.options[sel.selectedIndex];
            if (opt && opt.dataset.code) {
                document.getElementById('memberIdCard').value = opt.dataset.code;
            }
        }
    }

    function openReturnModal(issue) {
        document.getElementById('returnIssueId').value = issue.id;
        document.getElementById('returnBookTitle').innerText = (issue.book_title || 'Book') + ' (' + (issue.book_number || 'N/A') + ')';
        const borrower = (issue.member_type === 'employee') 
            ? 'Staff: ' + (issue.emp_first || '') + ' ' + (issue.emp_last || '')
            : 'Student: ' + (issue.stu_first || '') + ' ' + (issue.stu_last || '') + ' (Roll: ' + (issue.stu_roll || '') + ')';
        document.getElementById('returnBorrowerDesc').innerText = borrower;
        document.getElementById('fineAmount').value = issue.fine_amount || '0.00';
        document.getElementById('returnModal').style.display = 'flex';
    }
    function closeReturnModal() {
        document.getElementById('returnModal').style.display = 'none';
    }

    // Live table search filter
    function filterIssueTable() {
        const query = document.getElementById('liveSearchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#issuesTable tbody tr.issue-row');

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            if (text.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    window.onclick = function(e) {
        if (e.target === document.getElementById('issueModal')) closeIssueModal();
        if (e.target === document.getElementById('returnModal')) closeReturnModal();
    };
    </script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const stuSel = document.querySelector('select[name="student_id"]');
    if (stuSel) {
        const s = document.createElement('input');
        s.type = 'text'; s.placeholder = 'Quick filter student by Roll / Name…';
        s.style.cssText = 'width:100%;padding:6px 10px;border:1px solid #cbd5e1;border-radius:6px;margin-bottom:6px;font-size:12px;';
        s.oninput = () => {
            const q = s.value.toLowerCase();
            Array.from(stuSel.options).forEach(o => { if (!o.value) return; o.style.display = o.text.toLowerCase().includes(q) ? '' : 'none'; });
        };
        stuSel.parentNode.insertBefore(s, stuSel);
    }
    const dueInp = document.querySelector('input[name="due_date"]');
    if (dueInp && !dueInp.value) {
        const d = new Date(Date.now() + 14*86400000);
        dueInp.value = d.toISOString().slice(0,10);
    }
    document.querySelectorAll('table tbody tr').forEach(tr => {
        if (/overdue/i.test(tr.innerText)) tr.style.background = '#fef2f2';
    });
});
</script>
</body>
</html>
