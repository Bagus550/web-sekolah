<?php

namespace App\Filament\Widgets;

use App\Models\PpdbRegistration;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestPpdbWidget extends BaseWidget
{
    protected static ?string $heading = 'Pendaftar PPDB Terbaru (Real-time)';
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                PpdbRegistration::query()->latest()->limit(6)
            )
            ->columns([
                Tables\Columns\TextColumn::make('registration_number')
                    ->label('No. Daftar')
                    ->copyable()
                    ->weight('bold')
                    ->color('primary'),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama Calon Siswa')
                    ->searchable(),
                Tables\Columns\TextColumn::make('school_origin')
                    ->label('Asal SD/MI')
                    ->limit(20),
                Tables\Columns\TextColumn::make('program_choice')
                    ->label('Program')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match($state) {
                        'reguler' => 'Reguler',
                        'full_day' => 'Full Day',
                        'pesantren' => 'Pesantren',
                        default => $state,
                    })
                    ->color('info'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => match($state) {
                        'accepted' => 'success',
                        'verified' => 'info',
                        'pending' => 'warning',
                        'reserved' => 'primary',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match($state) {
                        'pending' => 'Menunggu',
                        'verified' => 'Terverifikasi',
                        'accepted' => 'Diterima',
                        'reserved' => 'Cadangan',
                        'rejected' => 'Ditolak',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu Daftar')
                    ->since(),
            ])
            ->actions([
                Tables\Actions\Action::make('review')
                    ->label('Periksa')
                    ->icon('heroicon-m-eye')
                    ->url(fn ($record) => route('filament.admin.resources.ppdb-registrations.edit', $record)),
            ]);
    }
}
