<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'FAQ CMS')); ?>
    <style>
        .content-container { padding: 32px; flex: 1; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 24px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .btn-add { background-color: #2563eb; color: white; padding: 10px 18px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; }

        .table-card { background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background-color: #f8fafc; padding: 14px 20px; font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; border-bottom: 1px solid #e2e8f0; }
        td { padding: 16px 20px; font-size: 14px; color: #334155; border-bottom: 1px solid #f1f5f9; }
        .badge-active { background-color: #dcfce7; color: #15803d; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-inactive { background-color: #f1f5f9; color: #64748b; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }

        .action-btns { display: flex; gap: 8px; }
        .btn-action { padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; cursor: pointer; }
        .btn-action.delete { color: #dc2626; border-color: #fca5a5; }

        .modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15, 23, 42, 0.5); display: none; align-items: center; justify-content: center; z-index: 300; backdrop-filter: blur(4px); }
        .modal-overlay.show { display: flex; }
        .modal-box { background: #ffffff; width: 100%; max-width: 500px; border-radius: 16px; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 6px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; }
        .admin-footer { padding: 20px 32px; background: #ffffff; border-top: 1px solid #e2e8f0; font-size: 13px; color: #64748b; text-align: center; }

        @media (max-width: 768px) {
            .content-container { padding: 18px !important; }
            .page-header { flex-direction: column; align-items: flex-start !important; gap: 14px; }
            .btn-add { width: 100%; justify-content: center; }
            .modal-box { margin: 16px; padding: 18px !important; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <?php $this->load->view('admin/includes/sidebar'); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Header Bar -->
        <?php $this->load->view('admin/includes/header'); ?>

        <main class="content-container">
            <?php if(!empty($success)): ?>
                <div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div class="page-header">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">FAQ & Answers CMS</h2>
                    <p style="font-size: 14px; color: #64748b;">Manage frequently asked questions displayed on the landing page</p>
                </div>
                <button class="btn-add" id="openAddModalBtn">
                    <i class="fa-solid fa-plus"></i> Add New FAQ
                </button>
            </div>

            <div class="table-card">
                <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <table style="min-width: 600px;">
                        <thead>
                            <tr>
                                <th>Question</th>
                                <th>Answer</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($faqs)): ?>
                                <?php foreach($faqs as $f): ?>
                                    <tr>
                                        <td style="font-weight: 700; color: #0f172a; max-width: 300px;"><?php echo htmlspecialchars((string)($f->question ?? '')); ?></td>
                                        <td style="color: #475569; max-width: 450px;"><?php echo htmlspecialchars((string)($f->answer ?? '')); ?></td>
                                        <td>
                                            <span class="<?php echo ($f->status === 'active') ? 'badge-active' : 'badge-inactive'; ?>">
                                                <?php echo ucfirst((string)($f->status ?? '')); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-btns">
                                                <button type="button" class="btn-action edit-btn"
                                                    data-id="<?php echo $f->id; ?>"
                                                    data-question="<?php echo htmlspecialchars((string)($f->question ?? '')); ?>"
                                                    data-answer="<?php echo htmlspecialchars((string)($f->answer ?? '')); ?>"
                                                    data-status="<?php echo $f->status; ?>">
                                                    Edit
                                                </button>
                                                <form method="POST" action="<?php echo site_url('admin/cms_faq'); ?>" style="display: inline;" onsubmit="return confirm('Delete this FAQ item?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $f->id; ?>">
                                                    <button type="submit" class="btn-action delete">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" style="text-align: center; color: #94a3b8; padding: 24px;">No FAQ items found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <footer class="admin-footer">
            &copy; <?php echo date('Y'); ?> Edu Nur-Lab Administration Panel. All rights reserved.
        </footer>
    </div>

    <!-- Modal Form -->
    <div class="modal-overlay" id="faqModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalTitle">Add New FAQ</h3>
                <button class="close-modal" id="closeModalBtn" style="border:none; background:none; font-size: 20px; cursor:pointer;">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('admin/cms_faq'); ?>">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="faqId" value="">

                <div class="form-group">
                    <label>Question</label>
                    <input type="text" name="question" id="faqQuestion" placeholder="e.g. How can I register my institute?" required>
                </div>

                <div class="form-group">
                    <label>Answer Text</label>
                    <textarea name="answer" id="faqAnswer" rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="faqStatus">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <button type="submit" class="btn-add" style="width: 100%; justify-content: center; margin-top: 10px;">Save FAQ</button>
            </form>
        </div>
    </div>

    <script>
        const faqModal = document.getElementById('faqModal');
        const openAddModalBtn = document.getElementById('openAddModalBtn');
        const closeModalBtn = document.getElementById('closeModalBtn');

        openAddModalBtn.addEventListener('click', () => {
            document.getElementById('modalTitle').textContent = 'Add New FAQ';
            document.getElementById('formAction').value = 'add';
            document.getElementById('faqId').value = '';
            document.getElementById('faqQuestion').value = '';
            document.getElementById('faqAnswer').value = '';
            document.getElementById('faqStatus').value = 'active';
            faqModal.classList.add('show');
        });

        closeModalBtn.addEventListener('click', () => faqModal.classList.remove('show'));

        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('modalTitle').textContent = 'Edit FAQ';
                document.getElementById('formAction').value = 'edit';
                document.getElementById('faqId').value = this.dataset.id;
                document.getElementById('faqQuestion').value = this.dataset.question;
                document.getElementById('faqAnswer').value = this.dataset.answer;
                document.getElementById('faqStatus').value = this.dataset.status;
                faqModal.classList.add('show');
            });
        });
    </script>
</body>
</html>
