<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Circulation Records - Library Management', 'institution' => $institution)); ?>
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
        .stat-icon-rose { background: #fff1f2; color: #e11d48; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }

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

        /* Filter Controls Panel */
        .filter-panel {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 18px 22px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-card);
        }

        .filter-form {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .form-control-custom {
            padding: 9px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            color: var(--text-heading);
            background: #ffffff;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-filter {
            background: #0f172a;
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-filter:hover {
            background: #1e293b;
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
        .badge-lost { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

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
            .filter-panel,
            .search-box-wrap,
            .sidebar-wrap,
            .sidebar-container {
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
                            <i class="fa-solid fa-book-bookmark" style="color: #f59e0b; font-size: 19px;"></i>
                        </span>
                        Library Book Circulation Log
                    </h1>
                    <p class="page-subtitle">
                        Track borrowed books, due date deadlines, return history & fines for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                    </p>
                </div>
                <div class="header-actions">
                    <button type="button" onclick="window.print()" class="btn-action-outline">
                        <i class="fa-solid fa-print"></i> Print Log
                    </button>
                    <a href="<?php echo site_url('institution/library_books'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-book"></i> Book Inventory
                    </a>
                    <a href="<?php echo site_url('institution/library_issue_return'); ?>" class="btn-primary-action">
                        <i class="fa-solid fa-arrow-right-arrow-left"></i> Issue & Return Desk
                    </a>
                </div>
            </div>

            <?php
            $c_total = count($issued_books);
            $c_active = 0;
            $c_overdue = 0;
            $c_returned = 0;
            foreach ($issued_books as $ib) {
                if ($ib->status === 'issued') $c_active++;
                elseif ($ib->status === 'overdue') $c_overdue++;
                elseif ($ib->status === 'returned') $c_returned++;
            }
            ?>

            <!-- KPI Metric Cards Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-book-reader"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($c_total); ?></div>
                        <div class="stat-label">Total Circulations</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($c_active); ?></div>
                        <div class="stat-label">Currently Borrowed</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-rose">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($c_overdue); ?></div>
                        <div class="stat-label">Overdue Books</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($c_returned); ?></div>
                        <div class="stat-label">Returned Safely</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form class="filter-form" method="GET" action="<?php echo site_url('institution/library_my_issued'); ?>">
                    <div>
                        <select name="status" class="form-control-custom" style="min-width: 170px;">
                            <option value="">All Statuses</option>
                            <option value="issued" <?php echo ($status_filter == 'issued') ? 'selected' : ''; ?>>Currently Issued</option>
                            <option value="overdue" <?php echo ($status_filter == 'overdue') ? 'selected' : ''; ?>>Overdue</option>
                            <option value="returned" <?php echo ($status_filter == 'returned') ? 'selected' : ''; ?>>Returned</option>
                        </select>
                    </div>

                    <div>
                        <select name="member_type" class="form-control-custom" style="min-width: 220px;">
                            <option value="">All Borrowers (Students & Staff)</option>
                            <option value="student" <?php echo ($member_type == 'student') ? 'selected' : ''; ?>>Students Only</option>
                            <option value="employee" <?php echo ($member_type == 'employee') ? 'selected' : ''; ?>>Faculty & Staff Only</option>
                        </select>
                    </div>

                    <div style="flex: 1; min-width: 240px;">
                        <input type="text" name="q" class="form-control-custom" style="width: 100%; box-sizing: border-box;" placeholder="Search book, borrower name, ID card..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>

                    <div>
                        <button type="submit" class="btn-filter">
                            <i class="fa-solid fa-magnifying-glass"></i> Search Log
                        </button>
                    </div>

                    <?php if (!empty($status_filter) || !empty($member_type) || !empty($search)): ?>
                        <div>
                            <a href="<?php echo site_url('institution/library_my_issued'); ?>" style="font-size: 13px; color: #dc2626; text-decoration: none; font-weight: 700; padding: 6px 12px; background: #fee2e2; border-radius: 8px;">
                                <i class="fa-solid fa-xmark mr-1"></i> Reset
                            </a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Circulation Records Table Card -->
            <div class="card-main">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-receipt text-amber-500"></i>
                        Circulation & Issue History
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                            <?php echo $c_total; ?> Records
                        </span>
                    </h2>

                    <div class="search-box-wrap">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="liveSearchInput" class="search-box-input" placeholder="Quick filter log table..." onkeyup="filterCirculationTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table" id="circulationTable">
                        <thead>
                            <tr>
                                <th>Book Details</th>
                                <th>Borrower Member</th>
                                <th>Card / Roll No</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Return Date</th>
                                <th>Fine (৳)</th>
                                <th>Circulation Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($issued_books)): ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-book-bookmark"></i>
                                            <h4>No Circulation Records Found</h4>
                                            <p>No books are currently issued matching your selected filters.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($issued_books as $ib): 
                                    $is_overdue = (strtotime($ib->due_date) < time() && $ib->status !== 'returned');
                                ?>
                                    <tr class="circ-row">
                                        <td>
                                            <div style="font-weight: 800; color: #0f172a; font-size: 14px;">
                                                <?php echo htmlspecialchars($ib->book_title ?: 'Untitled Book'); ?>
                                            </div>
                                            <div style="display: flex; gap: 8px; margin-top: 4px; align-items: center; flex-wrap: wrap;">
                                                <span class="book-id-badge"><?php echo htmlspecialchars($ib->book_number ?: 'N/A'); ?></span>
                                                <span style="font-size: 11.5px; color: #64748b; font-weight: 600;"><?php echo htmlspecialchars($ib->author_name ?: ''); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($ib->member_type === 'employee'): ?>
                                                <div style="font-weight: 800; color: #0f172a; font-size: 13.5px;">
                                                    <i class="fa-solid fa-user-tie" style="color: #6366f1; margin-right: 4px;"></i>
                                                    <?php echo htmlspecialchars(trim(($ib->emp_first ?? '').' '.($ib->emp_last ?? '')) ?: 'Staff Member'); ?>
                                                </div>
                                                <span class="member-badge" style="background: #e0e7ff; color: #3730a3;">Faculty / Staff</span>
                                            <?php else: ?>
                                                <div style="font-weight: 800; color: #0f172a; font-size: 13.5px;">
                                                    <i class="fa-solid fa-graduation-cap" style="color: #0284c7; margin-right: 4px;"></i>
                                                    <?php echo htmlspecialchars(trim(($ib->stu_first ?? '').' '.($ib->stu_last ?? '')) ?: 'Student'); ?>
                                                </div>
                                                <span class="member-badge" style="background: #e0f2fe; color: #0369a1;">Student</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span style="font-family: monospace; font-weight: 700; color: #334155; background: #f8fafc; border: 1px solid #e2e8f0; padding: 4px 8px; border-radius: 6px; font-size: 12px;">
                                                <?php echo htmlspecialchars($ib->member_id_card ?: ($ib->stu_roll ? 'Roll: '.$ib->stu_roll : ($ib->emp_code ?: 'N/A'))); ?>
                                            </span>
                                        </td>
                                        <td style="font-weight: 600; color: #334155;">
                                            <?php echo date('d M, Y', strtotime($ib->issue_date)); ?>
                                        </td>
                                        <td>
                                            <span style="font-weight: 700; color: <?php echo $is_overdue ? '#dc2626' : '#0f172a'; ?>;">
                                                <?php echo date('d M, Y', strtotime($ib->due_date)); ?>
                                            </span>
                                            <?php if ($is_overdue): ?>
                                                <div style="font-size: 11px; color: #dc2626; font-weight: 700;">
                                                    <i class="fa-solid fa-clock-rotate-left mr-1"></i> Past Due
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($ib->return_date)): ?>
                                                <span style="color: #16a34a; font-weight: 700;">
                                                    <i class="fa-solid fa-check mr-1"></i><?php echo date('d M, Y', strtotime($ib->return_date)); ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-size: 12px; font-style: italic;">Not returned yet</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($ib->fine_amount > 0): ?>
                                                <div style="font-weight: 800; color: #dc2626; font-size: 13.5px;">৳<?php echo number_format(floatval($ib->fine_amount ?? 0), 2); ?></div>
                                                <span style="font-size: 10.5px; display: inline-block; color: <?php echo ($ib->fine_status === 'paid') ? '#16a34a' : '#d97706'; ?>; font-weight: 800; text-transform: uppercase;">
                                                    <?php echo htmlspecialchars((string)($ib->fine_status ?? '')); ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #64748b; font-size: 12.5px;">৳0.00</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($ib->status === 'issued'): ?>
                                                <span class="badge-status badge-issued"><i class="fa-solid fa-clock"></i> Issued</span>
                                            <?php elseif ($ib->status === 'returned'): ?>
                                                <span class="badge-status badge-returned"><i class="fa-solid fa-circle-check"></i> Returned</span>
                                            <?php elseif ($ib->status === 'overdue'): ?>
                                                <span class="badge-status badge-overdue"><i class="fa-solid fa-triangle-exclamation"></i> Overdue</span>
                                            <?php else: ?>
                                                <span class="badge-status badge-lost"><i class="fa-solid fa-circle-question"></i> <?php echo ucfirst((string)($ib->status ?? '')); ?></span>
                                            <?php endif; ?>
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

    <script>
    // Live table search filter
    function filterCirculationTable() {
        const query = document.getElementById('liveSearchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#circulationTable tbody tr.circ-row');

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            if (text.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    </script>
</body>
</html>
