@props([
    'book',
    'href' => null,
    'admin' => false,
])

@php
    $href = $href ?? ($admin ? route('books.manage', $book) : route('books.show', $book));
    $coverUrl = filled($book->cover_path) ? asset('storage/' . $book->cover_path) : null;
    $hasCover = filled($coverUrl);
    $author = filled($book->author) ? $book->author : 'Penulis tidak diketahui';
    $year = $book->publication_year ? (string) $book->publication_year : null;
    $isPhysical = $book->collection_type === 'physical' || (method_exists($book, 'isPhysical') && $book->isPhysical());
    $typeLabel = $isPhysical ? 'buku fisik' : ($book->collection_type === 'novel' ? 'novel' : 'e-book');
    $categoryName = $book->category?->name;
    $totalCopies = (int) ($book->total_copies ?? $book->stock_total ?? 0);
    $availableCopies = (int) ($book->available_copies ?? $book->stock_available ?? 0);
@endphp

@if ($admin)
    <!-- ================================================================= -->
    <!-- ADMIN / DASHBOARD DATA BUKU CARD                                  -->
    <!-- ================================================================= -->
    <div {{ $attributes->merge(['class' => 'w-full group relative flex flex-col bg-surface rounded-2xl border border-line overflow-hidden transition-all duration-300 hover:shadow-lg hover:border-brand-500/50 hover:-translate-y-1']) }}>
        <!-- Full Cover Container with Stock Pill & Action Icon Buttons on Top -->
        <div class="relative w-full aspect-[2/3] overflow-hidden">
            <a href="{{ $href }}" class="block w-full h-full focus-visible:outline-2 focus-visible:outline-focus" title="{{ $book->title }}">
                @if ($hasCover)
                    <img
                        src="{{ $coverUrl }}"
                        alt="Sampul {{ $typeLabel }} {{ $book->title }}"
                        loading="lazy"
                        decoding="async"
                        class="w-full h-full object-cover object-center transition-transform duration-300 group-hover:scale-[1.03]"
                    >
                @else
                    <div class="book-cover-fallback w-full h-full flex flex-col items-center justify-center p-4 text-center" aria-label="Sampul {{ $typeLabel }} tidak tersedia untuk {{ $book->title }}" role="img">
                        <span class="font-serif font-bold text-4xl tracking-wide text-white" aria-hidden="true">{{ $book->initials }}</span>
                    </div>
                @endif
            </a>

            <!-- Top Overlay Bar on Cover: Left = Jenis Koleksi Badge, Right = Lihat, Ubah, Hapus Icons -->
            <div class="absolute top-2.5 inset-x-2.5 z-10 flex items-center justify-between gap-1.5 pointer-events-none">
                <!-- Left: Collection Type Badge (Matching Tabel Terpusat, No Dot) -->
                <div class="pointer-events-auto">
                    @if ($isPhysical)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50/95 text-emerald-700 dark:bg-emerald-950/90 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/50 backdrop-blur-md shadow-sm">
                            Buku Fisik
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50/95 text-blue-700 dark:bg-blue-950/90 dark:text-blue-400 border border-blue-200 dark:border-blue-800/50 backdrop-blur-md shadow-sm">
                            E-book
                        </span>
                    @endif
                </div>

                <!-- Right: Action Icons (Lihat, Ubah, Hapus) -->
                <div class="flex items-center gap-1 pointer-events-auto">
                    <!-- Lihat (Detail) -->
                    <a
                        href="{{ $href }}"
                        title="Lihat Detail Buku"
                        aria-label="Lihat detail {{ $book->title }}"
                        class="w-7 h-7 rounded-full bg-white/95 dark:bg-surface/95 backdrop-blur-md text-ink hover:text-brand-600 dark:hover:text-brand-400 hover:scale-105 flex items-center justify-center shadow-sm border border-black/5 dark:border-white/10 transition-all"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </a>

                    <!-- Ubah (Edit) -->
                    @can('update', $book)
                        <a
                            href="{{ route('books.edit', $book) }}"
                            title="Ubah Data Buku"
                            aria-label="Ubah {{ $book->title }}"
                            class="w-7 h-7 rounded-full bg-white/95 dark:bg-surface/95 backdrop-blur-md text-ink hover:text-brand-600 dark:hover:text-brand-400 hover:scale-105 flex items-center justify-center shadow-sm border border-black/5 dark:border-white/10 transition-all"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </a>
                    @endcan

                    <!-- Hapus (Delete / Archive) -->
                    @can('delete', $book)
                        <button
                            type="button"
                            data-archive-action="{{ route('books.destroy', $book) }}"
                            data-archive-title="Arsipkan Buku?"
                            data-archive-desc="Buku '{{ $book->title }}' akan diarsipkan dari katalog aktif namun data sirkulasi peminjaman tetap tersimpan."
                            data-archive-label="Ya, Arsipkan"
                            title="Hapus / Arsipkan Buku"
                            aria-label="Hapus {{ $book->title }}"
                            class="w-7 h-7 rounded-full bg-white/95 dark:bg-surface/95 backdrop-blur-md text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 hover:scale-105 flex items-center justify-center shadow-sm border border-black/5 dark:border-white/10 transition-all cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    @endcan
                </div>
            </div>
        </div>

        <!-- Bottom Card Body: Judul, Penulis: ..., Kategori & Tersedia -->
        <div class="p-3.5 sm:p-4 flex-1 flex flex-col justify-between bg-surface">
            <div>
                <h3 class="text-sm font-semibold text-ink leading-snug line-clamp-2 group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors font-sans" title="{{ $book->title }}">
                    <a href="{{ $href }}" class="focus-visible:outline-none">{{ $book->title }}</a>
                </h3>
                <p class="text-xs text-text-muted truncate mt-1 font-sans">
                    Penulis: {{ $author }}
                </p>
                @if ($year)
                    <div class="mt-1.5 flex items-center">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md border border-line/70 dark:border-white/10 bg-surface-soft/60 text-[10px] font-medium text-text-muted tabular-nums">
                            {{ $year }}
                        </span>
                    </div>
                @endif
            </div>

            <div class="mt-3 pt-2 flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-text-muted truncate">
                    {{ $categoryName ?: 'Umum' }}
                </span>

                @if ($isPhysical)
                    <span class="px-2.5 py-0.5 rounded-full {{ $availableCopies > 0 ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-rose-500/10 text-rose-600 dark:text-rose-400' }} text-[11px] font-bold shrink-0 tabular-nums">
                        {{ $availableCopies }} tersedia
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full bg-brand-500/10 text-brand-700 dark:text-brand-300 text-[11px] font-bold shrink-0">
                        Digital
                    </span>
                @endif
            </div>
        </div>
    </div>
