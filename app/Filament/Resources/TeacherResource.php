<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeacherResource\Pages;
use App\Models\Teacher;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TeacherResource extends Resource
{
    protected static ?string $model = Teacher::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Profil Madrasah';
    protected static ?string $navigationLabel = 'Guru & Tenaga Kependidikan';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Lengkap & Gelar')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('position')
                    ->label('Jabatan')
                    ->placeholder('Contoh: Kepala Madrasah / Waka Kurikulum / Guru')
                    ->required(),
                Forms\Components\TextInput::make('subject')
                    ->label('Mata Pelajaran yang Diampu')
                    ->placeholder('Contoh: Bahasa Arab, Fiqih, Matematika'),
                Forms\Components\Select::make('type')
                    ->label('Jenis Tenaga')
                    ->options([
                        'guru' => 'Pendidik (Guru)',
                        'staf' => 'Tenaga Kependidikan (TU / Staf)',
                    ])
                    ->default('guru')
                    ->required(),
                Forms\Components\TextInput::make('nip')
                    ->label('NIP / NPK'),
                Forms\Components\TextInput::make('nuptk')
                    ->label('NUPTK'),
                Forms\Components\FileUpload::make('photo')
                    ->label('Foto Formal')
                    ->image()
                    ->directory('teachers')
                    ->imageEditor(),
                Forms\Components\TextInput::make('order')
                    ->label('Nomor Urut Tampilan')
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('is_active')
                    ->label('Aktif Ditampilkan')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama & Gelar')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('position')
                    ->label('Jabatan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('subject')
                    ->label('Mapel')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn ($state) => $state === 'guru' ? 'success' : 'info'),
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
            'index' => Pages\ListTeachers::route('/'),
            'create' => Pages\CreateTeacher::route('/create'),
            'edit' => Pages\EditTeacher::route('/{record}/edit'),
        ];
    }
}
