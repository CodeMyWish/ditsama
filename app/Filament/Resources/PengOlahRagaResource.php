<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\Pengambilan;
use App\Filament\Resources\PengOlahRagaResource\Pages;
use App\Models\DataMahasiswa;
use App\Models\PengOlahRaga;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Table;



class PengOlahRagaResource extends Resource
{
    protected static ?string $model = PengOlahRaga::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    //protected static ?string $navigationGroup = 'Jas Almamater & Olah Raga';
    protected static ?string $navigationLabel = 'Pengambilan Olah Raga';
    protected static ?string $modelLabel = 'Pengambilan Olah Raga';
    protected static ?string $pluralModelLabel = 'Pengambilan Olah Raga';
    protected static ?int $navigationSort = 2;
    protected static ?string $cluster = Pengambilan::class;
    public static function shouldRegisterNavigation(): bool
    {
        return false; // Mengembalikan false akan menyembunyikannya dari sidebar
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DateTimePicker::make('date')
                    ->default(now())
                    ->disabled()
                    ->hiddenLabel()
                    ->dehydrated()
                    ->prefix('Date:')
                    ->required(),

                Section::make()
                    ->description('Form Pengambilan Olah Raga')
                    ->schema([
                        Forms\Components\TextInput::make('nim')
                            ->label('NIM')
                            ->required()
                            ->reactive()
                            ->rules([
                                function () {
                                    return function (string $attribute, $value, $fail) {
                                        $sudahAmbil = PengOlahRaga::where('nim', $value)->exists();
                                        if ($sudahAmbil) {
                                            $fail('NIM ini sudah pernah mengambil Olah Raga sebelumnya.');
                                        }
                                    };
                                },
                            ])
                            ->afterStateUpdated(function ($state, Set $set) {
                                $DataMahasiswa = DataMahasiswa::where('nim', $state)->first();

                                if ($DataMahasiswa) {
                                    $set('name', $DataMahasiswa->name);
                                    $set('fakultas', $DataMahasiswa->fakultas);
                                    $set('program_kelas', $DataMahasiswa->program_kelas);
                                    $set('nomor_telepon', $DataMahasiswa->nomor_telepon);
                                    $set('jenis_Kelamin', $DataMahasiswa->jenis_Kelamin);
                                    $set('size', $DataMahasiswa->size);
                                }

                                // Notifikasi muncul di tengah (modal)
                                $sudahAmbil = PengOlahRaga::where('nim', $state)->exists();
                                if ($sudahAmbil) {
                                    \Filament\Notifications\Notification::make()
                                        ->title('❌ Sudah Pernah Mengambil!')
                                        ->body('Mahasiswa dengan NIM ' . $state . ' sudah pernah mengambil Olah Raga sebelumnya.')
                                        ->danger()
                                        ->persistent()
                                        ->send();
                                }
                            }),
                        Forms\Components\TextInput::make('name')
                            ->label('Nama')
                            ->readonly(),
                        Forms\Components\TextInput::make('fakultas')
                            ->label('Fakultas')
                            ->readonly(),
                        Forms\Components\TextInput::make('program_kelas')
                            ->label('Program Kelas')
                            ->readonly(),
                        Forms\Components\TextInput::make('nomor_telepon')
                            ->label('Nomor Whatsapp')
                            ->readonly(),
                        Forms\Components\TextInput::make('jenis_Kelamin')
                            ->label('Jenis Kelamin')
                            ->readonly(),
                        Forms\Components\TextInput::make('size')
                            ->label('Size')
                            ->readonly(),
                    ])->columns(3),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                TextEntry::make('date')
                    ->label('Tanggal Pengambilan')
                    ->default(now())
                    ->dateTime('d F Y H:i'),

                InfolistSection::make()
                    ->description('Data Pengambilan Olah Raga')
                    ->schema([
                        TextEntry::make('nim')
                            ->label('NIM'),
                        TextEntry::make('name')
                            ->label('Nama'),
                        TextEntry::make('fakultas')
                            ->label('Fakultas'),
                        TextEntry::make('program_kelas')
                            ->label('Program Kelas'),
                        TextEntry::make('nomor_telepon')
                            ->label('Nomor Whatsapp'),
                        TextEntry::make('jenis_Kelamin')
                            ->label('Jenis Kelamin'),
                        TextEntry::make('size')
                            ->label('Size'),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('Date')
                    ->default(now())
                    ->dateTime('d F Y H:i')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nim')
                    ->label('NIM')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('fakultas')
                    ->label('Fakultas')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jalur_penerimaan')
                    ->label('Jalur Penerimaan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('program_kelas')
                    ->label('Program Kelas')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nomor_telepon')
                    ->label('Nomor Whatsapp')
                    ->searchable(),
                Tables\Columns\TextColumn::make('size')
                    ->label('Size')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jenis_Kelamin')
                    ->label('Jenis Kelamin')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPengOlahRagas::route('/'),
            'create' => Pages\CreatePengOlahRaga::route('/create'),
            'view' => Pages\ViewPengOlahRaga::route('/{record}'),
            'edit' => Pages\EditPengOlahRaga::route('/{record}/edit'),
        ];
    }
}
