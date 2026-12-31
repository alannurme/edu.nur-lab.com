<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Transport Management - Supervision', 'institution' => $institution)); ?>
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
            max-width: 600px;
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
                                <i class="fa-solid fa-bus" style="color: #f59e0b;"></i>
                            </span>
                            Transport Management
                        </h1>
                        <p class="page-subtitle">Manage bus fleet, transit routes, driver allocations and fares for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong></p>
                    </div>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button type="button" class="btn-secondary-add" onclick="openAddRouteModal()">
                            <i class="fa-solid fa-route"></i> Add Route
                        </button>
                        <button type="button" class="btn-top-add" onclick="openAddVehicleModal()">
                            <i class="fa-solid fa-plus"></i> Add Vehicle
                        </button>
                    </div>
                </div>

                <!-- Vehicles Table -->
                <div class="card-panel" style="padding: 0; overflow: hidden; margin-bottom: 30px;">
                    <div style="padding: 18px 24px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0;">Transport Fleet & Vehicles</h3>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Vehicle No</th>
                                    <th>Model & Year</th>
                                    <th>Assigned Route</th>
                                    <th>Driver Details</th>
                                    <th>Capacity</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($vehicles)): ?>
                                    <tr>
                                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                                            <i class="fa-solid fa-van-shuttle" style="font-size: 32px; margin-bottom: 10px; display: block;"></i>
                                            No transport vehicles registered yet. Click <strong>+ Add Vehicle</strong>.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($vehicles as $idx => $v): ?>
                                        <tr>
                                            <td style="font-weight: 700; color: #94a3b8;"><?php echo $idx + 1; ?></td>
                                            <td>
                                                <div style="font-weight: 800; color: #0f172a; font-size: 13.5px;"><?php echo htmlspecialchars((string)($v->vehicle_no ?? '')); ?></div>
                                                <div style="font-size: 11.5px; color: #64748b;">Reg: <?php echo htmlspecialchars($v->registration_no ?? 'N/A'); ?></div>
                                            </td>
                                            <td>
                                                <div style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars((string)($v->vehicle_model ?? '')); ?></div>
                                                <div style="font-size: 12px; color: #64748b;">Made: <?php echo htmlspecialchars((string)($v->year_made ?? '')); ?></div>
                                            </td>
                                            <td>
                                                <span style="display: inline-flex; align-items: center; gap: 6px; font-weight: 700; color: #0284c7; background: #e0f2fe; padding: 4px 10px; border-radius: 8px; font-size: 12px;">
                                                    <i class="fa-solid fa-diamond-turn-right" style="font-size: 11px;"></i>
                                                    <?php echo htmlspecialchars($v->route_title ?? 'Unassigned'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars((string)($v->driver_name ?? '')); ?></div>
                                                <div style="font-size: 12px; color: #64748b;"><?php echo htmlspecialchars($v->driver_contact ?? ''); ?></div>
                                            </td>
                                            <td>
                                                <span style="font-weight: 700; color: #0f172a;"><?php echo $v->seating_capacity; ?> Seats</span>
                                            </td>
                                            <td>
                                                <span style="font-weight: 700; color: #15803d; background: #dcfce7; padding: 4px 10px; border-radius: 20px; font-size: 11.5px;">
                                                    <?php echo ucfirst((string)($v->status ?? '')); ?>
                                                </span>
                                            </td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <button type="button" class="action-btn edit-btn" onclick='openEditVehicleModal(<?php echo json_encode($v, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form method="POST" action="<?php echo site_url('institution/transport'); ?>" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this vehicle?');">
                                                    <input type="hidden" name="action" value="delete_vehicle">
                                                    <input type="hidden" name="id" value="<?php echo $v->id; ?>">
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

                <!-- Routes Table -->
                <div class="card-panel" style="padding: 0; overflow: hidden;">
                    <div style="padding: 18px 24px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0;">Transit Routes & Fare Structure</h3>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Route Title</th>
                                    <th>Start Point</th>
                                    <th>End Point</th>
                                    <th>Monthly Fare</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($routes)): ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                                            <i class="fa-solid fa-route" style="font-size: 32px; margin-bottom: 10px; display: block;"></i>
                                            No transport routes registered. Click <strong>+ Add Route</strong>.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($routes as $idx => $rt): ?>
                                        <tr>
                                            <td style="font-weight: 700; color: #94a3b8;"><?php echo $idx + 1; ?></td>
                                            <td>
                                                <div style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars((string)($rt->route_title ?? '')); ?></div>
                                                <div style="font-size: 12px; color: #64748b;"><?php echo htmlspecialchars($rt->description ?? ''); ?></div>
                                            </td>
                                            <td style="font-weight: 600; color: #334155;">
                                                <?php echo htmlspecialchars($rt->start_point ?? 'Starting Stop'); ?>
                                            </td>
                                            <td style="font-weight: 600; color: #334155;">
                                                <?php echo htmlspecialchars($rt->end_point ?? 'Destination'); ?>
                                            </td>
                                            <td>
                                                <div style="font-weight: 800; color: #0f172a;">
                                                    BDT <?php echo number_format(floatval($rt->fare ?? 0), 2); ?> <span style="font-size: 11.5px; font-weight: 500; color: #64748b;">/month</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span style="font-weight: 700; color: #15803d; background: #dcfce7; padding: 4px 10px; border-radius: 20px; font-size: 11.5px;">
                                                    <?php echo ucfirst((string)($rt->status ?? '')); ?>
                                                </span>
                                            </td>
                                            <td style="text-align: right;">
                                                <form method="POST" action="<?php echo site_url('institution/transport'); ?>" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this route?');">
                                                    <input type="hidden" name="action" value="delete_route">
                                                    <input type="hidden" name="id" value="<?php echo $rt->id; ?>">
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

    <!-- Vehicle Modal -->
    <div id="vehicleModalBackdrop" class="custom-modal-backdrop">
        <div class="custom-modal">
            <div class="custom-modal-header">
                <h3 class="custom-modal-title" id="vehicleModalTitle">Add Vehicle</h3>
                <button type="button" class="custom-modal-close" onclick="closeModal('vehicleModalBackdrop')">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/transport'); ?>">
                <input type="hidden" name="action" id="vehicleAction" value="add_vehicle">
                <input type="hidden" name="id" id="vehicleId" value="">

                <div class="custom-modal-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Vehicle Number *</label>
                            <input type="text" name="vehicle_no" id="vNo" class="form-control" required placeholder="e.g. DHAKA-METRO-CHA-11-2045">
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Vehicle Model *</label>
                            <input type="text" name="vehicle_model" id="vModel" class="form-control" required placeholder="e.g. Hino H-102 Cruiser">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Year Made</label>
                            <input type="text" name="year_made" id="vYear" class="form-control" value="2023">
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Registration No</label>
                            <input type="text" name="registration_no" id="vReg" class="form-control" placeholder="REG-88204">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Driver Name *</label>
                            <input type="text" name="driver_name" id="vDriverName" class="form-control" required placeholder="e.g. Abdul Karim">
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Driver Contact</label>
                            <input type="text" name="driver_contact" id="vDriverContact" class="form-control" placeholder="+880 19...">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Seating Capacity</label>
                            <input type="number" name="seating_capacity" id="vCapacity" class="form-control" value="36">
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Assign Route</label>
                            <select name="route_id" id="vRouteId" class="form-control">
                                <option value="">-- No Route Assigned --</option>
                                <?php foreach ($routes as $rt): ?>
                                    <option value="<?php echo $rt->id; ?>"><?php echo htmlspecialchars((string)($rt->route_title ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Driver License No</label>
                        <input type="text" name="driver_license" id="vLicense" class="form-control" placeholder="LIC-554432">
                    </div>
                </div>

                <div class="custom-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('vehicleModalBackdrop')">Cancel</button>
                    <button type="submit" class="btn-submit">Save Vehicle</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Route Modal -->
    <div id="routeModalBackdrop" class="custom-modal-backdrop">
        <div class="custom-modal">
            <div class="custom-modal-header">
                <h3 class="custom-modal-title">Add Transport Route</h3>
                <button type="button" class="custom-modal-close" onclick="closeModal('routeModalBackdrop')">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/transport'); ?>">
                <input type="hidden" name="action" value="add_route">

                <div class="custom-modal-body">
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Route Title *</label>
                        <input type="text" name="route_title" class="form-control" required placeholder="e.g. Route A: Mirpur to Campus">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Starting Point</label>
                            <input type="text" name="start_point" class="form-control" placeholder="e.g. Mirpur 10 Circle">
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Ending Point</label>
                            <input type="text" name="end_point" class="form-control" placeholder="e.g. Main Gate">
                        </div>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Monthly Fare (BDT) *</label>
                        <input type="number" step="0.5" name="fare" class="form-control" value="1500.00" required>
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Route Description</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="Intermediate stoppage points or timing notes..."></textarea>
                    </div>
                </div>

                <div class="custom-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('routeModalBackdrop')">Cancel</button>
                    <button type="submit" class="btn-submit">Save Route</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddVehicleModal() {
            document.getElementById('vehicleModalTitle').textContent = 'Add Vehicle';
            document.getElementById('vehicleAction').value = 'add_vehicle';
            document.getElementById('vehicleId').value = '';
            document.getElementById('vNo').value = '';
            document.getElementById('vModel').value = '';
            document.getElementById('vYear').value = '2023';
            document.getElementById('vReg').value = '';
            document.getElementById('vDriverName').value = '';
            document.getElementById('vDriverContact').value = '';
            document.getElementById('vCapacity').value = '36';
            document.getElementById('vRouteId').value = '';
            document.getElementById('vLicense').value = '';
            document.getElementById('vehicleModalBackdrop').style.display = 'flex';
        }

        function openEditVehicleModal(v) {
            document.getElementById('vehicleModalTitle').textContent = 'Edit Vehicle';
            document.getElementById('vehicleAction').value = 'edit_vehicle';
            document.getElementById('vehicleId').value = v.id;
            document.getElementById('vNo').value = v.vehicle_no || '';
            document.getElementById('vModel').value = v.vehicle_model || '';
            document.getElementById('vYear').value = v.year_made || '2023';
            document.getElementById('vReg').value = v.registration_no || '';
            document.getElementById('vDriverName').value = v.driver_name || '';
            document.getElementById('vDriverContact').value = v.driver_contact || '';
            document.getElementById('vCapacity').value = v.seating_capacity || '36';
            if (v.route_id) document.getElementById('vRouteId').value = v.route_id;
            document.getElementById('vLicense').value = v.driver_license || '';
            document.getElementById('vehicleModalBackdrop').style.display = 'flex';
        }

        function openAddRouteModal() {
            document.getElementById('routeModalBackdrop').style.display = 'flex';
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
