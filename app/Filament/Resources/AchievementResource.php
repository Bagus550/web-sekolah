<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AchievementResource\Pages;
use App\Models\Achievement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AchievementResource extends Resource
{
    protected static ?string $model = Achievement::class;
    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static ?string $navigationGroup = 'Profil Madrasah';
    protected static ?string $navigationLabel = 'Prestasi';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Nama Kejuaraan / Lomba')
                    ->required(),
                Forms\Components\TextInput::make('rank')
                    ->label('Raihan Juara')
                    ->placeholder('Juara 1 / Medali Emas')
                    ->required(),
                Forms\Components\TextInput::make('student_name')
                    ->label('Nama Siswa / Tim'),
                Forms\Components\Select::make('category')
                    ->options([
                        'akademik' => 'Akademik',
                        'non_akademik' => 'Non-Akademik (Seni/Olahraga/Keagamaan)',
                    ])
                    ->required(),
                Forms\Components\Select::make('level')
                    ->label('Tingkat')
                    ->options([
                        'kecamatan' => 'Kecamatan',
                        'kabupaten' => 'Kabupaten',
                        'provinsi' => 'Provinsi',
                        'nasional' => 'Nasional',
                        'internasional' => 'Internasional',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('year')
                    ->label('Tahun')
                    ->numeric()
                    ->default(2026)
                    ->required(),
                Forms\Components\TextInput::make('organizer')
                    ->label('Penyelenggara'),
                Forms\Components\FileUpload::make('photo')
                    ->label('Foto Dokumentasi / Piagam')
                    ->image()
                    ->directory('achievements'),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto'),
                Tables\Columns\TextColumn::make('title')
                    ->label('Prestasi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('rank')
                    ->label('Juara')
                    ->badge()
                    ->color('warning'),
                Tables\Columns\TextColumn::make('student_name')
                    ->label('Siswa'),
                Tables\Columns\TextColumn::make('level')
                    ->badge(),
                Tables\Columns\TextColumn::make('year')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAchievements::route('/'),
            'create' => Pages\CreateAchievement::route('/create'),
            'edit' => Pages\EditAchievement::route('/{record}/edit'),
        ];
    }
}
