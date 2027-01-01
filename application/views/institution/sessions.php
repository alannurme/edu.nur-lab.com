<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Academic Session Settings', 'institution' => $institution)); ?>
    <style>
        .settings-grid {
            display: grid;
            grid-template-columns: 360px 1fr;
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
            padding: 24px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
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
            margin-bottom: 16px;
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
            padding: 10px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            transition: all 0.15s ease;
        }

        .form-group input:focus, 
        .form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .btn-primary {
            padding: 11px 22px;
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
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-1px);
        }

        .btn-sm-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
        }

        .btn-sm-action:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .btn-sm-active {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #2563eb;
        }

        .btn-sm-active:hover {
            background: #dbeafe;
            border-color: #93c5fd;
        }

        .btn-sm-danger {
            color: #ef4444;
            border-color: #fecaca;
            background: #fff;
        }

        .btn-sm-danger:hover {
            background: #fef2f2;
            border-color: #f87171;
            color: #b91c1c;
        }

        .badge-active {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-current {
            background: #2563eb;
            color: #ffffff;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .sessions-table {
            width: 100%;
            border-collapse: collapse;
        }

        .sessions-table th {
            text-align: left;
            padding: 12px 16px;
            font-size: 12.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            background: #f8fafc;
            border-bottom: 1.5px solid #e2e8f0;
        }

        .sessions-table td {
            padding: 14px 16px;
            font-size: 13.5px;
            color: #1e293b;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .sessions-table tr:hover td {
            background: #f8fafc;
        }

        .active-session-banner {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            border-radius: 14px;
            padding: 22px;
            color: #ffffff;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.2);
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 16px;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-card {
            background: #ffffff;
            border-radius: 16px;
            max-width: 480px;
            width: 100%;
            padding: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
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

            <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">Academic Session / Year Settings</h2>
                    <p style="font-size: 13.5px; color: #64748b; margin-top: 2px;">Manage institute academic years, sessions, active duration, and default active session across the institute network.</p>
                </div>
                <div>
                    <span style="font-size: 12px; font-weight: 700; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; padding: 6px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-building-columns"></i> <?php echo htmlspecialchars((string)($main_inst->school_name ?? '')); ?>
                    </span>
                </div>
            </div>

            <?php 
                $current_active_session = null;
                foreach($sessions as $s) {
                    if (!empty($s->is_current)) {
                        $current_active_session = $s;
                        break;
                    }
                }
            ?>

            <div class="settings-grid">
                
                <!-- Left Column: Current Active Session & Add New Session Form -->
                <div>
                    <!-- Active Session Banner -->
                    <div class="active-session-banner">
                        <div style="font-size: 12px; font-weight: 700; opacity: 0.85; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 6px;">
                            <i class="fa-solid fa-star" style="color: #fbbf24;"></i> Current Active Session
                        </div>
                        <div style="font-size: 28px; font-weight: 900; line-height: 1.2;">
                            <?php echo $current_active_session ? htmlspecialchars((string)($current_active_session->session_name ?? '')) : 'No Session Selected'; ?>
                        </div>
                        <div style="font-size: 12.5px; opacity: 0.9; margin-top: 6px;">
                            <?php if($current_active_session && (!empty($current_active_session->start_date) || !empty($current_active_session->end_date))): ?>
                                <i class="fa-regular fa-calendar-check" style="margin-right: 4px;"></i> 
                                <?php echo htmlspecialchars($current_active_session->start_date ?: 'N/A'); ?> to <?php echo htmlspecialchars($current_active_session->end_date ?: 'N/A'); ?>
                            <?php else: ?>
                                All student admissions, classes & examinations run under this session.
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Add New Session Card -->
                    <div class="card-panel">
                        <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 16px; color: #0f172a;">
                            <i class="fa-solid fa-circle-plus" style="color: #2563eb; margin-right: 6px;"></i> Add Academic Session
                        </h3>

                        <form method="POST" action="<?php echo site_url('institution/sessions'); ?>">
                            <input type="hidden" name="action" value="add">

                            <div class="form-group">
                                <label>Session Name <span style="color: #ef4444;">*</span></label>
                                <input type="text" name="session_name" placeholder="e.g. 2026 or 2025-2026" required autocomplete="off">
                                <span style="font-size: 11.5px; color: #64748b; margin-top: 4px; display: block;">Common formats: 2026, 2026-2027, etc.</span>
                            </div>

                            <div class="form-group">
                                <label>Start Date</label>
                                <input type="date" name="start_date" value="<?php echo date('Y'); ?>-01-01">
                            </div>

                            <div class="form-group">
                                <label>End Date</label>
                                <input type="date" name="end_date" value="<?php echo date('Y'); ?>-12-31">
                            </div>

                            <div class="form-group">
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-top: 8px;">
                                    <input type="checkbox" name="is_current" value="1" style="width: 17px; height: 17px; accent-color: #2563eb; cursor: pointer;">
                                    <span style="font-size: 13px; font-weight: 700; color: #1e293b;">Set as Current Active Session</span>
                                </label>
                            </div>

                            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; margin-top: 10px;">
                                <i class="fa-solid fa-plus"></i> Save Academic Session
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Academic Sessions List -->
                <div class="card-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a;">
                                <i class="fa-solid fa-calendar-days" style="color: #2563eb; margin-right: 8px;"></i> Registered Academic Sessions
                            </h3>
                            <p style="font-size: 12.5px; color: #64748b; margin-top: 2px;">List of all configured sessions. The active session is highlighted.</p>
                        </div>
                    </div>

                    <div style="overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 12px;">
                        <table class="sessions-table">
                            <thead>
                                <tr>
                                    <th>Session Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($sessions)): ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 32px; color: #94a3b8;">
                                            <i class="fa-regular fa-folder-open" style="font-size: 32px; display: block; margin-bottom: 8px;"></i>
                                            No academic sessions configured yet.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($sessions as $session): $is_arch = !empty($session->is_archived); ?>
                                        <tr style="<?php echo !empty($session->is_current) ? 'background: #f0f7ff;' : ($is_arch ? 'background: #f8fafc; opacity: 0.88;' : ''); ?>">
                                            <td>
                                                <div style="font-weight: 800; font-size: 14.5px; color: #0f172a; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                                    <?php echo htmlspecialchars((string)($session->session_name ?? '')); ?>
                                                    <?php if(!empty($session->is_current)): ?>
                                                        <span class="badge-current"><i class="fa-solid fa-check"></i> Current</span>
                                                    <?php elseif($is_arch): ?>
                                                        <span style="background:#e2e8f0; color:#475569; padding:3px 8px; border-radius:20px; font-size:11px; font-weight:700;"><i class="fa-solid fa-lock"></i> Archived (Read-Only)</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span style="font-size: 13px; color: #475569;">
                                                    <?php echo !empty($session->start_date) ? htmlspecialchars((string)($session->start_date ?? '')) : '<span style="color:#94a3b8;">Not Set</span>'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span style="font-size: 13px; color: #475569;">
                                                    <?php echo !empty($session->end_date) ? htmlspecialchars((string)($session->end_date ?? '')) : '<span style="color:#94a3b8;">Not Set</span>'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if($session->status === 'active'): ?>
                                                    <span class="badge-active"><i class="fa-solid fa-circle" style="font-size: 6px;"></i> Active</span>
                                                <?php else: ?>
                                                    <span style="background: #f1f5f9; color: #64748b; padding: 3px 9px; border-radius: 20px; font-size: 11.5px; font-weight: 700;">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <div style="display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap; justify-content: flex-end;">
                                                    <?php if(empty($session->is_current) && empty($session->is_archived)): ?>
                                                        <form method="POST" action="<?php echo site_url('institution/sessions'); ?>" style="display: inline;">
                                                            <input type="hidden" name="action" value="set_current">
                                                            <input type="hidden" name="session_id" value="<?php echo $session->id; ?>">
                                                            <button type="submit" class="btn-sm-action btn-sm-active" title="Make this the active academic year">
                                                                <i class="fa-solid fa-star"></i> Set Current
                                                            </button>
                                                        </form>
                                                        <form method="POST" action="<?php echo site_url('institution/sessions'); ?>" style="display: inline;" onsubmit="return confirm('Archive session <?php echo htmlspecialchars((string)($session->session_name ?? '')); ?> as Read-Only?');">
                                                            <input type="hidden" name="action" value="archive_session">
                                                            <input type="hidden" name="session_id" value="<?php echo $session->id; ?>">
                                                            <button type="submit" class="btn-sm-action" title="Archive as Read-Only">
                                                                <i class="fa-solid fa-lock"></i> Archive
                                                            </button>
                                                        </form>
                                                    <?php elseif(!empty($session->is_archived)): ?>
                                                        <form method="POST" action="<?php echo site_url('institution/sessions'); ?>" style="display: inline;">
                                                            <input type="hidden" name="action" value="unarchive_session">
                                                            <input type="hidden" name="session_id" value="<?php echo $session->id; ?>">
                                                            <button type="submit" class="btn-sm-action" title="Unlock archived session">
                                                                <i class="fa-solid fa-lock-open"></i> Unarchive
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>

                                                    <?php if(empty($session->is_archived)): ?>
                                                    <button type="button" class="btn-sm-action" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($session)); ?>)" title="Edit Session">
                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                    </button>
                                                    <?php endif; ?>

                                                    <?php if(empty($session->is_current) && empty($session->is_archived)): ?>
                                                        <form method="POST" action="<?php echo site_url('institution/sessions'); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete session <?php echo htmlspecialchars((string)($session->session_name ?? '')); ?>?');">
                                                            <input type="hidden" name="action" value="delete">
                                                            <input type="hidden" name="session_id" value="<?php echo $session->id; ?>">
                                                            <button type="submit" class="btn-sm-action btn-sm-danger" title="Delete Session">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div style="margin-top: 16px; padding: 12px 16px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px; font-size: 12.5px; color: #64748b; display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-circle-info" style="color: #2563eb; font-size: 15px;"></i>
                        <span>The <strong>Current</strong> academic session will be selected by default when entering marks, enrolling students, generating fee receipts, and managing attendances.</span>
                    </div>
                </div>

            </div>

        </main>
    </div>

    <!-- Edit Academic Session Modal -->
    <div class="modal-overlay" id="editSessionModal">
        <div class="modal-card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                <h4 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0;">
                    <i class="fa-solid fa-pen-to-square" style="color: #2563eb; margin-right: 6px;"></i> Edit Academic Session
                </h4>
                <button type="button" onclick="closeEditModal()" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form method="POST" action="<?php echo site_url('institution/sessions'); ?>">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="session_id" id="edit_session_id">

                <div class="form-group">
                    <label>Session Name <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="session_name" id="edit_session_name" required>
                </div>

                <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date" id="edit_start_date">
                </div>

                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" name="end_date" id="edit_end_date">
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="edit_status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-top: 8px;">
                        <input type="checkbox" name="is_current" id="edit_is_current" value="1" style="width: 17px; height: 17px; accent-color: #2563eb; cursor: pointer;">
                        <span style="font-size: 13px; font-weight: 700; color: #1e293b;">Set as Current Active Session</span>
                    </label>
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 22px;">
                    <button type="button" onclick="closeEditModal()" class="btn-sm-action" style="padding: 10px 18px; font-size: 13px;">Cancel</button>
                    <button type="submit" class="btn-primary" style="padding: 10px 20px; font-size: 13px;">
                        <i class="fa-solid fa-floppy-disk"></i> Update Session
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(session) {
            document.getElementById('edit_session_id').value = session.id;
            document.getElementById('edit_session_name').value = session.session_name || '';
            document.getElementById('edit_start_date').value = session.start_date || '';
            document.getElementById('edit_end_date').value = session.end_date || '';
            document.getElementById('edit_status').value = session.status || 'active';
            document.getElementById('edit_is_current').checked = (parseInt(session.is_current) === 1);
            
            document.getElementById('editSessionModal').classList.add('show');
        }

        function closeEditModal() {
            document.getElementById('editSessionModal').classList.remove('show');
        }

        // Close on clicking outside modal
        window.addEventListener('click', function(e) {
            const modal = document.getElementById('editSessionModal');
            if (e.target === modal) {
                closeEditModal();
            }
        });
    </script>
