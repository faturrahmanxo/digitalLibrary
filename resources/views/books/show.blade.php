<x-layouts.app :title="$book->title">
    <x-slot:breadcrumbs>
        <a href="{{ route('dashboard') }}" class="hover:text-ink">{{ auth()->user()?->isAnggota() ? 'Beranda' : 'Dashboard' }}</a>
        <span class="mx-1.5">/</span>
        <a href="{{ route('books.index') }}" class="hover:text-ink">{{ auth()->user()?->isAnggota() ? 'Katalog Koleksi' : 'Buku' }}</a>
        <span class="mx-1.5">/</span>
        <span class="font-medium text-ink">Detail Buku</span>
    </x-slot:breadcrumbs>

    @php
        $isPhysical = $book->collection_type === 'physical' || (method_exists($book, 'isPhysical') && $book->isPhysical());
        $isNovel = $book->collection_type === 'novel';
        $synopsis = $isNovel ? ($book->synopsis ?: $book->description) : ($book->description ?: $book->synopsis);
        $hasDownload = $book->hasDownload();
        $downloadLink = $book->getDownloadLink();
        $publisherLabel = is_object($book->publisher) ? $book->publisher->name : ($book->publisher ?: '-');
        $shelfLabel = $isPhysical
            ? ($book->shelf ? $book->shelf->name . ' (' . $book->shelf->code . ')' : 'Ruang Baca')
            : 'Pustaka Digital';
        $totalStockCount = $isPhysical
            ? (int) ($book->total_copies ?? $book->stock_total ?? 0)
            : (int) ($book->digital_license_count ?: 1);
        $availableStockCount = $isPhysical
            ? (int) ($book->available_copies ?? $book->stock_available ?? 0)
            : 1;
        $borrowedStockCount = $isPhysical
            ? max(0, $totalStockCount - $availableStockCount)
            : 0;
        $damagedStockCount = (int) ($book->damaged_copies ?? 0);
        $editionLabel = $book->edition ?: ($book->volume_number ? 'Vol. ' . $book->volume_number : '1');
        $bibliographyText = ($book->author ?: 'Anonim')
            . ' (' . ($book->publication_year ?: date('Y')) . '). '
            . $book->title
            . ($book->edition ? ' (' . $book->edition . ' ed.). ' : '. ')
            . ($publisherLabel !== '-' ? $publisherLabel : 'Litera Pustaka');
        $keywords = array_values(array_filter(array_unique([
            $book->category?->name,
            $book->series_name,
            $isNovel ? 'Novel' : ($isPhysical ? 'Koleksi Fisik' : 'E-Book Digital'),
            $book->title,
        ])));
    @endphp

    <!-- Detail Buku -->
    <div class="bg-surface rounded-card border border-line p-6 sm:p-8 shadow-xs mb-8">
        @if ($isPhysical)
            <section class="grid min-w-0 grid-cols-1 items-start gap-6 min-[579px]:grid-cols-[minmax(13rem,16rem)_minmax(0,1fr)] min-[579px]:gap-8 lg:gap-12">
                <!-- Kolom Kiri: Sampul Buku + Button Minjam Buku -->
                <div class="mx-auto w-full min-[579px]:mx-0 min-[579px]:max-w-64 space-y-3.5">
                    <div class="aspect-[2/3] overflow-hidden rounded-xl border border-line bg-surface-soft shadow-sm">
                        @if ($book->cover_path)
                            <img
                                src="{{ asset('storage/' . $book->cover_path) }}"
                                alt="Sampul buku fisik {{ $book->title }}"
                                width="600"
                                height="800"
                                class="h-full w-full object-cover"
                            >
                        @else
                            <div class="book-cover-fallback relative flex h-full w-full items-center justify-center overflow-hidden text-white" role="img" aria-label="Sampul tidak tersedia untuk {{ $book->title }}">
                                <span class="font-serif text-5xl font-bold tracking-wide" aria-hidden="true">{{ $book->initials }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Button Minjam Buku (Buku Fisik) -->
                    <div class="pt-1">
                        @if ($book->available_copies > 0)
                            <form method="POST" action="{{ route('books.borrow', $book) }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full inline-flex min-h-9 items-center justify-center rounded-xl bg-transparent border border-line px-4 py-2 text-xs font-semibold text-ink hover:border-brand-500 dark:hover:border-brand-400 hover:shadow-[0_0_12px_rgba(80,123,92,0.35)] dark:hover:shadow-[0_0_12px_rgba(168,201,163,0.3)] transition-all duration-200 active:scale-[0.98] cursor-pointer"
                                >
                                    <span>Pinjam Buku</span>
                                </button>
                            </form>
                        @else
                            <button type="button" disabled class="w-full inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-surface-soft border border-line px-5 py-2.5 text-xs sm:text-sm font-semibold text-text-muted cursor-not-allowed opacity-60">
                                Stok Habis
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Kolom Kanan: Detail Ringkas, Stok, Sinopsis & Aksi -->
                <div class="min-w-0 pt-1">
                    <!-- Judul Buku -->
                    <h1 class="break-words font-serif text-2xl sm:text-3xl lg:text-4xl font-semibold leading-tight tracking-tight text-ink">
                        {{ $book->title }}
                    </h1>

                    <!-- Penulis & Tahun Disejajarkan -->
                    <div class="mt-2 flex items-center gap-3 text-xs sm:text-sm text-text-muted">
                        @if (filled($book->author))
                            <span class="inline-flex items-center gap-1.5 font-medium text-ink">
                                <svg class="w-3.5 h-3.5 text-text-subtle shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                                <span>{{ $book->author }}</span>
                            </span>
                        @endif
                        @if (filled($book->publication_year))
                            <span class="tabular-nums font-medium text-text-muted">{{ $book->publication_year }}</span>
                        @endif
                    </div>

                    <!-- 2-Column Metadata Grid -->
                    <div class="mt-5 grid grid-cols-2 gap-x-6 gap-y-2.5 text-xs sm:text-sm border-t border-line pt-4">
                        <div class="text-text-muted">
                            Penerbit: <strong class="font-semibold text-ink">{{ $publisherLabel }}</strong>
                        </div>
                        <div class="text-text-muted">
                            Tahun: <strong class="font-semibold text-ink tabular-nums">{{ $book->publication_year ?: '-' }}</strong>
                        </div>
                        <div class="text-text-muted">
                            Halaman: <strong class="font-semibold text-ink tabular-nums">{{ $book->pages ?? $book->page_count ?: ($book->edition ?: '180') }}</strong>
                        </div>
                        <div class="text-text-muted">
                            Kategori: <strong class="font-semibold text-ink">{{ $book->category?->name ?: '-' }}</strong>
                        </div>
                        <div class="text-text-muted">
                            Rak: <strong class="font-semibold text-ink">{{ $shelfLabel }}</strong>
                        </div>
                        <div class="text-text-muted">
                            ISBN: <strong class="font-semibold text-ink font-mono">{{ $book->isbn ?: '-' }}</strong>
                        </div>
                    </div>

                    <!-- 4-Row Stock & Status Breakdown (Khusus Buku Fisik, warna serasi Litera) -->
                    <div class="mt-5 rounded-2xl border border-line bg-surface-soft/50 px-4 py-3.5 shadow-2xs space-y-2.5">
                        <div class="flex items-center justify-between text-xs sm:text-sm">
                            <div class="flex items-center gap-2.5 text-text-muted font-medium">
                                <span class="w-6 h-6 rounded-full bg-brand-500/15 text-brand-700 dark:text-brand-300 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </span>
                                <span>Total Stok</span>
                            </div>
                            <strong class="font-bold text-ink tabular-nums">{{ $totalStockCount }}</strong>
                        </div>

                        <div class="flex items-center justify-between text-xs sm:text-sm">
                            <div class="flex items-center gap-2.5 text-text-muted font-medium">
                                <span class="w-6 h-6 rounded-full bg-brand-500/15 text-brand-600 dark:text-brand-400 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </span>
                                <span>Dipinjam</span>
                            </div>
                            <strong class="font-bold text-ink tabular-nums">{{ $borrowedStockCount }}</strong>
                        </div>

                        <div class="flex items-center justify-between text-xs sm:text-sm">
                            <div class="flex items-center gap-2.5 text-text-muted font-medium">
                                <span class="w-6 h-6 rounded-full bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <span>Tersedia</span>
                            </div>
                            <strong class="font-bold text-emerald-700 dark:text-emerald-300 tabular-nums">{{ $availableStockCount }}</strong>
                        </div>

                        <div class="flex items-center justify-between text-xs sm:text-sm">
                            <div class="flex items-center gap-2.5 text-text-muted font-medium">
                                <span class="w-6 h-6 rounded-full bg-surface-soft text-text-muted border border-line/60 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </span>
                                <span>Rusak</span>
                            </div>
                            <strong class="font-bold text-ink tabular-nums">{{ $damagedStockCount }}</strong>
                        </div>
                    </div>

                    <!-- Sinopsis -->
                    <section class="mt-6" aria-labelledby="synopsis-heading">
                        <h2 id="synopsis-heading" class="font-serif text-lg font-bold text-ink sm:text-xl">
                            Sinopsis
                        </h2>
                        <p class="mt-2 whitespace-pre-line text-sm sm:text-[15px] leading-7 text-text-muted">
                            {{ $synopsis ?: 'Deskripsi buku belum tersedia.' }}
                        </p>
                    </section>

                    <!-- Tombol Tindakan Staf -->
                    <div class="mt-6 pt-5 border-t border-line flex flex-wrap items-center gap-3">
                        @can('update', $book)
                            <a
                                href="{{ route('books.edit', $book) }}"
                                class="inline-flex min-h-11 items-center justify-center rounded-control border border-line bg-surface px-4 py-2.5 text-xs font-semibold text-ink hover:bg-surface-soft transition-colors"
                            >
                                Edit Buku
                            </a>
                        @endcan

                        @can('delete', $book)
                            <button
                                type="button"
                                data-archive-action="{{ route('books.destroy', $book) }}"
                                data-archive-title="Arsipkan Buku?"
                                data-archive-desc="Arsipkan buku '{{ $book->title }}'? Riwayat peminjaman terdahulu tetap dipertahankan."
                                data-archive-label="Arsipkan Buku"
                                class="inline-flex min-h-11 items-center justify-center rounded-control border border-line bg-surface px-4 py-2.5 text-xs font-semibold text-text-muted hover:text-ink hover:bg-surface-soft cursor-pointer transition-colors"
                            >
                                Arsipkan
                            </button>
                        @endcan

                        <a
                            href="{{ route('books.index') }}"
                            class="inline-flex min-h-9 items-center justify-center rounded-control bg-transparent border border-line px-4 py-2 text-xs font-semibold text-ink hover:border-brand-500 dark:hover:border-brand-400 hover:shadow-[0_0_12px_rgba(80,123,92,0.35)] dark:hover:shadow-[0_0_12px_rgba(168,201,163,0.3)] transition-all duration-200"
                        >
                            Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </section>
        @else
            <!-- Layout Detail E-Book (Tanpa Panel Stok Fisik) -->
            <section class="grid min-w-0 grid-cols-1 items-start gap-8 min-[579px]:grid-cols-[minmax(14rem,17rem)_minmax(0,1fr)] min-[579px]:gap-10 lg:gap-12">
                <!-- Kolom Kiri: Sampul + Tombol Aksi di Bawah Sampul -->
                <div class="mx-auto w-full min-[579px]:mx-0 min-[579px]:max-w-68 space-y-3.5">
                    <div class="aspect-[2/3] overflow-hidden rounded-xl border border-line bg-surface-soft shadow-sm">
                        @if ($book->cover_path)
                            <img
                                src="{{ asset('storage/' . $book->cover_path) }}"
                                alt="Sampul {{ $isNovel ? 'novel' : 'e-book' }} {{ $book->title }}"
                                width="600"
                                height="800"
                                class="h-full w-full object-cover"
                            >
                        @else
                            <div class="book-cover-fallback relative flex h-full w-full items-center justify-center overflow-hidden text-white" role="img" aria-label="Sampul tidak tersedia untuk {{ $book->title }}">
                                <span class="font-serif text-5xl font-bold tracking-wide" aria-hidden="true">{{ $book->initials }}</span>
                            </div>
                        @endif
                    </div>

                    @php
                        $canShowReadBtn = filled($book->read_url) || filled($book->digital_file_path);
                        $canShowDownloadBtn = filled($book->download_url) || filled($book->digital_file_path);

                        $targetReadUrl = $book->read_url ?: route('books.read', $book);
                        $isExternalRead = filled($book->read_url) && filter_var($book->read_url, FILTER_VALIDATE_URL);

                        $targetDownloadUrl = $downloadLink ?: ($book->download_url ?: route('books.digital.download', $book));
                        $isExternalDownload = filled($book->download_url) && filter_var($book->download_url, FILTER_VALIDATE_URL);
                    @endphp
                    @if ($canShowReadBtn || $canShowDownloadBtn)
                        <div class="flex flex-col gap-2 pt-1">
                            @if ($canShowReadBtn)
                                <!-- Button 1: Baca Online -->
                                <a
                                    href="{{ $targetReadUrl }}"
                                    @if ($isExternalRead) target="_blank" rel="noopener noreferrer" @endif
                                    class="inline-flex w-full min-h-9 items-center justify-center rounded-xl bg-brand-600 border border-brand-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-700 hover:border-brand-700 dark:bg-brand-500 dark:text-[#0f1c14] dark:border-brand-500 dark:hover:bg-brand-400 dark:hover:border-brand-400 transition-all duration-200 active:scale-[0.98] cursor-pointer"
                                >
                                    <span>Baca Online</span>
                                </a>
                            @endif

                            @if ($canShowDownloadBtn)
                                <!-- Button 2: Unduh E-book -->
                                <a
                                    href="{{ $targetDownloadUrl }}"
                                    @if ($isExternalDownload) target="_blank" rel="noopener noreferrer" @endif
                                    class="inline-flex w-full min-h-9 items-center justify-center rounded-xl bg-transparent border border-line px-3.5 py-2 text-xs font-semibold text-ink hover:border-brand-500 dark:hover:border-brand-400 hover:shadow-[0_0_12px_rgba(80,123,92,0.3)] dark:hover:shadow-[0_0_12px_rgba(168,201,163,0.25)] transition-all duration-200 active:scale-[0.98] cursor-pointer"
                                >
                                    <span>Unduh E-book</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Kolom Kanan: Detail E-Book Lengkap -->
                <div class="min-w-0 pt-1">
                    <!-- Eyebrow Badge -->
                    <div class="inline-flex items-center gap-1.5 text-[10px] font-medium uppercase tracking-[0.16em] text-brand-600 dark:text-brand-400 font-fira font-mono">
                        <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span>E-BOOK KOLEKSI DIGITAL</span>
                    </div>

                    <!-- Judul E-Book -->
                    <h1 class="mt-2 break-words font-serif text-2xl sm:text-3xl lg:text-4xl font-semibold leading-tight tracking-tight text-ink">
                        {{ $book->title }}
                    </h1>

                    <!-- Subtitle Bar: Penulis & Tahun Disejajarkan -->
                    <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-text-muted">
                        <span class="inline-flex items-center gap-1.5 font-medium text-brand-600 dark:text-brand-400">
                            <svg class="w-3 h-3 text-brand-600 dark:text-brand-400 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ $book->author ?: 'Penulis Tidak Diketahui' }}</span>
                        </span>
                        @if (filled($book->publication_year))
                            <span class="tabular-nums font-normal text-text-muted">{{ $book->publication_year }}</span>
                        @endif
                    </div>

                    @php
                        $showEbookPubDisplay = trim(
                            ($publisherLabel !== '-' ? $publisherLabel : '')
                            . ($publisherLabel !== '-' && filled($book->publication_year) ? ', ' : '')
                            . ($book->publication_year ?: '')
                        );
                    @endphp

                    <!-- 2-Column Stacked Metadata Grid (Opsional: hanya tampil jika diisi) -->
                    <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5 border-t border-line pt-5 text-xs sm:text-sm">
                        @if (filled($book->isbn))
                            <div>
                                <dt class="text-[10px] font-normal text-text-muted uppercase tracking-wider font-fira font-mono">ISBN</dt>
                                <dd class="mt-1 font-mono font-bold text-ink">{{ $book->isbn }}</dd>
                            </div>
                        @endif
                        @if (filled($showEbookPubDisplay))
                            <div>
                                <dt class="text-[10px] font-normal text-text-muted uppercase tracking-wider font-fira font-mono">Penerbitan</dt>
                                <dd class="mt-1 font-normal text-ink">{{ $showEbookPubDisplay }}</dd>
                            </div>
                        @endif
                        @if (filled($book->edition))
                            <div>
                                <dt class="text-[10px] font-normal text-text-muted uppercase tracking-wider font-fira font-mono">Edisi</dt>
                                <dd class="mt-1 font-normal text-ink">{{ $book->edition }}</dd>
                            </div>
                        @endif
                        @if (filled($book->language))
                            <div>
                                <dt class="text-[10px] font-normal text-text-muted uppercase tracking-wider font-fira font-mono">Bahasa</dt>
                                <dd class="mt-1 font-mono font-medium text-ink">{{ strtoupper($book->language) }}</dd>
                            </div>
                        @endif
                        @if (filled($book->category?->name))
                            <div>
                                <dt class="text-[10px] font-normal text-text-muted uppercase tracking-wider font-fira font-mono">Kategori</dt>
                                <dd class="mt-1 font-normal text-ink">{{ $book->category->name }}</dd>
                            </div>
                        @endif
                    </dl>

                    <!-- SINOPSIS / CATATAN Box -->
                    <section class="mt-7" aria-labelledby="ebook-synopsis-heading">
                        <h2 id="ebook-synopsis-heading" class="text-[10px] font-normal uppercase tracking-[0.18em] text-text-muted font-fira font-mono">
                            SINOPSIS / CATATAN
                        </h2>
                        <div class="mt-2.5 rounded-2xl border border-line bg-surface-soft/50 p-4 sm:p-5 text-xs sm:text-sm leading-7 text-text-muted max-h-32 overflow-y-auto">
                            {{ $synopsis ?: 'Deskripsi buku belum tersedia.' }}
                        </div>
                    </section>

                    <!-- BIBLIOGRAFI Box -->
                    <section class="mt-6" aria-labelledby="ebook-bibliography-heading">
                        <h2 id="ebook-bibliography-heading" class="text-[10px] font-normal uppercase tracking-[0.18em] text-text-muted font-fira font-mono">
                            BIBLIOGRAFI
                        </h2>
                        <div class="mt-2.5 rounded-2xl border border-line bg-surface-soft/50 px-4 py-3.5 font-mono text-xs text-text-muted leading-relaxed">
                            {{ $bibliographyText }}
                        </div>
                    </section>

                    <!-- KATA KUNCI / SUBJEK Pills -->
                    <section class="mt-6" aria-labelledby="ebook-keywords-heading">
                        <h2 id="ebook-keywords-heading" class="text-[10px] font-normal uppercase tracking-[0.18em] text-text-muted font-fira font-mono">
                            KATA KUNCI / SUBJEK
                        </h2>
                        <div class="mt-2.5 flex flex-wrap gap-2">
                            @foreach ($keywords as $keyword)
                                <span class="inline-flex items-center rounded-full border border-line bg-surface-soft/60 px-3.5 py-1.5 text-xs font-normal text-ink font-fira font-mono">
                                    {{ $keyword }}
                                </span>
                            @endforeach
                        </div>
                    </section>

                    <!-- Tombol Tindakan Staf -->
                    <div class="mt-6 pt-5 border-t border-line flex flex-wrap items-center gap-3">
                        @can('update', $book)
                            <a
                                href="{{ route('books.edit', $book) }}"
                                class="inline-flex min-h-11 items-center justify-center rounded-control border border-line bg-surface px-4 py-2.5 text-xs font-semibold text-ink hover:bg-surface-soft transition-colors"
                            >
                                Edit Buku
                            </a>
                        @endcan

                        @can('delete', $book)
                            <button
                                type="button"
                                data-archive-action="{{ route('books.destroy', $book) }}"
                                data-archive-title="Arsipkan Buku?"
                                data-archive-desc="Arsipkan buku '{{ $book->title }}'? Riwayat peminjaman terdahulu tetap dipertahankan."
                                data-archive-label="Arsipkan Buku"
                                class="inline-flex min-h-11 items-center justify-center rounded-control border border-line bg-surface px-4 py-2.5 text-xs font-semibold text-text-muted hover:text-ink hover:bg-surface-soft cursor-pointer transition-colors"
                            >
                                Arsipkan
                            </button>
                        @endcan

                        <a
                            href="{{ route('books.index') }}"
                            class="inline-flex min-h-9 items-center justify-center rounded-control bg-transparent border border-line px-4 py-2 text-xs font-semibold text-ink hover:border-brand-500 dark:hover:border-brand-400 hover:shadow-[0_0_12px_rgba(80,123,92,0.35)] dark:hover:shadow-[0_0_12px_rgba(168,201,163,0.3)] transition-all duration-200"
                        >
                            Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </section>
        @endif
    </div>
</x-layouts.app>
