<!-- Modal Preview Flayer Penuh -->
<div id="flayerModal" class="flayer-modal" hidden>
    <div class="flayer-modal-box">
        <div class="flayer-modal-head">
            <strong id="flayerModalTitle">Preview Flayer Lowongan</strong>
            <button type="button" id="flayerModalClose" class="neu-btn sm">✕ Tutup</button>
        </div>
        <div class="flayer-modal-body">
            <img id="flayerModalImg" src="" alt="Flayer Lowongan">
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('click', function(e) {
    const btn = e.target.closest('[data-flayer]');
    const modal = document.getElementById('flayerModal');
    if (btn && modal) {
        document.getElementById('flayerModalImg').src = btn.getAttribute('data-flayer');
        document.getElementById('flayerModalTitle').textContent = btn.getAttribute('data-title') || 'Flayer Lowongan';
        modal.hidden = false;
    } else if (modal && (e.target.id === 'flayerModal' || e.target.id === 'flayerModalClose')) {
        modal.hidden = true;
        document.getElementById('flayerModalImg').src = '';
    }
});
</script>
@endpush