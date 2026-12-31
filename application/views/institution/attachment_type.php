<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Attachment Types', 'institution' => $institution)); ?>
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

        .btn-top-add {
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
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
            transition: all 0.2s ease;
        }

        .btn-top-add:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4);
            color: #ffffff;
        }

        /* KPI Metric Cards */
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
        .stat-icon-rose { background: #ffe4e6; color: #e11d48; }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Content Card */
        .content-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .content-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            background: #ffffff;
        }

        .card-title-group h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title-group p {
            font-size: 12.5px;
            color: var(--text-muted);
            margin: 3px 0 0 0;
        }

        .search-box-wrap {
            position: relative;
            min-width: 250px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .search-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* Types Table */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .types-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .types-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .types-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: var(--brand-dark);
            vertical-align: middle;
        }

        .types-table tr:hover {
            background-color: #fafbfc;
        }

        .type-badge-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #fffbeb;
            color: #d97706;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            margin-right: 12px;
            flex-shrink: 0;
            border: 1px solid #fef3c7;
        }

        .type-name-flex {
            display: flex;
            align-items: center;
        }

        .type-title {
            font-weight: 800;
            font-size: 14px;
            color: var(--brand-dark);
        }

        .badge-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-active { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .badge-inactive { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 12px;
        }

        .edit-btn { background: #fef3c7; color: #d97706; margin-right: 6px; }
        .edit-btn:hover { background: #fde68a; }
        .delete-btn { background: #fee2e2; color: #dc2626; }
        .delete-btn:hover { background: #fecaca; }

        /* Form & Modal Controls */
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-control-custom {
            width: 100%;
            height: 42px;
            padding: 8px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--brand-dark);
            background: #ffffff;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1050;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
        }

        .modal-overlay.active {
            display: flex;
            animation: fadeIn 0.2s ease-out;
        }

        .modal-box {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 540px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: slideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .modal-header-custom {
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-soft);
        }

        .modal-title-custom {
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close-btn {
            background: #f1f5f9;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
        }

        .modal-close-btn:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        .modal-body-custom {
            padding: 24px;
        }

        .modal-footer-custom {
            padding: 16px 24px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn-cancel-modal {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            color: var(--text-muted);
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-cancel-modal:hover {
            background: #f1f5f9;
            color: var(--brand-dark);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #fffbeb;
            color: #d97706;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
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
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-folder-tree" style="color: #f59e0b;"></i>
                        Attachment Types
                    </h1>
                    <p class="page-subtitle">Categorize and organize study materials, assignments, lecture slides, and question banks.</p>
                </div>
                <div>
                    <button type="button" class="btn-top-add" onclick="openAddTypeModal()">
                        <i class="fa-solid fa-plus-circle"></i> Add Attachment Type
                    </button>
                </div>
            </div>

            <!-- Flash Notifications -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #10b981;"></i>
                    <span><?php echo html_escape($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 18px; color: #ef4444;"></i>
                    <span><?php echo html_escape($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Calculated KPI Metrics -->
            <?php
            $total_types = !empty($types) ? count($types) : 0;
            $active_count = 0;
            $inactive_count = 0;
            if (!empty($types)) {
                foreach ($types as $t) {
                    if ($t->status === 'active') $active_count++;
                    else $inactive_count++;
                }
            }
            ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_types); ?></div>
                        <div class="stat-label">Total Categories</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($active_count); ?></div>
                        <div class="stat-label">Active Types</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-rose">
                        <i class="fa-solid fa-ban"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($inactive_count); ?></div>
                        <div class="stat-label">Inactive Types</div>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="content-card">
                <div class="content-card-header">
                    <div class="card-title-group">
                        <h3>
                            <i class="fa-solid fa-folder-closed" style="color: #f59e0b;"></i>
                            Configured Attachment Categories
                        </h3>
                        <p>Defined taxonomy types used when publishing content and resources</p>
                    </div>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="typeSearchInput" class="search-input" placeholder="Search category name..." onkeyup="filterTypes()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="types-table" id="typesTable">
                        <thead>
                            <tr>
                                <th style="width: 60px; text-align: center;">#</th>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th style="text-align: center; width: 140px;">Status</th>
                                <th style="text-align: right; width: 110px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($types)): ?>
                                <?php $i = 1; foreach ($types as $t): ?>
                                    <tr class="type-row-item">
                                        <td style="text-align: center; font-weight: 700; color: #94a3b8;">
                                            <?php echo $i++; ?>
                                        </td>
                                        <td>
                                            <div class="type-name-flex">
                                                <div class="type-badge-icon">
                                                    <i class="fa-solid fa-folder-tree"></i>
                                                </div>
                                                <div class="type-title">
                                                    <?php echo html_escape((string)($t->name ?? '')); ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="color: #64748b;">
                                            <?php echo html_escape($t->description ?: 'No description provided'); ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="badge-status <?php echo ($t->status === 'active') ? 'badge-active' : 'badge-inactive'; ?>">
                                                <i class="fa-solid <?php echo ($t->status === 'active') ? 'fa-check' : 'fa-xmark'; ?>" style="font-size: 10px;"></i>
                                                <?php echo ucfirst((string)($t->status ?? '')); ?>
                                            </span>
                                        </td>
                                        <td style="text-align: right;">
                                            <button type="button" class="action-btn edit-btn" title="Edit" onclick='openEditTypeModal(<?php echo json_encode($t, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                <i class="fa-solid fa-pencil"></i>
                                            </button>
                                            <form method="POST" action="<?php echo site_url('institution/attachment_type'); ?>" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this attachment type?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $t->id; ?>">
                                                <button type="submit" class="action-btn delete-btn" title="Delete">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <i class="fa-solid fa-folder-tree"></i>
                                            </div>
                                            <h4 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">No Attachment Types Defined</h4>
                                            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px 0;">Create categories like Syllabus, Question Bank, or Lesson Notes to organize materials.</p>
                                            <button type="button" class="btn-top-add" onclick="openAddTypeModal()">
                                                <i class="fa-solid fa-plus"></i> Add First Type
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
        <?php $this->load->view('institution/includes/footer'); ?>
    </div>

    <!-- Add/Edit Type Modal -->
    <div class="modal-overlay" id="typeModal">
        <div class="modal-box">
            <form method="POST" action="<?php echo site_url('institution/attachment_type'); ?>">
                <input type="hidden" name="action" id="modalTypeAction" value="add">
                <input type="hidden" name="id" id="modalTypeId" value="">

                <div class="modal-header-custom">
                    <h3 class="modal-title-custom" id="modalTypeTitle">
                        <i class="fa-solid fa-folder-tree" style="color: #f59e0b;"></i>
                        Add Attachment Type
                    </h3>
                    <button type="button" class="modal-close-btn" onclick="closeTypeModal()">&times;</button>
                </div>

                <div class="modal-body-custom">
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Type Name *</label>
                        <input type="text" name="name" id="modalTypeName" required class="form-control-custom" placeholder="e.g. Model Test Questions / Lesson Plan">
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Status</label>
                        <select name="status" id="modalTypeStatus" class="form-control-custom">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" id="modalTypeDesc" rows="3" class="form-control-custom" style="height: auto; padding: 10px;" placeholder="Brief description of this category"></textarea>
                    </div>
                </div>

                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel-modal" onclick="closeTypeModal()">Cancel</button>
                    <button type="submit" class="btn-top-add" id="modalTypeSubmit">Save Type</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const typeModal = document.getElementById('typeModal');
        const modalTypeAction = document.getElementById('modalTypeAction');
        const modalTypeId = document.getElementById('modalTypeId');
        const modalTypeTitle = document.getElementById('modalTypeTitle');
        const modalTypeName = document.getElementById('modalTypeName');
        const modalTypeStatus = document.getElementById('modalTypeStatus');
        const modalTypeDesc = document.getElementById('modalTypeDesc');
        const modalTypeSubmit = document.getElementById('modalTypeSubmit');

        function openAddTypeModal() {
            modalTypeAction.value = 'add';
            modalTypeId.value = '';
            modalTypeTitle.innerHTML = '<i class="fa-solid fa-folder-tree" style="color: #f59e0b;"></i> Add Attachment Type';
            modalTypeSubmit.innerHTML = '<i class="fa-solid fa-save"></i> Save Type';

            modalTypeName.value = '';
            modalTypeStatus.value = 'active';
            modalTypeDesc.value = '';

            typeModal.classList.add('active');
        }

        function openEditTypeModal(t) {
            modalTypeAction.value = 'edit';
            modalTypeId.value = t.id;
            modalTypeTitle.innerHTML = '<i class="fa-solid fa-pencil" style="color: #f59e0b;"></i> Edit Attachment Type';
            modalTypeSubmit.innerHTML = '<i class="fa-solid fa-check"></i> Update Type';

            modalTypeName.value = t.name || '';
            modalTypeStatus.value = t.status || 'active';
            modalTypeDesc.value = t.description || '';

            typeModal.classList.add('active');
        }

        function closeTypeModal() {
            typeModal.classList.remove('active');
        }

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeTypeModal();
            }
        });

        // Close on backdrop click
        window.addEventListener('click', function(e) {
            if (e.target === typeModal) {
                closeTypeModal();
            }
        });

        // Client-side search for attachment types
        function filterTypes() {
            const query = document.getElementById('typeSearchInput').value.toLowerCase().trim();
            const rows = document.querySelectorAll('#typesTable tbody tr.type-row-item');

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
