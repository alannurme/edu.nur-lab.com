<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Registered Institutions')); ?>
    <style>
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; }

        .institutions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 24px;
            margin-top: 24px;
        }

        .institute-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
        }

        .institute-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.09);
            border-color: #cbd5e1;
        }

        .institute-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .inst-logo-box {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 800;
            flex-shrink: 0;
            overflow: hidden;
            border: 1px solid #cbd5e1;
        }

        .inst-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .inst-title-area {
            flex: 1;
        }

        .inst-title-area h3 {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.3;
        }

        .inst-sub-title {
            font-size: 12px;
            font-weight: 700;
            color: #2563eb;
            margin-top: 2px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .inst-code {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            font-family: monospace;
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 4px;
            display: inline-block;
            margin-top: 4px;
        }

        .status-pill {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-transform: capitalize;
        }
        .status-pill.active { background: #dcfce7; color: #15803d; }
        .status-pill.pending { background: #fef3c7; color: #b45309; }
        .status-pill.expired { background: #fef2f2; color: #b91c1c; }

        .info-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 20px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
            color: #334155;
        }

        .info-item i {
            width: 18px;
            font-size: 13px;
            color: #64748b;
            margin-top: 3px;
            flex-shrink: 0;
        }

        .info-item span.label {
            color: #64748b;
            font-weight: 600;
            width: 100px;
            flex-shrink: 0;
        }

        .info-item span.value {
            font-weight: 600;
            color: #0f172a;
            word-break: break-word;
        }

        .card-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
        }

        .btn-card-action {
            flex: 1;
            padding: 9px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-card-action.edit {
            color: #2563eb;
            border-color: #bfdbfe;
            background: #eff6ff;
        }

        .btn-card-action.edit:hover {
            background: #dbeafe;
            border-color: #2563eb;
        }

        .btn-card-action.delete {
            color: #dc2626;
            border-color: #fca5a5;
            background: #fff5f5;
        }

        .btn-card-action.delete:hover {
            background: #fef2f2;
            border-color: #dc2626;
        }

        .btn-card-action.login-as {
            color: #059669;
            border-color: #a7f3d0;
            background: #ecfdf5;
        }

        .btn-card-action.login-as:hover {
            background: #d1fae5;
            border-color: #059669;
        }

        .btn-card-action.details {
            color: #4f46e5;
            border-color: #c7d2fe;
            background: #eef2ff;
        }

        .btn-card-action.details:hover {
            background: #e0e7ff;
            border-color: #4f46e5;
        }

        .btn-card-action.details.active {
            background: #4f46e5;
            color: #ffffff;
            border-color: #4f46e5;
        }

        .sub-branch-accordion-row {
            display: none;
            background: #f8fafc;
        }

        .sub-branch-accordion-row.show {
            display: table-row;
        }

        .btn-add {
            background-color: #2563eb;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }

        .btn-add:hover { background-color: #1d4ed8; }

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
            max-width: 680px;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            box-sizing: border-box;
            max-height: 90vh;
            overflow-y: auto;
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE/Edge */
        }

        .modal-box::-webkit-scrollbar {
            display: none; /* Chrome, Safari, Opera */
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .modal-header h3 { font-size: 18px; font-weight: 800; color: #0f172a; }

        .close-modal { font-size: 20px; color: #94a3b8; cursor: pointer; border: none; background: none; }

        .form-group { margin-bottom: 16px; }

        .form-group label { display: block; font-size: 13px; font-weight: 700; color: #475569; margin-bottom: 6px; }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            box-sizing: border-box;
            background: #f8fafc;
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }

        .media-picker-btn {
            background: #6366f1;
            color: #ffffff;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        @media (max-width: 768px) {
            .institutions-grid { grid-template-columns: 1fr !important; }
            .form-grid-2 { grid-template-columns: 1fr !important; gap: 12px !important; }
            .form-grid-3 { grid-template-columns: 1fr !important; gap: 12px !important; }
            .page-header { flex-direction: column; align-items: flex-start !important; gap: 14px; }
            .btn-add { width: 100%; justify-content: center; }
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

        <main class="content-container">
            <?php if(!empty($success)): ?>
                <div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 14px;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">Registered Institutions</h2>
                    <p style="font-size: 14px; color: #64748b; margin-top: 4px;">Manage all educational institutes, branch names, logos & details</p>
                </div>
                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; width: 100%; max-width: 540px; justify-content: flex-end;">
                    <!-- Real-time Search Box -->
                    <div style="position: relative; flex: 1; min-width: 240px;">
                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px;"></i>
                        <input type="text" id="instSearchInput" placeholder="Search school, branch, email, phone..." style="width: 100%; padding: 9px 14px 9px 38px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; outline: none; background: #ffffff; box-shadow: 0 2px 4px rgba(0,0,0,0.02); box-sizing: border-box;" onkeyup="filterInstitutions()">
                    </div>
                    <button type="button" class="btn-add" id="openImportBackupModalBtn" style="white-space: nowrap; background: #0f172a;" onclick="openImportModal()">
                        <i class="fa-solid fa-cloud-arrow-up"></i> Import Institute
                    </button>
                    <button type="button" class="btn-add" id="openAddInstModalBtn" style="white-space: nowrap;">
                        <i class="fa-solid fa-plus"></i> Add New Institution
                    </button>
                </div>
            </div>

            <!-- Institutions Table List Card Panel -->
            <div style="width: 100%; box-sizing: border-box;">
                <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <table style="width: 100%; min-width: 1000px; border-collapse: separate; border-spacing: 0 8px; text-align: left;">
                        <thead>
                            <tr style="background: #ffffff; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); border-radius: 10px;">
                                <th style="padding: 12px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; border-top-left-radius: 10px; border-bottom-left-radius: 10px; border-left: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">Favicon</th>
                                <th style="padding: 12px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">School Name & Branch</th>
                                <th style="padding: 12px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">Contact Info</th>
                                <th style="padding: 12px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">Status</th>
                                <th style="padding: 12px 14px; font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; text-align: center; border-top-right-radius: 10px; border-bottom-right-radius: 10px; border-right: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="instTableBody">
                            <?php if(!empty($institutions)): ?>
                                <?php foreach($institutions as $inst): ?>
                                    <?php
                                        // Skip sub-branches from appearing as top-level standalone rows.
                                        // They are already accessible inside their Parent Campus "Details (X)" dropdown.
                                        if (!empty($inst->parent_id) && $inst->parent_id > 0) {
                                            continue;
                                        }
                                    ?>
                                    <tr class="inst-row-card" style="background: #ffffff; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); border-radius: 10px; transition: transform 0.15s ease, box-shadow 0.15s ease;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 16px rgba(0,0,0,0.07)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.04)';">
                                        <!-- Favicon & Code -->
                                        <td style="padding: 10px 14px; border-top-left-radius: 10px; border-bottom-left-radius: 10px; border-left: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <!-- School Favicon Only -->
                                                <div style="width: 34px; height: 34px; border-radius: 8px; background: #f8fafc; color: #475569; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid #cbd5e1; flex-shrink: 0;" title="Favicon">
                                                    <?php if(!empty($inst->favicon) && file_exists(FCPATH . 'uploads/' . $inst->favicon)): ?>
                                                        <img src="<?php echo base_url('uploads/' . $inst->favicon); ?>" alt="Favicon" style="width: 100%; height: 100%; object-fit: contain;">
                                                    <?php else: ?>
                                                        <i class="fa-solid fa-globe" style="font-size: 15px; color: #94a3b8;"></i>
                                                    <?php endif; ?>
                                                </div>

                                                <?php 
                                                    $row_parent_inst_id = (!empty($inst->parent_id) && $inst->parent_id > 0) ? $inst->parent_id : $inst->id;
                                                    $row_branch_id = !empty($inst->branch_id) ? $inst->branch_id : $inst->id;
                                                ?>
                                                <div style="display: flex; flex-direction: column; gap: 3px;">
                                                    <span style="font-size: 10.5px; font-weight: 700; color: #4338ca; font-family: monospace; background: #e0e7ff; padding: 2px 6px; border-radius: 4px;" title="Institution ID">#INST-<?php echo sprintf('%04d', $row_parent_inst_id); ?></span>
                                                    <span style="font-size: 10px; font-weight: 700; color: #047857; font-family: monospace; background: #d1fae5; padding: 2px 6px; border-radius: 4px;" title="Branch ID">#BR-<?php echo sprintf('%04d', $row_branch_id); ?></span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- School Name & Branch -->
                                        <td style="padding: 10px 14px; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <div style="font-weight: 800; color: #0f172a; font-size: 14px;"><?php echo htmlspecialchars((string)($inst->school_name ?? '')); ?></div>
                                                <?php if (empty($inst->parent_id) || $inst->parent_id == 0): ?>
                                                    <span style="background: #e0e7ff; color: #4338ca; padding: 2px 8px; border-radius: 6px; font-size: 10px; font-weight: 800;">MAIN CAMPUS</span>
                                                <?php else: ?>
                                                    <span style="background: #fef3c7; color: #b45309; padding: 2px 8px; border-radius: 6px; font-size: 10px; font-weight: 800;">SUB-BRANCH</span>
                                                <?php endif; ?>
                                            </div>
                                            <div style="font-size: 11.5px; font-weight: 600; color: #475569; margin-top: 2px; display: flex; align-items: center; gap: 10px;">
                                                <?php if(!empty($inst->branch_name)): ?>
                                                    <span style="color: #2563eb;">
                                                        <i class="fa-solid fa-code-branch" style="font-size: 10px;"></i> Branch: <strong><?php echo htmlspecialchars((string)($inst->branch_name ?? '')); ?></strong>
                                                    </span>
                                                <?php endif; ?>
                                                <?php if(!empty($inst->parent_school_name)): ?>
                                                    <span style="color: #64748b; font-size: 11px;">
                                                        (Parent: <?php echo htmlspecialchars((string)($inst->parent_school_name ?? '')); ?>)
                                                    </span>
                                                <?php endif; ?>
                                            </div>

                                            <?php if (($inst->alias_status ?? '') === 'pending' || ($inst->custom_domain_status ?? '') === 'pending'): ?>
                                                <div style="margin-top: 8px; background: #fffbeb; border: 1px solid #fcd34d; padding: 6px 10px; border-radius: 8px; font-size: 11.5px; color: #b45309; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                                                    <div>
                                                        <i class="fa-solid fa-clock-rotate-left"></i> Requested: 
                                                        <strong>
                                                            <?php echo !empty($inst->requested_alias_url) ? '/' . htmlspecialchars((string)($inst->requested_alias_url ?? '')) : ''; ?>
                                                            <?php echo !empty($inst->requested_custom_domain) ? ' (' . htmlspecialchars((string)($inst->requested_custom_domain ?? '')) . ')' : ''; ?>
                                                        </strong>
                                                    </div>
                                                    <div style="display: flex; gap: 4px;">
                                                        <form method="POST" action="<?php echo site_url('admin/institutions'); ?>" style="display: inline;">
                                                            <input type="hidden" name="action" value="approve_domain_request">
                                                            <input type="hidden" name="id" value="<?php echo $inst->id; ?>">
                                                            <button type="submit" style="background: #16a34a; color: #ffffff; border: none; padding: 3px 8px; border-radius: 4px; font-size: 10.5px; font-weight: 800; cursor: pointer;"><i class="fa-solid fa-check"></i> Approve</button>
                                                        </form>
                                                        <form method="POST" action="<?php echo site_url('admin/institutions'); ?>" style="display: inline;">
                                                            <input type="hidden" name="action" value="reject_domain_request">
                                                            <input type="hidden" name="id" value="<?php echo $inst->id; ?>">
                                                            <button type="submit" style="background: #dc2626; color: #ffffff; border: none; padding: 3px 8px; border-radius: 4px; font-size: 10.5px; font-weight: 800; cursor: pointer;"><i class="fa-solid fa-xmark"></i> Reject</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Contact Info -->
                                        <td style="padding: 10px 14px; font-size: 12px; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
                                            <div style="color: #334155; font-weight: 600;"><i class="fa-solid fa-envelope" style="color: #64748b; width: 14px;"></i> <?php echo htmlspecialchars($inst->email ?? 'N/A'); ?></div>
                                            <div style="color: #64748b; font-size: 11px; margin-top: 2px;"><i class="fa-solid fa-phone" style="color: #64748b; width: 14px;"></i> <?php echo htmlspecialchars($inst->phone ?? 'N/A'); ?></div>
                                        </td>

                                        <!-- Status -->
                                        <td style="padding: 10px 14px; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
                                            <span class="status-pill <?php echo htmlspecialchars((string)($inst->status ?? '')); ?>">
                                                <i class="fa-solid fa-circle" style="font-size: 7px;"></i> <?php echo ucfirst((string)($inst->status ?? '')); ?>
                                            </span>
                                        </td>

                                        <!-- Actions -->
                                        <td style="padding: 10px 14px; text-align: center; border-top-right-radius: 10px; border-bottom-right-radius: 10px; border-right: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
                                            <div style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                                                <?php
                                                // Check if this institution is a Main Campus with sub-branches
                                                $sub_branches = array();
                                                if (empty($inst->parent_id) || $inst->parent_id == 0) {
                                                    foreach ($institutions as $sibling) {
                                                        if (!empty($sibling->parent_id) && $sibling->parent_id == $inst->id) {
                                                            $sub_branches[] = $sibling;
                                                        }
                                                    }
                                                }
                                                ?>

                                                <button type="button" class="btn-card-action details toggle-branch-accordion-btn" data-target="branches_<?php echo $inst->id; ?>" style="padding: 7px 12px;" title="View Details, Currency & Branches">
                                                    <i class="fa-solid fa-circle-info"></i> Details <?php if (!empty($sub_branches)): ?>(<?php echo count($sub_branches); ?>)<?php endif; ?> <i class="fa-solid fa-chevron-down toggle-icon" style="font-size: 9px; transition: transform 0.2s;"></i>
                                                </button>

                                                <a href="<?php echo site_url('admin/login_as_institution/' . $inst->id); ?>" class="btn-card-action login-as" style="flex: initial; padding: 7px 12px; text-decoration: none;" title="Login as <?php echo htmlspecialchars((string)($inst->school_name ?? '')); ?>">
                                                    <i class="fa-solid fa-right-to-bracket"></i> Login As
                                                </a>

                                                <button type="button" class="btn-card-action edit edit-inst-btn" style="flex: initial; padding: 7px 12px;"
                                                    data-id="<?php echo $inst->id; ?>"
                                                    data-parent="<?php echo $inst->parent_id ?? 0; ?>"
                                                    data-school="<?php echo htmlspecialchars((string)($inst->school_name ?? '')); ?>"
                                                    data-alias="<?php echo htmlspecialchars(!empty($inst->alias_url) ? $inst->alias_url : ($inst->requested_alias_url ?? '')); ?>"
                                                    data-domain="<?php echo htmlspecialchars(!empty($inst->custom_domain) ? $inst->custom_domain : ($inst->requested_custom_domain ?? '')); ?>"
                                                    data-branch="<?php echo htmlspecialchars($inst->branch_name ?? ''); ?>"
                                                    data-email="<?php echo htmlspecialchars($inst->email ?? ''); ?>"
                                                    data-phone="<?php echo htmlspecialchars($inst->phone ?? ''); ?>"
                                                    data-country="<?php echo htmlspecialchars($inst->country ?? 'Bangladesh'); ?>"
                                                    data-countryid="<?php echo (int)($inst->country_id ?? 0); ?>"
                                                    data-code="<?php echo htmlspecialchars($inst->currency_code ?? 'BDT'); ?>"
                                                    data-symbol="<?php echo htmlspecialchars($inst->currency_symbol ?? '৳'); ?>"
                                                    data-city="<?php echo htmlspecialchars($inst->city ?? ''); ?>"
                                                    data-cityid="<?php echo (int)($inst->city_id ?? 0); ?>"
                                                    data-state="<?php echo htmlspecialchars($inst->state ?? ''); ?>"
                                                    data-stateid="<?php echo (int)($inst->state_id ?? 0); ?>"
                                                    data-address="<?php echo htmlspecialchars($inst->address ?? ''); ?>"
                                                    data-username="<?php echo htmlspecialchars($inst->admin_username ?? ''); ?>"
                                                    data-password="<?php echo htmlspecialchars($inst->admin_password ?? ''); ?>"
                                                    data-logo="<?php echo htmlspecialchars($inst->logo ?? ''); ?>"
                                                    data-logourl="<?php echo !empty($inst->logo) ? base_url('uploads/' . $inst->logo) : ''; ?>"
                                                    data-favicon="<?php echo htmlspecialchars($inst->favicon ?? ''); ?>"
                                                    data-faviconurl="<?php echo !empty($inst->favicon) ? base_url('uploads/' . $inst->favicon) : ''; ?>"
                                                    data-plan="<?php echo $inst->plan_id; ?>"
                                                    data-amount="<?php echo $inst->amount; ?>"
                                                    data-status="<?php echo $inst->status; ?>"
                                                    data-start="<?php echo $inst->start_date; ?>"
                                                    data-end="<?php echo $inst->end_date; ?>">
                                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                                </button>

                                                <a href="<?php echo site_url('admin/backup_institution/' . $inst->id); ?>" class="btn-card-action backup" style="flex: initial; padding: 7px 12px; text-decoration: none; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0;" title="1-Click Backup (Database + Uploaded Documents)" onclick="return confirm('Download 1-Click Full Backup for &quot;<?php echo htmlspecialchars(addslashes($inst->school_name)); ?>&quot; including all database tables and document files?');">
                                                    <i class="fa-solid fa-cloud-arrow-down"></i> Backup
                                                </a>

                                                <form method="POST" action="<?php echo site_url('admin/institutions'); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this institution record?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $inst->id; ?>">
                                                    <button type="submit" class="btn-card-action delete" style="padding: 7px 12px;">
                                                        <i class="fa-solid fa-trash-can"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Expandable Details & Branches Dropdown Accordion Row -->
                                    <tr class="sub-branch-accordion-row" id="branches_<?php echo $inst->id; ?>" style="background: #f8fafc;">
                                        <td colspan="5" style="padding: 0 14px 14px 14px; border-left: 3px solid #6366f1; border-right: 1px solid #e2e8f0; border-bottom: 1px solid #cbd5e1; border-radius: 0 0 10px 10px;">
                                            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px 18px; margin-top: 6px; box-shadow: 0 4px 10px rgba(0,0,0,0.03);">
                                                
                                                <div style="font-size: 12px; font-weight: 800; color: #4338ca; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                                                    <span><i class="fa-solid fa-sitemap"></i> All Branches of: <?php echo htmlspecialchars((string)($inst->school_name ?? '')); ?> (Main + <?php echo count($sub_branches); ?> Sub-Branches)</span>
                                                    <span style="font-size: 11px; color: #64748b; text-transform: none; font-weight: 600;">Full Branch Profiles & Currency Details</span>
                                                </div>

                                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                                    <!-- 1. MAIN CAMPUS ROW CARD -->
                                                    <div style="display: grid; grid-template-columns: 280px 180px 110px 80px 140px; align-items: center; justify-content: space-between; padding: 10px 14px; background: #eef2ff; border: 1px solid #c7d2fe; border-left: 4px solid #4f46e5; border-radius: 8px; gap: 12px;">
                                                        <!-- Branch name & Address -->
                                                        <div style="display: flex; align-items: center; gap: 10px; overflow: hidden;">
                                                            <div style="width: 30px; height: 30px; border-radius: 6px; background: #ffffff; border: 1px solid #c7d2fe; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                                                                <?php if(!empty($inst->favicon) && file_exists(FCPATH . 'uploads/' . $inst->favicon)): ?>
                                                                    <img src="<?php echo base_url('uploads/' . $inst->favicon); ?>" alt="Favicon" style="width: 100%; height: 100%; object-fit: contain;">
                                                                <?php else: ?>
                                                                    <i class="fa-solid fa-school" style="font-size: 13px; color: #4f46e5;"></i>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div style="overflow: hidden;">
                                                                <div style="display: flex; align-items: center; gap: 6px; white-space: nowrap;">
                                                                    <span style="font-size: 13px; font-weight: 800; color: #0f172a; text-overflow: ellipsis; overflow: hidden;">
                                                                        <?php echo htmlspecialchars(!empty($inst->branch_name) ? $inst->branch_name : 'MAIN CAMPUS'); ?>
                                                                    </span>
                                                                    <span style="background: #4f46e5; color: #ffffff; font-size: 9px; font-weight: 800; padding: 2px 5px; border-radius: 4px; flex-shrink: 0;">MAIN</span>
                                                                    <span style="font-size: 10px; font-family: monospace; color: #4338ca; background: #e0e7ff; padding: 1px 5px; border-radius: 4px; font-weight: 700; flex-shrink: 0;" title="Main Institute ID">#INST-<?php echo sprintf('%04d', $inst->id); ?></span>
                                                                    <span style="font-size: 10px; font-family: monospace; color: #047857; background: #d1fae5; padding: 1px 5px; border-radius: 4px; font-weight: 700; flex-shrink: 0;" title="Branch ID">#BR-<?php echo sprintf('%04d', $inst->branch_id ?: $inst->id); ?></span>
                                                                </div>
                                                                <div style="font-size: 11px; color: #475569; margin-top: 2px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;" title="<?php echo htmlspecialchars($inst->address ?? ''); ?>">
                                                                    <i class="fa-solid fa-location-dot" style="font-size: 10px; color: #ef4444;"></i> <?php echo htmlspecialchars($inst->address ?? 'Location not set'); ?>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Contact -->
                                                        <div style="font-size: 11.5px; color: #475569; overflow: hidden; white-space: nowrap;">
                                                            <div><i class="fa-solid fa-phone" style="font-size: 10px; color: #64748b; width: 14px;"></i> <?php echo htmlspecialchars($inst->phone ?? 'N/A'); ?></div>
                                                            <div style="margin-top: 2px; text-overflow: ellipsis; overflow: hidden;"><i class="fa-solid fa-envelope" style="font-size: 10px; color: #64748b; width: 14px;"></i> <?php echo htmlspecialchars($inst->email ?? 'N/A'); ?></div>
                                                        </div>

                                                        <!-- Currency -->
                                                        <div>
                                                            <span style="background: #ffffff; color: #1e40af; font-weight: 800; font-size: 11.5px; padding: 4px 8px; border-radius: 6px; border: 1px solid #bfdbfe; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;">
                                                                <i class="fa-solid fa-coins"></i> <?php echo htmlspecialchars($inst->currency_code ?? 'BDT'); ?> (<?php echo htmlspecialchars($inst->currency_symbol ?? '৳'); ?>)
                                                            </span>
                                                        </div>

                                                        <!-- Status -->
                                                        <div>
                                                            <span class="status-pill <?php echo htmlspecialchars((string)($inst->status ?? '')); ?>" style="font-size: 11px; padding: 3px 8px;">
                                                                <?php echo ucfirst((string)($inst->status ?? '')); ?>
                                                            </span>
                                                        </div>

                                                        <!-- Actions -->
                                                        <div style="display: flex; align-items: center; justify-content: flex-end; gap: 6px;">
                                                            <a href="<?php echo site_url('admin/login_as_institution/' . $inst->id); ?>" class="btn-card-action login-as" style="padding: 5px 9px; font-size: 11px;" title="Login to Main Campus">
                                                                <i class="fa-solid fa-right-to-bracket"></i> Login
                                                            </a>
                                                            <button type="button" class="btn-card-action edit edit-inst-btn" style="padding: 5px 9px; font-size: 11px;"
                                                                data-id="<?php echo $inst->id; ?>"
                                                                data-parent="<?php echo $inst->parent_id ?? 0; ?>"
                                                                data-school="<?php echo htmlspecialchars((string)($inst->school_name ?? '')); ?>"
                                                                data-alias="<?php echo htmlspecialchars($inst->alias_url ?? ''); ?>"
                                                                data-domain="<?php echo htmlspecialchars($inst->custom_domain ?? ''); ?>"
                                                                data-branch="<?php echo htmlspecialchars($inst->branch_name ?? ''); ?>"
                                                                data-email="<?php echo htmlspecialchars($inst->email ?? ''); ?>"
                                                                data-phone="<?php echo htmlspecialchars($inst->phone ?? ''); ?>"
                                                                data-country="<?php echo htmlspecialchars($inst->country ?? 'Bangladesh'); ?>"
                                                                data-countryid="<?php echo (int)($inst->country_id ?? 0); ?>"
                                                                data-code="<?php echo htmlspecialchars($inst->currency_code ?? 'BDT'); ?>"
                                                                data-symbol="<?php echo htmlspecialchars($inst->currency_symbol ?? '৳'); ?>"
                                                                data-city="<?php echo htmlspecialchars($inst->city ?? ''); ?>"
                                                                data-cityid="<?php echo (int)($inst->city_id ?? 0); ?>"
                                                                data-state="<?php echo htmlspecialchars($inst->state ?? ''); ?>"
                                                                data-stateid="<?php echo (int)($inst->state_id ?? 0); ?>"
                                                                data-address="<?php echo htmlspecialchars($inst->address ?? ''); ?>"
                                                                data-username="<?php echo htmlspecialchars($inst->admin_username ?? ''); ?>"
                                                                data-password="<?php echo htmlspecialchars($inst->admin_password ?? ''); ?>"
                                                                data-logo="<?php echo htmlspecialchars($inst->logo ?? ''); ?>"
                                                                data-logourl="<?php echo !empty($inst->logo) ? base_url('uploads/' . $inst->logo) : ''; ?>"
                                                                data-favicon="<?php echo htmlspecialchars($inst->favicon ?? ''); ?>"
                                                                data-faviconurl="<?php echo !empty($inst->favicon) ? base_url('uploads/' . $inst->favicon) : ''; ?>"
                                                                data-plan="<?php echo $inst->plan_id; ?>"
                                                                data-amount="<?php echo $inst->amount; ?>"
                                                                data-status="<?php echo $inst->status; ?>"
                                                                data-start="<?php echo $inst->start_date; ?>"
                                                                data-end="<?php echo $inst->end_date; ?>">
                                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- 2. SUB-BRANCHES ROWS -->
                                                    <?php if (!empty($sub_branches)): ?>
                                                        <?php foreach($sub_branches as $sub): ?>
                                                            <?php 
                                                                $parent_inst_id = (!empty($sub->parent_id) && $sub->parent_id > 0) ? $sub->parent_id : $inst->id;
                                                                $branch_code_id = !empty($sub->branch_id) ? $sub->branch_id : $sub->id;
                                                            ?>
                                                            <div style="display: grid; grid-template-columns: 280px 180px 110px 80px 140px; align-items: center; justify-content: space-between; padding: 10px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; gap: 12px;">
                                                                <!-- Branch name & Address -->
                                                                <div style="display: flex; align-items: center; gap: 10px; overflow: hidden;">
                                                                    <div style="width: 28px; height: 28px; border-radius: 6px; background: #ffffff; border: 1px solid #cbd5e1; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                                                                        <?php if(!empty($sub->favicon) && file_exists(FCPATH . 'uploads/' . $sub->favicon)): ?>
                                                                            <img src="<?php echo base_url('uploads/' . $sub->favicon); ?>" alt="Favicon" style="width: 100%; height: 100%; object-fit: contain;">
                                                                        <?php else: ?>
                                                                            <i class="fa-solid fa-code-branch" style="font-size: 12px; color: #6366f1;"></i>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                    <div style="overflow: hidden;">
                                                                        <div style="display: flex; align-items: center; gap: 6px; white-space: nowrap;">
                                                                            <span style="font-size: 13px; font-weight: 700; color: #0f172a; text-overflow: ellipsis; overflow: hidden;">
                                                                                <?php echo htmlspecialchars(!empty($sub->branch_name) ? $sub->branch_name : $sub->school_name); ?>
                                                                            </span>
                                                                            <span style="font-size: 10px; font-family: monospace; color: #4338ca; background: #e0e7ff; padding: 1px 5px; border-radius: 4px; font-weight: 700; flex-shrink: 0;" title="Main Institute ID">#INST-<?php echo sprintf('%04d', $parent_inst_id); ?></span>
                                                                            <span style="font-size: 10px; font-family: monospace; color: #047857; background: #d1fae5; padding: 1px 5px; border-radius: 4px; font-weight: 700; flex-shrink: 0;" title="Branch ID">#BR-<?php echo sprintf('%04d', $branch_code_id); ?></span>
                                                                        </div>
                                                                        <div style="font-size: 11px; color: #64748b; margin-top: 2px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;" title="<?php echo htmlspecialchars($sub->address ?? ''); ?>">
                                                                            <i class="fa-solid fa-location-dot" style="font-size: 10px; color: #94a3b8;"></i> <?php echo htmlspecialchars($sub->address ?? 'Location not set'); ?>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <!-- Contact -->
                                                                <div style="font-size: 11.5px; color: #475569; overflow: hidden; white-space: nowrap;">
                                                                    <div><i class="fa-solid fa-phone" style="font-size: 10px; color: #64748b; width: 14px;"></i> <?php echo htmlspecialchars($sub->phone ?? 'N/A'); ?></div>
                                                                    <div style="margin-top: 2px; text-overflow: ellipsis; overflow: hidden;"><i class="fa-solid fa-envelope" style="font-size: 10px; color: #64748b; width: 14px;"></i> <?php echo htmlspecialchars($sub->email ?? 'N/A'); ?></div>
                                                                </div>

                                                                <!-- Currency Details -->
                                                                <div>
                                                                    <span style="background: #eef2ff; color: #4338ca; font-weight: 800; font-size: 11.5px; padding: 4px 8px; border-radius: 6px; border: 1px solid #c7d2fe; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                                                        <i class="fa-solid fa-coins"></i> <?php echo htmlspecialchars($sub->currency_code ?? 'BDT'); ?> (<?php echo htmlspecialchars($sub->currency_symbol ?? '৳'); ?>)
                                                                    </span>
                                                                </div>

                                                                <!-- Status -->
                                                                <div>
                                                                    <span class="status-pill <?php echo htmlspecialchars((string)($sub->status ?? '')); ?>" style="font-size: 11px; padding: 3px 8px;">
                                                                        <?php echo ucfirst((string)($sub->status ?? '')); ?>
                                                                    </span>
                                                                </div>

                                                                <!-- Sub-Branch Action Quick Buttons -->
                                                                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 6px;">
                                                                    <a href="<?php echo site_url('admin/login_as_institution/' . $sub->id); ?>" class="btn-card-action login-as" style="padding: 5px 9px; font-size: 11px;" title="Login to this branch">
                                                                        <i class="fa-solid fa-right-to-bracket"></i> Login
                                                                    </a>

                                                                    <button type="button" class="btn-card-action edit edit-inst-btn" style="padding: 5px 9px; font-size: 11px;"
                                                                        data-id="<?php echo $sub->id; ?>"
                                                                        data-parent="<?php echo $sub->parent_id ?? 0; ?>"
                                                                        data-school="<?php echo htmlspecialchars((string)($sub->school_name ?? '')); ?>"
                                                                        data-alias="<?php echo htmlspecialchars($sub->alias_url ?? ''); ?>"
                                                                        data-domain="<?php echo htmlspecialchars($sub->custom_domain ?? ''); ?>"
                                                                        data-branch="<?php echo htmlspecialchars($sub->branch_name ?? ''); ?>"
                                                                        data-email="<?php echo htmlspecialchars($sub->email ?? ''); ?>"
                                                                        data-phone="<?php echo htmlspecialchars($sub->phone ?? ''); ?>"
                                                                        data-country="<?php echo htmlspecialchars($sub->country ?? 'Bangladesh'); ?>"
                                                                        data-countryid="<?php echo (int)($sub->country_id ?? 0); ?>"
                                                                        data-code="<?php echo htmlspecialchars($sub->currency_code ?? 'BDT'); ?>"
                                                                        data-symbol="<?php echo htmlspecialchars($sub->currency_symbol ?? '৳'); ?>"
                                                                        data-city="<?php echo htmlspecialchars($sub->city ?? ''); ?>"
                                                                        data-cityid="<?php echo (int)($sub->city_id ?? 0); ?>"
                                                                        data-state="<?php echo htmlspecialchars($sub->state ?? ''); ?>"
                                                                        data-stateid="<?php echo (int)($sub->state_id ?? 0); ?>"
                                                                        data-address="<?php echo htmlspecialchars($sub->address ?? ''); ?>"
                                                                        data-username="<?php echo htmlspecialchars($sub->admin_username ?? ''); ?>"
                                                                        data-password="<?php echo htmlspecialchars($sub->admin_password ?? ''); ?>"
                                                                        data-logo="<?php echo htmlspecialchars($sub->logo ?? ''); ?>"
                                                                        data-logourl="<?php echo !empty($sub->logo) ? base_url('uploads/' . $sub->logo) : ''; ?>"
                                                                        data-favicon="<?php echo htmlspecialchars($sub->favicon ?? ''); ?>"
                                                                        data-faviconurl="<?php echo !empty($sub->favicon) ? base_url('uploads/' . $sub->favicon) : ''; ?>"
                                                                        data-plan="<?php echo $sub->plan_id; ?>"
                                                                        data-amount="<?php echo $sub->amount; ?>"
                                                                        data-status="<?php echo $sub->status; ?>"
                                                                        data-start="<?php echo $sub->start_date; ?>"
                                                                        data-end="<?php echo $sub->end_date; ?>">
                                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                                    </button>
                                                                    <a href="<?php echo site_url('admin/backup_institution/' . $sub->id); ?>" class="btn-card-action backup" style="padding: 5px 9px; font-size: 11px; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; text-decoration: none;" title="1-Click Backup (Branch Data + Documents)" onclick="return confirm('Download 1-Click Full Backup for &quot;<?php echo htmlspecialchars(addslashes($sub->branch_name ? $sub->branch_name : $sub->school_name)); ?>&quot;?');">
                                                                        <i class="fa-solid fa-cloud-arrow-down"></i> Backup
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr style="background: #ffffff; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-radius: 12px;">
                                    <td colspan="5" style="padding: 36px; text-align: center; color: #94a3b8; border: 1px solid #e2e8f0; border-radius: 12px;">
                                        <i class="fa-solid fa-building-circle-exclamation" style="font-size: 36px; margin-bottom: 10px; color: #cbd5e1;"></i>
                                        <div style="font-size: 15px; font-weight: 700; color: #475569;">No registered institutions found.</div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <!-- Modal Form for Add & Edit Institution -->
        <div class="modal-overlay" id="institutionModal">
            <div class="modal-box">
                <div class="modal-header">
                    <h3 id="instModalTitle">Add New Institution</h3>
                    <button type="button" class="close-modal" id="closeInstModalBtn">&times;</button>
                </div>

                <form method="POST" action="<?php echo site_url('admin/institutions'); ?>" id="institutionForm" enctype="multipart/form-data">
                    <input type="hidden" name="action" id="instFormAction" value="add">
                    <input type="hidden" name="id" id="instId" value="">

                    <!-- Campus Type / Multi-Branch Configuration -->
                    <div style="background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 12px; padding: 14px 16px; margin-bottom: 16px;">
                        <div style="font-size: 13px; font-weight: 800; color: #1e293b; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-code-branch" style="color: #6366f1;"></i> Campus / Branch Hierarchy
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="field_parent_id" style="font-size: 12px; color: #475569;">Is this a Main Campus or Sub-Branch of an existing Institution?</label>
                            <select name="parent_id" id="field_parent_id" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; background: #ffffff;">
                                <option value="0" data-school="">🏢 Independent / Main Campus (Primary Institution)</option>
                                <?php if(!empty($main_campuses)): ?>
                                    <optgroup label="── Link as Branch of existing Institution ──">
                                        <?php foreach($main_campuses as $mc): ?>
                                            <option value="<?php echo $mc->id; ?>" data-school="<?php echo htmlspecialchars((string)($mc->school_name ?? '')); ?>">↳ Branch under: <?php echo htmlspecialchars((string)($mc->school_name ?? '')); ?><?php echo !empty($mc->branch_name) ? ' (' . htmlspecialchars((string)($mc->branch_name ?? '')) . ')' : ''; ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endif; ?>
                            </select>
                            <small style="color: #64748b; font-size: 11px; display: block; margin-top: 4px;">
                                <i class="fa-solid fa-circle-info"></i> If linked to a Main Campus, admins of this school network can seamlessly toggle between branches from their portal.
                            </small>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="school_name">School / Institute Name *</label>
                            <input type="text" name="school_name" id="field_school_name" placeholder="e.g. Ideal School & College" required>
                        </div>
                        <div class="form-group">
                            <label for="branch_name">Branch Name</label>
                            <input type="text" name="branch_name" id="field_branch_name" placeholder="e.g. Main Campus / Motijheel Branch">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="alias_url"><i class="fa-solid fa-link" style="color:#2563eb;"></i> Homepage URL Alias (Slug)</label>
                            <input type="text" name="alias_url" id="field_alias_url" placeholder="e.g. ideal-school">
                            <small style="color: #64748b; font-size: 11px;">Public URL: <?php echo base_url(); ?><span id="alias_preview_text">alias</span></small>
                        </div>
                        <div class="form-group">
                            <label for="custom_domain"><i class="fa-solid fa-globe" style="color:#2563eb;"></i> Custom Domain</label>
                            <input type="text" name="custom_domain" id="field_custom_domain" placeholder="e.g. idealschool.edu.bd">
                            <small style="color: #64748b; font-size: 11px;">e.g. school.com (without http/https)</small>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" name="email" id="field_email" placeholder="contact@school.edu.bd">
                        </div>
                        <div class="form-group">
                            <label for="phone">Mobile No</label>
                            <input type="text" name="phone" id="field_phone" placeholder="+880 1711-XXXXXX">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="currency_code">Currency (Code)</label>
                            <select name="currency_code" id="field_currency_code" onchange="syncCurrencySymbol(this)">
                                <option value="BDT" data-symbol="৳">BDT (৳ - Bangladeshi Taka)</option>
                                <option value="USD" data-symbol="$">USD ($ - US Dollar)</option>
                                <option value="EUR" data-symbol="€">EUR (€ - Euro)</option>
                                <option value="GBP" data-symbol="£">GBP (£ - British Pound)</option>
                                <option value="INR" data-symbol="₹">INR (₹ - Indian Rupee)</option>
                                <option value="SAR" data-symbol="ر.س">SAR (ر.س - Saudi Riyal)</option>
                                <option value="AED" data-symbol="د.إ">AED (د.إ - UAE Dirham)</option>
                                <?php if(!empty($currencies)): ?>
                                    <?php foreach($currencies as $c): ?>
                                        <option value="<?php echo htmlspecialchars((string)($c->code ?? '')); ?>" data-symbol="<?php echo htmlspecialchars((string)($c->symbol ?? '')); ?>"><?php echo htmlspecialchars((string)($c->code ?? '')); ?> (<?php echo htmlspecialchars((string)($c->symbol ?? '')); ?> - <?php echo htmlspecialchars((string)($c->name ?? '')); ?>)</option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="currency_symbol">Currency Symbol</label>
                            <input type="text" name="currency_symbol" id="field_currency_symbol" placeholder="e.g. ৳ or $" value="৳">
                        </div>
                    </div>

                    <div class="form-grid-3">
                        <div class="form-group">
                            <label for="field_country_id">Country</label>
                            <select name="country_id" id="field_country_id" onchange="onAdminCountryChange(this.value)">
                                <option value="">-- Select Country --</option>
                                <?php if (!empty($countries)): ?>
                                    <?php foreach ($countries as $c): ?>
                                        <option value="<?php echo $c->id; ?>" <?php echo ((int)$c->id === (int)($default_country_id ?? 0)) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <input type="hidden" name="country" id="field_country_name" value="<?php echo htmlspecialchars($default_country_name ?? 'Bangladesh'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="field_state_id">State / Division</label>
                            <select name="state_id" id="field_state_id" onchange="onAdminStateChange(this.value)">
                                <option value="">-- Select State / Division --</option>
                                <?php if (!empty($default_states)): ?>
                                    <?php foreach ($default_states as $s): ?>
                                        <option value="<?php echo $s->id; ?>" <?php echo ((int)$s->id === (int)($default_state_id ?? 0)) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars((string)($s->name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <input type="hidden" name="state" id="field_state_name" value="<?php echo htmlspecialchars($default_state_name ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="field_city_id">City / District</label>
                            <select name="city_id" id="field_city_id" onchange="onAdminCityChange(this.value)">
                                <option value="">-- Select City / District --</option>
                                <?php if (!empty($default_cities)): ?>
                                    <?php foreach ($default_cities as $ci): ?>
                                        <option value="<?php echo $ci->id; ?>" <?php echo ((int)$ci->id === (int)($default_city_id ?? 0)) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars((string)($ci->name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <input type="hidden" name="city" id="field_city_name" value="<?php echo htmlspecialchars($default_city_name ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea name="address" id="field_address" rows="2" placeholder="e.g. 12 Motijheel Circular Rd, Dhaka 1000"></textarea>
                    </div>

                    <!-- Admin Login Credentials Section -->
                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 16px; border-radius: 12px; margin-bottom: 16px;">
                        <div style="font-size: 13px; font-weight: 800; color: #166534; margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-user-shield"></i> Institution Admin Login Credentials
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="admin_username" style="color: #166534;">Admin Username / Login ID</label>
                                <input type="text" name="admin_username" id="field_admin_username" placeholder="e.g. admin_school" style="background: #ffffff;">
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="admin_password" style="color: #166534;">Admin Password</label>
                                <div style="position: relative;">
                                    <input type="password" name="admin_password" id="field_admin_password" placeholder="Enter or set password" style="background: #ffffff; padding-right: 40px;">
                                    <button type="button" id="togglePassBtn" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #64748b; cursor: pointer; font-size: 14px;">
                                        <i class="fa-solid fa-eye" id="passEyeIcon"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- School Logo & Favicon Upload & File Manager Selection -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 16px; border-radius: 12px; margin-bottom: 16px;">
                        <div class="form-grid-2">
                            <!-- School Logo -->
                            <div>
                                <label style="font-size: 13px; font-weight: 700; color: #0f172a; display: block; margin-bottom: 6px;">
                                    <i class="fa-solid fa-image" style="color: #2563eb;"></i> School Logo
                                </label>
                                
                                <!-- Current Logo Preview -->
                                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
                                    <div id="logo_preview_box" style="width: 50px; height: 50px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                                        <i class="fa-solid fa-building-columns" id="logo_preview_placeholder" style="color: #94a3b8; font-size: 20px;"></i>
                                        <img id="logo_preview_img" src="" alt="Logo" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                    </div>
                                    <div style="overflow: hidden; max-width: 220px;">
                                        <div style="font-size: 11px; font-weight: 700; color: #475569;">Selected / Current:</div>
                                        <div id="logo_display_name" style="font-size: 11px; color: #2563eb; font-weight: 600; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">No logo selected</div>
                                    </div>
                                </div>

                                <!-- Dual Option: Local Upload or Choose from File Manager -->
                                <div style="display: flex; flex-direction: column; gap: 6px;">
                                    <input type="file" name="logo" id="field_logo_file" accept="image/*" style="font-size: 12px;" onchange="previewLocalLogo(this)">
                                    <input type="hidden" name="logo_selected" id="field_logo_selected" value="">
                                    <button type="button" class="media-picker-btn" id="openLogoMediaModalBtn" style="padding: 6px 10px; font-size: 11px; border-radius: 6px; width: fit-content;">
                                        <i class="fa-solid fa-folder-open"></i> Choose from File Manager
                                    </button>
                                </div>
                            </div>

                            <!-- School Favicon -->
                            <div>
                                <label style="font-size: 13px; font-weight: 700; color: #0f172a; display: block; margin-bottom: 6px;">
                                    <i class="fa-solid fa-icons" style="color: #6366f1;"></i> School Favicon
                                </label>
                                
                                <!-- Current Favicon Preview -->
                                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
                                    <div id="favicon_preview_box" style="width: 50px; height: 50px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                                        <i class="fa-solid fa-globe" id="favicon_preview_placeholder" style="color: #94a3b8; font-size: 20px;"></i>
                                        <img id="favicon_preview_img" src="" alt="Favicon" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                    </div>
                                    <div style="overflow: hidden; max-width: 220px;">
                                        <div style="font-size: 11px; font-weight: 700; color: #475569;">Selected / Current:</div>
                                        <div id="favicon_display_name" style="font-size: 11px; color: #4f46e5; font-weight: 600; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">No favicon selected</div>
                                    </div>
                                </div>

                                <!-- Dual Option: Local Upload or Choose from File Manager -->
                                <div style="display: flex; flex-direction: column; gap: 6px;">
                                    <input type="file" name="favicon" id="field_favicon_file" accept="image/*" style="font-size: 12px;" onchange="previewLocalFavicon(this)">
                                    <input type="hidden" name="favicon_selected" id="field_favicon_selected" value="">
                                    <button type="button" class="media-picker-btn" id="openFaviconMediaModalBtn" style="padding: 6px 10px; font-size: 11px; border-radius: 6px; width: fit-content; background: #4f46e5;">
                                        <i class="fa-solid fa-folder-open"></i> Choose from File Manager
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="plan_id">Package Plan</label>
                            <select name="plan_id" id="field_plan_id">
                                <option value="">Custom / None</option>
                                <?php if(!empty($plans)): ?>
                                    <?php foreach($plans as $p): ?>
                                        <option value="<?php echo $p->id; ?>"><?php echo htmlspecialchars((string)($p->name ?? '')); ?> (৳ <?php echo number_format(floatval($p->price ?? 0), 2); ?>)</option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="amount">Billing Amount</label>
                            <input type="number" step="0.01" name="amount" id="field_amount" placeholder="0.00" value="0.00">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="field_status">
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                                <option value="expired">Expired</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" name="start_date" id="field_start_date" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="end_date">End Date</label>
                        <input type="date" name="end_date" id="field_end_date" value="<?php echo date('Y-m-d', strtotime('+1 year')); ?>">
                    </div>

                    <div style="margin-top: 24px; display: flex; justify-content: flex-end; gap: 10px;">
                        <button type="button" class="btn-card-action" id="cancelInstModalBtn" style="flex: 0 0 auto; width: auto; padding: 10px 20px;">Cancel</button>
                        <button type="submit" class="btn-add" style="border-radius: 8px;"><i class="fa-solid fa-floppy-disk"></i> Save Institution</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- File Manager Media Picker Modal -->
        <div class="modal-overlay" id="fileManagerMediaModal" style="z-index: 10000;">
            <div class="modal-box" style="max-width: 720px;">
                <div class="modal-header">
                    <h3 id="mediaPickerModalTitle"><i class="fa-solid fa-photo-film"></i> Choose from File Manager</h3>
                    <button type="button" class="close-modal" id="closeMediaModalBtn">&times;</button>
                </div>
                <div style="font-size: 13px; color: #64748b; margin-bottom: 16px;">
                    Click on an image below to select it as the school logo or favicon:
                </div>
                <div style="max-height: 400px; overflow-y: auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 12px; padding: 4px;">
                    <?php if(!empty($media_files)): ?>
                        <?php foreach($media_files as $mf): ?>
                            <div class="media-picker-item" data-filename="<?php echo htmlspecialchars($mf['name']); ?>" data-url="<?php echo htmlspecialchars($mf['url']); ?>" style="border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px; text-align: center; cursor: pointer; transition: all 0.15s; background: #ffffff;" onmouseover="this.style.borderColor='#4f46e5'; this.style.transform='scale(1.02)';" onmouseout="this.style.borderColor='#e2e8f0'; this.style.transform='none';">
                                <div style="width: 100%; height: 80px; border-radius: 6px; overflow: hidden; background: #f8fafc; display: flex; align-items: center; justify-content: center; margin-bottom: 6px;">
                                    <img src="<?php echo htmlspecialchars($mf['url']); ?>" alt="<?php echo htmlspecialchars($mf['name']); ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                </div>
                                <div style="font-size: 11px; font-weight: 600; color: #334155; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($mf['name']); ?>">
                                    <?php echo htmlspecialchars($mf['name']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="grid-column: 1/-1; text-align: center; padding: 30px; color: #94a3b8;">
                            <i class="fa-solid fa-folder-open" style="font-size: 32px; margin-bottom: 8px; display: block;"></i>
                            No files found in upload directory.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <footer class="admin-footer">&copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.</footer>
    </div>

    <script>
        function syncCurrencySymbol(selectElem) {
            const selected = selectElem.options[selectElem.selectedIndex];
            const symbol = selected.getAttribute('data-symbol');
            if (symbol) {
                document.getElementById('field_currency_symbol').value = symbol;
            }
        }

        // --- Cascading Location Dropdowns (Admin Institution Form) ---
        function onAdminCountryChange(countryId, callback) {
            const countrySelect = document.getElementById('field_country_id');
            const stateSelect   = document.getElementById('field_state_id');
            const citySelect    = document.getElementById('field_city_id');
            const countryName   = document.getElementById('field_country_name');
            const stateName     = document.getElementById('field_state_name');
            const cityName      = document.getElementById('field_city_name');

            if (countrySelect.selectedIndex > 0) {
                countryName.value = countrySelect.options[countrySelect.selectedIndex].text.trim();
            } else {
                countryName.value = '';
            }

            stateSelect.innerHTML = '<option value="">Loading states...</option>';
            citySelect.innerHTML  = '<option value="">-- First Select State / Division --</option>';
            stateName.value = '';
            cityName.value = '';

            if (!countryId) {
                stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                if (typeof callback === 'function') callback();
                return;
            }

            fetch('<?php echo site_url("admin/get_states_by_country/"); ?>' + countryId)
                .then(r => r.json())
                .then(data => {
                    stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                    if (data && data.length > 0) {
                        data.forEach(s => {
                            const opt = document.createElement('option');
                            opt.value = s.id;
                            opt.textContent = s.name;
                            stateSelect.appendChild(opt);
                        });
                    } else {
                        stateSelect.innerHTML = '<option value="">No states found</option>';
                    }
                    if (typeof callback === 'function') callback();
                })
                .catch(err => {
                    console.error('Error fetching states:', err);
                    stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                    if (typeof callback === 'function') callback();
                });
        }

        function onAdminStateChange(stateId, callback) {
            const stateSelect = document.getElementById('field_state_id');
            const citySelect  = document.getElementById('field_city_id');
            const stateName   = document.getElementById('field_state_name');
            const cityName    = document.getElementById('field_city_name');

            if (stateSelect.selectedIndex > 0) {
                stateName.value = stateSelect.options[stateSelect.selectedIndex].text.trim();
            } else {
                stateName.value = '';
            }

            citySelect.innerHTML = '<option value="">Loading cities...</option>';
            cityName.value = '';

            if (!stateId) {
                citySelect.innerHTML = '<option value="">-- First Select State / Division --</option>';
                if (typeof callback === 'function') callback();
                return;
            }

            fetch('<?php echo site_url("admin/get_cities_by_state/"); ?>' + stateId)
                .then(r => r.json())
                .then(data => {
                    citySelect.innerHTML = '<option value="">-- Select City / District --</option>';
                    if (data && data.length > 0) {
                        data.forEach(c => {
                            const opt = document.createElement('option');
                            opt.value = c.id;
                            opt.textContent = c.name;
                            citySelect.appendChild(opt);
                        });
                    } else {
                        citySelect.innerHTML = '<option value="">No cities found</option>';
                    }
                    if (typeof callback === 'function') callback();
                })
                .catch(err => {
                    console.error('Error fetching cities:', err);
                    citySelect.innerHTML = '<option value="">-- Select City / District --</option>';
                    if (typeof callback === 'function') callback();
                });
        }

        function onAdminCityChange(cityId) {
            const citySelect = document.getElementById('field_city_id');
            const cityName   = document.getElementById('field_city_name');
            if (citySelect.selectedIndex > 0) {
                cityName.value = citySelect.options[citySelect.selectedIndex].text.trim();
            } else {
                cityName.value = '';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('institutionModal');
            const openAddBtn = document.getElementById('openAddInstModalBtn');
            const closeBtn = document.getElementById('closeInstModalBtn');
            const cancelBtn = document.getElementById('cancelInstModalBtn');
            const form = document.getElementById('institutionForm');

            function openModal(title, action) {
                document.getElementById('instModalTitle').innerText = title;
                document.getElementById('instFormAction').value = action;
                modal.classList.add('show');
            }

            function closeModal() {
                modal.classList.remove('show');
            }

            if (openAddBtn) {
                openAddBtn.addEventListener('click', function() {
                    form.reset();
                    document.getElementById('instId').value = '';
                    document.getElementById('field_alias_url').value = '';
                    document.getElementById('field_custom_domain').value = '';
                    document.getElementById('field_currency_code').value = 'BDT';
                    document.getElementById('field_currency_symbol').value = '৳';

                    // Reset location dropdowns to defaults
                    const defaultCountryId = <?php echo (int)($default_country_id ?? 0); ?>;
                    const defaultStateId   = <?php echo (int)($default_state_id ?? 0); ?>;
                    const defaultCityId    = <?php echo (int)($default_city_id ?? 0); ?>;
                    const countrySelect    = document.getElementById('field_country_id');
                    const stateSelect      = document.getElementById('field_state_id');
                    const citySelect       = document.getElementById('field_city_id');

                    if (countrySelect) countrySelect.value = defaultCountryId;
                    if (stateSelect) stateSelect.value = defaultStateId;
                    if (citySelect) citySelect.value = defaultCityId;

                    document.getElementById('field_country_name').value = <?php echo json_encode($default_country_name ?? 'Bangladesh', JSON_HEX_TAG | JSON_HEX_AMP); ?>;
                    document.getElementById('field_state_name').value   = <?php echo json_encode($default_state_name ?? '', JSON_HEX_TAG | JSON_HEX_AMP); ?>;
                    document.getElementById('field_city_name').value    = <?php echo json_encode($default_city_name ?? '', JSON_HEX_TAG | JSON_HEX_AMP); ?>;

                    const logoImg = document.getElementById('logo_preview_img');
                    const logoIcon = document.getElementById('logo_preview_placeholder');
                    const favImg = document.getElementById('favicon_preview_img');
                    const favIcon = document.getElementById('favicon_preview_placeholder');

                    logoImg.src = '';
                    logoImg.style.display = 'none';
                    logoIcon.style.display = 'block';
                    document.getElementById('logo_display_name').innerText = 'No logo selected';

                    favImg.src = '';
                    favImg.style.display = 'none';
                    favIcon.style.display = 'block';
                    document.getElementById('favicon_display_name').innerText = 'No favicon selected';

                    document.getElementById('field_logo_selected').value = '';
                    document.getElementById('field_favicon_selected').value = '';

                    document.getElementById('field_parent_id').value = '0';
                    document.getElementById('field_start_date').value = '<?php echo date("Y-m-d"); ?>';
                    document.getElementById('field_end_date').value = '<?php echo date("Y-m-d", strtotime("+1 year")); ?>';
                    openModal('Add New Institution', 'add');
                });
            }

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

            document.querySelectorAll('.edit-inst-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.getElementById('instId').value = this.dataset.id;
                    document.getElementById('field_parent_id').value = this.dataset.parent || '0';
                    document.getElementById('field_school_name').value = this.dataset.school;
                    document.getElementById('field_alias_url').value = this.dataset.alias || '';
                    document.getElementById('field_custom_domain').value = this.dataset.domain || '';
                    document.getElementById('field_branch_name').value = this.dataset.branch;
                    document.getElementById('field_email').value = this.dataset.email;
                    document.getElementById('field_phone').value = this.dataset.phone;
                    document.getElementById('field_currency_code').value = this.dataset.code || 'BDT';
                    document.getElementById('field_currency_symbol').value = this.dataset.symbol || '৳';

                    // Location fields setup
                    const countryId   = this.dataset.countryid ? parseInt(this.dataset.countryid) : (<?php echo (int)($default_country_id ?? 0); ?>);
                    const stateId     = this.dataset.stateid ? parseInt(this.dataset.stateid) : 0;
                    const cityId      = this.dataset.cityid ? parseInt(this.dataset.cityid) : 0;
                    const countryName = this.dataset.country || <?php echo json_encode($default_country_name ?? 'Bangladesh', JSON_HEX_TAG | JSON_HEX_AMP); ?>;
                    const stateName   = this.dataset.state || '';
                    const cityName    = this.dataset.city || '';

                    const countrySelect = document.getElementById('field_country_id');
                    countrySelect.value = countryId || '';
                    document.getElementById('field_country_name').value = countryName;

                    onAdminCountryChange(countryId, function() {
                        const stateSelect = document.getElementById('field_state_id');
                        if (stateId) {
                            stateSelect.value = stateId;
                            document.getElementById('field_state_name').value = stateName;
                            onAdminStateChange(stateId, function() {
                                const citySelect = document.getElementById('field_city_id');
                                if (cityId) {
                                    citySelect.value = cityId;
                                    document.getElementById('field_city_name').value = cityName;
                                } else if (cityName) {
                                    Array.from(citySelect.options).forEach(cOpt => {
                                        if (cOpt.text.toLowerCase().trim() === cityName.toLowerCase().trim()) {
                                            cOpt.selected = true;
                                            document.getElementById('field_city_name').value = cOpt.text.trim();
                                        }
                                    });
                                }
                            });
                        } else if (stateName) {
                            Array.from(stateSelect.options).forEach(opt => {
                                if (opt.text.toLowerCase().trim() === stateName.toLowerCase().trim()) {
                                    opt.selected = true;
                                    document.getElementById('field_state_name').value = opt.text.trim();
                                    onAdminStateChange(opt.value, function() {
                                        const citySelect = document.getElementById('field_city_id');
                                        if (cityId) {
                                            citySelect.value = cityId;
                                            document.getElementById('field_city_name').value = cityName;
                                        } else if (cityName) {
                                            Array.from(citySelect.options).forEach(cOpt => {
                                                if (cOpt.text.toLowerCase().trim() === cityName.toLowerCase().trim()) {
                                                    cOpt.selected = true;
                                                    document.getElementById('field_city_name').value = cOpt.text.trim();
                                                }
                                            });
                                        }
                                    });
                                }
                            });
                        }
                    });

                    document.getElementById('field_address').value = this.dataset.address;
                    document.getElementById('field_admin_username').value = this.dataset.username || '';
                    document.getElementById('field_admin_password').value = this.dataset.password || '';
                    
                    const logoImg = document.getElementById('logo_preview_img');
                    const logoIcon = document.getElementById('logo_preview_placeholder');
                    const favImg = document.getElementById('favicon_preview_img');
                    const favIcon = document.getElementById('favicon_preview_placeholder');

                    if (this.dataset.logourl) {
                        logoImg.src = this.dataset.logourl;
                        logoImg.style.display = 'block';
                        logoIcon.style.display = 'none';
                        document.getElementById('logo_display_name').innerText = this.dataset.logo;
                    } else {
                        logoImg.src = '';
                        logoImg.style.display = 'none';
                        logoIcon.style.display = 'block';
                        document.getElementById('logo_display_name').innerText = 'No logo set';
                    }

                    if (this.dataset.faviconurl) {
                        favImg.src = this.dataset.faviconurl;
                        favImg.style.display = 'block';
                        favIcon.style.display = 'none';
                        document.getElementById('favicon_display_name').innerText = this.dataset.favicon;
                    } else {
                        favImg.src = '';
                        favImg.style.display = 'none';
                        favIcon.style.display = 'block';
                        document.getElementById('favicon_display_name').innerText = 'No favicon set';
                    }

                    document.getElementById('field_logo_selected').value = this.dataset.logo || '';
                    document.getElementById('field_favicon_selected').value = this.dataset.favicon || '';

                    document.getElementById('field_plan_id').value = this.dataset.plan;
                    document.getElementById('field_amount').value = this.dataset.amount;
                    document.getElementById('field_status').value = this.dataset.status;
                    document.getElementById('field_start_date').value = this.dataset.start;
                    document.getElementById('field_end_date').value = this.dataset.end;
                    
                    // If sub-branch, lock school name to maintain integrity with main branch
                    if (this.dataset.parent && parseInt(this.dataset.parent) > 0) {
                        document.getElementById('field_school_name').setAttribute('readonly', 'readonly');
                        document.getElementById('field_school_name').style.backgroundColor = '#f1f5f9';
                    } else {
                        document.getElementById('field_school_name').removeAttribute('readonly');
                        document.getElementById('field_school_name').style.backgroundColor = '#ffffff';
                    }

                    openModal('Edit Institution Details', 'edit');
                });
            });

            // Listen to parent_id selection change: auto-inherit school name
            const parentSelect = document.getElementById('field_parent_id');
            const schoolNameInput = document.getElementById('field_school_name');
            if (parentSelect && schoolNameInput) {
                parentSelect.addEventListener('change', function() {
                    const selOption = this.options[this.selectedIndex];
                    const parentSchool = selOption.getAttribute('data-school');
                    if (parentSchool && parentSchool.trim() !== '') {
                        schoolNameInput.value = parentSchool;
                        schoolNameInput.setAttribute('readonly', 'readonly');
                        schoolNameInput.style.backgroundColor = '#f1f5f9';
                    } else {
                        schoolNameInput.removeAttribute('readonly');
                        schoolNameInput.style.backgroundColor = '#ffffff';
                    }
                });
            }

            const togglePassBtn = document.getElementById('togglePassBtn');
            if (togglePassBtn) {
                togglePassBtn.addEventListener('click', function() {
                    const passInput = document.getElementById('field_admin_password');
                    const eyeIcon = document.getElementById('passEyeIcon');
                    if (passInput.type === 'password') {
                        passInput.type = 'text';
                        eyeIcon.classList.remove('fa-eye');
                        eyeIcon.classList.add('fa-eye-slash');
                    } else {
                        passInput.type = 'password';
                        eyeIcon.classList.remove('fa-eye-slash');
                        eyeIcon.classList.add('fa-eye');
                    }
                });
            }

            // Multi-branch accordion toggle listener
            document.querySelectorAll('.toggle-branch-accordion-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.dataset.target;
                    const accordionRow = document.getElementById(targetId);
                    const icon = this.querySelector('.toggle-icon');

                    if (accordionRow) {
                        const isShown = accordionRow.classList.contains('show');
                        if (isShown) {
                            accordionRow.classList.remove('show');
                            this.classList.remove('active');
                            if (icon) icon.style.transform = 'rotate(0deg)';
                        } else {
                            accordionRow.classList.add('show');
                            this.classList.add('active');
                            if (icon) icon.style.transform = 'rotate(180deg)';
                        }
                    }
                });
            });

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

            // Media Picker File Manager Modal logic
            let currentMediaTarget = 'logo'; // 'logo' or 'favicon'
            const mediaModal = document.getElementById('fileManagerMediaModal');
            const openLogoMediaBtn = document.getElementById('openLogoMediaModalBtn');
            const openFavMediaBtn = document.getElementById('openFaviconMediaModalBtn');
            const closeMediaModalBtn = document.getElementById('closeMediaModalBtn');

            if (openLogoMediaBtn && mediaModal) {
                openLogoMediaBtn.addEventListener('click', function() {
                    currentMediaTarget = 'logo';
                    document.getElementById('mediaPickerModalTitle').innerText = 'Select School Logo';
                    mediaModal.classList.add('show');
                });
            }

            if (openFavMediaBtn && mediaModal) {
                openFavMediaBtn.addEventListener('click', function() {
                    currentMediaTarget = 'favicon';
                    document.getElementById('mediaPickerModalTitle').innerText = 'Select School Favicon';
                    mediaModal.classList.add('show');
                });
            }

            if (closeMediaModalBtn && mediaModal) {
                closeMediaModalBtn.addEventListener('click', function() {
                    mediaModal.classList.remove('show');
                });
            }

            // Select image from media library cards
            document.querySelectorAll('.media-picker-item').forEach(card => {
                card.addEventListener('click', function() {
                    const filename = this.dataset.filename;
                    const fileurl = this.dataset.url;

                    if (currentMediaTarget === 'logo') {
                        document.getElementById('field_logo_selected').value = filename;
                        const img = document.getElementById('logo_preview_img');
                        img.src = fileurl;
                        img.style.display = 'block';
                        document.getElementById('logo_preview_placeholder').style.display = 'none';
                        document.getElementById('logo_display_name').innerText = filename;
                    } else {
                        document.getElementById('field_favicon_selected').value = filename;
                        const img = document.getElementById('favicon_preview_img');
                        img.src = fileurl;
                        img.style.display = 'block';
                        document.getElementById('favicon_preview_placeholder').style.display = 'none';
                        document.getElementById('favicon_display_name').innerText = filename;
                    }

                    if (mediaModal) mediaModal.classList.remove('show');
                });
            });
        });

        // Local File input live previews
        function previewLocalLogo(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById('logo_preview_img');
                    img.src = e.target.result;
                    img.style.display = 'block';
                    document.getElementById('logo_preview_placeholder').style.display = 'none';
                    document.getElementById('logo_display_name').innerText = input.files[0].name;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewLocalFavicon(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById('favicon_preview_img');
                    img.src = e.target.result;
                    img.style.display = 'block';
                    document.getElementById('favicon_preview_placeholder').style.display = 'none';
                    document.getElementById('favicon_display_name').innerText = input.files[0].name;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function filterInstitutions() {
            const input = document.getElementById('instSearchInput');
            const filter = input.value.toLowerCase().trim();
            const rows = document.querySelectorAll('#instTableBody .inst-row-card');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(filter)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function openImportModal() {
            document.getElementById('importBackupModal').style.display = 'flex';
        }

        function closeImportModal() {
            document.getElementById('importBackupModal').style.display = 'none';
        }

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImportModal();
            }
        });
    </script>

    <!-- Modal Form for Import Institute Backup -->
    <div class="modal-overlay" id="importBackupModal" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 1050; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
        <div class="modal-box" style="background: #ffffff; border-radius: 16px; width: 100%; max-width: 540px; padding: 28px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); border: 1px solid #e2e8f0; position: relative;">
            <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px;">
                <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-cloud-arrow-up" style="color: #2563eb;"></i> Import / Restore Institute Backup
                </h3>
                <button type="button" class="close-modal" onclick="closeImportModal()" style="background: none; border: none; font-size: 22px; cursor: pointer; color: #94a3b8;">&times;</button>
            </div>

            <form method="POST" action="<?php echo site_url('admin/import_institution_backup'); ?>" enctype="multipart/form-data" id="importBackupForm" onsubmit="document.getElementById('btnSubmitImport').innerHTML = '<i class=\'fa-solid fa-spinner fa-spin\'></i> Importing Data & Files...'; document.getElementById('btnSubmitImport').disabled = true;">
                <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 13px; color: #1e40af;">
                    <i class="fa-solid fa-circle-info"></i> Upload a previously generated <strong>.zip</strong> institute backup archive. It will automatically extract and restore all 65+ database tables along with student & employee document files.
                </div>

                <div class="form-group" style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px;">Select Backup ZIP Archive (.zip) *</label>
                    <input type="file" name="backup_file" accept=".zip" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #f8fafc;">
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 8px;">Restore Action Mode</label>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <label style="display: flex; align-items: flex-start; gap: 10px; padding: 12px; border: 1.5px solid #cbd5e1; border-radius: 8px; cursor: pointer; background: #ffffff;">
                            <input type="radio" name="mode" value="overwrite" checked style="margin-top: 3px;">
                            <div>
                                <strong style="display: block; font-size: 13.5px; color: #0f172a;">Restore / Overwrite Institution</strong>
                                <span style="font-size: 12px; color: #64748b;">Updates and restores all records and document files for the existing school ID.</span>
                            </div>
                        </label>
                        <label style="display: flex; align-items: flex-start; gap: 10px; padding: 12px; border: 1.5px solid #cbd5e1; border-radius: 8px; cursor: pointer; background: #ffffff;">
                            <input type="radio" name="mode" value="new" style="margin-top: 3px;">
                            <div>
                                <strong style="display: block; font-size: 13.5px; color: #0f172a;">Import as Brand New Institution</strong>
                                <span style="font-size: 12px; color: #64748b;">Generates a new institution ID and imports complete data without overwriting existing schools.</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" class="btn-card-action" onclick="closeImportModal()" style="padding: 10px 18px;">Cancel</button>
                    <button type="submit" id="btnSubmitImport" class="btn-add" style="background: #2563eb; padding: 10px 22px;">
                        <i class="fa-solid fa-file-import"></i> Upload & Restore Now
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
