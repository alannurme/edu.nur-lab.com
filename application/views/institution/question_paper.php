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
        'content_html'  => (string)($d->content_html ?? ''),
        'file_path'     => (string)($d->file_path ?? ''),
        'file_name'     => (string)($d->file_name ?? ''),
        'file_size'     => (string)($d->file_size ?? ''),
        'drive_link'    => (string)($d->drive_link ?? '')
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
            padding: 20px;
            box-sizing: border-box;
        }

        .doc-modal-overlay.active {
            display: flex;
            animation: sqFadeIn 0.2s ease-out;
        }

        .doc-modal-box {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 880px;
            max-height: 92vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.3);
            overflow: hidden;
            animation: sqSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .doc-modal-box.choice-modal {
            max-width: 860px;
        }

        .doc-modal-box.fullscreen-mode {
            max-width: 98vw;
            height: 96vh;
            max-height: 96vh;
        }

        .doc-modal-header {
            padding: 18px 24px;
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
            padding: 22px 24px;
            overflow-y: auto;
            flex: 1;
        }

        .doc-modal-footer {
            padding: 15px 24px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            flex-shrink: 0;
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
            min-height: 280px;
            max-height: 460px;
            overflow-y: auto;
            padding: 16px 18px;
            outline: none;
            font-family: 'Noto Serif Bengali', 'Plus Jakarta Sans', sans-serif;
            font-size: 15px;
            line-height: 1.75;
            color: #0f172a;
            background: #ffffff;
        }

        .fullscreen-mode .editor-surface {
            max-height: none;
            flex: 1;
        }

        .editor-surface:empty::before {
            content: attr(data-placeholder);
            color: #94a3b8;
            pointer-events: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13.5px;
        }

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
                <input type="hidden" name="content_html" id="docContentHtml" value="">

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
                        <label class="form-label">Content <span class="req">*</span></label>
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
                            <div id="richEditor" class="editor-surface" contenteditable="true" data-placeholder="Write your <?php echo html_escape(strtolower($config['label'])); ?> content here..."></div>
                            <div class="editor-statusbar">
                                <span id="editorWordCount">0 words &bull; 0 characters</span>
                                <span class="bn-note"><i class="fa-solid fa-print"></i> Saves a print-ready A4 PDF layout</span>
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
        const docFormTitleText = document.getElementById('docFormTitleText');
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
        let savedRange = null;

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
            const fsBtn = document.getElementById('editorFullscreenBtn');
            if (fsBtn) fsBtn.innerHTML = '<i class="fa-solid fa-expand"></i>';
        }

        function resetFormFields() {
            docForm.reset();
            docFormId.value = '';
            docContentHtml.value = '';
            richEditor.innerHTML = '';
            if (docDriveLink) docDriveLink.value = '';
            pdfSelectedInfo.classList.remove('show');
            pdfCurrentInfo.classList.remove('show');
            if (docAcademicYear) docAcademicYear.value = DEFAULT_SESSION || '';
            if (docClass) docClass.value = '';
            if (docSection) docSection.value = '';
            if (docSubject) docSubject.value = '';
            if (docExamName) docExamName.value = '';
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
            const existingHtml = richEditor ? richEditor.innerHTML : '';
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
            richEditor.innerHTML = existingHtml;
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
            docContentHtml.value = isEditor ? richEditor.innerHTML : '';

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

            richEditor.innerHTML = doc.content_html || '';
            updateWordCount();

            if (ctype === 'pdf') {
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
            } else {
                pdfCurrentInfo.classList.remove('show');
            }

            setFormMode(ctype, true);
            docModal.classList.add('active');
            setTimeout(function(){ if (docTitle) docTitle.focus(); }, 120);
        }

        /* Rich Editor */
        function saveEditorSelection() {
            const sel = window.getSelection();
            if (sel && sel.rangeCount > 0 && richEditor.contains(sel.getRangeAt(0).commonAncestorContainer)) {
                savedRange = sel.getRangeAt(0).cloneRange();
            }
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
            saveEditorSelection();
            updateWordCount();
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
            saveEditorSelection();
            updateWordCount();
        }

        function toggleEditorFullscreen() {
            docModalBox.classList.toggle('fullscreen-mode');
            const btn = document.getElementById('editorFullscreenBtn');
            if (btn) {
                btn.innerHTML = docModalBox.classList.contains('fullscreen-mode')
                    ? '<i class="fa-solid fa-compress"></i>'
                    : '<i class="fa-solid fa-expand"></i>';
            }
        }

        function updateWordCount() {
            if (!editorWordCount || !richEditor) return;
            const text = (richEditor.innerText || '').replace(/\u00a0/g, ' ').trim();
            const words = text ? text.split(/\s+/).length : 0;
            const chars = text.length;
            editorWordCount.textContent = words + ' word' + (words === 1 ? '' : 's') + ' \u2022 ' + chars + ' character' + (chars === 1 ? '' : 's');
        }

        if (richEditor) {
            richEditor.addEventListener('input', function() {
                updateWordCount();
                saveEditorSelection();
            });
            richEditor.addEventListener('keyup', saveEditorSelection);
            richEditor.addEventListener('mouseup', saveEditorSelection);
            richEditor.addEventListener('focus', saveEditorSelection);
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
                    const html = richEditor.innerHTML.trim();
                    const plain = (richEditor.innerText || '').replace(/\u00a0/g, ' ').trim();
                    if (!plain && !/<(img|table)\b/i.test(html)) {
                        e.preventDefault();
                        alert('Please write some content in the editor before saving.');
                        richEditor.focus();
                        return false;
                    }
                    docContentHtml.value = html;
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

        /* Modal close events */
        docModal.addEventListener('click', function(e) {
            if (e.target === docModal) closeDocModal();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && docModal.classList.contains('active')) {
                closeDocModal();
            }
        });

        /* Init */
        document.addEventListener('DOMContentLoaded', function() {
            initFilterCascade();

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
                    richEditor.innerHTML = OLD_INPUT.content_html || '';
                    updateWordCount();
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
