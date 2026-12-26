<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Internal Mailbox - Communications', 'institution' => $institution)); ?>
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

        .btn-compose-top {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
        }

        .btn-compose-top:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.35);
        }

        /* Mailbox Grid: Left Folder Nav + Right Mail Table */
        .mailbox-grid-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 22px;
            align-items: start;
        }

        @media (max-width: 992px) {
            .mailbox-grid-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Folder Navigation Panel */
        .mailbox-nav-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            padding: 20px;
        }

        .folder-nav-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-top: 14px;
        }

        .folder-nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 16px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-heading);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .folder-nav-link:hover {
            background: #f1f5f9;
            color: var(--brand-dark);
        }

        .folder-nav-link.active {
            background: var(--brand-primary-light);
            color: var(--brand-primary-hover);
            font-weight: 800;
        }

        .folder-nav-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .folder-nav-left i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .folder-count-pill {
            background: #e2e8f0;
            color: #475569;
            font-size: 11.5px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 12px;
        }

        .folder-nav-link.active .folder-count-pill {
            background: var(--brand-primary);
            color: #ffffff;
        }

        /* Right Message Content Panel */
        .mail-content-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
        }

        .mail-card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            background: #ffffff;
        }

        .mail-card-header h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
            text-transform: capitalize;
        }

        .mail-toolbar {
            padding: 12px 22px;
            border-bottom: 1px solid var(--border-soft);
            background: #fafbfc;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .search-box-custom {
            position: relative;
            max-width: 320px;
            width: 100%;
        }

        .search-box-custom input {
            width: 100%;
            padding: 9px 14px 9px 36px;
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            font-size: 13px;
            background: #ffffff;
            box-sizing: border-box;
            outline: none;
        }

        .search-box-custom input:focus {
            border-color: var(--brand-primary);
        }

        .search-box-custom i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 13px;
        }

        /* Mail Table */
        .mail-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
        }

        .mail-table th {
            background: #f8fafc;
            padding: 12px 18px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-soft);
        }

        .mail-table td {
            padding: 14px 18px;
            font-size: 13px;
            border-bottom: 1px solid var(--border-soft);
            vertical-align: middle;
            color: var(--text-heading);
        }

        .mail-table tr:last-child td {
            border-bottom: none;
        }

        .mail-table tbody tr:hover td {
            background-color: #fafbfc;
        }

        .star-action-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 15px;
            color: #cbd5e1;
            padding: 4px;
            transition: color 0.2s ease;
        }

        .star-action-btn.active {
            color: #f59e0b;
        }

        .star-action-btn:hover {
            color: #f59e0b;
        }

        /* Action Buttons */
        .btn-tbl-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            color: var(--text-body);
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 12px;
        }

        .btn-tbl-icon:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: var(--brand-dark);
        }

        .btn-tbl-icon.delete:hover {
            background: #fef2f2;
            border-color: #fca5a5;
            color: #dc2626;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 99999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
        }

        .modal-content-box {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 92%;
            max-width: 620px;
            padding: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: modalPop 0.2s ease-out;
            position: relative;
        }

        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-soft);
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .modal-header-bar h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close-btn {
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: #94a3b8;
            line-height: 1;
        }

        .form-group-modal {
            margin-bottom: 16px;
        }

        .form-group-modal label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-control-modal {
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            color: var(--text-heading);
            font-size: 13.5px;
            box-sizing: border-box;
            outline: none;
        }

        .form-control-modal:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* Alert Banners */
        .alert-banner {
            border-radius: var(--radius-md);
            padding: 14px 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13.5px;
            font-weight: 600;
        }

        .alert-banner.success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-banner.error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body class="dashboard-body">

