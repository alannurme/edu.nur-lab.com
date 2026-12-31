<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Google Analytics & Integrations')); ?>
    <style>
        .content-container { padding: 30px; flex: 1; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 20px; }
        .grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
        .card-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
        .card-panel h3 { font-size: 15px; font-weight: 800; color: #0f172a; margin: 0 0 14px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9; }
        .form-label { display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.04em; }
        .form-input { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; outline: none; }
        .form-input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .btn-save { background: #2563eb; color: #fff; border: none; padding: 10px 18px; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer; white-space: nowrap; }
        .btn-save:hover { background: #1d4ed8; }
        .hint { font-size: 12px; color: #64748b; margin-top: 8px; }
        @media (max-width: 900px) { .grid-2 { grid-template-columns: 1fr; } }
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
                <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 0;">Google Analytics &amp; Integrations</h2>
                <p style="font-size: 13.5px; color: #64748b; margin-top: 4px;">Manage Google Analytics, Search Console, Bing Webmaster verification &amp; custom header scripts (auto-injected into frontend <code>&lt;head&gt;</code>).</p>
            </div>

            <div class="grid-2">
                <div class="card-panel">
                    <h3><i class="fa-solid fa-chart-line" style="color:#2563eb;"></i> Google Analytics (GA4)</h3>
                    <form method="POST" action="<?php echo site_url('admin/google_analytics'); ?>">
                        <label class="form-label">Measurement ID</label>
                        <div style="display:flex; gap:8px;">
                            <input type="text" name="seo_google_analytics" value="<?php echo htmlspecialchars($integrations['seo_google_analytics'] ?? ''); ?>" placeholder="G-XXXXXXXXXX" class="form-input">
                            <button type="submit" name="save_ga" value="1" class="btn-save"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                        </div>
                        <div class="hint">Starts with <code>G-</code> (pasting the full gtag snippet also auto-extracts the ID).</div>
                    </form>
                </div>

                <div class="card-panel">
                    <h3><i class="fa-brands fa-google" style="color:#ea4335;"></i> Google Search Console</h3>
                    <form method="POST" action="<?php echo site_url('admin/google_analytics'); ?>">
                        <label class="form-label">Verification Code</label>
                        <div style="display:flex; gap:8px;">
                            <input type="text" name="seo_search_console" value="<?php echo htmlspecialchars($integrations['seo_search_console'] ?? ''); ?>" placeholder="google-site-verification content" class="form-input">
                            <button type="submit" name="save_sc" value="1" class="btn-save"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                        </div>
                        <div class="hint">Paste the <code>content</code> value or full <code>&lt;meta&gt;</code> tag.</div>
                    </form>
                </div>

                <div class="card-panel">
                    <h3><i class="fa-brands fa-microsoft" style="color:#0284c7;"></i> Bing Webmaster Tools</h3>
                    <form method="POST" action="<?php echo site_url('admin/google_analytics'); ?>">
                        <label class="form-label">Verification Code</label>
                        <div style="display:flex; gap:8px;">
                            <input type="text" name="seo_bing_webmaster" value="<?php echo htmlspecialchars($integrations['seo_bing_webmaster'] ?? ''); ?>" placeholder="msvalidate.01 content" class="form-input">
                            <button type="submit" name="save_bing" value="1" class="btn-save"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                        </div>
                        <div class="hint">Paste the <code>content</code> value or full <code>&lt;meta&gt;</code> tag.</div>
                    </form>
                </div>

                <div class="card-panel">
                    <h3><i class="fa-solid fa-code" style="color:#059669;"></i> Custom Header Scripts</h3>
                    <form method="POST" action="<?php echo site_url('admin/google_analytics'); ?>">
                        <label class="form-label">Scripts for &lt;head&gt;</label>
                        <textarea name="seo_custom_header_scripts" rows="4" class="form-input" style="font-family: monospace; margin-bottom: 10px;" placeholder="<!-- Facebook Pixel, GTM, etc. -->"><?php echo htmlspecialchars($integrations['seo_custom_header_scripts'] ?? ''); ?></textarea>
                        <button type="submit" name="save_scripts" value="1" class="btn-save" style="width:100%;"><i class="fa-solid fa-floppy-disk"></i> Save Custom Scripts</button>
                    </form>
                </div>
            </div>

            <!-- Setup Guide (matching nur-lab.com) -->
            <div class="card-panel" style="margin-top: 24px;">
                <h3><i class="fa-solid fa-circle-info" style="color:#2563eb;"></i> Guide — Where to Get These IDs</h3>
                <p style="font-size:13px; color:#64748b; margin-bottom:16px;">Follow the steps below to find each value, paste it above and click Save. You can paste either the ID/code or the full meta/script tag — it will be extracted automatically.</p>
                <div class="grid-2">
                    <div style="border:1px solid #e2e8f0; border-radius:12px; padding:16px; background:#f8fafc;">
                        <h4 style="font-size:14px; font-weight:800; color:#0f172a; margin:0 0 8px;">Google Analytics ID (<code>G-XXXXXXXXXX</code>)</h4>
                        <ol style="font-size:12.5px; color:#475569; padding-left:18px; line-height:1.7; margin:0;">
                            <li>Open <a href="https://analytics.google.com/" target="_blank" rel="noopener">analytics.google.com</a> and select your property.</li>
                            <li>Go to <strong>Admin → Data streams → Web</strong>.</li>
                            <li>Copy the <strong>Measurement ID</strong> (<code>G-...</code>) and paste above.</li>
                        </ol>
                    </div>
                    <div style="border:1px solid #e2e8f0; border-radius:12px; padding:16px; background:#f8fafc;">
                        <h4 style="font-size:14px; font-weight:800; color:#0f172a; margin:0 0 8px;">Search Console Tag</h4>
                        <ol style="font-size:12.5px; color:#475569; padding-left:18px; line-height:1.7; margin:0;">
                            <li>Open <a href="https://search.google.com/search-console/" target="_blank" rel="noopener">search.google.com/search-console</a> and add your property.</li>
                            <li>Choose the <strong>HTML tag</strong> verification method.</li>
                            <li>Paste the <code>content</code> value or full <code>&lt;meta&gt;</code> tag and click Save.</li>
                        </ol>
                    </div>
                    <div style="border:1px solid #e2e8f0; border-radius:12px; padding:16px; background:#f8fafc;">
                        <h4 style="font-size:14px; font-weight:800; color:#0f172a; margin:0 0 8px;">Bing Webmaster Code</h4>
                        <ol style="font-size:12.5px; color:#475569; padding-left:18px; line-height:1.7; margin:0;">
                            <li>Open <a href="https://www.bing.com/webmasters" target="_blank" rel="noopener">bing.com/webmasters</a> and add your site.</li>
                            <li>Choose <strong>HTML Meta Tag</strong> verification.</li>
                            <li>Paste the <code>content</code> value or full <code>&lt;meta&gt;</code> tag above and save.</li>
                        </ol>
                    </div>
                    <div style="border:1px solid #e2e8f0; border-radius:12px; padding:16px; background:#f8fafc;">
                        <h4 style="font-size:14px; font-weight:800; color:#0f172a; margin:0 0 8px;">Custom Header Scripts</h4>
                        <ol style="font-size:12.5px; color:#475569; padding-left:18px; line-height:1.7; margin:0;">
                            <li>Paste Facebook Pixel, TikTok Pixel, GTM or other trusted <code>&lt;script&gt;</code> tags.</li>
                            <li>Automatically output inside <code>&lt;head&gt;</code> on the frontend.</li>
                            <li>Only paste trusted code.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </main>
        <footer class="admin-footer">&copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.</footer>
    </div>
</body>
</html>
