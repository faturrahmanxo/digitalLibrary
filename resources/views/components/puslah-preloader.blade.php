<!-- Puslah Welcome & Reload Preloader (Durasi 2 Detik saat Masuk Web / Reload) -->
<style>
    @keyframes puslah-bar-fill {
        0% { width: 0%; }
        20% { width: 28%; }
        65% { width: 76%; }
        100% { width: 100%; }
    }

    @keyframes puslah-dot-blink {
        0%, 20% { opacity: 0.15; }
        50% { opacity: 1; }
        100% { opacity: 0.15; }
    }

    @keyframes puslah-text-breathe {
        0%, 100% { opacity: 0.55; }
        50% { opacity: 1; }
    }

    .puslah-progress-run {
        animation: puslah-bar-fill 2s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .puslah-dot-1 { animation: puslah-dot-blink 1.2s infinite 0s; }
    .puslah-dot-2 { animation: puslah-dot-blink 1.2s infinite 0.25s; }
    .puslah-dot-3 { animation: puslah-dot-blink 1.2s infinite 0.5s; }

    .puslah-subtitle-blink {
        animation: puslah-text-breathe 1.6s ease-in-out infinite;
    }
</style>

<div id="puslah-app-preloader" class="fixed inset-0 z-[99999] flex flex-col items-center justify-center bg-canvas/98 backdrop-blur-md transition-opacity duration-500 opacity-0 pointer-events-none select-none">
    <div class="flex flex-col items-center gap-4 text-center p-6 max-w-sm">
        <img src="{{ asset('images/logo-Litera.png') }}" alt="Puslah" class="h-12 sm:h-14 w-auto object-contain dark:brightness-0 dark:invert">

        <div>
            <p class="font-serif text-lg font-bold text-ink tracking-tight inline-flex items-baseline">
                <span>Memuat Puslah</span><span class="puslah-dot-1">.</span><span class="puslah-dot-2">.</span><span class="puslah-dot-3">.</span>
            </p>
            <p class="puslah-subtitle-blink text-[11px] text-text-muted mt-1 font-mono tracking-wider">Menyiapkan Ruang Literasi Digital</p>
        </div>

        <!-- 2s Animated Progress Bar -->
        <div class="w-48 h-1.5 rounded-full bg-surface-soft overflow-hidden border border-line/50 mt-1">
            <div id="puslah-preloader-progress" class="h-full bg-brand-600 dark:bg-brand-400 rounded-full" style="width: 0%;"></div>
        </div>
    </div>
</div>

<script>
    (function() {
        const preloader = document.getElementById('puslah-app-preloader');
        const progressBar = document.getElementById('puslah-preloader-progress');
        if (!preloader) return;

        const navEntry = window.performance?.getEntriesByType?.('navigation')?.[0];
        const isReload = navEntry ? (navEntry.type === 'reload') : (window.performance?.navigation?.type === 1);
        const hasEntered = sessionStorage.getItem('puslah_entered');

        // Hanya aktif saat pertama kali masuk web ATAU saat di-reload (durasi 2 detik)
        if (!hasEntered || isReload) {
            sessionStorage.setItem('puslah_entered', 'true');
            preloader.classList.remove('pointer-events-none', 'opacity-0');
            preloader.classList.add('opacity-100');

            // Jalankan animasi progress bar dari 0% -> 100% selama 2 detik
            if (progressBar) {
                progressBar.classList.remove('puslah-progress-run');
                void progressBar.offsetWidth;
                progressBar.classList.add('puslah-progress-run');
            }

            // Tahan selama 2 detik (2000ms), lalu fade out halus
            setTimeout(() => {
                preloader.classList.remove('opacity-100');
                preloader.classList.add('opacity-0');
                setTimeout(() => {
                    preloader.classList.add('pointer-events-none');
                }, 500);
            }, 2000);
        }
    })();
</script>
