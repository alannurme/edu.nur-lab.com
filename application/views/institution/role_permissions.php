<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Role Permission Matrix', 'institution' => $institution)); ?>
    <style>
        :root {
            --primary-amber: #f59e0b;
            --primary-amber-dark: #d97706;
            --border-light: #e5e7eb;
        }

        .roles-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 20px;
            align-items: start;
        }

        @media (max-width: 992px) {
            .roles-layout {
                grid-template-columns: 1fr;
            }
        }

        .card-panel {
            background: #ffffff;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Role Navigation List */
        .role-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .role-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            border-radius: 6px;
            text-decoration: none;
            color: #475569;
            font-weight: 600;
            font-size: 13.5px;
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }

        .role-link:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        .role-link.active {
            background: #fffbeb;
            color: #b45309;
            border-color: #fde68a;
            font-weight: 700;
        }

        .role-badge-sys {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 2px 6px;
            border-radius: 4px;
            background: #e2e8f0;
            color: #475569;
        }

        /* Matrix Table Styling matching user screenshot */
        .matrix-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .matrix-table th {
            padding: 12px 16px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
            font-weight: 700;
            text-align: center;
        }

        .matrix-table th.col-feature {
            text-align: left;
            width: 52%;
        }

        .matrix-table th.col-check {
            width: 12%;
        }

        .matrix-table td {
            padding: 9px 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .matrix-table tr.category-header-row td {
            background: #ffffff;
            font-weight: 800;
            font-size: 13.5px;
            color: #1e293b;
            padding: 14px 16px 8px;
            border-bottom: none;
        }

        .matrix-table tr.feature-row:hover td {
            background: #fbfbfc;
        }

        .feature-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 18px;
            color: #334155;
            font-weight: 500;
        }

        .feature-cell .target-bullet {
            color: #64748b;
            font-size: 14px;
            line-height: 1;
            user-select: none;
        }

        /* Golden / Amber Checkboxes matching screenshot */
        .custom-checkbox-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .custom-checkbox {
            appearance: none;
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border: 1.8px solid #f59e0b;
            border-radius: 3px;
            background: #ffffff;
            cursor: pointer;
            position: relative;
            outline: none;
            margin: 0;
            display: inline-block;
            transition: all 0.15s ease;
        }

        .custom-checkbox:hover {
            border-color: #d97706;
            box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.15);
        }

        .custom-checkbox:checked {
            background-color: #ffffff;
            border-color: #f59e0b;
        }

        .custom-checkbox:checked::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 2px;
            width: 4px;
            height: 9px;
            border: solid #d97706;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        .custom-checkbox.checkbox-empty {
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            cursor: not-allowed;
            opacity: 0.6;
        }

        /* Bottom Floating Bar / Button */
        .bottom-action-panel {
            display: flex;
            justify-content: flex-end;
            padding: 16px 24px;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
        }

        .btn-update {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #0f172a;
            font-size: 13.5px;
            font-weight: 700;
            padding: 8px 32px;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            transition: all 0.15s ease;
        }

        .btn-update:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        }

        .form-control-input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13px;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.15s;
        }

        .form-control-input:focus {
            border-color: #f59e0b;
        }
    </style>
