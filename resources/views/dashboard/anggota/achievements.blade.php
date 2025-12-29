@extends('layouts.dashboard-anggota')

@section('title', 'Prestasi')

@section('content')
<div class="space-y-6">
    <!-- Achievements Header -->
    <div class="bg-card border border-border rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-heading font-bold uppercase tracking-wider mb-2">Prestasi Tim Esport</h1>
                <p class="text-muted-foreground">Koleksi penghargaan dan pencapaian tim dalam berbagai turnamen</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-muted-foreground">Total Prestasi</p>
                <p class="text-2xl font-bold">{{ count($achievements) }}</p>
            </div>
        </div>
    </div>

    <!-- Achievements Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($achievements as $achievement)
        <div class="bg-card border border-border rounded-xl overflow-hidden hover:border-amber-500/50 transition-colors group">
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="h-12 w-12 rounded-full bg-amber-500/10 flex items-center justify-center group-hover:bg-amber-500/20 transition-colors">
                            <i data-lucide="trophy" class="h-6 w-6 text-amber-500"></i>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold">{{ $achievement['title'] }}</h3>
                            <p class="text-sm text-primary">{{ $achievement['game'] }}</p>
                        </div>
                    </div>
                    <div class="text-amber-500">
                        <i data-lucide="star" class="h-5 w-5 fill-amber-500"></i>
                    </div>
                </div>
                
                <p class="text-muted-foreground mb-4 text-sm">{{ $achievement['description'] }}</p>
                
                <div class="flex items-center justify-between pt-4 border-t border-border">
                    <div class="flex items-center gap-2 text-sm text-muted-foreground">
                        <i data-lucide="calendar" class="h-4 w-4"></i>
                        <span>{{ \Carbon\Carbon::parse($achievement['date'])->format('d M Y') }}</span>
                    </div>
                    <span class="px-3 py-1 bg-amber-500/10 text-amber-500 text-xs rounded-full">Prestasi</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Achievement Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-gradient-to-r from-amber-500/10 to-amber-500/5 border border-amber-500/20 rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Juara 1</p>
                    <p class="text-2xl font-bold mt-1">5</p>
                </div>
                <div class="h-10 w-10 rounded-full bg-amber-500/20 flex items-center justify-center">
                    <i data-lucide="trophy" class="h-5 w-5 text-amber-500"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-blue-500/10 to-blue-500/5 border border-blue-500/20 rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Juara 2</p>
                    <p class="text-2xl font-bold mt-1">3</p>
                </div>
                <div class="h-10 w-10 rounded-full bg-blue-500/20 flex items-center justify-center">
                    <i data-lucide="medal" class="h-5 w-5 text-blue-500"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-green-500/10 to-green-500/5 border border-green-500/20 rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Juara 3</p>
                    <p class="text-2xl font-bold mt-1">4</p>
                </div>
                <div class="h-10 w-10 rounded-full bg-green-500/20 flex items-center justify-center">
                    <i data-lucide="award" class="h-5 w-5 text-green-500"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-purple-500/10 to-purple-500/5 border border-purple-500/20 rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-muted-foreground">Total Turnamen</p>
                    <p class="text-2xl font-bold mt-1">12</p>
                </div>
                <div class="h-10 w-10 rounded-full bg-purple-500/20 flex items-center justify-center">
                    <i data-lucide="gamepad-2" class="h-5 w-5 text-purple-500"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Tournaments -->
    <div class="bg-card border border-border rounded-xl overflow-hidden">
        <div class="border-b border-border p-6">
            <h3 class="text-lg font-heading font-bold uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="calendar-days" class="h-5 w-5 text-primary"></i>
                Turnamen Terbaru
            </h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-border">
                            <th class="text-left py-3 px-4 text-sm font-medium text-muted-foreground">Turnamen</th>
                            <th class="text-left py-3 px-4 text-sm font-medium text-muted-foreground">Game</th>
                            <th class="text-left py-3 px-4 text-sm font-medium text-muted-foreground">Tanggal</th>
                            <th class="text-left py-3 px-4 text-sm font-medium text-muted-foreground">Posisi</th>
                            <th class="text-left py-3 px-4 text-sm font-medium text-muted-foreground">Hadiah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-border hover:bg-muted/50 transition-colors">
                            <td class="py-3 px-4">Regional Championship</td>
                            <td class="py-3 px-4">
                                <span class="px-3 py-1 bg-primary/10 text-primary text-xs rounded-full">Mobile Legends</span>
                            </td>
                            <td class="py-3 px-4">Des 2023</td>
                            <td class="py-3 px-4">
                                <span class="px-3 py-1 bg-amber-500/10 text-amber-500 text-xs rounded-full">Juara 1</span>
                            </td>
                            <td class="py-3 px-4 font-medium">Rp 25.000.000</td>
                        </tr>
                        <tr class="border-b border-border hover:bg-muted/50 transition-colors">
                            <td class="py-3 px-4">National Cup</td>
                            <td class="py-3 px-4">
                                <span class="px-3 py-1 bg-green-500/10 text-green-500 text-xs rounded-full">Valorant</span>
                            </td>
                            <td class="py-3 px-4">Nov 2023</td>
                            <td class="py-3 px-4">
                                <span class="px-3 py-1 bg-blue-500/10 text-blue-500 text-xs rounded-full">Juara 2</span>
                            </td>
                            <td class="py-3 px-4 font-medium">Rp 15.000.000</td>
                        </tr>
                        <tr class="border-b border-border hover:bg-muted/50 transition-colors">
                            <td class="py-3 px-4">University League</td>
                            <td class="py-3 px-4">
                                <span class="px-3 py-1 bg-primary/10 text-primary text-xs rounded-full">Mobile Legends</span>
                            </td>
                            <td class="py-3 px-4">Okt 2023</td>
                            <td class="py-3 px-4">
                                <span class="px-3 py-1 bg-green-500/10 text-green-500 text-xs rounded-full">Juara 3</span>
                            </td>
                            <td class="py-3 px-4 font-medium">Rp 10.000.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Achievement Timeline -->
    <div class="bg-card border border-border rounded-xl overflow-hidden">
        <div class="border-b border-border p-6">
            <h3 class="text-lg font-heading font-bold uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="timeline" class="h-5 w-5 text-primary"></i>
                Timeline Prestasi
            </h3>
        </div>
        <div class="p-6">
            <div class="relative">
                <!-- Timeline -->
                <div class="space-y-6">
                    @foreach($achievements as $achievement)
                    <div class="flex items-start">
                        <div class="flex flex-col items-center mr-4">
                            <div class="h-3 w-3 rounded-full bg-amber-500 mt-1"></div>
                            <div class="h-full w-0.5 bg-border mt-2"></div>
                        </div>
                        <div class="flex-1 pb-6">
                            <div class="bg-background border border-border rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-medium">{{ $achievement['title'] }}</h4>
                                    <span class="text-sm text-muted-foreground">{{ $achievement['date'] }}</span>
                                </div>
                                <p class="text-sm text-muted-foreground">{{ $achievement['game'] }}</p>
                                <p class="text-sm mt-2">{{ $achievement['description'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection