<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('student/includes/head', array('page_title' => 'My Subjects', 'institution' => $institution)); ?>
    <style>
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
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.08);
            border-color: #bfdbfe;
            transform: translateY(-2px);
        }
        .subject-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 14px;
        }
    </style>
</head>
<body>

    <?php $this->load->view('student/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('student/includes/header'); ?>

        <main class="content-container">

            <div style="margin-bottom: 22px;">
                <h2 style="font-size: 20px; font-weight: 800; color: #0f172a;">
                    Enrolled Subjects &amp; Syllabus
                </h2>
                <p style="font-size: 13px; color: #64748b;">
                    Academic curriculum for <?php echo htmlspecialchars($class->name ?? 'Your Class'); ?>. Total <?php echo count($subjects ?? []); ?> subjects.
                </p>
            </div>

            <?php if (empty($subjects)): ?>
                <div class="portal-card" style="text-align: center; padding: 48px 20px; color: #94a3b8;">
                    <i class="fa-solid fa-shapes" style="font-size: 40px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                    <h3 style="font-size: 16px; font-weight: 800; color: #475569; margin-bottom: 6px;">No Subjects Enrolled</h3>
                    <p style="font-size: 13px; margin: 0;">Subjects for this class will appear here once configured by the administration.</p>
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
                            <div style="font-size: 12px; color: #2563eb; font-weight: 700; margin-bottom: 16px;">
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