</head>
<body>

    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Institution Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <main class="content-container">

            <?php if(!empty($success)): ?>
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <?php if(!empty($error)): ?>
                <div class="alert-danger">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Page Title Bar -->
            <div style="margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-user-shield" style="color: #f59e0b;"></i> Role Permission Management
                    </h2>
                    <p style="font-size: 13px; color: #64748b; margin-top: 2px;">
                        Manage permissions for all user roles. Users will only have access to modules assigned to their role.
                    </p>
                </div>
                <div>
                    <span style="font-size: 12px; font-weight: 700; color: #b45309; background: #fffbeb; border: 1px solid #fde68a; padding: 6px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-building-columns"></i> <?php echo htmlspecialchars($main_inst->school_name ?? 'Branch'); ?>
                    </span>
                </div>
            </div>

            <div class="roles-layout">
                <!-- Left Sidebar: Roles List & Add New Role -->
                <div>
                    <!-- Roles List Card -->
                    <div class="card-panel" style="padding: 16px;">
                        <div style="padding-bottom: 12px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between;">
                            <strong style="font-size: 14px; color: #0f172a;">User Roles</strong>
                            <span style="font-size: 12px; color: #64748b; font-weight: 600;"><?php echo count($roles); ?> Roles</span>
                        </div>

                        <ul class="role-list" style="margin-top: 10px;">
                            <?php foreach ($roles as $r): ?>
                                <li>
                                    <a href="<?php echo site_url('institution/role_permissions?role_id=' . $r->id); ?>" class="role-link <?php echo ($selected_role_id == $r->id) ? 'active' : ''; ?>">
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <i class="fa-solid fa-circle-user" style="font-size: 13px; color: <?php echo ($selected_role_id == $r->id) ? '#d97706' : '#94a3b8'; ?>;"></i>
                                            <span><?php echo htmlspecialchars((string)($r->name ?? '')); ?></span>
                                        </div>
                                        <?php if (!empty($r->is_system)): ?>
                                            <span class="role-badge-sys">System</span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Create Custom Role Card -->
                    <div class="card-panel" style="padding: 16px;">
                        <h4 style="font-size: 13.5px; font-weight: 700; color: #0f172a; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-plus-circle" style="color: #f59e0b;"></i> Add New Role
                        </h4>

                        <form method="POST" action="<?php echo site_url('institution/role_permissions'); ?>">
                            <input type="hidden" name="action" value="add_role">

                            <div style="margin-bottom: 12px;">
                                <label style="display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px;">Role Name *</label>
                                <input type="text" name="name" class="form-control-input" required placeholder="e.g. Exam Controller">
                            </div>

                            <div style="margin-bottom: 14px;">
                                <label style="display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px;">Description</label>
                                <textarea name="description" rows="2" class="form-control-input" placeholder="Responsibilities and scope..."></textarea>
                            </div>

                            <button type="submit" class="btn-update" style="width: 100%; justify-content: center; background: #f59e0b; color: #ffffff; border-color: #d97706;">
                                <i class="fa-solid fa-plus"></i> Save Role
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Side: Exact Permission Matrix Table -->
                <div>
                    <div class="card-panel" style="padding: 0; overflow: hidden;">
                        
                        <!-- Header banner -->
                        <?php
                            $cnt_v = 0; $cnt_a = 0; $cnt_e = 0; $cnt_d = 0;
                            if (!empty($current_perms)) {
                                foreach ($current_perms as $cp) {
                                    if (!empty($cp->can_view)) $cnt_v++;
                                    if (!empty($cp->can_add)) $cnt_a++;
                                    if (!empty($cp->can_edit)) $cnt_e++;
                                    if (!empty($cp->can_delete)) $cnt_d++;
                                }
                            }
                        ?>
                        <div style="padding: 14px 20px; border-bottom: 1px solid #e2e8f0; background: #ffffff; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                            <div>
                                <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <span>Role Permission For :</span>
                                    <span style="color: #b45309; background: #fffbeb; padding: 3px 10px; border-radius: 6px; border: 1px solid #fde68a; font-weight: 800;">
                                        <?php echo htmlspecialchars($current_role->name ?? 'Role'); ?>
                                    </span>
                                </h3>
                                <div style="display: flex; gap: 8px; margin-top: 6px; font-size: 11.5px; font-weight: 600;">
                                    <span style="background: #eff6ff; color: #1d4ed8; padding: 2px 8px; border-radius: 12px; border: 1px solid #bfdbfe;">View: <?php echo $cnt_v; ?></span>
                                    <span style="background: #f0fdf4; color: #15803d; padding: 2px 8px; border-radius: 12px; border: 1px solid #bbf7d0;">Add: <?php echo $cnt_a; ?></span>
                                    <span style="background: #fefce8; color: #a16207; padding: 2px 8px; border-radius: 12px; border: 1px solid #fef08a;">Edit: <?php echo $cnt_e; ?></span>
                                    <span style="background: #fef2f2; color: #b91c1c; padding: 2px 8px; border-radius: 12px; border: 1px solid #fecaca;">Delete: <?php echo $cnt_d; ?></span>
                                </div>
                            </div>

                            <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                <?php if ($current_role): ?>
                                    <!-- Search input -->
                                    <div style="position: relative;">
                                        <input type="text" id="permSearchInput" onkeyup="filterPermissions()" placeholder="Search module / feature..." style="padding: 6px 10px 6px 30px; font-size: 12px; border: 1px solid #cbd5e1; border-radius: 6px; outline: none; width: 200px;">
                                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 10px; top: 9px; font-size: 11px; color: #94a3b8;"></i>
                                    </div>

                                    <!-- Reset to Recommended Defaults -->
                                    <form method="POST" action="<?php echo site_url('institution/role_permissions'); ?>" onsubmit='return confirm(<?php echo htmlspecialchars(json_encode("Reset all permissions to recommended defaults for " . ($current_role->name ?? '') . "?"), ENT_QUOTES, "UTF-8"); ?>);' style="display:inline;">
                                        <input type="hidden" name="action" value="reset_defaults">
                                        <input type="hidden" name="role_id" value="<?php echo $current_role->id; ?>">
                                        <button type="submit" style="padding: 6px 12px; background: #fffbeb; color: #b45309; border: 1px solid #fde68a; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;" title="Reset permissions to standard role preset">
                                             <i class="fa-solid fa-wand-magic-sparkles"></i> Defaults
                                        </button>
                                    </form>

                                    <!-- Quick Select All & Clear All in UI -->
                                    <button type="button" onclick="setAllCheckboxes(true)" style="padding: 6px 10px; background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 11.5px; font-weight: 600; cursor: pointer;">
                                        Select All
                                    </button>
                                    <button type="button" onclick="setAllCheckboxes(false)" style="padding: 6px 10px; background: #f8fafc; color: #64748b; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 11.5px; font-weight: 600; cursor: pointer;">
                                        Clear All
                                    </button>
                                <?php endif; ?>

                                <?php if ($current_role && empty($current_role->is_system)): ?>
                                    <form method="POST" action="<?php echo site_url('institution/role_permissions'); ?>" onsubmit='return confirm(<?php echo htmlspecialchars(json_encode("Delete role " . ($current_role->name ?? '') . "?"), ENT_QUOTES, "UTF-8"); ?>);' style="display:inline;">
                                        <input type="hidden" name="action" value="delete_role">
                                        <input type="hidden" name="role_id" value="<?php echo $current_role->id; ?>">
                                        <button type="submit" style="padding: 6px 12px; background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                            <i class="fa-solid fa-trash-can"></i> Delete
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Current Assigned Members (Users holding this role) -->
                        <div style="padding: 12px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-users" style="color: #6366f1;"></i> Current Active Members with this Role (<?php echo count($assigned_users ?? []); ?>):
                                </span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <?php if (!empty($assigned_users)): ?>
                                    <?php foreach ($assigned_users as $u): ?>
                                        <?php 
                                            $u_name = trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? ''));
                                            if (empty($u_name)) $u_name = $u->username;
                                        ?>
                                        <div style="display: inline-flex; align-items: center; gap: 6px; background: #ffffff; border: 1px solid #cbd5e1; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; color: #1e293b; box-shadow: 0 1px 2px rgba(0,0,0,0.03);" title="<?php echo htmlspecialchars($u->email ?? $u->username); ?>">
                                            <span style="width: 22px; height: 22px; border-radius: 50%; background: #e0e7ff; color: #4338ca; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800;">
                                                <?php echo strtoupper(substr($u_name, 0, 1)); ?>
                                            </span>
                                            <span><?php echo htmlspecialchars($u_name); ?></span>
                                            <span style="font-size: 10.5px; color: #64748b; font-weight: normal;">(@<?php echo htmlspecialchars((string)($u->username ?? '')); ?>)</span>
                                            <a href="<?php echo site_url('institution/employee_edit/' . $u->id); ?>" style="color: #6366f1; text-decoration: none; margin-left: 2px;" title="View / Edit Profile">
                                                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px;"></i>
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span style="font-size: 12px; color: #94a3b8; font-style: italic;">
                                        No members currently assigned to this role.
                                    </span>
                                <?php endif; ?>
                                <a href="<?php echo site_url('institution/employee_add'); ?>" style="font-size: 11.5px; font-weight: 700; color: #4f46e5; text-decoration: none; padding: 4px 8px; border-radius: 6px; background: #eef2ff; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-user-plus"></i> Assign User
                                </a>
                            </div>
                        </div>

                        <?php if ($current_role): ?>
                            <form method="POST" action="<?php echo site_url('institution/role_permissions'); ?>" id="permissionsForm">
                                <input type="hidden" name="action" value="save_permissions">
                                <input type="hidden" name="role_id" value="<?php echo $current_role->id; ?>">

                                <div style="overflow-x: auto;">
                                    <table class="matrix-table" id="matrixTable">
                                        <thead>
                                            <tr>
                                                <th class="col-feature">Features</th>
                                                <th class="col-check">
                                                    <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                                                        <input type="checkbox" class="custom-checkbox" id="checkAllView" onchange="toggleColumn('view', this.checked)">
                                                        <label for="checkAllView" style="cursor: pointer; user-select: none;">View</label>
                                                    </div>
                                                </th>
                                                <th class="col-check">
                                                    <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                                                        <input type="checkbox" class="custom-checkbox" id="checkAllAdd" onchange="toggleColumn('add', this.checked)">
                                                        <label for="checkAllAdd" style="cursor: pointer; user-select: none;">Add</label>
                                                    </div>
                                                </th>
                                                <th class="col-check">
                                                    <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                                                        <input type="checkbox" class="custom-checkbox" id="checkAllEdit" onchange="toggleColumn('edit', this.checked)">
                                                        <label for="checkAllEdit" style="cursor: pointer; user-select: none;">Edit</label>
                                                    </div>
                                                </th>
                                                <th class="col-check">
                                                    <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                                                        <input type="checkbox" class="custom-checkbox" id="checkAllDelete" onchange="toggleColumn('delete', this.checked)">
                                                        <label for="checkAllDelete" style="cursor: pointer; user-select: none;">Delete</label>
                                                    </div>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $cat_idx = 0;
                                            foreach ($permission_groups as $group_name => $modules_in_group): 
                                                $cat_idx++;
                                                $cat_class = 'cat-group-' . $cat_idx;
                                            ?>
                                                <!-- Category Header Row with Quick Checkbox -->
                                                <tr class="category-header-row" data-cat="<?php echo $cat_class; ?>">
                                                    <td colspan="5">
                                                        <div style="display: flex; align-items: center; justify-content: space-between;">
                                                            <span><?php echo htmlspecialchars($group_name); ?></span>
                                                            <label style="font-size: 11px; font-weight: 600; color: #64748b; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; text-transform: none;">
                                                                <input type="checkbox" class="custom-checkbox" style="width: 15px; height: 15px;" onchange="toggleCategory('<?php echo $cat_class; ?>', this.checked)">
                                                                Select Category
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- Sub Feature Rows -->
                                                <?php foreach ($modules_in_group as $m_key => $m_cfg): 
                                                    $perm = isset($current_perms[$m_key]) ? $current_perms[$m_key] : null;
                                                    $has_view   = isset($m_cfg['actions']['view']);
                                                    $has_add    = isset($m_cfg['actions']['add']);
                                                    $has_edit   = isset($m_cfg['actions']['edit']);
                                                    $has_delete = isset($m_cfg['actions']['delete']);

                                                    $is_view_checked   = ($has_view && $perm && !empty($perm->can_view));
                                                    $is_add_checked    = ($has_add && $perm && !empty($perm->can_add));
                                                    $is_edit_checked   = ($has_edit && $perm && !empty($perm->can_edit));
                                                    $is_delete_checked = ($has_delete && $perm && !empty($perm->can_delete));
                                                ?>
                                                    <tr class="feature-row <?php echo $cat_class; ?>" data-feature-name="<?php echo strtolower(htmlspecialchars($m_cfg['name'] . ' ' . $group_name)); ?>">
                                                        <td>
                                                            <div class="feature-cell">
                                                                <span class="target-bullet">⨁</span>
                                                                <span><?php echo htmlspecialchars($m_cfg['name']); ?></span>
                                                            </div>
                                                        </td>

                                                        <!-- View Checkbox -->
                                                        <td>
                                                            <div class="custom-checkbox-wrapper">
                                                                <?php if ($has_view): ?>
                                                                    <input type="checkbox" name="perms[<?php echo $m_key; ?>][view]" value="1" class="custom-checkbox col-view-cb <?php echo $cat_class; ?>-cb" <?php echo $is_view_checked ? 'checked' : ''; ?>>
                                                                <?php else: ?>
                                                                    <div class="custom-checkbox checkbox-empty"></div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>

                                                        <!-- Add Checkbox -->
                                                        <td>
                                                            <div class="custom-checkbox-wrapper">
                                                                <?php if ($has_add): ?>
                                                                    <input type="checkbox" name="perms[<?php echo $m_key; ?>][add]" value="1" class="custom-checkbox col-add-cb <?php echo $cat_class; ?>-cb" <?php echo $is_add_checked ? 'checked' : ''; ?>>
                                                                <?php else: ?>
                                                                    <div class="custom-checkbox checkbox-empty"></div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>

                                                        <!-- Edit Checkbox -->
                                                        <td>
                                                            <div class="custom-checkbox-wrapper">
                                                                <?php if ($has_edit): ?>
                                                                    <input type="checkbox" name="perms[<?php echo $m_key; ?>][edit]" value="1" class="custom-checkbox col-edit-cb <?php echo $cat_class; ?>-cb" <?php echo $is_edit_checked ? 'checked' : ''; ?>>
                                                                <?php else: ?>
                                                                    <div class="custom-checkbox checkbox-empty"></div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>

                                                        <!-- Delete Checkbox -->
                                                        <td>
                                                            <div class="custom-checkbox-wrapper">
                                                                <?php if ($has_delete): ?>
                                                                    <input type="checkbox" name="perms[<?php echo $m_key; ?>][delete]" value="1" class="custom-checkbox col-delete-cb <?php echo $cat_class; ?>-cb" <?php echo $is_delete_checked ? 'checked' : ''; ?>>
                                                                <?php else: ?>
                                                                    <div class="custom-checkbox checkbox-empty"></div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Floating/Fixed Bottom Update Button -->
                                <div class="bottom-action-panel">
                                    <button type="submit" class="btn-update">
                                        <i class="fa-solid fa-pen-to-square"></i> Update
                                    </button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script>
        function toggleColumn(action, checked) {
            document.querySelectorAll('.col-' + action + '-cb').forEach(cb => {
                if (cb.closest('tr').style.display !== 'none') {
                    cb.checked = checked;
                }
            });
        }

        function toggleCategory(catClass, checked) {
            document.querySelectorAll('.' + catClass + '-cb').forEach(cb => {
                cb.checked = checked;
            });
        }

        function setAllCheckboxes(checked) {
            document.querySelectorAll('.matrix-table input[type="checkbox"]').forEach(cb => {
                cb.checked = checked;
            });
        }

        function filterPermissions() {
            var query = document.getElementById('permSearchInput').value.toLowerCase().trim();
            var featureRows = document.querySelectorAll('.feature-row');
            var catRows = document.querySelectorAll('.category-header-row');

            if (!query) {
                featureRows.forEach(row => row.style.display = '');
                catRows.forEach(row => row.style.display = '');
                return;
            }

            var visibleCats = {};
            featureRows.forEach(row => {
                var name = row.getAttribute('data-feature-name') || '';
                if (name.includes(query)) {
                    row.style.display = '';
                    var cat = row.className.match(/cat-group-\d+/);
                    if (cat) visibleCats[cat[0]] = true;
                } else {
                    row.style.display = 'none';
                }
            });

            catRows.forEach(row => {
                var cat = row.getAttribute('data-cat');
                if (visibleCats[cat]) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tbl = document.querySelector('table');
    if (!tbl) return;
    const bar = document.createElement('div');
    bar.style.cssText = 'display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;background:#f8fafc;border:1px solid #cbd5e1;border-radius:10px;padding:10px 14px;margin-bottom:12px;font-size:12px;';
    bar.innerHTML = `<input type="text" id="permSearchInp" placeholder="Search permission / module…" style="padding:6px 10px;border:1px solid #cbd5e1;border-radius:6px;min-width:220px;">
        <div style="display:flex;gap:8px;align-items:center;">
            <button type="button" id="permSelAllBtn" style="background:#059669;color:#fff;border:none;padding:5px 10px;border-radius:6px;font-weight:700;cursor:pointer;">Select All Visible</button>
            <button type="button" id="permClrAllBtn" style="background:#fee2e2;color:#991b1b;border:none;padding:5px 10px;border-radius:6px;font-weight:700;cursor:pointer;">Clear All</button>
        </div>`;
    tbl.parentNode.insertBefore(bar, tbl);
    document.getElementById('permSearchInp').oninput = function() {
        const q = this.value.toLowerCase();
        tbl.querySelectorAll('tbody tr').forEach(tr => tr.style.display = tr.innerText.toLowerCase().includes(q) ? '' : 'none');
    };
    document.getElementById('permSelAllBtn').onclick = () => tbl.querySelectorAll('tbody tr').forEach(tr => { if (tr.style.display !== 'none') tr.querySelectorAll('input[type="checkbox"]').forEach(c => c.checked = true); });
    document.getElementById('permClrAllBtn').onclick = () => {
        if (!confirm('Warning: Clearing all permissions could lock out this role. Continue?')) return;
        tbl.querySelectorAll('tbody input[type="checkbox"]').forEach(c => c.checked = false);
    };
});
</script>
</body>
</html>
