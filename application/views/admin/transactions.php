<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Transactions History')); ?>
    <style>
        .content-body {
            padding: 32px;
            flex: 1;
        }

        .table-card {
            background-color: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .table-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-header h3 {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }

        table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background-color: #f8fafc;
            padding: 14px 24px;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 16px 24px;
            font-size: 14px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        tr:hover td {
            background-color: #f8fafc;
        }

        .badge-success {
            background-color: #dcfce7;
            color: #15803d;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-pending {
            background-color: #fef3c7;
            color: #b45309;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .admin-footer {
            padding: 20px 32px;
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
            color: #64748b;
        }

        @media (max-width: 768px) {
            .content-body { padding: 18px !important; }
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

        <main class="content-body">
            <div class="table-card">
                <div class="table-header">
                    <h3>Recent Transactions</h3>
                </div>
                <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <table>
                        <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Subscriber</th>
                                <th>Gateway</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($transactions)): ?>
                                <?php foreach($transactions as $trx): ?>
                                    <tr>
                                        <td style="font-weight: 700; color: #2563eb;"><?php echo htmlspecialchars((string)($trx->trx_id ?? '')); ?></td>
                                        <td><?php echo htmlspecialchars((string)($trx->subscriber_name ?? '')); ?></td>
                                        <td><?php echo htmlspecialchars((string)($trx->gateway_name ?? '')); ?></td>
                                        <td style="font-weight: 700;">৳ <?php echo number_format(floatval($trx->amount ?? 0), 2); ?></td>
                                        <td>
                                            <span class="<?php echo ($trx->status === 'completed') ? 'badge-success' : 'badge-pending'; ?>">
                                                <?php echo ucfirst((string)($trx->status ?? '')); ?>
                                            </span>
                                        </td>
                                        <td style="color: #64748b; font-size: 13px;"><?php echo date('Y-m-d H:i', strtotime($trx->trx_date)); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align: center; padding: 20px; color: #94a3b8;">No transaction logs found in database.</td></tr>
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

    <script>
        const fullscreenBtn = document.getElementById('fullscreenBtn');
        if (fullscreenBtn) {
            fullscreenBtn.addEventListener('click', function() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen();
                } else {
                    if (document.exitFullscreen) {
                        document.exitFullscreen();
                    }
                }
            });
        }
    </script>
</body>
</html>
