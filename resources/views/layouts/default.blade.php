<!doctype html>
<html lang="en" class="h-full bg-white text-slate-950 {{ request()->routeIs('login') ? 'overflow-hidden' : 'overflow-y-auto' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'COMPASS ACCOUNTING') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
<link rel="stylesheet" href="{{ asset('css/crud-modals.css') }}?v=20260806-3">

    <style>
        :root {
            --erp-navy: #082f49;
            --erp-navy-strong: #0f172a;
            --erp-sky: #0284c7;
            --erp-sky-soft: #e0f2fe;
            --erp-line: #dbeafe;
            --erp-ink: #0f172a;
            --erp-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
            color: var(--erp-ink);
            background:
                radial-gradient(circle at 10% 0%, rgba(14, 165, 233, .16), transparent 30rem),
                linear-gradient(180deg, #f8fbff 0%, #ffffff 38%, #f8fbff 100%);
        }

        .erp-shell {
            position: relative;
            overflow: hidden;
        }

        .erp-shell::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(2, 132, 199, .045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(2, 132, 199, .045) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: linear-gradient(to bottom, black, transparent 72%);
        }

        ::-webkit-scrollbar {
            width: 12px;
            height: 12px;
        }
        ::-webkit-scrollbar-track {
            background: #e0f2fe;
            border-radius: 6px;
        }
        ::-webkit-scrollbar-thumb {
            background: #0284c7;
            border: 3px solid #e0f2fe;
            border-radius: 6px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #0369a1;
        }

        #main-content {
            color-scheme: light;
        }

        #main-content .container {
            width: 100% !important;
            max-width: none !important;
            padding: 0 !important;
        }

        #main-content .card,
        #main-content [class*="rounded-lg"][class*="shadow"]:not(a):not(button):not([role="button"]),
        #main-content [class*="rounded-xl"][class*="shadow"]:not(a):not(button):not([role="button"]),
        #main-content [class*="rounded-2xl"][class*="shadow"]:not(a):not(button):not([role="button"]),
        #main-content form[class*="bg-white"][class*="shadow"],
        #main-content form[class*="bg-slate-950"] {
            border: 1px solid #dbeafe !important;
            border-radius: .5rem !important;
            background-color: rgba(255, 255, 255, .92) !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .05) !important;
        }

        #main-content [class*="rounded-2xl"],
        #main-content [class*="rounded-[1.5rem]"],
        #main-content [class*="rounded-xl"] {
            border-radius: .5rem !important;
        }

        #main-content .erp-brand-mark.erp-brand-mark,
        #main-content [class*="rounded-2xl"].erp-brand-mark,
        #main-content [class*="shadow"].erp-brand-mark,
        .erp-brand-mark.erp-brand-mark {
            background-color: #082f49 !important;
            color: #ffffff !important;
            border-color: #075985 !important;
            box-shadow: 0 14px 28px rgba(8, 47, 73, .24) !important;
        }

        #main-content [class*="bg-slate-950"]:not(a):not(button):not([role="button"]),
        #main-content [class*="bg-slate-900"]:not(a):not(button):not([role="button"]),
        #main-content [class*="bg-slate-800"]:not(a):not(button):not([role="button"]),
        #main-content [class*="bg-gray-50"]:not(a):not(button):not([role="button"]),
        #main-content [class*="bg-gray-100"]:not(a):not(button):not([role="button"]),
        #main-content [class*="bg-gray-200"]:not(a):not(button):not([role="button"]) {
            background-color: rgba(255, 255, 255, .92) !important;
        }

        #main-content [class*="border-slate-800"],
        #main-content [class*="border-slate-700"],
        #main-content [class*="border-gray-200"],
        #main-content [class*="border-gray-300"] {
            border-color: #dbeafe !important;
        }

        #main-content [class*="text-slate-100"],
        #main-content [class*="text-slate-200"],
        #main-content [class*="text-slate-300"] {
            color: #0f172a !important;
        }

        #main-content [class*="text-slate-400"],
        #main-content [class*="text-slate-500"],
        #main-content [class*="text-gray-500"],
        #main-content [class*="text-gray-600"],
        #main-content [class*="text-gray-700"] {
            color: #64748b !important;
        }

        #main-content [class*="text-indigo-"],
        #main-content [class*="text-blue-600"],
        #main-content [class*="text-blue-700"],
        #main-content [class*="text-blue-800"],
        #main-content [class*="text-green-600"] {
            color: #0369a1 !important;
        }

        #main-content [class*="bg-indigo-600"],
        #main-content [class*="bg-blue-500"],
        #main-content [class*="bg-blue-600"],
        #main-content [class*="bg-green-600"],
        #main-content [class*="bg-slate-950"],
        #main-content [class*="bg-slate-900"],
        #main-content [class*="bg-slate-700"],
        #main-content [class*="bg-slate-800"] {
            background-color: #0369a1 !important;
            box-shadow: 0 14px 30px rgba(2, 132, 199, .20);
        }

        #main-content a[class*="bg-indigo-600"],
        #main-content button[class*="bg-indigo-600"],
        #main-content a[class*="bg-blue-500"],
        #main-content button[class*="bg-blue-500"],
        #main-content a[class*="bg-blue-600"],
        #main-content button[class*="bg-blue-600"],
        #main-content a[class*="bg-green-600"],
        #main-content button[class*="bg-green-600"],
        #main-content a[class*="bg-slate-950"],
        #main-content button[class*="bg-slate-950"],
        #main-content a[class*="bg-slate-900"],
        #main-content button[class*="bg-slate-900"],
        #main-content a[class*="bg-slate-800"],
        #main-content button[class*="bg-slate-800"],
        #main-content a[class*="bg-slate-700"],
        #main-content button[class*="bg-slate-700"] {
            color: #ffffff !important;
        }

        #main-content a[class*="bg-sky-950"],
        #main-content button[class*="bg-sky-950"],
        #main-content a[class*="bg-sky-900"],
        #main-content button[class*="bg-sky-900"],
        #main-content a[class*="bg-sky-800"],
        #main-content button[class*="bg-sky-800"] {
            background-color: #082f49 !important;
            color: #ffffff !important;
        }

        #main-content a[class*="bg-white"][class*="text-white"],
        #main-content button[class*="bg-white"][class*="text-white"] {
            color: #0f172a !important;
        }

        #main-content [class*="bg-red-600"],
        #main-content [class*="bg-rose-600"] {
            background-color: #be123c !important;
        }

        #main-content [class*="text-red-"],
        #main-content [class*="text-rose-"] {
            color: #be123c !important;
        }

        #main-content [class*="bg-green-100"],
        #main-content [class*="bg-emerald-50"],
        #main-content [class*="bg-emerald-500/10"] {
            background-color: #ecfdf5 !important;
            color: #047857 !important;
            border-color: #a7f3d0 !important;
        }

        #main-content [class*="bg-yellow-100"],
        #main-content [class*="bg-amber-"] {
            background-color: #fffbeb !important;
            color: #92400e !important;
            border-color: #fde68a !important;
        }

        #main-content [class*="bg-red-100"],
        #main-content [class*="bg-red-500/10"],
        #main-content [class*="bg-rose-50"] {
            background-color: #fff1f2 !important;
            color: #be123c !important;
            border-color: #fecdd3 !important;
        }

        #main-content input,
        #main-content select,
        #main-content textarea {
            background-color: #ffffff !important;
            border-color: #bfdbfe !important;
            color: #0f172a !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
        }

        #main-content input:focus,
        #main-content select:focus,
        #main-content textarea:focus,
        #main-content button:focus-visible,
        #main-content a:focus-visible {
            outline: 2px solid #38bdf8 !important;
            outline-offset: 2px;
        }

        #main-content button,
        #main-content a[class*="bg-"],
        #main-content a[class*="border"] {
            min-height: 2.375rem;
            border-radius: .5rem !important;
            font-weight: 700;
        }

        #main-content .page-header-actions a,
        #main-content .page-header-actions button,
        .erp-primary-action {
            display: inline-flex !important;
            min-height: 2.75rem;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            border: 1px solid #075985 !important;
            border-radius: .5rem !important;
            background: linear-gradient(180deg, #0c4a6e 0%, #082f49 100%) !important;
            color: #ffffff !important;
            padding: .625rem 1rem;
            font-size: .875rem;
            font-weight: 800;
            line-height: 1.25rem;
            box-shadow: 0 12px 24px rgba(8, 47, 73, .24), inset 0 1px 0 rgba(255, 255, 255, .14) !important;
            text-decoration: none !important;
            transition: transform .15s ease, box-shadow .15s ease, background-color .15s ease, border-color .15s ease;
        }

        #main-content .page-header-actions a::before,
        #main-content .page-header-actions button::before {
            content: "+";
            display: inline-grid;
            height: 1.25rem;
            width: 1.25rem;
            place-items: center;
            border-radius: 999px;
            background: rgba(255, 255, 255, .16);
            color: #ffffff;
            font-size: 1rem;
            font-weight: 900;
            line-height: 1;
        }

        #main-content .page-header-actions a:hover,
        #main-content .page-header-actions button:hover,
        .erp-primary-action:hover {
            background: linear-gradient(180deg, #0369a1 0%, #075985 100%) !important;
            border-color: #0369a1 !important;
            box-shadow: 0 16px 32px rgba(3, 105, 161, .28), inset 0 1px 0 rgba(255, 255, 255, .18) !important;
            transform: translateY(-1px);
        }

        #main-content .page-header-actions a:active,
        #main-content .page-header-actions button:active,
        .erp-primary-action:active {
            background: #082f49 !important;
            box-shadow: 0 6px 14px rgba(8, 47, 73, .20) !important;
            transform: translateY(0);
        }

        #main-content .page-header-actions a:focus-visible,
        #main-content .page-header-actions button:focus-visible,
        .erp-primary-action:focus-visible {
            outline: 3px solid #7dd3fc !important;
            outline-offset: 3px;
        }

        #main-content table {
            width: 100%;
            border-collapse: separate !important;
            border-spacing: 0;
            color: #0f172a;
        }

        #main-content table thead {
            background: linear-gradient(180deg, #f0f9ff, #e0f2fe) !important;
        }

        #main-content table th {
            color: #075985 !important;
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        #main-content table th,
        #main-content table td {
            border-bottom: 1px solid #e0f2fe;
            padding: .75rem 1rem;
            vertical-align: middle;
        }

        #main-content tr:hover {
            background-color: #f0f9ff !important;
        }

        #main-content .overflow-x-auto,
        #main-content [class*="overflow-x-auto"] {
            -webkit-overflow-scrolling: touch;
        }

        #main-content [role="dialog"],
        #main-content [aria-modal="true"] {
            border-radius: .5rem !important;
            border: 1px solid #dbeafe !important;
            background-color: #ffffff !important;
            box-shadow: 0 24px 80px rgba(15, 23, 42, .20) !important;
        }

        @media (max-width: 640px) {
            #main-content {
                padding: 1rem !important;
            }
            #main-content .container,
            #main-content [class*="px-4"] {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            #main-content table {
                min-width: 42rem;
            }
            #main-content button,
            #main-content a[class*="bg-"],
            #main-content a[class*="border"] {
                white-space: normal;
            }
        }

