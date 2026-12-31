<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Attendance Types', 'institution' => $institution)); ?>
    <style>
        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 960px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }
        }

        .card-panel {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 26px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            margin-bottom: 24px;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
        }

        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            transition: all 0.15s ease;
            box-sizing: border-box;
        }

        .form-group input:focus, 
        .form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .input-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
            line-height: 1.4;
        }

        .btn-primary {
            padding: 12px 24px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
        }

        .btn-primary:hover {
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
            transform: translateY(-1px);
        }

        /* Table */
        .custom-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .custom-table th {
            padding: 14px 18px;
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .custom-table td {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: #1e293b;
            vertical-align: middle;
        }

        .custom-table tr:hover td {
            background: #fafbfc;
        }

        .color-badge {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            display: inline-block;
            vertical-align: middle;
            border: 1px solid rgba(0,0,0,0.1);
        }

        .code-pill {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        .action-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 13px;
            transition: all 0.15s;
        }

        .action-btn.edit {
            color: #2563eb;
            background: #eff6ff;
        }

        .action-btn.edit:hover {
            background: #dbeafe;
        }

        .action-btn.delete {
            color: #ef4444;
            background: #fef2f2;
        }

        .action-btn.delete:hover {
            background: #fee2e2;
        }

        /* Modal */
        .custom-modal-backdrop {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            z-index: 1050;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .custom-modal {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .custom-modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .custom-modal-title {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }

        .custom-modal-close {
            background: none;
            border: none;
            font-size: 20px;
            color: #94a3b8;
            cursor: pointer;
        }

        .custom-modal-body {
            padding: 24px;
        }

        .custom-modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            background: #f8fafc;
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

            <!-- Page Title -->
            <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-clipboard-user" style="color: #2563eb;"></i> Attendance Types Setting
                    </h2>
                    <p style="font-size: 13.5px; color: #64748b; margin-top: 2px;">Manage attendance status types (Present, Absent, Late, Half Day, Leave), custom short codes, point values, and UI badge colors.</p>
                </div>
                <div>
                    <span style="font-size: 12px; font-weight: 700; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; padding: 6px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-building-columns"></i> <?php echo htmlspecialchars((string)($main_inst->school_name ?? '')); ?>
                    </span>
                </div>
            </div>

            <div class="settings-grid">
                <!-- Left Column: Add New Type Form -->
                <div class="card-panel">
                    <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 18px; color: #0f172a;">
                        <i class="fa-solid fa-plus-circle" style="color: #2563eb; margin-right: 8px;"></i> Add Attendance Type
                    </h3>

                    <form method="POST" action="<?php echo site_url('institution/attendance_types'); ?>">
                        <input type="hidden" name="action" value="add">

                        <div class="form-group">
                            <label>Type Name *</label>
                            <input type="text" name="type_name" required placeholder="e.g. Present, Late, Medical Leave">
                        </div>

                        <div class="form-group">
                            <label>Short Code *</label>
                            <input type="text" name="type_code" required maxlength="10" placeholder="e.g. P, L, A, ML">
                            <div class="input-hint">Used on compact roll register sheets and SMS notices.</div>
                        </div>

                        <div class="form-group">
                            <label>Category *</label>
                            <select name="type_category" required>
                                <option value="present">Present (Full Day)</option>
                                <option value="late">Late Arrival</option>
                                <option value="half_day">Half Day / Early Departure</option>
                                <option value="leave">Approved Leave / Excuse</option>
                                <option value="absent">Absent / Unexcused</option>
                                <option value="holiday">Holiday / Off Day</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Badge Color *</label>
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <input type="color" name="color_code" value="#10b981" style="width: 50px; height: 42px; padding: 2px; cursor: pointer; border-radius: 8px;">
                                <span style="font-size: 13px; color: #64748b;">Select marker color</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Attendance Weight / Points (0.00 to 1.00) *</label>
                            <input type="number" step="0.05" min="0" max="1" name="points_value" value="1.00" required>
                            <div class="input-hint">1.00 = 100% Present, 0.50 = Half day, 0.00 = Absent.</div>
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                            <i class="fa-solid fa-plus"></i> Save Attendance Type
                        </button>
                    </form>
                </div>

                <!-- Right Column: Types Table List -->
                <div class="card-panel" style="padding: 0; overflow: hidden;">
                    <div style="padding: 18px 24px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between;">
                        <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;">
                            <i class="fa-solid fa-list-check" style="color: #2563eb; margin-right: 8px;"></i> Configured Attendance Types
                        </h3>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">Color</th>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Points</th>
                                    <th>Default</th>
                                    <th style="text-align: right; width: 100px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($types)): ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                                            No attendance types configured.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($types as $t): ?>
                                        <tr>
                                            <td>
                                                <span class="color-badge" style="background: <?php echo htmlspecialchars((string)($t->color_code ?? '')); ?>;"></span>
                                            </td>
                                            <td>
                                                <span class="code-pill" style="background: <?php echo htmlspecialchars((string)($t->color_code ?? '')); ?>15; color: <?php echo htmlspecialchars((string)($t->color_code ?? '')); ?>; border: 1px solid <?php echo htmlspecialchars((string)($t->color_code ?? '')); ?>40;">
                                                    <?php echo htmlspecialchars((string)($t->type_code ?? '')); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <strong style="color: #0f172a;"><?php echo htmlspecialchars((string)($t->type_name ?? '')); ?></strong>
                                            </td>
                                            <td>
                                                <span style="text-transform: capitalize; font-size: 12.5px; color: #475569; font-weight: 600;">
                                                    <?php echo str_replace('_', ' ', htmlspecialchars((string)($t->type_category ?? ''))); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <strong><?php echo number_format(floatval($t->points_value ?? 0), 2); ?></strong>
                                            </td>
                                            <td>
                                                <?php if(!empty($t->is_default)): ?>
                                                    <span style="font-size: 11.5px; font-weight: 700; color: #166534; background: #dcfce7; padding: 3px 8px; border-radius: 6px;">
                                                        <i class="fa-solid fa-star"></i> Default
                                                    </span>
                                                <?php else: ?>
                                                    <form method="POST" action="<?php echo site_url('institution/attendance_types'); ?>" style="display:inline;">
                                                        <input type="hidden" name="action" value="set_default">
                                                        <input type="hidden" name="id" value="<?php echo $t->id; ?>">
                                                        <button type="submit" style="background: none; border: 1px dashed #cbd5e1; padding: 2px 8px; border-radius: 6px; font-size: 11.5px; color: #64748b; cursor: pointer;">
                                                            Set Default
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <button type="button" class="action-btn edit" title="Edit" onclick='openEditTypeModal(<?php echo json_encode($t, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pencil"></i>
                                                </button>
                                                <?php if(empty($t->is_default)): ?>
                                                    <form method="POST" action="<?php echo site_url('institution/attendance_types'); ?>" style="display:inline;" onsubmit='return confirm(<?php echo htmlspecialchars(json_encode("Remove attendance type " . ($t->type_name ?? '') . "?"), ENT_QUOTES, "UTF-8"); ?>);'>
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $t->id; ?>">
                                                        <button type="submit" class="action-btn delete" title="Delete">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- Edit Attendance Type Modal -->
    <div class="custom-modal-backdrop" id="editModal">
        <div class="custom-modal">
            <form method="POST" action="<?php echo site_url('institution/attendance_types'); ?>">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="editId" value="">

                <div class="custom-modal-header">
                    <h3 class="custom-modal-title">Edit Attendance Type</h3>
                    <button type="button" class="custom-modal-close" onclick="closeEditModal()">&times;</button>
                </div>

                <div class="custom-modal-body">
                    <div class="form-group">
                        <label>Type Name *</label>
                        <input type="text" name="type_name" id="editName" required>
                    </div>

                    <div class="form-group">
                        <label>Short Code *</label>
                        <input type="text" name="type_code" id="editCode" required maxlength="10">
                    </div>

                    <div class="form-group">
                        <label>Category *</label>
                        <select name="type_category" id="editCategory" required>
                            <option value="present">Present (Full Day)</option>
                            <option value="late">Late Arrival</option>
                            <option value="half_day">Half Day / Early Departure</option>
                            <option value="leave">Approved Leave / Excuse</option>
                            <option value="absent">Absent / Unexcused</option>
                            <option value="holiday">Holiday / Off Day</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Badge Color *</label>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <input type="color" name="color_code" id="editColor" style="width: 50px; height: 42px; padding: 2px; cursor: pointer; border-radius: 8px;">
                            <span style="font-size: 13px; color: #64748b;">Color marker</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Attendance Weight / Points (0.00 to 1.00) *</label>
                        <input type="number" step="0.05" min="0" max="1" name="points_value" id="editPoints" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Status</label>
                        <select name="status" id="editStatus">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="custom-modal-footer">
                    <button type="button" class="action-btn" style="background:#e2e8f0; color:#334155; padding: 9px 16px;" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="btn-primary" style="padding: 9px 18px;">Update Type</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditTypeModal(data) {
            document.getElementById('editId').value = data.id;
            document.getElementById('editName').value = data.type_name;
            document.getElementById('editCode').value = data.type_code;
            document.getElementById('editCategory').value = data.type_category;
            document.getElementById('editColor').value = data.color_code || '#10b981';
            document.getElementById('editPoints').value = data.points_value || '1.00';
            document.getElementById('editStatus').value = data.status || 'active';
            document.getElementById('editModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target === modal) {
                closeEditModal();
            }
        };
    </script>
</body>
</html>
