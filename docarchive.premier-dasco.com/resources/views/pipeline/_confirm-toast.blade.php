@if($showConfirmModal)
    <div class="ppl-modal-backdrop" wire:click="cancelConfirm"></div>
    <div class="ppl-confirm-modal">
        <div class="ppl-confirm-icon-wrap {{ $confirmType === 'delete' ? 'ppl-icon-danger' : 'ppl-icon-warning' }}">
            @if($confirmType === 'delete')
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="32" height="32"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path><path d="M10 11v6M14 11v6"></path><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path></svg>
            @else
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="32" height="32"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
            @endif
        </div>
        <div class="ppl-confirm-title">{{ $confirmType === 'delete' ? 'Delete Pipeline?' : 'Edit Pipeline?' }}</div>
        <div class="ppl-confirm-subtitle">
            @if($confirmType === 'delete')
                Pipeline <strong>"{{ $confirmPipelineName }}"</strong> will be permanently deleted and cannot be recovered.
            @else
                You are about to edit pipeline <strong>"{{ $confirmPipelineName }}"</strong>. Do you want to continue?
            @endif
        </div>
        <div class="ppl-confirm-actions">
            <button wire:click="cancelConfirm" class="ppl-btn-cancel">Cancel</button>
            <button wire:click="confirmAction" class="ppl-btn-confirm {{ $confirmType === 'delete' ? 'ppl-btn-red' : 'ppl-btn-golden' }}">
                <span wire:loading wire:target="confirmAction" class="spinner-border spinner-border-sm me-1"></span>
                {{ $confirmType === 'delete' ? 'Yes, Delete!' : 'Yes, Edit!' }}
            </button>
        </div>
    </div>
@endif

@if($showToast)
    <div class="ppl-toast ppl-toast-{{ $toastType }}" id="pplToast">
        <div class="ppl-toast-icon">
            @if($toastType === 'success')
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="22" height="22"><circle cx="12" cy="12" r="10"></circle><polyline points="9 12 11 14 15 10"></polyline></svg>
            @else
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="22" height="22"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
            @endif
        </div>
        <div class="ppl-toast-body">
            <div class="ppl-toast-title">{{ $toastType === 'success' ? 'Success!' : 'Error!' }}</div>
            <div class="ppl-toast-msg">{{ $toastMessage }}</div>
        </div>
        <button class="ppl-toast-close" wire:click="dismissToast">✕</button>
        <div class="ppl-toast-timer" id="pplToastTimer"></div>
    </div>
    <script>
        (function() {
            const toast = document.getElementById('pplToast');
            const timer = document.getElementById('pplToastTimer');
            if (!toast || !timer) return;
            const duration = 4000;
            let start = null;
            function step(ts) {
                if (!start) start = ts;
                const elapsed = ts - start;
                const remaining = Math.max(0, 1 - elapsed / duration);
                timer.style.width = (remaining * 100) + '%';
                if (elapsed < duration) { requestAnimationFrame(step); }
                else { toast.classList.add('ppl-toast-hide'); setTimeout(() => toast && toast.remove(), 400); }
            }
            requestAnimationFrame(step);
        })();
    </script>
@endif

<style>
.ppl-modal-backdrop { position:fixed;inset:0;background:rgba(0,0,0,.45);backdrop-filter:blur(3px);z-index:1080; }
.ppl-confirm-modal { position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;border-radius:20px;padding:36px 32px 28px;width:min(420px,92vw);z-index:1090;box-shadow:0 25px 60px rgba(0,0,0,.2);text-align:center;animation:pplModalIn .22s cubic-bezier(.34,1.56,.64,1); }
@keyframes pplModalIn { from{opacity:0;transform:translate(-50%,-54%) scale(.92)} to{opacity:1;transform:translate(-50%,-50%) scale(1)} }
.ppl-confirm-icon-wrap { width:72px;height:72px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 18px; }
.ppl-icon-danger  { background:#fff1f0;color:#dc3545;border:2px solid #ffc9c9; }
.ppl-icon-warning { background:#fffbe6;color:#b8860b;border:2px solid #ffe58f; }
.ppl-confirm-title { font-size:20px;font-weight:700;color:#1a1a1a;margin-bottom:8px; }
.ppl-confirm-subtitle { font-size:13px;color:#666;line-height:1.6;margin-bottom:28px; }
.ppl-confirm-actions { display:flex;gap:12px;justify-content:center; }
.ppl-btn-cancel { padding:10px 28px;border:1.5px solid #dee2e6;border-radius:50px;background:#fff;color:#555;font-size:14px;font-weight:600;cursor:pointer;transition:all .2s; }
.ppl-btn-cancel:hover { background:#f8f9fa;border-color:#adb5bd; }
.ppl-btn-confirm { padding:10px 28px;border:none;border-radius:50px;font-size:14px;font-weight:600;cursor:pointer;transition:all .2s;color:#fff;display:flex;align-items:center;gap:6px; }
.ppl-btn-red { background:#dc3545; } .ppl-btn-red:hover { background:#b02a37; }
.ppl-btn-golden { background:#b8860b; } .ppl-btn-golden:hover { background:#9a7209; }
.ppl-toast { position:fixed;bottom:28px;right:28px;min-width:300px;max-width:380px;background:#fff;border-radius:14px;box-shadow:0 8px 32px rgba(0,0,0,.15);display:flex;align-items:center;gap:12px;padding:14px 16px 20px;z-index:2000;overflow:hidden;animation:pplToastIn .3s cubic-bezier(.34,1.56,.64,1); }
@keyframes pplToastIn { from{opacity:0;transform:translateY(20px) scale(.95)} to{opacity:1;transform:translateY(0) scale(1)} }
.ppl-toast-hide { animation:pplToastOut .4s ease forwards; }
@keyframes pplToastOut { to{opacity:0;transform:translateY(16px) scale(.95)} }
.ppl-toast-success { border-left:4px solid #198754; }
.ppl-toast-error   { border-left:4px solid #dc3545; }
.ppl-toast-success .ppl-toast-icon { color:#198754; }
.ppl-toast-error   .ppl-toast-icon { color:#dc3545; }
.ppl-toast-body { flex:1; }
.ppl-toast-title { font-size:13px;font-weight:700;color:#1a1a1a;margin-bottom:2px; }
.ppl-toast-msg { font-size:12px;color:#555;line-height:1.4; }
.ppl-toast-close { align-self:flex-start;background:none;border:none;color:#aaa;font-size:14px;cursor:pointer;padding:0;line-height:1; }
.ppl-toast-timer { position:absolute;bottom:0;left:0;height:3px;width:100%;border-radius:0 0 14px 14px;transition:width .1s linear; }
.ppl-toast-success .ppl-toast-timer { background:#198754; }
.ppl-toast-error   .ppl-toast-timer { background:#dc3545; }
</style>
