<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Config Reception', 'institution' => $institution)); ?>
    <style>
        .page-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
        .page-title { font-size: 22px; font-weight: 800; color: #0f172a; }
        .page-subtitle { font-size: 13.5px; color: #64748b; margin-top: 2px; }
        .card-panel { background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 24px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02); margin-bottom: 24px; }
        .form-control { width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px; color: #1e293b; outline: none; }
        .form-control:focus { border-color: #2563eb; }
        .btn-primary-custom { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #ffffff; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; }
        .table-custom { width: 100%; border-collapse: collapse; }
        .table-custom th { background: #f8fafc; color: #475569; font-size: 12px; font-weight: 700; text-transform: uppercase; padding: 12px 16px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .table-custom td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #1e293b; vertical-align: middle; }
        .cat-badge { padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: capitalize; }
        .cat-badge.purpose { background: #eff6ff; color: #2563eb; }
        .cat-badge.source { background: #ecfdf5; color: #059669; }
        .cat-badge.complaint_type { background: #fef3c7; color: #d97706; }
        .btn-action-delete { background: #fee2e2; color: #b91c1c; border: none; padding: 6px 12px; border-radius: 8px; font-weight: 700; font-size: 12px; cursor: pointer; }
    </style>
</head>
<body>
    <?php $this->load->view('institution/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('institution/includes/header'); ?>
        <main class="content-container">
                <div class="page-header">
                    <div>
                        <h1 class="page-title"><i class="fa-solid fa-sliders" style="color: #f59e0b; margin-right: 8px;"></i> Config Reception</h1>
                        <p class="page-subtitle">Configure front desk visitor purposes, inquiry sources, and complaint categories.</p>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <div style="display: grid; grid-template-columns: 380px 1fr; gap: 24px; align-items: start;">
                    <!-- Add Config Form -->
                    <div class="card-panel">
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 16px;">
                            <i class="fa-solid fa-plus-circle" style="color: #2563eb;"></i> Add Reception Parameter
                        </h3>
                        <form action="<?php echo site_url('institution/reception_config'); ?>" method="POST">
                            <input type="hidden" name="action" value="add">
                            <div style="margin-bottom: 14px;">
                                <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px; display:block;">Parameter Category *</label>
                                <select name="category" class="form-control" required>
                                    <option value="purpose">Visitor Purpose</option>
                                    <option value="source">Enquiry Source</option>
                                    <option value="complaint_type">Complaint Type</option>
                                </select>
                            </div>
                            <div style="margin-bottom: 14px;">
                                <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px; display:block;">Name / Title *</label>
                                <input type="text" name="name" class="form-control" required placeholder="e.g. Admission Inquiry">
                            </div>
                            <div style="margin-bottom: 16px;">
                                <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px; display:block;">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Brief explanation..."></textarea>
                            </div>
                            <button type="submit" class="btn-primary-custom" style="width: 100%; justify-content: center;">
                                <i class="fa-solid fa-plus"></i> Save Parameter
                            </button>
                        </form>
                    </div>

                    <!-- Configs List Table -->
                    <div class="card-panel">
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 16px;">
                            Active Reception Configuration List
                        </h3>
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Category</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($configs)): ?>
                                    <?php foreach ($configs as $idx => $cfg): ?>
                                        <tr>
                                            <td><?php echo $idx + 1; ?></td>
                                            <td>
                                                <span class="cat-badge <?php echo $cfg->category; ?>">
                                                    <?php echo str_replace('_', ' ', html_escape((string)($cfg->category ?? ''))); ?>
                                                </span>
                                            </td>
                                            <td><strong style="color: #0f172a;"><?php echo html_escape((string)($cfg->name ?? '')); ?></strong></td>
                                            <td><span style="color: #64748b; font-size: 13px;"><?php echo html_escape($cfg->description ?: '-'); ?></span></td>
                                            <td style="text-align: right;">
                                                <form action="<?php echo site_url('institution/reception_config'); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Delete this configuration?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $cfg->id; ?>">
                                                    <button type="submit" class="btn-action-delete">
                                                        <i class="fa-solid fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: #94a3b8; padding: 40px;">No configuration parameters added yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
    </div>
    <?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
