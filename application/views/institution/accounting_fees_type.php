<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Fee Categories & Types Setup', 'institution' => $institution)); ?>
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

        .kpi-icon-amber  { background: #fef3c7; color: #d97706; }
        .kpi-icon-green  { background: #dcfce7; color: #15803d; }
        .kpi-icon-blue   { background: #eff6ff; color: #2563eb; }
        .kpi-icon-purple { background: #f3e8ff; color: #9333ea; }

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

        /* Workspace Grid Layout */
        .workspace-grid {
            display: grid;
            grid-template-columns: 400px 1fr;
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
            margin-bottom: 16px;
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
            margin-top: 8px;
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

        .fee-title-text {
            font-weight: 700;
            color: var(--brand-dark);
            font-size: 13.5px;
            margin-bottom: 3px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .fee-code-pill {
            font-size: 11px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-weight: 700;
            color: #1d4ed8;
            background: #eff6ff;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #bfdbfe;
            display: inline-block;
        }

        .desc-snippet {
            font-size: 12px;
            color: #64748b;
            line-height: 1.4;
            max-width: 280px;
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

<div class="dashboard-wrapper" style="display: flex; min-height: 100vh;">
    <!-- Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Workspace Container -->
    <div class="main-content-wrap" style="flex: 1; display: flex; flex-direction: column; min-width: 0;">
        <!-- Top App Header -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <div class="content-body" style="padding: 24px; flex: 1;">
            
            <!-- Breadcrumbs / Top Actions -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-file-invoice-dollar" style="color: #f59e0b;"></i>
                        Fee Heads & Categories Setup
                    </h1>
                    <p class="page-subtitle">Configure tuition, examination, session charges, transport, and extracurricular billing heads</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/accounting_fees_allocation'); ?>" class="btn-compose-primary">
                        <i class="fa-solid fa-users-gear"></i> Allocate Fees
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
                $total_types = count($fees_types ?? []);
                $active_types = 0;
                $inactive_types = 0;
                foreach (($fees_types ?? []) as $ft) {
                    if (($ft->status ?? '') === 'active') {
                        $active_types++;
                    } else {
                        $inactive_types++;
                    }
                }
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-amber">
                        <i class="fa-solid fa-money-check-dollar"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Configured Fee Heads</div>
                        <div class="kpi-val"><?php echo number_format($total_types); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-green">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Active Categories</div>
                        <div class="kpi-val"><?php echo number_format($active_types); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-blue">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Group Linked</div>
                        <div class="kpi-val">Ready</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-purple">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Inactive / Archived</div>
                        <div class="kpi-val"><?php echo number_format($inactive_types); ?></div>
                    </div>
                </div>
            </div>

            <!-- Workspace Dual Layout: Setup Form / Catalog -->
            <div class="workspace-grid">
                
                <!-- Left Column: Fee Head Setup Form -->
                <div class="content-card">
                    <div class="card-header-bar">
                        <h2 class="card-header-title" id="formTitle">
                            <i class="fa-solid fa-circle-plus" style="color: #f59e0b;"></i>
                            Create Fee Head
                        </h2>
                        <button type="button" id="btnCancelEdit" style="display: none; background: #fee2e2; border: 1px solid #fecaca; color: #dc2626; padding: 4px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 700; cursor: pointer;" onclick="resetFeesTypeForm()">
                            <i class="fa-solid fa-xmark"></i> Cancel Edit
                        </button>
                    </div>

                    <div class="card-body-pad">
                        <form method="POST" action="<?php echo site_url('institution/accounting_fees_type'); ?>" id="feeTypeForm">
                            <input type="hidden" name="action" id="ftAction" value="create">
                            <input type="hidden" name="type_id" id="ftId" value="">

                            <div class="form-group">
                                <label for="ftName">Fee Category / Title <span style="color: #ef4444;">*</span></label>
                                <input type="text" name="name" id="ftName" class="form-control-custom" required placeholder="e.g. Monthly Tuition Fee">
                            </div>

                            <div class="form-group">
                                <label for="ftCode">Short Billing Code</label>
                                <input type="text" name="code" id="ftCode" class="form-control-custom" placeholder="e.g. TUI-MON">
                                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Short identifier for invoice slip printouts</div>
                            </div>

                            <div class="form-group">
                                <label for="ftDesc">Description & Purpose</label>
                                <textarea name="description" id="ftDesc" class="form-control-custom" rows="3" placeholder="Covers monthly academic lectures, teacher care, lab usage..."></textarea>
                            </div>

                            <div class="form-group">
                                <label for="ftStatus">Status</label>
                                <select name="status" id="ftStatus" class="form-control-custom">
                                    <option value="active">Active (Available for Fee Group Allocation)</option>
                                    <option value="inactive">Inactive (Disabled / Archived)</option>
                                </select>
                            </div>

                            <button type="submit" class="btn-submit-action" id="btnSubmitFt">
                                <i class="fa-solid fa-floppy-disk"></i> Save Fee Head
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Catalog Table -->
                <div class="content-card">
                    <div class="card-header-bar">
                        <h2 class="card-header-title">
                            <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                            Defined Fee Categories (<?php echo count($fees_types ?? []); ?>)
                        </h2>
                    </div>

                    <!-- Filter & Live Search Toolbar -->
                    <div class="filter-search-bar">
                        <div class="search-box-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="typeSearchBox" class="search-input-box" placeholder="Quick search fee name, code, description..." onkeyup="filterTypeTable()">
                        </div>
                        <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">
                            Showing: <span id="visibleTypeCount" style="color: var(--brand-dark); font-weight: 800;"><?php echo count($fees_types ?? []); ?></span> fee types
                        </div>
                    </div>

                    <div class="table-responsive-box">
                        <table class="custom-tbl" id="typeTable">
                            <thead>
                                <tr>
                                    <th style="width: 30%;">Fee Category Name</th>
                                    <th style="width: 20%;">Billing Code</th>
                                    <th style="width: 30%;">Description</th>
                                    <th style="width: 10%;">Status</th>
                                    <th style="width: 10%; text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($fees_types)): ?>
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-placeholder">
                                                <i class="fa-solid fa-file-invoice-dollar"></i>
                                                <h4 style="margin: 0 0 6px 0; font-size: 15px; color: var(--brand-dark);">No Fee Categories Defined</h4>
                                                <p style="margin: 0; font-size: 12.5px;">Create your institution's fee categories using the form on the left.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($fees_types as $ft): ?>
                                        <tr class="type-row-item">
                                            <td>
                                                <div class="fee-title-text">
                                                    <i class="fa-solid fa-bookmark" style="color: #f59e0b; font-size: 13px;"></i>
                                                    <?php echo htmlspecialchars($ft->name ?? ''); ?>
                                                </div>
                                                <div style="font-size: 11px; color: var(--text-muted);">
                                                    ID: #<?php echo $ft->id; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fee-code-pill">
                                                    <?php echo htmlspecialchars($ft->code ?: 'N/A'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="desc-snippet" title="<?php echo htmlspecialchars($ft->description ?? ''); ?>">
                                                    <?php echo htmlspecialchars($ft->description ?: 'Standard fee category without extra notes.'); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="status-pill <?php echo (($ft->status ?? 'active') === 'active') ? 'active' : 'inactive'; ?>">
                                                    <i class="fa-solid fa-circle" style="font-size: 6px;"></i>
                                                    <?php echo ucfirst($ft->status ?? 'active'); ?>
                                                </span>
                                            </td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <button type="button" class="action-btn-circle btn-edit-act" title="Edit Fee Head" onclick='editFeesType(<?php echo json_encode($ft, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form method="POST" action="<?php echo site_url('institution/accounting_fees_type'); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete this fee type?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="type_id" value="<?php echo $ft->id; ?>">
                                                    <button type="submit" class="action-btn-circle btn-del-act" title="Delete Fee Head">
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
</div>

<script>
function editFeesType(ft) {
    document.getElementById('ftAction').value = 'edit';
    document.getElementById('ftId').value = ft.id;
    document.getElementById('ftName').value = ft.name || '';
    document.getElementById('ftCode').value = ft.code || '';
    document.getElementById('ftDesc').value = ft.description || '';
    document.getElementById('ftStatus').value = ft.status || 'active';
    
    document.getElementById('formTitle').innerHTML = '<i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i> Edit Fee Head #' + ft.id;
    document.getElementById('btnSubmitFt').innerHTML = '<i class="fa-solid fa-check"></i> Update Fee Head Changes';
    document.getElementById('btnCancelEdit').style.display = 'inline-flex';

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetFeesTypeForm() {
    document.getElementById('ftAction').value = 'create';
    document.getElementById('ftId').value = '';
    document.getElementById('ftName').value = '';
    document.getElementById('ftCode').value = '';
    document.getElementById('ftDesc').value = '';
    document.getElementById('ftStatus').value = 'active';
    
    document.getElementById('formTitle').innerHTML = '<i class="fa-solid fa-circle-plus" style="color: #f59e0b;"></i> Create Fee Head';
    document.getElementById('btnSubmitFt').innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Save Fee Head';
    document.getElementById('btnCancelEdit').style.display = 'none';
}

function filterTypeTable() {
    const q = document.getElementById('typeSearchBox').value.toLowerCase();
    const rows = document.querySelectorAll('.type-row-item');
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

    document.getElementById('visibleTypeCount').textContent = visible;
}
</script>

</body>
</html>