<div class="app-layout">
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>
    
    <div class="main-content-wrapper">
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <div class="page-content" style="padding: 28px;">
            
            <!-- Breadcrumb & Top Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <span style="display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:10px; background:linear-gradient(135deg, #fef3c7, #fed7aa); color:#d97706;">
                            <i class="fa-solid fa-inbox"></i>
                        </span>
                        Campus Mailbox
                    </h1>
                    <p class="page-subtitle">Internal messaging portal for communication between branch administration, teachers, and members</p>
                </div>
                <div>
                    <button type="button" class="btn-compose-top" onclick="openComposeModal()">
                        <i class="fa-solid fa-pen-to-square"></i> Compose Message
                    </button>
                </div>
            </div>

            <!-- Alerts -->
            <?php if (!empty($success)): ?>
                <div class="alert-banner success">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
                    <span><?php echo $success; ?></span>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert-banner error">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 16px;"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>

            <!-- Mailbox Grid Layout -->
            <div class="mailbox-grid-layout">
                
                <!-- Left: Folder Navigation Card -->
                <div class="mailbox-nav-card">
                    <button type="button" class="btn-compose-top" style="width: 100%; justify-content: center; margin-bottom: 16px;" onclick="openComposeModal()">
                        <i class="fa-solid fa-envelope"></i> Compose
                    </button>

                    <div style="font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); padding: 0 4px;">
                        Mail Folders
                    </div>

                    <div class="folder-nav-list">
                        <a href="<?php echo base_url('institution/mailbox?folder=inbox'); ?>" class="folder-nav-link <?php echo ($folder === 'inbox') ? 'active' : ''; ?>">
                            <div class="folder-nav-left">
                                <i class="fa-solid fa-inbox"></i>
                                <span>Inbox</span>
                            </div>
                            <span class="folder-count-pill"><?php echo $count_inbox; ?></span>
                        </a>

                        <a href="<?php echo base_url('institution/mailbox?folder=sent'); ?>" class="folder-nav-link <?php echo ($folder === 'sent') ? 'active' : ''; ?>">
                            <div class="folder-nav-left">
                                <i class="fa-solid fa-paper-plane"></i>
                                <span>Sent</span>
                            </div>
                            <span class="folder-count-pill"><?php echo $count_sent; ?></span>
                        </a>

                        <a href="<?php echo base_url('institution/mailbox?folder=important'); ?>" class="folder-nav-link <?php echo ($folder === 'important') ? 'active' : ''; ?>">
                            <div class="folder-nav-left">
                                <i class="fa-solid fa-star"></i>
                                <span>Important</span>
                            </div>
                            <?php if ($count_imp > 0): ?>
                                <span class="folder-count-pill"><?php echo $count_imp; ?></span>
                            <?php endif; ?>
                        </a>

                        <a href="<?php echo base_url('institution/mailbox?folder=trash'); ?>" class="folder-nav-link <?php echo ($folder === 'trash') ? 'active' : ''; ?>">
                            <div class="folder-nav-left">
                                <i class="fa-solid fa-trash-can"></i>
                                <span>Trash</span>
                            </div>
                            <?php if ($count_trash > 0): ?>
                                <span class="folder-count-pill"><?php echo $count_trash; ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                </div>

                <!-- Right: Mail Content Panel -->
                <div class="mail-content-card">
                    <div class="mail-card-header">
                        <h3>
                            <i class="fa-solid fa-folder-open" style="color: var(--brand-primary);"></i>
                            <?php echo ucfirst($folder); ?> Folder
                        </h3>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <button type="button" class="btn-tbl-icon" onclick="location.reload();" title="Refresh">
                                <i class="fa-solid fa-rotate-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mail-toolbar">
                        <div class="search-box-custom">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="mailSearch" placeholder="Search subject, sender, message...">
                        </div>
                        <div style="font-size: 12.5px; color: var(--text-muted); font-weight: 600;">
                            <?php echo count($messages); ?> Messages found
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="mail-table" id="mailboxTable">
                            <thead>
                                <tr>
                                    <th style="width: 36px; text-align: center;"></th>
                                    <th><?php echo ($folder === 'sent') ? 'Recipient' : 'Sender'; ?></th>
                                    <th>Subject</th>
                                    <th>Preview</th>
                                    <th style="text-align: right; width: 130px;">Time</th>
                                    <th style="text-align: right; width: 90px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($messages)): ?>
                                    <?php foreach ($messages as $m): ?>
                                        <tr>
                                            <td style="text-align: center;">
                                                <form method="POST" action="<?php echo base_url('institution/mailbox?folder=' . $folder); ?>" style="display:inline;">
                                                    <input type="hidden" name="action" value="toggle_important">
                                                    <input type="hidden" name="id" value="<?php echo $m->id; ?>">
                                                    <button type="submit" class="star-action-btn <?php echo ($m->is_important) ? 'active' : ''; ?>" title="Star / Mark Important">
                                                        <i class="<?php echo ($m->is_important) ? 'fa-solid fa-star' : 'fa-regular fa-star'; ?>"></i>
                                                    </button>
                                                </form>
                                            </td>
                                            <td>
                                                <div style="font-weight: 700; color: var(--brand-dark);">
                                                    <?php echo htmlspecialchars(($folder === 'sent') ? ($m->recipient_name ?: 'Recipient') : ($m->sender_name ?: 'Sender')); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0)" onclick="viewMessageDetail(<?php echo htmlspecialchars(json_encode($m)); ?>)" style="color: #0284c7; text-decoration: none; font-weight: 700;">
                                                    <?php echo htmlspecialchars((string)($m->subject ?? '')); ?>
                                                </a>
                                            </td>
                                            <td>
                                                <span style="color: var(--text-muted); font-size: 12.5px;">
                                                    <?php echo htmlspecialchars(character_limiter(strip_tags((string)($m->body ?? '')), 60)); ?>
                                                </span>
                                            </td>
                                            <td style="text-align: right; font-size: 12px; color: var(--text-muted); white-space: nowrap;">
                                                <?php echo date('d M, h:i A', strtotime($m->created_at)); ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                    <?php if ($m->is_trash == 1): ?>
                                                        <form method="POST" action="<?php echo base_url('institution/mailbox?folder=trash'); ?>" style="display:inline;">
                                                            <input type="hidden" name="action" value="restore">
                                                            <input type="hidden" name="id" value="<?php echo $m->id; ?>">
                                                            <button type="submit" class="btn-tbl-icon" title="Restore">
                                                                <i class="fa-solid fa-rotate-left" style="color: #059669;"></i>
                                                            </button>
                                                        </form>
                                                        <form method="POST" action="<?php echo base_url('institution/mailbox?folder=trash'); ?>" style="display:inline;" onsubmit="return confirm('Permanently delete this message?');">
                                                            <input type="hidden" name="action" value="delete_permanently">
                                                            <input type="hidden" name="id" value="<?php echo $m->id; ?>">
                                                            <button type="submit" class="btn-tbl-icon delete" title="Delete Forever">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <form method="POST" action="<?php echo base_url('institution/mailbox?folder=' . $folder); ?>" style="display:inline;">
                                                            <input type="hidden" name="action" value="move_trash">
                                                            <input type="hidden" name="id" value="<?php echo $m->id; ?>">
                                                            <button type="submit" class="btn-tbl-icon delete" title="Move to Trash">
                                                                <i class="fa-regular fa-trash-can"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                                            <div style="width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94a3b8; font-size: 22px;">
                                                <i class="fa-solid fa-envelope-open"></i>
                                            </div>
                                            <div style="font-size: 15px; font-weight: 700; color: var(--brand-dark); margin-bottom: 4px;">No Messages in <?php echo ucfirst($folder); ?></div>
                                            <p style="font-size: 13px; margin: 0; color: var(--text-muted);">Your message folder is clean and up to date.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<!-- Compose Modal -->
