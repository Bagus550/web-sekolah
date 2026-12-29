<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PpdbRegistrationResource\Pages;
use App\Models\PpdbRegistration;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class PpdbRegistrationResource extends Resource
{
    protected static ?string $model = PpdbRegistration::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'PPDB Online';
    protected static ?string $navigationLabel = 'Data Pendaftar Siswa';
    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', 'pending')->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Jumlah calon siswa baru yang menunggu verifikasi berkas';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pendaftaran')
                    ->schema([
                        Forms\Components\Select::make('period_id')
                            ->label('Gelombang / Periode')
                            ->relationship('period', 'name')
                            ->required(),
                        Forms\Components\TextInput::make('registration_number')
                            ->label('No. Pendaftaran')
                            ->disabled()
                            ->dehydrated(),
                        Forms\Components\Select::make('program_choice')
                            ->label('Pilihan Program')
                            ->options([
                                'reguler' => 'Program Reguler',
                                'full_day' => 'Full Day School',
                                'pesantren' => 'Integrasi Pesantren (Boarding)',
                            ])
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label('Status Seleksi')
                            ->options([
                                'pending' => 'Menunggu Verifikasi',
                                'verified' => 'Berkas Terverifikasi',
                                'accepted' => 'DITERIMA (Lolos)',
                                'reserved' => 'Cadangan',
                                'rejected' => 'Tidak Diterima',
                            ])
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Data Calon Siswa')
                    ->schema([
                        Forms\Components\TextInput::make('full_name')
                            ->label('Nama Lengkap')
                            ->required(),
                        Forms\Components\TextInput::make('nisn')
                            ->label('NISN')
                            ->required(),
                        Forms\Components\TextInput::make('nik')
                            ->label('NIK'),
                        Forms\Components\Select::make('gender')
                            ->label('Jenis Kelamin')
                            ->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])
                            ->required(),
                        Forms\Components\TextInput::make('birth_place')
                            ->label('Tempat Lahir')
                            ->required(),
                        Forms\Components\DatePicker::make('birth_date')
                            ->label('Tanggal Lahir')
                            ->required(),
                        Forms\Components\TextInput::make('school_origin')
                            ->label('Asal Sekolah (SD/MI)')
                            ->required(),
                        Forms\Components\Textarea::make('address')
                            ->label('Alamat Domisili Siswa')
                            ->required()
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Data Orang Tua / Wali')
                    ->schema([
                        Forms\Components\TextInput::make('parent_name')
                            ->label('Nama Orang Tua / Wali')
                            ->required(),
                        Forms\Components\TextInput::make('parent_phone')
                            ->label('No. WhatsApp / HP')
                            ->tel()
                            ->required(),
                        Forms\Components\TextInput::make('parent_job')
                            ->label('Pekerjaan Orang Tua'),
                        Forms\Components\Textarea::make('parent_address')
                            ->label('Alamat Orang Tua')
                            ->columnSpanFull(),
                    ])->columns(3),

                Forms\Components\Section::make('Berkas & Catatan Panitia')
                    ->schema([
                        Forms\Components\FileUpload::make('file_kk')
                            ->label('File Kartu Keluarga (KK)')
                            ->directory('ppdb/kk')
                            ->openable()
                            ->downloadable(),
                        Forms\Components\FileUpload::make('file_akta')
                            ->label('File Akta Kelahiran')
                            ->directory('ppdb/akta')
                            ->openable()
                            ->downloadable(),
                        Forms\Components\FileUpload::make('file_raport')
                            ->label('File Raport / Surat Lulus')
                            ->directory('ppdb/raport')
                            ->openable()
                            ->downloadable(),
                        Forms\Components\Textarea::make('admin_notes')
                            ->label('Catatan Panitia PPDB')
                            ->columnSpanFull(),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('registration_number')
                    ->label('No. Daftar')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold')
                    ->color('primary'),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nisn')
                    ->label('NISN')
                    ->searchable(),
                Tables\Columns\TextColumn::make('school_origin')
                    ->label('Asal SD/MI')
                    ->searchable(),
                Tables\Columns\TextColumn::make('program_choice')
                    ->label('Program')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn ($state) => match($state) {
                        'reguler' => 'Reguler',
                        'full_day' => 'Full Day',
                        'pesantren' => 'Pesantren',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('parent_phone')
                    ->label('No. WA')
                    ->url(fn ($record) => "https://wa.me/" . preg_replace('/[^0-9]/', '', $record->parent_phone), true)
                    ->color('primary'),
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
                        'accepted' => 'DITERIMA',
                        'reserved' => 'Cadangan',
                        'rejected' => 'Ditolak',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Daftar Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('period_id')
                    ->relationship('period', 'name'),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Menunggu Verifikasi',
                        'verified' => 'Berkas Terverifikasi',
                        'accepted' => 'Diterima',
                        'reserved' => 'Cadangan',
                        'rejected' => 'Ditolak',
                    ]),
                Tables\Filters\SelectFilter::make('program_choice')
                    ->options([
                        'reguler' => 'Reguler',
                        'full_day' => 'Full Day',
                        'pesantren' => 'Pesantren',
                    ]),
            ])
            ->actions([
                // Tombol aksi cepat: Terima Siswa
                Tables\Actions\Action::make('accept')
                    ->label('Terima')
                    ->icon('heroicon-m-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Penerimaan Siswa Baru')
                    ->modalDescription(fn ($record) => "Apakah Anda yakin ingin menyatakan {$record->full_name} ({$record->registration_number}) DITERIMA di MTs Ma'arif NU 01 Sidareja?")
                    ->form([
                        Forms\Components\Textarea::make('admin_notes')
                            ->label('Catatan Panitia / Info Tambahan')
                            ->placeholder('Contoh: Lolos seleksi berkas gelombang 1. Silakan lakukan daftar ulang.')
                            ->default(fn ($record) => $record->admin_notes),
                    ])
                    ->action(function (PpdbRegistration $record, array $data): void {
                        $record->update([
                            'status' => 'accepted',
                            'admin_notes' => $data['admin_notes'] ?? $record->admin_notes,
                        ]);

                        Notification::make()
                            ->title('Siswa Diterima')
                            ->body("{$record->full_name} berhasil dinyatakan DITERIMA.")
                            ->success()
                            ->send();
                    })
                    ->visible(fn ($record) => $record->status !== 'accepted'),

                // Menu Opsi Lainnya
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('verify')
                        ->label('Tandai Berkas Valid')
                        ->icon('heroicon-m-clipboard-document-check')
                        ->color('info')
                        ->action(function (PpdbRegistration $record): void {
                            $record->update(['status' => 'verified']);
                            Notification::make()->title('Berkas diverifikasi')->info()->send();
                        })
                        ->visible(fn ($record) => $record->status === 'pending'),

                    Tables\Actions\Action::make('reserve')
                        ->label('Jadikan Cadangan')
                        ->icon('heroicon-m-user-minus')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function (PpdbRegistration $record): void {
                            $record->update(['status' => 'reserved']);
                            Notification::make()->title('Status diubah ke Cadangan')->warning()->send();
                        }),

                    Tables\Actions\Action::make('reject')
                        ->label('Tolak Pendaftaran')
                        ->icon('heroicon-m-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function (PpdbRegistration $record): void {
                            $record->update(['status' => 'rejected']);
                            Notification::make()->title('Pendaftaran ditolak')->danger()->send();
                        }),

                    Tables\Actions\Action::make('whatsapp_notify')
                        ->label('Kirim Info via WhatsApp')
                        ->icon('heroicon-m-chat-bubble-left-ellipsis')
                        ->color('success')
                        ->url(function ($record) {
                            $phone = preg_replace('/[^0-9]/', '', $record->parent_phone);
                            if (str_starts_with($phone, '0')) {
                                $phone = '62' . substr($phone, 1);
                            }
                            $statusText = match($record->status) {
                                'accepted' => 'DITERIMA (LOLOS)',
                                'verified' => 'BERKAS TERVERIFIKASI',
                                'reserved' => 'CADANGAN',
                                'rejected' => 'TIDAK DITERIMA',
                                default => 'MENUNGGU VERIFIKASI',
                            };
                            $msg = urlencode("Assalamu'alaikum Bapak/Ibu Wali dari {$record->full_name}.\n\nKami dari Panitia PPDB MTs Ma'arif NU 01 Sidareja menginformasikan bahwa status pendaftaran ananda dengan No. {$record->registration_number} adalah: *{$statusText}*.\n\nDetail lengkap dapat dicek di website: " . route('ppdb.check', ['search' => $record->registration_number]) . "\n\nTerima kasih.");
                            return "https://wa.me/{$phone}?text={$msg}";
                        }, true),

                    Tables\Actions\Action::make('print')
                        ->label('Cetak Bukti Pendaftaran')
                        ->icon('heroicon-m-printer')
                        ->url(fn ($record) => route('ppdb.print', $record->registration_number), true),

                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Terima Sekaligus (Mass Accept)
                    Tables\Actions\BulkAction::make('bulk_accept')
                        ->label('Terima Siswa Terpilih')
                        ->icon('heroicon-m-check-badge')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Terima Semua Siswa yang Dipilih')
                        ->modalDescription('Apakah Anda yakin ingin menyatakan semua calon siswa yang dicentang DITERIMA?')
                        ->action(function (Collection $records): void {
                            $records->each(fn ($record) => $record->update(['status' => 'accepted']));
                            Notification::make()
                                ->title('Siswa Terpilih Diterima')
                                ->body(count($records) . ' siswa berhasil dinyatakan DITERIMA.')
                                ->success()
                                ->send();
                        }),

                    // Verifikasi Sekaligus
                    Tables\Actions\BulkAction::make('bulk_verify')
                        ->label('Tandai Berkas Valid Terpilih')
                        ->icon('heroicon-m-clipboard-document-check')
                        ->color('info')
                        ->action(function (Collection $records): void {
                            $records->each(fn ($record) => $record->update(['status' => 'verified']));
                            Notification::make()
                                ->title('Berkas Terverifikasi')
                                ->body(count($records) . ' berkas pendaftar berhasil diverifikasi.')
                                ->info()
                                ->send();
                        }),

                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPpdbRegistrations::route('/'),
            'create' => Pages\CreatePpdbRegistration::route('/create'),
            'edit' => Pages\EditPpdbRegistration::route('/{record}/edit'),
        ];
    }
}
