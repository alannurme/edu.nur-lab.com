<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Institute Settings', 'institution' => $institution)); ?>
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

        .settings-header p {
            font-size: 13px;
            color: #64748b;
            margin-top: 2px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        @media (max-width: 900px) {
            .form-grid-3 { grid-template-columns: 1fr; }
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

        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13.5px;
            color: #0f172a;
            background: #ffffff;
            transition: all 0.2s;
            box-sizing: border-box;
            outline: none;
        }

        .form-group input:focus, .form-group textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            padding: 11px 24px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.2);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-1px);
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 8px;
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
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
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

    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Institution Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <!-- Main Content -->
        <main class="content-container">

            <!-- Breadcrumb / Header Title -->
            <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">Institute Setting</h2>
                    <p style="font-size: 13.5px; color: #64748b; margin-top: 2px;">Manage official institute branding, campus name, address, logo, and favicon.</p>
                </div>
                <div>
                    <span style="font-size: 12px; font-weight: 700; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; padding: 6px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-building-columns"></i> <?php echo htmlspecialchars((string)($institution->school_name ?? '')); ?>
                    </span>
                </div>
            </div>

            <?php if (!empty($success)): ?>
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
                    <span><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert-danger">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 16px;"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo site_url('institution/institute_settings'); ?>" enctype="multipart/form-data">
                
                <!-- Institute Basic Profile -->
                <div class="settings-card">
                    <div class="settings-header">
                        <div>
                            <h3><i class="fa-solid fa-building-columns" style="color: #2563eb;"></i> Institute & Campus Information</h3>
                            <p>Official institute name, campus designation, and contact details</p>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Institute Name <span style="color: #ef4444;">*</span></label>
                            <input type="text" name="school_name" value="<?php echo htmlspecialchars($institution->school_name ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Branch / Campus Name</label>
                            <input type="text" name="branch_name" value="<?php echo htmlspecialchars($institution->branch_name ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Official Institute Email</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($institution->email ?? ''); ?>" placeholder="institute@example.com">
                        </div>
                        <div class="form-group">
                            <label>Contact Phone / Hotline</label>
                            <input type="text" name="phone" value="<?php echo htmlspecialchars($institution->phone ?? ''); ?>" placeholder="+8801XXXXXXXXX">
                        </div>
                    </div>

                    <!-- Cascading Location Dropdowns: Country -> State -> City -->
                    <div class="form-grid-3">
                        <div class="form-group">
                            <label><i class="fa-solid fa-earth-americas" style="color: #2563eb; margin-right: 4px;"></i> Country</label>
                            <select name="country_id" id="inst_country_id" class="form-control" onchange="onCountryChange(this.value)">
                                <option value="">-- Select Country --</option>
                                <?php foreach ($countries as $c): ?>
                                    <option value="<?php echo $c->id; ?>" <?php echo ($current_country_id == $c->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" name="country" id="inst_country_name" value="<?php echo htmlspecialchars($institution->country ?? 'Bangladesh'); ?>">
                        </div>

                        <div class="form-group">
                            <label><i class="fa-solid fa-map" style="color: #ea580c; margin-right: 4px;"></i> State / Division / Province</label>
                            <select name="state_id" id="inst_state_id" class="form-control" onchange="onStateChange(this.value)">
                                <option value="">-- Select State / Division --</option>
                                <?php foreach ($states as $s): ?>
                                    <option value="<?php echo $s->id; ?>" <?php echo ($current_state_id == $s->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($s->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" name="state" id="inst_state_name" value="<?php echo htmlspecialchars($institution->state ?? ''); ?>">
                        </div>

                        <div class="form-group">
                            <label><i class="fa-solid fa-city" style="color: #7c3aed; margin-right: 4px;"></i> City / District</label>
                            <select name="city_id" id="inst_city_id" class="form-control" onchange="onCityChange(this.value)">
                                <option value="">-- Select City / District --</option>
                                <?php foreach ($cities as $ci): ?>
                                    <option value="<?php echo $ci->id; ?>" <?php echo ($current_city_id == $ci->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($ci->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" name="city" id="inst_city_name" value="<?php echo htmlspecialchars($institution->city ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Street Address</label>
                        <textarea name="address" rows="2" placeholder="Full address of the institute..."><?php echo htmlspecialchars($institution->address ?? ''); ?></textarea>
                    </div>
                </div>

                <!-- Media (Logo & Favicon) -->
                <div class="settings-card">
                    <div class="settings-header">
                        <div>
                            <h3><i class="fa-solid fa-image" style="color: #6366f1;"></i> Institute Logo & Favicon</h3>
                            <p>Upload your official institute logo and browser favicon icon</p>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <!-- Favicon -->
                        <div class="form-group">
                            <label>Institute Favicon (32x32 px recommended)</label>
                            
                            <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 12px;">
                                <div style="width: 48px; height: 48px; border-radius: 10px; border: 1.5px solid #cbd5e1; background: #f8fafc; display: flex; align-items: center; justify-content: center; overflow: hidden;" id="fav_current_preview_box">
                                    <?php if (!empty($institution->favicon) && file_exists(FCPATH . 'uploads/' . $institution->favicon)): ?>
                                        <img src="<?php echo base_url('uploads/' . $institution->favicon); ?>" alt="Favicon" style="width: 100%; height: 100%; object-fit: cover;" id="fav_current_img">
                                    <?php else: ?>
                                        <i class="fa-solid fa-globe" style="color: #94a3b8; font-size: 20px;" id="fav_current_icon"></i>
                                    <?php endif; ?>
                                </div>
                                <div style="font-size: 12px; color: #64748b;">
                                    Current: <strong id="fav_current_name"><?php echo !empty($institution->favicon) ? htmlspecialchars((string)($institution->favicon ?? '')) : 'Default Icon'; ?></strong>
                                </div>
                            </div>

                            <!-- Source Tabs -->
                            <div class="source-tabs">
                                <button type="button" class="source-tab-btn active" id="fav_tab_local" onclick="switchUploadSource('fav', 'local')">
                                    <i class="fa-solid fa-desktop"></i> Upload Local File
                                </button>
                                <button type="button" class="source-tab-btn" id="fav_tab_fm" onclick="switchUploadSource('fav', 'fm')">
                                    <i class="fa-solid fa-folder-open"></i> Choose File Manager
                                </button>
                            </div>

                            <!-- Mode 1: Local Input -->
                            <div id="fav_source_local">
                                <input type="file" name="favicon" accept="image/*" class="form-control" style="font-size: 13px;">
                            </div>

                            <!-- Mode 2: File Manager Input -->
                            <div id="fav_source_fm" style="display: none;">
                                <input type="hidden" name="favicon_file_manager" id="fav_fm_value" value="">
                                <div class="fm-selected-box">
                                    <button type="button" class="btn-primary" style="padding: 7px 14px; font-size: 12.5px; border-radius: 8px;" onclick="openFmModal('fav')">
                                        <i class="fa-solid fa-images"></i> Select from File Manager
                                    </button>
                                    <span id="fav_fm_selected_label" style="font-size: 12px; font-weight: 600; color: #64748b;">No file selected from File Manager</span>
                                </div>
                            </div>
                        </div>

                        <!-- Logo -->
                        <div class="form-group">
                            <label>Institute Logo (PNG or SVG recommended)</label>
                            
                            <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 12px;">
                                <div style="width: 48px; height: 48px; border-radius: 10px; border: 1.5px solid #cbd5e1; background: #f8fafc; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 4px;" id="logo_current_preview_box">
                                    <?php if (!empty($institution->logo) && file_exists(FCPATH . 'uploads/' . $institution->logo)): ?>
                                        <img src="<?php echo base_url('uploads/' . $institution->logo); ?>" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;" id="logo_current_img">
                                    <?php else: ?>
                                        <i class="fa-solid fa-graduation-cap" style="color: #94a3b8; font-size: 20px;" id="logo_current_icon"></i>
                                    <?php endif; ?>
                                </div>
                                <div style="font-size: 12px; color: #64748b;">
                                    Current: <strong id="logo_current_name"><?php echo !empty($institution->logo) ? htmlspecialchars((string)($institution->logo ?? '')) : 'Default Logo'; ?></strong>
                                </div>
                            </div>

                            <!-- Source Tabs -->
                            <div class="source-tabs">
                                <button type="button" class="source-tab-btn active" id="logo_tab_local" onclick="switchUploadSource('logo', 'local')">
                                    <i class="fa-solid fa-desktop"></i> Upload Local File
                                </button>
                                <button type="button" class="source-tab-btn" id="logo_tab_fm" onclick="switchUploadSource('logo', 'fm')">
                                    <i class="fa-solid fa-folder-open"></i> Choose File Manager
                                </button>
                            </div>

                            <!-- Mode 1: Local Input -->
                            <div id="logo_source_local">
                                <input type="file" name="logo" accept="image/*" class="form-control" style="font-size: 13px;">
                            </div>

                            <!-- Mode 2: File Manager Input -->
                            <div id="logo_source_fm" style="display: none;">
                                <input type="hidden" name="logo_file_manager" id="logo_fm_value" value="">
                                <div class="fm-selected-box">
                                    <button type="button" class="btn-primary" style="padding: 7px 14px; font-size: 12.5px; border-radius: 8px;" onclick="openFmModal('logo')">
                                        <i class="fa-solid fa-images"></i> Select from File Manager
                                    </button>
                                    <span id="logo_fm_selected_label" style="font-size: 12px; font-weight: 600; color: #64748b;">No file selected from File Manager</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; margin-bottom: 40px;">
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Save Institute Settings
                    </button>
                </div>

            </form>

        </main>

        <footer class="inst-footer">
            &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($institution->school_name ?? 'Edu Nur'); ?>. Powered by Nur-Lab Solution.
        </footer>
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
        let activeFmTarget = null; // 'fav' or 'logo'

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
            previewBox.innerHTML = '<img src="' + imgUrl + '" style="width:100%; height:100%; object-fit:contain;">';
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

        // --- Cascading Location Dropdowns ---
        function onCountryChange(countryId) {
            const countrySelect = document.getElementById('inst_country_id');
            const stateSelect   = document.getElementById('inst_state_id');
            const citySelect    = document.getElementById('inst_city_id');
            const countryNameInput = document.getElementById('inst_country_name');
            const stateNameInput   = document.getElementById('inst_state_name');
            const cityNameInput    = document.getElementById('inst_city_name');

            if (countrySelect.selectedIndex > 0) {
                countryNameInput.value = countrySelect.options[countrySelect.selectedIndex].text.trim();
            } else {
                countryNameInput.value = '';
            }

            stateSelect.innerHTML = '<option value="">Loading states...</option>';
            citySelect.innerHTML  = '<option value="">-- Select City / District --</option>';
            stateNameInput.value  = '';
            cityNameInput.value   = '';

            if (!countryId) {
                stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                return;
            }

            // Fetch States
            fetch('<?php echo site_url("institution/get_states_by_country/"); ?>' + countryId)
                .then(res => res.json())
                .then(data => {
                    stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                    if (data && data.length > 0) {
                        data.forEach(s => {
                            const opt = document.createElement('option');
                            opt.value = s.id;
                            opt.textContent = s.name;
                            stateSelect.appendChild(opt);
                        });
                        citySelect.innerHTML = '<option value="">-- First Select State / Division --</option>';
                    } else {
                        stateSelect.innerHTML = '<option value="">No states found (General / None)</option>';
                        // If country has no states, load cities directly for country
                        fetch('<?php echo site_url("institution/get_cities_by_country/"); ?>' + countryId)
                            .then(res => res.json())
                            .then(cities => {
                                citySelect.innerHTML = '<option value="">-- Select City / District --</option>';
                                if (cities && cities.length > 0) {
                                    cities.forEach(c => {
                                        const opt = document.createElement('option');
                                        opt.value = c.id;
                                        opt.textContent = c.name;
                                        citySelect.appendChild(opt);
                                    });
                                }
                            })
                            .catch(err => console.error(err));
                    }
                })
                .catch(err => {
                    console.error('Error fetching states:', err);
                    stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                });
        }

        function onStateChange(stateId) {
            const stateSelect    = document.getElementById('inst_state_id');
            const citySelect     = document.getElementById('inst_city_id');
            const stateNameInput = document.getElementById('inst_state_name');
            const cityNameInput  = document.getElementById('inst_city_name');

            if (stateSelect.selectedIndex > 0) {
                stateNameInput.value = stateSelect.options[stateSelect.selectedIndex].text.trim();
            } else {
                stateNameInput.value = '';
            }

            citySelect.innerHTML = '<option value="">Loading cities...</option>';
            cityNameInput.value  = '';

            if (!stateId) {
                const countryId = document.getElementById('inst_country_id').value;
                if (countryId) {
                    onCountryChange(countryId);
                } else {
                    citySelect.innerHTML = '<option value="">-- Select City / District --</option>';
                }
                return;
            }

            fetch('<?php echo site_url("institution/get_cities_by_state/"); ?>' + stateId)
                .then(res => res.json())
                .then(data => {
                    citySelect.innerHTML = '<option value="">-- Select City / District --</option>';
                    if (data && data.length > 0) {
                        data.forEach(c => {
                            const opt = document.createElement('option');
                            opt.value = c.id;
                            opt.textContent = c.name;
                            citySelect.appendChild(opt);
                        });
                    } else {
                        citySelect.innerHTML = '<option value="">No specific cities found</option>';
                    }
                })
                .catch(err => {
                    console.error('Error fetching cities:', err);
                    citySelect.innerHTML = '<option value="">-- Select City / District --</option>';
                });
        }

        function onCityChange(cityId) {
            const citySelect    = document.getElementById('inst_city_id');
            const cityNameInput = document.getElementById('inst_city_name');
            if (citySelect.selectedIndex > 0) {
                cityNameInput.value = citySelect.options[citySelect.selectedIndex].text.trim();
            } else {
                cityNameInput.value = '';
            }
        }
    </script>

</body>
</html>
