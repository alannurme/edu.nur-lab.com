<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Allowed File Settings & Permissions')); ?>
    <style>
        .stats-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card-box {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 18px 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.04);
        }
        .stat-icon-wrapper {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .settings-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03);
            margin-bottom: 24px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            display: block;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #1e293b;
            outline: none;
            transition: border 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .category-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            transition: all 0.2s;
        }
        .category-card:hover {
            background: #ffffff;
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        /* Toggle Switch iOS Style */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 48px;
            height: 26px;
            flex-shrink: 0;
        }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .toggle-slider {
            position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
            background-color: #cbd5e1; transition: .3s; border-radius: 30px;
        }
        .toggle-slider:before {
            position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px;
            background-color: white; transition: .3s; border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        input:checked + .toggle-slider { background: linear-gradient(135deg, #2563eb, #1d4ed8); }
        input:checked + .toggle-slider:before { transform: translateX(22px); }

        .preset-badge {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #dbeafe;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s;
            margin-right: 6px;
            margin-bottom: 6px;
        }
        .preset-badge:hover {
            background: #2563eb;
            color: #ffffff;
        }

        .ext-pill {
            display: inline-block;
            background: #f1f5f9;
            color: #334155;
            font-family: monospace;
            font-weight: 700;
            font-size: 12px;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            margin-right: 4px;
            margin-bottom: 4px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(37,99,235,0.25);
            transition: all 0.2s;
        }
        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(37,99,235,0.35);
        }
    </style>
</head>
<body>
    <?php $this->load->view('admin/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('admin/includes/header'); ?>

        <main class="content-container">
            <div style="margin-bottom: 24px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;">
                <div>
                    <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Allowed File Settings & Permissions</h1>
                    <p style="color:#64748b; font-size:14px;">Manage global file upload rules, allowed file extensions, and file size limits for institution users.</p>
                </div>
            </div>

            <?php if (!empty($success)): ?>
                <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600; display:flex; align-items:center; gap:10px;">
                    <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                </div>
            <?php endif; ?>

            <?php
            $raw_ext = $settings->allowed_file_types ?? 'jpg, jpeg, png, gif, pdf, doc, docx, xls, xlsx, ppt, pptx, zip, txt, csv, mp4';
            $ext_list = array_filter(array_map('trim', explode(',', $raw_ext)));
            $ext_count = count($ext_list);
            $max_size = intval($settings->max_upload_size ?? 10);
            ?>

            <!-- Stats Summary Cards -->
            <div class="stats-summary-grid">
                <div class="stat-card-box">
                    <div>
                        <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Allowed Extensions</div>
                        <div style="font-size:24px; font-weight:800; color:#0f172a; margin-top:2px;"><?php echo $ext_count; ?> Types</div>
                    </div>
                    <div class="stat-icon-wrapper" style="background:#eff6ff; color:#2563eb;">
                        <i class="fa-solid fa-file-shield"></i>
                    </div>
                </div>
                <div class="stat-card-box">
                    <div>
                        <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Max Upload Limit</div>
                        <div style="font-size:24px; font-weight:800; color:#16a34a; margin-top:2px;"><?php echo $max_size; ?> MB</div>
                    </div>
                    <div class="stat-icon-wrapper" style="background:#dcfce7; color:#16a34a;">
                        <i class="fa-solid fa-hard-drive"></i>
                    </div>
                </div>
                <div class="stat-card-box">
                    <div>
                        <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Permission Status</div>
                        <div style="font-size:24px; font-weight:800; color:#d97706; margin-top:2px;">Active Control</div>
                    </div>
                    <div class="stat-icon-wrapper" style="background:#fffbeb; color:#d97706;">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                </div>
            </div>

            <form action="<?php echo site_url('admin/file_settings'); ?>" method="POST">
                <!-- File Categories Permission Cards -->
                <div class="settings-card">
                    <h3 style="font-size:16px; font-weight:800; color:#0f172a; margin-bottom:6px;"><i class="fa-solid fa-layer-group" style="color:#2563eb;"></i> Allowed File Categories</h3>
                    <p style="font-size:13px; color:#64748b; margin-bottom:16px;">Enable or disable major categories of file uploads across institution portals.</p>

                    <div class="category-grid">
                        <!-- Image Category -->
                        <div class="category-card">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <div style="width:38px; height:38px; border-radius:10px; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; font-size:16px;">
                                    <i class="fa-solid fa-image"></i>
                                </div>
                                <div>
                                    <strong style="font-size:14px; color:#0f172a;">Image Uploads</strong>
                                    <div style="font-size:11.5px; color:#64748b;">JPG, PNG, GIF, WEBP, SVG</div>
                                </div>
                            </div>
                            <label class="toggle-switch" title="Allow/Disallow Image Uploads">
                                <input type="checkbox" name="allow_image_uploads" value="1" <?php echo (($settings->allow_image_uploads ?? 1) ? 'checked' : ''); ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <!-- Documents Category -->
                        <div class="category-card">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <div style="width:38px; height:38px; border-radius:10px; background:#dcfce7; color:#16a34a; display:flex; align-items:center; justify-content:center; font-size:16px;">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </div>
                                <div>
                                    <strong style="font-size:14px; color:#0f172a;">Document Uploads</strong>
                                    <div style="font-size:11.5px; color:#64748b;">PDF, DOC, DOCX, XLS, PPT, TXT</div>
                                </div>
                            </div>
                            <label class="toggle-switch" title="Allow/Disallow Document Uploads">
                                <input type="checkbox" name="allow_document_uploads" value="1" <?php echo (($settings->allow_document_uploads ?? 1) ? 'checked' : ''); ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <!-- Compressed Archives Category -->
                        <div class="category-card">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <div style="width:38px; height:38px; border-radius:10px; background:#fffbeb; color:#d97706; display:flex; align-items:center; justify-content:center; font-size:16px;">
                                    <i class="fa-solid fa-file-zipper"></i>
                                </div>
                                <div>
                                    <strong style="font-size:14px; color:#0f172a;">Archive Uploads</strong>
                                    <div style="font-size:11.5px; color:#64748b;">ZIP, RAR, 7Z, TAR, GZ</div>
                                </div>
                            </div>
                            <label class="toggle-switch" title="Allow/Disallow Archive Uploads">
                                <input type="checkbox" name="allow_archive_uploads" value="1" <?php echo (($settings->allow_archive_uploads ?? 1) ? 'checked' : ''); ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <!-- Media Video/Audio Category -->
                        <div class="category-card">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <div style="width:38px; height:38px; border-radius:10px; background:#f3e8ff; color:#9333ea; display:flex; align-items:center; justify-content:center; font-size:16px;">
                                    <i class="fa-solid fa-video"></i>
                                </div>
                                <div>
                                    <strong style="font-size:14px; color:#0f172a;">Audio & Video Media</strong>
                                    <div style="font-size:11.5px; color:#64748b;">MP4, MP3, WAV, AVI, WEBM</div>
                                </div>
                            </div>
                            <label class="toggle-switch" title="Allow/Disallow Media Uploads">
                                <input type="checkbox" name="allow_media_uploads" value="1" <?php echo (($settings->allow_media_uploads ?? 1) ? 'checked' : ''); ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Custom Extensions & Upload Limit Card -->
                <div class="settings-card">
                    <h3 style="font-size:16px; font-weight:800; color:#0f172a; margin-bottom:6px;"><i class="fa-solid fa-sliders" style="color:#2563eb;"></i> Allowed File Extensions & Size Limits</h3>
                    <p style="font-size:13px; color:#64748b; margin-bottom:20px;">Specify exact file extension formats separated by commas and set maximum file upload size per file.</p>

                    <div style="display:grid; grid-template-columns: 3fr 1fr; gap:20px; align-items:start;" class="form-grid">
                        <div>
                            <label class="form-label">Allowed Extensions (Comma-Separated)</label>
                            <input type="text" id="allowedExtInput" name="allowed_file_types" class="form-control" value="<?php echo html_escape($raw_ext); ?>" placeholder="e.g. jpg, png, pdf, docx, zip" required onkeyup="updatePillsPreview()">
                            <div style="font-size:12px; color:#64748b; margin-top:6px;">Only files matching these extensions will be accepted when users upload files.</div>

                            <!-- Quick Preset Add Buttons -->
                            <div style="margin-top:14px;">
                                <span style="font-size:12px; font-weight:700; color:#475569; display:block; margin-bottom:6px;">Quick Extension Presets:</span>
                                <button type="button" class="preset-badge" onclick="addPreset('jpg, jpeg, png, gif, webp, svg')"><i class="fa-solid fa-plus"></i> Images</button>
                                <button type="button" class="preset-badge" onclick="addPreset('pdf, doc, docx, xls, xlsx, ppt, pptx, txt, csv')"><i class="fa-solid fa-plus"></i> Documents</button>
                                <button type="button" class="preset-badge" onclick="addPreset('zip, rar, 7z, tar, gz')"><i class="fa-solid fa-plus"></i> Archives</button>
                                <button type="button" class="preset-badge" onclick="addPreset('mp3, mp4, wav, avi, webm')"><i class="fa-solid fa-plus"></i> Media</button>
                                <button type="button" class="preset-badge" style="background:#fef2f2; color:#dc2626; border-color:#fecaca;" onclick="resetDefaults()"><i class="fa-solid fa-rotate-left"></i> Reset Defaults</button>
                            </div>

                            <!-- Extension Pills Preview -->
                            <div style="margin-top:16px; background:#f8fafc; padding:14px; border-radius:12px; border:1px solid #e2e8f0;">
                                <div style="font-size:11.5px; font-weight:800; color:#64748b; text-transform:uppercase; margin-bottom:8px;">Active Allowed Extension List Preview:</div>
                                <div id="pillsContainer">
                                    <?php foreach ($ext_list as $ext): ?>
                                        <span class="ext-pill">.<?php echo html_escape(trim($ext)); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="form-label">Max File Upload Limit (MB)</label>
                            <div style="position:relative;">
                                <input type="number" name="max_upload_size" class="form-control" value="<?php echo $max_size; ?>" min="1" max="500" required style="font-weight:800; font-size:16px; color:#2563eb;">
                                <span style="position:absolute; right:14px; top:50%; transform:translateY(-50%); font-size:13px; font-weight:700; color:#64748b;">MB</span>
                            </div>
                            <div style="font-size:12px; color:#64748b; margin-top:6px;">Maximum file size allowed per single upload. (Server PHP upload max limit applies).</div>
                        </div>
                    </div>

                    <div style="margin-top:28px; border-top:1px solid #f1f5f9; padding-top:20px;">
                        <button type="submit" class="btn-submit">
                            <i class="fa-solid fa-floppy-disk"></i> Save File Upload Settings
                        </button>
                    </div>
                </div>
            </form>
        </main>
        <?php $this->load->view('admin/includes/footer'); ?>
    </div>

    <script>
        function updatePillsPreview() {
            const inputVal = document.getElementById('allowedExtInput').value;
            const container = document.getElementById('pillsContainer');
            container.innerHTML = '';

            const arr = inputVal.split(',').map(s => s.trim().replace(/^\./, '')).filter(s => s.length > 0);
            const uniqueArr = [...new Set(arr)];

            if (uniqueArr.length === 0) {
                container.innerHTML = '<span style="font-size:12px; color:#94a3b8;">No file extensions specified</span>';
                return;
            }

            uniqueArr.forEach(ext => {
                const pill = document.createElement('span');
                pill.className = 'ext-pill';
                pill.innerText = '.' + ext;
                container.appendChild(pill);
            });
        }

        function addPreset(presetStr) {
            const input = document.getElementById('allowedExtInput');
            let current = input.value.split(',').map(s => s.trim()).filter(s => s.length > 0);
            let presets = presetStr.split(',').map(s => s.trim()).filter(s => s.length > 0);

            let combined = [...new Set([...current, ...presets])];
            input.value = combined.join(', ');
            updatePillsPreview();
        }

        function resetDefaults() {
            const input = document.getElementById('allowedExtInput');
            input.value = 'jpg, jpeg, png, gif, pdf, doc, docx, xls, xlsx, ppt, pptx, zip, txt, csv, mp4';
            updatePillsPreview();
        }
    </script>
</body>
</html>
