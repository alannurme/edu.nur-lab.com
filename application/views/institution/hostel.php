<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Hostel Management - Supervision', 'institution' => $institution)); ?>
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
        .btn-top-add {
            background: linear-gradient(135deg, #f59e0b, #d97706);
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
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            transition: all 0.2s;
        }
        .btn-top-add:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }
        .btn-secondary-add {
            background: #f8fafc;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .btn-secondary-add:hover {
            background: #f1f5f9;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13.5px;
            color: #1e293b;
            outline: none;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }
        .form-control:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }
        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .custom-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 18px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }
        .custom-table td {
            padding: 16px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 13.5px;
            vertical-align: middle;
        }
        .custom-table tr:hover td {
            background: #f8fafc;
        }

        .badge-type {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-block;
        }
        .badge-boys { background: #e0f2fe; color: #0284c7; }
        .badge-girls { background: #fce7f3; color: #db2777; }
        .badge-combine { background: #fef3c7; color: #d97706; }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 12px;
            text-decoration: none;
        }
        .edit-btn { background: #fef3c7; color: #d97706; margin-right: 6px; }
        .edit-btn:hover { background: #fde68a; }
        .delete-btn { background: #fee2e2; color: #dc2626; }
        .delete-btn:hover { background: #fecaca; }

        /* Modal */
        .custom-modal-backdrop {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .custom-modal {
            background: #ffffff;
            border-radius: 20px;
            width: 100%;
            max-width: 580px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            animation: modalFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.95) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .custom-modal-header {
            padding: 20px 24px;
            background: #fafafa;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .custom-modal-title {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
        }
        .custom-modal-close {
            background: none;
            border: none;
            font-size: 20px;
            color: #94a3b8;
            cursor: pointer;
        }
        .custom-modal-close:hover { color: #0f172a; }
        .custom-modal-body {
            padding: 24px;
            max-height: 80vh;
            overflow-y: auto;
        }
        .custom-modal-footer {
            padding: 16px 24px;
            background: #fafafa;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }
        .btn-cancel {
            background: #f1f5f9;
            color: #475569;
            border: none;
            padding: 9px 18px;
            border-radius: 9px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-submit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 9px 22px;
            border-radius: 9px;
            font-weight: 700;
            cursor: pointer;
        }
    </style>
</head>
<body class="dashboard-body">
    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <!-- Main Content -->
        <main class="content-container">
                
                <!-- Alerts -->
                <?php if (!empty($success)): ?>
                    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-circle-check"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>

                <!-- Page Header -->
                <div class="page-header">
                    <div>
                        <h1 class="page-title flex items-center gap-3">
                            <span style="display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 10px; background: #fff7ed; border: 1px solid #fed7aa;">
                                <i class="fa-solid fa-shop" style="color: #f59e0b;"></i>
                            </span>
                            Hostel Management
                        </h1>
                        <p class="page-subtitle">Manage campus halls, residences, room allocation and wardens for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong></p>
                    </div>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button type="button" class="btn-secondary-add" onclick="openAddRoomModal()">
                            <i class="fa-solid fa-bed"></i> Add Room
                        </button>
                        <button type="button" class="btn-top-add" onclick="openAddHostelModal()">
                            <i class="fa-solid fa-plus"></i> Add Hostel
                        </button>
                    </div>
                </div>

                <!-- Hostels Directory Table -->
                <div class="card-panel" style="padding: 0; overflow: hidden; margin-bottom: 30px;">
                    <div style="padding: 18px 24px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0;">Hostel Halls & Dormitories</h3>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Hostel Name</th>
                                    <th>Type</th>
                                    <th>Address / Wing</th>
                                    <th>Capacity</th>
                                    <th>Warden</th>
                                    <th>Rooms</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($hostels)): ?>
                                    <tr>
                                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                                            <i class="fa-solid fa-hotel" style="font-size: 32px; margin-bottom: 10px; display: block;"></i>
                                            No hostel halls registered yet. Click <strong>+ Add Hostel</strong> to register.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($hostels as $idx => $h): ?>
                                        <tr>
                                            <td style="font-weight: 700; color: #94a3b8;"><?php echo $idx + 1; ?></td>
                                            <td>
                                                <div style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars((string)($h->hostel_name ?? '')); ?></div>
                                                <div style="font-size: 12px; color: #64748b;"><?php echo htmlspecialchars($h->description ?? ''); ?></div>
                                            </td>
                                            <td>
                                                <?php 
                                                $tp = $h->type;
                                                $b_cls = 'badge-combine';
                                                if ($tp === 'Boys') $b_cls = 'badge-boys';
                                                elseif ($tp === 'Girls') $b_cls = 'badge-girls';
                                                ?>
                                                <span class="badge-type <?php echo $b_cls; ?>">
                                                    <?php echo htmlspecialchars($tp); ?>
                                                </span>
                                            </td>
                                            <td style="font-size: 13px; color: #475569;">
                                                <?php echo htmlspecialchars($h->address ?? 'Main Campus Wing'); ?>
                                            </td>
                                            <td>
                                                <span style="font-weight: 700; color: #0f172a;"><?php echo $h->intake; ?> Students</span>
                                            </td>
                                            <td>
                                                <div style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars($h->warden_name ?? 'Assigned Staff'); ?></div>
                                                <div style="font-size: 12px; color: #64748b;"><?php echo htmlspecialchars($h->warden_contact ?? ''); ?></div>
                                            </td>
                                            <td>
                                                <span style="font-weight: 700; color: #0284c7; background: #e0f2fe; padding: 4px 10px; border-radius: 8px; font-size: 12px;">
                                                    <?php echo $h->total_rooms ?? 0; ?> Rooms
                                                </span>
                                            </td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <button type="button" class="action-btn edit-btn" onclick='openEditHostelModal(<?php echo json_encode($h, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form method="POST" action="<?php echo site_url('institution/hostel'); ?>" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this hostel?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $h->id; ?>">
                                                    <button type="submit" class="action-btn delete-btn">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Hostel Rooms Section Table -->
                <div class="card-panel" style="padding: 0; overflow: hidden;">
                    <div style="padding: 18px 24px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0;">Room Inventory & Beds</h3>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Room No</th>
                                    <th>Hostel Hall</th>
                                    <th>Room Category</th>
                                    <th>Number of Beds</th>
                                    <th>Cost Per Bed</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($rooms)): ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                                            <i class="fa-solid fa-bed" style="font-size: 32px; margin-bottom: 10px; display: block;"></i>
                                            No rooms added yet. Click <strong>+ Add Room</strong> to allocate beds.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($rooms as $idx => $r): ?>
                                        <tr>
                                            <td style="font-weight: 700; color: #94a3b8;"><?php echo $idx + 1; ?></td>
                                            <td>
                                                <div style="font-weight: 800; color: #0f172a; font-size: 14px;">Room <?php echo htmlspecialchars((string)($r->room_no ?? '')); ?></div>
                                            </td>
                                            <td style="font-weight: 600; color: #1e293b;">
                                                <?php echo htmlspecialchars($r->hostel_name ?? 'Hostel #' . $r->hostel_id); ?>
                                            </td>
                                            <td>
                                                <span style="font-weight: 600; color: #475569;"><?php echo htmlspecialchars((string)($r->room_type ?? '')); ?></span>
                                            </td>
                                            <td>
                                                <span style="font-weight: 700; color: #0284c7; background: #e0f2fe; padding: 4px 10px; border-radius: 8px; font-size: 12px;">
                                                    <?php echo $r->num_of_bed; ?> Beds
                                                </span>
                                            </td>
                                            <td>
                                                <div style="font-weight: 800; color: #0f172a;">
                                                    BDT <?php echo number_format(floatval($r->cost_per_bed ?? 0), 2); ?> <span style="font-size: 11.5px; font-weight: 500; color: #64748b;">/month</span>
                                                </div>
                                            </td>
                                            <td style="text-align: right;">
                                                <form method="POST" action="<?php echo site_url('institution/hostel'); ?>" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this room?');">
                                                    <input type="hidden" name="action" value="delete_room">
                                                    <input type="hidden" name="id" value="<?php echo $r->id; ?>">
                                                    <button type="submit" class="action-btn delete-btn">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <!-- Hostel Modal -->
    <div id="hostelModalBackdrop" class="custom-modal-backdrop">
        <div class="custom-modal">
            <div class="custom-modal-header">
                <h3 class="custom-modal-title" id="hostelModalTitle">Add Hostel</h3>
                <button type="button" class="custom-modal-close" onclick="closeModal('hostelModalBackdrop')">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/hostel'); ?>">
                <input type="hidden" name="action" id="hostelAction" value="add">
                <input type="hidden" name="id" id="hostelId" value="">

                <div class="custom-modal-body">
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Hostel Name *</label>
                        <input type="text" name="hostel_name" id="hName" class="form-control" required placeholder="e.g. Sunrise Boys Hall">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Hostel Type *</label>
                            <select name="type" id="hType" class="form-control" required>
                                <option value="Boys">Boys</option>
                                <option value="Girls">Girls</option>
                                <option value="Combine">Combine</option>
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Intake Capacity</label>
                            <input type="number" name="intake" id="hIntake" class="form-control" value="100">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Warden Name</label>
                            <input type="text" name="warden_name" id="hWardenName" class="form-control" placeholder="Warden full name">
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Warden Contact</label>
                            <input type="text" name="warden_contact" id="hWardenContact" class="form-control" placeholder="+880 17...">
                        </div>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Address / Wing Location</label>
                        <input type="text" name="address" id="hAddress" class="form-control" placeholder="e.g. North Wing, Campus 2">
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Description / Rules</label>
                        <textarea name="description" id="hDesc" rows="3" class="form-control" placeholder="Facilities or guidelines..."></textarea>
                    </div>
                </div>

                <div class="custom-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('hostelModalBackdrop')">Cancel</button>
                    <button type="submit" class="btn-submit">Save Hostel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Room Modal -->
    <div id="roomModalBackdrop" class="custom-modal-backdrop">
        <div class="custom-modal">
            <div class="custom-modal-header">
                <h3 class="custom-modal-title">Add Hostel Room</h3>
                <button type="button" class="custom-modal-close" onclick="closeModal('roomModalBackdrop')">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/hostel'); ?>">
                <input type="hidden" name="action" value="add_room">

                <div class="custom-modal-body">
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Select Hostel *</label>
                        <select name="hostel_id" class="form-control" required>
                            <?php foreach ($hostels as $h): ?>
                                <option value="<?php echo $h->id; ?>"><?php echo htmlspecialchars((string)($h->hostel_name ?? '')); ?> (<?php echo $h->type; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Room No *</label>
                            <input type="text" name="room_no" class="form-control" required placeholder="e.g. 101">
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Room Type</label>
                            <input type="text" name="room_type" class="form-control" placeholder="e.g. Shared Quad, Double AC" value="Standard Shared">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Number of Beds</label>
                            <input type="number" name="num_of_bed" class="form-control" value="4" required>
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Cost Per Bed (BDT)</label>
                            <input type="number" step="0.5" name="cost_per_bed" class="form-control" value="2500.00" required>
                        </div>
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Description</label>
                        <input type="text" name="description" class="form-control" placeholder="e.g. Attached washroom, study desks">
                    </div>
                </div>

                <div class="custom-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('roomModalBackdrop')">Cancel</button>
                    <button type="submit" class="btn-submit">Save Room</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddHostelModal() {
            document.getElementById('hostelModalTitle').textContent = 'Add Hostel';
            document.getElementById('hostelAction').value = 'add';
            document.getElementById('hostelId').value = '';
            document.getElementById('hName').value = '';
            document.getElementById('hType').value = 'Boys';
            document.getElementById('hIntake').value = '100';
            document.getElementById('hWardenName').value = '';
            document.getElementById('hWardenContact').value = '';
            document.getElementById('hAddress').value = '';
            document.getElementById('hDesc').value = '';
            document.getElementById('hostelModalBackdrop').style.display = 'flex';
        }

        function openEditHostelModal(h) {
            document.getElementById('hostelModalTitle').textContent = 'Edit Hostel';
            document.getElementById('hostelAction').value = 'edit';
            document.getElementById('hostelId').value = h.id;
            document.getElementById('hName').value = h.hostel_name || '';
            document.getElementById('hType').value = h.type || 'Boys';
            document.getElementById('hIntake').value = h.intake || '100';
            document.getElementById('hWardenName').value = h.warden_name || '';
            document.getElementById('hWardenContact').value = h.warden_contact || '';
            document.getElementById('hAddress').value = h.address || '';
            document.getElementById('hDesc').value = h.description || '';
            document.getElementById('hostelModalBackdrop').style.display = 'flex';
        }

        function openAddRoomModal() {
            document.getElementById('roomModalBackdrop').style.display = 'flex';
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        window.onclick = function(e) {
            if (e.target.classList.contains('custom-modal-backdrop')) {
                e.target.style.display = 'none';
            }
        };
    </script>
</body>
</html>
