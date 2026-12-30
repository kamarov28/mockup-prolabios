<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Terjadi Kesalahan') - PT Prolabios Mitra Analitika</title>
    <link rel="preload" href="{{ asset('fonts/outfit-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="{{ asset('fonts/dm-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <style>
        :root {
            --color-primary: #A6171C;
            --color-primary-hover: #8B1115;
            --color-primary-light: rgba(166, 23, 28, 0.08);
            --color-slate-900: #111827;
            --color-slate-700: #374151;
            --color-slate-600: #4B5563;
            --color-slate-500: #6B7280;
            --color-slate-200: #E5E7EB;
            --color-slate-100: #F3F4F6;
            --color-slate-50: #F8F9FA;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--color-slate-50);
            color: var(--color-slate-900);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            line-height: 1.6;
        }
        .error-card {
            background: #ffffff;
            border: 1px solid var(--color-slate-200);
            border-radius: 6px;
            padding: 3rem 2rem;
            max-width: 520px;
            width: 100%;
            text-align: center;
            box-shadow: none;
        }
        .error-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.25rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--color-primary);
            background: var(--color-primary-light);
            border: 1px solid rgba(166, 23, 28, 0.2);
            border-radius: 4px;
            margin-bottom: 1.5rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .error-code {
            font-size: 4.5rem;
            font-weight: 800;
            line-height: 1;
            color: var(--color-primary);
            margin-bottom: 0.75rem;
            letter-spacing: -0.03em;
        }
        .error-title {
            font-family: 'Outfit', 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.2;
            color: var(--color-slate-900);
            margin-bottom: 0.75rem;
        }
        .error-message {
            font-size: 0.95rem;
            color: var(--color-slate-600);
            line-height: 1.65;
            max-width: 380px;
            margin: 0 auto 2.1rem;
        }
        .error-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: center;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            padding: 0.78rem 1.6rem;
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            border-radius: 999px;
            text-decoration: none;
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1),
                        border-radius 0.2s ease,
                        background-color 0.2s ease,
                        box-shadow 0.2s ease;
            cursor: pointer;
            border: none;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .btn:active {
            transform: translateY(0) scale(0.97);
            border-radius: 14px;
        }
        .btn-primary {
            background-color: var(--color-primary);
            color: #ffffff;
            box-shadow: 0 6px 16px -6px rgba(166, 23, 28, 0.45);
        }
        .btn-primary:hover {
            background-color: var(--color-primary-hover);
            color: #ffffff;
            box-shadow: 0 10px 22px -6px rgba(166, 23, 28, 0.5);
        }
        .btn-secondary {
            background-color: var(--color-primary-light);
            color: var(--color-primary);
            border: 1px solid rgba(166, 23, 28, 0.16);
        }
        .btn-secondary:hover {
            background-color: rgba(166, 23, 28, 0.13);
            color: var(--color-primary-hover);
        }
        .brand-footer {
            margin-top: 2rem;
            font-size: 0.8125rem;
            color: var(--color-slate-500);
        }
        /* === Periodic-Table Error Element Animation === */
        body {
            background-image: radial-gradient(#d1d5db 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .error-card {
            border-radius: 12px;
            box-shadow: 0 10px 30px -12px rgba(17, 24, 39, 0.08);
            padding: 3rem 2.25rem;
        }
        .error-badge {
            border-radius: 999px;
            margin-bottom: 1.75rem;
        }
        .el-wrap {
            display: flex;
            justify-content: center;
            margin: 0 auto 1.75rem;
        }
        .el-404 {
            --el-ink: var(--color-slate-900);
            --el-accent: var(--color-primary);
            --el-shell: #ffffff;
            position: relative;
            width: 204px;
            height: 192px;
            display: grid;
            place-items: center;
            font-family: ui-monospace, "JetBrains Mono", "SF Mono", Menlo, monospace;
        }
        .el-tile {
            position: relative;
            z-index: 1;
            width: 112px;
            height: 128px;
            padding: 11px 12px;
            box-sizing: border-box;
            display: grid;
            grid-template-rows: auto 1fr auto;
            background: linear-gradient(160deg, #ffffff 55%, color-mix(in srgb, var(--el-accent) 7%, #ffffff));
            border: 3px solid var(--el-ink);
            border-radius: 10px;
            box-shadow: 5px 5px 0 color-mix(in srgb, var(--el-accent) 20%, transparent);
        }
        .el-num {
            font-size: 13px;
            font-weight: 800;
            color: var(--el-accent);
            text-align: left;
            line-height: 1;
        }
        .el-mass {
            position: absolute;
            top: 11px;
            right: 12px;
            font-size: 11px;
            font-weight: 700;
            color: color-mix(in srgb, var(--el-ink) 50%, var(--el-shell));
            line-height: 1;
            animation: el-wonder 6s infinite;
        }
        .el-sym {
            align-self: center;
            justify-self: center;
            font-size: 38px;
            font-weight: 800;
            color: var(--el-ink);
            line-height: 1;
            letter-spacing: -0.02em;
            animation: el-flicker 6s infinite;
        }
        .el-name {
            font-size: 9.5px !important;
            font-weight: 700 !important;
            letter-spacing: 0.04em !important;
            line-height: 1.1;
            text-align: center;
            white-space: nowrap;
        }
        .el-orbit {
            position: absolute;
            top: 50%;
            left: 50%;
            box-sizing: border-box;
            border: 1.5px dashed color-mix(in srgb, var(--el-ink) 28%, var(--el-shell));
            border-radius: 50%;
        }
        .el-orbit i {
            position: absolute;
            top: -6px;
            left: 50%;
            width: 11px;
            height: 11px;
            margin-left: -5.5px;
            box-sizing: border-box;
            background: var(--el-accent);
            border: 2px solid var(--el-ink);
            border-radius: 50%;
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--el-accent) 18%, transparent);
        }
        .el-orbit-a {
            width: 192px;
            height: 192px;
            margin: -96px 0 0 -96px;
            animation: el-spin 7.5s linear infinite;
        }
        .el-orbit-a i { transform-origin: 5.5px 102px; }
        .el-orbit-b i { transform-origin: 5.5px 82px; }
        .el-orbit-b {
            width: 152px;
            height: 152px;
            margin: -76px 0 0 -76px;
            animation: el-spin 4.8s linear infinite reverse;
        }
        @keyframes el-spin {
            to { transform: rotate(1turn); }
        }
        @keyframes el-flicker {
            0%, 55%, 61%, 100% { opacity: 1; }
            57%, 59%           { opacity: 0.25; }
        }
        @keyframes el-wonder {
            0%, 20%, 40%, 100% { transform: translateY(0); color: color-mix(in srgb, var(--el-ink) 50%, var(--el-shell)); }
            28%, 34%           { transform: translateY(-3px); color: var(--el-ink); }
        }
        @media (prefers-reduced-motion: reduce) {
            .el-404 .el-orbit,
            .el-404 .el-sym,
            .el-404 .el-mass { animation: none; }
            .el-404 .el-orbit-b { transform: rotate(140deg); }
        }
            /* === Static Lab Bacteria Backdrop === */
        .lab-bg {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }
        .lab-bact {
            position: absolute;
            color: var(--color-primary);
            opacity: 0.2;
        }
        .lab-bact-1 { top: 10%; left: 11%; width: 140px; transform: rotate(-18deg); }
        .lab-bact-2 { bottom: 12%; left: 14%; width: 110px; transform: rotate(22deg); color: var(--color-slate-700); opacity: 0.17; }
        .lab-bact-3 { top: 16%; right: 12%; width: 124px; transform: rotate(15deg); color: var(--color-slate-700); opacity: 0.17; }
        .lab-bact-4 { bottom: 13%; right: 12%; width: 148px; transform: rotate(-12deg); }
        .error-card, .brand-footer {
            position: relative;
            z-index: 1;
        }
        @media (max-width: 640px) {
            .lab-bact { opacity: 0.05; transform: scale(0.75); }
        }
            ::selection {
            background: var(--color-primary, #A6171C);
            color: #ffffff;
        }
        ::-moz-selection {
            background: var(--color-primary, #A6171C);
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="lab-bg" aria-hidden="true">
        {{-- Bacillus (batang) --}}
        <svg class="lab-bact lab-bact-1" viewBox="0 0 120 60" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
            <rect x="30" y="18" width="58" height="24" rx="12"/>
            <circle cx="44" cy="30" r="2.5" fill="currentColor" stroke="none"/>
            <circle cx="58" cy="26" r="2" fill="currentColor" stroke="none"/>
            <circle cx="72" cy="32" r="2.5" fill="currentColor" stroke="none"/>
            <path d="M30 26 C18 22, 14 34, 6 28"/>
            <path d="M30 34 C19 40, 13 30, 8 42"/>
            <path d="M88 30 C98 24, 106 36, 115 28"/>
        </svg>

        {{-- Coccus cluster (koloni bulat) --}}
        <svg class="lab-bact lab-bact-2" viewBox="0 0 90 90" fill="none" stroke="currentColor" stroke-width="2.2">
            <circle cx="34" cy="34" r="14"/>
            <circle cx="56" cy="38" r="12"/>
            <circle cx="42" cy="56" r="13"/>
            <circle cx="62" cy="58" r="9"/>
            <circle cx="34" cy="34" r="2.5" fill="currentColor" stroke="none"/>
            <circle cx="56" cy="38" r="2" fill="currentColor" stroke="none"/>
            <circle cx="42" cy="56" r="2.2" fill="currentColor" stroke="none"/>
        </svg>

        {{-- Spirillum (spiral) --}}
        <svg class="lab-bact lab-bact-3" viewBox="0 0 120 60" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
            <path d="M16 30 C24 12, 34 12, 42 30 S60 48, 68 30 S86 12, 94 30 S104 42, 108 32"/>
            <circle cx="14" cy="30" r="2" fill="currentColor" stroke="none"/>
            <circle cx="110" cy="30" r="2" fill="currentColor" stroke="none"/>
        </svg>

        {{-- Petri dish outline --}}
        <svg class="lab-bact lab-bact-4" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="50" cy="50" r="42" stroke-dasharray="6 5"/>
            <circle cx="50" cy="50" r="33"/>
            <circle cx="38" cy="40" r="5"/>
            <circle cx="58" cy="36" r="3.5" fill="currentColor" stroke="none"/>
            <circle cx="64" cy="56" r="6"/>
            <circle cx="43" cy="63" r="4" fill="currentColor" stroke="none"/>
            <circle cx="52" cy="49" r="2.5" fill="currentColor" stroke="none"/>
        </svg>
    </div>
    <div class="error-card">
        <div class="error-badge">@yield('badge', 'STATUS')</div>
        @php
            $errCode = trim((string) $__env->yieldContent('code', '404'));
            $elMap = [
                '403' => ['sym' => 'Fb', 'name' => 'FORBIDDIUM',    'mass' => '(×)', 'accent' => '#d97706', 'a' => 1, 'b' => 1],
                '404' => ['sym' => 'Nf', 'name' => 'NOTFOUNDIUM',   'mass' => '(?)', 'accent' => '#A6171C', 'a' => 1, 'b' => 0],
                '419' => ['sym' => 'Ex', 'name' => 'EXPIRIUM',      'mass' => '(t)', 'accent' => '#475569', 'a' => 2, 'b' => 0],
                '429' => ['sym' => 'Rl', 'name' => 'RATELIMIT',     'mass' => '(∞)', 'accent' => '#ea580c', 'a' => 3, 'b' => 2],
                '500' => ['sym' => 'Se', 'name' => 'SERVERIUM',   'mass' => '(!)', 'accent' => '#991b1b', 'a' => 2, 'b' => 2],
                '503' => ['sym' => 'Mt', 'name' => 'MAINTENIUM',  'mass' => '(~)', 'accent' => '#0284c7', 'a' => 2, 'b' => 1],
            ];
            $el = $elMap[$errCode] ?? ['sym' => 'Er', 'name' => 'ERRORIUM', 'mass' => '(!)', 'accent' => '#A6171C', 'a' => 1, 'b' => 1];
        @endphp
        <div class="el-wrap">
            <div class="el-404" style="--el-accent: {{ $el['accent'] }};" role="img" aria-label="{{ $errCode }} error animation: periodic-table element {{ $errCode }}, {{ ucfirst(strtolower($el['name'])) }}, with orbiting electrons">
                @php
                    $eA = (int) ($el['a'] ?? 1);
                    $eB = (int) ($el['b'] ?? 1);
                @endphp
                <div class="el-orbit el-orbit-a">
                    @for ($i = 0; $i < $eA; $i++)
                        <i style="transform: rotate({{ $eA > 0 ? round($i * (360 / $eA)) : 0 }}deg);"></i>
                    @endfor
                </div>
                <div class="el-orbit el-orbit-b">
                    @for ($i = 0; $i < $eB; $i++)
                        <i style="transform: rotate({{ $eB > 0 ? round($i * (360 / $eB)) : 0 }}deg);"></i>
                    @endfor
                </div>
                <div class="el-tile">
                    <span class="el-num">{{ $errCode }}</span>
                    <span class="el-mass">{{ $el['mass'] }}</span>
                    <span class="el-sym">{{ $el['sym'] }}</span>
                    <span class="el-name">{{ $el['name'] }}</span>
                </div>
            </div>
        </div>
        <h1 class="error-title">@yield('heading', 'Terjadi Kesalahan')</h1>
        <p class="error-message">@yield('message', 'Halaman yang Anda tuju tidak dapat diproses atau telah dipindahkan.')</p>

        <div class="error-actions">
            @yield('actions')
            <a href="{{ url('/') }}" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Kembali ke Beranda
            </a>
            <a href="{{ url('/kontak') }}" class="btn btn-secondary">
                Hubungi Kami
            </a>
        </div>
    </div>

    <div class="brand-footer">
        &copy; {{ date('Y') }} PT Prolabios Mitra Analitika. All rights reserved.
    </div>
</body>
</html>
