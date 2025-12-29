<!DOCTYPE html>
<html lang="id">
<head>
    @include('includes.head')
    <title>@yield('title', 'Login')</title>
    <style>
        .bg-gradient-custom {
            background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.1) 0%, rgba(var(--card-rgb), 0.8) 100%);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-custom flex items-center justify-center p-4">
    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-grid-pattern opacity-5 pointer-events-none"></div>
    
    <!-- Main Content -->
    <main class="relative z-10 w-full max-w-md">
        <div class="mb-8 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                <div class="relative">
                    <i data-lucide="shield" class="h-12 w-12 text-primary transition-all group-hover:text-esport-gold"></i>
                    <div class="absolute inset-0 bg-primary/20 blur-xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
                <div class="flex flex-col">
                    <span class="font-heading text-2xl font-bold uppercase tracking-wider text-foreground">
                        {{ config('site.name') }}
                    </span>
                    <span class="text-sm text-muted-foreground">
                        {{ config('site.tagline') }}
                    </span>
                </div>
            </a>
        </div>

        @yield('content')

        <!-- Back to Home -->
        <div class="mt-8 text-center">
            <a href="{{ route('home') }}" 
               class="inline-flex items-center gap-2 text-sm text-muted-foreground hover:text-foreground transition-colors">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Kembali ke halaman utama
            </a>
        </div>

        <!-- Footer -->
        <div class="mt-12 pt-8 border-t border-border/50 text-center">
            <p class="text-xs text-muted-foreground">
                © {{ date('Y') }} {{ config('site.name') }}. All rights reserved.
            </p>
        </div>
    </main>

    @include('includes.scripts')
    
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
    
    @stack('scripts')
</body>
</html>