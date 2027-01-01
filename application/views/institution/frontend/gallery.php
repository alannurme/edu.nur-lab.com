<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Photo Gallery Management', 'institution' => $institution)); ?>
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
        .source-tabs {
            display: inline-flex;
            background: #f1f5f9;
            padding: 3px;
            border-radius: 10px;
            gap: 4px;
            margin-bottom: 8px;
            border: 1px solid #e2e8f0;
        }

        .source-tab-btn {
            font-size: 11.5px;
            font-weight: 700;
            color: #64748b;
            padding: 5px 12px;
            border-radius: 8px;
            border: none;
            background: transparent;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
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
            padding: 8px 12px;
            border-radius: 10px;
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
                        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Photo Gallery</h1>
                        <p style="color:#64748b; font-size:14px;">Upload and publish photos of campus events, ceremonies, labs, and activities.</p>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <div class="settings-card">
                    <h3 style="font-size:16px; font-weight:800; color:#0f172a; margin-bottom:16px;">Upload New Photo</h3>
                    <form action="<?php echo site_url('institution/frontend_gallery'); ?>" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add">
                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:14px; margin-bottom:14px;">
                            <div>
                                <label style="font-size:12px; font-weight:700; color:#475569;">Category</label>
                                <select name="category_id" class="form-control">
                                    <option value="0">General Album</option>
                                    <?php if (!empty($categories)): ?>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat->id; ?>"><?php echo html_escape((string)($cat->name ?? '')); ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div>
                                <label style="font-size:12px; font-weight:700; color:#475569;">Photo Title / Caption</label>
                                <input type="text" name="title" class="form-control" required placeholder="e.g. Science Fair Prize Ceremony">
                            </div>
                        </div>

                        <div style="margin-bottom:16px;">
                            <label style="font-size:12px; font-weight:700; color:#475569; display:block; margin-bottom:6px;">Image File</label>
                            
                            <!-- Source Tabs -->
                            <div class="source-tabs">
                                <button type="button" class="source-tab-btn active" id="gallery_tab_local" onclick="switchUploadSource('gallery', 'local')">
                                    <i class="fa-solid fa-desktop"></i> Upload Local File
                                </button>
                                <button type="button" class="source-tab-btn" id="gallery_tab_fm" onclick="switchUploadSource('gallery', 'fm')">
                                    <i class="fa-solid fa-folder-open"></i> Choose File Manager
                                </button>
                            </div>

                            <!-- Mode 1: Local Input -->
                            <div id="gallery_source_local">
                                <input type="file" name="image" accept="image/*" class="form-control" style="font-size: 13px;">
                            </div>

                            <!-- Mode 2: File Manager Input -->
                            <div id="gallery_source_fm" style="display: none;">
                                <input type="hidden" name="image_file_manager" id="gallery_fm_value" value="">
                                <div class="fm-selected-box">
                                    <button type="button" class="btn-submit" style="padding: 7px 14px; font-size: 12.5px; border-radius: 8px;" onclick="openFmModal('gallery')">
                                        <i class="fa-solid fa-images"></i> Select from File Manager
                                    </button>
                                    <span id="gallery_fm_selected_label" style="font-size: 12px; font-weight: 600; color: #64748b;">No file selected</span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit">
                            <i class="fa-solid fa-upload"></i> Upload to Gallery
                        </button>
                    </form>
                </div>

                <div class="settings-card">
                    <h3 style="font-size:16px; font-weight:800; color:#0f172a; margin-bottom:8px;">Uploaded Photos</h3>
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Preview</th>
                                <th>Photo Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($photos)): ?>
                                <?php foreach ($photos as $p): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($p->image) && file_exists(FCPATH . 'uploads/' . $p->image)): ?>
                                                <img src="<?php echo base_url('uploads/' . $p->image); ?>" style="width:60px; height:45px; object-fit:cover; border-radius:8px; border:1px solid #e2e8f0;">
                                            <?php else: ?>
                                                <span style="color:#94a3b8; font-size:12px;">No Image</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="font-weight:700;"><?php echo html_escape((string)($p->title ?? '')); ?></td>
                                        <td><span style="background:#f1f5f9; padding:2px 8px; border-radius:6px; font-size:12px; font-weight:700;"><?php echo intval($p->category_id); ?></span></td>
                                        <td>
                                            <?php if ($p->status === 'active'): ?>
                                                <span style="background:#dcfce7; color:#15803d; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700;">Active</span>
                                            <?php else: ?>
                                                <span style="background:#fee2e2; color:#b91c1c; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700;">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align:right;">
                                            <form action="<?php echo site_url('institution/frontend_gallery'); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Delete this photo?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $p->id; ?>">
                                                <button type="submit" style="background:#fee2e2; color:#b91c1c; border:none; padding:6px 12px; border-radius:8px; cursor:pointer; font-weight:700; font-size:12px;">
                                                    <i class="fa-solid fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align:center; color:#94a3b8; padding:30px;">No gallery photos uploaded yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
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
        let activeFmTarget = null; // 'gallery'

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
            const imgName = element.getAttribute('data-name');

            document.getElementById(activeFmTarget + '_fm_value').value = relPath;

            document.getElementById(activeFmTarget + '_fm_selected_label').innerHTML = 
                '<span style="color: #16a34a; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-circle-check"></i> Selected: ' + imgName + '</span>';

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
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fi = document.querySelector('input[type="file"]');
    if (fi) {
        fi.setAttribute('multiple', 'multiple');
        const pv = document.createElement('div');
        pv.style.cssText = 'display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;';
        fi.parentNode.appendChild(pv);
        fi.addEventListener('change', () => {
            pv.innerHTML = '';
            Array.from(fi.files || []).forEach(f => {
                if (!f.type.startsWith('image/')) return;
                const img = document.createElement('img');
                img.src = URL.createObjectURL(f);
                img.style.cssText = 'width:64px;height:48px;object-fit:cover;border-radius:6px;border:1px solid #cbd5e1;';
                pv.appendChild(img);
            });
        });
    }
});
</script>
</body>
</html>
