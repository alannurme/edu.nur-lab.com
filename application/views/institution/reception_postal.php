<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Postal Record', 'institution' => $institution)); ?>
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
        .postal-badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: capitalize;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .postal-badge.receive { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .postal-badge.dispatch { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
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
                        <h1 class="page-title"><i class="fa-solid fa-envelope-open-text" style="color: #f59e0b; margin-right: 8px;"></i> Postal Record</h1>
                        <p class="page-subtitle">Manage official dispatched and received postal mails, documents, and reference tracking.</p>
                    </div>
                    <div>
                        <button type="button" class="btn-add-primary" onclick="openPostalModal()">
                            <i class="fa-solid fa-plus-circle"></i> Add Postal Record
                        </button>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600; display:flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <!-- Postal Records List Table -->
                <div class="card-panel">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                        <div class="card-header-title">
                            <i class="fa-solid fa-envelopes-bulk" style="color: #2563eb;"></i> Dispatched & Received Postal Register
                        </div>
                    </div>
                    <div style="overflow-x: auto;">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th style="width: 45px;">#</th>
                                    <th>Type</th>
                                    <th>Title / Subject</th>
                                    <th>Ref No</th>
                                    <th>From Sender</th>
                                    <th>To Receiver</th>
                                    <th>Date</th>
                                    <th style="text-align: right; width: 170px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($postals)): ?>
                                    <?php foreach ($postals as $idx => $p): ?>
                                        <tr>
                                            <td><?php echo $idx + 1; ?></td>
                                            <td>
                                                <span class="postal-badge <?php echo $p->type; ?>">
                                                    <i class="fa-solid <?php echo ($p->type == 'receive') ? 'fa-arrow-down' : 'fa-arrow-up'; ?>"></i>
                                                    <?php echo ucfirst((string)($p->type ?? '')); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <strong style="color: #0f172a; display: block;">
                                                    <?php 
                                                        $disp_title = !empty($p->from_title) ? $p->from_title : (!empty($p->to_title) ? $p->to_title : (!empty($p->reference_no) ? $p->reference_no : 'Postal Entry'));
                                                        echo html_escape($disp_title); 
                                                    ?>
                                                </strong>
                                                <?php if (!empty($p->note)): ?>
                                                    <span style="font-size: 12px; color: #64748b;"><?php echo html_escape((string)($p->note ?? '')); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td><code style="background: #f1f5f9; padding: 3px 8px; border-radius: 6px; font-size: 12px; font-weight: 700;"><?php echo html_escape($p->reference_no ?: '-'); ?></code></td>
                                            <td><?php echo html_escape($p->from_title ?: '-'); ?></td>
                                            <td><?php echo html_escape($p->to_title ?: '-'); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($p->date)); ?></td>
                                            <td>
                                                <div class="action-btns">
                                                    <button type="button" class="btn-action-edit" onclick="openEditPostalModal(<?php echo htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8'); ?>)" title="Edit">
                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                    </button>
                                                    <form action="<?php echo site_url('institution/reception_postal'); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Delete this postal record?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $p->id; ?>">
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
                                        <td colspan="8" style="text-align: center; color: #94a3b8; padding: 40px;">No postal records added yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
    </div>

    <!-- Add/Edit Postal Record Modal -->
    <div class="modal-backdrop" id="postalModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h4 id="postalModalTitle"><i class="fa-solid fa-circle-plus" style="color: #2563eb;"></i> Add Postal Entry</h4>
                <button type="button" class="modal-close-btn" onclick="closePostalModal()">&times;</button>
            </div>
            <form action="<?php echo site_url('institution/reception_postal'); ?>" method="POST" id="postalForm">
                <input type="hidden" name="action" id="postalFormAction" value="add">
                <input type="hidden" name="id" id="postalId" value="">

                <div class="modal-body">
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Postal Type <span class="req">*</span></label>
                            <select name="type" id="field_p_type" class="form-control" required>
                                <option value="receive">Received (Inward Mail)</option>
                                <option value="dispatch">Dispatched (Outward Mail)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Reference No / Memo</label>
                            <input type="text" name="reference_no" id="field_p_ref_no" class="form-control" placeholder="e.g. REF-2026-081">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>From (Sender) <span class="req">*</span></label>
                            <input type="text" name="from_title" id="field_p_from" class="form-control" required placeholder="e.g. Education Board Dhaka">
                        </div>
                        <div class="form-group">
                            <label>To (Receiver) <span class="req">*</span></label>
                            <input type="text" name="to_title" id="field_p_to" class="form-control" required placeholder="e.g. Principal Office">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Postal Date <span class="req">*</span></label>
                        <input type="date" name="date" id="field_p_date" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Notes / Confidentiality</label>
                        <textarea name="note" id="field_p_note" class="form-control" rows="2" placeholder="Tracking courier number, notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closePostalModal()">Cancel</button>
                    <button type="submit" class="btn-submit" id="postalBtnSubmit">
                        <i class="fa-solid fa-plus"></i> Save Postal Record
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPostalModal() {
            document.getElementById('postalForm').reset();
            document.getElementById('postalFormAction').value = 'add';
            document.getElementById('postalId').value = '';
            document.getElementById('postalModalTitle').innerHTML = '<i class="fa-solid fa-circle-plus" style="color: #2563eb;"></i> Add Postal Entry';
            document.getElementById('postalBtnSubmit').innerHTML = '<i class="fa-solid fa-plus"></i> Save Postal Record';
            document.getElementById('field_p_date').value = '<?php echo date('Y-m-d'); ?>';
            document.getElementById('field_p_type').value = 'receive';
            document.getElementById('postalModal').style.display = 'flex';
        }

        function openEditPostalModal(data) {
            document.getElementById('postalFormAction').value = 'edit';
            document.getElementById('postalId').value = data.id;
            document.getElementById('postalModalTitle').innerHTML = '<i class="fa-solid fa-pen-to-square" style="color: #2563eb;"></i> Edit Postal Entry';
            document.getElementById('postalBtnSubmit').innerHTML = '<i class="fa-solid fa-check"></i> Update Postal Record';

            document.getElementById('field_p_type').value = data.type || 'receive';
            document.getElementById('field_p_ref_no').value = data.reference_no || '';
            document.getElementById('field_p_from').value = data.from_title || '';
            document.getElementById('field_p_to').value = data.to_title || '';
            document.getElementById('field_p_date').value = data.date || '';
            document.getElementById('field_p_note').value = data.note || '';

            document.getElementById('postalModal').style.display = 'flex';
        }

        function closePostalModal() {
            document.getElementById('postalModal').style.display = 'none';
        }

        window.addEventListener('click', function(e) {
            const modal = document.getElementById('postalModal');
            if (e.target === modal) {
                closePostalModal();
            }
        });
    </script>
    <?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
