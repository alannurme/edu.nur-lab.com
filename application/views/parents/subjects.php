<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('parents/includes/head', array('page_title' => 'Child Subjects', 'institution' => $institution)); ?>
    <style>
        .child-switcher-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 22px;
            background: #ffffff;
            border: 1px solid var(--border-color);
            padding: 12px 16px;
            border-radius: 14px;
        }
        .child-pill {
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }
        .child-pill:hover, .child-pill.active {
            background: #f0f9ff;
            border-color: #0284c7;
            color: #0284c7;
        }
        .subjects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 18px;
        }
        .subject-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 20px;
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }
        .subject-card:hover {
            box-shadow: 0 8px 24px rgba(2, 132, 199, 0.08);
            border-color: #bae6fd;
            transform: translateY(-2px);
        }
        .subject-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #f0f9ff;
            color: #0284c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 14px;
        }
    </style>
</head>
<body>

    <?php $this->load->view('parents/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('parents/includes/header'); ?>

        <main class="content-container">

            <div style="margin-bottom: 22px;">
                <h2 style="font-size: 20px; font-weight: 800; color: #0f172a;">
                    Enrolled Subjects: <?php echo htmlspecialchars($selected_child ? (trim(($selected_child->first_name ?? '') . ' ' . ($selected_child->last_name ?? '')) ?: $selected_child->admission_no) : 'Child'); ?>
                </h2>
                <p style="font-size: 13px; color: #64748b;">
                    Class curriculum and subjects for <?php echo htmlspecialchars($child_class->name ?? 'Student Class'); ?>
                </p>
            </div>

            <?php if (!empty($children) && count($children) > 1): ?>
                <div class="child-switcher-bar">
                    <span style="font-size: 13px; font-weight: 800; color: #475569; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-children" style="color: #0284c7;"></i> Select Child:
                    </span>
                    <?php foreach ($children as $c): ?>
                        <a href="<?php echo site_url('parents/select_child/' . $c->id); ?>" class="child-pill <?php echo ($selected_child && $selected_child->id == $c->id) ? 'active' : ''; ?>">
                            <i class="fa-solid fa-user-graduate"></i>
                            <span><?php echo htmlspecialchars(trim(($c->first_name ?? '') . ' ' . ($c->last_name ?? '')) ?: $c->admission_no); ?></span>
                            <small style="opacity: 0.7;">(Roll: <?php echo htmlspecialchars($c->roll_no ?? 'N/A'); ?>)</small>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (empty($subjects)): ?>
                <div class="portal-card" style="text-align: center; padding: 48px 20px; color: #94a3b8;">
                    <i class="fa-solid fa-shapes" style="font-size: 40px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                    <h3 style="font-size: 16px; font-weight: 800; color: #475569; margin-bottom: 6px;">No Subjects Found</h3>
                    <p style="font-size: 13px; margin: 0;">Subjects for this class will appear here once configured.</p>
                </div>
            <?php else: ?>
                <div class="subjects-grid">
                    <?php 
                        $icons = ['fa-book', 'fa-calculator', 'fa-flask', 'fa-earth-americas', 'fa-atom', 'fa-dna', 'fa-language', 'fa-palette', 'fa-laptop-code', 'fa-music'];
                        $idx = 0;
                        foreach ($subjects as $sub): 
                            $icon = $icons[$idx % count($icons)];
                            $idx++;
                    ?>
                        <div class="subject-card">
                            <div style="display: flex; align-items: flex-start; justify-content: space-between;">
                                <div class="subject-icon">
                                    <i class="fa-solid <?php echo $icon; ?>"></i>
                                </div>
                                <span style="background: #f1f5f9; color: #475569; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 6px; text-transform: uppercase;">
                                    <?php echo htmlspecialchars($sub->type ?: 'Theory'); ?>
                                </span>
                            </div>

                            <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">
                                <?php echo htmlspecialchars((string)($sub->name ?? '')); ?>
                            </h3>
                            <div style="font-size: 12px; color: #0284c7; font-weight: 700; margin-bottom: 16px;">
                                Code: <?php echo htmlspecialchars($sub->code ?: 'N/A'); ?>
                            </div>

                            <div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #f1f5f9; padding-top: 12px; font-size: 12.5px;">
                                <div>
                                    <span style="color: #64748b;">Full Mark:</span>
                                    <strong style="color: #0f172a;"><?php echo htmlspecialchars($sub->full_mark ?? '100'); ?></strong>
                                </div>
                                <div>
                                    <span style="color: #64748b;">Pass Mark:</span>
                                    <strong style="color: #16a34a;"><?php echo htmlspecialchars($sub->pass_mark ?? '33'); ?></strong>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </main>
    </div>

</body>
</html>
