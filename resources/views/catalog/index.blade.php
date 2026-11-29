<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @if ($collectionType === 'physical')
            Katalog Buku Fisik
        @elseif (in_array($collectionType, ['ebook', 'e-book'], true))
            Katalog E-Book
        @else
            Katalog Pustaka &amp; Koleksi Riset
        @endif
    </title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png?v=4') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico?v=4') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png?v=4') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes orbitClockwise {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes orbitCounterClockwise {
            from { transform: rotate(0deg); }
            to { transform: rotate(-360deg); }
        }
        @keyframes planetPulse {
            0%, 100% { transform: scale(1); filter: drop-shadow(0 0 20px rgba(0, 90, 157, 0.35)); }
            50% { transform: scale(1.04); filter: drop-shadow(0 0 35px rgba(2, 132, 199, 0.6)); }
        }
        .animate-orbit-slow {
            animation: orbitClockwise 36s linear infinite;
        }
        .animate-counter-slow {
            animation: orbitCounterClockwise 36s linear infinite;
        }
        .animate-orbit-slower-rev {
            animation: orbitCounterClockwise 52s linear infinite;
        }
        .animate-counter-slower-rev {
            animation: orbitClockwise 52s linear infinite;
        }
        .animate-planet-pulse {
            animation: planetPulse 5s ease-in-out infinite;
        }
        @keyframes progressSlide {
            0% { transform: translateX(-100%); }
            50% { transform: translateX(20%); }
            100% { transform: translateX(100%); }
        }
        .animate-progress-slide {
            animation: progressSlide 1.3s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }
    </style>
