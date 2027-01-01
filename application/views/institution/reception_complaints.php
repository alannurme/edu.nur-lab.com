<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Complaint Management', 'institution' => $institution)); ?>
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
        .card-header-title {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-add-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            transition: all 0.2s;
        }
        .btn-add-primary:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-1px);
        }
        .table-custom {
            width: 100%;
            border-collapse: collapse;
        }
        .table-custom th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-custom td {
            padding: 14px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: #1e293b;
            vertical-align: middle;
        }
        .complaint-status {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: capitalize;
            display: inline-block;
        }
        .complaint-status.pending { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .complaint-status.in_progress { background: #fef3c7; color: #d97706; border: 1px solid #fde68a; }
        .complaint-status.resolved { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .complaint-status.closed { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
        .action-btns {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }
        .btn-action-edit {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            padding: 6px 11px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.15s;
        }
        .btn-action-edit:hover {
            background: #dbeafe;
            color: #1d4ed8;
        }
        .btn-action-delete {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 6px 11px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.15s;
        }
        .btn-action-delete:hover {
            background: #fca5a5;
            color: #7f1d1d;
        }

        /* Modal Styles */
        .modal-backdrop {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            z-index: 99999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-dialog {
            background: #ffffff;
            width: 100%;
            max-width: 650px;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            animation: modalFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.96) translateY(-10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }
        .modal-header h4 {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }
        .modal-close-btn {
            background: transparent;
            border: none;
            font-size: 20px;
            color: #94a3b8;
            cursor: pointer;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s;
        }
        .modal-close-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
        }
        .modal-body {
            padding: 24px;
            max-height: calc(85vh - 130px);
            overflow-y: auto;
        }
        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-group label span.req {
            color: #ef4444;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #1e293b;
            background: #ffffff;
            outline: none;
            transition: all 0.15s ease;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        @media (max-width: 640px) {
            .form-grid-2 { grid-template-columns: 1fr; }
        }
        .btn-cancel {
            padding: 10px 18px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-cancel:hover {
            background: #f1f5f9;
        }
        .btn-submit {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            padding: 10px 22px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            transition: all 0.15s;
        }
        .btn-submit:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
        }
    </style>
</head>
<body>
    <?php $this->load->view('institution/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('institution/includes/header'); ?>
        <main class="content-container">
                <div class="page-header">
                    <div>
                        <h1 class="page-title"><i class="fa-solid fa-triangle-exclamation" style="color: #f59e0b; margin-right: 8px;"></i> Complaint Management</h1>
                        <p class="page-subtitle">Track grievances, feedback, parent complaints, resolution actions, and responsible staff.</p>
                    </div>
                    <div>
                        <button type="button" class="btn-add-primary" onclick="openComplaintModal()">
                            <i class="fa-solid fa-plus-circle"></i> Register New Complaint
                        </button>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600; display:flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <!-- Complaints List Table -->
                <div class="card-panel">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                        <div class="card-header-title">
                            <i class="fa-solid fa-list-check" style="color: #10b981;"></i> Grievance & Complaint Register
                        </div>
                    </div>
                    <div style="overflow-x: auto;">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th style="width: 45px;">#</th>
                                    <th>Complaint By</th>
                                    <th>Category & Details</th>
                                    <th>Assigned & Resolution</th>
                                    <th>Status</th>
                                    <th style="text-align: right; width: 170px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($complaints)): ?>
                                    <?php foreach ($complaints as $idx => $cmp): ?>
                                        <tr>
                                            <td><?php echo $idx + 1; ?></td>
                                            <td>
                                                <strong style="color: #0f172a; display: block;"><?php echo html_escape((string)($cmp->complaint_by ?? '')); ?></strong>
                                                <span style="font-size: 12px; color: #64748b;"><?php echo html_escape($cmp->phone ?: '-'); ?></span>
                                                <div style="font-size: 11px; color: #94a3b8; margin-top: 3px;"><?php echo date('M d, Y', strtotime($cmp->date)); ?></div>
                                            </td>
                                            <td>
                                                <span style="background: #f1f5f9; border: 1px solid #cbd5e1; padding: 2px 8px; border-radius: 6px; font-size: 11.5px; font-weight: 700; color: #334155; display: inline-block; margin-bottom: 4px;">
                                                    <?php echo html_escape((string)($cmp->complaint_type ?? '')); ?>
                                                </span>
                                                <div style="color:#334155; font-size:13px; line-height: 1.4;"><?php echo html_escape((string)($cmp->description ?? '')); ?></div>
                                            </td>
                                            <td>
                                                <div style="font-size: 12.5px; color: #2563eb; font-weight: 700;">
                                                    <i class="fa-solid fa-user-tie" style="font-size: 11px;"></i> <?php echo html_escape($cmp->assigned ?: 'Unassigned'); ?>
                                                </div>
                                                <div style="color:#059669; font-size:12px; margin-top: 3px;">
                                                    <?php echo html_escape($cmp->action_taken ?: 'No action logged yet'); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="complaint-status <?php echo $cmp->status; ?>"><?php echo str_replace('_', ' ', html_escape((string)($cmp->status ?? ''))); ?></span>
                                            </td>
                                            <td>
                                                <div class="action-btns">
                                                    <button type="button" class="btn-action-edit" onclick="openEditComplaintModal(<?php echo htmlspecialchars(json_encode($cmp), ENT_QUOTES, 'UTF-8'); ?>)" title="Edit">
                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                    </button>
                                                    <form action="<?php echo site_url('institution/reception_complaints'); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Delete this complaint record?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $cmp->id; ?>">
                                                        <button type="submit" class="btn-action-delete" title="Delete">
                                                            <i class="fa-solid fa-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center; color: #94a3b8; padding: 40px;">No complaints registered yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
    </div>

    <!-- Add/Edit Complaint Modal -->
    <div class="modal-backdrop" id="complaintModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h4 id="complaintModalTitle"><i class="fa-solid fa-circle-plus" style="color: #2563eb;"></i> Register New Complaint</h4>
                <button type="button" class="modal-close-btn" onclick="closeComplaintModal()">&times;</button>
            </div>
            <form action="<?php echo site_url('institution/reception_complaints'); ?>" method="POST" id="complaintForm">
                <input type="hidden" name="action" id="complaintFormAction" value="add">
                <input type="hidden" name="id" id="complaintId" value="">

                <div class="modal-body">
                    <div class="form-group">
                        <label>Complaint Category <span class="req">*</span></label>
                        <select name="complaint_type" id="field_cmp_type" class="form-control" required>
                            <option value="Academic Issue">Academic Issue</option>
                            <option value="Transport Facility">Transport Facility</option>
                            <option value="Canteen & Hygiene">Canteen & Hygiene</option>
                            <option value="Accounts & Fees">Accounts & Fees</option>
                            <?php foreach ($complaint_types as $ct): ?>
                                <option value="<?php echo html_escape((string)($ct->name ?? '')); ?>"><?php echo html_escape((string)($ct->name ?? '')); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Complaint By (Name) <span class="req">*</span></label>
                        <input type="text" name="complaint_by" id="field_cmp_by" class="form-control" required placeholder="e.g. Jashim Uddin (Guardian)">
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone" id="field_cmp_phone" class="form-control" placeholder="01700-000000">
                        </div>
                        <div class="form-group">
                            <label>Date <span class="req">*</span></label>
                            <input type="date" name="date" id="field_cmp_date" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Assigned Staff / Dept</label>
                            <input type="text" name="assigned" id="field_cmp_assigned" class="form-control" placeholder="e.g. Transport Officer">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" id="field_cmp_status" class="form-control">
                                <option value="pending">Pending</option>
                                <option value="in_progress">In Progress</option>
                                <option value="resolved">Resolved</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description <span class="req">*</span></label>
                        <textarea name="description" id="field_cmp_desc" class="form-control" rows="3" required placeholder="Describe the grievance / issue reported..."></textarea>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Priority</label>
                            <select name="priority" id="field_cmp_priority" class="form-control">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Resolved Date</label>
                            <input type="date" name="resolved_date" id="field_cmp_resolved_date" class="form-control">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Action Taken / Resolution</label>
                        <textarea name="action_taken" id="field_cmp_action" class="form-control" rows="2" placeholder="Initial action or steps taken..."></textarea>
                        <label style="display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; color:#059669; margin-top:8px; cursor:pointer;">
                            <input type="checkbox" name="notify_guardian" value="1"> Notify Guardian by SMS when marked Resolved
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeComplaintModal()">Cancel</button>
                    <button type="submit" class="btn-submit" id="complaintBtnSubmit">
                        <i class="fa-solid fa-paper-plane"></i> Submit Complaint
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openComplaintModal() {
            document.getElementById('complaintForm').reset();
            document.getElementById('complaintFormAction').value = 'add';
            document.getElementById('complaintId').value = '';
            document.getElementById('complaintModalTitle').innerHTML = '<i class="fa-solid fa-circle-plus" style="color: #2563eb;"></i> Register New Complaint';
            document.getElementById('complaintBtnSubmit').innerHTML = '<i class="fa-solid fa-paper-plane"></i> Submit Complaint';
            document.getElementById('field_cmp_date').value = '<?php echo date('Y-m-d'); ?>';
            document.getElementById('field_cmp_status').value = 'pending';
            document.getElementById('complaintModal').style.display = 'flex';
        }

        function openEditComplaintModal(data) {
            document.getElementById('complaintFormAction').value = 'edit';
            document.getElementById('complaintId').value = data.id;
            document.getElementById('complaintModalTitle').innerHTML = '<i class="fa-solid fa-pen-to-square" style="color: #2563eb;"></i> Edit Complaint Record';
            document.getElementById('complaintBtnSubmit').innerHTML = '<i class="fa-solid fa-check"></i> Update Complaint';

            document.getElementById('field_cmp_type').value = data.complaint_type || 'Academic Issue';
            document.getElementById('field_cmp_by').value = data.complaint_by || '';
            document.getElementById('field_cmp_phone').value = data.phone || '';
            document.getElementById('field_cmp_date').value = data.date || '';
            document.getElementById('field_cmp_assigned').value = data.assigned || '';
            document.getElementById('field_cmp_status').value = data.status || 'pending';
            if (document.getElementById('field_cmp_priority')) document.getElementById('field_cmp_priority').value = data.priority || 'medium';
            if (document.getElementById('field_cmp_resolved_date')) document.getElementById('field_cmp_resolved_date').value = data.resolved_date || '';
            document.getElementById('field_cmp_desc').value = data.description || '';
            document.getElementById('field_cmp_action').value = data.action_taken || '';

            document.getElementById('complaintModal').style.display = 'flex';
        }

        function closeComplaintModal() {
            document.getElementById('complaintModal').style.display = 'none';
        }

        window.addEventListener('click', function(e) {
            const modal = document.getElementById('complaintModal');
            if (e.target === modal) {
                closeComplaintModal();
            }
        });
    </script>
    <?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
