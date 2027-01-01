<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Campus Features & Highlights', 'institution' => $institution)); ?>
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
                        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Campus Features & Highlights</h1>
                        <p style="color:#64748b; font-size:14px;">Highlight unique institutional strengths, facilities, and academic features on the homepage.</p>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <div class="settings-card">
                    <h3 style="font-size:16px; font-weight:800; color:#0f172a; margin-bottom:16px;">Add New Feature Box</h3>
                    <form action="<?php echo site_url('institution/frontend_features'); ?>" method="POST">
                        <input type="hidden" name="action" value="add">
                        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:16px; margin-bottom:14px;">
                            <div>
                                <label style="font-size:12px; font-weight:700; color:#475569;">Feature Title</label>
                                <input type="text" name="title" class="form-control" required placeholder="e.g. Expert & Qualified Faculty">
                            </div>
                            <div>
                                <label style="font-size:12px; font-weight:700; color:#475569;">FontAwesome Icon Class</label>
                                <input type="text" name="icon" class="form-control" value="fa-solid fa-graduation-cap" placeholder="fa-solid fa-star">
                            </div>
                        </div>
                        <div style="margin-bottom:14px;">
                            <label style="font-size:12px; font-weight:700; color:#475569;">Short Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Explain the highlight in 1-2 lines..."></textarea>
                        </div>
                        <button type="submit" class="btn-submit">
                            <i class="fa-solid fa-plus"></i> Add Feature Item
                        </button>
                    </form>
                </div>

                <div class="settings-card">
                    <h3 style="font-size:16px; font-weight:800; color:#0f172a; margin-bottom:8px;">Current Feature Items</h3>
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Icon</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($features)): ?>
                                <?php foreach ($features as $idx => $f): ?>
                                    <tr>
                                        <td style="font-size:20px; color:#2563eb;">
                                            <i class="<?php echo html_escape((string)($f->icon ?? '')); ?>"></i>
                                        </td>
                                        <td style="font-weight:700;"><?php echo html_escape((string)($f->title ?? '')); ?></td>
                                        <td style="color:#64748b; font-size:13px;"><?php echo html_escape((string)($f->description ?? '')); ?></td>
                                        <td style="text-align:right;">
                                            <form action="<?php echo site_url('institution/frontend_features'); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Delete this feature item?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $f->id; ?>">
                                                <button type="submit" style="background:#fee2e2; color:#b91c1c; border:none; padding:6px 12px; border-radius:8px; cursor:pointer; font-weight:700; font-size:12px;">
                                                    <i class="fa-solid fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align:center; color:#94a3b8; padding:30px;">No custom feature items added yet.</td>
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
    const inp = document.querySelector('input[name="icon"]');
    if (!inp) return;
    const icons = ['fa-solid fa-graduation-cap','fa-solid fa-book-open','fa-solid fa-chalkboard-user','fa-solid fa-flask','fa-solid fa-laptop-code','fa-solid fa-bus','fa-solid fa-shield-halved','fa-solid fa-trophy','fa-solid fa-star','fa-solid fa-heart','fa-solid fa-clock','fa-solid fa-users','fa-solid fa-building-columns','fa-solid fa-award','fa-solid fa-lightbulb','fa-solid fa-globe'];
    const grid = document.createElement('div');
    grid.style.cssText = 'display:flex;flex-wrap:wrap;gap:6px;margin-top:6px;padding:8px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;';
    icons.forEach(cls => {
        const b = document.createElement('button');
        b.type = 'button'; b.title = cls;
        b.style.cssText = 'width:32px;height:32px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;color:#1e293b;';
        b.innerHTML = `<i class="${cls}"></i>`;
        b.onclick = () => { inp.value = cls; inp.dispatchEvent(new Event('input')); };
        grid.appendChild(b);
    });
    inp.parentNode.appendChild(grid);
});
</script>
</body>
</html>
