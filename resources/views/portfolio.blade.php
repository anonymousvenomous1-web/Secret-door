<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portofolio Kikii - Full-Stack Web Developer yang berfokus pada arsitektur sistem yang tangguh, API berkinerja tinggi, dan antarmuka web modern yang responsif.">
    <title>Kikii — Full-Stack Web Developer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html, body { background: #0D0714 !important; color: #F8F0FC; }
    </style>
</head>

<body class="antialiased min-h-screen">

    <!-- ━━━ HORIZON SUNSET GLOW & 35MM GRAIN ━━━ -->
    <div class="vice-horizon-bg" aria-hidden="true"></div>
    <div class="vice-grain" aria-hidden="true"></div>

    <!-- ━━━ HUD PAUSE-MENU NAVIGATION BAR ━━━ -->
    <header class="sticky top-0 z-50 w-full border-b" style="border-color:rgba(255,42,133,0.28);background:rgba(13,7,20,0.82);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);">
        <div class="mx-auto flex h-[74px] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

            <!-- Left: Stylized Monogram Logo -->
            <a href="{{ route('portfolio.index') }}" class="group flex items-center gap-3 shrink-0" aria-label="Halaman Beranda Portofolio Kikii">
                <div class="relative flex h-10 w-10 items-center justify-center rounded border-2 border-[#FF2A85] bg-[#120B1C] shadow-[3px_3px_0px_#00F5D4] transition-transform duration-150 group-hover:-translate-y-0.5">
                    <span class="font-display text-xl tracking-tight vice-sunset-text">K</span>
                </div>
                <div class="hidden sm:flex flex-col">
                    <span class="font-display text-lg tracking-wide text-[#F8F0FC] leading-none">KIKII.Dev</span>
                    <span class="font-mono text-[10px] tracking-[0.18em] text-[#00F5D4] uppercase">FULL-STACK DEVELOPER</span>
                </div>
            </a>

            <!-- Center: HUD Pill Navigation Tabs -->
            <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-1.5 rounded-full border px-2 py-1.5" style="border-color:rgba(255,42,133,0.28);background:rgba(18,11,28,0.85);">
                <a href="#top" class="hud-nav-pill is-active" data-hud-tab>Beranda</a>
                <a href="#projects" class="hud-nav-pill" data-hud-tab>Proyek</a>
                <a href="#architecture" class="hud-nav-pill" data-hud-tab>Keahlian</a>
                <a href="#experience" class="hud-nav-pill" data-hud-tab>Pengalaman</a>
                <a href="#contact" class="hud-nav-pill" data-hud-tab>Kontak</a>
            </nav>

            <!-- Right: Live Portfolio Telemetry Ticker + Mobile Menu -->
            <div class="flex items-center gap-3 shrink-0">
                <div class="hidden lg:flex items-center gap-2.5 rounded-md border px-3 py-1.5 font-mono text-[11px]"
                     style="border-color:rgba(0,245,212,0.3);background:rgba(9,4,14,0.85);">
                    <span class="h-2 w-2 rounded-full bg-[#00F5D4] live-dot" aria-hidden="true"></span>
                    <span class="text-[#F8F0FC] font-semibold">JAWA BARAT</span>
                    <span class="text-[#FF2A85]">&bull;</span>
                    <span class="text-[#00F5D4]">LARAVEL 12</span>
                    <span class="text-[#FF2A85]">&bull;</span>
                    <span id="leonida-clock" class="text-[#F8F0FC]">--:--</span>
                </div>

                <button id="mobile-menu-btn" type="button"
                        aria-expanded="false" aria-controls="mobile-menu"
                        aria-label="Buka menu navigasi"
                        class="flex h-11 w-11 items-center justify-center rounded border md:hidden"
                        style="border-color:rgba(255,42,133,0.45);background:rgba(26,14,42,0.8);color:#F8F0FC;">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-menu" class="hidden border-t md:hidden px-4 py-4" style="border-color:rgba(255,42,133,0.3);background:rgba(13,7,20,0.97);">
            <nav class="flex flex-col gap-2" aria-label="Navigasi Seluler">
                @foreach (['top' => 'Beranda', 'projects' => 'Proyek', 'architecture' => 'Keahlian', 'experience' => 'Pengalaman', 'contact' => 'Kontak'] as $anchor => $label)
                    <a href="#{{ $anchor }}" class="hud-nav-pill text-center py-3">{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <main id="main-content" class="relative z-10">

        <!-- ━━━ HERO SECTION: POSTCARD & POLAROID PORTFOLIO FRAMING ━━━ -->
        <section id="top" class="relative overflow-hidden pt-12 pb-20 lg:pt-20 lg:pb-28">
            <!-- Subtle Palm Silhouette Backdrop (Parallax) -->
            <svg data-parallax="0.18" class="vice-parallax-layer pointer-events-none absolute -right-16 top-6 h-[420px] w-[420px] opacity-[0.09] text-[#FF2A85]" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
                <path d="M108 195c-2-42 6-82 14-112-18-8-38-6-56 4 12-14 28-22 46-22-16-14-36-20-58-16 18-10 40-10 58 0-8-18-22-32-40-40 20 2 38 14 48 32 4-20 16-36 34-44-12 16-18 34-16 52 16-14 36-20 56-16-18 4-34 14-44 28 18 2 34 12 44 28-14-8-30-10-46-4-10 34-18 72-16 110h-20z"/>
            </svg>

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">

                    <!-- Left: Massive Stacked Portfolio Typography -->
                    <div class="lg:col-span-7 relative">
                        <div class="vice-halftone pointer-events-none absolute -inset-4 -z-10 opacity-40 rounded-2xl" aria-hidden="true"></div>

                        <div class="vice-enter vice-enter-d1 inline-flex items-center gap-2.5 rounded border px-3.5 py-1.5 mb-6"
                             style="border-color:rgba(255,42,133,0.45);background:linear-gradient(135deg, rgba(255,42,133,0.18), rgba(255,123,0,0.12));">
                            <span class="h-2 w-2 rounded-full bg-[#00F5D4] live-dot" aria-hidden="true"></span>
                            <span class="font-mono text-xs font-semibold tracking-wider text-[#F8F0FC] uppercase">
                                Terbuka untuk Peluang Kerja &amp; Kolaborasi Proyek
                            </span>
                        </div>

                        <h1 class="vice-enter vice-enter-d2 font-display text-5xl sm:text-7xl lg:text-[5rem] text-[#F8F0FC] vice-chromatic-hover">
                            <span class="block">SELAMAT DATANG, WAHAI</span>
                            <span class="block vice-white-glow mt-1">KIKIAWAN &amp; KIKIAWATI!</span>
                            <span class="block text-2xl sm:text-3xl lg:text-4xl mt-3 text-[#D7C6EB]">FULL-STACK WEB DEVELOPER PORTFOLIO</span>
                        </h1>

                        <p class="vice-enter vice-enter-d3 mt-6 max-w-xl text-base sm:text-lg leading-relaxed text-[#D7C6EB]">
                            Halo! Saya <strong class="text-[#F8F0FC]">Kikii</strong>, seorang Full-Stack Developer yang berfokus merancang aplikasi web yang rapi, cepat, dan mudah dipelihara. Mengembangkan solusi digital menggunakan ekosistem <strong class="text-[#FF2A85]">Laravel</strong>, <strong class="text-[#FF7B00]">PHP</strong>, serta JavaScript modern dengan arsitektur data yang terstruktur.
                        </p>

                        <!-- Skewed Signature CTAs -->
                        <div class="vice-enter vice-enter-d4 mt-9 flex flex-wrap items-center gap-4">
                            <a href="#projects" class="btn-vice-primary">
                                <span>
                                    Lihat Hasil Karya
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                </span>
                            </a>
                            <a href="#contact" class="btn-vice-secondary">
                                <span>Mari Berkolaborasi</span>
                            </a>
                        </div>

                        <!-- Stack Chips -->
                        <div class="vice-enter vice-enter-d4 mt-10 border-t pt-6" style="border-color:rgba(255,42,133,0.28);">
                            <p class="mb-3 font-ui text-[11px] text-[#00F5D4]">Teknologi Utama</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach (['Laravel 12', 'PHP 8.5', 'PostgreSQL / MySQL', 'Next JS', 'Tailwind CSS', 'JavaScript & Alpine.js', 'Docker'] as $tech)
                                    <span data-chip-pop class="rounded border px-3 py-1 font-mono text-xs text-[#F8F0FC] transition-transform duration-150 hover:-translate-y-0.5 hover:border-[#00F5D4] cursor-pointer"
                                          style="border-color:rgba(255,42,133,0.35);background:rgba(18,11,28,0.85);">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Right: Tilted Overlapping Portfolio Postcard & System Spec Polaroid (Interactive Click + Parallax) -->
                    <div class="lg:col-span-5 relative flex items-center justify-center min-h-[430px] vice-enter vice-enter-d3" data-parallax="-0.12">
                        <!-- Back Postcard: Featured Site Preview -->
                        <div data-postcard="back" class="vice-postcard vice-brackets cursor-pointer absolute right-0 top-0 w-64 sm:w-72 p-2.5 rotate-[5deg] z-10">
                            <div class="relative aspect-[16/10] overflow-hidden bg-gradient-to-br from-[#2B0F3A] via-[#FF006E]/35 to-[#FF7B00]/45">
                                <svg class="absolute inset-0 h-full w-full opacity-75" viewBox="0 0 320 200" fill="none" aria-hidden="true">
                                    <rect width="320" height="200" fill="url(#vcSun)"/>
                                    <circle cx="220" cy="75" r="42" fill="url(#vcOrb)"/>
                                    <path d="M0 155h35v-38h22v38h18v-58h28v58h20v-44h30v44h24v-68h34v68h22v-36h30v36h57v45H0z" fill="#0D0714"/>
                                    <defs>
                                        <linearGradient id="vcSun" x1="0" y1="0" x2="320" y2="200">
                                            <stop offset="0%" stop-color="#120B1C"/>
                                            <stop offset="60%" stop-color="#2B0F3A"/>
                                            <stop offset="100%" stop-color="#FF2A85" stop-opacity="0.45"/>
                                        </linearGradient>
                                        <linearGradient id="vcOrb" x1="220" y1="33" x2="220" y2="117">
                                            <stop offset="0%" stop-color="#FF7B00"/>
                                            <stop offset="100%" stop-color="#FF2A85"/>
                                        </linearGradient>
                                    </defs>
                                </svg>
                                <span class="absolute top-2 left-2 rounded bg-[#0D0714]/85 px-2 py-0.5 font-mono text-[10px] font-bold text-[#00F5D4]">
                                    LIVE // mrizqys.web.id
                                </span>
                            </div>
                            <div class="mt-2.5 flex items-center justify-between px-1 pb-1">
                                <span class="font-display text-lg tracking-wide text-[#F8F0FC]">PAKSADITA PAKSI</span>
                                <span class="font-mono text-[10px] text-[#FF2A85]">ONLINE</span>
                            </div>
                        </div>

                        <!-- Front Polaroid Card: ringkasan_sistem.json -->
                        <div data-postcard="front" class="vice-postcard vice-brackets cursor-pointer relative -left-4 top-16 w-72 sm:w-80 p-4 -rotate-[3deg] z-20" style="border-color:#FF2A85;">
                            <div class="flex items-center justify-between border-b pb-3" style="border-color:rgba(255,42,133,0.3);">
                                <div class="flex gap-1.5" aria-hidden="true">
                                    <span class="h-2.5 w-2.5 rounded-full bg-[#FF2A85]"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-[#FF7B00]"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-[#00F5D4]"></span>
                                </div>
                                <span class="font-mono text-[11px] text-[#00F5D4]">ringkasan_sistem.json</span>
                            </div>

                            <div class="mt-4 space-y-3 font-mono text-xs">
                                <div class="rounded border p-3" style="border-color:rgba(255,42,133,0.28);background:#09040E;">
                                    <span class="font-bold text-[#FF2A85]">$ cek_arsitektur --rinci</span>
                                    <p class="mt-1.5 text-[11px] leading-relaxed text-[#D7C6EB]">
                                        Struktur aplikasi modular, antrean latar belakang yang efisien, dan pengecekan tipe kode ketat.
                                    </p>
                                </div>

                                <div class="grid grid-cols-2 gap-2.5">
                                    <div class="rounded border p-2.5" style="border-color:rgba(255,42,133,0.25);background:#09040E;">
                                        <span class="text-[10px] text-[#B8A5CC]">Pengujian</span>
                                        <p class="mt-0.5 font-bold text-[#F8F0FC]">PHPUnit Suite</p>
                                        <p class="text-[10px] text-[#00F5D4]">Feature &amp; Unit</p>
                                    </div>
                                    <div class="rounded border p-2.5" style="border-color:rgba(255,42,133,0.25);background:#09040E;">
                                        <span class="text-[10px] text-[#B8A5CC]">Standar</span>
                                        <p class="mt-0.5 font-bold text-[#F8F0FC]">PSR-12 / Pint</p>
                                        <p class="text-[10px] text-[#FF7B00]">Strict types</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between border-t pt-2.5 text-[10px] text-[#B8A5CC]" style="border-color:rgba(255,42,133,0.2);">
                                    <span>PHP 8.5 &bull; LARAVEL 12</span>
                                    <span class="text-[#00F5D4]">VITE PIPELINE</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ━━━ ART DECO & RADAR SECTION DIVIDER ━━━ -->
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" aria-hidden="true">
            <div class="flex items-center gap-4">
                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-[#FF2A85]/50 to-[#FF7B00]/50"></div>
                <svg class="h-6 w-24 text-[#FF2A85]" viewBox="0 0 120 24" fill="none">
                    <path d="M10 12h30l8-8 12 16 12-16 8 8h30" stroke="currentColor" stroke-width="1.8"/>
                    <circle cx="60" cy="12" r="3" fill="#00F5D4"/>
                </svg>
                <div class="h-px flex-1 bg-gradient-to-l from-transparent via-[#FF2A85]/50 to-[#FF7B00]/50"></div>
            </div>
        </div>

        <!-- ━━━ HIGHLIGHT SHOWCASE FEED (DRAG-SCROLL 9:16 & 16:9) ━━━ -->
        <section id="highlights" class="py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
                    <div>
                        <span class="font-ui text-xs text-[#00F5D4]">SOROTAN KARYA // GESER HORIZONTAL</span>
                        <h2 class="font-display mt-2 text-3xl sm:text-5xl text-[#F8F0FC] vice-chromatic-hover">
                            HIGHLIGHT <span class="vice-sunset-text">ARSITEKTUR</span> &amp; PRODUK
                        </h2>
                    </div>
                    <p class="font-mono text-xs text-[#B8A5CC]">
                        [ DRAG UNTUK MENJELAJAHI ]
                    </p>
                </div>

                @php
                    $highlights = [
                        ['ratio' => '9/16', 'width' => 'w-[240px]', 'badge' => 'LIVE • ONLINE', 'pin' => 'mrizqys.web.id', 'tag' => 'Web Interaktif', 'title' => 'Paksadita Paksi: Portofolio & platform web responsif berkecepatan tinggi', 'likes' => 142, 'accent' => '#FF2A85'],
                        ['ratio' => '16/9', 'width' => 'w-[340px]', 'badge' => '35K EVENTS/S',  'pin' => 'REDIS STREAMS', 'tag' => 'Telemetry', 'title' => 'LogPulse: Agregasi error & telemetri log waktu nyata berbasis Laravel', 'likes' => 98, 'accent' => '#00F5D4'],
                        ['ratio' => '9/16', 'width' => 'w-[240px]', 'badge' => '< 180MS PARSE', 'pin' => 'AST PARSER', 'tag' => 'Dev Tool', 'title' => 'SchemaCraft: Pemodel skema database visual & generator migrasi dua arah', 'likes' => 115, 'accent' => '#FF7B00'],
                        ['ratio' => '16/9', 'width' => 'w-[340px]', 'badge' => '< 1.2% CPU',   'pin' => 'HORIZON QUEUE', 'tag' => 'Backend & API', 'title' => 'QueueMaster: Profiler eksekusi background job & deteksi bottleneck memori', 'likes' => 84, 'accent' => '#FF2A85'],
                    ];
                @endphp

                <div id="leonida-drag-gallery" class="leonida-feed-scroll flex items-end gap-6 overflow-x-auto pb-5">
                    @foreach ($highlights as $idx => $item)
                        <article class="vice-glass vice-brackets shrink-0 {{ $item['width'] }} rounded-xl p-3 reveal reveal-delay-{{ min($idx + 1, 4) }}">
                            <div class="relative overflow-hidden rounded-lg bg-[#09040E]" style="aspect-ratio: {{ $item['ratio'] }};">
                                <div class="absolute inset-0" style="background:radial-gradient(circle at 30% 25%, {{ $item['accent'] }}38, #120B1C 72%);"></div>
                                <div class="vice-halftone absolute inset-0 opacity-35"></div>

                                <div class="absolute top-3 left-3 inline-flex items-center gap-1.5 rounded bg-[#FF006E] px-2.5 py-1 font-mono text-[10px] font-bold text-white shadow-[0_0_12px_rgba(255,0,110,0.65)]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-white live-dot"></span>
                                    {{ $item['badge'] }}
                                </div>

                                <div class="absolute top-3 right-3 inline-flex items-center gap-1 rounded border px-2 py-0.5 font-mono text-[10px] text-[#00F5D4]"
                                     style="border-color:rgba(0,245,212,0.4);background:rgba(9,4,14,0.82);">
                                    {{ $item['pin'] }}
                                </div>

                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#0D0714] via-[#0D0714]/85 to-transparent p-3.5">
                                    <p class="font-mono text-[11px] text-[#FF2A85]">{{ $item['tag'] }}</p>
                                    <h3 class="mt-0.5 text-sm font-semibold text-[#F8F0FC] leading-snug">{{ $item['title'] }}</h3>
                                </div>
                            </div>

                            <div class="mt-3 flex items-center justify-between font-mono text-xs">
                                <button type="button" data-reaction-btn
                                        class="inline-flex items-center gap-1.5 rounded border px-2.5 py-1 text-[#F8F0FC] transition-all hover:border-[#FF2A85] hover:bg-[#FF2A85]/15"
                                        style="border-color:rgba(255,42,133,0.35);">
                                    <svg class="h-3.5 w-3.5 text-[#FF2A85]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                    </svg>
                                    <span data-reaction-count>{{ $item['likes'] }}</span>
                                </button>
                                <a href="#projects" class="text-[10px] text-[#00F5D4] hover:underline">DETAIL &rarr;</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ━━━ PROJECTS SHOWCASE (PORTFOLIO CONTENT + VICE CITY GLASS) ━━━ -->
        <section id="projects" class="py-20 border-t" style="border-color:rgba(255,42,133,0.22);background:rgba(18,11,28,0.55);">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <!-- Section Header + Morphing Filter Tabs -->
                <div class="reveal flex flex-col md:flex-row md:items-end md:justify-between gap-6">
                    <div>
                        <span class="font-ui text-xs text-[#FF2A85]">PORTOFOLIO // KATEGORI KARYA</span>
                        <h2 class="font-display mt-2 text-4xl sm:text-5xl text-[#F8F0FC] vice-chromatic-hover">
                            KARYA &amp; <span class="vice-sunset-text">PROYEK</span> PILIHAN
                        </h2>
                        <p class="mt-3 max-w-xl text-sm sm:text-base text-[#B8A5CC]">
                            Kumpulan aplikasi web nyata, integrasi sistem, dan karya digital yang dibangun dengan perhatian pada kualitas performa dan estetika.
                        </p>
                    </div>

                    <div id="project-filter-tablist"
                         class="relative grid grid-cols-2 sm:inline-flex p-1.5 rounded-full border gap-1"
                         style="border-color:rgba(255,42,133,0.35);background:rgba(9,4,14,0.85);"
                         role="tablist"
                         aria-label="Kategori Proyek">
                        <div id="project-filter-pill" class="filter-morph-pill" aria-hidden="true"></div>

                        @php
                            $translatedTabs = [
                                'all' => 'Semua Karya',
                                'full-stack' => 'Aplikasi Web',
                                'backend-api' => 'Backend & API',
                                'dev-tool' => 'Alat & Utilitas',
                            ];
                        @endphp
                        @foreach ($categories as $key => $label)
                            <button type="button"
                                    role="tab"
                                    id="filter-tab-{{ $key }}"
                                    aria-selected="{{ $key === 'all' ? 'true' : 'false' }}"
                                    tabindex="{{ $key === 'all' ? '0' : '-1' }}"
                                    data-category="{{ $key }}"
                                    class="project-filter-tab relative z-10 min-h-[40px] rounded-full px-4 py-2 text-[11px] font-bold whitespace-nowrap transition-colors">
                                {{ $translatedTabs[$key] ?? $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Featured Showcase: Paksadita Paksi -->
                <div class="reveal vice-glass vice-brackets mt-10 rounded-xl p-6 sm:p-8" style="border-color:rgba(255,42,133,0.5);">
                    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-center">
                        <div class="lg:col-span-7">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="rounded bg-[#FF2A85] px-3 py-1 font-mono text-xs font-bold text-white shadow-[0_0_16px_rgba(255,42,133,0.45)]">
                                    ★ PROYEK UNGGULAN
                                </span>
                                <span class="rounded border px-2.5 py-1 font-mono text-xs font-semibold text-[#00F5D4]"
                                      style="border-color:rgba(0,245,212,0.4);background:rgba(0,245,212,0.08);">
                                    Web Interaktif &amp; Portofolio
                                </span>
                            </div>

                            <h3 class="font-display mt-4 text-3xl sm:text-4xl text-[#F8F0FC]">
                                PAKSADITA PAKSI
                            </h3>
                            <p class="mt-2 text-sm sm:text-base leading-relaxed text-[#D7C6EB]">
                                Platform web interaktif dan portofolio digital yang menyajikan pengalaman visual memikat, navigasi yang responsif, serta performa pemuatan yang cepat di berbagai ukuran layar.
                            </p>

                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach (['Laravel', 'PHP', 'Tailwind CSS', 'JavaScript', 'Responsive Web'] as $tech)
                                    <span class="rounded border px-2.5 py-1 font-mono text-xs text-[#F8F0FC]"
                                          style="border-color:rgba(255,42,133,0.35);background:#09040E;">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>

                            <div class="mt-6 flex flex-wrap items-center gap-3">
                                <a href="https://mrizqys.web.id" target="_blank" rel="noopener noreferrer" class="btn-vice-primary">
                                    <span>
                                        Buka Live Preview (mrizqys.web.id)
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </span>
                                </a>
                            </div>
                        </div>

                        <div class="lg:col-span-5">
                            <div class="rounded-lg border p-5" style="border-color:rgba(255,42,133,0.35);background:#09040E;">
                                <div class="flex items-center justify-between border-b pb-3" style="border-color:rgba(255,42,133,0.22);">
                                    <span class="font-mono text-xs font-bold text-[#FF2A85]">Pratinjau Situs</span>
                                    <span class="font-mono text-[11px] text-[#00F5D4]">mrizqys.web.id</span>
                                </div>
                                <div class="mt-4 space-y-3 font-mono text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[#B8A5CC]">Status Web:</span>
                                        <span class="inline-flex items-center gap-1.5 font-bold text-[#00F5D4]">
                                            <span class="h-2 w-2 rounded-full bg-[#00F5D4] live-dot"></span> Online &amp; Aktif
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-[#B8A5CC]">Domain:</span>
                                        <span class="text-[#F8F0FC]">mrizqys.web.id</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-[#B8A5CC]">Aksesibilitas:</span>
                                        <span class="text-[#FF7B00]">Mobile &amp; Desktop Ready</span>
                                    </div>
                                </div>
                                <a href="https://mrizqys.web.id" target="_blank" rel="noopener noreferrer"
                                   class="btn-vice-secondary mt-5 w-full">
                                    <span>Kunjungi Situs Sekarang &rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                @php
                    $displayProjects = $projects->isNotEmpty() ? $projects : collect([
                        (object)[
                            'id' => 1,
                            'title' => 'Paksadita Paksi',
                            'slug' => 'paksadita-paksi',
                            'category' => 'full-stack',
                            'category_label' => 'Web App & Portofolio',
                            'tagline' => 'Platform web interaktif dan portofolio personal yang responsif dan modern.',
                            'description' => 'Paksadita Paksi adalah platform website interaktif yang dibangun dengan fokus pada kenyamanan penjelajahan, estetika visual yang elegan, dan performa tinggi di berbagai ukuran layar.',
                            'architecture_notes' => 'Dioptimalkan dengan prinsip clean code, struktur komponen modular, dan kompresi aset untuk pemuatan super cepat.',
                            'key_features' => [
                                'Desain responsif yang adaptif untuk smartphone, tablet, hingga desktop',
                                'Navigasi yang intuitif dengan hierarki informasi yang jelas',
                                'Waktu muat halaman instan dan performa optimal',
                                'Tampilan visual modern yang memanjakan mata',
                            ],
                            'tech_stack' => ['Laravel', 'PHP', 'Tailwind CSS', 'JavaScript'],
                            'github_url' => null,
                            'demo_url' => 'https://mrizqys.web.id',
                            'system_metrics' => 'Live & aktif di mrizqys.web.id',
                        ],
                        (object)[
                            'id' => 2,
                            'title' => 'LogPulse',
                            'slug' => 'logpulse-realtime-monitor',
                            'category' => 'full-stack',
                            'category_label' => 'Aplikasi Full-Stack',
                            'tagline' => 'Agregasi pelacakan error dan telemetri log waktu nyata untuk layanan berbasis Laravel.',
                            'description' => 'Sistem monitoring log yang mengumpulkan trace error aplikasi secara terpusat, mengelompokkannya secara otomatis, dan memberikan notifikasi instan.',
                            'architecture_notes' => 'Menggunakan Redis buffering untuk menangani lonjakan data tanpa kehilangan paket informasi log.',
                            'key_features' => [
                                'Pemrosesan log berkecepatan tinggi dengan Redis Streams',
                                'Dashboard visual interaktif untuk pelacakan error',
                                'Integrasi notifikasi ke berbagai kanal komunikasi',
                            ],
                            'tech_stack' => ['Laravel 12', 'PostgreSQL', 'Redis Streams', 'Tailwind CSS', 'Alpine.js'],
                            'github_url' => 'https://github.com/example/logpulse',
                            'demo_url' => null,
                            'system_metrics' => '35.000 events/detik',
                        ],
                        (object)[
                            'id' => 3,
                            'title' => 'SchemaCraft',
                            'slug' => 'schemacraft-database-designer',
                            'category' => 'dev-tool',
                            'category_label' => 'Alat Pengembang',
                            'tagline' => 'Pemodel skema database visual dan generator migrasi Laravel dua arah.',
                            'description' => 'Aplikasi untuk mendesain relasi tabel database secara visual dan langsung menghasilkan file migrasi, model Eloquent, serta factory yang rapi dan terstandarisasi.',
                            'architecture_notes' => 'Menggunakan AST parser untuk mengonversi rantai metode migrasi langsung ke dalam grafik node relasional.',
                            'key_features' => [
                                'Sinkronisasi dua arah antara kanvas visual dan file migrasi',
                                'Deteksi otomatis konflik referensi foreign key',
                                'Ekspor model Eloquent lengkap dengan relasi ter-typehint',
                            ],
                            'tech_stack' => ['PHP 8.5', 'Laravel 12', 'Tailwind CSS', 'TypeScript'],
                            'github_url' => 'https://github.com/example/schemacraft',
                            'demo_url' => null,
                            'system_metrics' => '120+ tabel < 180ms',
                        ],
                        (object)[
                            'id' => 4,
                            'title' => 'QueueMaster',
                            'slug' => 'queuemaster-horizon-profiler',
                            'category' => 'backend-api',
                            'category_label' => 'Backend & API',
                            'tagline' => 'Profiler eksekusi job dan telemetri latensi untuk antrean Laravel.',
                            'description' => 'Alat pemantau antrean Laravel untuk mendeteksi bottleneck pemrosesan background job dan penggunaan memori sebelum memengaruhi ketersediaan layanan.',
                            'architecture_notes' => 'Merekam siklus hidup job dengan overhead memori yang sangat rendah.',
                            'key_features' => [
                                'Pelacakan durasi, selisih memori, dan jumlah query database per job',
                                'Deteksi otomatis kejanggalan durasi eksekusi',
                                'Fitur jeda dan coba ulang job yang aman',
                            ],
                            'tech_stack' => ['Laravel 12', 'PHP 8.5', 'PostgreSQL', 'Tailwind CSS'],
                            'github_url' => 'https://github.com/example/queuemaster',
                            'demo_url' => null,
                            'system_metrics' => 'CPU < 1.2%',
                        ],
                    ]);
                @endphp

                <!-- Projects Grid -->
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($displayProjects as $index => $project)
                        <article class="project-card vice-glass vice-brackets reveal reveal-delay-{{ min($index + 1, 4) }} flex flex-col rounded-xl p-6"
                                 data-category="{{ $project->category }}"
                                 data-project-json="{{ json_encode([
                                     'id' => $project->id,
                                     'title' => $project->title,
                                     'slug' => $project->slug,
                                     'category' => $project->category,
                                     'categoryLabel' => $project->category_label ?? $project->category,
                                     'tagline' => $project->tagline,
                                     'description' => $project->description,
                                     'architectureNotes' => $project->architecture_notes,
                                     'keyFeatures' => $project->key_features,
                                     'techStack' => $project->tech_stack,
                                     'githubUrl' => $project->github_url,
                                     'demoUrl' => $project->demo_url,
                                     'systemMetrics' => $project->system_metrics,
                                 ]) }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded border px-2.5 py-0.5 font-mono text-[11px] font-bold text-[#FF2A85]"
                                      style="border-color:rgba(255,42,133,0.45);background:rgba(255,42,133,0.12);">
                                    {{ $project->category_label ?? $project->category }}
                                </span>
                                @if (!empty($project->system_metrics))
                                    <span class="max-w-[150px] truncate font-mono text-[11px] text-[#00F5D4]" title="{{ $project->system_metrics }}">
                                        {{ $project->system_metrics }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="font-display mt-4 text-2xl tracking-wide text-[#F8F0FC]">{{ $project->title }}</h3>
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-[#B8A5CC]">{{ $project->tagline }}</p>

                            <div class="mt-4 flex flex-wrap gap-1.5">
                                @foreach (array_slice($project->tech_stack ?? [], 0, 4) as $chip)
                                    <span class="rounded border px-2 py-0.5 font-mono text-[10px] text-[#F8F0FC]"
                                          style="border-color:rgba(255,42,133,0.28);background:#09040E;">
                                        {{ $chip }}
                                    </span>
                                @endforeach
                            </div>

                            <div class="mt-6 flex items-center justify-between gap-2 border-t pt-4" style="border-color:rgba(255,42,133,0.22);">
                                <button type="button" data-open-project-modal
                                        class="font-ui inline-flex min-h-[40px] items-center gap-1.5 text-xs text-[#FF2A85] hover:text-[#00F5D4] transition-colors">
                                    Detail Proyek
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>

                                <div class="flex items-center gap-2">
                                    @if (!empty($project->demo_url))
                                        <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer"
                                           class="font-mono text-xs text-[#00F5D4] hover:underline">
                                            Live Preview &rarr;
                                        </a>
                                    @endif

                                    @if (!empty($project->github_url))
                                        <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer"
                                           aria-label="Lihat kode sumber {{ $project->title }} di GitHub"
                                           class="flex h-9 w-9 items-center justify-center rounded border text-[#B8A5CC] hover:border-[#FF2A85] hover:text-[#FF2A85]"
                                           style="border-color:rgba(255,42,133,0.3);">
                                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div id="projects-empty-state" class="hidden mt-8 rounded-xl border border-dashed p-10 text-center" style="border-color:rgba(255,42,133,0.4);">
                    <p class="font-display text-2xl text-[#F8F0FC]">Belum ada proyek di kategori ini.</p>
                    <p class="mt-1 font-mono text-xs text-[#B8A5CC]">Silakan pilih tab kategori lainnya di atas.</p>
                </div>
            </div>
        </section>

        <!-- ━━━ ARCHITECTURE / SKILLS ━━━ -->
        <section id="architecture" class="py-20 border-t" style="border-color:rgba(255,42,133,0.2);">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal mb-12 max-w-2xl">
                    <span class="font-ui text-xs text-[#00F5D4]">ARSITEKTUR &amp; STANDAR</span>
                    <h2 class="font-display mt-2 text-4xl sm:text-5xl text-[#F8F0FC] vice-chromatic-hover">
                        KEAHLIAN &amp; <span class="vice-sunset-text">PENDEKATAN</span> TEKNIS
                    </h2>
                    <p class="mt-3 text-sm sm:text-base text-[#B8A5CC]">
                        Prinsip kerja saya dalam membangun sistem: terstruktur, mudah dipelihara, dan memiliki performa nyata yang terukur.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <!-- Card 1 -->
                    <div class="vice-glass vice-brackets reveal reveal-delay-1 rounded-xl p-6">
                        <div class="flex h-11 w-11 items-center justify-center rounded border text-[#00F5D4]"
                             style="border-color:rgba(0,245,212,0.4);background:rgba(0,245,212,0.08);">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                            </svg>
                        </div>
                        <h3 class="font-display mt-5 text-2xl text-[#F8F0FC]">Backend Cepat &amp; Tangguh</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#B8A5CC]">
                            Optimalisasi database, caching efisien dengan Redis, dan pemrosesan antrean latar belakang agar performa web tetap prima.
                        </p>
                        <ul class="mt-5 space-y-2">
                            @foreach (['Struktur &amp; Indeks Relasi Database Efisien', 'Redis Streams &amp; Manajemen Caching', 'Arsitektur RESTful API yang Bersih &amp; Aman'] as $item)
                                <li class="flex items-center gap-2.5 font-mono text-xs text-[#F8F0FC]">
                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#FF2A85]" aria-hidden="true"></span>
                                    {!! $item !!}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Card 2 -->
                    <div class="vice-glass vice-brackets reveal reveal-delay-2 rounded-xl p-6">
                        <div class="flex h-11 w-11 items-center justify-center rounded border text-[#FF2A85]"
                             style="border-color:rgba(255,42,133,0.45);background:rgba(255,42,133,0.12);">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                            </svg>
                        </div>
                        <h3 class="font-display mt-5 text-2xl text-[#F8F0FC]">Antarmuka Web yang Nyaman</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#B8A5CC]">
                            Penerapan HTML5 semantik, kontras warna yang nyaman di mata, aksesibilitas ramah pengguna, dan tata letak responsif di setiap perangkat.
                        </p>
                        <ul class="mt-5 space-y-2">
                            @foreach (['Desain Responsif &amp; Modern dengan Tailwind CSS', 'Aksesibilitas &amp; Struktur Navigasi Ramah Pengguna', 'Formulir Interaktif dengan Validasi Cepat'] as $item)
                                <li class="flex items-center gap-2.5 font-mono text-xs text-[#F8F0FC]">
                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#00F5D4]" aria-hidden="true"></span>
                                    {!! $item !!}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Card 3 -->
                    <div class="vice-glass vice-brackets reveal reveal-delay-3 rounded-xl p-6">
                        <div class="flex h-11 w-11 items-center justify-center rounded border text-[#FF7B00]"
                             style="border-color:rgba(255,123,0,0.45);background:rgba(255,123,0,0.12);">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h3 class="font-display mt-5 text-2xl text-[#F8F0FC]">Kualitas Kode &amp; Pengujian</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#B8A5CC]">
                            Pengujian otomatis menggunakan PHPUnit, penegakan standar kode PSR, dan workflow terstandarisasi untuk mencegah potensi bug.
                        </p>
                        <ul class="mt-5 space-y-2">
                            @foreach (['Automated Testing PHPUnit (Feature &amp; Unit)', 'Standar Kode dengan Laravel Pint', 'Konfigurasi Docker yang Konsisten &amp; Reusable'] as $item)
                                <li class="flex items-center gap-2.5 font-mono text-xs text-[#F8F0FC]">
                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#FF7B00]" aria-hidden="true"></span>
                                    {!! $item !!}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ━━━ EXPERIENCE TIMELINE ━━━ -->
        <section id="experience" class="py-20 border-t" style="border-color:rgba(255,42,133,0.2);background:rgba(18,11,28,0.45);">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal mb-12 max-w-2xl">
                    <span class="font-ui text-xs text-[#FF2A85]">REKAM JEJAK</span>
                    <h2 class="font-display mt-2 text-4xl sm:text-5xl text-[#F8F0FC] vice-chromatic-hover">
                        PENGALAMAN &amp; <span class="vice-sunset-text">PERJALANAN</span> KERJA
                    </h2>
                    <p class="mt-3 text-sm sm:text-base text-[#B8A5CC]">
                        Rekam jejak dalam membangun sistem perangkat lunak, merancang antarmuka, dan memberikan solusi teknologi yang berdampak nyata.
                    </p>
                </div>

                <div class="ml-2 space-y-10 border-l-2 sm:ml-4" style="border-color:rgba(255,42,133,0.35);">
                    @foreach ([
                        ['title' => 'Senior Full-Stack Engineer', 'period' => '2023 - Sekarang', 'sub' => 'Sistem Terdistribusi &amp; Aplikasi Web Modern', 'active' => true,  'body' => 'Merancang dan memimpin arsitektur sistem berbasis Laravel modular. Mengoptimalkan antrean latar belakang Redis untuk memproses ratusan ribu tugas terjadwal harian serta meningkatkan kecepatan respon sistem.'],
                        ['title' => 'Backend Laravel Developer',  'period' => '2021 - 2023',     'sub' => 'Layanan API &amp; Arsitektur Database',           'active' => false, 'body' => 'Membangun integrasi gateway pembayaran yang aman, sistem webhook otomatis, serta RESTful API terstruktur untuk kebutuhan aplikasi mobile dan antarmuka web.'],
                        ['title' => 'Software Engineer',          'period' => '2019 - 2021',     'sub' => 'Pengembangan Web Full-Stack',                     'active' => false, 'body' => 'Mengembangkan portal klien, dashboard manajemen data internal, dan sistem laporan otomatis menggunakan Laravel, MySQL, serta JavaScript modern.'],
                    ] as $i => $role)
                        <div class="reveal reveal-delay-{{ $i + 1 }} relative pl-8 sm:pl-10">
                            <span class="absolute -left-[9px] mt-1.5 h-4 w-4 rounded-full border-2"
                                  style="background:{{ $role['active'] ? '#FF2A85' : '#120B1C' }};border-color:{{ $role['active'] ? '#00F5D4' : '#FF2A85' }};{{ $role['active'] ? 'box-shadow:0 0 12px rgba(255,42,133,0.75);' : '' }}"
                                  aria-hidden="true"></span>

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                <h3 class="font-display text-2xl text-[#F8F0FC]">{{ $role['title'] }}</h3>
                                <span class="font-mono text-xs font-bold text-[#00F5D4]">{{ $role['period'] }}</span>
                            </div>
                            <p class="mt-1 font-ui text-xs text-[#FF2A85]">{!! $role['sub'] !!}</p>
                            <p class="mt-3 text-sm leading-relaxed text-[#D7C6EB]">{{ $role['body'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ━━━ CONTACT & INTERACTIVE UI TUNER ━━━ -->
        <section id="contact" class="py-20 border-t" style="border-color:rgba(255,42,133,0.22);">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">

                    <!-- Left: Portfolio Contact Details + Neon HUD Tuner -->
                    <div class="lg:col-span-5 reveal space-y-6">
                        <div>
                            <span class="font-ui text-xs text-[#00F5D4]">KONTAK LANGSUNG</span>
                            <h2 class="font-display mt-2 text-4xl sm:text-5xl text-[#F8F0FC]">
                                MARI <span class="vice-sunset-text">TERHUBUNG</span>
                            </h2>
                            <p class="mt-3 text-sm sm:text-base leading-relaxed text-[#B8A5CC]">
                                Punya ide proyek menarik, butuh bantuan arsitektur sistem web, atau ingin mengajak kolaborasi? Pintu selalu terbuka, silakan tinggalkan pesan.
                            </p>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-center gap-4">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded border text-[#FF2A85]"
                                      style="border-color:rgba(255,42,133,0.4);background:#09040E;" aria-hidden="true">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="block font-mono text-xs text-[#B8A5CC]">Email Langsung</span>
                                    <a href="mailto:gamergoblin889@gmail.com" class="font-semibold text-[#F8F0FC] hover:text-[#00F5D4] transition-colors">
                                        gamergoblin889@gmail.com
                                    </a>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded border text-[#00F5D4]"
                                      style="border-color:rgba(0,245,212,0.4);background:#09040E;" aria-hidden="true">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <circle cx="12" cy="11" r="3"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="block font-mono text-xs text-[#B8A5CC]">Domisili</span>
                                    <span class="font-semibold text-[#F8F0FC]">Jawa Barat, Indonesia</span>
                                </div>
                            </div>
                        </div>

                        <!-- Interactive Vice Neon Tuner -->
                        <div class="vice-glass vice-brackets rounded-xl p-5 space-y-5">
                            <div>
                                <div class="flex items-center justify-between font-mono text-xs mb-2">
                                    <label for="neon-intensity-slider" class="text-[#F8F0FC] uppercase font-semibold">Intensitas Neon Horizon</label>
                                    <span id="neon-intensity-value" class="text-[#FF2A85] font-bold">85%</span>
                                </div>
                                <input id="neon-intensity-slider" type="range" min="20" max="100" value="85" class="vice-slider">
                            </div>

                            <div class="flex items-center justify-between border-t pt-4" style="border-color:rgba(255,42,133,0.2);">
                                <div>
                                    <p class="font-ui text-[11px] text-[#F8F0FC]">Chromatic Glow Boost</p>
                                    <p class="font-mono text-[10px] text-[#B8A5CC] mt-0.5">Saturasi neon Vice City</p>
                                </div>
                                <label class="inline-flex items-center cursor-pointer">
                                    <input id="chromatic-toggle" type="checkbox" class="sr-only vice-toggle-input" checked>
                                    <span class="vice-toggle-track">
                                        <span class="vice-toggle-thumb"></span>
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Portfolio Contact Form -->
                    <div class="lg:col-span-7 reveal reveal-delay-2">
                        <div class="vice-glass vice-brackets rounded-xl p-6 sm:p-8">
                            <div class="mb-6 flex items-center justify-between border-b pb-4" style="border-color:rgba(255,42,133,0.25);">
                                <h3 class="font-display text-3xl text-[#F8F0FC]">KIRIM <span class="vice-sunset-text">PESAN</span></h3>
                                <span class="font-mono text-xs text-[#00F5D4]">DIRECT // INBOX</span>
                            </div>

                            @if (session('success'))
                                <div tabindex="-1" class="mb-6 rounded border p-4 font-mono text-xs"
                                     style="border-color:#00F5D4;background:rgba(0,245,212,0.1);color:#00F5D4;">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <div id="contact-form-status" class="hidden mb-6" tabindex="-1"></div>

                            <form id="contact-form" action="{{ route('portfolio.contact.store') }}" method="POST" class="space-y-5" novalidate>
                                @csrf

                                <div class="hidden" aria-hidden="true">
                                    <label for="company_hp">Biarkan bidang ini kosong</label>
                                    <input type="text" id="company_hp" name="company_hp" tabindex="-1" autocomplete="off">
                                </div>

                                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                    <div>
                                        <label for="contact-name" class="font-ui block text-[11px] text-[#B8A5CC]">
                                            Nama Anda <span class="text-[#FF2A85]">*</span>
                                        </label>
                                        <input type="text" id="contact-name" name="name" value="{{ old('name') }}" required
                                               placeholder="Tuliskan nama Anda" class="vice-input mt-2">
                                        <p data-error-feedback="name" class="mt-1.5 font-mono text-xs {{ $errors->has('name') ? '' : 'hidden' }} text-[#FF006E]">
                                            {{ $errors->first('name') }}
                                        </p>
                                    </div>

                                    <div>
                                        <label for="contact-email" class="font-ui block text-[11px] text-[#B8A5CC]">
                                            Alamat Email <span class="text-[#FF2A85]">*</span>
                                        </label>
                                        <input type="email" id="contact-email" name="email" value="{{ old('email') }}" required
                                               placeholder="nama@email.com" class="vice-input mt-2">
                                        <p data-error-feedback="email" class="mt-1.5 font-mono text-xs {{ $errors->has('email') ? '' : 'hidden' }} text-[#FF006E]">
                                            {{ $errors->first('email') }}
                                        </p>
                                    </div>
                                </div>

                                <div>
                                    <label for="contact-subject" class="font-ui block text-[11px] text-[#B8A5CC]">
                                        Subjek Pesan <span class="text-[#FF2A85]">*</span>
                                    </label>
                                    <input type="text" id="contact-subject" name="subject" value="{{ old('subject') }}" required
                                           placeholder="Contoh: Diskusi Proyek Web / Penawaran Kolaborasi" class="vice-input mt-2">
                                    <p data-error-feedback="subject" class="mt-1.5 font-mono text-xs {{ $errors->has('subject') ? '' : 'hidden' }} text-[#FF006E]">
                                        {{ $errors->first('subject') }}
                                    </p>
                                </div>

                                <div>
                                    <label for="contact-message" class="font-ui block text-[11px] text-[#B8A5CC]">
                                        Pesan Anda <span class="text-[#FF2A85]">*</span>
                                    </label>
                                    <textarea id="contact-message" name="message" rows="4" required
                                              placeholder="Ceritakan sedikit tentang proyek, kebutuhan teknis, atau hal yang ingin Anda diskusikan..."
                                              class="vice-input mt-2 resize-none">{{ old('message') }}</textarea>
                                    <p data-error-feedback="message" class="mt-1.5 font-mono text-xs {{ $errors->has('message') ? '' : 'hidden' }} text-[#FF006E]">
                                        {{ $errors->first('message') }}
                                    </p>
                                </div>

                                <button type="submit" class="btn-vice-primary w-full">
                                    <span>
                                        <svg id="submit-btn-spinner" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span id="submit-btn-text">Kirim Pesan</span>
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- ━━━ FOOTER ━━━ -->
    <footer class="relative z-10 border-t py-8" style="border-color:rgba(255,42,133,0.28);background:rgba(13,7,20,0.9);">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 sm:flex-row sm:px-6 lg:px-8 font-mono text-xs text-[#B8A5CC]">
            <span>
                <strong class="text-[#F8F0FC]">Kikii &bull; Full-Stack Web Developer</strong>
                &nbsp;&bull;&nbsp; Dibangun dengan Laravel 12 &amp; Tailwind CSS
            </span>
            <div class="flex items-center gap-6">
                @foreach (['projects' => 'Proyek', 'architecture' => 'Keahlian', 'experience' => 'Pengalaman', 'contact' => 'Kontak'] as $anchor => $label)
                    <a href="#{{ $anchor }}" class="hover:text-[#00F5D4] transition-colors">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </footer>

    <!-- ━━━ PROJECT DETAIL MODAL ━━━ -->
    <div id="project-modal" role="dialog" aria-modal="true" aria-labelledby="modal-project-title"
         class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
         style="background:rgba(13,7,20,0.88);backdrop-filter:blur(12px);">
        <div class="vice-glass vice-brackets relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-xl p-6 sm:p-8">
            <button type="button" data-modal-close aria-label="Tutup detail proyek"
                    class="absolute right-5 top-5 flex h-10 w-10 items-center justify-center rounded border text-[#F8F0FC] hover:border-[#FF2A85] hover:text-[#FF2A85]"
                    style="border-color:rgba(255,42,133,0.35);background:#09040E;">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <span id="modal-project-category" class="font-mono text-xs font-bold text-[#FF2A85] uppercase"></span>
            <h2 id="modal-project-title" class="font-display mt-2 text-3xl sm:text-4xl text-[#F8F0FC]"></h2>
            <p id="modal-project-tagline" class="mt-2 text-sm text-[#B8A5CC]"></p>

            <div id="modal-project-metrics-wrapper" class="mt-4 rounded border p-3 font-mono text-xs text-[#00F5D4]"
                 style="border-color:rgba(0,245,212,0.35);background:rgba(9,4,14,0.8);">
                <span class="font-bold">Info &amp; Performa:</span>
                <span id="modal-project-metrics" class="ml-1"></span>
            </div>

            <div class="mt-5">
                <h3 class="font-ui text-[11px] text-[#B8A5CC]">Ringkasan Proyek</h3>
                <p id="modal-project-description" class="mt-1.5 text-sm leading-relaxed text-[#F8F0FC]"></p>
            </div>

            <div id="modal-project-architecture-wrapper" class="mt-5 rounded border p-4"
                 style="border-color:rgba(255,42,133,0.28);background:#09040E;">
                <h3 class="font-ui text-[11px] text-[#FF2A85]">Strategi &amp; Arsitektur</h3>
                <p id="modal-project-architecture" class="mt-1.5 font-mono text-xs text-[#B8A5CC]"></p>
            </div>

            <div class="mt-5">
                <h3 class="font-ui text-[11px] text-[#B8A5CC]">Fitur Utama</h3>
                <ul id="modal-project-features" class="mt-2.5 space-y-2"></ul>
            </div>

            <div id="modal-project-tech-stack" class="mt-5 flex flex-wrap gap-2"></div>

            <div class="mt-6 flex flex-wrap justify-end gap-3 border-t pt-4" style="border-color:rgba(255,42,133,0.25);">
                <a id="modal-project-github" href="#" target="_blank" rel="noopener noreferrer" class="btn-vice-secondary">
                    <span>Lihat di GitHub</span>
                </a>
                <a id="modal-project-demo" href="#" target="_blank" rel="noopener noreferrer" class="btn-vice-primary">
                    <span>Kunjungi Website / Live Preview</span>
                </a>
            </div>
        </div>
    </div>

</body>
</html>
