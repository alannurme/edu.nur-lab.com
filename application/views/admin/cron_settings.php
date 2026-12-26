<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Master Cron & Job Settings')); ?>
    <style>
        .cron-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 16px;
            padding: 24px 32px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.1);
        }

        .cron-banner-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .cron-banner-title {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .cron-banner-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .cron-banner-text h2 {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 2px;
        }

        .cron-banner-text p {
            font-size: 13px;
            color: #94a3b8;
        }

        .cron-cmd-box {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            font-family: monospace;
            font-size: 13px;
            color: #38bdf8;
            word-break: break-all;
        }

        .btn-copy-cmd {
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-copy-cmd:hover {
            background: #1d4ed8;
        }

        .table-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            overflow: hidden;
            margin-bottom: 28px;
        }

        .table-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
        }

        .table-card-header h3 {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background-color: #f8fafc;
            padding: 14px 20px;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 16px 20px;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        tr:hover td {
            background-color: #f8fafc;
        }

        .badge-active {
            background-color: #dcfce7;
            color: #15803d;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .badge-inactive {
            background-color: #f1f5f9;
            color: #64748b;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .badge-success {
            background-color: #ecfdf5;
            color: #047857;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .badge-failed {
            background-color: #fef2f2;
            color: #b91c1c;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-action:hover {
            border-color: #2563eb;
            color: #2563eb;
            background: #eff6ff;
        }

        .btn-action.run-now {
            background: #059669;
            color: #ffffff;
            border-color: #059669;
        }

        .btn-action.run-now:hover {
            background: #047857;
        }

        .btn-action.delete {
            color: #dc2626;
            border-color: #fca5a5;
        }

        .btn-action.delete:hover {
            background: #fef2f2;
            border-color: #dc2626;
        }

        /* Modal Overlay */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
            backdrop-filter: blur(4px);
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            background: #ffffff;
            width: 100%;
            max-width: 520px;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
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
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
        }

        .form-group input:focus, .form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px; border-radius: 10px; font-size: 13px; font-weight: 700; margin-bottom: 24px; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 14px; border-radius: 10px; font-size: 13px; font-weight: 700; margin-bottom: 24px; }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <?php $this->load->view('admin/includes/sidebar'); ?>

    <div class="main-wrapper">
        <!-- Header Bar -->
        <?php $this->load->view('admin/includes/header'); ?>

        <main class="content-container">
            
            <?php if($this->session->flashdata('success')): ?>
                <div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($this->session->flashdata('success')); ?></div>
            <?php endif; ?>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert-error"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($this->session->flashdata('error')); ?></div>
            <?php endif; ?>

            <?php if(!empty($success)): ?>
                <div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if(!empty($error)): ?>
                <div class="alert-error"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <!-- Master Cron Banner -->
            <div class="cron-banner">
                <div class="cron-banner-header">
                    <div class="cron-banner-title">
                        <div class="cron-banner-icon">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div class="cron-banner-text">
                            <h2>Master Cron Job Runner Engine</h2>
                            <p>Configure a single server Cron Job in cPanel or VPS. It executes all linked sub-cron tasks automatically.</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <a href="<?php echo site_url('cron/master'); ?>" target="_blank" class="btn-copy-cmd" style="background: #059669;" title="Trigger Master Cron Manually in Browser">
                            <i class="fa-solid fa-play"></i> Run Master Cron Now
                        </a>
                        <button type="button" class="btn-copy-cmd" onclick="openAddJobModal()">
                            <i class="fa-solid fa-plus"></i> Add New Cron Task
                        </button>
                    </div>
                </div>

                <!-- Server Crontab Command Box -->
                <div class="cron-cmd-box">
                    <span><i class="fa-solid fa-terminal"></i> <span id="cronCmdText"><?php echo htmlspecialchars($master_cli_cmd); ?></span></span>
                    <button type="button" class="btn-copy-cmd" onclick="copyCronCmd()">
                        <i class="fa-solid fa-copy"></i> Copy Command
                    </button>
                </div>
            </div>

            <!-- Active Sub-Cron Tasks Table -->
            <div class="table-card">
                <div class="table-card-header">
                    <h3><i class="fa-solid fa-list-check" style="color: #2563eb;"></i> Linked Sub-Cron Tasks</h3>
                    <span style="font-size: 12px; color: #64748b; font-weight: 600;">Total Active Tasks: <?php echo count($jobs); ?></span>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Task Title</th>
                            <th>Frequency</th>
                            <th>Target Type</th>
                            <th>Target / Method</th>
                            <th>Last Run</th>
                            <th>Next Run</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($jobs)): ?>
                            <?php foreach($jobs as $j): ?>
                                <tr>
                                    <td style="font-weight: 800; color: #0f172a;">
                                        <?php echo htmlspecialchars((string)($j->title ?? '')); ?>
                                        <?php if($j->is_system): ?>
                                            <span style="font-size: 10px; background: #e0f2fe; color: #0369a1; padding: 2px 6px; border-radius: 4px; font-weight: 700; margin-left: 6px;">System</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span style="font-size: 11px; font-weight: 700; background: #f1f5f9; padding: 4px 8px; border-radius: 6px; color: #475569;">
                                            <?php echo ucwords(str_replace('_', ' ', $j->frequency)); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: <?php echo ($j->target_type === 'url') ? '#9333ea' : '#2563eb'; ?>;">
                                            <i class="fa-solid <?php echo ($j->target_type === 'url') ? 'fa-globe' : 'fa-code'; ?>"></i> <?php echo htmlspecialchars((string)($j->target_type ?? '')); ?>
                                        </span>
                                    </td>
                                    <td style="font-family: monospace; font-size: 12px; color: #475569; max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <?php echo htmlspecialchars((string)($j->target_value ?? '')); ?>
                                    </td>
                                    <td style="font-size: 12px; color: #64748b;">
                                        <?php echo !empty($j->last_run) ? date('M d, H:i:s', strtotime($j->last_run)) : 'Never'; ?>
                                    </td>
                                    <td style="font-size: 12px; color: #64748b;">
                                        <?php echo !empty($j->next_run) ? date('M d, H:i:s', strtotime($j->next_run)) : 'Pending'; ?>
                                    </td>
                                    <td>
                                        <span class="<?php echo ($j->status === 'active') ? 'badge-active' : 'badge-inactive'; ?>">
                                            <?php echo strtoupper((string)($j->status ?? '')); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                                            <a href="<?php echo site_url('cron/run_now/' . $j->id); ?>" class="btn-action run-now" title="Run Task Manually Right Now">
                                                <i class="fa-solid fa-play"></i> Run Now
                                            </a>

                                            <form method="POST" action="<?php echo site_url('admin/cron_settings'); ?>" style="display: inline;">
                                                <input type="hidden" name="action" value="toggle_status">
                                                <input type="hidden" name="id" value="<?php echo $j->id; ?>">
                                                <button type="submit" class="btn-action" title="Toggle Status">
                                                    <?php echo ($j->status === 'active') ? 'Disable' : 'Enable'; ?>
                                                </button>
                                            </form>

                                            <button type="button" class="btn-action edit-btn"
                                                data-id="<?php echo $j->id; ?>"
                                                data-title="<?php echo htmlspecialchars((string)($j->title ?? '')); ?>"
                                                data-frequency="<?php echo htmlspecialchars((string)($j->frequency ?? '')); ?>"
                                                data-type="<?php echo htmlspecialchars((string)($j->target_type ?? '')); ?>"
                                                data-value="<?php echo htmlspecialchars((string)($j->target_value ?? '')); ?>"
                                                data-status="<?php echo htmlspecialchars((string)($j->status ?? '')); ?>">
                                                Edit
                                            </button>

                                            <?php if(!$j->is_system): ?>
                                                <form method="POST" action="<?php echo site_url('admin/cron_settings'); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this custom cron task?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $j->id; ?>">
                                                    <button type="submit" class="btn-action delete">Delete</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center; color: #94a3b8; padding: 24px;">No cron tasks configured.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Execution Logs History -->
            <div class="table-card">
                <div class="table-card-header">
                    <h3><i class="fa-solid fa-history" style="color: #6366f1;"></i> Recent Cron Execution Logs</h3>
                    <form method="POST" action="<?php echo site_url('admin/cron_settings'); ?>" onsubmit="return confirm('Clear all execution log history?');">
                        <input type="hidden" name="action" value="clear_logs">
                        <button type="submit" class="btn-action delete">
                            <i class="fa-solid fa-trash-can"></i> Clear Logs
                        </button>
                    </form>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Executed At</th>
                            <th>Cron Task</th>
                            <th>Status</th>
                            <th>Duration</th>
                            <th>Execution Output / Log</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($logs)): ?>
                            <?php foreach($logs as $log): ?>
                                <tr>
                                    <td style="font-size: 12px; color: #64748b; white-space: nowrap;">
                                        <?php echo date('Y-m-d H:i:s', strtotime($log->executed_at)); ?>
                                    </td>
                                    <td style="font-weight: 700; color: #0f172a;">
                                        <?php echo htmlspecialchars((string)($log->cron_title ?? '')); ?>
                                    </td>
                                    <td>
                                        <span class="<?php echo ($log->status === 'success') ? 'badge-success' : 'badge-failed'; ?>">
                                            <?php echo strtoupper((string)($log->status ?? '')); ?>
                                        </span>
                                    </td>
                                    <td style="font-weight: 600; font-size: 12px;">
                                        <?php echo number_format(floatval($log->execution_time_sec ?? 0), 4); ?>s
                                    </td>
                                    <td style="font-family: monospace; font-size: 12px; color: #475569;">
                                        <?php echo htmlspecialchars((string)($log->output ?? '')); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #94a3b8; padding: 24px;">No execution logs recorded yet. Run Master Cron to generate logs.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </main>

        <footer class="admin-footer">&copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.</footer>
    </div>

    <!-- Modal for Adding / Editing Cron Task -->
    <div class="modal-overlay" id="jobModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalTitle">Add New Cron Task</h3>
                <button type="button" onclick="closeJobModal()" style="border: none; background: none; font-size: 18px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('admin/cron_settings'); ?>">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="jobId" value="">

                <div class="form-group">
                    <label>Task Title</label>
                    <input type="text" name="title" id="jobTitle" placeholder="e.g. Daily Data Backup Webhook" required>
                </div>

                <div class="form-group">
                    <label>Frequency Schedule</label>
                    <select name="frequency" id="jobFrequency">
                        <option value="every_minute">Every Minute (* * * * *)</option>
                        <option value="every_5_minutes">Every 5 Minutes (*/5 * * * *)</option>
                        <option value="every_15_minutes">Every 15 Minutes (*/15 * * * *)</option>
                        <option value="every_30_minutes">Every 30 Minutes (*/30 * * * *)</option>
                        <option value="hourly" selected>Every Hour (0 * * * *)</option>
                        <option value="every_6_hours">Every 6 Hours (0 */6 * * *)</option>
                        <option value="daily">Daily Midnight (0 0 * * *)</option>
                        <option value="weekly">Weekly (0 0 * * 0)</option>
                        <option value="monthly">Monthly (0 0 1 * *)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Target Type</label>
                    <select name="target_type" id="jobType">
                        <option value="internal">Internal Core System Method</option>
                        <option value="url">External Webhook URL (HTTP GET)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Target Value / URL / Method</label>
                    <input type="text" name="target_value" id="jobValue" placeholder="e.g. auto_generate_monthly_fees or sync_currency_rates" required>
                    <div style="font-size: 11.5px; color: #64748b; margin-top: 4px;">
                        Built-in system methods: <code>auto_generate_monthly_fees</code> (Automated Monthly Student Invoicing), <code>dispatch_sms_queue</code>, <code>sync_currency_rates</code>, <code>check_subscriptions</code>
                    </div>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="jobStatus">
                        <option value="active">Active (Enabled)</option>
                        <option value="inactive">Inactive (Disabled)</option>
                    </select>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px;">
                    <button type="button" onclick="closeJobModal()" class="btn-action">Cancel</button>
                    <button type="submit" class="btn-action run-now" style="padding: 10px 20px;">Save Cron Task</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const jobModal = document.getElementById('jobModal');

        function openAddJobModal() {
            document.getElementById('modalTitle').textContent = 'Add New Cron Task';
            document.getElementById('formAction').value = 'add';
            document.getElementById('jobId').value = '';
            document.getElementById('jobTitle').value = '';
            document.getElementById('jobFrequency').value = 'hourly';
            document.getElementById('jobType').value = 'internal';
            document.getElementById('jobValue').value = '';
            document.getElementById('jobStatus').value = 'active';
            jobModal.classList.add('show');
        }

        function closeJobModal() {
            jobModal.classList.remove('show');
        }

        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('modalTitle').textContent = 'Edit Cron Task';
                document.getElementById('formAction').value = 'edit';
                document.getElementById('jobId').value = this.dataset.id;
                document.getElementById('jobTitle').value = this.dataset.title;
                document.getElementById('jobFrequency').value = this.dataset.frequency;
                document.getElementById('jobType').value = this.dataset.type;
                document.getElementById('jobValue').value = this.dataset.value;
                document.getElementById('jobStatus').value = this.dataset.status;
                jobModal.classList.add('show');
            });
        });

        function copyCronCmd() {
            const cmdText = document.getElementById('cronCmdText').innerText;
            navigator.clipboard.writeText(cmdText).then(() => {
                alert('Master Cron Command copied to clipboard!');
            }).catch(err => {
                prompt('Copy this Master Cron command:', cmdText);
            });
        }
    </script>
</body>
</html>
