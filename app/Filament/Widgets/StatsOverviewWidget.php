<?php

namespace App\Filament\Widgets;

use App\Models\Achievement;
use App\Models\Post;
use App\Models\PpdbRegistration;
use App\Models\Teacher;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalPpdb = PpdbRegistration::count();
        $pendingPpdb = PpdbRegistration::where('status', 'pending')->count();
        $acceptedPpdb = PpdbRegistration::where('status', 'accepted')->count();

        $totalPosts = Post::published()->count();
        $totalTeachers = Teacher::where('is_active', true)->count();
        $totalAchievements = Achievement::count();

        return [
            Stat::make('Pendaftar PPDB', $totalPpdb . ' Siswa')
                ->description($pendingPpdb . ' butuh verifikasi berkas')
                ->descriptionIcon('heroicon-m-clock')
                ->chart([3, 7, 12, 18, 25, $totalPpdb])
                ->color($pendingPpdb > 0 ? 'warning' : 'success'),

            Stat::make('Siswa Diterima', $acceptedPpdb . ' Siswa')
                ->description('Status lolos seleksi')
                ->descriptionIcon('heroicon-m-check-badge')
                ->chart([1, 4, 8, 15, $acceptedPpdb])
                ->color('success'),

            Stat::make('Warta & Berita Tayang', $totalPosts . ' Konten')
                ->description('Publikasi madrasah aktif')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('info'),

            Stat::make('Dewan Guru & GTK', $totalTeachers . ' Orang')
                ->description('Tenaga pendidik & staf')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),
        ];
    }
}
