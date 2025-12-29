<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnggotaController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // Simulasi data untuk dashboard
        $data = [
            'user' => $user,
            'upcomingEvents' => [
                [
                    'title' => 'Turnamen Esport Regional',
                    'date' => '2024-01-15',
                    'location' => 'Online',
                    'description' => 'Turnamen antar tim regional'
                ],
                [
                    'title' => 'Latihan Rutin',
                    'date' => '2024-01-12',
                    'location' => 'Basecamp',
                    'description' => 'Latihan tim mingguan'
                ]
            ],
            'recentAchievements' => [
                [
                    'title' => 'Juara 2 Tournament',
                    'game' => 'Mobile Legends',
                    'date' => '2023-12-20'
                ],
                [
                    'title' => 'MVP Player',
                    'game' => 'Valorant',
                    'date' => '2023-12-15'
                ]
            ],
            'teamStats' => [
                'totalMatches' => 45,
                'winRate' => '68%',
                'totalAchievements' => 12
            ]
        ];

        return view('dashboard.anggota.dashboard', $data);
    }

    public function profile()
    {
        $user = Auth::user();
        return view('dashboard.anggota.profile', compact('user'));
    }

    public function roster()
    {
        // Data roster tim
        $roster = [
            [
                'name' => 'Rifki',
                'game_role' => 'Captain / Roamer',
                'main_hero' => 'Tigreal, Khufra',
                'join_date' => '2023-01-15'
            ],
            [
                'name' => 'Ahmad',
                'game_role' => 'Gold Lane',
                'main_hero' => 'Claude, Brody',
                'join_date' => '2023-02-10'
            ],
            [
                'name' => 'Budi',
                'game_role' => 'Mid Lane',
                'main_hero' => 'Yve, Lylia',
                'join_date' => '2023-01-20'
            ],
            [
                'name' => 'Siti',
                'game_role' => 'Exp Lane',
                'main_hero' => 'Paquito, Yu Zhong',
                'join_date' => '2023-03-05'
            ],
            [
                'name' => 'agus',
                'game_role' => 'Jungler',
                'main_hero' => 'Ling, Fanny',
                'join_date' => '2023-01-25'
            ]
        ];

        return view('dashboard.anggota.roster', compact('roster'));
    }

    public function events()
    {
        // Data events
        $events = [
            [
                'title' => 'Turnamen Esport Nasional',
                'date' => '2024-02-15',
                'time' => '14:00 WIB',
                'location' => 'Online',
                'type' => 'Tournament',
                'status' => 'upcoming'
            ],
            [
                'title' => 'Latihan Strategi',
                'date' => '2024-01-20',
                'time' => '19:00 WIB',
                'location' => 'Basecamp',
                'type' => 'Practice',
                'status' => 'upcoming'
            ],
            [
                'title' => 'Scrimmage Match',
                'date' => '2024-01-18',
                'time' => '20:00 WIB',
                'location' => 'Online',
                'type' => 'Scrim',
                'status' => 'upcoming'
            ]
        ];

        return view('dashboard.anggota.events', compact('events'));
    }

    public function announcements()
    {
        // Data announcements
        $announcements = [
            [
                'title' => 'Perubahan Jadwal Latihan',
                'content' => 'Jadwal latihan hari Jumat dipindahkan ke jam 19:00 WIB',
                'date' => '2024-01-10',
                'priority' => 'high'
            ],
            [
                'title' => 'Persiapan Tournament',
                'content' => 'Segera persiapkan diri untuk tournament nasional bulan depan',
                'date' => '2024-01-08',
                'priority' => 'medium'
            ],
            [
                'title' => 'Pengumuman Tim Baru',
                'content' => 'Selamat datang kepada anggota baru yang bergabung dengan tim',
                'date' => '2024-01-05',
                'priority' => 'low'
            ]
        ];

        return view('dashboard.anggota.announcements', compact('announcements'));
    }

    public function achievements()
    {
        // Data achievements
        $achievements = [
            [
                'title' => 'Juara 1 Tournament Regional',
                'game' => 'Mobile Legends',
                'date' => '2023-12-30',
                'description' => 'Memenangkan tournament regional dengan skor 3-1'
            ],
            [
                'title' => 'Best Player Award',
                'game' => 'Valorant',
                'date' => '2023-12-15',
                'description' => 'Mendapatkan penghargaan sebagai player terbaik'
            ],
            [
                'title' => 'Top 4 National Championship',
                'game' => 'Mobile Legends',
                'date' => '2023-11-20',
                'description' => 'Berhasil mencapai semi-final kejuaraan nasional'
            ]
        ];

        return view('dashboard.anggota.achievements', compact('achievements'));
    }
}
