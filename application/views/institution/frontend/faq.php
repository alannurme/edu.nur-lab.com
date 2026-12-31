<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Frequently Asked Questions (FAQ)', 'institution' => $institution)); ?>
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
                        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Frequently Asked Questions (FAQ)</h1>
                        <p style="color:#64748b; font-size:14px;">Manage common questions and answers for prospective students and parents.</p>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <div class="settings-card">
                    <h3 style="font-size:16px; font-weight:800; color:#0f172a; margin-bottom:16px;">Add FAQ Item</h3>
                    <form action="<?php echo site_url('institution/frontend_faq'); ?>" method="POST">
                        <input type="hidden" name="action" value="add">
                        <div style="margin-bottom:14px;">
                            <label style="font-size:12px; font-weight:700; color:#475569;">Question</label>
                            <input type="text" name="question" class="form-control" required placeholder="e.g. What are the admission requirements for Class 6?">
                        </div>
                        <div style="margin-bottom:14px;">
                            <label style="font-size:12px; font-weight:700; color:#475569;">Detailed Answer</label>
                            <textarea name="answer" class="form-control" rows="3" required placeholder="Enter answer explanation..."></textarea>
                        </div>
                        <button type="submit" class="btn-submit">
                            <i class="fa-solid fa-plus"></i> Add Q&A
                        </button>
                    </form>
                </div>

                <div class="settings-card">
                    <h3 style="font-size:16px; font-weight:800; color:#0f172a; margin-bottom:8px;">Questions & Answers List</h3>
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Question</th>
                                <th>Answer</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($faqs)): ?>
                                <?php foreach ($faqs as $idx => $f): ?>
                                    <tr>
                                        <td><?php echo $idx + 1; ?></td>
                                        <td style="font-weight:700; width:30%;"><?php echo html_escape((string)($f->question ?? '')); ?></td>
                                        <td style="color:#475569; font-size:13px;"><?php echo html_escape((string)($f->answer ?? '')); ?></td>
                                        <td style="text-align:right;">
                                            <form action="<?php echo site_url('institution/frontend_faq'); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Delete this FAQ item?');">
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
                                    <td colspan="4" style="text-align:center; color:#94a3b8; padding:30px;">No FAQ questions added yet.</td>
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
