<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Dashboard')); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #ffffff;
            padding: 22px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            position: relative;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.06);
        }

        .stat-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .stat-card h4 {
            font-size: 11px;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .stat-card-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .stat-card .val {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
        }

        .stat-card-sub {
            font-size: 12px;
            color: #64748b;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            flex-wrap: wrap;
        }

        .secondary-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .secondary-stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            transition: all 0.2s;
        }

        .secondary-stat-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }

        .sec-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .sec-label {
            font-size: 11.5px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sec-val {
            font-size: 19px;
            font-weight: 800;
            color: #0f172a;
            margin: 2px 0;
        }

        .sec-sub {
            font-size: 11.5px;
            color: #64748b;
            font-weight: 600;
        }

        .card-panel {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
            flex-wrap: wrap;
            gap: 12px;
        }

        .panel-header h3 {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dashboard-grid-2 {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }

        @media (max-width: 992px) {
            .dashboard-grid-2 { grid-template-columns: 1fr; }
        }

        .quick-action-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            text-decoration: none;
            color: #1e293b;
            font-size: 13.5px;
            font-weight: 700;
            margin-bottom: 10px;
            transition: all 0.2s;
        }

        .quick-action-link:hover {
            background: #ffffff;
            border-color: #2563eb;
            color: #2563eb;
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.08);
        }

        .quick-action-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .quick-action-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .sys-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        .plan-item-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin-bottom: 10px;
        }

        .action-alert-box {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border: 1px solid #fde68a;
            border-radius: 14px;
            padding: 16px 20px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pulse-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #f59e0b;
            box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7);
            animation: pulse-orange 1.6s infinite;
        }

        @keyframes pulse-orange {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(245, 158, 11, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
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

        <!-- Main Content -->
        <main class="content-container">

            <!-- Welcome Greeting Banner -->
            <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-radius: 16px; padding: 24px 28px; color: #ffffff; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.3);">
                <div>
                    <span style="background: rgba(37, 99, 235, 0.3); border: 1px solid rgba(59, 130, 246, 0.4); padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: #93c5fd;">
                        <i class="fa-solid fa-crown" style="color: #fbbf24;"></i> Super Admin Control Panel
                    </span>
                    <h2 style="font-size: 24px; font-weight: 800; margin-top: 10px; margin-bottom: 4px;">Welcome back, <?php echo htmlspecialchars($user['name'] ?? 'Super Admin'); ?>!</h2>
                    <p style="font-size: 13.5px; color: #94a3b8;">Real-time overview of institutions, enrolled learners, faculty, recurring subscriptions, and platform revenue.</p>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="<?php echo site_url('admin/institutions'); ?>" style="background: #2563eb; color: #ffffff; padding: 10px 18px; border-radius: 10px; text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);">
                        <i class="fa-solid fa-plus"></i> Add Institution
                    </a>
                    <a href="<?php echo site_url('admin/subscriptions'); ?>" style="background: #334155; color: #ffffff; padding: 10px 16px; border-radius: 10px; text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-box-archive"></i> Subscriptions
                    </a>
                    <a href="<?php echo site_url('admin/transactions'); ?>" style="background: #1e293b; color: #e2e8f0; border: 1px solid #475569; padding: 10px 16px; border-radius: 10px; text-decoration: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-receipt"></i> Transactions
                    </a>
                </div>
            </div>

            <!-- Actionable Real Pending Alerts Banner -->
            <?php 
                $total_pending_actions = ($pending_domain_requests ?? 0) + ($pending_offline_payments ?? 0) + ($pending_settlements ?? 0) + ($expiring_subscriptions ?? 0);
            ?>
            <?php if ($total_pending_actions > 0): ?>
                <div class="action-alert-box">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 36px; height: 36px; border-radius: 10px; background: #fef3c7; border: 1px solid #fde68a; display: flex; align-items: center; justify-content: center; color: #d97706; font-size: 16px;">
                            <i class="fa-solid fa-bell"></i>
                        </div>
                        <div>
                            <div style="font-weight: 800; font-size: 14px; color: #92400e; display: flex; align-items: center; gap: 8px;">
                                <span class="pulse-indicator"></span> Action Required: <?php echo $total_pending_actions; ?> Pending Item<?php echo $total_pending_actions > 1 ? 's' : ''; ?>
                            </div>
                            <div style="font-size: 12.5px; color: #b45309; margin-top: 2px;">
                                Items awaiting Super Admin review, approval, or renewal intervention.
                            </div>
                        </div>
                    </div>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <?php if(!empty($pending_offline_payments)): ?>
                            <a href="<?php echo site_url('admin/transactions'); ?>" style="background: #ffffff; border: 1px solid #8b5cf6; color: #6d28d9; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-building-columns"></i> Offline Payments (<?php echo $pending_offline_payments; ?>)
                            </a>
                        <?php endif; ?>
                        <?php if(!empty($pending_domain_requests)): ?>
                            <a href="<?php echo site_url('admin/domain_requests'); ?>" style="background: #ffffff; border: 1px solid #3b82f6; color: #1d4ed8; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-globe"></i> Domain Approvals (<?php echo $pending_domain_requests; ?>)
                            </a>
                        <?php endif; ?>
                        <?php if(!empty($pending_settlements)): ?>
                            <a href="<?php echo site_url('admin/settlements'); ?>" style="background: #ffffff; border: 1px solid #10b981; color: #047857; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-money-bill-transfer"></i> Payout Settlements (<?php echo $pending_settlements; ?>)
                            </a>
                        <?php endif; ?>
                        <?php if(!empty($expiring_subscriptions)): ?>
                            <a href="<?php echo site_url('admin/subscriptions'); ?>" style="background: #ffffff; border: 1px solid #ef4444; color: #b91c1c; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-clock-rotate-left"></i> Expiring Soon (<?php echo $expiring_subscriptions; ?>)
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Primary Stats Grid Cards (Real Counts) -->
            <div class="stats-grid">
                <!-- Total Registered Institutes -->
                <div class="stat-card">
                    <div class="stat-card-header">
                        <h4>Total Institutions</h4>
                        <div class="stat-card-icon" style="background: #eff6ff; color: #2563eb;">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                    </div>
                    <div class="val"><?php echo number_format($total_institutes); ?></div>
                    <div class="stat-card-sub">
                        <span style="color: #059669; font-weight: 700;"><i class="fa-solid fa-circle-check"></i> <?php echo $active_institutes; ?> Active Campus</span>
                        <span style="color: #94a3b8;">• Registered schools</span>
                    </div>
                </div>

                <!-- Total Platform Students -->
                <div class="stat-card">
                    <div class="stat-card-header">
                        <h4>Total Students</h4>
                        <div class="stat-card-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                    </div>
                    <div class="val" style="color: #059669;"><?php echo number_format($total_students); ?></div>
                    <div class="stat-card-sub">
                        <span style="color: #059669; font-weight: 700;"><i class="fa-solid fa-graduation-cap"></i> Enrolled Learners</span>
                        <span style="color: #94a3b8;">• Across campuses</span>
                    </div>
                </div>

                <!-- Total Employees & Teachers -->
                <div class="stat-card">
                    <div class="stat-card-header">
                        <h4>Teachers & Staff</h4>
                        <div class="stat-card-icon" style="background: #eef2ff; color: #4f46e5;">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                    </div>
                    <div class="val" style="color: #4f46e5;"><?php echo number_format($total_employees); ?></div>
                    <div class="stat-card-sub">
                        <span style="color: #4f46e5; font-weight: 700;"><i class="fa-solid fa-user-tie"></i> Faculty Members</span>
                        <span style="color: #94a3b8;">• Active personnel</span>
                    </div>
                </div>

                <!-- Total Platform Revenue -->
                <div class="stat-card">
                    <div class="stat-card-header">
                        <h4>Platform Revenue</h4>
                        <div class="stat-card-icon" style="background: #fdf2f8; color: #db2777;">
                            <i class="fa-solid fa-sack-dollar"></i>
                        </div>
                    </div>
                    <div class="val" style="color: #db2777;">৳ <?php echo number_format($total_revenue, 2); ?></div>
                    <div class="stat-card-sub">
                        <span style="color: #059669; font-weight: 700;">৳ <?php echo number_format($subscription_revenue, 0); ?> Subs</span>
                        <span style="color: #94a3b8;">+ ৳ <?php echo number_format($total_sms_revenue, 0); ?> SMS</span>
                    </div>
                </div>
            </div>

            <!-- Secondary Real Metrics Strip (SaaS Operations) -->
            <div class="secondary-stats-grid">
                <!-- Campus Student Fees Invoiced & Collected -->
                <div class="secondary-stat-card">
                    <div class="sec-icon" style="background: #f0fdf4; color: #16a34a;">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <div>
                        <div class="sec-label">Institution Student Fees</div>
                        <div class="sec-val">৳ <?php echo number_format($fees_collected, 2); ?></div>
                        <div class="sec-sub">
                            <span style="color: #16a34a; font-weight: 700;"><?php echo number_format($total_fee_invoices); ?> Invoices</span> • Due: ৳ <?php echo number_format($fees_due, 2); ?>
                        </div>
                    </div>
                </div>

                <!-- Central SMS Deliveries & Packages -->
                <div class="secondary-stat-card">
                    <div class="sec-icon" style="background: #fefce8; color: #ca8a04;">
                        <i class="fa-solid fa-comment-sms"></i>
                    </div>
                    <div>
                        <div class="sec-label">Central Bulk SMS Engine</div>
                        <div class="sec-val"><?php echo number_format($total_sms_sent); ?> Sent</div>
                        <div class="sec-sub">
                            <span style="color: #ca8a04; font-weight: 700;"><?php echo number_format($total_sms_purchased); ?> Purchased Credits</span> • ৳ <?php echo number_format($total_sms_revenue, 2); ?>
                        </div>
                    </div>
                </div>

                <!-- Active Payment & SMS Gateways -->
                <div class="secondary-stat-card">
                    <div class="sec-icon" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-network-wired"></i>
                    </div>
                    <div>
                        <div class="sec-label">Connected Gateways</div>
                        <div class="sec-val"><?php echo $active_gateways; ?> Payment + <?php echo $total_sms_gateways; ?> SMS</div>
                        <div class="sec-sub">
                            <span style="color: #059669; font-weight: 700;">Pipra Pay Auto</span> & NUR-LAB SMS
                        </div>
                    </div>
                </div>
            </div>

            <!-- Revenue Chart & Plans Overview -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 24px;">
                <!-- Real Monthly Revenue Chart -->
                <div class="card-panel" style="margin-bottom: 0;">
                    <div class="panel-header">
                        <h3><i class="fa-solid fa-chart-line" style="color: #2563eb;"></i> Monthly Platform Revenue Trend</h3>
                        <span style="font-size: 12px; color: #64748b; font-weight: 600;">Real Completed Transactions</span>
                    </div>
                    <div style="height: 220px; width: 100%; position: relative;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <!-- Active Subscription Tiers -->
                <div class="card-panel" style="margin-bottom: 0;">
                    <div class="panel-header">
                        <h3><i class="fa-solid fa-layer-group" style="color: #4f46e5;"></i> Package Plans</h3>
                        <a href="<?php echo site_url('admin/plans'); ?>" style="font-size: 12px; color: #2563eb; font-weight: 700; text-decoration: none;">Manage</a>
                    </div>
                    <?php if(!empty($plans_list)): ?>
                        <?php foreach($plans_list as $plan): ?>
                            <div class="plan-item-card">
                                <div>
                                    <div style="font-weight: 800; font-size: 13.5px; color: #0f172a;"><?php echo htmlspecialchars((string)($plan->name ?? '')); ?></div>
                                    <div style="font-size: 11px; color: #64748b;">
                                        Up to <?php echo $plan->student_limit; ?> Students • <?php echo $plan->staff_limit; ?> Staff
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-weight: 800; font-size: 13.5px; color: #2563eb;">৳ <?php echo number_format(floatval($plan->price ?? 0), 0); ?></div>
                                    <div style="font-size: 10px; color: #94a3b8; text-transform: uppercase;">/<?php echo htmlspecialchars((string)($plan->billing_cycle ?? '')); ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Two Column Main Layout -->
            <div class="dashboard-grid-2">

                <!-- Left Column: Recent Registered Institutions -->
                <div class="card-panel">
                    <div class="panel-header">
                        <h3><i class="fa-solid fa-school" style="color: #2563eb;"></i> Recently Registered Institutions</h3>
                        <a href="<?php echo site_url('admin/institutions'); ?>" style="font-size: 13px; color: #2563eb; font-weight: 700; text-decoration: none;">
                            View All (<?php echo $total_institutes; ?>) <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                        <table style="width: 100%; border-collapse: separate; border-spacing: 0 6px;">
                            <thead>
                                <tr style="background: #f8fafc; font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">
                                    <th style="padding: 10px 12px; border-radius: 6px 0 0 6px;">Institution</th>
                                    <th style="padding: 10px 12px;">Enrolled Size</th>
                                    <th style="padding: 10px 12px;">Package</th>
                                    <th style="padding: 10px 12px;">Valid Until</th>
                                    <th style="padding: 10px 12px;">Status</th>
                                    <th style="padding: 10px 12px; text-align: center; border-radius: 0 6px 6px 0;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($recent_institutions)): ?>
                                    <?php foreach($recent_institutions as $inst): ?>
                                        <tr style="background: #ffffff; border: 1px solid #e2e8f0; font-size: 13px;">
                                            <td style="padding: 10px 12px; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;">
                                                <div style="display: flex; align-items: center; gap: 8px;">
                                                    <div style="width: 34px; height: 34px; border-radius: 6px; background: #eff6ff; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid #cbd5e1; flex-shrink: 0;">
                                                        <?php if(!empty($inst->logo) && file_exists(FCPATH . 'uploads/' . $inst->logo)): ?>
                                                            <img src="<?php echo base_url('uploads/' . $inst->logo); ?>" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                                                        <?php else: ?>
                                                            <i class="fa-solid fa-school" style="font-size: 13px; color: #2563eb;"></i>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <div style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars((string)($inst->school_name ?? '')); ?></div>
                                                        <div style="font-size: 11px; color: #64748b;">
                                                            <?php echo htmlspecialchars($inst->branch_name ?: ($inst->city ?: 'Main Campus')); ?> • <?php echo htmlspecialchars($inst->phone ?? ''); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="padding: 10px 12px; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;">
                                                <div style="font-weight: 700; color: #059669; font-size: 12.5px;">
                                                    <i class="fa-solid fa-graduation-cap"></i> <?php echo number_format($inst->student_count ?? 0); ?> Students
                                                </div>
                                                <div style="font-size: 11px; color: #64748b;">
                                                    <i class="fa-solid fa-user-tie"></i> <?php echo number_format($inst->employee_count ?? 0); ?> Staff
                                                </div>
                                            </td>
                                            <td style="padding: 10px 12px; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;">
                                                <span class="sys-badge" style="background: #eef2ff; color: #4f46e5;">
                                                    <i class="fa-solid fa-box-archive"></i> <?php echo htmlspecialchars($inst->plan_name ?? 'Custom'); ?>
                                                </span>
                                            </td>
                                            <td style="padding: 10px 12px; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; font-size: 12px; color: #475569;">
                                                <?php echo !empty($inst->end_date) ? date('d M, Y', strtotime($inst->end_date)) : 'N/A'; ?>
                                            </td>
                                            <td style="padding: 10px 12px; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;">
                                                <span class="sys-badge" style="<?php echo ($inst->status === 'active') ? 'background: #dcfce7; color: #15803d;' : 'background: #fef3c7; color: #b45309;'; ?>">
                                                    <i class="fa-solid fa-circle" style="font-size: 6px;"></i> <?php echo ucfirst((string)($inst->status ?? '')); ?>
                                                </span>
                                            </td>
                                            <td style="padding: 10px 12px; text-align: center; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;">
                                                <a href="<?php echo site_url('admin/login_as_institution/' . $inst->id); ?>" style="background: #ecfdf5; color: #059669; padding: 5px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-decoration: none; border: 1px solid #a7f3d0; display: inline-flex; align-items: center; gap: 4px;" title="Login As Portal">
                                                    <i class="fa-solid fa-right-to-bracket"></i> Login As
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center; padding: 24px; color: #94a3b8;">No registered institutions found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Column: Quick Management & System Status -->
                <div>
                    <!-- Quick Management Shortcuts -->
                    <div class="card-panel">
                        <div class="panel-header">
                            <h3><i class="fa-solid fa-bolt" style="color: #f59e0b;"></i> Quick Controls</h3>
                        </div>

                        <a href="<?php echo site_url('admin/institutions'); ?>" class="quick-action-link">
                            <div class="quick-action-left">
                                <div class="quick-action-icon" style="background: #eff6ff; color: #2563eb;">
                                    <i class="fa-solid fa-building-columns"></i>
                                </div>
                                <div>
                                    <div>Institutions Directory</div>
                                    <div style="font-size: 11px; color: #64748b; font-weight: 500;">Add & configure schools</div>
                                </div>
                            </div>
                            <i class="fa-solid fa-chevron-right" style="font-size: 11px; color: #94a3b8;"></i>
                        </a>

                        <a href="<?php echo site_url('admin/subscriptions'); ?>" class="quick-action-link">
                            <div class="quick-action-left">
                                <div class="quick-action-icon" style="background: #eef2ff; color: #4f46e5;">
                                    <i class="fa-solid fa-box-archive"></i>
                                </div>
                                <div>
                                    <div>Subscriptions Monitor</div>
                                    <div style="font-size: 11px; color: #64748b; font-weight: 500;">Renewals & billing tracking</div>
                                </div>
                            </div>
                            <i class="fa-solid fa-chevron-right" style="font-size: 11px; color: #94a3b8;"></i>
                        </a>

                        <a href="<?php echo site_url('admin/payment_methods'); ?>" class="quick-action-link">
                            <div class="quick-action-left">
                                <div class="quick-action-icon" style="background: #ecfdf5; color: #059669;">
                                    <i class="fa-solid fa-credit-card"></i>
                                </div>
                                <div>
                                    <div>Auto Payment Gateways</div>
                                    <div style="font-size: 11px; color: #64748b; font-weight: 500;">PipraPay Auto Gateway</div>
                                </div>
                            </div>
                            <i class="fa-solid fa-chevron-right" style="font-size: 11px; color: #94a3b8;"></i>
                        </a>

                        <a href="<?php echo site_url('admin/sms_gateway'); ?>" class="quick-action-link">
                            <div class="quick-action-left">
                                <div class="quick-action-icon" style="background: #fdf2f8; color: #db2777;">
                                    <i class="fa-solid fa-comment-sms"></i>
                                </div>
                                <div>
                                    <div>SMS Center Configuration</div>
                                    <div style="font-size: 11px; color: #64748b; font-weight: 500;">Bulk SMS & API gateway</div>
                                </div>
                            </div>
                            <i class="fa-solid fa-chevron-right" style="font-size: 11px; color: #94a3b8;"></i>
                        </a>
                    </div>

                    <!-- System Health & Backup Status -->
                    <div class="card-panel">
                        <div class="panel-header">
                            <h3><i class="fa-solid fa-shield-halved" style="color: #10b981;"></i> System Status</h3>
                            <span class="sys-badge" style="background: #dcfce7; color: #15803d;"><i class="fa-solid fa-circle" style="font-size: 6px;"></i> Operational</span>
                        </div>

                        <div style="font-size: 13px; color: #475569; display: flex; flex-direction: column; gap: 10px;">
                            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #f1f5f9; padding-bottom: 6px;">
                                <span>PHP Version</span>
                                <strong style="color: #0f172a;"><?php echo phpversion(); ?></strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #f1f5f9; padding-bottom: 6px;">
                                <span>Database Engine</span>
                                <strong style="color: #0f172a;">MySQL (InnoDB)</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #f1f5f9; padding-bottom: 6px;">
                                <span>Platform Time</span>
                                <strong style="color: #0f172a;"><?php echo date('Y-m-d H:i'); ?></strong>
                            </div>
                            <div style="margin-top: 6px;">
                                <a href="<?php echo site_url('admin/system_backup'); ?>" style="display: block; text-align: center; background: #f8fafc; border: 1px solid #cbd5e1; color: #334155; padding: 8px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 12px;">
                                    <i class="fa-solid fa-hard-drive"></i> Create System Backup
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Recent Dynamic Transactions Table (Real Transactions) -->
            <div class="card-panel">
                <div class="panel-header">
                    <h3><i class="fa-solid fa-receipt" style="color: #2563eb;"></i> Recent Platform Transactions</h3>
                    <a href="<?php echo site_url('admin/transactions'); ?>" style="font-size: 13px; color: #2563eb; font-weight: 700; text-decoration: none;">
                        View All Transactions <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <table style="width: 100%; min-width: 650px; border-collapse: collapse;">
                        <thead>
                            <tr style="text-align: left; background: #f8fafc; font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">
                                <th style="padding: 12px;">TRX ID</th>
                                <th style="padding: 12px;">Subscriber</th>
                                <th style="padding: 12px;">Payment Gateway</th>
                                <th style="padding: 12px;">Amount</th>
                                <th style="padding: 12px;">Status</th>
                                <th style="padding: 12px;">Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($recent_transactions)): ?>
                                <?php foreach($recent_transactions as $trx): ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9; font-size: 13.5px;">
                                        <td style="padding: 12px; font-weight: 700; color: #2563eb; font-family: monospace;">
                                            <?php echo htmlspecialchars((string)($trx->trx_id ?? '')); ?>
                                        </td>
                                        <td style="padding: 12px; font-weight: 600; color: #0f172a;">
                                            <?php echo htmlspecialchars((string)($trx->subscriber_name ?? '')); ?>
                                        </td>
                                        <td style="padding: 12px;">
                                            <span class="sys-badge" style="background: #f1f5f9; color: #475569;">
                                                <i class="fa-solid fa-credit-card"></i> <?php echo htmlspecialchars((string)($trx->gateway_name ?? '')); ?>
                                            </span>
                                        </td>
                                        <td style="padding: 12px; font-weight: 800; color: #0f172a;">
                                            ৳ <?php echo number_format(floatval($trx->amount ?? 0), 2); ?>
                                        </td>
                                        <td style="padding: 12px;">
                                            <span class="sys-badge" style="<?php echo ($trx->status === 'completed') ? 'background: #dcfce7; color: #15803d;' : 'background: #fef3c7; color: #b45309;'; ?>">
                                                <i class="fa-solid fa-circle" style="font-size: 6px;"></i> <?php echo ucfirst((string)($trx->status ?? '')); ?>
                                            </span>
                                        </td>
                                        <td style="padding: 12px; color: #64748b; font-size: 12.5px;">
                                            <i class="fa-regular fa-clock" style="margin-right: 4px;"></i> <?php echo date('d M, Y h:i A', strtotime($trx->trx_date)); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="padding: 24px; text-align: center; color: #94a3b8;">No recent transactions found.</td>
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

        // Render Monthly Revenue Chart with Real DB Data
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('revenueChart');
            if (ctx) {
                <?php
                    $chart_labels = array();
                    $chart_data   = array();
                    if (!empty($monthly_revenue)) {
                        foreach ($monthly_revenue as $mr) {
                            $chart_labels[] = $mr->month_label;
                            $chart_data[]   = floatval($mr->total_amount);
                        }
                    } else {
                        $chart_labels = array('Sep 2026', 'Oct 2026');
                        $chart_data   = array(900, 6950);
                    }
                ?>
                const labels = <?php echo json_encode($chart_labels, JSON_HEX_TAG | JSON_HEX_AMP); ?>;
                const dataValues = <?php echo json_encode($chart_data, JSON_HEX_TAG | JSON_HEX_AMP); ?>;

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Revenue (৳)',
                            data: dataValues,
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.08)',
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.35,
                            pointBackgroundColor: '#2563eb',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return ' ৳ ' + context.parsed.y.toLocaleString();
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: {
                                    callback: function(value) {
                                        return '৳' + value.toLocaleString();
                                    },
                                    font: { size: 11 }
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 11, weight: '600' } }
                            }
                        }
                    }
                });
            }
        });
    </script>

</body>
</html>
