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
$is_pdf = (($doc->content_type ?? 'editor') === 'pdf');
$is_html_mode = (!$is_pdf && strtolower(trim((string)($doc->editor_mode ?? 'visual'))) === 'html');

$inst_name = !empty($institution->school_name) ? (string)$institution->school_name : 'Institution';
$branch_name = !empty($institution->branch_name) ? (string)$institution->branch_name : '';
$address_parts = array();
if (!empty($institution->address)) $address_parts[] = trim((string)$institution->address);
if (!empty($institution->city)) $address_parts[] = trim((string)$institution->city);
if (!empty($institution->state)) $address_parts[] = trim((string)$institution->state);
$inst_address = implode(', ', array_filter($address_parts));
$inst_phone = !empty($institution->phone) ? (string)$institution->phone : '';
$inst_email = !empty($institution->email) ? (string)$institution->email : '';

$logo_rel = !empty($institution->logo) ? 'uploads/' . ltrim((string)$institution->logo, '/') : '';
$has_logo = ($logo_rel !== '' && file_exists(FCPATH . $logo_rel));
$logo_url = $has_logo ? base_url($logo_rel) : '';

$doc_type_label = 'QUESTION PAPER';
$doc_title_text = !empty($doc->title) ? (string)$doc->title : ($config['label'] . ' #' . intval($doc->id));

// Page layout selected in the editor
$sq_page_sizes = array(
    'a4'     => array('label' => 'A4', 'w' => 210, 'h' => 297, 'unit' => 'mm'),
    'a3'     => array('label' => 'A3', 'w' => 297, 'h' => 420, 'unit' => 'mm'),
    'a5'     => array('label' => 'A5', 'w' => 148, 'h' => 210, 'unit' => 'mm'),
    'letter' => array('label' => 'Letter', 'w_in' => 8.5, 'h_in' => 11, 'w' => 215.9, 'h' => 279.4, 'unit' => 'in'),
    'legal'  => array('label' => 'Legal', 'w_in' => 8.5, 'h_in' => 14, 'w' => 215.9, 'h' => 355.6, 'unit' => 'in'),
    'b5'     => array('label' => 'B5', 'w' => 176, 'h' => 250, 'unit' => 'mm')
);
$sq_page_margins = array(
    'none'   => array('top' => 0,  'right' => 0,  'bottom' => 0,  'left' => 0),
    'normal' => array('top' => 16, 'right' => 15, 'bottom' => 14, 'left' => 15),
    'narrow' => array('top' => 10, 'right' => 10, 'bottom' => 10, 'left' => 10),
    'wide'   => array('top' => 24, 'right' => 22, 'bottom' => 20, 'left' => 22)
);
$sq_layout_size = strtolower(trim((string)($doc->page_size ?? 'a4')));
if (!isset($sq_page_sizes[$sq_layout_size])) $sq_layout_size = 'a4';
$sq_layout_orient = strtolower(trim((string)($doc->page_orientation ?? 'portrait')));
if ($sq_layout_orient !== 'landscape') $sq_layout_orient = 'portrait';
$sq_layout_margin = strtolower(trim((string)($doc->page_margin ?? ($is_html_mode ? 'none' : 'normal'))));
if (!isset($sq_page_margins[$sq_layout_margin])) $sq_layout_margin = $is_html_mode ? 'none' : 'normal';
$sq_sz = $sq_page_sizes[$sq_layout_size];
$sq_mg = $sq_page_margins[$sq_layout_margin];
$sq_page_w_mm = ($sq_layout_orient === 'landscape') ? $sq_sz['h'] : $sq_sz['w'];
$sq_page_h_mm = ($sq_layout_orient === 'landscape') ? $sq_sz['w'] : $sq_sz['h'];
if ($sq_sz['unit'] === 'in') {
    $sq_disp_w = ($sq_layout_orient === 'landscape') ? $sq_sz['h_in'] : $sq_sz['w_in'];
    $sq_disp_h = ($sq_layout_orient === 'landscape') ? $sq_sz['w_in'] : $sq_sz['h_in'];
    $sq_layout_dims = $sq_disp_w . ' × ' . $sq_disp_h . ' in';
} else {
    $sq_layout_dims = $sq_page_w_mm . ' × ' . $sq_page_h_mm . ' mm';
}
$sq_layout_label = $sq_sz['label'] . ' ' . ($sq_layout_orient === 'landscape' ? 'Landscape' : 'Portrait');
$sq_layout_summary = $sq_layout_label . ' • ' . $sq_layout_dims;

