<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Event Types - Academic & Cultural Clusters', 'institution' => $institution)); ?>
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
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 3px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Dual-Grid Layout */
        .layout-grid {
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 992px) {
            .layout-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Content Card / Table */
        .card-main {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 28px;
        }

        .card-header-bar {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            background: #ffffff;
        }

        .card-header-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body-pad {
            padding: 22px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--text-heading);
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
            background: #ffffff;
        }

        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-submit-action {
            width: 100%;
            padding: 11px 20px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            font-weight: 700;
            font-size: 13.5px;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit-action:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }

        .search-box-wrap {
            position: relative;
            min-width: 240px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-box-input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .search-box-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.12);
        }

        /* Custom Table Styling */
        .table-responsive {
            overflow-x: auto;
        }

        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .custom-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-soft);
            text-align: left;
            white-space: nowrap;
        }

        .custom-table td {
            padding: 16px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-body);
            font-size: 13.5px;
            vertical-align: middle;
        }

        .custom-table tr:hover td {
            background: #fafaf9;
        }

        .custom-table tr:last-child td {
            border-bottom: none;
        }

        .color-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            font-family: monospace;
            border: 1px solid rgba(0,0,0,0.06);
        }

        .badge-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-active { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-inactive { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
            transition: 0.2s;
            margin-right: 4px;
        }

        .btn-edit { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
        .btn-edit:hover { background: #fef3c7; }
        .btn-del { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .btn-del:hover { background: #fee2e2; }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 40px;
            color: #cbd5e1;
            margin-bottom: 12px;
        }

        .empty-state h4 {
            font-size: 15px;
            font-weight: 700;
            color: var(--brand-dark);
            margin: 0 0 6px 0;
        }

        .empty-state p {
            font-size: 13px;
            margin: 0;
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
        <main class="content-container" style="padding: 24px 30px;">
            
            <!-- Toast Alerts -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 20px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; box-shadow: 0 2px 10px rgba(16, 185, 129, 0.1);">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #10b981;"></i>
                    <span style="font-weight: 600; font-size: 13.5px;"><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 20px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px; color: #ef4444;"></i>
                    <span style="font-weight: 600; font-size: 13.5px;"><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 12px; background: #fffbeb; border: 1px solid #fde68a;">
                            <i class="fa-solid fa-shapes" style="color: #f59e0b; font-size: 19px;"></i>
                        </span>
                        Event Classification & Categories
                    </h1>
                    <p class="page-subtitle">
                        Categorize institutional celebrations, sports, seminars & workshops for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                    </p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/events_list'); ?>" class="btn-action-outline">
                        <i class="fa-regular fa-calendar-days"></i> Events Calendar & List
                    </a>
                </div>
            </div>

            <?php
                $total_types = count($event_types);
                $active_types = 0;
                $total_events_in_types = 0;
                foreach ($event_types as $et) {
                    if ($et->status === 'active') $active_types++;
                    if (isset($event_counts[$et->id])) {
                        $total_events_in_types += $et->id ? $event_counts[$et->id] : 0;
                    }
                }
            ?>

            <!-- KPI Metric Cards Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $total_types; ?></div>
                        <div class="stat-label">Total Event Types</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $active_types; ?></div>
                        <div class="stat-label">Active Categories</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_events_in_types); ?></div>
                        <div class="stat-label">Linked Events</div>
                    </div>
                </div>
            </div>

            <!-- Dual-Grid: Form (Left) & Directory Table (Right) -->
            <div class="layout-grid">
                
                <!-- Event Type Add / Edit Form Card -->
                <div class="card-main">
                    <div class="card-header-bar">
                        <h3 class="card-header-title" id="formTitle">
                            <i class="fa-solid fa-circle-plus text-amber-500"></i> Add Event Type
                        </h3>
                        <button type="button" id="btnCancelEdit" style="display:none; background: #fee2e2; border: 1px solid #fecaca; color: #dc2626; font-size: 11.5px; font-weight: 700; padding: 4px 10px; border-radius: 6px; cursor: pointer;" onclick="resetTypeForm()">
                            <i class="fa-solid fa-xmark mr-1"></i> Cancel
                        </button>
                    </div>
                    <div class="card-body-pad">
                        <form method="POST" action="<?php echo site_url('institution/events_types'); ?>">
                            <input type="hidden" name="action" id="typeAction" value="create">
                            <input type="hidden" name="type_id" id="typeId" value="">

                            <div class="form-group">
                                <label class="form-label">Event Type Name <span style="color:red;">*</span></label>
                                <input type="text" name="name" id="typeName" class="form-control" required placeholder="e.g. Sports & Athletics">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Theme / Calendar Color</label>
                                <div style="display: flex; gap: 12px; align-items: center;">
                                    <input type="color" name="color_code" id="typeColor" value="#f59e0b" style="width: 52px; height: 42px; padding: 2px; border-radius: 10px; border: 1px solid #cbd5e1; cursor: pointer;">
                                    <span style="font-size: 12px; color: #64748b; line-height: 1.4;">Color shown on calendars, timetable badges and schedules.</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Description / Scope</label>
                                <textarea name="description" id="typeDesc" class="form-control" rows="3" placeholder="Brief info about events under this classification..."></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Active Status</label>
                                <select name="status" id="typeStatus" class="form-control">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>

                            <button type="submit" class="btn-submit-action" id="btnSubmitType">
                                <i class="fa-solid fa-floppy-disk"></i> Save Event Type
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Event Types Directory Table Card -->
                <div class="card-main">
                    <div class="card-header-bar">
                        <h2 class="card-header-title">
                            <i class="fa-solid fa-list-ul text-amber-500"></i>
                            Classifications Directory
                            <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                                Total: <?php echo $total_types; ?>
                            </span>
                        </h2>

                        <div class="search-box-wrap">
                            <i class="fa-solid fa-search"></i>
                            <input type="text" id="liveSearchInput" class="search-box-input" placeholder="Search event types..." onkeyup="filterTypesTable()">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="custom-table" id="typesTable">
                            <thead>
                                <tr>
                                    <th>Event Type</th>
                                    <th>Theme Color</th>
                                    <th>Scheduled Events</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($event_types)): ?>
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-state">
                                                <i class="fa-solid fa-shapes"></i>
                                                <h4>No Event Types Registered Yet</h4>
                                                <p>Use the form on the left to create your first event category (e.g. Sports, Cultural, Academic).</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($event_types as $et): ?>
                                        <tr class="type-row">
                                            <td>
                                                <div style="font-weight: 800; color: #0f172a; font-size: 14px;">
                                                    <?php echo htmlspecialchars((string)($et->name ?? '')); ?>
                                                </div>
                                                <?php if (!empty($et->description)): ?>
                                                    <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                                        <?php echo htmlspecialchars(substr((string)($et->description ?? ''), 0, 50) . (strlen($et->description) > 50 ? '...' : '')); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="color-pill" style="background: <?php echo htmlspecialchars($et->color_code.'18'); ?>; color: <?php echo htmlspecialchars((string)($et->color_code ?? '')); ?>;">
                                                    <span style="width: 10px; height: 10px; border-radius: 50%; background: <?php echo htmlspecialchars((string)($et->color_code ?? '')); ?>; display: inline-block;"></span>
                                                    <?php echo htmlspecialchars((string)($et->color_code ?? '')); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?php echo site_url('institution/events_list?type_id='.$et->id); ?>" style="font-weight: 700; font-size: 12.5px; color: #2563eb; background: #eff6ff; padding: 4px 10px; border-radius: 6px; border: 1px solid #bfdbfe; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                                    <i class="fa-solid fa-calendar-days" style="font-size: 11px;"></i> <?php echo $event_counts[$et->id] ?? 0; ?> Events
                                                </a>
                                            </td>
                                            <td>
                                                <?php if ($et->status === 'active'): ?>
                                                    <span class="badge-status badge-active"><i class="fa-solid fa-circle-check"></i> Active</span>
                                                <?php else: ?>
                                                    <span class="badge-status badge-inactive">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <button class="action-btn btn-edit" title="Edit Event Type" onclick='editType(<?php echo json_encode($et, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form method="POST" action="<?php echo site_url('institution/events_types'); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this event type?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="type_id" value="<?php echo $et->id; ?>">
                                                    <button type="submit" class="action-btn btn-del" title="Delete Event Type">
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

        </main>
    </div>

    <script>
    function editType(et) {
        document.getElementById('typeAction').value = 'edit';
        document.getElementById('typeId').value = et.id;
        document.getElementById('typeName').value = et.name;
        document.getElementById('typeColor').value = et.color_code || '#f59e0b';
        document.getElementById('typeDesc').value = et.description || '';
        document.getElementById('typeStatus').value = et.status || 'active';
        
        document.getElementById('formTitle').innerHTML = '<i class="fa-solid fa-pen-to-square text-amber-500"></i> Edit Event Type';
        document.getElementById('btnSubmitType').innerHTML = '<i class="fa-solid fa-check"></i> Update Event Type';
        document.getElementById('btnCancelEdit').style.display = 'inline-block';

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetTypeForm() {
        document.getElementById('typeAction').value = 'create';
        document.getElementById('typeId').value = '';
        document.getElementById('typeName').value = '';
        document.getElementById('typeColor').value = '#f59e0b';
        document.getElementById('typeDesc').value = '';
        document.getElementById('typeStatus').value = 'active';
        
        document.getElementById('formTitle').innerHTML = '<i class="fa-solid fa-circle-plus text-amber-500"></i> Add Event Type';
        document.getElementById('btnSubmitType').innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Save Event Type';
        document.getElementById('btnCancelEdit').style.display = 'none';
    }

    // Live search filter on event types
    function filterTypesTable() {
        const query = document.getElementById('liveSearchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#typesTable tbody tr.type-row');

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
</body>
</html>