@else
    <!-- ================================================================= -->
    <!-- PUBLIC / LANDING PAGE & CATALOG BOOK CARD                         -->
    <!-- ================================================================= -->
    <div {{ $attributes->merge(['class' => 'w-full group relative flex flex-col bg-surface rounded-2xl border border-line overflow-hidden transition-all duration-300 hover:shadow-lg hover:border-brand-500/50 hover:-translate-y-1']) }}>
        <a
            href="{{ $href }}"
            class="flex flex-col flex-1 w-full focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-focus"
            title="{{ $book->title }}"
            aria-label="{{ $book->title }} oleh {{ $author }}{{ $year ? ' (' . $year . ')' : '' }}"
        >
            <!-- Full Cover Container: Top-Left = Category Badge, Top-Right = Eye Icon -->
            <div class="relative w-full aspect-[2/3] overflow-hidden">
                @if ($hasCover)
                    <img
                        src="{{ $coverUrl }}"
                        alt="Sampul {{ $typeLabel }} {{ $book->title }}"
                        loading="lazy"
                        decoding="async"
                        class="w-full h-full object-cover object-center transition-transform duration-300 group-hover:scale-[1.03]"
                    >
                @else
                    <div class="book-cover-fallback w-full h-full flex flex-col items-center justify-center p-4 text-center" aria-label="Sampul {{ $typeLabel }} tidak tersedia untuk {{ $book->title }}" role="img">
                        <span class="font-serif font-bold text-4xl tracking-wide text-white" aria-hidden="true">{{ $book->initials }}</span>
                    </div>
                @endif

                <!-- Pojok Kiri Atas Sampul: Kategori -->
                @if (filled($categoryName))
                    <span class="absolute top-2.5 left-2.5 z-10 max-w-[calc(100%-3.75rem)] truncate rounded-full bg-white/90 dark:bg-surface/90 backdrop-blur-md border border-black/5 dark:border-white/10 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-brand-700 dark:text-brand-300 shadow-xs">
                        {{ $categoryName }}
                    </span>
                @endif

                <!-- Icon Mata untuk Melihat Detail Buku -->
                <span
                    class="absolute top-2.5 right-2.5 z-10 w-7 h-7 rounded-full bg-white/90 dark:bg-surface/90 backdrop-blur-md border border-black/5 dark:border-white/10 text-ink group-hover:text-brand-600 dark:group-hover:text-brand-400 group-hover:scale-105 flex items-center justify-center shadow-xs transition-all"
                    title="Lihat Detail Buku"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </span>
            </div>

            <!-- Di Bawah Sampul: Judul & Penulis -->
            <div class="p-3.5 sm:p-4 flex-1 flex flex-col justify-start bg-surface">
                <h3 class="text-sm font-semibold text-ink leading-snug line-clamp-2 group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors font-sans" title="{{ $book->title }}">
                    {{ $book->title }}
                </h3>
                <p class="text-xs text-text-muted truncate mt-1 font-sans">
                    {{ $author }}
                </p>
                @if ($year)
                    <div class="mt-2 flex items-center">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md border border-line/70 dark:border-white/10 bg-surface-soft/60 text-[10px] font-medium text-text-muted tabular-nums">
                            {{ $year }}
                        </span>
                    </div>
                @endif
            </div>
        </a>
    </div>
@endif
