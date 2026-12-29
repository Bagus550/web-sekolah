<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages;
use App\Models\Gallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;
    protected static ?string $navigationIcon = 'heroicon-o-camera';
    protected static ?string $navigationGroup = 'Konten & Publikasi';
    protected static ?string $navigationLabel = 'Galeri Kegiatan';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Judul Album Kegiatan')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->unique(Gallery::class, 'slug', ignoreRecord: true),
                Forms\Components\DatePicker::make('event_date')
                    ->label('Tanggal Kegiatan'),
                Forms\Components\FileUpload::make('cover_image')
                    ->label('Foto Sampul Album')
                    ->image()
                    ->directory('galleries'),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi Kegiatan')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')
                    ->label('Sampul'),
                Tables\Columns\TextColumn::make('title')
                    ->label('Album')
                    ->searchable(),
                Tables\Columns\TextColumn::make('event_date')
                    ->date('d M Y'),
                Tables\Columns\TextColumn::make('items_count')
                    ->label('Total Foto')
                    ->counts('items'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}
