<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Package Plans')); ?>
    <style>
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 24px; }
        .plans-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; margin-top: 24px; }
        .plan-card { background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 24px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); display: flex; flex-direction: column; }
        .plan-card.popular { border: 2px solid #2563eb; position: relative; }
        .popular-badge { position: absolute; top: -12px; right: 20px; background: #2563eb; color: #fff; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 20px; text-transform: uppercase; }
        .plan-card h3 { font-size: 20px; font-weight: 800; color: #0f172a; margin-bottom: 8px; }
        .plan-price { font-size: 30px; font-weight: 800; color: #0f172a; margin-bottom: 16px; }
        .plan-price span { font-size: 14px; color: #64748b; font-weight: 500; }
        .plan-limits { list-style: none; margin-bottom: 24px; }
        .plan-limits li { padding: 8px 0; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #475569; display: flex; align-items: center; gap: 8px; }
        .plan-limits li i { color: #10b981; }
        .popup-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; color: #334155; font-size: 13px; font-weight: 600; text-decoration: none; border-radius: 8px; transition: background 0.15s; }
        .popup-item:hover { background: #f1f5f9; color: #0f172a; }
        .popup-item.logout { color: #dc2626; }
        .popup-item.logout:hover { background: #fef2f2; }
        .popup-divider { height: 1px; background: #e2e8f0; margin: 6px 0; }
        .admin-footer { padding: 20px 32px; background: #ffffff; border-top: 1px solid #e2e8f0; text-align: center; font-size: 13px; color: #64748b; }

        .modal-grid-2 { display: grid; grid-template-columns: 2fr 1fr; gap: 16px; }
        .modal-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .modal-grid-modules { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; max-height: 220px; overflow-y: auto; background: #ffffff; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; }

        @media (max-width: 768px) {
            .plans-header-bar { flex-direction: column; align-items: flex-start !important; }
            .btn-add-plan { width: 100%; justify-content: center; }
            .modal-grid-2 { grid-template-columns: 1fr !important; }
            .modal-grid-3 { grid-template-columns: 1fr !important; }
            .modal-grid-modules { grid-template-columns: repeat(2, 1fr) !important; }
            .modal-card { padding: 20px !important; }
        }

        @media (max-width: 480px) {
            .modal-grid-modules { grid-template-columns: 1fr !important; }
            .plan-card { padding: 18px !important; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <?php $this->load->view('admin/includes/sidebar'); ?>

    <!-- Main Content -->
    <div class="main-wrapper">
        <!-- Header Bar -->
        <?php $this->load->view('admin/includes/header'); ?>

        <main class="content-container">
            <?php if(!empty($success)): ?>
                <div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div class="plans-header-bar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">SaaS Package Plans</h2>
                    <p style="font-size: 14px; color: #64748b;">Manage subscription pricing plans, features, and institute limits</p>
                </div>
                <button type="button" class="btn-add-plan" onclick="openAddModal()"><i class="fa-solid fa-plus"></i> Add New Plan</button>
            </div>

            <style>
                .btn-add-plan {
                    padding: 10px 20px;
                    background: #2563eb;
                    color: #ffffff;
                    border: none;
                    border-radius: 8px;
                    font-size: 14px;
                    font-weight: 700;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    transition: background 0.2s;
                    box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);
                }
                .btn-add-plan:hover {
                    background: #1d4ed8;
                }
                .modal-overlay {
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(15, 23, 42, 0.5);
                    backdrop-filter: blur(4px);
                    display: none;
                    align-items: center;
                    justify-content: center;
                    z-index: 999;
                    padding: 20px;
                }
                .modal-overlay.show {
                    display: flex;
                }
                .modal-card {
                    background: #ffffff;
                    border-radius: 16px;
                    max-width: 580px;
                    width: 100%;
                    padding: 28px;
                    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
                    position: relative;
                }
                .modal-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 20px;
                    padding-bottom: 12px;
                    border-bottom: 1px solid #e2e8f0;
                }
                .modal-header h3 {
                    font-size: 18px;
                    font-weight: 800;
                    color: #0f172a;
                }
                .modal-close {
                    background: none;
                    border: none;
                    font-size: 18px;
                    color: #64748b;
                    cursor: pointer;
                }
                .form-group {
                    margin-bottom: 16px;
                }
                .form-group label {
                    display: block;
                    font-size: 13px;
                    font-weight: 600;
                    color: #334155;
                    margin-bottom: 6px;
                }
                .form-control {
                    width: 100%;
                    padding: 10px 14px;
                    font-size: 14px;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    outline: none;
                    background: #f8fafc;
                }
                .form-control:focus {
                    border-color: #2563eb;
                    background: #ffffff;
                }
                .plan-card-actions {
                    margin-top: auto;
                    padding-top: 16px;
                    border-top: 1px solid #f1f5f9;
                    display: flex;
                    gap: 10px;
                }
                .btn-card-action {
                    flex: 1;
                    padding: 8px 12px;
                    font-size: 13px;
                    font-weight: 700;
                    border-radius: 8px;
                    border: 1px solid #e2e8f0;
                    background: #ffffff;
                    color: #334155;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 6px;
                    transition: all 0.2s;
                }
                .btn-card-action:hover {
                    background: #f8fafc;
                    border-color: #cbd5e1;
                }
                .btn-card-action.delete {
                    color: #dc2626;
                }
                .btn-card-action.delete:hover {
                    background: #fef2f2;
                    border-color: #fca5a5;
                }
            </style>

            <div class="plans-grid">
                <?php foreach($plans as $plan): 
                    $plan_modules = json_decode($plan->modules ?? '[]', true);
                    if (!is_array($plan_modules)) $plan_modules = array();
                ?>
                    <div class="plan-card <?php echo (!empty($plan->is_recommended) || $plan->name === 'Pro Plan') ? 'popular' : ''; ?>">
                        <?php if(!empty($plan->is_recommended)): ?>
                            <span class="popular-badge"><i class="fa-solid fa-star"></i> Recommended</span>
                        <?php endif; ?>
                        
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <h3><?php echo htmlspecialchars((string)($plan->name ?? '')); ?></h3>
                            <?php if(!empty($plan->discount_percent) && $plan->discount_percent > 0): ?>
                                <span style="background: #ef4444; color: #fff; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 6px;">-<?php echo number_format(floatval($plan->discount_percent ?? 0), 0); ?>% OFF</span>
                            <?php endif; ?>
                        </div>

                        <div style="margin-top: 10px; margin-bottom: 16px;">
                            <div class="plan-price">৳<?php echo number_format($plan->monthly_price > 0 ? $plan->monthly_price : $plan->price, 0); ?> <span>/ month</span></div>
                            <?php if(!empty($plan->yearly_price) && $plan->yearly_price > 0): ?>
                                <div style="font-size: 13px; color: #059669; font-weight: 700; margin-top: -6px;">
                                    ৳<?php echo number_format(floatval($plan->yearly_price ?? 0), 0); ?> <span>/ year</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px;">User & Entity Limits</div>
                        <ul class="plan-limits">
                            <li><i class="fa-solid fa-user-graduate" style="color: #2563eb;"></i> Students: <strong><?php echo number_format(floatval($plan->student_limit ?? 0)); ?></strong></li>
                            <li><i class="fa-solid fa-person-shelter" style="color: #059669;"></i> Parents: <strong><?php echo number_format($plan->parents_limit ?? 0); ?></strong></li>
                            <li><i class="fa-solid fa-chalkboard-user" style="color: #7c3aed;"></i> Teachers: <strong><?php echo number_format(floatval($plan->teacher_limit ?? 0)); ?></strong></li>
                            <li><i class="fa-solid fa-user-tie" style="color: #ea580c;"></i> Staff: <strong><?php echo number_format($plan->staff_limit ?? 0); ?></strong></li>
                            <li><i class="fa-solid fa-code-branch" style="color: #0284c7;"></i> Campuses: <strong><?php echo number_format(floatval($plan->branch_limit ?? 0)); ?></strong></li>
                        </ul>

                        <?php if(!empty($plan_modules)): ?>
                            <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-top: 16px; margin-bottom: 8px;">Enabled Modules (<?php echo count($plan_modules); ?>)</div>
                            <ul style="list-style: none; padding: 0; margin-bottom: 20px; display: flex; flex-direction: column; gap: 6px;">
                                <?php foreach($plan_modules as $mod): ?>
                                    <li style="font-size: 13px; color: #334155; display: flex; align-items: center; gap: 8px; font-weight: 600;">
                                        <i class="fa-solid fa-square-check" style="color: #059669; font-size: 14px;"></i> <?php echo htmlspecialchars($mod); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <div class="plan-card-actions">
                            <button type="button" class="btn-card-action" data-plan='<?php echo htmlspecialchars(json_encode($plan), ENT_QUOTES, 'UTF-8'); ?>' onclick="openEditModal(this)"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                            <form method="POST" action="<?php echo site_url('admin/plans'); ?>" onsubmit="return confirm('Are you sure you want to delete this plan?');" style="flex: 1; display: flex;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $plan->id; ?>">
                                <button type="submit" class="btn-card-action delete" style="width: 100%;"><i class="fa-solid fa-trash-can"></i> Delete</button>
                            </form>
                        </div>
                    </div>

                <?php endforeach; ?>
            </div>
        </main>

        <!-- Plan Modal (Add / Edit) -->
        <div id="planModal" class="modal-overlay">
            <div class="modal-card" style="max-width: 780px; max-height: 90vh; overflow-y: auto;">
                <div class="modal-header">
                    <h3 id="modalTitle">Add New Package Plan</h3>
                    <button type="button" class="modal-close" onclick="closePlanModal()"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form method="POST" action="<?php echo site_url('admin/plans'); ?>">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="planId" value="">

                    <!-- General Info -->
                    <div class="modal-grid-2">
                        <div class="form-group">
                            <label for="plan_name">Plan Name</label>
                            <input type="text" id="plan_name" name="name" class="form-control" placeholder="e.g. Premium Plan" required>
                        </div>

                        <div class="form-group">
                            <label for="is_recommended">Recommended Badge</label>
                            <select id="is_recommended" name="is_recommended" class="form-control">
                                <option value="0">No</option>
                                <option value="1">Yes (Featured Badge)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Pricing & Discounts -->
                    <div style="background: #f8fafc; padding: 16px; border-radius: 10px; border: 1px solid #e2e8f0; margin-bottom: 16px;">
                        <h4 style="font-size: 13px; font-weight: 700; color: #0f172a; margin-bottom: 12px; text-transform: uppercase;">Pricing & Subscription Period</h4>
                        <div class="modal-grid-3">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="monthly_price">Monthly Price ($)</label>
                                <input type="number" step="0.01" id="monthly_price" name="monthly_price" class="form-control" placeholder="e.g. 29.00" required>
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="yearly_price">Yearly Price ($)</label>
                                <input type="number" step="0.01" id="yearly_price" name="yearly_price" class="form-control" placeholder="e.g. 290.00" required>
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="discount_percent">Discount (%)</label>
                                <input type="number" step="0.01" id="discount_percent" name="discount_percent" class="form-control" placeholder="e.g. 15">
                            </div>
                        </div>
                    </div>

                    <!-- User & Resource Limits -->
                    <div style="background: #f8fafc; padding: 16px; border-radius: 10px; border: 1px solid #e2e8f0; margin-bottom: 16px;">
                        <h4 style="font-size: 13px; font-weight: 700; color: #0f172a; margin-bottom: 12px; text-transform: uppercase;">Entity & Account Limits</h4>
                        <div class="modal-grid-3" style="margin-bottom: 12px;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="student_limit">Student Limit</label>
                                <input type="number" id="student_limit" name="student_limit" class="form-control" placeholder="e.g. 1000" required>
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="parents_limit">Parents Limit</label>
                                <input type="number" id="parents_limit" name="parents_limit" class="form-control" placeholder="e.g. 1000" required>
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="teacher_limit">Teacher Limit</label>
                                <input type="number" id="teacher_limit" name="teacher_limit" class="form-control" placeholder="e.g. 50" required>
                            </div>
                        </div>

                        <div class="modal-grid-2">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="staff_limit">Staff Limit</label>
                                <input type="number" id="staff_limit" name="staff_limit" class="form-control" placeholder="e.g. 20" required>
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="branch_limit">Branch / Campus Limit</label>
                                <input type="number" id="branch_limit" name="branch_limit" class="form-control" placeholder="e.g. 3" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="features">Package Features Summary</label>
                        <input type="text" id="features" name="features" class="form-control" placeholder="e.g. Full SMS Integration, Custom Domain, Priority Support" required>
                    </div>

                    <!-- Modules Enabled Section -->
                    <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid #e2e8f0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <h4 style="font-size: 14px; font-weight: 700; color: #0f172a; margin: 0;">Module Enabled?</h4>
                            <div style="display: flex; gap: 8px;">
                                <button type="button" onclick="document.querySelectorAll('.module-checkbox').forEach(cb => cb.checked = true);" style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; padding: 4px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 700; cursor: pointer;">
                                    <i class="fa-solid fa-check-double"></i> Select All
                                </button>
                                <button type="button" onclick="document.querySelectorAll('.module-checkbox').forEach(cb => cb.checked = false);" style="background: #f8fafc; color: #64748b; border: 1px solid #cbd5e1; padding: 4px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 700; cursor: pointer;">
                                    <i class="fa-solid fa-xmark"></i> Clear All
                                </button>
                            </div>
                        </div>
                        
                        <?php 
                        $all_modules = array(
                            'Academic', 'Admission', 'Alumni', 'Attachments Book', 
                            'Attendance', 'Bulk Sms And Email', 'Card Management', 'Certificate', 
                            'Custom Domain', 'Employee', 'Events', 'Exam Master', 
                            'File Manager', 'Homework', 'Hostel', 'Human Resource', 
                            'Inventory', 'Library', 'Live Class', 'Message', 
                            'Office Accounting', 'Online Exam', 'Parents', 'Reception', 
                            'Reports', 'Settings', 'Student Accounting', 'Student List', 
                            'Transport', 'Website'
                        );
                        ?>

                        <div class="modal-grid-modules">
                            <?php foreach($all_modules as $mod): ?>
                                <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: #334155; cursor: pointer;">
                                    <input type="checkbox" name="modules[]" value="<?php echo htmlspecialchars($mod); ?>" class="module-checkbox" style="width: 16px; height: 16px; accent-color: #2563eb;">
                                    <?php echo htmlspecialchars($mod); ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0;">
                        <button type="button" class="btn-card-action" onclick="closePlanModal()">Cancel</button>
                        <button type="submit" class="btn-add-plan"><i class="fa-solid fa-floppy-disk"></i> Save Package Plan</button>
                    </div>
                </form>
            </div>
        </div>

        <footer class="admin-footer">&copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.</footer>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').innerText = 'Add New Package Plan';
            document.getElementById('formAction').value = 'add';
            document.getElementById('planId').value = '';
            document.getElementById('plan_name').value = '';
            document.getElementById('is_recommended').value = '0';
            document.getElementById('monthly_price').value = '';
            document.getElementById('yearly_price').value = '';
            document.getElementById('discount_percent').value = '';
            document.getElementById('student_limit').value = '';
            document.getElementById('parents_limit').value = '';
            document.getElementById('teacher_limit').value = '';
            document.getElementById('staff_limit').value = '';
            document.getElementById('branch_limit').value = '';
            document.getElementById('features').value = '';

            document.querySelectorAll('.module-checkbox').forEach(cb => cb.checked = false);
            
            document.getElementById('planModal').classList.add('show');
        }

        function openEditModal(btnOrPlan) {
            let plan = btnOrPlan;
            if (btnOrPlan && btnOrPlan.getAttribute) {
                try {
                    plan = JSON.parse(btnOrPlan.getAttribute('data-plan'));
                } catch(e) {
                    console.error('Failed to parse plan data', e);
                    return;
                }
            } else if (typeof btnOrPlan === 'string') {
                try {
                    plan = JSON.parse(btnOrPlan);
                } catch(e) {
                    console.error('Failed to parse plan string', e);
                    return;
                }
            }

            document.getElementById('modalTitle').innerText = 'Edit Package Plan';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('planId').value = plan.id;
            document.getElementById('plan_name').value = plan.name || '';
            document.getElementById('is_recommended').value = plan.is_recommended || 0;
            document.getElementById('monthly_price').value = plan.monthly_price || plan.price || '';
            document.getElementById('yearly_price').value = plan.yearly_price || '';
            document.getElementById('discount_percent').value = plan.discount_percent || '';
            document.getElementById('student_limit').value = plan.student_limit || '';
            document.getElementById('parents_limit').value = plan.parents_limit || 0;
            document.getElementById('teacher_limit').value = plan.teacher_limit || '';
            document.getElementById('staff_limit').value = plan.staff_limit || 0;
            document.getElementById('branch_limit').value = plan.branch_limit || '';
            document.getElementById('features').value = plan.features || '';

            let modules = [];
            if (Array.isArray(plan.modules)) {
                modules = plan.modules;
            } else {
                try {
                    modules = JSON.parse(plan.modules || '[]');
                } catch(e) { modules = []; }
            }

            let normalizedMods = modules.map(m => String(m).trim().toLowerCase());
            document.querySelectorAll('.module-checkbox').forEach(cb => {
                cb.checked = normalizedMods.includes(String(cb.value).trim().toLowerCase());
            });
            
            document.getElementById('planModal').classList.add('show');
        }

        function closePlanModal() {
            document.getElementById('planModal').classList.remove('show');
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
