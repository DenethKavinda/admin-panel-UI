<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $tenant ?? 'tenant_ab' }} — AI Command Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-0: #020617;
            --bg-1: #070e26;
            --panel: rgba(14, 28, 54, 0.75);
            --line: rgba(56, 189, 248, 0.25);
            --line-soft: rgba(255, 255, 255, .05);
            --violet: #8b5cf6;
            --indigo: #6366f1;
            --blue: #38bdf8;
            --pink: #ec4899;
            --green: #22c55e;
            --amber: #f59e0b;
            --red: #f43f5e;
            --txt-hi: #f0f9ff;
            --txt-mid: #93c5fd;
            --txt-low: #475569;
        }

        * {
            box-sizing: border-box
        }

        html,
        body {
            background: var(--bg-0);
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--txt-hi);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        .mono {
            font-family: 'JetBrains Mono', monospace;
        }

        /* Ambient glow background */
        .bg-glow {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            background: var(--bg-0);
        }

        .bg-glow::before,
        .bg-glow::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(140px);
            opacity: 0.22;
        }

        .bg-glow::before {
            width: 500px;
            height: 500px;
            top: -180px;
            left: -120px;
            background: radial-gradient(circle, #0284c7, transparent 70%);
        }

        .bg-glow::after {
            width: 450px;
            height: 450px;
            bottom: -160px;
            right: -100px;
            background: radial-gradient(circle, #38bdf8, transparent 70%);
        }

        .bg-grid {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background-image: linear-gradient(var(--line-soft) 1px, transparent 1px), linear-gradient(90deg, var(--line-soft) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: radial-gradient(ellipse 80% 60% at 50% 0%, #000 40%, transparent 100%);
        }

        /* Fully Translucent 3D Glass Styles */
        .glass {
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.14) 0%, rgba(14, 165, 233, 0.03) 100%);
            border: 3.5px solid rgba(56, 189, 248, 0.22);
            border-top: 7px solid rgba(186, 230, 253, 0.35);
            backdrop-filter: blur(40px);
            -webkit-backdrop-filter: blur(40px);
            box-shadow:
                0 40px 80px -10px rgba(0, 0, 0, 0.95),
                0 0 20px 0 rgba(56, 189, 248, 0.12),
                inset 0 3px 6px 0 rgba(186, 230, 253, 0.2),
                inset 0 -3px 6px 0 rgba(0, 0, 0, 0.8);
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .glass:hover {
            border-top-color: rgba(186, 230, 253, 0.55);
            border-color: rgba(56, 189, 248, 0.4);
            transform: translateY(-3px);
            box-shadow:
                0 50px 95px -12px rgba(0, 0, 0, 0.98),
                0 0 30px 2px rgba(56, 189, 248, 0.2),
                inset 0 4px 8px 0 rgba(186, 230, 253, 0.35),
                inset 0 -3px 6px 0 rgba(0, 0, 0, 0.8);
        }

        .glass-soft {
            background: linear-gradient(145deg, rgba(14, 42, 71, 0.6) 0%, rgba(3, 18, 36, 0.45) 100%);
            border: 3px solid rgba(56, 189, 248, 0.18);
            border-top: 6px solid rgba(186, 230, 253, 0.3);
            backdrop-filter: blur(32px);
            -webkit-backdrop-filter: blur(32px);
            box-shadow:
                0 25px 50px -10px rgba(0, 0, 0, 0.85),
                inset 0 2.5px 5px 0 rgba(186, 230, 253, 0.18),
                inset 0 -2px 4px 0 rgba(0, 0, 0, 0.7);
            transition: all 0.3s ease;
        }

        .glass-soft:hover {
            border-top-color: rgba(186, 230, 253, 0.45);
            border-color: rgba(56, 189, 248, 0.35);
            box-shadow:
                0 32px 60px -10px rgba(0, 0, 0, 0.95),
                inset 0 3px 6px 0 rgba(186, 230, 253, 0.25);
        }

        /* Stat Cards with Wide Spread Glows */
        .stat-card {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            padding: 1.1rem 1.2rem;
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .stat-card:hover {
            transform: translateY(-6px) scale(1.02);
        }

        /* Blue Spread */
        .stat-card.card-blue {
            background: radial-gradient(circle at 10% 10%, rgba(56, 189, 248, 0.22) 0%, rgba(2, 6, 23, 0.85) 85%);
            border: 3px solid rgba(56, 189, 248, 0.4);
            border-top: 6px solid rgba(186, 230, 253, 0.6);
            box-shadow: 0 20px 40px -5px rgba(0, 0, 0, 0.8), inset 0 0 30px rgba(56, 189, 248, 0.25);
        }

        .stat-card.card-blue:hover {
            border-color: rgba(56, 189, 248, 0.8);
            box-shadow: 0 0 45px 8px rgba(56, 189, 248, 0.35), inset 0 0 40px rgba(56, 189, 248, 0.4);
        }

        .stat-card.card-blue .stat-val {
            color: #38bdf8;
            text-shadow: 0 0 16px rgba(56, 189, 248, 0.6);
        }

        /* Purple Spread */
        .stat-card.card-purple {
            background: radial-gradient(circle at 10% 10%, rgba(168, 85, 247, 0.22) 0%, rgba(2, 6, 23, 0.85) 85%);
            border: 3px solid rgba(168, 85, 247, 0.4);
            border-top: 6px solid rgba(233, 213, 255, 0.6);
            box-shadow: 0 20px 40px -5px rgba(0, 0, 0, 0.8), inset 0 0 30px rgba(168, 85, 247, 0.25);
        }

        .stat-card.card-purple:hover {
            border-color: rgba(168, 85, 247, 0.8);
            box-shadow: 0 0 45px 8px rgba(168, 85, 247, 0.35), inset 0 0 40px rgba(168, 85, 247, 0.4);
        }

        .stat-card.card-purple .stat-val {
            color: #c084fc;
            text-shadow: 0 0 16px rgba(168, 85, 247, 0.6);
        }

        /* Green Spread */
        .stat-card.card-green {
            background: radial-gradient(circle at 10% 10%, rgba(34, 197, 94, 0.22) 0%, rgba(2, 6, 23, 0.85) 85%);
            border: 3px solid rgba(34, 197, 94, 0.4);
            border-top: 6px solid rgba(187, 247, 208, 0.6);
            box-shadow: 0 20px 40px -5px rgba(0, 0, 0, 0.8), inset 0 0 30px rgba(34, 197, 94, 0.25);
        }

        .stat-card.card-green:hover {
            border-color: rgba(34, 197, 94, 0.8);
            box-shadow: 0 0 45px 8px rgba(34, 197, 94, 0.35), inset 0 0 40px rgba(34, 197, 94, 0.4);
        }

        .stat-card.card-green .stat-val {
            color: #4ade80;
            text-shadow: 0 0 16px rgba(34, 197, 94, 0.6);
        }

        /* Amber Spread */
        .stat-card.card-amber {
            background: radial-gradient(circle at 10% 10%, rgba(245, 158, 11, 0.22) 0%, rgba(2, 6, 23, 0.85) 85%);
            border: 3px solid rgba(245, 158, 11, 0.4);
            border-top: 6px solid rgba(254, 240, 138, 0.6);
            box-shadow: 0 20px 40px -5px rgba(0, 0, 0, 0.8), inset 0 0 30px rgba(245, 158, 11, 0.25);
        }

        .stat-card.card-amber:hover {
            border-color: rgba(245, 158, 11, 0.8);
            box-shadow: 0 0 45px 8px rgba(245, 158, 11, 0.35), inset 0 0 40px rgba(245, 158, 11, 0.4);
        }

        .stat-card.card-amber .stat-val {
            color: #fbbf24;
            text-shadow: 0 0 16px rgba(245, 158, 11, 0.6);
        }

        /* Red Spread */
        .stat-card.card-red {
            background: radial-gradient(circle at 10% 10%, rgba(244, 63, 94, 0.22) 0%, rgba(2, 6, 23, 0.85) 85%);
            border: 3px solid rgba(244, 63, 94, 0.4);
            border-top: 6px solid rgba(254, 205, 211, 0.6);
            box-shadow: 0 20px 40px -5px rgba(0, 0, 0, 0.8), inset 0 0 30px rgba(244, 63, 94, 0.25);
        }

        .stat-card.card-red:hover {
            border-color: rgba(244, 63, 94, 0.8);
            box-shadow: 0 0 45px 8px rgba(244, 63, 94, 0.35), inset 0 0 40px rgba(244, 63, 94, 0.4);
        }

        .stat-card.card-red .stat-val {
            color: #fb7185;
            text-shadow: 0 0 16px rgba(244, 63, 94, 0.6);
        }

        .stat-card .spark {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 28px;
            opacity: 1;
        }

        .grad-cta {
            background: linear-gradient(135deg, #0284c7, #38bdf8);
            border: 2px solid rgba(56, 189, 248, 0.3);
            border-top: 4px solid rgba(186, 230, 253, 0.5);
            box-shadow: 0 10px 30px -4px rgba(56, 189, 248, 0.5), inset 0 2px 3px rgba(255, 255, 255, 0.3);
        }

        .grad-brand {
            background: linear-gradient(135deg, #38bdf8, #8b5cf6 55%, #ec4899);
            border: 2px solid rgba(56, 189, 248, 0.3);
            border-top: 4px solid rgba(186, 230, 253, 0.5);
            box-shadow: 0 10px 25px -4px rgba(56, 189, 248, 0.4), inset 0 2px 3px rgba(255, 255, 255, 0.3);
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            gap: .65rem;
            padding: .55rem .8rem;
            border-radius: 12px;
            color: var(--txt-mid);
            font-size: .83rem;
            font-weight: 500;
            border: 2px solid transparent;
            transition: .15s ease;
        }

        .sidebar-item:hover {
            background: rgba(56, 189, 248, 0.12);
            border-color: rgba(56, 189, 248, 0.2);
            color: var(--txt-hi);
        }

        .sidebar-item.active {
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.35), rgba(2, 132, 199, 0.25));
            color: #fff;
            border: 2.5px solid rgba(56, 189, 248, 0.4);
            border-top: 4px solid rgba(186, 230, 253, 0.6);
            box-shadow: 0 10px 25px -6px rgba(56, 189, 248, 0.5), inset 0 2px 3px rgba(186, 230, 253, 0.3);
        }

        .sidebar-item svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0
        }

        .chip {
            font-size: .68rem;
            font-weight: 600;
            padding: .15rem .55rem;
            border-radius: 999px;
            letter-spacing: .02em;
        }

        .up {
            color: var(--green);
        }

        .down {
            color: var(--red);
        }

        .scrollbar-none::-webkit-scrollbar {
            display: none;
        }

        .pulse-dot {
            position: relative;
        }

        .pulse-dot::after {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            border: 2px solid currentColor;
            opacity: .6;
            animation: pulse 2.2s ease-out infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(.5);
                opacity: .7
            }

            100% {
                transform: scale(1.9);
                opacity: 0
            }
        }

        @keyframes floaty {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-6px)
            }
        }

        .floaty {
            animation: floaty 4s ease-in-out infinite;
        }

        .fab {
            border: 3px solid rgba(56, 189, 248, 0.4);
            border-top: 5px solid rgba(186, 230, 253, 0.7);
            box-shadow: 0 20px 45px -5px rgba(56, 189, 248, 0.7), inset 0 3px 4px rgba(255, 255, 255, .4);
        }

        input::placeholder {
            color: #64748b;
        }

        @media (max-width:1024px) {
            .side-col {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="bg-glow"></div>
    <div class="bg-grid"></div>

    <div class="relative z-10 flex min-h-screen">

        {{-- ============ SIDEBAR ============ --}}
        <aside class="side-col w-[210px] shrink-0 border-r-4 border-sky-400/20 px-3 py-4 flex flex-col gap-5">
            <div class="flex items-center gap-2 px-2">
                <div class="w-8 h-8 rounded-xl grad-brand grid place-items-center font-extrabold text-[13px] text-white">A</div>
                <div class="leading-tight">
                    <p class="text-[13px] font-bold text-sky-50">AsteriDesk</p>
                    <p class="text-[10px] text-sky-400/60 mono">{{ $tenant ?? 'tenant_ab' }}</p>
                </div>
            </div>

            <nav class="flex flex-col gap-1">
                @php
                $nav = [
                ['dashboard','Dashboard',true],
                ['calendar','Bookings',false],
                ['inbox','Job Requests',false],
                ['briefcase','Jobs',false],
                ['users','Technicians',false],
                ['user','Customers',false],
                ['box','Assets',false],
                ['layers','Inventory',false],
                ['file','Invoices',false],
                ['chart','Reports',false],
                ['spark','AI Insights',false],
                ];
                @endphp
                @foreach($nav as [$icon,$label,$active])
                <a href="#" class="sidebar-item {{ $active ? 'active' : '' }}">
                    @switch($icon)
                    @case('dashboard')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="9" rx="1.5" />
                        <rect x="14" y="3" width="7" height="5" rx="1.5" />
                        <rect x="14" y="12" width="7" height="9" rx="1.5" />
                        <rect x="3" y="16" width="7" height="5" rx="1.5" />
                    </svg>
                    @break
                    @case('calendar')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M8 3v4M16 3v4M3 10h18" />
                    </svg>
                    @break
                    @case('inbox')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 12h4l2 3h4l2-3h4" />
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                    </svg>
                    @break
                    @case('briefcase')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="7" width="18" height="13" rx="2" />
                        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                    </svg>
                    @break
                    @case('users')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="8" r="3.2" />
                        <path d="M2.5 20c0-3.5 3-6 6.5-6s6.5 2.5 6.5 6" />
                        <circle cx="17.5" cy="9" r="2.6" />
                        <path d="M15.5 14c2.7.4 4.7 2.4 5 4.7" />
                    </svg>
                    @break
                    @case('user')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="3.4" />
                        <path d="M4.5 20c0-4 3.4-7 7.5-7s7.5 3 7.5 7" />
                    </svg>
                    @break
                    @case('box')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 8 12 3 3 8l9 5 9-5Z" />
                        <path d="M3 8v9l9 5 9-5V8M12 13v9" />
                    </svg>
                    @break
                    @case('layers')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="4" y="4" width="16" height="6" rx="1.5" />
                        <rect x="4" y="14" width="16" height="6" rx="1.5" />
                    </svg>
                    @break
                    @case('file')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 3h9l3 3v15H6z" />
                        <path d="M9 12h6M9 16h6" />
                    </svg>
                    @break
                    @case('chart')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 20V10M12 20V4M20 20v-7" />
                    </svg>
                    @break
                    @case('spark')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 3v4M12 17v4M4 12h4M16 12h4M6.5 6.5l2 2M15.5 15.5l2 2M17.5 6.5l-2 2M8.5 15.5l-2 2" />
                    </svg>
                    @break
                    @endswitch
                    <span>{{ $label }}</span>
                </a>
                @endforeach
            </nav>

            <div class="mt-auto rounded-2xl p-4 relative overflow-hidden glass">
                <div class="absolute -top-8 -right-8 w-24 h-24 rounded-full bg-sky-400/20 blur-2xl"></div>
                <p class="text-[13px] font-semibold flex items-center gap-1.5 text-sky-200">
                    <svg class="w-4 h-4 text-sky-300" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2l1.8 5.6L19 9l-5.2 1.4L12 16l-1.8-5.6L5 9l5.2-1.4z" />
                    </svg>
                    AI Assistant
                </p>
                <p class="text-[11.5px] text-sky-200/80 mt-1.5 leading-relaxed">I can help you analyze performance, predict issues, and optimize operations.</p>
                <button class="mt-3 w-full grad-cta text-white text-[12.5px] font-semibold py-2 rounded-lg">Ask AI</button>
            </div>
        </aside>

        {{-- ============ MAIN ============ --}}
        <main class="flex-1 min-w-0 px-4 lg:px-7 py-4">

            {{-- top bar --}}
            <div class="flex items-center justify-between gap-4 mb-5">
                <div class="flex items-center gap-2 text-[13px] text-sky-300">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="9" rx="1.5" />
                        <rect x="14" y="3" width="7" height="5" rx="1.5" />
                        <rect x="14" y="12" width="7" height="9" rx="1.5" />
                        <rect x="3" y="16" width="7" height="5" rx="1.5" />
                    </svg>
                    AI Command Center
                </div>

                <div class="flex-1 max-w-md relative hidden md:block">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-sky-400/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-3-3" />
                    </svg>
                    <input type="text" placeholder="Ask AI or search…" class="glass-soft w-full text-[13px] text-sky-100 rounded-xl pl-9 pr-3 py-2 outline-none focus:border-sky-300/40">
                </div>

                <div class="flex items-center gap-2.5">
                    <button class="w-9 h-9 grid place-items-center rounded-lg glass-soft text-sky-300">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="3" />
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9c.13.36.36.68.66.92" />
                        </svg>
                    </button>
                    <button class="w-9 h-9 grid place-items-center rounded-lg glass-soft text-sky-300 relative">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8a6 6 0 1 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                            <path d="M13.7 21a2 2 0 0 1-3.4 0" />
                        </svg>
                        <span class="absolute -top-1 -right-1 w-4 h-4 grid place-items-center text-[9px] font-bold bg-rose-500 rounded-full shadow-lg text-white border border-sky-300/30">3</span>
                    </button>
                    <button class="grad-cta text-white text-[12.5px] font-semibold px-3.5 py-2 rounded-lg flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        New Job
                    </button>
                    <button class="hidden sm:flex glass-soft text-sky-200 text-[12.5px] font-medium px-3 py-2 rounded-lg items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v4l3 2" />
                        </svg>
                        Complaints
                    </button>
                    <button class="hidden sm:flex glass-soft text-sky-200 text-[12.5px] font-medium px-3 py-2 rounded-lg items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M9.5 9a2.5 2.5 0 0 1 5 0c0 1.5-2.5 2-2.5 3.5M12 17h.01" />
                        </svg>
                        Support
                    </button>
                </div>
            </div>

            {{-- welcome row --}}
            <div class="grid grid-cols-1 lg:grid-cols-[1.4fr_1fr_1fr] gap-4 mb-5">
                <div class="glass rounded-2xl p-5 flex flex-col justify-center">
                    <h1 class="text-xl font-bold text-sky-50">Welcome back, {{ $user['name'] ?? 'Abhishek' }}</h1>
                    <p class="text-[13px] text-sky-200/80 mt-1.5">Here's what's happening with your service operations today.</p>
                </div>

                <div class="glass rounded-2xl p-5">
                    <p class="text-[12.5px] font-semibold flex items-center gap-1.5 text-sky-100">
                        <svg class="w-4 h-4 text-sky-300" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2l1.8 5.6L19 9l-5.2 1.4L12 16l-1.8-5.6L5 9l5.2-1.4z" />
                        </svg>
                        AI Insights
                    </p>
                    <p class="text-[12px] text-sky-200/80 mt-2 leading-relaxed">High demand detected in South City. Optimize technician allocation?</p>
                    <button class="mt-3 text-[12px] font-semibold text-sky-300 flex items-center gap-1">
                        View Recommendation
                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </button>
                </div>

                <div class="glass rounded-2xl p-5 relative overflow-hidden">
                    <p class="text-[12.5px] font-semibold text-sky-100">Live Technicians</p>
                    <div class="flex items-end justify-between mt-1">
                        <div>
                            <p class="text-2xl font-extrabold text-white">24</p>
                            <p class="text-[11px] text-sky-300/70">Active in Field</p>
                        </div>
                        <div class="relative w-16 h-16">
                            <svg viewBox="0 0 64 64" class="w-16 h-16">
                                <circle cx="32" cy="32" r="30" fill="none" stroke="rgba(56,189,248,.3)" stroke-width="2" />
                                <circle cx="32" cy="32" r="20" fill="none" stroke="rgba(56,189,248,.3)" stroke-width="2" />
                                <circle cx="32" cy="32" r="10" fill="none" stroke="rgba(56,189,248,.3)" stroke-width="2" />
                                <circle class="pulse-dot" cx="40" cy="22" r="2.3" fill="#22c55e" style="color:#22c55e" />
                                <circle cx="22" cy="38" r="2" fill="#38bdf8" />
                                <circle cx="38" cy="42" r="2" fill="#38bdf8" />
                                <circle cx="20" cy="24" r="1.6" fill="#8b5cf6" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2">
                        <p class="text-[11px] up font-semibold">92% On-time Performance</p>
                        <div class="h-2 rounded-full bg-sky-950/80 mt-1 overflow-hidden border-2 border-sky-400/30">
                            <div class="h-full rounded-full" style="width:92%;background:linear-gradient(90deg,#22c55e,#38bdf8)"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- business overview panel --}}
            <div class="glass rounded-2xl p-5">
                <div class="flex items-center justify-between mb-4 flex-wrap gap-3">
                    <h2 class="text-[15px] font-bold text-sky-50">Business Overview</h2>
                    <div class="flex items-center gap-2 text-[12px]">
                        @foreach(['All Cities','All Services','This Month'] as $f)
                        <button class="glass-soft px-3 py-1.5 rounded-lg flex items-center gap-1.5 text-sky-200">
                            {{ $f }}
                            <svg class="w-3 h-3 text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        @endforeach
                    </div>
                </div>

                {{-- 5 distinct stat cards with spread color glow --}}
                @php
                $stats = [
                ['label'=>'Total Revenue','value'=>'₹42,68,750','delta'=>'+18.6% vs last month','color'=>'#38bdf8','textClass'=>'text-sky-300','cardClass'=>'card-blue'],
                ['label'=>'Total Jobs','value'=>'1,246','delta'=>'+12.3% vs last month','color'=>'#a855f7','textClass'=>'text-purple-300','cardClass'=>'card-purple'],
                ['label'=>'Completed Jobs','value'=>'1,112','delta'=>'89.2% completion rate','color'=>'#22c55e','textClass'=>'text-emerald-300','cardClass'=>'card-green'],
                ['label'=>'Pending Jobs','value'=>'134','delta'=>'-5.1% vs last month','color'=>'#f59e0b','textClass'=>'text-amber-300','cardClass'=>'card-amber'],
                ['label'=>'Cancelled Jobs','value'=>'23','delta'=>'-2.3% vs last month','color'=>'#f43f5e','textClass'=>'text-rose-300','cardClass'=>'card-red'],
                ];
                @endphp
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 mb-6">
                    @foreach($stats as $s)
                    <div class="stat-card {{ $s['cardClass'] }}">
                        <p class="text-[11px] font-medium {{ $s['textClass'] }}">{{ $s['label'] }}</p>
                        <p class="text-xl font-extrabold stat-val mt-1">{{ $s['value'] }}</p>
                        <p class="text-[10.5px] font-semibold mt-1" style="color: {{ $s['color'] }}">{{ $s['delta'] }}</p>
                        <svg class="spark" viewBox="0 0 100 26" preserveAspectRatio="none">
                            <polyline points="0,20 15,15 30,18 45,8 60,12 75,4 100,10" fill="none" stroke="{{ $s['color'] }}" stroke-width="2.5" opacity="1" />
                        </svg>
                    </div>
                    @endforeach
                </div>

                {{-- donut circle bar + purple revenue trend --}}
                <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.4fr] gap-4 mb-5">
                    {{-- Clean Donut Circle Bar (Rectangular Green Spread Removed) --}}
                    <div class="glass-soft rounded-2xl p-5 border-emerald-500/20">
                        <h3 class="text-[13.5px] font-bold text-sky-100 mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_8px_#22c55e]"></span>
                            Job Status Distribution
                        </h3>
                        <div class="flex items-center gap-6">
                            <div class="relative w-[150px] h-[150px] shrink-0">
                                <svg viewBox="0 0 42 42" class="w-full h-full -rotate-90">
                                    <!-- Background Track -->
                                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="rgba(15, 23, 42, 0.8)" stroke-width="5.5"></circle>

                                    <!-- Completed segment (89.2%) -->
                                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#22c55e" stroke-width="5.5"
                                        stroke-dasharray="89.2 100.8" stroke-dashoffset="0" pathLength="100" stroke-linecap="round"></circle>

                                    <!-- In Progress segment (7.1%) -->
                                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#38bdf8" stroke-width="5.5"
                                        stroke-dasharray="7.1 100.8" stroke-dashoffset="-89.2" pathLength="100" stroke-linecap="round"></circle>

                                    <!-- Pending segment (10.7%) -->
                                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#f59e0b" stroke-width="5.5"
                                        stroke-dasharray="10.7 100.8" stroke-dashoffset="-96.3" pathLength="100" stroke-linecap="round"></circle>

                                    <!-- Cancelled segment (1.8%) -->
                                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#f43f5e" stroke-width="5.5"
                                        stroke-dasharray="1.8 100.8" stroke-dashoffset="-107" pathLength="100" stroke-linecap="round"></circle>
                                </svg>

                                {{-- Center Stat Display --}}
                                <div class="absolute inset-0 grid place-items-center text-center">
                                    <div>
                                        <p class="text-xl font-extrabold text-white tracking-tight" style="text-shadow: 0 0 12px rgba(255,255,255,0.4);">1,246</p>
                                        <p class="text-[10px] font-semibold text-sky-300/80 uppercase tracking-wider">Total Jobs</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Legend Items --}}
                            <div class="space-y-2.5 text-[12.5px]">
                                @php
                                $legend = [
                                ['Completed','1,112 (89.2%)','#22c55e','text-emerald-300'],
                                ['In Progress','89 (7.1%)','#38bdf8','text-sky-300'],
                                ['Pending','134 (10.7%)','#f59e0b','text-amber-300'],
                                ['Cancelled','23 (1.8%)','#f43f5e','text-rose-300'],
                                ];
                                @endphp
                                @foreach($legend as [$lbl,$val,$col,$txtCol])
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full shadow" style="background:{{ $col }}; box-shadow: 0 0 10px {{ $col }};"></span>
                                    <span class="text-sky-200/80 w-[78px]">{{ $lbl }}</span>
                                    <span class="font-semibold {{ $txtCol }}" style="text-shadow: 0 0 8px {{ $col }}66">{{ $val }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Purple Revenue trend --}}
                    <div class="glass-soft rounded-2xl p-5 relative border-purple-500/20">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-[13.5px] font-bold text-purple-100 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-purple-400 shadow-[0_0_8px_#c084fc]"></span>
                                Revenue Trend
                            </h3>
                        </div>
                        <div class="relative h-[190px]">
                            <div class="absolute left-0 top-0 h-full flex flex-col justify-between text-[10px] text-purple-300/70 py-2">
                                <span>₹60L</span><span>₹40L</span><span>₹20L</span><span>₹0</span>
                            </div>
                            <svg viewBox="0 0 300 140" class="w-full h-full pl-8" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="purpleRevFill" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#a855f7" stop-opacity=".65" />
                                        <stop offset="100%" stop-color="#a855f7" stop-opacity="0" />
                                    </linearGradient>
                                </defs>
                                <polyline points="25,95 60,105 95,70 130,85 165,45 200,55 235,20 275,32"
                                    fill="none" stroke="#c084fc" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="drop-shadow-[0_0_10px_rgba(168,85,247,0.8)]" />
                                <polygon points="25,95 60,105 95,70 130,85 165,45 200,55 235,20 275,32 275,140 25,140"
                                    fill="url(#purpleRevFill)" />
                                <circle cx="235" cy="20" r="4.5" fill="#fff" stroke="#a855f7" stroke-width="3" class="drop-shadow-[0_0_8px_#a855f7]" />
                            </svg>
                            <div class="absolute" style="left:70%;top:2px;">
                                <div class="bg-purple-950/90 border border-purple-400/50 rounded-md px-2 py-1 text-[10.5px] font-bold text-purple-100 whitespace-nowrap shadow-[0_0_15px_rgba(168,85,247,0.4)]">₹42,68,750</div>
                            </div>
                        </div>
                        <div class="flex justify-between text-[10px] text-purple-300/70 pl-8 mt-1">
                            <span>1 Feb</span><span>8 Feb</span><span>15 Feb</span><span>22 Feb</span><span>28 Feb</span>
                        </div>
                    </div>
                </div>

                {{-- top services + recent activity --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-5">
                    {{-- Top Services with Individual Neon Gradients & Accents --}}
                    <div class="glass-soft rounded-2xl p-5 border-sky-500/20">
                        <h3 class="text-[13.5px] font-bold text-sky-100 mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-sky-400 shadow-[0_0_8px_#38bdf8]"></span>
                            Top Services
                        </h3>
                        <div class="space-y-3.5">
                            @php
                            $services = [
                            ['AC Repair',452,'₹18,45,000',100,'linear-gradient(90deg, #38bdf8, #8b5cf6)','#38bdf8'],
                            ['Plumbing',312,'₹9,80,000',69,'linear-gradient(90deg, #0284c7, #38bdf8)','#0284c7'],
                            ['Electrical',245,'₹7,25,000',54,'linear-gradient(90deg, #a855f7, #c084fc)','#c084fc'],
                            ['Appliance',156,'₹4,30,000',35,'linear-gradient(90deg, #22c55e, #4ade80)','#4ade80'],
                            ['Cleaning',81,'₹2,65,000',18,'linear-gradient(90deg, #f59e0b, #fbbf24)','#fbbf24'],
                            ];
                            @endphp
                            @foreach($services as [$name,$jobs,$rev,$pct,$grad,$accent])
                            <div class="grid grid-cols-[90px_1fr_70px_90px] items-center gap-3 text-[12.5px]">
                                <span class="text-sky-200/90 font-medium">{{ $name }}</span>
                                <div class="h-2.5 rounded-full bg-slate-950/80 overflow-hidden shadow-inner border border-white/10">
                                    <div class="h-full rounded-full transition-all duration-500" style="width:{{ $pct }}%; background: {{ $grad }}; box-shadow: 0 0 10px {{ $accent }}88"></div>
                                </div>
                                <span class="text-right text-sky-300/80 font-mono">{{ $jobs }}</span>
                                <span class="text-right font-semibold" style="color: {{ $accent }}; text-shadow: 0 0 10px {{ $accent }}66">{{ $rev }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Recent Activity with Harvi Neon Indicators --}}
                    <div class="glass-soft rounded-2xl p-5 border-indigo-500/20">
                        <h3 class="text-[13.5px] font-bold text-indigo-100 mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-indigo-400 shadow-[0_0_8px_#8b5cf6]"></span>
                            Recent Activity
                        </h3>
                        <div class="space-y-3.5 text-[12.5px]">
                            @php
                            $activity = [
                            ['New job #J67890 created','2 min ago','#38bdf8','text-sky-200','border-sky-500/30'],
                            ['Technician Rahul started job #J67889','15 min ago','#a855f7','text-purple-200','border-purple-500/30'],
                            ['Job #J67888 completed','1 hr ago','#22c55e','text-emerald-200','border-emerald-500/30'],
                            ['Payment received for #J67887','2 hr ago','#f59e0b','text-amber-200','border-amber-500/30'],
                            ['New customer registered','3 hr ago','#ec4899','text-pink-200','border-pink-500/30'],
                            ];
                            @endphp
                            @foreach($activity as [$txt,$time,$col,$txtClass,$borderClass])
                            <div class="flex items-start gap-2.5 p-1.5 rounded-lg transition-colors hover:bg-white/5 border border-transparent hover:{{ $borderClass }}">
                                <span class="w-2.5 h-2.5 rounded-full mt-1 shrink-0 shadow-lg" style="background:{{ $col }}; box-shadow: 0 0 10px {{ $col }}"></span>
                                <div class="flex-1">
                                    <p class="{{ $txtClass }} font-medium">{{ $txt }}</p>
                                </div>
                                <span class="text-sky-400/60 text-[11px] mono whitespace-nowrap">{{ $time }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Technician Tracking with Harvi Neon Accents --}}
                <div class="glass-soft rounded-2xl p-5 border-cyan-500/20">
                    <div class="flex items-center justify-between mb-4 flex-wrap gap-3">
                        <h3 class="text-[13.5px] font-bold text-cyan-100 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-cyan-400 shadow-[0_0_8px_#06b6d4]"></span>
                            Technician Tracking
                        </h3>
                        <div class="flex text-[12px] gap-1 glass-soft rounded-lg p-1">
                            <button class="px-3 py-1 rounded-md grad-cta text-white font-semibold">Live Map</button>
                            <button class="px-3 py-1 rounded-md text-sky-200">Performance</button>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-[1.4fr_1fr] gap-4">
                        {{-- Map --}}
                        <div class="relative rounded-xl overflow-hidden h-[230px] bg-[#031122] border-3 border-sky-400/30 border-t-4 border-t-sky-300/40 shadow-inner">
                            <svg viewBox="0 0 400 230" class="absolute inset-0 w-full h-full opacity-70">
                                <g stroke="rgba(56,189,248,.35)" stroke-width="1">
                                    <path d="M0 40 L400 60" />
                                    <path d="M0 120 L400 90" />
                                    <path d="M0 190 L400 170" />
                                    <path d="M60 0 L90 230" />
                                    <path d="M180 0 L160 230" />
                                    <path d="M300 0 L320 230" />
                                    <path d="M0 40 L180 0" />
                                    <path d="M400 60 L300 0" />
                                    <path d="M0 190 L90 230" />
                                </g>
                            </svg>
                            @php
                            $pins = [['top-[35%] left-[18%]','#22c55e'],['top-[55%] left-[38%]','#38bdf8'],['top-[30%] left-[58%]','#a855f7'],['top-[62%] left-[72%]','#f59e0b'],['top-[42%] left-[85%]','#ec4899']];
                            @endphp
                            @foreach($pins as [$pos,$col])
                            <span class="absolute {{ $pos }} w-3 h-3 rounded-full pulse-dot" style="background:{{ $col }}; color:{{ $col }}; filter: drop-shadow(0 0 8px {{ $col }});"></span>
                            @endforeach
                        </div>

                        {{-- Technician List with Color Badges --}}
                        <div class="space-y-3">
                            @php
                            $techs = [
                            ['Rahul Singh','In Progress','Connaught Place','4.9','#38bdf8','text-sky-300'],
                            ['Amit Kumar','On the Way','Karol Bagh','4.6','#a855f7','text-purple-300'],
                            ['Vikram Das','In Progress','Rajouri Garden','4.7','#f59e0b','text-amber-300'],
                            ['Sanjay Patel','Completed','Dwarka','4.8','#22c55e','text-emerald-300'],
                            ];
                            @endphp
                            @foreach($techs as [$name,$status,$loc,$rating,$statusCol,$txtCol])
                            <div class="flex items-center gap-3 p-1.5 rounded-xl transition-all hover:bg-white/5 border border-transparent hover:border-white/10">
                                <div class="w-9 h-9 rounded-full grad-brand grid place-items-center text-[11px] font-bold text-white shrink-0 shadow-[0_0_10px_rgba(56,189,248,0.3)]">
                                    {{ collect(explode(' ',$name))->map(fn($p)=>$p[0])->implode('') }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-[12.5px] font-semibold text-sky-100 truncate">{{ $name }}</p>
                                    <p class="text-[11px] text-sky-300/70 truncate flex items-center gap-1.5 mt-0.5">
                                        <span class="w-1.5 h-1.5 rounded-full inline-block" style="background: {{ $statusCol }}; box-shadow: 0 0 6px {{ $statusCol }}"></span>
                                        <span class="{{ $txtCol }} font-medium">{{ $status }}</span> · {{ $loc }}
                                    </p>
                                </div>
                                <span class="text-[11.5px] font-semibold flex items-center gap-1 shrink-0 text-amber-300 bg-amber-500/10 border border-amber-500/30 px-2 py-0.5 rounded-md shadow-[0_0_8px_rgba(245,158,11,0.2)]">
                                    <svg class="w-3 h-3 text-amber-400" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z" />
                                    </svg>
                                    {{ $rating }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    {{-- floating action button --}}
    <button class="fab floaty fixed bottom-6 right-6 w-14 h-14 rounded-full grad-cta grid place-items-center z-20">
        <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2l1.8 5.6L19 9l-5.2 1.4L12 16l-1.8-5.6L5 9l5.2-1.4z" />
        </svg>
    </button>

</body>

</html>