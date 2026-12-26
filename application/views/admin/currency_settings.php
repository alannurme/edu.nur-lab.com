<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Currency Settings')); ?>
    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 60px;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 16px;
        }

        .main-wrapper {
            margin-left: var(--sidebar-width);
            margin-top: 60px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 60px);
            width: 100%;
            transition: all 0.3s ease;
        }

        .top-header {
            height: 60px;
            background: linear-gradient(90deg, #a5f3fc 0%, #e0f2fe 15%, #ffffff 40%, #ffffff 100%);
            border-bottom: 1px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 110;
        }

        .top-header-left { display: flex; align-items: center; gap: 16px; }
        .header-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .header-brand-badge { width: 38px; height: 38px; background: linear-gradient(135deg, #dc2626, #991b1b); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 20px; font-weight: 800; box-shadow: 0 3px 8px rgba(220, 38, 38, 0.3); }
        .header-brand-text { display: flex; flex-direction: column; }
        .header-brand-text .sub { font-size: 9px; font-weight: 800; color: #b91c1c; letter-spacing: 0.8px; text-transform: uppercase; }
        .header-brand-text .main { font-size: 19px; font-weight: 900; color: #991b1b; line-height: 1; font-family: 'Times New Roman', serif; letter-spacing: 0.5px; }
        .top-diamond-group { display: flex; align-items: center; gap: 10px; }
        .diamond-btn { width: 32px; height: 32px; background: #ffffff; border: 1px solid #cbd5e1; transform: rotate(45deg); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; box-shadow: 0 2px 5px rgba(0,0,0,0.04); text-decoration: none; }
        .diamond-btn i { transform: rotate(-45deg); font-size: 13px; color: #475569; }
        .diamond-btn:hover { border-color: #2563eb; background: #eff6ff; }
        .diamond-btn:hover i { color: #2563eb; }
        .header-search-bar { position: relative; margin-left: 10px; }
        .header-search-bar input { width: 220px; height: 32px; padding: 4px 30px 4px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 13px; outline: none; background: #ffffff; }
        .header-search-bar input:focus { border-color: #2563eb; box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1); }
        .header-search-bar i { position: absolute; right: 10px; top: 9px; font-size: 12px; color: #94a3b8; }
        /* Sidebar Navigation Component CSS */
        .sidebar-search { position: relative; margin-bottom: 16px; }
        .sidebar-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; }
        .sidebar-search input { width: 100%; padding: 8px 12px 8px 34px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; outline: none; color: #1e293b; }

        .menu-list { list-style: none; flex: 1; overflow-y: auto; }
        .menu-item { margin-bottom: 2px; }
        .menu-link { display: flex; align-items: center; justify-content: space-between; padding: 10px 12px; color: #475569; text-decoration: none; font-size: 14px; font-weight: 600; border-radius: 8px; transition: all 0.15s; }
        .menu-link:hover, .menu-item.active .menu-link { background: #f1f5f9; color: #0f172a; }
        .menu-link-left { display: flex; align-items: center; gap: 10px; }
        .menu-link-left i { font-size: 15px; width: 18px; color: #64748b; }
        .menu-item.active .menu-link-left i { color: #0f172a; }

        .submenu { list-style: none; padding-left: 36px; display: none; margin-top: 4px; margin-bottom: 6px; }
        .menu-item.open .submenu { display: block; }
        .submenu-link { display: block; padding: 8px 12px; color: #64748b; font-size: 13px; font-weight: 600; text-decoration: none; border-radius: 6px; transition: all 0.15s; }
        .submenu-link:hover, .submenu-link.active { color: #2563eb; background: #eff6ff; }

        .sidebar-user { display: flex; align-items: center; justify-content: space-between; padding: 8px 10px; border-radius: 10px; background: #f8fafc; border: 1px solid #e2e8f0; position: relative; cursor: pointer; }
        .sidebar-user:hover { background: #f1f5f9; }
        .user-left { display: flex; align-items: center; gap: 10px; }
        .user-left img { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; }
        .user-left-info h5 { font-size: 13px; font-weight: 700; color: #0f172a; }
        .user-left-info p { font-size: 11px; color: #64748b; }

        .user-popup-menu { position: absolute; bottom: 54px; left: 0; right: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); padding: 8px; display: none; z-index: 200; }
        .user-popup-menu.show { display: block; }
        .popup-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; color: #334155; font-size: 13px; font-weight: 600; text-decoration: none; border-radius: 8px; transition: background 0.15s; }
        .popup-item:hover { background: #f1f5f9; color: #0f172a; }
        .popup-item.logout { color: #dc2626; }
        .popup-item.logout:hover { background: #fef2f2; }
        .popup-divider { height: 1px; background: #e2e8f0; margin: 6px 0; }

        .content-container {
            padding: 32px;
            flex: 1;
            width: 100%;
            box-sizing: border-box;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-title h2 {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
        }

        .page-title p {
            font-size: 14px;
            color: #64748b;
        }

        .btn-add {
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

        .btn-add:hover {
            background-color: #1d4ed8;
        }

        .table-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            overflow: hidden;
            width: 100%;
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
            min-width: 700px;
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

        .badge-default {
            background-color: #dbeafe;
            color: #1e40af;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-active {
            background-color: #dcfce7;
            color: #15803d;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-inactive {
            background-color: #f1f5f9;
            color: #64748b;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .action-btns {
            display: flex;
            align-items: center;
            gap: 8px;
        }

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
        }

        .btn-action:hover {
            border-color: #2563eb;
            color: #2563eb;
            background: #eff6ff;
        }

        .btn-action.delete {
            color: #dc2626;
            border-color: #fca5a5;
        }

        .btn-action.delete:hover {
            background: #fef2f2;
            border-color: #dc2626;
        }

        /* Modal Popup */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 300;
            padding: 16px;
            box-sizing: border-box;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            background: #ffffff;
            width: 100%;
            max-width: 500px;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            box-sizing: border-box;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
        }

        .close-modal {
            font-size: 18px;
            color: #94a3b8;
            cursor: pointer;
            border: none;
            background: none;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            box-sizing: border-box;
        }

        .form-group input:focus, .form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 768px) {
            .main-wrapper {
                margin-left: 0 !important;
            }
            .content-container {
                padding: 16px !important;
            }
            .page-header {
                flex-direction: column !alignment: flex-start;
                align-items: flex-start !important;
            }
            .page-header > div:last-child {
                width: 100% !important;
                flex-direction: column !important;
            }
            .page-header form, .page-header button.btn-add {
                width: 100% !important;
            }
            .btn-add {
                justify-content: center !important;
                width: 100% !important;
            }
            .form-row {
                grid-template-columns: 1fr !important;
                gap: 12px !important;
            }
            .modal-box {
                padding: 16px !important;
            }
        }

        .admin-footer {
            padding: 20px 32px;
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
            color: #64748b;
            text-align: center;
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
                <div class="page-title">
                    <h2>Currency Settings</h2>
                    <p>Manage system currencies, symbols, exchange rates & set default currency</p>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <form method="POST" action="<?php echo site_url('admin/currency_settings'); ?>" style="display: inline;">
                        <input type="hidden" name="action" value="seed_world_currencies">
                        <button type="submit" class="btn-add" style="background-color: #6366f1;" title="Import all major world currencies automatically">
                            <i class="fa-solid fa-earth-americas"></i> Import All World Currencies
                        </button>
                    </form>
                    <form method="POST" action="<?php echo site_url('admin/currency_settings'); ?>" style="display: inline;">
                        <input type="hidden" name="action" value="auto_update_rates">
                        <button type="submit" class="btn-add" style="background-color: #059669;" title="Fetch live exchange rates from Open Exchange Rate API">
                            <i class="fa-solid fa-arrows-rotate"></i> Auto Update Live Rates
                        </button>
                    </form>
                    <button class="btn-add" id="openAddModalBtn">
                        <i class="fa-solid fa-plus"></i> Add New Currency
                    </button>
                </div>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Currency Name</th>
                            <th>Code</th>
                            <th>Symbol</th>
                            <th>Position</th>
                            <th>Exchange Rate (1 Base)</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($currencies)): ?>
                            <?php foreach($currencies as $curr): ?>
                                <tr>
                                    <td style="font-weight: 700; color: #0f172a;">
                                        <?php echo htmlspecialchars((string)($curr->name ?? '')); ?>
                                        <?php if($curr->is_default): ?>
                                            <span class="badge-default"><i class="fa-solid fa-star"></i> Default</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span style="font-family: monospace; font-weight: 700; background: #f1f5f9; padding: 4px 8px; border-radius: 6px;"><?php echo htmlspecialchars((string)($curr->code ?? '')); ?></span></td>
                                    <td style="font-size: 16px; font-weight: 800; color: #2563eb;"><?php echo htmlspecialchars((string)($curr->symbol ?? '')); ?></td>
                                    <td style="text-transform: capitalize; color: #64748b;"><?php echo htmlspecialchars((string)($curr->symbol_position ?? '')); ?></td>
                                    <td style="font-weight: 600;"><?php echo number_format(floatval($curr->exchange_rate ?? 0), 4); ?></td>
                                    <td>
                                        <span class="<?php echo ($curr->status === 'active') ? 'badge-active' : 'badge-inactive'; ?>">
                                            <?php echo ucfirst((string)($curr->status ?? '')); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <?php if(!$curr->is_default): ?>
                                                <form method="POST" action="<?php echo site_url('admin/currency_settings'); ?>" style="display: inline;">
                                                    <input type="hidden" name="action" value="set_default">
                                                    <input type="hidden" name="id" value="<?php echo $curr->id; ?>">
                                                    <button type="submit" class="btn-action" title="Make System Default">Set Default</button>
                                                </form>
                                            <?php endif; ?>

                                            <button type="button" class="btn-action edit-btn" 
                                                data-id="<?php echo $curr->id; ?>"
                                                data-name="<?php echo htmlspecialchars((string)($curr->name ?? '')); ?>"
                                                data-code="<?php echo htmlspecialchars((string)($curr->code ?? '')); ?>"
                                                data-symbol="<?php echo htmlspecialchars((string)($curr->symbol ?? '')); ?>"
                                                data-position="<?php echo htmlspecialchars((string)($curr->symbol_position ?? '')); ?>"
                                                data-rate="<?php echo $curr->exchange_rate; ?>"
                                                data-status="<?php echo $curr->status; ?>">
                                                Edit
                                            </button>

                                            <?php if(!$curr->is_default): ?>
                                                <form method="POST" action="<?php echo site_url('admin/currency_settings'); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this currency?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $curr->id; ?>">
                                                    <button type="submit" class="btn-action delete">Delete</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; color: #94a3b8; padding: 24px;">No currencies found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </main>

        <footer class="admin-footer">
            &copy; <?php echo date('Y'); ?> Edu Nur-Lab Administration Panel. All rights reserved.
        </footer>
    </div>

    <!-- Modal for Adding / Editing Currency -->
    <div class="modal-overlay" id="currencyModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalTitle">Add New Currency</h3>
                <button class="close-modal" id="closeModalBtn">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('admin/currency_settings'); ?>" id="currencyForm">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="currencyId" value="">

                <div class="form-group" style="background: #f8fafc; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 16px;">
                    <label style="color: #2563eb; font-weight: 700; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-magic-wand-sparkles"></i> Quick Select World Currency
                    </label>
                    <select id="presetCurrencySelect" onchange="applyCurrencyPreset(this)" style="font-weight: 600;">
                        <option value="">-- Choose World Currency Preset --</option>
                        <option value="BDT|Bangladeshi Taka|৳|left|110.00">🇧🇩 Bangladeshi Taka (BDT - ৳)</option>
                        <option value="USD|US Dollar|$|left|1.00">🇺🇸 US Dollar (USD - $)</option>
                        <option value="EUR|Euro|€|left|0.92">🇪🇺 Euro (EUR - €)</option>
                        <option value="GBP|British Pound|£|left|0.79">🇬🇧 British Pound (GBP - £)</option>
                        <option value="INR|Indian Rupee|₹|left|83.30">🇮🇳 Indian Rupee (INR - ₹)</option>
                        <option value="SAR|Saudi Riyal|﷼|right|3.75">🇸🇦 Saudi Riyal (SAR - ﷼)</option>
                        <option value="AED|UAE Dirham|د.إ|right|3.67">🇦🇪 UAE Dirham (AED - د.إ)</option>

                        <option value="CAD|Canadian Dollar|$|left|1.36">🇨🇦 Canadian Dollar (CAD - $)</option>
                        <option value="AUD|Australian Dollar|$|left|1.52">🇦🇺 Australian Dollar (AUD - $)</option>
                        <option value="JPY|Japanese Yen|¥|left|155.00">🇯🇵 Japanese Yen (JPY - ¥)</option>
                        <option value="CNY|Chinese Yuan|¥|left|7.23">🇨🇳 Chinese Yuan (CNY - ¥)</option>
                        <option value="MYR|Malaysian Ringgit|RM|left|4.72">🇲🇾 Malaysian Ringgit (MYR - RM)</option>
                        <option value="SGD|Singapore Dollar|$|left|1.35">🇸🇬 Singapore Dollar (SGD - $)</option>
                        <option value="KWD|Kuwaiti Dinar|د.ك|right|0.31">🇰🇼 Kuwaiti Dinar (KWD - د.ك)</option>
                        <option value="QAR|Qatari Riyal|r.q|right|3.64">🇶🇦 Qatari Riyal (QAR - r.q)</option>
                        <option value="OMR|Omani Rial|r.o|right|0.38">🇴🇲 Omani Rial (OMR - r.o)</option>
                        <option value="BHD|Bahraini Dinar|d.b|right|0.37">🇧🇭 Bahraini Dinar (BHD - d.b)</option>
                        <option value="THB|Thai Baht|฿|left|36.80">🇹🇭 Thai Baht (THB - ฿)</option>
                        <option value="RUB|Russian Ruble|₽|right|91.50">🇷🇺 Russian Ruble (RUB - ₽)</option>
                        <option value="TRY|Turkish Lira|₺|left|32.20">🇹🇷 Turkish Lira (TRY - ₺)</option>
                        <option value="CHF|Swiss Franc|CHF|left|0.91">🇨🇭 Swiss Franc (CHF)</option>
                        <option value="PKR|Pakistani Rupee|Rs|left|278.00">🇵🇰 Pakistani Rupee (PKR - Rs)</option>
                        <option value="LKR|Sri Lankan Rupee|Rs|left|300.00">🇱🇰 Sri Lankan Rupee (LKR - Rs)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Currency Name</label>
                    <input type="text" name="name" id="currName" placeholder="e.g. US Dollar" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Code</label>
                        <input type="text" name="code" id="currCode" placeholder="USD" required style="text-transform: uppercase;">
                    </div>
                    <div class="form-group">
                        <label>Symbol</label>
                        <input type="text" name="symbol" id="currSymbol" placeholder="$" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Symbol Position</label>
                        <select name="symbol_position" id="currPosition">
                            <option value="left">Left ($100)</option>
                            <option value="right">Right (100$)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Exchange Rate (1 Base)</label>
                        <input type="number" step="0.0001" name="exchange_rate" id="currRate" value="1.0000" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="currStatus">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <button type="submit" class="btn-add" style="width: 100%; justify-content: center; margin-top: 10px;">
                    Save Currency
                </button>
            </form>
        </div>
    </div>

    <script>
        function applyCurrencyPreset(selectEl) {
            const val = selectEl.value;
            if (!val) return;
            const parts = val.split('|');
            if (parts.length >= 5) {
                document.getElementById('currCode').value = parts[0];
                document.getElementById('currName').value = parts[1];
                document.getElementById('currSymbol').value = parts[2];
                document.getElementById('currPosition').value = parts[3];
                document.getElementById('currRate').value = parts[4];
            }
        }

        const currencyModal = document.getElementById('currencyModal');
        const openAddModalBtn = document.getElementById('openAddModalBtn');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const modalTitle = document.getElementById('modalTitle');
        const formAction = document.getElementById('formAction');
        const currencyId = document.getElementById('currencyId');
        const currName = document.getElementById('currName');
        const currCode = document.getElementById('currCode');
        const currSymbol = document.getElementById('currSymbol');
        const currPosition = document.getElementById('currPosition');
        const currRate = document.getElementById('currRate');
        const currStatus = document.getElementById('currStatus');

        openAddModalBtn.addEventListener('click', function() {
            modalTitle.textContent = 'Add New Currency';
            formAction.value = 'add';
            currencyId.value = '';
            currName.value = '';
            currCode.value = '';
            currSymbol.value = '';
            currPosition.value = 'left';
            currRate.value = '1.0000';
            currStatus.value = 'active';
            const presetSelect = document.getElementById('presetCurrencySelect');
            if (presetSelect) presetSelect.value = '';
            currencyModal.classList.add('show');
        });

        closeModalBtn.addEventListener('click', function() {
            currencyModal.classList.remove('show');
        });

        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                modalTitle.textContent = 'Edit Currency';
                formAction.value = 'edit';
                currencyId.value = this.dataset.id;
                currName.value = this.dataset.name;
                currCode.value = this.dataset.code;
                currSymbol.value = this.dataset.symbol;
                currPosition.value = this.dataset.position;
                currRate.value = this.dataset.rate;
                currStatus.value = this.dataset.status;
                currencyModal.classList.add('show');
            });
        });
    </script>
</body>
</html>
