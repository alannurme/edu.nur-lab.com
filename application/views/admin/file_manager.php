<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'File Manager')); ?>
    <style>

        .content-container { padding: 32px; flex: 1; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 24px; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 24px; }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .search-box {
            position: relative;
            width: 300px;
        }

        .search-box input {
            width: 100%;
            padding: 10px 14px 10px 38px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }

        .btn-upload {
            background-color: #2563eb;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }

        .btn-upload:hover { background-color: #1d4ed8; }

        /* Media Grid Gallery */
        .media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .media-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
        }

        .media-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        .preview-box {
            width: 100%;
            height: 150px;
            background: #f1f5f9;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .preview-box img {
            max-width: 90%;
            max-height: 90%;
            width: auto;
            height: auto;
            object-fit: contain;
            transition: transform 0.2s;
        }
        .media-card:hover .preview-box img {
            transform: scale(1.05);
        }

        .ext-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(15, 23, 42, 0.75);
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            padding: 3px 8px;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .card-details {
            padding: 14px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .file-name {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 4px;
        }

        .file-meta {
            font-size: 11px;
            color: #64748b;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
        }

        .card-actions {
            display: flex;
            gap: 6px;
        }

        .btn-card {
            flex: 1;
            padding: 6px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            text-align: center;
            transition: all 0.15s;
        }

        .btn-card:hover {
            border-color: #2563eb;
            color: #2563eb;
            background: #eff6ff;
        }

        .btn-card.delete {
            color: #dc2626;
            border-color: #fca5a5;
        }

        .btn-card.delete:hover {
            background: #fef2f2;
            border-color: #dc2626;
        }

        /* Modal Overlay */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 300;
        }

        .modal-overlay.show { display: flex; }

        .modal-box {
            background: #ffffff;
            width: 100%;
            max-width: 500px;
            border-radius: 16px;
            padding: 24px;
        }

        .admin-footer {
            padding: 20px 32px;
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
            color: #64748b;
            text-align: center;
        }

        /* Toast notification */
        #toastNotice {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #0f172a;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            display: none;
            z-index: 400;
        }

        /* Full Page Drag & Drop Overlay */
        .drag-drop-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(37, 99, 235, 0.92);
            backdrop-filter: blur(4px);
            z-index: 999;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            pointer-events: none;
            transition: all 0.2s ease-in-out;
        }

        .drag-drop-overlay.active {
            display: flex;
        }

        .drag-drop-overlay i {
            font-size: 64px;
            margin-bottom: 16px;
            animation: bounce 1.2s infinite ease-in-out;
        }

        .drag-drop-overlay h3 {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .drag-drop-overlay p {
            font-size: 14px;
            opacity: 0.9;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        /* Modal Dropzone Styling */
        .drop-zone {
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            padding: 40px 24px;
            text-align: center;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            margin-bottom: 24px;
            transition: all 0.25s ease;
            cursor: pointer;
            position: relative;
        }

        .drop-zone:hover, .drop-zone.dragover {
            border-color: #2563eb;
            background: #eff6ff;
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.08);
        }

        .drop-zone-icon {
            width: 64px;
            height: 64px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px auto;
            font-size: 28px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
            transition: transform 0.2s;
        }

        .drop-zone:hover .drop-zone-icon {
            transform: scale(1.1);
        }

        .btn-browse {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 20px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            cursor: pointer;
            margin-top: 12px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            transition: all 0.15s ease;
        }

        .drop-zone:hover .btn-browse {
            border-color: #2563eb;
            color: #2563eb;
            background: #ffffff;
        }

        .file-hidden-input {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .content-container { padding: 18px !important; }
            .page-header { flex-direction: column; align-items: stretch !important; }
            .page-header > div:last-child { flex-direction: column; width: 100%; }
            .search-box { width: 100% !important; }
            .btn-upload { width: 100%; justify-content: center; }
            .media-grid { grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)) !important; gap: 10px !important; }
            .preview-box { height: 110px !important; }
            .card-details { padding: 10px !important; }
            .file-name { font-size: 12px !important; }
            .modal-box { margin: 16px; padding: 18px !important; }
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

            <?php if(!empty($error)): ?>
                <div class="alert-error"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="page-header">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">File Manager</h2>
                    <p style="font-size: 14px; color: #64748b;">Browse, upload & manage all website uploaded media images</p>
                </div>

                <div style="display: flex; gap: 12px; align-items: center;">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="fileSearchInput" placeholder="Search files by name...">
                    </div>
                    <button class="btn-upload" id="openUploadModalBtn">
                        <i class="fa-solid fa-cloud-arrow-up"></i> Upload Image
                    </button>
                </div>
            </div>

            <div class="media-grid" id="mediaGrid">
                <?php if(!empty($files)): ?>
                    <?php foreach($files as $file): ?>
                        <div class="media-card" data-filename="<?php echo htmlspecialchars(strtolower($file['name'])); ?>">
                            <div class="preview-box">
                                <img src="<?php echo htmlspecialchars($file['url']); ?>" alt="<?php echo htmlspecialchars($file['name']); ?>" loading="lazy">
                                <span class="ext-badge"><?php echo htmlspecialchars($file['ext']); ?></span>
                            </div>
                            <div class="card-details">
                                <div>
                                    <div class="file-name" title="<?php echo htmlspecialchars($file['name']); ?>">
                                        <?php echo htmlspecialchars($file['name']); ?>
                                    </div>
                                    <div class="file-meta">
                                        <span><?php echo $file['size']; ?></span>
                                        <span><?php echo date('M d, Y', strtotime($file['date'])); ?></span>
                                    </div>
                                </div>
                                <div class="card-actions">
                                    <button class="btn-card copy-url-btn" data-url="<?php echo htmlspecialchars($file['url']); ?>" title="Copy Image URL">
                                        <i class="fa-regular fa-copy"></i> Copy
                                    </button>
                                    <button class="btn-card view-btn" data-url="<?php echo htmlspecialchars($file['url']); ?>" data-name="<?php echo htmlspecialchars($file['name']); ?>" title="View Image">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                    <form method="POST" action="<?php echo site_url('admin/file_manager'); ?>" style="display: inline; flex: 1;" onsubmit='return confirm(<?php echo htmlspecialchars(json_encode("Delete image " . ($file['name'] ?? '') . "?"), ENT_QUOTES, "UTF-8"); ?>);'>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="filename" value="<?php echo htmlspecialchars($file['name']); ?>">
                                        <button type="submit" class="btn-card delete" style="width: 100%;" title="Delete Image">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: 1 / -1; background: #ffffff; padding: 48px; border-radius: 12px; border: 1px solid #e2e8f0; text-align: center; color: #94a3b8;">
                        <i class="fa-regular fa-image" style="font-size: 36px; margin-bottom: 12px;"></i>
                        <p style="font-size: 15px; font-weight: 600;">No uploaded images found in File Manager.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>

        <footer class="admin-footer">
            &copy; <?php echo date('Y'); ?> Edu Nur-Lab Administration Panel. All rights reserved.
        </footer>
    </div>

    <!-- Drag & Drop Fullscreen Overlay -->
    <div class="drag-drop-overlay" id="dragDropOverlay">
        <i class="fa-solid fa-cloud-arrow-up"></i>
        <h3>Drop Image File Here to Upload</h3>
        <p>Supports JPG, PNG, GIF, WEBP, SVG & ICO formats</p>
    </div>

    <!-- Modal for File Upload -->
    <div class="modal-overlay" id="uploadModal">
        <div class="modal-box">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 18px; font-weight: 700;">Upload New Image</h3>
                <button id="closeUploadModalBtn" style="border:none; background:none; font-size: 20px; cursor:pointer; color: #94a3b8;">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('admin/file_manager'); ?>" enctype="multipart/form-data" id="uploadForm">
                <input type="hidden" name="action" value="upload">
                <div class="drop-zone" id="modalDropZone">
                    <div class="drop-zone-icon">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>
                    <p style="font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">Drag & drop image file here</p>
                    <p style="font-size: 12px; color: #64748b; margin-bottom: 14px;">Supports JPG, PNG, GIF, WEBP, SVG or ICO (Max 10MB)</p>
                    <div class="btn-browse">
                        <i class="fa-regular fa-folder-open"></i> <span id="fileNameDisplay">Browse Local Files</span>
                    </div>
                    <input type="file" name="media_files[]" id="mediaFileInput" class="file-hidden-input" accept="image/*" multiple required>
                </div>
                <button type="submit" class="btn-upload" style="width: 100%; justify-content: center;">
                    Upload File Now
                </button>
            </form>
        </div>
    </div>

    <!-- Modal for Lightbox Preview -->
    <div class="modal-overlay" id="lightboxModal">
        <div class="modal-box" style="max-width: 700px; padding: 16px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <h4 id="previewTitle" style="font-size: 14px; font-weight: 700; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"></h4>
                <button id="closePreviewBtn" style="border:none; background:none; font-size: 22px; cursor:pointer; color: #64748b;">&times;</button>
            </div>
            <div style="background: #0f172a; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center; min-height: 300px; max-height: 500px;">
                <img id="previewImage" src="" alt="Preview" style="max-width: 100%; max-height: 480px; object-fit: contain;">
            </div>
        </div>
    </div>

    <div id="toastNotice">Image URL copied to clipboard!</div>

    <script>
        const uploadModal = document.getElementById('uploadModal');
        const openUploadModalBtn = document.getElementById('openUploadModalBtn');
        const closeUploadModalBtn = document.getElementById('closeUploadModalBtn');

        openUploadModalBtn.addEventListener('click', () => uploadModal.classList.add('show'));
        closeUploadModalBtn.addEventListener('click', () => uploadModal.classList.remove('show'));

        const lightboxModal = document.getElementById('lightboxModal');
        const previewImage = document.getElementById('previewImage');
        const previewTitle = document.getElementById('previewTitle');
        const closePreviewBtn = document.getElementById('closePreviewBtn');

        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                previewImage.src = this.dataset.url;
                previewTitle.textContent = this.dataset.name;
                lightboxModal.classList.add('show');
            });
        });

        closePreviewBtn.addEventListener('click', () => lightboxModal.classList.remove('show'));

        // Copy URL functionality
        const toastNotice = document.getElementById('toastNotice');
        document.querySelectorAll('.copy-url-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const url = this.dataset.url;
                navigator.clipboard.writeText(url).then(() => {
                    toastNotice.style.display = 'block';
                    setTimeout(() => {
                        toastNotice.style.display = 'none';
                    }, 2500);
                });
            });
        });

        // Full Window Drag & Drop Event Listeners
        const dragDropOverlay = document.getElementById('dragDropOverlay');
        const uploadForm = document.getElementById('uploadForm');
        const mediaFileInput = document.getElementById('mediaFileInput');
        const modalDropZone = document.getElementById('modalDropZone');

        let dragTimer;

        window.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.stopPropagation();
            dragDropOverlay.classList.add('active');
            clearTimeout(dragTimer);
        });

        window.addEventListener('dragleave', function(e) {
            e.preventDefault();
            e.stopPropagation();
            dragTimer = setTimeout(() => {
                dragDropOverlay.classList.remove('active');
            }, 100);
        });

        window.addEventListener('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            dragDropOverlay.classList.remove('active');

            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                const files = e.dataTransfer.files;
                mediaFileInput.files = files;
                uploadForm.submit();
            }
        });

        // Drop zone inside modal drag effects
        if (modalDropZone) {
            ['dragenter', 'dragover'].forEach(eventName => {
                modalDropZone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    modalDropZone.classList.add('dragover');
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                modalDropZone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    modalDropZone.classList.remove('dragover');
                }, false);
            });

            modalDropZone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                const files = dt.files;
                if (files.length > 0) {
                    mediaFileInput.files = files;
                    uploadForm.submit();
                }
            });
        }
        // Display selected file name(s)
        const fileNameDisplay = document.getElementById('fileNameDisplay');
        if (mediaFileInput && fileNameDisplay) {
            mediaFileInput.addEventListener('change', function() {
                if (this.files && this.files.length > 1) {
                    fileNameDisplay.textContent = 'Selected: ' + this.files.length + ' image files';
                } else if (this.files && this.files.length === 1) {
                    fileNameDisplay.textContent = 'Selected: ' + this.files[0].name;
                } else {
                    fileNameDisplay.textContent = 'Browse Local Files';
                }
            });
        }

        // Search Filter
        const fileSearchInput = document.getElementById('fileSearchInput');
        if (fileSearchInput) {
            const mediaCards = document.querySelectorAll('.media-card');
            fileSearchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                mediaCards.forEach(card => {
                    const filename = card.dataset.filename;
                    if (filename.includes(query)) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }
    </script>
</body>
</html>
