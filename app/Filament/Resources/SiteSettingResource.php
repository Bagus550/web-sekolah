<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Pengaturan Situs';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('key')
                    ->label('Kunci Pengaturan')
                    ->required()
                    ->disabled(fn ($record) => $record !== null),
                Forms\Components\Select::make('group')
                    ->label('Kategori Pengaturan')
                    ->options([
                        'general' => 'Umum (Nama Madrasah, Slogan)',
                        'headmaster' => 'Sambutan Kepala Madrasah',
                        'profile' => 'Profil, Visi & Misi',
                        'contact' => 'Kontak & Alamat',
                        'social' => 'Media Sosial',
                    ])
                    ->default('general')
                    ->required(),
                Forms\Components\Select::make('value')
                    ->label('Pilihan Warna Utama Tema Admin')
                    ->options([
                        'Emerald' => 'Hijau NU / Madrasah (Emerald - Default)',
                        'Teal' => 'Hijau Toska (Teal)',
                        'Blue' => 'Biru Formal (Blue)',
                        'Indigo' => 'Biru Modern (Indigo)',
                        'Amber' => 'Kuning Emas (Amber)',
                        'Cyan' => 'Biru Laut (Cyan)',
                        'Violet' => 'Ungu Elegan (Violet)',
                        'Rose' => 'Merah Elegan (Rose)',
                    ])
                    ->visible(fn ($record) => $record?->key === 'admin_theme_color'),
                Forms\Components\Textarea::make('value')
                    ->label('Nilai Pengaturan')
                    ->rows(4)
                    ->columnSpanFull()
                    ->visible(fn ($record) => $record?->key !== 'admin_theme_color'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->label('Kunci')
                    ->searchable(),
                Tables\Columns\TextColumn::make('group')
                    ->badge(),
                Tables\Columns\TextColumn::make('value')
                    ->label('Nilai')
                    ->limit(50),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('group')
                    ->options([
                        'general' => 'Umum',
                        'headmaster' => 'Kepala Madrasah',
                        'profile' => 'Profil / Visi Misi',
                        'contact' => 'Kontak',
                        'social' => 'Media Sosial',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}
