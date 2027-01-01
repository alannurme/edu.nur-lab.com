<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Designations', 'institution' => $institution)); ?>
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
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.28);
            transition: all 0.2s ease;
        }

        .btn-top-add:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.38);
        }

        /* KPI Stat Cards */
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
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Main Table Panel */
        .table-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .table-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .custom-desig-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        .custom-desig-table thead th {
            background: #f8fafc;
            color: #475569;
            font-weight: 800;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .custom-desig-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }

        .custom-desig-table tbody tr:hover {
            background: #f8fafc;
        }

        .custom-desig-table tbody td {
            padding: 14px 18px;
            vertical-align: middle;
            color: var(--text-body);
        }

        .desig-icon-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .badge-status {
            padding: 3.5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-active { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .badge-inactive { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        .btn-action-edit {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
            padding: 5.5px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s;
        }

        .btn-action-edit:hover {
            background: #f59e0b;
            color: #ffffff;
            border-color: #f59e0b;
            transform: translateY(-1px);
        }

        .btn-action-del {
            background: #fff1f2;
            color: #e11d48;
            border: 1px solid #fecdd3;
            padding: 5.5px 9px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-action-del:hover {
            background: #e11d48;
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* Modal Dialogs */
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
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
            border-radius: 16px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            transform: scale(0.96);
            transition: all 0.25s ease;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .modal.active .modal-content {
            transform: scale(1);
        }

        .modal-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }

        .modal-body {
            padding: 20px 22px;
            overflow-y: auto;
        }

        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            background: #f8fafc;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 5px;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 9.5px 12px;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13.5px;
            color: #0f172a;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
            background: #ffffff;
        }

        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-reset {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid var(--border-soft);
            padding: 9px 16px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        .alert-box {
            padding: 14px 18px;
            border-radius: var(--radius-md);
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
            padding: 56px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 46px;
            color: #cbd5e1;
            margin-bottom: 12px;
            display: block;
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
            <div class="content-wrapper">

                <!-- Page Header -->
                <div class="page-header-wrap">
                    <div>
                        <h1 class="page-title">
                            <i class="fa-solid fa-id-badge" style="color: #f59e0b;"></i>
                            <span>Employee Designations</span>
                        </h1>
                        <p class="page-subtitle">
                            Configure staff designations, ranks, and roles for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </p>
                    </div>
                    <button type="button" class="btn-top-add" onclick="openAddModal()">
                        <i class="fa-solid fa-plus"></i> Add Designation
                    </button>
                </div>

                <!-- Alert Messages -->
                <?php if (!empty($success)): ?>
                    <div class="alert-box alert-success">
                        <i class="fa-solid fa-circle-check" style="font-size: 16px; color: #059669;"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>

                <?php
                $total_des = count($designations ?? []);
                $active_des = 0;
                foreach ($designations as $des) {
                    if (($des->status ?? '') === 'active') $active_des++;
                }
                ?>

                <!-- KPI Metric Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-amber">
                            <i class="fa-solid fa-id-card-clip"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_des; ?></div>
                            <div class="stat-label">Total Designations</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $active_des; ?></div>
                            <div class="stat-label">Active Ranks</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-blue">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo ($total_des - $active_des); ?></div>
                            <div class="stat-label">Inactive Ranks</div>
                        </div>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-card-header">
                        <div style="font-weight: 800; font-size: 15px; color: #0f172a; display: flex; align-items: center; gap: 10px;">
                            <span>Designations Directory</span>
                            <span style="font-size: 12px; background: #f1f5f9; color: #475569; padding: 2px 10px; border-radius: 12px; font-weight: 800;">
                                <?php echo count($designations ?? []); ?> found
                            </span>
                        </div>
                        <div style="font-size: 12.5px; color: #64748b;">
                            Showing employee designations configured in this branch
                        </div>
                    </div>

                    <?php if (empty($designations)): ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-id-badge"></i>
                            <h3 style="font-size: 16px; font-weight: 800; color: #334155;">No Designations Found</h3>
                            <p style="font-size: 13px; color: #64748b; margin-top: 4px;">Click the button below to add your first staff designation.</p>
                            <button type="button" class="btn-top-add" onclick="openAddModal()" style="margin-top: 14px;">
                                <i class="fa-solid fa-plus"></i> Add Designation
                            </button>
                        </div>
                    <?php else: ?>
                        <div style="overflow-x: auto;">
                            <table class="custom-desig-table">
                                <thead>
                                    <tr>
                                        <th style="width: 60px;">#</th>
                                        <th>Designation Title</th>
                                        <th>Department</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th style="text-align: right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($designations as $idx => $des): ?>
                                        <tr>
                                            <td style="font-family: monospace; font-weight: 700; color: #94a3b8;">
                                                <?php echo sprintf('%02d', $idx + 1); ?>
                                            </td>
                                            <td>
                                                <div style="display: flex; align-items: center; gap: 12px;">
                                                    <div class="desig-icon-box">
                                                        <i class="fa-solid fa-id-badge"></i>
                                                    </div>
                                                    <div>
                                                        <div style="font-weight: 800; color: #0f172a; font-size: 14px;">
                                                            <?php echo htmlspecialchars((string)($des->name ?? '')); ?>
                                                        </div>
                                                        <div style="font-size: 11.5px; color: #64748b;">
                                                            Staff Rank / Role
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span style="font-size: 12.5px; font-weight: 700; color: #334155;">
                                                    <?php echo htmlspecialchars(!empty($des->department_name) ? $des->department_name : '—'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span style="font-size: 12.5px; color: #475569;">
                                                    <?php echo htmlspecialchars($des->description ?: 'No description provided'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if (($des->status ?? 'active') === 'active'): ?>
                                                    <span class="badge-status badge-active">
                                                        <i class="fa-solid fa-circle-check" style="font-size: 9px;"></i> Active
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge-status badge-inactive">
                                                        <i class="fa-solid fa-circle-xmark" style="font-size: 9px;"></i> Inactive
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 6px;">
                                                    <button type="button" class="btn-action-edit" onclick='openEditModal(<?php echo json_encode($des, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' title="Edit Designation">
                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                    </button>
                                                    <form method="POST" action="<?php echo site_url('institution/employee_designation'); ?>" style="display: inline; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this designation?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $des->id; ?>">
                                                        <button type="submit" class="btn-action-del" title="Delete Designation">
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

    <!-- Add Designation Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #fffbeb; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-plus"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Add New Designation</h3>
                        <p style="font-size: 12px; color: #64748b; margin: 2px 0 0 0;">Create a staff rank or title</p>
                    </div>
                </div>
                <button type="button" onclick="closeAddModal()" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form method="POST" action="<?php echo site_url('institution/employee_designation'); ?>" style="margin: 0;">
                <input type="hidden" name="action" value="add">

                <div class="modal-body" style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label class="form-label">Department *</label>
                        <select name="department_id" required class="form-control" style="font-weight: 600;">
                            <option value="">-- Choose Department --</option>
                            <?php if (!empty($departments)): ?>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?php echo intval($dept->id); ?>"><?php echo htmlspecialchars((string)($dept->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Designation Title *</label>
                        <input type="text" name="name" required placeholder="e.g. Senior Teacher, Headmaster, Accountant, Lab Assistant" class="form-control">
                    </div>

                    <div>
                        <label class="form-label">Description (Optional)</label>
                        <textarea name="description" rows="3" placeholder="Brief note about role responsibilities..." class="form-control" style="resize: vertical;"></textarea>
                    </div>

                    <div>
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control" style="font-weight: 700;">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closeAddModal()" class="btn-reset">Cancel</button>
                    <button type="submit" class="btn-top-add" style="padding: 9px 20px; font-size: 13px;">
                        <i class="fa-solid fa-check"></i> Save Designation
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Designation Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Edit Designation</h3>
                        <p style="font-size: 12px; color: #64748b; margin: 2px 0 0 0;">Update designation information</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditModal()" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form method="POST" action="<?php echo site_url('institution/employee_designation'); ?>" style="margin: 0;">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">

                <div class="modal-body" style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label class="form-label">Department *</label>
                        <select name="department_id" id="edit_department_id" required class="form-control" style="font-weight: 600;">
                            <option value="">-- Choose Department --</option>
                            <?php if (!empty($departments)): ?>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?php echo intval($dept->id); ?>"><?php echo htmlspecialchars((string)($dept->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Designation Title *</label>
                        <input type="text" name="name" id="edit_name" required class="form-control">
                    </div>

                    <div>
                        <label class="form-label">Description (Optional)</label>
                        <textarea name="description" id="edit_description" rows="3" class="form-control" style="resize: vertical;"></textarea>
                    </div>

                    <div>
                        <label class="form-label">Status</label>
                        <select name="status" id="edit_status" class="form-control" style="font-weight: 700;">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closeEditModal()" class="btn-reset">Cancel</button>
                    <button type="submit" class="btn-top-add" style="padding: 9px 20px; font-size: 13px;">
                        <i class="fa-solid fa-check"></i> Update Designation
                    </button>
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

        function openEditModal(des) {
            document.getElementById('edit_id').value = des.id;
            document.getElementById('edit_department_id').value = des.department_id || '';
            document.getElementById('edit_name').value = des.name || '';
            document.getElementById('edit_description').value = des.description || '';
            document.getElementById('edit_status').value = des.status || 'active';
            document.getElementById('editModal').classList.add('active');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        window.addEventListener('click', function(e) {
            const aModal = document.getElementById('addModal');
            const eModal = document.getElementById('editModal');
            if (e.target === aModal) closeAddModal();
            if (e.target === eModal) closeEditModal();
        });
    </script>
<?php if (!empty($auto_map_preview)): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const rows = <?php echo json_encode($auto_map_preview, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    const anchor = document.querySelector('table');
    if (!anchor || !rows.length) return;
    const box = document.createElement('form');
    box.method = 'POST';
    box.action = '<?php echo site_url("institution/employee_designation"); ?>';
    box.style.cssText = 'background:#fffbeb;border:1.5px solid #f59e0b;border-radius:12px;padding:14px 18px;margin-bottom:16px;font-size:12.5px;color:#78350f;';
    box.innerHTML = `<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
        <input type="hidden" name="action" value="apply_auto_map">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:10px;">
            <strong><i class="fa-solid fa-sitemap"></i> ${rows.length} designation(s) have no department — Review &amp; Apply Mapping Preview:</strong>
            <button type="submit" style="background:#d97706;color:#fff;border:none;padding:6px 14px;border-radius:8px;font-weight:800;cursor:pointer;">Confirm &amp; Apply Mapping</button>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:8px;">`
        + rows.map(r => `<div style="background:#fff;border:1px solid #fde68a;border-radius:8px;padding:6px 10px;display:flex;justify-content:space-between;align-items:center;gap:6px;">
            <strong>${r.name}</strong>
            <select name="des_dept_map[${r.id}]" style="padding:3px 6px;border:1px solid #cbd5e1;border-radius:6px;font-size:11.5px;font-weight:700;">
                <option value="Administration" ${r.suggested==='Administration'?'selected':''}>Administration</option>
                <option value="Teaching" ${r.suggested==='Teaching'?'selected':''}>Teaching</option>
                <option value="Support Staff" ${r.suggested==='Support Staff'?'selected':''}>Support Staff</option>
            </select>
        </div>`).join('') + `</div>`;
    anchor.parentNode.insertBefore(box, anchor);
});
</script>
<?php endif; ?>
</body>
</html>
