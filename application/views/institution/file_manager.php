<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Institution File Manager', 'institution' => $institution)); ?>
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

        .filter-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            background: #ffffff;
            padding: 14px 20px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }

        .filter-tabs-group {
            display: flex;
            gap: 6px;
            background: #f8fafc;
            padding: 4px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }
        .tab-btn {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            border: none;
            background: transparent;
            transition: all 0.2s;
        }
        .tab-btn.active {
            background: #ffffff;
            color: #2563eb;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .search-input-box {
            position: relative;
            min-width: 260px;
        }
        .search-input-box input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            outline: none;
            transition: border 0.2s, box-shadow 0.2s;
        }
        .search-input-box input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        .search-input-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .btn-upload-file {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 10px rgba(37,99,235,0.25);
            transition: all 0.2s;
        }
        .btn-upload-file:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(37,99,235,0.35);
        }

        /* Files Grid Gallery */
        .files-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .file-card-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .file-card-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(0,0,0,0.06);
            border-color: #cbd5e1;
        }

        .file-preview-area {
            width: 100%;
            height: 150px;
            background: #f8fafc;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-bottom: 1px solid #f1f5f9;
        }
        .file-preview-area img {
            max-width: 90%;
            max-height: 90%;
            width: auto;
            height: auto;
            object-fit: contain;
            transition: transform 0.2s;
        }
        .file-card-box:hover .file-preview-area img {
            transform: scale(1.05);
        }

        .file-meta-area {
            padding: 14px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .file-title-text {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 4px;
        }

        .file-sub-info {
            font-size: 11.5px;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 4px;
        }

        .btn-card-action {
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            cursor: pointer;
            transition: all 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-decoration: none;
            line-height: 1.2;
        }
        .btn-card-action i {
            font-size: 10.5px;
        }
        .btn-card-action:hover {
            background: #eff6ff;
            color: #2563eb;
            border-color: #bfdbfe;
        }
        .btn-card-danger:hover {
            background: #fef2f2;
            color: #dc2626;
            border-color: #fecaca;
        }

        /* Modal Overlay */
        .modal-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6); display: none; align-items: center; justify-content: center;
            z-index: 9999; padding: 16px; backdrop-filter: blur(4px);
        }
        .modal-overlay.show { display: flex; }
        .modal-box { background: #ffffff; width: 100%; max-width: 520px; border-radius: 16px; padding: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); }

        .drop-zone {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.2s;
        }
        .drop-zone:hover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .toast-notify {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #0f172a;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            z-index: 99999;
            display: none;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>
<body>
    <?php $this->load->view('institution/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('institution/includes/header'); ?>
        <main class="content-container">
                <!-- Page Title & Header -->
                <div style="margin-bottom: 24px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;">
                    <div>
                        <div style="display:inline-flex; align-items:center; gap:6px; background:#eff6ff; color:#2563eb; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700; margin-bottom:8px;">
                            <i class="fa-solid fa-lock"></i> Isolated Storage &bull; <?php echo html_escape((string)($institution->school_name ?? '')); ?>
                        </div>
                        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Campus File Manager</h1>
                        <p style="color:#64748b; font-size:14px;">Upload, store, organize, and copy direct links for files used across your institution portal.</p>
                    </div>

                    <button type="button" class="btn-upload-file" onclick="openUploadModal()">
                        <i class="fa-solid fa-cloud-arrow-up"></i> Upload New Files
                    </button>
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
                // Pre-calculate file statistics
                $total_files = count($files ?? []);
                $total_bytes = 0;
                $img_count = 0;
                $doc_count = 0;
                $archive_count = 0;

                if (!empty($files)) {
                    foreach ($files as $fl) {
                        $total_bytes += intval($fl['size_bytes'] ?? 0);
                        $cat = $fl['category'] ?? 'other';
                        if ($cat === 'image') $img_count++;
                        elseif ($cat === 'document') $doc_count++;
                        elseif ($cat === 'archive') $archive_count++;
                    }
                }

                $formatted_total_size = '0 B';
                if ($total_bytes >= 1073741824) {
                    $formatted_total_size = number_format($total_bytes / 1073741824, 2) . ' GB';
                } elseif ($total_bytes >= 1048576) {
                    $formatted_total_size = number_format($total_bytes / 1048576, 2) . ' MB';
                } elseif ($total_bytes >= 1024) {
                    $formatted_total_size = number_format($total_bytes / 1024, 2) . ' KB';
                } else {
                    $formatted_total_size = $total_bytes . ' B';
                }
                ?>

                <!-- Stats Summary Cards -->
                <div class="stats-summary-grid">
                    <div class="stat-card-box">
                        <div>
                            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Total Files Uploaded</div>
                            <div style="font-size:24px; font-weight:800; color:#0f172a; margin-top:2px;"><?php echo $total_files; ?> Files</div>
                        </div>
                        <div class="stat-icon-wrapper" style="background:#eff6ff; color:#2563eb;">
                            <i class="fa-solid fa-folder-open"></i>
                        </div>
                    </div>
                    <div class="stat-card-box">
                        <div>
                            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Total Storage Used</div>
                            <div style="font-size:24px; font-weight:800; color:#16a34a; margin-top:2px;"><?php echo $formatted_total_size; ?></div>
                        </div>
                        <div class="stat-icon-wrapper" style="background:#dcfce7; color:#16a34a;">
                            <i class="fa-solid fa-hard-drive"></i>
                        </div>
                    </div>
                    <div class="stat-card-box">
                        <div>
                            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Max File Upload Limit</div>
                            <div style="font-size:24px; font-weight:800; color:#d97706; margin-top:2px;"><?php echo $max_size_mb; ?> MB</div>
                        </div>
                        <div class="stat-icon-wrapper" style="background:#fffbeb; color:#d97706;">
                            <i class="fa-solid fa-upload"></i>
                        </div>
                    </div>
                </div>

                <!-- Filter Toolbar -->
                <div class="filter-toolbar">
                    <div class="filter-tabs-group">
                        <button type="button" class="tab-btn active" onclick="filterFiles('all', this)">All Files (<?php echo $total_files; ?>)</button>
                        <button type="button" class="tab-btn" onclick="filterFiles('image', this)">Images (<?php echo $img_count; ?>)</button>
                        <button type="button" class="tab-btn" onclick="filterFiles('document', this)">Documents (<?php echo $doc_count; ?>)</button>
                        <button type="button" class="tab-btn" onclick="filterFiles('archive', this)">Archives (<?php echo $archive_count; ?>)</button>
                    </div>

                    <div class="search-input-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="fileSearchInput" onkeyup="searchFiles()" placeholder="Search file name or extension...">
                    </div>
                </div>

                <!-- Files Grid -->
                <div class="files-grid" id="filesGrid">
                    <?php if (!empty($files)): ?>
                        <?php foreach ($files as $file): ?>
                            <?php
                            $f_name = $file['name'];
                            $f_url  = $file['url'];
                            $f_ext  = strtolower($file['ext']);
                            $f_cat  = $file['category'];
                            $is_sys = !empty($file['is_system']);
                            ?>
                            <div class="file-card-box" data-cat="<?php echo $f_cat; ?>" data-name="<?php echo html_escape(strtolower($f_name . ' ' . $f_ext)); ?>">
                                <div class="file-preview-area">
                                    <?php if ($f_cat === 'image'): ?>
                                        <img src="<?php echo $f_url; ?>" alt="<?php echo html_escape($f_name); ?>" loading="lazy">
                                    <?php elseif ($f_cat === 'document'): ?>
                                        <i class="fa-solid fa-file-pdf" style="font-size:48px; color:#dc2626;"></i>
                                    <?php elseif ($f_cat === 'archive'): ?>
                                        <i class="fa-solid fa-file-zipper" style="font-size:48px; color:#d97706;"></i>
                                    <?php elseif ($f_cat === 'media'): ?>
                                        <i class="fa-solid fa-file-video" style="font-size:48px; color:#9333ea;"></i>
                                    <?php else: ?>
                                        <i class="fa-solid fa-file" style="font-size:48px; color:#64748b;"></i>
                                    <?php endif; ?>

                                    <?php if ($is_sys): ?>
                                        <span style="position:absolute; top:8px; left:8px; background:#2563eb; color:#fff; padding:2px 8px; border-radius:6px; font-size:10px; font-weight:800; text-transform:uppercase;">
                                            <?php echo html_escape($file['label'] ?? 'System'); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="file-meta-area">
                                    <div>
                                        <div class="file-title-text" title="<?php echo html_escape($f_name); ?>"><?php echo html_escape($f_name); ?></div>
                                        <div class="file-sub-info">
                                            <span><i class="fa-solid fa-hard-drive"></i> <?php echo $file['size_formatted']; ?></span>
                                            <span style="font-family:monospace; text-transform:uppercase; font-weight:700; background:#f1f5f9; padding:1px 6px; border-radius:4px;">.<?php echo html_escape($f_ext); ?></span>
                                        </div>
                                    </div>

                                    <div style="margin-top:14px; display:flex; gap:6px; flex-wrap:wrap;">
                                        <button type="button" class="btn-card-action" onclick='copyFileUrl(<?php echo htmlspecialchars(json_encode((string)$f_url), ENT_QUOTES, "UTF-8"); ?>)' title="Copy Direct URL Link">
                                            <i class="fa-regular fa-copy"></i> Copy Link
                                        </button>
                                        <a href="<?php echo $f_url; ?>" target="_blank" class="btn-card-action" title="View / Open File">
                                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Open
                                        </a>

                                        <button type="button" class="btn-card-action btn-card-danger" onclick='openDeleteModal(<?php echo htmlspecialchars(json_encode((string)$f_name), ENT_QUOTES, "UTF-8"); ?>)' title="Delete File">
                                            <i class="fa-regular fa-trash-can"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="grid-column:1/-1; text-align:center; padding:60px; background:#ffffff; border-radius:16px; border:1px solid #e2e8f0;">
                            <i class="fa-solid fa-folder-open" style="font-size:48px; color:#cbd5e1; margin-bottom:12px;"></i>
                            <h3 style="font-size:18px; font-weight:800; color:#0f172a; margin-bottom:4px;">No Files Uploaded Yet</h3>
                            <p style="color:#64748b; font-size:14px; margin-bottom:20px;">Upload images, documents, or archives for your institution portal.</p>
                            <button type="button" class="btn-upload-file" onclick="openUploadModal()">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Upload Your First File
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
    </div>

    <!-- Upload Modal -->
    <div id="uploadModal" class="modal-overlay">
        <div class="modal-box">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
                <h3 style="font-size:18px; font-weight:800; color:#0f172a;">Upload Files to Campus Storage</h3>
                <button type="button" onclick="closeUploadModal()" style="border:none; background:none; font-size:18px; color:#94a3b8; cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form action="<?php echo site_url('institution/file_manager'); ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="upload">

                <div class="drop-zone" onclick="document.getElementById('fileInputModal').click()">
                    <i class="fa-solid fa-cloud-arrow-up" style="font-size:36px; color:#2563eb; margin-bottom:10px;"></i>
                    <div style="font-size:14px; font-weight:700; color:#0f172a;">Click to Browse or Select Files</div>
                    <div style="font-size:12px; color:#64748b; margin-top:4px;">Max single file size: <strong><?php echo $max_size_mb; ?> MB</strong></div>
                    <input type="file" name="media_files[]" id="fileInputModal" multiple style="display:none;" onchange="updateSelectedFilesCount(this)">
                </div>

                <div id="selectedFilesInfo" style="font-size:12px; font-weight:700; color:#2563eb; margin-top:10px; text-align:center;"></div>

                <div style="margin-top:20px; display:flex; justify-content:flex-end; gap:10px;">
                    <button type="button" onclick="closeUploadModal()" style="padding:10px 18px; background:#f1f5f9; color:#475569; border:none; border-radius:8px; font-weight:700; cursor:pointer;">Cancel</button>
                    <button type="submit" class="btn-upload-file"><i class="fa-solid fa-upload"></i> Upload Files</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="deleteModal" class="modal-overlay">
        <div class="modal-box">
            <h3 style="font-size:18px; font-weight:800; color:#0f172a; margin-bottom:12px;">Delete File</h3>
            <p style="font-size:14px; color:#64748b; margin-bottom:16px;">Are you sure you want to delete <strong id="deleteFileNameLabel"></strong>? This action cannot be undone.</p>
            <form action="<?php echo site_url('institution/file_manager'); ?>" method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="file_name" id="deleteFileNameInput">
                <div style="display:flex; justify-content:flex-end; gap:10px;">
                    <button type="button" onclick="closeDeleteModal()" style="padding:10px 18px; background:#f1f5f9; color:#475569; border:none; border-radius:8px; font-weight:700; cursor:pointer;">Cancel</button>
                    <button type="submit" style="padding:10px 18px; background:#ef4444; color:#ffffff; border:none; border-radius:8px; font-weight:700; cursor:pointer;"><i class="fa-solid fa-trash-can"></i> Confirm Delete</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toastNotification" class="toast-notify">
        <i class="fa-solid fa-circle-check" style="color:#10b981; font-size:18px;"></i>
        <span id="toastMessage">Direct file link copied to clipboard!</span>
    </div>

    <script>
        function openUploadModal() {
            document.getElementById('uploadModal').classList.add('show');
        }
        function closeUploadModal() {
            document.getElementById('uploadModal').classList.remove('show');
        }

        function openDeleteModal(fileName) {
            document.getElementById('deleteFileNameInput').value = fileName;
            document.getElementById('deleteFileNameLabel').innerText = fileName;
            document.getElementById('deleteModal').classList.add('show');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('show');
        }

        function updateSelectedFilesCount(input) {
            const info = document.getElementById('selectedFilesInfo');
            if (input.files && input.files.length > 0) {
                info.innerText = input.files.length + ' file(s) selected for upload';
            } else {
                info.innerText = '';
            }
        }

        function copyFileUrl(url) {
            navigator.clipboard.writeText(url).then(() => {
                showToast('Direct file link copied to clipboard!');
            }).catch(err => {
                // Fallback
                const el = document.createElement('textarea');
                el.value = url;
                document.body.appendChild(el);
                el.select();
                document.execCommand('copy');
                document.body.removeChild(el);
                showToast('Direct file link copied to clipboard!');
            });
        }

        function showToast(msg) {
            const toast = document.getElementById('toastNotification');
            document.getElementById('toastMessage').innerText = msg;
            toast.style.display = 'flex';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        function filterFiles(cat, btn) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const cards = document.querySelectorAll('.file-card-box');
            cards.forEach(card => {
                const c = card.getAttribute('data-cat');
                if (cat === 'all' || c === cat) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function searchFiles() {
            const q = document.getElementById('fileSearchInput').value.toLowerCase().trim();
            const cards = document.querySelectorAll('.file-card-box');
            cards.forEach(card => {
                const text = card.getAttribute('data-name') || '';
                if (text.includes(q)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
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
        pv.style.cssText = 'display:flex;flex-wrap:wrap;gap:6px;margin-top:6px;';
        fi.parentNode.appendChild(pv);
        fi.addEventListener('change', () => {
            pv.innerHTML = '';
            Array.from(fi.files || []).forEach(f => {
                if (f.type.startsWith('image/')) {
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(f);
                    img.style.cssText = 'width:56px;height:44px;object-fit:cover;border-radius:6px;border:1px solid #cbd5e1;';
                    pv.appendChild(img);
                } else {
                    const s = document.createElement('span');
                    s.style.cssText = 'background:#eff6ff;color:#1d4ed8;padding:3px 8px;border-radius:6px;font-size:11px;';
                    s.textContent = f.name;
                    pv.appendChild(s);
                }
            });
        });
    }
    const grid = document.querySelector('.files-grid, table');
    if (grid) {
        const s = document.createElement('input');
        s.type = 'text'; s.placeholder = 'Search files by name…';
        s.style.cssText = 'width:100%;max-width:300px;padding:7px 12px;border:1px solid #cbd5e1;border-radius:8px;margin-bottom:12px;font-size:12.5px;';
        s.oninput = () => {
            const q = s.value.toLowerCase();
            grid.querySelectorAll('.file-card, tbody tr').forEach(el => el.style.display = el.innerText.toLowerCase().includes(q) ? '' : 'none');
        };
        grid.parentNode.insertBefore(s, grid);
    }
});
</script>
</body>
</html>
