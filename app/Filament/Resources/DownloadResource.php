<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DownloadResource\Pages;
use App\Models\Download;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DownloadResource extends Resource
{
    protected static ?string $model = Download::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrow-down-tray';
    protected static ?string $navigationGroup = 'Pusat Informasi & Unduhan';
    protected static ?string $navigationLabel = 'Pusat Unduhan (Downloads)';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Nama Dokumen / Berkas')
                    ->required(),
                Forms\Components\Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'Kalender Pendidikan' => 'Kalender Pendidikan',
                        'Kurikulum' => 'Kurikulum',
                        'PPDB' => 'Formulir & Brosur PPDB',
                        'Jadwal' => 'Jadwal Ujian / KBM',
                        'Umum' => 'Umum',
                    ])
                    ->default('Umum')
                    ->required(),
                Forms\Components\FileUpload::make('file_path')
                    ->label('File Berkas (PDF, DOCX, XLS)')
                    ->directory('downloads')
                    ->openable()
                    ->downloadable()
                    ->required(),
                Forms\Components\Toggle::make('is_active')
                    ->label('Tampilkan untuk Publik')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Nama Dokumen')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category')
                    ->badge(),
                Tables\Columns\TextColumn::make('download_count')
                    ->label('Total Unduh')
                    ->numeric()
                    ->sortable(),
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
            'index' => Pages\ListDownloads::route('/'),
            'create' => Pages\CreateDownload::route('/create'),
            'edit' => Pages\EditDownload::route('/{record}/edit'),
        ];
    }
}
