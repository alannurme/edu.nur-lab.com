<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Upload Content - Attachments Book', 'institution' => $institution)); ?>
    <style>
        :root {
            --brand-primary: #f59e0b;
            --brand-primary-hover: #d97706;
            --brand-primary-light: #fffbeb;
            --brand-primary-soft: #fef3c7;
            --brand-dark: #0f172a;
            --text-heading: #1e293b;
            --text-body: #334155;
            --text-muted: #64748b;
            --border-soft: #e2e8f0;
            --bg-page: #f8fafc;
            --card-bg: #ffffff;
            --radius-md: 10px;
            --radius-lg: 16px;
            --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --shadow-hover: 0 10px 25px -3px rgba(15, 23, 42, 0.08);
        }

        body.dashboard-body {
            background-color: var(--bg-page);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--text-body);
        }

        /* Top Page Header */
        .page-header-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin: 4px 0 0 0;
        }

        .btn-top-add {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 10px 22px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
            transition: all 0.2s ease;
        }

        .btn-top-add:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4);
            color: #ffffff;
        }

        /* KPI Metric Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .stat-icon-amber { background: #fffbeb; color: #d97706; }
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
        .stat-icon-purple { background: #faf5ff; color: #7c3aed; }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Filter Controls Panel */
        .filter-panel-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            padding: 18px 22px;
            margin-bottom: 24px;
        }

        .filter-form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) 120px 100px;
            gap: 16px;
            align-items: flex-end;
        }

        @media (max-width: 900px) {
            .filter-form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-control-custom {
            width: 100%;
            height: 42px;
            padding: 8px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--brand-dark);
            background: #ffffff;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-filter {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            height: 42px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-filter:hover {
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .btn-reset {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid var(--border-soft);
            height: 42px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        /* Content Card */
        .content-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .content-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            background: #ffffff;
        }

        .card-title-group h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title-group p {
            font-size: 12.5px;
            color: var(--text-muted);
            margin: 3px 0 0 0;
        }

        .search-box-wrap {
            position: relative;
            min-width: 250px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .search-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* Attachment Table */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .attachments-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .attachments-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .attachments-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: var(--brand-dark);
            vertical-align: middle;
        }

        .attachments-table tr:hover {
            background-color: #fafbfc;
        }

        .badge-type {
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .badge-target {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: capitalize;
            display: inline-block;
        }

        .target-all { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .target-student { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .target-employee { background: #faf5ff; color: #6d28d9; border: 1px solid #e9d5ff; }

        .btn-download {
            background: #f8fafc;
            color: #334155;
            padding: 6px 14px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid var(--border-soft);
            transition: all 0.2s ease;
        }

        .btn-download:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 12px;
        }

        .edit-btn { background: #fef3c7; color: #d97706; margin-right: 6px; }
        .edit-btn:hover { background: #fde68a; }
        .delete-btn { background: #fee2e2; color: #dc2626; }
        .delete-btn:hover { background: #fecaca; }

        /* Modal Dialog */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1050;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
        }

        .modal-overlay.active {
            display: flex;
            animation: fadeIn 0.2s ease-out;
        }

        .modal-box {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 620px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: slideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .modal-header-custom {
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-soft);
        }

        .modal-title-custom {
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close-btn {
            background: #f1f5f9;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
        }

        .modal-close-btn:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        .modal-body-custom {
            padding: 24px;
            max-height: 75vh;
            overflow-y: auto;
        }

        .modal-footer-custom {
            padding: 16px 24px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn-cancel-modal {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            color: var(--text-muted);
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-cancel-modal:hover {
            background: #f1f5f9;
            color: var(--brand-dark);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #fffbeb;
            color: #d97706;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body class="dashboard-body">
    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <!-- Main Content -->
        <main class="content-container">
            
            <!-- Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-cloud-arrow-up" style="color: #f59e0b;"></i>
                        Upload Content (Attachments Book)
                    </h1>
                    <p class="page-subtitle">Publish digital syllabus documents, study lecture notes, reference PDFs, and question banks.</p>
                </div>
                <div>
                    <button type="button" class="btn-top-add" onclick="openAddContentModal()">
                        <i class="fa-solid fa-plus-circle"></i> Upload New Content
                    </button>
                </div>
            </div>

            <!-- Flash Notifications -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #10b981;"></i>
                    <span><?php echo html_escape($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 18px; color: #ef4444;"></i>
                    <span><?php echo html_escape($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Calculated KPI Metrics -->
            <?php
            $total_attachments = !empty($attachments) ? count($attachments) : 0;
            $students_only = 0;
            $staff_only = 0;
            $general_all = 0;
            if (!empty($attachments)) {
                foreach ($attachments as $att) {
                    if ($att->available_for === 'student') $students_only++;
                    elseif ($att->available_for === 'employee') $staff_only++;
                    else $general_all++;
                }
            }
            ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_attachments); ?></div>
                        <div class="stat-label">Total Uploaded Files</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-globe"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($general_all); ?></div>
                        <div class="stat-label">Shared with All</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($students_only); ?></div>
                        <div class="stat-label">Student Materials</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($staff_only); ?></div>
                        <div class="stat-label">Staff Resources</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel-card">
                <form method="GET" action="<?php echo site_url('institution/upload_content'); ?>" class="filter-form-grid">
                    <div>
                        <label class="form-label">Attachment Type</label>
                        <select name="type_id" class="form-control-custom">
                            <option value="">All Attachment Types</option>
                            <?php if (!empty($types)): ?>
                                <?php foreach ($types as $t): ?>
                                    <option value="<?php echo $t->id; ?>" <?php echo ($type_id == $t->id) ? 'selected' : ''; ?>>
                                        <?php echo html_escape((string)($t->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Target Class</label>
                        <select name="class_id" class="form-control-custom">
                            <option value="">All Classes</option>
                            <?php if (!empty($classes)): ?>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo $c->id; ?>" <?php echo ($class_id == $c->id) ? 'selected' : ''; ?>>
                                        <?php echo html_escape((string)($c->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div>
                        <button type="submit" class="btn-filter" style="width: 100%;">
                            <i class="fa-solid fa-filter"></i> Filter
                        </button>
                    </div>

                    <div>
                        <a href="<?php echo site_url('institution/upload_content'); ?>" class="btn-reset" style="width: 100%;">
                            <i class="fa-solid fa-rotate-left"></i> Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Table Card -->
            <div class="content-card">
                <div class="content-card-header">
                    <div class="card-title-group">
                        <h3>
                            <i class="fa-solid fa-file-shield" style="color: #f59e0b;"></i>
                            Uploaded Attachment Documents
                        </h3>
                        <p>Complete repository of downloadable teaching materials and class resources</p>
                    </div>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="contentSearchInput" class="search-input" placeholder="Search title, type, file..." onkeyup="filterContent()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="attachments-table" id="contentTable">
                        <thead>
                            <tr>
                                <th>Content Title</th>
                                <th>Type</th>
                                <th>Target Class</th>
                                <th style="text-align: center;">Available For</th>
                                <th>File Name / Size</th>
                                <th>Publish Date</th>
                                <th style="text-align: center;">Download</th>
                                <th style="text-align: right; width: 100px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($attachments)): ?>
                                <?php foreach ($attachments as $att): ?>
                                    <tr class="content-row-item">
                                        <td style="font-weight: 800; color: #0f172a;">
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <i class="fa-solid fa-file-pdf" style="color: #ef4444; font-size: 16px;"></i>
                                                <span><?php echo html_escape((string)($att->title ?? '')); ?></span>
                                            </div>
                                            <?php if (!empty($att->description)): ?>
                                                <div style="font-size: 12px; font-weight: 400; color: #64748b; margin-top: 2px; max-width: 260px;">
                                                    <?php echo html_escape((string)($att->description ?? '')); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge-type"><?php echo html_escape($att->type_name ?? 'General'); ?></span>
                                        </td>
                                        <td style="font-weight: 700; color: #334155;">
                                            <?php if (!empty($att->class_name)): ?>
                                                <span style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 3px 8px; border-radius: 6px; font-size: 12.5px;">
                                                    <i class="fa-solid fa-graduation-cap" style="color: #f59e0b; margin-right: 4px;"></i>
                                                    <?php echo html_escape((string)($att->class_name ?? '')); ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #64748b; font-size: 12.5px; font-weight: 600;">All Classes</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="badge-target target-<?php echo $att->available_for; ?>">
                                                <?php echo ucfirst((string)($att->available_for ?? '')); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: #1e293b; font-size: 12.5px;"><?php echo html_escape($att->file_name ?? 'Document.pdf'); ?></div>
                                            <div style="font-size: 11px; color: #94a3b8; font-weight: 600; text-transform: uppercase;">
                                                <?php echo html_escape((string)($att->file_type ?? '')); ?> &bull; <?php echo html_escape($att->file_size ?? '1.2 MB'); ?>
                                            </div>
                                        </td>
                                        <td style="font-weight: 600; color: #64748b; font-size: 12.5px;">
                                            <i class="fa-regular fa-calendar" style="margin-right: 4px;"></i>
                                            <?php echo date('d M, Y', strtotime($att->publish_date)); ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <?php
                                            $att_path = trim((string)($att->file_path ?? ''));
                                            $att_drive = !empty($att->drive_link) ? trim((string)$att->drive_link) : (($att_path !== '' && preg_match('#^https?://#i', $att_path)) ? $att_path : '');
                                            $att_local_exists = ($att_path !== '' && strpos($att_path, 'uploads/') === 0 && is_file(FCPATH . $att_path));
                                            if ($att_drive !== ''): ?>
                                                <a href="<?php echo html_escape($att_drive); ?>" target="_blank" rel="noopener" class="btn-download" style="background:#eff6ff; color:#1d4ed8; border-color:#bfdbfe;">
                                                    <i class="fa-brands fa-google-drive"></i> Open Drive
                                                </a>
                                            <?php elseif ($att_local_exists): ?>
                                                <a href="<?php echo html_escape(base_url($att_path)); ?>" target="_blank" rel="noopener" download class="btn-download">
                                                    <i class="fa-solid fa-download"></i> Download
                                                </a>
                                            <?php else: ?>
                                                <span style="font-size:12px; color:#94a3b8; font-style:italic;" title="Re-upload file or attach Google Drive link">No File</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <button type="button" class="action-btn edit-btn" title="Edit" onclick='openEditContentModal(<?php echo json_encode($att, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                <i class="fa-solid fa-pencil"></i>
                                            </button>
                                            <form method="POST" action="<?php echo site_url('institution/upload_content'); ?>" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this attachment content?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $att->id; ?>">
                                                <button type="submit" class="action-btn delete-btn" title="Delete">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                            </div>
                                            <h4 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">No Content Uploaded Yet</h4>
                                            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px 0;">Upload lecture notes, digital syllabuses, or question banks using the button below.</p>
                                            <button type="button" class="btn-top-add" onclick="openAddContentModal()">
                                                <i class="fa-solid fa-plus"></i> Upload First Content
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
        <?php $this->load->view('institution/includes/footer'); ?>
    </div>

    <!-- Add/Edit Content Modal -->
    <div class="modal-overlay" id="contentModal">
        <div class="modal-box">
            <form method="POST" action="<?php echo site_url('institution/upload_content'); ?>" enctype="multipart/form-data">
                <input type="hidden" name="action" id="modalContentAction" value="add">
                <input type="hidden" name="id" id="modalContentId" value="">

                <div class="modal-header-custom">
                    <h3 class="modal-title-custom" id="modalContentTitle">
                        <i class="fa-solid fa-cloud-arrow-up" style="color: #f59e0b;"></i>
                        Upload New Content
                    </h3>
                    <button type="button" class="modal-close-btn" onclick="closeContentModal()">&times;</button>
                </div>

                <div class="modal-body-custom">
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Content Title *</label>
                        <input type="text" name="title" id="modalTitle" required class="form-control-custom" placeholder="e.g. Mathematics Model Test Syllabus">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Attachment Type *</label>
                            <select name="attachment_type_id" id="modalType" required class="form-control-custom">
                                <?php if (!empty($types)): ?>
                                    <?php foreach ($types as $t): ?>
                                        <option value="<?php echo $t->id; ?>"><?php echo html_escape((string)($t->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Available For *</label>
                            <select name="available_for" id="modalAvailable" required class="form-control-custom">
                                <option value="all">All (Students & Staff)</option>
                                <option value="student">Students Only</option>
                                <option value="employee">Staff / Teachers Only</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Target Class (Optional)</label>
                            <select name="class_id" id="modalClass" class="form-control-custom">
                                <option value="">All Classes</option>
                                <?php if (!empty($classes)): ?>
                                    <?php foreach ($classes as $c): ?>
                                        <option value="<?php echo $c->id; ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Publish Date *</label>
                            <input type="date" name="publish_date" id="modalDate" required class="form-control-custom" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label class="form-label"><i class="fa-brands fa-google-drive" style="color:#16a34a; margin-right:4px;"></i> Google Drive Link (Optional)</label>
                        <input type="url" name="drive_link" id="modalDriveLink" class="form-control-custom" placeholder="https://drive.google.com/file/d/.../view?usp=sharing">
                        <small style="display:block; margin-top:4px; font-size:11.5px; color:#64748b;">Paste a Google Drive share link so students/staff can open or download directly.</small>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label class="form-label"><i class="fa-solid fa-paperclip" style="color:#0284c7; margin-right:4px;"></i> Upload File (Optional, Max 10MB)</label>
                        <input type="file" name="attachment_file" id="modalUploadFile" class="form-control-custom" style="padding-top: 8px;" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.jpg,.jpeg,.png,.webp,.zip">
                        <small id="modalCurrentFileHint" style="display:block; margin-top:4px; font-size:11.5px; color:#64748b;">Upload a real document from your device, or provide a Google Drive link above.</small>
                    </div>

                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">File Display Name (Optional)</label>
                            <input type="text" name="file_name" id="modalFileName" class="form-control-custom" placeholder="Auto-filled from uploaded file or Drive">
                        </div>
                        <div>
                            <label class="form-label">Approx. Size</label>
                            <input type="text" name="file_size" id="modalFileSize" class="form-control-custom" placeholder="Auto-detected on upload" value="">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Description / Instructions</label>
                        <textarea name="description" id="modalDesc" rows="3" class="form-control-custom" style="height: auto; padding: 10px;" placeholder="Provide guidelines or student study notes"></textarea>
                    </div>
                </div>

                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel-modal" onclick="closeContentModal()">Cancel</button>
                    <button type="submit" class="btn-top-add" id="modalContentSubmit">Save Content</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const contentModal = document.getElementById('contentModal');
        const modalContentAction = document.getElementById('modalContentAction');
        const modalContentId = document.getElementById('modalContentId');
        const modalContentTitle = document.getElementById('modalContentTitle');
        const modalTitle = document.getElementById('modalTitle');
        const modalType = document.getElementById('modalType');
        const modalAvailable = document.getElementById('modalAvailable');
        const modalClass = document.getElementById('modalClass');
        const modalDate = document.getElementById('modalDate');
        const modalFileName = document.getElementById('modalFileName');
        const modalFileSize = document.getElementById('modalFileSize');
        const modalDriveLink = document.getElementById('modalDriveLink');
        const modalDesc = document.getElementById('modalDesc');
        const modalContentSubmit = document.getElementById('modalContentSubmit');

        function openAddContentModal() {
            modalContentAction.value = 'add';
            modalContentId.value = '';
            modalContentTitle.innerHTML = '<i class="fa-solid fa-cloud-arrow-up" style="color: #f59e0b;"></i> Upload New Content';
            modalContentSubmit.innerHTML = '<i class="fa-solid fa-save"></i> Save Content';

            modalTitle.value = '';
            modalDriveLink.value = '';
            modalFileName.value = '';
            modalFileSize.value = '';
            const up = document.getElementById('modalUploadFile');
            if (up) up.value = '';
            const hint = document.getElementById('modalCurrentFileHint');
            if (hint) hint.textContent = 'Upload a real document from your device, or provide a Google Drive link above.';
            modalDate.value = '<?php echo date('Y-m-d'); ?>';
            modalDesc.value = '';

            contentModal.classList.add('active');
        }

        function openEditContentModal(att) {
            modalContentAction.value = 'edit';
            modalContentId.value = att.id;
            modalContentTitle.innerHTML = '<i class="fa-solid fa-pencil" style="color: #f59e0b;"></i> Edit Uploaded Content';
            modalContentSubmit.innerHTML = '<i class="fa-solid fa-check"></i> Update Content';

            modalTitle.value = att.title || '';
            modalType.value = att.attachment_type_id || '';
            modalAvailable.value = att.available_for || 'all';
            modalClass.value = att.class_id || '';
            modalDate.value = att.publish_date || '<?php echo date('Y-m-d'); ?>';
            modalDriveLink.value = att.drive_link || ((att.file_path && /^https?:\/\//i.test(att.file_path)) ? att.file_path : '');
            modalFileName.value = att.file_name || '';
            modalFileSize.value = att.file_size || '';
            const up = document.getElementById('modalUploadFile');
            if (up) up.value = '';
            const hint = document.getElementById('modalCurrentFileHint');
            if (hint) hint.textContent = att.file_path ? ('Current: ' + att.file_path) : 'Upload a new file to replace, or provide a Google Drive link.';
            modalDesc.value = att.description || '';

            contentModal.classList.add('active');
        }

        function closeContentModal() {
            contentModal.classList.remove('active');
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeContentModal();
            }
        });

        // Close modal on clicking backdrop
        window.addEventListener('click', function(e) {
            if (e.target === contentModal) {
                closeContentModal();
            }
        });

        // Client-side search for uploaded content
        function filterContent() {
            const query = document.getElementById('contentSearchInput').value.toLowerCase().trim();
            const rows = document.querySelectorAll('#contentTable tbody tr.content-row-item');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInp = document.getElementById('modalUploadFile');
    if (fileInp) {
        fileInp.setAttribute('name', 'attachment_files[]');
        fileInp.setAttribute('multiple', 'multiple');
        const preview = document.createElement('div');
        preview.id = 'multiFilePreview';
        preview.style.cssText = 'margin-top:6px;font-size:11.5px;color:#334155;';
        fileInp.parentNode.appendChild(preview);
        fileInp.addEventListener('change', () => {
            const files = Array.from(fileInp.files || []);
            preview.innerHTML = files.length ? files.map(f => `<span style="display:inline-block;background:#eff6ff;color:#1d4ed8;padding:2px 8px;border-radius:6px;margin:2px;">${f.name} (${Math.round(f.size/1024)} KB)</span>`).join('') : '';
        });
    }
    const clsSel = document.getElementById('modalClass');
    if (clsSel) {
        const opts = <?php echo json_encode(array_map(function($c){ return array('id'=>intval($c->id),'name'=>$c->name); }, $classes ?? []), JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
        const box = document.createElement('div');
        box.style.cssText = 'margin-top:8px;padding:8px 10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;font-size:11.5px;';
        box.innerHTML = '<div style="font-weight:700;margin-bottom:4px;">Assign to Multiple Classes:</div><div style="display:flex;flex-wrap:wrap;gap:6px;">'
            + opts.map(c => `<label style="display:inline-flex;align-items:center;gap:4px;cursor:pointer;"><input type="checkbox" name="target_class_ids[]" value="${c.id}"> ${c.name}</label>`).join('') + '</div>';
        clsSel.parentNode.appendChild(box);
    }
});
</script>
</body>
</html>
