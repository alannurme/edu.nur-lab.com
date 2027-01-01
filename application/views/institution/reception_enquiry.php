<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Admission Enquiry', 'institution' => $institution)); ?>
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
        .status-badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: capitalize;
            display: inline-block;
        }
        .status-badge.active { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .status-badge.won { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
        .status-badge.passive { background: #fef3c7; color: #d97706; border: 1px solid #fde68a; }
        .status-badge.lost { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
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
                        <h1 class="page-title"><i class="fa-solid fa-user-plus" style="color: #f59e0b; margin-right: 8px;"></i> Admission Enquiry</h1>
                        <p class="page-subtitle">Track prospective student queries, guardian contacts, follow-up dates, and conversion status.</p>
                    </div>
                    <div>
                        <button type="button" class="btn-add-primary" onclick="openEnquiryModal()">
                            <i class="fa-solid fa-plus-circle"></i> Add Admission Enquiry
                        </button>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600; display:flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <!-- Enquiries List Table -->
                <div class="card-panel">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                        <div class="card-header-title">
                            <i class="fa-solid fa-list-ul" style="color: #2563eb;"></i> Enquiry Records List
                        </div>
                    </div>
                    <div style="overflow-x: auto;">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th style="width: 45px;">#</th>
                                    <th>Candidate / Guardian Name</th>
                                    <th>Class</th>
                                    <th>Source</th>
                                    <th>Enquiry Date</th>
                                    <th>Next Follow-up</th>
                                    <th>Status</th>
                                    <th style="text-align: right; width: 170px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($enquiries)): ?>
                                    <?php foreach ($enquiries as $idx => $e): ?>
                                        <tr>
                                            <td><?php echo $idx + 1; ?></td>
                                            <td>
                                                <strong style="color: #0f172a; display: block; font-size: 14px;"><?php echo html_escape((string)($e->name ?? '')); ?></strong>
                                                <span style="font-size: 12px; color: #64748b;">
                                                    <i class="fa-solid fa-phone" style="font-size:10px;"></i> <?php echo html_escape((string)($e->phone ?? '')); ?>
                                                    <?php if (!empty($e->email)): ?>
                                                        • <i class="fa-solid fa-envelope" style="font-size:10px;"></i> <?php echo html_escape((string)($e->email ?? '')); ?>
                                                    <?php endif; ?>
                                                </span>
                                            </td>
                                            <td><span style="background: #f8fafc; border: 1px solid #cbd5e1; padding: 3px 10px; border-radius: 6px; font-size: 12px; font-weight: 700;"><?php echo html_escape($e->class_name ?: 'General'); ?></span></td>
                                            <td><span style="color:#475569; font-size:12.5px;"><?php echo html_escape((string)($e->source ?? '')); ?></span></td>
                                            <td><?php echo date('M d, Y', strtotime($e->date)); ?></td>
                                            <td>
                                                <?php if (!empty($e->next_follow_up_date)): ?>
                                                    <span style="color: #2563eb; font-weight: 700; font-size: 12.5px;"><i class="fa-regular fa-calendar-check"></i> <?php echo date('M d, Y', strtotime($e->next_follow_up_date)); ?></span>
                                                <?php else: ?>
                                                    <span style="color:#94a3b8;">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><span class="status-badge <?php echo $e->status; ?>"><?php echo html_escape((string)($e->status ?? '')); ?></span></td>
                                            <td>
                                                <div class="action-btns">
                                                    <a href="<?php echo site_url('institution/admission_create?prefill_name=' . urlencode((string)$e->name) . '&prefill_phone=' . urlencode((string)$e->phone) . '&prefill_email=' . urlencode((string)($e->email ?? '')) . '&prefill_class=' . intval($e->class_id)); ?>" style="background:#059669; color:#fff; padding:5px 9px; border-radius:6px; font-size:11.5px; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:4px;" title="Convert to Admission">
                                                        <i class="fa-solid fa-user-plus"></i> Admit
                                                    </a>
                                                    <?php if (!empty($e->phone)): ?>
                                                        <form action="<?php echo site_url('institution/reception_enquiry'); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Send follow-up SMS to <?php echo html_escape($e->phone); ?>?');">
                                                            <input type="hidden" name="action" value="send_followup_sms">
                                                            <input type="hidden" name="id" value="<?php echo $e->id; ?>">
                                                            <button type="submit" style="background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; padding:5px 8px; border-radius:6px; font-size:11.5px; font-weight:700; cursor:pointer;" title="Send Follow-up SMS"><i class="fa-solid fa-comment-sms"></i></button>
                                                        </form>
                                                    <?php endif; ?>
                                                    <button type="button" class="btn-action-edit" onclick="openEditEnquiryModal(<?php echo htmlspecialchars(json_encode($e), ENT_QUOTES, 'UTF-8'); ?>)" title="Edit">
                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                    </button>
                                                    <form action="<?php echo site_url('institution/reception_enquiry'); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Delete this enquiry record?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $e->id; ?>">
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
                                        <td colspan="8" style="text-align: center; color: #94a3b8; padding: 40px;">No admission enquiries recorded yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
    </div>

    <!-- Add/Edit Admission Enquiry Modal -->
    <div class="modal-backdrop" id="enquiryModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h4 id="modalTitle"><i class="fa-solid fa-circle-plus" style="color: #2563eb;"></i> Add Admission Enquiry</h4>
                <button type="button" class="modal-close-btn" onclick="closeEnquiryModal()">&times;</button>
            </div>
            <form action="<?php echo site_url('institution/reception_enquiry'); ?>" method="POST" id="enquiryForm">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="enquiryId" value="">

                <div class="modal-body">
                    <div class="form-group">
                        <label>Candidate / Guardian Name <span class="req">*</span></label>
                        <input type="text" name="name" id="field_name" class="form-control" required placeholder="e.g. Rafiqul Islam">
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Phone Number <span class="req">*</span></label>
                            <input type="text" name="phone" id="field_phone" class="form-control" required placeholder="e.g. 01700-000000">
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" id="field_email" class="form-control" placeholder="e.g. parent@example.com">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Class Applying For</label>
                            <select name="class_id" id="field_class_id" class="form-control">
                                <option value="">-- Choose Class --</option>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo $c->id; ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Source Channel</label>
                            <select name="source" id="field_source" class="form-control">
                                <option value="Direct Walk-in">Direct Walk-in</option>
                                <option value="Phone Call">Phone Call</option>
                                <option value="Social Media">Social Media</option>
                                <option value="Website">Website</option>
                                <?php foreach ($sources as $s): ?>
                                    <option value="<?php echo html_escape((string)($s->name ?? '')); ?>"><?php echo html_escape((string)($s->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Enquiry Date <span class="req">*</span></label>
                            <input type="date" name="date" id="field_date" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Next Follow-up Date</label>
                            <input type="date" name="next_follow_up_date" id="field_next_follow_up_date" class="form-control" value="<?php echo date('Y-m-d', strtotime('+3 days')); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="field_status" class="form-control">
                            <option value="active">Active</option>
                            <option value="won">Admitted (Won)</option>
                            <option value="passive">Passive</option>
                            <option value="lost">Lost</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Notes / Requirements</label>
                        <textarea name="description" id="field_description" class="form-control" rows="3" placeholder="Candidate background, required scholarship or details..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeEnquiryModal()">Cancel</button>
                    <button type="submit" class="btn-submit" id="btnSubmitText">
                        <i class="fa-solid fa-plus"></i> Save Enquiry
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEnquiryModal() {
            document.getElementById('enquiryForm').reset();
            document.getElementById('formAction').value = 'add';
            document.getElementById('enquiryId').value = '';
            document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-circle-plus" style="color: #2563eb;"></i> Add Admission Enquiry';
            document.getElementById('btnSubmitText').innerHTML = '<i class="fa-solid fa-plus"></i> Save Enquiry';
            document.getElementById('field_date').value = '<?php echo date('Y-m-d'); ?>';
            document.getElementById('field_next_follow_up_date').value = '<?php echo date('Y-m-d', strtotime('+3 days')); ?>';
            document.getElementById('field_status').value = 'active';
            document.getElementById('enquiryModal').style.display = 'flex';
        }

        function openEditEnquiryModal(data) {
            document.getElementById('formAction').value = 'edit';
            document.getElementById('enquiryId').value = data.id;
            document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-pen-to-square" style="color: #2563eb;"></i> Edit Admission Enquiry';
            document.getElementById('btnSubmitText').innerHTML = '<i class="fa-solid fa-check"></i> Update Enquiry';

            document.getElementById('field_name').value = data.name || '';
            document.getElementById('field_phone').value = data.phone || '';
            document.getElementById('field_email').value = data.email || '';
            document.getElementById('field_class_id').value = data.class_id || '';
            document.getElementById('field_source').value = data.source || 'Direct Walk-in';
            document.getElementById('field_date').value = data.date || '';
            document.getElementById('field_next_follow_up_date').value = data.next_follow_up_date || '';
            document.getElementById('field_status').value = data.status || 'active';
            document.getElementById('field_description').value = data.description || '';

            document.getElementById('enquiryModal').style.display = 'flex';
        }

        function closeEnquiryModal() {
            document.getElementById('enquiryModal').style.display = 'none';
        }

        window.addEventListener('click', function(e) {
            const modal = document.getElementById('enquiryModal');
            if (e.target === modal) {
                closeEnquiryModal();
            }
        });
    </script>
    <?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
