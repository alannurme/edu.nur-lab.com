<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Frontend Navigation Menu', 'institution' => $institution)); ?>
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
        .btn-primary-custom {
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
                <div style="margin-bottom: 24px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;">
                    <div>
                        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Navbar Menu Builder</h1>
                        <p style="color:#64748b; font-size:14px;">Manage custom top header navigation links displayed on your public homepage.</p>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <div class="settings-card">
                    <h3 style="font-size:16px; font-weight:800; color:#0f172a; margin-bottom:16px;">Add New Menu Link</h3>
                    <form action="<?php echo site_url('institution/frontend_menu'); ?>" method="POST">
                        <input type="hidden" name="action" value="add">
                        <div style="display:grid; grid-template-columns: 2fr 3fr 1fr 1fr 1fr; gap:14px; align-items:end;">
                            <div>
                                <label style="font-size:12px; font-weight:700; color:#475569;">Title</label>
                                <input type="text" name="title" class="form-control" required placeholder="e.g. About Us">
                            </div>
                            <div>
                                <label style="font-size:12px; font-weight:700; color:#475569;">URL / Target Link</label>
                                <input type="text" name="link" class="form-control" required placeholder="e.g. #about or https://...">
                            </div>
                            <div>
                                <label style="font-size:12px; font-weight:700; color:#475569;">Sort Order</label>
                                <input type="number" name="sort_order" class="form-control" value="0">
                            </div>
                            <div>
                                <label style="font-size:12px; font-weight:700; color:#475569;">Status</label>
                                <select name="status" class="form-control">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div>
                                <button type="submit" class="btn-primary-custom" style="width:100%;">
                                    <i class="fa-solid fa-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="settings-card">
                    <h3 style="font-size:16px; font-weight:800; color:#0f172a; margin-bottom:8px;">Custom Header Links</h3>
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Menu Title</th>
                                <th>URL / Target</th>
                                <th>Sort Order</th>
                                <th>Status</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($menus)): ?>
                                <?php foreach ($menus as $idx => $m): ?>
                                    <tr>
                                        <td><?php echo $idx + 1; ?></td>
                                        <td style="font-weight:700;"><?php echo html_escape((string)($m->title ?? '')); ?></td>
                                        <td style="color:#2563eb; font-family:monospace;"><?php echo html_escape((string)($m->link ?? '')); ?></td>
                                        <td><span style="background:#f1f5f9; padding:2px 8px; border-radius:6px; font-weight:700;"><?php echo intval($m->sort_order); ?></span></td>
                                        <td>
                                            <?php if ($m->status === 'active'): ?>
                                                <span style="background:#dcfce7; color:#15803d; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700;">Active</span>
                                            <?php else: ?>
                                                <span style="background:#fee2e2; color:#b91c1c; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700;">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align:right;">
                                            <form action="<?php echo site_url('institution/frontend_menu'); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Delete this menu link?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $m->id; ?>">
                                                <button type="submit" style="background:#fee2e2; color:#b91c1c; border:none; padding:6px 12px; border-radius:8px; cursor:pointer; font-weight:700; font-size:12px;">
                                                    <i class="fa-solid fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align:center; color:#94a3b8; padding:30px;">No custom navigation menus added yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </main>
    </div>
    <?php $this->load->view('institution/includes/footer'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const urlInp = document.querySelector('input[name="url"], input[name="link"]');
    if (urlInp) {
        const sel = document.createElement('select');
        sel.style.cssText = 'width:100%;padding:7px 10px;border:1px solid #cbd5e1;border-radius:8px;margin-bottom:6px;font-size:12px;';
        sel.innerHTML = '<option value="">-- Pick Page (Auto URL) --</option>'
            + '<option value="/">Home</option><option value="/about">About Us</option>'
            + '<option value="/teachers">Teachers</option><option value="/events">Events</option>'
            + '<option value="/news">News & Notice</option><option value="/gallery">Gallery</option>'
            + '<option value="/admission">Online Admission</option><option value="/contact">Contact</option>';
        sel.onchange = () => { if (sel.value) urlInp.value = sel.value; };
        urlInp.parentNode.insertBefore(sel, urlInp);
    }
    const tbody = document.querySelector('table tbody');
    if (tbody) {
        Array.from(tbody.querySelectorAll('tr')).forEach(tr => {
            tr.draggable = true;
            tr.style.cursor = 'grab';
            tr.addEventListener('dragstart', e => e.dataTransfer.setData('text/plain', Array.from(tbody.children).indexOf(tr)));
            tr.addEventListener('dragover', e => e.preventDefault());
            tr.addEventListener('drop', e => {
                e.preventDefault();
                const from = parseInt(e.dataTransfer.getData('text/plain'), 10);
                const rows = Array.from(tbody.children);
                if (rows[from] && rows[from] !== tr) tbody.insertBefore(rows[from], tr);
            });
        });
    }
});
</script>
</body>
</html>
