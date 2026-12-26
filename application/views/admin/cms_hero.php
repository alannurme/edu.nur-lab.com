<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Hero Banner CMS')); ?>
    <style>

        .content-container { padding: 32px; flex: 1; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 24px; }
        
        .card-panel { background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 28px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); max-width: 800px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 8px; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; }
        .form-group textarea { height: 100px; resize: vertical; }
        .form-group input:focus, .form-group textarea:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        .btn-primary { background: #2563eb; color: #fff; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 700; font-size: 14px; cursor: pointer; transition: background 0.2s; }
        .btn-primary:hover { background: #1d4ed8; }
        .form-row-2col { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        .admin-footer { padding: 20px 32px; background-color: #ffffff; border-top: 1px solid #e2e8f0; font-size: 13px; color: #64748b; text-align: center; }

        @media (max-width: 768px) {
            .content-container { padding: 18px !important; }
            .card-panel { padding: 18px !important; }
            .form-row-2col { grid-template-columns: 1fr !important; }
            .btn-primary { width: 100%; justify-content: center; }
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

            <div style="margin-bottom: 24px;">
                <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">Frontend Hero Banner CMS</h2>
                <p style="font-size: 14px; color: #64748b;">Customize landing page hero section headline, subtitle, button & banner image</p>
            </div>

            <div class="card-panel">
                <form method="POST" action="<?php echo site_url('admin/cms_hero'); ?>" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Main Headline Title</label>
                        <input type="text" name="title" value="<?php echo htmlspecialchars($hero->title ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Subheadline / Description</label>
                        <textarea name="subtitle" required><?php echo htmlspecialchars($hero->subtitle ?? ''); ?></textarea>
                    </div>

                    <div class="form-row-2col">
                        <div class="form-group">
                            <label>Button Text</label>
                            <input type="text" name="button_text" value="<?php echo htmlspecialchars($hero->button_text ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Button Action URL</label>
                            <input type="text" name="button_url" value="<?php echo htmlspecialchars($hero->button_url ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Hero Banner Image (Optional)</label>
                        <input type="file" name="banner_image" accept="image/*">
                        <?php if(!empty($hero->banner_image)): ?>
                            <div style="margin-top: 10px;">
                                <img src="<?php echo base_url('uploads/' . $hero->banner_image); ?>" alt="Banner Image" style="max-height: 120px; border-radius: 8px; border: 1px solid #cbd5e1;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Save Hero Banner Settings
                    </button>
                </form>
            </div>
        </main>

        <footer class="admin-footer">
            &copy; <?php echo date('Y'); ?> Edu Nur-Lab Administration Panel. All rights reserved.
        </footer>
    </div>
</body>
</html>