/* Global overlay/dropdown safety:
           - force opaque panel backgrounds (no bleed-through)
           - ensure stacking above page content
           - ensure distinct shadow separation
         */
        .bb-overlay,
        .bb-dropdown,
        .bb-megamenu {
            background-color: #ffffff !important;
            opacity: 1 !important;
        }
        .bb-dropdown,
        .bb-megamenu {
            position: fixed !important;
            top: calc(var(--erp-header-h) + 0.5rem) !important;
            right: auto !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            z-index: 1000 !important;
            box-shadow: 0 20px 60px rgba(2, 132, 199, 0.18), 0 12px 24px rgba(15, 23, 42, 0.12) !important;
            max-width: calc(100vw - 1rem) !important;
            max-height: calc(100vh - var(--erp-header-h) - 0.5rem) !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
        }

        /* Invisible hover bridge under each menu trigger so the pointer can
           travel from the button down to the fixed, centered panel without
           the panel collapsing on the way (group-hover is kept alive). */
        li.group::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            height: 1.75rem;
        }

        /* Transactions (non-mega) dropdown stays a compact single column. */
        .bb-dropdown:not(.bb-megamenu) {
            width: min(calc(100vw - 1rem), 24rem) !important;
        }

        /* Mega menus adapt their column count to their own rendered width via
           container queries, so the grid is correct on phones, tablets, and
           desktops without hard-coded viewport ranges. The panel is capped to
           the space below the sticky header and scrolls vertically when taller,
           keeping every item reachable and inside the viewport. Header is
           h-16 (4rem); --erp-header-h tracks it. */
        :root {
            --erp-header-h: 4rem;
        }
        .bb-megamenu {
            container-type: inline-size;
            width: min(calc(100vw - 1rem), 62rem) !important;
        }
        .bb-megamenu > .grid {
            grid-template-columns: 1fr;
        }
        @container (min-width: 36rem) {
            .bb-megamenu > .grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @container (min-width: 50rem) {
            .bb-megamenu > .grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        @container (min-width: 60rem) {
            .bb-megamenu > .grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }
        /* Fallback for browsers without @container support: keep a usable
           two-column grid on medium screens instead of a single tall list. */
        @supports not (container-type: inline-size) {
            @media (min-width: 768px) {
                .bb-megamenu > .grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }
        }

        /* Print stylesheet — clean report output */
        .print-only {
            display: none !important;
        }
        @page {
            size: A4 landscape;
            margin: 12mm;
        }
        @media print {
            #header, footer, .xl\:flex nav, .xl\:hidden {
                display: none !important;
            }
            body {
                background: white !important;
                color: black !important;
                font-size: 10pt !important;
            }
            #main-content {
                border: none !important;
                box-shadow: none !important;
                background: white !important;
                padding: 0 !important;
                border-radius: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
            }
            /* Break the scroll-container chain (html/body/wrapper/main all use
               overflow-y-auto + height constraints on screen) so printed content
               paginates across pages instead of being clipped to one page. */
            html, body,
            #wrapper, #container, #main-column, #main-content {
                display: block !important;
                height: auto !important;
                min-height: 0 !important;
                max-height: none !important;
                overflow: visible !important;
            }
            .erp-shell::before {
                display: none !important;
            }
            .no-print {
                display: none !important;
            }
            .print-only {
                display: block !important;
            }
            .overflow-x-auto {
                overflow: visible !important;
            }
            .report-print-header {
                text-align: center;
                margin-bottom: 14px;
            }
            .report-print-header .company {
                font-size: 16pt;
                font-weight: 800;
                color: #0c4a6e;
                letter-spacing: 0.02em;
            }
            .report-print-header .subtitle {
                font-size: 10pt;
                color: #334155;
            }
            .report-print-header .title {
                font-size: 13pt;
                font-weight: 700;
                color: #0c4a6e;
                margin-top: 2px;
            }
            .report-print-header .meta {
                font-size: 8.5pt;
                color: #475569;
                margin-top: 4px;
            }
            .report-print-header .meta span + span::before {
                content: "  ·  ";
            }
            table {
                border-collapse: collapse !important;
                width: 100% !important;
            }
            table th, table td {
                border: 1px solid #999 !important;
                padding: 4px 6px !important;
            }
            thead {
                display: table-header-group !important;
            }
            thead tr {
                background: #0c4a6e !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            thead th {
                background: #0c4a6e !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            tfoot tr {
                background: #f0f9ff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .print-section-row td {
                background: #e0f2fe !important;
                color: #0c4a6e !important;
                font-weight: 700 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            tr {
                page-break-inside: avoid;
            }
            a[href]::after {
                content: none !important;
            }
        }
    </style>