</head>
<body class="min-h-full bg-canvas text-ink antialiased flex flex-col font-sans">

    <!-- Literary Preloader Screen -->
    <div id="catalog-preloader" class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-canvas transition-opacity duration-500 ease-out pointer-events-auto">
        <script>
            if (sessionStorage.getItem('puslah_intro_visited')) {
                var p = document.getElementById('catalog-preloader');
                if (p) p.style.display = 'none';
            }
        </script>
        <div class="relative flex flex-col items-center">
            <div class="relative w-20 h-20 mb-4 flex items-center justify-center">
                <div class="absolute inset-0 rounded-2xl bg-brand-500/10 dark:bg-brand-400/10 animate-ping"></div>
                <img src="{{ asset('images/favicon.png') }}" alt="Puslah" class="w-16 h-16 object-contain relative z-10 transition-transform duration-300">
            </div>
            <h2 class="font-serif text-2xl font-bold tracking-wider text-ink mb-1.5">Puslah</h2>
            <p class="text-xs tracking-widest uppercase text-ink-muted mb-4 font-mono">Memuat Katalog...</p>
            <div class="w-36 h-1 bg-surface-soft border border-line rounded-full overflow-hidden relative">
                <div class="absolute inset-y-0 w-2/3 bg-gradient-to-r from-brand-600 via-brand-400 to-brand-600 dark:from-brand-500 dark:via-emerald-300 dark:to-brand-500 rounded-full animate-progress-slide"></div>
            </div>
        </div>
    </div>

    <!-- Public Multi-Genre Litera Navigation Bar -->
    <x-navbar-public />

    @php
        $isPhysicalPage = ($collectionType === 'physical');
        $isEbookPage = in_array($collectionType, ['ebook', 'e-book'], true);

        if ($isPhysicalPage) {
            $heroEyebrow = 'Koleksi Fisik Perpustakaan';
            $heroTitle = 'Katalog Buku Fisik';
            $heroHighlight = 'Tersedia di Rak Puslah.';
            $heroDescription = 'Koleksi buku fisik terlengkap yang tersedia di rak perpustakaan dan siap dipinjam secara langsung oleh sivitas akademika.';
        } elseif ($isEbookPage) {
            $heroEyebrow = 'Pustaka Digital Puslah';
            $heroTitle = 'Katalog E-Book';
            $heroHighlight = 'Akses Digital & Kapan Saja.';
            $heroDescription = 'Koleksi buku digital, karya ilmiah, dan novel yang dapat dibaca secara daring maupun diunduh langsung untuk riset perkuliahan.';
        } else {
            $heroEyebrow = 'Eksplorasi Literatur Puslah';
            $heroTitle = 'Katalog Koleksi Pustaka';
            $heroHighlight = 'Koleksi Riset Akademik.';
            $heroDescription = 'Akses terkurasi menuju ribuan buku fisik perkuliahan dan koleksi digital perpustakaan Puslah.';
        }

        $activeFilterCount = (int)($categoryId !== null && $categoryId !== '') + (int)(isset($shelfId) && $shelfId !== null && $shelfId !== '') + (int)($author !== '') + (int)($isbn !== '') + (int)($publisher !== '') + (int)($year !== null && $year !== '') + (int)($availability !== '');
        $hasActiveFilters = ($search || $categoryId || (isset($shelfId) && $shelfId) || $author || $isbn || $publisher || $year || $availability);
    @endphp

    <!-- Reusable Hero Component (Identical Layout & Animation, Contextual Text) -->
    <x-catalog-hero
        :eyebrow="$heroEyebrow"
        :title="$heroTitle"
        :highlight="$heroHighlight"
        :description="$heroDescription"
        :search="$search"
        :collection-type="$collectionType"
        :total-books="$books->total()"
        :active-filter-count="$activeFilterCount"
        :has-active-filters="$hasActiveFilters"
    />

    <!-- ======================================================== -->
    <!-- MAIN CATALOG BOOK GRID (Unified Consistent Card Style)   -->
    <!-- ======================================================== -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div id="catalog-results-container">
            @if ($books->isEmpty())
                <div class="p-16 text-center rounded-3xl border border-line bg-surface max-w-lg mx-auto shadow-xs">
                    <div class="w-14 h-14 rounded-2xl bg-surface-soft text-text-muted flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-ink font-serif">Tidak Ada Koleksi yang Cocok</h3>
                    <p class="text-xs text-text-muted mt-1.5 max-w-sm mx-auto font-sans leading-relaxed">
                        Koleksi yang Anda cari belum ditemukan. Silakan periksa kembali filter pencarian atau kata kunci Anda.
                    </p>
                </div>
            @else
                <!-- Unified 5-Column Responsive Card Grid (Identical Style as Beranda) -->
                <div id="catalog-books-grid" class="grid grid-cols-2 gap-x-4 gap-y-7 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 sm:gap-x-5 mb-12">
                    @foreach ($books as $book)
                        <div class="catalog-book-item flex" data-search-text="{{ mb_strtolower($book->title . ' ' . $book->author . ' ' . ($book->category?->name ?? '') . ' ' . ($book->isbn ?? '') . ' ' . ($book->publisher?->name ?? $book->publisher ?? '')) }}">
                            <x-book-card :book="$book" />
                        </div>
                    @endforeach
                </div>

                <!-- Pagination Links -->
                <div id="catalog-pagination" class="mt-8 flex justify-center">
                    {{ $books->links() }}
                </div>
            @endif
        </div>
    </main>

    <!-- ======================================================== -->
    <!-- STREAMLINED CONTEXTUAL FILTER MODAL                      -->
    <!-- ======================================================== -->
    <div id="filter-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <!-- Backdrop -->
        <div id="filter-modal-backdrop" class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs transition-opacity"></div>
        
        <!-- Modal Content Card -->
        <div class="relative w-full max-w-lg rounded-3xl bg-surface border border-line p-6 sm:p-7 shadow-2xl z-10 animate-fade-in-up">
            
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-4 border-b border-line mb-5">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-brand-500/10 dark:bg-brand-400/15 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                    </div>
                    <h2 class="text-base font-bold text-ink">
                        @if ($isPhysicalPage)
                            Filter Buku Fisik
                        @elseif ($isEbookPage)
                            Filter E-Book
                        @else
                            Filter Koleksi Pustaka
                        @endif
                    </h2>
                </div>
                <button
                    type="button"
                    id="btn-close-filter-modal"
                    class="p-2 rounded-xl text-text-muted hover:text-ink hover:bg-surface-soft transition-colors cursor-pointer"
                    aria-label="Tutup filter"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Filter Form -->
            <form method="GET" action="{{ route('catalog.index') }}" class="space-y-4">
                <!-- Keep Current Search Term -->
                @if ($search)<input type="hidden" name="q" value="{{ $search }}">@endif

                @if ($isPhysicalPage)
                    {{-- 1. BUKU FISIK CONTEXTUAL FILTERS --}}
                    <input type="hidden" name="collection_type" value="physical">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Kategori -->
                        <div>
                            <label class="block text-xs font-semibold text-text-muted mb-1.5">Klasifikasi Kategori</label>
                            <x-filter-dropdown
                                name="category_id"
                                :options="$categories"
                                :selected="$categoryId"
                                placeholder="Semua Kategori"
                            />
                        </div>

                        <!-- Lokasi Rak Buku -->
                        <div>
                            <label class="block text-xs font-semibold text-text-muted mb-1.5">Lokasi Rak Buku</label>
                            <x-filter-dropdown
                                name="shelf_id"
                                :options="collect($shelves ?? [])->map(fn($sh) => ['id' => $sh->id, 'label' => $sh->name . ' (' . $sh->code . ')'])"
                                :selected="$shelfId"
                                placeholder="Semua Rak"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Penerbit -->
                        <div>
                            <label class="block text-xs font-semibold text-text-muted mb-1.5">Penerbit</label>
                            <input
                                type="text"
                                name="publisher"
                                value="{{ $publisher }}"
                                placeholder="Nama penerbit..."
                                class="w-full min-h-11 px-3.5 py-2.5 rounded-control border border-line bg-surface text-ink text-xs sm:text-sm placeholder:text-text-muted/60 focus:outline-none focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400"
                            >
                        </div>

                        <!-- Ketersediaan Stok -->
                        <div>
                            <label class="block text-xs font-semibold text-text-muted mb-1.5">Status Ketersediaan</label>
                            <x-filter-dropdown
                                name="availability"
                                :options="[
                                    'available' => 'Tersedia untuk Dipinjam',
                                    'empty' => 'Sedang Dipinjam'
                                ]"
                                :selected="$availability"
                                placeholder="Semua Status"
                            />
                        </div>
                    </div>

                @elseif ($isEbookPage)
                    {{-- 2. E-BOOK CONTEXTUAL FILTERS --}}
                    <input type="hidden" name="collection_type" value="ebook">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Kategori -->
                        <div>
                            <label class="block text-xs font-semibold text-text-muted mb-1.5">Klasifikasi Kategori</label>
                            <x-filter-dropdown
                                name="category_id"
                                :options="$categories"
                                :selected="$categoryId"
                                placeholder="Semua Kategori"
                            />
                        </div>

                        <!-- Tahun Terbit -->
                        <div>
                            <label class="block text-xs font-semibold text-text-muted mb-1.5">Tahun Terbit</label>
                            <x-filter-dropdown
                                name="year"
                                :options="$years"
                                :selected="$year"
                                placeholder="Semua Tahun"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Penulis / Pengarang -->
                        <div>
                            <label class="block text-xs font-semibold text-text-muted mb-1.5">Penulis / Pengarang</label>
                            <input
                                type="text"
                                name="author"
                                value="{{ $author }}"
                                placeholder="Nama penulis..."
                                class="w-full min-h-11 px-3.5 py-2.5 rounded-control border border-line bg-surface text-ink text-xs sm:text-sm placeholder:text-text-muted/60 focus:outline-none focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400"
                            >
                        </div>

                        <!-- Penerbit -->
                        <div>
                            <label class="block text-xs font-semibold text-text-muted mb-1.5">Penerbit</label>
                            <input
                                type="text"
                                name="publisher"
                                value="{{ $publisher }}"
                                placeholder="Nama penerbit..."
                                class="w-full min-h-11 px-3.5 py-2.5 rounded-control border border-line bg-surface text-ink text-xs sm:text-sm placeholder:text-text-muted/60 focus:outline-none focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400"
                            >
                        </div>
                    </div>

                @else
                    {{-- 3. GENERAL / COMBINED CATALOG FILTERS --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-text-muted mb-1.5">Format Koleksi</label>
                            <x-filter-dropdown
                                name="collection_type"
                                :options="[
                                    'physical' => 'Buku Fisik',
                                    'ebook' => 'E-book'
                                ]"
                                :selected="$collectionType"
                                placeholder="Semua Format (Fisik & E-book)"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-text-muted mb-1.5">Klasifikasi Kategori</label>
                            <x-filter-dropdown
                                name="category_id"
                                :options="$categories"
                                :selected="$categoryId"
                                placeholder="Semua Kategori"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-text-muted mb-1.5">Pengarang / Penerbit</label>
                            <input
                                type="text"
                                name="author"
                                value="{{ $author }}"
                                placeholder="Nama pengarang..."
                                class="w-full min-h-11 px-3.5 py-2.5 rounded-control border border-line bg-surface text-ink text-xs sm:text-sm placeholder:text-text-muted/60 focus:outline-none focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-text-muted mb-1.5">Tahun Terbit</label>
                            <x-filter-dropdown
                                name="year"
                                :options="$years"
                                :selected="$year"
                                placeholder="Semua Tahun"
                            />
                        </div>
                    </div>
                @endif

                <!-- Common Field: Urutan / Sort -->
                <div>
                    <label class="block text-xs font-semibold text-text-muted mb-1.5">Urutan Tampilan</label>
                    <x-filter-dropdown
                        name="sort"
                        :options="[
                            'newest' => 'Terbaru Masuk',
                            'popular' => 'Stok Terbanyak',
                            'title_asc' => 'Judul A – Z',
                            'title_desc' => 'Judul Z – A',
                            'year_desc' => 'Tahun Terbit (Terbaru)'
                        ]"
                        :selected="$sort ?: 'newest'"
                        placeholder=""
                    />
                </div>

                <!-- Modal Actions (No Reset Filter or Batal buttons) -->
                <div class="flex items-center justify-end pt-5 border-t border-line mt-5">
                    <button
                        type="submit"
                        class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition-all shadow-xs cursor-pointer"
                    >
                        Terapkan Filter
                    </button>
                </div>
            </form>

        </div>
    </div>

    <x-footer-public />

    <script>
        // Filter Modal Controls
        const filterModal = document.getElementById('filter-modal');
        const filterBackdrop = document.getElementById('filter-modal-backdrop');
        const openFilterBtn = document.getElementById('btn-open-filter-modal');
        const closeFilterBtn = document.getElementById('btn-close-filter-modal');

        function openFilterModal() {
            if (filterModal) {
                filterModal.classList.remove('hidden');
                filterModal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeFilterModal() {
            if (filterModal) {
                filterModal.classList.add('hidden');
                filterModal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        }

        if (openFilterBtn) {
            openFilterBtn.addEventListener('click', openFilterModal);
        }

        if (closeFilterBtn) {
            closeFilterBtn.addEventListener('click', closeFilterModal);
        }

        if (filterBackdrop) {
            filterBackdrop.addEventListener('click', closeFilterModal);
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && filterModal && !filterModal.classList.contains('hidden')) {
                closeFilterModal();
            }
        });

        // Case-Insensitive Live Search
        document.addEventListener('DOMContentLoaded', function () {
            const liveSearchInput = document.getElementById('catalog-live-search-input');
            const searchForm = document.getElementById('catalog-search-form');
            const resultsContainer = document.getElementById('catalog-results-container');
            const totalCountEl = document.getElementById('catalog-total-count');
            let searchTimeout = null;
            let activeAbortController = null;

            if (liveSearchInput && resultsContainer) {
                liveSearchInput.addEventListener('input', function () {
                    const query = (this.value || '').trim().toLowerCase();

                    // 1. Instant client-side case-insensitive filter on current DOM cards
                    const items = resultsContainer.querySelectorAll('.catalog-book-item');
                    if (items.length > 0) {
                        let visibleCount = 0;
                        items.forEach(item => {
                            const text = (item.getAttribute('data-search-text') || item.textContent || '').toLowerCase();
                            if (!query || text.includes(query)) {
                                item.classList.remove('hidden');
                                visibleCount++;
                            } else {
                                item.classList.add('hidden');
                            }
                        });
                        if (totalCountEl) {
                            totalCountEl.textContent = visibleCount.toLocaleString('id-ID');
                        }
                    }

                    // 2. Debounced AJAX server-side live search (case-insensitive)
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        if (!searchForm) return;
                        if (activeAbortController) {
                            activeAbortController.abort();
                        }
                        activeAbortController = new AbortController();

                        const formData = new FormData(searchForm);
                        const params = new URLSearchParams(formData);
                        const url = `${searchForm.action}?${params.toString()}`;

                        window.history.replaceState({}, '', url);

                        fetch(url, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            signal: activeAbortController.signal
                        })
                        .then(res => res.text())
                        .then(html => {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            const newResults = doc.getElementById('catalog-results-container');
                            const newTotal = doc.getElementById('catalog-total-count');
                            if (newResults) {
                                resultsContainer.innerHTML = newResults.innerHTML;
                            }
                            if (newTotal && totalCountEl) {
                                totalCountEl.textContent = newTotal.textContent;
                            }
                        })
                        .catch(err => {
                            if (err.name !== 'AbortError') console.error(err);
                        });
                    }, 300);
                });
            }
        });
        // Dismiss Catalog Preloader with Prolonged Smooth Branding Experience (First Session Visit Only)
        (function() {
            const preloader = document.getElementById('catalog-preloader');
            if (preloader) {
                if (sessionStorage.getItem('puslah_intro_visited')) {
                    if (preloader.parentNode) preloader.parentNode.removeChild(preloader);
                    return;
                }
                sessionStorage.setItem('puslah_intro_visited', 'true');

                const startTime = Date.now();
                const minDisplayTime = 1800; // 1.8 seconds minimum display duration

                const hidePreloader = () => {
                    const elapsed = Date.now() - startTime;
                    const delay = Math.max(0, minDisplayTime - elapsed);
                    setTimeout(() => {
                        preloader.classList.add('opacity-0', 'pointer-events-none');
                        setTimeout(() => {
                            if (preloader.parentNode) preloader.parentNode.removeChild(preloader);
                        }, 550);
                    }, delay);
                };

                if (document.readyState === 'complete') {
                    hidePreloader();
                } else {
                    window.addEventListener('load', hidePreloader, { once: true });
                    setTimeout(hidePreloader, 4000);
                }
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
