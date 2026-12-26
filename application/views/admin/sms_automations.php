<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'SMS Automations')); ?>
    <style>
        .content-container { padding: 32px; flex: 1; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 24px; }
        .btn-add { background: #2563eb; color: #fff; padding: 10px 18px; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 8px; }
        .table-card { background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background-color: #f8fafc; padding: 14px 20px; font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; border-bottom: 1px solid #e2e8f0; }
        td { padding: 16px 20px; font-size: 14px; color: #334155; border-bottom: 1px solid #f1f5f9; }
        .badge-active { background: #dcfce7; color: #15803d; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-inactive { background: #f1f5f9; color: #64748b; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .admin-footer { padding: 20px 32px; background: #ffffff; border-top: 1px solid #e2e8f0; text-align: center; font-size: 13px; color: #64748b; }

        @media (max-width: 768px) {
            .content-container { padding: 18px !important; }
            .automations-header { flex-direction: column; align-items: flex-start !important; }
            .btn-add { width: 100%; justify-content: center; }
            #automationModal > div { margin: 16px; padding: 18px !important; }
        }
    </style>
</head>
<body>
    <?php $this->load->view('admin/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('admin/includes/header'); ?>
        <main class="content-container">
            <?php if(!empty($success)): ?>
                <div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div class="automations-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">SMS Event Automations</h2>
                    <p style="font-size: 14px; color: #64748b;">Trigger automated SMS notifications on system events</p>
                </div>
                <button type="button" class="btn-add" onclick="document.getElementById('automationModal').style.display='flex'"><i class="fa-solid fa-plus"></i> Add Automation Rule</button>
            </div>

            <div class="table-card">
                <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <table style="min-width: 600px;">
                        <thead>
                            <tr>
                                <th>Trigger Event</th>
                                <th>SMS Template & Placeholders</th>
                                <th>Status</th>
                                <th>Toggle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($automations as $auto): ?>
                                <tr>
                                    <td style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars((string)($auto->event_name ?? '')); ?></td>
                                    <td style="max-width: 400px; font-size: 13px;"><code style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 6px 10px; border-radius: 6px; display: block; white-space: normal; word-break: break-word;"><?php echo htmlspecialchars((string)($auto->template ?? '')); ?></code></td>
                                    <td><span class="<?php echo ($auto->status === 'active') ? 'badge-active' : 'badge-inactive'; ?>"><?php echo ucfirst((string)($auto->status ?? '')); ?></span></td>
                                    <td>
                                        <form method="POST" action="<?php echo site_url('admin/sms_automations'); ?>">
                                            <input type="hidden" name="action" value="toggle">
                                            <input type="hidden" name="id" value="<?php echo $auto->id; ?>">
                                            <button type="submit" style="background: #f1f5f9; border: 1px solid #cbd5e1; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; color: #334155;">
                                                Switch to <?php echo ($auto->status === 'active') ? 'Inactive' : 'Active'; ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <footer class="admin-footer">&copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.</footer>
    </div>

    <!-- Modal -->
    <div id="automationModal" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15,23,42,0.5); display: none; align-items: center; justify-content: center; z-index: 999; backdrop-filter: blur(4px);">
        <div style="background: #fff; width: 100%; max-width: 500px; padding: 24px; border-radius: 14px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
            <h3 style="font-size: 18px; margin-bottom: 16px; font-weight: 800; color: #0f172a;">Add Automation Rule</h3>
            <form method="POST" action="<?php echo site_url('admin/sms_automations'); ?>">
                <input type="hidden" name="action" value="add">
                <div style="margin-bottom: 12px;">
                    <label style="font-size: 13px; font-weight: 600; color: #334155;">Event Name</label>
                    <input type="text" name="event_name" placeholder="e.g. Student Absent Alert" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;">
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="font-size: 13px; font-weight: 600; color: #334155;">Template Text</label>
                    <textarea name="template" rows="3" placeholder="Dear Parent, your child {student_name} is..." required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; resize: vertical;"></textarea>
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="font-size: 13px; font-weight: 600; color: #334155;">Status</label>
                    <select name="status" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" onclick="document.getElementById('automationModal').style.display='none'" style="padding: 10px 16px; border: 1px solid #cbd5e1; background: #fff; border-radius: 6px; cursor: pointer; font-weight: 700; color: #475569;">Cancel</button>
                    <button type="submit" class="btn-add">Save Rule</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
