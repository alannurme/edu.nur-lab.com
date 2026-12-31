<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Site SEO Settings')); ?>
    <style>
        .content-container { padding: 30px; flex: 1; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 20px; }
        .seo-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; display: flex; align-items: center; gap: 12px; }
        .stat-ico { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 17px; }
        .stat-num { font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.1; }
        .stat-lbl { font-size: 12px; color: #64748b; font-weight: 600; }
        .seo-layout { display: grid; grid-template-columns: 1.45fr 0.85fr; gap: 22px; align-items: start; }
        .card-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; margin-bottom: 22px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
        .card-title { font-size: 15px; font-weight: 800; color: #0f172a; margin: 0 0 16px; display: flex; justify-content: space-between; align-items: center; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; outline: none; }
        .form-group input:focus, .form-group textarea:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .btn-primary { background: #2563eb; color: #fff; border: none; padding: 10px 18px; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer; }
        .btn-sm { padding: 5px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 700; text-decoration: none; border: 1px solid transparent; cursor: pointer; display: inline-block; }
        .badge-active { background: #ecfdf5; color: #047857; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
        .badge-off { background: #f1f5f9; color: #64748b; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
        .score-track { height: 10px; background: #e2e8f0; border-radius: 999px; overflow: hidden; margin: 10px 0; }
        .score-bar { height: 100%; width: 0%; background: linear-gradient(90deg, #10b981, #06b6d4); transition: width 0.3s ease; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 11px 12px; border-bottom: 1px solid #f1f5f9; font-size: 12.5px; }
        th { background: #f8fafc; color: #475569; font-size: 11px; text-transform: uppercase; letter-spacing: 0.04em; }
        @media (max-width: 1024px) { .seo-layout { grid-template-columns: 1fr; } .seo-stats { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 640px) { .form-grid, .seo-stats { grid-template-columns: 1fr; } }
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

            <div style="margin-bottom:22px;">
                <h2 style="font-size:22px; font-weight:800; color:#0f172a; margin:0;">Multi SEO Configurations</h2>
                <p style="font-size:13.5px; color:#64748b; margin-top:4px;">Manage meta tags, Open Graph, JSON-LD schema, 301/302 redirects &amp; live crawler insights (matching nur-lab.com).</p>
            </div>

            <?php
                $total_profiles = count($configs ?? array());
                $active_profiles = 0;
                foreach (($configs ?? array()) as $c) { if (!empty($c->is_active)) $active_profiles++; }
            ?>
            <div class="seo-stats">
                <div class="stat-box"><div class="stat-ico" style="background:#eff6ff; color:#2563eb;"><i class="fa-solid fa-layer-group"></i></div><div><div class="stat-num"><?php echo $total_profiles; ?></div><div class="stat-lbl">Total Profiles</div></div></div>
                <div class="stat-box"><div class="stat-ico" style="background:#ecfdf5; color:#059669;"><i class="fa-solid fa-circle-check"></i></div><div><div class="stat-num"><?php echo $active_profiles; ?></div><div class="stat-lbl">Active Profiles</div></div></div>
                <div class="stat-box"><div class="stat-ico" style="background:#fef3c7; color:#d97706;"><i class="fa-solid fa-shuffle"></i></div><div><div class="stat-num"><?php echo count($redirects ?? array()); ?></div><div class="stat-lbl">Redirect Rules</div></div></div>
                <div class="stat-box"><div class="stat-ico" style="background:#f3e8ff; color:#7c3aed;"><i class="fa-solid fa-robot"></i></div><div><div class="stat-num"><?php echo count($crawlers ?? array()); ?></div><div class="stat-lbl">Recent Crawls</div></div></div>
            </div>

            <div class="seo-layout">
                <div>
                    <!-- SEO Config Editor -->
                    <div class="card-panel">
                        <div class="card-title">
                            <span><i class="fa-solid fa-sliders" style="color:#2563eb;"></i> <?php echo !empty($edit_config) ? 'Edit SEO Profile' : 'SEO Config Editor'; ?></span>
                            <?php if (!empty($edit_config)): ?>
                                <a href="<?php echo site_url('admin/seo_settings'); ?>" class="btn-sm" style="background:#f1f5f9; color:#334155;">Cancel Edit</a>
                            <?php endif; ?>
                        </div>
                        <form method="POST" action="<?php echo site_url('admin/seo_settings'); ?>">
                            <input type="hidden" name="config_id" value="<?php echo intval($edit_config->id ?? 0); ?>">
                            <div class="form-grid">
                                <div class="form-group"><label>Profile Name *</label><input type="text" name="config_title" required value="<?php echo htmlspecialchars($edit_config->config_title ?? ''); ?>" placeholder="General SEO Profile"></div>
                                <div class="form-group"><label>Target Page Slug</label><input type="text" name="page_slug" value="<?php echo htmlspecialchars($edit_config->page_slug ?? 'home'); ?>" placeholder="home / login / student / parent"></div>
                                <div class="form-group"><label>Meta Title</label><input type="text" id="meta_title" name="meta_title" oninput="calcSeoScore()" value="<?php echo htmlspecialchars($edit_config->meta_title ?? ''); ?>" placeholder="Edu Nur-Lab - Smart Education ERP"></div>
                                <div class="form-group"><label>Meta Keywords</label><input type="text" id="meta_keywords" name="meta_keywords" oninput="calcSeoScore()" value="<?php echo htmlspecialchars($edit_config->meta_keywords ?? ''); ?>" placeholder="school erp, education management"></div>
                                <div class="form-group"><label>Canonical URL</label><input type="text" id="meta_canonical_url" name="meta_canonical_url" oninput="calcSeoScore()" value="<?php echo htmlspecialchars($edit_config->meta_canonical_url ?? ''); ?>" placeholder="https://edu.nur-lab.com/"></div>
                                <div class="form-group">
                                    <label>Robots Directive</label>
                                    <select name="robots_meta">
                                        <?php $rm = $edit_config->robots_meta ?? 'index, follow'; ?>
                                        <option value="index, follow" <?php echo $rm === 'index, follow' ? 'selected' : ''; ?>>index, follow (Recommended)</option>
                                        <option value="noindex, follow" <?php echo $rm === 'noindex, follow' ? 'selected' : ''; ?>>noindex, follow</option>
                                        <option value="noindex, nofollow" <?php echo $rm === 'noindex, nofollow' ? 'selected' : ''; ?>>noindex, nofollow</option>
                                    </select>
                                </div>
                                <div class="form-group"><label>Meta Author</label><input type="text" name="meta_author" value="<?php echo htmlspecialchars($edit_config->meta_author ?? 'Edu Nur-Lab'); ?>"></div>
                                <div class="form-group"><label>OG Image URL</label><input type="text" id="og_image" name="og_image" oninput="calcSeoScore()" value="<?php echo htmlspecialchars($edit_config->og_image ?? ''); ?>" placeholder="https://edu.nur-lab.com/uploads/hero_banner.jpg"></div>
                                <div class="form-group"><label>OG Title</label><input type="text" id="og_title" name="og_title" oninput="calcSeoScore()" value="<?php echo htmlspecialchars($edit_config->og_title ?? ''); ?>"></div>
                                <div class="form-group"><label>OG Description</label><input type="text" id="og_description" name="og_description" oninput="calcSeoScore()" value="<?php echo htmlspecialchars($edit_config->og_description ?? ''); ?>"></div>
                            </div>
                            <div class="form-group"><label>Meta Description</label><textarea id="meta_description" name="meta_description" rows="2" oninput="calcSeoScore()" placeholder="Write 140–160 characters..."><?php echo htmlspecialchars($edit_config->meta_description ?? ''); ?></textarea></div>
                            <div class="form-group">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                                    <label style="margin:0;">Schema Markup (JSON-LD)</label>
                                    <button type="button" onclick="autoSchema()" class="btn-sm" style="background:#eff6ff; color:#1d4ed8; border-color:#bfdbfe;"><i class="fa-solid fa-wand-magic-sparkles"></i> Auto-Generate</button>
                                </div>
                                <textarea id="schema_markup" name="schema_markup" rows="3" oninput="calcSeoScore()" style="font-family:monospace;"><?php echo htmlspecialchars($edit_config->schema_markup ?? ''); ?></textarea>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                                <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; color:#334155;">
                                    <input type="checkbox" name="is_active" value="1" <?php echo (!isset($edit_config) || !empty($edit_config->is_active)) ? 'checked' : ''; ?>> Set Profile Active
                                </label>
                                <button type="submit" name="save_seo_config" value="1" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save SEO Profile</button>
                            </div>
                        </form>
                    </div>

                    <!-- Saved Profiles -->
                    <div class="card-panel" style="padding:0; overflow:hidden;">
                        <div style="padding:16px 20px; border-bottom:1px solid #f1f5f9; font-weight:800; font-size:15px;">SEO Profiles Registry</div>
                        <div style="overflow-x:auto;">
                            <table>
                                <thead><tr><th>Profile</th><th>Meta Title</th><th>Status</th><th>Action</th></tr></thead>
                                <tbody>
                                    <?php if (empty($configs)): ?>
                                        <tr><td colspan="4" style="text-align:center; padding:26px; color:#94a3b8;">No SEO profiles created yet.</td></tr>
                                    <?php else: foreach ($configs as $cfg): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($cfg->config_title); ?></strong></td>
                                            <td><?php echo htmlspecialchars($cfg->meta_title ?? ''); ?></td>
                                            <td><?php echo !empty($cfg->is_active) ? '<span class="badge-active">Active</span>' : '<span class="badge-off">Inactive</span>'; ?></td>
                                            <td style="white-space:nowrap;">
                                                <a href="<?php echo site_url('admin/seo_settings?edit=' . intval($cfg->id)); ?>" class="btn-sm" style="background:#eff6ff; color:#1d4ed8;">Edit</a>
                                                <form method="POST" action="<?php echo site_url('admin/seo_settings'); ?>" style="display:inline;">
                                                    <input type="hidden" name="toggle_seo_id" value="<?php echo intval($cfg->id); ?>">
                                                    <button type="submit" class="btn-sm" style="background:#fef3c7; color:#b45309; border:none; cursor:pointer;">Toggle</button>
                                                </form>
                                                <form method="POST" action="<?php echo site_url('admin/seo_settings'); ?>" style="display:inline;" onsubmit="return confirm('Delete this SEO profile?');">
                                                    <input type="hidden" name="delete_seo_id" value="<?php echo intval($cfg->id); ?>">
                                                    <button type="submit" class="btn-sm" style="background:#fef2f2; color:#991b1b; border:none; cursor:pointer;">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- 301/302 Redirect Manager -->
                    <div class="card-panel">
                        <div class="card-title"><span><i class="fa-solid fa-shuffle" style="color:#d97706;"></i> 301/302 Redirect Manager</span></div>
                        <form method="POST" action="<?php echo site_url('admin/seo_settings'); ?>" style="margin-bottom:16px;">
                            <div style="display:grid; grid-template-columns:1fr 1fr 90px auto; gap:10px; align-items:end;">
                                <div class="form-group" style="margin:0;"><label>Source URL</label><input type="text" id="redirSourceInput" name="source_url" required placeholder="/old-page"></div>
                                <div class="form-group" style="margin:0;"><label>Target URL</label><input type="text" name="target_url" required placeholder="/new-page"></div>
                                <div class="form-group" style="margin:0;"><label>Type</label><select name="redirect_type"><option value="301">301</option><option value="302">302</option></select></div>
                                <button type="submit" name="save_redirect" value="1" class="btn-primary">Add</button>
                            </div>
                        </form>
                        <table>
                            <thead><tr><th>Source</th><th>Target</th><th>Type</th><th>Status</th><th>Action</th></tr></thead>
                            <tbody>
                                <?php if (empty($redirects)): ?>
                                    <tr><td colspan="5" style="text-align:center; padding:20px; color:#94a3b8;">No redirect rules added yet.</td></tr>
                                <?php else: foreach ($redirects as $redir): ?>
                                    <tr>
                                        <td style="font-family:monospace;"><?php echo htmlspecialchars($redir->source_url); ?></td>
                                        <td style="font-family:monospace;"><?php echo htmlspecialchars($redir->target_url); ?></td>
                                        <td><strong><?php echo intval($redir->redirect_type); ?></strong></td>
                                        <td><?php echo !empty($redir->is_active) ? '<span class="badge-active">Active</span>' : '<span class="badge-off">Inactive</span>'; ?></td>
                                        <td style="white-space:nowrap;">
                                            <form method="POST" action="<?php echo site_url('admin/seo_settings'); ?>" style="display:inline;">
                                                <input type="hidden" name="toggle_redir_id" value="<?php echo intval($redir->id); ?>">
                                                <button type="submit" class="btn-sm" style="background:#fef3c7; color:#b45309; border:none; cursor:pointer;">Toggle</button>
                                            </form>
                                            <form method="POST" action="<?php echo site_url('admin/seo_settings'); ?>" style="display:inline;" onsubmit="return confirm('Delete redirect rule?');">
                                                <input type="hidden" name="delete_redir_id" value="<?php echo intval($redir->id); ?>">
                                                <button type="submit" class="btn-sm" style="background:#fef2f2; color:#991b1b; border:none; cursor:pointer;">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- 404 Broken Link Monitor -->
                    <div class="card-panel">
                        <div class="card-title"><span><i class="fa-solid fa-link-slash" style="color:#dc2626;"></i> 404 Broken Link Monitor</span></div>
                        <table>
                            <thead><tr><th>Missing Path</th><th style="text-align:right;">Hits</th><th>Last Seen</th><th>Action</th></tr></thead>
                            <tbody>
                                <?php if (empty($logs_404)): ?>
                                    <tr><td colspan="4" style="text-align:center; padding:20px; color:#94a3b8;">No 404 broken links recorded.</td></tr>
                                <?php else: foreach ($logs_404 as $b): ?>
                                    <tr>
                                        <td style="font-family:monospace; font-size:12px; color:#991b1b;"><?php echo htmlspecialchars($b->path); ?></td>
                                        <td style="text-align:right; font-weight:700;"><?php echo intval($b->hits); ?></td>
                                        <td style="font-size:11.5px; color:#64748b; white-space:nowrap;"><?php echo date('d M, H:i', strtotime($b->last_seen)); ?></td>
                                        <td style="white-space:nowrap;">
                                            <button type="button" class="btn-sm" style="background:#eff6ff; color:#1d4ed8;" onclick="document.getElementById('redirSourceInput').value='<?php echo htmlspecialchars($b->path, ENT_QUOTES); ?>'; document.getElementById('redirSourceInput').focus();">Redirect</button>
                                            <form method="POST" action="<?php echo site_url('admin/seo_settings'); ?>" style="display:inline;">
                                                <input type="hidden" name="clear_404_id" value="<?php echo intval($b->id); ?>">
                                                <button type="submit" class="btn-sm" style="background:#f1f5f9; color:#334155; border:none; cursor:pointer;">Clear</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Sidebar: Health Meter & Live Bot Crawl Tracker -->
                <div>
                    <div class="card-panel">
                        <div class="card-title">
                            <span><i class="fa-solid fa-gauge-high" style="color:#059669;"></i> SEO Health Score</span>
                            <span id="seoScoreVal" style="font-weight:800; color:#059669;">0%</span>
                        </div>
                        <div class="score-track"><div id="seoScoreBar" class="score-bar"></div></div>
                        <div id="seoScoreLabel" style="font-size:12.5px; font-weight:700; color:#475569; margin-bottom:12px;">Calculating...</div>
                        <ul id="seoTips" style="font-size:12.5px; color:#64748b; padding-left:18px; line-height:1.7; margin:0;"></ul>
                    </div>

                    <!-- Live Google SERP Preview -->
                    <div class="card-panel">
                        <div class="card-title"><span><i class="fa-brands fa-google" style="color:#2563eb;"></i> Live Google SERP Preview</span></div>
                        <div style="border:1px solid #e2e8f0; border-radius:10px; padding:14px; background:#fff;">
                            <div id="serpUrl" style="font-size:12px; color:#15803d; margin-bottom:3px; word-break:break-all;"><?php echo htmlspecialchars(base_url()); ?></div>
                            <div id="serpTitle" style="font-size:17px; color:#1d4ed8; font-weight:600; line-height:1.3; margin-bottom:4px;">Edu Nur-Lab - Smart Education ERP</div>
                            <div id="serpDesc" style="font-size:13px; color:#475569; line-height:1.5;">All-in-one school and institution management solution.</div>
                        </div>
                    </div>

                    <!-- Live Social Share Card Preview (OG / WhatsApp / Facebook) -->
                    <div class="card-panel">
                        <div class="card-title"><span><i class="fa-solid fa-share-nodes" style="color:#0891b2;"></i> Social Share Card Preview</span></div>
                        <div style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; background:#f8fafc;">
                            <div style="height:120px; background:linear-gradient(135deg,#0b1120,#0f766e); display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                <img id="ogPreviewImg" src="<?php echo htmlspecialchars($edit_config->og_image ?? base_url('uploads/hero_banner.jpg')); ?>" alt="OG Preview" style="width:100%; height:100%; object-fit:cover;">
                            </div>
                            <div style="padding:12px 14px;">
                                <div style="font-size:11px; color:#64748b; text-transform:uppercase; font-weight:700;"><?php echo htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'edu.nur-lab.com'); ?></div>
                                <div id="ogPreviewTitle" style="font-size:14.5px; font-weight:800; color:#0f172a; margin-top:2px;">Edu Nur-Lab - Smart Education ERP</div>
                                <div id="ogPreviewDesc" style="font-size:12.5px; color:#475569; margin-top:2px;">All-in-one school and institution management solution.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Sitemap Generator -->
                    <div class="card-panel">
                        <div class="card-title"><span><i class="fa-solid fa-sitemap" style="color:#0284c7;"></i> XML Sitemap Generator</span></div>
                        <div style="font-size:12.5px; color:#64748b; margin-bottom:12px;">
                            Status: <strong><?php echo !empty($sitemap_exists) ? '<span style="color:#059669;">Generated</span>' : '<span style="color:#d97706;">Not Generated</span>'; ?></strong><br>
                            Last Updated: <?php echo htmlspecialchars($sitemap_updated ?? 'Never'); ?>
                        </div>
                        <form method="POST" action="<?php echo site_url('admin/seo_settings'); ?>" style="display:flex; gap:8px; flex-wrap:wrap;">
                            <button type="submit" name="generate_sitemap" value="1" class="btn-primary"><i class="fa-solid fa-wand-magic-sparkles"></i> Generate sitemap.xml</button>
                            <?php if (!empty($sitemap_exists)): ?>
                                <a href="<?php echo base_url('sitemap.xml'); ?>" target="_blank" class="btn-sm" style="background:#f1f5f9; color:#334155; padding:10px 14px;">View XML</a>
                            <?php endif; ?>
                        </form>
                    </div>

                    <!-- robots.txt Editor -->
                    <div class="card-panel">
                        <div class="card-title"><span><i class="fa-solid fa-file-code" style="color:#334155;"></i> robots.txt Editor</span></div>
                        <form method="POST" action="<?php echo site_url('admin/seo_settings'); ?>">
                            <textarea name="robots_content" rows="5" style="width:100%; font-family:monospace; font-size:12px; padding:10px; border:1px solid #cbd5e1; border-radius:8px; margin-bottom:10px;"><?php echo htmlspecialchars($robots_content ?? ''); ?></textarea>
                            <button type="submit" name="save_robots" value="1" class="btn-primary" style="width:100%;"><i class="fa-solid fa-floppy-disk"></i> Save robots.txt</button>
                        </form>
                    </div>

                    <div class="card-panel">
                        <div class="card-title"><span><i class="fa-solid fa-spider" style="color:#7c3aed;"></i> Live Bot Crawl Tracker</span></div>
                        <?php if (empty($crawlers)): ?>
                            <div style="text-align:center; padding:24px; color:#94a3b8; font-size:13px;">No search engine crawler visits logged yet.</div>
                        <?php else: foreach ($crawlers as $bot): ?>
                            <div style="padding:10px 0; border-bottom:1px solid #f1f5f9;">
                                <div style="display:flex; justify-content:space-between; font-size:12.5px;">
                                    <strong style="color:#0f172a;"><i class="fa-solid fa-robot" style="color:#7c3aed;"></i> <?php echo htmlspecialchars($bot->browser ?: 'Bot'); ?></strong>
                                    <span style="color:#64748b; font-size:11.5px;"><?php echo date('d M, H:i', strtotime($bot->visited_at)); ?></span>
                                </div>
                                <div style="font-family:monospace; font-size:12px; color:#475569; margin-top:3px;"><?php echo htmlspecialchars($bot->request_path); ?></div>
                                <div style="font-size:11px; color:#94a3b8;">IP: <?php echo htmlspecialchars($bot->ip_address); ?></div>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
            </div>
        </main>
        <footer class="admin-footer">&copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.</footer>
    </div>
    <script>
        function autoSchema() {
            const title = document.getElementById('meta_title').value || 'Edu Nur-Lab';
            const desc = document.getElementById('meta_description').value || 'Smart Education ERP Platform';
            const schema = {
                "@context": "https://schema.org",
                "@type": "WebSite",
                "name": title,
                "url": "<?php echo rtrim(base_url(), '/'); ?>",
                "description": desc
            };
            document.getElementById('schema_markup').value = JSON.stringify(schema, null, 2);
            calcSeoScore();
        }
        function calcSeoScore() {
            let score = 0, tips = [];
            const t = (document.getElementById('meta_title').value || '').trim();
            const d = (document.getElementById('meta_description').value || '').trim();
            const k = (document.getElementById('meta_keywords').value || '').trim();
            const c = (document.getElementById('meta_canonical_url').value || '').trim();
            const s = (document.getElementById('schema_markup').value || '').trim();
            if (t.length >= 20 && t.length <= 70) score += 25; else tips.push('Keep Meta Title between 20–70 characters.');
            if (d.length >= 80 && d.length <= 170) score += 25; else tips.push('Aim for a 80–170 character Meta Description.');
            if (k.length > 5) score += 15; else tips.push('Add relevant Meta Keywords.');
            if (c.startsWith('http')) score += 15; else tips.push('Set a Canonical URL starting with https://.');
            if (s.length > 10) score += 20; else tips.push('Click Auto-Generate to add JSON-LD Schema.');
            document.getElementById('seoScoreVal').textContent = score + '%';
            document.getElementById('seoScoreBar').style.width = score + '%';
            document.getElementById('seoScoreLabel').textContent = score >= 80 ? 'Excellent SEO Setup' : (score >= 50 ? 'Good — a few tweaks left' : 'Needs Optimization');
            document.getElementById('seoTips').innerHTML = tips.length ? tips.map(x => '<li>' + x + '</li>').join('') : '<li style="color:#059669;">All core SEO checks look great!</li>';
            document.getElementById('serpTitle').textContent = t || 'Edu Nur-Lab - Smart Education ERP';
            document.getElementById('serpDesc').textContent = d || 'All-in-one school and institution management solution.';
            document.getElementById('serpUrl').textContent = c || '<?php echo rtrim(base_url(), '/'); ?>/';
            const ot = (document.getElementById('og_title')?.value || '').trim() || t || 'Edu Nur-Lab - Smart Education ERP';
            const od = (document.getElementById('og_description')?.value || '').trim() || d || 'All-in-one school and institution management solution.';
            const oi = (document.getElementById('og_image')?.value || '').trim();
            document.getElementById('ogPreviewTitle').textContent = ot;
            document.getElementById('ogPreviewDesc').textContent = od;
            if (oi && oi.startsWith('http')) { document.getElementById('ogPreviewImg').src = oi; }
        }
        calcSeoScore();
    </script>
</body>
</html>
