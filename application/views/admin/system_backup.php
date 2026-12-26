<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'System Backup & Restore')); ?>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: var(--bg-main); color: #1e293b; display: flex; min-height: 100vh; }
        .sidebar { width: var(--sidebar-width); background: #ffffff; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; position: fixed; top: 60px; bottom: 0; left: 0; z-index: 100; padding: 16px; }
        .main-wrapper { margin-left: var(--sidebar-width); margin-top: 60px; flex: 1; display: flex; flex-direction: column; min-height: calc(100vh - 60px); width: 100%; transition: all 0.3s ease; }
        .top-header { height: 60px; background: linear-gradient(90deg, #a5f3fc 0%, #e0f2fe 15%, #ffffff 40%, #ffffff 100%); border-bottom: 1px solid #cbd5e1; display: flex; align-items: center; justify-content: space-between; padding: 0 20px; position: fixed; top: 0; left: 0; right: 0; width: 100%; z-index: 110; }
        
        .content-container { padding: 32px; flex: 1; width: 100%; box-sizing: border-box; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; }

        .backup-cards-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 28px;
        }

        .backup-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.2s;
        }

        .backup-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
        }

        .card-icon-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }

        .card-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .db-icon { background: #eff6ff; color: #2563eb; }
        .files-icon { background: #f0fdf4; color: #16a34a; }
        .inst-icon { background: #eef2ff; color: #4f46e5; }
        .restore-icon { background: #f0fdfa; color: #0d9488; }

        .card-title h3 {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
        }

        .card-title p {
            font-size: 13px;
            color: #64748b;
            margin-top: 2px;
        }

        .btn-backup {
            width: 100%;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-db { background: #2563eb; color: #ffffff; }
        .btn-db:hover { background: #1d4ed8; }

        .btn-files { background: #16a34a; color: #ffffff; }
        .btn-files:hover { background: #15803d; }

        .btn-inst { background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%); color: #ffffff; }
        .btn-inst:hover { background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%); box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25); }

        .btn-restore { background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%); color: #ffffff; }
        .btn-restore:hover { background: linear-gradient(135deg, #115e59 0%, #0f766e 100%); box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25); }

        .form-select, .form-input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            color: #1e293b;
            background: #ffffff;
            box-sizing: border-box;
            outline: none;
            transition: border 0.15s;
        }
        .form-select:focus, .form-input:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12); }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .section-divider {
            margin: 36px 0 20px 0;
            border-top: 1px dashed #e2e8f0;
            position: relative;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .table-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            overflow: hidden;
            width: 100%;
            margin-bottom: 30px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 650px;
        }

        th {
            background-color: #f8fafc;
            padding: 14px 20px;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 16px 20px;
            font-size: 14px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        tr:hover td {
            background-color: #f8fafc;
        }

        .action-btns { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .btn-action.dl { color: #2563eb; border-color: #bfdbfe; }
        .btn-action.dl:hover { background: #eff6ff; }
        .btn-action.del { color: #dc2626; border-color: #fca5a5; }
        .btn-action.del:hover { background: #fef2f2; }
        .btn-action.rst { color: #0d9488; border-color: #99f6e4; }
        .btn-action.rst:hover { background: #f0fdfa; }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-overlay.active { display: flex; }
        .modal-box {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 520px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            border: 1px solid #e2e8f0;
            animation: modalFade 0.2s ease-out;
        }
        @keyframes modalFade {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }
        .modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
        }
        .modal-header h3 { font-size: 16px; font-weight: 800; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 8px; }
        .modal-body { padding: 24px; }
        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .mode-option-card {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .mode-option-card:hover { border-color: #cbd5e1; }
        .mode-option-card.selected { border-color: #4f46e5; background: #f5f3ff; }

        @media (max-width: 768px) {
            .main-wrapper { margin-left: 0 !important; }
            .content-container { padding: 16px !important; }
            .backup-cards-grid { grid-template-columns: 1fr !important; gap: 16px !important; }
            .backup-card { padding: 18px !important; }
        }

        .admin-footer { padding: 20px 32px; background-color: #ffffff; border-top: 1px solid #e2e8f0; font-size: 13px; color: #64748b; text-align: center; }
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
            <?php 
                $flash_success = $this->session->flashdata('success');
                $flash_error   = $this->session->flashdata('error');
                $msg_success   = !empty($success) ? $success : $flash_success;
                $msg_error     = !empty($error) ? $error : $flash_error;
            ?>
            <?php if(!empty($msg_success)): ?>
                <div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($msg_success); ?></div>
            <?php endif; ?>

            <?php if(!empty($msg_error)): ?>
                <div class="alert-error"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($msg_error); ?></div>
            <?php endif; ?>

            <!-- Page Title -->
            <div style="margin-bottom: 24px;">
                <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">Single Institution & System Backup</h2>
                <p style="font-size: 14px; color: #64748b;">যেকোনো একক প্রতিষ্ঠানের ডেটা ও ডকুমেন্ট ফাইলসহ ১-ক্লিক পোর্টেবল ব্যাকআপ, রিস্টোর এবং পূর্ণাঙ্গ সিস্টেম ব্যাকআপ ম্যানেজমেন্ট</p>
            </div>

            <!-- ============================================================== -->
            <!-- SECTION 1: SINGLE INSTITUTION 1-CLICK BACKUP & RESTORE         -->
            <!-- ============================================================== -->
            <div class="section-header">
                <div>
                    <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-school-flag" style="color: #4f46e5;"></i> Single Institution 1-Click Backup & Restore
                    </h3>
                    <p style="font-size: 13px; color: #64748b; margin-top: 2px;">প্রতিষ্ঠান নির্বাচন করে ১-ক্লিকে ডেটাবেজ ও সমস্ত ফাইল (ছবি, ডকুমেন্ট, সার্টিফিকেট) সহ জিপ নামান বা আপলোড করে রিস্টোর করুন</p>
                </div>
                <div>
                    <a href="<?php echo site_url('admin/institutions'); ?>" class="btn-action" style="font-weight: 700; color: #4f46e5; border-color: #c7d2fe; padding: 7px 14px;">
                        <i class="fa-solid fa-list-check"></i> Institutions List
                    </a>
                </div>
            </div>

            <div class="backup-cards-grid">
                <!-- Single Institution 1-Click Backup Card -->
                <div class="backup-card" style="border-top: 4px solid #4f46e5;">
                    <div>
                        <div class="card-icon-header">
                            <div class="card-icon inst-icon"><i class="fa-solid fa-cloud-arrow-down"></i></div>
                            <div class="card-title">
                                <h3>1-Click Institution Backup</h3>
                                <p>সম্পূর্ণ ডেটাবেজ (৬৮+ টেবিল) ও আপলোডকৃত ডকুমেন্ট ফাইলসহ</p>
                            </div>
                        </div>
                        <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin-bottom: 16px;">
                            শিক্ষার্থী, শিক্ষক, ফি, পরীক্ষার ফলাফল, হাজিরা এবং সকল মিডিয়া (ছবি, লোগো, সার্টিফিকেট, ডকুমেন্টস) একটি একক পোর্টেবল জিপ ফাইলে প্যাকেজ হবে।
                        </p>

                        <form id="instBackupForm" method="GET" action="" onsubmit="return handleInstBackupSubmit(event);">
                            <div style="margin-bottom: 14px;">
                                <label class="form-label" for="backup_inst_select">প্রতিষ্ঠান নির্বাচন করুন <span style="color:#ef4444;">*</span></label>
                                <select id="backup_inst_select" name="institution_id" class="form-select" required>
                                    <option value="">-- প্রতিষ্ঠান পছন্দ করুন --</option>
                                    <?php if(!empty($institutions_list)): ?>
                                        <?php foreach($institutions_list as $inst_item): ?>
                                            <option value="<?php echo $inst_item->id; ?>">
                                                #<?php echo $inst_item->id; ?> - <?php echo htmlspecialchars((string)($inst_item->school_name ?? '')); ?>
                                                <?php echo !empty($inst_item->branch_name) ? ' (' . htmlspecialchars((string)($inst_item->branch_name ?? '')) . ')' : ''; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div style="margin-bottom: 18px; display: flex; align-items: center; gap: 8px;">
                                <input type="checkbox" id="include_branches" name="include_branches" value="1" checked style="width: 16px; height: 16px; accent-color: #4f46e5; cursor: pointer;">
                                <label for="include_branches" style="font-size: 13px; color: #475569; cursor: pointer; user-select: none;">
                                    সাব-ব্রাঞ্চ / ক্যাম্পাসের ডেটা অন্তর্ভুক্ত করুন (যদি থাকে)
                                </label>
                            </div>

                            <button type="submit" id="btnDownloadBackup" class="btn-backup btn-inst">
                                <i class="fa-solid fa-download"></i> 1-Click Backup & Download ZIP
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Restore / Import Archive Card -->
                <div class="backup-card" style="border-top: 4px solid #0d9488;">
                    <div>
                        <div class="card-icon-header">
                            <div class="card-icon restore-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                            <div class="card-title">
                                <h3>Import / Restore Institution</h3>
                                <p>ব্যাকআপ জিপ ফাইল আপলোড করে ডেটা ও ডকুমেন্ট রিস্টোর করুন</p>
                            </div>
                        </div>
                        <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin-bottom: 16px;">
                            যেকোনো পূর্ববর্তী বা অন্য সার্ভারের ব্যাকআপ জিপ থেকে প্রতিষ্ঠান রিস্টোর করুন। বর্তমান ডেটা ওভাররাইট করতে পারবেন অথবা নতুন প্রতিষ্ঠান হিসেবে ক্লোন করতে পারবেন।
                        </p>

                        <form method="POST" action="<?php echo site_url('admin/import_institution_backup'); ?>" enctype="multipart/form-data" onsubmit="return handleRestoreSubmit(this);">
                            <input type="hidden" name="redirect_to" value="system_backup">

                            <div style="margin-bottom: 14px;">
                                <label class="form-label">ব্যাকআপ ZIP ফাইল নির্বাচন করুন <span style="color:#ef4444;">*</span></label>
                                <input type="file" name="backup_file" accept=".zip" class="form-input" required style="padding: 7px 10px;">
                            </div>

                            <div style="margin-bottom: 14px;">
                                <label class="form-label">ইমপোর্ট / রিস্টোর মোড</label>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                                    <label class="mode-option-card selected" style="margin: 0; font-size: 13px;">
                                        <input type="radio" name="mode" value="overwrite" checked style="margin-top: 2px; accent-color: #0d9488;" onchange="toggleModeCards(this)">
                                        <div>
                                            <strong style="color: #0f172a; display: block;">রিস্টোর (Overwrite)</strong>
                                            <span style="font-size: 11px; color: #64748b;">মূল প্রতিষ্ঠানে ডেটা পুনঃস্থাপন</span>
                                        </div>
                                    </label>
                                    <label class="mode-option-card" style="margin: 0; font-size: 13px;">
                                        <input type="radio" name="mode" value="new" style="margin-top: 2px; accent-color: #0d9488;" onchange="toggleModeCards(this)">
                                        <div>
                                            <strong style="color: #0f172a; display: block;">নতুন প্রতিষ্ঠান (Clone)</strong>
                                            <span style="font-size: 11px; color: #64748b;">নতুন আইডি দিয়ে ক্লোন করবে</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <button type="submit" id="btnUploadRestore" class="btn-backup btn-restore">
                                <i class="fa-solid fa-upload"></i> Upload & Restore Institution
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Single Institution Backup Archives Table -->
            <div style="margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                <div>
                    <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-box-archive" style="color: #4f46e5;"></i> Single Institution Backup Archives
                    </h3>
                    <p style="font-size: 12px; color: #64748b;">সার্ভারে সংরক্ষিত একক প্রতিষ্ঠানের ব্যাকআপ জিপ ফাইলসমূহ</p>
                </div>
                <span style="font-size: 12px; font-weight: 700; color: #4338ca; background: #e0e7ff; padding: 4px 12px; border-radius: 20px;">
                    Total: <?php echo count($institute_backups ?? []); ?> Archive(s)
                </span>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Institution Name</th>
                                <th>Archive File Name</th>
                                <th>Records & Files</th>
                                <th>File Size</th>
                                <th>Created Date</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($institute_backups)): ?>
                                <?php foreach($institute_backups as $ib): ?>
                                    <tr>
                                        <td>
                                            <div style="font-weight: 700; color: #0f172a; font-size: 14px;">
                                                <i class="fa-solid fa-school" style="color: #6366f1; margin-right: 6px;"></i>
                                                <?php echo htmlspecialchars($ib['school_name']); ?>
                                            </div>
                                            <?php if(!empty($ib['institution_id'])): ?>
                                                <span style="font-size: 11px; color: #64748b; font-weight: 600;">Original ID: #<?php echo $ib['institution_id']; ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="font-family: monospace; font-size: 12px; color: #475569;">
                                            <i class="fa-solid fa-file-zipper" style="color: #4f46e5; margin-right: 4px;"></i>
                                            <?php echo htmlspecialchars($ib['filename']); ?>
                                        </td>
                                        <td>
                                            <?php if(!empty($ib['records_count']) || !empty($ib['files_count'])): ?>
                                                <span style="background: #f1f5f9; color: #334155; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; display: inline-block;">
                                                    <i class="fa-solid fa-table-list" style="color:#2563eb;"></i> <?php echo number_format($ib['records_count']); ?> rows
                                                </span>
                                                <span style="background: #f1f5f9; color: #334155; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; display: inline-block; margin-left: 4px;">
                                                    <i class="fa-regular fa-image" style="color:#16a34a;"></i> <?php echo number_format($ib['files_count']); ?> files
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-size: 12px;">Complete DB + Media</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars($ib['size']); ?></td>
                                        <td style="color: #64748b; font-size: 13px;"><?php echo date('Y-m-d h:i A', $ib['mtime']); ?></td>
                                        <td style="text-align: right;">
                                            <div class="action-btns" style="justify-content: flex-end;">
                                                <a href="<?php echo site_url('admin/download_backup/' . urlencode($ib['filename'])); ?>" class="btn-action dl" title="Download ZIP Archive">
                                                    <i class="fa-solid fa-download"></i> Download
                                                </a>
                                                <button type="button" class="btn-action rst" onclick="openDirectRestoreModal('<?php echo htmlspecialchars($ib['filename'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($ib['school_name'], ENT_QUOTES); ?>', '<?php echo $ib['institution_id']; ?>')" title="Restore / Apply Archive">
                                                    <i class="fa-solid fa-rotate-left"></i> Restore
                                                </button>
                                                <form method="POST" action="<?php echo site_url('admin/system_backup'); ?>" style="display: inline;" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই ব্যাকআপ ফাইলটি ডিলিট করতে চান?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="filename" value="<?php echo htmlspecialchars($ib['filename']); ?>">
                                                    <button type="submit" class="btn-action del" title="Delete Archive">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #94a3b8; padding: 28px;">
                                        <i class="fa-solid fa-folder-open" style="font-size: 28px; color: #cbd5e1; display: block; margin-bottom: 8px;"></i>
                                        কোনো একক প্রতিষ্ঠানের ব্যাকআপ তৈরি করা হয়নি। উপরের ফর্ম থেকে প্রতিষ্ঠান নির্বাচন করে "1-Click Backup & Download ZIP" চাপুন।
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- ============================================================== -->
            <!-- SECTION 2: SYSTEM-WIDE FULL DATABASE & FILES BACKUP            -->
            <!-- ============================================================== -->
            <div class="section-header">
                <div>
                    <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-server" style="color: #2563eb;"></i> Full System & Global Database Backup
                    </h3>
                    <p style="font-size: 13px; color: #64748b; margin-top: 2px;">সমগ্র সার্ভারের সকল ডেটাবেজ টেবিল অথবা সমগ্র অ্যাপ্লিকেশনের সোর্স কোড ও ফাইল ব্যাকআপ</p>
                </div>
            </div>

            <!-- Instant Backup Generator Cards -->
            <div class="backup-cards-grid">
                <!-- Database Backup Card -->
                <div class="backup-card">
                    <div>
                        <div class="card-icon-header">
                            <div class="card-icon db-icon"><i class="fa-solid fa-database"></i></div>
                            <div class="card-title">
                                <h3>Full Database SQL (.sql.gz)</h3>
                                <p>Generates global SQL dump of all tables & records</p>
                            </div>
                        </div>
                        <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin-bottom: 20px;">
                            Includes all user data, subscriptions, settings, transactions, and system configuration tables across all institutions in gzipped format.
                        </p>
                    </div>
                    <form method="POST" action="<?php echo site_url('admin/system_backup'); ?>">
                        <input type="hidden" name="action" value="backup_db">
                        <button type="submit" class="btn-backup btn-db">
                            <i class="fa-solid fa-download"></i> Generate Full Database Backup
                        </button>
                    </form>
                </div>

                <!-- Full System Files Backup Card -->
                <div class="backup-card">
                    <div>
                        <div class="card-icon-header">
                            <div class="card-icon files-icon"><i class="fa-solid fa-file-zipper"></i></div>
                            <div class="card-title">
                                <h3>Full System & Files Backup (.zip)</h3>
                                <p>Creates compressed archive of source & uploads</p>
                            </div>
                        </div>
                        <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin-bottom: 20px;">
                            Packs all application source code, controllers, views, assets, and user upload media across the entire server into a ZIP file.
                        </p>
                    </div>
                    <form method="POST" action="<?php echo site_url('admin/system_backup'); ?>">
                        <input type="hidden" name="action" value="backup_files">
                        <button type="submit" class="btn-backup btn-files">
                            <i class="fa-solid fa-box-archive"></i> Generate Full System Backup
                        </button>
                    </form>
                </div>
            </div>

            <!-- Existing Global Backups List -->
            <div style="margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between;">
                <h3 style="font-size: 16px; font-weight: 800; color: #0f172a;">Global System Backup Archives</h3>
                <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #e2e8f0; padding: 4px 10px; border-radius: 20px;">
                    Total: <?php echo count($backups ?? []); ?> Archives
                </span>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>File Name</th>
                                <th>Backup Type</th>
                                <th>File Size</th>
                                <th>Created Date</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($backups)): ?>
                                <?php foreach($backups as $file): ?>
                                    <tr>
                                        <td style="font-weight: 700; color: #0f172a; font-family: monospace;">
                                            <i class="<?php echo ($file['type'] === 'Database SQL') ? 'fa-solid fa-database' : 'fa-solid fa-file-zipper'; ?>" style="color: <?php echo ($file['type'] === 'Database SQL') ? '#2563eb' : '#16a34a'; ?>; margin-right: 8px;"></i>
                                            <?php echo htmlspecialchars($file['name']); ?>
                                        </td>
                                        <td>
                                            <span style="background: <?php echo ($file['type'] === 'Database SQL') ? '#eff6ff' : '#f0fdf4'; ?>; color: <?php echo ($file['type'] === 'Database SQL') ? '#1d4ed8' : '#15803d'; ?>; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                                                <?php echo htmlspecialchars($file['type']); ?>
                                            </span>
                                        </td>
                                        <td style="font-weight: 600; color: #475569;"><?php echo htmlspecialchars($file['size']); ?></td>
                                        <td style="color: #64748b; font-size: 13px;"><?php echo date('Y-m-d h:i A', $file['mtime']); ?></td>
                                        <td style="text-align: right;">
                                            <div class="action-btns" style="justify-content: flex-end;">
                                                <a href="<?php echo site_url('admin/download_backup/' . urlencode($file['name'])); ?>" class="btn-action dl">
                                                    <i class="fa-solid fa-download"></i> Download
                                                </a>
                                                <form method="POST" action="<?php echo site_url('admin/system_backup'); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this backup file?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="filename" value="<?php echo htmlspecialchars($file['name']); ?>">
                                                    <button type="submit" class="btn-action del">
                                                        <i class="fa-solid fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; color: #94a3b8; padding: 24px;">No system backup files generated yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <!-- Direct Restore Modal for Stored Institute Archives -->
        <div id="directRestoreModal" class="modal-overlay">
            <div class="modal-box">
                <div class="modal-header">
                    <h3><i class="fa-solid fa-rotate-left" style="color: #0d9488;"></i> Restore Institution Archive</h3>
                    <button type="button" onclick="closeDirectRestoreModal()" style="border:none; background:none; font-size:18px; color:#64748b; cursor:pointer;">&times;</button>
                </div>
                <form method="POST" action="<?php echo site_url('admin/system_backup'); ?>" onsubmit="return confirmDirectRestore(this);">
                    <input type="hidden" name="action" value="restore_institute_backup">
                    <input type="hidden" name="filename" id="modal_restore_filename" value="">

                    <div class="modal-body">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px; margin-bottom: 18px;">
                            <div style="font-size: 12px; color: #64748b; text-transform: uppercase; font-weight: 700;">Target Archive:</div>
                            <div id="modal_restore_school_name" style="font-size: 15px; font-weight: 800; color: #0f172a; margin-top: 4px;"></div>
                            <div id="modal_restore_file_display" style="font-family: monospace; font-size: 11px; color: #475569; margin-top: 2px;"></div>
                        </div>

                        <label class="form-label">রিস্টোর করার পদ্ধতি নির্বাচন করুন</label>
                        <label class="mode-option-card selected" style="margin-bottom: 10px;">
                            <input type="radio" name="mode" value="overwrite" checked style="margin-top: 3px; accent-color: #0d9488;" onchange="toggleDirectModeCards(this)">
                            <div>
                                <strong style="color: #0f172a; display: block; font-size: 14px;">ওভাররাইট ও রিস্টোর (Overwrite & Restore)</strong>
                                <span style="font-size: 12px; color: #64748b; line-height: 1.4; display: block;">
                                    মূল প্রতিষ্ঠানে ব্যাকআপের সকল ডেটা ও ফাইল হুবহু প্রতিস্থাপন করবে।
                                </span>
                            </div>
                        </label>

                        <label class="mode-option-card">
                            <input type="radio" name="mode" value="new" style="margin-top: 3px; accent-color: #0d9488;" onchange="toggleDirectModeCards(this)">
                            <div>
                                <strong style="color: #0f172a; display: block; font-size: 14px;">নতুন প্রতিষ্ঠান হিসেবে ইমপোর্ট (Clone as New)</strong>
                                <span style="font-size: 12px; color: #64748b; line-height: 1.4; display: block;">
                                    বর্তমান ডেটা পরিবর্তন না করে নতুন একটি পৃথক প্রতিষ্ঠান তৈরি করে তাতে ডেটা বসাবে।
                                </span>
                            </div>
                        </label>

                        <div style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e; padding: 10px 14px; border-radius: 8px; font-size: 12px; margin-top: 14px; display: flex; align-items: flex-start; gap: 8px;">
                            <i class="fa-solid fa-triangle-exclamation" style="margin-top: 2px;"></i>
                            <span>রিস্টোর চলাকালীন কয়েক সেকেন্ড সময় লাগতে পারে। প্রক্রিয়া শেষ না হওয়া পর্যন্ত উইন্ডো বন্ধ করবেন না।</span>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" onclick="closeDirectRestoreModal()" class="btn-action" style="padding: 9px 18px;">বাতিল</button>
                        <button type="submit" id="btnConfirmDirectRestore" class="btn-backup btn-restore" style="width: auto; padding: 9px 20px;">
                            <i class="fa-solid fa-rotate-left"></i> Confirm Restore
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function handleInstBackupSubmit(e) {
                var select = document.getElementById('backup_inst_select');
                var instId = select.value;
                if (!instId) {
                    alert('অনুগ্রহ করে একটি প্রতিষ্ঠান নির্বাচন করুন!');
                    e.preventDefault();
                    return false;
                }
                var incBranches = document.getElementById('include_branches').checked ? '1' : '0';
                var btn = document.getElementById('btnDownloadBackup');
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Preparing Backup ZIP...';
                btn.style.opacity = '0.75';

                // Direct to backup_institution controller endpoint for immediate force_download
                window.location.href = '<?php echo site_url("admin/backup_institution/"); ?>' + instId + '?include_branches=' + incBranches + '&download=1';
                
                setTimeout(function() {
                    btn.innerHTML = '<i class="fa-solid fa-download"></i> 1-Click Backup & Download ZIP';
                    btn.style.opacity = '1';
                }, 4000);

                e.preventDefault();
                return false;
            }

            function handleRestoreSubmit(form) {
                var fileInput = form.querySelector('input[type="file"]');
                if (!fileInput.files.length) {
                    alert('অনুগ্রহ করে একটি ব্যাকআপ ZIP ফাইল নির্বাচন করুন!');
                    return false;
                }
                var btn = document.getElementById('btnUploadRestore');
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Uploading & Restoring Archive...';
                btn.disabled = true;
                btn.style.opacity = '0.75';
                return true;
            }

            function toggleModeCards(radio) {
                var cards = radio.closest('form').querySelectorAll('.mode-option-card');
                cards.forEach(function(c) { c.classList.remove('selected'); });
                radio.closest('.mode-option-card').classList.add('selected');
            }

            function toggleDirectModeCards(radio) {
                var cards = document.getElementById('directRestoreModal').querySelectorAll('.mode-option-card');
                cards.forEach(function(c) { c.classList.remove('selected'); });
                radio.closest('.mode-option-card').classList.add('selected');
            }

            function openDirectRestoreModal(filename, schoolName, instId) {
                document.getElementById('modal_restore_filename').value = filename;
                document.getElementById('modal_restore_school_name').innerText = schoolName ? schoolName : 'Institution Backup';
                document.getElementById('modal_restore_file_display').innerText = filename;
                document.getElementById('directRestoreModal').classList.add('active');
            }

            function closeDirectRestoreModal() {
                document.getElementById('directRestoreModal').classList.remove('active');
            }

            function confirmDirectRestore(form) {
                var mode = form.querySelector('input[name="mode"]:checked').value;
                var modeText = mode === 'overwrite' ? 'বিদ্যমান প্রতিষ্ঠানে ওভাররাইট (Overwrite)' : 'নতুন প্রতিষ্ঠান হিসেবে ইমপোর্ট (Clone as New)';
                if (!confirm('আপনি কি নিশ্চিত যে "' + modeText + '" মোডে এই ব্যাকআপটি রিস্টোর করতে চান?')) {
                    return false;
                }
                var btn = document.getElementById('btnConfirmDirectRestore');
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Restoring...';
                btn.disabled = true;
                return true;
            }

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeDirectRestoreModal();
                }
            });
        </script>


        <footer class="admin-footer">
            &copy; <?php echo date('Y'); ?> Edu Nur-Lab Administration Panel. All rights reserved.
        </footer>
    </div>
</body>
</html>