$list_url = site_url('institution/' . $config['route']);
$edit_url = site_url('institution/' . $config['route'] . '?edit=' . intval($doc->id));
$print_url = site_url('institution/' . $config['print_route'] . '/' . intval($doc->id));

$rel_pdf = trim((string)($doc->file_path ?? ''));
$drive_link = trim((string)($doc->drive_link ?? ''));
$gdrive_id = '';
foreach (array($drive_link, $rel_pdf) as $cand) {
    if ($cand === '') continue;
    if (preg_match('#drive\.google\.com/file/d/([a-zA-Z0-9_-]{10,})#', $cand, $gm)) {
        $gdrive_id = $gm[1];
        break;
    }
    if (preg_match('#drive\.google\.com/[^#]*[?&]id=([a-zA-Z0-9_-]{10,})#', $cand, $gm)) {
        $gdrive_id = $gm[1];
        break;
    }
}
$is_gdrive = ($gdrive_id !== '');
$gdrive_preview_url = $is_gdrive ? ('https://drive.google.com/file/d/' . $gdrive_id . '/preview') : '';
$gdrive_open_url = ($drive_link !== '' && preg_match('#^https?://#i', $drive_link))
    ? $drive_link
    : ($is_gdrive ? ('https://drive.google.com/file/d/' . $gdrive_id . '/view') : '');
$local_pdf_exists = ($rel_pdf !== '' && strpos($rel_pdf, 'uploads/') === 0 && is_file(FCPATH . $rel_pdf));
$pdf_exists = ($is_gdrive || $local_pdf_exists);
$pdf_url = $is_gdrive ? $gdrive_preview_url : ($local_pdf_exists ? base_url($rel_pdf) : '');
$pdf_open_url = $is_gdrive ? $gdrive_open_url : $pdf_url;
$pdf_iframe_src = $is_gdrive ? $gdrive_preview_url : ($pdf_url !== '' ? ($pdf_url . '#toolbar=1&view=FitH') : '');

$updated_ts = !empty($doc->updated_at) ? strtotime((string)$doc->updated_at) : time();
$updated_fmt = $updated_ts ? date('d M Y, h:i A', $updated_ts) : '';
$generated_fmt = date('d M Y');