</head>
<body class="h-full flex flex-col antialiased {{ request()->routeIs('login') || request()->boolean('modal') ? 'overflow-hidden' : 'overflow-y-auto' }}" data-modal-context="{{ request()->boolean('modal') ? 'embedded' : 'page' }}">
    <div id="wrapper" class="erp-shell flex min-h-screen flex-col {{ request()->routeIs('login') ? 'overflow-hidden' : 'overflow-y-auto' }}" style="min-height: 100vh;">
        <div id="container" class="flex flex-col flex-grow">
            @unless (request()->routeIs('login') || request()->boolean('modal'))
            <header id="header" class="sticky top-0 z-50 border-b border-sky-100/80 bg-white/80 shadow-sm shadow-sky-950/5 backdrop-blur-xl">
                <div id="header-content" class="mx-auto flex h-16 max-w-[92rem] items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-5">
                        <a href="{{ url('/') }}" class="group flex shrink-0 items-center" title="Compass Accounting">
                            <img src="{{ asset('img/logo.png') }}" alt="Compass Accounting" class="h-9 w-auto object-contain">
                        </a>
                        <nav class="hidden xl:flex" aria-label="Primary navigation">
                            <x-navigation />
                        </nav>
                    </div>

                    <div class="flex shrink-0 items-center gap-2.5">
                        @auth
                            <button type="button" id="search-palette-trigger" class="grid h-10 w-10 place-items-center rounded-xl border border-sky-200 bg-white text-sky-950 shadow-sm shadow-sky-950/5 transition-all duration-200 hover:border-sky-300 hover:bg-sky-50 hover:shadow-md" title="Search (Ctrl+K)" aria-label="Search modules (Ctrl+K)">
                                <i data-lucide="search" class="h-[18px] w-[18px] stroke-[2]"></i>
                            </button>
                            <div class="hidden items-center gap-2 sm:flex">
                                <div class="grid h-9 w-9 place-items-center rounded-full bg-sky-100 ring-1 ring-sky-200">
                                    <i data-lucide="circle-user-round" class="h-[18px] w-[18px] stroke-[2] text-sky-700"></i>
                                </div>
                                <div class="whitespace-nowrap text-sm font-bold text-sky-950">{{ Auth::user()->login_name }}</div>
                            </div>
                            <form action="{{ route('logout') }}" method="GET" class="inline">
                                <button type="submit" class="flex h-10 items-center gap-2 rounded-xl border border-sky-200 bg-white px-3 text-sm font-bold text-sky-950 shadow-sm shadow-sky-950/5 transition-all duration-200 hover:border-sky-300 hover:bg-sky-50 hover:shadow-md" aria-label="Log out">
                                    <i data-lucide="log-out" class="h-[18px] w-[18px] stroke-[2]"></i>
                                    <span class="hidden sm:inline">Log Out</span>
                                </button>
                            </form>
                        @elseif (!request()->routeIs('login'))
                            <a href="{{ route('login') }}" class="erp-primary-action px-5 py-2.5" aria-label="Log in to Compass Accounting">
                                <i data-lucide="log-in" class="h-4 w-4 stroke-[2]"></i>
                                Log In
                            </a>
                        @endauth
                    </div>
                </div>
            </header>
            @endunless

            <main id="main-column" class="relative z-10 mx-auto w-full flex-grow {{ request()->routeIs('login') ? 'max-w-none overflow-hidden p-0' : (request()->boolean('modal') ? 'max-w-none overflow-y-auto p-0' : 'max-w-[92rem] overflow-y-auto px-4 py-8 sm:px-6 lg:px-8') }}">
                @unless (request()->routeIs('login') || request()->boolean('modal'))
