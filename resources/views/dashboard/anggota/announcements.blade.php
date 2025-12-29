@extends('layouts.dashboard-anggota')

@section('title', 'Pengumuman')

@section('content')
<div class="space-y-6">
    <!-- Announcements Header -->
    <div class="bg-card border border-border rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-heading font-bold uppercase tracking-wider mb-2">Pengumuman & Berita</h1>
                <p class="text-muted-foreground">Informasi terbaru dari manajemen tim esport</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-muted-foreground">Total Pengumuman</p>
                <p class="text-2xl font-bold">{{ count($announcements) }}</p>
            </div>
        </div>
    </div>

    <!-- Announcements List -->
    <div class="space-y-4">
        @foreach($announcements as $announcement)
        <div class="bg-card border border-border rounded-xl overflow-hidden hover:border-primary/50 transition-colors">
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            @if($announcement['priority'] === 'high')
                            <span class="px-3 py-1 bg-red-500/10 text-red-500 text-xs rounded-full">Penting</span>
                            @elseif($announcement['priority'] === 'medium')
                            <span class="px-3 py-1 bg-amber-500/10 text-amber-500 text-xs rounded-full">Sedang</span>
                            @else
                            <span class="px-3 py-1 bg-blue-500/10 text-blue-500 text-xs rounded-full">Biasa</span>
                            @endif
                            <span class="text-sm text-muted-foreground">{{ \Carbon\Carbon::parse($announcement['date'])->format('d M Y') }}</span>
                        </div>
                        <h3 class="text-lg font-heading font-bold">{{ $announcement['title'] }}</h3>
                    </div>
                    <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center">
                        <i data-lucide="megaphone" class="h-5 w-5 text-primary"></i>
                    </div>
                </div>
                
                <p class="text-muted-foreground mb-4">{{ $announcement['content'] }}</p>
                
                <div class="flex items-center justify-between pt-4 border-t border-border">
                    <div class="flex items-center gap-2 text-sm text-muted-foreground">
                        <i data-lucide="user" class="h-4 w-4"></i>
                        <span>Manajemen Tim</span>
                    </div>
                    <button class="text-sm text-primary hover:text-primary/80 transition-colors">
                        Baca Selengkapnya →
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Important Announcements -->
    <div class="bg-gradient-to-r from-red-500/10 to-red-500/5 border border-red-500/20 rounded-xl p-6">
        <div class="flex items-center gap-4 mb-4">
            <div class="h-12 w-12 rounded-full bg-red-500/20 flex items-center justify-center">
                <i data-lucide="alert-triangle" class="h-6 w-6 text-red-500"></i>
            </div>
            <div>
                <h3 class="text-lg font-heading font-bold uppercase tracking-wider">Pengumuman Penting</h3>
                <p class="text-sm text-muted-foreground">Harap dibaca dengan seksama</p>
            </div>
        </div>
        
        <div class="space-y-3">
            <div class="flex items-center gap-3 p-3 bg-red-500/5 rounded-lg">
                <i data-lucide="check-circle" class="h-5 w-5 text-red-500"></i>
                <span class="text-sm">Selalu periksa jadwal latihan sebelum datang ke basecamp</span>
            </div>
            <div class="flex items-center gap-3 p-3 bg-red-500/5 rounded-lg">
                <i data-lucide="check-circle" class="h-5 w-5 text-red-500"></i>
                <span class="text-sm">Laporkan ketidakhadiran minimal 1 hari sebelumnya</span>
            </div>
            <div class="flex items-center gap-3 p-3 bg-red-500/5 rounded-lg">
                <i data-lucide="check-circle" class="h-5 w-5 text-red-500"></i>
                <span class="text-sm">Gunakan peralatan gaming dengan hati-hati</span>
            </div>
        </div>
    </div>

    <!-- Announcement Categories -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-card border border-border rounded-xl p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center">
                    <i data-lucide="calendar" class="h-5 w-5 text-primary"></i>
                </div>
                <h4 class="font-heading font-bold">Jadwal & Event</h4>
            </div>
            <p class="text-sm text-muted-foreground mb-3">Pengumuman terkait perubahan jadwal, event, dan turnamen.</p>
            <div class="text-xs text-muted-foreground">3 pengumuman terbaru</div>
        </div>
        
        <div class="bg-card border border-border rounded-xl p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="h-10 w-10 rounded-full bg-green-500/10 flex items-center justify-center">
                    <i data-lucide="users" class="h-5 w-5 text-green-500"></i>
                </div>
                <h4 class="font-heading font-bold">Tim & Anggota</h4>
            </div>
            <p class="text-sm text-muted-foreground mb-3">Informasi tentang anggota baru, perubahan tim, dan struktur.</p>
            <div class="text-xs text-muted-foreground">2 pengumuman terbaru</div>
        </div>
        
        <div class="bg-card border border-border rounded-xl p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="h-10 w-10 rounded-full bg-amber-500/10 flex items-center justify-center">
                    <i data-lucide="award" class="h-5 w-5 text-amber-500"></i>
                </div>
                <h4 class="font-heading font-bold">Prestasi & Pencapaian</h4>
            </div>
            <p class="text-sm text-muted-foreground mb-3">Berita tentang prestasi tim dan pencapaian individu.</p>
            <div class="text-xs text-muted-foreground">4 pengumuman terbaru</div>
        </div>
    </div>

    <!-- Read Status -->
    <div class="bg-card border border-border rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-heading font-bold flex items-center gap-2">
                <i data-lucide="eye" class="h-5 w-5 text-primary"></i>
                Status Pembacaan
            </h4>
            <span class="px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">3 belum dibaca</span>
        </div>
        <div class="space-y-3">
            @foreach($announcements as $index => $announcement)
            <div class="flex items-center justify-between p-3 bg-background rounded-lg border border-border">
                <div class="flex items-center gap-3">
                    <div class="h-2 w-2 rounded-full {{ $index < 3 ? 'bg-green-500' : 'bg-muted' }}"></div>
                    <span>{{ $announcement['title'] }}</span>
                </div>
                <span class="text-sm text-muted-foreground">{{ $announcement['date'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection