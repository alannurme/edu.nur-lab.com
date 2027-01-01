<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Phone Call Log', 'institution' => $institution)); ?>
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
        .call-badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: capitalize;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .call-badge.incoming { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .call-badge.outgoing { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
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
                        <h1 class="page-title"><i class="fa-solid fa-phone-volume" style="color: #f59e0b; margin-right: 8px;"></i> Phone Call Log</h1>
                        <p class="page-subtitle">Track incoming helpline queries, outgoing calls, conversation summary, and duration.</p>
                    </div>
                    <div>
                        <button type="button" class="btn-add-primary" onclick="openCallModal()">
                            <i class="fa-solid fa-plus-circle"></i> Log Phone Call
                        </button>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600; display:flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <!-- Call Logs List Table -->
                <div class="card-panel">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                        <div class="card-header-title">
                            <i class="fa-solid fa-list-numeric" style="color: #2563eb;"></i> Phone Call History & Registry
                        </div>
                    </div>
                    <div style="overflow-x: auto;">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th style="width: 45px;">#</th>
                                    <th>Call Type</th>
                                    <th>Contact Name</th>
                                    <th>Phone Number</th>
                                    <th>Date</th>
                                    <th>Duration</th>
                                    <th>Follow-up</th>
                                    <th>Call Summary</th>
                                    <th style="text-align: right; width: 170px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($calls)): ?>
                                    <?php foreach ($calls as $idx => $c): ?>
                                        <tr>
                                            <td><?php echo $idx + 1; ?></td>
                                            <td>
                                                <span class="call-badge <?php echo $c->call_type; ?>">
                                                    <i class="fa-solid <?php echo ($c->call_type == 'incoming') ? 'fa-phone-arrow-down-left' : 'fa-phone-arrow-up-right'; ?>"></i>
                                                    <?php echo ucfirst((string)($c->call_type ?? '')); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <strong style="color: #0f172a;"><?php echo html_escape((string)($c->name ?? '')); ?></strong>
                                                <?php if (!empty($call_matches[intval($c->id)])): ?>
                                                    <div style="font-size:11px; color:#059669; font-weight:700;"><i class="fa-solid fa-link"></i> <?php echo html_escape($call_matches[intval($c->id)]); ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php $raw_ph = preg_replace('/[^0-9]/', '', (string)($c->phone ?? '')); $wa_ph = (strlen($raw_ph) === 11 && substr($raw_ph,0,2)==='01') ? ('88'.$raw_ph) : $raw_ph; ?>
                                                <code style="background: #f1f5f9; padding: 2px 8px; border-radius: 4px; font-size: 12.5px;"><?php echo html_escape((string)($c->phone ?? '')); ?></code>
                                                <?php if ($raw_ph !== ''): ?>
                                                    <div style="margin-top:3px; display:flex; gap:6px; font-size:11px;">
                                                        <a href="tel:<?php echo html_escape($raw_ph); ?>" style="color:#2563eb; text-decoration:none; font-weight:700;"><i class="fa-solid fa-phone"></i> Call</a>
                                                        <a href="https://wa.me/<?php echo html_escape($wa_ph); ?>" target="_blank" style="color:#16a34a; text-decoration:none; font-weight:700;"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($c->date)); ?></td>
                                            <td><span style="color: #059669; font-weight: 700; font-size: 12.5px;"><?php echo html_escape($c->call_duration ?? $c->duration ?? '-'); ?></span></td>
                                            <td>
                                                <?php if (!empty($c->next_follow_up_date)): ?>
                                                    <span style="color: #2563eb; font-weight: 700; font-size: 12px;"><i class="fa-regular fa-clock"></i> <?php echo date('M d, Y', strtotime($c->next_follow_up_date)); ?></span>
                                                <?php else: ?>
                                                    <span style="color: #94a3b8;">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><span style="color: #64748b; font-size: 13px;"><?php echo html_escape($c->description ?: '-'); ?></span></td>
                                            <td>
                                                <div class="action-btns">
                                                    <button type="button" class="btn-action-edit" onclick="openEditCallModal(<?php echo htmlspecialchars(json_encode($c), ENT_QUOTES, 'UTF-8'); ?>)" title="Edit">
                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                    </button>
                                                    <form action="<?php echo site_url('institution/reception_calls'); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Delete this call record?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $c->id; ?>">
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
                                        <td colspan="9" style="text-align: center; color: #94a3b8; padding: 40px;">No phone calls logged yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
    </div>

    <!-- Add/Edit Log Call Modal -->
    <div class="modal-backdrop" id="callModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h4 id="callModalTitle"><i class="fa-solid fa-circle-plus" style="color: #2563eb;"></i> Log Phone Call</h4>
                <button type="button" class="modal-close-btn" onclick="closeCallModal()">&times;</button>
            </div>
            <form action="<?php echo site_url('institution/reception_calls'); ?>" method="POST" id="callForm">
                <input type="hidden" name="action" id="callFormAction" value="add">
                <input type="hidden" name="id" id="callId" value="">

                <div class="modal-body">
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Call Direction <span class="req">*</span></label>
                            <select name="call_type" id="field_c_type" class="form-control" required>
                                <option value="incoming">Incoming Call</option>
                                <option value="outgoing">Outgoing Call</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Caller / Receiver Name <span class="req">*</span></label>
                            <input type="text" name="name" id="field_c_name" class="form-control" required placeholder="e.g. Mahbubul Alam">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Phone Number <span class="req">*</span></label>
                            <input type="text" name="phone" id="field_c_phone" class="form-control" required placeholder="e.g. 01800-000000">
                        </div>
                        <div class="form-group">
                            <label>Call Duration</label>
                            <input type="text" name="call_duration" id="field_c_duration" class="form-control" placeholder="e.g. 3m 45s">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Call Date <span class="req">*</span></label>
                            <input type="date" name="date" id="field_c_date" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Next Follow-up Date</label>
                            <input type="date" name="next_follow_up_date" id="field_c_follow_up" class="form-control">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Call Summary / Conversation Notes</label>
                        <textarea name="description" id="field_c_desc" class="form-control" rows="3" placeholder="Summary of discussion, query details..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeCallModal()">Cancel</button>
                    <button type="submit" class="btn-submit" id="callBtnSubmit">
                        <i class="fa-solid fa-plus"></i> Save Call Log
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCallModal() {
            document.getElementById('callForm').reset();
            document.getElementById('callFormAction').value = 'add';
            document.getElementById('callId').value = '';
            document.getElementById('callModalTitle').innerHTML = '<i class="fa-solid fa-circle-plus" style="color: #2563eb;"></i> Log Phone Call';
            document.getElementById('callBtnSubmit').innerHTML = '<i class="fa-solid fa-plus"></i> Save Call Log';
            document.getElementById('field_c_date').value = '<?php echo date('Y-m-d'); ?>';
            document.getElementById('field_c_type').value = 'incoming';
            document.getElementById('callModal').style.display = 'flex';
        }

        function openEditCallModal(data) {
            document.getElementById('callFormAction').value = 'edit';
            document.getElementById('callId').value = data.id;
            document.getElementById('callModalTitle').innerHTML = '<i class="fa-solid fa-pen-to-square" style="color: #2563eb;"></i> Edit Call Log';
            document.getElementById('callBtnSubmit').innerHTML = '<i class="fa-solid fa-check"></i> Update Call Log';

            document.getElementById('field_c_type').value = data.call_type || 'incoming';
            document.getElementById('field_c_name').value = data.name || '';
            document.getElementById('field_c_phone').value = data.phone || '';
            document.getElementById('field_c_duration').value = data.call_duration || '';
            document.getElementById('field_c_date').value = data.date || '';
            document.getElementById('field_c_follow_up').value = data.next_follow_up_date || '';
            document.getElementById('field_c_desc').value = data.description || '';

            document.getElementById('callModal').style.display = 'flex';
        }

        function closeCallModal() {
            document.getElementById('callModal').style.display = 'none';
        }

        window.addEventListener('click', function(e) {
            const modal = document.getElementById('callModal');
            if (e.target === modal) {
                closeCallModal();
            }
        });
    </script>
    <?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
