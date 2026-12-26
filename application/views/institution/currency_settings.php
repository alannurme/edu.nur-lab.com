<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Currency Settings', 'institution' => $institution)); ?>
    <style>
        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 960px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }
        }

        .card-panel {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 26px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
        }

        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            transition: all 0.15s ease;
        }

        .form-group input:focus, 
        .form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .btn-primary {
            padding: 12px 24px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
        }

        .btn-primary:hover {
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
            transform: translateY(-1px);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background-color: #f8fafc;
            padding: 12px 16px;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 14px 16px;
            font-size: 13.5px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        tr:hover td {
            background-color: #f8fafc;
        }

        .badge-current {
            background-color: #dbeafe;
            color: #1e40af;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-select-curr {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #0f172a;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-select-curr:hover {
            background: #eff6ff;
            border-color: #93c5fd;
            color: #2563eb;
        }
    </style>
</head>
<body>

    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Institution Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <main class="content-container">

            <?php if(!empty($success)): ?>
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <?php if(!empty($error)): ?>
                <div class="alert-danger">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">School Currency Settings</h2>
                    <p style="font-size: 13.5px; color: #64748b; margin-top: 2px;">Manage default currency and billing symbol used across student fee invoices and payment gateways.</p>
                </div>
                <div>
                    <span style="font-size: 12px; font-weight: 700; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; padding: 6px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-school"></i> <?php echo htmlspecialchars((string)($main_inst->school_name ?? '')); ?>
                    </span>
                </div>
            </div>

            <?php 
                $school_curr_code = !empty($main_inst->currency_code) ? $main_inst->currency_code : 'BDT';
                $school_curr_symbol = !empty($main_inst->currency_symbol) ? $main_inst->currency_symbol : '৳';
            ?>

            <div class="settings-grid">
                <!-- Left: Active Currency Summary & Quick Selector -->
                <div class="card-panel">
                    <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 18px; color: #0f172a;">
                        <i class="fa-solid fa-wallet" style="color: #2563eb; margin-right: 8px;"></i> Active School Currency
                    </h3>

                    <div style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border: 1.5px solid #93c5fd; border-radius: 14px; padding: 20px; text-align: center; margin-bottom: 22px;">
                        <div style="font-size: 36px; font-weight: 900; color: #1e3a8a; line-height: 1;">
                            <?php echo htmlspecialchars($school_curr_symbol); ?>
                        </div>
                        <div style="font-size: 18px; font-weight: 800; color: #0f172a; margin-top: 6px;">
                            <?php echo htmlspecialchars($school_curr_code); ?>
                        </div>
                        <span style="display: inline-block; margin-top: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; background: #2563eb; color: #fff; padding: 2px 10px; border-radius: 12px;">
                            Current Active
                        </span>
                    </div>

                    <form method="POST" action="<?php echo site_url('institution/currency_settings'); ?>">
                        <input type="hidden" name="action" value="set_school_default">

                        <div class="form-group">
                            <label>Switch Primary Currency</label>
                            <select name="currency_code" style="font-weight: 700;">
                                <?php foreach($currencies as $c): ?>
                                    <option value="<?php echo htmlspecialchars((string)($c->code ?? '')); ?>" <?php echo ($school_curr_code === $c->code) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($c->name ?? '')); ?> (<?php echo htmlspecialchars((string)($c->symbol ?? '')); ?> - <?php echo htmlspecialchars((string)($c->code ?? '')); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div style="font-size: 12px; color: #64748b; margin-top: 6px;">
                                This currency will apply to all fee receipts, invoices, and branches.
                            </div>
                        </div>

                        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                            <i class="fa-solid fa-check"></i> Apply Primary Currency
                        </button>
                    </form>
                </div>

                <!-- Right: Currency List Table -->
                <div class="card-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">
                            <i class="fa-solid fa-coins" style="color: #f59e0b; margin-right: 8px;"></i> Available Currencies
                        </h3>
                    </div>

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Currency Name</th>
                                    <th>Code</th>
                                    <th>Symbol</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($currencies as $c): 
                                    $is_school_active = ($c->code === $school_curr_code);
                                ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars((string)($c->name ?? '')); ?></strong>
                                        </td>
                                        <td>
                                            <span style="font-weight: 700; color: #475569;"><?php echo htmlspecialchars((string)($c->code ?? '')); ?></span>
                                        </td>
                                        <td>
                                            <span style="font-size: 16px; font-weight: 800; color: #2563eb;"><?php echo htmlspecialchars((string)($c->symbol ?? '')); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($is_school_active): ?>
                                                <span class="badge-current"><i class="fa-solid fa-circle-check"></i> School Active</span>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-size: 12px; font-weight: 600;">Available</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <?php if (!$is_school_active): ?>
                                                <form method="POST" action="<?php echo site_url('institution/currency_settings'); ?>" style="display: inline;">
                                                    <input type="hidden" name="action" value="set_school_default">
                                                    <input type="hidden" name="currency_code" value="<?php echo htmlspecialchars((string)($c->code ?? '')); ?>">
                                                    <button type="submit" class="btn-select-curr">
                                                        Set as School Default
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span style="font-size: 12px; font-weight: 800; color: #059669;">
                                                    <i class="fa-solid fa-check-double"></i> Selected
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>

        <footer class="admin-footer">
            &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars((string)($institution->school_name ?? '')); ?>. All rights reserved.
        </footer>
    </div>

</body>
</html>
