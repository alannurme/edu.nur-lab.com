<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Subscriptions')); ?>
    <style>
        .card-panel { background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 28px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03); }
        .table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; min-width: 750px; border-collapse: separate; border-spacing: 0 8px; text-align: left; }
        th { font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; padding: 14px 12px; border-bottom: 1px solid #e2e8f0; }
        td { padding: 16px 12px; font-size: 14px; border-bottom: 1px solid #f1f5f9; color: #1e293b; }

        .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .status-active { background: #ecfdf5; color: #10b981; }
        .status-pending { background: #fffbeb; color: #f59e0b; }
        .status-expired { background: #fef2f2; color: #ef4444; }

        .btn-add {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            transition: all 0.2s ease;
        }

        .btn-add:hover {
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
            transform: translateY(-1px);
        }

        /* Modal Overlay */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 16px;
            box-sizing: border-box;
            backdrop-filter: blur(4px);
        }

        .modal-overlay.show { display: flex; }

        .modal-box {
            background: #ffffff;
            width: 100%;
            max-width: 580px;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            box-sizing: border-box;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .modal-header h3 { font-size: 18px; font-weight: 800; color: #0f172a; margin: 0; }
        .close-modal { font-size: 22px; color: #94a3b8; cursor: pointer; border: none; background: none; }
        .close-modal:hover { color: #ef4444; }

        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 700; color: #475569; margin-bottom: 6px; }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            box-sizing: border-box;
            background: #ffffff;
            color: #0f172a;
        }

        .form-group input:focus, .form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        @media (max-width: 768px) {
            .card-panel { padding: 18px !important; }
            .form-grid-2 { grid-template-columns: 1fr; }
        }

        .admin-footer { padding: 20px 32px; background: #ffffff; border-top: 1px solid #e2e8f0; text-align: center; font-size: 13px; color: #64748b; }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <?php $this->load->view('admin/includes/sidebar'); ?>

    <!-- Main Content -->
    <div class="main-wrapper">
        <!-- Header Bar -->
        <?php $this->load->view('admin/includes/header'); ?>

        <main class="content-container" style="padding: 32px;">
            <?php if(!empty($success)): ?>
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <?php if(!empty($error)): ?>
                <div style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="card-panel">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
                    <div>
                        <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0;">Active Institute Subscriptions</h3>
                        <p style="font-size: 13px; color: #64748b; margin: 0;">Monitor institute subscriptions, package renewal status, and billing details</p>
                    </div>
                    <button type="button" class="btn-add" id="openAddSubModalBtn">
                        <i class="fa-solid fa-plus"></i> Add Subscription
                    </button>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr style="background: #f8fafc; border-radius: 8px;">
                                <th style="padding: 12px 14px; border-top-left-radius: 8px; border-bottom-left-radius: 8px;">Institute</th>
                                <th style="padding: 12px 14px;">Package Plan</th>
                                <th style="padding: 12px 14px;">Billing Amount</th>
                                <th style="padding: 12px 14px;">Status</th>
                                <th style="padding: 12px 14px;">Start Date</th>
                                <th style="padding: 12px 14px;">Expiry Date</th>
                                <th style="padding: 12px 14px; text-align: center; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($subscriptions)): ?>
                                <?php foreach($subscriptions as $sub): ?>
                                    <?php 
                                        $curr_sym = !empty($sub->currency_symbol) ? $sub->currency_symbol : '৳';
                                        $status = strtolower($sub->status ?? 'active');
                                        $status_class = ($status === 'active') ? 'status-active' : (($status === 'pending') ? 'status-pending' : 'status-expired');
                                        
                                        // Calculate days left
                                        $today = new DateTime();
                                        $expiry = !empty($sub->end_date) ? new DateTime($sub->end_date) : null;
                                        $days_left = $expiry ? $today->diff($expiry)->format("%r%a") : 0;
                                    ?>
                                    <tr style="background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.03); border-radius: 8px; transition: transform 0.15s ease;">
                                        <td style="padding: 12px 14px; border-top-left-radius: 8px; border-bottom-left-radius: 8px; border: 1px solid #e2e8f0; border-right: none;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <div style="width: 38px; height: 38px; border-radius: 8px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid #cbd5e1; flex-shrink: 0;">
                                                    <?php if(!empty($sub->logo) && file_exists(FCPATH . 'uploads/' . $sub->logo)): ?>
                                                        <img src="<?php echo base_url('uploads/' . $sub->logo); ?>" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                                                    <?php else: ?>
                                                        <i class="fa-solid fa-school" style="font-size: 16px;"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <div style="font-weight: 800; color: #0f172a; font-size: 14px;"><?php echo htmlspecialchars((string)($sub->school_name ?? '')); ?></div>
                                                    <?php if(!empty($sub->branch_name)): ?>
                                                        <div style="font-size: 11px; color: #64748b; font-weight: 600;"><?php echo htmlspecialchars((string)($sub->branch_name ?? '')); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="padding: 12px 14px; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
                                            <span style="background: #eef2ff; color: #4f46e5; font-size: 12px; font-weight: 700; padding: 5px 12px; border-radius: 6px; display: inline-flex; align-items: center; gap: 5px;">
                                                <i class="fa-solid fa-box-archive"></i> <?php echo htmlspecialchars($sub->plan_name ?? 'Custom Plan'); ?>
                                            </span>
                                        </td>
                                        <td style="padding: 12px 14px; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; font-weight: 800; color: #0f172a;">
                                            <?php echo htmlspecialchars($curr_sym); ?> <?php echo number_format(floatval($sub->amount ?? 0), 2); ?>
                                        </td>
                                        <td style="padding: 12px 14px; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
                                            <span class="status-badge <?php echo $status_class; ?>">
                                                <i class="fa-solid fa-circle" style="font-size: 7px;"></i> <?php echo ucfirst($status); ?>
                                            </span>
                                        </td>
                                        <td style="padding: 12px 14px; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; font-size: 13px; color: #475569;">
                                            <i class="fa-regular fa-calendar-check" style="color: #94a3b8; margin-right: 4px;"></i> <?php echo $sub->start_date ? date('d M, Y', strtotime($sub->start_date)) : 'N/A'; ?>
                                        </td>
                                        <td style="padding: 12px 14px; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; font-size: 13px;">
                                            <div style="color: #0f172a; font-weight: 600;">
                                                <i class="fa-regular fa-calendar-xmark" style="color: #ef4444; margin-right: 4px;"></i> <?php echo $sub->end_date ? date('d M, Y', strtotime($sub->end_date)) : 'N/A'; ?>
                                            </div>
                                            <?php if($days_left >= 0): ?>
                                                <span style="font-size: 11px; color: #059669; font-weight: 600;"><?php echo $days_left; ?> days left</span>
                                            <?php else: ?>
                                                <span style="font-size: 11px; color: #dc2626; font-weight: 700;">Expired</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="padding: 12px 14px; text-align: center; border-top-right-radius: 8px; border-bottom-right-radius: 8px; border: 1px solid #e2e8f0; border-left: none;">
                                            <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                                                <button type="button" onclick="editSub(<?php echo htmlspecialchars(json_encode($sub)); ?>)" style="background: #eff6ff; color: #2563eb; padding: 6px 12px; border-radius: 6px; border: 1px solid #bfdbfe; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; cursor: pointer; transition: all 0.15s;" onmouseover="this.style.background='#dbeafe';" onmouseout="this.style.background='#eff6ff';" title="Edit / Update Subscription">
                                                    <i class="fa-solid fa-pen-to-square"></i> Manage
                                                </button>
                                                <a href="<?php echo site_url('admin/login_as_institution/' . $sub->id); ?>" style="background: #ecfdf5; color: #059669; padding: 6px 10px; border-radius: 6px; border: 1px solid #a7f3d0; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;" title="Login to Institution Portal">
                                                    <i class="fa-solid fa-right-to-bracket"></i> Login As
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: #94a3b8; padding: 36px;">
                                        <i class="fa-solid fa-box-open" style="font-size: 32px; margin-bottom: 8px; display: block;"></i>
                                        No active institution subscriptions found. Click "Add Subscription" above to create one.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <footer class="admin-footer">&copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.</footer>
    </div>

    <!-- Add / Edit Subscription Modal -->
    <div class="modal-overlay" id="subModalOverlay">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalTitle"><i class="fa-solid fa-circle-plus" style="color: #2563eb; margin-right: 8px;"></i> Add / Assign Subscription</h3>
                <button type="button" class="close-modal" id="closeSubModalBtn">&times;</button>
            </div>

            <form action="<?php echo site_url('admin/subscriptions'); ?>" method="POST" id="subForm">
                <input type="hidden" name="action" value="add_subscription">

                <div class="form-group">
                    <label><i class="fa-solid fa-building-columns" style="color: #2563eb; margin-right: 6px;"></i> Select Institution <span style="color: #ef4444;">*</span></label>
                    <select name="institution_id" id="subInstSelect" required>
                        <option value="">-- Choose Institution --</option>
                        <?php if(!empty($institutions_list)): ?>
                            <?php foreach($institutions_list as $inst_opt): ?>
                                <option value="<?php echo $inst_opt->id; ?>" data-plan="<?php echo $inst_opt->plan_id; ?>" data-amount="<?php echo $inst_opt->amount; ?>" data-status="<?php echo $inst_opt->status; ?>" data-start="<?php echo $inst_opt->start_date; ?>" data-end="<?php echo $inst_opt->end_date; ?>">
                                    <?php echo htmlspecialchars((string)($inst_opt->school_name ?? '')); ?><?php echo !empty($inst_opt->branch_name) ? ' (' . htmlspecialchars((string)($inst_opt->branch_name ?? '')) . ')' : ''; ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label><i class="fa-solid fa-box-archive" style="color: #4f46e5; margin-right: 6px;"></i> Package Plan <span style="color: #ef4444;">*</span></label>
                        <select name="plan_id" id="subPlanSelect" required onchange="onPlanChange()">
                            <option value="">-- Select Plan --</option>
                            <?php if(!empty($plans_list)): ?>
                                <?php foreach($plans_list as $p): ?>
                                    <option value="<?php echo $p->id; ?>" data-price="<?php echo $p->price; ?>">
                                        <?php echo htmlspecialchars((string)($p->name ?? '')); ?> (৳<?php echo number_format(floatval($p->price ?? 0), 2); ?>)
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fa-solid fa-money-bill-wave" style="color: #10b981; margin-right: 6px;"></i> Billing Amount (৳)</label>
                        <input type="number" step="0.01" name="amount" id="subAmountInput" placeholder="e.g. 1500.00" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label><i class="fa-regular fa-calendar-check" style="color: #059669; margin-right: 6px;"></i> Start Date</label>
                        <input type="date" name="start_date" id="subStartDate" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label><i class="fa-regular fa-calendar-xmark" style="color: #dc2626; margin-right: 6px;"></i> Expiry Date</label>
                        <input type="date" name="end_date" id="subEndDate" value="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-toggle-on" style="color: #6366f1; margin-right: 6px;"></i> Subscription Status</label>
                    <select name="status" id="subStatusSelect">
                        <option value="active">Active</option>
                        <option value="pending">Pending</option>
                        <option value="expired">Expired</option>
                    </select>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px; padding-top: 16px; border-top: 1px solid #f1f5f9;">
                    <button type="button" class="close-modal" id="cancelSubModalBtn" style="font-size: 14px; font-weight: 600; padding: 10px 18px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #475569;">Cancel</button>
                    <button type="submit" class="btn-add" style="border-radius: 8px; padding: 10px 22px;">
                        <i class="fa-solid fa-check"></i> Save Subscription
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const subModalOverlay = document.getElementById('subModalOverlay');
        const openAddSubModalBtn = document.getElementById('openAddSubModalBtn');
        const closeSubModalBtn = document.getElementById('closeSubModalBtn');
        const cancelSubModalBtn = document.getElementById('cancelSubModalBtn');
        const subInstSelect = document.getElementById('subInstSelect');
        const subPlanSelect = document.getElementById('subPlanSelect');
        const subAmountInput = document.getElementById('subAmountInput');
        const subStartDate = document.getElementById('subStartDate');
        const subEndDate = document.getElementById('subEndDate');
        const subStatusSelect = document.getElementById('subStatusSelect');
        const modalTitle = document.getElementById('modalTitle');

        if (openAddSubModalBtn) {
            openAddSubModalBtn.addEventListener('click', function() {
                modalTitle.innerHTML = '<i class="fa-solid fa-circle-plus" style="color: #2563eb; margin-right: 8px;"></i> Add / Assign Subscription';
                subInstSelect.value = '';
                subInstSelect.disabled = false;
                subPlanSelect.value = '';
                subAmountInput.value = '';
                subStartDate.value = '<?php echo date('Y-m-d'); ?>';
                subEndDate.value = '<?php echo date('Y-m-d', strtotime('+30 days')); ?>';
                subStatusSelect.value = 'active';
                subModalOverlay.classList.add('show');
            });
        }

        function closeModal() {
            if (subModalOverlay) subModalOverlay.classList.remove('show');
        }

        if (closeSubModalBtn) closeSubModalBtn.addEventListener('click', closeModal);
        if (cancelSubModalBtn) cancelSubModalBtn.addEventListener('click', closeModal);
        if (subModalOverlay) {
            subModalOverlay.addEventListener('click', function(e) {
                if (e.target === subModalOverlay) closeModal();
            });
        }

        function onPlanChange() {
            const selectedOpt = subPlanSelect.options[subPlanSelect.selectedIndex];
            if (selectedOpt && selectedOpt.dataset.price) {
                subAmountInput.value = parseFloat(selectedOpt.dataset.price).toFixed(2);
            }
        }

        function editSub(sub) {
            modalTitle.innerHTML = '<i class="fa-solid fa-pen-to-square" style="color: #2563eb; margin-right: 8px;"></i> Update Subscription';
            subInstSelect.value = sub.id;
            subPlanSelect.value = sub.plan_id ? sub.plan_id : '';
            subAmountInput.value = sub.amount ? parseFloat(sub.amount).toFixed(2) : '';
            subStartDate.value = sub.start_date ? sub.start_date : '<?php echo date('Y-m-d'); ?>';
            subEndDate.value = sub.end_date ? sub.end_date : '<?php echo date('Y-m-d', strtotime('+30 days')); ?>';
            subStatusSelect.value = sub.status ? sub.status.toLowerCase() : 'active';
            subModalOverlay.classList.add('show');
        }

        const fullscreenBtn = document.getElementById('fullscreenBtn');
        if (fullscreenBtn) {
            fullscreenBtn.addEventListener('click', function() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen();
                } else {
                    if (document.exitFullscreen) {
                        document.exitFullscreen();
                    }
                }
            });
        }
    </script>
</body>
</html>