<div class="mb-5 flex xl:hidden">
                    <div class="w-full rounded-2xl border border-sky-100 bg-white/90 p-2 shadow-lg shadow-sky-950/5">
                        <x-navigation mobile />
                    </div>
                </div>
                @endunless
                <div id="{{ request()->routeIs('login') ? 'auth-main-content' : 'main-content' }}" class="{{ request()->routeIs('login') ? 'h-full min-h-screen p-0' : (request()->boolean('modal') ? 'min-h-screen bg-white p-4 sm:p-6' : 'rounded-[1.5rem] border border-sky-100 bg-white/88 p-5 shadow-2xl shadow-sky-950/[0.07] ring-1 ring-white/80 backdrop-blur md:p-8') }}">
                    @unless (View::hasSection('hide_global_flash'))
                        <x-flash-messages />
                    @endunless
                    @yield('content')
                </div>
            @yield('sticky_footer')
            </main>

            @unless (request()->routeIs('login') || request()->boolean('modal'))
            <footer class="relative z-10 border-t border-sky-100 bg-white/80 py-6 text-center text-sm font-medium text-slate-500 backdrop-blur">
                @include('partials.footer')
            </footer>
            @endunless
        </div>
    </div>
    @unless (request()->routeIs('login') || request()->boolean('modal'))
<script src="{{ asset('js/crud-modals.js') }}?v=20260806-1" defer></script>
        <x-search-palette />
    @endunless
    
    <!-- Initialize Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>

    <!-- Inside modal iframes, Back/Cancel should close the modal instead of navigating away -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (document.body.dataset.modalContext !== 'embedded') return;
            document.addEventListener('click', function(event) {
                const anchor = event.target.closest('a[href]');
                if (!anchor) return;
                const text = (anchor.textContent || '').trim();
                if (!/←\s*Back|^Cancel$/i.test(text)) return;
                event.preventDefault();
                const parentDoc = window.parent && window.parent.document;
                if (!parentDoc) return;
                const closeButton = parentDoc.querySelector('.bb-crud-modal.is-open [data-modal-close]');
                if (closeButton) closeButton.click();
            });
        });
    </script>
</body>
</html>
