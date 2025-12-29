<!DOCTYPE html>
<html lang="id">

<head>
    @include('includes.head')
    @stack('styles')
</head>

<body class="min-h-screen bg-background">
    <!-- Sidebar untuk Desktop -->
    <div class="hidden lg:flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 border-r border-border bg-card/50">
            <div class="p-6 border-b border-border">
                <a href="{{ route('dashboard.anggota') }}" class="flex items-center gap-3 group">
                    <div class="relative">
                        <i data-lucide="shield" class="h-8 w-8 text-primary"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading font-bold uppercase tracking-wider text-foreground">
                            {{ auth()->user()->name }}
                        </span>
                        <span class="text-xs text-muted-foreground">
                            Dashboard Anggota
                        </span>
                    </div>
                </a>
            </div>

            <nav class="p-4 space-y-1">
                <a href="{{ route('dashboard.anggota') }}"
                    class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard.anggota') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                    <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                    Dashboard
                </a>

                <a href="{{ route('dashboard.profile') }}"
                    class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard.profile') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                    <i data-lucide="user" class="h-4 w-4"></i>
                    Profil Saya
                </a>

                <a href="{{ route('dashboard.roster') }}"
                    class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard.roster') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                    <i data-lucide="users" class="h-4 w-4"></i>
                    Roster Tim
                </a>

                <a href="{{ route('dashboard.events') }}"
                    class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard.events') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                    <i data-lucide="calendar" class="h-4 w-4"></i>
                    Jadwal Event
                </a>

                <a href="{{ route('dashboard.announcements') }}"
                    class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard.announcements') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                    <i data-lucide="megaphone" class="h-4 w-4"></i>
                    Pengumuman
                </a>

                <a href="{{ route('dashboard.achievements') }}"
                    class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard.achievements') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                    <i data-lucide="trophy" class="h-4 w-4"></i>
                    Prestasi
                </a>

                <div class="pt-4 mt-4 border-t border-border">
                    <a href="{{ route('home') }}"
                        class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors text-muted-foreground hover:text-foreground hover:bg-muted">
                        <i data-lucide="home" class="h-4 w-4"></i>
                        Kembali ke Home
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-3 w-full px-3 py-2 text-sm font-medium rounded-md transition-colors text-muted-foreground hover:text-foreground hover:bg-muted">
                            <i data-lucide="log-out" class="h-4 w-4"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1">
            <header class="sticky top-0 z-40 border-b border-border bg-background/95 backdrop-blur">
                <div class="flex h-16 items-center justify-between px-6">
                    <div class="flex items-center gap-4">
                        <h1 class="text-xl font-heading font-bold uppercase tracking-wider">@yield('title', 'Dashboard')
                        </h1>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="text-sm text-muted-foreground">
                            {{ now()->format('d F Y') }}
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Layout -->
    <div class="lg:hidden">
        <!-- Mobile Header -->
        <header class="sticky top-0 z-50 border-b border-border bg-background/95 backdrop-blur">
            <div class="flex h-16 items-center justify-between px-4">
                <button onclick="toggleMobileSidebar()" class="p-2">
                    <i data-lucide="menu" class="h-6 w-6"></i>
                </button>

                <h1 class="text-lg font-heading font-bold uppercase tracking-wider">@yield('title', 'Dashboard')</h1>

                <div class="flex items-center gap-2">
                    <div class="text-xs text-muted-foreground">
                        {{ now()->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Mobile Sidebar -->
        <div id="mobile-sidebar" class="fixed inset-0 z-50 bg-background/95 backdrop-blur hidden"
            onclick="toggleMobileSidebar()">
            <div class="absolute left-0 top-0 h-full w-64 bg-card border-r border-border"
                onclick="event.stopPropagation()">
                <div class="p-6 border-b border-border">
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <i data-lucide="shield" class="h-8 w-8 text-primary"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-heading font-bold uppercase tracking-wider text-foreground">
                                {{ auth()->user()->name }}
                            </span>
                            <span class="text-xs text-muted-foreground">
                                Dashboard Anggota
                            </span>
                        </div>
                    </div>
                </div>

                <nav class="p-4 space-y-1">
                    <a href="{{ route('dashboard.anggota') }}" onclick="toggleMobileSidebar()"
                        class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard.anggota') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                        Dashboard
                    </a>

                    <a href="{{ route('dashboard.profile') }}" onclick="toggleMobileSidebar()"
                        class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard.profile') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                        <i data-lucide="user" class="h-4 w-4"></i>
                        Profil Saya
                    </a>

                    <a href="{{ route('dashboard.roster') }}" onclick="toggleMobileSidebar()"
                        class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard.roster') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                        <i data-lucide="users" class="h-4 w-4"></i>
                        Roster Tim
                    </a>

                    <a href="{{ route('dashboard.events') }}" onclick="toggleMobileSidebar()"
                        class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard.events') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                        <i data-lucide="calendar" class="h-4 w-4"></i>
                        Jadwal Event
                    </a>

                    <a href="{{ route('dashboard.announcements') }}" onclick="toggleMobileSidebar()"
                        class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard.announcements') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                        <i data-lucide="megaphone" class="h-4 w-4"></i>
                        Pengumuman
                    </a>

                    <a href="{{ route('dashboard.achievements') }}" onclick="toggleMobileSidebar()"
                        class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard.achievements') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                        <i data-lucide="trophy" class="h-4 w-4"></i>
                        Prestasi
                    </a>

                    <div class="pt-4 mt-4 border-t border-border">
                        <a href="{{ route('home') }}" onclick="toggleMobileSidebar()"
                            class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors text-muted-foreground hover:text-foreground hover:bg-muted">
                            <i data-lucide="home" class="h-4 w-4"></i>
                            Kembali ke Home
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" onclick="toggleMobileSidebar()"
                                class="flex items-center gap-3 w-full px-3 py-2 text-sm font-medium rounded-md transition-colors text-muted-foreground hover:text-foreground hover:bg-muted">
                                <i data-lucide="log-out" class="h-4 w-4"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <main class="p-4">
            @yield('content')
        </main>
    </div>

    @include('includes.scripts')

    <script>
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('mobile-sidebar');
            sidebar.classList.toggle('hidden');
        }
    </script>

    @stack('scripts')
</body>

</html>
