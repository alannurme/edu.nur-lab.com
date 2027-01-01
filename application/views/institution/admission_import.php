<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Multiple Student Import', 'institution' => $institution)); ?>
    <style>
        :root {
            --brand-primary: #f59e0b;
            --brand-primary-hover: #d97706;
            --brand-primary-light: #fffbeb;
            --brand-primary-soft: #fef3c7;
            --brand-blue: #3b82f6;
            --brand-blue-hover: #2563eb;
            --brand-blue-light: #eff6ff;
            --brand-dark: #0f172a;
            --text-heading: #1e293b;
            --text-body: #334155;
            --text-muted: #64748b;
            --border-soft: #e2e8f0;
            --border-focus: #f59e0b;
            --bg-page: #f8fafc;
            --card-bg: #ffffff;
            --radius-md: 10px;
            --radius-lg: 14px;
            --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --shadow-hover: 0 10px 25px -3px rgba(15, 23, 42, 0.08);
        }

        body.dashboard-body {
            background-color: var(--bg-page);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* Top Page Header */
        .import-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .import-page-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .import-page-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* Tabs Navigation */
        .import-tabs-nav {
            display: flex;
            gap: 8px;
            background: #f1f5f9;
            padding: 5px;
            border-radius: 12px;
            margin-bottom: 24px;
            width: fit-content;
        }

        .tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-muted);
            border: none;
            background: transparent;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .tab-btn.active {
            background: #ffffff;
            color: var(--brand-dark);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }

        /* Modern Cards */
        .import-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
        }

        .import-card:hover {
            box-shadow: var(--shadow-hover);
            border-color: #cbd5e1;
        }

        .import-card-header {
            padding: 18px 24px;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
        }

        .import-card-header::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            border-radius: 0 4px 4px 0;
        }

        .header-accent-blue::before {
            background: linear-gradient(to bottom, #3b82f6, #2563eb);
        }

        .header-accent-amber::before {
            background: linear-gradient(to bottom, #f59e0b, #d97706);
        }

        .import-card-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            font-weight: 800;
            color: var(--text-heading);
            margin: 0;
        }

        .import-card-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .icon-blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .icon-amber {
            background: #fffbeb;
            color: #d97706;
        }

        .import-card-body {
            padding: 24px;
            flex: 1;
        }

        /* Form elements */
        .form-group-custom {
            margin-bottom: 18px;
        }

        .form-label-custom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 6px;
        }

        .form-label-custom .req {
            color: #ef4444;
            font-weight: 800;
        }

        .form-control-custom {
            width: 100%;
            padding: 10.5px 14px;
            border: 1.5px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--brand-dark);
            background: #ffffff;
            outline: none;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3.5px rgba(59, 130, 246, 0.15);
        }

        .form-control-custom.focus-amber:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3.5px rgba(245, 158, 11, 0.15);
        }

        select.form-control-custom {
            cursor: pointer;
        }

        /* Drag & Drop Zone */
        .dropzone-box {
            border: 2px dashed #93c5fd;
            border-radius: var(--radius-lg);
            padding: 34px 20px;
            text-align: center;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.25s ease;
            position: relative;
        }

        .dropzone-box:hover, .dropzone-box.dragover {
            border-color: #2563eb;
            background: #eff6ff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.08);
        }

        .dropzone-icon {
            font-size: 44px;
            color: #60a5fa;
            margin-bottom: 12px;
            transition: all 0.2s;
        }

        .dropzone-box:hover .dropzone-icon {
            color: #2563eb;
            transform: scale(1.1);
        }

        .btn-action-blue {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #ffffff;
            border: none;
            padding: 12px 24px;
            border-radius: var(--radius-md);
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
            transition: all 0.2s ease;
        }

        .btn-action-blue:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.45);
        }

        .btn-action-primary {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 12px 24px;
            border-radius: var(--radius-md);
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);
            transition: all 0.2s ease;
        }

        .btn-action-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.45);
        }

        .btn-sample-download {
            background: #ffffff;
            border: 1.5px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 700;
            padding: 8px 16px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-sample-download:hover {
            background: #eff6ff;
            border-color: #3b82f6;
            color: #1e40af;
        }

        /* Live Preview Table */
        .csv-preview-container {
            margin-top: 16px;
            border: 1px solid var(--border-soft);
            border-radius: 10px;
            overflow: hidden;
            display: none;
            background: #ffffff;
        }

        .csv-preview-header {
            background: #f8fafc;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 800;
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e2e8f0;
        }

        .csv-preview-table-wrap {
            max-height: 200px;
            overflow-y: auto;
        }

        .csv-preview-table {
            width: 100%;
            font-size: 12px;
            border-collapse: collapse;
        }

        .csv-preview-table th {
            background: #f1f5f9;
            color: #475569;
            padding: 8px 12px;
            text-align: left;
            font-weight: 700;
            position: sticky;
            top: 0;
            border-bottom: 1px solid #cbd5e1;
            white-space: nowrap;
        }

        .csv-preview-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            white-space: nowrap;
        }

        /* Recent Table */
        .recent-table {
            width: 100%;
            font-size: 13px;
            border-collapse: collapse;
        }

        .recent-table th {
            background: #f8fafc;
            color: #64748b;
            padding: 12px 16px;
            text-align: left;
            font-weight: 700;
            border-bottom: 1px solid #e2e8f0;
        }

        .recent-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
        }

        .recent-table tr:hover td {
            background: #fafafa;
        }

        .badge-reg {
            font-family: monospace;
            font-size: 11.5px;
            font-weight: 700;
            background: #f1f5f9;
            color: #0f172a;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .badge-roll {
            font-weight: 800;
            background: #eff6ff;
            color: #1d4ed8;
            padding: 2px 8px;
            border-radius: 12px;
            border: 1px solid #bfdbfe;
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
        <main class="main-content">
            <div class="content-container">

                <!-- Page Header -->
                <div class="import-page-header">
                    <div>
                        <div class="import-page-title">
                            <span style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; box-shadow: 0 4px 12px rgba(37,99,235,0.25);">
                                <i class="fa-solid fa-file-import"></i>
                            </span>
                            <span>Multiple Student Import</span>
                        </div>
                        <div class="import-page-subtitle">
                            Batch import student admissions via CSV spreadsheet or fast auto enroll for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </div>
                    </div>
                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <a href="<?php echo site_url('institution/admission_import?download_sample=1'); ?>" class="btn-sample-download">
                            <i class="fa-solid fa-file-arrow-down text-blue-600"></i> Download Sample CSV
                        </a>
                        <a href="<?php echo site_url('institution/admission_create'); ?>" class="btn-sample-download" style="border-color: #fde68a; color: #b45309; background: #fffbeb;">
                            <i class="fa-solid fa-user-plus"></i> Single Admission Form
                        </a>
                    </div>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 20px; border-radius: 12px; font-size: 13.5px; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; box-shadow: 0 2px 6px rgba(4,120,87,0.06);">
                        <i class="fa-solid fa-circle-check" style="font-size: 20px; color: #059669;"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 14px 20px; border-radius: 12px; font-size: 13.5px; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; box-shadow: 0 2px 6px rgba(185,28,28,0.06);">
                        <i class="fa-solid fa-circle-exclamation" style="font-size: 20px; color: #dc2626;"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($dry_run_result)): ?>
                    <div class="import-card" style="margin-bottom: 26px; border: 2px solid #93c5fd;">
                        <div class="import-card-header header-accent-blue" style="background:#eff6ff;">
                            <h3 class="import-card-title" style="color:#1e3a8a;">
                                <div class="import-card-icon icon-blue"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                                <span>Dry-Run Preview: <?php echo htmlspecialchars($dry_run_result['filename']); ?></span>
                            </h3>
                            <div style="display:flex; gap:8px; flex-wrap:wrap; font-size:12px; font-weight:800;">
                                <span style="background:#dcfce7; color:#166534; padding:4px 10px; border-radius:20px;">✓ OK: <?php echo intval($dry_run_result['ok']); ?></span>
                                <span style="background:#fef3c7; color:#92400e; padding:4px 10px; border-radius:20px;">⚠ Duplicate: <?php echo intval($dry_run_result['dup']); ?></span>
                                <span style="background:#fee2e2; color:#991b1b; padding:4px 10px; border-radius:20px;">✕ Error: <?php echo intval($dry_run_result['err']); ?></span>
                            </div>
                        </div>
                        <div class="import-card-body">
                            <div style="overflow-x:auto; max-height:360px; overflow-y:auto; border:1px solid #e2e8f0; border-radius:10px;">
                                <table class="recent-table">
                                    <thead>
                                        <tr>
                                            <th>Row</th>
                                            <th>Status</th>
                                            <th>Student Name</th>
                                            <th>Gender</th>
                                            <th>Phone</th>
                                            <th>Guardian</th>
                                            <th>Class</th>
                                            <th>Reason / Note</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($dry_run_result['rows'] as $dr):
                                            $bg = ($dr['status'] === 'error') ? '#fef2f2' : (($dr['status'] === 'duplicate') ? '#fffbeb' : '#ffffff');
                                            $badge = ($dr['status'] === 'error')
                                                ? '<span style="background:#fee2e2; color:#991b1b; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:800;">ERROR</span>'
                                                : (($dr['status'] === 'duplicate')
                                                    ? '<span style="background:#fef3c7; color:#92400e; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:800;">DUPLICATE</span>'
                                                    : '<span style="background:#dcfce7; color:#166534; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:800;">OK</span>');
                                        ?>
                                            <tr style="background:<?php echo $bg; ?>;">
                                                <td><strong>#<?php echo intval($dr['row_num']); ?></strong></td>
                                                <td><?php echo $badge; ?></td>
                                                <td><strong><?php echo htmlspecialchars($dr['name'] ?: '-'); ?></strong></td>
                                                <td><?php echo htmlspecialchars($dr['gender']); ?></td>
                                                <td><?php echo htmlspecialchars($dr['phone'] ?: '-'); ?></td>
                                                <td><?php echo htmlspecialchars($dr['guardian'] ?: '-'); ?></td>
                                                <td><?php echo htmlspecialchars($dr['class']); ?></td>
                                                <td style="font-size:12px; color:<?php echo ($dr['status'] === 'error') ? '#b91c1c' : (($dr['status'] === 'duplicate') ? '#92400e' : '#166534'); ?>;"><?php echo htmlspecialchars($dr['reason']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-top:16px;">
                                <div style="font-size:13px; color:#334155;">
                                    Ready to import <strong><?php echo intval($dry_run_result['will_imp']); ?></strong> row(s) out of <?php echo intval($dry_run_result['total']); ?>.
                                    <?php if ($dry_run_result['skip_dups'] && $dry_run_result['dup'] > 0): ?>
                                        <span style="color:#92400e;">(<?php echo intval($dry_run_result['dup']); ?> duplicate(s) will be skipped)</span>
                                    <?php endif; ?>
                                </div>
                                <div style="display:flex; gap:10px;">
                                    <a href="<?php echo site_url('institution/admission_import'); ?>" class="btn-sample-download" style="border-color:#cbd5e1; color:#475569;">Cancel</a>
                                    <?php if (intval($dry_run_result['will_imp']) > 0): ?>
                                        <form method="POST" action="<?php echo site_url('institution/admission_import'); ?>" style="margin:0;">
                                            <input type="hidden" name="action" value="csv_confirm_import">
                                            <input type="hidden" name="staging_token" value="<?php echo htmlspecialchars($dry_run_result['token']); ?>">
                                            <button type="submit" class="btn-action-blue" style="width:auto; background:linear-gradient(135deg,#059669,#047857);">
                                                <i class="fa-solid fa-check-double"></i> Confirm &amp; Import <?php echo intval($dry_run_result['will_imp']); ?> Student(s)
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Grid Layout with Modern Cards -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start" style="margin-bottom: 30px;">
                    
                    <!-- BOX 1: CSV / SPREADSHEET FILE UPLOAD -->
                    <div class="import-card">
                        <div class="import-card-header header-accent-blue">
                            <h3 class="import-card-title">
                                <div class="import-card-icon icon-blue">
                                    <i class="fa-solid fa-file-csv"></i>
                                </div>
                                <span>Upload CSV Spreadsheet</span>
                            </h3>
                            <span style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 20px;">
                                SPREADSHEET
                            </span>
                        </div>

                        <div class="import-card-body">
                            <form method="POST" action="<?php echo site_url('institution/admission_import'); ?>" enctype="multipart/form-data" id="csvImportForm">
                                <input type="hidden" name="action" value="csv_dry_run">

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Target Class <span class="req">*</span></label>
                                        <select name="class_id" required class="form-control-custom" onchange="filterCsvSections(this.value)">
                                            <option value="">-- Choose Class --</option>
                                            <?php foreach ($classes as $c): ?>
                                                <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars((string)($c->name ?? '')); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Academic Session</label>
                                        <select name="session_id" class="form-control-custom">
                                            <?php foreach ($sessions as $sess): ?>
                                                <option value="<?php echo $sess->id; ?>" <?php echo (!empty($sess->is_current) ? 'selected' : ''); ?>>
                                                    <?php echo htmlspecialchars((string)($sess->session_name ?? '')); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Section</label>
                                        <select name="section_id" id="csv_section_select" class="form-control-custom">
                                            <option value="">-- Optional / Select Class First --</option>
                                            <?php foreach ($sections as $sec): ?>
                                                <option value="<?php echo $sec->id; ?>" data-class="<?php echo $sec->class_id ?? ''; ?>">
                                                    <?php echo htmlspecialchars((string)($sec->name ?? '')); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Category</label>
                                        <select name="category_id" class="form-control-custom">
                                            <option value="">-- Optional Category --</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?php echo $cat->id; ?>"><?php echo htmlspecialchars((string)($cat->name ?? '')); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Drag & Drop File Upload -->
                                <div class="form-group-custom">
                                    <label class="form-label-custom">
                                        <span>Select CSV File <span class="req">*</span></span>
                                        <span style="font-size: 11px; font-weight: 600; color: #64748b;">Max 5MB (.csv)</span>
                                    </label>
                                    <div class="dropzone-box" id="dropzoneArea" onclick="document.getElementById('csvFileInput').click()">
                                        <i class="fa-solid fa-cloud-arrow-up dropzone-icon"></i>
                                        <div id="dropzone_text" style="font-size: 14.5px; font-weight: 800; color: #1e293b;">
                                            Click to Browse or Drag & Drop CSV File Here
                                        </div>
                                        <p style="font-size: 12px; color: #64748b; margin-top: 4px;">
                                            Supports standard comma-separated student sheet format
                                        </p>
                                        <input type="file" name="csv_file" id="csvFileInput" style="display: none;" accept=".csv" required onchange="onFileSelected(this)">
                                    </div>
                                </div>

                                <!-- Instant Client-Side Preview Box -->
                                <div class="csv-preview-container" id="csvPreviewBox">
                                    <div class="csv-preview-header">
                                        <div><i class="fa-solid fa-table text-blue-500 mr-1"></i> File Preview (<span id="previewCount">0</span> rows)</div>
                                        <button type="button" onclick="clearSelectedFile()" style="background: none; border: none; color: #ef4444; font-size: 11px; font-weight: 700; cursor: pointer;">Remove</button>
                                    </div>
                                    <div class="csv-preview-table-wrap">
                                        <table class="csv-preview-table" id="previewTable">
                                            <thead id="previewHead"></thead>
                                            <tbody id="previewBody"></tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- CSV Format Guidelines -->
                                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 16px; margin: 16px 0; font-size: 12px; color: #475569;">
                                    <div style="font-weight: 800; color: #0f172a; margin-bottom: 6px; display: flex; align-items: center; justify-content: space-between;">
                                        <span><i class="fa-solid fa-circle-info text-blue-500 mr-1"></i> Supported CSV Columns:</span>
                                        <span style="font-size: 11px; color: #059669; font-weight: 700;">Roll & Reg No auto-assigned</span>
                                    </div>
                                    <div style="display: flex; flex-wrap: wrap; gap: 6px; font-family: monospace;">
                                        <span style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px;">first_name</span>
                                        <span style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px;">last_name</span>
                                        <span style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px;">gender</span>
                                        <span style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px;">phone</span>
                                        <span style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px;">dob</span>
                                        <span style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px;">guardian_name</span>
                                        <span style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px;">guardian_phone</span>
                                    </div>
                                </div>

                                <!-- Dynamic Column Mapping Box -->
                                <div id="csvMappingBox" style="display:none; background:#f8fafc; border:1px solid #cbd5e1; border-radius:10px; padding:12px 14px; margin-top:14px;">
                                    <div style="font-size:12.5px; font-weight:800; color:#0f172a; margin-bottom:8px;">
                                        <i class="fa-solid fa-arrows-left-right text-blue-600"></i> Column Mapping (Match CSV columns to student fields)
                                    </div>
                                    <div id="csvMappingGrid" style="display:grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap:8px;"></div>
                                </div>

                                <!-- Duplicate Option -->
                                <label style="display:inline-flex; align-items:center; gap:8px; font-size:12.5px; font-weight:700; color:#0f172a; margin:12px 0 4px; cursor:pointer;">
                                    <input type="checkbox" name="skip_duplicates" value="1" checked>
                                    Skip duplicate students automatically (show warning in preview)
                                </label>

                                <button type="submit" class="btn-action-blue">
                                    <i class="fa-solid fa-magnifying-glass-chart"></i> Run Dry-Run Preview (Safe Check)
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- BOX 2: QUICK BATCH / GENERATOR -->
                    <div class="import-card">
                        <div class="import-card-header header-accent-amber">
                            <h3 class="import-card-title">
                                <div class="import-card-icon icon-amber">
                                    <i class="fa-solid fa-users-gear"></i>
                                </div>
                                <span>Quick Batch Student Enrollment</span>
                            </h3>
                            <span style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 20px;">
                                FAST ENROLL
                            </span>
                        </div>

                        <div class="import-card-body">
                            <form method="POST" action="<?php echo site_url('institution/admission_import'); ?>">
                                <input type="hidden" name="action" value="bulk_sample">

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Target Class <span class="req">*</span></label>
                                        <select name="class_id" required class="form-control-custom focus-amber" onchange="filterBatchSections(this.value)">
                                            <option value="">-- Choose Class --</option>
                                            <?php foreach ($classes as $c): ?>
                                                <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars((string)($c->name ?? '')); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Academic Session</label>
                                        <select name="session_id" class="form-control-custom focus-amber">
                                            <?php foreach ($sessions as $sess): ?>
                                                <option value="<?php echo $sess->id; ?>" <?php echo (!empty($sess->is_current) ? 'selected' : ''); ?>>
                                                    <?php echo htmlspecialchars((string)($sess->session_name ?? '')); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Section</label>
                                        <select name="section_id" id="batch_section_select" class="form-control-custom focus-amber">
                                            <option value="">-- Optional / Select Class First --</option>
                                            <?php foreach ($sections as $sec): ?>
                                                <option value="<?php echo $sec->id; ?>" data-class="<?php echo $sec->class_id ?? ''; ?>">
                                                    <?php echo htmlspecialchars((string)($sec->name ?? '')); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Category</label>
                                        <select name="category_id" class="form-control-custom focus-amber">
                                            <option value="">-- Optional Category --</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?php echo $cat->id; ?>"><?php echo htmlspecialchars((string)($cat->name ?? '')); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group-custom">
                                    <label class="form-label-custom">
                                        <span>Number of Students to Enroll <span class="req">*</span></span>
                                        <span style="font-size: 11px; color: #059669; font-weight: 700;">Rolls will increment automatically</span>
                                    </label>
                                    <div style="display: flex; gap: 10px; align-items: center;">
                                        <input type="number" name="count" min="1" max="50" value="5" class="form-control-custom focus-amber" required style="font-size: 16px; font-weight: 800; text-align: center; max-width: 120px;">
                                        <span style="font-size: 12.5px; color: #64748b;">students in one click (Max: 50 per batch)</span>
                                    </div>
                                </div>

                                <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 14px 16px; margin: 20px 0; font-size: 12.5px; color: #92400e;">
                                    <div style="font-weight: 800; margin-bottom: 3px; display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-wand-magic-sparkles text-amber-600"></i> Fast Student Population:
                                    </div>
                                    Instantly creates full student entries with sequential Roll Numbers, Registration Numbers, demo phone numbers, and guardians ready for immediate class attendance and fees collection.
                                </div>

                                <button type="submit" class="btn-action-primary">
                                    <i class="fa-solid fa-bolt"></i> Generate & Enroll Students
                                </button>
                            </form>
                        </div>
                    </div>

                </div>

                <!-- Import History & Undo Table -->
                <div class="import-card" style="margin-bottom: 26px;">
                    <div class="import-card-header">
                        <h3 class="import-card-title">
                            <i class="fa-solid fa-clock-rotate-left text-blue-600"></i>
                            <span>Import History &amp; Undo</span>
                        </h3>
                        <span style="font-size:12px; color:#64748b; font-weight:600;">Undo any faulty CSV import batch safely</span>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="recent-table">
                            <thead>
                                <tr>
                                    <th>Batch Code</th>
                                    <th>File</th>
                                    <th>Rows</th>
                                    <th>Imported</th>
                                    <th>Skipped Dup</th>
                                    <th>Errors</th>
                                    <th>By / Date</th>
                                    <th style="text-align:right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($import_logs)): ?>
                                    <tr><td colspan="8" style="text-align:center; padding:18px; color:#64748b;">No CSV import batches logged yet.</td></tr>
                                <?php else: foreach ($import_logs as $lg): ?>
                                    <tr style="<?php echo !empty($lg->is_undone) ? 'opacity:0.55;' : ''; ?>">
                                        <td><span class="badge-reg"><?php echo htmlspecialchars($lg->batch_code); ?></span></td>
                                        <td><?php echo htmlspecialchars($lg->filename ?: '-'); ?></td>
                                        <td><?php echo intval($lg->total_rows); ?></td>
                                        <td><strong style="color:#059669;"><?php echo intval($lg->imported_count); ?></strong></td>
                                        <td style="color:#b45309;"><?php echo intval($lg->skipped_duplicates); ?></td>
                                        <td style="color:#dc2626;"><?php echo intval($lg->error_count); ?></td>
                                        <td style="font-size:11.5px; color:#64748b;">
                                            <?php echo htmlspecialchars($lg->imported_by ?: 'Admin'); ?><br>
                                            <?php echo !empty($lg->created_at) ? date('d M, Y h:i A', strtotime($lg->created_at)) : ''; ?>
                                        </td>
                                        <td style="text-align:right;">
                                            <?php if (!empty($lg->is_undone)): ?>
                                                <span style="background:#fee2e2; color:#991b1b; padding:3px 8px; border-radius:10px; font-size:11px; font-weight:800;">Undone</span>
                                            <?php else: ?>
                                                <form method="POST" action="<?php echo site_url('institution/admission_import'); ?>" style="margin:0;" onsubmit="return confirm('Undo import batch <?php echo htmlspecialchars($lg->batch_code); ?>? This will delete all <?php echo intval($lg->imported_count); ?> imported student(s).');">
                                                    <input type="hidden" name="action" value="undo_import">
                                                    <input type="hidden" name="log_id" value="<?php echo $lg->id; ?>">
                                                    <button type="submit" style="background:#fff; color:#dc2626; border:1px solid #fecaca; border-radius:6px; padding:4px 10px; font-size:11.5px; font-weight:700; cursor:pointer;">
                                                        <i class="fa-solid fa-rotate-left"></i> Undo Import
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Imports / Enrolled Students Table -->
                <?php if (!empty($recent_imports)): ?>
                    <div class="import-card" style="margin-bottom: 40px;">
                        <div class="import-card-header">
                            <h3 class="import-card-title">
                                <i class="fa-solid fa-clock-rotate-left text-slate-500"></i>
                                <span>Recently Imported Students</span>
                            </h3>
                            <a href="<?php echo site_url('institution/admission_create'); ?>" style="font-size: 12.5px; font-weight: 700; color: #2563eb; text-decoration: none;">
                                View All Students &rarr;
                            </a>
                        </div>
                        <div style="overflow-x: auto;">
                            <table class="recent-table">
                                <thead>
                                    <tr>
                                        <th>Reg No</th>
                                        <th>Roll</th>
                                        <th>Student Name</th>
                                        <th>Class / Section</th>
                                        <th>Gender</th>
                                        <th>Guardian</th>
                                        <th>Source</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_imports as $st): ?>
                                        <tr>
                                            <td><span class="badge-reg"><?php echo htmlspecialchars(!empty($st->register_no) ? $st->register_no : $st->admission_no); ?></span></td>
                                            <td><span class="badge-roll">#<?php echo htmlspecialchars((string)($st->roll_no ?? '')); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars(trim(($st->first_name ?? '') . ' ' . ($st->last_name ?? ''))); ?></strong></td>
                                            <td><?php echo htmlspecialchars($st->class_name ?? '-'); ?> <?php echo !empty($st->section_name) ? '(' . htmlspecialchars((string)($st->section_name ?? '')) . ')' : ''; ?></td>
                                            <td><?php echo ucfirst(htmlspecialchars($st->gender ?? '-')); ?></td>
                                            <td><?php echo htmlspecialchars(!empty($st->guardian_name) ? $st->guardian_name : '-'); ?></td>
                                            <td>
                                                <span style="font-size: 11px; font-weight: 800; padding: 2px 7px; border-radius: 10px; background: <?php echo ($st->source === 'csv_import') ? '#eff6ff; color: #1d4ed8;' : '#fef3c7; color: #b45309;'; ?>">
                                                    <?php echo ($st->source === 'csv_import') ? 'CSV Upload' : 'Batch Enroll'; ?>
                                                </span>
                                            </td>
                                            <td style="color: #64748b; font-size: 12px;"><?php echo htmlspecialchars($st->admission_date ?? date('Y-m-d')); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </main>
    </div>

    <script>
        const allSections = <?php echo json_encode(array_map(function($s) {
            return array('id' => $s->id, 'name' => $s->name, 'class_id' => $s->class_id ?? 0);
        }, $sections), JSON_HEX_TAG | JSON_HEX_AMP); ?>;

        function filterCsvSections(classId) {
            filterSectionDropdown(document.getElementById('csv_section_select'), classId);
        }

        function filterBatchSections(classId) {
            filterSectionDropdown(document.getElementById('batch_section_select'), classId);
        }

        function filterSectionDropdown(selectElem, classId) {
            selectElem.innerHTML = '';
            if (!classId) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.text = '-- Select Class First --';
                selectElem.appendChild(opt);
                return;
            }

            const match = allSections.filter(s => s.class_id == classId);
            const optDefault = document.createElement('option');
            optDefault.value = '';
            optDefault.text = '-- Optional Section --';
            selectElem.appendChild(optDefault);

            match.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.text = s.name;
                selectElem.appendChild(opt);
            });
        }

        // Drag and drop handlers
        const dropzone = document.getElementById('dropzoneArea');
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add('dragover');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('dragover');
            }, false);
        });

        dropzone.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files.length > 0) {
                const input = document.getElementById('csvFileInput');
                input.files = files;
                onFileSelected(input);
            }
        });

        function onFileSelected(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const textElem = document.getElementById('dropzone_text');
                textElem.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-500 mr-1"></i> ';
                textElem.appendChild(document.createTextNode(file.name + ' (' + Math.round(file.size / 1024) + ' KB)'));
                
                // Parse and show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    parseAndPreviewCsv(e.target.result);
                };
                reader.readAsText(file);
            }
        }

        const CSV_TARGET_FIELDS = [
            {v: 'ignore', l: '-- Ignore --'},
            {v: 'first_name', l: 'First Name *'},
            {v: 'last_name', l: 'Last Name'},
            {v: 'gender', l: 'Gender'},
            {v: 'phone', l: 'Student Phone'},
            {v: 'dob', l: 'Date of Birth (DOB)'},
            {v: 'class_name', l: 'Class Name'},
            {v: 'section_name', l: 'Section Name'},
            {v: 'category_name', l: 'Category Name'},
            {v: 'guardian_name', l: 'Guardian Name'},
            {v: 'guardian_phone', l: 'Guardian Phone'},
            {v: 'guardian_relation', l: 'Guardian Relation'},
            {v: 'guardian_email', l: 'Guardian Email'},
            {v: 'current_address', l: 'Current Address'}
        ];

        function clearSelectedFile() {
            const input = document.getElementById('csvFileInput');
            input.value = '';
            document.getElementById('dropzone_text').innerHTML = 'Click to Browse or Drag & Drop CSV File Here';
            document.getElementById('csvPreviewBox').style.display = 'none';
            const mb = document.getElementById('csvMappingBox');
            if (mb) mb.style.display = 'none';
        }

        function escCsvHtml(s) {
            return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }

        function parseAndPreviewCsv(text) {
            const lines = text.replace(/^\uFEFF/, '').split(/\r\n|\n/).filter(l => l.trim() !== '');
            if (lines.length < 1) return;

            const headers = lines[0].split(',').map(h => h.trim().replace(/^"|"$/g, ''));
            // Build Column Mapping UI
            const mapBox = document.getElementById('csvMappingBox');
            const mapGrid = document.getElementById('csvMappingGrid');
            if (mapBox && mapGrid) {
                mapGrid.innerHTML = headers.map((h, idx) => {
                    const norm = h.toLowerCase().replace(/[^a-z0-9_]/g, '_');
                    const opts = CSV_TARGET_FIELDS.map(f => {
                        const sel = (norm === f.v || (f.v === 'first_name' && norm === 'name') || (f.v === 'current_address' && norm === 'address')) ? 'selected' : '';
                        return `<option value="${f.v}" ${sel}>${f.l}</option>`;
                    }).join('');
                    return `<div style="background:#fff; border:1px solid #e2e8f0; border-radius:6px; padding:6px 8px;">
                        <div style="font-size:10.5px; font-weight:700; color:#64748b; margin-bottom:3px;">CSV: ${escCsvHtml(h)}</div>
                        <select name="col_map[${idx}]" style="width:100%; border:1px solid #cbd5e1; border-radius:4px; padding:4px; font-size:11.5px; font-weight:600;">${opts}</select>
                    </div>`;
                }).join('');
                mapBox.style.display = 'block';
            }

            if (lines.length < 2) return;
            const previewBox = document.getElementById('csvPreviewBox');
            const previewHead = document.getElementById('previewHead');
            const previewBody = document.getElementById('previewBody');
            const previewCount = document.getElementById('previewCount');

            previewHead.innerHTML = '<tr>' + headers.map(h => `<th>${escCsvHtml(h)}</th>`).join('') + '</tr>';
            previewBody.innerHTML = '';

            lines.slice(1, 6).forEach(line => {
                const cols = line.split(',').map(c => c.trim().replace(/^"|"$/g, ''));
                previewBody.innerHTML += '<tr>' + headers.map((_, idx) => `<td>${escCsvHtml(cols[idx] || '-')}</td>`).join('') + '</tr>';
            });

            previewCount.innerText = (lines.length - 1);
            previewBox.style.display = 'block';
        }
    </script>
</body>
</html>
