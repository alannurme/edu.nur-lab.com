<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Site SEO Settings')); ?>
    <style>
        .content-container { padding: 30px; flex: 1; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 20px; }
        .card-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; outline: none; }
        .form-group input:focus, .form-group textarea:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .btn-primary { background: #2563eb; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; font-size: 13.5px; cursor: pointer; }
        .btn-sm { padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; border: 1px solid transparent; cursor: pointer; display: inline-block; }
        .badge-active { background: #ecfdf5; color: #047857; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
        .badge-off { background: #f1f5f9; color: #64748b; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 14px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
        th { background: #f8fafc; color: #475569; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.04em; }
        @media (max-width: 900px) { .form-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php $this->load->view('admin/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('admin/includes/header'); ?>
        <main class="content-container">
            <?php if (!empty($success)): ?>
                <div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div style="margin-bottom: 24px;">
                <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 0;">Site SEO Settings</h2>
                <p style="font-size: 13.5px; color: #64748b; margin-top: 4px;">Manage meta tags, Open Graph social preview, canonical URL &amp; JSON-LD schema markup for the main frontend.</p>
            </div>

            <div class="card-panel">
                <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 16px;">
                    <?php echo !empty($edit_config) ? 'Edit SEO Profile' : 'Create / Save SEO Profile'; ?>
                </h3>
                <form method="POST" action="<?php echo site_url('admin/seo_settings'); ?>">
                    <input type="hidden" name="config_id" value="<?php echo intval($edit_config->id ?? 0); ?>">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Profile Name *</label>
                            <input type="text" name="config_title" required value="<?php echo htmlspecialchars($edit_config->config_title ?? ''); ?>" placeholder="e.g. Main Homepage SEO">
                        </div>
                        <div class="form-group">
                            <label>Meta Title</label>
                            <input type="text" name="meta_title" value="<?php echo htmlspecialchars($edit_config->meta_title ?? ''); ?>" placeholder="Edu Nur-Lab - Education Management ERP">
                        </div>
                        <div class="form-group">
                            <label>Meta Keywords</label>
                            <input type="text" name="meta_keywords" value="<?php echo htmlspecialchars($edit_config->meta_keywords ?? ''); ?>" placeholder="school erp, education management, bangladesh">
                        </div>
                        <div class="form-group">
                            <label>Meta Author</label>
                            <input type="text" name="meta_author" value="<?php echo htmlspecialchars($edit_config->meta_author ?? 'Edu Nur-Lab'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Canonical URL</label>
                            <input type="text" name="meta_canonical_url" value="<?php echo htmlspecialchars($edit_config->meta_canonical_url ?? ''); ?>" placeholder="https://edu.nur-lab.com/">
                        </div>
                        <div class="form-group">
                            <label>Open Graph Image URL</label>
                            <input type="text" name="og_image" value="<?php echo htmlspecialchars($edit_config->og_image ?? ''); ?>" placeholder="https://edu.nur-lab.com/uploads/hero_banner.jpg">
                        </div>
                        <div class="form-group">
                            <label>OG Title</label>
                            <input type="text" name="og_title" value="<?php echo htmlspecialchars($edit_config->og_title ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>OG Description</label>
                            <input type="text" name="og_description" value="<?php echo htmlspecialchars($edit_config->og_description ?? ''); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Meta Description</label>
                        <textarea name="meta_description" rows="2"><?php echo htmlspecialchars($edit_config->meta_description ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>JSON-LD Schema Markup (optional)</label>
                        <textarea name="schema_markup" rows="3" style="font-family: monospace;" placeholder='{"@context":"https://schema.org","@type":"Organization","name":"Edu Nur-Lab"}'><?php echo htmlspecialchars($edit_config->schema_markup ?? ''); ?></textarea>
                    </div>
                    <div class="form-group" style="display:flex; align-items:center; gap:8px;">
                        <input type="checkbox" id="is_active" name="is_active" value="1" style="width:auto;" <?php echo (!isset($edit_config) || !empty($edit_config->is_active)) ? 'checked' : ''; ?>>
                        <label for="is_active" style="margin:0;">Active on frontend</label>
                    </div>
                    <button type="submit" name="save_seo_config" value="1" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save SEO Profile</button>
                    <?php if (!empty($edit_config)): ?>
                        <a href="<?php echo site_url('admin/seo_settings'); ?>" class="btn-sm" style="background:#f1f5f9; color:#334155; margin-left:8px;">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="card-panel" style="padding:0; overflow:hidden;">
                <div style="padding:18px 22px; border-bottom:1px solid #f1f5f9; font-weight:800; font-size:15px;">Saved SEO Profiles</div>
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Profile</th>
                                <th>Meta Title</th>
                                <th>Canonical</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($configs)): ?>
                                <tr><td colspan="5" style="text-align:center; padding:32px; color:#94a3b8;">No SEO profiles created yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($configs as $cfg): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($cfg->config_title); ?></strong></td>
                                        <td><?php echo htmlspecialchars($cfg->meta_title ?? ''); ?></td>
                                        <td style="font-size:12px; color:#64748b;"><?php echo htmlspecialchars($cfg->meta_canonical_url ?? '-'); ?></td>
                                        <td>
                                            <?php if (!empty($cfg->is_active)): ?>
                                                <span class="badge-active">Active</span>
                                            <?php else: ?>
                                                <span class="badge-off">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="white-space:nowrap;">
                                            <a href="<?php echo site_url('admin/seo_settings?edit=' . intval($cfg->id)); ?>" class="btn-sm" style="background:#eff6ff; color:#1d4ed8;">Edit</a>
                                            <a href="<?php echo site_url('admin/seo_settings?toggle=' . intval($cfg->id)); ?>" class="btn-sm" style="background:#fef3c7; color:#b45309;">Toggle</a>
                                            <a href="<?php echo site_url('admin/seo_settings?delete=' . intval($cfg->id)); ?>" onclick="return confirm('Delete this SEO profile?');" class="btn-sm" style="background:#fef2f2; color:#991b1b;">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <footer class="admin-footer">&copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.</footer>
    </div>
</body>
</html>
