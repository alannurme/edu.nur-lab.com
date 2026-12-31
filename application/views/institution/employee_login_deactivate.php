<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Employee Login Deactivate', 'institution' => $institution)); ?>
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
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13.5px;
            color: #1e293b;
            outline: none;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }
        .form-control:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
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
        .badge-active { background: #dcfce7; color: #15803d; }
        .badge-deactivated { background: #fee2e2; color: #b91c1c; }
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
        .btn-deactivate {
            background: #fee2e2;
            color: #b91c1c;
            border-color: #fca5a5;
        }
        .btn-deactivate:hover {
            background: #b91c1c;
            color: #ffffff;
        }
        .btn-reactivate {
            background: #ecfdf5;
            color: #059669;
            border-color: #a7f3d0;
        }
        .btn-reactivate:hover {
            background: #059669;
            color: #ffffff;
        }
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
            max-width: 500px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            transform: scale(0.95);
            transition: all 0.25s ease;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal.active .modal-content {
            transform: scale(1);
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
                                <i class="fas fa-user-lock text-amber-500"></i>
                                Employee Login Deactivate
                            </h1>
                            <p class="page-subtitle">Manage portal login access and suspensions for staff of <strong><?= htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')) ?></strong></p>
                        </div>
                    </div>

                    <?php if (!empty($success)): ?>
                        <div class="alert-box alert-success">
                            <i class="fas fa-check-circle text-lg"></i>
                            <span><?= htmlspecialchars($success) ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Table -->
                    <div class="card-panel p-0 overflow-hidden">
                        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                            <div class="font-bold text-slate-800 text-base">Employee Portal Access</div>
                        </div>

                        <?php if (empty($employees)): ?>
                            <div class="empty-state">
                                <i class="fas fa-user-lock"></i>
                                <h3 class="text-base font-bold text-slate-700">No Employees Found</h3>
                                <p class="text-sm mt-1">Register employees to manage their portal login.</p>
                            </div>
                        <?php else: ?>
                            <div class="overflow-x-auto">
                                <table class="custom-table">
                                    <thead>
                                        <tr>
                                            <th>ID Code</th>
                                            <th>Employee Name</th>
                                            <th>Designation & Dept</th>
                                            <th>Username</th>
                                            <th>Login Status</th>
                                            <th>Suspension Reason</th>
                                            <th style="text-align: right;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($employees as $emp): ?>
                                            <tr>
                                                <td>
                                                    <span class="font-mono font-bold text-amber-600 bg-amber-50 px-2.5 py-1 rounded-md text-xs border border-amber-200">
                                                        <?= htmlspecialchars((string)($emp->employee_id ?? '')) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="font-bold text-slate-900"><?= htmlspecialchars($emp->first_name . ' ' . $emp->last_name) ?></div>
                                                    <div class="text-xs text-slate-400"><i class="fas fa-phone-alt text-[10px] mr-1"></i><?= htmlspecialchars($emp->phone ?: '-') ?></div>
                                                </td>
                                                <td>
                                                    <div class="font-semibold text-slate-800"><?= htmlspecialchars($emp->designation_name ?: 'Staff') ?></div>
                                                    <div class="text-xs text-slate-400"><?= htmlspecialchars($emp->department_name ?: 'General') ?></div>
                                                </td>
                                                <td>
                                                    <span class="font-mono text-xs bg-slate-100 text-slate-700 px-2 py-0.5 rounded">
                                                        <?= htmlspecialchars($emp->username ?: 'emp_'.$emp->id) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($emp->login_status === 'deactivated'): ?>
                                                        <span class="badge-status badge-deactivated"><i class="fas fa-ban text-[10px] mr-1"></i>Deactivated</span>
                                                    <?php else: ?>
                                                        <span class="badge-status badge-active"><i class="fas fa-check text-[10px] mr-1"></i>Active</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($emp->login_status === 'deactivated'): ?>
                                                        <span class="text-xs text-red-600 font-medium"><?= htmlspecialchars($emp->deactivate_reason ?: 'Suspended') ?></span>
                                                    <?php else: ?>
                                                        <span class="text-xs text-slate-400">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td style="text-align: right;">
                                                    <?php if ($emp->login_status === 'deactivated'): ?>
                                                        <form method="POST" action="<?= site_url('institution/employee_login_deactivate') ?>" class="inline" onsubmit="return confirm('Reactivate portal access for this employee?');">
                                                            <input type="hidden" name="action" value="activate">
                                                            <input type="hidden" name="employee_id" value="<?= $emp->id ?>">
                                                            <button type="submit" class="btn-action btn-reactivate">
                                                                <i class="fas fa-unlock"></i> Reactivate
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <button type="button" class="btn-action btn-deactivate" onclick='openDeactivateModal(<?= json_encode($emp, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) ?>)'>
                                                            <i class="fas fa-lock"></i> Deactivate
                                                        </button>
                                                    <?php endif; ?>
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
    </div>

    <!-- Deactivate Modal -->
    <div id="deactivateModal" class="modal">
        <div class="modal-content">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center text-sm font-bold"><i class="fas fa-user-lock"></i></span>
                    <h3 class="font-bold text-slate-800 text-lg">Deactivate Employee Portal Login</h3>
                </div>
                <button type="button" onclick="closeDeactivateModal()" class="text-slate-400 hover:text-slate-600 text-lg"><i class="fas fa-times"></i></button>
            </div>
            <form method="POST" action="<?= site_url('institution/employee_login_deactivate') ?>" class="p-6 space-y-4">
                <input type="hidden" name="action" value="deactivate">
                <input type="hidden" name="employee_id" id="modal_employee_id">

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800">
                    Suspending portal login for: <strong id="modal_employee_name"></strong>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Reason for Deactivation *</label>
                    <input type="text" name="reason" required placeholder="e.g. Leave, Resignation, Contract Ended" class="form-control">
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" onclick="closeDeactivateModal()" class="px-5 py-2.5 rounded-lg border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 text-sm">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-red-600 hover:bg-red-700 text-white font-bold text-sm">Deactivate Login</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openDeactivateModal(emp) {
            document.getElementById('modal_employee_id').value = emp.id;
            document.getElementById('modal_employee_name').textContent = emp.first_name + ' ' + (emp.last_name || '') + ' (' + emp.employee_id + ')';
            document.getElementById('deactivateModal').classList.add('active');
        }
        function closeDeactivateModal() {
            document.getElementById('deactivateModal').classList.remove('active');
        }
    </script>
</body>
</html>
