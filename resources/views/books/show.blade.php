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
                <div class="mx-auto w-full max-w-none min-[579px]:mx-0 min-[579px]:max-w-64 space-y-3.5">
                    <div class="aspect-[3/4] overflow-hidden rounded-xl border border-line bg-surface-soft shadow-sm">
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
                                <span class="font-serif text-5xl font-bold tracking-wide" aria-hidden="true">LT</span>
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
                                    class="w-full inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-brand-600 hover:bg-brand-700 px-5 py-2.5 text-xs sm:text-sm font-bold text-white transition-all shadow-md active:scale-95 cursor-pointer"
                                >
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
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
                                <span class="w-6 h-6 rounded-full bg-amber-500/15 text-gold flex items-center justify-center shrink-0">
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
                            class="inline-flex min-h-11 items-center justify-center rounded-control border border-line bg-surface px-4 py-2.5 text-xs font-semibold text-text-muted hover:text-ink hover:bg-surface-soft transition-colors"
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
                <div class="mx-auto w-full max-w-68 min-[579px]:mx-0 space-y-3.5">
                    <div class="aspect-[3/4] overflow-hidden rounded-xl border border-line bg-surface-soft shadow-sm">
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
                                <span class="font-serif text-5xl font-bold tracking-wide" aria-hidden="true">LT</span>
                            </div>
                        @endif
                    </div>

                    @php
                        $targetReadUrl = $book->read_url ?: ($book->digital_file_path ? route('books.read', $book) : route('books.read', $book));
                        $isExternalRead = filled($book->read_url) && filter_var($book->read_url, FILTER_VALIDATE_URL);

                        $targetDownloadUrl = $downloadLink ?: ($book->download_url ?: route('books.digital.download', $book));
                        $isExternalDownload = filled($book->download_url) && filter_var($book->download_url, FILTER_VALIDATE_URL);
                    @endphp
                    <div class="flex flex-col gap-2.5 pt-1">
                        <!-- Button 1: Mengarahkan ke Web / Baca Online (Hijau Forest Green) -->
                        <a
                            href="{{ $targetReadUrl }}"
                            @if ($isExternalRead) target="_blank" rel="noopener noreferrer" @endif
                            class="inline-flex w-full min-h-11 items-center justify-center gap-2 rounded-xl bg-brand-600 hover:bg-brand-700 px-4 py-2.5 text-xs sm:text-sm font-bold text-white transition-all shadow-md active:scale-95 cursor-pointer"
                        >
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span>Baca Online</span>
                        </a>

                        <!-- Button 2: Untuk Download (Warna Berbeda: Warm Amber / Gold) -->
                        <a
                            href="{{ $targetDownloadUrl }}"
                            @if ($isExternalDownload) target="_blank" rel="noopener noreferrer" @endif
                            class="inline-flex w-full min-h-11 items-center justify-center gap-2 rounded-xl bg-amber-600 hover:bg-amber-700 px-4 py-2.5 text-xs sm:text-sm font-bold text-white transition-all shadow-md active:scale-95 cursor-pointer"
                        >
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>Download E-book</span>
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Detail E-Book Lengkap -->
                <div class="min-w-0 pt-1">
                    <!-- Eyebrow Badge -->
                    <div class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-gold">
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
                    <div class="mt-2 flex items-center gap-3 text-xs sm:text-sm text-text-muted">
                        <span class="inline-flex items-center gap-1.5 font-medium text-ink">
                            <svg class="w-3.5 h-3.5 text-text-subtle shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ $book->author ?: 'Penulis Tidak Diketahui' }}</span>
                        </span>
                        @if (filled($book->publication_year))
                            <span class="tabular-nums font-medium text-text-muted">{{ $book->publication_year }}</span>
                        @endif
                    </div>

                    <!-- 2-Column Stacked Metadata Grid -->
                    <dl class="mt-6 grid grid-cols-2 gap-x-8 gap-y-5 border-t border-line pt-5 text-xs sm:text-sm">
                        <div>
                            <dt class="text-[11px] font-medium text-text-subtle uppercase tracking-wider">ISBN</dt>
                            <dd class="mt-1 font-mono font-bold text-ink">{{ $book->isbn ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium text-text-subtle uppercase tracking-wider">Penerbit</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ $publisherLabel }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium text-text-subtle uppercase tracking-wider">Penerbitan</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ $publisherLabel !== '-' ? $publisherLabel . ', ' : '' }}{{ $book->publication_year ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium text-text-subtle uppercase tracking-wider">Edisi</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ $editionLabel }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-medium text-text-subtle uppercase tracking-wider">Kategori</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ $book->category?->name ?: 'Umum' }}</dd>
                        </div>
                    </dl>

                    <!-- SINOPSIS / CATATAN Box -->
                    <section class="mt-7" aria-labelledby="ebook-synopsis-heading">
                        <h2 id="ebook-synopsis-heading" class="text-[11px] font-bold uppercase tracking-[0.18em] text-text-subtle">
                            SINOPSIS / CATATAN
                        </h2>
                        <div class="mt-2.5 rounded-2xl border border-line bg-surface-soft/50 p-4 sm:p-5 text-xs sm:text-sm leading-7 text-text-muted">
                            {{ $synopsis ?: 'Deskripsi buku belum tersedia.' }}
                        </div>
                    </section>

                    <!-- BIBLIOGRAFI Box -->
                    <section class="mt-6" aria-labelledby="ebook-bibliography-heading">
                        <h2 id="ebook-bibliography-heading" class="text-[11px] font-bold uppercase tracking-[0.18em] text-text-subtle">
                            BIBLIOGRAFI
                        </h2>
                        <div class="mt-2.5 rounded-2xl border border-line bg-surface-soft/50 px-4 py-3.5 font-mono text-xs text-text-muted leading-relaxed">
                            {{ $bibliographyText }}
                        </div>
                    </section>

                    <!-- KATA KUNCI / SUBJEK Pills -->
                    <section class="mt-6" aria-labelledby="ebook-keywords-heading">
                        <h2 id="ebook-keywords-heading" class="text-[11px] font-bold uppercase tracking-[0.18em] text-text-subtle">
                            KATA KUNCI / SUBJEK
                        </h2>
                        <div class="mt-2.5 flex flex-wrap gap-2">
                            @foreach ($keywords as $keyword)
                                <span class="inline-flex items-center rounded-full border border-line bg-surface-soft/60 px-3.5 py-1.5 text-xs font-medium text-ink">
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
                            class="inline-flex min-h-11 items-center justify-center rounded-control border border-line bg-surface px-4 py-2.5 text-xs font-semibold text-text-muted hover:text-ink hover:bg-surface-soft transition-colors"
                        >
                            Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </section>
        @endif
    </div>
</x-layouts.app>
