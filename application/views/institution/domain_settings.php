<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Domain & URL Settings', 'institution' => $institution)); ?>
    <style>
        .settings-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 28px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            margin-bottom: 24px;
        }

        .settings-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 16px;
            margin-bottom: 24px;
            border-bottom: 1px solid #f1f5f9;
        }

        .settings-header h3 {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .settings-header p {
            font-size: 13px;
            color: #64748b;
            margin-top: 2px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .form-grid-2 { grid-template-columns: 1fr; }
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13.5px;
            color: #0f172a;
            background: #ffffff;
            transition: all 0.2s;
            box-sizing: border-box;
            outline: none;
        }

        .form-group input:focus, .form-group textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            padding: 11px 24px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.2);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-1px);
        }

        .btn-outline {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-outline:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
            margin-top: 14px;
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
            <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">Domain & Homepage URL Setting</h2>
                    <p style="font-size: 13.5px; color: #64748b; margin-top: 2px;">Configure dedicated webpage URL slug alias and custom domain binding for your institution.</p>
                </div>
                <div>
                    <span style="font-size: 12px; font-weight: 700; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; padding: 6px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-globe"></i> <?php echo htmlspecialchars((string)($institution->school_name ?? '')); ?>
                    </span>
                </div>
            </div>

            <?php if (!empty($success)): ?>
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
                    <span><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert-danger">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 16px;"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <?php 
            $is_alias_pending  = (($institution->alias_status ?? '') === 'pending');
            $is_domain_pending = (($institution->custom_domain_status ?? '') === 'pending');
            ?>
            <?php if ($is_alias_pending || $is_domain_pending): ?>
                <div style="background: #fffbeb; border: 1px solid #fde68a; color: #b45309; padding: 14px 18px; border-radius: 12px; font-size: 13.5px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-clock-rotate-left" style="font-size: 18px; color: #d97706;"></i>
                        <div>
                            <strong style="color: #92400e;">Request Pending Approval:</strong>
                            <?php if ($is_alias_pending && $is_domain_pending): ?>
                                Your URL slug alias request (<strong>/<?php echo htmlspecialchars((string)($institution->requested_alias_url ?? '')); ?></strong>) and custom domain request (<strong><?php echo htmlspecialchars((string)($institution->requested_custom_domain ?? '')); ?></strong>) have been submitted to Super Admin.
                            <?php elseif ($is_alias_pending): ?>
                                Your URL slug alias request (<strong>/<?php echo htmlspecialchars((string)($institution->requested_alias_url ?? '')); ?></strong>) has been submitted to Super Admin. It will be activated once approved.
                            <?php else: ?>
                                Your custom domain request (<strong><?php echo htmlspecialchars((string)($institution->requested_custom_domain ?? '')); ?></strong>) has been submitted to Super Admin. It will be activated once approved.
                            <?php endif; ?>
                        </div>
                    </div>
                    <span style="background: #fef3c7; color: #b45309; border: 1px solid #fcd34d; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 800;">
                        ⏳ PENDING APPROVAL
                    </span>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo site_url('institution/domain_settings'); ?>">
                
                <!-- Custom Domain & URL Alias Settings Card -->
                <div class="settings-card">
                    <div class="settings-header">
                        <div>
                            <h3><i class="fa-solid fa-link" style="color: #f59e0b;"></i> Homepage URL & Custom Domain Settings</h3>
                            <p>Submit custom web address and domain binding requests for Super Admin review & approval</p>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <!-- URL Slug Alias -->
                        <div class="form-group">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                                <label style="margin-bottom: 0;">Institution URL Slug Alias</label>
                                <?php if (($institution->alias_status ?? '') === 'approved'): ?>
                                    <span style="background: #dcfce7; color: #15803d; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 12px;"><i class="fa-solid fa-check"></i> Approved & Active</span>
                                <?php elseif (($institution->alias_status ?? '') === 'pending'): ?>
                                    <span style="background: #fef3c7; color: #b45309; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 12px;"><i class="fa-solid fa-hourglass-half"></i> Pending</span>
                                <?php elseif (($institution->alias_status ?? '') === 'rejected'): ?>
                                    <span style="background: #fef2f2; color: #b91c1c; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 12px;"><i class="fa-solid fa-xmark"></i> Rejected</span>
                                <?php endif; ?>
                            </div>

                            <?php 
                            $curr_alias_val = !empty($institution->requested_alias_url) ? $institution->requested_alias_url : ($institution->alias_url ?? ''); 
                            $effective_slug = !empty($institution->alias_url) ? $institution->alias_url : (!empty($institution->requested_alias_url) ? $institution->requested_alias_url : '');
                            ?>
                            <input type="text" name="alias_url" id="input_alias_url" value="<?php echo htmlspecialchars($curr_alias_val); ?>" placeholder="e.g. ideal-school or nur-teaching-home" onkeyup="updateUrlPreview(this.value)">
                            <small style="color: #64748b; font-size: 11.5px; display: block; margin-top: 6px;">
                                Dedicated Homepage URL: <strong style="color: #2563eb;" id="preview_alias_url"><?php echo base_url(); ?><?php echo !empty($effective_slug) ? htmlspecialchars($effective_slug) : '[your-alias]'; ?></strong>
                            </small>

                            <?php if (!empty($institution->alias_url) && ($institution->alias_status ?? '') === 'approved'): ?>
                                <div style="margin-top: 12px; display: flex; gap: 8px;">
                                    <a href="<?php echo base_url($institution->alias_url); ?>" target="_blank" class="btn-outline">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Visit Homepage
                                    </a>
                                    <button type="button" class="btn-outline" onclick='copyAliasUrl(<?php echo htmlspecialchars(json_encode(base_url($institution->alias_url)), ENT_QUOTES, "UTF-8"); ?>)'>
                                        <i class="fa-solid fa-copy"></i> Copy Link
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Custom Domain Name -->
                        <div class="form-group">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                                <label style="margin-bottom: 0;">Custom Domain Name (CNAME / A-Record)</label>
                                <?php if (($institution->custom_domain_status ?? '') === 'approved'): ?>
                                    <span style="background: #dcfce7; color: #15803d; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 12px;"><i class="fa-solid fa-check"></i> Approved & Active</span>
                                <?php elseif (($institution->custom_domain_status ?? '') === 'pending'): ?>
                                    <span style="background: #fef3c7; color: #b45309; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 12px;"><i class="fa-solid fa-hourglass-half"></i> Pending</span>
                                <?php elseif (($institution->custom_domain_status ?? '') === 'rejected'): ?>
                                    <span style="background: #fef2f2; color: #b91c1c; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 12px;"><i class="fa-solid fa-xmark"></i> Rejected</span>
                                <?php endif; ?>
                            </div>

                            <?php 
                            $curr_domain_val = !empty($institution->requested_custom_domain) ? $institution->requested_custom_domain : ($institution->custom_domain ?? ''); 
                            ?>
                            <input type="text" name="custom_domain" value="<?php echo htmlspecialchars($curr_domain_val); ?>" placeholder="e.g. school.yourdomain.com or www.idealschool.edu.bd">
                            <small style="color: #64748b; font-size: 11.5px; display: block; margin-top: 6px;">
                                Point your domain's CNAME / DNS A-record to our server host.
                            </small>

                            <?php if (!empty($institution->custom_domain) && ($institution->custom_domain_status ?? '') === 'approved'): ?>
                                <div style="margin-top: 12px; display: flex; gap: 8px; align-items: center;">
                                    <span style="background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; font-size: 11.5px; font-weight: 700; padding: 4px 10px; border-radius: 6px; display: inline-flex; align-items: center; gap: 5px;">
                                        <i class="fa-solid fa-circle-check"></i> Connected: <?php echo htmlspecialchars((string)($institution->custom_domain ?? '')); ?>
                                    </span>
                                    <a href="http://<?php echo htmlspecialchars((string)($institution->custom_domain ?? '')); ?>" target="_blank" class="btn-outline" style="padding: 4px 10px; font-size: 11.5px;">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Test Domain
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- DNS Instructions Card -->
                <div class="settings-card" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                    <div style="display: flex; align-items: flex-start; gap: 14px;">
                        <div style="width: 42px; height: 42px; border-radius: 10px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-network-wired"></i>
                        </div>
                        <div>
                            <h4 style="font-size: 15px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">DNS Configuration Guide</h4>
                            <p style="font-size: 13px; color: #64748b; margin-bottom: 12px;">To point your custom domain (e.g. <code>idealschool.edu.bd</code>) to your portal, add the following DNS record in your Domain Registrar (Cloudflare, cPanel, Namecheap, GoDaddy):</p>
                            
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; font-size: 12.5px;">
                                <div style="background: #ffffff; padding: 10px 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                    <strong style="color: #475569; display: block; margin-bottom: 2px;">Record Type</strong>
                                    <span style="font-family: monospace; font-weight: 700; color: #2563eb;">CNAME / A Record</span>
                                </div>
                                <div style="background: #ffffff; padding: 10px 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                    <strong style="color: #475569; display: block; margin-bottom: 2px;">Name / Host</strong>
                                    <span style="font-family: monospace; font-weight: 700; color: #2563eb;">@ or www or subdomain</span>
                                </div>
                                <div style="background: #ffffff; padding: 10px 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                    <strong style="color: #475569; display: block; margin-bottom: 2px;">Target / Value</strong>
                                    <span style="font-family: monospace; font-weight: 700; color: #2563eb;"><?php echo $_SERVER['HTTP_HOST'] ?? 'edu.nur-lab.com'; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; margin-bottom: 40px;">
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Save Domain & URL Settings
                    </button>
                </div>

            </form>

        </main>

        <footer class="inst-footer">
            &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($institution->school_name ?? 'Edu Nur'); ?>. Powered by Nur-Lab Solution.
        </footer>
    </div>

    <script>
        const baseUrl = "<?php echo base_url(); ?>";
        function updateUrlPreview(val) {
            val = val.toLowerCase().replace(/[^a-z0-9\-]/g, '').replace(/\s+/g, '-');
            const target = document.getElementById('preview_alias_url');
            if (target) {
                target.innerText = baseUrl + (val ? val : '[your-alias]');
            }
        }

        function copyAliasUrl(url) {
            navigator.clipboard.writeText(url).then(() => {
                alert('Homepage URL copied to clipboard!');
            }).catch(err => {
                console.error('Failed to copy: ', err);
            });
        }
    </script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inp = document.querySelector('input[name="custom_domain"], input[name="domain"]');
    if (!inp) return;
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.innerHTML = '<i class="fa-solid fa-globe"></i> Check DNS Status';
    btn.style.cssText = 'margin-top:8px;background:#2563eb;color:#fff;border:none;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;';
    const res = document.createElement('div');
    res.style.cssText = 'margin-top:6px;font-size:12px;font-weight:600;color:#475569;';
    btn.onclick = () => {
        const d = (inp.value || '').trim().replace(/^https?:\/\//,'').replace(/\/.*$/,'');
        if (!d) { res.textContent = 'Enter a domain first.'; return; }
        res.textContent = 'Checking DNS for ' + d + '…';
        fetch('https://dns.google/resolve?name=' + encodeURIComponent(d) + '&type=A')
            .then(r => r.json())
            .then(j => {
                if (j && j.Answer && j.Answer.length) {
                    res.style.color = '#059669';
                    res.textContent = 'DNS OK! Points to: ' + j.Answer.map(a => a.data).join(', ');
                } else {
                    res.style.color = '#dc2626';
                    res.textContent = 'No A record found yet. Point your domain DNS and wait for propagation.';
                }
            }).catch(() => { res.style.color = '#b45309'; res.textContent = 'Could not verify DNS from browser.'; });
    };
    inp.parentNode.appendChild(btn);
    inp.parentNode.appendChild(res);
});
</script>
</body>
</html>
