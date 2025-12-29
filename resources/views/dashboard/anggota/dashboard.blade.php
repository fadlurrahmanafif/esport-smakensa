@extends('layouts.dashboard-anggota')

@section('title', 'Dashboard Anggota')

@section('content')
<div class="space-y-6">
    <!-- Welcome Card -->
    <div class="bg-gradient-to-r from-primary/10 to-primary/5 border border-primary/20 rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-heading font-bold uppercase tracking-wider mb-2">Selamat Datang, {{ $user->name }}!</h2>
                <p class="text-muted-foreground">Selamat datang di dashboard anggota tim esport. Pantau aktivitas terbaru di sini.</p>
            </div>
            <div class="hidden md:block">
                <i data-lucide="shield" class="h-16 w-16 text-primary/30"></i>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-card border border-border rounded-lg p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Total Pertandingan</p>
                    <p class="text-2xl font-bold mt-1">{{ $teamStats['totalMatches'] }}</p>
                </div>
                <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center">
                    <i data-lucide="gamepad-2" class="h-5 w-5 text-primary"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-card border border-border rounded-lg p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Win Rate</p>
                    <p class="text-2xl font-bold mt-1">{{ $teamStats['winRate'] }}</p>
                </div>
                <div class="h-10 w-10 rounded-full bg-green-500/10 flex items-center justify-center">
                    <i data-lucide="trending-up" class="h-5 w-5 text-green-500"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-card border border-border rounded-lg p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Total Prestasi</p>
                    <p class="text-2xl font-bold mt-1">{{ $teamStats['totalAchievements'] }}</p>
                </div>
                <div class="h-10 w-10 rounded-full bg-amber-500/10 flex items-center justify-center">
                    <i data-lucide="trophy" class="h-5 w-5 text-amber-500"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="bg-card border border-border rounded-xl overflow-hidden">
        <div class="border-b border-border p-6">
            <h3 class="text-lg font-heading font-bold uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="calendar" class="h-5 w-5 text-primary"></i>
                Event Mendatang
            </h3>
        </div>
        <div class="p-6 space-y-4">
            @foreach($upcomingEvents as $event)
            <div class="flex items-center justify-between p-4 bg-background rounded-lg border border-border">
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 rounded-lg bg-primary/10 flex items-center justify-center">
                        <i data-lucide="calendar-days" class="h-6 w-6 text-primary"></i>
                    </div>
                    <div>
                        <h4 class="font-medium">{{ $event['title'] }}</h4>
                        <p class="text-sm text-muted-foreground">{{ $event['date'] }} • {{ $event['location'] }}</p>
                    </div>
                </div>
                <span class="px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Mendatang</span>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Achievements -->
    <div class="bg-card border border-border rounded-xl overflow-hidden">
        <div class="border-b border-border p-6">
            <h3 class="text-lg font-heading font-bold uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="trophy" class="h-5 w-5 text-amber-500"></i>
                Prestasi Terbaru
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($recentAchievements as $achievement)
                <div class="p-4 bg-gradient-to-r from-amber-500/5 to-amber-500/10 rounded-lg border border-amber-500/20">
                    <div class="flex items-start justify-between">
                        <div>
                            <h4 class="font-medium">{{ $achievement['title'] }}</h4>
                            <p class="text-sm text-muted-foreground mt-1">{{ $achievement['game'] }}</p>
                        </div>
                        <div class="h-10 w-10 rounded-full bg-amber-500/10 flex items-center justify-center">
                            <i data-lucide="award" class="h-5 w-5 text-amber-500"></i>
                        </div>
                    </div>
                    <div class="mt-3 text-xs text-muted-foreground">{{ $achievement['date'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="bg-card border border-border rounded-xl p-6">
        <h3 class="text-lg font-heading font-bold uppercase tracking-wider mb-4">Akses Cepat</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <a href="{{ route('dashboard.roster') }}" class="p-4 bg-background border border-border rounded-lg hover:border-primary/50 transition-colors">
                <div class="flex flex-col items-center text-center">
                    <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center mb-2">
                        <i data-lucide="users" class="h-5 w-5 text-primary"></i>
                    </div>
                    <span class="text-sm font-medium">Roster Tim</span>
                </div>
            </a>
            
            <a href="{{ route('dashboard.events') }}" class="p-4 bg-background border border-border rounded-lg hover:border-primary/50 transition-colors">
                <div class="flex flex-col items-center text-center">
                    <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center mb-2">
                        <i data-lucide="calendar" class="h-5 w-5 text-primary"></i>
                    </div>
                    <span class="text-sm font-medium">Jadwal Event</span>
                </div>
            </a>
            
            <a href="{{ route('dashboard.announcements') }}" class="p-4 bg-background border border-border rounded-lg hover:border-primary/50 transition-colors">
                <div class="flex flex-col items-center text-center">
                    <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center mb-2">
                        <i data-lucide="megaphone" class="h-5 w-5 text-primary"></i>
                    </div>
                    <span class="text-sm font-medium">Pengumuman</span>
                </div>
            </a>
            
            <a href="{{ route('dashboard.achievements') }}" class="p-4 bg-background border border-border rounded-lg hover:border-primary/50 transition-colors">
                <div class="flex flex-col items-center text-center">
                    <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center mb-2">
                        <i data-lucide="trophy" class="h-5 w-5 text-primary"></i>
                    </div>
                    <span class="text-sm font-medium">Prestasi</span>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection