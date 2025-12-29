@extends('layouts.dashboard-anggota')

@section('title', 'Roster Tim')

@section('content')
<div class="space-y-6">
    <!-- Team Overview -->
    <div class="bg-card border border-border rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-heading font-bold uppercase tracking-wider mb-2">Roster Tim Esport</h1>
                <p class="text-muted-foreground">Daftar anggota tim dan posisi mereka dalam pertandingan</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-muted-foreground">Total Anggota</p>
                <p class="text-2xl font-bold">{{ count($roster) }}</p>
            </div>
        </div>
    </div>

    <!-- Roster Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($roster as $member)
        <div class="bg-card border border-border rounded-xl overflow-hidden hover:border-primary/50 transition-colors">
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="h-12 w-12 rounded-full bg-primary/10 flex items-center justify-center">
                            <i data-lucide="user" class="h-6 w-6 text-primary"></i>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-lg">{{ $member['name'] }}</h3>
                            <p class="text-sm text-primary">{{ $member['game_role'] }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 bg-muted text-muted-foreground text-xs rounded-full">Aktif</span>
                </div>

                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-muted-foreground">Main Hero</p>
                        <p class="font-medium">{{ $member['main_hero'] }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-muted-foreground">Bergabung Sejak</p>
                        <p class="font-medium">{{ \Carbon\Carbon::parse($member['join_date'])->format('d F Y') }}</p>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-border">
                    <div class="flex items-center gap-2">
                        <i data-lucide="gamepad-2" class="h-4 w-4 text-muted-foreground"></i>
                        <span class="text-sm text-muted-foreground">Mobile Legends • Valorant</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Team Structure -->
    <div class="bg-card border border-border rounded-xl overflow-hidden">
        <div class="border-b border-border p-6">
            <h3 class="text-lg font-heading font-bold uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="network" class="h-5 w-5 text-primary"></i>
                Struktur Tim
            </h3>
        </div>
        <div class="p-6">
            <div class="relative">
                <!-- Mobile Legends Team -->
                <div class="mb-8">
                    <h4 class="font-heading font-bold text-lg mb-4 text-primary">Mobile Legends Squad</h4>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        @php
                        $mlPositions = [
                            ['role' => 'Roamer', 'player' => 'Rifki', 'icon' => 'shield'],
                            ['role' => 'Gold Lane', 'player' => 'Ahmad', 'icon' => 'dollar-sign'],
                            ['role' => 'Mid Lane', 'player' => 'Budi', 'icon' => 'target'],
                            ['role' => 'Exp Lane', 'player' => 'Siti', 'icon' => 'sword'],
                            ['role' => 'Jungler', 'player' => 'agus', 'icon' => 'zap']
                        ];
                        @endphp

                        @foreach($mlPositions as $position)
                        <div class="bg-background border border-border rounded-lg p-4 text-center">
                            <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-2">
                                <i data-lucide="{{ $position['icon'] }}" class="h-5 w-5 text-primary"></i>
                            </div>
                            <h5 class="font-medium">{{ $position['role'] }}</h5>
                            <p class="text-sm text-muted-foreground">{{ $position['player'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Valorant Team -->
                <div>
                    <h4 class="font-heading font-bold text-lg mb-4 text-green-500">Valorant Squad</h4>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                        @php
                        $valoRoles = ['Initiator', 'Duelist', 'Controller', 'Sentinel', 'Flex'];
                        @endphp

                        @foreach($valoRoles as $role)
                        <div class="bg-background border border-border rounded-lg p-4 text-center">
                            <div class="h-10 w-10 rounded-full bg-green-500/10 flex items-center justify-center mx-auto mb-2">
                                <i data-lucide="crosshair" class="h-5 w-5 text-green-500"></i>
                            </div>
                            <h5 class="font-medium">{{ $role }}</h5>
                            <p class="text-sm text-muted-foreground">Multiple Players</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
