@extends('layouts.dashboard-anggota')

@section('title', 'Jadwal Event')

@section('content')
<div class="space-y-6">
    <!-- Events Header -->
    <div class="bg-card border border-border rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-heading font-bold uppercase tracking-wider mb-2">Jadwal Event & Turnamen</h1>
                <p class="text-muted-foreground">Pantau jadwal event, latihan, dan turnamen tim esport</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-muted-foreground">Total Event Aktif</p>
                <p class="text-2xl font-bold">{{ count(array_filter($events, fn($e) => $e['status'] === 'upcoming')) }}</p>
            </div>
        </div>
    </div>

    <!-- Events Calendar -->
    <div class="bg-card border border-border rounded-xl overflow-hidden">
        <div class="border-b border-border p-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-heading font-bold uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="calendar" class="h-5 w-5 text-primary"></i>
                    Kalender Event
                </h3>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Semua Event</span>
                </div>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 gap-4">
                @foreach($events as $event)
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between p-4 bg-background rounded-lg border border-border hover:border-primary/50 transition-colors">
                    <div class="flex items-start gap-4">
                        <div class="h-12 w-12 rounded-lg bg-primary/10 flex items-center justify-center">
                            @if($event['type'] === 'Tournament')
                            <i data-lucide="trophy" class="h-6 w-6 text-primary"></i>
                            @elseif($event['type'] === 'Practice')
                            <i data-lucide="users" class="h-6 w-6 text-primary"></i>
                            @else
                            <i data-lucide="swords" class="h-6 w-6 text-primary"></i>
                            @endif
                        </div>
                        <div>
                            <h4 class="font-medium">{{ $event['title'] }}</h4>
                            <div class="flex items-center gap-3 mt-1">
                                <div class="flex items-center gap-1 text-sm text-muted-foreground">
                                    <i data-lucide="calendar" class="h-4 w-4"></i>
                                    {{ \Carbon\Carbon::parse($event['date'])->format('d M Y') }}
                                </div>
                                <div class="flex items-center gap-1 text-sm text-muted-foreground">
                                    <i data-lucide="clock" class="h-4 w-4"></i>
                                    {{ $event['time'] }}
                                </div>
                                <div class="flex items-center gap-1 text-sm text-muted-foreground">
                                    <i data-lucide="map-pin" class="h-4 w-4"></i>
                                    {{ $event['location'] }}
                                </div>
                            </div>
                            <span class="inline-block mt-2 px-3 py-1 bg-muted text-muted-foreground text-xs rounded-full">
                                {{ $event['type'] }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-4 md:mt-0 flex items-center gap-3">
                        @if($event['status'] === 'upcoming')
                        <span class="px-3 py-1 bg-green-500/10 text-green-500 text-sm rounded-full">Mendatang</span>
                        @endif
                        <button class="px-4 py-2 bg-primary text-primary-foreground text-sm font-medium rounded-lg hover:bg-primary/90 transition-colors">
                            Detail
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Event Types -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-card border border-border rounded-xl p-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="h-12 w-12 rounded-full bg-blue-500/10 flex items-center justify-center">
                    <i data-lucide="trophy" class="h-6 w-6 text-blue-500"></i>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-lg">Turnamen</h3>
                    <p class="text-sm text-muted-foreground">Kompetisi resmi</p>
                </div>
            </div>
            <p class="text-muted-foreground mb-4">Turnamen esport regional dan nasional yang diikuti oleh tim.</p>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-sm">Total</span>
                    <span class="font-medium">3 Turnamen</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm">Mendatang</span>
                    <span class="font-medium text-green-500">1 Turnamen</span>
                </div>
            </div>
        </div>

        <div class="bg-card border border-border rounded-xl p-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="h-12 w-12 rounded-full bg-green-500/10 flex items-center justify-center">
                    <i data-lucide="users" class="h-6 w-6 text-green-500"></i>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-lg">Latihan</h3>
                    <p class="text-sm text-muted-foreground">Sesi latihan tim</p>
                </div>
            </div>
            <p class="text-muted-foreground mb-4">Sesi latihan rutin untuk meningkatkan skill dan strategi tim.</p>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-sm">Per Minggu</span>
                    <span class="font-medium">3 Sesi</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm">Lokasi</span>
                    <span class="font-medium">Basecamp/Online</span>
                </div>
            </div>
        </div>

        <div class="bg-card border border-border rounded-xl p-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="h-12 w-12 rounded-full bg-amber-500/10 flex items-center justify-center">
                    <i data-lucide="swords" class="h-6 w-6 text-amber-500"></i>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-lg">Scrimmage</h3>
                    <p class="text-sm text-muted-foreground">Pertandingan latihan</p>
                </div>
            </div>
            <p class="text-muted-foreground mb-4">Pertandingan latihan melawan tim lain untuk menguji strategi.</p>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-sm">Total</span>
                    <span class="font-medium">2 Scrim/minggu</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm">Format</span>
                    <span class="font-medium">Best of 3</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Important Events -->
    <div class="bg-gradient-to-r from-primary/10 to-primary/5 border border-primary/20 rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-heading font-bold uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="star" class="h-5 w-5 text-primary"></i>
                Event Penting Mendatang
            </h3>
            <span class="px-3 py-1 bg-primary/20 text-primary text-sm rounded-full">Prioritas Tinggi</span>
        </div>
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-background/50 rounded-lg border border-primary/20">
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 rounded-lg bg-primary/20 flex items-center justify-center">
                        <i data-lucide="trophy" class="h-6 w-6 text-primary"></i>
                    </div>
                    <div>
                        <h4 class="font-medium">National Esport Championship 2024</h4>
                        <p class="text-sm text-muted-foreground">15 Februari 2024 • Online</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm text-muted-foreground">Prize Pool</p>
                    <p class="font-medium">Rp 50.000.000</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
