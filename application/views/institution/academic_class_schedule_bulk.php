<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'School-wide Bulk Routine Editor', 'institution' => $institution)); ?>
    <style>
        :root {
            --brand-primary: #f59e0b;
            --brand-primary-hover: #d97706;
            --brand-primary-light: #fffbeb;
            --brand-primary-soft: #fef3c7;
            --brand-dark: #0f172a;
            --text-heading: #1e293b;
            --text-body: #334155;
            --text-muted: #64748b;
            --border-soft: #e2e8f0;
            --bg-page: #f8fafc;
            --card-bg: #ffffff;
            --radius-md: 10px;
            --radius-lg: 16px;
            --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
        }

        body.dashboard-body {
            background-color: var(--bg-page);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--text-body);
        }

        .page-header-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
        }

        .page-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin: 4px 0 0 0;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 10px 22px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
            transition: all 0.2s ease;
        }

        .btn-primary:hover { transform: translateY(-1.5px); box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4); }

        .btn-outline {
            background: #ffffff;
            color: var(--text-heading);
            border: 1px solid var(--border-soft);
            padding: 10px 18px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-outline:hover { background: #f1f5f9; }

        .flash-ok, .flash-err {
            padding: 14px 20px;
            border-radius: var(--radius-md);
            margin-bottom: 18px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
        }

        .flash-ok { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .flash-err { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        .editor-toolbar {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 14px 18px;
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            margin-bottom: 16px;
        }

        .editor-toolbar label.lbl {
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .editor-toolbar select, .add-bar select {
            height: 38px;
            padding: 5px 12px;
            border: 1px solid var(--border-soft);
            border-radius: 9px;
            font-size: 13px;
            color: var(--brand-dark);
            background: #ffffff;
            outline: none;
        }

        .add-block-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 12px 18px;
            background: #fffbeb;
            border: 1px dashed #fcd34d;
            border-radius: var(--radius-lg);
            margin-bottom: 18px;
        }

        .add-block-bar .bar-title {
            font-size: 12.5px;
            font-weight: 800;
            color: #b45309;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-right: 4px;
        }

        .btn-mini {
            height: 34px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            color: #334155;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .btn-mini:hover { background: #f1f5f9; }
        .btn-mini-amber { background: #fffbeb; border-color: #fde68a; color: #b45309; }
        .btn-mini-amber:hover { background: #fef3c7; }
        .btn-mini-emerald { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
        .btn-mini-emerald:hover { background: #d1fae5; }
        .btn-mini-blue { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
        .btn-mini-blue:hover { background: #dbeafe; }
        .btn-mini-red { background: #fef2f2; border-color: #fee2e2; color: #dc2626; }
        .btn-mini-red:hover { background: #fee2e2; }

        .all-block {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            margin-bottom: 18px;
            overflow: hidden;
        }

        .all-block.filtered-out { display: none; }

        .all-block-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 12px 18px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border-soft);
        }

        .all-block-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 800;
            color: var(--brand-dark);
        }

        .all-block-title i { color: #f59e0b; }

        .all-block-actions { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }

        .day-pill {
            display: inline-block;
            font-weight: 800;
            font-size: 11px;
            padding: 3px 9px;
            border-radius: 7px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .day-sunday { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .day-monday { background: #e0e7ff; color: #4338ca; border: 1px solid #c7d2fe; }
        .day-tuesday { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
        .day-wednesday { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .day-thursday { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
        .day-friday { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
        .day-saturday { background: #faf5ff; color: #7e22ce; border: 1px solid #f3e8ff; }

        .bulk-row {
            display: grid;
            grid-template-columns: 34px 1.5fr 110px 110px 1.4fr 120px 40px;
            gap: 10px;
            align-items: center;
            padding: 9px 18px;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
        }

        .bulk-row:last-child { border-bottom: none; }
        .bulk-row.row-head {
            background: #ffffff;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            padding: 11px 18px 7px;
            border-bottom: 1px solid var(--border-soft);
        }
        .bulk-row.is-break { background: #f0fdf4; }
        .bulk-row input, .bulk-row select {
            width: 100%;
            height: 36px;
            padding: 4px 9px;
            border: 1px solid var(--border-soft);
            border-radius: 8px;
            font-size: 12.5px;
            color: var(--brand-dark);
            background: #ffffff;
            box-sizing: border-box;
            outline: none;
        }
        .bulk-row input:focus, .bulk-row select:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.13);
        }
        .bulk-row .row-idx {
            font-size: 12px;
            font-weight: 800;
            color: #94a3b8;
            text-align: center;
        }

        .btn-row-del {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #fee2e2;
            background: #fef2f2;
            color: #dc2626;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        .btn-row-del:hover { background: #fee2e2; }

        .all-empty-note {
            padding: 14px 18px;
            font-size: 12.5px;
            font-weight: 700;
            color: #b91c1c;
            background: #fef2f2;
            border-bottom: 1px solid #fee2e2;
        }

        .conflict-box {
            display: none;
            margin-bottom: 16px;
            padding: 13px 18px;
            border-radius: var(--radius-md);
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.6;
        }
        .conflict-box.show { display: block; }
        .conflict-box ul { margin: 6px 0 0 0; padding-left: 18px; }

        .save-all-bottom {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            padding: 6px 0 34px;
        }

        #allSummary {
            margin-left: auto;
            font-size: 12.5px;
            font-weight: 800;
            color: #475569;
        }
        #allSummary b { color: #b45309; }

        @media (max-width: 900px) {
            .bulk-row { grid-template-columns: 30px 1fr 1fr 40px; padding: 9px 12px; }
            .bulk-row.row-head { display: none; }
            .bulk-row .col-teacher, .bulk-row .col-room { grid-column: span 2; }
        }
    </style>
</head>
<body class="dashboard-body">
    <?php $this->load->view('institution/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('institution/includes/header'); ?>
        <main class="content-container">
            <?php
            $day_order = array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');
            $class_order = array();
            $classes_js = array();
            foreach ($classes as $ci => $c) {
                $class_order[intval($c->id)] = $ci;
                $classes_js[] = array('id' => intval($c->id), 'name' => (string)($c->name ?? ''));
            }
            $sections_js = array();
            $section_names = array();
            foreach ($sections as $sec) {
                $sections_js[] = array('id' => intval($sec->id), 'class_id' => intval($sec->class_id), 'name' => (string)($sec->name ?? ''));
                $section_names[intval($sec->id)] = (string)($sec->name ?? '');
            }
            $subjects_js = array();
            foreach ($subjects as $sb) {
                $subjects_js[] = array('id' => intval($sb->id), 'class_id' => intval($sb->class_id), 'name' => (string)($sb->name ?? ''));
            }
            $teachers_js = array();
            foreach ($teachers as $t) {
                $teachers_js[] = array('id' => intval($t->id), 'name' => trim(($t->first_name ?? '') . ' ' . ($t->last_name ?? '')));
            }

            $groups = array();
            if (!empty($schedules)) {
                foreach ($schedules as $sc) {
                    $key = intval($sc->class_id) . '|' . intval($sc->section_id) . '|' . (string)$sc->day;
                    if (!isset($groups[$key])) {
                        $groups[$key] = array(
                            'class_id'     => intval($sc->class_id),
                            'class_name'   => (string)($sc->class_name ?? ''),
                            'section_id'   => intval($sc->section_id),
                            'section_name' => (string)($sc->section_name ?? ''),
                            'day'          => (string)$sc->day,
                            'rows'         => array()
                        );
                    }
                    $is_break = (intval($sc->subject_id) === 0);
                    $groups[$key]['rows'][] = array(
                        'subject_id' => intval($sc->subject_id),
                        'subject'    => (string)($sc->subject_name ?? ''),
                        'start_time' => substr((string)$sc->start_time, 0, 5),
                        'end_time'   => substr((string)$sc->end_time, 0, 5),
                        'teacher'    => (string)($sc->teacher_name ?? ''),
                        'room_no'    => (string)($sc->room_no ?? ''),
                        'is_break'   => $is_break
                    );
                }
            }
            uasort($groups, function ($a, $b) use ($class_order, $day_order) {
                $ao = isset($class_order[$a['class_id']]) ? $class_order[$a['class_id']] : 9999;
                $bo = isset($class_order[$b['class_id']]) ? $class_order[$b['class_id']] : 9999;
                if ($ao !== $bo) return ($ao < $bo) ? -1 : 1;
                $sc = strcasecmp($a['section_name'], $b['section_name']);
                if ($sc !== 0) return $sc;
                $ad = array_search($a['day'], $day_order, true);
                $bd = array_search($b['day'], $day_order, true);
                $ad = ($ad === false) ? 99 : $ad;
                $bd = ($bd === false) ? 99 : $bd;
                return ($ad < $bd) ? -1 : (($ad > $bd) ? 1 : 0);
            });
            $groups = array_values($groups);
            $json_flags = JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP;
            ?>

            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-table-list" style="color: #f59e0b;"></i>
                        School-wide Bulk Routine Editor
                    </h1>
                    <p class="page-subtitle">Edit every class routine together on one screen and save all changes at once. Removed rows are deleted and teacher conflicts are warned before saving.</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/class_schedule'); ?>" class="btn-outline">
                        <i class="fa-solid fa-arrow-left"></i> Back to Class Schedule
                    </a>
                    <button type="submit" form="bulkAllForm" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Save All
                    </button>
                </div>
            </div>

            <?php if (!empty($success)): ?>
                <div class="flash-ok">
                    <i class="fa-solid fa-circle-check" style="font-size: 17px; color: #10b981;"></i>
                    <span><?php echo html_escape($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="flash-err">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 17px; color: #ef4444;"></i>
                    <span><?php echo html_escape($error); ?></span>
                </div>
            <?php endif; ?>

            <div class="editor-toolbar">
                <label class="lbl" for="filterClass"><i class="fa-solid fa-filter"></i> Show</label>
                <select id="filterClass" onchange="allApplyFilters()">
                    <option value="">All Classes</option>
                    <?php foreach ($classes_js as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo html_escape($c['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="filterDay" onchange="allApplyFilters()">
                    <option value="">All Days</option>
                    <?php foreach ($day_order as $d): ?>
                        <option value="<?php echo $d; ?>"><?php echo $d; ?></option>
                    <?php endforeach; ?>
                </select>
                <span id="allSummary"></span>
            </div>

            <div class="add-block-bar">
                <span class="bar-title"><i class="fa-solid fa-square-plus"></i> Add Routine Block</span>
                <select id="addClass" onchange="allSyncAddSections()">
                    <option value="">-- Class --</option>
                    <?php foreach ($classes_js as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo html_escape($c['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="addSection">
                    <option value="">-- Section --</option>
                </select>
                <select id="addDay">
                    <?php foreach ($day_order as $d): ?>
                        <option value="<?php echo $d; ?>"><?php echo $d; ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="button" class="btn-mini btn-mini-amber" onclick="allAddBlock()">
                    <i class="fa-solid fa-plus"></i> Add Block
                </button>
            </div>

            <div class="conflict-box" id="allConflictBox"></div>

            <form id="bulkAllForm" action="<?php echo site_url('institution/bulk_class_schedule'); ?>" method="POST" onsubmit="return allSubmitForm();">
                <input type="hidden" name="action" value="save_all">
                <div id="allBlocksWrap"></div>
                <div id="allPayload"></div>
                <div class="save-all-bottom">
                    <span style="font-size: 12.5px; color: #64748b; font-weight: 600;">
                        <i class="fa-solid fa-circle-info"></i> Only visible (unfiltered) routine blocks are submitted when you press Save All.
                    </span>
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Save All Changes
                    </button>
                </div>
            </form>
        </main>
    </div>

    <?php $this->load->view('institution/includes/footer'); ?>

    <script>
        var ALL_GROUPS = <?php echo json_encode($groups, $json_flags); ?>;
        var ALL_CLASSES = <?php echo json_encode($classes_js, $json_flags); ?>;
        <?php
            $sec_stu_counts = array();
            if (!empty($institution->id) && $this->db->table_exists('admissions')) {
                $sc_rows = $this->db->select('section_id, COUNT(*) as cnt')
                    ->where('institution_id', intval($institution->id))
                    ->where('section_id IS NOT NULL', null, false)
                    ->group_by('section_id')
                    ->get('admissions')->result();
                foreach ($sc_rows as $scr) {
                    $sec_stu_counts[strval(intval($scr->section_id))] = intval($scr->cnt);
                }
                foreach ($sections as $sec_i) {
                    $sk = strval(intval($sec_i->id));
                    if (!isset($sec_stu_counts[$sk])) $sec_stu_counts[$sk] = 0;
                }
            }
        ?>
        var ALL_SECTIONS = <?php echo json_encode($sections_js, $json_flags); ?>;
        var ALL_SECTION_COUNTS = <?php echo json_encode($sec_stu_counts, $json_flags); ?>;
        var ALL_SUBJECTS = <?php echo json_encode($subjects_js, $json_flags); ?>;
        var ALL_TEACHERS = <?php echo json_encode($teachers_js, $json_flags); ?>;
        var ALL_DAY_ORDER = <?php echo json_encode($day_order, $json_flags); ?>;

        function allEsc(s) {
            return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }

        function allTimeToMin(t) {
            if (!t) return 0;
            var p = String(t).split(':');
            return (parseInt(p[0], 10) || 0) * 60 + (parseInt(p[1], 10) || 0);
        }

        function allMinToTime(m) {
            m = Math.max(0, Math.min(m, 23 * 60 + 59));
            var h = Math.floor(m / 60), mi = m % 60;
            return (h < 10 ? '0' : '') + h + ':' + (mi < 10 ? '0' : '') + mi;
        }

        function allSubjectOptions(classId, selectedId) {
            var html = '<option value="">-- Subject --</option>';
            var found = false;
            ALL_SUBJECTS.forEach(function(s) {
                if (String(s.class_id) !== String(classId)) return;
                if (String(s.id) === String(selectedId)) found = true;
                html += '<option value="' + s.id + '"' + (String(s.id) === String(selectedId) ? ' selected' : '') + '>' + allEsc(s.name) + '</option>';
            });
            if (selectedId && !found) {
                html += '<option value="' + selectedId + '" selected>Subject #' + selectedId + '</option>';
            }
            return html;
        }

        function allTeacherOptions(selectedName) {
            var html = '<option value="">-- Teacher --</option>';
            var found = false;
            ALL_TEACHERS.forEach(function(t) {
                if (!t.name) return;
                if (t.name === selectedName) found = true;
                html += '<option value="' + allEsc(t.name) + '"' + (t.name === selectedName ? ' selected' : '') + '>' + allEsc(t.name) + '</option>';
            });
            if (selectedName && !found) {
                html += '<option value="' + allEsc(selectedName) + '" selected>' + allEsc(selectedName) + '</option>';
            }
            return html;
        }

        function allRowHtml(classId, subjectId, startT, endT, teacher, room, isBreak) {
            if (isBreak) {
                return '<div class="bulk-row all-row is-break" data-break="1">' +
                    '<div class="row-idx"></div>' +
                    '<div><select class="all-subject"><option value="0" selected>&mdash; Break / Tiffin &mdash;</option></select></div>' +
                    '<div><input type="time" class="all-start" value="' + allEsc(startT || '10:00') + '"></div>' +
                    '<div><input type="time" class="all-end" value="' + allEsc(endT || '10:40') + '"></div>' +
                    '<div class="col-teacher"><input type="text" class="all-teacher" value="" placeholder="—" disabled></div>' +
                    '<div class="col-room"><input type="text" class="all-room" value="' + allEsc(room || '') + '" placeholder="Room"></div>' +
                    '<div style="text-align:center;"><button type="button" class="btn-row-del" onclick="allRemoveRow(this)" title="Remove row"><i class="fa-solid fa-xmark"></i></button></div>' +
                    '</div>';
            }
            return '<div class="bulk-row all-row" data-break="0">' +
                '<div class="row-idx"></div>' +
                '<div><select class="all-subject">' + allSubjectOptions(classId, subjectId) + '</select></div>' +
                '<div><input type="time" class="all-start" value="' + allEsc(startT || '09:00') + '"></div>' +
                '<div><input type="time" class="all-end" value="' + allEsc(endT || '09:40') + '"></div>' +
                '<div class="col-teacher"><select class="all-teacher">' + allTeacherOptions(teacher || '') + '</select></div>' +
                '<div class="col-room"><input type="text" class="all-room" value="' + allEsc(room || '') + '" placeholder="Room"></div>' +
                '<div style="text-align:center;"><button type="button" class="btn-row-del" onclick="allRemoveRow(this)" title="Remove row"><i class="fa-solid fa-xmark"></i></button></div>' +
                '</div>';
        }

        function allBlockHtml(g) {
            var rowsHtml = '';
            (g.rows || []).forEach(function(r) {
                rowsHtml += allRowHtml(g.class_id, r.subject_id, r.start_time, r.end_time, r.teacher, r.room_no, !!r.is_break);
            });
            return '<div class="all-block" data-class-id="' + g.class_id + '" data-section-id="' + g.section_id + '" data-day="' + allEsc(g.day) + '" data-class-name="' + allEsc(g.class_name) + '" data-section-name="' + allEsc(g.section_name) + '">' +
                '<div class="all-block-head">' +
                    '<div class="all-block-title">' +
                        '<i class="fa-solid fa-graduation-cap"></i>' +
                        '<span>' + allEsc(g.class_name || ('Class #' + g.class_id)) + ' (' + allEsc(g.section_name || ('Sec #' + g.section_id)) + ')</span>' +
                        '<span class="day-pill day-' + allEsc(String(g.day || '').toLowerCase()) + '">' + allEsc(g.day) + '</span>' +
                    '</div>' +
                    '<div class="all-block-actions">' +
                        '<button type="button" class="btn-mini btn-mini-amber" onclick="allAddRow(this, false)"><i class="fa-solid fa-plus"></i> Period</button>' +
                        '<button type="button" class="btn-mini btn-mini-emerald" onclick="allAddRow(this, true)"><i class="fa-solid fa-mug-hot"></i> Break</button>' +
                        '<button type="button" class="btn-mini btn-mini-red" onclick="allClearRows(this)"><i class="fa-solid fa-eraser"></i> Clear</button>' +
                    '</div>' +
                '</div>' +
                '<div class="all-rows-wrap">' +
                    '<div class="bulk-row row-head">' +
                        '<div>#</div><div>Subject</div><div>Start</div><div>End</div><div>Teacher</div><div>Room</div><div></div>' +
                    '</div>' +
                    '<div class="all-rows-body">' + rowsHtml + '</div>' +
                '</div>' +
            '</div>';
        }

        function allRenderAll() {
            var wrap = document.getElementById('allBlocksWrap');
            var html = '';
            ALL_GROUPS.forEach(function(g) { html += allBlockHtml(g); });
            wrap.innerHTML = html;
            document.querySelectorAll('.all-block').forEach(function(b) { allRenumberBlock(b); });
            allSyncAddSections();
            allApplyFilters();
        }

        function allRenumberBlock(block) {
            var body = block.querySelector('.all-rows-body');
            if (!body) return;
            var rows = body.querySelectorAll('.all-row');
            rows.forEach(function(row, i) {
                var idx = row.querySelector('.row-idx');
                if (idx) idx.textContent = (i + 1);
            });
            var empty = block.querySelector('.all-empty-note');
            if (rows.length === 0) {
                if (!empty) {
                    var note = document.createElement('div');
                    note.className = 'all-empty-note';
                    note.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> No rows left — on Save All this routine block will be cleared (all existing periods deleted).';
                    body.appendChild(note);
                }
            } else if (empty) {
                empty.parentNode.removeChild(empty);
            }
        }

        function allAddRow(btn, isBreak) {
            var block = btn.closest('.all-block');
            if (!block) return;
            var body = block.querySelector('.all-rows-body');
            var rows = body.querySelectorAll('.all-row');
            var startT = '09:00';
            if (rows.length) {
                var last = rows[rows.length - 1];
                startT = last.querySelector('.all-start').value || '09:40';
            }
            var endT = allMinToTime(allTimeToMin(startT) + 40);
            if (isBreak) startT = startT || '10:00';
            var tmp = document.createElement('div');
            tmp.innerHTML = allRowHtml(block.getAttribute('data-class-id'), '', startT, endT, '', '', !!isBreak);
            var row = tmp.firstChild;
            body.appendChild(row);
            allRenumberBlock(block);
            allUpdateAnalytics();
            var focusEl = row.querySelector('.all-start');
            if (focusEl) focusEl.focus();
        }

        function allRemoveRow(btn) {
            var row = btn.closest('.all-row');
            if (!row) return;
            var block = row.closest('.all-block');
            row.parentNode.removeChild(row);
            if (block) allRenumberBlock(block);
            allUpdateAnalytics();
        }

        function allClearRows(btn) {
            var block = btn.closest('.all-block');
            if (!block) return;
            if (!confirm('Remove all rows from this class/section/day routine? When you press Save All, this routine will be cleared.')) return;
            var body = block.querySelector('.all-rows-body');
            body.innerHTML = '';
            allRenumberBlock(block);
            allUpdateAnalytics();
        }

        function allSyncAddSections() {
            var cls = String(document.getElementById('addClass').value || '');
            var sel = document.getElementById('addSection');
            var cur = String(sel.value || '');
            if (!cls) {
                sel.innerHTML = '<option value="">-- Select Class First --</option>';
                return;
            }
            var html = '<option value="">-- Section --</option>';
            var seen = {};
            ALL_SECTIONS.forEach(function(s) {
                if (String(s.class_id) !== cls) return;
                var nm = String(s.name || '').trim().toLowerCase();
                if (seen[nm]) return;
                seen[nm] = true;
                var stuCnt = (typeof ALL_SECTION_COUNTS !== 'undefined' && ALL_SECTION_COUNTS[String(s.id)] !== undefined) ? parseInt(ALL_SECTION_COUNTS[String(s.id)], 10) : -1;
                var warn = (stuCnt === 0) ? ' (0 students — empty!)' : (stuCnt > 0 ? ' (' + stuCnt + ' students)' : '');
                html += '<option value="' + s.id + '" data-students="' + stuCnt + '"' + (String(s.id) === cur ? ' selected' : '') + '>' + allEsc(s.name + warn) + '</option>';
            });
            sel.innerHTML = html;
        }

        function allAddBlock() {
            var cid = document.getElementById('addClass').value;
            var sid = document.getElementById('addSection').value;
            var day = document.getElementById('addDay').value;
            if (!cid || !sid || !day) { alert('Please choose class, section and day to add a routine block.'); return; }
            if (typeof ALL_SECTION_COUNTS !== 'undefined' && ALL_SECTION_COUNTS[String(sid)] === 0) {
                if (!confirm('Warning: এই section-এ 0 জন student আছে (খালি section)। তবুও কি routine block যোগ করতে চান?')) return;
            }
            var existing = document.querySelector('.all-block[data-class-id="' + cid + '"][data-section-id="' + sid + '"][data-day="' + day + '"]');
            if (existing) {
                existing.classList.remove('filtered-out');
                document.getElementById('filterClass').value = '';
                document.getElementById('filterDay').value = '';
                allApplyFilters();
                existing.scrollIntoView({ behavior: 'smooth', block: 'center' });
                alert('This class/section/day block already exists — edit its rows below.');
                return;
            }
            var clsName = '', secName = '';
            ALL_CLASSES.forEach(function(c) { if (String(c.id) === String(cid)) clsName = c.name; });
            ALL_SECTIONS.forEach(function(s) { if (String(s.id) === String(sid)) secName = s.name; });
            var g = {
                class_id: parseInt(cid, 10),
                class_name: clsName,
                section_id: parseInt(sid, 10),
                section_name: secName,
                day: day,
                rows: [{ subject_id: 0, start_time: '09:00', end_time: '09:40', teacher: '', room_no: '', is_break: false }]
            };
            var tmp = document.createElement('div');
            tmp.innerHTML = allBlockHtml(g);
            var block = tmp.firstChild;
            document.getElementById('allBlocksWrap').appendChild(block);
            document.getElementById('filterClass').value = '';
            document.getElementById('filterDay').value = '';
            allRenumberBlock(block);
            allApplyFilters();
            block.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function allApplyFilters() {
            var cls = document.getElementById('filterClass').value;
            var day = document.getElementById('filterDay').value;
            document.querySelectorAll('.all-block').forEach(function(b) {
                var show = (!cls || String(b.getAttribute('data-class-id')) === String(cls)) &&
                           (!day || b.getAttribute('data-day') === day);
                b.classList.toggle('filtered-out', !show);
            });
            allUpdateAnalytics();
        }

        function allVisibleBlocks() {
            return Array.prototype.slice.call(document.querySelectorAll('.all-block:not(.filtered-out)'));
        }

        function allCollectBlockRows(block) {
            var rows = [];
            block.querySelectorAll('.all-row').forEach(function(row) {
                var isBreak = row.getAttribute('data-break') === '1';
                var subjEl = row.querySelector('.all-subject');
                var startEl = row.querySelector('.all-start');
                var endEl = row.querySelector('.all-end');
                var teachEl = row.querySelector('.all-teacher');
                var roomEl = row.querySelector('.all-room');
                var rowData = {
                    subject_id: isBreak ? 0 : (subjEl ? subjEl.value : ''),
                    start_time: startEl ? startEl.value : '',
                    end_time: endEl ? endEl.value : '',
                    teacher_name: (isBreak || !teachEl) ? '' : teachEl.value,
                    room_no: roomEl ? roomEl.value : '',
                    is_break: isBreak
                };
                if (!rowData.start_time && !rowData.end_time && !rowData.subject_id) return;
                rows.push(rowData);
            });
            return rows;
        }

        function allFindConflicts() {
            var visibleKeys = {};
            var active = [];
            allVisibleBlocks().forEach(function(b) {
                var key = b.getAttribute('data-class-id') + '|' + b.getAttribute('data-section-id') + '|' + b.getAttribute('data-day');
                visibleKeys[key] = true;
                var clsId = b.getAttribute('data-class-id');
                var secId = b.getAttribute('data-section-id');
                var day = b.getAttribute('data-day');
                var clsName = b.getAttribute('data-class-name') || ('Class #' + clsId);
                var secName = b.getAttribute('data-section-name') || ('Sec #' + secId);
                allCollectBlockRows(b).forEach(function(r) {
                    if (!r.teacher_name || !r.start_time || !r.end_time || r.end_time <= r.start_time) return;
                    active.push({
                        class_id: clsId, day: day, teacher: r.teacher_name,
                        start: r.start_time, end: r.end_time,
                        label: clsName + ' (' + secName + ')'
                    });
                });
            });
            // Filtered-out blocks are not submitted, so include their original saved rows to detect conflicts with them.
            ALL_GROUPS.forEach(function(g) {
                var key = g.class_id + '|' + g.section_id + '|' + g.day;
                if (visibleKeys[key]) return;
                (g.rows || []).forEach(function(r) {
                    var isBreak = !!r.is_break;
                    if (isBreak || !r.teacher || !r.start_time || !r.end_time || r.end_time <= r.start_time) return;
                    active.push({
                        class_id: String(g.class_id), day: g.day, teacher: r.teacher,
                        start: r.start_time, end: r.end_time,
                        label: (g.class_name || ('Class #' + g.class_id)) + ' (' + (g.section_name || ('Sec #' + g.section_id)) + ')'
                    });
                });
            });

            var msgs = [];
            for (var i = 0; i < active.length; i++) {
                for (var j = i + 1; j < active.length; j++) {
                    var a = active[i], b = active[j];
                    if (!a.teacher || a.teacher !== b.teacher) continue;
                    if (a.day !== b.day) continue;
                    if (String(a.class_id) === String(b.class_id)) continue;
                    if (a.start < b.end && a.end > b.start) {
                        msgs.push(a.teacher + ' is double-booked on ' + a.day + ' ' + a.start + '–' + a.end + ': ' + a.label + ' vs ' + b.label + '.');
                    }
                }
            }
            return msgs.filter(function(v, idx) { return msgs.indexOf(v) === idx; });
        }

        function allUpdateAnalytics() {
            var visible = allVisibleBlocks();
            var hidden = document.querySelectorAll('.all-block.filtered-out').length;
            var rows = 0;
            visible.forEach(function(b) { rows += b.querySelectorAll('.all-row').length; });
            var sum = document.getElementById('allSummary');
            if (sum) {
                sum.innerHTML = '<b>' + visible.length + '</b> visible routine block(s), <b>' + rows + '</b> period row(s) will be saved' + (hidden ? ' • <b>' + hidden + '</b> filtered-out block(s) untouched' : '') + '.';
            }
            var conflicts = allFindConflicts();
            var box = document.getElementById('allConflictBox');
            if (conflicts.length) {
                box.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> <strong>Teacher conflict warning (before Save All)</strong><ul><li>' + conflicts.slice(0, 10).map(allEsc).join('</li><li>') + '</li></ul>';
                box.classList.add('show');
            } else {
                box.classList.remove('show');
                box.innerHTML = '';
            }
        }

        function allSubmitForm() {
            var blocks = allVisibleBlocks();
            if (!blocks.length) { alert('No visible routine blocks to save. Clear the filter to see blocks.'); return false; }

            var bad = false, emptyBlocks = 0;
            blocks.forEach(function(block) {
                var rows = block.querySelectorAll('.all-row');
                if (!rows.length) emptyBlocks++;
                rows.forEach(function(row) {
                    var st = row.querySelector('.all-start').value;
                    var en = row.querySelector('.all-end').value;
                    if (!st || !en || en <= st) bad = true;
                });
            });
            if (bad) { alert('Every row needs a valid start and end time (end time must be after start time).'); return false; }

            var conflicts = allFindConflicts();
            if (conflicts.length) {
                var proceed = confirm('Teacher conflict warning:\n\n- ' + conflicts.slice(0, 6).join('\n- ') + '\n\nDo you want to save anyway?');
                if (!proceed) return false;
            }
            if (emptyBlocks > 0) {
                if (!confirm(emptyBlocks + ' visible routine block(s) have no rows. Saving will clear their existing routine(s). Continue?')) return false;
            }

            // Build payload inputs from visible blocks only.
            var payload = document.getElementById('allPayload');
            payload.innerHTML = '';
            function addHidden(name, value) {
                var inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = name;
                inp.value = value;
                payload.appendChild(inp);
            }
            var gi = 0;
            blocks.forEach(function(block) {
                addHidden('groups[' + gi + '][class_id]', block.getAttribute('data-class-id'));
                addHidden('groups[' + gi + '][section_id]', block.getAttribute('data-section-id'));
                addHidden('groups[' + gi + '][day]', block.getAttribute('data-day'));
                var rows = allCollectBlockRows(block);
                rows.forEach(function(r, ri) {
                    var base = 'groups[' + gi + '][rows][' + ri + ']';
                    addHidden(base + '[subject_id]', r.is_break ? '0' : r.subject_id);
                    addHidden(base + '[start_time]', r.start_time);
                    addHidden(base + '[end_time]', r.end_time);
                    addHidden(base + '[teacher_name]', r.teacher_name);
                    addHidden(base + '[room_no]', r.room_no);
                    addHidden(base + '[is_break]', r.is_break ? '1' : '0');
                });
                gi++;
            });
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            allRenderAll();
        });
        document.addEventListener('input', function(e) {
            if (e.target && e.target.closest && e.target.closest('.all-block')) allUpdateAnalytics();
        });
        document.addEventListener('change', function(e) {
            if (e.target && e.target.closest && e.target.closest('.all-block')) allUpdateAnalytics();
        });
    </script>
</body>
</html>
