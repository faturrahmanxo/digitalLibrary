<x-layouts.app :title="auth()->user()?->isAnggota() ? 'Katalog Koleksi Buku' : 'Data Buku — Manajemen Terpusat'">
    <x-slot:breadcrumbs>
        <a href="{{ route('dashboard') }}" class="hover:text-ink">{{ auth()->user()?->isAnggota() ? 'Beranda' : 'Dashboard' }}</a>
        <span class="mx-1.5">/</span>
        <span class="font-medium text-ink">{{ auth()->user()?->isAnggota() ? 'Katalog Koleksi' : 'Data Buku' }}</span>
    </x-slot:breadcrumbs>

    @php
        /** @var \App\Models\User|null $authUser */
        $authUser = auth()->user();
        $isAnggota = $authUser?->isAnggota();
        $shelves = $shelves ?? \App\Models\Shelf::orderBy('name')->get();
        $publishers = $publishers ?? \App\Models\Publisher::orderBy('name')->get();

        $search = request('q', $search ?? '');
        $categoryId = request('category_id', $categoryId ?? '');
        $publisherId = request('publisher_id', '');
        $shelfId = request('shelf_id', '');
        $availability = request('availability', $availability ?? '');
        $collectionType = request('collection_type', $collectionType ?? '');
        $statusFilter = request('status', '');
        $sort = request('sort', 'title_asc');

        $hasActiveFilter = $search !== '' || $categoryId !== '' || $publisherId !== '' || $shelfId !== '' || $availability !== '' || $collectionType !== '' || $statusFilter !== '' || $sort !== 'title_asc';
    @endphp

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-[28px] font-bold text-ink leading-tight">
                {{ $isAnggota ? 'Katalog Koleksi Buku' : 'Data Buku' }}
            </h1>
            <p class="mt-1 text-sm text-text-muted">
                {{ $isAnggota ? 'Temukan pustaka referensi dan periksa ketersediaan buku fisik di perpustakaan.' : 'Pusat pengelolaan koleksi buku fisik, e-book, kategori, rak, dan status sirkulasi perpustakaan.' }}
            </p>
        </div>

        @if (! $isAnggota)
            @can('create', \App\Models\Book::class)
                <a
                    href="{{ route('books.create') }}"
                    class="min-h-9 inline-flex items-center justify-center gap-1.5 rounded-control bg-transparent border border-line px-3.5 py-2 text-xs font-semibold text-ink hover:border-brand-500 dark:hover:border-brand-400 hover:shadow-[0_0_12px_rgba(80,123,92,0.35)] dark:hover:shadow-[0_0_12px_rgba(168,201,163,0.3)] transition-all duration-200 cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah Buku</span>
                </a>
            @endcan
        @endif
    </div>

    <!-- 07. CENTRALIZED SEARCH & STREAMLINED FILTERS -->
    <form method="GET" action="{{ route('books.index') }}" class="bg-surface rounded-card border border-line p-4 sm:p-5 mb-6 shadow-xs space-y-3">
        <!-- Main Filter Row: 6 Core Aligned Controls -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-3 items-end">
            <!-- 1. Keyword Search -->
            <div class="sm:col-span-2 md:col-span-3">
                <label for="q" class="block text-xs font-semibold text-text-muted mb-1">Pencarian</label>
                <div class="relative">
                    <input
                        type="search"
                        id="q"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Judul, penulis, ISBN..."
                        class="w-full min-h-9.5 pl-8.5 pr-3 py-1.5 rounded-control border border-line text-xs sm:text-sm bg-surface text-ink focus:outline-2 focus:outline-focus"
                    >
                    <svg class="w-4 h-4 text-text-muted absolute left-2.5 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            <!-- 2. Jenis Koleksi -->
            <div class="md:col-span-2">
                <label for="collection_type" class="block text-xs font-semibold text-text-muted mb-1">Jenis Koleksi</label>
                <select id="collection_type" name="collection_type" class="w-full min-h-9.5 px-2.5 py-1.5 rounded-control border border-line text-xs sm:text-sm bg-surface text-ink focus:outline-2 focus:outline-focus cursor-pointer">
                    <option value="">Semua Jenis</option>
                    <option value="physical" @selected($collectionType === 'physical')>Buku Fisik</option>
                    <option value="ebook" @selected(in_array($collectionType, ['ebook', 'e-book'], true))>E-book</option>
                </select>
            </div>

            <!-- 3. Kategori -->
            <div class="md:col-span-2">
                <label for="category_id" class="block text-xs font-semibold text-text-muted mb-1">Kategori</label>
                <x-searchable-select
                    name="category_id"
                    id="category_id"
                    :options="$categories"
                    :selected="$categoryId"
                    placeholder="Semua Kategori"
                    searchPlaceholder="Cari kategori..."
                />
            </div>

            <!-- 4. Penerbit -->
            <div class="md:col-span-2">
                <label for="publisher_id" class="block text-xs font-semibold text-text-muted mb-1">Penerbit</label>
                <x-searchable-select
                    name="publisher_id"
                    id="publisher_id"
                    :options="$publishers"
                    :selected="$publisherId"
                    placeholder="Semua Penerbit"
                    searchPlaceholder="Cari penerbit..."
                />
            </div>

            <!-- 5. Stok / Ketersediaan -->
            <div class="md:col-span-2" id="availability-wrapper">
                <label for="availability" class="block text-xs font-semibold text-text-muted mb-1">Ketersediaan Stok</label>
                <select id="availability" name="availability" class="w-full min-h-11 px-2.5 py-1.5 rounded-control border border-line text-xs sm:text-sm bg-surface text-ink focus:outline-2 focus:outline-focus cursor-pointer">
                    <option value="">Semua Stok</option>
                    <option value="available" @selected($availability === 'available')>Stok Tersedia</option>
                    <option value="empty" @selected($availability === 'empty')>Stok Habis</option>
                </select>
            </div>

            <!-- 6. Status Katalog -->
            <div class="md:col-span-1">
                <label for="status" class="block text-xs font-semibold text-text-muted mb-1">Status</label>
                <select id="status" name="status" class="w-full min-h-11 px-2.5 py-1.5 rounded-control border border-line text-xs sm:text-sm bg-surface text-ink focus:outline-2 focus:outline-focus cursor-pointer">
                    <option value="">Semua</option>
                    <option value="active" @selected($statusFilter === 'active')>Aktif</option>
                    <option value="inactive" @selected($statusFilter === 'inactive')>Nonaktif</option>
                </select>
            </div>
        </div>

        <!-- Advanced Filter (Collapsible details for Rak Buku Fisik) -->
        <div id="advanced-filters" class="{{ $shelfId ? 'block' : 'hidden' }} pt-3 border-t border-line/60">
            <div class="max-w-xs">
                <label for="shelf_id" class="block text-xs font-semibold text-text-muted mb-1">Rak Buku Fisik</label>
                <x-searchable-select
                    name="shelf_id"
                    id="shelf_id"
                    :options="collect($shelves)->map(fn($sh) => ['id' => $sh->id, 'label' => $sh->name . ' (' . $sh->code . ')'])"
                    :selected="$shelfId"
                    placeholder="Semua Lokasi Rak"
                    searchPlaceholder="Cari rak..."
                />
            </div>
        </div>

        <!-- Filter Action Toolbar -->
        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-line/60 text-xs">
            <div class="flex items-center gap-3">
                <span class="text-text-muted font-medium">
                    Total: <strong class="text-ink">{{ $books->total() }}</strong> buku
                </span>
                <button
                    type="button"
                    onclick="document.getElementById('advanced-filters').classList.toggle('hidden')"
                    class="text-brand-600 dark:text-brand-400 hover:underline font-semibold flex items-center gap-1 cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                    <span>Filter Lanjutan (Rak)</span>
                </button>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="min-h-9 px-4 py-1.5 rounded-control bg-brand-600 text-white text-xs font-semibold hover:bg-brand-700 transition-colors shadow-xs cursor-pointer">
                    Terapkan Filter
                </button>
            </div>
        </div>
    </form>

    <!-- View Mode Switcher for Staff & Admin -->
    @if (! $isAnggota)
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-text-muted">Tampilan:</span>
                <div class="inline-flex rounded-control border border-line bg-surface p-1 text-xs">
                    <button type="button" id="toggle-view-grid" class="px-3 py-1 rounded-control font-semibold bg-brand-600 text-white cursor-pointer transition-colors">
                        Kartu Sampul
                    </button>
                    <button type="button" id="toggle-view-table" class="px-3 py-1 rounded-control font-medium text-text-muted hover:text-ink cursor-pointer transition-colors">
                        Tabel Terpusat
                    </button>
                </div>
            </div>

            <p class="text-xs text-text-muted">Halaman {{ $books->currentPage() }} dari {{ max(1, $books->lastPage()) }}</p>
        </div>
    @endif

    <!-- ======================================================== -->
    <!-- CARD GRID VIEW (Primary / Default View for All Roles)     -->
    <!-- ======================================================== -->
    <div id="books-grid-container" class="block mb-6">
        @if ($books->isEmpty())
            <div class="p-12 text-center bg-surface rounded-card border border-line shadow-xs">
                <div class="w-12 h-12 mx-auto rounded-full bg-surface-soft border border-line text-text-muted flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-ink">Tidak ada buku yang sesuai kriteria</h3>
                <p class="mt-1 text-xs text-text-muted">Coba bersihkan filter atau gunakan kata kunci pencarian yang lain.</p>
                @if ($hasActiveFilter)
                    <a href="{{ route('books.index') }}" class="mt-4 inline-flex items-center justify-center min-h-10 px-5 py-2 rounded-control border border-line text-xs font-semibold text-ink hover:bg-surface-soft transition-colors">
                        Bersihkan Filter
                    </a>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 min-[400px]:grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-6">
                @foreach ($books as $bookItem)
                    <x-book-card :book="$bookItem" :admin="!$isAnggota" />
                @endforeach
            </div>

            @if ($books->hasPages())
                <div class="mt-6">
                    {{ $books->links() }}
                </div>
            @endif
        @endif
    </div>

    <!-- ======================================================== -->
    <!-- 07. CENTRALIZED DATA BUKU TABLE (Secondary / Toggle View) -->
    <!-- ======================================================== -->
    <div id="books-table-container" class="bg-surface rounded-card border border-line overflow-hidden shadow-xs mb-6 hidden">
        @if ($books->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-surface-soft border border-line text-text-muted flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-ink">Tidak ada buku yang sesuai kriteria</h3>
                <p class="mt-1 text-xs text-text-muted">Coba bersihkan filter atau gunakan kata kunci pencarian yang lain.</p>
                @if ($hasActiveFilter)
                    <a href="{{ route('books.index') }}" class="mt-4 inline-flex items-center justify-center min-h-10 px-5 py-2 rounded-control border border-line text-xs font-semibold text-ink hover:bg-surface-soft transition-colors">
                        Bersihkan Filter
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[960px] text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-soft border-b border-line text-xs font-semibold text-text-muted">
                            <th scope="col" class="py-3.5 px-4 w-16">Cover</th>
                            <th scope="col" class="py-3.5 px-4 min-w-[240px]">Judul &amp; Informasi</th>
                            <th scope="col" class="py-3.5 px-4">Penulis</th>
                            <th scope="col" class="py-3.5 px-4">Jenis Koleksi</th>
                            <th scope="col" class="py-3.5 px-4">Kategori &amp; Rak</th>
                            <th scope="col" class="py-3.5 px-4 text-center">Stok</th>
                            <th scope="col" class="py-3.5 px-4 text-center">Status</th>
                            <th scope="col" class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line text-sm">
                        @foreach ($books as $book)
                            @php
                                $isPhysical = $book->collection_type === 'physical';
                                $available = (int) ($book->available_copies ?? $book->stock_available ?? 0);
                                $total = (int) ($book->total_copies ?? $book->stock_total ?? 0);
                                $isActive = ($book->status ?? 'active') === 'active';
                            @endphp
                            <tr class="hover:bg-surface-soft/50 transition-colors">
                                <!-- Cover Thumbnail with Lightbox trigger -->
                                <td class="py-3.5 px-4">
                                    <div
                                        class="w-11 h-14 rounded-lg bg-surface-soft border border-line overflow-hidden shrink-0 shadow-xs flex items-center justify-center cursor-pointer hover:opacity-80 transition-opacity"
                                        @if ($book->cover_path)
                                            onclick="if(window.literaOpenCoverPreview) window.literaOpenCoverPreview('{{ asset('storage/' . $book->cover_path) }}', '{{ addslashes($book->title) }}')"
                                        @endif
                                    >
                                        @if ($book->cover_path)
                                            <img src="{{ asset('storage/' . $book->cover_path) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-brand-50 dark:bg-brand-900/30 text-brand-700 dark:text-brand-400 flex items-center justify-center font-bold text-xs">
                                                {{ strtoupper(substr($book->title, 0, 2)) }}
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <!-- Judul & Metadata -->
                                <td class="py-3.5 px-4">
                                    <a href="{{ route('books.manage', $book) }}" class="font-bold text-ink hover:text-brand-600 line-clamp-1 transition-colors" title="{{ $book->title }}">
                                        {{ $book->title }}
                                    </a>
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-0.5 text-xs text-text-muted">
                                        @if ($book->isbn)
                                            <span class="font-mono">ISBN: {{ $book->isbn }}</span>
                                        @endif
                                        @if ($book->publication_year)
                                            <span>({{ $book->publication_year }})</span>
                                        @endif
                                        @if ($book->publisher || $book->publisher_id)
                                            <span class="truncate max-w-[160px]">&bull; {{ $book->publisher?->name ?? $book->publisher }}</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Penulis -->
                                <td class="py-3.5 px-4 text-text-muted text-xs font-medium">
                                    {{ $book->author }}
                                </td>

                                <!-- Jenis Koleksi Badge -->
                                <td class="py-3.5 px-4">
                                    @if ($isPhysical)
                                        <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/40">
                                            Buku Fisik
                                        </span>
                                    @else
                                        <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded text-[11px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-400 border border-blue-200 dark:border-blue-800/40">
                                            E-book
                                        </span>
                                    @endif
                                </td>

                                <!-- Kategori & Rak -->
                                <td class="py-3.5 px-4 text-xs">
                                    <span class="font-semibold text-ink block">{{ $book->category?->name ?? '—' }}</span>
                                    @if ($isPhysical && ($book->shelf || $book->shelf_id))
                                        <span class="text-text-muted block mt-0.5">
                                            Rak: <strong class="text-ink font-mono">{{ $book->shelf?->code ?? 'R-' . $book->shelf_id }}</strong>
                                        </span>
                                    @endif
                                </td>

                                <!-- Stok (Fisik: angka; E-book: Digital) -->
                                <td class="py-3.5 px-4 text-center">
                                    @if ($isPhysical)
                                        <div class="inline-flex flex-col items-center">
                                            <span class="text-sm font-bold tabular-nums {{ $available > 0 ? 'text-ink' : 'text-danger-fg' }}">
                                                {{ $available }}
                                            </span>
                                            <span class="text-[10px] text-text-muted tabular-nums">dari {{ $total }} eks</span>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-brand-50 text-brand-700 dark:bg-brand-900/30 dark:text-brand-400 border border-brand-200 dark:border-brand-500/30">
                                            Digital
                                        </span>
                                    @endif
                                </td>

                                <!-- Status Aktif/Nonaktif -->
                                <td class="py-3.5 px-4 text-center">
                                    @if ($isActive)
                                        <x-status-badge variant="success">Aktif</x-status-badge>
                                    @else
                                        <x-status-badge variant="neutral">Nonaktif</x-status-badge>
                                    @endif
                                </td>

                                <!-- Aksi (Detail, Edit, Hapus) -->
                                <td class="py-3.5 px-4 text-right space-x-1.5 whitespace-nowrap">
                                    <a
                                        href="{{ route('books.manage', $book) }}"
                                        class="inline-flex items-center px-2.5 py-1 rounded-control border border-line bg-surface text-xs font-semibold text-brand-600 hover:text-brand-700 hover:bg-surface-soft transition-colors"
                                        title="Detail Buku"
                                    >
                                        Detail
                                    </a>

                                    @can('update', $book)
                                        <a
                                            href="{{ route('books.edit', $book) }}"
                                            class="inline-flex items-center px-2.5 py-1 rounded-control border border-line bg-surface text-xs font-semibold text-text-muted hover:text-ink hover:bg-surface-soft transition-colors"
                                            title="Edit Buku"
                                        >
                                            Edit
                                        </a>
                                    @endcan

                                    @can('delete', $book)
                                        <button
                                            type="button"
                                            class="inline-flex items-center px-2.5 py-1 rounded-control border border-line bg-surface text-xs font-semibold text-danger-fg hover:bg-danger-bg hover:border-danger-fg/30 transition-colors cursor-pointer"
                                            data-archive-action="{{ route('books.destroy', $book) }}"
                                            data-archive-title="Arsipkan Buku?"
                                            data-archive-desc="Buku '{{ $book->title }}' akan diarsipkan dari katalog aktif namun data sirkulasi peminjaman tetap tersimpan."
                                            data-archive-label="Ya, Arsipkan"
                                            title="Hapus / Arsipkan Buku"
                                        >
                                            Hapus
                                        </button>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($books->hasPages())
                <div class="p-4 border-t border-line">
                    {{ $books->links() }}
                </div>
            @endif
        @endif
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tableBtn = document.getElementById('toggle-view-table');
            const gridBtn = document.getElementById('toggle-view-grid');
            const tableContainer = document.getElementById('books-table-container');
            const gridContainer = document.getElementById('books-grid-container');

            if (tableBtn && gridBtn && tableContainer && gridContainer) {
                tableBtn.addEventListener('click', function () {
                    tableContainer.classList.remove('hidden');
                    gridContainer.classList.add('hidden');
                    tableBtn.classList.add('bg-brand-600', 'text-white');
                    tableBtn.classList.remove('text-text-muted');
                    gridBtn.classList.remove('bg-brand-600', 'text-white');
                    gridBtn.classList.add('text-text-muted');
                });

                gridBtn.addEventListener('click', function () {
                    gridContainer.classList.remove('hidden');
                    tableContainer.classList.add('hidden');
                    gridBtn.classList.add('bg-brand-600', 'text-white');
                    gridBtn.classList.remove('text-text-muted');
                    tableBtn.classList.remove('bg-brand-600', 'text-white');
                    tableBtn.classList.add('text-text-muted');
                });
            }

            // Collection type / Availability filter synchronization
            const collectionTypeSelect = document.getElementById('collection_type');
            const availabilitySelect = document.getElementById('availability');
            const availabilityWrapper = document.getElementById('availability-wrapper');

            function syncAvailabilityFilter() {
                if (!collectionTypeSelect || !availabilitySelect) return;
                const val = collectionTypeSelect.value;
                if (val === 'ebook' || val === 'e-book') {
                    availabilitySelect.value = '';
                    availabilitySelect.disabled = true;
                    if (availabilityWrapper) {
                        availabilityWrapper.classList.add('opacity-40', 'pointer-events-none');
                    }
                } else {
                    availabilitySelect.disabled = false;
                    if (availabilityWrapper) {
                        availabilityWrapper.classList.remove('opacity-40', 'pointer-events-none');
                    }
                }
            }

            if (collectionTypeSelect) {
                collectionTypeSelect.addEventListener('change', syncAvailabilityFilter);
                syncAvailabilityFilter();
            }

            // Live Case-Insensitive Search on Data Buku (#q)
            const qInput = document.getElementById('q');
            if (qInput && gridContainer) {
                qInput.addEventListener('input', function () {
                    const query = (this.value || '').trim().toLowerCase();
                    const cards = gridContainer.querySelectorAll('.grid > div');
                    cards.forEach(card => {
                        const text = (card.textContent || '').toLowerCase();
                        card.classList.toggle('hidden', query !== '' && !text.includes(query));
                    });
                    if (tableContainer) {
                        const rows = tableContainer.querySelectorAll('tbody tr');
                        rows.forEach(row => {
                            const text = (row.textContent || '').toLowerCase();
                            row.classList.toggle('hidden', query !== '' && !text.includes(query));
                        });
                    }
                });
            }
        });
    </script>
    @endpush
</x-layouts.app>
