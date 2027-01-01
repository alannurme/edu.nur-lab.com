<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Student ID Cards', 'institution' => $institution)); ?>
    <!-- QRCode Generator library with fallback -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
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
            --radius-lg: 14px;
            --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --shadow-hover: 0 10px 25px -3px rgba(15, 23, 42, 0.08);

            /* Real CR80 ID Card Physical Dimensions */
            --card-width-v: 54mm;
            --card-height-v: 85.6mm;
            --card-width-h: 85.6mm;
            --card-height-h: 54mm;
            --card-radius: 3.5mm;
        }

        body.dashboard-body {
            background-color: var(--bg-page);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* Top Page Header */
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

        .btn-top-print {
            background: linear-gradient(135deg, #10b981, #059669);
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
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.28);
            transition: all 0.2s ease;
        }

        .btn-top-print:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.38);
        }

        /* KPI Stat Cards */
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
            padding: 16px 20px;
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
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .stat-icon-amber { background: #fffbeb; color: #d97706; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-purple { background: #faf5ff; color: #7c3aed; }

        .stat-value {
            font-size: 20px;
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

        /* Filter Panel */
        .filter-panel-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            padding: 20px 24px;
            margin-bottom: 24px;
        }

        .filter-form-grid {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 14px;
        }

        .form-group-filter {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1 1 180px;
            min-width: 140px;
        }

        .form-label-filter {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-heading);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filter-control {
            width: 100%;
            padding: 9.5px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--text-heading);
            outline: none;
            background: #ffffff;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .filter-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-filter-submit {
            background: #0f172a;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            height: 42px;
        }

        .btn-filter-submit:hover {
            background: #1e293b;
        }

        /* Print Tips Banner */
        .print-tip-banner {
            background: linear-gradient(135deg, #eff6ff 0%, #e0f2fe 100%);
            border: 1px solid #bae6fd;
            border-radius: var(--radius-md);
            padding: 12px 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            color: #0369a1;
            font-size: 13px;
        }

        .print-tip-banner strong {
            color: #0c4a6e;
        }

        /* Interactive Controls Toolbar */
        .card-controls-toolbar {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 14px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            box-shadow: var(--shadow-card);
        }

        .controls-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .control-pill-label {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-right: 2px;
        }

        .btn-toggle-group {
            display: inline-flex;
            background: #f1f5f9;
            padding: 3px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .btn-toggle-option {
            background: transparent;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-toggle-option.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .quick-search-box {
            position: relative;
            min-width: 200px;
        }

        .quick-search-box input {
            width: 100%;
            padding: 7px 12px 7px 32px;
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            font-size: 12.5px;
            outline: none;
            background: #f8fafc;
        }

        .quick-search-box i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 12px;
        }

        /* Main Output Panel */
        .output-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .output-card-header {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            background: #fafafa;
        }

        .output-card-title {
            font-size: 15.5px;
            font-weight: 800;
            color: var(--text-heading);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .active-template-badge {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .single-card-actions {
            width: 100%;
            display: flex;
            justify-content: flex-end;
            margin-bottom: 6px;
        }

        .btn-single-print {
            background: #ffffff;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: all 0.15s ease;
        }

        .btn-single-print:hover {
            background: #10b981;
            color: #ffffff;
            border-color: #059669;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);
        }

        .empty-welcome-box {
            padding: 48px 24px;
            text-align: center;
            background: #ffffff;
            border-radius: 12px;
            border: 2px dashed #cbd5e1;
            margin: 12px 0;
        }

        .empty-welcome-icon {
            width: 68px;
            height: 68px;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: #fef3c7;
            color: #d97706;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        /* ==========================================================
           REAL ID CARD CONTAINER & SHEET STYLING
           NO OVERLAPS: Container-level zoom ensures perfect margins
           ========================================================== */
        .id-card-sheet-wrapper {
            background: #e2e8f0;
            padding: 30px 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            overflow-x: auto;
            min-height: 400px;
        }

        .id-card-sheet {
            display: flex;
            flex-wrap: wrap;
            gap: 28px 22px;
            justify-content: center;
            align-items: flex-start;
            transition: all 0.2s ease;
        }

        /* Screen View Scale Modes */
        .scale-100 #idCardSheet,
        .scale-100.id-card-sheet,
        .scale-100 .id-card-sheet {
            zoom: 1;
        }

        .scale-120 #idCardSheet,
        .scale-120.id-card-sheet,
        .scale-120 .id-card-sheet {
            zoom: 1.18;
        }

        .scale-140 #idCardSheet,
        .scale-140.id-card-sheet,
        .scale-140 .id-card-sheet {
            zoom: 1.36;
        }

        .student-card-pair {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start;
        }

        /* ==========================================================
           PORTRAIT (VERTICAL) ID CARD: EXACT 54mm x 85.6mm (CR80)
           ========================================================== */
        .student-id-card {
            width: var(--card-width-v);
            height: var(--card-height-v);
            min-width: var(--card-width-v);
            max-width: var(--card-width-v);
            min-height: var(--card-height-v);
            max-height: var(--card-height-v);
            box-sizing: border-box;
            background: #ffffff;
            border-radius: var(--card-radius);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 20px -3px rgba(15, 23, 42, 0.16), 0 3px 6px -2px rgba(15, 23, 42, 0.08);
            border: 1px solid #cbd5e1;
            user-select: none;
            page-break-inside: avoid;
            break-inside: avoid;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            transform: none !important;
            margin: 0 !important;
        }

        .show-crop-guides .student-id-card {
            outline: 1px dashed #94a3b8;
            outline-offset: 1.5mm;
        }

        /* Simulated Lanyard Punch Slot */
        .lanyard-slot {
            position: absolute;
            top: 1.8mm;
            left: 50%;
            transform: translateX(-50%);
            width: 12mm;
            height: 2.2mm;
            background: #e2e8f0;
            border-radius: 2mm;
            border: 0.8px solid #cbd5e1;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.25);
            z-index: 10;
        }

        /* Card Header Banner */
        .card-header-banner {
            padding: 2.8mm 2mm 1.5mm;
            text-align: center;
            color: #ffffff;
            position: relative;
            flex-shrink: 0;
            background-size: cover;
            background-position: center;
        }

        .card-header-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(255,255,255,0.12) 0%, rgba(0,0,0,0.18) 100%);
            pointer-events: none;
        }

        .card-header-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1px;
        }

        .header-logo-wrap {
            width: 7mm;
            height: 7mm;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.25);
            border: 0.8px solid rgba(255,255,255,0.8);
            margin-bottom: 0.5px;
            flex-shrink: 0;
        }

        .header-logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .card-school-name {
            font-size: 6.8pt;
            font-weight: 800;
            letter-spacing: 0.1px;
            text-transform: uppercase;
            line-height: 1.15;
            color: #ffffff;
            text-shadow: 0 1px 2px rgba(0,0,0,0.4);
            max-width: 50mm;
            max-height: 2.3em;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            word-break: break-word;
        }

        .card-branch-name {
            font-size: 4.8pt;
            font-weight: 700;
            opacity: 0.95;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #f1f5f9;
            line-height: 1;
        }

        .card-title-pill {
            display: inline-block;
            background: rgba(0, 0, 0, 0.28);
            border: 0.5px solid rgba(255, 255, 255, 0.45);
            padding: 0.5px 5px;
            border-radius: 8px;
            font-size: 4.4pt;
            font-weight: 800;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            color: #ffffff;
            margin-top: 1px;
        }

        /* Card Body */
        .card-body-wrap {
            padding: 1.2mm 2.8mm 0.8mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            flex-grow: 1;
            position: relative;
            background: #ffffff;
            overflow: hidden;
        }

        .card-watermark {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0.04;
            pointer-events: none;
            font-size: 38mm;
            color: #0f172a;
            z-index: 1;
        }

        /* Student Photo */
        .photo-outer-frame {
            position: relative;
            z-index: 2;
            width: 17.5mm;
            height: 21mm;
            border-radius: 2mm;
            border: 1.2px solid var(--theme-accent, #f59e0b);
            overflow: hidden;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 1.5px 4px rgba(0,0,0,0.12);
            margin-bottom: 0.8mm;
            flex-shrink: 0;
        }

        .photo-outer-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-fallback-initial {
            font-size: 11pt;
            font-weight: 800;
            color: #94a3b8;
        }

        /* Student Name & Class */
        .student-name-text {
            font-size: 7.2pt;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.15;
            margin-bottom: 0.6px;
            max-width: 48mm;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            z-index: 2;
            flex-shrink: 0;
        }

        .student-class-badge {
            display: inline-block;
            font-size: 5pt;
            font-weight: 700;
            color: var(--theme-accent, #d97706);
            background: rgba(245, 158, 11, 0.08);
            border: 0.6px solid rgba(245, 158, 11, 0.25);
            padding: 0.5px 4px;
            border-radius: 5px;
            margin-bottom: 0.8mm;
            z-index: 2;
            max-width: 48mm;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex-shrink: 0;
        }

        /* Meta List Table */
        .card-info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 4.9pt;
            color: #334155;
            margin-bottom: 0.8mm;
            z-index: 2;
            border-top: 0.6px dashed #cbd5e1;
            padding-top: 0.6mm;
            flex-shrink: 0;
        }

        .card-info-table tr {
            line-height: 1.25;
        }

        .card-info-table td {
            padding: 0.25px 0;
            vertical-align: middle;
        }

        .card-info-table td.info-label {
            font-weight: 700;
            color: #64748b;
            text-align: left;
            width: 32%;
            white-space: nowrap;
        }

        .card-info-table td.info-val {
            font-weight: 700;
            color: #0f172a;
            text-align: right;
            width: 68%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-family: 'Plus Jakarta Sans', monospace;
            font-size: 4.9pt;
        }

        .blood-badge {
            background: #fee2e2;
            color: #dc2626;
            padding: 0.4px 3px;
            border-radius: 4px;
            font-weight: 800;
            font-size: 4.8pt;
            display: inline-block;
        }

        /* Bottom Barcode & Signature Row */
        .bottom-auth-row {
            width: 100%;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-top: auto;
            padding-top: 0.5mm;
            z-index: 2;
            gap: 4px;
            flex-shrink: 0;
        }

        .barcode-box {
            text-align: left;
            display: flex;
            flex-direction: column;
            gap: 0.5px;
            max-width: 24mm;
        }

        .barcode-svg-wrap {
            height: 4.2mm;
            max-width: 24mm;
        }

        .barcode-svg-wrap svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .barcode-text-num {
            font-family: monospace;
            font-size: 4pt;
            font-weight: 700;
            color: #475569;
            letter-spacing: 0.2px;
            line-height: 1;
        }

        .signature-box {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            min-width: 15mm;
        }

        .signature-img-wrap {
            max-height: 3.8mm;
            max-width: 15mm;
            object-fit: contain;
            margin-bottom: 0.4px;
        }

        .signature-line {
            width: 15mm;
            border-top: 0.6px solid #475569;
            padding-top: 0.4px;
            font-size: 4pt;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            line-height: 1;
        }

        /* Card Footer Box */
        .card-footer-ribbon {
            background: #f8fafc;
            border-top: 0.8px solid #e2e8f0;
            padding: 0.8mm 1.5mm;
            text-align: center;
            font-size: 4.2pt;
            line-height: 1.15;
            color: #64748b;
            font-weight: 600;
            flex-shrink: 0;
            max-height: 2.3em;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ==========================================================
           BACK SIDE OF ID CARD (EXACT 54mm x 85.6mm)
           ========================================================== */
        .card-back {
            background: #ffffff;
            display: flex;
            flex-direction: column;
            padding: 0;
        }

        .card-back-header {
            padding: 3.5mm 3mm 2mm;
            text-align: center;
            color: #ffffff;
            position: relative;
        }

        .card-back-title {
            font-size: 6.5pt;
            font-weight: 800;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .card-back-body {
            padding: 2.2mm 3mm;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            background: #ffffff;
            font-size: 5.2pt;
            color: #334155;
            line-height: 1.35;
        }

        .card-back-section-title {
            font-size: 5.4pt;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            border-bottom: 0.8px solid #e2e8f0;
            padding-bottom: 0.8px;
            margin-bottom: 1.2mm;
            margin-top: 1mm;
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .card-back-terms {
            list-style: none;
            padding: 0;
            margin: 0 0 1.5mm 0;
            font-size: 4.6pt;
            color: #475569;
        }

        .card-back-terms li {
            margin-bottom: 1px;
            position: relative;
            padding-left: 2.5mm;
            line-height: 1.25;
        }

        .card-back-terms li::before {
            content: "•";
            position: absolute;
            left: 0;
            color: var(--theme-accent, #f59e0b);
            font-weight: bold;
        }

        .back-contact-grid {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            padding-top: 1.2mm;
            border-top: 0.8px dashed #cbd5e1;
            gap: 4px;
        }

        .back-qr-box {
            width: 13mm;
            height: 13mm;
            flex-shrink: 0;
            background: #ffffff;
            padding: 1px;
            border: 0.6px solid #e2e8f0;
            border-radius: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .back-qr-box svg, .back-qr-box img {
            width: 100%;
            height: 100%;
            display: block;
        }

        .back-inst-details {
            text-align: left;
            font-size: 4.4pt;
            color: #64748b;
            line-height: 1.25;
            flex-grow: 1;
        }

        .back-inst-details strong {
            color: #1e293b;
        }

        /* ==========================================================
           HORIZONTAL (LANDSCAPE) ID CARD: 85.6mm x 54mm
           ========================================================== */
        .id-card-sheet.orientation-landscape .student-id-card {
            width: var(--card-width-h);
            height: var(--card-height-h);
            min-width: var(--card-width-h);
            max-width: var(--card-width-h);
            min-height: var(--card-height-h);
            max-height: var(--card-height-h);
            flex-direction: row;
        }

        .id-card-sheet.orientation-landscape .lanyard-slot {
            top: 50%;
            left: 2.2mm;
            transform: translateY(-50%);
            width: 2.2mm;
            height: 12mm;
        }

        .id-card-sheet.orientation-landscape .card-header-banner {
            width: 27mm;
            height: 100%;
            padding: 3mm 2mm;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
        }

        .id-card-sheet.orientation-landscape .card-header-banner .card-school-name {
            max-width: 25mm;
            font-size: 6.8pt;
            white-space: normal;
        }

        .id-card-sheet.orientation-landscape .card-body-wrap {
            padding: 2.5mm 3.5mm;
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 3mm;
            flex-grow: 1;
        }

        /* Landscape Card Back Formatting */
        .id-card-sheet.orientation-landscape .card-back {
            flex-direction: row;
        }

        .id-card-sheet.orientation-landscape .card-back-header {
            width: 26mm;
            height: 100%;
            padding: 2.5mm 1.5mm;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            flex-shrink: 0;
            box-sizing: border-box;
        }

        .id-card-sheet.orientation-landscape .card-back-body {
            flex-grow: 1;
            padding: 2mm 3mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            box-sizing: border-box;
        }

        .id-card-sheet.orientation-landscape .card-back-terms {
            margin-bottom: 1mm;
            font-size: 4.3pt;
        }

        .id-card-sheet.orientation-landscape .back-contact-grid {
            padding-top: 1mm;
        }

        .id-card-sheet.orientation-landscape .back-qr-box {
            width: 10.5mm;
            height: 10.5mm;
        }

        /* Side Mode Display Controls (Applied on both Screen & Print) */
        .mode-side-front .card-back {
            display: none !important;
        }
        .mode-side-front .card-front {
            display: flex !important;
        }

        .mode-side-back .card-front {
            display: none !important;
        }
        .mode-side-back .card-back {
            display: flex !important;
        }

        .mode-side-both .card-front {
            display: flex !important;
        }
        .mode-side-both .card-back {
            display: flex !important;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 56px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 46px;
            color: #cbd5e1;
            margin-bottom: 12px;
            display: block;
        }

        /* ==========================================================
           PRINT STYLES (@media print)
           REAL PHYSICAL SIZE 54mm x 85.6mm (CR80) ON A4
           ========================================================== */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            @page {
                size: A4 portrait;
                margin: 5mm;
            }

            html, body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }

            .sidebar,
            aside.sidebar,
            .top-header,
            header.top-header,
            .main-wrapper > header,
            .page-header-wrap,
            .stats-grid,
            .filter-panel-card,
            .print-tip-banner,
            .card-controls-toolbar,
            .output-card-header,
            footer,
            .btn-top-print,
            .lanyard-slot,
            .single-card-actions,
            .btn-single-print,
            .empty-welcome-box,
            .no-print {
                display: none !important;
            }

            /* When printing a single card specifically */
            body.printing-single-mode .student-card-pair:not(.single-print-active) {
                display: none !important;
            }
            body.printing-single-mode .student-card-pair.single-print-active {
                display: flex !important;
                margin: 0 auto !important;
            }

            .main-wrapper,
            .content-container,
            .content-wrapper,
            .output-card {
                position: static !important;
                left: auto !important;
                top: auto !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
                overflow: visible !important;
            }

            .id-card-sheet-wrapper {
                position: static !important;
                left: auto !important;
                top: auto !important;
                width: 100% !important;
                margin: 0 auto !important;
                padding: 0 !important;
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
                overflow: visible !important;
                display: block !important;
            }

            /* Sheet on Print: portrait = 196mm width (fits A4 portrait 210mm) */
            .id-card-sheet {
                display: flex !important;
                flex-wrap: wrap !important;
                gap: 4mm 5mm !important;
                justify-content: center !important;
                align-content: flex-start !important;
                width: 196mm !important;
                margin: 0 auto !important;
                padding: 0 !important;
                zoom: 1 !important;
                transform: none !important;
            }
            /* Crop marks on A4 print sheet */
            .id-card-sheet.with-crop-marks .student-card-pair {
                position: relative !important;
                padding: 2mm !important;
                border: 0.25mm dashed #94a3b8 !important;
                box-sizing: border-box !important;
            }
            .id-card-sheet.sheet-per-page-8 .student-card-pair:nth-child(8n) {
                page-break-after: always !important;
            }
            .id-card-sheet.sheet-per-page-10 .student-card-pair:nth-child(10n) {
                page-break-after: always !important;
            }

            .orientation-landscape.id-card-sheet,
            .orientation-landscape .id-card-sheet {
                width: 275mm !important;
                gap: 4mm 5mm !important;
            }

            /* When printing both sides: keep student pair together */
            .mode-side-both .student-card-pair {
                display: flex !important;
                flex-direction: row !important;
                gap: 4mm !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                margin-bottom: 4mm !important;
            }

            /* When printing single side: flow cards into continuous 3-card grid */
            .mode-side-front .student-card-pair,
            .mode-side-back .student-card-pair {
                display: contents !important;
                margin: 0 !important;
                gap: 0 !important;
            }

            .student-id-card {
                width: 54mm !important;
                height: 85.6mm !important;
                min-width: 54mm !important;
                max-width: 54mm !important;
                min-height: 85.6mm !important;
                max-height: 85.6mm !important;
                box-sizing: border-box !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                margin: 0 !important;
                border: 0.6px solid #cbd5e1 !important;
                box-shadow: none !important;
                border-radius: 3.5mm !important;
                overflow: hidden !important;
                transform: none !important;
                zoom: 1 !important;
                background: #ffffff !important;
                flex-direction: column !important;
            }

            .card-body-wrap {
                flex-grow: 1 !important;
                display: flex !important;
                flex-direction: column !important;
                overflow: hidden !important;
            }

            .bottom-auth-row {
                margin-top: auto !important;
                display: flex !important;
                visibility: visible !important;
            }

            .id-card-sheet.orientation-landscape .student-id-card,
            .orientation-landscape .student-id-card {
                width: 85.6mm !important;
                height: 54mm !important;
                min-width: 85.6mm !important;
                max-width: 85.6mm !important;
                min-height: 54mm !important;
                max-height: 54mm !important;
            }

            .show-crop-guides .student-id-card {
                outline: 0.8px dashed #475569 !important;
                outline-offset: 1mm !important;
            }

            .card-header-banner,
            .card-back-header,
            .photo-outer-frame,
            .blood-badge,
            .card-footer-ribbon {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body class="dashboard-body">
    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <!-- Main Content -->
        <main class="content-container">
            <div class="content-wrapper">

                <!-- Page Header -->
                <div class="page-header-wrap">
                    <div>
                        <h1 class="page-title">
                            <i class="fa-solid fa-address-card" style="color: #f59e0b;"></i>
                            <span>Student ID Card Generation (CR80 Standard)</span>
                        </h1>
                        <p class="page-subtitle">
                            Real-size PVC ID cards (54mm × 85.6mm) for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>. High-resolution print-ready on A4.
                        </p>
                    </div>
                    <button type="button" onclick="triggerCardPrint()" class="btn-top-print">
                        <i class="fa-solid fa-print"></i> Print ID Cards (A4 Real Size)
                    </button>
                </div>

                <!-- KPI Metric Stats -->
                <?php
                $total_students_rendered = count($students ?? []);
                $active_classes_count = count($classes ?? []);
                $total_templates_available = count($templates ?? []);
                $active_session_name = '';
                if (!empty($session_id) && !empty($sessions)) {
                    foreach ($sessions as $s) {
                        if ($s->id == $session_id) {
                            $active_session_name = $s->session_name;
                            break;
                        }
                    }
                }
                if (empty($active_session_name) && !empty($sessions)) {
                    $active_session_name = $sessions[0]->session_name;
                }
                ?>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-amber">
                            <i class="fa-solid fa-users-viewfinder"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_students_rendered; ?></div>
                            <div class="stat-label">Students Ready to Print</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-blue">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $active_classes_count; ?></div>
                            <div class="stat-label">Academic Classes</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-purple">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <div>
                            <div class="stat-value" style="font-size: 16px;"><?php echo htmlspecialchars($active_session_name ?: 'All Sessions'); ?></div>
                            <div class="stat-label">Academic Session</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <div>
                            <div class="stat-value" style="font-size: 15px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 140px;">
                                <?php echo htmlspecialchars($active_template->name ?? 'Standard Layout'); ?>
                            </div>
                            <div class="stat-label">Selected Template</div>
                        </div>
                    </div>
                </div>

                <!-- Filter Controls Panel -->
                <div class="filter-panel-card">
                    <form method="GET" action="<?php echo site_url('institution/card_student'); ?>" class="filter-form-grid">
                        <input type="hidden" name="generate" value="1">

                        <div class="form-group-filter">
                            <label class="form-label-filter">Academic Session</label>
                            <select name="session_id" class="filter-control">
                                <option value="">All Sessions</option>
                                <?php if (!empty($sessions)): ?>
                                    <?php foreach ($sessions as $ses): ?>
                                        <option value="<?php echo $ses->id; ?>" <?php echo ($session_id == $ses->id) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars((string)($ses->session_name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group-filter">
                            <label class="form-label-filter">Select Class</label>
                            <select name="class_id" id="filter_class_id" class="filter-control">
                                <option value="">All Classes</option>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo $c->id; ?>" <?php echo ($class_id == $c->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group-filter">
                            <label class="form-label-filter">Select Section</label>
                            <select name="section_id" id="filter_section_id" class="filter-control">
                                <option value="">All Sections</option>
                                <?php foreach ($sections as $s): ?>
                                    <option value="<?php echo $s->id; ?>" data-class="<?php echo intval($s->class_id); ?>" <?php echo ($section_id == $s->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($s->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group-filter">
                            <label class="form-label-filter">Student (All বা নির্দিষ্ট শিক্ষার্থী)</label>
                            <select name="student_id" id="filter_student_id" class="filter-control">
                                <option value="">-- All Students (সকল শিক্ষার্থী) --</option>
                                <?php if (!empty($filter_students)): ?>
                                    <?php foreach ($filter_students as $fs): ?>
                                        <option value="<?php echo $fs->id; ?>"
                                                data-class-id="<?php echo $fs->class_id ?? ''; ?>"
                                                data-section-id="<?php echo $fs->section_id ?? ''; ?>"
                                                <?php echo (!empty($student_id) && $student_id == $fs->id) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars((!empty($fs->roll_no) ? 'Roll ' . $fs->roll_no . ' - ' : '') . trim(($fs->first_name ?? '') . ' ' . ($fs->last_name ?? '')) . ' (' . ($fs->class_name ?? 'Class') . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group-filter">
                            <label class="form-label-filter">Template Layout</label>
                            <select name="template_id" class="filter-control">
                                <?php foreach ($templates as $tmpl): ?>
                                    <option value="<?php echo $tmpl->id; ?>" <?php echo ($template_id == $tmpl->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($tmpl->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="filter-btn-wrap">
                            <button type="submit" class="btn-filter-submit" style="background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> Generate ID Cards
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Print Tips Banner -->
                <div class="print-tip-banner">
                    <div>
                        <i class="fa-solid fa-circle-info" style="margin-right: 6px; font-size: 15px;"></i>
                        <strong>প্রিন্ট টিপস (বাস্তব সাইজ পাওয়ার জন্য):</strong> ব্রাউজার প্রিন্ট ডায়ালগে <strong>Paper size: A4</strong>, <strong>Margins: Minimum / None</strong> নির্বাচন করুন এবং More settings থেকে <strong>Background graphics</strong> অপশনটিতে অবশ্যই টিকচিহ্ন দিন।
                    </div>
                    <span style="font-weight: 700; background: #ffffff; padding: 3px 10px; border-radius: 6px; border: 1px solid #bae6fd; font-size: 11.5px;">
                        স্ট্যান্ডার্ড সাইজ: 54mm × 85.6mm (CR80)
                    </span>
                </div>

                <!-- Interactive ID Card Customization Toolbar -->
                <div class="card-controls-toolbar">
                    <!-- Orientation Switcher -->
                    <div class="controls-group">
                        <span class="control-pill-label"><i class="fa-solid fa-rotate"></i> ওরিয়েন্টেশন:</span>
                        <div class="btn-toggle-group">
                            <button type="button" class="btn-toggle-option active" id="btn-orient-v" onclick="setOrientation('portrait')">
                                <i class="fa-solid fa-arrows-up-down"></i> ভার্টিক্যাল (54×85.6mm)
                            </button>
                            <button type="button" class="btn-toggle-option" id="btn-orient-h" onclick="setOrientation('landscape')">
                                <i class="fa-solid fa-arrows-left-right"></i> হরিজন্টাল (85.6×54mm)
                            </button>
                        </div>
                    </div>

                    <!-- Side Switcher -->
                    <div class="controls-group">
                        <span class="control-pill-label"><i class="fa-solid fa-clone"></i> কার্ড পাশ:</span>
                        <div class="btn-toggle-group">
                            <button type="button" class="btn-toggle-option active" id="btn-side-front" onclick="setSideMode('front')">
                                শুধু সামনে
                            </button>
                            <button type="button" class="btn-toggle-option" id="btn-side-back" onclick="setSideMode('back')">
                                শুধু পেছনে
                            </button>
                            <button type="button" class="btn-toggle-option" id="btn-side-both" onclick="setSideMode('both')">
                                উভয় পাশ (Front + Back)
                            </button>
                        </div>
                    </div>

                    <!-- Screen Scale / Zoom Switcher -->
                    <div class="controls-group">
                        <span class="control-pill-label"><i class="fa-solid fa-magnifying-glass"></i> প্রিভিউ সাইজ:</span>
                        <div class="btn-toggle-group">
                            <button type="button" class="btn-toggle-option" id="btn-scale-100" onclick="setScaleMode('scale-100')">
                                ১০০% রিয়েল সাইজ
                            </button>
                            <button type="button" class="btn-toggle-option active" id="btn-scale-120" onclick="setScaleMode('scale-120')">
                                ১২০% কমফোর্ট ভিউ
                            </button>
                            <button type="button" class="btn-toggle-option" id="btn-scale-140" onclick="setScaleMode('scale-140')">
                                ১৪০% জুম ভিউ
                            </button>
                        </div>
                    </div>

                    <!-- Crop Guides & Quick Search -->
                    <div class="controls-group">
                        <button type="button" class="btn-toggle-option" id="btn-crop-guides" onclick="toggleCropGuides()" style="background: #f1f5f9; border: 1px solid #cbd5e1;">
                            <i class="fa-solid fa-crop-simple"></i> কাটিং মার্কস: <span id="crop-status-txt">বন্ধ</span>
                        </button>
                        <div class="quick-search-box">
                            <i class="fa-solid fa-search"></i>
                            <input type="text" id="cardFilterInput" placeholder="নাম বা রোল দিয়ে খুঁজুন..." onkeyup="filterCards()">
                        </div>
                    </div>
                </div>

                <!-- Generated Cards Output Panel -->
                <div class="output-card">
                    <div class="output-card-header">
                        <h2 class="output-card-title">
                            <i class="fa-solid fa-address-card" style="color: #f59e0b;"></i>
                            <span>জেনারেট হওয়া আইডি কার্ড (<span id="visible-cards-count"><?php echo $total_students_rendered; ?></span>)</span>
                        </h2>
                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <select id="a4PerPageSel" class="filter-control" style="padding:5px 10px; font-size:12px; width:auto;" onchange="applyA4SheetSettings()">
                                <option value="8">A4: 8 Cards / Page</option>
                                <option value="10" selected>A4: 10 Cards / Page</option>
                            </select>
                            <label style="display:inline-flex; align-items:center; gap:5px; font-size:12px; font-weight:700; color:#334155; cursor:pointer;">
                                <input type="checkbox" id="cropMarksChk" checked onchange="applyA4SheetSettings()"> Crop Marks
                            </label>
                            <span class="active-template-badge">
                                <i class="fa-solid fa-layer-group"></i>
                                <?php echo htmlspecialchars($active_template->name ?? 'Standard Layout'); ?>
                            </span>
                            <button type="button" onclick="triggerCardPrint()" class="btn-top-print" style="padding: 6px 14px; font-size: 12px;">
                                <i class="fa-solid fa-print"></i> সরাসরি প্রিন্ট
                            </button>
                        </div>
                    </div>
                    <?php if (!empty($is_generated) && !empty($students)):
                        $missing_photos = array();
                        foreach ($students as $st_chk) {
                            $has_ph = (!empty($st_chk->photo) && file_exists(FCPATH . ltrim($st_chk->photo, '/')));
                            if (!$has_ph) {
                                $missing_photos[] = trim(($st_chk->first_name ?? '') . ' ' . ($st_chk->last_name ?? '')) . ' (Roll: ' . ($st_chk->roll_no ?: '-') . ')';
                            }
                        }
                        if (!empty($missing_photos)):
                    ?>
                        <div class="no-print" style="margin:12px 20px; background:#fffbeb; border:1px solid #fcd34d; border-radius:10px; padding:10px 14px; font-size:12.5px; color:#92400e;">
                            <div style="font-weight:800; margin-bottom:4px;">
                                <i class="fa-solid fa-triangle-exclamation"></i> Warning: <?php echo count($missing_photos); ?> student(s) missing photo!
                            </div>
                            <div style="font-size:11.5px; line-height:1.5;">
                                <?php echo htmlspecialchars(implode(', ', array_slice($missing_photos, 0, 25))); ?>
                                <?php if (count($missing_photos) > 25): ?> ... and <?php echo (count($missing_photos) - 25); ?> more<?php endif; ?>
                            </div>
                        </div>
                    <?php endif; endif; ?>

                    <?php if (empty($is_generated)): ?>
                        <div class="empty-welcome-box">
                            <div class="empty-welcome-icon">
                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                            </div>
                            <h3 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">আইডি কার্ড এখনো জেনারেট করা হয়নি</h3>
                            <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px 0; max-width: 520px; margin-inline: auto; line-height: 1.6;">
                                কার্ড প্রিভিউ দেখতে ও প্রিন্ট করতে উপরের ফিল্টার থেকে সেশন, শ্রেণি, শাখা অথবা নির্দিষ্ট কোনো শিক্ষার্থী নির্বাচন করে <strong>"Generate ID Cards"</strong> বাটনে ক্লিক করুন।
                            </p>
                        </div>
                    <?php elseif (empty($students)): ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-address-card"></i>
                            <h3 style="font-size: 15px; font-weight: 700; color: #475569; margin: 0 0 4px 0;">কোনো শিক্ষার্থীর তথ্য পাওয়া যায়নি</h3>
                            <p style="font-size: 13px; color: #94a3b8; margin: 0;">অন্য কোনো শ্রেণি বা শাখা নির্বাচন করুন অথবা ফিল্টার পরিবর্তন করুন।</p>
                        </div>
                    <?php else: ?>
                        <?php
                        // Resolve institution details and branding
                        $school_name = !empty($main_inst->school_name) ? $main_inst->school_name : (!empty($institution->school_name) ? $institution->school_name : 'Education Institution');
                        $branch_name = !empty($institution->branch_name) ? $institution->branch_name : '';
                        if (strtolower(trim($branch_name)) === strtolower(trim($school_name))) {
                            $branch_name = '';
                        }
                        $school_phone = !empty($institution->phone) ? $institution->phone : (!empty($main_inst->phone) ? $main_inst->phone : '');
                        $school_email = !empty($institution->email) ? $institution->email : (!empty($main_inst->email) ? $main_inst->email : 'info@school.edu.bd');
                        $school_address = !empty($institution->address) ? $institution->address : (!empty($main_inst->address) ? $main_inst->address : 'Bangladesh');

                        // Resolve School Logo (Custom Template Logo > Main Institution Logo)
                        $school_logo_url = '';
                        if (!empty($active_template->logo_img) && file_exists(FCPATH . 'uploads/' . $active_template->logo_img)) {
                            $school_logo_url = base_url('uploads/' . $active_template->logo_img);
                        } elseif (!empty($main_inst->logo) && file_exists(FCPATH . 'uploads/' . $main_inst->logo)) {
                            $school_logo_url = base_url('uploads/' . $main_inst->logo);
                        } elseif (!empty($institution->logo) && file_exists(FCPATH . 'uploads/' . $institution->logo)) {
                            $school_logo_url = base_url('uploads/' . $institution->logo);
                        } elseif (!empty($institution->logo) && file_exists(FCPATH . $institution->logo)) {
                            $school_logo_url = base_url($institution->logo);
                        }

                        // Theme Accent Color from template
                        $theme_color = !empty($active_template->header_color) ? $active_template->header_color : '#f59e0b';
                        $show_photo = !isset($active_template->show_photo) || !empty($active_template->show_photo);
                        $show_barcode = !isset($active_template->show_barcode) || !empty($active_template->show_barcode);
                        $show_signature = !isset($active_template->show_signature) || !empty($active_template->show_signature);

                        // Resolve Signature image
                        $signature_url = '';
                        if (!empty($active_template->signature_img) && file_exists(FCPATH . 'uploads/' . $active_template->signature_img)) {
                            $signature_url = base_url('uploads/' . $active_template->signature_img);
                        }
                        ?>
                        <div class="id-card-sheet-wrapper scale-120 mode-side-front" id="idCardSheetWrapper">
                            <div class="id-card-sheet orientation-portrait mode-side-front with-crop-marks sheet-per-page-10" id="idCardSheet">
                                <?php foreach ($students as $stu): ?>
                                    <?php
                                    $student_name = trim(($stu->first_name ?? '') . ' ' . ($stu->last_name ?? ''));
                                    $student_id_no = !empty($stu->admission_no) ? $stu->admission_no : 'STD-' . str_pad($stu->id, 4, '0', STR_PAD_LEFT);
                                    $student_roll = !empty($stu->roll_no) ? $stu->roll_no : '-';
                                    $student_class = !empty($stu->class_name) ? $stu->class_name : 'General';
                                    $student_section = !empty($stu->section_name) ? $stu->section_name : '';
                                    $student_session = !empty($stu->session_name) ? $stu->session_name : (!empty($active_session_name) ? $active_session_name : '2026');
                                    $student_blood = !empty($stu->blood_group) ? $stu->blood_group : '-';
                                    $student_phone = !empty($stu->phone) ? $stu->phone : (!empty($stu->guardian_phone) ? $stu->guardian_phone : (!empty($stu->emergency_contact_phone) ? $stu->emergency_contact_phone : '-'));
                                    $student_guardian = !empty($stu->guardian_name) ? $stu->guardian_name : (!empty($stu->father_name) ? $stu->father_name : '-');
                                    $student_address = !empty($stu->current_address) ? $stu->current_address : (!empty($stu->permanent_address) ? $stu->permanent_address : $school_address);
                                    $student_dob = !empty($stu->dob) ? date('d M, Y', strtotime($stu->dob)) : '-';
                                    $barcode_raw = preg_replace('/[^A-Za-z0-9\-]/', '', $student_id_no);
                                    if (empty($barcode_raw)) $barcode_raw = 'ID' . $stu->id;
                                    ?>

                                    <!-- Student Card Pair Wrap -->
                                    <div class="student-card-pair" data-student-name="<?php echo strtolower(htmlspecialchars($student_name)); ?>" data-student-roll="<?php echo htmlspecialchars($student_roll); ?>" data-student-id="<?php echo strtolower(htmlspecialchars($student_id_no)); ?>">
                                        
                                        <!-- Single Card Action Button -->
                                        <div class="single-card-actions no-print">
                                            <button type="button" class="btn-single-print" onclick="printSingleCard(this)" title="শুধু এই শিক্ষার্থীর কার্ডটি প্রিন্ট করুন">
                                                <i class="fa-solid fa-print"></i> এই কার্ড প্রিন্ট
                                            </button>
                                        </div>
                                        
                                        <!-- ==============================================
                                             FRONT SIDE OF ID CARD (54mm x 85.6mm CR80)
                                             ============================================== -->
                                        <div class="student-id-card card-front" style="--theme-accent: <?php echo htmlspecialchars($theme_color); ?>;">
                                            <!-- Simulated Lanyard Hole -->
                                            <div class="lanyard-slot"></div>

                                            <!-- Header Banner -->
                                            <div class="card-header-banner" style="background-color: <?php echo htmlspecialchars($theme_color); ?>;">
                                                <div class="card-header-overlay"></div>
                                                <div class="card-header-content">
                                                    <?php if (!empty($school_logo_url)): ?>
                                                        <div class="header-logo-wrap">
                                                            <img src="<?php echo $school_logo_url; ?>" alt="Logo">
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="header-logo-wrap" style="color: <?php echo htmlspecialchars($theme_color); ?>; font-size: 11px;">
                                                            <i class="fa-solid fa-graduation-cap"></i>
                                                        </div>
                                                    <?php endif; ?>

                                                    <div class="card-school-name" title="<?php echo htmlspecialchars($school_name); ?>">
                                                        <?php echo htmlspecialchars($school_name); ?>
                                                    </div>

                                                    <?php if (!empty($active_template->sub_title)): ?>
                                                        <div class="card-branch-name">
                                                            <?php echo htmlspecialchars((string)($active_template->sub_title ?? '')); ?>
                                                        </div>
                                                    <?php elseif (!empty($branch_name)): ?>
                                                        <div class="card-branch-name">
                                                            <?php echo htmlspecialchars($branch_name); ?>
                                                        </div>
                                                    <?php endif; ?>

                                                    <div class="card-title-pill">
                                                        <?php echo htmlspecialchars($active_template->title ?? 'STUDENT IDENTITY CARD'); ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Body Section -->
                                            <div class="card-body-wrap">
                                                <div class="card-watermark">
                                                    <i class="fa-solid fa-graduation-cap"></i>
                                                </div>

                                                <!-- Photo -->
                                                <?php if ($show_photo): ?>
                                                    <div class="photo-outer-frame">
                                                        <?php if (!empty($stu->photo) && file_exists(FCPATH . $stu->photo)): ?>
                                                            <img src="<?php echo base_url($stu->photo); ?>" alt="<?php echo htmlspecialchars($student_name); ?>">
                                                        <?php elseif (!empty($stu->photo) && file_exists(FCPATH . 'uploads/' . $stu->photo)): ?>
                                                            <img src="<?php echo base_url('uploads/' . $stu->photo); ?>" alt="<?php echo htmlspecialchars($student_name); ?>">
                                                        <?php else: ?>
                                                            <span class="photo-fallback-initial">
                                                                <?php echo strtoupper(substr($student_name, 0, 1) ?: 'S'); ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>

                                                <!-- Name -->
                                                <div class="student-name-text" title="<?php echo htmlspecialchars($student_name); ?>">
                                                    <?php echo htmlspecialchars($student_name); ?>
                                                </div>

                                                <!-- Class & Section Badge -->
                                                <div class="student-class-badge">
                                                    Class: <?php echo htmlspecialchars($student_class); ?><?php echo !empty($student_section) ? ' ('.htmlspecialchars($student_section).')' : ''; ?>
                                                </div>

                                                <!-- Data Table -->
                                                <table class="card-info-table">
                                                    <tr>
                                                        <td class="info-label">ID No:</td>
                                                        <td class="info-val"><?php echo htmlspecialchars($student_id_no); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="info-label">Roll No:</td>
                                                        <td class="info-val"><?php echo htmlspecialchars($student_roll); ?></td>
                                                    </tr>
                                                    <?php if ($student_blood !== '-'): ?>
                                                    <tr>
                                                        <td class="info-label">Blood Group:</td>
                                                        <td class="info-val">
                                                            <span class="blood-badge">🩸 <?php echo htmlspecialchars($student_blood); ?></span>
                                                        </td>
                                                    </tr>
                                                    <?php endif; ?>
                                                    <tr>
                                                        <td class="info-label">Session:</td>
                                                        <td class="info-val"><?php echo htmlspecialchars($student_session); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="info-label">Emergency Tel:</td>
                                                        <td class="info-val" style="color: #2563eb;"><?php echo htmlspecialchars($student_phone); ?></td>
                                                    </tr>
                                                </table>

                                                <!-- Barcode & Signature Row -->
                                                <div class="bottom-auth-row">
                                                    <div class="barcode-box">
                                                        <?php if ($show_barcode): ?>
                                                            <div class="barcode-svg-wrap" data-barcode="<?php echo htmlspecialchars($barcode_raw); ?>">
                                                                <!-- Auto rendered SVG Barcode -->
                                                            </div>
                                                            <div class="barcode-text-num">*<?php echo htmlspecialchars($barcode_raw); ?>*</div>
                                                        <?php endif; ?>
                                                    </div>

                                                    <div class="signature-box">
                                                        <?php if ($show_signature): ?>
                                                            <?php if (!empty($signature_url)): ?>
                                                                <img src="<?php echo $signature_url; ?>" alt="Signature" class="signature-img-wrap">
                                                            <?php endif; ?>
                                                            <div class="signature-line">
                                                                <?php echo htmlspecialchars(!empty($active_template->signature_title) ? $active_template->signature_title : 'Principal'); ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card Bottom Ribbon -->
                                            <div class="card-footer-ribbon">
                                                <?php echo htmlspecialchars($active_template->footer_text ?? 'Valid for academic year ' . $student_session); ?>
                                            </div>
                                        </div>

                                        <!-- ==============================================
                                             BACK SIDE OF ID CARD (54mm x 85.6mm CR80)
                                             ============================================== -->
                                        <div class="student-id-card card-back" style="--theme-accent: <?php echo htmlspecialchars($theme_color); ?>;">
                                            <!-- Simulated Lanyard Hole -->
                                            <div class="lanyard-slot"></div>

                                            <!-- Back Header -->
                                            <div class="card-back-header" style="background-color: <?php echo htmlspecialchars($theme_color); ?>;">
                                                <div class="card-header-overlay"></div>
                                                <div class="card-header-content">
                                                    <div class="card-back-title">
                                                        <i class="fa-solid fa-shield-halved"></i> <?php echo htmlspecialchars(!empty($active_template->back_title) ? $active_template->back_title : 'Institutional Guidelines'); ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Back Body -->
                                            <div class="card-back-body">
                                                <!-- Bio Details -->
                                                <div class="card-back-section-title">
                                                    <i class="fa-solid fa-id-badge"></i> Student Record
                                                </div>
                                                <table class="card-info-table" style="border-top: none; padding-top: 0; margin-bottom: 1.5mm;">
                                                    <tr>
                                                        <td class="info-label">Father's Name:</td>
                                                        <td class="info-val"><?php echo htmlspecialchars(!empty($stu->father_name) ? $stu->father_name : '-'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="info-label">Mother's Name:</td>
                                                        <td class="info-val"><?php echo htmlspecialchars(!empty($stu->mother_name) ? $stu->mother_name : '-'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="info-label">Date of Birth:</td>
                                                        <td class="info-val"><?php echo htmlspecialchars($student_dob); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="info-label">Guardian:</td>
                                                        <td class="info-val"><?php echo htmlspecialchars($student_guardian); ?></td>
                                                    </tr>
                                                </table>

                                                <!-- Guidelines / Rules -->
                                                <div class="card-back-section-title">
                                                    <i class="fa-solid fa-circle-exclamation"></i> Terms & Conditions
                                                </div>
                                                <ul class="card-back-terms">
                                                    <?php if (!empty($active_template->back_instructions)): ?>
                                                        <?php 
                                                        $instr_lines = preg_split('/\r\n|\r|\n/', trim((string)($active_template->back_instructions ?? '')));
                                                        foreach ($instr_lines as $line):
                                                            $line = trim($line);
                                                            if (!empty($line)): ?>
                                                                <li><?php echo htmlspecialchars($line); ?></li>
                                                            <?php endif;
                                                        endforeach; ?>
                                                    <?php else: ?>
                                                        <li>এই কার্ডটি প্রতিষ্ঠানের সম্পত্তি ও অহস্তান্তরযোগ্য।</li>
                                                        <li>কার্ডটি হারিয়ে গেলে অবিলম্বে প্রতিষ্ঠান অফিসে রিপোর্ট করতে হবে।</li>
                                                        <li>ক্যাম্পাসে অবস্থানকালে সর্বদা কার্ডটি দৃশ্যমান রাখতে হবে।</li>
                                                    <?php endif; ?>
                                                    <?php if (!empty($active_template->back_return_text)): ?>
                                                        <li><?php echo htmlspecialchars((string)($active_template->back_return_text ?? '')); ?></li>
                                                    <?php elseif (empty($active_template->back_instructions)): ?>
                                                        <li>If found, please return to the school administration office.</li>
                                                    <?php endif; ?>
                                                </ul>

                                                <!-- Verification QR & Contact Grid -->
                                                <div class="back-contact-grid">
                                                    <div class="back-qr-box" data-qr="ID: <?php echo htmlspecialchars($student_id_no); ?> | Name: <?php echo htmlspecialchars($student_name); ?> | Class: <?php echo htmlspecialchars($student_class); ?> | Roll: <?php echo htmlspecialchars($student_roll); ?>">
                                                        <!-- Real Scannable QR code generated in JS -->
                                                    </div>
                                                    <div class="back-inst-details">
                                                        <strong><?php echo htmlspecialchars($school_name); ?></strong><br>
                                                        <?php if (!empty($active_template->back_contact_text)): ?>
                                                            <span><?php echo nl2br(htmlspecialchars((string)($active_template->back_contact_text ?? ''))); ?></span>
                                                        <?php else: ?>
                                                            <span><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars(substr($school_address, 0, 38)); ?></span><br>
                                                            <span><i class="fa-solid fa-phone"></i> <?php echo htmlspecialchars($school_phone); ?></span><br>
                                                            <span><i class="fa-solid fa-globe"></i> <?php echo htmlspecialchars($school_email); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Bottom Bar -->
                                            <div class="card-footer-ribbon" style="background: #f1f5f9; color: #475569; font-weight: 700;">
                                                <?php echo htmlspecialchars(!empty($active_template->footer_text) ? $active_template->footer_text : ('AUTHORIZED BY INSTITUTION AUTHORITY • ' . $student_session)); ?>
                                            </div>
                                        </div>

                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </main>
        <?php $this->load->view('institution/includes/footer'); ?>
    </div>

    <!-- Script for Dynamic Real-Size Barcode, QR Code, and Interactive Controls -->
    <script>
        let currentOrientation = 'portrait';
        let currentSideMode = 'front';
        let currentScaleMode = 'scale-120';
        let isCropGuidesActive = false;

        document.addEventListener('DOMContentLoaded', function () {
            generateAllBarcodes();
            generateAllQRCodes();
            setSideMode('front');
        });

        // Barcode Generator (Code 39 pure inline SVG - zero dependencies, razor sharp, 100% offline)
        function generateAllBarcodes() {
            const barcodeWrappers = document.querySelectorAll('.barcode-svg-wrap');
            const code39Map = {
                '0': '000110100', '1': '100100001', '2': '001100001', '3': '101100000',
                '4': '000110001', '5': '100110000', '6': '001110000', '7': '000100101',
                '8': '100100100', '9': '001100100', 'A': '100001001', 'B': '001001001',
                'C': '101001000', 'D': '000011001', 'E': '100011000', 'F': '001011000',
                'G': '000001101', 'H': '100001100', 'I': '001001100', 'J': '000011100',
                'K': '100000011', 'L': '001000011', 'M': '101000010', 'N': '000010011',
                'O': '100010010', 'P': '001010010', 'Q': '000000111', 'R': '100000110',
                'S': '001000110', 'T': '000010110', 'U': '110000001', 'V': '011000001',
                'W': '111000000', 'X': '010010001', 'Y': '110010000', 'Z': '011010000',
                '-': '010000101', '.': '110000100', ' ': '011000100', '$': '010101000',
                '/': '010100010', '+': '010001010', '%': '000101010', '*': '010010100'
            };

            barcodeWrappers.forEach(wrap => {
                let code = wrap.getAttribute('data-barcode') || '1234';
                code = '*' + code.toUpperCase().replace(/[^0-9A-Z\-\.\ \$\/\+\%]/g, '') + '*';

                let x = 0;
                const narrow = 1.2;
                const wide = 2.8;
                const gap = 1.2;
                const height = 24;
                let rects = '';

                for (let i = 0; i < code.length; i++) {
                    const char = code[i];
                    const pattern = code39Map[char] || code39Map['*'];
                    for (let j = 0; j < 9; j++) {
                        const isBar = (j % 2 === 0);
                        const isWide = (pattern[j] === '1');
                        const width = isWide ? wide : narrow;
                        if (isBar) {
                            rects += `<rect x="${x.toFixed(1)}" y="0" width="${width.toFixed(1)}" height="${height}" fill="#0f172a" />`;
                        }
                        x += width;
                    }
                    x += gap;
                }

                wrap.innerHTML = `<svg viewBox="0 0 ${x.toFixed(1)} ${height}" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">${rects}</svg>`;
            });
        }

        // Real Scannable QR Code Generator
        function generateAllQRCodes() {
            const qrBoxes = document.querySelectorAll('.back-qr-box');
            qrBoxes.forEach((box) => {
                const text = box.getAttribute('data-qr') || 'Edu Nur-Lab ID';
                box.innerHTML = '';
                try {
                    if (typeof QRCode !== 'undefined') {
                        new QRCode(box, {
                            text: text,
                            width: 50,
                            height: 50,
                            colorDark: "#0f172a",
                            colorLight: "#ffffff",
                            correctLevel: QRCode.CorrectLevel.M
                        });
                    } else {
                        box.innerHTML = `<svg viewBox="0 0 40 40" width="100%" height="100%"><rect width="40" height="40" fill="#ffffff"/><rect x="4" y="4" width="10" height="10" fill="#0f172a"/><rect x="6" y="6" width="6" height="6" fill="#ffffff"/><rect x="7" y="7" width="4" height="4" fill="#0f172a"/><rect x="26" y="4" width="10" height="10" fill="#0f172a"/><rect x="28" y="6" width="6" height="6" fill="#ffffff"/><rect x="29" y="7" width="4" height="4" fill="#0f172a"/><rect x="4" y="26" width="10" height="10" fill="#0f172a"/><rect x="6" y="28" width="6" height="6" fill="#ffffff"/><rect x="7" y="29" width="4" height="4" fill="#0f172a"/><rect x="18" y="18" width="4" height="4" fill="#0f172a"/><rect x="18" y="8" width="3" height="3" fill="#0f172a"/><rect x="28" y="24" width="4" height="4" fill="#0f172a"/><rect x="20" y="28" width="4" height="4" fill="#0f172a"/></svg>`;
                    }
                } catch (e) {
                    box.innerHTML = `<i class="fa-solid fa-qrcode" style="font-size: 28px; color: #0f172a;"></i>`;
                }
            });
        }

        // A4 Sheet Settings (8 vs 10 cards per page + crop marks)
        function applyA4SheetSettings() {
            const sheet = document.getElementById('idCardSheet');
            if (!sheet) return;
            const perPage = document.getElementById('a4PerPageSel')?.value || '10';
            const crop = document.getElementById('cropMarksChk')?.checked !== false;
            sheet.classList.remove('sheet-per-page-8', 'sheet-per-page-10');
            sheet.classList.add(perPage === '8' ? 'sheet-per-page-8' : 'sheet-per-page-10');
            if (crop) sheet.classList.add('with-crop-marks');
            else sheet.classList.remove('with-crop-marks');
        }

        // Dynamic Print Page Geometry Controller
        function updatePagePrintStyle(orient) {
            let pageStyle = document.getElementById('dynamicPagePrintStyle');
            if (!pageStyle) {
                pageStyle = document.createElement('style');
                pageStyle.id = 'dynamicPagePrintStyle';
                document.head.appendChild(pageStyle);
            }
            if (orient === 'landscape') {
                pageStyle.textContent = '@media print { @page { size: A4 landscape !important; margin: 5mm !important; } }';
            } else {
                pageStyle.textContent = '@media print { @page { size: A4 portrait !important; margin: 5mm !important; } }';
            }
        }

        // Orientation Switcher (Portrait vs Landscape)
        function setOrientation(orient) {
            currentOrientation = orient;
            const sheet = document.getElementById('idCardSheet');
            const wrapper = document.getElementById('idCardSheetWrapper');
            const btnV = document.getElementById('btn-orient-v');
            const btnH = document.getElementById('btn-orient-h');

            if (orient === 'portrait') {
                sheet.classList.remove('orientation-landscape');
                sheet.classList.add('orientation-portrait');
                if (wrapper) {
                    wrapper.classList.remove('orientation-landscape');
                    wrapper.classList.add('orientation-portrait');
                }
                btnV.classList.add('active');
                btnH.classList.remove('active');
                updatePagePrintStyle('portrait');
            } else {
                sheet.classList.remove('orientation-portrait');
                sheet.classList.add('orientation-landscape');
                if (wrapper) {
                    wrapper.classList.remove('orientation-portrait');
                    wrapper.classList.add('orientation-landscape');
                }
                btnH.classList.add('active');
                btnV.classList.remove('active');
                updatePagePrintStyle('landscape');
            }
        }

        // Card Side Mode Switcher (Front Only / Back Only / Both Sides)
        function setSideMode(mode) {
            currentSideMode = mode;
            const wrapper = document.getElementById('idCardSheetWrapper');
            const sheet = document.getElementById('idCardSheet');
            const btnF = document.getElementById('btn-side-front');
            const btnB = document.getElementById('btn-side-back');
            const btnBoth = document.getElementById('btn-side-both');

            btnF.classList.remove('active');
            btnB.classList.remove('active');
            btnBoth.classList.remove('active');

            if (wrapper) {
                wrapper.classList.remove('mode-side-front', 'mode-side-back', 'mode-side-both');
                wrapper.classList.add('mode-side-' + mode);
            }
            if (sheet) {
                sheet.classList.remove('mode-side-front', 'mode-side-back', 'mode-side-both');
                sheet.classList.add('mode-side-' + mode);
            }

            if (mode === 'front') {
                btnF.classList.add('active');
            } else if (mode === 'back') {
                btnB.classList.add('active');
            } else {
                btnBoth.classList.add('active');
            }
        }

        // Screen Preview Scale Mode (100% Real Size / 120% / 140%)
        function setScaleMode(scaleClass) {
            currentScaleMode = scaleClass;
            const wrapper = document.getElementById('idCardSheetWrapper');
            wrapper.classList.remove('scale-100', 'scale-120', 'scale-140');
            wrapper.classList.add(scaleClass);

            document.getElementById('btn-scale-100').classList.remove('active');
            document.getElementById('btn-scale-120').classList.remove('active');
            document.getElementById('btn-scale-140').classList.remove('active');

            if (scaleClass === 'scale-100') {
                document.getElementById('btn-scale-100').classList.add('active');
            } else if (scaleClass === 'scale-120') {
                document.getElementById('btn-scale-120').classList.add('active');
            } else {
                document.getElementById('btn-scale-140').classList.add('active');
            }
        }

        // Toggle Crop Guides / Cutting Marks
        function toggleCropGuides() {
            isCropGuidesActive = !isCropGuidesActive;
            const wrapper = document.getElementById('idCardSheetWrapper');
            const sheet = document.getElementById('idCardSheet');
            const btn = document.getElementById('btn-crop-guides');
            const statusTxt = document.getElementById('crop-status-txt');

            if (isCropGuidesActive) {
                if (wrapper) wrapper.classList.add('show-crop-guides');
                if (sheet) sheet.classList.add('show-crop-guides');
                btn.classList.add('active');
                statusTxt.textContent = 'চালু';
            } else {
                if (wrapper) wrapper.classList.remove('show-crop-guides');
                if (sheet) sheet.classList.remove('show-crop-guides');
                btn.classList.remove('active');
                statusTxt.textContent = 'বন্ধ';
            }
        }

        // Live Student Search / Filter
        function filterCards() {
            const query = document.getElementById('cardFilterInput').value.toLowerCase().trim();
            const pairs = document.querySelectorAll('.student-card-pair');
            let visibleCount = 0;

            pairs.forEach(pair => {
                const name = pair.getAttribute('data-student-name') || '';
                const roll = pair.getAttribute('data-student-roll') || '';
                const id = pair.getAttribute('data-student-id') || '';

                if (name.includes(query) || roll.includes(query) || id.includes(query)) {
                    pair.style.display = 'flex';
                    visibleCount++;
                } else {
                    pair.style.display = 'none';
                }
            });

            document.getElementById('visible-cards-count').textContent = visibleCount;
        }

        // Clean Print Trigger
        function triggerCardPrint() {
            window.print();
        }

        // Print Single Specific Card
        function printSingleCard(btn) {
            const cardItem = btn.closest('.student-card-pair');
            if (!cardItem) return;

            document.querySelectorAll('.single-print-active').forEach(el => el.classList.remove('single-print-active'));
            document.body.classList.add('printing-single-mode');
            cardItem.classList.add('single-print-active');

            window.print();

            setTimeout(() => {
                document.body.classList.remove('printing-single-mode');
                cardItem.classList.remove('single-print-active');
            }, 1200);
        }

        // Dynamic Student filter dropdown synced with Class & Section
        document.addEventListener('DOMContentLoaded', function () {
            const classSelect = document.getElementById('filter_class_id');
            const sectionSelect = document.getElementById('filter_section_id');
            const studentSelect = document.getElementById('filter_student_id');

            if (classSelect && studentSelect) {
                function filterStudentDropdown() {
                    const selClass = classSelect.value;
                    const selSection = sectionSelect ? sectionSelect.value : '';
                    const options = studentSelect.querySelectorAll('option');

                    options.forEach(opt => {
                        if (!opt.value) { // All option
                            opt.style.display = '';
                            return;
                        }
                        const optClass = opt.getAttribute('data-class-id');
                        const optSection = opt.getAttribute('data-section-id');

                        let match = true;
                        if (selClass && optClass && optClass !== selClass) match = false;
                        if (selSection && optSection && optSection !== selSection) match = false;

                        opt.style.display = match ? '' : 'none';
                    });
                }
                classSelect.addEventListener('change', filterStudentDropdown);
                if (sectionSelect) sectionSelect.addEventListener('change', filterStudentDropdown);
            }
        });
    </script>
</body>
</html>