<div id="composeModal" class="modal">
    <div class="modal-content-box">
        <div class="modal-header-bar">
            <h3>
                <i class="fa-solid fa-pen-to-square" style="color: var(--brand-primary);"></i>
                Compose Message
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeComposeModal()">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/mailbox'); ?>">
            <input type="hidden" name="action" value="compose">
            
            <div class="form-group-modal">
                <label>Recipient Group</label>
                <select name="recipient_type" class="form-control-modal" onchange="toggleRecipientField(this.value)">
                    <option value="all">Broadcast to Entire Branch (Staff, Students, Parents)</option>
                    <option value="staff">All Staff & Teachers</option>
                    <option value="student">All Students</option>
                    <option value="parent">All Guardians</option>
                    <option value="individual">Custom Department or Individual</option>
                </select>
            </div>

            <div class="form-group-modal" id="recipientNameGroup">
                <label>Recipient Label / Name</label>
                <input type="text" name="recipient_name" class="form-control-modal" value="All Branch Members">
            </div>

            <div class="form-group-modal">
                <label>Subject <span style="color: #ef4444;">*</span></label>
                <input type="text" name="subject" class="form-control-modal" placeholder="Enter message subject" required>
            </div>

            <div class="form-group-modal">
                <label>Message Content <span style="color: #ef4444;">*</span></label>
                <textarea name="body" class="form-control-modal" rows="5" placeholder="Write internal correspondence or notice..." required></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                <button type="button" class="btn-tbl-icon" style="width: auto; padding: 10px 18px;" onclick="closeComposeModal()">Cancel</button>
                <button type="submit" class="btn-compose-top" style="box-shadow: none;">
                    <i class="fa-solid fa-paper-plane"></i> Send Message
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Message Detail Modal -->
<div id="viewModal" class="modal">
    <div class="modal-content-box">
        <div class="modal-header-bar">
            <h3 id="viewSubject">Message Subject</h3>
            <button type="button" class="modal-close-btn" onclick="closeViewModal()">&times;</button>
        </div>
        <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px; border-bottom: 1px solid var(--border-soft); padding-bottom: 12px; display: grid; gap: 4px;">
            <div><strong>From:</strong> <span id="viewSender" style="color: var(--brand-dark);"></span></div>
            <div><strong>To:</strong> <span id="viewRecipient" style="color: var(--brand-dark);"></span></div>
            <div><strong>Date:</strong> <span id="viewTime"></span></div>
        </div>
        <div id="viewBody" style="font-size: 13.5px; line-height: 1.6; color: var(--text-heading); white-space: pre-wrap; min-height: 120px; background: #fafbfc; padding: 16px; border-radius: 8px; border: 1px solid var(--border-soft);"></div>
        <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
            <button type="button" class="btn-compose-top" style="background: var(--brand-dark); box-shadow: none;" onclick="closeViewModal()">Close</button>
        </div>
    </div>
