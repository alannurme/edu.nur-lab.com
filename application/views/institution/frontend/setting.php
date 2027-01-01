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

                <?php
                $active_fe_tab = strtolower(trim((string)$this->input->get('tab')));
                $valid_tabs = array('hero', 'programs', 'about', 'academic', 'contact', 'footer', 'all');
                if (!in_array($active_fe_tab, $valid_tabs, true)) { $active_fe_tab = 'hero'; }
                $fe_tabs = array(
                    'hero'     => array('label' => 'Hero & Result Card', 'icon' => 'fa-flag'),
                    'programs' => array('label' => 'Program Cards',      'icon' => 'fa-layer-group'),
                    'about'    => array('label' => 'About Us',           'icon' => 'fa-building-columns'),
                    'academic' => array('label' => 'Academic Labels',    'icon' => 'fa-graduation-cap'),
                    'contact'  => array('label' => 'Notice & Contact',   'icon' => 'fa-bullhorn'),
                    'footer'   => array('label' => 'Stats & Footer',     'icon' => 'fa-chart-simple'),
                    'all'      => array('label' => 'View All',           'icon' => 'fa-list'),
                );
                ?>
                <style>
                    .fe-tab-bar { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; background: #fff; padding: 10px; border-radius: 14px; border: 1px solid #e2e8f0; }
                    .fe-tab-pill { display: inline-flex; align-items: center; gap: 7px; padding: 8px 14px; border-radius: 10px; font-size: 13px; font-weight: 700; color: #475569; text-decoration: none; border: 1px solid transparent; transition: all 0.15s; cursor: pointer; background: transparent; }
                    .fe-tab-pill:hover { background: #f1f5f9; color: #0f172a; }
                    .fe-tab-pill.active { background: #2563eb; color: #fff; box-shadow: 0 4px 10px rgba(37,99,235,0.22); }
                    .settings-card[data-fe-tab] { display: none; }
                    .settings-card[data-fe-tab].fe-show { display: block; }
                </style>
                <div class="fe-tab-bar" id="feTabBar">
                    <?php foreach ($fe_tabs as $tk => $tv): ?>
                        <button type="button" class="fe-tab-pill <?php echo ($active_fe_tab === $tk) ? 'active' : ''; ?>" onclick="switchFeTab('<?php echo $tk; ?>')" data-tab-btn="<?php echo $tk; ?>">
                            <i class="fa-solid <?php echo $tv['icon']; ?>"></i> <?php echo $tv['label']; ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <form action="<?php echo site_url('institution/frontend_setting'); ?>" method="POST" enctype="multipart/form-data">
                    <!-- Hero Section Card -->
                    <div class="settings-card" data-fe-tab="hero">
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
                    <div class="settings-card" data-fe-tab="about">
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
                    <div class="settings-card" data-fe-tab="contact">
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
                    <div class="settings-card" data-fe-tab="footer">
                        <div class="settings-header">
                            <h3><i class="fa-solid fa-chart-simple" style="color:#7c3aed;"></i> Homepage Stats &amp; Location</h3>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Students Count</label>
                                <input type="text" name="stat_students" class="form-control" value="<?php echo html_escape(($setting->stat_students ?? '') !== '' ? $setting->stat_students : (string)($real_students ?? 0)); ?>" placeholder="Auto from panel">
                            </div>
                            <div class="form-group">
                                <label>Students Label</label>
                                <input type="text" name="stat_students_label" class="form-control" value="<?php echo html_escape($setting->stat_students_label ?? ''); ?>" placeholder="e.g. Students Enrolled">
                            </div>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Faculty Count</label>
                                <input type="text" name="stat_faculty" class="form-control" value="<?php echo html_escape(($setting->stat_faculty ?? '') !== '' ? $setting->stat_faculty : (string)($real_faculty ?? 0)); ?>" placeholder="Auto from panel">
                            </div>
                            <div class="form-group">
                                <label>Faculty Label</label>
                                <input type="text" name="stat_faculty_label" class="form-control" value="<?php echo html_escape($setting->stat_faculty_label ?? ''); ?>" placeholder="e.g. Expert Faculty">
                            </div>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Classrooms Count</label>
                                <input type="text" name="stat_classrooms" class="form-control" value="<?php echo html_escape(($setting->stat_classrooms ?? '') !== '' ? $setting->stat_classrooms : (string)($real_classes ?? 0)); ?>" placeholder="Auto from panel">
                            </div>
                            <div class="form-group">
                                <label>Classrooms Label</label>
                                <input type="text" name="stat_classrooms_label" class="form-control" value="<?php echo html_escape($setting->stat_classrooms_label ?? ''); ?>" placeholder="e.g. Smart Classrooms">
                            </div>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Result / Success Count</label>
                                <input type="text" name="stat_result" class="form-control" value="<?php echo html_escape($setting->stat_result ?? ''); ?>" placeholder="Leave empty if no published result">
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

                    <?php
                    $ex = (isset($extra) && is_array($extra)) ? $extra : array();
                    $ev = function ($k, $d = '') use ($ex) {
                        return html_escape(isset($ex[$k]) && $ex[$k] !== '' ? (string)$ex[$k] : $d);
                    };
                    ?>

                    <!-- Hero Extra Controls -->
                    <div class="settings-card" data-fe-tab="hero">
                        <div class="settings-header">
                            <h3><i class="fa-solid fa-sliders" style="color:#0a2a6b;"></i> Hero Extra Texts, Badges &amp; Result Card</h3>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Navbar Login Button Text</label>
                                <input type="text" name="extra_nav_login_text" class="form-control" value="<?php echo $ev('nav_login_text'); ?>" placeholder="Portal Login">
                            </div>
                            <div class="form-group">
                                <label>Hero Top Pill Text</label>
                                <input type="text" name="extra_hero_pill_text" class="form-control" value="<?php echo $ev('hero_pill_text'); ?>" placeholder="খালি থাকলে স্কুলের নাম দেখাবে">
                            </div>
                            <div class="form-group">
                                <label>Hero Ribbon / Highlight Bar Text</label>
                                <input type="text" name="extra_hero_ribbon_text" class="form-control" value="<?php echo $ev('hero_ribbon_text'); ?>" placeholder="e.g. ষষ্ঠ থেকে দশম শ্রেণী">
                            </div>
                            <div class="form-group">
                                <label>Hero Secondary Button Text</label>
                                <input type="text" name="extra_hero_explore_btn_text" class="form-control" value="<?php echo $ev('hero_explore_btn_text'); ?>" placeholder="Portal Login">
                            </div>
                            <div class="form-group">
                                <label>Hero Call Label</label>
                                <input type="text" name="extra_hero_call_label" class="form-control" value="<?php echo $ev('hero_call_label'); ?>" placeholder="কল করুন">
                            </div>
                            <div class="form-group">
                                <label>Hero Photo Floating Badge (Top Right)</label>
                                <input type="text" name="extra_hero_float_badge" class="form-control" value="<?php echo $ev('hero_float_badge'); ?>" placeholder="e.g. SSC প্রস্তুতি ব্যাচ">
                            </div>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Hero Mini Badge 1</label>
                                <input type="text" name="extra_hero_badge_1" class="form-control" value="<?php echo $ev('hero_badge_1'); ?>" placeholder="পরীক্ষা প্রস্তুতি">
                            </div>
                            <div class="form-group">
                                <label>Hero Mini Badge 2</label>
                                <input type="text" name="extra_hero_badge_2" class="form-control" value="<?php echo $ev('hero_badge_2'); ?>" placeholder="নিয়মিত মডেল টেস্ট">
                            </div>
                            <div class="form-group">
                                <label>Hero Mini Badge 3</label>
                                <input type="text" name="extra_hero_badge_3" class="form-control" value="<?php echo $ev('hero_badge_3'); ?>" placeholder="ছোট ব্যাচে যত্ন">
                            </div>
                        </div>

                        <hr style="border:none; border-top:1px solid #f1f5f9; margin: 18px 0;">
                        <h4 style="font-size:14.5px; font-weight:800; color:#0f172a; margin-bottom:14px;"><i class="fa-solid fa-trophy" style="color:#f97316;"></i> Floating Exam Result Card (Hero)</h4>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Result Card Title</label>
                                <input type="text" name="extra_result_card_title" class="form-control" value="<?php echo $ev('result_card_title'); ?>" placeholder="পরীক্ষার ফলাফল">
                            </div>
                            <div class="form-group">
                                <label>Result Card Top Badge</label>
                                <input type="text" name="extra_result_card_badge" class="form-control" value="<?php echo $ev('result_card_badge'); ?>" placeholder="Optional badge">
                            </div>
                            <div class="form-group">
                                <label>Result Card Footer Link Text</label>
                                <input type="text" name="extra_result_card_footer" class="form-control" value="<?php echo $ev('result_card_footer'); ?>" placeholder="অনলাইনে ফলাফল দেখুন">
                            </div>
                            <div class="form-group">
                                <label>Result Card Footer URL</label>
                                <input type="text" name="extra_result_card_url" class="form-control" value="<?php echo $ev('result_card_url'); ?>" placeholder="institution/login">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Result Card Rows (প্রতি লাইনে: বিষয় | গ্রেড)</label>
                            <textarea name="extra_result_card_rows" class="form-control" rows="4" placeholder="Subject | Grade (leave blank if no published result)"><?php echo $ev('result_card_rows'); ?></textarea>
                        </div>
                    </div>

                    <!-- Dual Program Cards -->
                    <div class="settings-card" data-fe-tab="programs">
                        <div class="settings-header">
                            <h3><i class="fa-solid fa-layer-group" style="color:#f97316;"></i> Dual Program Cards (Hero নিচের ২টি কার্ড)</h3>
                        </div>
                        <h4 style="font-size:14px; font-weight:800; color:#0f172a; margin-bottom:12px;">Card 1 (Light Card — Kindergarten &amp; Primary)</h4>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Kicker / Badge</label>
                                <input type="text" name="extra_prog1_kicker" class="form-control" value="<?php echo $ev('prog1_kicker'); ?>" placeholder="Kindergarten & Primary">
                            </div>
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="extra_prog1_title" class="form-control" value="<?php echo $ev('prog1_title'); ?>" placeholder="প্লে থেকে পঞ্চম শ্রেণী">
                            </div>
                            <div class="form-group">
                                <label>Subtitle / Description</label>
                                <input type="text" name="extra_prog1_desc" class="form-control" value="<?php echo $ev('prog1_desc'); ?>" placeholder="Play to Class 5 • ভিত্তি গড়ার যত্নে শেখা">
                            </div>
                            <div class="form-group">
                                <label>Button Text &amp; URL</label>
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                                    <input type="text" name="extra_prog1_btn_text" class="form-control" value="<?php echo $ev('prog1_btn_text'); ?>" placeholder="বিস্তারিত জানুন">
                                    <input type="text" name="extra_prog1_btn_url" class="form-control" value="<?php echo $ev('prog1_btn_url'); ?>" placeholder="#academic-section">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Card 1 Image <?php if (!empty($ex['prog1_image'])): ?><small style="color:#16a34a;">(Uploaded)</small><?php endif; ?></label>
                                <input type="file" name="prog1_image" accept="image/*" class="form-control" style="font-size:13px;">
                            </div>
                        </div>

                        <hr style="border:none; border-top:1px solid #f1f5f9; margin: 16px 0;">
                        <h4 style="font-size:14px; font-weight:800; color:#0f172a; margin-bottom:12px;">Card 2 (Dark Card — Coaching Program)</h4>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Kicker / Badge</label>
                                <input type="text" name="extra_prog2_kicker" class="form-control" value="<?php echo $ev('prog2_kicker'); ?>" placeholder="Coaching Program">
                            </div>
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="extra_prog2_title" class="form-control" value="<?php echo $ev('prog2_title'); ?>" placeholder="কোচিং ক্লাস">
                            </div>
                            <div class="form-group">
                                <label>Subtitle / Description</label>
                                <input type="text" name="extra_prog2_desc" class="form-control" value="<?php echo $ev('prog2_desc'); ?>" placeholder="ষষ্ঠ থেকে দশম শ্রেণী • পরীক্ষামুখী প্রস্তুতি">
                            </div>
                            <div class="form-group">
                                <label>Button Text &amp; URL (#admission দিলে ফর্ম খুলবে)</label>
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                                    <input type="text" name="extra_prog2_btn_text" class="form-control" value="<?php echo $ev('prog2_btn_text'); ?>" placeholder="ভর্তি করুন">
                                    <input type="text" name="extra_prog2_btn_url" class="form-control" value="<?php echo $ev('prog2_btn_url'); ?>" placeholder="#admission">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Card 2 Subject Chips (comma-separated)</label>
                                <input type="text" name="extra_prog2_chips" class="form-control" value="<?php echo $ev('prog2_chips'); ?>" placeholder="Math, Science, English">
                            </div>
                            <div class="form-group">
                                <label>Card 2 Image <?php if (!empty($ex['prog2_image'])): ?><small style="color:#16a34a;">(Uploaded)</small><?php endif; ?></label>
                                <input type="file" name="prog2_image" accept="image/*" class="form-control" style="font-size:13px;">
                            </div>
                        </div>
                    </div>

                    <!-- About Extra Controls -->
                    <div class="settings-card" data-fe-tab="about">
                        <div class="settings-header">
                            <h3><i class="fa-solid fa-quote-left" style="color:#059669;"></i> About Extra (Badge, Quote &amp; 2nd Image)</h3>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>About Section Badge</label>
                                <input type="text" name="extra_about_badge" class="form-control" value="<?php echo $ev('about_badge'); ?>" placeholder="আমাদের সম্পর্কে">
                            </div>
                            <div class="form-group">
                                <label>About Button Text &amp; URL</label>
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                                    <input type="text" name="extra_about_btn_text" class="form-control" value="<?php echo $ev('about_btn_text'); ?>" placeholder="আমাদের সম্পর্কে জানুন">
                                    <input type="text" name="extra_about_btn_url" class="form-control" value="<?php echo $ev('about_btn_url'); ?>" placeholder="#academic-section">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Principal / Founder Quote</label>
                                <input type="text" name="extra_about_quote" class="form-control" value="<?php echo $ev('about_quote'); ?>" placeholder="প্রতিটি শিশুর সম্ভাবনাকে আমরা লালন করি...">
                            </div>
                            <div class="form-group">
                                <label>Quote Author / Designation</label>
                                <input type="text" name="extra_about_quote_author" class="form-control" value="<?php echo $ev('about_quote_author'); ?>" placeholder="প্রতিষ্ঠাতা ও প্রধান শিক্ষক">
                            </div>
                            <div class="form-group">
                                <label>About Secondary Image (Collage) <?php if (!empty($ex['about_sub_image'])): ?><small style="color:#16a34a;">(Uploaded)</small><?php endif; ?></label>
                                <input type="file" name="about_sub_image" accept="image/*" class="form-control" style="font-size:13px;">
                            </div>
                        </div>
                    </div>

                    <!-- Academic & Section Headings -->
                    <div class="settings-card" data-fe-tab="academic">
                        <div class="settings-header">
                            <h3><i class="fa-solid fa-graduation-cap" style="color:#2563eb;"></i> Academic, Notice, Gallery &amp; FAQ Headings</h3>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Show Academic Section</label>
                                <select name="extra_academic_visible" class="form-control">
                                    <option value="1" <?php echo ($ev('academic_visible', '1') !== '0') ? 'selected' : ''; ?>>Visible (Show)</option>
                                    <option value="0" <?php echo ($ev('academic_visible', '1') === '0') ? 'selected' : ''; ?>>Hidden (Hide)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Academic Badge</label>
                                <input type="text" name="extra_academic_badge" class="form-control" value="<?php echo $ev('academic_badge'); ?>" placeholder="Our Academics">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Academic Heading</label>
                            <input type="text" name="extra_academic_title" class="form-control" value="<?php echo $ev('academic_title'); ?>" placeholder="Class-wise Academic Programs">
                        </div>
                        <div class="form-group">
                            <label>Academic Subtitle</label>
                            <input type="text" name="extra_academic_subtitle" class="form-control" value="<?php echo $ev('academic_subtitle'); ?>" placeholder="প্লে থেকে দশম শ্রেণী পর্যন্ত প্রতিটি ধাপে সাজানো পাঠদান ও মূল্যায়ন।">
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Primary Band Title</label>
                                <input type="text" name="extra_kg_band_title" class="form-control" value="<?php echo $ev('kg_band_title'); ?>" placeholder="KINDERGARTEN & PRIMARY">
                            </div>
                            <div class="form-group">
                                <label>Primary Band Subtitle</label>
                                <input type="text" name="extra_kg_band_subtitle" class="form-control" value="<?php echo $ev('kg_band_subtitle'); ?>" placeholder="প্লে থেকে পঞ্চম শ্রেণী">
                            </div>
                            <div class="form-group">
                                <label>Coaching Band Title</label>
                                <input type="text" name="extra_sec_band_title" class="form-control" value="<?php echo $ev('sec_band_title'); ?>" placeholder="COACHING PROGRAM">
                            </div>
                            <div class="form-group">
                                <label>Coaching Band Subtitle</label>
                                <input type="text" name="extra_sec_band_subtitle" class="form-control" value="<?php echo $ev('sec_band_subtitle'); ?>" placeholder="কোচিং ক্লাস ষষ্ঠ থেকে দশম শ্রেণী">
                            </div>
                            <div class="form-group">
                                <label>Primary Class Card Default Note</label>
                                <input type="text" name="extra_kg_card_desc" class="form-control" value="<?php echo $ev('kg_card_desc'); ?>" placeholder="ভিত্তি গঠন ও নিয়মিত মূল্যায়ন">
                            </div>
                            <div class="form-group">
                                <label>Coaching Class Card Default Note</label>
                                <input type="text" name="extra_sec_card_desc" class="form-control" value="<?php echo $ev('sec_card_desc'); ?>" placeholder="নিয়মিত টেস্ট, সাজেশন ও রিভিশন">
                            </div>
                            <div class="form-group">
                                <label>Class Card Link Text</label>
                                <input type="text" name="extra_class_more_text" class="form-control" value="<?php echo $ev('class_more_text'); ?>" placeholder="বিস্তারিত">
                            </div>
                            <div class="form-group">
                                <label>Notice Section Badge</label>
                                <input type="text" name="extra_notice_badge" class="form-control" value="<?php echo $ev('notice_badge'); ?>" placeholder="নোটিশ বোর্ড">
                            </div>
                            <div class="form-group">
                                <label>"All Notices" Link Text</label>
                                <input type="text" name="extra_notice_all_text" class="form-control" value="<?php echo $ev('notice_all_text'); ?>" placeholder="সব নোটিশ দেখুন">
                            </div>
                            <div class="form-group">
                                <label>"All Photos" Link Text</label>
                                <input type="text" name="extra_gallery_all_text" class="form-control" value="<?php echo $ev('gallery_all_text'); ?>" placeholder="সব ছবি দেখুন">
                            </div>
                        </div>

                        <hr style="border:none; border-top:1px solid #f1f5f9; margin: 16px 0;">
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>FAQ Badge</label>
                                <input type="text" name="extra_faq_badge" class="form-control" value="<?php echo $ev('faq_badge'); ?>" placeholder="সাধারণ জিজ্ঞাসা">
                            </div>
                            <div class="form-group">
                                <label>FAQ Heading</label>
                                <input type="text" name="extra_faq_title" class="form-control" value="<?php echo $ev('faq_title'); ?>" placeholder="আপনার প্রশ্নের উত্তর">
                            </div>
                            <div class="form-group">
                                <label>FAQ Call Card Label</label>
                                <input type="text" name="extra_faq_call_label" class="form-control" value="<?php echo $ev('faq_call_label'); ?>" placeholder="আরও জানতে কল করুন">
                            </div>
                            <div class="form-group">
                                <label>FAQ Call Button Text</label>
                                <input type="text" name="extra_faq_call_btn_text" class="form-control" value="<?php echo $ev('faq_call_btn_text'); ?>" placeholder="সরাসরি যোগাযোগ">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>FAQ Subtitle</label>
                            <input type="text" name="extra_faq_subtitle" class="form-control" value="<?php echo $ev('faq_subtitle'); ?>" placeholder="ভর্তি, ক্লাস, ফলাফল ও পোর্টাল নিয়ে সাধারণ প্রশ্নের উত্তর এখানে পাবেন।">
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Contact Card Side Note</label>
                                <input type="text" name="extra_contact_note" class="form-control" value="<?php echo $ev('contact_note'); ?>" placeholder="আমাদের অফিসে সরাসরি আসুন অথবা ফোন / ইমেইলে যোগাযোগ করুন।">
                            </div>
                            <div class="form-group">
                                <label>Contact Form Button Text</label>
                                <input type="text" name="extra_contact_btn_text" class="form-control" value="<?php echo $ev('contact_btn_text'); ?>" placeholder="বার্তা পাঠান">
                            </div>
                        </div>
                    </div>

                    <!-- Footer Labels & Hours -->
                    <div class="settings-card" data-fe-tab="footer">
                        <div class="settings-header">
                            <h3><i class="fa-solid fa-shoe-prints" style="color:#0a2a6b;"></i> Footer Headings, Office Hours &amp; Legal Links</h3>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Footer Column 2 Title</label>
                                <input type="text" name="extra_footer_col2_title" class="form-control" value="<?php echo $ev('footer_col2_title'); ?>" placeholder="গুরুত্বপূর্ণ লিংক">
                            </div>
                            <div class="form-group">
                                <label>Footer Column 3 Title</label>
                                <input type="text" name="extra_footer_col3_title" class="form-control" value="<?php echo $ev('footer_col3_title'); ?>" placeholder="আমাদের সেবা">
                            </div>
                            <div class="form-group">
                                <label>Footer Column 4 Title</label>
                                <input type="text" name="extra_footer_col4_title" class="form-control" value="<?php echo $ev('footer_col4_title'); ?>" placeholder="যোগাযোগ">
                            </div>
                            <div class="form-group">
                                <label>Office Hours</label>
                                <input type="text" name="extra_office_hours" class="form-control" value="<?php echo $ev('office_hours'); ?>" placeholder="শনি - বৃহস্পতি: সকাল ৯টা - বিকেল ৫টা">
                            </div>
                            <div class="form-group">
                                <label>Copyright Text (after school name)</label>
                                <input type="text" name="extra_footer_copyright" class="form-control" value="<?php echo $ev('footer_copyright'); ?>" placeholder="সর্বস্বত্ব সংরক্ষিত।">
                            </div>
                            <div class="form-group">
                                <label>Privacy Policy Text &amp; URL</label>
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                                    <input type="text" name="extra_privacy_text" class="form-control" value="<?php echo $ev('privacy_text'); ?>" placeholder="প্রাইভেসি পলিসি">
                                    <input type="text" name="extra_privacy_url" class="form-control" value="<?php echo $ev('privacy_url'); ?>" placeholder="#">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Terms Text &amp; URL</label>
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                                    <input type="text" name="extra_terms_text" class="form-control" value="<?php echo $ev('terms_text'); ?>" placeholder="Terms of Use">
                                    <input type="text" name="extra_terms_url" class="form-control" value="<?php echo $ev('terms_url'); ?>" placeholder="#">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Footer Column 3 Links (one per line: <code>Label | URL</code> — use <code>#admission</code> or <code>#result</code> for popups)</label>
                            <textarea name="extra_footer_col3_links" class="form-control" rows="4" placeholder="Online Admission | #admission&#10;Online Result | #result&#10;Student / Parent Portal | institution/login&#10;Notice Board | #notice-section"><?php echo $ev('footer_col3_links'); ?></textarea>
                        </div>

                        <div style="margin-top: 24px;">
                            <button type="submit" class="btn-submit">
                                <i class="fa-solid fa-floppy-disk"></i> Save All Frontend Settings
                            </button>
                        </div>
                    </div>

                    <div style="position: sticky; bottom: 16px; z-index: 40; display: flex; justify-content: flex-end; margin-top: 12px;">
                        <button type="submit" class="btn-submit" style="box-shadow: 0 10px 24px rgba(37,99,235,0.32);">
                            <i class="fa-solid fa-floppy-disk"></i> Save Settings
                        </button>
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

        function switchFeTab(tab) {
            document.querySelectorAll('#feTabBar .fe-tab-pill').forEach(b => {
                b.classList.toggle('active', b.getAttribute('data-tab-btn') === tab);
            });
            document.querySelectorAll('.settings-card[data-fe-tab]').forEach(c => {
                c.classList.toggle('fe-show', tab === 'all' || c.getAttribute('data-fe-tab') === tab);
            });
            if (window.history && window.history.replaceState) {
                const u = new URL(window.location.href);
                u.searchParams.set('tab', tab);
                window.history.replaceState({}, '', u.toString());
            }
        }
        switchFeTab('<?php echo $active_fe_tab; ?>');
    </script>

    <?php $this->load->view('institution/includes/footer'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let dirty = false;
    document.querySelectorAll('form input, form textarea, form select').forEach(el => {
        el.addEventListener('change', () => { dirty = true; });
        el.addEventListener('input', () => { dirty = true; });
    });
    document.querySelectorAll('form').forEach(f => f.addEventListener('submit', () => { dirty = false; }));
    window.addEventListener('beforeunload', (e) => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

    const btn = document.createElement('a');
    btn.href = '<?php echo site_url("institution/website_preview"); ?>';
    btn.target = '_blank';
    btn.innerHTML = '<i class="fa-solid fa-eye"></i> Live Preview';
    btn.style.cssText = 'position:fixed;right:22px;bottom:22px;z-index:999;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;padding:10px 18px;border-radius:30px;font-weight:800;font-size:13px;text-decoration:none;box-shadow:0 8px 20px rgba(37,99,235,0.35);';
    document.body.appendChild(btn);
});
</script>
</body>
</html>
