<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'SMS Dispatch History')); ?>
    <style>
        .content-container { padding: 30px; flex: 1; }
        
        .history-header-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 16px;
            padding: 24px 30px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            flex-wrap: wrap;
            gap: 16px;
        }
        .header-info { display: flex; align-items: center; gap: 16px; }
        .header-icon {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
        }
        .header-text h2 { font-size: 20px; font-weight: 800; margin: 0 0 4px 0; color: #fff; }
        .header-text p { font-size: 13px; color: #94a3b8; margin: 0; }

        .btn-refresh {
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-refresh:hover { background: #f8fafc; }

        /* KPI summary */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .kpi-val { font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.2; }
        .kpi-lbl { font-size: 12px; font-weight: 600; color: #64748b; margin-top: 3px; }

        .table-card { background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
        .table-toolbar {
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border-bottom: 1px solid #f1f5f9;
            flex-wrap: wrap;
        }
        .search-box {
            position: relative;
            min-width: 280px;
            flex: 1;
            max-width: 420px;
        }
        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }
        .search-box input {
            width: 100%;
            padding: 9px 12px 9px 36px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            outline: none;
            box-sizing: border-box;
        }
        .search-box input:focus { border-color: #2563eb; }

        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background-color: #f8fafc; padding: 13px 18px; font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.3px; border-bottom: 1px solid #e2e8f0; }
        td { padding: 14px 18px; font-size: 13.5px; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tbody tr:hover { background-color: #fafbfc; }

        .badge-delivered { background: #dcfce7; color: #15803d; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; }
        .badge-failed { background: #fef2f2; color: #b91c1c; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; }
        .badge-sent { background: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; }
        .badge-queued { background: #fef3c7; color: #b45309; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; }

        .admin-footer { padding: 20px 32px; background: #ffffff; border-top: 1px solid #e2e8f0; text-align: center; font-size: 13px; color: #64748b; }

        @media (max-width: 768px) {
            .content-container { padding: 16px !important; }
            .history-header-banner { padding: 18px 20px !important; }
            .search-box { min-width: 100%; }
        }
    </style>
</head>
<body>
    <?php $this->load->view('admin/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('admin/includes/header'); ?>
        <main class="content-container">

            <div class="history-header-banner">
                <div class="header-info">
                    <div class="header-icon">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div class="header-text">
                        <h2>Global SMS Dispatch History</h2>
                        <p>Real-time gateway logs of all outgoing SMS sent from Super Admin console and Institution communication modules.</p>
                    </div>
                </div>
                <div>
                    <a href="<?php echo site_url('admin/sms_history'); ?>" class="btn-refresh">
                        <i class="fa-solid fa-arrows-rotate"></i> Refresh Logs
                    </a>
                </div>
            </div>

            <!-- KPI Cards -->
            <?php 
                $total_msgs = count($history);
                $delivered_cnt = 0;
                $failed_cnt = 0;
                foreach ($history as $h) {
                    if (in_array(strtolower((string)($h->status ?? '')), array('delivered', 'sent'))) $delivered_cnt++;
                    if (strtolower((string)($h->status ?? '')) === 'failed') $failed_cnt++;
                }
            ?>
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-icon" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>
                    <div>
                        <div class="kpi-val"><?php echo number_format($total_msgs); ?></div>
                        <div class="kpi-lbl">Total Outgoing Dispatches</div>
                    </div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="kpi-val"><?php echo number_format($delivered_cnt); ?></div>
                        <div class="kpi-lbl">Successfully Delivered</div>
                    </div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon" style="background: #fef2f2; color: #dc2626;">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                    <div>
                        <div class="kpi-val"><?php echo number_format($failed_cnt); ?></div>
                        <div class="kpi-lbl">Failed Dispatches</div>
                    </div>
                </div>
            </div>

            <div class="table-card">
                <div class="table-toolbar">
                    <div style="font-weight: 800; font-size: 15px; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-list-ul" style="color: #2563eb;"></i> Dispatched SMS Records
                    </div>
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="smsSearchInput" placeholder="Search by recipient number, message, gateway..." onkeyup="filterHistoryTable()">
                    </div>
                </div>

                <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <table id="historyTable" style="min-width: 750px;">
                        <thead>
                            <tr>
                                <th>Recipient Number</th>
                                <th>Message Payload</th>
                                <th>Gateway Server</th>
                                <th>API Response / ID</th>
                                <th>Delivery Status</th>
                                <th>Dispatched At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($history)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 48px; color: #94a3b8;">
                                        <i class="fa-solid fa-comment-slash" style="font-size: 36px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                                        No SMS dispatches found in history yet.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($history as $hist): ?>
                                    <tr class="history-item-row">
                                        <td>
                                            <div style="font-weight: 700; color: #0f172a; font-family: monospace; font-size: 13.5px;">
                                                <?php echo htmlspecialchars((string)($hist->phone_number ?? '')); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="max-width: 360px; word-break: break-word; font-size: 13px; color: #334155; line-height: 1.4;">
                                                <?php echo htmlspecialchars((string)($hist->message ?? '')); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 600; color: #2563eb; font-size: 12.5px; display: flex; align-items: center; gap: 6px;">
                                                <i class="fa-solid fa-tower-broadcast" style="font-size: 11px;"></i>
                                                <?php echo htmlspecialchars((string)($hist->gateway_name ?? '')); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <code style="background: #f1f5f9; color: #475569; padding: 3px 8px; border-radius: 6px; font-size: 12px; border: 1px solid #e2e8f0; font-family: monospace;">
                                                <?php echo htmlspecialchars((string)($hist->response_code ?? '')); ?>
                                            </code>
                                        </td>
                                        <td>
                                            <?php 
                                                $st = strtolower((string)($hist->status ?? ''));
                                                $badgeClass = ($st === 'failed') ? 'badge-failed' : (($st === 'queued') ? 'badge-queued' : 'badge-delivered');
                                                $iconClass = ($st === 'failed') ? 'fa-circle-xmark' : (($st === 'queued') ? 'fa-clock' : 'fa-circle-check');
                                            ?>
                                            <span class="<?php echo $badgeClass; ?>">
                                                <i class="fa-solid <?php echo $iconClass; ?>"></i> <?php echo ucfirst((string)($hist->status ?? '')); ?>
                                            </span>
                                        </td>
                                        <td style="font-size: 12.5px; color: #64748b; white-space: nowrap;">
                                            <div><?php echo date('d M Y', strtotime($hist->sent_at)); ?></div>
                                            <div style="font-size: 11px; color: #94a3b8;"><?php echo date('h:i:s A', strtotime($hist->sent_at)); ?></div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <footer class="admin-footer">&copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.</footer>
    </div>

    <script>
    function filterHistoryTable() {
        const query = document.getElementById('smsSearchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#historyTable tbody tr.history-item-row');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    }
    </script>
</body>
</html>
