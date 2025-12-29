@extends('layouts.dashboard-anggota')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Profile Header -->
    <div class="bg-card border border-border rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="h-20 w-20 rounded-full bg-primary/10 flex items-center justify-center">
                    <i data-lucide="user" class="h-10 w-10 text-primary"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-heading font-bold uppercase tracking-wider">{{ $user->name }}</h1>
                    <p class="text-muted-foreground">{{ $user->email }}</p>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">{{ $user->role }}</span>
                        <span class="px-3 py-1 bg-green-500/10 text-green-500 text-sm rounded-full">Aktif</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Details -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Personal Information -->
        <div class="bg-card border border-border rounded-xl overflow-hidden">
            <div class="border-b border-border p-6">
                <h3 class="text-lg font-heading font-bold uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="info" class="h-5 w-5 text-primary"></i>
                    Informasi Pribadi
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="text-sm text-muted-foreground">Nama Lengkap</label>
                    <p class="font-medium">{{ $user->name }}</p>
                </div>
                <div>
                    <label class="text-sm text-muted-foreground">Email</label>
                    <p class="font-medium">{{ $user->email }}</p>
                </div>
                <div>
                    <label class="text-sm text-muted-foreground">Role</label>
                    <p class="font-medium">{{ ucfirst($user->role) }}</p>
                </div>
                <div>
                    <label class="text-sm text-muted-foreground">Status Akun</label>
                    <p class="font-medium text-green-500">Aktif</p>
                </div>
                <div>
                    <label class="text-sm text-muted-foreground">Tanggal Bergabung</label>
                    <p class="font-medium">{{ $user->created_at->format('d F Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Game Statistics -->
        <div class="bg-card border border-border rounded-xl overflow-hidden">
            <div class="border-b border-border p-6">
                <h3 class="text-lg font-heading font-bold uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="gamepad-2" class="h-5 w-5 text-primary"></i>
                    Statistik Game
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-muted-foreground">Mobile Legends</span>
                        <span class="font-medium">Gold Rank</span>
                    </div>
                    <div class="h-2 bg-muted rounded-full overflow-hidden">
                        <div class="h-full bg-amber-500" style="width: 75%"></div>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-muted-foreground">Valorant</span>
                        <span class="font-medium">Silver Rank</span>
                    </div>
                    <div class="h-2 bg-muted rounded-full overflow-hidden">
                        <div class="h-full bg-primary" style="width: 60%"></div>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-muted-foreground">PUBG Mobile</span>
                        <span class="font-medium">Platinum Rank</span>
                    </div>
                    <div class="h-2 bg-muted rounded-full overflow-hidden">
                        <div class="h-full bg-green-500" style="width: 85%"></div>
                    </div>
                </div>

                <div class="pt-4 border-t border-border">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center p-3 bg-background rounded-lg">
                            <p class="text-2xl font-bold">45</p>
                            <p class="text-xs text-muted-foreground">Total Match</p>
                        </div>
                        <div class="text-center p-3 bg-background rounded-lg">
                            <p class="text-2xl font-bold text-green-500">68%</p>
                            <p class="text-xs text-muted-foreground">Win Rate</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Permissions -->
    {{-- <div class="bg-card border border-border rounded-xl overflow-hidden">
        <div class="border-b border-border p-6">
            <h3 class="text-lg font-heading font-bold uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="shield-check" class="h-5 w-5 text-primary"></i>
                Hak Akses (Permissions)
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-center gap-3 p-3 bg-green-500/5 border border-green-500/20 rounded-lg">
                    <i data-lucide="check-circle" class="h-5 w-5 text-green-500"></i>
                    <span>Melihat profil sendiri</span>
                </div>
                <div class="flex items-center gap-3 p-3 bg-green-500/5 border border-green-500/20 rounded-lg">
                    <i data-lucide="check-circle" class="h-5 w-5 text-green-500"></i>
                    <span>Melihat roster tim</span>
                </div>
                <div class="flex items-center gap-3 p-3 bg-green-500/5 border border-green-500/20 rounded-lg">
                    <i data-lucide="check-circle" class="h-5 w-5 text-green-500"></i>
                    <span>Melihat jadwal event</span>
                </div>
                <div class="flex items-center gap-3 p-3 bg-green-500/5 border border-green-500/20 rounded-lg">
                    <i data-lucide="check-circle" class="h-5 w-5 text-green-500"></i>
                    <span>Melihat pengumuman</span>
                </div>
                <div class="flex items-center gap-3 p-3 bg-green-500/5 border border-green-500/20 rounded-lg">
                    <i data-lucide="check-circle" class="h-5 w-5 text-green-500"></i>
                    <span>Melihat prestasi</span>
                </div>
                <div class="flex items-center gap-3 p-3 bg-red-500/5 border border-red-500/20 rounded-lg">
                    <i data-lucide="x-circle" class="h-5 w-5 text-red-500"></i>
                    <span>Mengubah data orang lain</span>
                </div>
            </div>
        </div>
    </div> --}}
</div>
@endsection