<div class="modal-overlay" id="yearEndWizardModal">
    <div class="modal-card" style="max-width:520px;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; border-bottom:1px solid #f1f5f9; padding-bottom:12px;">
            <h4 style="font-size:17px; font-weight:800; color:#0f172a; margin:0;"><i class="fa-solid fa-wand-magic-sparkles" style="color:#d97706; margin-right:6px;"></i> Year-End Session Wizard</h4>
            <button type="button" onclick="document.getElementById('yearEndWizardModal').classList.remove('show')" style="background:none; border:none; font-size:18px; color:#94a3b8; cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="<?php echo site_url('institution/sessions'); ?>">
            <input type="hidden" name="action" value="year_end_wizard">
            <div class="form-group">
                <label>New Session Name <span style="color:#ef4444;">*</span></label>
                <input type="text" name="new_session_name" placeholder="e.g. 2027 or 2027-2028" required>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div class="form-group"><label>Start Date</label><input type="date" name="new_start_date"></div>
                <div class="form-group"><label>End Date</label><input type="date" name="new_end_date"></div>
            </div>
            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:12px; display:flex; flex-direction:column; gap:8px; font-size:13px; margin-bottom:16px;">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;"><input type="checkbox" name="archive_old" value="1" checked> Archive current session as <strong>Read-Only</strong></label>
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;"><input type="checkbox" name="copy_routine" value="1" checked> Copy Class Schedules / Routine to new session</label>
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;"><input type="checkbox" name="copy_fees" value="1" checked> Copy Fee Allocations to new session</label>
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;"><input type="checkbox" name="go_promotion" value="1" checked> Open Bulk Promotion Wizard right after</label>
            </div>
            <div style="font-size:11.5px; color:#059669; font-weight:600; margin-bottom:14px;"><i class="fa-solid fa-shield-halved"></i> An automatic Restore Point will be created before running this wizard.</div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('yearEndWizardModal').classList.remove('show')" class="btn-sm-action" style="padding:10px 16px;">Cancel</button>
                <button type="submit" class="btn-primary" style="background:#d97706; padding:10px 18px;"><i class="fa-solid fa-wand-magic-sparkles"></i> Run Year-End Wizard</button>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const hdr = document.querySelector('.page-header-wrap, .content-container, main');
    if (!hdr) return;
    const bar = document.createElement('div');
    bar.style.cssText = 'background:#fffbeb;border:1.5px solid #fde68a;border-radius:12px;padding:12px 16px;margin-bottom:16px;display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;font-size:12.5px;';
    bar.innerHTML = `<div style="color:#92400e;font-weight:700;"><i class="fa-solid fa-wand-magic-sparkles"></i> Year-End Transition Wizard: Create new session + archive old (Read-Only) + copy routine/fees + promote students</div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" onclick="document.getElementById('yearEndWizardModal').classList.add('show')" style="background:#d97706;color:#fff;border:none;padding:7px 14px;border-radius:8px;font-weight:700;cursor:pointer;"><i class="fa-solid fa-wand-magic-sparkles"></i> Launch Year-End Wizard</button>
            <a href="<?php echo site_url('institution/academic_promotion'); ?>" style="background:#0f172a;color:#fff;padding:7px 12px;border-radius:8px;font-weight:700;text-decoration:none;"><i class="fa-solid fa-angles-up"></i> Promotion Wizard</a>
            <a href="<?php echo site_url('institution/restore_points'); ?>" style="background:#059669;color:#fff;padding:7px 12px;border-radius:8px;font-weight:700;text-decoration:none;"><i class="fa-solid fa-shield-halved"></i> Restore Points</a>
        </div>`;
    const firstTbl = document.querySelector('table');
    if (firstTbl) firstTbl.parentNode.insertBefore(bar, firstTbl);
});
</script>
</body>
</html>
