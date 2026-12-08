<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Puslah — Perpustakaan Digital</title>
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
        .font-brand-script {
            font-family: 'Cormorant Garamond', Georgia, serif;
            letter-spacing: 0.01em;
        }
        /* Entrance animation for 3D book and floating symbols */
        @keyframes heroEntrance {
            0% {
                opacity: 0;
                transform: translateY(28px) scale(0.92);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        .animate-hero-entrance {
            animation: heroEntrance 0.9s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        /* 3D Fan-Deck Showcase Styling */
        .fan-deck-container {
            perspective: 1200px;
        }
        .fan-card {
            transform-style: preserve-3d;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .fan-card-1 { transform: rotate(-14deg) translateY(24px) scale(0.9); z-index: 10; }
        .fan-card-2 { transform: rotate(-7deg) translateY(12px) scale(0.95); z-index: 20; }
        .fan-card-3 { transform: rotate(0deg) translateY(0px) scale(1.05); z-index: 30; }
        .fan-card-4 { transform: rotate(7deg) translateY(12px) scale(0.95); z-index: 20; }
        .fan-card-5 { transform: rotate(14deg) translateY(24px) scale(0.9); z-index: 10; }

        .fan-card:hover {
            transform: translateY(-16px) scale(1.08) rotate(0deg) !important;
            z-index: 50 !important;
            box-shadow: 0 25px 50px -12px rgba(20, 51, 93, 0.35);
        }

        @keyframes heroPageDrift {
            0%, 70%, 100% {
                transform: perspective(700px) rotateY(0deg);
            }
            85% {
                transform: perspective(700px) rotateY(-5deg);
            }
        }

        @keyframes heroBookFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-7px);
            }
        }

        @keyframes heroElementFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        @keyframes heroWordFadeUp {
            from {
                opacity: 0;
                transform: translateY(0.35em);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-word-fade-up {
            animation: heroWordFadeUp 550ms ease-out both;
        }

        .hero-page-left {
            transform-box: fill-box;
            transform-origin: right center;
            animation: heroPageDrift 8.5s ease-in-out infinite;
        }

        .hero-page-right {
            transform-box: fill-box;
            transform-origin: left center;
            animation: heroPageDrift 9s ease-in-out infinite reverse;
        }

        .hero-book-float { animation: heroBookFloat 5.5s ease-in-out infinite; }
        .hero-float-1 { animation: heroElementFloat 6.5s ease-in-out infinite; }
        .hero-float-2 { animation: heroElementFloat 7.4s ease-in-out infinite 0.8s; }
        .hero-float-3 { animation: heroElementFloat 8.2s ease-in-out infinite 1.4s; }
        .hero-float-4 { animation: heroElementFloat 6.8s ease-in-out infinite 0.5s; }

        @media (prefers-reduced-motion: reduce) {
            .animate-hero-entrance,
            .animate-book-light,
            .hero-book-float,
            .hero-page-left,
            .hero-page-right,
            .hero-float-1,
            .hero-float-2,
            .hero-float-3,
            .hero-float-4,
            .hero-word-fade-up {
                animation: none !important;
            }
        }

    </style>
</head>
<body class="min-h-full bg-canvas text-ink antialiased flex flex-col font-sans">
    <x-puslah-preloader />

    <!-- Dim Backdrop Overlay for Search Spotlight -->
    <div id="search-spotlight-backdrop" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs transition-opacity duration-300 hidden opacity-0">
        <button type="button" id="close-search-spotlight" class="absolute top-6 right-6 p-2 rounded-full bg-white/20 hover:bg-white/30 text-white text-xs cursor-pointer" aria-label="Tutup pencarian">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Public Multi-Genre Litera Navigation Bar -->
    <x-navbar-public />

    <!-- Hero Section with Animated Open Book Illustration -->
    <section class="relative overflow-hidden min-h-[calc(100vh-4.5rem)] flex items-center py-16 md:py-24 bg-gradient-to-b from-canvas via-surface/40 to-canvas">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-8 xl:gap-12 items-center">
                
                <!-- Left Hero Editorial Content (Aligned to Navbar Left) -->
                <div class="lg:col-span-8 xl:col-span-7 space-y-5 text-center lg:text-left">
                    <!-- Eyebrow Accent Line & Label -->
                    <div class="inline-flex items-center gap-2.5 justify-center lg:justify-start">
                        <span class="w-8 h-0.5 bg-brand-600 dark:bg-brand-400 rounded-full"></span>
                        <span class="text-[11px] sm:text-xs font-semibold tracking-[0.22em] text-brand-600 dark:text-brand-400 uppercase font-sans">
                            PERPUSTAKAAN DIGITAL
                        </span>
                    </div>

                    <h1 class="text-[30px] sm:text-[36px] md:text-[42px] lg:text-[52px] xl:text-[56px] font-bold text-ink tracking-tight font-serif leading-[1.2] max-w-xl lg:max-w-none mx-auto lg:mx-0">
                        <span class="block">Setiap Halaman,</span>
                        <span class="block pt-0.5">
                            <span class="grid" aria-live="off">
                                <span id="hero-animated-word" class="col-start-1 row-start-1 inline-block whitespace-nowrap bg-gradient-to-r from-brand-600 via-gold to-brand-600 dark:from-brand-400 dark:via-gold dark:to-brand-400 bg-clip-text text-transparent transition-[opacity,transform] duration-500 ease-out">
                                    Petualangan Baru.
                                </span>
                            </span>
                        </span>
                    </h1>

                    <p class="text-xs sm:text-sm text-text-muted max-w-xl mx-auto lg:mx-0 leading-relaxed font-sans">
                        Dari pengetahuan yang memperluas wawasan hingga cerita yang membawa imajinasi. Temukan bacaan favoritmu dan jelajahi dunia literasi bersama Puslah.
                    </p>

                    <!-- Search Bar with Scope Selection & Spotlight Focus -->
                    <div id="hero-search-wrapper" class="relative max-w-xl mx-auto lg:mx-0 pt-2 transition-all duration-300">
                        <form action="{{ route('catalog.index') }}" method="GET" id="hero-search-form">
                            <input type="hidden" name="collection_type" id="hero-collection-type" value="physical">
                            
                            <div id="hero-search-box" class="relative flex items-center rounded-2xl bg-surface border-2 border-line focus-within:border-brand-600 dark:focus-within:border-brand-400 shadow-lg transition-all p-1.5 gap-1.5">
                                <!-- Scope Selector Dropdown Button (Tanpa Ikon Sesuai Permintaan) -->
                                <div class="relative shrink-0" id="search-scope-container">
                                    <button
                                        type="button"
                                        id="search-scope-trigger"
                                        aria-haspopup="true"
                                        aria-expanded="false"
                                        class="flex items-center gap-1.5 px-3 py-2 rounded-xl bg-surface-soft hover:bg-surface border border-line text-ink text-xs font-bold transition-all cursor-pointer shadow-2xs group focus-visible:outline-2 focus-visible:outline-focus"
                                        title="Pilih Katalog (Buku Fisik / E-Book)"
                                    >
                                        <span id="search-scope-label" class="max-w-[95px] sm:max-w-none truncate">Buku Fisik</span>
                                        <svg id="search-scope-chevron" class="w-3.5 h-3.5 text-text-muted transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>

                                    <!-- Scope Dropdown Menu (Tanpa Ikon Sesuai Referensi Pengguna) -->
                                    <div
                                        id="search-scope-menu"
                                        class="hidden absolute left-0 top-full mt-2 w-64 rounded-2xl bg-surface/98 dark:bg-surface/98 backdrop-blur-xl border border-line shadow-2xl p-1.5 z-60 animate-fade-in-up"
                                        role="menu"
                                    >
                                        <div class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-text-muted">
                                            Ruang Lingkup Katalog
                                        </div>

                                        <!-- 1. Buku Fisik -->
                                        <button
                                            type="button"
                                            class="search-scope-option w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-ink hover:bg-brand-500/10 hover:text-brand-600 dark:hover:text-brand-400 transition-colors text-left cursor-pointer"
                                            data-scope="physical"
                                            data-label="Buku Fisik"
                                            data-placeholder="Cari judul buku fisik siap pinjam di rak..."
                                            role="menuitem"
                                        >
                                            <div>
                                                <p class="font-bold">Katalog Buku Fisik</p>
                                                <p class="text-[10px] text-text-muted mt-0.5">Koleksi cetak di rak perpustakaan</p>
                                            </div>
                                        </button>

                                        <!-- 2. E-Book -->
                                        <button
                                            type="button"
                                            class="search-scope-option w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-ink hover:bg-brand-500/10 hover:text-brand-600 dark:hover:text-brand-400 transition-colors text-left cursor-pointer"
                                            data-scope="ebook"
                                            data-label="E-Book"
                                            data-placeholder="Cari judul e-book &amp; buku digital..."
                                            role="menuitem"
                                        >
                                            <div>
                                                <p class="font-bold">Pustaka E-Book</p>
                                                <p class="text-[10px] text-text-muted mt-0.5">Baca digital online kapan saja</p>
                                            </div>
                                        </button>
                                    </div>
                                </div>

                                <!-- Search Input -->
                                <input
                                    id="hero-opac-input"
                                    type="text"
                                    name="q"
                                    value="{{ request('q') }}"
                                    autocomplete="off"
                                    spellcheck="false"
                                    aria-label="Cari judul buku, novel, atau penulis"
                                    placeholder="Cari judul buku, novel, atau penulis..."
                                    class="w-full bg-transparent border-0 text-sm text-ink placeholder:text-text-muted/70 focus:outline-none focus:ring-0 px-2 py-2"
                                >

                                <!-- Submit Button: Ganti Telusuri dengan Ikon Search Saja -->
                                <button
                                    type="submit"
                                    id="hero-search-submit-btn"
                                    class="p-2.5 sm:px-4 sm:py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition-all shadow-sm shrink-0 cursor-pointer flex items-center justify-center focus-visible:outline-2 focus-visible:outline-focus"
                                    aria-label="Telusuri katalog"
                                    title="Telusuri katalog"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    <span class="sr-only">Telusuri</span>
                                </button>
                            </div>

                            <!-- Focused Search Flyout Panel (Visible when user focuses into search) -->
                            <div id="search-focus-panel" class="hidden mt-2 p-3 sm:p-4 rounded-2xl bg-surface/98 dark:bg-surface/98 backdrop-blur-xl border border-line shadow-2xl space-y-2 animate-fade-in-up">
                                <!-- Scope Pill Switches (Buku Fisik / E-Book) -->
                                <div class="flex items-center gap-2 overflow-x-auto text-xs">
                                    <span class="text-text-muted text-[11px] uppercase tracking-wider font-bold mr-1 shrink-0">Pilih Katalog:</span>
                                    <button type="button" class="quick-scope-pill px-3.5 py-1.5 rounded-full border transition-all cursor-pointer text-xs font-bold shrink-0 border-brand-600 bg-brand-500/10 text-brand-600 dark:text-brand-400" data-scope="physical">
                                        Buku Fisik
                                    </button>
                                    <button type="button" class="quick-scope-pill px-3.5 py-1.5 rounded-full border border-line hover:border-brand-600 bg-surface-soft text-text-muted hover:text-ink transition-all cursor-pointer text-xs font-semibold shrink-0" data-scope="ebook">
                                        E-Book
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right Hero: 3D Open Book with Emerging Knowledge Symbols (Aligned to Navbar Right) -->
                <div class="lg:col-span-4 xl:col-span-5 relative flex flex-col items-center lg:items-end justify-center pt-2 pb-6 min-h-[440px] select-none lg:pl-4" aria-hidden="true">
                    
                    <!-- Atmospheric Aura & Emerging Particles Container (With Entrance Animation, Right Aligned) -->
                    <div class="relative w-full max-w-[400px] h-[390px] flex items-center justify-center lg:justify-end animate-hero-entrance lg:ml-auto">
                        
                        <div class="hero-float-1 pointer-events-none absolute left-[12%] top-[17%] z-30" aria-hidden="true">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full border border-brand-200/60 bg-surface/75 text-brand-600 shadow-lg shadow-brand-600/10 backdrop-blur-md dark:bg-surface/75 dark:text-brand-400">
                                <svg class="hero-decoration-icon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 18h6m-5 3h4m-5.5-6.5a7 7 0 1111 0c-.9 1-1.5 1.9-1.5 3.5h-8c0-1.6-.6-2.5-1.5-3.5zM10 10a2.5 2.5 0 014-2"/>
                                </svg>
                            </div>
                        </div>

                        <div class="hero-float-2 pointer-events-none absolute left-[47%] top-[3%] z-30" aria-hidden="true">
                            <div class="flex h-9 w-9 items-center justify-center rounded-full border border-brand-200/60 bg-surface/75 text-brand-600 backdrop-blur-md dark:bg-surface/75 dark:text-brand-400">
                                <svg class="hero-decoration-icon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5.5c3.4-.8 6.4-.2 9 1.7v12c-2.6-1.9-5.6-2.5-9-1.7v-12zm18 0c-3.4-.8-6.4-.2-9 1.7v12c2.6-1.9 5.6-2.5 9-1.7v-12z"/>
                                </svg>
                            </div>
                        </div>

                        <div class="hero-float-3 pointer-events-none absolute right-[9%] top-[19%] z-30" aria-hidden="true">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full border border-brand-200/60 bg-surface/75 text-brand-600 dark:text-brand-400 backdrop-blur-md dark:bg-surface/75">
                                <svg class="hero-decoration-icon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3zm6 11 .9 2.1L21 17l-2.1.9L18 20l-.9-2.1L15 17l2.1-.9L18 14z"/>
                                </svg>
                            </div>
                        </div>

                        <div class="hero-float-4 pointer-events-none absolute left-[23%] top-[52%] z-30" aria-hidden="true">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full border border-brand-200/50 bg-surface/75 text-brand-500 shadow-lg shadow-brand-500/10 backdrop-blur-md dark:bg-surface/75 dark:text-brand-400">
                                <svg class="hero-decoration-icon h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="m12 2.8 2.1 6.1 6.1 2.1-6.1 2.1-2.1 6.1-2.1-6.1-6.1-2.1 6.1-2.1L12 2.8z"/>
                                </svg>
                            </div>
                        </div>

                        <!-- ======================================================== -->
                        <!-- Open Book Illustration -->
                        <!-- ======================================================== -->
                        <div class="hero-book-float absolute bottom-2 inset-x-0 flex flex-col items-center justify-center pointer-events-none z-20">
                            
                            <div class="relative w-[min(100%,22rem)] sm:w-[23rem] drop-shadow-md">
                                <svg viewBox="0 0 320 200" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto" aria-hidden="true">
                                    <!-- Hardcover Backing (Botanical Forest Green) -->
                                    <path d="M15 158 C 80 162, 130 168, 160 178 C 190 168, 240 162, 305 158 L 305 68 C 240 72, 190 78, 160 88 C 130 78, 80 72, 15 68 Z" fill="#294638" stroke="#507B5C" stroke-width="2" />
                                    
                                    <!-- Gold Spine Accent -->
                                    <path d="M158 88 L 158 178 L 162 178 L 162 88 Z" fill="#92703D" />
                                    
                                    <g class="hero-page-left">
                                        <!-- Left Block Thickness -->
                                        <path d="M 18 152 C 80 156, 130 162, 158 172 L 158 166 C 130 156, 80 150, 18 146 Z" fill="#E8EDE4" />
                                        <!-- Left Page Surface -->
                                        <path d="M 20 62 C 85 66, 130 72, 158 82 L 158 166 C 130 156, 85 150, 20 146 Z" fill="url(#heroLeftPageGrad)" stroke="#D7DED3" stroke-width="1.5" />
                                        
                                        <line x1="38" y1="84" x2="135" y2="92" stroke="#294638" stroke-width="2.5" stroke-linecap="round" opacity="0.75" />
                                        <line x1="38" y1="96" x2="140" y2="103" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" opacity="0.65" />
                                        <line x1="38" y1="106" x2="130" y2="113" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" opacity="0.65" />
                                        <line x1="38" y1="116" x2="138" y2="123" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" opacity="0.65" />
                                        <line x1="38" y1="126" x2="115" y2="132" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" opacity="0.65" />
                                        
                                        <circle cx="50" cy="140" r="4" fill="#92703D" opacity="0.45" />
                                    </g>

                                    <g class="hero-page-right">
                                        <!-- Right Block Thickness -->
                                        <path d="M 302 152 C 240 156, 190 162, 162 172 L 162 166 C 190 156, 240 150, 302 146 Z" fill="#E8EDE4" />
                                        <!-- Right Page Surface -->
                                        <path d="M 300 62 C 235 66, 190 72, 162 82 L 162 166 C 190 156, 235 150, 300 146 Z" fill="url(#heroRightPageGrad)" stroke="#D7DED3" stroke-width="1.5" />
                                        
                                        <path d="M215 89l1.5 4.5L221 95l-4.5 1.5L215 101l-1.5-4.5L209 95l4.5-1.5L215 89z" fill="#92703D" opacity="0.8" />
                                        <line x1="180" y1="112" x2="278" y2="106" stroke="#294638" stroke-width="2.2" stroke-linecap="round" opacity="0.75" />
                                        <line x1="180" y1="124" x2="280" y2="118" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" opacity="0.65" />
                                        <line x1="180" y1="134" x2="268" y2="129" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" opacity="0.65" />
                                        <line x1="180" y1="144" x2="258" y2="139" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" opacity="0.65" />
                                    </g>

                                    <!-- Gradients -->
                                    <defs>
                                        <linearGradient id="heroLeftPageGrad" x1="20" y1="62" x2="158" y2="166" gradientUnits="userSpaceOnUse">
                                            <stop offset="0%" stop-color="#FFFFFF" />
                                            <stop offset="85%" stop-color="#F8FAFC" />
                                            <stop offset="100%" stop-color="#E8EDE4" />
                                        </linearGradient>
                                        <linearGradient id="heroRightPageGrad" x1="300" y1="62" x2="162" y2="166" gradientUnits="userSpaceOnUse">
                                            <stop offset="0%" stop-color="#FFFFFF" />
                                            <stop offset="85%" stop-color="#F8FAFC" />
                                            <stop offset="100%" stop-color="#E8EDE4" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- ======================================================== -->
    <!-- EDUKASI & REFLEKSI: SENI & MANFAAT MEMBACA (Section 2)    -->
    <!-- Layout Minimalis Editorial dengan Interactive Dropdown   -->
    <!-- ======================================================== -->
    <section id="edukasi-membaca" class="py-16 md:py-24 bg-gradient-to-b from-canvas via-surface/40 to-canvas border-t border-line/60 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                
                <!-- Left Column: Editorial Manifesto & Scientific Fact (Diam tidak bergeser saat dropdown accordion di kanan dibuka) -->
                <div class="lg:col-span-5 space-y-6 self-start lg:sticky lg:top-28">
                    <div class="inline-flex items-center gap-2">
                        <span class="w-6 h-0.5 bg-brand-600 dark:bg-brand-400 rounded-full"></span>
                        <span class="text-xs font-bold uppercase tracking-widest text-brand-600 dark:text-brand-400 font-sans">
                            LITERASI &amp; REFLEKSI
                        </span>
                    </div>

                    <h2 class="font-serif text-3xl sm:text-4xl lg:text-[40px] font-bold tracking-tight text-ink leading-[1.2]">
                        Membaca Bukan Sekadar Mengingat Kata, Melainkan Melatih Cara Berpikir.
                    </h2>

                    <p class="text-sm sm:text-base text-text-muted leading-relaxed font-sans">
                        Di tengah laju informasi instan dan rentang atensi yang serba cepat, membaca buku secara mendalam adalah oase kesadaran—sebuah ruang hening untuk merajut pemikiran kritis, empati emosional, dan kedamaian pikiran.
                    </p>

                    <!-- Scientific Fact Card -->
                    <div class="p-6 rounded-3xl bg-surface border border-line shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-2xl bg-brand-500/10 text-brand-600 dark:text-brand-400 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                            </span>
                            <div>
                                <h3 class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400">Temuan Neuropsikologi</h3>
                                <p class="text-[11px] text-text-muted">University of Sussex &amp; Cognitive Research</p>
                            </div>
                        </div>

                        <blockquote class="text-xs sm:text-[13px] text-ink leading-relaxed italic border-l-2 border-brand-500/40 pl-3.5">
                            &ldquo;Hanya 6 menit membaca hening mampu menurunkan ketegangan otot dan detak jantung hingga 68%, bekerja lebih cepat daripada mendengarkan musik atau jalan santai.&rdquo;
                        </blockquote>

                        <!-- Mini Metric Indicators -->
                        <div class="grid grid-cols-3 gap-2 pt-2 border-t border-line/60 text-center">
                            <div class="p-2 rounded-xl bg-surface-soft/60">
                                <span class="block text-base font-bold text-brand-600 dark:text-brand-400 tabular-nums">68%</span>
                                <span class="block text-[10px] text-text-muted mt-0.5">Meredakan Stres</span>
                            </div>
                            <div class="p-2 rounded-xl bg-surface-soft/60">
                                <span class="block text-base font-bold text-brand-600 dark:text-brand-400 tabular-nums">2.5x</span>
                                <span class="block text-[10px] text-text-muted mt-0.5">Daya Fokus</span>
                            </div>
                            <div class="p-2 rounded-xl bg-surface-soft/60">
                                <span class="block text-base font-bold text-brand-600 dark:text-brand-400 tabular-nums">+15m</span>
                                <span class="block text-[10px] text-text-muted mt-0.5">Stimulasi Harian</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Interactive Dropdown / Accordion -->
                <div class="lg:col-span-7 space-y-3.5" id="reading-education-accordion">
                    
                    <!-- Item 1: Fokus Mendalam -->
                    <div class="edu-accordion-item rounded-2xl bg-surface border border-line overflow-hidden transition-all duration-200 hover:border-brand-500/50 shadow-2xs">
                        <button
                            type="button"
                            class="edu-accordion-trigger w-full flex items-center justify-between p-5 sm:p-6 text-left cursor-pointer group focus-visible:outline-2 focus-visible:outline-focus"
                            aria-expanded="true"
                        >
                            <div class="flex items-center gap-3.5 pr-4">
                                <span class="w-8 h-8 rounded-xl bg-brand-500/10 text-brand-600 dark:text-brand-400 flex items-center justify-center shrink-0 font-bold text-xs">
                                    01
                                </span>
                                <span class="font-serif text-base sm:text-lg font-bold text-ink group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">
                                    Melatih Fokus Mendalam Melawan Distraksi Digital
                                </span>
                            </div>
                            <span class="edu-accordion-icon w-7 h-7 rounded-full bg-surface-soft flex items-center justify-center shrink-0 text-text-muted transition-transform duration-300">
                                <svg class="w-4 h-4 transform rotate-180 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </button>
                        <div class="edu-accordion-content px-5 pb-5 sm:px-6 sm:pb-6 text-xs sm:text-sm text-text-muted leading-relaxed border-t border-line/40 pt-3">
                            Membaca buku fisik maupun naskah terstruktur menuntut konsentrasi linier yang berkesinambungan. Tidak seperti linimasa media sosial yang memecah atensi dalam hitungan detik, membaca membiasakan jaringan otak memasuki kondisi <em>deep work</em>, memperkuat ketahanan konsentrasi saat memecahkan problem kompleks dalam perkuliahan maupun karier profesional.
                        </div>
                    </div>

                    <!-- Item 2: Empati & Sudut Pandang -->
                    <div class="edu-accordion-item rounded-2xl bg-surface border border-line overflow-hidden transition-all duration-200 hover:border-brand-500/50 shadow-2xs">
                        <button
                            type="button"
                            class="edu-accordion-trigger w-full flex items-center justify-between p-5 sm:p-6 text-left cursor-pointer group focus-visible:outline-2 focus-visible:outline-focus"
                            aria-expanded="false"
                        >
                            <div class="flex items-center gap-3.5 pr-4">
                                <span class="w-8 h-8 rounded-xl bg-surface-soft text-text-muted flex items-center justify-center shrink-0 font-bold text-xs">
                                    02
                                </span>
                                <span class="font-serif text-base sm:text-lg font-bold text-ink group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">
                                    Memperluas Empati &amp; Memahami Keberagaman Hidup
                                </span>
                            </div>
                            <span class="edu-accordion-icon w-7 h-7 rounded-full bg-surface-soft flex items-center justify-center shrink-0 text-text-muted transition-transform duration-300">
                                <svg class="w-4 h-4 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </button>
                        <div class="edu-accordion-content hidden px-5 pb-5 sm:px-6 sm:pb-6 text-xs sm:text-sm text-text-muted leading-relaxed border-t border-line/40 pt-3">
                            Saat membaca fiksi sastra atau biografi, kita menempati sepatu orang lain dari latar belakang, era, dan budaya yang amat berbeda. Studi psikologi membuktikan bahwa pembaca aktif memiliki skor <em>Theory of Mind</em> lebih tinggi—kemampuan memahami motivasi, emosi, dan alasan di balik tindakan sesama manusia secara bijaksana.
                        </div>
                    </div>

                    <!-- Item 3: Penguasaan Bahasa & Artikulasi -->
                    <div class="edu-accordion-item rounded-2xl bg-surface border border-line overflow-hidden transition-all duration-200 hover:border-brand-500/50 shadow-2xs">
                        <button
                            type="button"
                            class="edu-accordion-trigger w-full flex items-center justify-between p-5 sm:p-6 text-left cursor-pointer group focus-visible:outline-2 focus-visible:outline-focus"
                            aria-expanded="false"
                        >
                            <div class="flex items-center gap-3.5 pr-4">
                                <span class="w-8 h-8 rounded-xl bg-surface-soft text-text-muted flex items-center justify-center shrink-0 font-bold text-xs">
                                    03
                                </span>
                                <span class="font-serif text-base sm:text-lg font-bold text-ink group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">
                                    Kekayaan Kosakata &amp; Presisi dalam Berartikulasi
                                </span>
                            </div>
                            <span class="edu-accordion-icon w-7 h-7 rounded-full bg-surface-soft flex items-center justify-center shrink-0 text-text-muted transition-transform duration-300">
                                <svg class="w-4 h-4 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </button>
                        <div class="edu-accordion-content hidden px-5 pb-5 sm:px-6 sm:pb-6 text-xs sm:text-sm text-text-muted leading-relaxed border-t border-line/40 pt-3">
                            Batas bahasa seseorang adalah batas dunianya. Dengan rutin menyerap berbagai gaya penulisan, perbendaharaan kata berkembang secara organik. Hasilnya tampak nyata saat berdialog, menulis esai akademik, menyusun argumen debat, atau mempresentasikan gagasan dengan lugas dan meyakinkan.
                        </div>
                    </div>

                    <!-- Item 4: Neuroplastisitas & Kebugaran Mental -->
                    <div class="edu-accordion-item rounded-2xl bg-surface border border-line overflow-hidden transition-all duration-200 hover:border-brand-500/50 shadow-2xs">
                        <button
                            type="button"
                            class="edu-accordion-trigger w-full flex items-center justify-between p-5 sm:p-6 text-left cursor-pointer group focus-visible:outline-2 focus-visible:outline-focus"
                            aria-expanded="false"
                        >
                            <div class="flex items-center gap-3.5 pr-4">
                                <span class="w-8 h-8 rounded-xl bg-surface-soft text-text-muted flex items-center justify-center shrink-0 font-bold text-xs">
                                    04
                                </span>
                                <span class="font-serif text-base sm:text-lg font-bold text-ink group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">
                                    Menjaga Neuroplastisitas &amp; Kesehatan Kognitif Jangka Panjang
                                </span>
                            </div>
                            <span class="edu-accordion-icon w-7 h-7 rounded-full bg-surface-soft flex items-center justify-center shrink-0 text-text-muted transition-transform duration-300">
                                <svg class="w-4 h-4 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </button>
                        <div class="edu-accordion-content hidden px-5 pb-5 sm:px-6 sm:pb-6 text-xs sm:text-sm text-text-muted leading-relaxed border-t border-line/40 pt-3">
                            Otak berfungsi laksana otot: ia bertambah kuat ketika ditantang untuk menyerap konsep baru dan menyimpulkan ide abstrak. Penelitian medis mengonfirmasi bahwa stimulasi intelektual melalui membaca membantu membangun cadangan kognitif yang memproteksi ingatan dari penurunan fungsi saraf di usia lanjut.
                        </div>
                    </div>

                    <!-- Item 5: Dialog Lintas Zaman -->
                    <div class="edu-accordion-item rounded-2xl bg-surface border border-line overflow-hidden transition-all duration-200 hover:border-brand-500/50 shadow-2xs">
                        <button
                            type="button"
                            class="edu-accordion-trigger w-full flex items-center justify-between p-5 sm:p-6 text-left cursor-pointer group focus-visible:outline-2 focus-visible:outline-focus"
                            aria-expanded="false"
                        >
                            <div class="flex items-center gap-3.5 pr-4">
                                <span class="w-8 h-8 rounded-xl bg-surface-soft text-text-muted flex items-center justify-center shrink-0 font-bold text-xs">
                                    05
                                </span>
                                <span class="font-serif text-base sm:text-lg font-bold text-ink group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">
                                    Jendela Percakapan dengan Pemikir Terhebat Sepanjang Masa
                                </span>
                            </div>
                            <span class="edu-accordion-icon w-7 h-7 rounded-full bg-surface-soft flex items-center justify-center shrink-0 text-text-muted transition-transform duration-300">
                                <svg class="w-4 h-4 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </button>
                        <div class="edu-accordion-content hidden px-5 pb-5 sm:px-6 sm:pb-6 text-xs sm:text-sm text-text-muted leading-relaxed border-t border-line/40 pt-3">
                            Melalui buku, kita dapat berbincang langsung dengan pemikiran Aristoteles, Buya Hamka, Marie Curie, hingga filsuf kontemporer. Gagasan terbaik yang dirumuskan selama berpuluh-puluh tahun pengalaman hidup seorang tokoh dapat kita cerna hanya dalam beberapa ratus halaman.
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Section 1: Buku Fisik Terbaru -->
    <section id="buku-fisik" class="py-12 sm:py-16 bg-surface border-b border-line/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="mb-8 sm:mb-10">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-8 h-0.5 bg-brand-600 dark:bg-brand-400 rounded-full"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400 font-sans">Koleksi Fisik</span>
                </div>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-ink font-serif tracking-tight mt-1.5">Buku Fisik Terbaru</h2>
                <p class="text-xs sm:text-sm text-text-muted mt-2 max-w-2xl leading-relaxed font-sans">
                    Koleksi buku fisik terbaru yang tersedia di rak perpustakaan dan siap dipinjam secara langsung oleh sivitas akademika.
                </p>
            </div>

            @if (($physicalBooks ?? collect())->isEmpty())
                <div class="p-12 text-center rounded-3xl border border-line bg-surface-soft max-w-md mx-auto">
                    <h3 class="text-base font-normal text-ink font-serif">Belum Ada Buku Fisik Terbaru</h3>
                    <p class="text-xs text-text-muted mt-1 mb-4 font-sans">Koleksi buku fisik terbaru akan segera hadir di perpustakaan.</p>
                    <a href="{{ route('catalog.index', ['collection_type' => 'physical']) }}" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold font-sans">
                        Jelajahi Buku Fisik
                    </a>
                </div>
            @else
                <div class="flex flex-wrap justify-center gap-x-4 gap-y-7 sm:gap-x-5">
                    @foreach ($physicalBooks as $book)
                        <div class="w-[calc(50%-0.6rem)] sm:w-[calc(33.333%-0.9rem)] lg:w-[calc(20%-1.1rem)] min-w-[150px] max-w-[240px] flex">
                            <x-book-card :book="$book" />
                        </div>
                    @endforeach
                </div>

                <!-- CTA Bawah -->
                <div class="mt-8 sm:mt-10 text-center">
                    <a href="{{ route('catalog.index', ['collection_type' => 'physical']) }}" class="group inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-surface hover:bg-surface-soft border border-line hover:border-brand-600 dark:hover:border-brand-400 text-xs font-bold text-ink hover:text-brand-600 dark:hover:text-brand-400 shadow-2xs hover:shadow-xs transition-all duration-200 font-sans">
                        <span>Jelajahi Buku Fisik</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-1.5 transition-transform duration-200 ease-out text-brand-600 dark:text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            @endif

        </div>
    </section>

    <!-- Explore E-book/Keilmuan and Novel Categories (Berada di Tengah Antara Buku Fisik dan E-Book) -->
    <section id="e-resources" class="py-16 lg:py-20 bg-gradient-to-b from-canvas via-surface/40 to-canvas relative overflow-hidden border-b border-line/60">
        
        <!-- Subtle Ambient Background Accents -->
        <div class="absolute top-1/4 left-8 w-72 h-72 bg-brand-600/5 dark:bg-brand-400/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-10 right-8 w-80 h-80 bg-brand-900/5 dark:bg-brand-600/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            
            <!-- Section Header (Academic Serif Title) -->
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12">
                <div class="flex items-center justify-center gap-3 mb-3">
                    <span class="h-px w-8 bg-brand-600/30 dark:bg-brand-400/30"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.25em] text-brand-600 dark:text-brand-400 font-sans">JELAJAHI KOLEKSI</span>
                    <span class="h-px w-8 bg-brand-600/30 dark:bg-brand-400/30"></span>
                </div>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-ink font-serif tracking-tight mt-1">
                    Dua Pilihan, Satu Kenyamanan.
                </h2>
                <p class="text-xs sm:text-sm text-text-muted mt-3 max-w-2xl mx-auto leading-relaxed font-sans">
                    Nikmati kekayaan literatur melalui sentuhan langsung lembaran buku fisik atau kemudahan akses koleksi digital kapan saja.
                </p>
            </div>

            <!-- Shape 2 Kotak dengan Elemen Tepi Parsial yang Estetik -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6 max-w-5xl mx-auto">
                <!-- Kotak 1: Buku Fisik -->
                <a
                    href="{{ route('catalog.index', ['collection_type' => 'physical']) }}"
                    class="group card-interactive relative overflow-hidden flex min-h-56 flex-col rounded-3xl border border-line bg-surface/90 p-6 sm:p-8 shadow-sm hover:border-brand-600 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-600 dark:hover:border-brand-400 dark:focus-visible:outline-brand-400 transition-all duration-300"
                >
                    <!-- Elemen Tepi Parsial Atas & Bawah -->
                    <div class="absolute top-0 left-0 w-16 h-[2.5px] bg-gradient-to-r from-brand-500/80 via-brand-400/50 to-transparent pointer-events-none"></div>
                    <div class="absolute top-0 left-0 w-[2.5px] h-16 bg-gradient-to-b from-brand-500/80 via-brand-400/50 to-transparent pointer-events-none"></div>
                    <div class="absolute bottom-0 right-0 w-16 h-[2.5px] bg-gradient-to-l from-brand-500/60 via-brand-400/30 to-transparent pointer-events-none"></div>
                    <div class="absolute bottom-0 right-0 w-[2.5px] h-16 bg-gradient-to-t from-brand-500/60 via-brand-400/30 to-transparent pointer-events-none"></div>

                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-500/10 text-brand-600 transition-transform duration-200 group-hover:scale-105 dark:bg-brand-400/15 dark:text-brand-400 relative z-10" aria-hidden="true">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand-600 dark:text-brand-400 relative z-10">Buku Fisik</span>
                    <h3 class="mt-2 font-serif text-2xl font-semibold tracking-tight text-ink sm:text-3xl relative z-10">Sentuhan Halaman Nyata.</h3>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-text-muted relative z-10">
                        Jelajahi koleksi cetak di rak perpustakaan Puslah dan nikmati pengalaman membaca mendalam tanpa distraksi layar.
                    </p>
                    <span class="mt-auto inline-flex items-center gap-2 pt-6 text-sm font-semibold text-brand-600 transition-colors group-hover:text-brand-700 dark:text-brand-400 dark:group-hover:text-ink relative z-10">
                        Jelajahi Buku Fisik
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7" />
                        </svg>
                    </span>
                </a>

                <!-- Kotak 2: E-Book -->
                <a
                    href="{{ route('catalog.index', ['collection_type' => 'ebook']) }}"
                    class="group card-interactive relative overflow-hidden flex min-h-56 flex-col rounded-3xl border border-line bg-surface/90 p-6 sm:p-8 shadow-sm hover:border-brand-600 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-600 dark:hover:border-brand-400 dark:focus-visible:outline-brand-400 transition-all duration-300"
                >
                    <!-- Elemen Tepi Parsial Atas & Bawah -->
                    <div class="absolute top-0 left-0 w-16 h-[2.5px] bg-gradient-to-r from-brand-500/80 via-brand-400/50 to-transparent pointer-events-none"></div>
                    <div class="absolute top-0 left-0 w-[2.5px] h-16 bg-gradient-to-b from-brand-500/80 via-brand-400/50 to-transparent pointer-events-none"></div>
                    <div class="absolute bottom-0 right-0 w-16 h-[2.5px] bg-gradient-to-l from-brand-500/60 via-brand-400/30 to-transparent pointer-events-none"></div>
                    <div class="absolute bottom-0 right-0 w-[2.5px] h-16 bg-gradient-to-t from-brand-500/60 via-brand-400/30 to-transparent pointer-events-none"></div>

                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-500/10 text-brand-600 transition-transform duration-200 group-hover:scale-105 dark:bg-brand-400/15 dark:text-brand-400 relative z-10" aria-hidden="true">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand-600 dark:text-brand-400 relative z-10">E-Book</span>
                    <h3 class="mt-2 font-serif text-2xl font-semibold tracking-tight text-ink sm:text-3xl relative z-10">Akses Digital Tanpa Batas.</h3>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-text-muted relative z-10">
                        Temukan ribuan karya ilmiah, buku teks perkuliahan, dan novel digital yang siap dibaca secara daring maupun diunduh.
                    </p>
                    <span class="mt-auto inline-flex items-center gap-2 pt-6 text-sm font-semibold text-brand-600 transition-colors group-hover:text-brand-700 dark:text-brand-400 dark:group-hover:text-ink relative z-10">
                        Jelajahi E-Book
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7" />
                        </svg>
                    </span>
                </a>
            </div>

        </div>
    </section>

    <!-- Section 2: E-Book Terbaru -->
    <section id="koleksi-ebook" class="py-12 sm:py-16 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="mb-8 sm:mb-10">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-8 h-0.5 bg-brand-600 dark:bg-brand-400 rounded-full"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400 font-sans">Pustaka Digital</span>
                </div>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-ink font-serif tracking-tight mt-1.5">E-Book Terbaru</h2>
                <p class="text-xs sm:text-sm text-text-muted mt-2 max-w-2xl leading-relaxed font-sans">
                    Koleksi buku digital yang bisa dibaca secara online atau diakses langsung secara digital kapan pun dan di mana pun.
                </p>
            </div>

            @if (($ebooks ?? collect())->isEmpty())
                <div class="p-12 text-center rounded-3xl border border-line bg-surface-soft max-w-md mx-auto">
                    <h3 class="text-base font-normal text-ink font-serif">Belum Ada E-Book Terbaru</h3>
                    <p class="text-xs text-text-muted mt-1 mb-4 font-sans">Koleksi e-book digital terbaru akan tampil di sini.</p>
                    <a href="{{ route('catalog.index', ['collection_type' => 'ebook']) }}" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold font-sans">
                        Jelajahi E-Book
                    </a>
                </div>
            @else
                <div class="flex flex-wrap justify-center gap-x-4 gap-y-7 sm:gap-x-5">
                    @foreach ($ebooks as $book)
                        <div class="w-[calc(50%-0.6rem)] sm:w-[calc(33.333%-0.9rem)] lg:w-[calc(20%-1.1rem)] min-w-[150px] max-w-[240px] flex">
                            <x-book-card :book="$book" />
                        </div>
                    @endforeach
                </div>

                <!-- CTA Bawah -->
                <div class="mt-8 sm:mt-10 text-center">
                    <a href="{{ route('catalog.index', ['collection_type' => 'ebook']) }}" class="group inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-surface hover:bg-surface-soft border border-line hover:border-brand-600 dark:hover:border-brand-400 text-xs font-bold text-ink hover:text-brand-600 dark:hover:text-brand-400 shadow-2xs hover:shadow-xs transition-all duration-200 font-sans">
                        <span>Lihat Semua E-Book</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-1.5 transition-transform duration-200 ease-out text-brand-600 dark:text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            @endif

        </div>
    </section>

    <x-footer-public />

    <!-- Campus Member Borrow Modal -->
    <div id="landing-borrow-modal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="w-full max-w-md rounded-3xl bg-surface border border-line p-6 shadow-2xl animate-fade-in-up">
            <div class="flex items-center justify-between pb-3 border-b border-line">
                <h3 class="text-base font-bold text-ink">Form Peminjaman Buku</h3>
                <button type="button" onclick="closeLandingBorrowModal()" class="text-text-muted hover:text-ink text-sm p-1">&times;</button>
            </div>

            <form id="landing-borrow-form" method="POST" action="" class="space-y-4 mt-4">
                @csrf
                <div>
                    <span class="text-xs text-text-muted block">Buku yang Dipilih:</span>
                    <p id="modal-book-title" class="text-sm font-bold text-ink mt-0.5"></p>
                </div>

                <!-- Duration Picker -->
                <div>
                    <label for="landing_duration_days" class="block text-xs font-semibold text-ink mb-1.5">
                        Pilihan Jangka Waktu Peminjaman:
                    </label>
                    <select
                        id="landing_duration_days"
                        name="duration_days"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-line bg-surface text-ink text-xs focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400"
                    >
                        <option value="3">3 Hari &mdash; Baca Singkat / Keperluan Ujian</option>
                        <option value="7" selected>7 Hari &mdash; Standar Sivitas Akademika</option>
                        <option value="14">14 Hari &mdash; 2 Minggu (Tugas Kuliah / Proyek)</option>
                        <option value="21">21 Hari &mdash; 3 Minggu (Riset &amp; Eksperimen)</option>
                        <option value="30">30 Hari &mdash; 1 Bulan (Penyusunan Skripsi / Dosen)</option>
                    </select>
                </div>

                <div class="p-3.5 rounded-2xl bg-surface-soft border border-line text-[11px] text-text-muted space-y-1">
                    <p>Peminjam: <strong class="text-ink">{{ auth()->user()?->name }}</strong> ({{ auth()->user()?->role_label }})</p>
                    <p>Setelah pengajuan selesai, bawa kartu sivitas akademika ke loket sirkulasi untuk mengambil fisik buku.</p>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeLandingBorrowModal()" class="px-4 py-2 rounded-xl border border-line text-xs font-semibold text-text-muted hover:bg-surface-soft">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold shadow-xs">
                        Konfirmasi Pinjam
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Guest Auth Required Modal -->
    <div id="landing-auth-modal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="w-full max-w-md rounded-3xl bg-surface border border-line p-6 shadow-2xl animate-fade-in-up text-center">
            <div class="w-12 h-12 rounded-2xl bg-brand-500/10 text-brand-600 dark:text-brand-400 mx-auto flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h3 class="text-base font-bold text-ink">Khusus Sivitas Akademika Puslah</h3>
            <p id="landing-auth-msg" class="text-xs text-text-muted mt-2 px-2 leading-relaxed">
                Fitur peminjaman buku fisik dan penyimpanan favorit hanya dapat diakses oleh mahasiswa, dosen, dan staf Puslah yang terdaftar.
            </p>
            <div class="mt-6 flex flex-col gap-2.5">
                <a href="{{ route('login') }}" class="w-full py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-xs">
                    Masuk Akun Puslah
                </a>
                <a href="{{ route('register') }}" class="w-full py-2.5 rounded-xl border border-line bg-surface hover:bg-surface-soft text-ink text-xs font-semibold">
                    Daftar Akun Baru Sivitas
                </a>
                <button type="button" onclick="closeLandingAuthModal()" class="mt-1 text-xs text-text-muted hover:underline cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Unggah Mandiri Karya Ilmiah Sivitas -->
    <div id="modal-unggah-karya" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-3xl bg-surface border border-line p-6 shadow-2xl animate-fade-in-up">
            <div class="flex items-center justify-between pb-3 border-b border-line">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-brand-500/10 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-ink font-serif">Unggah Mandiri Karya Ilmiah</h3>
                </div>
                <button type="button" onclick="closeModalUnggahKarya()" class="text-text-muted hover:text-ink text-sm p-1 cursor-pointer">&times;</button>
            </div>

            <form onsubmit="handleUnggahSubmit(event)" class="space-y-3.5 mt-4">
                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">Judul Karya Ilmiah / Skripsi / Tesis *</label>
                    <input type="text" required placeholder="Contoh: Implementasi Deep Learning untuk Deteksi Pola Citra Medis" class="w-full px-3.5 py-2 rounded-xl border border-line bg-surface text-ink text-xs focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Jenjang / Program Studi *</label>
                        <select class="w-full px-3.5 py-2 rounded-xl border border-line bg-surface text-ink text-xs focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400">
                            <option>S1 Informatika</option>
                            <option>S1 Sistem Informasi</option>
                            <option>S1 Teknik Elektro</option>
                            <option>S1 Manajemen Bisnis</option>
                            <option>S2 Ilmu Komputer</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Tahun Sidang / Lulus *</label>
                        <input type="number" value="{{ date('Y') }}" class="w-full px-3.5 py-2 rounded-xl border border-line bg-surface text-ink text-xs focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">Abstrak Singkat (Bahasa Indonesia) *</label>
                    <textarea rows="3" required placeholder="Tuliskan ringkasan latar belakang, metodologi, dan temuan utama riset..." class="w-full px-3.5 py-2 rounded-xl border border-line bg-surface text-ink text-xs focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">Berkas Naskah PDF Lengkap *</label>
                    <input type="file" accept=".pdf" required class="w-full px-3 py-1.5 rounded-xl border border-line bg-surface-soft text-text-muted text-xs file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-600 file:text-white">
                    <p class="text-[10px] text-text-muted mt-1">Format PDF, maksimal ukuran 25MB (mencakup halaman persetujuan pembimbing).</p>
                </div>

                <div class="p-3 rounded-2xl bg-surface-soft border border-line text-[11px] text-text-muted">
                    Penyerah: <strong class="text-ink">{{ auth()->user()?->name ?? 'Sivitas Puslah' }}</strong> ({{ auth()->user()?->email ?? 'Akun Terautentikasi' }})
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModalUnggahKarya()" class="px-4 py-2 rounded-xl border border-line text-xs font-semibold text-text-muted hover:bg-surface-soft cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-xs cursor-pointer">
                        Kirim Naskah Digital
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Usulan Koleksi Buku Baru -->
    <div id="modal-usulan-buku" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-3xl bg-surface border border-line p-6 shadow-2xl animate-fade-in-up">
            <div class="flex items-center justify-between pb-3 border-b border-line">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-brand-500/10 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-ink font-serif">Usulan Koleksi Buku Baru</h3>
                </div>
                <button type="button" onclick="closeModalUsulanBuku()" class="text-text-muted hover:text-ink text-sm p-1 cursor-pointer">&times;</button>
            </div>

            <form onsubmit="handleUsulanSubmit(event)" class="space-y-3.5 mt-4">
                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">Judul Buku yang Diusulkan *</label>
                    <input type="text" required placeholder="Contoh: Designing Data-Intensive Applications" class="w-full px-3.5 py-2 rounded-xl border border-line bg-surface text-ink text-xs focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Nama Pengarang / Penulis *</label>
                        <input type="text" required placeholder="Contoh: Martin Kleppmann" class="w-full px-3.5 py-2 rounded-xl border border-line bg-surface text-ink text-xs focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Penerbit / Perkiraan Tahun</label>
                        <input type="text" placeholder="Contoh: O'Reilly Media / 2023" class="w-full px-3.5 py-2 rounded-xl border border-line bg-surface text-ink text-xs focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">Alasan Kebutuhan / Mata Kuliah Terkait *</label>
                    <textarea rows="3" required placeholder="Jelaskan kebutuhan akademik atau mata kuliah yang memerlukan buku ini sebagai referensi..." class="w-full px-3.5 py-2 rounded-xl border border-line bg-surface text-ink text-xs focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400"></textarea>
                </div>

                <div class="p-3 rounded-2xl bg-surface-soft border border-line text-[11px] text-text-muted">
                    Pengusul: <strong class="text-ink">{{ auth()->user()?->name ?? 'Sivitas Puslah' }}</strong> ({{ auth()->user()?->role_label ?? 'Akun Terautentikasi' }})
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModalUsulanBuku()" class="px-4 py-2 rounded-xl border border-line text-xs font-semibold text-text-muted hover:bg-surface-soft cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-xs cursor-pointer">
                        Kirim Usulan Pengadaan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        const isLoggedIn = @json(Auth::check());

        // Academic Shortcuts Handler (Gunadarma model: 4 shortcuts)
        function handleAcademicShortcut(action) {
            if (!isLoggedIn) {
                let msg = 'Fitur ini memerlukan autentikasi akun sivitas akademika Puslah. Silakan masuk akun Puslah Anda.';
                if (action === 'baca-buku') {
                    msg = 'Layanan membaca e-paper & e-book digital Puslah memerlukan autentikasi sivitas akademika Puslah. Silakan masuk untuk membaca langsung.';
                } else if (action === 'unggah-karya') {
                    msg = 'Layanan unggah mandiri skripsi dan karya ilmiah repositori Puslah memerlukan autentikasi akun resmi sivitas akademika.';
                } else if (action === 'usulan-buku') {
                    msg = 'Pengajuan usulan judul pengadaan koleksi buku baru perpustakaan hanya dapat dilakukan oleh sivitas akademika resmi.';
                }
                document.getElementById('landing-auth-msg').textContent = msg;
                document.getElementById('landing-auth-modal').classList.remove('hidden');
                return;
            }

            if (action === 'baca-buku') {
                window.location.href = "{{ route('catalog.index') }}";
            } else if (action === 'unggah-karya') {
                document.getElementById('modal-unggah-karya').classList.remove('hidden');
            } else if (action === 'usulan-buku') {
                document.getElementById('modal-usulan-buku').classList.remove('hidden');
            }
        }

        function closeModalUnggahKarya() {
            document.getElementById('modal-unggah-karya').classList.add('hidden');
        }

        function closeModalUsulanBuku() {
            document.getElementById('modal-usulan-buku').classList.add('hidden');
        }

        function handleUnggahSubmit(event) {
            event.preventDefault();
            alert('Terima kasih! Naskah karya ilmiah Anda berhasil diserahkan ke sistem repositori perpustakaan untuk proses validasi uji kemiripan Turnitin dan arsip digital.');
            event.target.reset();
            closeModalUnggahKarya();
        }

        function handleUsulanSubmit(event) {
            event.preventDefault();
            alert('Terima kasih! Rekomendasi usulan buku baru Anda telah berhasil dikirim ke bagian pengadaan perpustakaan Puslah.');
            event.target.reset();
            closeModalUsulanBuku();
        }

        function handleBorrowClick(bookId, bookTitle, stockAvailable) {
            if (!isLoggedIn) {
                document.getElementById('landing-auth-msg').textContent = 'Peminjaman eksemplar buku fisik perpustakaan memerlukan autentikasi akun sivitas akademika Puslah. Silakan masuk atau buat akun baru.';
                document.getElementById('landing-auth-modal').classList.remove('hidden');
                return;
            }
            if (stockAvailable < 1) {
                alert('Mohon maaf, stok buku ini sedang habis dipinjam sivitas lain.');
                return;
            }
            document.getElementById('modal-book-title').textContent = bookTitle;
            document.getElementById('landing-borrow-form').action = `/books/${bookId}/borrow`;
            document.getElementById('landing-borrow-modal').classList.remove('hidden');
        }

        function closeLandingBorrowModal() {
            document.getElementById('landing-borrow-modal').classList.add('hidden');
        }

        function closeLandingAuthModal() {
            document.getElementById('landing-auth-modal').classList.add('hidden');
        }

        function handleFavoriteClick(bookId, buttonEl) {
            if (!isLoggedIn) {
                document.getElementById('landing-auth-msg').textContent = 'Penyimpanan buku favorit ke daftar bacaan memerlukan akun sivitas akademika Puslah. Silakan masuk atau daftar.';
                document.getElementById('landing-auth-modal').classList.remove('hidden');
                return;
            }

            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch(`/books/${bookId}/favorite`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                }
            })
            .then(res => res.json())
            .then(data => {
                const svg = buttonEl.querySelector('svg');
                if (data.status === 'added') {
                    svg.classList.remove('fill-none', 'text-text-muted');
                    svg.classList.add('fill-red-500', 'text-red-500');
                    buttonEl.setAttribute('data-favorited', 'true');
                } else {
                    svg.classList.remove('fill-red-500', 'text-red-500');
                    svg.classList.add('fill-none', 'text-text-muted');
                    buttonEl.setAttribute('data-favorited', 'false');
                }
            })
            .catch(err => console.error(err));
        }

        const heroSearchInput = document.getElementById('hero-opac-input');
        const heroSearchPlaceholder = heroSearchInput?.getAttribute('placeholder') ?? '';

        if (
            heroSearchInput &&
            !heroSearchInput.value &&
            !window.matchMedia('(prefers-reduced-motion: reduce)').matches
        ) {
            let placeholderIndex = 0;
            let placeholderTimeout;

            const finishPlaceholderAnimation = () => {
                window.clearTimeout(placeholderTimeout);
                heroSearchInput.setAttribute('placeholder', heroSearchPlaceholder);
            };

            const typePlaceholder = () => {
                placeholderIndex += 1;
                heroSearchInput.setAttribute('placeholder', heroSearchPlaceholder.slice(0, placeholderIndex));

                if (placeholderIndex < heroSearchPlaceholder.length) {
                    placeholderTimeout = window.setTimeout(typePlaceholder, 90);
                }
            };

            heroSearchInput.setAttribute('placeholder', '');
            heroSearchInput.addEventListener('focus', finishPlaceholderAnimation, { once: true });
            heroSearchInput.addEventListener('input', finishPlaceholderAnimation, { once: true });
            window.addEventListener('pagehide', () => {
                window.clearTimeout(placeholderTimeout);
            }, { once: true });
            placeholderTimeout = window.setTimeout(typePlaceholder, 350);
        }

        const heroWordEl = document.getElementById('hero-animated-word');
        const heroWords = ['Petualangan Baru.', 'Pengetahuan Baru.', 'Cerita Baru.'];

        if (heroWordEl && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            let heroWordIndex = 0;

            const heroWordInterval = window.setInterval(() => {
                heroWordIndex = (heroWordIndex + 1) % heroWords.length;
                heroWordEl.classList.remove('hero-word-fade-up');
                heroWordEl.textContent = heroWords[heroWordIndex];
                window.requestAnimationFrame(() => heroWordEl.classList.add('hero-word-fade-up'));
            }, 3000);

            heroWordEl.addEventListener('animationend', (event) => {
                if (event.animationName === 'heroWordFadeUp') {
                    heroWordEl.classList.remove('hero-word-fade-up');
                }
            });

            window.addEventListener('pagehide', () => {
                window.clearInterval(heroWordInterval);
            }, { once: true });
        }

        // ========================================================
        // Hero Search Spotlight & Scope Selector (Buku Fisik / E-Book)
        // ========================================================
        (function() {
            const searchWrapper = document.getElementById('hero-search-wrapper');
            const searchBackdrop = document.getElementById('search-spotlight-backdrop');
            const closeBtn = document.getElementById('close-search-spotlight');
            const searchInput = document.getElementById('hero-opac-input');
            const focusPanel = document.getElementById('search-focus-panel');
            const scopeTrigger = document.getElementById('search-scope-trigger');
            const scopeMenu = document.getElementById('search-scope-menu');
            const scopeChevron = document.getElementById('search-scope-chevron');
            const scopeLabel = document.getElementById('search-scope-label');
            const scopeIcon = document.getElementById('search-scope-icon');
            const collectionTypeInput = document.getElementById('hero-collection-type');
            const scopeOptions = document.querySelectorAll('.search-scope-option');
            const quickPills = document.querySelectorAll('.quick-scope-pill');

            if (!searchWrapper || !searchInput) return;

            let isSpotlightActive = false;

            function openSpotlight() {
                if (isSpotlightActive) return;
                isSpotlightActive = true;
                if (searchBackdrop) {
                    searchBackdrop.classList.remove('hidden');
                    window.requestAnimationFrame(() => {
                        searchBackdrop.classList.remove('opacity-0');
                        searchBackdrop.classList.add('opacity-100');
                    });
                }
                searchWrapper.classList.add('z-[60]');
                if (focusPanel) focusPanel.classList.remove('hidden');
            }

            function closeSpotlight() {
                if (!isSpotlightActive) return;
                isSpotlightActive = false;
                closeScopeMenu();
                if (searchBackdrop) {
                    searchBackdrop.classList.remove('opacity-100');
                    searchBackdrop.classList.add('opacity-0');
                    setTimeout(() => {
                        searchBackdrop.classList.add('hidden');
                    }, 300);
                }
                searchWrapper.classList.remove('z-[60]');
                if (focusPanel) focusPanel.classList.add('hidden');
            }

            function toggleScopeMenu(e) {
                if (e) e.stopPropagation();
                openSpotlight();
                const isOpen = !scopeMenu?.classList.contains('hidden');
                if (isOpen) {
                    closeScopeMenu();
                } else {
                    scopeMenu?.classList.remove('hidden');
                    scopeChevron?.classList.add('rotate-180');
                    scopeTrigger?.setAttribute('aria-expanded', 'true');
                }
            }

            function closeScopeMenu() {
                scopeMenu?.classList.add('hidden');
                scopeChevron?.classList.remove('rotate-180');
                scopeTrigger?.setAttribute('aria-expanded', 'false');
            }

            const scopeIcons = {
                'physical': '<svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>',
                'ebook': '<svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>'
            };

            function selectScope(scope, label, placeholder) {
                if (collectionTypeInput) collectionTypeInput.value = scope;
                if (scopeLabel) scopeLabel.textContent = label;
                if (scopeIcon && scopeIcons[scope] !== undefined) scopeIcon.innerHTML = scopeIcons[scope];
                if (searchInput && placeholder) {
                    searchInput.setAttribute('placeholder', placeholder);
                }

                // Update pills active styling
                quickPills.forEach(pill => {
                    const pillScope = pill.getAttribute('data-scope') || 'physical';
                    if (pillScope === scope) {
                        pill.classList.add('border-brand-600', 'bg-brand-500/10', 'text-brand-600', 'dark:text-brand-400', 'font-bold');
                        pill.classList.remove('border-line', 'bg-surface-soft', 'text-text-muted');
                    } else {
                        pill.classList.remove('border-brand-600', 'bg-brand-500/10', 'text-brand-600', 'dark:text-brand-400', 'font-bold');
                        pill.classList.add('border-line', 'bg-surface-soft', 'text-text-muted');
                    }
                });

                closeScopeMenu();
                searchInput?.focus();
            }

            searchInput.addEventListener('focus', openSpotlight);
            searchInput.addEventListener('click', openSpotlight);
            if (scopeTrigger) scopeTrigger.addEventListener('click', toggleScopeMenu);
            if (closeBtn) closeBtn.addEventListener('click', closeSpotlight);
            if (searchBackdrop) searchBackdrop.addEventListener('click', closeSpotlight);

            // Dropdown item click
            scopeOptions.forEach(opt => {
                opt.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const scope = this.getAttribute('data-scope') || 'physical';
                    const label = this.getAttribute('data-label') || 'Buku Fisik';
                    const placeholder = this.getAttribute('data-placeholder') || 'Cari judul buku fisik siap pinjam di rak...';
                    selectScope(scope, label, placeholder);
                });
            });

            // Quick pill click
            quickPills.forEach(pill => {
                pill.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const scope = this.getAttribute('data-scope') || 'physical';
                    let label = 'Buku Fisik';
                    let placeholder = 'Cari judul buku fisik siap pinjam di rak...';
                    if (scope === 'ebook') {
                        label = 'E-Book';
                        placeholder = 'Cari judul e-book & buku digital...';
                    }
                    selectScope(scope, label, placeholder);
                });
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (isSpotlightActive && !searchWrapper.contains(e.target)) {
                    closeSpotlight();
                }
            });

            // ESC to close spotlight
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && isSpotlightActive) {
                    closeSpotlight();
                }
            });
        })();

        // ========================================================
        // Reading Education Section: Interactive Accordion with Smooth Animation
        // ========================================================
        (function() {
            const accordionItems = document.querySelectorAll('#reading-education-accordion .edu-accordion-item');
            accordionItems.forEach(item => {
                const trigger = item.querySelector('.edu-accordion-trigger');
                const content = item.querySelector('.edu-accordion-content');
                const icon = item.querySelector('.edu-accordion-icon svg');
                if (!trigger || !content) return;

                // Smooth CSS transition
                content.style.transition = 'max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease, padding 0.35s ease';
                content.style.overflow = 'hidden';

                const isInitOpen = trigger.getAttribute('aria-expanded') === 'true';
                if (!isInitOpen) {
                    content.classList.remove('hidden');
                    content.style.maxHeight = '0px';
                    content.style.opacity = '0';
                    content.style.paddingTop = '0px';
                    content.style.paddingBottom = '0px';
                    content.style.borderTopWidth = '0px';
                } else {
                    content.classList.remove('hidden');
                    content.style.maxHeight = (content.scrollHeight + 40) + 'px';
                    content.style.opacity = '1';
                }

                function closeAccordion(targetItem) {
                    const tTrigger = targetItem.querySelector('.edu-accordion-trigger');
                    const tContent = targetItem.querySelector('.edu-accordion-content');
                    const tIcon = targetItem.querySelector('.edu-accordion-icon svg');
                    if (tTrigger && tContent) {
                        tTrigger.setAttribute('aria-expanded', 'false');
                        tContent.style.maxHeight = '0px';
                        tContent.style.opacity = '0';
                        tContent.style.paddingTop = '0px';
                        tContent.style.paddingBottom = '0px';
                        tContent.style.borderTopWidth = '0px';
                        if (tIcon) tIcon.classList.remove('rotate-180');
                    }
                }

                function openAccordion(targetItem) {
                    const tTrigger = targetItem.querySelector('.edu-accordion-trigger');
                    const tContent = targetItem.querySelector('.edu-accordion-content');
                    const tIcon = targetItem.querySelector('.edu-accordion-icon svg');
                    if (tTrigger && tContent) {
                        tTrigger.setAttribute('aria-expanded', 'true');
                        tContent.style.paddingTop = '';
                        tContent.style.paddingBottom = '';
                        tContent.style.borderTopWidth = '';
                        tContent.style.maxHeight = (tContent.scrollHeight + 60) + 'px';
                        tContent.style.opacity = '1';
                        if (tIcon) tIcon.classList.add('rotate-180');
                    }
                }

                trigger.addEventListener('click', function() {
                    const isExpanded = trigger.getAttribute('aria-expanded') === 'true';

                    // Close all other items
                    accordionItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            closeAccordion(otherItem);
                        }
                    });

                    // Toggle current item
                    if (isExpanded) {
                        closeAccordion(item);
                    } else {
                        openAccordion(item);
                    }
                });
            });
        })();

        // Smooth Anchor Navigation with Sticky Header Offset
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');
                if (targetId && targetId !== '#') {
                    const targetEl = document.querySelector(targetId);
                    if (targetEl) {
                        e.preventDefault();
                        const navHeight = 72;
                        const elementPosition = targetEl.getBoundingClientRect().top;
                        const offsetPosition = elementPosition + window.pageYOffset - navHeight;
                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });
    </script>
</body>
</html>
