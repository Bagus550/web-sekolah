<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PpdbPeriodResource\Pages;
use App\Models\PpdbPeriod;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PpdbPeriodResource extends Resource
{
    protected static ?string $model = PpdbPeriod::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static ?string $navigationGroup = 'PPDB Online';
    protected static ?string $navigationLabel = 'Periode / Gelombang';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Gelombang')
                    ->placeholder('PPDB 2026/2027 - Gelombang 1')
                    ->required(),
                Forms\Components\TextInput::make('academic_year')
                    ->label('Tahun Pelajaran')
                    ->default('2026/2027')
                    ->required(),
                Forms\Components\DatePicker::make('start_date')
                    ->label('Tanggal Mulai Buka')
                    ->required(),
                Forms\Components\DatePicker::make('end_date')
                    ->label('Tanggal Ditutup')
                    ->required(),
                Forms\Components\DatePicker::make('announcement_date')
                    ->label('Tanggal Pengumuman Hasil'),
                Forms\Components\TextInput::make('quota')
                    ->label('Kuota Penerimaan')
                    ->numeric()
                    ->default(120)
                    ->required(),
                Forms\Components\Toggle::make('is_active')
                    ->label('Status Aktif Menerima Pendaftaran')
                    ->default(true),
                Forms\Components\Textarea::make('description')
                    ->label('Syarat & Ketentuan Tambahan')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Gelombang')
                    ->searchable(),
                Tables\Columns\TextColumn::make('academic_year')
                    ->label('Tahun Ajaran'),
                Tables\Columns\TextColumn::make('start_date')
                    ->date('d M Y'),
                Tables\Columns\TextColumn::make('end_date')
                    ->date('d M Y'),
                Tables\Columns\TextColumn::make('quota')
                    ->label('Kuota'),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPpdbPeriods::route('/'),
            'create' => Pages\CreatePpdbPeriod::route('/create'),
            'edit' => Pages\EditPpdbPeriod::route('/{record}/edit'),
        ];
    }
}
