<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Admission Categories', 'institution' => $institution)); ?>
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
            --radius-lg: 14px;
            --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --shadow-hover: 0 10px 25px -3px rgba(15, 23, 42, 0.08);
        }

        body.dashboard-body {
            background-color: var(--bg-page);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* Page Header */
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
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* Metric Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Main Container Card */
        .category-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 40px;
        }

        .category-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            background: #ffffff;
        }

        .btn-top-add {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-weight: 800;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
        }

        .btn-top-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }

        /* Search input inside header */
        .search-box-wrap {
            position: relative;
            min-width: 260px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-box-input {
            width: 100%;
            padding: 8px 12px 8px 34px;
            border: 1.5px solid var(--border-soft);
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .search-box-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* Table */
        .custom-table {
            width: 100%;
            border-collapse: collapse;
        }

        .custom-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 20px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        .custom-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-body);
            font-size: 13.5px;
            vertical-align: middle;
        }

        .custom-table tr:hover td {
            background: #fafcff;
        }

        .badge-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-active {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .badge-inactive {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .badge-count {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            padding: 3px 9px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 12px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-edit {
            background: #eff6ff;
            color: #2563eb;
            border-color: #bfdbfe;
        }

        .btn-edit:hover {
            background: #2563eb;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #fff1f2;
            color: #e11d48;
            border-color: #fecdd3;
        }

        .btn-delete:hover {
            background: #e11d48;
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* Modal styling */
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 16px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.25s ease;
        }

        .modal.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: #ffffff;
            border-radius: 18px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            transform: scale(0.95);
            transition: all 0.25s ease;
            overflow: hidden;
        }

        .modal.active .modal-content {
            transform: scale(1);
        }

        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fcfdfe;
        }

        .modal-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .modal-close-btn {
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 18px;
            cursor: pointer;
            padding: 4px;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .modal-close-btn:hover {
            color: #0f172a;
            background: #f1f5f9;
        }

        .modal-body {
            padding: 24px;
        }

        .form-group-custom {
            margin-bottom: 18px;
        }

        .form-label-custom {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 6px;
        }

        .form-control-custom {
            width: 100%;
            padding: 10.5px 14px;
            border: 1.5px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--brand-dark);
            background: #ffffff;
            outline: none;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3.5px rgba(245, 158, 11, 0.15);
        }

        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            background: #f8fafc;
        }

        .btn-cancel {
            background: #ffffff;
            border: 1.5px solid var(--border-soft);
            color: #475569;
            padding: 9px 18px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-cancel:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 50px;
            color: #cbd5e1;
            margin-bottom: 14px;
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
        <main class="main-content">
            <div class="content-container">

                <!-- Page Header -->
                <div class="page-header">
                    <div>
                        <div class="page-title">
                            <span style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);">
                                <i class="fa-solid fa-tags"></i>
                            </span>
                            <span>Admission Categories</span>
                        </div>
                        <div class="page-subtitle">
                            Organize intake categories (e.g., General, Scholarship, Freedom Fighter, Quota) for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </div>
                    </div>
                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <a href="<?php echo site_url('institution/admission_create'); ?>" class="btn-cancel" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-arrow-left"></i> Admission Form
                        </a>
                        <button class="btn-top-add" onclick="openAddModal()">
                            <i class="fa-solid fa-plus"></i> Add New Category
                        </button>
                    </div>
                </div>

                <!-- Stats Summary Row -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-amber">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo count($categories); ?></div>
                            <div class="stat-label">Total Categories</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <?php 
                                $active_count = count(array_filter($categories, function($c) { return ($c->status ?? 'active') === 'active'; }));
                            ?>
                            <div class="stat-value"><?php echo $active_count; ?></div>
                            <div class="stat-label">Active Categories</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-blue">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo intval($total_enrolled_in_categories ?? 0); ?></div>
                            <div class="stat-label">Tagged Students</div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 20px; border-radius: 12px; font-size: 13.5px; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; box-shadow: 0 2px 6px rgba(4,120,87,0.06);">
                        <i class="fa-solid fa-circle-check" style="font-size: 20px; color: #059669;"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 14px 20px; border-radius: 12px; font-size: 13.5px; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; box-shadow: 0 2px 6px rgba(185,28,28,0.06);">
                        <i class="fa-solid fa-circle-exclamation" style="font-size: 20px; color: #dc2626;"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <!-- Category List Table Card -->
                <div class="category-card">
                    <div class="category-card-header">
                        <div style="font-weight: 800; font-size: 15px; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                            <span>Category Directory</span>
                            <span style="font-size: 12px; background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 10px; font-weight: 700;">
                                <?php echo count($categories); ?>
                            </span>
                        </div>

                        <!-- Real-time Filter Search -->
                        <div class="search-box-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="categorySearchInput" class="search-box-input" placeholder="Search categories..." onkeyup="filterCategories()">
                        </div>
                    </div>

                    <?php if (empty($categories)): ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-tags"></i>
                            <h3 style="font-size: 16px; font-weight: 800; color: #334155;">No Admission Categories Yet</h3>
                            <p style="font-size: 13px; color: #64748b; margin-top: 4px;">Click the button below to add your first student category (e.g., General, Quota, Scholarship).</p>
                            <button class="btn-top-add" onclick="openAddModal()" style="margin-top: 16px;">
                                <i class="fa-solid fa-plus"></i> Add Category
                            </button>
                        </div>
                    <?php else: ?>
                        <div style="overflow-x: auto;">
                            <table class="custom-table" id="categoriesTable">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>Category Name</th>
                                        <th>Description</th>
                                        <th>Fee Discount</th>
                                        <th>Enrolled Students</th>
                                        <th>Status</th>
                                        <th style="text-align: right; width: 170px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $idx => $cat): ?>
                                        <tr class="category-row">
                                            <td style="font-family: monospace; color: #94a3b8; font-size: 12px;"><?php echo $idx + 1; ?></td>
                                            <td>
                                                <div style="font-weight: 800; color: #0f172a; font-size: 14px;" class="cat-name-cell">
                                                    <?php echo htmlspecialchars((string)($cat->name ?? '')); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span style="color: #64748b; font-size: 13px;" class="cat-desc-cell">
                                                    <?php echo htmlspecialchars(!empty($cat->description) ? $cat->description : 'No description provided'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php $disc = floatval($cat->discount_percent ?? 0); ?>
                                                <?php if ($disc > 0): ?>
                                                    <span style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 800; display: inline-flex; align-items: center; gap: 4px;">
                                                        <i class="fa-solid fa-tag"></i> <?php echo rtrim(rtrim(number_format($disc, 2), '0'), '.'); ?>% OFF
                                                    </span>
                                                <?php else: ?>
                                                    <span style="color: #94a3b8; font-size: 12px; font-weight: 600;">0% (No discount)</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php $st_total = $student_counts[$cat->id] ?? 0; ?>
                                                <span class="badge-count">
                                                    <i class="fa-solid fa-user-group" style="font-size: 11px; margin-right: 3px;"></i>
                                                    <?php echo $st_total; ?> <?php echo ($st_total == 1) ? 'Student' : 'Students'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if (($cat->status ?? 'active') === 'active'): ?>
                                                    <span class="badge-status badge-active">
                                                        <i class="fa-solid fa-circle-dot" style="font-size: 8px;"></i> Active
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge-status badge-inactive">
                                                        <i class="fa-solid fa-circle-dot" style="font-size: 8px;"></i> Inactive
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                                    <button type="button" class="btn-action btn-edit" onclick='openEditModal(<?php echo json_encode($cat, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                    </button>
                                                    <form method="POST" action="<?php echo site_url('institution/admission_category'); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete category \'<?php echo htmlspecialchars(addslashes($cat->name)); ?>\'?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $cat->id; ?>">
                                                        <button type="submit" class="btn-action btn-delete" title="Delete Category">
                                                            <i class="fa-solid fa-trash-can"></i>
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

            </div>
        </main>
    </div>

    <!-- Add Category Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #fffbeb; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                        <i class="fa-solid fa-plus"></i>
                    </span>
                    <span>Add Admission Category</span>
                </h3>
                <button type="button" onclick="closeAddModal()" class="modal-close-btn">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/admission_category'); ?>">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Category Name <span style="color: #ef4444;">*</span></label>
                        <input type="text" name="name" required placeholder="e.g., General, Merit Scholarship, Science Quota" class="form-control-custom">
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Auto Fee Discount / Waiver (%)</label>
                        <div style="position: relative;">
                            <input type="number" name="discount_percent" min="0" max="100" step="0.5" value="0" placeholder="e.g. 50 (for 50% discount on tuition fees)" class="form-control-custom">
                            <span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); font-weight: 800; color: #94a3b8; font-size: 13px;">%</span>
                        </div>
                        <small style="color: #64748b; font-size: 11.5px; margin-top: 4px; display: block;">Students enrolled under this category automatically receive this fee waiver during invoice generation.</small>
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Description</label>
                        <textarea name="description" rows="3" placeholder="Brief note or intake criteria for this category" class="form-control-custom"></textarea>
                    </div>
                    <div class="form-group-custom" style="margin-bottom: 0;">
                        <label class="form-label-custom">Status</label>
                        <select name="status" class="form-control-custom">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeAddModal()" class="btn-cancel">Cancel</button>
                    <button type="submit" class="btn-top-add">Save Category</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </span>
                    <span>Edit Admission Category</span>
                </h3>
                <button type="button" onclick="closeEditModal()" class="modal-close-btn">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/admission_category'); ?>">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Category Name <span style="color: #ef4444;">*</span></label>
                        <input type="text" name="name" id="edit_name" required class="form-control-custom">
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Auto Fee Discount / Waiver (%)</label>
                        <div style="position: relative;">
                            <input type="number" name="discount_percent" id="edit_discount_percent" min="0" max="100" step="0.5" placeholder="0" class="form-control-custom">
                            <span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); font-weight: 800; color: #94a3b8; font-size: 13px;">%</span>
                        </div>
                        <small style="color: #64748b; font-size: 11.5px; margin-top: 4px; display: block;">Students enrolled under this category automatically receive this fee waiver during invoice generation.</small>
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Description</label>
                        <textarea name="description" id="edit_description" rows="3" class="form-control-custom"></textarea>
                    </div>
                    <div class="form-group-custom" style="margin-bottom: 0;">
                        <label class="form-label-custom">Status</label>
                        <select name="status" id="edit_status" class="form-control-custom">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeEditModal()" class="btn-cancel">Cancel</button>
                    <button type="submit" class="btn-top-add">Update Category</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.add('active');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.remove('active');
        }

        function openEditModal(cat) {
            document.getElementById('edit_id').value = cat.id;
            document.getElementById('edit_name').value = cat.name || '';
            document.getElementById('edit_discount_percent').value = parseFloat(cat.discount_percent || 0);
            document.getElementById('edit_description').value = cat.description || '';
            document.getElementById('edit_status').value = cat.status || 'active';
            document.getElementById('editModal').classList.add('active');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        // Live table search filtering
        function filterCategories() {
            const query = document.getElementById('categorySearchInput').value.toLowerCase().trim();
            const rows = document.querySelectorAll('.category-row');

            rows.forEach(row => {
                const name = row.querySelector('.cat-name-cell').textContent.toLowerCase();
                const desc = row.querySelector('.cat-desc-cell').textContent.toLowerCase();
                if (name.includes(query) || desc.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Close modal on click backdrop
        window.addEventListener('click', function(e) {
            const addModal = document.getElementById('addModal');
            const editModal = document.getElementById('editModal');
            if (e.target === addModal) closeAddModal();
            if (e.target === editModal) closeEditModal();
        });
    </script>
</body>
</html>