$autoprint_json = json_encode((bool)$autoprint, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo html_escape($doc_title_text); ?> - <?php echo html_escape($inst_name); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Bengali:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --brand-amber: #f59e0b;
            --brand-dark: #0f172a;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-soft: #cbd5e1;
            --border-light: #e2e8f0;
            --bg-shell: #eef2f7;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Noto Serif Bengali', 'Plus Jakarta Sans', 'Segoe UI', Tahoma, Arial, sans-serif;
            color: var(--text-main);
            background: var(--bg-shell);
            -webkit-font-smoothing: antialiased;
        }

        /* Top action toolbar (screen only) */
        .print-toolbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: #0f172a;
            color: #ffffff;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.18);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        .toolbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .toolbar-badge {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.4);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .toolbar-title {
            font-size: 14.5px;
            font-weight: 700;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 420px;
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tb-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.16s ease;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        .tb-btn-ghost {
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
            border-color: rgba(255, 255, 255, 0.16);
        }

        .tb-btn-ghost:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
        }

        .tb-btn-amber {
            background: #f59e0b;
            color: #0f172a;
        }

        .tb-btn-amber:hover {
            background: #fbbf24;
        }

        .tb-btn-emerald {
            background: #10b981;
            color: #ffffff;
        }

        .tb-btn-emerald:hover {
            background: #059669;
        }

        .toolbar-hint {
            width: 100%;
            font-size: 11.5px;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Editor A4 sheet */
        .page-wrap {
            padding: 26px 16px 46px;
            display: flex;
            justify-content: center;
        }

        .sheet {
            width: 210mm;
            max-width: 100%;
            min-height: 297mm;
            background: #ffffff;
            padding: 16mm 15mm 14mm;
            box-shadow: 0 18px 45px -12px rgba(15, 23, 42, 0.22);
            border-radius: 4px;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        /* Document header */
        .doc-header {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 12px;
            border-bottom: 2.5px solid #0f172a;
            position: relative;
        }

        .doc-header::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: -5px;
            height: 1px;
            background: #0f172a;
        }

        .doc-logo {
            width: 68px;
            height: 68px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            overflow: hidden;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .doc-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .doc-inst-info {
            flex: 1;
            text-align: center;
            min-width: 0;
        }

        .doc-inst-name {
            margin: 0;
            font-size: 23px;
            font-weight: 700;
            line-height: 1.25;
            color: #0f172a;
            letter-spacing: 0.2px;
        }

        .doc-inst-branch {
            margin-top: 2px;
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
        }

        .doc-inst-meta {
            margin-top: 4px;
            font-size: 11.5px;
            color: #475569;
            font-family: 'Plus Jakarta Sans', 'Noto Serif Bengali', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 4px 12px;
        }

        .doc-header-spacer {
            width: 68px;
            flex-shrink: 0;
        }

        /* Title strip */
        .doc-title-block {
            text-align: center;
            margin-top: 18px;
            margin-bottom: 14px;
        }

        .doc-type-pill {
            display: inline-block;
            padding: 3px 14px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            color: #92400e;
            background: #fef3c7;
            border: 1px solid #fcd34d;
            border-radius: 999px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin-bottom: 6px;
        }

        .doc-main-title {
            margin: 0;
            font-size: 19px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.35;
        }

        /* Metadata grid */
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px 18px;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #f8fafc;
            margin-bottom: 16px;
            font-size: 12.5px;
        }

        .meta-item {
            display: flex;
            align-items: baseline;
            gap: 6px;
            min-width: 0;
        }

        .meta-label {
            font-weight: 700;
            color: #334155;
            white-space: nowrap;
            font-family: 'Plus Jakarta Sans', 'Noto Serif Bengali', sans-serif;
        }

        .meta-value {
            color: #0f172a;
            word-break: break-word;
        }

        /* Instructions / Description box */
        .doc-note-box {
            border: 1px solid #e2e8f0;
            border-left: 4px solid #f59e0b;
            background: #fffbeb;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 12.5px;
            line-height: 1.55;
        }

        .doc-note-title {
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #92400e;
            margin-bottom: 4px;
            font-family: 'Plus Jakarta Sans', 'Noto Serif Bengali', sans-serif;
        }

        .doc-note-body {
            color: #1e293b;
            white-space: pre-wrap;
            word-break: break-word;
        }

        /* Rich content body */
        .doc-content {
            flex: 1;
            font-size: 14px;
            line-height: 1.75;
            color: #0f172a;
            word-break: break-word;
            overflow-wrap: anywhere;
        }

        .doc-content:empty::before {
            content: 'No content available.';
            color: #94a3b8;
            font-style: italic;
        }

        .doc-content h1 {
            font-size: 20px;
            font-weight: 700;
            margin: 16px 0 8px;
            color: #0f172a;
            padding-bottom: 4px;
            border-bottom: 1px solid #e2e8f0;
        }

        .doc-content h2 {
            font-size: 17px;
            font-weight: 700;
            margin: 14px 0 6px;
            color: #0f172a;
        }

        .doc-content h3 {
            font-size: 15px;
            font-weight: 700;
            margin: 12px 0 5px;
            color: #1e293b;
        }

        .doc-content h4 {
            font-size: 14px;
            font-weight: 700;
            margin: 10px 0 4px;
            color: #334155;
        }

        .doc-content p {
            margin: 0 0 8px;
        }

        .doc-content ul,
        .doc-content ol {
            margin: 6px 0 12px;
            padding-left: 24px;
        }

        .doc-content li {
            margin-bottom: 4px;
        }

        .doc-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0;
            font-size: 12.5px;
        }

        .doc-content th,
        .doc-content td {
            border: 1px solid #94a3b8;
            padding: 6px 9px;
            text-align: left;
            vertical-align: top;
        }

        .doc-content th {
            background: #f1f5f9;
            font-weight: 700;
            color: #0f172a;
        }

        .doc-content blockquote {
            margin: 10px 0;
            padding: 8px 14px;
            border-left: 3px solid #f59e0b;
            background: #f8fafc;
            color: #334155;
        }

        .doc-content hr {
            border: 0;
            border-top: 1px solid #cbd5e1;
            margin: 14px 0;
        }

        .doc-content img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 8px auto;
        }

        /* Signature / footer */
        .doc-signatures {
            margin-top: 42px;
            padding-top: 8px;
            display: flex;
            justify-content: space-between;
            gap: 30px;
            font-size: 12px;
            color: #1e293b;
        }

        .sig-block {
            width: 210px;
            text-align: center;
        }

        .sig-line {
            border-top: 1px solid #0f172a;
            padding-top: 5px;
            font-weight: 600;
            color: #334155;
        }

        .doc-footer {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 10.5px;
            color: #64748b;
            font-family: 'Plus Jakarta Sans', 'Noto Serif Bengali', sans-serif;
        }

        /* PDF mode viewer */
        .pdf-shell {
            width: 100%;
            max-width: 1180px;
            margin: 18px auto 32px;
            padding: 0 16px;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        .pdf-meta-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }

        .pdf-meta-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .pdf-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #fee2e2;
            color: #dc2626;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .pdf-meta-title {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }

        .pdf-meta-sub {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        .pdf-viewer-card {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 12px 34px rgba(15, 23, 42, 0.1);
        }

        .pdf-viewer-frame {
            width: 100%;
            height: calc(100vh - 230px);
            min-height: 560px;
            border: 0;
            display: block;
            background: #f1f5f9;
        }

        .pdf-missing-card {
            background: #ffffff;
            border: 1px solid #fecaca;
            border-radius: 14px;
            padding: 40px 24px;
            text-align: center;
            max-width: 560px;
            margin: 40px auto;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .pdf-missing-card i {
            font-size: 42px;
            color: #dc2626;
            margin-bottom: 12px;
        }

        .pdf-missing-card h3 {
            margin: 0 0 6px;
            color: #0f172a;
            font-size: 18px;
        }

        .pdf-missing-card p {
            margin: 0 0 18px;
            color: #64748b;
            font-size: 13.5px;
        }

        @media (max-width: 720px) {
            .sheet {
                padding: 22px 18px;
            }
            .meta-grid {
                grid-template-columns: 1fr;
            }
            .doc-header-spacer {
                display: none;
            }
            .toolbar-title {
                max-width: 210px;
            }
        }

        /* Print / Save as PDF */
        @page {
            size: A4 portrait;
            margin: 12mm 11mm;
        }

        @media print {
            html, body {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .no-print {
                display: none !important;
            }

            .page-wrap {
                padding: 0 !important;
                display: block !important;
            }

            .sheet {
                width: auto !important;
                max-width: none !important;
                min-height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                background: #ffffff !important;
            }

            .doc-content table,
            .doc-content img,
            .doc-content tr,
            .meta-grid,
            .doc-note-box,
            .doc-signatures {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            .doc-content thead {
                display: table-header-group;
            }

            .doc-content h1,
            .doc-content h2,
            .doc-content h3,
            .doc-content h4 {
                page-break-after: avoid;
                break-after: avoid;
            }

            .doc-content p,
            .doc-content li {
                orphans: 3;
                widows: 3;
            }

            .pdf-shell {
                max-width: none;
                margin: 0;
                padding: 0;
            }
        }
        /* Page layout overrides from editor */
        .sheet {
            width: <?php echo $sq_page_w_mm; ?>mm;
            max-width: 100%;
            min-height: <?php echo $sq_page_h_mm; ?>mm;
            padding: <?php echo $sq_mg['top']; ?>mm <?php echo $sq_mg['right']; ?>mm <?php echo $sq_mg['bottom']; ?>mm <?php echo $sq_mg['left']; ?>mm;
        }
        /* Custom HTML/CSS mode: zero-bleed full-page wrapper */
        .sheet.html-mode-sheet {
            display: block;
            width: <?php echo $sq_page_w_mm; ?>mm;
            max-width: 100%;
            min-height: <?php echo $sq_page_h_mm; ?>mm;
            margin: 0;
            padding: <?php echo $sq_mg['top']; ?>mm <?php echo $sq_mg['right']; ?>mm <?php echo $sq_mg['bottom']; ?>mm <?php echo $sq_mg['left']; ?>mm;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .html-custom-content {
            width: 100%;
            margin: 0;
            padding: 0;
            overflow-wrap: break-word;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .html-custom-content img {
            max-width: 100%;
            height: auto;
        }
        .html-custom-content table {
            border-collapse: collapse;
        }
        @media print {
            .sheet.html-mode-sheet {
                width: <?php echo $sq_page_w_mm; ?>mm !important;
                max-width: none !important;
                min-height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }
            .html-custom-content,
            .html-custom-content * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .html-custom-content table {
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .html-custom-content thead {
                display: table-header-group;
            }
            .html-custom-content tr,
            .html-custom-content img,
            .html-custom-content blockquote {
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .html-custom-content h1,
            .html-custom-content h2,
            .html-custom-content h3,
            .html-custom-content h4 {
                page-break-after: avoid;
                break-after: avoid;
            }
            .html-custom-content p,
            .html-custom-content li {
                orphans: 3;
                widows: 3;
            }
        }
        @page {
            size: <?php echo $sq_page_w_mm; ?>mm <?php echo $sq_page_h_mm; ?>mm;
            margin: <?php echo $is_html_mode ? '0' : ($sq_mg['top'] . 'mm ' . $sq_mg['right'] . 'mm ' . $sq_mg['bottom'] . 'mm ' . $sq_mg['left'] . 'mm'); ?>;
        }
    </style>
</head>
<body>

<?php if ($is_pdf): ?>
    <!-- ==================== PDF VIEWER MODE ==================== -->
    <div class="print-toolbar no-print">
        <div class="toolbar-left">
            <span class="toolbar-badge"><i class="fa-solid fa-file-pdf"></i> PDF DOCUMENT</span>
            <span class="toolbar-title"><?php echo html_escape($doc_title_text); ?></span>
        </div>
        <div class="toolbar-actions">
            <a href="<?php echo html_escape($list_url); ?>" class="tb-btn tb-btn-ghost">
                <i class="fa-solid fa-arrow-left"></i> Back to List
            </a>
            <a href="<?php echo html_escape($edit_url); ?>" class="tb-btn tb-btn-ghost">
                <i class="fa-solid fa-pen-to-square"></i> Edit Details
            </a>
            <?php if ($pdf_exists): ?>
            <a href="<?php echo html_escape($pdf_open_url); ?>" target="_blank" rel="noopener" class="tb-btn tb-btn-ghost">
                <i class="fa-solid fa-up-right-from-square"></i> Open in New Tab
            </a>
            <button type="button" class="tb-btn tb-btn-emerald" onclick="printPdfViewer()">
                <i class="fa-solid fa-print"></i> Print / Save as PDF
            </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="pdf-shell">
        <?php if (!$pdf_exists): ?>
            <div class="pdf-missing-card">
                <i class="fa-solid fa-file-circle-xmark"></i>
                <h3>PDF Link Not Found</h3>
                <p>The Google Drive PDF link for this document is missing or invalid. Please edit the document and paste a valid Google Drive PDF link.</p>
                <a href="<?php echo html_escape($edit_url); ?>" class="tb-btn tb-btn-amber" style="display:inline-flex;">
                    <i class="fa-solid fa-link"></i> Add Google Drive Link
                </a>
            </div>
        <?php else: ?>
            <div class="pdf-meta-card">
                <div class="pdf-meta-left">
                    <div class="pdf-icon-box"><i class="fa-solid fa-file-pdf"></i></div>
                    <div>
                        <h1 class="pdf-meta-title"><?php echo html_escape($doc_title_text); ?></h1>
                        <div class="pdf-meta-sub">
                            <?php
                            $sub_bits = array();
                            if (!empty($doc->class_name)) $sub_bits[] = 'Class: ' . $doc->class_name;
                            if (!empty($doc->section_name)) $sub_bits[] = 'Section: ' . $doc->section_name;
                            if (!empty($doc->subject_name)) $sub_bits[] = 'Subject: ' . $doc->subject_name;
                            if (!empty($doc->file_name)) $sub_bits[] = $doc->file_name;
                            if (!empty($doc->file_size)) $sub_bits[] = $doc->file_size;
                            echo html_escape(implode('  •  ', $sub_bits));
                            ?>
                        </div>
                    </div>
                </div>
                <div style="font-size: 12px; color: #64748b;">
                    <i class="fa-solid fa-school" style="color:#f59e0b;"></i> <?php echo html_escape($inst_name); ?>
                </div>
            </div>

            <div class="pdf-viewer-card">
                <iframe id="pdfFrame" class="pdf-viewer-frame" src="<?php echo html_escape($pdf_iframe_src); ?>" title="<?php echo html_escape($doc_title_text); ?>"<?php echo $is_gdrive ? ' allow="autoplay"' : ''; ?>></iframe>
            </div>
        <?php endif; ?>
    </div>

    <script>
    function printPdfViewer() {
        var frame = document.getElementById('pdfFrame');
        var isGdrive = <?php echo $is_gdrive ? 'true' : 'false'; ?>;
        var pdfOpenUrl = <?php echo json_encode($pdf_open_url, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
        if (isGdrive) {
            if (pdfOpenUrl) window.open(pdfOpenUrl, '_blank', 'noopener');
            return;
        }
        if (frame && frame.contentWindow) {
            try {
                frame.contentWindow.focus();
                frame.contentWindow.print();
                return;
            } catch (e) {
                // Fallback below
            }
        }
        if (pdfOpenUrl) {
            window.open(pdfOpenUrl, '_blank');
        }
    }
    </script>

<?php elseif ($is_html_mode): ?>
    <!-- ==================== CUSTOM HTML/CSS A4 PRINT MODE ==================== -->
    <div class="print-toolbar no-print">
        <div class="toolbar-left">
            <span class="toolbar-badge"><i class="fa-solid fa-code"></i> HTML / <?php echo html_escape($doc_type_label); ?></span>
            <span class="toolbar-title"><?php echo html_escape($doc_title_text); ?></span>
        </div>
        <div class="toolbar-actions">
            <a href="<?php echo html_escape($list_url); ?>" class="tb-btn tb-btn-ghost">
                <i class="fa-solid fa-arrow-left"></i> Back to List
            </a>
            <a href="<?php echo html_escape($edit_url); ?>" class="tb-btn tb-btn-ghost">
                <i class="fa-solid fa-pen-to-square"></i> Edit HTML
            </a>
            <button type="button" class="tb-btn tb-btn-emerald" onclick="window.print()">
                <i class="fa-solid fa-print"></i> Print / Save as PDF
            </button>
        </div>
        <div class="toolbar-hint">
            <i class="fa-solid fa-circle-info"></i>
            Page layout: <strong><?php echo html_escape($sq_layout_summary); ?></strong> &mdash; Print dialog-এ <strong>Background graphics</strong> চালু রেখে <strong>Save as PDF</strong> সিলেক্ট করুন।
        </div>
    </div>

    <div class="page-wrap">
        <div class="sheet html-mode-sheet" id="printSheet">
            <div class="html-custom-content"><?php echo (string)($doc->content_html ?? ''); ?></div>
        </div>
    </div>

    <script>
    (function() {
        var shouldAutoPrint = <?php echo $autoprint_json; ?>;
        if (shouldAutoPrint) {
            var triggerPrint = function() {
                setTimeout(function() {
                    window.print();
                }, 350);
            };
            window.addEventListener('load', function() {
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(triggerPrint).catch(triggerPrint);
                } else {
                    triggerPrint();
                }
            });
        }
    })();
    </script>

<?php else: ?>
    <!-- ==================== EDITOR / A4 PRINT MODE ==================== -->
    <div class="print-toolbar no-print">
        <div class="toolbar-left">
            <span class="toolbar-badge"><i class="fa-solid fa-file-lines"></i> <?php echo html_escape($doc_type_label); ?></span>
            <span class="toolbar-title"><?php echo html_escape($doc_title_text); ?></span>
        </div>
        <div class="toolbar-actions">
            <a href="<?php echo html_escape($list_url); ?>" class="tb-btn tb-btn-ghost">
                <i class="fa-solid fa-arrow-left"></i> Back to List
            </a>
            <a href="<?php echo html_escape($edit_url); ?>" class="tb-btn tb-btn-ghost">
                <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>
            <button type="button" class="tb-btn tb-btn-emerald" onclick="window.print()">
                <i class="fa-solid fa-print"></i> Print / Save as PDF
            </button>
        </div>
        <div class="toolbar-hint">
            <i class="fa-solid fa-circle-info"></i>
            Page layout: <strong><?php echo html_escape($sq_layout_summary); ?></strong> &mdash; Click "Print / Save as PDF" and choose <strong>Save as PDF</strong> in the print dialog to download this document as a PDF file.
        </div>
    </div>

    <div class="page-wrap">
        <div class="sheet" id="printSheet">
            <!-- Institution Header -->
            <div class="doc-header">
                <?php if ($has_logo): ?>
                    <div class="doc-logo">
                        <img src="<?php echo html_escape($logo_url); ?>" alt="<?php echo html_escape($inst_name); ?>">
                    </div>
                <?php else: ?>
                    <div class="doc-header-spacer"></div>
                <?php endif; ?>

                <div class="doc-inst-info">
                    <h1 class="doc-inst-name"><?php echo html_escape($inst_name); ?></h1>
                    <?php if ($branch_name !== ''): ?>
                        <div class="doc-inst-branch"><?php echo html_escape($branch_name); ?></div>
                    <?php endif; ?>
                    <?php if ($inst_address !== '' || $inst_phone !== '' || $inst_email !== ''): ?>
                        <div class="doc-inst-meta">
                            <?php if ($inst_address !== ''): ?>
                                <span><i class="fa-solid fa-location-dot"></i> <?php echo html_escape($inst_address); ?></span>
                            <?php endif; ?>
                            <?php if ($inst_phone !== ''): ?>
                                <span><i class="fa-solid fa-phone"></i> <?php echo html_escape($inst_phone); ?></span>
                            <?php endif; ?>
                            <?php if ($inst_email !== ''): ?>
                                <span><i class="fa-solid fa-envelope"></i> <?php echo html_escape($inst_email); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($has_logo): ?>
                    <div class="doc-header-spacer"></div>
                <?php endif; ?>
            </div>

            <!-- Document Title -->
            <div class="doc-title-block">
                <div class="doc-type-pill"><?php echo html_escape($doc_type_label); ?></div>
                <h2 class="doc-main-title"><?php echo html_escape($doc_title_text); ?></h2>
            </div>

            <!-- Metadata Grid -->
            <?php
            $meta_pairs = array();
            if (!empty($doc->class_name)) $meta_pairs[] = array('Class', $doc->class_name);
            if (!empty($doc->section_name)) $meta_pairs[] = array('Section', $doc->section_name);
            if (!empty($doc->subject_name)) $meta_pairs[] = array('Subject', $doc->subject_name);
            if (!empty($doc->exam_name)) $meta_pairs[] = array('Exam', $doc->exam_name);
            if (!empty($doc->academic_year)) $meta_pairs[] = array('Session', $doc->academic_year);
            if (!empty($doc->full_marks)) $meta_pairs[] = array('Full Marks', $doc->full_marks);
            if (!empty($doc->duration)) $meta_pairs[] = array('Duration', $doc->duration);
            if (empty($doc->class_name) && empty($doc->subject_name) && empty($doc->academic_year)) {
                $meta_pairs[] = array('Last Updated', $updated_fmt);
            }
            ?>
            <?php if (!empty($meta_pairs)): ?>
            <div class="meta-grid">
                <?php foreach ($meta_pairs as $pair): ?>
                    <div class="meta-item">
                        <span class="meta-label"><?php echo html_escape($pair[0]); ?>:</span>
                        <span class="meta-value"><?php echo html_escape($pair[1]); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Description / Instructions -->
            <?php if (!empty($doc->description)): ?>
            <div class="doc-note-box">
                <div class="doc-note-title">Instructions</div>
                <div class="doc-note-body"><?php echo html_escape($doc->description); ?></div>
            </div>
            <?php endif; ?>

            <!-- Rich Editor Content (Sanitized at save time) -->
            <div class="doc-content"><?php echo (string)($doc->content_html ?? ''); ?></div>

            <!-- Signatures -->
            <div class="doc-signatures">
                <div class="sig-block">
                    <div class="sig-line">Setter Signature</div>
                </div>
                <div class="sig-block">
                    <div class="sig-line">Principal / Head of Institution</div>
                </div>
            </div>

            <!-- Document Footer -->
            <div class="doc-footer">
                <span><?php echo html_escape($inst_name); ?><?php if ($branch_name !== ''): ?> &bull; <?php echo html_escape($branch_name); ?><?php endif; ?></span>
                <span>Printed: <?php echo html_escape($generated_fmt); ?></span>
            </div>
        </div>
    </div>

    <script>
    (function() {
        var shouldAutoPrint = <?php echo $autoprint_json; ?>;
        if (shouldAutoPrint) {
            var triggerPrint = function() {
                setTimeout(function() {
                    window.print();
                }, 350);
            };
            window.addEventListener('load', function() {
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(triggerPrint).catch(triggerPrint);
                } else {
                    triggerPrint();
                }
            });
        }
    })();
    </script>
<?php endif; ?>

</body>
</html>
