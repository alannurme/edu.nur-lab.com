<?php
// Ensure this HTML is only outputted once per page request
if (defined('MODERN_NOTICE_MODAL_RENDERED')) {
    return;
}
define('MODERN_NOTICE_MODAL_RENDERED', true);
?>
<!-- Modern Premium Confirmation & Alert Notice Component -->
<style>
    /* Overlay Backdrop with Glassmorphism */
    .modern-notice-overlay {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        background: rgba(15, 23, 42, 0.65) !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
        z-index: 999999999 !important;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.22s ease, visibility 0.22s ease;
    }

    .modern-notice-overlay.active {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    /* Blur background elements including sidebar when modal is active */
    body.modern-notice-modal-active > :not(#modernGlobalNoticeModal),
    body.modern-notice-modal-active .sidebar,
    body.modern-notice-modal-active aside,
    body.modern-notice-modal-active .main-wrapper,
    body.modern-notice-modal-active .top-header {
        filter: blur(4px) !important;
        transition: filter 0.2s ease;
        user-select: none !important;
    }

    /* Modal Box */
    .modern-notice-card {
        background: #ffffff;
        width: 100%;
        max-width: 440px;
        border-radius: 22px;
        box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.4), 0 0 0 1px rgba(226, 232, 240, 0.9);
        padding: 30px 26px 24px;
        text-align: center;
        transform: scale(0.92) translateY(12px);
        transition: transform 0.26s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.22s ease;
        position: relative;
        overflow: hidden;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    .modern-notice-overlay.active .modern-notice-card {
        transform: scale(1) translateY(0);
    }

    /* Top Accent Stripe */
    .modern-notice-stripe {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ef4444, #f87171, #ef4444);
        transition: background 0.3s;
    }

    .modern-notice-stripe.type-warning {
        background: linear-gradient(90deg, #f59e0b, #fbbf24, #f59e0b);
    }

    .modern-notice-stripe.type-success {
        background: linear-gradient(90deg, #10b981, #34d399, #10b981);
    }

    .modern-notice-stripe.type-info {
        background: linear-gradient(90deg, #3b82f6, #60a5fa, #3b82f6);
    }

    /* Icon Badge with Pulsing Ring */
    .modern-notice-badge {
        width: 72px;
        height: 72px;
        margin: 0 auto 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        position: relative;
        transition: all 0.3s ease;
    }

    .modern-notice-badge.type-danger {
        background: #fef2f2;
        color: #dc2626;
        border: 4px solid #fee2e2;
        box-shadow: 0 0 0 8px rgba(254, 226, 226, 0.45);
        animation: pulseNoticeDanger 2.2s infinite;
    }

    .modern-notice-badge.type-warning {
        background: #fffbeb;
        color: #d97706;
        border: 4px solid #fef3c7;
        box-shadow: 0 0 0 8px rgba(254, 243, 199, 0.45);
        animation: pulseNoticeWarning 2.2s infinite;
    }

    .modern-notice-badge.type-success {
        background: #ecfdf5;
        color: #059669;
        border: 4px solid #d1fae5;
        box-shadow: 0 0 0 8px rgba(209, 250, 229, 0.45);
    }

    .modern-notice-badge.type-info {
        background: #eff6ff;
        color: #2563eb;
        border: 4px solid #dbeafe;
        box-shadow: 0 0 0 8px rgba(219, 234, 254, 0.45);
    }

    @keyframes pulseNoticeDanger {
        0%, 100% { box-shadow: 0 0 0 8px rgba(254, 226, 226, 0.45); }
        50% { box-shadow: 0 0 0 14px rgba(254, 226, 226, 0.15); }
    }

    @keyframes pulseNoticeWarning {
        0%, 100% { box-shadow: 0 0 0 8px rgba(254, 243, 199, 0.45); }
        50% { box-shadow: 0 0 0 14px rgba(254, 243, 199, 0.15); }
    }

    /* Typography */
    .modern-notice-title {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 10px 0;
        letter-spacing: -0.3px;
        line-height: 1.3;
    }

    .modern-notice-message {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
        margin: 0 0 18px 0;
        font-weight: 500;
        word-break: break-word;
    }

    .modern-notice-subtext {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #b91c1c;
        background: #fef2f2;
        border: 1px solid #fee2e2;
        padding: 5px 14px;
        border-radius: 20px;
        margin-bottom: 22px;
    }

    /* Action Buttons */
    .modern-notice-buttons {
        display: flex;
        gap: 12px;
        align-items: center;
        justify-content: center;
        margin-top: 6px;
    }

    .notice-btn {
        padding: 11px 20px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s ease;
        outline: none;
        border: none;
        font-family: inherit;
    }

    .notice-btn-cancel {
        flex: 1;
        background: #f8fafc;
        color: #64748b;
        border: 1px solid #cbd5e1;
    }

    .notice-btn-cancel:hover {
        background: #f1f5f9;
        color: #334155;
        border-color: #94a3b8;
    }

    .notice-btn-confirm {
        flex: 1.25;
        color: #ffffff;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        box-shadow: 0 4px 14px rgba(220, 38, 38, 0.35);
    }

    .notice-btn-confirm:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(220, 38, 38, 0.45);
    }

    .notice-btn-confirm.btn-type-warning {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        box-shadow: 0 4px 14px rgba(217, 119, 6, 0.35);
    }

    .notice-btn-confirm.btn-type-warning:hover {
        background: linear-gradient(135deg, #d97706, #b45309);
        box-shadow: 0 6px 18px rgba(217, 119, 6, 0.45);
    }

    .notice-btn-confirm.btn-type-success {
        background: linear-gradient(135deg, #10b981, #059669);
        box-shadow: 0 4px 14px rgba(5, 150, 105, 0.35);
    }

    .notice-btn-confirm.btn-type-success:hover {
        background: linear-gradient(135deg, #059669, #047857);
        box-shadow: 0 6px 18px rgba(5, 150, 105, 0.45);
    }

    .notice-btn-confirm.btn-type-info {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
    }

    .notice-btn-confirm.btn-type-info:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        box-shadow: 0 6px 18px rgba(37, 99, 235, 0.45);
    }

    .notice-btn:active {
        transform: scale(0.97) !important;
    }
</style>

<!-- Modal HTML Structure -->
<div class="modern-notice-overlay" id="modernGlobalNoticeModal" aria-hidden="true">
    <div class="modern-notice-card" role="dialog" aria-modal="true" aria-labelledby="noticeModalTitle" aria-describedby="noticeModalDesc">
        <div class="modern-notice-stripe" id="noticeModalStripe"></div>
        <div class="modern-notice-badge type-danger" id="noticeModalBadge">
            <i class="fa-solid fa-triangle-exclamation" id="noticeModalIcon"></i>
        </div>
        <h3 class="modern-notice-title" id="noticeModalTitle">Confirmation Notice</h3>
        <p class="modern-notice-message" id="noticeModalDesc">Are you sure you want to proceed?</p>
        <div class="modern-notice-subtext" id="noticeModalSubtext">
            <i class="fa-solid fa-circle-exclamation"></i> This action cannot be undone.
        </div>
        <div class="modern-notice-buttons">
            <button type="button" class="notice-btn notice-btn-cancel" id="noticeModalCancelBtn">
                <i class="fa-solid fa-xmark"></i> Cancel
            </button>
            <button type="button" class="notice-btn notice-btn-confirm" id="noticeModalConfirmBtn">
                <i class="fa-solid fa-check"></i> Yes, Proceed
            </button>
        </div>
    </div>
</div>

<script>
(function() {
    if (window.__modernNoticeModalLoaded) return;
    window.__modernNoticeModalLoaded = true;

    // Current Active Callback
    let activeConfirmCallback = null;
    let activeCancelCallback  = null;

    function getElements() {
        return {
            overlay:    document.getElementById('modernGlobalNoticeModal'),
            stripe:     document.getElementById('noticeModalStripe'),
            badge:      document.getElementById('noticeModalBadge'),
            icon:       document.getElementById('noticeModalIcon'),
            title:      document.getElementById('noticeModalTitle'),
            desc:       document.getElementById('noticeModalDesc'),
            subtext:    document.getElementById('noticeModalSubtext'),
            cancelBtn:  document.getElementById('noticeModalCancelBtn'),
            confirmBtn: document.getElementById('noticeModalConfirmBtn')
        };
    }

    /**
     * Display Modern Confirmation Notice Modal
     * @param {string|object} options Message string or config object
     * @param {function} [onConfirm] Callback when user clicks confirm
     * @param {function} [onCancel] Callback when user clicks cancel
     */
    window.showModernConfirmNotice = function(options, onConfirm, onCancel) {
        let config = {
            title: '',
            message: '',
            type: '',
            confirmText: '',
            confirmIcon: '',
            cancelText: 'Cancel',
            showSubtext: null,
            onConfirm: null,
            onCancel: null
        };

        if (typeof options === 'string') {
            config.message = options;
            config.onConfirm = onConfirm;
            config.onCancel = onCancel;
        } else if (typeof options === 'object' && options !== null) {
            config = Object.assign(config, options);
            if (onConfirm) config.onConfirm = onConfirm;
            if (onCancel) config.onCancel = onCancel;
        }

        const msgLower = (config.message || '').toLowerCase();

        // Auto-detect intent & style based on prompt text
        const isDeleteAction = /delete|remove|clear|trash|destroy|মুছে|বাতিল|drop/i.test(msgLower);
        const isWarningAction = /warning|danger|caution|deactivate|disable|alert|reset|পরিত্যক্ত|নিষ্ক্রিয়/i.test(msgLower);
        const isSuccessAction = /approve|reactivate|enable|accept|অনুমোদন|promote|সক্রিয়/i.test(msgLower);

        if (!config.type) {
            if (isDeleteAction) {
                config.type = 'danger';
            } else if (isWarningAction) {
                config.type = 'warning';
            } else if (isSuccessAction) {
                config.type = 'success';
            } else {
                config.type = 'info';
            }
        }

        if (!config.title) {
            if (config.type === 'danger') {
                config.title = 'Confirm Deletion Notice';
            } else if (config.type === 'warning') {
                config.title = 'Warning Notice';
            } else if (config.type === 'success') {
                config.title = 'Confirmation Notice';
            } else {
                config.title = 'Action Confirmation';
            }
        }

        if (!config.confirmText) {
            if (config.type === 'danger') {
                config.confirmText = 'Yes, Delete';
                config.confirmIcon = 'fa-trash-can';
            } else if (config.type === 'warning') {
                config.confirmText = 'Yes, Proceed';
                config.confirmIcon = 'fa-triangle-exclamation';
            } else if (config.type === 'success') {
                config.confirmText = 'Yes, Approve';
                config.confirmIcon = 'fa-check';
            } else {
                config.confirmText = 'Yes, Confirm';
                config.confirmIcon = 'fa-check';
            }
        }

        if (config.showSubtext === null) {
            config.showSubtext = (config.type === 'danger');
        }

        activeConfirmCallback = config.onConfirm;
        activeCancelCallback  = config.onCancel;

        const el = getElements();
        if (!el.overlay) return;

        // Apply theme classes
        el.stripe.className = 'modern-notice-stripe type-' + config.type;
        el.badge.className  = 'modern-notice-badge type-' + config.type;
        el.confirmBtn.className = 'notice-btn notice-btn-confirm btn-type-' + config.type;

        // Set Icon
        if (config.type === 'danger') {
            el.icon.className = 'fa-solid fa-trash-can';
        } else if (config.type === 'warning') {
            el.icon.className = 'fa-solid fa-triangle-exclamation';
        } else if (config.type === 'success') {
            el.icon.className = 'fa-solid fa-circle-check';
        } else {
            el.icon.className = 'fa-solid fa-circle-question';
        }

        // Set Texts (escape HTML before preserving line breaks)
        el.title.innerText = config.title;
        const safeMsg = String(config.message || 'Are you sure you want to proceed?')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
        el.desc.innerHTML = safeMsg.replace(/\n/g, '<br>');

        // Subtext warning
        if (config.type === 'danger' && config.showSubtext !== false) {
            el.subtext.style.display = 'inline-flex';
            el.subtext.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> This action cannot be undone.';
        } else {
            el.subtext.style.display = 'none';
        }

        el.cancelBtn.innerHTML = '<i class="fa-solid fa-xmark"></i> ' + (config.cancelText || 'Cancel');
        el.confirmBtn.innerHTML = '<i class="fa-solid ' + (config.confirmIcon || 'fa-check') + '"></i> ' + config.confirmText;

        // Relocate overlay to document.body so it breaks out of .main-wrapper stacking context
        if (el.overlay && el.overlay.parentNode !== document.body) {
            document.body.appendChild(el.overlay);
        }

        // Show Modal
        el.overlay.classList.add('active');
        el.overlay.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modern-notice-modal-active');

        // Focus confirm button for accessibility
        setTimeout(function() {
            if (el.confirmBtn) el.confirmBtn.focus();
        }, 50);
    };

    window.closeModernNoticeModal = function() {
        const el = getElements();
        if (el.overlay) {
            el.overlay.classList.remove('active');
            el.overlay.setAttribute('aria-hidden', 'true');
        }
        document.body.classList.remove('modern-notice-modal-active');
        if (activeCancelCallback) {
            const cb = activeCancelCallback;
            activeCancelCallback = null;
            cb();
        }
        activeConfirmCallback = null;
    };

    // Global Confirm alias
    window.showConfirmNotice = window.showModernConfirmNotice;
    window.confirmNotice     = window.showModernConfirmNotice;

    // Setup Event Listeners on DOM Ready
    function initNoticeModalEvents() {
        const el = getElements();
        if (!el.overlay) return;

        // Move to document.body immediately on init if not already there
        if (el.overlay.parentNode !== document.body) {
            document.body.appendChild(el.overlay);
        }

        // Confirm button click
        el.confirmBtn.addEventListener('click', function() {
            const cb = activeConfirmCallback;
            activeConfirmCallback = null;
            activeCancelCallback  = null;
            el.overlay.classList.remove('active');
            el.overlay.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('modern-notice-modal-active');
            if (typeof cb === 'function') {
                cb();
            }
        });

        // Cancel button click
        el.cancelBtn.addEventListener('click', window.closeModernNoticeModal);

        // Click outside backdrop to cancel
        el.overlay.addEventListener('click', function(e) {
            if (e.target === el.overlay) {
                window.closeModernNoticeModal();
            }
        });

        // ESC key to cancel
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && el.overlay.classList.contains('active')) {
                window.closeModernNoticeModal();
            }
        });
    }

    /**
     * Cleanly extracts confirmation prompt string from an inline attribute string
     * e.g. "return confirm('Delete this postal record?');" -> "Delete this postal record?"
     */
    function extractConfirmText(codeStr) {
        if (!codeStr) return '';
        // Look for confirm(...) with quotes
        const match = codeStr.match(/confirm\s*\(\s*(['"])([\s\S]*?)\1\s*\)/i);
        if (match && match[2]) {
            return match[2].replace(/\\'/g, "'").replace(/\\"/g, '"');
        }
        // Fallback: search between quotes
        const idx = codeStr.indexOf('confirm(');
        if (idx !== -1) {
            const sub = codeStr.substring(idx + 8);
            const quote = sub[0];
            if (quote === "'" || quote === '"') {
                const nextQ = sub.indexOf(quote, 1);
                if (nextQ !== -1) {
                    return sub.substring(1, nextQ).replace(/\\'/g, "'").replace(/\\"/g, '"');
                }
            }
        }
        return '';
    }

    /**
     * Automatic Global Form & Button Interceptor:
     * Intercepts forms and buttons that have inline onsubmit/onclick with confirm(...)
     * and displays the modern notice modal instead of the browser native popup!
     */
    document.addEventListener('DOMContentLoaded', function() {
        initNoticeModalEvents();

        // 1. Intercept Form Submission (Capture Phase)
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (!form || form.tagName !== 'FORM') return;

            if (form.__notice_confirmed) {
                // Already approved by our modern notice modal! Allow standard submission.
                delete form.__notice_confirmed;
                return;
            }

            const onsubmitAttr = form.getAttribute('onsubmit') || '';
            if (/confirm\s*\(/i.test(onsubmitAttr)) {
                e.preventDefault();
                e.stopImmediatePropagation();

                const message = extractConfirmText(onsubmitAttr) || 'Are you sure you want to proceed with this action?';
                const submitter = e.submitter || null;

                window.showModernConfirmNotice(message, function() {
                    form.__notice_confirmed = true;
                    const origOnsubmit = form.getAttribute('onsubmit');
                    form.removeAttribute('onsubmit'); // prevent looping

                    // If submit button has name and value, preserve it
                    let tempInput = null;
                    if (submitter && submitter.name && !form.elements[submitter.name]) {
                        tempInput = document.createElement('input');
                        tempInput.type = 'hidden';
                        tempInput.name = submitter.name;
                        tempInput.value = submitter.value;
                        form.appendChild(tempInput);
                    }

                    if (submitter && typeof form.requestSubmit === 'function') {
                        try {
                            form.requestSubmit(submitter);
                        } catch(err) {
                            form.submit();
                        }
                    } else if (typeof form.requestSubmit === 'function') {
                        try {
                            form.requestSubmit();
                        } catch(err) {
                            form.submit();
                        }
                    } else {
                        form.submit();
                    }

                    setTimeout(function() {
                        if (origOnsubmit) form.setAttribute('onsubmit', origOnsubmit);
                        if (tempInput && tempInput.parentNode) {
                            tempInput.parentNode.removeChild(tempInput);
                        }
                    }, 200);
                });

                return false;
            }
        }, true);

        // 2. Intercept Click Events on buttons/links with onclick="...confirm(...)..." (Capture Phase)
        document.addEventListener('click', function(e) {
            const el = e.target.closest('button, a, input[type="submit"], [onclick*="confirm"]');
            if (!el) return;

            if (el.__notice_confirmed) {
                delete el.__notice_confirmed;
                return;
            }

            const onclickAttr = el.getAttribute('onclick') || '';
            if (/confirm\s*\(/i.test(onclickAttr)) {
                // If it's a submit button inside a form that also has onsubmit, let the form interceptor handle it
                if (el.type === 'submit' && el.form && /confirm\s*\(/i.test(el.form.getAttribute('onsubmit') || '')) {
                    return;
                }

                e.preventDefault();
                e.stopImmediatePropagation();

                const message = extractConfirmText(onclickAttr) || 'Are you sure you want to proceed?';

                window.showModernConfirmNotice(message, function() {
                    el.__notice_confirmed = true;
                    if (el.tagName === 'A' && el.href && !el.href.startsWith('javascript:')) {
                        window.location.href = el.href;
                    } else if (el.type === 'submit' && el.form) {
                        el.form.__notice_confirmed = true;
                        if (typeof el.form.requestSubmit === 'function') {
                            try {
                                el.form.requestSubmit(el);
                            } catch(err) {
                                el.form.submit();
                            }
                        } else {
                            el.form.submit();
                        }
                    } else {
                        el.click();
                    }
                });

                return false;
            }
        }, true);
    });
})();
</script>
