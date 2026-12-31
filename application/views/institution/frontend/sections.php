<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Homepage Sections Control', 'institution' => $institution)); ?>
    <style>
        .page-header-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .stats-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card-box {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 18px 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.04);
        }

        .stat-icon-wrapper {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .filter-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            background: #ffffff;
            padding: 14px 20px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }

        .filter-tabs-group {
            display: flex;
            gap: 6px;
            background: #f8fafc;
            padding: 4px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }
        .tab-btn {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            border: none;
            background: transparent;
            transition: all 0.2s;
        }
        .tab-btn.active {
            background: #ffffff;
            color: #2563eb;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .search-input-box {
            position: relative;
            min-width: 260px;
        }
        .search-input-box input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            outline: none;
            transition: border 0.2s, box-shadow 0.2s;
        }
        .search-input-box input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        .search-input-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .sections-card-container {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 30px;
        }

        .section-item-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 18px 22px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            transition: all 0.25s ease;
            position: relative;
        }
        .section-item-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            transform: translateY(-1px);
        }
        .section-item-card.is-hidden {
            background: #f8fafc;
            opacity: 0.8;
            border-style: dashed;
        }

        .drag-handle {
            color: #cbd5e1;
            cursor: grab;
            font-size: 16px;
            padding: 4px;
            transition: color 0.2s;
        }
        .drag-handle:hover {
            color: #64748b;
        }

        .section-icon-badge {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        /* Toggle Switch iOS Style */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 48px;
            height: 26px;
            flex-shrink: 0;
        }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .toggle-slider {
            position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
            background-color: #cbd5e1; transition: .3s; border-radius: 30px;
        }
        .toggle-slider:before {
            position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px;
            background-color: white; transition: .3s; border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        input:checked + .toggle-slider { background: linear-gradient(135deg, #2563eb, #1d4ed8); }
        input:checked + .toggle-slider:before { transform: translateX(22px); }

        .title-input-field {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            color: #0f172a;
            outline: none;
            transition: all 0.2s;
            background: #ffffff;
        }
        .title-input-field:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
        }

        .order-input-field {
            width: 80px;
            padding: 9px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            text-align: center;
            outline: none;
        }

        .manage-content-btn {
            padding: 8px 14px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .manage-content-btn:hover {
            background: #eff6ff;
            color: #2563eb;
        }

        .floating-save-bar {
            position: sticky;
            bottom: 24px;
            background: #0f172a;
            color: #ffffff;
            padding: 14px 24px;
            border-radius: 16px;
            box-shadow: 0 20px 30px -10px rgba(15, 23, 42, 0.4);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            z-index: 90;
        }

        .btn-submit-main {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            padding: 10px 22px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            transition: all 0.2s;
        }
        .btn-submit-main:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
        }

        @media (max-width: 850px) {
            .section-item-card {
                flex-direction: column;
                align-items: stretch;
            }
            .section-card-left {
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <?php $this->load->view('institution/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('institution/includes/header'); ?>
        <main class="content-container">
                <!-- Page Title Header -->
                <div class="page-header-box">
                    <div>
                        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Homepage Section Manager</h1>
                        <p style="color:#64748b; font-size:14px;">Toggle visibility, adjust display order, and customize titles for public homepage sections.</p>
                    </div>

                    <?php
                    $public_homepage_url = site_url('institution/website_preview');
                    if (!empty($institution->custom_domain) && ($institution->custom_domain_status ?? '') === 'approved') {
                        $public_homepage_url = (strpos($institution->custom_domain, 'http') === 0) ? $institution->custom_domain : 'http://' . $institution->custom_domain;
                    } elseif (!empty($institution->alias_url) && ($institution->alias_status ?? '') === 'approved') {
                        $public_homepage_url = base_url($institution->alias_url);
                    }
                    ?>
                    <a href="<?php echo $public_homepage_url; ?>" target="_blank" class="manage-content-btn" style="background:#2563eb; color:#fff; padding:10px 18px; font-size:13px;">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Preview Homepage
                    </a>
                </div>

                <?php if (!empty($success)): ?>
                    <div style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:600; display:flex; align-items:center; gap:10px;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo html_escape($success); ?>
                    </div>
                <?php endif; ?>

                <?php
                // Section Meta Mapping (Icons, Gradients, and Manage Links)
                $section_meta = array(
                    'hero' => array(
                        'icon' => 'fa-star',
                        'bg' => 'linear-gradient(135deg, #eff6ff, #dbeafe)',
                        'color' => '#2563eb',
                        'link' => site_url('institution/frontend_sliders'),
                        'link_label' => 'Manage Slides',
                        'desc' => 'Top slider & hero call-to-action banner'
                    ),
                    'features' => array(
                        'icon' => 'fa-bolt',
                        'bg' => 'linear-gradient(135deg, #fffbeb, #fef3c7)',
                        'color' => '#d97706',
                        'link' => site_url('institution/frontend_features'),
                        'link_label' => 'Manage Features',
                        'desc' => 'Key highlighted facility cards'
                    ),
                    'about' => array(
                        'icon' => 'fa-building-columns',
                        'bg' => 'linear-gradient(135deg, #e0e7ff, #c7d2fe)',
                        'color' => '#4f46e5',
                        'link' => site_url('institution/frontend_setting'),
                        'link_label' => 'Edit Information',
                        'desc' => 'Campus introduction & principal message'
                    ),
                    'services' => array(
                        'icon' => 'fa-cubes',
                        'bg' => 'linear-gradient(135deg, #ecfeff, #cffaff)',
                        'color' => '#0891b2',
                        'link' => site_url('institution/frontend_services'),
                        'link_label' => 'Manage Services',
                        'desc' => 'Academic & digital campus services'
                    ),
                    'notice' => array(
                        'icon' => 'fa-bullhorn',
                        'bg' => 'linear-gradient(135deg, #fff1f2, #ffe4e6)',
                        'color' => '#e11d48',
                        'link' => site_url('institution/frontend_news'),
                        'link_label' => 'Manage Notices',
                        'desc' => 'Important announcement notices list'
                    ),
                    'testimonials' => array(
                        'icon' => 'fa-comments',
                        'bg' => 'linear-gradient(135deg, #ecfdf5, #d1fae5)',
                        'color' => '#059669',
                        'link' => site_url('institution/frontend_testimonials'),
                        'link_label' => 'Manage Reviews',
                        'desc' => 'Student & parent feedback reviews'
                    ),
                    'faq' => array(
                        'icon' => 'fa-circle-question',
                        'bg' => 'linear-gradient(135deg, #f5f3ff, #ede9fe)',
                        'color' => '#7c3aed',
                        'link' => site_url('institution/frontend_faq'),
                        'link_label' => 'Manage FAQs',
                        'desc' => 'Frequently asked questions accordions'
                    ),
                    'gallery' => array(
                        'icon' => 'fa-images',
                        'bg' => 'linear-gradient(135deg, #fae8ff, #f5d0fe)',
                        'color' => '#c026d3',
                        'link' => site_url('institution/frontend_gallery'),
                        'link_label' => 'Manage Photos',
                        'desc' => 'Photo album & event gallery'
                    ),
                    'news' => array(
                        'icon' => 'fa-newspaper',
                        'bg' => 'linear-gradient(135deg, #ffedd5, #fed7aa)',
                        'color' => '#ea580c',
                        'link' => site_url('institution/frontend_news'),
                        'link_label' => 'Manage News',
                        'desc' => 'Blog news articles & event posts'
                    )
                );

                $total_cnt = count($sections ?? []);
                $visible_cnt = 0;
                $hidden_cnt = 0;

                if (!empty($sections)) {
                    foreach ($sections as $s) {
                        if ($s->is_visible) $visible_cnt++;
                        else $hidden_cnt++;
                    }
                }
                ?>

                <!-- Stats Summary Cards -->
                <div class="stats-summary-grid">
                    <div class="stat-card-box">
                        <div>
                            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Total Layout Sections</div>
                            <div style="font-size:24px; font-weight:800; color:#0f172a; margin-top:2px;"><?php echo $total_cnt; ?></div>
                        </div>
                        <div class="stat-icon-wrapper" style="background:#eff6ff; color:#2563eb;">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                    </div>
                    <div class="stat-card-box">
                        <div>
                            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Visible on Homepage</div>
                            <div style="font-size:24px; font-weight:800; color:#16a34a; margin-top:2px;"><?php echo $visible_cnt; ?></div>
                        </div>
                        <div class="stat-icon-wrapper" style="background:#dcfce7; color:#16a34a;">
                            <i class="fa-solid fa-eye"></i>
                        </div>
                    </div>
                    <div class="stat-card-box">
                        <div>
                            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Hidden / Off</div>
                            <div style="font-size:24px; font-weight:800; color:#64748b; margin-top:2px;"><?php echo $hidden_cnt; ?></div>
                        </div>
                        <div class="stat-icon-wrapper" style="background:#f1f5f9; color:#64748b;">
                            <i class="fa-solid fa-eye-slash"></i>
                        </div>
                    </div>
                </div>

                <!-- Filter Toolbar -->
                <div class="filter-toolbar">
                    <div class="filter-tabs-group">
                        <button type="button" class="tab-btn active" onclick="filterSections('all', this)">All Sections (<?php echo $total_cnt; ?>)</button>
                        <button type="button" class="tab-btn" onclick="filterSections('visible', this)">Visible (<?php echo $visible_cnt; ?>)</button>
                        <button type="button" class="tab-btn" onclick="filterSections('hidden', this)">Hidden (<?php echo $hidden_cnt; ?>)</button>
                    </div>

                    <div class="search-input-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="sectionSearchInput" onkeyup="searchSections()" placeholder="Search section title or name...">
                    </div>
                </div>

                <!-- Main Section Form -->
                <form action="<?php echo site_url('institution/frontend_sections'); ?>" method="POST">
                    <div class="sections-card-container" id="sectionsContainer">
                        <?php if (!empty($sections)): ?>
                            <?php foreach ($sections as $index => $sec): ?>
                                <?php
                                $s_name = strtolower((string)($sec->section_name ?? ''));
                                $meta = $section_meta[$s_name] ?? array(
                                    'icon' => 'fa-bars-staggered',
                                    'bg' => 'linear-gradient(135deg, #f1f5f9, #e2e8f0)',
                                    'color' => '#475569',
                                    'link' => '#',
                                    'link_label' => 'Content',
                                    'desc' => 'Custom layout block'
                                );
                                $is_vis = (bool)$sec->is_visible;
                                ?>
                                <div class="section-item-card <?php echo $is_vis ? '' : 'is-hidden'; ?>" data-visible="<?php echo $is_vis ? 'visible' : 'hidden'; ?>" data-search="<?php echo html_escape(strtolower($sec->section_title . ' ' . $sec->section_name)); ?>">
                                    <!-- Left Info & Toggle -->
                                    <div class="section-card-left" style="display:flex; align-items:center; gap:16px; flex:1;">
                                        <div class="drag-handle" title="Drag order">
                                            <i class="fa-solid fa-grip-vertical"></i>
                                        </div>

                                        <label class="toggle-switch" title="Toggle section visibility">
                                            <input type="checkbox" name="is_visible[<?php echo $sec->id; ?>]" value="1" <?php echo ($is_vis ? 'checked' : ''); ?> onchange="toggleCardState(this)">
                                            <span class="toggle-slider"></span>
                                        </label>

                                        <div class="section-icon-badge" style="background:<?php echo $meta['bg']; ?>; color:<?php echo $meta['color']; ?>;">
                                            <i class="fa-solid <?php echo $meta['icon']; ?>"></i>
                                        </div>

                                        <div>
                                            <div style="font-size:15px; font-weight:800; color:#0f172a; display:flex; align-items:center; gap:8px;">
                                                <span><?php echo html_escape((string)($sec->section_title ?? '')); ?></span>
                                                <span class="status-label" style="font-size:11px; padding:2px 8px; border-radius:12px; font-weight:700; <?php echo $is_vis ? 'background:#dcfce7; color:#15803d;' : 'background:#f1f5f9; color:#64748b;'; ?>">
                                                    <?php echo $is_vis ? 'Visible' : 'Hidden'; ?>
                                                </span>
                                            </div>
                                            <div style="font-size:12px; color:#64748b; margin-top:2px;">
                                                <?php echo html_escape($meta['desc']); ?> &bull; <code style="color:#2563eb; font-size:11px;"><?php echo html_escape((string)($sec->section_name ?? '')); ?></code>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Inputs & Action Links -->
                                    <div class="section-card-right" style="display:flex; align-items:center; gap:14px;">
                                        <div style="min-width:220px;">
                                            <label style="font-size:11px; font-weight:700; color:#64748b; display:block; margin-bottom:4px;">Display Heading Title</label>
                                            <input type="text" name="section_title[<?php echo $sec->id; ?>]" class="title-input-field" value="<?php echo html_escape((string)($sec->section_title ?? '')); ?>" placeholder="e.g. <?php echo html_escape((string)($sec->section_title ?? '')); ?>">
                                        </div>

                                        <div>
                                            <label style="font-size:11px; font-weight:700; color:#64748b; display:block; margin-bottom:4px;">Sort Order</label>
                                            <input type="number" name="sort_order[<?php echo $sec->id; ?>]" class="order-input-field" value="<?php echo intval($sec->sort_order); ?>" title="Order Index">
                                        </div>

                                        <?php if (!empty($meta['link']) && $meta['link'] !== '#'): ?>
                                            <div style="margin-top:16px;">
                                                <a href="<?php echo $meta['link']; ?>" class="manage-content-btn" title="Manage content items for this section">
                                                    <i class="fa-solid fa-pen-to-square"></i> <?php echo html_escape($meta['link_label']); ?>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Sticky Save Bar -->
                    <div class="floating-save-bar">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <i class="fa-solid fa-sliders" style="font-size:18px; color:#38bdf8;"></i>
                            <div>
                                <strong style="font-size:14px;">Update Homepage Layout Settings</strong>
                                <div style="font-size:12px; color:#94a3b8;">Save changes to apply section visibility & title order.</div>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit-main">
                            <i class="fa-solid fa-floppy-disk"></i> Save Layout Changes
                        </button>
                    </div>
                </form>
            </main>
    </div>

    <script>
        function toggleCardState(checkbox) {
            const card = checkbox.closest('.section-item-card');
            const statusLabel = card.querySelector('.status-label');

            if (checkbox.checked) {
                card.classList.remove('is-hidden');
                card.setAttribute('data-visible', 'visible');
                if (statusLabel) {
                    statusLabel.innerText = 'Visible';
                    statusLabel.style.background = '#dcfce7';
                    statusLabel.style.color = '#15803d';
                }
            } else {
                card.classList.add('is-hidden');
                card.setAttribute('data-visible', 'hidden');
                if (statusLabel) {
                    statusLabel.innerText = 'Hidden';
                    statusLabel.style.background = '#f1f5f9';
                    statusLabel.style.color = '#64748b';
                }
            }
        }

        function filterSections(type, btn) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const cards = document.querySelectorAll('.section-item-card');
            cards.forEach(card => {
                const visState = card.getAttribute('data-visible');
                if (type === 'all' || visState === type) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function searchSections() {
            const q = document.getElementById('sectionSearchInput').value.toLowerCase().trim();
            const cards = document.querySelectorAll('.section-item-card');
            cards.forEach(card => {
                const text = card.getAttribute('data-search') || '';
                if (text.includes(q)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
    <?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