</div>

<script>
    function openComposeModal() {
        document.getElementById('composeModal').style.display = 'flex';
    }
    function closeComposeModal() {
        document.getElementById('composeModal').style.display = 'none';
    }

    function toggleRecipientField(val) {
        var group = document.getElementById('recipientNameGroup');
        var input = group.querySelector('input');
        if (val === 'all') input.value = 'All Branch Members';
        else if (val === 'staff') input.value = 'All Teachers & Staff';
        else if (val === 'student') input.value = 'All Students';
        else if (val === 'parent') input.value = 'All Guardians';
        else input.value = '';
    }

    function viewMessageDetail(msg) {
        document.getElementById('viewSubject').innerText = msg.subject;
        document.getElementById('viewSender').innerText = msg.sender_name + ' (' + (msg.sender_role || 'Admin') + ')';
        document.getElementById('viewRecipient').innerText = msg.recipient_name;
        document.getElementById('viewTime').innerText = msg.created_at;
        document.getElementById('viewBody').innerText = msg.body;
        document.getElementById('viewModal').style.display = 'flex';
    }

    function closeViewModal() {
        document.getElementById('viewModal').style.display = 'none';
    }

    // Client-side quick filter
    document.getElementById('mailSearch')?.addEventListener('input', function() {
        var query = this.value.toLowerCase().trim();
        var rows = document.querySelectorAll('#mailboxTable tbody tr');
        rows.forEach(function(row) {
            var txt = row.textContent.toLowerCase();
            row.style.display = txt.includes(query) ? '' : 'none';
        });
    });

    window.onclick = function(event) {
        if (event.target == document.getElementById('composeModal')) closeComposeModal();
        if (event.target == document.getElementById('viewModal')) closeViewModal();
    };
</script>

</body>
</html>
