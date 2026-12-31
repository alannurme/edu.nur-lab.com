<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Gallery Categories', 'institution' => $institution)); ?>
    <style>
        .settings-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            margin-bottom: 24px;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #1e293b;
            outline: none;
        }
        .btn-submit {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
        }
        .table-custom {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }
        .table-custom th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-custom td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            color: #1e293b;
        }
    </style>
</head>
<body>
    <?php $this->load->view('institution/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('institution/includes/header'); ?>
        <main class="content-container">
                <div style="margin-bottom: 24px; display:flex; align-items:center; justify-between; flex-wrap:wrap; gap:16px;">
                    <div>
                        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Gallery Categories</h1>
                        <p style="color:#64748b; font-size:14px;">Create categories to organize photo albums (Campus Life, Sports, Events, Labs).</p>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <div class="settings-card">
                    <h3 style="font-size:16px; font-weight:800; color:#0f172a; margin-bottom:16px;">Add New Category</h3>
                    <form action="<?php echo site_url('institution/frontend_gallery_category'); ?>" method="POST">
                        <input type="hidden" name="action" value="add">
                        <div style="display:grid; grid-template-columns: 3fr 1fr 1fr; gap:14px; align-items:end;">
                            <div>
                                <label style="font-size:12px; font-weight:700; color:#475569;">Category Name</label>
                                <input type="text" name="name" class="form-control" required placeholder="e.g. Annual Sports Day 2026">
                            </div>
                            <div>
                                <label style="font-size:12px; font-weight:700; color:#475569;">Status</label>
                                <select name="status" class="form-control">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div>
                                <button type="submit" class="btn-submit" style="width:100%;">
                                    <i class="fa-solid fa-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="settings-card">
                    <h3 style="font-size:16px; font-weight:800; color:#0f172a; margin-bottom:8px;">Gallery Categories List</h3>
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Category Name</th>
                                <th>Status</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $idx => $c): ?>
                                    <tr>
                                        <td><?php echo $idx + 1; ?></td>
                                        <td style="font-weight:700;"><?php echo html_escape((string)($c->name ?? '')); ?></td>
                                        <td>
                                            <?php if ($c->status === 'active'): ?>
                                                <span style="background:#dcfce7; color:#15803d; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700;">Active</span>
                                            <?php else: ?>
                                                <span style="background:#fee2e2; color:#b91c1c; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700;">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align:right;">
                                            <form action="<?php echo site_url('institution/frontend_gallery_category'); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Delete this category?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $c->id; ?>">
                                                <button type="submit" style="background:#fee2e2; color:#b91c1c; border:none; padding:6px 12px; border-radius:8px; cursor:pointer; font-weight:700; font-size:12px;">
                                                    <i class="fa-solid fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align:center; color:#94a3b8; padding:30px;">No gallery categories created yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </main>
    </div>
    <?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
