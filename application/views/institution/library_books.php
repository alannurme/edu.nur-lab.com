<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Library Books Catalog', 'institution' => $institution)); ?>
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

        .btn-add-primary {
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
        }

        .btn-add-primary:hover {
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

        .stat-icon-amber { background: #fffbeb; color: #d97706; }
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
        .stat-icon-purple { background: #faf5ff; color: #9333ea; }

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
            min-width: 280px;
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

        .book-pill {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            background: #eff6ff;
            color: #1d4ed8;
            font-family: monospace;
            border: 1px solid #bfdbfe;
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

        .badge-available { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-outofstock { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
            transition: 0.2s;
            margin-right: 4px;
        }

        .btn-edit { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
        .btn-edit:hover { background: #fef3c7; }
        .btn-del { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .btn-del:hover { background: #fee2e2; }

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
            max-width: 720px;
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

        .form-control-modal {
            width: 100%;
            padding: 10px 14px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-soft);
            font-size: 13.5px;
            color: var(--text-heading);
            box-sizing: border-box;
            background: #ffffff;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-control-modal:focus {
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

        .btn-primary-action {
            padding: 10px 22px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            font-weight: 700;
            font-size: 13px;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
        }

        .btn-primary-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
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
            .filter-panel,
            .search-box-wrap,
            .sidebar-wrap,
            .sidebar-container,
            .action-btn,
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
                            <i class="fa-solid fa-book" style="color: #f59e0b; font-size: 19px;"></i>
                        </span>
                        Library Books Inventory
                    </h1>
                    <p class="page-subtitle">
                        Manage catalog, book accession, rack locations & copies for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                    </p>
                </div>
                <div class="header-actions">
                    <button type="button" onclick="window.print()" class="btn-action-outline">
                        <i class="fa-solid fa-print"></i> Print Catalog
                    </button>
                    <a href="<?php echo site_url('institution/library_categories'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-tags"></i> Categories
                    </a>
                    <a href="<?php echo site_url('institution/library_issue_return'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-hand-holding-hand"></i> Issue & Return
                    </a>
                    <button type="button" class="btn-add-primary" onclick="openBookModal()">
                        <i class="fa-solid fa-circle-plus"></i> Add New Book
                    </button>
                </div>
            </div>

            <?php
            $total_titles = count($books);
            $total_qty = 0;
            $total_avail = 0;
            foreach ($books as $b) {
                $total_qty += $b->quantity;
                $total_avail += $b->available_quantity;
            }
            $total_issued = max(0, $total_qty - $total_avail);
            ?>

            <!-- KPI Metric Cards Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-book-bookmark"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_titles); ?></div>
                        <div class="stat-label">Total Titles</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_qty); ?></div>
                        <div class="stat-label">Total Copies</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_avail); ?></div>
                        <div class="stat-label">Available Copies</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-hand-holding-hand"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_issued); ?></div>
                        <div class="stat-label">Currently Issued</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form class="filter-form" method="GET" action="<?php echo site_url('institution/library_books'); ?>">
                    <div>
                        <select name="category_id" class="form-control-custom" style="min-width: 200px;">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat->id; ?>" <?php echo ($category_filter == $cat->id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars((string)($cat->category_name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="flex: 1; min-width: 260px;">
                        <input type="text" name="q" class="form-control-custom" style="width: 100%; box-sizing: border-box;" placeholder="Search title, ISBN, author, book no..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>

                    <div>
                        <button type="submit" class="btn-filter">
                            <i class="fa-solid fa-magnifying-glass"></i> Filter Catalog
                        </button>
                    </div>

                    <?php if (!empty($category_filter) || !empty($search)): ?>
                        <div>
                            <a href="<?php echo site_url('institution/library_books'); ?>" style="font-size: 13px; color: #dc2626; text-decoration: none; font-weight: 700; padding: 6px 12px; background: #fee2e2; border-radius: 8px;">
                                <i class="fa-solid fa-xmark mr-1"></i> Reset
                            </a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Books Inventory Main Card -->
            <div class="card-main">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-list-check text-amber-500"></i>
                        Cataloged Books Directory
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                            <?php echo $total_titles; ?> Books
                        </span>
                    </h2>

                    <div class="search-box-wrap">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="liveSearchInput" class="search-box-input" placeholder="Quick filter table..." onkeyup="filterBooksTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table" id="booksInventoryTable">
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Book No / ISBN</th>
                                <th>Category</th>
                                <th>Author & Publisher</th>
                                <th>Rack Location</th>
                                <th>Unit Price</th>
                                <th>Copies (Total / Avail)</th>
                                <th>Status</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($books)): ?>
                                <tr>
                                    <td colspan="9">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-book-open"></i>
                                            <h4>No Books Cataloged Yet</h4>
                                            <p>Click the "Add New Book" button above to add books to your library inventory.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($books as $b): 
                                    $cat_name = 'General';
                                    foreach ($categories as $c) {
                                        if ($c->id == $b->category_id) { $cat_name = $c->category_name; break; }
                                    }
                                ?>
                                    <tr class="book-row">
                                        <td>
                                            <div style="font-weight: 800; color: #0f172a; font-size: 14px;"><?php echo htmlspecialchars((string)($b->book_title ?? '')); ?></div>
                                            <?php if (!empty($b->subject_code)): ?>
                                                <span style="font-size: 11.5px; color: #64748b; font-weight: 600;">Code: <?php echo htmlspecialchars((string)($b->subject_code ?? '')); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="book-pill"><?php echo htmlspecialchars($b->book_number ?: 'N/A'); ?></span>
                                            <?php if (!empty($b->isbn_no)): ?>
                                                <div style="font-size: 11.5px; color: #64748b; margin-top: 3px; font-family: monospace;">ISBN: <?php echo htmlspecialchars((string)($b->isbn_no ?? '')); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span style="font-size: 12.5px; font-weight: 700; color: #334155; background: #f1f5f9; padding: 4px 10px; border-radius: 6px;">
                                                <?php echo htmlspecialchars($cat_name); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; font-size: 13px; color: #1e293b;"><?php echo htmlspecialchars($b->author_name ?: 'Various Authors'); ?></div>
                                            <div style="font-size: 11.5px; color: #64748b;"><?php echo htmlspecialchars($b->publisher_name ?: 'Standard Edition'); ?></div>
                                        </td>
                                        <td>
                                            <span style="font-size: 12px; font-weight: 700; color: #b45309; background: #fffbeb; border: 1px solid #fde68a; padding: 3px 8px; border-radius: 6px;">
                                                <i class="fa-solid fa-map-pin mr-1" style="font-size: 10px;"></i><?php echo htmlspecialchars($b->rack_number ?: 'General Rack'); ?>
                                            </span>
                                        </td>
                                        <td style="font-weight: 800; color: #0f172a;">৳<?php echo number_format(floatval($b->book_price ?? 0), 2); ?></td>
                                        <td>
                                            <strong style="color: #0f172a;"><?php echo $b->quantity; ?></strong> / 
                                            <span style="color: <?php echo ($b->available_quantity > 0) ? '#16a34a' : '#dc2626'; ?>; font-weight: 800;">
                                                <?php echo $b->available_quantity; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($b->available_quantity > 0): ?>
                                                <span class="badge-status badge-available"><i class="fa-solid fa-circle-check"></i> Available</span>
                                            <?php else: ?>
                                                <span class="badge-status badge-outofstock"><i class="fa-solid fa-circle-xmark"></i> Out of Stock</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <button class="action-btn btn-edit" title="Edit Book" onclick='editBook(<?php echo json_encode($b, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <form method="POST" action="<?php echo site_url('institution/library_books'); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this book?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="book_id" value="<?php echo $b->id; ?>">
                                                <button type="submit" class="action-btn btn-del" title="Delete Book">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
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

    <!-- Add / Edit Modal -->
    <div id="bookModal" class="custom-modal">
        <div class="modal-body-card">
            <div class="modal-header-custom">
                <h3 id="modalTitle">
                    <i class="fa-solid fa-book-medical text-amber-500"></i> Add New Book
                </h3>
                <button class="btn-close-modal" onclick="closeBookModal()">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/library_books'); ?>">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="book_id" id="bookId" value="">
                
                <div class="modal-content-form">
                    <div class="form-grid">
                        <div class="form-group form-full">
                            <label>Book Title <span style="color:red;">*</span></label>
                            <input type="text" name="book_title" id="bookTitle" class="form-control-modal" required placeholder="e.g. Higher Secondary Physics, 1st Paper">
                        </div>
                        <div class="form-group">
                            <label>Book Category</label>
                            <select name="category_id" id="bookCategory" class="form-control-modal">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat->id; ?>"><?php echo htmlspecialchars((string)($cat->category_name ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Book Number / Accession Code</label>
                            <input type="text" name="book_number" id="bookNumber" class="form-control-modal" placeholder="e.g. BK-PHY-101">
                        </div>
                        <div class="form-group">
                            <label>ISBN Number</label>
                            <input type="text" name="isbn_no" id="isbnNo" class="form-control-modal" placeholder="e.g. 978-0123456789">
                        </div>
                        <div class="form-group">
                            <label>Author Name</label>
                            <input type="text" name="author_name" id="authorName" class="form-control-modal" placeholder="e.g. Dr. Shahjahan Tapan">
                        </div>
                        <div class="form-group">
                            <label>Publisher Name</label>
                            <input type="text" name="publisher_name" id="publisherName" class="form-control-modal" placeholder="e.g. Aksharpatra Prokashani">
                        </div>
                        <div class="form-group">
                            <label>Subject Code</label>
                            <input type="text" name="subject_code" id="subjectCode" class="form-control-modal" placeholder="e.g. PHY-174">
                        </div>
                        <div class="form-group">
                            <label>Rack / Shelf Location</label>
                            <input type="text" name="rack_number" id="rackNumber" class="form-control-modal" placeholder="e.g. Rack-B2">
                        </div>
                        <div class="form-group">
                            <label>Total Quantity (Copies) <span style="color:red;">*</span></label>
                            <input type="number" name="quantity" id="quantity" class="form-control-modal" value="1" min="1" required>
                        </div>
                        <div class="form-group">
                            <label>Book Unit Price (৳)</label>
                            <input type="number" step="0.01" name="book_price" id="bookPrice" class="form-control-modal" value="0.00">
                        </div>
                        <div class="form-group">
                            <label>Date Added</label>
                            <input type="date" name="post_date" id="postDate" class="form-control-modal" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group form-full">
                            <label>Description / Edition Notes</label>
                            <textarea name="description" id="bookDesc" class="form-control-modal" rows="2" placeholder="Optional notes regarding syllabus, condition, volume..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer-custom">
                    <button type="button" class="btn-secondary" onclick="closeBookModal()">Cancel</button>
                    <button type="submit" class="btn-primary-action" id="btnSubmit">Save Book</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openBookModal() {
        document.getElementById('formAction').value = 'create';
        document.getElementById('bookId').value = '';
        document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-book-medical text-amber-500"></i> Add New Book';
        document.getElementById('btnSubmit').innerText = 'Save Book';
        
        document.getElementById('bookTitle').value = '';
        document.getElementById('bookCategory').value = '';
        document.getElementById('bookNumber').value = '';
        document.getElementById('isbnNo').value = '';
        document.getElementById('authorName').value = '';
        document.getElementById('publisherName').value = '';
        document.getElementById('subjectCode').value = '';
        document.getElementById('rackNumber').value = '';
        document.getElementById('quantity').value = '1';
        document.getElementById('bookPrice').value = '0.00';
        document.getElementById('postDate').value = '<?php echo date('Y-m-d'); ?>';
        document.getElementById('bookDesc').value = '';
        
        document.getElementById('bookModal').style.display = 'flex';
    }

    function editBook(book) {
        document.getElementById('formAction').value = 'edit';
        document.getElementById('bookId').value = book.id;
        document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-pen-to-square text-amber-500"></i> Edit Book Details';
        document.getElementById('btnSubmit').innerText = 'Update Book';
        
        document.getElementById('bookTitle').value = book.book_title || '';
        document.getElementById('bookCategory').value = book.category_id || '';
        document.getElementById('bookNumber').value = book.book_number || '';
        document.getElementById('isbnNo').value = book.isbn_no || '';
        document.getElementById('authorName').value = book.author_name || '';
        document.getElementById('publisherName').value = book.publisher_name || '';
        document.getElementById('subjectCode').value = book.subject_code || '';
        document.getElementById('rackNumber').value = book.rack_number || '';
        document.getElementById('quantity').value = book.quantity || '1';
        document.getElementById('bookPrice').value = book.book_price || '0.00';
        document.getElementById('postDate').value = book.post_date || '<?php echo date('Y-m-d'); ?>';
        document.getElementById('bookDesc').value = book.description || '';
        
        document.getElementById('bookModal').style.display = 'flex';
    }

    function closeBookModal() {
        document.getElementById('bookModal').style.display = 'none';
    }

    // Live search filter on table
    function filterBooksTable() {
        const query = document.getElementById('liveSearchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#booksInventoryTable tbody tr.book-row');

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
        const modal = document.getElementById('bookModal');
        if (e.target === modal) {
            closeBookModal();
        }
    };
    </script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tbl = document.querySelector('table');
    if (!tbl) return;
    const bar = document.createElement('div');
    bar.style.cssText = 'display:flex;flex-wrap:wrap;gap:8px;align-items:center;justify-content:space-between;background:#f8fafc;border:1px solid #cbd5e1;border-radius:10px;padding:10px 14px;margin-bottom:12px;font-size:12px;';
    bar.innerHTML = `<form method="POST" action="<?php echo site_url('institution/library_books'); ?>" enctype="multipart/form-data" style="display:flex;gap:6px;align-items:center;margin:0;">
        <input type="hidden" name="action" value="csv_import">
        <strong>Bulk Import CSV:</strong>
        <input type="file" name="csv_file" accept=".csv" required style="font-size:11.5px;">
        <button type="submit" style="background:#059669;color:#fff;border:none;padding:5px 10px;border-radius:6px;font-weight:700;cursor:pointer;">Import</button>
    </form>
    <button type="button" onclick="window.print()" style="background:#2563eb;color:#fff;border:none;padding:6px 12px;border-radius:6px;font-weight:700;cursor:pointer;"><i class="fa-solid fa-barcode"></i> Print Labels / Sheet</button>`;
    tbl.parentNode.insertBefore(bar, tbl);
});
</script>
</body>
</html>
