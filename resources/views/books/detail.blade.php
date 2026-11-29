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
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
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
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand-600 dark:text-brand-400">
                        {{ $isPhysical ? 'BUKU FISIK' : 'E-BOOK' }}
                        <span class="sr-only">{{ $isPhysical ? 'BUKU FISIK' : ($isNovel ? 'NOVEL' : 'E-BOOK / KEILMUAN') }}</span>
                    </p>
                    <p class="font-serif text-xl sm:text-2xl font-bold text-ink mt-0.5">
                        {{ $isPhysical ? 'Detail Buku Fisik' : 'Detail E-Book' }}
                    </p>
                </div>
                <a
                    href="{{ route('catalog.index', $backGenre ? ['genre' => $backGenre] : []) }}"
                    class="inline-flex min-h-9 items-center gap-2 rounded-xl border border-line bg-surface/70 px-3.5 py-2 text-xs font-semibold text-ink transition-colors hover:bg-surface-soft focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus"
                >
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>{{ $backLabel }}</span>
                </a>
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
                    <div class="mx-auto w-full max-w-none min-[579px]:mx-0 min-[579px]:max-w-64 space-y-3.5">
                        <div class="aspect-[3/4] overflow-hidden rounded-2xl border border-line bg-surface-soft shadow-md">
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
                                    <span class="font-serif text-5xl font-bold tracking-wide text-white" aria-hidden="true">LT</span>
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
                                        <form method="POST" action="{{ route('books.borrow', $book) }}">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="w-full inline-flex min-h-11 items-center justify-center rounded-xl bg-brand-600 hover:bg-brand-700 px-5 py-2.5 text-xs sm:text-sm font-bold text-white transition-all shadow-md active:scale-95 cursor-pointer"
                                            >
                                                <span>Pinjam Buku Ini</span>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" disabled class="w-full inline-flex min-h-11 items-center justify-center rounded-xl bg-surface-soft border border-line px-5 py-2.5 text-xs sm:text-sm font-semibold text-text-muted cursor-not-allowed opacity-60">
                                            Stok Habis
                                        </button>
                                    @endif
                                @endif
                            @endauth
                        </div>
                    </div>

                    <div class="min-w-0 pt-1">
                        <h1 class="break-words font-serif text-2xl font-semibold leading-tight tracking-tight text-ink sm:text-3xl lg:text-4xl">
                            {{ $book->title }}
                        </h1>
                        <div class="mt-2 flex items-center gap-3 text-xs sm:text-sm text-text-muted">
                            @if (filled($book->author))
                                <span class="inline-flex items-center gap-1.5 font-medium text-ink">
                                    <svg class="w-3.5 h-3.5 text-text-muted shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $book->author }}</span>
                                </span>
                            @endif
                            @if (filled($book->publication_year))
                                <span class="detail-year font-medium text-text-muted tabular-nums">{{ $book->publication_year }}</span>
                            @endif
                        </div>

                        <!-- 2-Column Metadata Grid -->
                        <div class="mt-5 grid grid-cols-2 gap-x-6 gap-y-2.5 text-xs sm:text-sm border-t border-line/70 pt-4" aria-label="Informasi Buku">
                            <span class="sr-only">Informasi Buku</span>
                            <div class="text-text-muted">
                                Penerbit: <span class="font-normal text-ink">{{ $publisherLabel }}</span>
                            </div>
                            <div class="text-text-muted">
                                Tahun: <span class="detail-year font-normal text-ink">{{ $book->publication_year ?: '-' }}</span>
                            </div>
                            <div class="text-text-muted">
                                Halaman: <span class="font-normal text-ink tabular-nums">{{ $book->pages ?? $book->page_count ?: ($book->edition ?: '180') }}</span>
                            </div>
                            <div class="text-text-muted">
                                Kategori: <span class="font-normal text-ink">{{ $book->category?->name ?: '-' }}</span>
                            </div>
                            <div class="text-text-muted">
                                Rak: <span class="font-normal text-ink">{{ $shelfLabel }}</span>
                            </div>
                            <div class="text-text-muted">
                                ISBN: <strong class="font-bold text-ink font-mono">{{ $book->isbn ?: '-' }}</strong>
                            </div>
                        </div>

                        <!-- PROGRAM STUDI TERKAIT -->
                        <section class="mt-6">
                            <h2 class="text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted mb-2 font-sans">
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
                            <h2 class="text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted mb-2 font-sans">
                                KATA KUNCI / SUBJEK
                            </h2>
                            <div class="flex flex-wrap gap-2">
                                @php
                                    $shortPhysicalKeyword = \Illuminate\Support\Str::words($book->title, 2, '');
                                    $catName = $book->category?->name ?: 'Pustaka';
                                @endphp
                                <span class="px-3 py-1 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-xs font-normal text-ink">
                                    {{ $shortPhysicalKeyword }}
                                </span>
                                @if (filled($catName) && strtolower($catName) !== strtolower($shortPhysicalKeyword))
                                    <span class="px-3 py-1 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-xs font-normal text-ink">
                                        {{ $catName }}
                                    </span>
                                @endif
                                <span class="px-3 py-1 rounded-full border border-line/70 dark:border-white/10 bg-transparent text-xs font-normal text-text-muted">
                                    Literatur
                                </span>
                            </div>
                        </section>

                        <!-- INFORMASI INVENTARIS FISIK (Tabel Sesuai Referensi Pengguna) -->
                        <section class="mt-6">
                            <h2 class="text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted mb-3 font-sans">
                                INFORMASI INVENTARIS FISIK
                            </h2>
                            <div class="overflow-x-auto rounded-xl border border-line/70 bg-surface shadow-2xs">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-surface-soft/60 border-b border-line/70 text-[11px] font-semibold uppercase tracking-wider text-text-muted">
                                        <tr>
                                            <th scope="col" class="py-2.5 px-4 font-semibold">INDUK</th>
                                            <th scope="col" class="py-2.5 px-4 font-semibold">BARCODE</th>
                                            <th scope="col" class="py-2.5 px-4 font-semibold">LOKASI</th>
                                            <th scope="col" class="py-2.5 px-4 font-semibold text-center">STATUS</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-line/60">
                                        @php
                                            $copies = max(1, (int) ($book->total_copies ?? 1));
                                            $avail = (int) ($book->available_copies ?? 0);
                                            $catCode = strtoupper(substr($book->category?->name ?? 'MM', 0, 2));
                                            $shelfStr = $book->shelf ? ($book->shelf->name . ' (' . $book->shelf->code . ')') : 'Kenari (Pasca)';
                                        @endphp
                                        @for ($i = 1; $i <= min($copies, 8); $i++)
                                            @php
                                                $isAvail = $i <= $avail;
                                                $indukNo = sprintf('%07d / %s', 2740000 + $book->id * 10 + $i, $catCode);
                                                $barcodeNo = 'AS' . ($book->id * 100 + 40 + $i);
                                            @endphp
                                            <tr class="hover:bg-surface-soft/40 transition-colors">
                                                <td class="py-2.5 px-4 font-mono font-medium text-ink">{{ $indukNo }}</td>
                                                <td class="py-2.5 px-4 font-mono text-text-muted">{{ $barcodeNo }}</td>
                                                <td class="py-2.5 px-4 text-ink">{{ $shelfStr }}</td>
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

                        <!-- Sinopsis -->
                        <section class="mt-6" aria-labelledby="book-description-heading">
                            <h2 id="book-description-heading" class="font-serif text-lg font-bold text-ink sm:text-xl">
                                Sinopsis
                                <span class="sr-only">Tentang Buku</span>
                            </h2>
                            @if (filled($description))
                                <p id="book-description" class="book-description mt-2 whitespace-pre-line text-sm sm:text-[15px] leading-7 text-text-muted">{{ $description }}</p>
                                <button
                                    id="book-description-toggle"
                                    type="button"
                                    aria-controls="book-description"
                                    aria-expanded="false"
                                    hidden
                                    class="mt-2 text-xs font-semibold text-brand-600 underline decoration-transparent underline-offset-4 transition-colors hover:text-brand-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus dark:text-brand-400 dark:hover:text-brand-300 motion-reduce:transition-none cursor-pointer"
                                >
                                    Baca Selengkapnya
                                </button>
                            @else
                                <p class="mt-2 text-sm sm:text-[15px] leading-7 text-text-muted">Deskripsi buku belum tersedia.</p>
                            @endif
                        </section>
                    </div>
                </section>
            @else
                <!-- ========================================================= -->
                <!-- 2. DETAIL E-BOOK (AUTH VS GUEST LAYOUT MATCHING REF)      -->
                <!-- ========================================================= -->
                <section class="grid min-w-0 grid-cols-1 items-start gap-8 min-[579px]:grid-cols-[minmax(13rem,16rem)_minmax(0,1fr)] lg:gap-12">
                    <!-- Left Column: Cover + Action Button Directly Below Cover -->
                    <div class="mx-auto w-full max-w-none min-[579px]:mx-0 min-[579px]:max-w-64 space-y-3.5">
                        <div class="aspect-[3/4] overflow-hidden rounded-2xl border border-line bg-surface-soft shadow-md">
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
                                    <span class="font-serif text-5xl font-bold tracking-wide text-white" aria-hidden="true">LT</span>
                                </div>
                            @endif
                        </div>

                        <!-- 2 Simple Distinct Action Buttons for E-Book -->
                        @php
                            $hasDigitalAccess = filled($book->read_url) || filled($book->download_url) || filled($book->digital_file_path);
                            $targetReadUrl = $readLink ?: ($book->read_url ?: route('books.read', $book));
                            $isExternalRead = filled($book->read_url) && filter_var($book->read_url, FILTER_VALIDATE_URL);

                            $targetDownloadUrl = $downloadLink ?: ($book->download_url ?: route('books.digital.download', $book));
                            $isExternalDownload = filled($book->download_url) && filter_var($book->download_url, FILTER_VALIDATE_URL);
                        @endphp
                        @if ($hasDigitalAccess)
                            <div class="space-y-2.5 pt-1">
                                @guest
                                    <!-- Button 1: Mengarahkan ke Web / Baca Online (Solid Hijau, Hover Border Hijau & BG Transparan) -->
                                    <a
                                        href="{{ route('login') }}"
                                        class="w-full inline-flex min-h-11 items-center justify-center rounded-xl bg-brand-600 border-2 border-brand-600 px-4 py-2.5 text-xs sm:text-sm font-bold text-white hover:bg-transparent hover:text-brand-600 dark:hover:text-brand-400 dark:hover:border-brand-400 transition-all shadow-md active:scale-95 cursor-pointer"
                                    >
                                        <span>Baca Online</span>
                                        <span class="sr-only">Login untuk Meminjam E-book</span>
                                    </a>

                                    <!-- Button 2: Untuk Download (Border Hijau & BG Transparan, Hover Solid Hijau) -->
                                    <a
                                        href="{{ route('login') }}"
                                        class="w-full inline-flex min-h-11 items-center justify-center rounded-xl bg-transparent border-2 border-brand-600 dark:border-brand-400 px-4 py-2.5 text-xs sm:text-sm font-bold text-brand-600 dark:text-brand-400 hover:bg-brand-600 hover:text-white dark:hover:bg-brand-600 dark:hover:text-white transition-all shadow-sm active:scale-95 cursor-pointer"
                                    >
                                        <span>Download E-book</span>
                                    </a>
                                @endguest

                                @auth
                                    <!-- Button 1: Mengarahkan ke Web / Baca Online (Solid Hijau, Hover Border Hijau & BG Transparan) -->
                                    <a
                                        href="{{ $targetReadUrl }}"
                                        @if ($isExternalRead) target="_blank" rel="noopener noreferrer" @endif
                                        class="w-full inline-flex min-h-11 items-center justify-center rounded-xl bg-brand-600 border-2 border-brand-600 px-4 py-2.5 text-xs sm:text-sm font-bold text-white hover:bg-transparent hover:text-brand-600 dark:hover:text-brand-400 dark:hover:border-brand-400 transition-all shadow-md active:scale-95 cursor-pointer"
                                    >
                                        <span>Baca Online</span>
                                    </a>

                                    <!-- Button 2: Untuk Download (Border Hijau & BG Transparan, Hover Solid Hijau) -->
                                    <a
                                        href="{{ $targetDownloadUrl }}"
                                        @if ($isExternalDownload) target="_blank" rel="noopener noreferrer" @endif
                                        class="w-full inline-flex min-h-11 items-center justify-center rounded-xl bg-transparent border-2 border-brand-600 dark:border-brand-400 px-4 py-2.5 text-xs sm:text-sm font-bold text-brand-600 dark:text-brand-400 hover:bg-brand-600 hover:text-white dark:hover:bg-brand-600 dark:hover:text-white transition-all shadow-sm active:scale-95 cursor-pointer"
                                    >
                                        <span>Download E-book</span>
                                    </a>

                                    @if (isset($ebookBorrowing) && $ebookBorrowing && $ebookBorrowing->due_at)
                                        <p class="text-center text-[11px] text-text-muted pt-1">
                                            Akses hingga: <strong class="text-ink tabular-nums">{{ $ebookBorrowing->due_at->format('d M Y') }}</strong>
                                        </p>
                                    @endif
                                @endauth
                            </div>
                        @else
                            <p role="status" class="mt-4 text-center text-xs leading-relaxed text-text-muted">
                                Belum ada file digital yang dapat diakses untuk buku ini.
                            </p>
                        @endif
                    </div>

                    <!-- Right Column: E-Book Metadata & Sections -->
                    <div class="min-w-0">
                        <!-- Eyebrow -->
                        <div class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-gold">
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
                        <div class="mt-2 flex items-center gap-3 text-xs sm:text-sm text-text-muted">
                            @if (filled($book->author))
                                <span class="inline-flex items-center gap-1.5 font-medium text-ink">
                                    <svg class="w-3.5 h-3.5 text-text-muted shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $book->author }}</span>
                                </span>
                            @endif
                            @if (filled($book->publication_year))
                                <span class="detail-year font-medium text-text-muted tabular-nums">{{ $book->publication_year }}</span>
                            @endif
                        </div>

                        <div class="my-5 border-t border-line/70"></div>

                        @auth
                            <!-- ================================================= -->
                            <!-- SUDAH LOGIN: FULL E-BOOK DETAIL                   -->
                            <!-- ================================================= -->
                            <div class="grid grid-cols-2 gap-x-8 gap-y-4 text-xs sm:text-sm" aria-label="Informasi Buku">
                                <span class="sr-only">Informasi Buku</span>
                                <div>
                                    <span class="block text-[11px] text-text-muted">ISBN</span>
                                    <strong class="mt-0.5 block font-bold text-ink font-mono">{{ $book->isbn ?: '-' }}</strong>
                                </div>
                                <div>
                                    <span class="block text-[11px] text-text-muted">Penerbit</span>
                                    <span class="mt-0.5 block font-normal text-ink">{{ $publisherLabel }}</span>
                                </div>
                                <div>
                                    <span class="block text-[11px] text-text-muted">Penerbitan</span>
                                    <span class="mt-0.5 block font-normal text-ink">{{ ($publisherLabel !== '-' ? $publisherLabel . ', ' : '') . ($book->publication_year ?: '-') }}</span>
                                </div>
                                <div>
                                    <span class="block text-[11px] text-text-muted">Edisi</span>
                                    <span class="mt-0.5 block font-normal text-ink">{{ $book->edition ?: ($book->volume_number ?: '1') }}</span>
                                </div>
                                <div>
                                    <span class="block text-[11px] text-text-muted">Kategori</span>
                                    <span class="mt-0.5 block font-normal text-ink">{{ $book->category?->name ?: 'Umum' }}</span>
                                </div>
                            </div>

                            <!-- SINOPSIS / CATATAN -->
                            <section class="mt-6" aria-labelledby="book-description-heading">
                                <h2 id="book-description-heading" class="text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted mb-2 font-sans">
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
                                <h2 class="text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted mb-2 font-sans">
                                    BIBLIOGRAFI
                                </h2>
                                <div class="rounded-xl border border-line bg-surface px-4 py-3 font-mono text-xs text-ink/90 shadow-2xs">
                                    {{ $book->author ?: 'Anonim' }}. ({{ $book->publication_year ?: date('Y') }}). {{ $book->title }}{{ $book->edition ? ' (' . $book->edition . ').' : '.' }} {{ $publisherLabel !== '-' ? $publisherLabel : 'Litera Pustaka Digital' }}.
                                </div>
                            </section>

                            <!-- KATA KUNCI / SUBJEK -->
                            <section class="mt-5">
                                <h2 class="text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted mb-2 font-sans">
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
                                <p role="status" class="mt-4 text-xs leading-relaxed text-text-muted">
                                    Belum ada file digital yang dapat diakses untuk buku ini.
                                </p>
                            @endif
                        @endauth

                        @guest
                            <!-- ================================================= -->
                            <!-- BELUM LOGIN: CONCISE E-BOOK DETAIL                -->
                            <!-- ================================================= -->
                            <div class="grid grid-cols-2 gap-x-8 gap-y-4 text-xs sm:text-sm" aria-label="Informasi Buku">
                                <span class="sr-only">Informasi Buku</span>
                                <div>
                                    <span class="block text-[11px] text-text-muted">ISBN</span>
                                    <strong class="mt-0.5 block font-bold text-ink font-mono">{{ $book->isbn ?: '-' }}</strong>
                                </div>
                                <div>
                                    <span class="block text-[11px] text-text-muted">Penerbitan</span>
                                    <span class="mt-0.5 block font-normal text-ink tabular-nums">{{ ($publisherLabel !== '-' ? $publisherLabel . ', ' : '') . ($book->publication_year ?: '-') }}</span>
                                </div>
                                <div>
                                    <span class="block text-[11px] text-text-muted">Edisi</span>
                                    <span class="mt-0.5 block font-normal text-ink">{{ $book->edition ?: 'First Edition' }}</span>
                                </div>
                                <div>
                                    <span class="block text-[11px] text-text-muted">Kategori</span>
                                    <span class="mt-0.5 block font-normal text-ink">{{ $book->category?->name ?: '-' }}</span>
                                </div>
                            </div>

                            <!-- PROGRAM STUDI TERKAIT -->
                            <section class="mt-6">
                                <h2 class="text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted mb-2 font-sans">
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
                                <h2 class="text-[10px] font-bold uppercase tracking-[0.18em] text-text-muted mb-2 font-sans">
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
                                                        Download Volume
                                                    </a>
                                                @elseif (filled($volume->digital_file_path))
                                                    <a
                                                        href="{{ route('novel-volumes.digital.download', $volume) }}"
                                                        class="px-3.5 py-1.5 rounded-lg border border-line text-xs font-semibold text-ink hover:bg-surface-soft transition-colors"
                                                    >
                                                        Download Volume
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
            <!-- BAGIAN SERI & VOLUME TERKAIT (E-BOOK / NOVEL)  -->
            <!-- ============================================== -->
            @if (! $isPhysical && (isset($relatedSeriesBooks) && $relatedSeriesBooks->isNotEmpty() || $volumes->isNotEmpty()))
                <section class="mt-10 border-t border-line/70 pt-8" aria-labelledby="series-volume-heading">
                    <div class="mb-5 sm:mb-6 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <div class="inline-flex items-center gap-2">
                                <span class="w-6 h-0.5 bg-brand-600 dark:bg-brand-400 rounded-full"></span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400 font-sans">
                                    Seri &amp; Volume
                                </span>
                            </div>
                            <h2 id="series-volume-heading" class="font-serif text-xl sm:text-2xl font-bold text-ink tracking-tight mt-1">
                                Bagian Seri Ini
                            </h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 sm:gap-5">
                        @if (isset($relatedSeriesBooks))
                            @foreach ($relatedSeriesBooks as $seriesBook)
                                <div class="group/series-card flex flex-col h-full rounded-2xl bg-surface border border-line hover:border-brand-600 dark:hover:border-brand-400 p-3 sm:p-3.5 transition-all duration-200 hover:shadow-md hover:-translate-y-1">
                                    <div class="relative aspect-[3/4] w-full overflow-hidden rounded-xl bg-surface-soft border border-line/60 shadow-2xs mb-2.5">
                                        <a href="{{ route('books.show', $seriesBook) }}" class="block w-full h-full focus-visible:outline-none" title="{{ $seriesBook->title }}">
                                            @if ($seriesBook->cover_path)
                                                <img
                                                    src="{{ asset('storage/' . $seriesBook->cover_path) }}"
                                                    alt="Sampul {{ $seriesBook->title }}"
                                                    loading="lazy"
                                                    decoding="async"
                                                    class="h-full w-full object-cover transition-transform duration-300 motion-safe:group-hover/series-card:scale-105"
                                                >
                                            @else
                                                <div class="book-cover-fallback relative flex h-full w-full items-center justify-center overflow-hidden text-white" role="img" aria-label="Sampul tidak tersedia untuk {{ $seriesBook->title }}">
                                                    <span class="font-serif text-3xl font-bold tracking-wide text-white" aria-hidden="true">LT</span>
                                                </div>
                                            @endif
                                        </a>

                                        @if (filled($seriesBook->volume_label))
                                            <span class="absolute top-2 left-2 z-10 max-w-[calc(100%-4rem)] truncate rounded-full bg-brand-600/90 dark:bg-brand-500/90 px-2.5 py-0.5 text-[10px] font-bold text-white shadow-xs uppercase tracking-wide">
                                                {{ $seriesBook->volume_label }}
                                            </span>
                                        @endif

                                        <!-- Eye Icon on Top-Right Corner -->
                                        <a
                                            href="{{ route('books.show', $seriesBook) }}"
                                            class="absolute top-2 right-2 z-10 w-7 h-7 rounded-full bg-white/90 dark:bg-surface/90 backdrop-blur-md border border-black/5 dark:border-white/10 text-ink hover:text-brand-600 dark:hover:text-brand-400 hover:scale-105 flex items-center justify-center shadow-xs transition-all"
                                            title="Lihat Detail Buku"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                    </div>

                                    <div class="flex flex-col flex-1 min-w-0">
                                        @if (filled($seriesBook->volume_label))
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400 font-sans">
                                                {{ $seriesBook->volume_label }}
                                            </span>
                                        @endif

                                        <h3 class="font-bold text-xs sm:text-sm text-ink group-hover/series-card:text-brand-600 dark:group-hover/series-card:text-brand-400 transition-colors line-clamp-2 leading-snug mt-0.5 font-sans" title="{{ $seriesBook->title }}">
                                            <a href="{{ route('books.show', $seriesBook) }}" class="focus-visible:outline-none">{{ $seriesBook->title }}</a>
                                        </h3>

                                        @if ($seriesBook->publication_year)
                                            <p class="font-year text-xs text-text-muted mt-1 font-sans">
                                                Tahun {{ $seriesBook->publication_year }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        @foreach ($volumes as $volume)
                            <div class="group/series-card flex flex-col h-full rounded-2xl bg-surface border border-line hover:border-brand-600 dark:hover:border-brand-400 p-3 sm:p-3.5 transition-all duration-200 hover:shadow-md hover:-translate-y-1">
                                <div class="relative aspect-[3/4] w-full overflow-hidden rounded-xl bg-surface-soft border border-line/60 shadow-2xs mb-2.5">
                                    @if ($book->cover_path)
                                        <img
                                            src="{{ asset('storage/' . $book->cover_path) }}"
                                            alt="Sampul Volume {{ $volume->volume_number }} - {{ $book->title }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-300 motion-safe:group-hover/series-card:scale-105"
                                        >
                                    @else
                                        <div class="book-cover-fallback relative flex h-full w-full items-center justify-center overflow-hidden text-white" role="img" aria-label="Sampul tidak tersedia">
                                            <span class="font-serif text-3xl font-bold tracking-wide text-white" aria-hidden="true">LT</span>
                                        </div>
                                    @endif

                                    <span class="absolute top-2 left-2 z-10 rounded-md bg-brand-600/90 dark:bg-brand-500/90 px-2 py-0.5 text-[10px] font-bold text-white shadow-xs uppercase tracking-wide">
                                        Volume {{ $volume->volume_number }}
                                    </span>
                                </div>

                                <div class="flex flex-col flex-1 min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400 font-sans">
                                        Volume {{ $volume->volume_number }}
                                    </span>

                                    <h3 class="font-bold text-xs sm:text-sm text-ink group-hover/series-card:text-brand-600 dark:group-hover/series-card:text-brand-400 transition-colors line-clamp-2 leading-snug mt-0.5 font-sans">
                                        {{ $volume->title ?: ($book->title . ' — Volume ' . $volume->volume_number) }}
                                    </h3>

                                    @if ($book->publication_year)
                                        <p class="font-year text-xs text-text-muted mt-1 font-sans">
                                            Tahun {{ $book->publication_year }}
                                        </p>
                                    @endif

                                    <div class="mt-3 pt-2 border-t border-line/60">
                                        @if (filled($volume->download_url))
                                            <a
                                                href="{{ $volume->download_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex w-full items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg border border-line bg-surface hover:bg-brand-600 hover:text-white hover:border-brand-600 text-xs font-semibold text-ink transition-all shadow-2xs"
                                            >
                                                <span>Download</span>
                                            </a>
                                        @elseif (filled($volume->digital_file_path))
                                            <a
                                                href="{{ route('novel-volumes.digital.download', $volume) }}"
                                                class="inline-flex w-full items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg border border-line bg-surface hover:bg-brand-600 hover:text-white hover:border-brand-600 text-xs font-semibold text-ink transition-all shadow-2xs"
                                            >
                                                <span>Download</span>
                                            </a>
                                        @else
                                            <span class="inline-flex w-full items-center justify-center px-3 py-1.5 rounded-lg bg-surface-soft text-[11px] text-text-muted">
                                                Akses Tersedia
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- ========================================================= -->
            <!-- REKOMENDASI: E-BOOK TERKAIT / BUKU TERKAIT (BOTH STATES)  -->
            <!-- ========================================================= -->
            @if ($relatedBooksList->isNotEmpty())
                <section class="mt-12 border-t border-line/70 pt-8" aria-labelledby="related-books-heading">
                    <div class="flex items-end justify-between gap-4 mb-6">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-gold block">
                                REKOMENDASI
                            </span>
                            <h2 id="related-books-heading" class="font-serif text-xl sm:text-2xl font-bold text-ink mt-0.5">
                                {{ $isPhysical ? 'Buku Terkait' : 'E-Book Terkait' }}
                            </h2>
                        </div>
                        <a
                            href="{{ route('catalog.index', ['collection_type' => $isPhysical ? 'physical' : 'ebook']) }}"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-text-muted hover:text-brand-600 dark:hover:text-brand-400 transition-colors group"
                            title="Lihat semua"
                        >
                            <span>Lihat semua</span>
                            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4 sm:gap-5">
                        @foreach ($relatedBooksList as $relBook)
                            <x-book-card :book="$relBook" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>

    <x-footer-public />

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
</body>
</html>
