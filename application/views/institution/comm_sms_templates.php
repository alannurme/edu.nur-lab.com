<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'SMS Templates Manager', 'institution' => $institution)); ?>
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

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-action-outline {
            background: #ffffff;
            color: var(--text-body);
            border: 1px solid var(--border-soft);
            padding: 9px 16px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-action-outline:hover {
            background: #f1f5f9;
            color: var(--brand-dark);
        }

        .btn-compose-primary {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-compose-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.35);
            color: #ffffff;
        }

        /* KPI Metric Summary Cards */
        .kpi-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .kpi-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .kpi-icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .kpi-icon-amber { background: #fef3c7; color: #d97706; }
        .kpi-icon-green { background: #dcfce7; color: #15803d; }
        .kpi-icon-blue  { background: #eff6ff; color: #2563eb; }
        .kpi-icon-slate { background: #f1f5f9; color: #475569; }

        .kpi-details .kpi-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .kpi-details .kpi-val {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        /* Grid Layout */
        .workspace-grid {
            display: grid;
            grid-template-columns: 420px 1fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .workspace-grid {
                grid-template-columns: 1fr;
            }
        }

        .content-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
        }

        .card-header-bar {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }

        .card-header-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        .card-body-pad {
            padding: 22px;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-control-custom {
            width: 100%;
            padding: 10px 14px;
            border-radius: var(--radius-md);
            border: 1px solid #cbd5e1;
            font-size: 13.5px;
            color: var(--brand-dark);
            background: #ffffff;
            transition: all 0.2s ease;
            box-sizing: border-box;
            font-family: inherit;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .var-picker-box {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: var(--radius-md);
            padding: 12px;
            margin-top: 8px;
        }

        .var-picker-title {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .tags-container {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .var-chip {
            background: #eff6ff;
            color: #1d4ed8;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11.5px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            border: 1px solid #bfdbfe;
            cursor: pointer;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            user-select: none;
        }

        .var-chip:hover {
            background: #dbeafe;
            color: #1e40af;
            transform: scale(1.03);
            border-color: #93c5fd;
        }

        .char-counter-strip {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 6px;
            font-size: 11.5px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .sms-badge-part {
            background: #fef3c7;
            color: #b45309;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 11px;
        }

        /* Buttons */
        .btn-submit-action {
            width: 100%;
            padding: 11px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            font-weight: 700;
            font-size: 14px;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-submit-action:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }

        /* Filter & Search Bar */
        .filter-search-bar {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border-soft);
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-box-wrap {
            position: relative;
            flex: 1;
            min-width: 200px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input-box {
            width: 100%;
            padding: 8px 12px 8px 34px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            box-sizing: border-box;
            background: #f8fafc;
        }

        .search-input-box:focus {
            outline: none;
            border-color: var(--brand-primary);
            background: #ffffff;
        }

        /* Table */
        .table-responsive-box {
            width: 100%;
            overflow-x: auto;
        }

        .custom-tbl {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .custom-tbl th {
            background: #f8fafc;
            padding: 12px 18px;
            font-size: 11.5px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .custom-tbl td {
            padding: 14px 18px;
            font-size: 13px;
            color: var(--text-body);
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .custom-tbl tr:hover td {
            background: #f8fafc;
        }

        .tpl-title-text {
            font-weight: 700;
            color: var(--brand-dark);
            font-size: 13.5px;
            margin-bottom: 2px;
        }

        .tpl-content-snippet {
            font-size: 12px;
            color: #64748b;
            line-height: 1.5;
            max-width: 280px;
            word-break: break-word;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pill.active {
            background: #dcfce7;
            color: #15803d;
        }

        .status-pill.inactive {
            background: #f1f5f9;
            color: #64748b;
        }

        .action-btn-circle {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.2s ease;
            margin-left: 4px;
            text-decoration: none;
        }

        .btn-edit-act { background: #fef3c7; color: #d97706; }
        .btn-edit-act:hover { background: #fde68a; color: #b45309; }
        .btn-use-act  { background: #eff6ff; color: #2563eb; }
        .btn-use-act:hover  { background: #dbeafe; color: #1d4ed8; }
        .btn-del-act  { background: #fee2e2; color: #dc2626; }
        .btn-del-act:hover  { background: #fecaca; color: #b91c1c; }

        .empty-placeholder {
            text-align: center;
            padding: 50px 20px;
            color: var(--text-muted);
        }

        .empty-placeholder i {
            font-size: 42px;
            color: #cbd5e1;
            margin-bottom: 12px;
        }
    </style>
</head>
<body class="dashboard-body">
    <!-- Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Workspace Container -->
    <div class="main-wrapper">
        <!-- Top App Header -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <div class="content-body" style="padding: 24px; flex: 1;">
            
            <!-- Breadcrumbs / Top Actions -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-comment-dots" style="color: #f59e0b;"></i>
                        SMS Templates Directory
                    </h1>
                    <p class="page-subtitle">Configure, standardize and manage dynamic SMS message templates for institution alerts</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/comm_send'); ?>" class="btn-compose-primary">
                        <i class="fa-solid fa-paper-plane"></i> Send SMS/Email
                    </a>
                    <a href="<?php echo site_url('institution/comm_reports'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-chart-pie"></i> Delivery Reports
                    </a>
                </div>
            </div>

            <!-- Flash Alerts -->
            <?php if (!empty($success)): ?>
                <div style="background: #dcfce7; border: 1px solid #bbf7d0; color: #166534; padding: 12px 18px; border-radius: 12px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div style="background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 18px; border-radius: 12px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 16px;"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php
                $total_count = count($templates ?? []);
                $active_count = 0;
                $inactive_count = 0;
                foreach (($templates ?? []) as $t) {
                    if (($t->status ?? '') === 'active') {
                        $active_count++;
                    } else {
                        $inactive_count++;
                    }
                }
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-amber">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Total Templates</div>
                        <div class="kpi-val"><?php echo number_format($total_count); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-green">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Active Standard</div>
                        <div class="kpi-val"><?php echo number_format($active_count); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-slate">
                        <i class="fa-solid fa-box-archive"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Draft / Inactive</div>
                        <div class="kpi-val"><?php echo number_format($inactive_count); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-blue">
                        <i class="fa-solid fa-code"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Variable Tags</div>
                        <div class="kpi-val">Dynamic</div>
                    </div>
                </div>
            </div>

            <!-- Workspace Dual Layout: Composer / Catalog -->
            <div class="workspace-grid">
                
                <!-- Left Column: Template Form -->
                <div class="content-card">
                    <div class="card-header-bar">
                        <h2 class="card-header-title" id="formHeading">
                            <i class="fa-solid fa-circle-plus" style="color: #f59e0b;"></i>
                            Create SMS Template
                        </h2>
                        <button type="button" id="btnCancelEdit" style="display: none; background: #fee2e2; border: 1px solid #fecaca; color: #dc2626; padding: 4px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 700; cursor: pointer;" onclick="resetTemplateForm()">
                            <i class="fa-solid fa-xmark"></i> Cancel Edit
                        </button>
                    </div>

                    <div class="card-body-pad">
                        <form method="POST" action="<?php echo site_url('institution/comm_sms_templates'); ?>" id="templateForm">
                            <input type="hidden" name="action" id="tplAction" value="create">
                            <input type="hidden" name="template_id" id="tplId" value="">

                            <div class="form-group">
                                <label for="tplTitle">Template Title <span style="color: #ef4444;">*</span></label>
                                <input type="text" name="title" id="tplTitle" class="form-control-custom" required placeholder="e.g. Student Absence Notice">
                            </div>

                            <div class="form-group">
                                <label for="tplContent">SMS Content (English/Unicode) <span style="color: #ef4444;">*</span></label>
                                <textarea name="content" id="tplContent" class="form-control-custom" rows="5" required placeholder="Dear Guardian, your ward {#name#} (Roll: {#roll#}) was absent on {#date#}. Please contact {#institution#}." oninput="updateCharCount()"></textarea>
                                
                                <div class="char-counter-strip">
                                    <span>Characters: <strong id="charCount" style="color: var(--brand-dark);">0</strong></span>
                                    <span class="sms-badge-part" id="partBadge">1 SMS Part (160 GSM)</span>
                                </div>

                                <div class="var-picker-box">
                                    <div class="var-picker-title">
                                        <i class="fa-solid fa-wand-magic-sparkles" style="color: #2563eb;"></i> Click to Insert Placeholder
                                    </div>
                                    <div class="tags-container">
                                        <span class="var-chip" onclick="insertVar('{#name#}')"><i class="fa-solid fa-plus" style="font-size: 9px;"></i> {#name#}</span>
                                        <span class="var-chip" onclick="insertVar('{#roll#}')"><i class="fa-solid fa-plus" style="font-size: 9px;"></i> {#roll#}</span>
                                        <span class="var-chip" onclick="insertVar('{#class#}')"><i class="fa-solid fa-plus" style="font-size: 9px;"></i> {#class#}</span>
                                        <span class="var-chip" onclick="insertVar('{#section#}')"><i class="fa-solid fa-plus" style="font-size: 9px;"></i> {#section#}</span>
                                        <span class="var-chip" onclick="insertVar('{#date#}')"><i class="fa-solid fa-plus" style="font-size: 9px;"></i> {#date#}</span>
                                        <span class="var-chip" onclick="insertVar('{#amount#}')"><i class="fa-solid fa-plus" style="font-size: 9px;"></i> {#amount#}</span>
                                        <span class="var-chip" onclick="insertVar('{#institution#}')"><i class="fa-solid fa-plus" style="font-size: 9px;"></i> {#institution#}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="tplVars">Registered Variable Tags (Comma Separated)</label>
                                <input type="text" name="variables" id="tplVars" class="form-control-custom" placeholder="{#name#}, {#roll#}, {#institution#}">
                                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Provides reference guide when composing mass dispatches</div>
                            </div>

                            <div class="form-group">
                                <label for="tplStatus">Template Status</label>
                                <select name="status" id="tplStatus" class="form-control-custom">
                                    <option value="active">Active (Available in Composer)</option>
                                    <option value="inactive">Inactive (Disabled / Archived)</option>
                                </select>
                            </div>

                            <button type="submit" class="btn-submit-action" id="btnSubmitTpl">
                                <i class="fa-solid fa-floppy-disk"></i> Save SMS Template
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Template Directory Table -->
                <div class="content-card">
                    <div class="card-header-bar">
                        <h2 class="card-header-title">
                            <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                            Saved SMS Templates (<?php echo count($templates ?? []); ?>)
                        </h2>
                    </div>

                    <!-- Filter & Live Search Toolbar -->
                    <div class="filter-search-bar">
                        <div class="search-box-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="tplSearchBox" class="search-input-box" placeholder="Quick search template title or keywords..." onkeyup="filterTplTable()">
                        </div>
                        <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">
                            Showing: <span id="visibleTplCount" style="color: var(--brand-dark); font-weight: 800;"><?php echo count($templates ?? []); ?></span> templates
                        </div>
                    </div>

                    <div class="table-responsive-box">
                        <table class="custom-tbl" id="tplTable">
                            <thead>
                                <tr>
                                    <th style="width: 25%;">Template Title</th>
                                    <th style="width: 40%;">SMS Body Snippet</th>
                                    <th style="width: 15%;">Variables</th>
                                    <th style="width: 10%;">Status</th>
                                    <th style="width: 10%; text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($templates)): ?>
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-placeholder">
                                                <i class="fa-solid fa-comment-slash"></i>
                                                <h4 style="margin: 0 0 6px 0; font-size: 15px; color: var(--brand-dark);">No SMS Templates Found</h4>
                                                <p style="margin: 0; font-size: 12.5px;">Create your first message template using the composer on the left.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($templates as $t): ?>
                                        <tr class="tpl-row-item">
                                            <td>
                                                <div class="tpl-title-text"><?php echo htmlspecialchars($t->title ?? ''); ?></div>
                                                <div style="font-size: 11px; color: var(--text-muted);">
                                                    ID: #<?php echo $t->id; ?> &bull; Length: <?php echo mb_strlen($t->content ?? ''); ?> chars
                                                </div>
                                            </td>
                                            <td>
                                                <div class="tpl-content-snippet" title="<?php echo htmlspecialchars($t->content ?? ''); ?>">
                                                    <?php echo htmlspecialchars($t->content ?? ''); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php 
                                                    $vars = array_filter(array_map('trim', explode(',', $t->variables ?? '')));
                                                    if (!empty($vars)):
                                                        foreach ($vars as $v):
                                                ?>
                                                    <span style="font-size: 10.5px; font-family: monospace; color: #1d4ed8; background: #eff6ff; padding: 2px 6px; border-radius: 4px; display: inline-block; margin-bottom: 2px;">
                                                        <?php echo htmlspecialchars($v); ?>
                                                    </span>
                                                <?php 
                                                        endforeach;
                                                    else: 
                                                ?>
                                                    <span style="font-size: 11px; color: #94a3b8; font-style: italic;">None</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="status-pill <?php echo (($t->status ?? 'active') === 'active') ? 'active' : 'inactive'; ?>">
                                                    <i class="fa-solid fa-circle" style="font-size: 6px;"></i>
                                                    <?php echo ucfirst($t->status ?? 'active'); ?>
                                                </span>
                                            </td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <!-- Use in Composer Button -->
                                                <a href="<?php echo site_url('institution/comm_send'); ?>" class="action-btn-circle btn-use-act" title="Use in Send SMS">
                                                    <i class="fa-solid fa-paper-plane"></i>
                                                </a>
                                                <!-- Edit Template -->
                                                <button type="button" class="action-btn-circle btn-edit-act" title="Edit Template" onclick='editTpl(<?php echo json_encode($t, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <!-- Delete Template -->
                                                <form method="POST" action="<?php echo site_url('institution/comm_sms_templates'); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete this SMS template?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="template_id" value="<?php echo $t->id; ?>">
                                                    <button type="submit" class="action-btn-circle btn-del-act" title="Delete Template">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>

<script>
function editTpl(t) {
    document.getElementById('tplAction').value = 'edit';
    document.getElementById('tplId').value = t.id;
    document.getElementById('tplTitle').value = t.title || '';
    document.getElementById('tplContent').value = t.content || '';
    document.getElementById('tplVars').value = t.variables || '';
    document.getElementById('tplStatus').value = t.status || 'active';
    
    document.getElementById('formHeading').innerHTML = '<i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i> Edit SMS Template #' + t.id;
    document.getElementById('btnSubmitTpl').innerHTML = '<i class="fa-solid fa-check"></i> Update Template Changes';
    document.getElementById('btnCancelEdit').style.display = 'inline-flex';

    updateCharCount();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetTemplateForm() {
    document.getElementById('tplAction').value = 'create';
    document.getElementById('tplId').value = '';
    document.getElementById('tplTitle').value = '';
    document.getElementById('tplContent').value = '';
    document.getElementById('tplVars').value = '';
    document.getElementById('tplStatus').value = 'active';
    
    document.getElementById('formHeading').innerHTML = '<i class="fa-solid fa-circle-plus" style="color: #f59e0b;"></i> Create SMS Template';
    document.getElementById('btnSubmitTpl').innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Save SMS Template';
    document.getElementById('btnCancelEdit').style.display = 'none';

    updateCharCount();
}

function insertVar(val) {
    const txt = document.getElementById('tplContent');
    const start = txt.selectionStart;
    const end = txt.selectionEnd;
    const curVal = txt.value;
    
    txt.value = curVal.substring(0, start) + val + curVal.substring(end);
    txt.focus();
    txt.selectionStart = txt.selectionEnd = start + val.length;
    
    // Auto-update variables input if not already present
    const varsInput = document.getElementById('tplVars');
    let currentVars = varsInput.value.split(',').map(s => s.trim()).filter(Boolean);
    if (!currentVars.includes(val)) {
        currentVars.push(val);
        varsInput.value = currentVars.join(', ');
    }

    updateCharCount();
}

function updateCharCount() {
    const text = document.getElementById('tplContent').value;
    const len = text.length;
    document.getElementById('charCount').textContent = len;

    const isUnicode = /[^\u0000-\u007F]/.test(text);
    let parts = 1;
    let limitInfo = '160 GSM';

    if (isUnicode) {
        if (len <= 70) {
            parts = (len > 0) ? 1 : 0;
        } else {
            parts = Math.ceil(len / 67);
        }
        limitInfo = 'Unicode (70 chars/part)';
    } else {
        if (len <= 160) {
            parts = (len > 0) ? 1 : 0;
        } else {
            parts = Math.ceil(len / 153);
        }
        limitInfo = 'Standard GSM (160 chars/part)';
    }

    document.getElementById('partBadge').textContent = (parts || 1) + ' SMS Part (' + limitInfo + ')';
}

function filterTplTable() {
    const q = document.getElementById('tplSearchBox').value.toLowerCase();
    const rows = document.querySelectorAll('.tpl-row-item');
    let visible = 0;

    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        if (text.includes(q)) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });

    document.getElementById('visibleTplCount').textContent = visible;
}

// Initial char calculation
document.addEventListener('DOMContentLoaded', function() {
    updateCharCount();
});
</script>

</body>
</html>
