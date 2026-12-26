<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Subscription Plan', 'institution' => $institution)); ?>
    <style>
        .subscription-banner {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            border-radius: 16px;
            padding: 26px 30px;
            color: #ffffff;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.25);
            flex-wrap: wrap;
            gap: 20px;
        }

        .banner-info h2 {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }

        .banner-info p {
            font-size: 13.5px;
            color: #dbeafe;
            margin-bottom: 14px;
        }

        .banner-meta-pills {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .meta-pill {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .banner-badge {
            background: #ffffff;
            color: #1e3a8a;
            padding: 12px 22px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 800;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }

        .banner-badge span {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
        }

        /* Plans Grid - Exact Admin Design */
        .plans-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 24px;
            margin-top: 20px;
            margin-bottom: 36px;
        }

        .plan-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .plan-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px -6px rgba(0, 0, 0, 0.08);
        }

        .plan-card.popular {
            border: 2px solid #2563eb;
            position: relative;
        }

        .plan-card.current {
            border: 2px solid #059669;
            background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 150px);
        }

        .popular-badge {
            position: absolute;
            top: -12px;
            right: 20px;
            background: #2563eb;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3);
        }

        .current-badge {
            position: absolute;
            top: -12px;
            right: 20px;
            background: #059669;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.3);
        }

        .plan-card h3 {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .plan-price {
            font-size: 30px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 14px;
        }

        .plan-price span {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }

        .plan-limits {
            list-style: none;
            margin-bottom: 20px;
            padding: 0;
        }

        .plan-limits li {
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .plan-limits li i {
            width: 18px;
            text-align: center;
        }

        .btn-current-plan {
            width: 100%;
            padding: 11px;
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 800;
            text-align: center;
            cursor: default;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-upgrade-plan {
            width: 100%;
            padding: 11px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 700;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.2);
        }

        .btn-upgrade-plan:hover {
            background: #1d4ed8;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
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

        <!-- Main Content -->
        <main class="content-container">

            <!-- Breadcrumb / Header Title -->
            <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">Subscription &amp; Plans</h2>
                    <p style="font-size: 14px; color: #64748b; margin-top: 2px;">Manage your active school subscription, validity, student quotas, and package upgrades.</p>
                </div>
            </div>

            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 12px 16px; border-radius: 10px; font-size: 13.5px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; box-shadow: 0 2px 6px rgba(239, 68, 68, 0.08);">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 20px; color: #dc2626;"></i>
                    <div><?php echo htmlspecialchars($error); ?></div>
                </div>
            <?php endif; ?>

            <?php if (!empty($is_expired)): ?>
                <div style="background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%); border: 2px solid #f43f5e; color: #9f1239; padding: 18px 24px; border-radius: 14px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; box-shadow: 0 4px 12px rgba(244, 63, 94, 0.15);">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div style="width: 44px; height: 44px; background: #ffe4e6; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #e11d48; font-size: 22px;">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <div>
                            <div style="font-size: 16px; font-weight: 800; color: #881337;">Your Subscription Has Expired</div>
                            <div style="font-size: 13px; font-weight: 500; color: #9f1239; margin-top: 2px;">To keep your institution portal active, please renew or upgrade your package from the plans below.</div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Active Subscription Hero Card -->
            <div class="subscription-banner">
                <div class="banner-info">
                    <h2><?php echo htmlspecialchars(!empty($current_plan) ? $current_plan->name : 'Active Plan'); ?> Plan</h2>
                    <p><?php echo htmlspecialchars(!empty($current_plan->features) ? $current_plan->features : 'Full School Management & Portals'); ?></p>
                    
                    <div class="banner-meta-pills">
                        <div class="meta-pill">
                            <i class="fa-regular fa-calendar-check"></i>
                            Start: <?php echo !empty($institution->start_date) ? date('d M, Y', strtotime($institution->start_date)) : 'N/A'; ?>
                        </div>
                        <div class="meta-pill">
                            <i class="fa-regular fa-calendar-xmark"></i>
                            Expiry: <?php echo !empty($institution->end_date) ? date('d M, Y', strtotime($institution->end_date)) : 'N/A'; ?>
                        </div>
                        <div class="meta-pill">
                            <i class="fa-solid fa-user-graduate"></i>
                            Students: <?php echo !empty($current_plan->student_limit) ? number_format(floatval($current_plan->student_limit ?? 0)) : '200'; ?>
                        </div>
                        <div class="meta-pill">
                            <i class="fa-solid fa-chalkboard-user"></i>
                            Teachers: <?php echo !empty($current_plan->teacher_limit) ? number_format(floatval($current_plan->teacher_limit ?? 0)) : '25'; ?>
                        </div>
                        <div class="meta-pill">
                            <i class="fa-solid fa-code-branch"></i>
                            Campuses: <?php echo !empty($current_plan->branch_limit) ? number_format(floatval($current_plan->branch_limit ?? 0)) : '1'; ?>
                        </div>
                    </div>
                </div>

                <div class="banner-badge">
                    <span>Subscription Status</span>
                    <div style="font-size: 20px; font-weight: 900; margin-top: 4px; color: <?php echo $is_expired ? '#dc2626' : '#16a34a'; ?>;">
                        <?php if ($is_expired): ?>
                            EXPIRED
                        <?php else: ?>
                            <?php echo $days_left; ?> Days Left
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Available Upgrade / Renewal Packages -->
            <div style="margin-bottom: 6px;">
                <h3 style="font-size: 18px; font-weight: 800; color: #0f172a;"><i class="fa-solid fa-boxes-stacked" style="color: #2563eb; margin-right: 6px;"></i> SaaS Package Plans</h3>
                <p style="font-size: 13.5px; color: #64748b;">Review package limits, included modules, and renew or upgrade your institution subscription.</p>
            </div>

            <!-- Exact Admin Plans Cards Grid -->
            <div class="plans-grid">
                <?php if (!empty($all_plans)): ?>
                    <?php foreach ($all_plans as $plan): 
                        $is_active_plan = (!empty($current_plan) && $current_plan->id == $plan->id);
                        $plan_modules = json_decode($plan->modules ?? '[]', true);
                        if (!is_array($plan_modules)) $plan_modules = array();
                    ?>
                        <div class="plan-card <?php echo $is_active_plan ? 'current' : (!empty($plan->is_recommended) || $plan->name === 'Pro Plan' ? 'popular' : ''); ?>">
                            
                            <?php if ($is_active_plan): ?>
                                <span class="current-badge"><i class="fa-solid fa-circle-check"></i> Current Plan</span>
                            <?php elseif (!empty($plan->is_recommended)): ?>
                                <span class="popular-badge"><i class="fa-solid fa-star"></i> Recommended</span>
                            <?php endif; ?>

                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                    <h3><?php echo htmlspecialchars((string)($plan->name ?? '')); ?></h3>
                                    <?php if (!empty($plan->discount_percent) && $plan->discount_percent > 0): ?>
                                        <span style="background: #ef4444; color: #fff; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 6px;">-<?php echo number_format(floatval($plan->discount_percent ?? 0), 0); ?>% OFF</span>
                                    <?php endif; ?>
                                </div>

                                <div style="margin-top: 10px; margin-bottom: 16px;">
                                    <div class="plan-price">
                                        ৳<?php echo number_format($plan->monthly_price > 0 ? $plan->monthly_price : $plan->price, 0); ?> <span>/ month</span>
                                    </div>
                                    <?php if (!empty($plan->yearly_price) && $plan->yearly_price > 0): ?>
                                        <div style="font-size: 13px; color: #059669; font-weight: 700; margin-top: -6px;">
                                            ৳<?php echo number_format(floatval($plan->yearly_price ?? 0), 0); ?> <span>/ year</span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px;">User & Entity Limits</div>
                                <ul class="plan-limits">
                                    <li><i class="fa-solid fa-user-graduate" style="color: #2563eb;"></i> Students: <strong><?php echo number_format(floatval($plan->student_limit ?? 0)); ?></strong></li>
                                    <li><i class="fa-solid fa-person-shelter" style="color: #059669;"></i> Parents: <strong><?php echo number_format($plan->parents_limit ?? 0); ?></strong></li>
                                    <li><i class="fa-solid fa-chalkboard-user" style="color: #7c3aed;"></i> Teachers: <strong><?php echo number_format(floatval($plan->teacher_limit ?? 0)); ?></strong></li>
                                    <li><i class="fa-solid fa-user-tie" style="color: #ea580c;"></i> Staff: <strong><?php echo number_format($plan->staff_limit ?? 0); ?></strong></li>
                                    <li><i class="fa-solid fa-code-branch" style="color: #0284c7;"></i> Campuses: <strong><?php echo number_format(floatval($plan->branch_limit ?? 0)); ?></strong></li>
                                </ul>

                                <?php if (!empty($plan_modules)): ?>
                                    <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-top: 16px; margin-bottom: 8px;">Enabled Modules (<?php echo count($plan_modules); ?>)</div>
                                    <ul style="list-style: none; padding: 0; margin-bottom: 20px; display: flex; flex-direction: column; gap: 6px;">
                                        <?php foreach ($plan_modules as $mod): ?>
                                            <li style="font-size: 13px; color: #334155; display: flex; align-items: center; gap: 8px; font-weight: 600;">
                                                <i class="fa-solid fa-square-check" style="color: #059669; font-size: 14px;"></i> <?php echo htmlspecialchars($mod); ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>

                            <div style="margin-top: 20px; border-top: 1px solid #f1f5f9; padding-top: 18px;">
                                <?php if ($is_active_plan): ?>
                                    <div class="btn-current-plan"><i class="fa-solid fa-circle-check"></i> Currently Active Plan</div>
                                <?php else: ?>
                                    <a href="<?php echo site_url('institution/checkout_plan/' . $plan->id); ?>" class="btn-upgrade-plan">
                                        <i class="fa-solid fa-bolt"></i> Upgrade / Switch Plan
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </main>

        <footer class="admin-footer">
            &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars((string)($institution->school_name ?? '')); ?>. All rights reserved.
        </footer>
    </div>

</body>
</html>
