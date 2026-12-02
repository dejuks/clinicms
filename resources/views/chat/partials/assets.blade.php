<style>
    .chat-list .list-group-item { border-left: 4px solid transparent; }
    .chat-list .list-group-item.unread { border-left-color: #0d6efd; background: #f3f8ff; }
    .chat-list .chat-title { font-weight: 600; }
    .chat-list .chat-preview { color: #6c757d; font-size: 13px; }
    .chat-chip { display: inline-block; background: #e9f2ff; color: #0b5ed7; border-radius: 12px; padding: 2px 10px; margin: 2px; font-size: 12px; }
    .chat-chip .rm { cursor: pointer; margin-left: 6px; color: #dc3545; }
    .patient-picker .pp-results { position: absolute; z-index: 20; background: #fff; border: 1px solid #ddd; width: 100%; max-height: 240px; overflow-y: auto; display: none; }
    .patient-picker .pp-results div { padding: 6px 10px; cursor: pointer; font-size: 13px; }
    .patient-picker .pp-results div:hover { background: #f1f5ff; }
    .chat-box { height: 60vh; overflow-y: auto; background: #f7f9fc; padding: 15px; border-radius: 6px; }
    .chat-row { display: flex; margin-bottom: 10px; }
    .chat-row.mine { justify-content: flex-end; }
    .chat-bubble { max-width: 75%; background: #fff; border-radius: 10px; padding: 8px 12px; box-shadow: 0 1px 2px rgba(0,0,0,.08); }
    .chat-row.mine .chat-bubble { background: #dcf3ff; }
    .chat-author { font-weight: 600; font-size: 13px; margin-bottom: 2px; }
    .chat-text { white-space: normal; word-wrap: break-word; }
    .chat-time { font-size: 11px; color: #8a8f98; text-align: right; margin-top: 4px; }
    .chat-img { max-width: 260px; max-height: 220px; border-radius: 6px; margin-top: 6px; display: block; }
    .chat-file { display: block; margin-top: 6px; font-size: 13px; }
    .chat-ref { background: #f3f0ff; border-left: 3px solid #6f42c1; padding: 5px 8px; border-radius: 4px; font-size: 12px; margin-bottom: 5px; }
    .chat-ref-items { margin-top: 3px; }
    .chat-system { text-align: center; margin: 8px 0; }
    .chat-system span { background: #eef1f5; color: #6c757d; font-size: 12px; padding: 3px 10px; border-radius: 10px; }
    .pt-card { border: 1px solid #e3e6ea; border-radius: 6px; padding: 10px; margin-bottom: 10px; font-size: 13px; }
    .pt-card h6 { margin-bottom: 4px; }
    .pt-card .lbl { color: #6c757d; }
</style>

@push('scripts')
<script>
/* Patient picker: type a name / code / phone, click a result to add it */
function initPatientPickers() {
    document.querySelectorAll('.patient-picker').forEach(function (box) {
        if (box.dataset.ready) return;
        box.dataset.ready = 1;

        var input = box.querySelector('.pp-input');
        var results = box.querySelector('.pp-results');
        var chips = box.querySelector('.pp-chips');
        var name = box.dataset.name || 'patients[]';
        var timer = null;

        function add(id, label) {
            if (chips.querySelector('input[value="' + id + '"]')) return;
            var chip = document.createElement('span');
            chip.className = 'chat-chip';
            chip.textContent = label;
            var rm = document.createElement('span');
            rm.className = 'rm';
            rm.innerHTML = '&times;';
            rm.onclick = function () { chip.remove(); };
            var hidden = document.createElement('input');
            hidden.type = 'hidden'; hidden.name = name; hidden.value = id;
            chip.appendChild(rm); chip.appendChild(hidden);
            chips.appendChild(chip);
        }

        chips.querySelectorAll('.chat-chip .rm').forEach(function (rm) {
            rm.onclick = function () { rm.parentNode.remove(); };
        });

        input.addEventListener('input', function () {
            clearTimeout(timer);
            var q = input.value.trim();
            if (q.length < 2) { results.style.display = 'none'; return; }
            timer = setTimeout(function () {
                fetch('{{ route('chat.patients.search') }}?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (list) {
                        results.innerHTML = '';
                        if (!list.length) {
                            results.innerHTML = '<div class="text-muted">No patient found</div>';
                        }
                        list.forEach(function (p) {
                            var row = document.createElement('div');
                            row.textContent = p.label;
                            row.onclick = function () { add(p.id, p.label); input.value = ''; results.style.display = 'none'; };
                            results.appendChild(row);
                        });
                        results.style.display = 'block';
                    });
            }, 300);
        });

        document.addEventListener('click', function (e) {
            if (!box.contains(e.target)) results.style.display = 'none';
        });
    });
}
document.addEventListener('DOMContentLoaded', initPatientPickers);
</script>
@endpush
