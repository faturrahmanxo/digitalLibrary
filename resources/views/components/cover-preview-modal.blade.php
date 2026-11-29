<!-- Reusable Cover Image Preview Modal / Lightbox -->
<div
    id="cover-lightbox-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="cover-lightbox-title"
    class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-5 bg-black/85 backdrop-blur-md animate-fade-in-up"
>
    <div
        id="cover-lightbox-container"
        class="relative max-w-4xl max-h-[92vh] w-full flex flex-col items-center justify-center rounded-2xl bg-surface/95 border border-line shadow-2xl p-4 sm:p-6 overflow-hidden"
    >
        <!-- Modal Header -->
        <div class="w-full flex items-center justify-between pb-3 border-b border-line mb-3">
            <div class="min-w-0 pr-4">
                <h3 id="cover-lightbox-title" class="text-sm sm:text-base font-bold text-ink truncate font-serif">
                    Pratinjau Sampul Buku
                </h3>
                <p id="cover-lightbox-meta" class="text-[11px] text-text-muted mt-0.5">
                    Memeriksa kualitas resolusi dan detail sampul.
                </p>
            </div>
            <button
                type="button"
                id="btn-close-cover-lightbox"
                aria-label="Tutup pratinjau sampul"
                class="p-2 rounded-xl text-text-muted hover:text-ink hover:bg-surface-soft transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-focus"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Image Presentation Area (contain, no cropping) -->
        <div class="relative w-full flex-1 flex items-center justify-center min-h-[300px] max-h-[75vh] overflow-hidden rounded-xl bg-black/5 dark:bg-black/30 p-2">
            <img
                id="cover-lightbox-img"
                src=""
                alt="Sampul Resolusi Penuh"
                class="max-w-full max-h-[70vh] w-auto h-auto object-contain rounded-lg shadow-lg"
            >
            <div id="cover-lightbox-loading" class="absolute inset-0 flex items-center justify-center bg-surface/60">
                <span class="text-xs text-text-muted font-medium">Memuat gambar resolusi penuh...</span>
            </div>
        </div>

        <!-- Modal Footer / Dimension Info -->
        <div class="w-full flex items-center justify-between pt-3 border-t border-line mt-3 text-xs text-text-muted">
            <span id="cover-lightbox-dimensions" class="font-mono text-[11px]">Dimensi: - x - px</span>
            <span class="text-[11px]">Tekan <kbd class="px-1.5 py-0.5 rounded bg-surface-soft border border-line font-mono text-[10px]">Esc</kbd> untuk keluar</span>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('cover-lightbox-modal');
        const img = document.getElementById('cover-lightbox-img');
        const title = document.getElementById('cover-lightbox-title');
        const meta = document.getElementById('cover-lightbox-meta');
        const dimensions = document.getElementById('cover-lightbox-dimensions');
        const loading = document.getElementById('cover-lightbox-loading');
        const closeBtn = document.getElementById('btn-close-cover-lightbox');

        function openCoverLightbox(src, bookTitle, authorYear) {
            if (!modal || !img || !src) return;

            if (loading) loading.classList.remove('hidden');
            img.classList.add('opacity-0');
            img.src = src;

            if (title) title.textContent = bookTitle || 'Pratinjau Sampul Buku';
            if (meta) meta.textContent = authorYear ? `Karya ${authorYear}` : 'Resolusi penuh tanpa crop.';

            img.onload = function () {
                if (loading) loading.classList.add('hidden');
                img.classList.remove('opacity-0');
                if (dimensions) {
                    const w = img.naturalWidth;
                    const h = img.naturalHeight;
                    let qualityNotice = '';
                    if (w < 400 || h < 600) {
                        qualityNotice = ' (Resolusi rendah)';
                    } else if (w >= 1000) {
                        qualityNotice = ' (Kualitas HD tajam)';
                    }
                    dimensions.textContent = `Resolusi Asli: ${w} × ${h} px${qualityNotice}`;
                }
            };

            img.onerror = function () {
                if (loading) loading.classList.add('hidden');
                if (dimensions) dimensions.textContent = 'Gagal memuat berkas gambar asli.';
            };

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            if (closeBtn) closeBtn.focus();
        }

        function closeCoverLightbox() {
            if (!modal || modal.classList.contains('hidden')) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
            if (img) img.src = '';
        }

        if (closeBtn) closeBtn.addEventListener('click', closeCoverLightbox);

        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeCoverLightbox();
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closeCoverLightbox();
            }
        });

        // Delegate click for any element with data-cover-preview
        document.addEventListener('click', function (e) {
            const trigger = e.target.closest('[data-cover-preview]');
            if (trigger) {
                e.preventDefault();
                e.stopPropagation();
                const src = trigger.getAttribute('data-cover-preview');
                const t = trigger.getAttribute('data-book-title') || '';
                const a = trigger.getAttribute('data-book-author') || '';
                openCoverLightbox(src, t, a);
            }
        });

        window.openCoverLightbox = openCoverLightbox;
        window.closeCoverLightbox = closeCoverLightbox;
    })();
</script>
@endpush
@endonce
