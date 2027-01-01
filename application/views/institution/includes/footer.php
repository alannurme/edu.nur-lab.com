<footer class="inst-footer">
    &copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.
</footer>
<script>
(function() {
    function cascadeSelect(target, classId) {
        if (!target) return;
        var opts = Array.prototype.slice.call(target.options);
        var hasDataClass = opts.some(function(o) { return o.hasAttribute('data-class') && o.getAttribute('data-class') !== ''; });
        if (!hasDataClass) return;

        var selectedStillValid = false;
        var firstVisibleVal = null;

        opts.forEach(function(opt) {
            var dc = opt.getAttribute('data-class');
            if (!dc) {
                // Keep placeholder / "All" option visible
                opt.hidden = false;
                opt.disabled = false;
                opt.style.display = '';
                return;
            }
            var show = (!classId) ? false : (String(dc) === String(classId));
            opt.hidden = !show;
            opt.disabled = !show;
            opt.style.display = show ? '' : 'none';
            if (show) {
                if (firstVisibleVal === null) firstVisibleVal = opt.value;
                if (opt.selected) selectedStillValid = true;
            }
        });

        if (!classId) {
            // If no class chosen, keep empty placeholder selected (never show duplicate A, B or Bangla x7)
            var emptyOpt = opts.find(function(o) { return o.value === ''; });
            if (emptyOpt) {
                target.value = '';
            }
        } else if (!selectedStillValid) {
            var emptyOpt2 = opts.find(function(o) { return o.value === ''; });
            if (emptyOpt2) {
                target.value = '';
            } else if (firstVisibleVal !== null) {
                target.value = firstVisibleVal;
            }
        }
    }

    function applyFormCascade(form) {
        if (!form) return;
        var cls = form.querySelector('select[name="class_id"], select[name="from_class_id"]');
        if (!cls) return;
        var cid = cls.value || '';
        form.querySelectorAll('select[name="section_id"], select[name="subject_id"], select[name="from_section_id"]').forEach(function(sel) {
            cascadeSelect(sel, cid);
        });
    }

    function initAllCascades() {
        document.querySelectorAll('form').forEach(function(form) {
            var cls = form.querySelector('select[name="class_id"], select[name="from_class_id"]');
            if (!cls) return;
            applyFormCascade(form);
            if (!cls.dataset.cascadeBound) {
                cls.dataset.cascadeBound = '1';
                cls.addEventListener('change', function() {
                    applyFormCascade(form);
                });
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAllCascades);
    } else {
        initAllCascades();
    }
    window.reapplyClassCascades = initAllCascades;
})();
</script>
