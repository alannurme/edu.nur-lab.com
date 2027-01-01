<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Visitor Log Register', 'institution' => $institution)); ?>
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
        .badge-purpose {
            background: #eff6ff;
            color: #2563eb;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 11.5px;
            border: 1px solid #bfdbfe;
            display: inline-block;
        }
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
        .btn-action-checkout {
            background: #fef3c7;
            color: #d97706;
            border: 1px solid #fde68a;
            padding: 4px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 700;
            font-size: 11.5px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .btn-action-checkout:hover {
            background: #fde68a;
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
                        <h1 class="page-title"><i class="fa-solid fa-address-book" style="color: #f59e0b; margin-right: 8px;"></i> Visitor Log Register</h1>
                        <p class="page-subtitle">Record campus visitors, purpose of visit, entry and exit times, ID details, and meeting notes.</p>
                    </div>
                    <div>
                        <button type="button" class="btn-add-primary" onclick="openVisitorModal()">
                            <i class="fa-solid fa-plus-circle"></i> Check In New Visitor
                        </button>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600; display:flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <!-- Visitors List Table -->
                <div class="card-panel">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                        <div class="card-header-title">
                            <i class="fa-solid fa-list-check" style="color: #10b981;"></i> Daily Campus Visitors Log
                        </div>
                    </div>
                    <div style="overflow-x: auto;">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th style="width: 45px;">#</th>
                                    <th>Visitor Details</th>
                                    <th>Purpose</th>
                                    <th>ID Card</th>
                                    <th>Timing</th>
                                    <th>Note</th>
                                    <th style="text-align: right; width: 170px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($visitors)): ?>
                                    <?php foreach ($visitors as $idx => $v): ?>
                                        <tr>
                                            <td><?php echo $idx + 1; ?></td>
                                            <td>
                                                <strong style="color: #0f172a; display: block;"><?php echo html_escape((string)($v->name ?? '')); ?></strong>
                                                <span style="font-size: 12px; color: #64748b;">
                                                    <i class="fa-solid fa-phone" style="font-size: 11px;"></i> <?php echo html_escape((string)($v->phone ?? '')); ?>
                                                    • <i class="fa-solid fa-users" style="font-size: 11px;"></i> <?php echo intval($v->number_of_person); ?> pers.
                                                </span>
                                            </td>
                                            <td><span class="badge-purpose"><?php echo html_escape((string)($v->purpose ?? '')); ?></span></td>
                                            <td><code style="background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 12px;"><?php echo html_escape($v->id_card ?: '-'); ?></code></td>
                                            <td>
                                                <div style="font-size: 12.5px;">
                                                    <span style="color: #059669; font-weight: 700;"><i class="fa-solid fa-arrow-right-to-bracket"></i> <?php echo date('h:i A', strtotime($v->in_time)); ?></span>
                                                    <span style="color: #94a3b8; margin: 0 4px;">→</span>
                                                    <?php if (!empty($v->out_time)): ?>
                                                        <span style="color: #64748b; font-weight: 700;"><i class="fa-solid fa-arrow-right-from-bracket"></i> <?php echo date('h:i A', strtotime($v->out_time)); ?></span>
                                                    <?php else: ?>
                                                        <form action="<?php echo site_url('institution/reception_visitors'); ?>" method="POST" style="display:inline;">
                                                            <input type="hidden" name="action" value="check_out">
                                                            <input type="hidden" name="id" value="<?php echo $v->id; ?>">
                                                            <button type="submit" class="btn-action-checkout" title="Check Out">
                                                                <i class="fa-solid fa-arrow-right-from-bracket"></i> Check Out
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                                <div style="font-size: 11.5px; color: #94a3b8; margin-top: 2px;"><?php echo date('M d, Y', strtotime($v->date)); ?></div>
                                            </td>
                                            <td><span style="color:#64748b; font-size:12.5px;"><?php echo html_escape($v->note ?: '-'); ?></span></td>
                                            <td>
                                                <div class="action-btns">
                                                    <button type="button" style="background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; padding:5px 9px; border-radius:6px; font-size:11.5px; font-weight:700; cursor:pointer;" onclick='printVisitorPass(<?php echo htmlspecialchars(json_encode(array("name"=>$v->name,"phone"=>$v->phone,"purpose"=>$v->purpose,"id_card"=>$v->id_card,"persons"=>$v->number_of_person,"date"=>$v->date,"in_time"=>$v->in_time,"school"=>$institution->school_name ?: "Institution")), ENT_QUOTES, "UTF-8"); ?>)' title="Print Visitor Pass">
                                                        <i class="fa-solid fa-print"></i> Pass
                                                    </button>
                                                    <button type="button" class="btn-action-edit" onclick="openEditVisitorModal(<?php echo htmlspecialchars(json_encode($v), ENT_QUOTES, 'UTF-8'); ?>)" title="Edit">
                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                    </button>
                                                    <form action="<?php echo site_url('institution/reception_visitors'); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Delete this visitor log?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $v->id; ?>">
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
                                        <td colspan="7" style="text-align: center; color: #94a3b8; padding: 40px;">No visitors registered today.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
    </div>

    <!-- Add/Edit Check In Visitor Modal -->
    <div class="modal-backdrop" id="visitorModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h4 id="visitorModalTitle"><i class="fa-solid fa-circle-plus" style="color: #2563eb;"></i> Check In New Visitor</h4>
                <button type="button" class="modal-close-btn" onclick="closeVisitorModal()">&times;</button>
            </div>
            <form action="<?php echo site_url('institution/reception_visitors'); ?>" method="POST" id="visitorForm">
                <input type="hidden" name="action" id="visitorFormAction" value="add">
                <input type="hidden" name="id" id="visitorId" value="">

                <div class="modal-body">
                    <div class="form-group">
                        <label>Purpose of Visit <span class="req">*</span></label>
                        <select name="purpose" id="field_v_purpose" class="form-control" required>
                            <option value="Admission Inquiry">Admission Inquiry</option>
                            <option value="Parent Teacher Meet">Parent Teacher Meet</option>
                            <option value="Official Meeting">Official Meeting</option>
                            <option value="Vendor / Delivery">Vendor / Delivery</option>
                            <?php foreach ($purposes as $pr): ?>
                                <option value="<?php echo html_escape((string)($pr->name ?? '')); ?>"><?php echo html_escape((string)($pr->name ?? '')); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Visitor Name <span class="req">*</span></label>
                        <input type="text" name="name" id="field_v_name" class="form-control" required placeholder="e.g. Mrs. Shamima Akter">
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Phone Number <span class="req">*</span></label>
                            <input type="text" name="phone" id="field_v_phone" class="form-control" required placeholder="01700-000000">
                        </div>
                        <div class="form-group">
                            <label>Persons Count</label>
                            <input type="number" name="number_of_person" id="field_v_persons" class="form-control" value="1" min="1">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>NID / ID Card Number</label>
                        <input type="text" name="id_card" id="field_v_id_card" class="form-control" placeholder="e.g. NID 1234567890">
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Visit Date <span class="req">*</span></label>
                            <input type="date" name="date" id="field_v_date" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label>In Time <span class="req">*</span></label>
                            <input type="time" name="in_time" id="field_v_in_time" class="form-control" required value="<?php echo date('H:i'); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Out Time (Optional)</label>
                        <input type="time" name="out_time" id="field_v_out_time" class="form-control">
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Meeting Note / Reason</label>
                        <textarea name="note" id="field_v_note" class="form-control" rows="2" placeholder="Whom did the visitor meet or notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeVisitorModal()">Cancel</button>
                    <button type="submit" class="btn-submit" id="visitorBtnSubmit">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i> Record Visitor Entry
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function printVisitorPass(v) {
            const w = window.open('', '_blank', 'width=420,height=480');
            if (!w) return;
            const esc = s => String(s || '-').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
            w.document.write(`<!DOCTYPE html><html><head><title>Visitor Pass</title><style>body{font-family:Arial,sans-serif;padding:18px;color:#0f172a}.card{border:2px dashed #0f172a;border-radius:10px;padding:16px}.h{text-align:center;border-bottom:1px solid #cbd5e1;padding-bottom:8px;margin-bottom:12px}table{width:100%;font-size:13px}td{padding:4px 0}.sig{margin-top:28px;display:flex;justify-content:space-between;font-size:11px;color:#475569}@media print{button{display:none}}</style></head><body><div class="card"><div class="h"><h3 style="margin:0">${esc(v.school)}</h3><div style="font-size:12px;font-weight:700;color:#d97706">VISITOR GATE PASS</div></div><table><tr><td><strong>Name:</strong></td><td>${esc(v.name)}</td></tr><tr><td><strong>Phone:</strong></td><td>${esc(v.phone)}</td></tr><tr><td><strong>Purpose:</strong></td><td>${esc(v.purpose)}</td></tr><tr><td><strong>ID Card:</strong></td><td>${esc(v.id_card)}</td></tr><tr><td><strong>Persons:</strong></td><td>${esc(v.persons)}</td></tr><tr><td><strong>Date / In Time:</strong></td><td>${esc(v.date)} | ${esc(v.in_time)}</td></tr></table><div class="sig"><span>Visitor Signature</span><span>Reception Officer</span></div></div><p style="text-align:center"><button onclick="window.print()" style="padding:8px 18px;cursor:pointer">Print Pass</button></p></body></html>`);
            w.document.close();
        }
        function openVisitorModal() {
            document.getElementById('visitorForm').reset();
            document.getElementById('visitorFormAction').value = 'add';
            document.getElementById('visitorId').value = '';
            document.getElementById('visitorModalTitle').innerHTML = '<i class="fa-solid fa-circle-plus" style="color: #2563eb;"></i> Check In New Visitor';
            document.getElementById('visitorBtnSubmit').innerHTML = '<i class="fa-solid fa-arrow-right-to-bracket"></i> Record Visitor Entry';
            document.getElementById('field_v_date').value = '<?php echo date('Y-m-d'); ?>';
            document.getElementById('field_v_in_time').value = '<?php echo date('H:i'); ?>';
            document.getElementById('field_v_persons').value = '1';
            document.getElementById('visitorModal').style.display = 'flex';
        }

        function openEditVisitorModal(data) {
            document.getElementById('visitorFormAction').value = 'edit';
            document.getElementById('visitorId').value = data.id;
            document.getElementById('visitorModalTitle').innerHTML = '<i class="fa-solid fa-pen-to-square" style="color: #2563eb;"></i> Edit Visitor Log';
            document.getElementById('visitorBtnSubmit').innerHTML = '<i class="fa-solid fa-check"></i> Update Visitor Log';

            document.getElementById('field_v_purpose').value = data.purpose || 'Admission Inquiry';
            document.getElementById('field_v_name').value = data.name || '';
            document.getElementById('field_v_phone').value = data.phone || '';
            document.getElementById('field_v_persons').value = data.number_of_person || 1;
            document.getElementById('field_v_id_card').value = data.id_card || '';
            document.getElementById('field_v_date').value = data.date || '';
            document.getElementById('field_v_in_time').value = data.in_time || '';
            document.getElementById('field_v_out_time').value = data.out_time || '';
            document.getElementById('field_v_note').value = data.note || '';

            document.getElementById('visitorModal').style.display = 'flex';
        }

        function closeVisitorModal() {
            document.getElementById('visitorModal').style.display = 'none';
        }

        window.addEventListener('click', function(e) {
            const modal = document.getElementById('visitorModal');
            if (e.target === modal) {
                closeVisitorModal();
            }
        });
    </script>
    <?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
