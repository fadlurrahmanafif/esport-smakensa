<?php
$siteConfig = config('site');

// Cek halaman aktif
$currentPath = request()->path();
$isActive = function ($href) use ($currentPath) {
    return $href === '/' ? $currentPath === '' : str_starts_with($currentPath, ltrim($href, '/'));
};
?>

<header
    class="sticky top-0 z-50 w-full border-b border-border/50 bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60">
    <div class="container flex h-16 items-center justify-between">
        <!-- Logo -->
        <a href="/" class="flex items-center gap-3 group">
            <div class="relative">
                <i data-lucide="shield" class="h-10 w-10 text-primary transition-all group-hover:text-esport-gold"></i>
                <div class="absolute inset-0 bg-primary/20 blur-xl opacity-0 group-hover:opacity-100 transition-opacity">
                </div>
            </div>
            <div class="flex flex-col">
                <span class="font-heading text-lg font-bold uppercase tracking-wider text-foreground">
                    {{ $siteConfig['name'] }}
                </span>
                <span class="text-xs text-muted-foreground hidden sm:block">
                    {{ $siteConfig['tagline'] }}
                </span>
            </div>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center gap-1">
            @foreach (array_slice($siteConfig['navigation'], 0, 7) as $item)
                <a href="{{ $item['href'] }}"
                    class="px-4 py-2 text-sm font-medium uppercase tracking-wide transition-colors {{ $isActive($item['href']) ? 'text-primary' : 'text-muted-foreground hover:text-foreground' }}">
                    {{ $item['name'] }}
                </a>
            @endforeach

            <!-- Menu Dashboard untuk user yang sudah login -->
            @auth
                @if(auth()->user()->role === 'anggota')
                    <a href="{{ route('dashboard.anggota') }}"
                        class="px-4 py-2 text-sm font-medium uppercase tracking-wide transition-colors {{ $isActive('anggota/dashboard') ? 'text-primary' : 'text-muted-foreground hover:text-foreground' }}">
                        Dashboard
                    </a>
                @endif
            @endauth
        </nav>

        <!-- Auth Buttons - Desktop -->
        <div class="hidden lg:block">
            @auth
                <!-- User Dropdown -->
                <div class="relative group">
                    <button class="inline-flex items-center gap-2 px-4 py-2 rounded-md hover:bg-muted transition-colors">
                        <div class="h-8 w-8 rounded-full bg-primary/10 flex items-center justify-center">
                            <i data-lucide="user" class="h-4 w-4 text-primary"></i>
                        </div>
                        <span class="text-sm font-medium">{{ auth()->user()->name }}</span>
                        <i data-lucide="chevron-down" class="h-4 w-4"></i>
                    </button>

                    <div
                        class="absolute right-0 top-full mt-2 w-48 bg-background border border-border rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="p-2">
                            <div class="px-3 py-2 border-b border-border">
                                <p class="text-xs text-muted-foreground">Role: {{ auth()->user()->role }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}"
                                class="flex items-center gap-2 px-3 py-2 text-sm hover:bg-muted rounded-md transition-colors">
                                <i data-lucide="user" class="h-4 w-4"></i>
                                Profile
                            </a>
                            @if(auth()->user()->role === 'anggota')
                                <a href="{{ route('dashboard.anggota') }}"
                                    class="flex items-center gap-2 px-3 py-2 text-sm hover:bg-muted rounded-md transition-colors">
                                    <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                                    Dashboard
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit"
                                    class="flex items-center gap-2 w-full px-3 py-2 text-sm hover:bg-muted rounded-md transition-colors text-left">
                                    <i data-lucide="log-out" class="h-4 w-4"></i>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                    class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-primary bg-transparent text-primary hover:bg-primary hover:text-primary-foreground h-10 px-4 py-2 font-heading uppercase tracking-wide">
                    Login
                </a>
            @endauth
        </div>

        <!-- Mobile Menu Button -->
        <button class="lg:hidden p-2" onclick="toggleMobileMenu()" aria-label="Toggle menu">
            <i data-lucide="menu" class="h-6 w-6 text-foreground"></i>
        </button>
    </div>

    <!-- Mobile Navigation -->
    <nav id="mobile-menu" class="lg:hidden border-t border-border bg-background animate-fade-in" style="display: none;">
        <div class="container py-4 flex flex-col gap-2">
            @foreach (array_slice($siteConfig['navigation'], 0, 7) as $item)
                <a href="{{ $item['href'] }}" onclick="toggleMobileMenu()"
                    class="px-4 py-3 text-sm font-medium uppercase tracking-wide transition-colors rounded-md {{ $isActive($item['href']) ? 'text-primary bg-primary/10' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                    {{ $item['name'] }}
                </a>
            @endforeach

            @auth
                <!-- Menu untuk user yang sudah login -->
                @if(auth()->user()->role === 'anggota')
                    <a href="{{ route('dashboard.anggota') }}" onclick="toggleMobileMenu()"
                        class="px-4 py-3 text-sm font-medium uppercase tracking-wide transition-colors rounded-md {{ $isActive('anggota/dashboard') ? 'text-primary bg-primary/10' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                        Dashboard
                    </a>
                @endif

                <div class="px-4 py-3 border-t border-border mt-2">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="h-8 w-8 rounded-full bg-primary/10 flex items-center justify-center">
                            <i data-lucide="user" class="h-4 w-4 text-primary"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-muted-foreground">{{ auth()->user()->role }}</p>
                        </div>
                    </div>

                    <a href="{{ route('profile.edit') }}" onclick="toggleMobileMenu()"
                        class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-muted rounded-md transition-colors">
                        <i data-lucide="user" class="h-4 w-4"></i>
                        Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" onclick="toggleMobileMenu()"
                            class="flex items-center gap-2 w-full px-4 py-2 text-sm hover:bg-muted rounded-md transition-colors text-left">
                            <i data-lucide="log-out" class="h-4 w-4"></i>
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" onclick="toggleMobileMenu()"
                    class="mt-2 inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-primary bg-transparent text-primary hover:bg-primary hover:text-primary-foreground h-10 px-4 py-2 font-heading uppercase tracking-wide">
                    Login
                </a>
            @endauth
        </div>
    </nav>
</header>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        if (menu.style.display === 'none' || menu.style.display === '') {
            menu.style.display = 'block';
        } else {
            menu.style.display = 'none';
        }
    }
</script>
