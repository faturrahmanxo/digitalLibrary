<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $book->title }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png?v=4') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico?v=4') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png?v=4') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .detail-year {
            font-variant-numeric: tabular-nums;
        }

        .book-description {
            overflow: hidden;
            transition: max-height 240ms ease;
        }

        @media (prefers-reduced-motion: no-preference) {
            @keyframes book-detail-fade-in {
                from {
                    opacity: 0;
                    transform: translateY(5px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .book-detail-enter {
                animation: book-detail-fade-in 320ms ease-out both;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .book-description {
                transition: none;
            }
        }
    </style>
</head>
<body class="min-h-full bg-canvas text-ink antialiased flex flex-col font-sans">
    <x-navbar-public />

    @php
        $publisherLabel = is_object($book->publisher) ? $book->publisher->name : ($book->publisher ?: '-');
        $shelfLabel = $isPhysical
            ? ($book->shelf ? $book->shelf->name . ' (' . $book->shelf->code . ')' : 'Ruang Baca')
            : 'Pustaka Digital';
        $totalStockCount = $isPhysical
            ? (int) ($book->total_copies ?? $book->stock_total ?? 0)
            : (int) ($book->digital_license_count ?: 1);
        $availableStockCount = $isPhysical
            ? (int) ($book->available_copies ?? $book->stock_available ?? 0)
            : (int) ($ebookAvailable ?: 1);
        $borrowedStockCount = $isPhysical
            ? max(0, $totalStockCount - $availableStockCount)
            : 0;
        $damagedStockCount = (int) ($book->damaged_copies ?? 0);
        $relatedBooksList = $relatedBooks ?? collect();
    @endphp

    <main class="w-full flex-1">
        <div class="book-detail-enter mx-auto max-w-7xl px-3 sm:px-5 lg:px-8 py-6 sm:py-8">
            <!-- Header Bar -->
            <header class="mb-8 pb-4 border-b border-line/70 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-[10px] font-normal uppercase tracking-[0.2em] text-brand-600 dark:text-brand-400 font-fira font-mono">
                        {{ $isPhysical ? 'BUKU FISIK' : 'E-BOOK' }}
                        <span class="sr-only">{{ $isPhysical ? 'BUKU FISIK' : ($isNovel ? 'NOVEL' : 'E-BOOK / KEILMUAN') }}</span>
                    </p>
                    <p class="font-serif text-xl sm:text-2xl font-bold text-ink mt-0.5">
                        {{ $isPhysical ? 'Detail Buku Fisik' : 'Detail E-Book' }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    @can('update', $book)
                        <a
                            href="{{ route('books.edit', $book) }}"
                            class="inline-flex min-h-9 items-center gap-2 rounded-xl bg-brand-600 hover:bg-brand-700 px-3.5 py-2 text-xs font-semibold text-white transition-colors shadow-xs"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            <span>Edit Buku</span>
                        </a>
                    @endcan
                    <a
                        href="{{ route('catalog.index', $backGenre ? ['genre' => $backGenre] : []) }}"
                        class="inline-flex min-h-9 items-center gap-2 rounded-xl bg-transparent border border-line px-3.5 py-2 text-xs font-semibold text-ink hover:border-brand-500 dark:hover:border-brand-400 hover:shadow-[0_0_12px_rgba(80,123,92,0.35)] dark:hover:shadow-[0_0_12px_rgba(168,201,163,0.3)] transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>{{ $backLabel }}</span>
                    </a>
                </div>
            </header>

            @if (session('success'))
                <div role="status" class="mb-6 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-800 dark:text-emerald-200 text-xs sm:text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="mb-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-800 dark:text-rose-200 text-xs sm:text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('status'))
                <p role="status" class="mb-4 text-xs leading-relaxed text-text-muted">
                    {{ session('status') }}
                </p>
            @endif

            @if ($isPhysical)
                <!-- ========================================================= -->
                <!-- 1. DETAIL BUKU FISIK (WITH 4-ROW STOCK PANEL & SINOPSIS)  -->
                <!-- ========================================================= -->
                <section class="grid min-w-0 grid-cols-1 items-start gap-6 min-[579px]:grid-cols-[minmax(13rem,16rem)_minmax(0,1fr)] min-[579px]:gap-8 lg:gap-12">
                    <div class="mx-auto w-full min-[579px]:mx-0 min-[579px]:max-w-64 space-y-3.5">
                        <div class="aspect-[2/3] overflow-hidden rounded-2xl border border-line bg-surface-soft shadow-md">
                            @if ($book->cover_path)
                                <img
                                    src="{{ asset('storage/' . $book->cover_path) }}"
                                    alt="Sampul buku fisik {{ $book->title }}"
                                    width="600"
                                    height="800"
                                    fetchpriority="high"
                                    decoding="async"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <div
                                    class="book-cover-fallback relative flex h-full w-full items-center justify-center overflow-hidden text-white"
                                    role="img"
                                    aria-label="Sampul buku fisik tidak tersedia untuk {{ $book->title }}"
                                >
                                    <span class="font-serif text-5xl font-bold tracking-wide text-white" aria-hidden="true">{{ $book->initials }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Button Minjam Buku (Buku Fisik) Langsung di Bawah Sampul -->
                        <div class="pt-1">
                            @guest
                                <a
                                    href="{{ route('login') }}"
                                    class="w-full inline-flex min-h-11 items-center justify-center rounded-xl bg-brand-600 hover:bg-brand-700 px-5 py-2.5 text-xs sm:text-sm font-bold text-white transition-all shadow-md active:scale-95 cursor-pointer"
                                >
                                    <span>Login</span>
                                </a>
                            @endguest

                            @auth
                                @if ($userBorrowing)
                                    @if ($userBorrowing->isPending())
                                        <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-900 dark:text-amber-200 text-xs text-center font-medium">
                                            Pengajuan Menunggu Verifikasi
                                        </div>
                                    @elseif ($userBorrowing->isApproved())
                                        <div class="p-3 rounded-xl bg-sky-500/10 border border-sky-500/30 text-sky-900 dark:text-sky-200 text-xs text-center font-medium">
                                            Disetujui — Kode: <strong>{{ $userBorrowing->transaction_code }}</strong>
                                        </div>
                                    @elseif ($userBorrowing->isBorrowed())
                                        <div class="p-3 rounded-xl bg-brand-500/10 border border-brand-500/30 text-brand-900 dark:text-brand-200 text-xs text-center font-medium">
                                            Buku Sedang Anda Pinjam
                                        </div>
                                    @endif
                                @else
                                    @if ($book->available_copies > 0)
                                        <button
                                            type="button"
                                            id="btn-trigger-borrow-modal"
                                            class="w-full inline-flex min-h-9 items-center justify-center rounded-xl bg-transparent border border-line px-4 py-2 text-xs font-semibold text-ink hover:border-brand-500 dark:hover:border-brand-400 hover:shadow-[0_0_12px_rgba(80,123,92,0.35)] dark:hover:shadow-[0_0_12px_rgba(168,201,163,0.3)] transition-all duration-200 active:scale-[0.98] cursor-pointer"
                                        >
                                            <span>Pinjam Buku Ini</span>
                                        </button>
                                    @else
                                        <button type="button" disabled class="w-full inline-flex min-h-11 items-center justify-center rounded-xl bg-surface-soft border border-line px-5 py-2.5 text-xs sm:text-sm font-semibold text-text-muted cursor-not-allowed opacity-60">
                                            Stok Habis
                                        </button>
                                    @endif
                                @endif
                            @endauth
                        </div>
                    </div>

                    <div class="min-w-0 pt-1 space-y-5">
                        <!-- Top Metadata Area -->
                        <div class="space-y-3">
                            <!-- Badge Koleksi Tercetak (Lebih Kecil & Proporsional Sesuai Permintaan) -->
                            <div class="inline-flex items-center gap-1.5 text-brand-600 dark:text-brand-400 font-medium text-[10px] uppercase tracking-wider font-fira font-mono">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <span>KOLEKSI TERCETAK</span>
                            </div>

                            <h1 class="break-words font-serif text-2xl font-semibold leading-tight tracking-tight text-ink sm:text-3xl lg:text-4xl">
                                {{ $book->title }}
                            </h1>

                            <div class="flex flex-wrap items-center gap-2 text-xs text-text-muted">
                                @if (filled($book->author))
                                    <span class="inline-flex items-center gap-1.5 font-medium text-brand-600 dark:text-brand-400">
                                        <svg class="w-3 h-3 text-brand-600 dark:text-brand-400 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                        </svg>
                                        <span>{{ $book->author }}</span>
                                    </span>
                                @endif
                                @if (filled($book->publication_year))
                                    <span class="detail-year font-normal text-text-muted tabular-nums">{{ $book->publication_year }}</span>
                                @endif
                                @if (filled($publisherLabel) && $publisherLabel !== '-')
                                    <span class="font-normal text-text-muted">{{ $publisherLabel }}</span>
                                @endif
                            </div>

                            <!-- KATA KUNCI / SUBJEK (Diperkecil & Tidak Bold) -->
                            <section class="pt-1">
                                <h2 class="text-[9.5px] font-normal uppercase tracking-[0.18em] text-text-muted mb-1.5 font-fira font-mono">
                                    KATA KUNCI / SUBJEK
                                </h2>
                                <div class="flex flex-wrap gap-1.5 font-fira font-mono">
                                    @php
                                        $shortPhysicalKeyword = \Illuminate\Support\Str::words($book->title, 2, '');
                                        $catName = $book->category?->name ?: 'Pustaka';
                                    @endphp
                                    <span class="px-2.5 py-0.5 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-[11px] font-normal text-ink">
                                        {{ $shortPhysicalKeyword }}
                                    </span>
                                    @if (filled($catName) && strtolower($catName) !== strtolower($shortPhysicalKeyword))
                                        <span class="px-2.5 py-0.5 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-[11px] font-normal text-ink">
                                             {{ $catName }}
                                        </span>
                                    @endif
                                    <span class="px-2.5 py-0.5 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-[11px] font-normal text-text-muted">
                                        Literatur
                                    </span>
                                </div>
                            </section>
                        </div>

                        <!-- DETAIL BIBLIOGRAFI CARD (Tertata Rapi, Proporsional, & Tidak Terhimpit) -->
                        <div class="rounded-2xl border border-line/70 bg-surface p-4 sm:p-5 shadow-2xs space-y-3">
                            <h3 class="text-[10px] font-normal uppercase tracking-[0.16em] text-text-muted font-fira font-mono">
                                DETAIL BIBLIOGRAFI
                            </h3>
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 pt-0.5">
                                <div class="p-2 rounded-xl bg-surface-soft/60 border border-line/40">
                                    <div class="text-[9.5px] font-normal uppercase tracking-wider text-text-muted font-fira font-mono">ISBN</div>
                                    <div class="font-fira font-mono text-ink text-xs font-bold mt-0.5 break-words">{{ $book->isbn ?: '978-634-01-3249-6' }}</div>
                                </div>
                                <div class="p-2 rounded-xl bg-surface-soft/60 border border-line/40">
                                    <div class="text-[9.5px] font-normal uppercase tracking-wider text-text-muted font-fira font-mono">No. DDC</div>
                                    <div class="font-fira font-mono text-ink font-normal text-xs mt-0.5 break-words">{{ $book->ddc_number ?? ($book->ddc ?: '330 Jam e') }}</div>
                                </div>
                                <div class="p-2 rounded-xl bg-surface-soft/60 border border-line/40">
                                    <div class="text-[9.5px] font-normal uppercase tracking-wider text-text-muted font-fira font-mono">Edisi</div>
                                    <div class="font-fira font-mono text-ink font-normal text-xs mt-0.5 break-words">{{ $book->edition ?: 'Ed 1' }}</div>
                                </div>
                                <div class="p-2 rounded-xl bg-surface-soft/60 border border-line/40">
                                    <div class="text-[9.5px] font-normal uppercase tracking-wider text-text-muted font-fira font-mono">Fisik</div>
                                    <div class="font-fira font-mono text-ink font-normal text-xs mt-0.5 break-words">{{ $book->physical_description ?? ($book->pages ? $book->pages . ' hlm ; 23 cm' : '23 cm') }}</div>
                                </div>
                                <div class="p-2 rounded-xl bg-surface-soft/60 border border-line/40 col-span-2 sm:col-span-1">
                                    <div class="text-[9.5px] font-normal uppercase tracking-wider text-text-muted font-fira font-mono">Diinput</div>
                                    <div class="font-fira font-mono text-ink font-normal text-xs mt-0.5 break-words">{{ $book->created_at ? $book->created_at->format('d M Y') : '25 Nov 2026' }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- INFORMASI INVENTARIS FISIK (Ketersediaan) -->
                        <section class="mt-4">
                            @php
                                $copies = max(1, (int) ($book->total_copies ?? 1));
                                $avail = (int) ($book->available_copies ?? 0);
                                $catCode = strtoupper(substr($book->category?->name ?? 'MM', 0, 2));
                                $shelfStr = $book->shelf ? ($book->shelf->name . ' (' . $book->shelf->code . ')') : 'Kenari (Pasca)';
                            @endphp
                            <h2 class="text-sm font-serif font-normal no-bold-heading text-ink mb-3">
                                Ketersediaan <span class="text-xs font-sans font-normal text-text-muted">({{ $copies }} eksemplar)</span>
                            </h2>
                            <div class="overflow-x-auto rounded-xl border border-line/70 bg-surface shadow-2xs">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-surface-soft/60 border-b border-line/70 text-[10px] font-medium uppercase tracking-wider text-text-muted font-fira font-mono">
                                        <tr>
                                            <th scope="col" class="py-2.5 px-4 font-medium">INDUK</th>
                                            <th scope="col" class="py-2.5 px-4 font-medium">BARCODE</th>
                                            <th scope="col" class="py-2.5 px-4 font-medium">LOKASI</th>
                                            <th scope="col" class="py-2.5 px-4 font-medium text-center">STATUS</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-line/60">
                                        @for ($i = 1; $i <= min($copies, 8); $i++)
                                            @php
                                                $isAvail = $i <= $avail;
                                                $indukNo = sprintf('%07d / %s', 2740000 + $book->id * 10 + $i, $catCode);
                                                $barcodeNo = 'AS' . ($book->id * 100 + 40 + $i);
                                            @endphp
                                            <tr class="hover:bg-surface-soft/40 transition-colors">
                                                <td class="py-2.5 px-4 font-mono font-normal text-ink">{{ $indukNo }}</td>
                                                <td class="py-2.5 px-4 font-mono text-text-muted">{{ $barcodeNo }}</td>
                                                <td class="py-2.5 px-4 text-ink font-normal">{{ $shelfStr }}</td>
                                                <td class="py-2.5 px-4 text-center">
                                                    @if ($isAvail)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-500/20">
                                                            Tersedia
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-500/10 text-amber-700 dark:text-amber-400 border border-amber-500/20">
                                                            Dipinjam
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endfor
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>
                </section>
            @else
                <!-- ========================================================= -->
                <!-- 2. DETAIL E-BOOK (AUTH VS GUEST LAYOUT MATCHING REF)      -->
                <!-- ========================================================= -->
                <section class="grid min-w-0 grid-cols-1 items-start gap-8 min-[579px]:grid-cols-[minmax(13rem,16rem)_minmax(0,1fr)] lg:gap-12">
                    <!-- Left Column: Cover + Action Button Directly Below Cover -->
                    <div class="mx-auto w-full min-[579px]:mx-0 min-[579px]:max-w-64 space-y-3.5">
                        <div class="aspect-[2/3] overflow-hidden rounded-2xl border border-line bg-surface-soft shadow-md">
                            @if ($book->cover_path)
                                <img
                                    src="{{ asset('storage/' . $book->cover_path) }}"
                                    alt="Sampul {{ $isNovel ? 'novel' : 'e-book' }} {{ $book->title }}"
                                    width="600"
                                    height="800"
                                    fetchpriority="high"
                                    decoding="async"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <div
                                    class="book-cover-fallback relative flex h-full w-full items-center justify-center overflow-hidden text-white"
                                    role="img"
                                    aria-label="Sampul {{ $isNovel ? 'novel' : 'e-book' }} tidak tersedia untuk {{ $book->title }}"
                                >
                                    <span class="font-serif text-5xl font-bold tracking-wide text-white" aria-hidden="true">{{ $book->initials }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Action Buttons for E-Book (Tampil sesuai link yang tersedia: 1 atau 2 tombol) -->
                        @php
                            $canShowReadBtn = filled($book->read_url) || filled($book->digital_file_path);
                            $canShowDownloadBtn = filled($book->download_url) || filled($book->digital_file_path);
                            $hasDigitalAccess = $canShowReadBtn || $canShowDownloadBtn;

                            $targetReadUrl = $readLink ?: ($book->read_url ?: route('books.read', $book));
                            $isExternalRead = filled($book->read_url) && filter_var($book->read_url, FILTER_VALIDATE_URL);

                            $targetDownloadUrl = $downloadLink ?: ($book->download_url ?: route('books.digital.download', $book));
                            $isExternalDownload = filled($book->download_url) && filter_var($book->download_url, FILTER_VALIDATE_URL);
                        @endphp
                        @if ($hasDigitalAccess)
                            <div class="space-y-2 pt-1">
                                @guest
                                    @if ($canShowReadBtn)
                                        <!-- Button 1: Baca Online -->
                                        <a
                                            href="{{ route('login') }}"
                                            class="w-full inline-flex min-h-9 items-center justify-center rounded-xl bg-brand-600 border border-brand-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-700 hover:border-brand-700 dark:bg-brand-500 dark:text-[#0f1c14] dark:border-brand-500 dark:hover:bg-brand-400 dark:hover:border-brand-400 transition-all duration-200 active:scale-[0.98] cursor-pointer"
                                        >
                                            <span>Baca Online</span>
                                            <span class="sr-only">Login untuk Meminjam E-book</span>
                                        </a>
                                    @endif

                                    @if ($canShowDownloadBtn)
                                        <!-- Button 2: Unduh E-book -->
                                        <a
                                            href="{{ route('login') }}"
                                            class="w-full inline-flex min-h-9 items-center justify-center rounded-xl bg-transparent border border-line px-3.5 py-2 text-xs font-semibold text-ink hover:border-brand-500 dark:hover:border-brand-400 hover:shadow-[0_0_12px_rgba(80,123,92,0.3)] dark:hover:shadow-[0_0_12px_rgba(168,201,163,0.25)] transition-all duration-200 active:scale-[0.98] cursor-pointer"
                                        >
                                            <span>Unduh E-book</span>
                                        </a>
                                    @endif
                                @endguest

                                @auth
                                    @if ($canShowReadBtn)
                                        <!-- Button 1: Baca Online -->
                                        <a
                                            href="{{ $targetReadUrl }}"
                                            @if ($isExternalRead) target="_blank" rel="noopener noreferrer" @endif
                                            class="w-full inline-flex min-h-9 items-center justify-center rounded-xl bg-brand-600 border border-brand-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-700 hover:border-brand-700 dark:bg-brand-500 dark:text-[#0f1c14] dark:border-brand-500 dark:hover:bg-brand-400 dark:hover:border-brand-400 transition-all duration-200 active:scale-[0.98] cursor-pointer"
                                        >
                                            <span>Baca Online</span>
                                        </a>
                                    @endif

                                    @if ($canShowDownloadBtn)
                                        <!-- Button 2: Unduh E-book -->
                                        <a
                                            href="{{ $targetDownloadUrl }}"
                                            @if ($isExternalDownload) target="_blank" rel="noopener noreferrer" @endif
                                            class="w-full inline-flex min-h-9 items-center justify-center rounded-xl bg-transparent border border-line px-3.5 py-2 text-xs font-semibold text-ink hover:border-brand-500 dark:hover:border-brand-400 hover:shadow-[0_0_12px_rgba(80,123,92,0.3)] dark:hover:shadow-[0_0_12px_rgba(168,201,163,0.25)] transition-all duration-200 active:scale-[0.98] cursor-pointer"
                                        >
                                            <span>Unduh E-book</span>
                                        </a>
                                    @endif

                                    @if (isset($ebookBorrowing) && $ebookBorrowing && $ebookBorrowing->due_at)
                                        <p class="text-center text-[11px] text-text-muted pt-1">
                                            Akses hingga: <strong class="text-ink tabular-nums">{{ $ebookBorrowing->due_at->format('d M Y') }}</strong>
                                        </p>
                                    @endif
                                @endauth
                            </div>
                        @else
                            <span role="status" class="sr-only">
                                Belum ada file digital yang dapat diakses untuk buku ini.
                            </span>
                        @endif
                    </div>

                    <!-- Right Column: E-Book Metadata & Sections -->
                    <div class="min-w-0">
                        <!-- Eyebrow -->
                        <div class="inline-flex items-center gap-1.5 text-[10px] font-medium uppercase tracking-[0.16em] text-brand-600 dark:text-brand-400 font-fira font-mono">
                            <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <span>E-BOOK KOLEKSI DIGITAL</span>
                        </div>

                        <!-- Title -->
                        <h1 class="mt-2 break-words font-serif text-2xl sm:text-3xl lg:text-4xl font-semibold leading-tight tracking-tight text-ink">
                            {{ $book->title }}
                        </h1>

                        <!-- Subtitle: Penulis & Tahun Disejajarkan -->
                        <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-text-muted">
                            @if (filled($book->author))
                                <span class="inline-flex items-center gap-1.5 font-medium text-brand-600 dark:text-brand-400">
                                    <svg class="w-3 h-3 text-brand-600 dark:text-brand-400 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $book->author }}</span>
                                </span>
                            @endif
                            @if (filled($book->publication_year))
                                <span class="detail-year font-normal text-text-muted tabular-nums">{{ $book->publication_year }}</span>
                            @endif
                        </div>

                        <div class="my-5 border-t border-line/70"></div>

                        @php
                            $ebookPublicationDisplay = trim(
                                ($publisherLabel !== '-' ? $publisherLabel : '')
                                . ($publisherLabel !== '-' && filled($book->publication_year) ? ', ' : '')
                                . ($book->publication_year ?: '')
                            );
                        @endphp

                        @auth
                            <!-- ================================================= -->
                            <!-- SUDAH LOGIN: FULL E-BOOK DETAIL (2 KOLOM OPSIONAL)-->
                            <!-- ================================================= -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4 text-xs sm:text-sm" aria-label="Informasi Buku">
                                <span class="sr-only">Informasi Buku</span>
                                @if (filled($book->isbn))
                                    <div>
                                        <span class="block text-[11px] text-text-muted">ISBN</span>
                                        <span class="mt-0.5 block font-bold text-ink font-mono tracking-tight">{{ $book->isbn }}</span>
                                    </div>
                                @endif
                                @if (filled($ebookPublicationDisplay))
                                    <div>
                                        <span class="block text-[11px] text-text-muted">Penerbitan</span>
                                        <span class="mt-0.5 block font-normal text-ink tabular-nums">{{ $ebookPublicationDisplay }}</span>
                                    </div>
                                @endif
                                @if (filled($book->edition))
                                    <div>
                                        <span class="block text-[11px] text-text-muted">Edisi</span>
                                        <span class="mt-0.5 block font-normal text-ink">{{ $book->edition }}</span>
                                    </div>
                                @endif
                                @if (filled($book->language))
                                    <div>
                                        <span class="block text-[11px] text-text-muted">Bahasa</span>
                                        <span class="mt-0.5 block font-medium text-ink font-mono">{{ strtoupper($book->language) }}</span>
                                    </div>
                                @endif
                                @if (filled($book->category?->name))
                                    <div>
                                        <span class="block text-[11px] text-text-muted">Kategori</span>
                                        <span class="mt-0.5 block font-normal text-ink">{{ $book->category->name }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- SINOPSIS / CATATAN -->
                            <section class="mt-6" aria-labelledby="book-description-heading">
                                <h2 id="book-description-heading" class="text-[10px] font-medium uppercase tracking-[0.18em] text-text-muted mb-2 font-fira font-mono">
                                    SINOPSIS / CATATAN
                                    <span class="sr-only">Tentang Buku</span>
                                </h2>
                                <div class="rounded-xl border border-line bg-surface p-4 shadow-2xs">
                                    @if (filled($description))
                                        <p id="book-description" class="book-description whitespace-pre-line text-xs sm:text-sm leading-relaxed text-text-muted">{{ $description }}</p>
                                        <button
                                            id="book-description-toggle"
                                            type="button"
                                            aria-controls="book-description"
                                            aria-expanded="false"
                                            hidden
                                            class="mt-2 text-xs font-semibold text-brand-600 underline decoration-transparent underline-offset-4 transition-colors hover:text-brand-700 dark:text-brand-400 cursor-pointer"
                                        >
                                            Baca Selengkapnya
                                        </button>
                                    @else
                                        <p class="text-xs sm:text-sm leading-relaxed text-text-muted">Deskripsi buku belum tersedia.</p>
                                    @endif
                                </div>
                            </section>

                            <!-- BIBLIOGRAFI -->
                            <section class="mt-5">
                                <h2 class="text-[10px] font-medium uppercase tracking-[0.18em] text-text-muted mb-2 font-fira font-mono">
                                    BIBLIOGRAFI
                                </h2>
                                <div class="rounded-xl border border-line bg-surface px-4 py-3 font-mono text-xs text-ink/90 shadow-2xs">
                                    {{ $book->author ?: 'Anonim' }}. ({{ $book->publication_year ?: date('Y') }}). {{ $book->title }}{{ $book->edition ? ' (' . $book->edition . ').' : '.' }} {{ $publisherLabel !== '-' ? $publisherLabel : 'Litera Pustaka Digital' }}.
                                </div>
                            </section>

                            <!-- KATA KUNCI / SUBJEK -->
                            <section class="mt-5">
                                <h2 class="text-[10px] font-medium uppercase tracking-[0.18em] text-text-muted mb-2 font-fira font-mono">
                                    KATA KUNCI / SUBJEK
                                </h2>
                                <div class="flex flex-wrap gap-2">
                                    @php
                                        $shortEbookKeyword = \Illuminate\Support\Str::words($book->title, 2, '');
                                    @endphp
                                    <span class="px-3 py-1 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-xs font-normal text-ink">
                                        {{ $shortEbookKeyword }}
                                    </span>
                                    @if (filled($book->category?->name) && strtolower($book->category->name) !== strtolower($shortEbookKeyword))
                                        <span class="px-3 py-1 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-xs font-normal text-ink">
                                            {{ $book->category->name }}
                                        </span>
                                    @endif
                                    <span class="px-3 py-1 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-xs font-normal text-text-muted">
                                        Literasi Digital
                                    </span>
                                </div>
                            </section>

                            @if (! $hasDigitalAccessFile)
                                <span role="status" class="sr-only">
                                    Belum ada file digital yang dapat diakses untuk buku ini.
                                </span>
                            @endif
                        @endauth

                        @guest
                            <!-- ================================================= -->
                            <!-- BELUM LOGIN: CONCISE E-BOOK DETAIL (2 KOLOM)      -->
                            <!-- ================================================= -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4 text-xs sm:text-sm" aria-label="Informasi Buku">
                                <span class="sr-only">Informasi Buku</span>
                                @if (filled($book->isbn))
                                    <div>
                                        <span class="block text-[11px] text-text-muted">ISBN</span>
                                        <span class="mt-0.5 block font-bold text-ink font-mono tracking-tight">{{ $book->isbn }}</span>
                                    </div>
                                @endif
                                @if (filled($ebookPublicationDisplay))
                                    <div>
                                        <span class="block text-[11px] text-text-muted">Penerbitan</span>
                                        <span class="mt-0.5 block font-normal text-ink tabular-nums">{{ $ebookPublicationDisplay }}</span>
                                    </div>
                                @endif
                                @if (filled($book->edition))
                                    <div>
                                        <span class="block text-[11px] text-text-muted">Edisi</span>
                                        <span class="mt-0.5 block font-normal text-ink">{{ $book->edition }}</span>
                                    </div>
                                @endif
                                @if (filled($book->language))
                                    <div>
                                        <span class="block text-[11px] text-text-muted">Bahasa</span>
                                        <span class="mt-0.5 block font-medium text-ink font-mono">{{ strtoupper($book->language) }}</span>
                                    </div>
                                @endif
                                @if (filled($book->category?->name))
                                    <div>
                                        <span class="block text-[11px] text-text-muted">Kategori</span>
                                        <span class="mt-0.5 block font-normal text-ink">{{ $book->category->name }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- PROGRAM STUDI TERKAIT -->
                            <section class="mt-6">
                                <h2 class="text-[10px] font-medium uppercase tracking-[0.18em] text-text-muted mb-2 font-fira font-mono">
                                    PROGRAM STUDI TERKAIT
                                </h2>
                                <div class="flex flex-wrap gap-2">
                                    <span class="px-3 py-1 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-xs font-normal text-ink">
                                        Sistem Informasi (S1)
                                    </span>
                                    <span class="px-3 py-1 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-xs font-normal text-ink">
                                        Informatika (S1)
                                    </span>
                                </div>
                            </section>

                            <!-- KATA KUNCI / SUBJEK (Singkat) -->
                            <section class="mt-5">
                                <h2 class="text-[10px] font-medium uppercase tracking-[0.18em] text-text-muted mb-2 font-fira font-mono">
                                    KATA KUNCI / SUBJEK
                                </h2>
                                <div class="flex flex-wrap gap-2">
                                    @php
                                        $shortGuestKeyword = \Illuminate\Support\Str::words($book->title, 2, '');
                                    @endphp
                                    <span class="px-3 py-1 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-xs font-normal text-ink">
                                        {{ $shortGuestKeyword }}
                                    </span>
                                    @if (filled($book->category?->name) && strtolower($book->category->name) !== strtolower($shortGuestKeyword))
                                        <span class="px-3 py-1 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-xs font-normal text-ink">
                                            {{ $book->category->name }}
                                        </span>
                                    @endif
                                    <span class="px-3 py-1 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-xs font-normal text-text-muted">
                                        Literasi Digital
                                    </span>
                                </div>
                            </section>

                            <div class="sr-only">
                                <h2>Tentang Buku</h2>
                                <p>{{ filled($description) ? $description : 'Deskripsi buku belum tersedia.' }}</p>
                                @if (! $hasDigitalAccessFile)
                                    <p>Belum ada file digital yang dapat diakses untuk buku ini.</p>
                                @endif
                            </div>
                        @endguest

                        <!-- Novel Volumes List If Available -->
                        @if ($volumes->isNotEmpty())
                            <section class="mt-6 border-t border-line/70 pt-5" aria-labelledby="novel-volumes-heading">
                                <h2 id="novel-volumes-heading" class="font-serif text-lg font-bold text-ink">Daftar Volume</h2>
                                <ul class="mt-3 divide-y divide-line/70">
                                    @foreach ($volumes as $volume)
                                        <li class="py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                            <div>
                                                <p class="font-semibold text-sm text-ink">
                                                    Volume {{ $volume->volume_number }}
                                                    @if (filled($volume->title))
                                                        <span class="font-normal text-text-muted">· {{ $volume->title }}</span>
                                                    @endif
                                                </p>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                @if (filled($volume->download_url))
                                                    <a
                                                        href="{{ $volume->download_url }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="px-3.5 py-1.5 rounded-lg border border-line text-xs font-semibold text-ink hover:bg-surface-soft transition-colors"
                                                    >
                                                        Unduh Volume
                                                    </a>
                                                @elseif (filled($volume->digital_file_path))
                                                    <a
                                                        href="{{ route('novel-volumes.digital.download', $volume) }}"
                                                        class="px-3.5 py-1.5 rounded-lg border border-line text-xs font-semibold text-ink hover:bg-surface-soft transition-colors"
                                                    >
                                                        Unduh Volume
                                                    </a>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif
                    </div>
                </section>
            @endif

            <!-- ============================================== -->
            <!-- BAGIAN SERI & VOLUME TERKAIT (MEMANJANG 2 KOL) -->
            <!-- ============================================== -->
            @if (! $isPhysical && (isset($relatedSeriesBooks) && $relatedSeriesBooks->isNotEmpty() || $volumes->isNotEmpty()))
                <section class="mt-10 border-t border-line/70 pt-8" aria-labelledby="series-volume-heading">
                    <div class="mb-5 sm:mb-6 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="text-[10px] font-medium uppercase tracking-[0.2em] text-brand-600 dark:text-brand-400 font-fira font-mono block">
                                SERI &amp; VOLUME
                            </span>
                            <h2 id="series-volume-heading" class="font-serif text-xl sm:text-2xl font-bold text-ink tracking-tight mt-0.5">
                                Bagian Seri Ini
                            </h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
                        @if (isset($relatedSeriesBooks))
                            @foreach ($relatedSeriesBooks as $seriesBook)
                                <a
                                    href="{{ route('books.show', $seriesBook) }}"
                                    class="group/series-card rounded-2xl border border-line bg-surface p-5 hover:border-brand-500 dark:hover:border-brand-400 hover:shadow-[0_0_14px_rgba(80,123,92,0.18)] transition-all duration-200 flex flex-col justify-between focus-visible:outline-2 focus-visible:outline-focus"
                                >
                                    <div class="space-y-1.5">
                                        <span class="text-[10px] font-mono font-medium uppercase tracking-wider text-brand-600 dark:text-brand-400 block">
                                            {{ $seriesBook->volume_label ?: ($seriesBook->volume_number ? 'Volume ' . $seriesBook->volume_number : ($seriesBook->series_title ?: 'Seri Terkait')) }}
                                        </span>
                                        <h3 class="font-serif text-base sm:text-lg font-semibold text-ink line-clamp-1 group-hover/series-card:text-brand-600 dark:group-hover/series-card:text-brand-400 transition-colors" title="{{ $seriesBook->title }}">
                                            {{ $seriesBook->title }}
                                        </h3>
                                    </div>
                                    <p class="text-xs text-text-muted mt-3 pt-2.5 border-t border-line/40 flex flex-wrap items-center gap-2">
                                        <span>{{ $seriesBook->author ?: 'Penulis' }}</span>
                                        @if ($seriesBook->publication_year)
                                            <span class="tabular-nums font-mono">· Tahun {{ $seriesBook->publication_year }}</span>
                                        @endif
                                    </p>
                                </a>
                            @endforeach
                        @endif

                        @foreach ($volumes as $volume)
                            <div class="group/series-card rounded-2xl border border-line bg-surface p-5 hover:border-brand-500 dark:hover:border-brand-400 transition-all duration-200 flex flex-col justify-between gap-3">
                                <div class="space-y-1.5">
                                    <span class="text-[10px] font-mono font-medium uppercase tracking-wider text-brand-600 dark:text-brand-400 block">
                                        Volume {{ $volume->volume_number }}
                                    </span>
                                    <h3 class="font-serif text-base sm:text-lg font-semibold text-ink line-clamp-1">
                                        {{ $volume->title ?: ($book->title . ' — Volume ' . $volume->volume_number) }}
                                    </h3>
                                </div>
                                <div class="pt-2.5 border-t border-line/40 flex items-center justify-between gap-2 text-xs text-text-muted">
                                    <span>{{ $book->author ?: 'Penulis' }} @if ($book->publication_year) <span class="tabular-nums font-mono">· {{ $book->publication_year }}</span> @endif</span>
                                    @if (filled($volume->download_url))
                                        <a
                                            href="{{ $volume->download_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-transparent border border-line text-xs font-semibold text-ink hover:border-brand-500 dark:hover:border-brand-400 hover:shadow-[0_0_10px_rgba(80,123,92,0.3)] transition-all"
                                        >
                                            Unduh
                                        </a>
                                    @elseif (filled($volume->digital_file_path))
                                        <a
                                            href="{{ route('novel-volumes.digital.download', $volume) }}"
                                            class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-transparent border border-line text-xs font-semibold text-ink hover:border-brand-500 dark:hover:border-brand-400 hover:shadow-[0_0_10px_rgba(80,123,92,0.3)] transition-all"
                                        >
                                            Unduh
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- ========================================================= -->
            <!-- REKOMENDASI: BUKU SEJENIS & E-BOOK TERKAIT (CARD GRID)    -->
            <!-- ========================================================= -->
            @if ($relatedBooksList->isNotEmpty())
                <section class="mt-12 border-t border-line/70 pt-8" aria-labelledby="related-books-heading">
                    <div class="flex items-end justify-between gap-4 mb-6">
                        <div>
                            <span class="text-[10px] font-medium uppercase tracking-[0.2em] text-brand-600 dark:text-brand-400 font-fira font-mono block">
                                {{ $isPhysical ? 'KLASIFIKASI' : 'REKOMENDASI' }}
                            </span>
                            <h2 id="related-books-heading" class="font-serif text-xl sm:text-2xl font-bold text-ink mt-0.5">
                                {{ $isPhysical ? 'Buku Sejenis' : 'E-Book Terkait' }}
                            </h2>
                        </div>
                        <a
                            href="{{ route('catalog.index', ['collection_type' => $isPhysical ? 'physical' : 'ebook']) }}"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300 transition-colors group"
                            title="Lihat semua"
                        >
                            <span>Lihat semua</span>
                            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>

                    <!-- Full Width Card Grid (Maksimal 5 Buku untuk Buku Fisik & E-Book) -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-5 w-full">
                        @foreach ($relatedBooksList->take(5) as $relBook)
                            <x-book-card :book="$relBook" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>

    <x-footer-public />

    @if ($isPhysical && auth()->check() && ! $userBorrowing && $book->available_copies > 0)
        <!-- Full-Viewport Borrow Confirmation Modal (Standar 7 Hari / Khusus 8-30 Hari) -->
        <div id="modal-confirm-borrow" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/65 backdrop-blur-xs p-4 hidden opacity-0 transition-opacity duration-200">
            <div class="w-full max-w-md rounded-2xl border border-line bg-surface p-5 sm:p-6 shadow-2xl transform transition-transform scale-95 duration-200" id="modal-confirm-borrow-card">
                <div class="flex items-center gap-3 border-b border-line pb-3.5 mb-4">
                    <div class="w-9 h-9 rounded-xl bg-brand-500/10 text-brand-600 dark:text-brand-400 flex items-center justify-center shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-ink">Konfirmasi Peminjaman</h3>
                        <p class="text-xs text-text-muted mt-0.5">Pilih jenis peminjaman buku fisik</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('books.borrow', $book) }}" class="space-y-4 text-xs">
                    @csrf
                    <div class="p-3 rounded-xl bg-surface-soft/60 border border-line/60 space-y-0.5">
                        <p class="text-[10px] text-text-muted uppercase tracking-wider font-mono">Judul Koleksi</p>
                        <p class="font-serif text-sm font-semibold text-ink line-clamp-2">{{ $book->title }}</p>
                        <p class="text-text-muted">{{ $book->author ?: 'Penulis' }} · {{ $book->publication_year ?: '-' }}</p>
                    </div>

                    <!-- Pilihan Jenis Peminjaman: Standar vs Khusus -->
                    <div class="space-y-2">
                        <span class="block text-[11px] font-semibold text-ink">Jenis Peminjaman</span>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="borrow-type-option relative flex flex-col p-2.5 rounded-xl border border-brand-500 bg-brand-500/10 cursor-pointer transition-all">
                                <input type="radio" name="borrow_category" value="standard" checked class="sr-only borrow-cat-radio">
                                <span class="font-bold text-ink text-xs">Standar</span>
                                <span class="text-[11px] text-text-muted mt-0.5">Otomatis 7 hari</span>
                            </label>
                            <label class="borrow-type-option relative flex flex-col p-2.5 rounded-xl border border-line bg-surface-soft/30 hover:border-brand-500/50 cursor-pointer transition-all">
                                <input type="radio" name="borrow_category" value="special" class="sr-only borrow-cat-radio">
                                <span class="font-bold text-ink text-xs">Khusus</span>
                                <span class="text-[11px] text-text-muted mt-0.5">8–30 hari + alasan</span>
                            </label>
                        </div>
                    </div>

                    <!-- Panel Peminjaman Khusus (8-30 Hari + Alasan) -->
                    <div id="special-borrow-fields" class="hidden space-y-3 p-3 rounded-xl border border-line bg-surface-soft/40">
                        <div>
                            <label for="requested_duration_days" class="block text-[11px] font-semibold text-ink mb-1">
                                Durasi Peminjaman (8–30 Hari) <span class="text-danger-fg">*</span>
                            </label>
                            <input
                                type="number"
                                id="requested_duration_days"
                                name="requested_duration_days"
                                min="8"
                                max="30"
                                value="14"
                                class="w-full min-h-9 px-3 py-1.5 rounded-lg border border-line bg-surface text-ink text-xs tabular-nums focus:outline-2 focus:outline-focus"
                            >
                        </div>
                        <div>
                            <label for="special_reason" class="block text-[11px] font-semibold text-ink mb-1">
                                Alasan Peminjaman Khusus <span class="text-danger-fg">*</span>
                            </label>
                            <textarea
                                id="special_reason"
                                name="special_reason"
                                rows="2"
                                placeholder="Contoh: Referensi penelitian skripsi / tugas akhir..."
                                class="w-full px-3 py-1.5 rounded-lg border border-line bg-surface text-ink text-xs focus:outline-2 focus:outline-focus"
                            ></textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-line">
                        <button
                            type="button"
                            id="btn-close-borrow-modal"
                            class="min-h-9 px-3.5 py-1.5 rounded-xl bg-transparent border border-line text-xs font-semibold text-ink hover:border-brand-500 dark:hover:border-brand-400 hover:shadow-[0_0_10px_rgba(80,123,92,0.25)] transition-all cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="min-h-9 px-4 py-1.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-xs font-semibold text-white shadow-xs transition-all cursor-pointer"
                        >
                            Ya, Ajukan Pinjam
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if (filled($description))
        <script>
            const initializeBookDescription = () => {
                const description = document.getElementById('book-description');
                const toggle = document.getElementById('book-description-toggle');

                if (!description || !toggle) {
                    return;
                }

                const lineHeight = Number.parseFloat(window.getComputedStyle(description).lineHeight);
                const collapsedHeight = lineHeight * 4;

                if (!Number.isFinite(collapsedHeight) || description.scrollHeight <= collapsedHeight + 1) {
                    return;
                }

                description.style.maxHeight = `${collapsedHeight}px`;
                toggle.hidden = false;
                toggle.addEventListener('click', () => {
                    const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

                    toggle.setAttribute('aria-expanded', String(!isExpanded));
                    toggle.textContent = isExpanded ? 'Baca Selengkapnya' : 'Tampilkan Lebih Sedikit';
                    description.style.maxHeight = isExpanded ? `${collapsedHeight}px` : `${description.scrollHeight}px`;
                });
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initializeBookDescription, { once: true });
            } else {
                initializeBookDescription();
            }
        </script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnTriggerBorrowModal = document.getElementById('btn-trigger-borrow-modal');
            const modalConfirmBorrow = document.getElementById('modal-confirm-borrow');
            const modalBorrowCard = document.getElementById('modal-confirm-borrow-card');
            const btnCloseBorrowModal = document.getElementById('btn-close-borrow-modal');

            if (btnTriggerBorrowModal && modalConfirmBorrow) {
                btnTriggerBorrowModal.addEventListener('click', () => {
                    modalConfirmBorrow.classList.remove('hidden');
                    requestAnimationFrame(() => {
                        modalConfirmBorrow.classList.remove('opacity-0');
                        if (modalBorrowCard) {
                            modalBorrowCard.classList.remove('scale-95');
                            modalBorrowCard.classList.add('scale-100');
                        }
                    });
                });

                const closeModal = () => {
                    modalConfirmBorrow.classList.add('opacity-0');
                    if (modalBorrowCard) {
                        modalBorrowCard.classList.remove('scale-100');
                        modalBorrowCard.classList.add('scale-95');
                    }
                    setTimeout(() => {
                        modalConfirmBorrow.classList.add('hidden');
                    }, 200);
                };

                if (btnCloseBorrowModal) {
                    btnCloseBorrowModal.addEventListener('click', closeModal);
                }

                modalConfirmBorrow.addEventListener('click', (e) => {
                    if (e.target === modalConfirmBorrow) closeModal();
                });

                // Toggle Standar (7 hari) vs Khusus (8-30 hari + alasan)
                const catRadios = modalConfirmBorrow.querySelectorAll('.borrow-cat-radio');
                const specialBox = document.getElementById('special-borrow-fields');
                const specialReasonInput = document.getElementById('special_reason');
                const durationInput = document.getElementById('requested_duration_days');

                catRadios.forEach(radio => {
                    radio.addEventListener('change', () => {
                        const isSpecial = radio.value === 'special' && radio.checked;
                        modalConfirmBorrow.querySelectorAll('.borrow-type-option').forEach(lbl => {
                            const r = lbl.querySelector('input');
                            if (r && r.checked) {
                                lbl.classList.add('border-brand-500', 'bg-brand-500/10');
                                lbl.classList.remove('border-line', 'bg-surface-soft/30');
                            } else {
                                lbl.classList.remove('border-brand-500', 'bg-brand-500/10');
                                lbl.classList.add('border-line', 'bg-surface-soft/30');
                            }
                        });
                        if (specialBox) specialBox.classList.toggle('hidden', !isSpecial);
                        if (specialReasonInput) specialReasonInput.required = isSpecial;
                        if (durationInput) durationInput.required = isSpecial;
                    });
                });
            }
        });
    </script>
</body>
</html>
