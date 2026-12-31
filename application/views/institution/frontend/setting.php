<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Frontend Settings', 'institution' => $institution)); ?>
    <style>
        .settings-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 28px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            margin-bottom: 24px;
        }
        .settings-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 16px;
            margin-bottom: 24px;
            border-bottom: 1px solid #f1f5f9;
        }
        .settings-header h3 {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .form-grid-2 { grid-template-columns: 1fr; }
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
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
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .btn-submit {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-submit:hover { opacity: 0.95; }
        .preview-img {
            max-height: 80px;
            border-radius: 8px;
            margin-top: 8px;
            border: 1px solid #e2e8f0;
        }
        .source-tabs {
            display: inline-flex;
            background: #f1f5f9;
            padding: 3px;
            border-radius: 10px;
            gap: 4px;
            margin-bottom: 12px;
            border: 1px solid #e2e8f0;
        }

        .source-tab-btn {
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            padding: 6px 14px;
            border-radius: 8px;
            border: none;
            background: transparent;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .source-tab-btn.active {
            background: #ffffff;
            color: #2563eb;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .source-tab-btn:hover:not(.active) {
            color: #1e293b;
        }

        .fm-selected-box {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f8fafc;
            border: 1.5px dashed #cbd5e1;
            padding: 10px 14px;
            border-radius: 10px;
            min-height: 48px;
        }

        .fm-modal-backdrop {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .fm-modal-dialog {
            background: #ffffff;
            width: 100%;
            max-width: 720px;
            max-height: 85vh;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .fm-modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .fm-modal-header h4 {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        .fm-modal-body {
            padding: 20px 24px;
            overflow-y: auto;
            flex: 1;
        }

        .fm-modal-footer {
            padding: 14px 24px;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .fm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 14px;
            margin-top: 10px;
        }

        .fm-grid-item {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #ffffff;
        }

        .fm-grid-item:hover {
            border-color: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.12);
        }

        .fm-grid-item img {
            width: 100%;
            height: 80px;
            object-fit: contain;
            border-radius: 6px;
            margin-bottom: 8px;
        }

        .fm-modal-search-box {
            position: relative;
            margin-bottom: 18px;
            width: 100%;
        }

        .fm-modal-search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
            pointer-events: none;
        }

        .fm-modal-search-box input {
            width: 100%;
            padding: 10px 14px 10px 40px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13.5px;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        .fm-modal-search-box input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .fm-grid-item .fm-item-name {
            font-size: 11.5px;
            font-weight: 600;
            color: #334155;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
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
                        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Frontend Settings</h1>
                        <p style="color:#64748b; font-size:14px;">Configure homepage branding, hero banner content, about info, and social profiles.</p>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600; display:flex; align-items:center; gap:10px;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div style="background:#fee2e2; color:#b91c1c; border:1px solid #fca5a5; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600; display:flex; align-items:center; gap:10px;">
                        <i class="fa-solid fa-circle-exclamation"></i> <?php echo html_escape($error); ?>
                    </div>
                <?php endif; ?>

                <form action="<?php echo site_url('institution/frontend_setting'); ?>" method="POST" enctype="multipart/form-data">
                    <!-- Hero Section Card -->
                    <div class="settings-card">
                        <div class="settings-header">
                            <h3><i class="fa-solid fa-flag" style="color:#2563eb;"></i> Hero Banner Section</h3>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Hero Banner Title</label>
                                <input type="text" name="hero_title" class="form-control" value="<?php echo html_escape($setting->hero_title ?? ''); ?>" placeholder="e.g. Welcome to Ideal Academy">
                            </div>
                            <div class="form-group">
                                <label>Hero Button Text</label>
                                <input type="text" name="hero_button_text" class="form-control" value="<?php echo html_escape($setting->hero_button_text ?? ''); ?>" placeholder="e.g. Portal Login">
                            </div>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Hero Subtitle / Tagline</label>
                                <textarea name="hero_subtitle" class="form-control" rows="3"><?php echo html_escape($setting->hero_subtitle ?? ''); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Hero Button Target URL</label>
                                <input type="text" name="hero_button_url" class="form-control" value="<?php echo html_escape($setting->hero_button_url ?? ''); ?>" placeholder="e.g. institution/login">
                                
                                <div style="margin-top:16px;">
                                    <label>Hero Image</label>
                                    <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 12px;">
                                        <div style="width: 60px; height: 48px; border-radius: 10px; border: 1.5px solid #cbd5e1; background: #f8fafc; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 2px;" id="hero_current_preview_box">
                                            <?php if (!empty($setting->hero_image) && file_exists(FCPATH . 'uploads/' . $setting->hero_image)): ?>
                                                <img src="<?php echo base_url('uploads/' . $setting->hero_image); ?>" alt="Hero" style="width: 100%; height: 100%; object-fit: cover;" id="hero_current_img">
                                            <?php else: ?>
                                                <i class="fa-regular fa-image" style="color: #94a3b8; font-size: 20px;"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div style="font-size: 12px; color: #64748b;">
                                            Current: <strong id="hero_current_name"><?php echo !empty($setting->hero_image) ? htmlspecialchars(basename($setting->hero_image)) : 'No Image'; ?></strong>
                                        </div>
                                    </div>

                                    <!-- Source Tabs -->
                                    <div class="source-tabs">
                                        <button type="button" class="source-tab-btn active" id="hero_tab_local" onclick="switchUploadSource('hero', 'local')">
                                            <i class="fa-solid fa-desktop"></i> Upload Local File
                                        </button>
                                        <button type="button" class="source-tab-btn" id="hero_tab_fm" onclick="switchUploadSource('hero', 'fm')">
                                            <i class="fa-solid fa-folder-open"></i> Choose File Manager
                                        </button>
                                    </div>

                                    <!-- Mode 1: Local Input -->
                                    <div id="hero_source_local">
                                        <input type="file" name="hero_image" accept="image/*" class="form-control" style="font-size: 13px;">
                                    </div>

                                    <!-- Mode 2: File Manager Input -->
                                    <div id="hero_source_fm" style="display: none;">
                                        <input type="hidden" name="hero_image_file_manager" id="hero_fm_value" value="">
                                        <div class="fm-selected-box">
                                            <button type="button" class="btn-submit" style="padding: 7px 14px; font-size: 12.5px; border-radius: 8px;" onclick="openFmModal('hero')">
                                                <i class="fa-solid fa-images"></i> Select from File Manager
                                            </button>
                                            <span id="hero_fm_selected_label" style="font-size: 12px; font-weight: 600; color: #64748b;">No file selected</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- About Campus Card -->
                    <div class="settings-card">
                        <div class="settings-header">
                            <h3><i class="fa-solid fa-building-columns" style="color:#059669;"></i> About Campus Section</h3>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>About Title</label>
                                <input type="text" name="about_title" class="form-control" value="<?php echo html_escape($setting->about_title ?? ''); ?>" placeholder="e.g. About Our Institute">
                            </div>
                            <div class="form-group">
                                <label>About Image</label>
                                <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 12px;">
                                    <div style="width: 60px; height: 48px; border-radius: 10px; border: 1.5px solid #cbd5e1; background: #f8fafc; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 2px;" id="about_current_preview_box">
                                        <?php if (!empty($setting->about_image) && file_exists(FCPATH . 'uploads/' . $setting->about_image)): ?>
                                            <img src="<?php echo base_url('uploads/' . $setting->about_image); ?>" alt="About" style="width: 100%; height: 100%; object-fit: cover;" id="about_current_img">
                                        <?php else: ?>
                                            <i class="fa-regular fa-image" style="color: #94a3b8; font-size: 20px;"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div style="font-size: 12px; color: #64748b;">
                                        Current: <strong id="about_current_name"><?php echo !empty($setting->about_image) ? htmlspecialchars(basename($setting->about_image)) : 'No Image'; ?></strong>
                                    </div>
                                </div>

                                <!-- Source Tabs -->
                                <div class="source-tabs">
                                    <button type="button" class="source-tab-btn active" id="about_tab_local" onclick="switchUploadSource('about', 'local')">
                                        <i class="fa-solid fa-desktop"></i> Upload Local File
                                    </button>
                                    <button type="button" class="source-tab-btn" id="about_tab_fm" onclick="switchUploadSource('about', 'fm')">
                                        <i class="fa-solid fa-folder-open"></i> Choose File Manager
                                    </button>
                                </div>

                                <!-- Mode 1: Local Input -->
                                <div id="about_source_local">
                                    <input type="file" name="about_image" accept="image/*" class="form-control" style="font-size: 13px;">
                                </div>

                                <!-- Mode 2: File Manager Input -->
                                <div id="about_source_fm" style="display: none;">
                                    <input type="hidden" name="about_image_file_manager" id="about_fm_value" value="">
                                    <div class="fm-selected-box">
                                        <button type="button" class="btn-submit" style="padding: 7px 14px; font-size: 12.5px; border-radius: 8px;" onclick="openFmModal('about')">
                                            <i class="fa-solid fa-images"></i> Select from File Manager
                                        </button>
                                        <span id="about_fm_selected_label" style="font-size: 12px; font-weight: 600; color: #64748b;">No file selected</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>About Description & Overview</label>
                            <textarea name="about_description" class="form-control" rows="4"><?php echo html_escape($setting->about_description ?? ''); ?></textarea>
                        </div>
                    </div>

                    <!-- Notice Ticker & Social Links -->
                    <div class="settings-card">
                        <div class="settings-header">
                            <h3><i class="fa-solid fa-bullhorn" style="color:#d97706;"></i> Notice Ticker & Social Profiles</h3>
                        </div>
                        <div class="form-group">
                            <label>Scrolling Notice Ticker Text</label>
                            <input type="text" name="notice_text" class="form-control" value="<?php echo html_escape($setting->notice_text ?? ''); ?>" placeholder="e.g. Admission for 2026 Academic Session is now open!">
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label><i class="fa-brands fa-facebook" style="color:#1877f2;"></i> Facebook Page URL</label>
                                <input type="url" name="facebook_url" class="form-control" value="<?php echo html_escape($setting->facebook_url ?? ''); ?>" placeholder="https://facebook.com/yourpage">
                            </div>
                            <div class="form-group">
                                <label><i class="fa-brands fa-youtube" style="color:#ff0000;"></i> YouTube Channel URL</label>
                                <input type="url" name="youtube_url" class="form-control" value="<?php echo html_escape($setting->youtube_url ?? ''); ?>" placeholder="https://youtube.com/c/yourchannel">
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class="fa-brands fa-twitter" style="color:#1da1f2;"></i> Twitter / X URL</label>
                            <input type="url" name="twitter_url" class="form-control" value="<?php echo html_escape($setting->twitter_url ?? ''); ?>" placeholder="https://x.com/yourhandle">
                        </div>

                        <div style="margin-top: 24px;">
                            <button type="submit" class="btn-submit">
                                <i class="fa-solid fa-floppy-disk"></i> Save Frontend Settings
                            </button>
                        </div>
                    </div>

                    <!-- Homepage Stats & Location Card -->
                    <div class="settings-card">
                        <div class="settings-header">
                            <h3><i class="fa-solid fa-chart-simple" style="color:#7c3aed;"></i> Homepage Stats &amp; Location</h3>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Students Count</label>
                                <input type="text" name="stat_students" class="form-control" value="<?php echo html_escape($setting->stat_students ?? ''); ?>" placeholder="e.g. 1,250+">
                            </div>
                            <div class="form-group">
                                <label>Students Label</label>
                                <input type="text" name="stat_students_label" class="form-control" value="<?php echo html_escape($setting->stat_students_label ?? ''); ?>" placeholder="e.g. Students Enrolled">
                            </div>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Faculty Count</label>
                                <input type="text" name="stat_faculty" class="form-control" value="<?php echo html_escape($setting->stat_faculty ?? ''); ?>" placeholder="e.g. 65+">
                            </div>
                            <div class="form-group">
                                <label>Faculty Label</label>
                                <input type="text" name="stat_faculty_label" class="form-control" value="<?php echo html_escape($setting->stat_faculty_label ?? ''); ?>" placeholder="e.g. Expert Faculty">
                            </div>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Classrooms Count</label>
                                <input type="text" name="stat_classrooms" class="form-control" value="<?php echo html_escape($setting->stat_classrooms ?? ''); ?>" placeholder="e.g. 32">
                            </div>
                            <div class="form-group">
                                <label>Classrooms Label</label>
                                <input type="text" name="stat_classrooms_label" class="form-control" value="<?php echo html_escape($setting->stat_classrooms_label ?? ''); ?>" placeholder="e.g. Smart Classrooms">
                            </div>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Result / Success Count</label>
                                <input type="text" name="stat_result" class="form-control" value="<?php echo html_escape($setting->stat_result ?? ''); ?>" placeholder="e.g. 100%">
                            </div>
                            <div class="form-group">
                                <label>Result / Success Label</label>
                                <input type="text" name="stat_result_label" class="form-control" value="<?php echo html_escape($setting->stat_result_label ?? ''); ?>" placeholder="e.g. Board Pass Rate">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Google Map Embed URL (optional)</label>
                            <input type="url" name="map_embed_url" class="form-control" value="<?php echo html_escape($setting->map_embed_url ?? ''); ?>" placeholder="https://www.google.com/maps?q=...&amp;output=embed">
                            <span style="font-size:12px; color:#94a3b8;">Google Maps &rarr; Share &rarr; Embed a map &rarr; শুধু <strong>src</strong> লিংকটি এখানে দিন। খালি রাখলে ম্যাপ দেখানো হবে না।</span>
                        </div>
                        <div class="form-group">
                            <label>Footer Note / Tagline</label>
                            <input type="text" name="footer_note" class="form-control" value="<?php echo html_escape($setting->footer_note ?? ''); ?>" placeholder="e.g. Nurturing young minds since 1998">
                        </div>

                        <div style="margin-top: 24px;">
                            <button type="submit" class="btn-submit">
                                <i class="fa-solid fa-floppy-disk"></i> Save Frontend Settings
                            </button>
                        </div>
                    </div>
                </form>
            </main>
    </div>

    <!-- File Manager Picker Modal -->
    <div id="fmModal" class="fm-modal-backdrop" style="display: none;">
        <div class="fm-modal-dialog">
            <div class="fm-modal-header">
                <h4><i class="fa-solid fa-folder-open" style="color: #2563eb;"></i> Select Image from Campus File Manager</h4>
                <button type="button" onclick="closeFmModal()" style="border: none; background: transparent; font-size: 18px; color: #64748b; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="fm-modal-body">
                <div class="fm-modal-search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="fmSearchInput" onkeyup="filterFmImages()" placeholder="Search image by name...">
                </div>

                <div id="fmGridContainer" class="fm-grid">
                    <?php if (!empty($file_manager_images)): ?>
                        <?php foreach ($file_manager_images as $img): ?>
                            <div class="fm-grid-item" data-name="<?php echo strtolower(htmlspecialchars($img['name'])); ?>" data-rel="<?php echo htmlspecialchars($img['rel_path']); ?>" data-url="<?php echo htmlspecialchars($img['url']); ?>" onclick="selectFmImage(this)">
                                <img src="<?php echo htmlspecialchars($img['url']); ?>" alt="<?php echo htmlspecialchars($img['name']); ?>">
                                <div class="fm-item-name" title="<?php echo htmlspecialchars($img['name']); ?>"><?php echo htmlspecialchars($img['name']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="grid-column: 1 / -1; text-align: center; padding: 40px 20px; color: #94a3b8;">
                            <i class="fa-regular fa-image" style="font-size: 36px; margin-bottom: 10px; display: block;"></i>
                            <p style="font-size: 13px; font-weight: 600;">No images found in File Manager</p>
                            <span style="font-size: 12px;">Upload images in <a href="<?php echo site_url('institution/file_manager'); ?>" target="_blank" style="color: #2563eb; font-weight: 700;">Campus File Manager</a> or use Local File Upload.</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="fm-modal-footer">
                <button type="button" onclick="closeFmModal()" style="padding: 8px 18px; border: 1px solid #cbd5e1; background: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 700; color: #475569; cursor: pointer;">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        let activeFmTarget = null; // 'hero' or 'about'

        function switchUploadSource(target, mode) {
            const tabLocal = document.getElementById(target + '_tab_local');
            const tabFm    = document.getElementById(target + '_tab_fm');
            const srcLocal = document.getElementById(target + '_source_local');
            const srcFm    = document.getElementById(target + '_source_fm');

            if (mode === 'local') {
                tabLocal.classList.add('active');
                tabFm.classList.remove('active');
                srcLocal.style.display = 'block';
                srcFm.style.display    = 'none';
                document.getElementById(target + '_fm_value').value = '';
            } else {
                tabFm.classList.add('active');
                tabLocal.classList.remove('active');
                srcFm.style.display    = 'block';
                srcLocal.style.display = 'none';
            }
        }

        function openFmModal(target) {
            activeFmTarget = target;
            document.getElementById('fmModal').style.display = 'flex';
        }

        function closeFmModal() {
            document.getElementById('fmModal').style.display = 'none';
            activeFmTarget = null;
        }

        function selectFmImage(element) {
            if (!activeFmTarget) return;

            const relPath = element.getAttribute('data-rel');
            const imgUrl  = element.getAttribute('data-url');
            const imgName = element.getAttribute('data-name');

            document.getElementById(activeFmTarget + '_fm_value').value = relPath;

            document.getElementById(activeFmTarget + '_fm_selected_label').innerHTML = 
                '<span style="color: #16a34a; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-circle-check"></i> Selected: ' + imgName + '</span>';

            const previewBox = document.getElementById(activeFmTarget + '_current_preview_box');
            previewBox.innerHTML = '<img src="' + imgUrl + '" style="width:100%; height:100%; object-fit:cover;">';
            document.getElementById(activeFmTarget + '_current_name').innerText = imgName + ' (Selected from File Manager)';

            closeFmModal();
        }

        function filterFmImages() {
            const query = document.getElementById('fmSearchInput').value.toLowerCase().trim();
            const items = document.querySelectorAll('#fmGridContainer .fm-grid-item');
            items.forEach(item => {
                const name = item.getAttribute('data-name');
                if (name.includes(query)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }
    </script>

    <?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
