<?php
$config = array(
    'doc_type'      => 'question_paper',
    'table'         => 'institution_question_papers',
    'upload_subdir' => 'question_papers',
    'route'         => 'question_paper',
    'print_route'   => 'question_paper_print',
    'label'         => 'Question Paper',
    'label_plural'  => 'Question Papers',
    'list_label'    => 'List Question Paper',
    'add_label'     => 'Add Question Paper',
    'icon'          => 'fa-file-pen',
    'page_title'    => 'Question Paper Management'
);
$base_route = 'institution/question_paper';
$print_route = 'question_paper_print';
$page_heading = 'Question Paper Management';
$page_sub = 'Create exam question papers in the rich editor or add a Google Drive PDF link, then preview and print directly as PDF.';

$total_docs = is_array($docs) ? count($docs) : 0;
$editor_count = 0;
$pdf_count = 0;
$class_set = array();
foreach ((array)$docs as $d) {
    if (($d->content_type ?? '') === 'pdf') {
        $pdf_count++;
    } else {
        $editor_count++;
    }
    if (!empty($d->class_id)) {
        $class_set[intval($d->class_id)] = true;
    }
}
$classes_covered = count($class_set);

$docs_json = array();
foreach ((array)$docs as $d) {
    $docs_json[] = array(
        'id'            => intval($d->id),
        'title'         => (string)($d->title ?? ''),
        'class_id'      => intval($d->class_id ?? 0),
        'section_id'    => intval($d->section_id ?? 0),
        'subject_id'    => intval($d->subject_id ?? 0),
        'exam_id'       => intval($d->exam_id ?? 0),
        'exam_name'     => (string)($d->exam_name ?? ''),
        'academic_year' => (string)($d->academic_year ?? ''),
        'full_marks'    => (string)($d->full_marks ?? ''),
        'duration'      => (string)($d->duration ?? ''),
        'description'   => (string)($d->description ?? ''),
        'content_type'  => (string)($d->content_type ?? 'editor'),
        'editor_mode'   => (strtolower((string)($d->editor_mode ?? 'visual')) === 'html') ? 'html' : 'visual',
        'content_html'  => (string)($d->content_html ?? ''),
        'file_path'     => (string)($d->file_path ?? ''),
        'file_name'     => (string)($d->file_name ?? ''),
        'file_size'     => (string)($d->file_size ?? ''),
        'drive_link'    => (string)($d->drive_link ?? ''),
        'page_size'     => strtolower((string)($d->page_size ?? 'a4')),
        'page_orientation' => strtolower((string)($d->page_orientation ?? 'portrait')),
        'page_margin'   => strtolower((string)($d->page_margin ?? 'normal'))
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => $page_heading, 'institution' => $institution)); ?>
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
            --shadow-hover: 0 10px 25px -3px rgba(15, 23, 42, 0.08);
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
            margin-bottom: 24px;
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

        .page-header-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-list-option {
            background: #ffffff;
            color: #334155;
            border: 1.5px solid var(--border-soft);
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-list-option.active,
        .btn-list-option:hover {
            background: #fffbeb;
            border-color: #f59e0b;
            color: #b45309;
        }

        .btn-top-add {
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

        .btn-top-add:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4);
            color: #ffffff;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .stat-icon-amber { background: #fffbeb; color: #d97706; }
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
        .stat-icon-rose { background: #fef2f2; color: #dc2626; }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .filter-panel-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            padding: 18px 22px;
            margin-bottom: 24px;
        }

        .filter-form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)) 120px 100px;
            gap: 16px;
            align-items: flex-end;
        }

        @media (max-width: 900px) {
            .filter-form-grid { grid-template-columns: 1fr; }
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-label .req { color: #dc2626; margin-left: 2px; }

        .form-control-custom {
            width: 100%;
            height: 42px;
            padding: 8px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--brand-dark);
            background: #ffffff;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        textarea.form-control-custom {
            height: auto;
            min-height: 74px;
            padding: 10px 14px;
            resize: vertical;
            line-height: 1.5;
        }

        .btn-filter {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            height: 42px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-filter:hover { box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3); }

        .btn-reset {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid var(--border-soft);
            height: 42px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-reset:hover { background: #e2e8f0; color: var(--brand-dark); }

        .content-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .content-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            background: #ffffff;
        }

        .card-title-group h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title-group p {
            font-size: 12.5px;
            color: var(--text-muted);
            margin: 3px 0 0 0;
        }

        .search-box-wrap {
            position: relative;
            min-width: 250px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .search-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .doc-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .doc-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .doc-table td {
            padding: 15px 18px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: var(--brand-dark);
            vertical-align: middle;
        }

        .doc-table tr:hover { background-color: #fafbfc; }

        .doc-title-cell {
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .doc-desc-sub {
            font-size: 12px;
            font-weight: 500;
            color: #64748b;
            margin-top: 3px;
            max-width: 280px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .badge-doc {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .badge-editor { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .badge-html { background: #f5f3ff; color: #6d28d9; border: 1px solid #ddd6fe; }
        .badge-pdf { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        .meta-chip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            display: inline-block;
            margin: 2px 3px 2px 0;
        }

        .meta-muted {
            color: #94a3b8;
            font-size: 12.5px;
            font-weight: 600;
        }

        .act-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 12px;
            text-decoration: none;
        }

        .act-print { background: #e0f2fe; color: #0369a1; margin-right: 5px; }
        .act-print:hover { background: #bae6fd; color: #075985; }
        .act-edit { background: #fef3c7; color: #d97706; margin-right: 5px; }
        .act-edit:hover { background: #fde68a; }
        .act-del { background: #fee2e2; color: #dc2626; }
        .act-del:hover { background: #fecaca; }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #fffbeb;
            color: #d97706;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
        }

        /* Choice / Add / Edit Modal */
        .doc-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.62);
            backdrop-filter: blur(4px);
            z-index: 1080;
            align-items: center;
            justify-content: center;
            padding: 12px;
            box-sizing: border-box;
            overflow: hidden;
        }

        .doc-modal-overlay.active {
            display: flex;
            animation: sqFadeIn 0.2s ease-out;
        }

        .doc-modal-box {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 920px;
            max-height: 95vh;
            max-height: 95dvh;
            min-height: 0;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.32);
            overflow: hidden;
            animation: sqSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        #docChoiceView {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            min-height: 0;
            max-height: 95vh;
            max-height: 95dvh;
            overflow: hidden;
        }

        #docForm {
            min-height: 0;
            max-height: 95vh;
            max-height: 95dvh;
            overflow: hidden;
        }

        .doc-modal-box.choice-modal {
            max-width: 860px;
        }

        .doc-modal-box.fullscreen-mode {
            max-width: 98vw;
            height: 96vh;
            max-height: 96vh;
        }

        .doc-modal-box.html-code-active {
            max-width: 96vw;
            height: 95vh;
            height: 95dvh;
        }

        /* Visual / HTML Mode Toggle */
        .editor-mode-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 8px;
        }

        .editor-mode-header .form-label {
            margin-bottom: 0;
        }

        .editor-mode-toggle {
            display: inline-flex;
            align-items: center;
            background: #f1f5f9;
            border: 1px solid var(--border-soft);
            border-radius: 10px;
            padding: 3px;
            gap: 3px;
        }

        .mode-toggle-btn {
            border: none;
            background: transparent;
            color: #475569;
            font-size: 12.5px;
            font-weight: 700;
            padding: 6px 13px;
            border-radius: 7px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .mode-toggle-btn:hover {
            color: #0f172a;
        }

        .mode-toggle-btn.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.12);
        }

        .mode-toggle-btn.active[data-editor-tab="html"] {
            background: #1e293b;
            color: #f8fafc;
        }

        .html-preserved-banner {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 12px;
            background: #fffbeb;
            border-bottom: 1px solid #fcd34d;
            color: #92400e;
            font-size: 12px;
            font-weight: 600;
        }

        .html-preserved-banner.show {
            display: flex;
        }

        .html-preserved-banner button {
            border: 1px solid #f59e0b;
            background: #ffffff;
            color: #92400e;
            border-radius: 6px;
            padding: 3px 9px;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        /* HTML Code Editor + Live A4 Preview */
        .html-workspace {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 1px minmax(0, 1fr);
            gap: 0;
            background: #e8edf3;
            min-height: 540px;
        }

        .html-workspace-divider {
            background: linear-gradient(180deg, #cbd5e1 0%, #94a3b8 50%, #cbd5e1 100%);
            width: 1px;
        }

        .fullscreen-mode .html-workspace {
            min-height: 64vh;
        }

        @media (max-width: 1080px) {
            .html-workspace {
                grid-template-columns: 1fr;
            }
            .html-workspace-divider {
                width: 100%;
                height: 1px;
                background: #cbd5e1;
            }
            .html-code-wrap,
            .html-preview-stage {
                min-height: 340px;
                max-height: 440px;
            }
        }

        .html-code-pane {
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: #0f172a;
        }

        .html-pane-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            padding: 9px 14px;
            background: #162033;
            border-bottom: 1px solid #293548;
            color: #e2e8f0;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .html-pane-bar.light {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            color: #1e293b;
        }

        .html-pane-title {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-width: 0;
        }

        .html-pane-pill {
            font-size: 10px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 999px;
            background: rgba(245, 158, 11, 0.16);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.35);
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .html-pane-actions {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }

        .html-zoom-group {
            display: inline-flex;
            align-items: center;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            overflow: hidden;
        }

        .html-zoom-btn {
            border: none;
            background: transparent;
            color: #334155;
            width: 26px;
            height: 24px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .html-zoom-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .html-zoom-readout {
            min-width: 40px;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            color: #0f172a;
            border-left: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            padding: 0 5px;
            line-height: 24px;
            font-variant-numeric: tabular-nums;
        }

        .html-mini-btn {
            border: 1px solid #334155;
            background: #0f172a;
            color: #e2e8f0;
            border-radius: 7px;
            padding: 4px 9px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.15s ease;
        }

        .html-mini-btn:hover {
            background: #1e293b;
            border-color: #475569;
            color: #ffffff;
        }

        .html-mini-btn.light {
            border-color: #cbd5e1;
            background: #ffffff;
            color: #334155;
        }

        .html-mini-btn.light:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .html-mini-btn.light.active {
            background: #fffbeb;
            border-color: #f59e0b;
            color: #b45309;
        }

        /* Code editor with line numbers + syntax highlight overlay */
        .html-code-wrap {
            position: relative;
            display: flex;
            flex: 1 1 auto;
            height: 58vh;
            min-height: 360px;
            max-height: 680px;
            background: #0f172a;
            overflow: hidden;
        }

        .fullscreen-mode .html-code-wrap {
            height: 66vh;
            max-height: none;
            min-height: 400px;
        }

        .html-line-numbers {
            flex-shrink: 0;
            width: 44px;
            padding: 14px 8px 14px 6px;
            background: #0b1220;
            border-right: 1px solid #1e293b;
            color: #64748b;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono', 'Courier New', monospace;
            font-size: 12.5px;
            line-height: 1.65;
            text-align: right;
            user-select: none;
            overflow: hidden;
            white-space: pre;
            box-sizing: border-box;
            font-variant-numeric: tabular-nums;
        }

        .html-code-stack {
            position: relative;
            flex: 1;
            min-width: 0;
            overflow: hidden;
        }

        .html-syntax-highlight,
        .html-code-textarea {
            margin: 0;
            padding: 14px 16px;
            border: 0;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono', 'Courier New', monospace;
            font-size: 12.5px;
            line-height: 1.65;
            tab-size: 2;
            white-space: pre;
            word-wrap: normal;
            overflow: auto;
            box-sizing: border-box;
            letter-spacing: 0;
        }

        .html-syntax-highlight {
            position: absolute;
            inset: 0;
            color: #e2e8f0;
            pointer-events: none;
            overflow: hidden;
            z-index: 1;
        }

        .html-code-textarea {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            outline: none;
            resize: none;
            background: transparent;
            color: transparent;
            caret-color: #f8fafc;
            -webkit-text-fill-color: transparent;
            z-index: 2;
        }

        .html-code-textarea::selection {
            background: rgba(56, 189, 248, 0.28);
            color: transparent;
            -webkit-text-fill-color: transparent;
        }

        .html-code-textarea::placeholder {
            color: #475569;
            -webkit-text-fill-color: #475569;
        }

        /* Syntax highlight token colors */
        .tok-comment { color: #64748b; font-style: italic; }
        .tok-tag { color: #38bdf8; font-weight: 600; }
        .tok-bracket { color: #94a3b8; }
        .tok-attr { color: #fbbf24; }
        .tok-val { color: #86efac; }
        .tok-entity { color: #f472b6; }
        .tok-css-sel { color: #c084fc; }
        .tok-css-prop { color: #7dd3fc; }
        .tok-css-val { color: #fde68a; }
        .tok-css-rule { color: #fb7185; font-weight: 700; }

        .html-preview-pane {
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: #e8edf3;
        }

        .html-preview-stage {
            flex: 1 1 auto;
            overflow: auto;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            height: 58vh;
            min-height: 360px;
            max-height: 680px;
            background-color: #e8edf3;
            background-image: radial-gradient(#cbd5e1 0.85px, transparent 0.85px);
            background-size: 16px 16px;
            -webkit-overflow-scrolling: touch;
        }

        .fullscreen-mode .html-preview-stage {
            height: 66vh;
            max-height: none;
            min-height: 400px;
        }

        .html-preview-scale-wrap {
            position: relative;
            flex-shrink: 0;
            border-radius: 3px;
            box-shadow: 0 12px 34px -6px rgba(15, 23, 42, 0.22), 0 2px 6px rgba(15, 23, 42, 0.08);
            background: #ffffff;
        }

        .html-preview-frame {
            border: 0;
            display: block;
            background: #ffffff;
            border-radius: 3px;
            transform-origin: top left;
        }

        .doc-modal-header {
            position: sticky;
            top: 0;
            z-index: 20;
            padding: 15px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid var(--border-soft);
            background: #ffffff;
            flex-shrink: 0;
        }

        .doc-modal-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .doc-modal-header-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .doc-modal-close {
            background: #f1f5f9;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            color: #64748b;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.15s ease;
        }

        .doc-modal-close:hover { background: #e2e8f0; color: #0f172a; }

        .doc-modal-body {
            padding: 20px 22px;
            overflow-y: auto;
            overflow-x: hidden;
            flex: 1 1 auto;
            min-height: 0;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
        }

        .doc-modal-footer {
            position: sticky;
            bottom: 0;
            z-index: 20;
            padding: 13px 22px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            flex-shrink: 0;
        }

        @media (max-width: 640px) {
            .doc-modal-overlay {
                padding: 6px;
            }
            .doc-modal-box,
            .doc-modal-box.html-code-active {
                max-width: 100%;
                max-height: 96vh;
                max-height: 96dvh;
                border-radius: 12px;
            }
            .doc-modal-header {
                padding: 12px 14px;
                flex-wrap: wrap;
            }
            .doc-modal-body {
                padding: 14px;
            }
            .doc-modal-footer {
                padding: 10px 14px;
            }
            .doc-footer-right {
                width: 100%;
                justify-content: flex-end;
            }
            .html-code-wrap,
            .html-preview-stage {
                height: 320px;
                min-height: 260px;
                max-height: 380px;
            }
        }

        .doc-footer-right {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: auto;
            flex-wrap: wrap;
        }

        .btn-ghost-modal {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            color: #475569;
            padding: 9px 16px;
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .btn-ghost-modal:hover { background: #f1f5f9; color: #0f172a; }

        .btn-amber-modal {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            transition: all 0.15s ease;
        }

        .btn-amber-modal:hover { filter: brightness(1.03); transform: translateY(-1px); }

        .btn-emerald-modal {
            background: linear-gradient(135deg, #059669, #047857);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
            transition: all 0.15s ease;
        }

        .btn-emerald-modal:hover { filter: brightness(1.03); transform: translateY(-1px); }

        /* Choice cards */
        .choice-intro {
            text-align: center;
            margin-bottom: 20px;
        }

        .choice-intro h3 {
            font-size: 19px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 6px 0;
        }

        .choice-intro p {
            font-size: 13px;
            color: #64748b;
            margin: 0;
        }

        .choice-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        @media (max-width: 720px) {
            .choice-grid { grid-template-columns: 1fr; }
        }

        .choice-card {
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px 20px;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            gap: 12px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .choice-card:hover {
            border-color: #f59e0b;
            box-shadow: 0 10px 28px -8px rgba(245, 158, 11, 0.25);
            transform: translateY(-2px);
        }

        .choice-card.card-pdf:hover {
            border-color: #dc2626;
            box-shadow: 0 10px 28px -8px rgba(220, 38, 38, 0.2);
        }

        .choice-card-top {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .choice-icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .choice-icon.editor { background: #eff6ff; color: #2563eb; }
        .choice-icon.pdf { background: #fef2f2; color: #dc2626; }

        .choice-card h4 {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 3px 0;
        }

        .choice-card .bn-sub {
            font-size: 12.5px;
            color: #b45309;
            font-weight: 700;
        }

        .choice-card p {
            font-size: 13px;
            color: #475569;
            line-height: 1.55;
            margin: 0;
        }

        .choice-points {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 7px;
            font-size: 12.5px;
            color: #334155;
            font-weight: 600;
        }

        .choice-points li {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .choice-points li i { color: #10b981; font-size: 12px; }
        .card-pdf .choice-points li i { color: #ef4444; }

        .choice-select-btn {
            margin-top: auto;
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            border: none;
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .choice-select-btn.editor-btn {
            background: #2563eb;
            color: #ffffff;
        }

        .choice-select-btn.editor-btn:hover { background: #1d4ed8; }

        .choice-select-btn.pdf-btn {
            background: #dc2626;
            color: #ffffff;
        }

        .choice-select-btn.pdf-btn:hover { background: #b91c1c; }

        /* Form grids inside modal */
        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 14px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-bottom: 14px;
        }

        @media (max-width: 700px) {
            .form-grid-3, .form-grid-2 { grid-template-columns: 1fr; }
        }

        /* Rich text editor */
        .editor-shell {
            border: 1.5px solid var(--border-soft);
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
        }

        .editor-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
            padding: 8px 10px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border-soft);
        }

        .ed-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border: 1px solid transparent;
            background: transparent;
            color: #334155;
            border-radius: 7px;
            cursor: pointer;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: all 0.15s ease;
        }

        .ed-btn:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .ed-btn.active-tool { background: #fef3c7; color: #b45309; }

        .ed-select {
            height: 32px;
            padding: 0 8px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            background: #ffffff;
            color: #334155;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            outline: none;
        }

        .ed-sep {
            width: 1px;
            height: 22px;
            background: #e2e8f0;
            margin: 0 3px;
        }

        .editor-surface {
            position: relative;
            z-index: 1;
            box-sizing: border-box;
            width: var(--page-w, 794px);
            min-height: var(--page-h, 1123px);
            padding: var(--page-mt, 60px) var(--page-mr, 57px) var(--page-mb, 53px) var(--page-ml, 57px);
            outline: none;
            font-family: 'Noto Serif Bengali', 'Plus Jakarta Sans', sans-serif;
            font-size: 15px;
            line-height: 1.75;
            color: #0f172a;
            background: transparent;
            overflow-wrap: break-word;
        }

        .editor-pagebar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            background: #f1f5f9;
            border-bottom: 1px solid var(--border-soft);
            font-size: 12px;
            color: #475569;
        }

        .editor-pagebar-label {
            font-weight: 700;
            color: #334155;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .editor-pagebar .ed-select {
            height: 30px;
            font-size: 12px;
        }

        .editor-page-dims {
            margin-left: auto;
            font-weight: 700;
            color: #0f766e;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 20px;
            padding: 3px 10px;
            white-space: nowrap;
        }

        .editor-stage {
            background: #e2e8f0;
            padding: 18px 14px 24px;
            min-height: 360px;
            max-height: 540px;
            overflow: auto;
            position: relative;
        }

        .fullscreen-mode .editor-shell {
            display: flex;
            flex-direction: column;
        }

        .fullscreen-mode .editor-stage {
            max-height: none;
            min-height: 62vh;
        }

        .editor-pages {
            position: relative;
            margin: 0 auto;
            width: var(--page-w, 794px);
        }

        .editor-page-sheets {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        .editor-page-sheet {
            position: absolute;
            left: 0;
            right: 0;
            background: #ffffff;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.16), 0 0 0 1px rgba(15, 23, 42, 0.06);
            border-radius: 2px;
        }

        .editor-page-sheet .page-sheet-label {
            position: absolute;
            left: 12px;
            bottom: 5px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 10px;
            font-weight: 700;
            color: #94a3b8;
            letter-spacing: 0.02em;
        }

        .editor-surface > .sq-page-push {
            margin-top: var(--sq-push, 0px) !important;
        }

        .editor-surface.is-empty::before {
            content: attr(data-placeholder);
            position: absolute;
            top: var(--page-mt, 60px);
            left: var(--page-ml, 57px);
            right: var(--page-mr, 57px);
            color: #94a3b8;
            pointer-events: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13.5px;
        }

        .editor-surface img { max-width: 100%; height: auto; }

        .editor-surface h1 { font-size: 24px; font-weight: 800; margin: 12px 0 8px; }
        .editor-surface h2 { font-size: 20px; font-weight: 800; margin: 12px 0 8px; }
        .editor-surface h3 { font-size: 17px; font-weight: 800; margin: 10px 0 6px; }
        .editor-surface h4 { font-size: 15.5px; font-weight: 800; margin: 10px 0 6px; }
        .editor-surface p { margin: 0 0 8px 0; }
        .editor-surface ul, .editor-surface ol { margin: 6px 0 10px 22px; padding-left: 8px; }
        .editor-surface li { margin-bottom: 4px; }
        .editor-surface table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        .editor-surface th, .editor-surface td { border: 1px solid #cbd5e1; padding: 7px 10px; vertical-align: top; }
        .editor-surface hr { border: none; border-top: 1px solid #cbd5e1; margin: 12px 0; }

        .editor-statusbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 7px 12px;
            border-top: 1px solid var(--border-soft);
            background: #f8fafc;
            font-size: 11.5px;
            font-weight: 600;
            color: #64748b;
        }

        .editor-statusbar .bn-page-count {
            color: #1d4ed8;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 20px;
            padding: 2px 9px;
            white-space: nowrap;
        }

        .editor-statusbar .bn-note {
            color: #0f766e;
        }

        /* PDF upload dropzone */
        .pdf-dropzone {
            border: 2px dashed #cbd5e1;
            border-radius: 14px;
            padding: 28px 20px;
            text-align: center;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.2s ease;
            display: block;
        }

        .pdf-dropzone:hover,
        .pdf-dropzone.dragover {
            border-color: #f59e0b;
            background: #fffbeb;
        }

        .pdf-dropzone i {
            font-size: 36px;
            color: #dc2626;
            margin-bottom: 10px;
            display: block;
        }

        .pdf-dropzone .dz-title {
            font-size: 14.5px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .pdf-dropzone .dz-hint {
            font-size: 12.5px;
            color: #64748b;
            font-weight: 600;
        }

        .pdf-dropzone input[type="file"] {
            display: none;
        }

        .pdf-selected-box {
            display: none;
            margin-top: 12px;
            padding: 11px 14px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 10px;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #065f46;
        }

        .pdf-selected-box.show { display: flex; }

        .pdf-current-box {
            display: none;
            margin-bottom: 12px;
            padding: 11px 14px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #1e40af;
        }

        .pdf-current-box.show { display: block; }

        .drive-link-input-wrap {
            position: relative;
        }

        .drive-link-input-wrap > i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #dc2626;
            pointer-events: none;
        }

        .drive-link-input-wrap .form-control-custom {
            height: 46px;
            padding-left: 44px;
            font-size: 13.5px;
        }

        .mode-hint-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .mode-hint-badge.editor { background: #eff6ff; color: #1d4ed8; }
        .mode-hint-badge.pdf { background: #fef2f2; color: #b91c1c; }

        @keyframes sqFadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes sqSlideUp { from { transform: translateY(18px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    </style>
</head>
<body class="dashboard-body">
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <div class="main-wrapper">
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <main class="content-container">
            <!-- Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid <?php echo html_escape($config['icon']); ?>" style="color: #f59e0b;"></i>
                        <?php echo html_escape($page_heading); ?>
                    </h1>
                    <p class="page-subtitle"><?php echo html_escape($page_sub); ?></p>
                </div>
                <div class="page-header-actions">
                    <button type="button" class="btn-list-option active" onclick="focusListSection()">
                        <i class="fa-solid fa-list"></i> <?php echo html_escape($config['list_label']); ?>
                    </button>
                    <button type="button" class="btn-top-add" onclick="openDocChoiceModal()">
                        <i class="fa-solid fa-plus-circle"></i> <?php echo html_escape($config['add_label']); ?>
                    </button>
                </div>
            </div>

            <!-- Flash Notifications -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #10b981;"></i>
                    <span><?php echo html_escape($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 18px; color: #ef4444;"></i>
                    <span><?php echo html_escape($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- KPI Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_docs); ?></div>
                        <div class="stat-label">Total <?php echo html_escape($config['label_plural']); ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($editor_count); ?></div>
                        <div class="stat-label">Written in Editor</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-icon-rose">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($pdf_count); ?></div>
                        <div class="stat-label">Google Drive PDFs</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($classes_covered); ?></div>
                        <div class="stat-label">Classes Covered</div>
                    </div>
                </div>
            </div>

            <!-- Filter Panel -->
            <div class="filter-panel-card">
                <form method="GET" action="<?php echo site_url($base_route); ?>" class="filter-form-grid">
                    <div>
                        <label class="form-label">Class</label>
                        <select name="class_id" id="filterClass" class="form-control-custom">
                            <option value="">All Classes</option>
                            <?php if (!empty($classes)): ?>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo intval($c->id); ?>" <?php echo ($class_filter == $c->id) ? 'selected' : ''; ?>>
                                        <?php echo html_escape((string)($c->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Subject</label>
                        <select name="subject_id" id="filterSubject" class="form-control-custom">
                            <option value="">All Subjects</option>
                            <?php if (!empty($subjects)): ?>
                                <?php foreach ($subjects as $sb): ?>
                                    <option value="<?php echo intval($sb->id); ?>"
                                            data-class="<?php echo intval($sb->class_id ?? 0); ?>"
                                            <?php echo ($subject_filter == $sb->id) ? 'selected' : ''; ?>>
                                        <?php echo html_escape((string)($sb->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Creation Type</label>
                        <select name="content_type" class="form-control-custom">
                            <option value="">All Types</option>
                            <option value="editor" <?php echo ($type_filter === 'editor') ? 'selected' : ''; ?>>Written in Editor</option>
                            <option value="pdf" <?php echo ($type_filter === 'pdf') ? 'selected' : ''; ?>>Google Drive PDF</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn-filter" style="width: 100%;">
                            <i class="fa-solid fa-filter"></i> Filter
                        </button>
                    </div>
                    <div>
                        <a href="<?php echo site_url($base_route); ?>" class="btn-reset" style="width: 100%;">
                            <i class="fa-solid fa-rotate-left"></i> Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Documents List Card -->
            <div class="content-card" id="listSection">
                <div class="content-card-header">
                    <div class="card-title-group">
                        <h3>
                            <i class="fa-solid <?php echo html_escape($config['icon']); ?>" style="color: #f59e0b;"></i>
                            <?php echo html_escape($config['list_label']); ?>
                        </h3>
                        <p>View, edit, and print your saved <?php echo html_escape(strtolower($config['label_plural'])); ?> as PDF</p>
                    </div>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="docSearchInput" class="search-input" placeholder="Search title, class, subject..." onkeyup="filterDocTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="doc-table no-auto-enhance" id="docTable">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Class &amp; Section</th>
                                <th>Subject</th>
                                <th>Exam / Session</th>
                                <th>Marks / Time</th>
                                <th style="text-align: right; width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($docs)): ?>
                                <?php foreach ($docs as $doc): ?>
                                    <?php
                                    $is_pdf = (($doc->content_type ?? 'editor') === 'pdf');
                                    $search_blob = strtolower(implode(' ', array(
                                        (string)($doc->title ?? ''),
                                        (string)($doc->description ?? ''),
                                        (string)($doc->class_name ?? ''),
                                        (string)($doc->section_name ?? ''),
                                        (string)($doc->subject_name ?? ''),
                                        (string)($doc->exam_name ?? ''),
                                        (string)($doc->academic_year ?? ''),
                                        (string)($doc->full_marks ?? ''),
                                        (string)($doc->duration ?? '')
                                    )));
                                    ?>
                                    <tr class="doc-row-item" data-search="<?php echo html_escape($search_blob); ?>">
                                        <td>
                                            <div class="doc-title-cell">
                                                <?php if ($is_pdf): ?>
                                                    <i class="fa-solid fa-file-pdf" style="color: #dc2626; font-size: 16px; flex-shrink: 0;"></i>
                                                <?php else: ?>
                                                    <i class="fa-solid fa-file-lines" style="color: #2563eb; font-size: 16px; flex-shrink: 0;"></i>
                                                <?php endif; ?>
                                                <span><?php echo html_escape((string)($doc->title ?? '')); ?></span>
                                            </div>
                                            <?php if (!empty($doc->description)): ?>
                                                <div class="doc-desc-sub" title="<?php echo html_escape((string)$doc->description); ?>">
                                                    <?php echo html_escape((string)$doc->description); ?>
                                                </div>
                                            <?php elseif ($is_pdf): ?>
                                                <div class="doc-desc-sub">
                                                    <?php echo html_escape(!empty($doc->file_name) ? (string)$doc->file_name : 'Google Drive PDF'); ?>
                                                    <?php if (!empty($doc->file_size)): ?> &bull; <?php echo html_escape((string)$doc->file_size); ?><?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($is_pdf): ?>
                                                <span class="badge-doc badge-pdf"><i class="fa-brands fa-google-drive"></i> Drive PDF</span>
                                            <?php elseif (strtolower((string)($doc->editor_mode ?? 'visual')) === 'html'): ?>
                                                <span class="badge-doc badge-html"><i class="fa-solid fa-code"></i> HTML Code</span>
                                            <?php else: ?>
                                                <span class="badge-doc badge-editor"><i class="fa-solid fa-pen-nib"></i> Editor</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($doc->class_name)): ?>
                                                <span class="meta-chip"><i class="fa-solid fa-graduation-cap" style="color: #f59e0b; margin-right: 4px;"></i><?php echo html_escape((string)$doc->class_name); ?></span>
                                            <?php else: ?>
                                                <span class="meta-muted">All Classes</span>
                                            <?php endif; ?>
                                            <?php if (!empty($doc->section_name)): ?>
                                                <span class="meta-chip"><?php echo html_escape((string)$doc->section_name); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($doc->subject_name)): ?>
                                                <span style="font-weight: 700; color: #334155;"><?php echo html_escape((string)$doc->subject_name); ?></span>
                                            <?php else: ?>
                                                <span class="meta-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($doc->exam_name)): ?>
                                                <div style="font-weight: 700; color: #1e293b; font-size: 13px;"><?php echo html_escape((string)$doc->exam_name); ?></div>
                                            <?php endif; ?>
                                            <?php if (!empty($doc->academic_year)): ?>
                                                <span class="meta-chip" style="margin-top: 3px;">Session: <?php echo html_escape((string)$doc->academic_year); ?></span>
                                            <?php elseif (empty($doc->exam_name)): ?>
                                                <span class="meta-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($doc->full_marks) || !empty($doc->duration)): ?>
                                                <?php if (!empty($doc->full_marks)): ?>
                                                    <div style="font-weight: 700; font-size: 12.5px; color: #334155;"><i class="fa-solid fa-award" style="color: #f59e0b; margin-right: 4px;"></i>Marks: <?php echo html_escape((string)$doc->full_marks); ?></div>
                                                <?php endif; ?>
                                                <?php if (!empty($doc->duration)): ?>
                                                    <div style="font-weight: 600; font-size: 12px; color: #64748b; margin-top: 2px;"><i class="fa-regular fa-clock" style="margin-right: 4px;"></i><?php echo html_escape((string)$doc->duration); ?></div>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="meta-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <a href="<?php echo site_url('institution/' . $print_route . '/' . intval($doc->id)); ?>" target="_blank" rel="noopener" class="act-btn act-print" title="Preview &amp; Print PDF">
                                                <i class="fa-solid fa-print"></i>
                                            </a>
                                            <button type="button" class="act-btn act-edit" title="Edit" onclick="openEditDoc(<?php echo intval($doc->id); ?>)">
                                                <i class="fa-solid fa-pencil"></i>
                                            </button>
                                            <form method="POST" action="<?php echo site_url($base_route); ?>" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this <?php echo html_escape(strtolower($config['label'])); ?>?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo intval($doc->id); ?>">
                                                <button type="submit" class="act-btn act-del" title="Delete">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <i class="fa-solid <?php echo html_escape($config['icon']); ?>"></i>
                                            </div>
                                            <h4 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">No <?php echo html_escape($config['label']); ?> Created Yet</h4>
                                            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px 0;">
                                                Click below to write <?php echo html_escape(strtolower($config['label'])); ?> in the editor or add a Google Drive PDF link.
                                            </p>
                                            <button type="button" class="btn-top-add" onclick="openDocChoiceModal()">
                                                <i class="fa-solid fa-plus"></i> <?php echo html_escape($config['add_label']); ?>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <?php $this->load->view('institution/includes/footer'); ?>
    </div>

    <!-- Add / Edit Modal -->
    <div class="doc-modal-overlay" id="docModal">
        <div class="doc-modal-box choice-modal" id="docModalBox">
            <!-- Choice View -->
            <div id="docChoiceView">
                <div class="doc-modal-header">
                    <h3 class="doc-modal-title">
                        <i class="fa-solid <?php echo html_escape($config['icon']); ?>" style="color: #f59e0b;"></i>
                        <?php echo html_escape($config['add_label']); ?>
                    </h3>
                    <button type="button" class="doc-modal-close" onclick="closeDocModal()" aria-label="Close">&times;</button>
                </div>
                <div class="doc-modal-body">
                    <div class="choice-intro">
                        <h3>Choose How You Want to Create</h3>
                        <p>নতুন <?php echo html_escape($config['label']); ?> তৈরি করতে নিচের দুইটি অপশনের যেকোনো একটি বেছে নিন</p>
                    </div>
                    <div class="choice-grid">
                        <div class="choice-card card-editor" onclick="selectDocMode('editor')">
                            <div class="choice-card-top">
                                <div class="choice-icon editor">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </div>
                                <div>
                                    <h4>Write in Editor</h4>
                                    <div class="bn-sub">এখানেই নিজে লিখে তৈরি করুন</div>
                                </div>
                            </div>
                            <p>Type and format the <?php echo html_escape(strtolower($config['label'])); ?> directly using the built-in rich text editor, save it, and print as PDF anytime.</p>
                            <ul class="choice-points">
                                <li><i class="fa-solid fa-circle-check"></i> Rich text formatting &amp; tables</li>
                                <li><i class="fa-solid fa-circle-check"></i> Bengali &amp; English writing support</li>
                                <li><i class="fa-solid fa-circle-check"></i> One-click Print / Save as PDF</li>
                            </ul>
                            <button type="button" class="choice-select-btn editor-btn" onclick="event.stopPropagation(); selectDocMode('editor');">
                                <i class="fa-solid fa-pen-nib"></i> Open Editor
                            </button>
                        </div>

                        <div class="choice-card card-pdf" onclick="selectDocMode('pdf')">
                            <div class="choice-card-top">
                                <div class="choice-icon pdf">
                                    <i class="fa-brands fa-google-drive"></i>
                                </div>
                                <div>
                                    <h4>Google Drive PDF Link</h4>
                                    <div class="bn-sub">গুগল ড্রাইভ লিংক দিয়ে পিডিএফ যুক্ত করুন</div>
                                </div>
                            </div>
                            <p>Already have a PDF on Google Drive? Paste the Google Drive link with class, subject and exam details to view and print directly.</p>
                            <ul class="choice-points">
                                <li><i class="fa-solid fa-circle-check"></i> Only Google Drive PDF links</li>
                                <li><i class="fa-solid fa-circle-check"></i> No file upload needed</li>
                                <li><i class="fa-solid fa-circle-check"></i> Instant preview &amp; printing</li>
                            </ul>
                            <button type="button" class="choice-select-btn pdf-btn" onclick="event.stopPropagation(); selectDocMode('pdf');">
                                <i class="fa-solid fa-link"></i> Add Drive PDF Link
                            </button>
                        </div>
                    </div>
                </div>
                <div class="doc-modal-footer">
                    <div></div>
                    <div class="doc-footer-right">
                        <button type="button" class="btn-ghost-modal" onclick="closeDocModal()">Cancel</button>
                    </div>
                </div>
            </div>

            <!-- Form View (Editor & PDF modes) -->
            <form id="docForm" method="POST" action="<?php echo site_url($base_route); ?>" style="display: none; flex-direction: column; flex: 1; min-height: 0;">
                <input type="hidden" name="action" id="docFormAction" value="add_editor">
                <input type="hidden" name="doc_id" id="docFormId" value="">
                <input type="hidden" name="content_type" id="docFormContentType" value="editor">
                <input type="hidden" name="editor_mode" id="docEditorMode" value="visual">
                <input type="hidden" name="content_html" id="docContentHtml" value="">
                <input type="hidden" name="page_size" id="docPageSize" value="a4">
                <input type="hidden" name="page_orientation" id="docPageOrientation" value="portrait">
                <input type="hidden" name="page_margin" id="docPageMargin" value="normal">

                <div class="doc-modal-header">
                    <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                        <button type="button" class="btn-ghost-modal" id="docBackBtn" onclick="backToChoice()" style="padding: 6px 11px; font-size: 12px;">
                            <i class="fa-solid fa-arrow-left"></i> Methods
                        </button>
                        <h3 class="doc-modal-title" id="docFormTitle" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i>
                            <span id="docFormTitleText">Write <?php echo html_escape($config['label']); ?></span>
                        </h3>
                    </div>
                    <div class="doc-modal-header-right">
                        <span class="mode-hint-badge editor" id="docModeBadge"><i class="fa-solid fa-pen-nib"></i> Editor Mode</span>
                        <button type="button" class="doc-modal-close" onclick="closeDocModal()" aria-label="Close">&times;</button>
                    </div>
                </div>

                <div class="doc-modal-body" id="docFormBody">
                    <!-- Shared Metadata -->
                    <div style="margin-bottom: 14px;">
                        <label class="form-label">Title <span class="req">*</span></label>
                        <input type="text" name="title" id="docTitle" class="form-control-custom" placeholder="e.g. First Term Examination 2026 - Mathematics" required>
                    </div>

                    <div class="form-grid-3">
                        <div>
                            <label class="form-label">Class</label>
                            <select name="class_id" id="docClass" class="form-control-custom">
                                <option value="">All Classes</option>
                                <?php if (!empty($classes)): ?>
                                    <?php foreach ($classes as $c): ?>
                                        <option value="<?php echo intval($c->id); ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Section (Optional)</label>
                            <select name="section_id" id="docSection" class="form-control-custom">
                                <option value="">All Sections</option>
                                <?php if (!empty($sections)): ?>
                                    <?php foreach ($sections as $sec): ?>
                                        <option value="<?php echo intval($sec->id); ?>" data-class="<?php echo intval($sec->class_id ?? 0); ?>">
                                            <?php echo html_escape((string)($sec->name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Subject</label>
                            <select name="subject_id" id="docSubject" class="form-control-custom">
                                <option value="">All Subjects</option>
                                <?php if (!empty($subjects)): ?>
                                    <?php foreach ($subjects as $sb): ?>
                                        <option value="<?php echo intval($sb->id); ?>" data-class="<?php echo intval($sb->class_id ?? 0); ?>">
                                            <?php echo html_escape((string)($sb->name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid-3">
                        <div>
                            <label class="form-label">Exam Name</label>
                            <input type="text" name="exam_name" id="docExamName" list="docExamList" class="form-control-custom" placeholder="Select or type exam name">
                            <datalist id="docExamList">
                                <?php if (!empty($exams)): ?>
                                    <?php foreach ($exams as $ex): ?>
                                        <option value="<?php echo html_escape((string)($ex->name ?? '')); ?>"></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </datalist>
                        </div>
                        <div>
                            <label class="form-label">Academic Year / Session</label>
                            <input type="text" name="academic_year" id="docAcademicYear" list="docSessionList" class="form-control-custom" placeholder="e.g. 2026" value="<?php echo html_escape($default_session); ?>">
                            <datalist id="docSessionList">
                                <?php if (!empty($sessions)): ?>
                                    <?php foreach ($sessions as $s): ?>
                                        <option value="<?php echo html_escape((string)($s->session_name ?? '')); ?>"></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </datalist>
                        </div>
                        <div>
                            <label class="form-label">Full Marks / Duration</label>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                                <input type="text" name="full_marks" id="docFullMarks" class="form-control-custom" placeholder="Marks (100)">
                                <input type="text" name="duration" id="docDuration" class="form-control-custom" placeholder="Time (3 Hours)">
                            </div>
                        </div>
                    </div>

                    <div style="margin-bottom: 14px;">
                        <label class="form-label">Instructions / Short Description (Optional)</label>
                        <textarea name="description" id="docDescription" rows="2" class="form-control-custom" placeholder="Any general instructions or notes to show on the question paper header"></textarea>
                    </div>

                    <!-- Editor Mode Block -->
                    <div id="editorModeBlock" style="margin-bottom: 14px;">
                        <div class="editor-mode-header">
                            <label class="form-label">Content <span class="req">*</span></label>
                            <div class="editor-mode-toggle" role="tablist" aria-label="Editor Mode">
                                <button type="button" class="mode-toggle-btn active" id="tabVisualBtn" data-editor-tab="visual" onclick="switchEditorTab('visual')">
                                    <i class="fa-solid fa-pen-nib"></i> Visual Editor
                                </button>
                                <button type="button" class="mode-toggle-btn" id="tabHtmlBtn" data-editor-tab="html" onclick="switchEditorTab('html')">
                                    <i class="fa-solid fa-code"></i> HTML Code
                                </button>
                            </div>
                        </div>
                        <div class="editor-shell">
                            <div class="editor-toolbar" id="editorToolbar">
                                <button type="button" class="ed-btn" title="Undo" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('undo')"><i class="fa-solid fa-rotate-left"></i></button>
                                <button type="button" class="ed-btn" title="Redo" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('redo')"><i class="fa-solid fa-rotate-right"></i></button>
                                <span class="ed-sep"></span>
                                <button type="button" class="ed-btn" title="Bold" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('bold')"><i class="fa-solid fa-bold"></i></button>
                                <button type="button" class="ed-btn" title="Italic" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('italic')"><i class="fa-solid fa-italic"></i></button>
                                <button type="button" class="ed-btn" title="Underline" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('underline')"><i class="fa-solid fa-underline"></i></button>
                                <button type="button" class="ed-btn" title="Strikethrough" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('strikeThrough')"><i class="fa-solid fa-strikethrough"></i></button>
                                <span class="ed-sep"></span>
                                <select class="ed-select" id="editorBlockSelect" title="Heading / Paragraph" onmousedown="saveEditorSelection();" onchange="execEditorCmd('formatBlock', this.value); this.value='';">
                                    <option value="">Format</option>
                                    <option value="<p>">Normal Text</option>
                                    <option value="<h1>">Heading 1</option>
                                    <option value="<h2>">Heading 2</option>
                                    <option value="<h3>">Heading 3</option>
                                    <option value="<h4>">Heading 4</option>
                                </select>
                                <span class="ed-sep"></span>
                                <button type="button" class="ed-btn" title="Align Left" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('justifyLeft')"><i class="fa-solid fa-align-left"></i></button>
                                <button type="button" class="ed-btn" title="Align Center" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('justifyCenter')"><i class="fa-solid fa-align-center"></i></button>
                                <button type="button" class="ed-btn" title="Align Right" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('justifyRight')"><i class="fa-solid fa-align-right"></i></button>
                                <button type="button" class="ed-btn" title="Justify" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('justifyFull')"><i class="fa-solid fa-align-justify"></i></button>
                                <span class="ed-sep"></span>
                                <button type="button" class="ed-btn" title="Bulleted List" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('insertUnorderedList')"><i class="fa-solid fa-list-ul"></i></button>
                                <button type="button" class="ed-btn" title="Numbered List" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('insertOrderedList')"><i class="fa-solid fa-list-ol"></i></button>
                                <button type="button" class="ed-btn" title="Indent" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('indent')"><i class="fa-solid fa-indent"></i></button>
                                <button type="button" class="ed-btn" title="Outdent" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('outdent')"><i class="fa-solid fa-outdent"></i></button>
                                <span class="ed-sep"></span>
                                <button type="button" class="ed-btn" title="Insert Table" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="insertEditorTable()"><i class="fa-solid fa-table"></i></button>
                                <button type="button" class="ed-btn" title="Horizontal Line" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('insertHorizontalRule')"><i class="fa-solid fa-minus"></i></button>
                                <button type="button" class="ed-btn" title="Clear Formatting" onmousedown="event.preventDefault(); saveEditorSelection();" onclick="execEditorCmd('removeFormat')"><i class="fa-solid fa-eraser"></i></button>
                                <span class="ed-sep"></span>
                                <button type="button" class="ed-btn" id="editorFullscreenBtn" title="Fullscreen Editor" onclick="toggleEditorFullscreen()"><i class="fa-solid fa-expand"></i></button>
                            </div>
                            <div class="editor-pagebar" id="editorPagebar">
                                <span class="editor-pagebar-label"><i class="fa-solid fa-file-lines"></i> Page Layout</span>
                                <select class="ed-select" id="editorPageSize" title="Page size" onchange="applyEditorPageLayout()">
                                    <option value="a4">A4 (210 &times; 297 mm)</option>
                                    <option value="a3">A3 (297 &times; 420 mm)</option>
                                    <option value="a5">A5 (148 &times; 210 mm)</option>
                                    <option value="letter">Letter (8.5 &times; 11 in)</option>
                                    <option value="legal">Legal (8.5 &times; 14 in)</option>
                                    <option value="b5">B5 (176 &times; 250 mm)</option>
                                </select>
                                <select class="ed-select" id="editorPageOrientation" title="Orientation" onchange="applyEditorPageLayout()">
                                    <option value="portrait">Portrait</option>
                                    <option value="landscape">Landscape</option>
                                </select>
                                <select class="ed-select" id="editorPageMargin" title="Margins" onchange="applyEditorPageLayout()">
                                    <option value="none">None (0 mm)</option>
                                    <option value="normal">Normal Margins</option>
                                    <option value="narrow">Narrow Margins</option>
                                    <option value="wide">Wide Margins</option>
                                </select>
                                <span class="editor-page-dims" id="editorPageDims">A4 Portrait &bull; 210 &times; 297 mm</span>
                            </div>
                            <div class="html-preserved-banner" id="htmlPreservedBanner">
                                <span><i class="fa-solid fa-shield-halved"></i> আপনার HTML Code ও &lt;style&gt; অক্ষত সংরক্ষিত আছে — Visual Editor-এ সেগুলো লোড করা হয়নি যাতে স্টাইল strip না হয়।</span>
                                <button type="button" onclick="switchEditorTab('html')"><i class="fa-solid fa-code"></i> HTML Code-এ ফিরুন</button>
                            </div>
                            <div class="editor-stage" id="editorStage">
                                <div class="editor-pages" id="editorPages">
                                    <div class="editor-page-sheets" id="editorPageSheets"></div>
                                    <div id="richEditor" class="editor-surface is-empty" contenteditable="true" data-placeholder="Write your <?php echo html_escape(strtolower($config['label'])); ?> content here..."></div>
                                </div>
                            </div>
                            <div class="html-workspace" id="htmlWorkspace" style="display: none;">
                                <div class="html-code-pane">
                                    <div class="html-pane-bar">
                                        <span class="html-pane-title">
                                            <i class="fa-solid fa-code" style="color:#f59e0b;"></i>
                                            <span>HTML / CSS Editor</span>
                                            <span class="html-pane-pill">&lt;style&gt; ON</span>
                                        </span>
                                        <div class="html-pane-actions">
                                            <button type="button" class="html-mini-btn" onclick="toggleEditorFullscreen()" title="Toggle Fullscreen"><i class="fa-solid fa-expand"></i> Fullscreen</button>
                                        </div>
                                    </div>
                                    <div class="html-code-wrap">
                                        <div class="html-line-numbers" id="htmlLineNumbers" aria-hidden="true">1</div>
                                        <div class="html-code-stack">
                                            <pre class="html-syntax-highlight" id="htmlSyntaxHighlight" aria-hidden="true"></pre>
                                            <textarea id="htmlCodeEditor" class="html-code-textarea" spellcheck="false" autocomplete="off" autocorrect="off" autocapitalize="off" placeholder="<style>&#10;  .header { background: #0f172a; color: #fff; padding: 18px; text-align: center; }&#10;  table { width: 100%; border-collapse: collapse; margin-top: 16px; }&#10;  th, td { border: 1px solid #cbd5e1; padding: 8px 10px; }&#10;</style>&#10;<div class=&quot;header&quot;>&#10;  <h1>Annual Exam Question Paper 2027</h1>&#10;</div>"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="html-workspace-divider" aria-hidden="true"></div>
                                <div class="html-preview-pane">
                                    <div class="html-pane-bar light">
                                        <span class="html-pane-title">
                                            <i class="fa-solid fa-eye" style="color:#059669;"></i>
                                            <span>Live Preview</span>
                                            <span id="htmlPreviewDimsLabel" style="font-weight:600;color:#64748b;">A4 Portrait</span>
                                        </span>
                                        <div class="html-pane-actions">
                                            <div class="html-zoom-group" role="group" aria-label="Preview Zoom">
                                                <button type="button" class="html-zoom-btn" onclick="stepHtmlPreviewZoom(-0.1)" title="Zoom Out">&minus;</button>
                                                <span class="html-zoom-readout" id="htmlPreviewZoomLabel">Fit</span>
                                                <button type="button" class="html-zoom-btn" onclick="stepHtmlPreviewZoom(0.1)" title="Zoom In">+</button>
                                            </div>
                                            <button type="button" class="html-mini-btn light active" id="htmlZoomFitBtn" onclick="setHtmlPreviewFit()" title="Fit to Page Width"><i class="fa-solid fa-arrows-left-right-to-line"></i> Fit</button>
                                            <button type="button" class="html-mini-btn light" onclick="updateHtmlLivePreview(true)" title="Refresh Preview"><i class="fa-solid fa-rotate"></i></button>
                                        </div>
                                    </div>
                                    <div class="html-preview-stage" id="htmlPreviewStage">
                                        <div class="html-preview-scale-wrap" id="htmlPreviewScaleWrap">
                                            <iframe id="htmlPreviewFrame" class="html-preview-frame" sandbox="allow-same-origin" title="Live A4 HTML Preview"></iframe>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="editor-statusbar">
                                <span id="editorWordCount">0 words &bull; 0 characters</span>
                                <span id="editorPageCount" class="bn-page-count">Page 1 of 1</span>
                                <span class="bn-note" id="editorLayoutNote"><i class="fa-solid fa-print"></i> A4 Portrait layout</span>
                            </div>
                        </div>
                    </div>

                    <!-- PDF Mode Block -->
                    <div id="pdfModeBlock" style="display: none; margin-bottom: 14px;">
                        <label class="form-label" for="docDriveLink">Google Drive PDF Link <span class="req">*</span></label>
                        <div class="pdf-current-box" id="pdfCurrentInfo"></div>
                        <div class="drive-link-input-wrap">
                            <i class="fa-brands fa-google-drive"></i>
                            <input type="url" name="drive_link" id="docDriveLink" class="form-control-custom" placeholder="https://drive.google.com/file/d/FILE_ID/view?usp=sharing" autocomplete="off" required>
                        </div>
                        <div class="dz-hint" style="margin-top: 6px; font-size: 12.5px; color: #64748b; font-weight: 600;">
                            Google Drive-এ PDF শেয়ার লিংক (Anyone with the link) কপি করে এখানে পেস্ট করুন।
                        </div>
                        <div class="pdf-selected-box" id="pdfSelectedInfo">
                            <i class="fa-solid fa-circle-check"></i>
                            <span id="pdfSelectedText"></span>
                        </div>
                    </div>
                </div>

                <div class="doc-modal-footer">
                    <div></div>
                    <div class="doc-footer-right">
                        <button type="button" class="btn-ghost-modal" onclick="closeDocModal()">Cancel</button>
                        <button type="submit" class="btn-amber-modal" id="docSaveBtn" name="print_after" value="0">
                            <i class="fa-solid fa-floppy-disk"></i> <span id="docSaveBtnText">Save</span>
                        </button>
                        <button type="submit" class="btn-emerald-modal" id="docSavePrintBtn" name="print_after" value="1">
                            <i class="fa-solid fa-print"></i> Save &amp; Print PDF
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
    (function() {
        const DOC_LABEL = <?php echo json_encode($config['label'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
        const BASE_ROUTE = <?php echo json_encode(site_url($base_route), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
        const PRINT_ROUTE = <?php echo json_encode(site_url('institution/' . $print_route), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
        const DOCS_DATA = <?php echo json_encode($docs_json, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
        const OLD_INPUT = <?php echo json_encode(!empty($old_input) ? $old_input : null, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
        const AUTO_OPEN = <?php echo json_encode($auto_open, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
        const AUTO_EDIT_ID = <?php echo intval($auto_edit_id); ?>;
        const DEFAULT_SESSION = <?php echo json_encode($default_session, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

        const docModal = document.getElementById('docModal');
        const docModalBox = document.getElementById('docModalBox');
        const docChoiceView = document.getElementById('docChoiceView');
        const docForm = document.getElementById('docForm');
        const docFormAction = document.getElementById('docFormAction');
        const docFormId = document.getElementById('docFormId');
        const docFormContentType = document.getElementById('docFormContentType');
        const docEditorMode = document.getElementById('docEditorMode');
        const docFormTitleText = document.getElementById('docFormTitleText');
        const editorToolbar = document.getElementById('editorToolbar');
        const tabVisualBtn = document.getElementById('tabVisualBtn');
        const tabHtmlBtn = document.getElementById('tabHtmlBtn');
        const htmlPreservedBanner = document.getElementById('htmlPreservedBanner');
        const htmlWorkspace = document.getElementById('htmlWorkspace');
        const htmlCodeEditor = document.getElementById('htmlCodeEditor');
        const htmlLineNumbers = document.getElementById('htmlLineNumbers');
        const htmlSyntaxHighlight = document.getElementById('htmlSyntaxHighlight');
        const htmlZoomFitBtn = document.getElementById('htmlZoomFitBtn');
        const htmlPreviewStage = document.getElementById('htmlPreviewStage');
        const htmlPreviewScaleWrap = document.getElementById('htmlPreviewScaleWrap');
        const htmlPreviewFrame = document.getElementById('htmlPreviewFrame');
        const htmlPreviewDimsLabel = document.getElementById('htmlPreviewDimsLabel');
        const htmlPreviewZoomLabel = document.getElementById('htmlPreviewZoomLabel');
        const docModeBadge = document.getElementById('docModeBadge');
        const docBackBtn = document.getElementById('docBackBtn');
        const docTitle = document.getElementById('docTitle');
        const docClass = document.getElementById('docClass');
        const docSection = document.getElementById('docSection');
        const docSubject = document.getElementById('docSubject');
        const docExamName = document.getElementById('docExamName');
        const docAcademicYear = document.getElementById('docAcademicYear');
        const docDescription = document.getElementById('docDescription');
        const docFullMarks = document.getElementById('docFullMarks');
        const docDuration = document.getElementById('docDuration');
        const docContentHtml = document.getElementById('docContentHtml');
        const docPageSize = document.getElementById('docPageSize');
        const docPageOrientation = document.getElementById('docPageOrientation');
        const docPageMargin = document.getElementById('docPageMargin');
        const editorPageSize = document.getElementById('editorPageSize');
        const editorPageOrientation = document.getElementById('editorPageOrientation');
        const editorPageMargin = document.getElementById('editorPageMargin');
        const editorPageDims = document.getElementById('editorPageDims');
        const editorStage = document.getElementById('editorStage');
        const editorPages = document.getElementById('editorPages');
        const editorPageSheets = document.getElementById('editorPageSheets');
        const editorPageCount = document.getElementById('editorPageCount');
        const editorLayoutNote = document.getElementById('editorLayoutNote');
        const richEditor = document.getElementById('richEditor');
        const editorModeBlock = document.getElementById('editorModeBlock');
        const pdfModeBlock = document.getElementById('pdfModeBlock');
        const docDriveLink = document.getElementById('docDriveLink');
        const pdfSelectedInfo = document.getElementById('pdfSelectedInfo');
        const pdfSelectedText = document.getElementById('pdfSelectedText');
        const pdfCurrentInfo = document.getElementById('pdfCurrentInfo');
        const docSaveBtn = document.getElementById('docSaveBtn');
        const docSaveBtnText = document.getElementById('docSaveBtnText');
        const docSavePrintBtn = document.getElementById('docSavePrintBtn');
        const editorWordCount = document.getElementById('editorWordCount');

        let modalState = { mode: 'choice', editingId: 0, existingType: null };
        let currentEditorTab = 'visual';
        let visualBufferHtml = '';
        let htmlCodeBuffer = '';
        let htmlPreviewTimer = null;
        let htmlPreviewZoomMode = 'fit';
        let htmlPreviewZoomValue = 1;
        let savedRange = null;
        let editorPageTotal = 1;
        let editorReflowTimer = null;

        const PAGE_SIZES = {
            a4:     { label: 'A4',     w: 210,   h: 297 },
            a3:     { label: 'A3',     w: 297,   h: 420 },
            a5:     { label: 'A5',     w: 148,   h: 210 },
            letter: { label: 'Letter', w: 215.9, h: 279.4 },
            legal:  { label: 'Legal',  w: 215.9, h: 355.6 },
            b5:     { label: 'B5',     w: 176,   h: 250 }
        };
        const PAGE_MARGINS = {
            none:   { top: 0,  right: 0,  bottom: 0,  left: 0  },
            normal: { top: 16, right: 15, bottom: 14, left: 15 },
            narrow: { top: 10, right: 10, bottom: 10, left: 10 },
            wide:   { top: 24, right: 22, bottom: 20, left: 22 }
        };
        const PAGE_GAP_MM = 6;
        const MM_TO_PX = 96 / 25.4;

        function applyClassFilter(selectEl, classId, isSectionMode) {
            if (!selectEl) return;
            const opts = Array.prototype.slice.call(selectEl.options);
            const prevVal = selectEl.value;
            let stillValid = false;
            opts.forEach(function(opt) {
                const dc = opt.getAttribute('data-class');
                if (!dc) {
                    opt.hidden = false;
                    opt.disabled = false;
                    return;
                }
                let show;
                if (classId) {
                    if (isSectionMode) {
                        show = (String(dc) === String(classId));
                    } else {
                        show = (String(dc) === String(classId) || String(dc) === '0');
                    }
                } else {
                    show = !isSectionMode; // sections require a class; subjects show all when no class selected
                }
                opt.hidden = !show;
                opt.disabled = !show;
                if (show && opt.value === prevVal && prevVal !== '') stillValid = true;
            });
            if (prevVal && !stillValid) {
                selectEl.value = '';
            }
        }

        function initFilterCascade() {
            const fClass = document.getElementById('filterClass');
            const fSubject = document.getElementById('filterSubject');
            if (fClass && fSubject) {
                applyClassFilter(fSubject, fClass.value, false);
                if (fSubject.value) fSubject.value = fSubject.value; // preserve
                fClass.addEventListener('change', function() {
                    applyClassFilter(fSubject, this.value, false);
                });
            }
            if (docClass) {
                docClass.addEventListener('change', function() {
                    applyClassFilter(docSection, this.value, true);
                    applyClassFilter(docSubject, this.value, false);
                });
            }
        }

        function focusListSection() {
            const sec = document.getElementById('listSection');
            if (sec) sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
            const inp = document.getElementById('docSearchInput');
            if (inp) setTimeout(function(){ inp.focus(); }, 350);
        }

        function filterDocTable() {
            const q = (document.getElementById('docSearchInput').value || '').toLowerCase().trim();
            const rows = document.querySelectorAll('#docTable tbody tr.doc-row-item');
            rows.forEach(function(row) {
                const blob = (row.getAttribute('data-search') || '') + ' ' + (row.innerText || '').toLowerCase();
                row.style.display = (!q || blob.indexOf(q) !== -1) ? '' : 'none';
            });
        }

        function closeDocModal() {
            docModal.classList.remove('active');
            docModalBox.classList.remove('fullscreen-mode');
            docModalBox.classList.remove('html-code-active');
            const fsBtn = document.getElementById('editorFullscreenBtn');
            if (fsBtn) fsBtn.innerHTML = '<i class="fa-solid fa-expand"></i>';
        }

        function resetFormFields() {
            docForm.reset();
            docFormId.value = '';
            docContentHtml.value = '';
            visualBufferHtml = '';
            htmlCodeBuffer = '';
            currentEditorTab = 'visual';
            if (docEditorMode) docEditorMode.value = 'visual';
            if (htmlCodeEditor) htmlCodeEditor.value = '';
            if (htmlPreservedBanner) htmlPreservedBanner.classList.remove('show');
            setEditorHtml('');
            if (docDriveLink) docDriveLink.value = '';
            pdfSelectedInfo.classList.remove('show');
            pdfCurrentInfo.classList.remove('show');
            if (docAcademicYear) docAcademicYear.value = DEFAULT_SESSION || '';
            if (docClass) docClass.value = '';
            if (docSection) docSection.value = '';
            if (docSubject) docSubject.value = '';
            if (docExamName) docExamName.value = '';
            if (editorPageSize) editorPageSize.value = 'a4';
            if (editorPageOrientation) editorPageOrientation.value = 'portrait';
            if (editorPageMargin) editorPageMargin.value = 'normal';
            applyEditorTabUI('visual');
            applyEditorPageLayout(true);
            updateWordCount();
        }

        function openDocChoiceModal() {
            modalState = { mode: 'choice', editingId: 0, existingType: null };
            resetFormFields();
            docModalBox.classList.remove('fullscreen-mode');
            docModalBox.classList.add('choice-modal');
            docChoiceView.style.display = '';
            docForm.style.display = 'none';
            docModal.classList.add('active');
        }

        function backToChoice() {
            if (modalState.editingId > 0) {
                closeDocModal();
                return;
            }
            modalState.mode = 'choice';
            modalState.existingType = null;
            docModalBox.classList.remove('fullscreen-mode');
            const fsBtn = document.getElementById('editorFullscreenBtn');
            if (fsBtn) fsBtn.innerHTML = '<i class="fa-solid fa-expand"></i>';
            docModalBox.classList.add('choice-modal');
            docChoiceView.style.display = '';
            docForm.style.display = 'none';
            docModal.classList.add('active');
        }

        function openAddDocMode(type) {
            modalState = { mode: type, editingId: 0, existingType: null };
            resetFormFields();
            docModalBox.classList.remove('choice-modal');
            docChoiceView.style.display = 'none';
            docForm.style.display = 'flex';
            docBackBtn.style.display = '';
            applyClassFilter(docSection, '', true);
            applyClassFilter(docSubject, '', false);
            setFormMode(type, false);
            docModal.classList.add('active');
            setTimeout(function(){ if (docTitle) docTitle.focus(); }, 120);
        }

        function selectDocMode(mode) {
            if (modalState.editingId > 0) {
                setFormMode(mode, true);
                return;
            }
            const existingTitle = docTitle ? docTitle.value : '';
            const existingClass = docClass ? docClass.value : '';
            const existingSection = docSection ? docSection.value : '';
            const existingSubject = docSubject ? docSubject.value : '';
            const existingExam = docExamName ? docExamName.value : '';
            const existingSession = docAcademicYear ? docAcademicYear.value : '';
            const existingDesc = docDescription ? docDescription.value : '';
            const existingHtml = richEditor ? serializeEditorHtml() : '';
            const existingDrive = docDriveLink ? docDriveLink.value : '';
            const existingMarks = docFullMarks ? docFullMarks.value : '';
            const existingDuration = docDuration ? docDuration.value : '';

            modalState.mode = mode;
            modalState.editingId = 0;
            modalState.existingType = null;

            docModalBox.classList.remove('choice-modal');
            docChoiceView.style.display = 'none';
            docForm.style.display = 'flex';
            docBackBtn.style.display = '';

            docTitle.value = existingTitle;
            docClass.value = existingClass;
            applyClassFilter(docSection, existingClass, true);
            applyClassFilter(docSubject, existingClass, false);
            docSection.value = existingSection;
            docSubject.value = existingSubject;
            docExamName.value = existingExam;
            docAcademicYear.value = existingSession;
            if (docDescription) docDescription.value = existingDesc;
            setEditorHtml(existingHtml);
            if (docDriveLink) docDriveLink.value = existingDrive;
            if (docFullMarks) docFullMarks.value = existingMarks;
            if (docDuration) docDuration.value = existingDuration;
            updateWordCount();

            setFormMode(mode, false);
            setTimeout(function(){ if (docTitle) docTitle.focus(); }, 120);
        }

        function setFormMode(mode, isEdit) {
            modalState.mode = mode;
            const isEditor = (mode !== 'pdf');
            docFormContentType.value = isEditor ? 'editor' : 'pdf';
            docContentHtml.value = isEditor ? serializeEditorHtml() : '';

            if (isEditor) {
                editorModeBlock.style.display = '';
                pdfModeBlock.style.display = 'none';
                if (docDriveLink) {
                    docDriveLink.disabled = true;
                    docDriveLink.required = false;
                }
                docModeBadge.className = 'mode-hint-badge editor';
                docModeBadge.innerHTML = '<i class="fa-solid fa-pen-nib"></i> Editor Mode';
                docSaveBtn.style.display = '';
                docSavePrintBtn.style.display = '';
                docSaveBtnText.textContent = isEdit ? 'Update' : 'Save';
                docFormTitleText.textContent = isEdit ? ('Edit ' + DOC_LABEL) : ('Write ' + DOC_LABEL);
                docFormAction.value = isEdit ? 'edit_document' : 'add_editor';
                scheduleEditorReflow(40);
            } else {
                editorModeBlock.style.display = 'none';
                pdfModeBlock.style.display = '';
                if (docDriveLink) {
                    docDriveLink.disabled = false;
                    docDriveLink.required = true;
                }
                docModeBadge.className = 'mode-hint-badge pdf';
                docModeBadge.innerHTML = '<i class="fa-brands fa-google-drive"></i> Google Drive PDF Mode';
                docSaveBtn.style.display = '';
                docSavePrintBtn.style.display = 'none';
                docSaveBtnText.textContent = isEdit ? 'Update Drive Link' : 'Save Drive Link';
                docFormTitleText.textContent = isEdit ? ('Edit ' + DOC_LABEL + ' (Google Drive PDF)') : ('Add ' + DOC_LABEL + ' via Google Drive');
                docFormAction.value = isEdit ? 'edit_document' : 'add_pdf';
            }
        }

        function openEditDoc(id) {
            const doc = DOCS_DATA.find(function(d){ return Number(d.id) === Number(id); });
            if (!doc) return;
            resetFormFields();
            const ctype = (doc.content_type === 'pdf') ? 'pdf' : 'editor';
            modalState = { mode: ctype, editingId: doc.id, existingType: ctype };
            docModalBox.classList.remove('choice-modal');
            docChoiceView.style.display = 'none';
            docForm.style.display = 'flex';
            docBackBtn.style.display = 'none';

            docFormId.value = doc.id;
            docTitle.value = doc.title || '';
            docClass.value = doc.class_id ? String(doc.class_id) : '';
            docSection.value = doc.section_id ? String(doc.section_id) : '';
            docSubject.value = doc.subject_id ? String(doc.subject_id) : '';
            applyClassFilter(docSection, docClass.value, true);
            applyClassFilter(docSubject, docClass.value, false);
            if (doc.section_id) docSection.value = String(doc.section_id);
            if (doc.subject_id) docSubject.value = String(doc.subject_id);
            docExamName.value = doc.exam_name || '';
            docAcademicYear.value = doc.academic_year || DEFAULT_SESSION || '';
            if (docDescription) docDescription.value = doc.description || '';
            if (docFullMarks) docFullMarks.value = doc.full_marks || '';
            if (docDuration) docDuration.value = doc.duration || '';

            setEditorPageLayout(doc.page_size, doc.page_orientation, doc.page_margin);

            if (ctype === 'pdf') {
                setEditorHtml('');
                const existingDrive = (doc.drive_link && /^https?:\/\//i.test(doc.drive_link))
                    ? doc.drive_link
                    : ((doc.file_path && /^https?:\/\//i.test(doc.file_path)) ? doc.file_path : '');
                if (docDriveLink) docDriveLink.value = existingDrive;
                if (existingDrive) {
                    pdfCurrentInfo.innerHTML = '<i class="fa-brands fa-google-drive" style="color:#dc2626;margin-right:6px;"></i><strong>Current PDF Link:</strong> ' +
                        escapeHtml(existingDrive) +
                        '<div style="margin-top:4px;font-weight:500;">Paste a new Google Drive PDF link below to replace the current link.</div>';
                    pdfCurrentInfo.classList.add('show');
                } else if (doc.file_name) {
                    pdfCurrentInfo.innerHTML = '<i class="fa-solid fa-file-pdf" style="color:#dc2626;margin-right:6px;"></i><strong>Current PDF:</strong> ' +
                        escapeHtml(doc.file_name) +
                        '<div style="margin-top:4px;font-weight:500;">Please paste a Google Drive PDF link below.</div>';
                    pdfCurrentInfo.classList.add('show');
                } else {
                    pdfCurrentInfo.classList.remove('show');
                }
                updateDriveLinkPreview();
                setFormMode(ctype, true);
            } else {
                pdfCurrentInfo.classList.remove('show');
                const savedEditorMode = (String(doc.editor_mode || 'visual').toLowerCase() === 'html') ? 'html' : 'visual';
                setFormMode(ctype, true);
                if (savedEditorMode === 'html') {
                    // Load verbatim HTML code ONLY into HTML editor; never into Visual editor
                    htmlCodeBuffer = String(doc.content_html || '');
                    visualBufferHtml = '';
                    if (htmlCodeEditor) htmlCodeEditor.value = htmlCodeBuffer;
                    setEditorHtml('');
                    currentEditorTab = 'html';
                    if (docEditorMode) docEditorMode.value = 'html';
                    applyEditorTabUI('html');
                } else {
                    htmlCodeBuffer = '';
                    if (htmlCodeEditor) htmlCodeEditor.value = '';
                    visualBufferHtml = String(doc.content_html || '');
                    setEditorHtml(visualBufferHtml);
                    currentEditorTab = 'visual';
                    if (docEditorMode) docEditorMode.value = 'visual';
                    applyEditorTabUI('visual');
                }
            }

            docModal.classList.add('active');
            if (ctype === 'editor' && currentEditorTab === 'html') {
                setTimeout(function(){ updateHtmlLivePreview(true); }, 60);
            }
            setTimeout(function(){ if (docTitle) docTitle.focus(); }, 120);
        }

        /* Rich Editor */
        function formatPageDims(sizeKey, orientation) {
            const sz = PAGE_SIZES[sizeKey] || PAGE_SIZES.a4;
            let w = sz.w;
            let h = sz.h;
            if (orientation === 'landscape') {
                const tmp = w;
                w = h;
                h = tmp;
            }
            const unit = (sizeKey === 'letter' || sizeKey === 'legal') ? 'in' : 'mm';
            return sz.label + ' ' + (orientation === 'landscape' ? 'Landscape' : 'Portrait') + ' \u2022 ' + w + ' \u00d7 ' + h + ' ' + unit;
        }

        function getEditorLayout() {
            let size = 'a4';
            let orientation = 'portrait';
            let margin = 'normal';
            if (editorPageSize && PAGE_SIZES[editorPageSize.value]) size = editorPageSize.value;
            else if (docPageSize && PAGE_SIZES[docPageSize.value]) size = docPageSize.value;
            if (editorPageOrientation && editorPageOrientation.value === 'landscape') orientation = 'landscape';
            else if (docPageOrientation && docPageOrientation.value === 'landscape') orientation = 'landscape';
            if (editorPageMargin && PAGE_MARGINS[editorPageMargin.value]) margin = editorPageMargin.value;
            else if (docPageMargin && PAGE_MARGINS[docPageMargin.value]) margin = docPageMargin.value;
            const sz = PAGE_SIZES[size];
            const mg = PAGE_MARGINS[margin];
            const landscape = (orientation === 'landscape');
            const wMm = landscape ? sz.h : sz.w;
            const hMm = landscape ? sz.w : sz.h;
            return {
                size: size,
                orientation: orientation,
                margin: margin,
                wMm: wMm,
                hMm: hMm,
                wPx: wMm * MM_TO_PX,
                hPx: hMm * MM_TO_PX,
                mtPx: mg.top * MM_TO_PX,
                mrPx: mg.right * MM_TO_PX,
                mbPx: mg.bottom * MM_TO_PX,
                mlPx: mg.left * MM_TO_PX,
                gapPx: PAGE_GAP_MM * MM_TO_PX
            };
        }

        function setEditorLayoutVars(layout) {
            if (!editorPages) return;
            editorPages.style.setProperty('--page-w', layout.wPx.toFixed(2) + 'px');
            editorPages.style.setProperty('--page-h', layout.hPx.toFixed(2) + 'px');
            editorPages.style.setProperty('--page-mt', layout.mtPx.toFixed(2) + 'px');
            editorPages.style.setProperty('--page-mr', layout.mrPx.toFixed(2) + 'px');
            editorPages.style.setProperty('--page-mb', layout.mbPx.toFixed(2) + 'px');
            editorPages.style.setProperty('--page-ml', layout.mlPx.toFixed(2) + 'px');
            editorPages.style.width = layout.wPx.toFixed(2) + 'px';
        }

        function applyEditorPageLayout(skipReflow) {
            const layout = getEditorLayout();
            if (editorPageSize) editorPageSize.value = layout.size;
            if (editorPageOrientation) editorPageOrientation.value = layout.orientation;
            if (editorPageMargin) editorPageMargin.value = layout.margin;
            if (docPageSize) docPageSize.value = layout.size;
            if (docPageOrientation) docPageOrientation.value = layout.orientation;
            if (docPageMargin) docPageMargin.value = layout.margin;
            if (editorPageDims) editorPageDims.textContent = formatPageDims(layout.size, layout.orientation);
            if (htmlPreviewDimsLabel) htmlPreviewDimsLabel.textContent = formatPageDims(layout.size, layout.orientation);
            setEditorLayoutVars(layout);
            if (currentEditorTab === 'html') {
                updateHtmlLivePreview(true);
            }
            if (skipReflow === true) {
                renderEditorPageSheets(1, layout);
                updateEditorPageIndicator(1);
            } else {
                scheduleEditorReflow(0);
            }
        }

        function setEditorPageLayout(size, orientation, margin) {
            const s = String(size || '').toLowerCase();
            const o = String(orientation || '').toLowerCase();
            const m = String(margin || '').toLowerCase();
            if (editorPageSize) editorPageSize.value = PAGE_SIZES[s] ? s : 'a4';
            if (editorPageOrientation) editorPageOrientation.value = (o === 'landscape') ? 'landscape' : 'portrait';
            if (editorPageMargin) editorPageMargin.value = PAGE_MARGINS[m] ? m : 'normal';
            applyEditorPageLayout(false);
        }

        function normalizeEditorContent(preserveCaret) {
            if (!richEditor) return;
            const BLOCK_TAGS = { P: 1, DIV: 1, H1: 1, H2: 1, H3: 1, H4: 1, H5: 1, H6: 1, UL: 1, OL: 1, TABLE: 1, HR: 1, BLOCKQUOTE: 1, PRE: 1, FIGURE: 1 };
            let needsWork = richEditor.children.length === 0;
            Array.prototype.slice.call(richEditor.childNodes).forEach(function(node) {
                if (node.nodeType === 3) {
                    needsWork = true;
                } else if (node.nodeType === 1) {
                    const tag = node.tagName;
                    if (tag === 'BR' || (!BLOCK_TAGS[tag] && tag !== 'IMG')) needsWork = true;
                }
            });
            if (!needsWork) return;
            let savedOffset = null;
            if (preserveCaret) {
                const sel = window.getSelection();
                if (sel && sel.rangeCount > 0 && richEditor.contains(sel.getRangeAt(0).commonAncestorContainer)) {
                    try {
                        const range = sel.getRangeAt(0);
                        const pre = document.createRange();
                        pre.selectNodeContents(richEditor);
                        pre.setEnd(range.startContainer, range.startOffset);
                        savedOffset = pre.toString().length;
                    } catch (e) { savedOffset = null; }
                }
            }
            let node = richEditor.firstChild;
            while (node) {
                const next = node.nextSibling;
                if (node.nodeType === 3) {
                    const txt = node.nodeValue || '';
                    if (txt.trim() === '') {
                        richEditor.removeChild(node);
                    } else {
                        const p = document.createElement('p');
                        p.textContent = txt;
                        richEditor.replaceChild(p, node);
                    }
                } else if (node.nodeType === 1) {
                    const tag = node.tagName;
                    if (tag === 'BR') {
                        richEditor.removeChild(node);
                    } else if (!BLOCK_TAGS[tag] && tag !== 'IMG') {
                        const p = document.createElement('p');
                        richEditor.replaceChild(p, node);
                        p.appendChild(node);
                    }
                }
                node = next;
            }
            if (!richEditor.children.length) {
                const p = document.createElement('p');
                p.innerHTML = '<br>';
                richEditor.appendChild(p);
            }
            if (preserveCaret && savedOffset !== null) {
                try {
                    const sel = window.getSelection();
                    if (sel) {
                        const range = document.createRange();
                        let remaining = savedOffset;
                        let placed = false;
                        let lastText = null;
                        const walker = document.createTreeWalker(richEditor, NodeFilter.SHOW_TEXT, null, false);
                        let tn;
                        while ((tn = walker.nextNode())) {
                            const len = (tn.nodeValue || '').length;
                            lastText = tn;
                            if (remaining <= len) {
                                range.setStart(tn, remaining);
                                range.collapse(true);
                                placed = true;
                                break;
                            }
                            remaining -= len;
                        }
                        if (!placed) {
                            if (lastText) range.setStart(lastText, lastText.nodeValue.length);
                            else range.selectNodeContents(richEditor);
                            range.collapse(false);
                        }
                        sel.removeAllRanges();
                        sel.addRange(range);
                    }
                } catch (e) {}
            }
        }

        function setEditorHtml(html) {
            if (!richEditor) return;
            const raw = String(html || '').trim();
            richEditor.innerHTML = raw ? raw : '<p><br></p>';
            normalizeEditorContent(false);
            updateWordCount();
            scheduleEditorReflow(0);
        }

        function serializeEditorHtml() {
            if (!richEditor) return '';
            const clone = richEditor.cloneNode(true);
            clone.classList.remove('sq-page-push', 'is-empty');
            clone.removeAttribute('style');
            clone.querySelectorAll('.sq-page-push').forEach(function(el) {
                el.classList.remove('sq-page-push');
                if (el.style && el.style.getPropertyValue('--sq-push')) {
                    el.style.removeProperty('--sq-push');
                    if (!el.getAttribute('style')) el.removeAttribute('style');
                }
            });
            clone.querySelectorAll('[style]').forEach(function(el) {
                if ((el.getAttribute('style') || '').indexOf('--sq-push') !== -1) {
                    el.style.removeProperty('--sq-push');
                    if (!el.getAttribute('style').trim()) el.removeAttribute('style');
                }
            });
            return clone.innerHTML.trim();
        }

        function renderEditorPageSheets(pageCount, layout) {
            if (!editorPageSheets) return;
            const sig = pageCount + '|' + layout.wPx.toFixed(2) + '|' + layout.hPx.toFixed(2) + '|' + layout.gapPx.toFixed(2);
            if (editorPageSheets.getAttribute('data-sig') === sig) return;
            editorPageSheets.setAttribute('data-sig', sig);
            let html = '';
            for (let i = 0; i < pageCount; i++) {
                const top = i * (layout.hPx + layout.gapPx);
                html += '<div class="editor-page-sheet" style="top:' + top.toFixed(2) + 'px;height:' + layout.hPx.toFixed(2) + 'px;"><span class="page-sheet-label">Page ' + (i + 1) + '</span></div>';
            }
            editorPageSheets.innerHTML = html;
        }

        function getCaretPageNumber(layout, total) {
            const sel = window.getSelection();
            if (!sel || sel.rangeCount === 0 || !richEditor) return 1;
            const range = sel.getRangeAt(0);
            if (!richEditor.contains(range.commonAncestorContainer)) return 1;
            let rect = null;
            try {
                const rects = range.getClientRects();
                rect = (rects && rects.length) ? rects[0] : range.getBoundingClientRect();
            } catch (e) { rect = null; }
            if (!rect || (!rect.top && !rect.height)) return 1;
            const er = richEditor.getBoundingClientRect();
            const y = rect.top - er.top;
            const page = Math.floor(Math.max(0, y) / (layout.hPx + layout.gapPx)) + 1;
            return Math.min(Math.max(1, page), total);
        }

        function updateEditorPageIndicator(pageNum) {
            if (!editorPageCount) return;
            const layout = getEditorLayout();
            const total = Math.max(1, editorPageTotal || 1);
            let cur = (typeof pageNum === 'number' && pageNum > 0) ? pageNum : getCaretPageNumber(layout, total);
            cur = Math.min(Math.max(1, cur), total);
            editorPageCount.textContent = 'Page ' + cur + ' of ' + total;
            if (editorLayoutNote) {
                editorLayoutNote.innerHTML = '<i class="fa-solid fa-print"></i> ' + formatPageDims(layout.size, layout.orientation) + ' layout';
            }
        }

        function pushEditorBlockTo(el, targetTop, currentTop) {
            const cs = window.getComputedStyle(el);
            const currentMarginTop = parseFloat(cs.marginTop) || 0;
            const newMargin = Math.max(0, currentMarginTop + (targetTop - currentTop));
            el.classList.add('sq-page-push');
            el.style.setProperty('--sq-push', Math.round(newMargin) + 'px');
        }

        function reflowEditorPages() {
            if (!richEditor || !editorPages || !editorStage) return;
            const layout = getEditorLayout();
            setEditorLayoutVars(layout);
            if (richEditor.getClientRects().length === 0 || editorStage.clientWidth === 0) {
                renderEditorPageSheets(1, layout);
                editorPageTotal = 1;
                updateEditorPageIndicator(1);
                return;
            }
            const children = Array.prototype.slice.call(richEditor.children);
            children.forEach(function(el) {
                el.classList.remove('sq-page-push');
                if (el.style && el.style.getPropertyValue('--sq-push')) {
                    el.style.removeProperty('--sq-push');
                    if (el.getAttribute('style') !== null && !el.getAttribute('style').trim()) el.removeAttribute('style');
                }
            });
            const editorRect = richEditor.getBoundingClientRect();
            const step = layout.hPx + layout.gapPx;
            const page0Bottom = layout.hPx - layout.mbPx;
            let pageIndex = 0;
            let lastBottom = layout.mtPx;
            children.forEach(function(el) {
                let rect = el.getBoundingClientRect();
                let top = rect.top - editorRect.top;
                let h = rect.height;
                let contentTop = pageIndex * step + layout.mtPx;
                let contentBottom = pageIndex * step + layout.hPx - layout.mbPx;
                let guard = 0;
                while (top > contentBottom + 0.5 && guard < 200) {
                    pageIndex++;
                    guard++;
                    contentTop = pageIndex * step + layout.mtPx;
                    contentBottom = pageIndex * step + layout.hPx - layout.mbPx;
                }
                if (pageIndex > 0 && top < contentTop - 0.5) {
                    pushEditorBlockTo(el, contentTop, top);
                    rect = el.getBoundingClientRect();
                    top = rect.top - editorRect.top;
                    h = rect.height;
                }
                if ((top + h) > contentBottom + 0.5 && top > contentTop + 1.5 && guard < 200) {
                    pageIndex++;
                    contentTop = pageIndex * step + layout.mtPx;
                    contentBottom = pageIndex * step + layout.hPx - layout.mbPx;
                    pushEditorBlockTo(el, contentTop, top);
                    rect = el.getBoundingClientRect();
                    top = rect.top - editorRect.top;
                    h = rect.height;
                }
                if ((top + h) > contentBottom + 0.5 && pageIndex < 200) {
                    pageIndex += Math.max(1, Math.ceil((top + h - contentBottom) / step));
                }
                if (top + h > lastBottom) lastBottom = top + h;
            });
            let pageCount = 1;
            if (lastBottom > page0Bottom + 0.5) {
                pageCount = Math.max(1, Math.ceil((lastBottom - page0Bottom) / step) + 1);
            }
            if (pageCount > 200) pageCount = 200;
            const totalH = pageCount * layout.hPx + (pageCount - 1) * layout.gapPx;
            editorPages.style.height = totalH.toFixed(2) + 'px';
            richEditor.style.minHeight = totalH.toFixed(2) + 'px';
            renderEditorPageSheets(pageCount, layout);
            editorPageTotal = pageCount;
            updateEditorPageIndicator();
        }

        function scheduleEditorReflow(delay) {
            if (editorReflowTimer) clearTimeout(editorReflowTimer);
            const ms = (typeof delay === 'number') ? delay : 60;
            editorReflowTimer = setTimeout(function() {
                editorReflowTimer = null;
                reflowEditorPages();
            }, ms);
        }

        /* Rich Editor */
        function saveEditorSelection() {
            const sel = window.getSelection();
            if (sel && sel.rangeCount > 0 && richEditor.contains(sel.getRangeAt(0).commonAncestorContainer)) {
                savedRange = sel.getRangeAt(0).cloneRange();
            }
            updateEditorPageIndicator();
        }

        function restoreEditorSelection() {
            richEditor.focus();
            if (!savedRange) return;
            const sel = window.getSelection();
            sel.removeAllRanges();
            try { sel.addRange(savedRange); } catch (e) {}
        }

        function execEditorCmd(cmd, val) {
            restoreEditorSelection();
            try {
                document.execCommand('styleWithCSS', false, false);
                document.execCommand(cmd, false, val || null);
            } catch (e) {}
            normalizeEditorContent(true);
            saveEditorSelection();
            updateWordCount();
            scheduleEditorReflow(30);
        }

        function insertEditorTable() {
            let rows = parseInt(window.prompt('Number of rows:', '3'), 10);
            let cols = parseInt(window.prompt('Number of columns:', '3'), 10);
            if (isNaN(rows) || rows < 1) rows = 3;
            if (isNaN(cols) || cols < 1) cols = 3;
            rows = Math.min(rows, 25);
            cols = Math.min(cols, 10);
            let html = '<table style="width:100%; border-collapse:collapse; margin:10px 0;"><tbody>';
            for (let r = 0; r < rows; r++) {
                html += '<tr>';
                for (let c = 0; c < cols; c++) {
                    html += '<td style="border:1px solid #cbd5e1; padding:8px 10px;">&nbsp;</td>';
                }
                html += '</tr>';
            }
            html += '</tbody></table><p><br></p>';
            restoreEditorSelection();
            try { document.execCommand('insertHTML', false, html); } catch (e) {}
            normalizeEditorContent(true);
            saveEditorSelection();
            updateWordCount();
            scheduleEditorReflow(30);
        }

        function updateHtmlStats() {
            if (!editorWordCount || !htmlCodeEditor) return;
            const code = htmlCodeEditor.value || '';
            const lines = code ? code.split('\n').length : 0;
            const chars = code.length;
            editorWordCount.textContent = lines + ' line' + (lines === 1 ? '' : 's') + ' \u2022 ' + chars + ' character' + (chars === 1 ? '' : 's') + ' (HTML)';
        }

        function buildHtmlPreviewSrcDoc(rawHtml, layout) {
            const mg = (layout.margin && PAGE_MARGINS[layout.margin]) ? PAGE_MARGINS[layout.margin] : PAGE_MARGINS.none;
            const titleText = docTitle ? escapeHtml(docTitle.value || 'Question Paper Preview') : 'Question Paper Preview';
            return '<!DOCTYPE html><html lang="bn"><head><meta charset="UTF-8">' +
                '<title>' + titleText + '</title>' +
                '<link rel="preconnect" href="https://fonts.googleapis.com">' +
                '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' +
                '<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Bengali:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">' +
                '<style>' +
                '@page { size: ' + layout.wMm + 'mm ' + layout.hMm + 'mm; margin: ' + mg.top + 'mm ' + mg.right + 'mm ' + mg.bottom + 'mm ' + mg.left + 'mm; }' +
                '*, *::before, *::after { box-sizing: border-box; }' +
                'html, body { margin: 0; padding: 0; width: ' + layout.wMm + 'mm; background: #ffffff; color: #0f172a; font-family: "Noto Serif Bengali", "Plus Jakarta Sans", "Segoe UI", Tahoma, Arial, sans-serif; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }' +
                '.sq-preview-page { width: ' + layout.wMm + 'mm; min-height: ' + layout.hMm + 'mm; margin: 0; padding: ' + mg.top + 'mm ' + mg.right + 'mm ' + mg.bottom + 'mm ' + mg.left + 'mm; background: #ffffff; overflow-wrap: break-word; }' +
                '.sq-preview-page img { max-width: 100%; height: auto; }' +
                '.sq-preview-page table { border-collapse: collapse; }' +
                '.sq-preview-page tr, .sq-preview-page img { break-inside: avoid; page-break-inside: avoid; }' +
                '.sq-preview-page thead { display: table-header-group; }' +
                '.sq-preview-empty { color: #94a3b8; font-family: "Plus Jakarta Sans", sans-serif; font-size: 13px; text-align: center; margin: 40px 24px; padding: 60px 20px; border: 1.5px dashed #cbd5e1; border-radius: 10px; }' +
                '</style></head><body><div class="sq-preview-page">' +
                (String(rawHtml || '').trim() ? rawHtml : '<div class="sq-preview-empty">বাম পাশের HTML Code এডিটরে কোড লিখলে বা paste করলে এখানে A4 পেজে live preview দেখাবে।</div>') +
                '</div></body></html>';
        }

        function highlightCssChunk(cssText) {
            let out = escapeHtml(cssText);
            out = out.replace(/(\/\*[\s\S]*?\*\/)/g, '<span class="tok-comment">$1</span>');
            out = out.replace(/(@[a-z-]+)\b/gi, '<span class="tok-css-rule">$1</span>');
            out = out.replace(/([a-z-]+)(\s*:\s*)([^;{}\n]+)/gi, function(m, prop, colon, val) {
                return '<span class="tok-css-prop">' + prop + '</span>' + colon + '<span class="tok-css-val">' + val + '</span>';
            });
            return out;
        }

        function highlightHtmlTagChunk(tagText) {
            return escapeHtml(tagText).replace(
                /^(&lt;\/?)([a-zA-Z0-9:-]+)([\s\S]*?)(\/?&gt;)$/,
                function(m, open, name, attrs, close) {
                    const hiAttrs = attrs.replace(
                        /(\s+)([a-zA-Z0-9:_-]+)(\s*=\s*)((?:&quot;[\s\S]*?&quot;|&#39;[\s\S]*?&#39;|[^\s&]+))?/g,
                        function(am, sp, aname, eq, aval) {
                            if (eq && aval !== undefined) {
                                return sp + '<span class="tok-attr">' + aname + '</span>' + eq + '<span class="tok-val">' + aval + '</span>';
                            }
                            return sp + '<span class="tok-attr">' + aname + '</span>';
                        }
                    );
                    return '<span class="tok-bracket">' + open + '</span><span class="tok-tag">' + name + '</span>' + hiAttrs + '<span class="tok-bracket">' + close + '</span>';
                }
            );
        }

        function highlightHtmlCss(raw) {
            const src = String(raw || '');
            let result = '';
            const styleRe = /(<style\b[^>]*>)([\s\S]*?)(<\/style>)/gi;
            let lastIdx = 0;
            let sm;
            function highlightHtmlPart(part) {
                return part.replace(/(<!--[\s\S]*?-->|<\/?[a-zA-Z0-9:-]+(?:"[^"]*"|'[^']*'|[^'">])*>|&[a-zA-Z0-9#]+;)/g, function(tok) {
                    if (tok.indexOf('<!--') === 0) return '<span class="tok-comment">' + escapeHtml(tok) + '</span>';
                    if (tok.charAt(0) === '<') return highlightHtmlTagChunk(tok);
                    return '<span class="tok-entity">' + escapeHtml(tok) + '</span>';
                });
            }
            while ((sm = styleRe.exec(src)) !== null) {
                result += highlightHtmlPart(src.slice(lastIdx, sm.index));
                result += highlightHtmlTagChunk(sm[1]) + highlightCssChunk(sm[2]) + highlightHtmlTagChunk(sm[3]);
                lastIdx = styleRe.lastIndex;
            }
            result += highlightHtmlPart(src.slice(lastIdx));
            return result + (src.endsWith('\n') ? ' ' : '\n');
        }

        function syncHtmlCodeDecorations() {
            if (!htmlCodeEditor) return;
            const code = htmlCodeEditor.value || '';
            if (htmlLineNumbers) {
                const lineCount = Math.max(1, code.split('\n').length);
                let nums = '';
                for (let i = 1; i <= lineCount; i++) nums += i + (i < lineCount ? '\n' : '');
                htmlLineNumbers.textContent = nums;
            }
            if (htmlSyntaxHighlight) {
                htmlSyntaxHighlight.innerHTML = highlightHtmlCss(code);
            }
        }

        function syncHtmlCodeScroll() {
            if (!htmlCodeEditor) return;
            if (htmlLineNumbers) htmlLineNumbers.scrollTop = htmlCodeEditor.scrollTop;
            if (htmlSyntaxHighlight) {
                htmlSyntaxHighlight.scrollTop = htmlCodeEditor.scrollTop;
                htmlSyntaxHighlight.scrollLeft = htmlCodeEditor.scrollLeft;
            }
        }

        function stepHtmlPreviewZoom(delta) {
            const layout = getEditorLayout();
            const availW = Math.max(240, (htmlPreviewStage ? htmlPreviewStage.clientWidth : layout.wPx) - 44);
            const fitScale = Math.min(1, availW / layout.wPx);
            const base = (htmlPreviewZoomMode === 'fit') ? fitScale : htmlPreviewZoomValue;
            htmlPreviewZoomMode = 'manual';
            htmlPreviewZoomValue = Math.min(1.5, Math.max(0.3, Math.round((base + delta) * 100) / 100));
            if (htmlZoomFitBtn) htmlZoomFitBtn.classList.remove('active');
            scaleHtmlPreviewFrame();
        }

        function setHtmlPreviewFit() {
            htmlPreviewZoomMode = 'fit';
            if (htmlZoomFitBtn) htmlZoomFitBtn.classList.add('active');
            scaleHtmlPreviewFrame();
        }

        function scaleHtmlPreviewFrame() {
            if (!htmlPreviewFrame || !htmlPreviewScaleWrap || !htmlPreviewStage) return;
            const layout = getEditorLayout();
            const availW = Math.max(240, htmlPreviewStage.clientWidth - 44);
            const fitScale = Math.min(1, availW / layout.wPx);
            const scale = (htmlPreviewZoomMode === 'fit') ? fitScale : Math.min(1.5, Math.max(0.3, htmlPreviewZoomValue));
            htmlPreviewFrame.style.width = layout.wPx.toFixed(2) + 'px';
            htmlPreviewFrame.style.height = layout.hPx.toFixed(2) + 'px';
            const contentDoc = htmlPreviewFrame.contentDocument;
            const pageEl = contentDoc ? contentDoc.querySelector('.sq-preview-page') : null;
            let contentH = layout.hPx;
            if (pageEl) {
                contentH = Math.max(layout.hPx, Math.ceil(pageEl.getBoundingClientRect().height), pageEl.scrollHeight || 0);
            } else if (contentDoc && contentDoc.body) {
                contentH = Math.max(layout.hPx, contentDoc.body.scrollHeight || 0);
            }
            htmlPreviewFrame.style.height = contentH.toFixed(2) + 'px';
            htmlPreviewFrame.style.transform = 'scale(' + scale.toFixed(4) + ')';
            htmlPreviewScaleWrap.style.width = (layout.wPx * scale).toFixed(2) + 'px';
            htmlPreviewScaleWrap.style.height = (contentH * scale).toFixed(2) + 'px';
            if (htmlPreviewZoomLabel) {
                htmlPreviewZoomLabel.textContent = Math.round(scale * 100) + '%';
            }
            if (htmlZoomFitBtn) {
                htmlZoomFitBtn.classList.toggle('active', htmlPreviewZoomMode === 'fit');
            }
            if (editorPageCount) {
                const pages = Math.max(1, Math.ceil((contentH - 4) / Math.max(1, layout.hPx)));
                editorPageCount.textContent = 'Page 1 of ' + pages;
            }
        }

        function updateHtmlLivePreview(immediate) {
            if (!htmlPreviewFrame || !htmlCodeEditor) return;
            const run = function() {
                htmlPreviewTimer = null;
                const layout = getEditorLayout();
                if (htmlPreviewDimsLabel) {
                    htmlPreviewDimsLabel.textContent = formatPageDims(layout.size, layout.orientation);
                }
                const srcDoc = buildHtmlPreviewSrcDoc(htmlCodeEditor.value || '', layout);
                htmlPreviewFrame.onload = function() {
                    scaleHtmlPreviewFrame();
                    setTimeout(scaleHtmlPreviewFrame, 250);
                };
                htmlPreviewFrame.srcdoc = srcDoc;
                updateHtmlStats();
                if (editorLayoutNote) {
                    editorLayoutNote.innerHTML = '<i class="fa-solid fa-code"></i> HTML Code &bull; ' + formatPageDims(layout.size, layout.orientation);
                }
            };
            if (htmlPreviewTimer) clearTimeout(htmlPreviewTimer);
            if (immediate) {
                run();
            } else {
                htmlPreviewTimer = setTimeout(run, 160);
            }
        }

        function applyEditorTabUI(tab) {
            const isHtml = (tab === 'html');
            if (tabVisualBtn) tabVisualBtn.classList.toggle('active', !isHtml);
            if (tabHtmlBtn) tabHtmlBtn.classList.toggle('active', isHtml);
            if (editorToolbar) editorToolbar.style.display = isHtml ? 'none' : '';
            if (editorStage) editorStage.style.display = isHtml ? 'none' : '';
            if (htmlWorkspace) htmlWorkspace.style.display = isHtml ? 'grid' : 'none';
            if (docModalBox && modalState.mode !== 'pdf') {
                docModalBox.classList.toggle('html-code-active', isHtml);
            }
            if (docModeBadge && modalState.mode !== 'pdf') {
                if (isHtml) {
                    docModeBadge.className = 'mode-hint-badge editor';
                    docModeBadge.style.background = '#f5f3ff';
                    docModeBadge.style.color = '#6d28d9';
                    docModeBadge.innerHTML = '<i class="fa-solid fa-code"></i> HTML Code Mode';
                } else {
                    docModeBadge.className = 'mode-hint-badge editor';
                    docModeBadge.style.background = '';
                    docModeBadge.style.color = '';
                    docModeBadge.innerHTML = '<i class="fa-solid fa-pen-nib"></i> Visual Editor';
                }
            }
            if (htmlPreservedBanner) {
                const showWarn = (!isHtml && htmlCodeBuffer.trim() !== '');
                htmlPreservedBanner.classList.toggle('show', showWarn);
            }
            if (isHtml) {
                syncHtmlCodeDecorations();
                syncHtmlCodeScroll();
                updateHtmlLivePreview(true);
            } else {
                updateWordCount();
                scheduleEditorReflow(30);
            }
        }

        function switchEditorTab(targetTab) {
            const next = (targetTab === 'html') ? 'html' : 'visual';
            if (next === currentEditorTab) return;

            if (currentEditorTab === 'visual') {
                visualBufferHtml = serializeEditorHtml();
                if (next === 'html') {
                    const hasVisualRealContent = (richEditor && ((richEditor.innerText || '').replace(/\u00a0/g, ' ').trim() !== '' || !!richEditor.querySelector('img, table')));
                    if (htmlCodeBuffer.trim() === '' && hasVisualRealContent) {
                        htmlCodeBuffer = visualBufferHtml;
                    }
                    if (htmlCodeEditor) htmlCodeEditor.value = htmlCodeBuffer;
                    if (editorPageMargin && editorPageMargin.value === 'normal' && modalState.editingId === 0) {
                        editorPageMargin.value = 'none';
                        if (docPageMargin) docPageMargin.value = 'none';
                    }
                }
            } else {
                htmlCodeBuffer = htmlCodeEditor ? htmlCodeEditor.value : '';
                if (next === 'visual' && editorPageMargin && editorPageMargin.value === 'none') {
                    editorPageMargin.value = 'normal';
                    if (docPageMargin) docPageMargin.value = 'normal';
                }
            }

            currentEditorTab = next;
            if (docEditorMode) docEditorMode.value = currentEditorTab;
            applyEditorTabUI(currentEditorTab);
            if (currentEditorTab === 'html' && htmlCodeEditor) {
                setTimeout(function(){ htmlCodeEditor.focus(); }, 60);
            }
        }

        function toggleEditorFullscreen() {
            docModalBox.classList.toggle('fullscreen-mode');
            const btn = document.getElementById('editorFullscreenBtn');
            if (btn) {
                btn.innerHTML = docModalBox.classList.contains('fullscreen-mode')
                    ? '<i class="fa-solid fa-compress"></i>'
                    : '<i class="fa-solid fa-expand"></i>';
            }
            if (currentEditorTab === 'html') {
                setTimeout(scaleHtmlPreviewFrame, 50);
            } else {
                scheduleEditorReflow(30);
            }
        }

        function updateWordCount() {
            if (!editorWordCount || !richEditor) return;
            const text = (richEditor.innerText || '').replace(/\u00a0/g, ' ').trim();
            const words = text ? text.split(/\s+/).length : 0;
            const chars = text.length;
            editorWordCount.textContent = words + ' word' + (words === 1 ? '' : 's') + ' \u2022 ' + chars + ' character' + (chars === 1 ? '' : 's');
            const hasMedia = !!richEditor.querySelector('img, table, hr');
            richEditor.classList.toggle('is-empty', !text && !hasMedia);
            updateEditorPageIndicator();
        }

        if (richEditor) {
            richEditor.addEventListener('input', function() {
                normalizeEditorContent(true);
                updateWordCount();
                saveEditorSelection();
                scheduleEditorReflow(50);
            });
            richEditor.addEventListener('keyup', saveEditorSelection);
            richEditor.addEventListener('mouseup', saveEditorSelection);
            richEditor.addEventListener('focus', saveEditorSelection);
        }

        if (htmlCodeEditor) {
            htmlCodeEditor.addEventListener('input', function() {
                htmlCodeBuffer = htmlCodeEditor.value;
                syncHtmlCodeDecorations();
                syncHtmlCodeScroll();
                updateHtmlLivePreview(false);
            });
            htmlCodeEditor.addEventListener('scroll', syncHtmlCodeScroll);
            htmlCodeEditor.addEventListener('keydown', function(e) {
                if (e.key === 'Tab') {
                    e.preventDefault();
                    const start = this.selectionStart;
                    const end = this.selectionEnd;
                    this.value = this.value.substring(0, start) + '  ' + this.value.substring(end);
                    this.selectionStart = this.selectionEnd = start + 2;
                    htmlCodeBuffer = this.value;
                    syncHtmlCodeDecorations();
                    syncHtmlCodeScroll();
                    updateHtmlLivePreview(false);
                }
            });
        }

        /* Google Drive PDF link */
        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, function(ch) {
                return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[ch];
            });
        }

        function extractDriveFileId(url) {
            const s = String(url || '').trim();
            if (!s) return '';
            let m = s.match(/\/file\/d\/([a-zA-Z0-9_-]{10,})/);
            if (m) return m[1];
            m = s.match(/[?&]id=([a-zA-Z0-9_-]{10,})/);
            if (m) return m[1];
            m = s.match(/\/d\/([a-zA-Z0-9_-]{10,})/);
            if (m) return m[1];
            return '';
        }

        function isValidDrivePdfUrl(url) {
            const s = String(url || '').trim();
            if (!/^https?:\/\/(drive\.google\.com)\//i.test(s)) return false;
            return !!extractDriveFileId(s);
        }

        function updateDriveLinkPreview() {
            if (!docDriveLink || !pdfSelectedInfo || !pdfSelectedText) return;
            const val = String(docDriveLink.value || '').trim();
            if (val && isValidDrivePdfUrl(val)) {
                pdfSelectedText.textContent = 'Valid Google Drive PDF link detected (File ID: ' + extractDriveFileId(val) + ')';
                pdfSelectedInfo.classList.add('show');
            } else {
                pdfSelectedInfo.classList.remove('show');
            }
        }

        if (docDriveLink) {
            docDriveLink.addEventListener('input', updateDriveLinkPreview);
            docDriveLink.addEventListener('change', updateDriveLinkPreview);
        }

        /* Submit validation & sync */
        if (docForm) {
            docForm.addEventListener('submit', function(e) {
                const mode = modalState.mode;
                if (mode === 'editor') {
                    if (docEditorMode) docEditorMode.value = currentEditorTab;
                    if (currentEditorTab === 'html') {
                        const rawCode = htmlCodeEditor ? htmlCodeEditor.value : '';
                        const stripped = rawCode
                            .replace(/<style\b[^>]*>[\s\S]*?<\/style>/gi, '')
                            .replace(/<[^>]*>/g, '')
                            .replace(/&nbsp;|&#160;/gi, ' ')
                            .trim();
                        if (!stripped && !/<(img|table)\b/i.test(rawCode)) {
                            e.preventDefault();
                            alert('Please write some HTML content before saving.');
                            if (htmlCodeEditor) htmlCodeEditor.focus();
                            return false;
                        }
                        docContentHtml.value = rawCode;
                    } else {
                        const html = serializeEditorHtml();
                        const plain = (richEditor.innerText || '').replace(/\u00a0/g, ' ').trim();
                        if (!plain && !/<(img|table)\b/i.test(html)) {
                            e.preventDefault();
                            alert('Please write some content in the editor before saving.');
                            richEditor.focus();
                            return false;
                        }
                        docContentHtml.value = html;
                    }
                    if (docDriveLink) {
                        docDriveLink.disabled = true;
                        docDriveLink.required = false;
                    }
                } else {
                    if (docDriveLink) {
                        docDriveLink.disabled = false;
                        docDriveLink.required = true;
                    }
                    const val = docDriveLink ? String(docDriveLink.value || '').trim() : '';
                    if (!val) {
                        e.preventDefault();
                        alert('Please paste a Google Drive PDF link.');
                        if (docDriveLink) docDriveLink.focus();
                        return false;
                    }
                    if (!isValidDrivePdfUrl(val)) {
                        e.preventDefault();
                        alert('Please enter a valid Google Drive PDF link (e.g. https://drive.google.com/file/d/FILE_ID/view?usp=sharing).');
                        if (docDriveLink) docDriveLink.focus();
                        return false;
                    }
                }
            });
        }

        /* Expose functions used by inline HTML event attributes */
        window.focusListSection = focusListSection;
        window.filterDocTable = filterDocTable;
        window.openDocChoiceModal = openDocChoiceModal;
        window.backToChoice = backToChoice;
        window.selectDocMode = selectDocMode;
        window.openEditDoc = openEditDoc;
        window.closeDocModal = closeDocModal;
        window.saveEditorSelection = saveEditorSelection;
        window.execEditorCmd = execEditorCmd;
        window.insertEditorTable = insertEditorTable;
        window.toggleEditorFullscreen = toggleEditorFullscreen;
        window.applyEditorPageLayout = applyEditorPageLayout;
        window.switchEditorTab = switchEditorTab;
        window.updateHtmlLivePreview = updateHtmlLivePreview;
        window.stepHtmlPreviewZoom = stepHtmlPreviewZoom;
        window.setHtmlPreviewFit = setHtmlPreviewFit;

        /* Modal close events */
        docModal.addEventListener('click', function(e) {
            if (e.target === docModal) closeDocModal();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && docModal.classList.contains('active')) {
                closeDocModal();
            }
        });

        window.addEventListener('resize', function() {
            if (docModal.classList.contains('active')) {
                if (currentEditorTab === 'html') {
                    scaleHtmlPreviewFrame();
                } else {
                    scheduleEditorReflow(80);
                    updateEditorPageIndicator();
                }
            }
        });

        /* Init */
        document.addEventListener('DOMContentLoaded', function() {
            initFilterCascade();
            try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) {}
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(function() {
                    scheduleEditorReflow(0);
                    updateEditorPageIndicator();
                });
            }

            if (OLD_INPUT) {
                const t = (OLD_INPUT.content_type === 'pdf') ? 'pdf' : 'editor';
                openAddDocMode(t);
                docTitle.value = OLD_INPUT.title || '';
                docClass.value = OLD_INPUT.class_id ? String(OLD_INPUT.class_id) : '';
                docSection.value = OLD_INPUT.section_id ? String(OLD_INPUT.section_id) : '';
                docSubject.value = OLD_INPUT.subject_id ? String(OLD_INPUT.subject_id) : '';
                applyClassFilter(docSection, docClass.value, true);
                applyClassFilter(docSubject, docClass.value, false);
                if (OLD_INPUT.section_id) docSection.value = String(OLD_INPUT.section_id);
                if (OLD_INPUT.subject_id) docSubject.value = String(OLD_INPUT.subject_id);
                if (docExamName) docExamName.value = OLD_INPUT.exam_name || '';
                if (docAcademicYear) docAcademicYear.value = OLD_INPUT.academic_year || DEFAULT_SESSION || '';
                if (docDescription) docDescription.value = OLD_INPUT.description || '';
                if (docFullMarks) docFullMarks.value = OLD_INPUT.full_marks || '';
                if (docDuration) docDuration.value = OLD_INPUT.duration || '';
                if (t === 'editor') {
                    setEditorPageLayout(OLD_INPUT.page_size, OLD_INPUT.page_orientation, OLD_INPUT.page_margin);
                    const oldMode = (String(OLD_INPUT.editor_mode || 'visual').toLowerCase() === 'html') ? 'html' : 'visual';
                    if (oldMode === 'html') {
                        htmlCodeBuffer = String(OLD_INPUT.content_html || '');
                        if (htmlCodeEditor) htmlCodeEditor.value = htmlCodeBuffer;
                        currentEditorTab = 'html';
                        if (docEditorMode) docEditorMode.value = 'html';
                        applyEditorTabUI('html');
                    } else {
                        visualBufferHtml = String(OLD_INPUT.content_html || '');
                        setEditorHtml(visualBufferHtml);
                        currentEditorTab = 'visual';
                        if (docEditorMode) docEditorMode.value = 'visual';
                        applyEditorTabUI('visual');
                    }
                } else if (docDriveLink) {
                    docDriveLink.value = OLD_INPUT.drive_link || '';
                    updateDriveLinkPreview();
                }
            } else if (AUTO_OPEN === 'edit' && AUTO_EDIT_ID > 0) {
                openEditDoc(AUTO_EDIT_ID);
            } else if (AUTO_OPEN === 'editor') {
                openAddDocMode('editor');
            } else if (AUTO_OPEN === 'pdf') {
                openAddDocMode('pdf');
            } else if (AUTO_OPEN === 'choice') {
                openDocChoiceModal();
            }
        });
    })();
    </script>
</body>
</html>
