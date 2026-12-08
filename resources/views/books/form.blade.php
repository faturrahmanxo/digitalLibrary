<x-layouts.app :title="$isEdit ? 'Edit Buku — ' . $book->title : 'Tambah Buku'">
    <x-slot:breadcrumbs>
        <a href="{{ route('dashboard') }}" class="hover:text-ink">Dashboard</a>
        <span class="mx-1.5">/</span>
        <a href="{{ route('books.index') }}" class="hover:text-ink">Data Buku</a>
        <span class="mx-1.5">/</span>
        <span class="font-medium text-ink">{{ $isEdit ? 'Edit Buku' : 'Tambah Buku' }}</span>
    </x-slot:breadcrumbs>

    @php
        $shelves = $shelves ?? \App\Models\Shelf::orderBy('name')->get();
        $publishers = $publishers ?? \App\Models\Publisher::orderBy('name')->get();
        $currentType = old('collection_type', $book->collection_type ?? 'physical');
        $currentStatus = old('status', $book->status ?? 'active');
        $totalCopies = (int) old('total_copies', old('stock_total', $book->total_copies ?? $book->stock_total ?? 1));
        $availableCopies = (int) ($book->available_copies ?? $book->stock_available ?? $totalCopies);
        $borrowedCopies = (int) ($book->borrowed_copies ?? $book->stock_on_loan ?? 0);
        $reservedCopies = (int) ($book->reserved_copies ?? 0);
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl sm:text-[28px] font-bold text-ink leading-tight">
            {{ $isEdit ? 'Edit Koleksi Buku' : 'Tambah Buku Baru' }}
        </h1>
        <p class="mt-1 text-sm text-text-muted">
            {{ $isEdit ? 'Perbarui informasi katalog, jenis koleksi, lokasi rak, atau tautan digital.' : 'Kelola penambahan koleksi buku fisik atau pustaka digital (e-book) ke dalam sistem katalog Litera.' }}
        </p>
    </div>

    <!-- 08. CREATE & EDIT BOOK — SPLIT LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-start">
        <!-- ================================================= -->
        <!-- LEFT PANEL: COVER & PREVIEW (Compact)             -->
        <!-- ================================================= -->
        <div class="lg:col-span-3 space-y-4 lg:sticky lg:top-24">
            <div class="bg-surface rounded-card border border-line p-4 shadow-xs space-y-3.5">
                <div class="flex items-center justify-between border-b border-line pb-2.5">
                    <h2 class="text-sm font-bold text-ink flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-brand-600 dark:text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Cover Buku</span>
                    </h2>
                    <span id="preview-type-badge" class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-brand-50 text-brand-700 dark:bg-brand-900/40 dark:text-brand-400 border border-brand-200 dark:border-brand-500/30">
                        {{ $currentType === 'physical' ? 'Buku Fisik' : ($currentType === 'novel' ? 'Novel' : 'E-book') }}
                    </span>
                </div>

                <!-- Live Cover Preview Box -->
                <div class="flex flex-col items-center">
                    <div id="cover-preview-wrapper" class="w-full max-w-[160px] aspect-[2/3] rounded-xl border-2 {{ $errors->has('cover') ? 'border-danger-fg ring-2 ring-danger-fg/40' : 'border-dashed border-line' }} bg-surface-soft/60 relative overflow-hidden shadow-sm flex items-center justify-center transition-all duration-200">
                        @if ($book->cover_path)
                            <img id="cover-preview-img" src="{{ asset('storage/' . $book->cover_path) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                            <div id="cover-preview-placeholder" class="hidden text-center p-3">
                                <svg class="w-10 h-10 mx-auto text-text-muted mb-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <span class="text-[11px] text-text-muted">Pilih cover buku</span>
                            </div>
                        @else
                            <img id="cover-preview-img" src="" alt="Pratinjau Cover" class="w-full h-full object-cover hidden">
                            <div id="cover-preview-placeholder" class="text-center p-3">
                                <div class="w-10 h-10 mx-auto rounded-full bg-brand-50 dark:bg-brand-900/40 text-brand-600 dark:text-brand-400 flex items-center justify-center mb-1.5">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                <p class="text-xs font-semibold text-ink">Belum Ada Sampul</p>
                                <p class="text-[10px] text-text-muted mt-0.5">JPG, PNG, atau WEBP</p>
                            </div>
                        @endif
                    </div>

                    <button type="button" id="btn-trigger-cover-upload" class="mt-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-control border border-line bg-surface text-xs font-semibold text-ink hover:bg-surface-soft hover:border-brand-500/40 transition-colors shadow-xs cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <span>{{ $book->cover_path ? 'Ganti Sampul Buku' : 'Pilih Sampul Buku' }}</span>
                    </button>
                    @error('cover')
                        <p class="mt-1.5 text-xs font-medium text-danger-fg text-center">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-[10px] text-text-muted text-center">Rasio 2:3 disarankan. Maks. 2MB.</p>
                </div>

                <!-- Status Badge Preview -->
                <div class="pt-2.5 border-t border-line flex items-center justify-between text-[11px]">
                    <span class="text-text-muted font-medium">Status Katalog:</span>
                    <span id="preview-status-badge" class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full font-semibold {{ $currentStatus === 'active' ? 'bg-success-bg text-success-fg border border-success-fg/20' : 'bg-surface-soft text-text-muted border border-line' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $currentStatus === 'active' ? 'bg-success-fg' : 'bg-text-muted' }}"></span>
                        <span id="preview-status-text">{{ $currentStatus === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- ================================================= -->
        <!-- RIGHT PANEL: REUSABLE BOOK FORM (Compact)         -->
        <!-- ================================================= -->
        <div class="lg:col-span-9">
            @if ($errors->any())
                <div class="mb-4 p-3.5 rounded-2xl bg-danger-bg border border-danger-fg/30 text-danger-fg text-xs animate-fade-in-up shadow-xs">
                    <div class="flex items-center gap-2 font-bold mb-1">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span>Gagal Menyimpan Perubahan:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $isEdit ? route('books.update', $book) : route('books.store') }}" enctype="multipart/form-data" class="bg-surface rounded-card border border-line p-4 sm:p-5 shadow-xs space-y-5" novalidate>
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <!-- Hidden file input triggered by preview button -->
                <input
                    id="cover"
                    name="cover"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="sr-only"
                >

                <!-- Step Tabs Indicator (Non-clickable, navigasi hanya lewat tombol bawah) -->
                <div class="mb-4 flex items-center justify-between border-b border-line pb-3.5 select-none">
                    <div class="flex items-center gap-2 sm:gap-3 w-full">
                        <div
                            id="btn-step-1"
                            class="flex-1 flex items-center gap-2.5 p-2 sm:p-2.5 rounded-xl border border-brand-500/30 bg-brand-50/50 dark:bg-brand-950/40 text-left transition-all"
                        >
                            <span id="badge-step-1" class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-brand-600 text-white font-mono font-bold text-xs flex items-center justify-center shrink-0 shadow-xs">
                                1
                            </span>
                            <div class="min-w-0">
                                <p class="text-[10px] font-mono uppercase tracking-wider text-text-muted">Tahap 1</p>
                                <p id="title-step-1" class="text-xs font-bold text-ink truncate">Informasi &amp; Sinopsis</p>
                            </div>
                        </div>

                        <div class="w-4 sm:w-6 h-[1px] bg-line shrink-0"></div>

                        <div
                            id="btn-step-2"
                            class="flex-1 flex items-center gap-2.5 p-2 sm:p-2.5 rounded-xl border border-line bg-surface-soft/40 text-left transition-all opacity-50"
                        >
                            <span id="badge-step-2" class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-surface-soft border border-line text-text-muted font-mono font-normal text-xs flex items-center justify-center shrink-0">
                                2
                            </span>
                            <div class="min-w-0">
                                <p class="text-[10px] font-mono uppercase tracking-wider text-text-muted">Tahap 2</p>
                                <p id="title-step-2" class="text-xs font-semibold text-text-muted truncate">Detail Buku</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================================================= -->
                <!-- STEP 1: INFORMASI DASAR & SINOPSIS               -->
                <!-- ================================================= -->
                <div id="step-1-container" class="space-y-4">
                    <div>
                        <h2 class="text-base font-bold text-ink">Informasi Utama &amp; Sinopsis</h2>
                        <p class="text-xs text-text-muted mt-0.5">Lengkapi identitas umum buku, kategori, penulis, dan ringkasan isi buku.</p>
                    </div>

                    <!-- Common Field: Judul Buku -->
                    <div>
                        <label for="title" class="block text-sm font-semibold text-ink mb-1.5">
                            Judul Buku <span class="text-danger-fg" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            required
                            value="{{ old('title', $book->title) }}"
                            aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}"
                            placeholder="Contoh: Gadis Kretek / Filosofi Teras"
                            class="w-full min-h-11 px-3.5 py-2 rounded-control border {{ $errors->has('title') ? 'border-danger-fg ring-1 ring-danger-fg' : 'border-line' }} bg-surface text-ink text-sm focus:outline-2 focus:outline-focus"
                        >
                        @error('title')
                            <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Common Field: Jenis Koleksi -->
                        <div>
                            <label for="collection_type" class="block text-sm font-semibold text-ink mb-1.5">
                                Jenis Koleksi <span class="text-danger-fg" aria-hidden="true">*</span>
                            </label>
                            <x-custom-select
                                name="collection_type"
                                id="collection_type"
                                :selected="in_array($currentType, ['ebook', 'e-book', 'novel'], true) ? 'ebook' : 'physical'"
                                placeholder="Pilih Jenis Koleksi"
                                :required="true"
                                :options="[
                                    ['value' => 'physical', 'label' => 'Buku Fisik (Inventaris Perpustakaan)'],
                                    ['value' => 'ebook', 'label' => 'E-book (Pustaka Digital)'],
                                ]"
                            />
                            @error('collection_type')
                                <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Common Field: Kategori (Searchable & Creatable Select) -->
                        <div>
                            <label for="category_id" class="block text-sm font-semibold text-ink mb-1.5">
                                Kategori <span class="text-danger-fg" aria-hidden="true">*</span>
                            </label>
                            <x-searchable-select
                                name="category_id"
                                id="category_id"
                                :options="$categories"
                                :selected="old('category_id', $book->category_id)"
                                placeholder="Pilih Kategori"
                                searchPlaceholder="Cari atau buat kategori..."
                                :creatable="true"
                                :createUrl="route('categories.store')"
                                createLabel="Kategori"
                                :required="true"
                            />
                            @error('category_id')
                                <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Common Field: Penulis -->
                        <div>
                            <label for="author" class="block text-sm font-semibold text-ink mb-1.5">
                                Penulis <span class="text-danger-fg" aria-hidden="true">*</span>
                            </label>
                            <input
                                id="author"
                                name="author"
                                type="text"
                                required
                                value="{{ old('author', $book->author) }}"
                                placeholder="Nama penulis atau pengarang"
                                class="w-full min-h-11 px-3.5 py-2 rounded-control border {{ $errors->has('author') ? 'border-danger-fg ring-1 ring-danger-fg' : 'border-line' }} bg-surface text-ink text-sm focus:outline-2 focus:outline-focus"
                            >
                            @error('author')
                                <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Common Field: Penerbit (Searchable & Creatable Select) -->
                        <div>
                            <label for="publisher_id" class="block text-sm font-semibold text-ink mb-1.5">
                                Penerbit <span class="text-xs text-text-muted font-normal">(Opsional)</span>
                            </label>
                            <x-searchable-select
                                name="publisher_id"
                                id="publisher_id"
                                :options="$publishers"
                                :selected="old('publisher_id', $book->publisher_id)"
                                placeholder="Pilih Penerbit"
                                searchPlaceholder="Cari atau buat penerbit..."
                                :creatable="true"
                                :createUrl="route('publishers.store')"
                                createLabel="Penerbit"
                            />
                            <input
                                type="hidden"
                                name="publisher"
                                id="publisher_fallback"
                                value="{{ old('publisher', $book->publisher) }}"
                            >
                            @error('publisher_id')
                                <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Common Field: Tahun Terbit (Wajib) -->
                        <div>
                            <label for="publication_year" class="block text-sm font-semibold text-ink mb-1.5">
                                Tahun Terbit <span class="text-danger-fg" aria-hidden="true">*</span>
                            </label>
                            <input
                                id="publication_year"
                                name="publication_year"
                                type="number"
                                required
                                min="1000"
                                max="2100"
                                value="{{ old('publication_year', $book->publication_year) }}"
                                aria-invalid="{{ $errors->has('publication_year') ? 'true' : 'false' }}"
                                placeholder="Contoh: 2024"
                                class="w-full min-h-11 px-3.5 py-2 rounded-control border {{ $errors->has('publication_year') ? 'border-danger-fg ring-1 ring-danger-fg' : 'border-line' }} bg-surface text-ink text-sm tabular-nums focus:outline-2 focus:outline-focus"
                            >
                            @error('publication_year')
                                <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Common Field: Status Aktif / Nonaktif -->
                        <div>
                            <label for="status" class="block text-sm font-semibold text-ink mb-1.5">
                                Status Publikasi Katalog <span class="text-danger-fg" aria-hidden="true">*</span>
                            </label>
                            <x-custom-select
                                name="status"
                                id="status"
                                :selected="$currentStatus"
                                placeholder="Pilih Status"
                                :options="[
                                    ['value' => 'active', 'label' => 'Aktif (Tampil di Katalog)'],
                                    ['value' => 'inactive', 'label' => 'Nonaktif (Disembunyikan)'],
                                ]"
                            />
                            @error('status')
                                <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Common Field: Sinopsis / Deskripsi Buku -->
                    <div>
                        <label for="synopsis" class="block text-sm font-semibold text-ink mb-1.5">
                            Sinopsis / Ringkasan Buku
                        </label>
                        <textarea
                            id="synopsis"
                            name="synopsis"
                            rows="5"
                            placeholder="Tuliskan sinopsis atau gambaran isi buku ini untuk informasi pembaca..."
                            class="w-full px-3.5 py-2.5 rounded-control border {{ $errors->has('synopsis') ? 'border-danger-fg ring-1 ring-danger-fg' : 'border-line' }} bg-surface text-ink text-sm focus:outline-2 focus:outline-focus leading-relaxed"
                        >{{ old('synopsis', $book->synopsis ?: $book->description) }}</textarea>
                        <input type="hidden" name="description" id="description_mirror" value="{{ old('description', $book->description ?: $book->synopsis) }}">
                        @error('synopsis')
                            <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol Navigasi Step 1 -->
                    <div class="pt-4 border-t border-line flex items-center justify-between gap-3">
                        <a href="{{ route('books.index') }}" class="min-h-9 inline-flex items-center justify-center px-4 py-2 rounded-control border border-line bg-surface text-xs font-semibold text-ink hover:bg-surface-soft transition-colors">
                            Batal
                        </a>
                        <button
                            type="button"
                            id="btn-goto-step-2"
                            class="min-h-9 inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-control bg-brand-600 hover:bg-brand-700 text-xs font-semibold text-white shadow-xs transition-colors cursor-pointer"
                        >
                            <span>Selanjutnya</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- ================================================= -->
                <!-- STEP 2: DETAIL BUKU                               -->
                <!-- ================================================= -->
                <div id="step-2-container" class="space-y-6 hidden">
                    <!-- Section Detail Bibliografi (Opsional untuk Fisik & E-book) -->
                    <div id="section-bibliography" class="rounded-2xl border border-line bg-surface-soft/30 p-5 space-y-4">
                        <div>
                            <h3 class="text-sm font-normal uppercase tracking-wider text-text-muted font-fira font-mono">
                                Detail Bibliografi
                            </h3>
                            <p class="text-xs text-text-muted mt-0.5">Semua kolom bersifat opsional. Hanya detail yang diisi yang akan ditampilkan.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- ISBN -->
                            <div>
                                <label for="isbn" class="block text-xs font-semibold uppercase tracking-wider text-text-muted font-fira font-mono mb-1.5">
                                    ISBN <span class="text-text-muted font-normal text-[11px] font-sans">(Opsional)</span>
                                </label>
                                <input
                                    id="isbn"
                                    name="isbn"
                                    type="text"
                                    value="{{ old('isbn', $book->isbn) }}"
                                    placeholder="Contoh: 978-602-0000-00-0"
                                    class="w-full min-h-11 px-3.5 py-2 rounded-control border {{ $errors->has('isbn') ? 'border-danger-fg' : 'border-line' }} bg-surface text-ink text-sm font-mono focus:outline-2 focus:outline-focus"
                                >
                                @error('isbn')
                                    <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Bahasa (IND / ENG) -->
                            <div>
                                <label for="language" class="block text-xs font-semibold uppercase tracking-wider text-text-muted font-fira font-mono mb-1.5">
                                    Bahasa <span class="text-text-muted font-normal text-[11px] font-sans">(Opsional)</span>
                                </label>
                                <x-custom-select
                                    name="language"
                                    id="language"
                                    :selected="old('language', $book->language)"
                                    placeholder="-- Pilih Bahasa --"
                                    :options="[
                                        ['value' => '', 'label' => '-- Tidak Ditentukan --'],
                                        ['value' => 'IND', 'label' => 'IND (Bahasa Indonesia)'],
                                        ['value' => 'ENG', 'label' => 'ENG (English)'],
                                    ]"
                                />
                                @error('language')
                                    <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Edisi -->
                            <div>
                                <label for="edition" class="block text-xs font-semibold uppercase tracking-wider text-text-muted font-fira font-mono mb-1.5">
                                    Edisi <span class="text-text-muted font-normal text-[11px] font-sans">(Opsional)</span>
                                </label>
                                <input
                                    id="edition"
                                    name="edition"
                                    type="text"
                                    value="{{ old('edition', $book->edition) }}"
                                    placeholder="Contoh: Ed 1 / Edisi Revisi"
                                    class="w-full min-h-11 px-3.5 py-2 rounded-control border {{ $errors->has('edition') ? 'border-danger-fg' : 'border-line' }} bg-surface text-ink text-sm font-mono focus:outline-2 focus:outline-focus"
                                >
                                @error('edition')
                                    <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- No. DDC (Khusus Buku Fisik) -->
                            <div class="physical-only-bib {{ $currentType === 'physical' ? '' : 'hidden' }}">
                                <label for="ddc_number" class="block text-xs font-semibold uppercase tracking-wider text-text-muted font-fira font-mono mb-1.5">
                                    No. DDC <span class="text-text-muted font-normal text-[11px] font-sans">(Opsional)</span>
                                </label>
                                <input
                                    id="ddc_number"
                                    name="ddc_number"
                                    type="text"
                                    value="{{ old('ddc_number', $book->ddc_number ?? $book->ddc) }}"
                                    placeholder="Contoh: 330 Jam e / 813.54"
                                    class="w-full min-h-11 px-3.5 py-2 rounded-control border {{ $errors->has('ddc_number') ? 'border-danger-fg' : 'border-line' }} bg-surface text-ink text-sm font-mono focus:outline-2 focus:outline-focus"
                                >
                                @error('ddc_number')
                                    <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Fisik (Deskripsi Fisik, Khusus Buku Fisik) -->
                            <div class="physical-only-bib {{ $currentType === 'physical' ? '' : 'hidden' }}">
                                <label for="physical_description" class="block text-xs font-semibold uppercase tracking-wider text-text-muted font-fira font-mono mb-1.5">
                                    Fisik <span class="text-text-muted font-normal text-[11px] font-sans">(Opsional)</span>
                                </label>
                                <input
                                    id="physical_description"
                                    name="physical_description"
                                    type="text"
                                    value="{{ old('physical_description', $book->physical_description) }}"
                                    placeholder="Contoh: 23 cm / 312 hlm"
                                    class="w-full min-h-11 px-3.5 py-2 rounded-control border {{ $errors->has('physical_description') ? 'border-danger-fg' : 'border-line' }} bg-surface text-ink text-sm font-mono focus:outline-2 focus:outline-focus"
                                >
                                @error('physical_description')
                                    <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                <!-- ================================================= -->
                <!-- DYNAMIC SECTION: PHYSICAL BOOK INVENTORY          -->
                <!-- ================================================= -->
                <div id="section-physical-book" class="{{ $currentType === 'physical' ? 'block' : 'hidden' }} pt-5 border-t border-line space-y-5">
                    <div>
                        <h3 class="text-base font-bold text-ink">Inventaris &amp; Lokasi Fisik</h3>
                        <p class="text-xs text-text-muted mt-0.5">Tentukan rak penyimpanan dan stok eksemplar buku di perpustakaan.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Rak Buku (Searchable & Creatable Select) -->
                        <div>
                            <label for="shelf_id" class="block text-sm font-semibold text-ink mb-1.5">
                                Rak Buku <span class="text-danger-fg" aria-hidden="true">*</span>
                            </label>
                            <x-searchable-select
                                name="shelf_id"
                                id="shelf_id"
                                :options="$shelves->map(fn($s) => ['id' => $s->id, 'label' => $s->name . ' (' . $s->code . ')' . (filled($s->location) ? ' - ' . $s->location : '')])"
                                :selected="old('shelf_id', $book->shelf_id)"
                                placeholder="Pilih Rak Buku"
                                searchPlaceholder="Cari atau buat rak..."
                                :creatable="true"
                                :createUrl="route('shelves.store')"
                                createLabel="Rak"
                            />
                            @error('shelf_id')
                                <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Total Copies / Jumlah Eksemplar -->
                        <div>
                            <label for="total_copies" class="block text-sm font-semibold text-ink mb-1.5">
                                Jumlah Eksemplar (Total) <span class="text-danger-fg" aria-hidden="true">*</span>
                            </label>
                            <input
                                id="total_copies"
                                name="total_copies"
                                type="number"
                                min="{{ $isEdit ? $borrowedCopies : 0 }}"
                                step="1"
                                value="{{ $totalCopies }}"
                                placeholder="1"
                                class="w-full min-h-11 px-3.5 py-2 rounded-control border {{ $errors->has('total_copies') || $errors->has('stock_total') ? 'border-danger-fg' : 'border-line' }} bg-surface text-ink text-sm tabular-nums focus:outline-2 focus:outline-focus"
                            >
                            {{-- Sync legacy stock_total field for backend controller compatibility --}}
                            <input type="hidden" name="stock_total" id="stock_total_sync" value="{{ $totalCopies }}">

                            <p class="mt-1 text-xs text-text-muted">
                                @if ($isEdit)
                                    Sedang dipinjam: <strong class="text-ink">{{ $borrowedCopies }} eksemplar</strong>. Total eksemplar tidak boleh lebih kecil dari jumlah pinjaman aktif.
                                @else
                                    Buku baru akan memiliki stok tersedia sama dengan jumlah total eksemplar.
                                @endif
                            </p>
                            @error('total_copies')
                                <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                            @enderror
                            @error('stock_total')
                                <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- ================================================= -->
                <!-- DYNAMIC SECTION: E-BOOK & DIGITAL NOVEL LINKS     -->
                <!-- ================================================= -->
                <div id="section-ebook-links" class="{{ $currentType !== 'physical' ? 'block' : 'hidden' }} space-y-4">
                    <h3 class="text-base font-bold text-ink">Akses Digital E-book</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Link Baca Online -->
                        <div>
                            <label for="read_url" class="block text-sm font-semibold text-ink mb-1.5">
                                Link Baca Online
                            </label>
                            <input
                                id="read_url"
                                name="read_url"
                                type="url"
                                value="{{ old('read_url', $book->read_url) }}"
                                placeholder="https://example.com/baca/buku-ini"
                                class="w-full min-h-11 px-3.5 py-2 rounded-control border {{ $errors->has('read_url') ? 'border-danger-fg' : 'border-line' }} bg-surface text-ink text-sm focus:outline-2 focus:outline-focus"
                            >
                            @error('read_url')
                                <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Link Unduh File -->
                        <div>
                            <label for="download_url" class="block text-sm font-semibold text-ink mb-1.5">
                                Link Unduh E-book
                            </label>
                            <input
                                id="download_url"
                                name="download_url"
                                type="url"
                                value="{{ old('download_url', $book->download_url) }}"
                                placeholder="https://example.com/unduh/file.pdf"
                                class="w-full min-h-11 px-3.5 py-2 rounded-control border {{ $errors->has('download_url') ? 'border-danger-fg' : 'border-line' }} bg-surface text-ink text-sm focus:outline-2 focus:outline-focus"
                            >
                            @error('download_url')
                                <p class="mt-1.5 text-xs font-medium text-danger-fg">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- ================================================= -->
                <!-- DYNAMIC SECTION: NOVEL, SERIES & VOLUME SUPPORT   -->
                <!-- ================================================= -->
                @php
                    $hasSeriesData = filled(old('series_title', $book->series_title)) || filled(old('series_id', $book->series_id)) || filled(old('volume_number', $book->volume_number)) || filled(old('volume_label', $book->volume_label));
                    $initialSeriesType = old('series_type', $hasSeriesData ? 'series' : 'standalone');
                    $seriesOptions = [['value' => '', 'label' => 'Buku Volume Pertama (Tanpa Induk)']];
                    foreach ($seriesCandidates ?? [] as $cand) {
                        $seriesOptions[] = ['value' => (string) $cand->id, 'label' => $cand->title . ' (' . $cand->author . ')'];
                    }
                @endphp
                <div id="section-novel-series" class="pt-5 border-t border-line space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h3 class="text-sm font-bold text-ink">Seri &amp; Volume</h3>

                        <!-- Segmented Switcher: Tunggal vs Berseri -->
                        <div class="inline-flex rounded-control border border-line bg-surface-soft p-1 text-xs font-semibold shrink-0">
                            <button
                                type="button"
                                id="btn-novel-standalone"
                                class="px-3.5 py-1.5 rounded-control transition-colors cursor-pointer {{ $initialSeriesType === 'standalone' ? 'bg-surface text-ink shadow-xs' : 'text-text-muted hover:text-ink' }}"
                            >
                                Tunggal
                            </button>
                            <button
                                type="button"
                                id="btn-novel-series"
                                class="px-3.5 py-1.5 rounded-control transition-colors cursor-pointer {{ $initialSeriesType === 'series' ? 'bg-brand-600 text-white shadow-xs' : 'text-text-muted hover:text-ink' }}"
                            >
                                Berseri
                            </button>
                        </div>
                        <input type="hidden" name="series_type" id="series_type_input" value="{{ $initialSeriesType }}">
                    </div>

                    <!-- Series Fields Container (Simpel) -->
                    <div id="series-fields-container" class="{{ $initialSeriesType === 'series' ? 'block' : 'hidden' }} grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                        <div>
                            <label for="series_title" class="block text-xs font-semibold text-ink mb-1.5">
                                Nama Seri
                            </label>
                            <input
                                id="series_title"
                                name="series_title"
                                type="text"
                                value="{{ old('series_title', $book->series_title) }}"
                                placeholder="Contoh: Laskar Pelangi, Bumi Series"
                                class="w-full min-h-11 px-3.5 py-2 rounded-control border border-line bg-surface text-ink text-sm focus:outline-2 focus:outline-focus"
                            >
                        </div>

                        <div>
                            <label for="series_id" class="block text-xs font-semibold text-ink mb-1.5">
                                Induk Seri Buku
                            </label>
                            <x-custom-select
                                name="series_id"
                                id="series_id"
                                :selected="old('series_id', $book->series_id)"
                                placeholder="Buku Volume Pertama (Tanpa Induk)"
                                :options="$seriesOptions"
                            />
                        </div>

                        <div>
                            <label for="volume_number" class="block text-xs font-semibold text-ink mb-1.5">
                                Nomor Volume
                            </label>
                            <input
                                id="volume_number"
                                name="volume_number"
                                type="number"
                                min="1"
                                step="1"
                                value="{{ old('volume_number', $book->volume_number) }}"
                                placeholder="1, 2, 3..."
                                class="w-full min-h-11 px-3.5 py-2 rounded-control border border-line bg-surface text-ink text-sm tabular-nums focus:outline-2 focus:outline-focus"
                            >
                        </div>

                        <div>
                            <label for="volume_label" class="block text-xs font-semibold text-ink mb-1.5">
                                Label Volume
                            </label>
                            <input
                                id="volume_label"
                                name="volume_label"
                                type="text"
                                value="{{ old('volume_label', $book->volume_label) }}"
                                placeholder="Contoh: Volume 1, Bagian 2"
                                class="w-full min-h-11 px-3.5 py-2 rounded-control border border-line bg-surface text-ink text-sm focus:outline-2 focus:outline-focus"
                            >
                        </div>
                    </div>
                </div>

                    <!-- Step 2 Navigation & Action Buttons -->
                    <div class="pt-4 border-t border-line flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                        <button
                            type="button"
                            id="btn-back-to-step-1"
                            class="min-h-9 inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-control border border-line bg-surface text-xs font-semibold text-ink hover:bg-surface-soft transition-colors cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>Kembali</span>
                        </button>

                        <div class="flex items-center justify-end gap-2.5">
                            <a href="{{ route('books.index') }}" class="min-h-9 inline-flex items-center justify-center px-4 py-2 rounded-control border border-line bg-surface text-xs font-semibold text-ink hover:bg-surface-soft transition-colors">
                                Batal
                            </a>
                            <button type="submit" class="min-h-9 inline-flex items-center justify-center px-5 py-2 rounded-control bg-brand-600 hover:bg-brand-700 text-xs font-semibold text-white shadow-xs transition-colors cursor-pointer">
                                {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Buku' }}
                            </button>
                        </div>
                    </div>
                </div> <!-- End step-2-container -->
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ==========================================
            // MULTI-STEP NAVIGATION LOGIC (STEP 1 & STEP 2)
            // ==========================================
            const step1Container = document.getElementById('step-1-container');
            const step2Container = document.getElementById('step-2-container');
            const btnStep1 = document.getElementById('btn-step-1');
            const btnStep2 = document.getElementById('btn-step-2');
            const badgeStep1 = document.getElementById('badge-step-1');
            const badgeStep2 = document.getElementById('badge-step-2');
            const titleStep1 = document.getElementById('title-step-1');
            const titleStep2 = document.getElementById('title-step-2');
            const btnGotoStep2 = document.getElementById('btn-goto-step-2');
            const btnBackToStep1 = document.getElementById('btn-back-to-step-1');

            let currentActiveStep = {{ ($errors->has('isbn') || $errors->has('ddc_number') || $errors->has('edition') || $errors->has('physical_description') || $errors->has('shelf_id') || $errors->has('total_copies') || $errors->has('stock_total') || $errors->has('read_url') || $errors->has('download_url')) ? 2 : 1 }};
            let step2Unlocked = currentActiveStep === 2;

            function showStep(stepNumber) {
                currentActiveStep = stepNumber;
                if (stepNumber === 1) {
                    step1Container.classList.remove('hidden');
                    step2Container.classList.add('hidden');

                    btnStep1.className = 'flex-1 flex items-center gap-2.5 p-2 sm:p-2.5 rounded-xl border border-brand-500/30 bg-brand-50/50 dark:bg-brand-950/40 text-left transition-all';
                    badgeStep1.className = 'w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-brand-600 text-white font-mono font-bold text-xs flex items-center justify-center shrink-0 shadow-xs';
                    titleStep1.className = 'text-xs font-bold text-ink truncate';

                    btnStep2.className = 'flex-1 flex items-center gap-2.5 p-2 sm:p-2.5 rounded-xl border border-line bg-surface-soft/40 text-left transition-all opacity-50';
                    badgeStep2.className = 'w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-surface-soft border border-line text-text-muted font-mono font-normal text-xs flex items-center justify-center shrink-0';
                    titleStep2.className = 'text-xs font-semibold text-text-muted truncate';
                } else {
                    step1Container.classList.add('hidden');
                    step2Container.classList.remove('hidden');

                    btnStep1.className = 'flex-1 flex items-center gap-2.5 p-2 sm:p-2.5 rounded-xl border border-line bg-surface-soft/40 text-left transition-all opacity-60';
                    badgeStep1.className = 'w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-surface-soft border border-line text-text-muted font-mono font-normal text-xs flex items-center justify-center shrink-0';
                    titleStep1.className = 'text-xs font-semibold text-text-muted truncate';

                    btnStep2.className = 'flex-1 flex items-center gap-2.5 p-2 sm:p-2.5 rounded-xl border border-brand-500/30 bg-brand-50/50 dark:bg-brand-950/40 text-left transition-all';
                    badgeStep2.className = 'w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-brand-600 text-white font-mono font-bold text-xs flex items-center justify-center shrink-0 shadow-xs';
                    titleStep2.className = 'text-xs font-bold text-ink truncate';
                }
            }

            // Validate Step 1 before proceeding
            function validateStep1() {
                const titleInput = document.getElementById('title');
                const authorInput = document.getElementById('author');
                const yearInput = document.getElementById('publication_year');

                if (titleInput && !titleInput.checkValidity()) {
                    titleInput.reportValidity();
                    return false;
                }
                if (authorInput && !authorInput.checkValidity()) {
                    authorInput.reportValidity();
                    return false;
                }
                if (yearInput && !yearInput.checkValidity()) {
                    yearInput.reportValidity();
                    return false;
                }
                return true;
            }

            if (btnGotoStep2) {
                btnGotoStep2.addEventListener('click', function () {
                    if (validateStep1()) {
                        step2Unlocked = true;
                        showStep(2);
                        step2Container.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            }

            if (btnBackToStep1) {
                btnBackToStep1.addEventListener('click', function () {
                    showStep(1);
                    step1Container.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            }

            // Initial render
            showStep(currentActiveStep);

            const collectionTypeSelect = document.getElementById('collection_type');
            const sectionBibliography = document.getElementById('section-bibliography');
            const sectionPhysical = document.getElementById('section-physical-book');
            const sectionEbook = document.getElementById('section-ebook-links');
            const sectionNovelSeries = document.getElementById('section-novel-series');
            const previewTypeBadge = document.getElementById('preview-type-badge');
            const previewStockPanel = document.getElementById('preview-stock-panel');
            const previewDigitalPanel = document.getElementById('preview-digital-panel');

            const statusSelect = document.getElementById('status');
            const previewStatusText = document.getElementById('preview-status-text');
            const previewStatusBadge = document.getElementById('preview-status-badge');

            const totalCopiesInput = document.getElementById('total_copies');
            const stockTotalSync = document.getElementById('stock_total_sync');
            const previewStockTotal = document.getElementById('preview-stock-total');
            const previewStockAvailable = document.getElementById('preview-stock-available');

            const synopsisTextarea = document.getElementById('synopsis');
            const descriptionMirror = document.getElementById('description_mirror');

            const publisherSelect = document.getElementById('publisher_id');
            const publisherFallback = document.getElementById('publisher_fallback');

            // Cover upload trigger & preview
            const coverInput = document.getElementById('cover');
            const uploadTriggerBtn = document.getElementById('btn-trigger-cover-upload');
            const previewImg = document.getElementById('cover-preview-img');
            const previewPlaceholder = document.getElementById('cover-preview-placeholder');

            if (uploadTriggerBtn && coverInput) {
                uploadTriggerBtn.addEventListener('click', () => coverInput.click());
            }

            if (coverInput) {
                coverInput.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            if (previewImg) {
                                previewImg.src = e.target.result;
                                previewImg.classList.remove('hidden');
                            }
                            if (previewPlaceholder) {
                                previewPlaceholder.classList.add('hidden');
                            }
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            // Sync collection type changes
            function updateCollectionType() {
                const type = collectionTypeSelect.value;
                const isPhysical = type === 'physical';

                document.querySelectorAll('.physical-only-bib').forEach(el => {
                    el.classList.toggle('hidden', !isPhysical);
                });
                if (sectionPhysical) sectionPhysical.classList.toggle('hidden', !isPhysical);
                if (sectionEbook) sectionEbook.classList.toggle('hidden', isPhysical);
                if (previewStockPanel) previewStockPanel.classList.toggle('hidden', !isPhysical);
                if (previewDigitalPanel) previewDigitalPanel.classList.toggle('hidden', isPhysical);

                if (previewTypeBadge) {
                    previewTypeBadge.textContent = isPhysical ? 'Buku Fisik' : 'E-book';
                }
            }

            if (collectionTypeSelect) {
                collectionTypeSelect.addEventListener('change', updateCollectionType);
                updateCollectionType();
            }

            // Novel format switcher (Novel Tunggal vs Novel Berseri)
            const btnNovelStandalone = document.getElementById('btn-novel-standalone');
            const btnNovelSeries = document.getElementById('btn-novel-series');
            const seriesFieldsContainer = document.getElementById('series-fields-container');
            const seriesTypeInput = document.getElementById('series_type_input');

            function setNovelFormat(format) {
                if (!seriesFieldsContainer || !seriesTypeInput) return;
                seriesTypeInput.value = format;
                if (format === 'series') {
                    seriesFieldsContainer.classList.remove('hidden');
                    if (btnNovelSeries) {
                        btnNovelSeries.className = 'px-3 py-1 rounded-control transition-colors cursor-pointer bg-brand-600 text-white shadow-xs';
                    }
                    if (btnNovelStandalone) {
                        btnNovelStandalone.className = 'px-3 py-1 rounded-control transition-colors cursor-pointer text-text-muted hover:text-ink';
                    }
                } else {
                    seriesFieldsContainer.classList.add('hidden');
                    if (btnNovelStandalone) {
                        btnNovelStandalone.className = 'px-3 py-1 rounded-control transition-colors cursor-pointer bg-surface text-ink shadow-xs';
                    }
                    if (btnNovelSeries) {
                        btnNovelSeries.className = 'px-3 py-1 rounded-control transition-colors cursor-pointer text-text-muted hover:text-ink';
                    }
                }
            }

            if (btnNovelStandalone && btnNovelSeries) {
                btnNovelStandalone.addEventListener('click', () => setNovelFormat('standalone'));
                btnNovelSeries.addEventListener('click', () => setNovelFormat('series'));
            }

            // Status select preview sync
            if (statusSelect && previewStatusText && previewStatusBadge) {
                statusSelect.addEventListener('change', function () {
                    const isActive = this.value === 'active';
                    previewStatusText.textContent = isActive ? 'Aktif' : 'Nonaktif';
                    if (isActive) {
                        previewStatusBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full font-semibold bg-success-bg text-success-fg border border-success-fg/20';
                    } else {
                        previewStatusBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full font-semibold bg-surface-soft text-text-muted border border-line';
                    }
                });
            }

            // Stock input live updates
            if (totalCopiesInput) {
                totalCopiesInput.addEventListener('input', function () {
                    const val = parseInt(this.value, 10) || 0;
                    if (stockTotalSync) stockTotalSync.value = val;
                    if (previewStockTotal) previewStockTotal.textContent = val;
                    // On create, available copies matches total copies
                    @if (!$isEdit)
                        if (previewStockAvailable) previewStockAvailable.textContent = val;
                    @endif
                });
            }

            // Synopsis & description mirror
            if (synopsisTextarea && descriptionMirror) {
                synopsisTextarea.addEventListener('input', function () {
                    descriptionMirror.value = this.value;
                });
            }

            // Publisher fallback mirror
            if (publisherSelect && publisherFallback) {
                publisherSelect.addEventListener('change', function () {
                    const opt = this.options[this.selectedIndex];
                    if (opt && opt.value) {
                        publisherFallback.value = opt.text;
                    }
                });
            }
        });
    </script>
    @endpush
</x-layouts.app>
