<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Enterprise Plan</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js (for layout interactive state) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        slate: {
                            950: '#05070c',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .perspective-2000 {
            perspective: 2000px;
        }

        .glass-3d-card {
            background-color: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(100, 116, 139, 0.3);
            border-radius: 1rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8), inset 0 1.5px 1px rgba(255, 255, 255, 0.35), inset 0 -2px 4px rgba(0, 0, 0, 0.7);
            transition: all 300ms cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-3d-card:hover {
            border-color: rgba(168, 85, 247, 0.5);
            box-shadow: 0 25px 60px rgba(168, 85, 247, 0.3), inset 0 2px 2px rgba(255, 255, 255, 0.5);
        }

        .glass-3d-pill {
            background-color: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(100, 116, 139, 0.4);
            border-radius: 0.75rem;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.5), inset 0 1px 1px rgba(255, 255, 255, 0.3);
            transition: all 300ms cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-3d-pill:hover {
            border-color: rgba(168, 85, 247, 0.5);
            box-shadow: 0 10px 20px rgba(168, 85, 247, 0.25);
        }
    </style>
</head>

<body class="min-h-screen w-full bg-[#05070c] text-slate-100 font-sans overflow-x-hidden p-2 sm:p-4 md:p-8 flex items-center justify-center antialiased" x-data="{ activeTab: 'Dashboard', mobileMenuOpen: false }">

    <!-- Background Glowing Orbs -->
    <div class="fixed top-[-10%] left-[-10%] w-[500px] h-[500px] bg-purple-600/20 rounded-full blur-[140px] pointer-events-none"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-blue-600/15 rounded-full blur-[160px] pointer-events-none"></div>

    <!-- 3D Isometric Stack Wrapper -->
    <div class="w-full max-w-[1400px] perspective-2000 transform-gpu transition-all">
        <div class="rotate-x-12 -rotate-y-6 rotate-z-1 scale-[0.98] transform-gpu transition-transform duration-500 hover:rotate-x-0 hover:rotate-y-0 hover:rotate-z-0 hover:scale-100 space-y-6 p-2">

            <!-- Top Floating Command Bar -->
            <header class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 p-3.5 glass-3d-card rounded-2xl relative">
                <!-- Hardware Glass Screws -->
                <div class="absolute top-1.5 left-1.5 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                    <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                </div>
                <div class="absolute top-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                    <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <button @click="mobileMenuOpen = true" class="lg:hidden p-2 rounded-xl glass-3d-pill text-slate-300 hover:text-white">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <span class="hidden sm:flex items-center gap-1.5 text-xs font-semibold text-purple-300 bg-purple-500/20 px-2.5 py-1 rounded-lg border border-purple-400/30">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> AI Command Center
                    </span>
                    <div class="relative flex-1 sm:w-72">
                        <input type="text" placeholder="Ask AI or search..." class="w-full bg-slate-950/70 border border-slate-700/60 rounded-xl py-1.5 px-3.5 pl-9 text-xs focus:outline-none focus:border-purple-500/80 transition-all placeholder:text-slate-500 shadow-[inset_0_2px_4px_rgba(0,0,0,0.7)]">
                        <i data-lucide="search" class="w-3.5 h-3.5 absolute left-3 top-2.5 text-slate-400"></i>
                    </div>
                </div>

                <div class="flex items-center gap-2 justify-end">
                    <button class="p-2 rounded-xl bg-slate-800/60 border border-slate-600/40 text-slate-300 hover:text-white relative">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                        <span class="w-2 h-2 bg-purple-500 rounded-full absolute top-1.5 right-1.5 animate-ping"></span>
                    </button>
                    <button class="flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-purple-600 to-indigo-600 text-white text-xs font-bold rounded-xl shadow-[0_8px_16px_rgba(168,85,247,0.4)] border border-purple-300/40">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> New Job
                    </button>
                    <button class="px-3 py-1.5 glass-3d-pill text-slate-300 text-xs font-semibold">Complaints</button>
                    <button class="hidden md:block px-3 py-1.5 glass-3d-pill text-slate-300 text-xs font-semibold">Support</button>
                </div>
            </header>

            <!-- Main Dashboard Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <!-- Left 3D Glass Sidebar Panel (Desktop) -->
                <aside class="hidden lg:block lg:col-span-3 glass-3d-card p-4 rounded-3xl shadow-[0_30px_60px_rgba(0,0,0,0.9)]">
                    <div class="flex flex-col h-full justify-between relative">
                        <div>
                            <div class="flex items-center gap-3 px-3.5 py-3 mb-6 glass-3d-card relative">
                                <div class="absolute top-1.5 left-1.5 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                    <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                                </div>
                                <div class="absolute top-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                    <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                                </div>
                                <div class="absolute bottom-1.5 left-1.5 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                    <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                                </div>
                                <div class="absolute bottom-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                    <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                                </div>

                                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center font-bold text-xs shadow-[0_8px_16px_rgba(168,85,247,0.4)] border border-purple-300/40">
                                    JM
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-semibold text-slate-100">tenant_ab</span>
                                    <span class="text-[10px] text-purple-300/80 font-medium">Enterprise Plan</span>
                                </div>
                            </div>

                            <nav class="space-y-1">
                                @php
                                $navItems = [
                                ['label' => 'Dashboard', 'icon' => 'layout-dashboard'],
                                ['label' => 'Bookings', 'icon' => 'calendar'],
                                ['label' => 'Job Requests', 'icon' => 'clipboard-list'],
                                ['label' => 'Jobs', 'icon' => 'briefcase'],
                                ['label' => 'Technicians', 'icon' => 'users'],
                                ['label' => 'Customers', 'icon' => 'user-check'],
                                ['label' => 'Assets', 'icon' => 'box'],
                                ['label' => 'Inventory', 'icon' => 'tag'],
                                ['label' => 'Invoices', 'icon' => 'file-text'],
                                ['label' => 'Reports', 'icon' => 'bar-chart-3'],
                                ['label' => 'AI Insights', 'icon' => 'brain'],
                                ];
                                @endphp
                                @foreach($navItems as $item)
                                <button
                                    @click="activeTab = '{{ $item['label'] }}'; mobileMenuOpen = false;"
                                    :class="activeTab === '{{ $item['label'] }}' 
                                            ? 'bg-purple-600/40 text-purple-200 border border-purple-400/60 shadow-[0_8px_20px_rgba(168,85,247,0.35),inset_0_1px_1px_rgba(255,255,255,0.4)] backdrop-blur-xl' 
                                            : 'text-slate-400 hover:bg-slate-800/40 hover:text-slate-100'"
                                    class="w-full flex items-center gap-3 px-3.5 py-2 rounded-xl text-xs font-semibold transition-all">
                                    <i data-lucide="{{ $item['icon'] }}"
                                        :class="activeTab === '{{ $item['label'] }}' ? 'text-purple-300 drop-shadow-[0_0_8px_rgba(168,85,247,0.8)]' : ''"
                                        class="w-4 h-4"></i>
                                    {{ $item['label'] }}
                                </button>
                                @endforeach
                            </nav>
                        </div>

                        <!-- AI Assistant Bottom Left Panel -->
                        <div class="p-4 glass-3d-card text-xs mt-6 relative overflow-hidden">
                            <div class="absolute top-2 left-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                            </div>
                            <div class="absolute top-2 right-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                            </div>
                            <div class="absolute bottom-2 left-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                            </div>
                            <div class="absolute bottom-2 right-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                            </div>

                            <p class="font-bold text-purple-200 mb-1 flex items-center gap-1.5 drop-shadow">
                                <i data-lucide="brain" class="w-4 h-4 text-purple-400 animate-pulse"></i> AI Assistant
                            </p>
                            <p class="text-slate-300 text-[11px] mb-3 leading-relaxed">
                                I can help you analyze performance, predict issues, and optimize operations.
                            </p>
                            <button class="w-full py-2 bg-purple-600/80 hover:bg-purple-500/80 text-white font-semibold rounded-xl shadow-[0_10px_20px_rgba(168,85,247,0.4),inset_0_1px_1px_rgba(255,255,255,0.4)] border border-purple-300/40 transition-all backdrop-blur-md">
                                Ask AI
                            </button>
                        </div>
                    </div>
                </aside>

                <!-- Mobile Drawer Sidebar -->
                <div x-show="mobileMenuOpen" class="fixed inset-0 z-50 lg:hidden flex" style="display: none;">
                    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="mobileMenuOpen = false"></div>
                    <div class="relative flex-1 max-w-xs w-full glass-3d-card p-4 m-2 rounded-2xl z-50 flex flex-col justify-between">
                        <div class="flex flex-col h-full justify-between relative">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center font-bold text-xs shadow-[0_8px_16px_rgba(168,85,247,0.4)] border border-purple-300/40">
                                            JM
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-semibold text-slate-100">tenant_ab</span>
                                            <span class="text-[10px] text-purple-300/80 font-medium">Enterprise Plan</span>
                                        </div>
                                    </div>
                                    <button @click="mobileMenuOpen = false" class="p-1 text-slate-400 hover:text-white">
                                        <i data-lucide="x" class="w-5 h-5"></i>
                                    </button>
                                </div>

                                <nav class="space-y-1">
                                    @foreach($navItems as $item)
                                    <button
                                        @click="activeTab = '{{ $item['label'] }}'; mobileMenuOpen = false;"
                                        :class="activeTab === '{{ $item['label'] }}' 
                                                ? 'bg-purple-600/40 text-purple-200 border border-purple-400/60 shadow-[0_8px_20px_rgba(168,85,247,0.35),inset_0_1px_1px_rgba(255,255,255,0.4)] backdrop-blur-xl' 
                                                : 'text-slate-400 hover:bg-slate-800/40 hover:text-slate-100'"
                                        class="w-full flex items-center gap-3 px-3.5 py-2 rounded-xl text-xs font-semibold transition-all">
                                        <i data-lucide="{{ $item['icon'] }}"
                                            :class="activeTab === '{{ $item['label'] }}' ? 'text-purple-300 drop-shadow-[0_0_8px_rgba(168,85,247,0.8)]' : ''"
                                            class="w-4 h-4"></i>
                                        {{ $item['label'] }}
                                    </button>
                                    @endforeach
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Main Dashboard Display -->
                <main class="lg:col-span-9 space-y-6">

                    <!-- Welcome Banner + AI Insights + Live Technicians -->
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <div class="md:col-span-6 glass-3d-card p-5 rounded-2xl flex flex-col justify-center relative">
                            <div class="absolute top-2 left-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                            </div>
                            <div class="absolute bottom-2 right-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                            </div>
                            <h2 class="text-xl font-extrabold text-slate-100">Welcome back, Deneth</h2>
                            <p class="text-slate-400 text-xs mt-1">Here's what's happening with your service operations today.</p>
                        </div>

                        <div class="md:col-span-3 bg-gradient-to-br from-indigo-950/60 via-purple-950/50 to-slate-900/80 backdrop-blur-2xl border border-indigo-400/50 p-4 rounded-2xl relative overflow-hidden shadow-[0_15px_30px_rgba(99,102,241,0.25),inset_0_1px_2px_rgba(255,255,255,0.3)]">
                            <div class="absolute top-2 left-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                            </div>
                            <p class="text-[11px] font-bold text-indigo-300 uppercase tracking-wider">AI Insights</p>
                            <p class="text-[11px] text-slate-200 mt-1 leading-relaxed">High demand detected in South City. Optimize technician allocation?</p>
                            <button class="text-[10px] text-indigo-300 underline mt-2 font-semibold hover:text-indigo-100">View Recommendation</button>
                        </div>

                        <div class="md:col-span-3 glass-3d-card p-4 rounded-2xl relative">
                            <div class="absolute top-2 right-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                            </div>
                            <p class="text-[11px] text-slate-400 font-medium">Live Technicians</p>
                            <p class="text-2xl font-extrabold mt-0.5 text-slate-100">24</p>
                            <p class="text-[10px] text-slate-400">Active in Field</p>
                            <span class="inline-block mt-2 px-2 py-0.5 bg-emerald-500/20 text-emerald-300 border border-emerald-400/40 text-[9px] rounded-md font-bold backdrop-blur-md">92% On-time Performance</span>
                        </div>
                    </div>

                    <!-- Business Overview Row -->
                    <div class="p-4 glass-3d-card rounded-2xl space-y-3 relative">
                        <div class="absolute top-2 left-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                            <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                        </div>
                        <div class="absolute top-2 right-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                            <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                        </div>

                        <div class="flex justify-between items-center px-1">
                            <h3 class="text-xs font-bold text-slate-200 uppercase tracking-wider">Business Overview</h3>
                            <div class="flex gap-2 text-[10px]">
                                <span class="px-2.5 py-1 glass-3d-pill text-slate-300">All Cities</span>
                                <span class="px-2.5 py-1 glass-3d-pill text-slate-300">All Services</span>
                                <span class="px-2.5 py-1 glass-3d-pill text-slate-300">This Month</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                            @php
                            $stats = [
                            ['label' => 'Total Revenue', 'value' => '₹42,68,750', 'change' => '+18.6% vs last month', 'color' => 'text-emerald-400', 'id' => 'revenueSparkline'],
                            ['label' => 'Total Jobs', 'value' => '1,246', 'change' => '+12.3% vs last month', 'color' => 'text-indigo-400', 'id' => 'jobsSparkline'],
                            ['label' => 'Completed Jobs', 'value' => '1,112', 'change' => '89.2% completion rate', 'color' => 'text-blue-400', 'id' => 'completedSparkline'],
                            ['label' => 'Pending Jobs', 'value' => '134', 'change' => '-5.1% vs last month', 'color' => 'text-amber-400', 'id' => 'pendingSparkline'],
                            ['label' => 'Cancelled Jobs', 'value' => '23', 'change' => '-2.3% vs last month', 'color' => 'text-rose-400', 'id' => 'cancelledSparkline'],
                            ];
                            @endphp

                            @foreach($stats as $stat)
                            <div class="p-3 glass-3d-pill flex flex-col justify-between h-32">
                                <div>
                                    <p class="text-[10px] text-slate-400 font-medium">{{ $stat['label'] }}</p>
                                    <p class="text-sm font-black mt-0.5 text-slate-100">{{ $stat['value'] }}</p>
                                    <p class="text-[9px] font-semibold mt-0.5 {{ $stat['color'] }}">{{ $stat['change'] }}</p>
                                </div>
                                <div class="h-8 w-full">
                                    <canvas id="{{ $stat['id'] }}"></canvas>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Job Status Distribution & Revenue Trend Charts -->
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

                        <!-- Donut Chart -->
                        <div class="md:col-span-5 glass-3d-card p-4 rounded-2xl flex flex-col justify-between relative">
                            <div class="absolute top-2 left-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                            </div>
                            <h3 class="text-xs font-bold text-slate-200">Job Status Distribution</h3>
                            <div class="h-48 w-full relative my-1 flex items-center justify-center">
                                <canvas id="statusPieChart"></canvas>
                                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                    <span class="text-xl font-black text-slate-100">1,246</span>
                                    <span class="text-[9px] text-slate-400">Total Jobs</span>
                                </div>
                            </div>

                            <div class="space-y-1 pt-2 border-t border-slate-700/50 text-[11px]">
                                @php
                                $jobStatuses = [
                                ['name' => 'Completed', 'value' => '1,112', 'percentage' => '89.2%', 'color' => 'bg-emerald-500'],
                                ['name' => 'In Progress', 'value' => '89', 'percentage' => '7.1%', 'color' => 'bg-blue-500'],
                                ['name' => 'Pending', 'value' => '134', 'percentage' => '10.7%', 'color' => 'bg-amber-500'],
                                ['name' => 'Cancelled', 'value' => '23', 'percentage' => '1.8%', 'color' => 'bg-rose-500'],
                                ];
                                @endphp
                                @foreach($jobStatuses as $item)
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full {{ $item['color'] }}"></span>
                                        <span class="text-slate-300">{{ $item['name'] }}</span>
                                    </div>
                                    <span class="font-bold text-slate-200">{{ $item['value'] }} ({{ $item['percentage'] }})</span>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Revenue Area Chart -->
                        <div class="md:col-span-7 glass-3d-card p-4 rounded-2xl flex flex-col justify-between relative">
                            <div class="absolute top-2 right-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                            </div>
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="text-xs font-bold text-slate-200">Revenue Trend</h3>
                                <span class="text-[10px] text-purple-300 font-bold bg-purple-500/20 px-2 py-0.5 rounded-md border border-purple-400/30">₹42,68,750</span>
                            </div>

                            <div class="h-56 w-full relative">
                                <canvas id="revenueTrendChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Row: Top Services & Recent Activity -->
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

                        <!-- Top Services -->
                        <div class="md:col-span-6 glass-3d-card p-4 rounded-2xl relative">
                            <div class="absolute top-2 left-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                            </div>
                            <div class="flex justify-between items-center mb-3">
                                <h3 class="text-xs font-bold text-slate-200">Top Services</h3>
                                <div class="flex gap-4 text-[10px] text-slate-400">
                                    <span>Jobs</span>
                                    <span>Revenue</span>
                                </div>
                            </div>
                            <div class="space-y-3">
                                @php
                                $topServices = [
                                ['name' => 'AC Repair', 'jobs' => '452', 'rev' => '₹18,45,000', 'percentage' => 85, 'color' => 'from-purple-500 to-indigo-500'],
                                ['name' => 'Plumbing', 'jobs' => '312', 'rev' => '₹9,80,000', 'percentage' => 65, 'color' => 'from-blue-500 to-cyan-500'],
                                ['name' => 'Electrical', 'jobs' => '245', 'rev' => '₹7,25,000', 'percentage' => 50, 'color' => 'from-emerald-500 to-teal-500'],
                                ['name' => 'Appliance', 'jobs' => '156', 'rev' => '₹4,30,000', 'percentage' => 35, 'color' => 'from-amber-500 to-orange-500'],
                                ['name' => 'Cleaning', 'jobs' => '81', 'rev' => '₹2,65,000', 'percentage' => 20, 'color' => 'from-rose-500 to-pink-500'],
                                ];
                                @endphp
                                @foreach($topServices as $service)
                                <div class="space-y-1">
                                    <div class="flex justify-between text-xs">
                                        <span class="text-slate-200 font-semibold">{{ $service['name'] }}</span>
                                        <div class="flex gap-6 text-[11px]">
                                            <span class="text-slate-400">{{ $service['jobs'] }}</span>
                                            <span class="font-bold text-purple-300">{{ $service['rev'] }}</span>
                                        </div>
                                    </div>
                                    <div class="w-full bg-slate-950 rounded-full h-1.5 p-[1px] border border-slate-700/60">
                                        <div class="h-full rounded-full bg-gradient-to-r {{ $service['color'] }}" style="width: {{ $service['percentage'] }}%;"></div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Recent Activity -->
                        <div class="md:col-span-6 glass-3d-card p-4 rounded-2xl relative">
                            <div class="absolute top-2 right-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                                <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                            </div>
                            <h3 class="text-xs font-bold text-slate-200 mb-3">Recent Activity</h3>
                            <div class="space-y-2.5">
                                @php
                                $recentActivities = [
                                ['text' => 'New job #J67890 created', 'time' => '2 min ago', 'icon' => 'briefcase', 'color' => 'text-purple-400'],
                                ['text' => 'Technician Rahul started job #J67889', 'time' => '15 min ago', 'icon' => 'wrench', 'color' => 'text-blue-400'],
                                ['text' => 'Job #J67688 completed', 'time' => '1 hr ago', 'icon' => 'activity', 'color' => 'text-emerald-400'],
                                ['text' => 'Payment received for #J67687', 'time' => '2 hr ago', 'icon' => 'dollar-sign', 'color' => 'text-amber-400'],
                                ['text' => 'New customer registered', 'time' => '3 hr ago', 'icon' => 'user', 'color' => 'text-indigo-400'],
                                ];
                                @endphp
                                @foreach($recentActivities as $act)
                                <div class="flex items-center justify-between p-2 rounded-xl glass-3d-pill">
                                    <div class="flex items-center gap-2.5">
                                        <i data-lucide="{{ $act['icon'] }}" class="w-3.5 h-3.5 {{ $act['color'] }}"></i>
                                        <span class="text-xs text-slate-200 font-medium">{{ $act['text'] }}</span>
                                    </div>
                                    <span class="text-[10px] text-slate-400">{{ $act['time'] }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </main>
            </div>

            <!-- Bottom Standalone 3D Stack Slab: Technician Live GPS Map -->
            <section class="p-5 glass-3d-card rounded-3xl shadow-[0_35px_70px_rgba(0,0,0,0.95)] border-t border-cyan-500/40 relative overflow-hidden">
                <div class="absolute top-2 left-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                    <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                </div>
                <div class="absolute top-2 right-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                    <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                </div>
                <div class="absolute bottom-2 left-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                    <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                </div>
                <div class="absolute bottom-2 right-2 w-2.5 h-2.5 rounded-full bg-slate-400/30 border border-white/40 shadow-[inset_0_1px_1px_rgba(255,255,255,0.8),0_2px_4px_rgba(0,0,0,0.8)] z-30 pointer-events-none flex items-center justify-center">
                    <div class="w-1 h-0.5 bg-slate-200/60 rounded-full"></div>
                </div>

                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-sm font-extrabold text-slate-100 tracking-wide">Technician Tracking</h3>
                    <div class="flex gap-2 text-xs">
                        <span class="text-cyan-300 bg-cyan-500/20 border border-cyan-400/40 px-3 py-1 rounded-xl font-bold shadow-[0_0_15px_rgba(6,182,212,0.3)]">Live Map</span>
                        <span class="px-3 py-1 glass-3d-pill text-slate-300 font-medium">Performance</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                    <!-- Radar Graphic -->
                    <div class="lg:col-span-7 h-48 bg-slate-950/80 rounded-2xl border border-slate-700/80 relative overflow-hidden flex items-center justify-center shadow-[inset_0_4px_12px_rgba(0,0,0,0.9)]">
                        <div class="w-36 h-36 rounded-full border border-cyan-500/20 flex items-center justify-center animate-spin" style="animation-duration: 12s;">
                            <div class="w-24 h-24 rounded-full border border-purple-500/30"></div>
                        </div>
                        <div class="absolute top-1/3 left-1/4 w-3.5 h-3.5 bg-cyan-400 rounded-full animate-ping shadow-[0_0_12px_#22d3ee]"></div>
                        <div class="absolute top-1/2 left-2/3 w-3.5 h-3.5 bg-purple-500 rounded-full animate-ping delay-500 shadow-[0_0_12px_#a855f7]"></div>
                        <span class="text-xs text-slate-200 flex items-center gap-2 z-10 glass-3d-pill px-4 py-1.5 border-slate-600/80 font-bold">
                            <i data-lucide="map-pin" class="w-4 h-4 text-cyan-400 animate-bounce"></i> Live GPS Active Ping Network
                        </span>
                    </div>

                    <!-- Live Technician List -->
                    <div class="lg:col-span-5 space-y-2">
                        @php
                        $technicians = [
                        ['name' => 'Rahul Singh', 'status' => 'In Progress', 'location' => 'Connaught Place', 'rating' => '4.8', 'initials' => 'RS'],
                        ['name' => 'Amit Kumar', 'status' => 'On the Way', 'location' => 'Karol Bagh', 'rating' => '4.6', 'initials' => 'AK'],
                        ['name' => 'Vikram Das', 'status' => 'In Progress', 'location' => 'Rajouri Garden', 'rating' => '4.7', 'initials' => 'VD'],
                        ['name' => 'Sanjay Patel', 'status' => 'Completed', 'location' => 'Dwarka', 'rating' => '4.9', 'initials' => 'SP'],
                        ];
                        @endphp
                        @foreach($technicians as $tech)
                        <div class="flex justify-between items-center p-2.5 rounded-xl glass-3d-pill">
                            <div class="flex items-center gap-3">
                                <div class="w-7 h-7 rounded-lg bg-purple-600/60 border border-purple-400/40 flex items-center justify-center text-[10px] font-bold text-purple-100 shadow-md">
                                    {{ $tech['initials'] }}
                                </div>
                                <div>
                                    <p class="font-bold text-xs text-slate-100">{{ $tech['name'] }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $tech['location'] }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-0.5 rounded-md bg-purple-500/20 text-purple-200 border border-purple-400/30 text-[9px] font-semibold">
                                    {{ $tech['status'] }}
                                </span>
                                <p class="text-[10px] text-amber-300 font-bold mt-0.5">★ {{ $tech['rating'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Scripts for Icons and Dashboard Charts -->
    <script>
        // Render Lucide Icons
        lucide.createIcons();

        // Helper function for rendering sparkline charts
        function createSparkline(canvasId, dataPoints, strokeColor) {
            const ctx = document.getElementById(canvasId).getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: dataPoints.map((_, i) => i),
                    datasets: [{
                        data: dataPoints,
                        borderColor: strokeColor,
                        borderWidth: 2,
                        pointRadius: 0,
                        tension: 0.4,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: false
                        }
                    },
                    scales: {
                        x: {
                            display: false
                        },
                        y: {
                            display: false
                        }
                    }
                }
            });
        }

        // Initialize Sparklines
        createSparkline('revenueSparkline', [10, 15, 12, 22, 28, 35], '#10b981');
        createSparkline('jobsSparkline', [50, 70, 65, 90, 110, 124], '#6366f1');
        createSparkline('completedSparkline', [40, 60, 55, 80, 100, 111], '#3b82f6');
        createSparkline('pendingSparkline', [30, 25, 20, 18, 15, 13], '#f59e0b');
        createSparkline('cancelledSparkline', [8, 6, 5, 4, 3, 2], '#ef4444');

        // Initialize Job Status Donut Chart
        const statusCtx = document.getElementById('statusPieChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'In Progress', 'Pending', 'Cancelled'],
                datasets: [{
                    data: [1112, 89, 134, 23],
                    backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#ef4444'],
                    borderWidth: 0,
                    spacing: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true
                    }
                }
            }
        });

        // Initialize Revenue Trend Area Chart
        const revCtx = document.getElementById('revenueTrendChart').getContext('2d');
        const revGradient = revCtx.createLinearGradient(0, 0, 0, 200);
        revGradient.addColorStop(0, 'rgba(168, 85, 247, 0.7)');
        revGradient.addColorStop(1, 'rgba(168, 85, 247, 0)');

        new Chart(revCtx, {
            type: 'line',
            data: {
                labels: ['1 Feb', '8 Feb', '15 Feb', '22 Feb', '28 Feb'],
                datasets: [{
                    label: 'Revenue',
                    data: [1200000, 2100000, 1800000, 3400000, 4268750],
                    borderColor: '#a855f7',
                    borderWidth: 3,
                    backgroundColor: revGradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: true,
                            color: 'rgba(51, 65, 85, 0.3)'
                        },
                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 10
                            }
                        }
                    },
                    y: {
                        grid: {
                            display: true,
                            color: 'rgba(51, 65, 85, 0.3)'
                        },
                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 10
                            },
                            callback: function(value) {
                                return '₹' + (value / 100000) + 'L';
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>