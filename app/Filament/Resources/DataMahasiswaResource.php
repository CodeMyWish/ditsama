<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DataMahasiswaResource\Pages;
use App\Models\DataMahasiswa;
use Filament\Forms;
use Filament\Forms\Form;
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
use Rap2hpoutre\FastExcel\FastExcel;

class DataMahasiswaResource extends Resource
{
    protected static ?string $model = DataMahasiswa::class;
    public static function getNavigationGroup(): string
    {
        return 'Data Mahasiswa';
    }

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Data Mahasiswa';
    protected static ?string $navigationLabel = 'Data Mahasiswa';
    protected static ?string $modelLabel = 'Data Mahasiswa';
    protected static ?string $pluralModelLabel = 'Data Mahasiswa';
    protected static ?int $navigationSort = 1;
    public static function shouldRegisterNavigation(): bool
    {
        return false; // Mengembalikan false akan menyembunyikannya dari sidebar
    }



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('no_registrasi')
                    ->label('No Registrasi')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('nim')
                    ->label('NIM')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('fakultas')
                    ->label('Fakultas')
                    ->options([
                        'FMIPA' => 'FMIPA',
                        'SITH' => 'SITH',
                        'SF' => 'SF',
                        'FITB' => 'FITB',
                        'SBM' => 'SBM',
                        'FTTM' => 'FTTM',
                        'FTI' => 'FTI',
                        'STEI' => 'STEI',
                        'FTMD' => 'FTMD',
                        'FTSL' => 'FTSL',
                        'FSRD' => 'FSRD',
                        'SAPPK' => 'SAPPK',
                    ])
                    ->placeholder('Pilih fakultas')
                    ->native(false)
                    ->required(),
                Forms\Components\Select::make('jalur_penerimaan')
                    ->options([
                        'SNBP' => 'SNBP',
                        'SNBT' => 'SNBT',
                    ])
                    ->required()
                    ->label('jalur Penerimaan'),
                Forms\Components\Select::make('program_kelas')
                    ->label('Program Kelas')
                    ->options([
                        'Reguler' => 'Reguler',
                        'Internasional_Class' => 'Internasional Class',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('nomor_telepon')
                    ->label('Nomor Whatsapp')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('size')
                    ->label('Size')
                    ->options([
                        'S' => 'S',
                        'M' => 'M',
                        'L' => 'L',
                        'XL' => 'XL',
                        'XXL' => 'XXL',
                        'XXXL' => 'XXXL',
                    ])
                    ->required()
                    ->native(false),
                Forms\Components\Select::make('jenis_Kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'Laki-laki' => 'Laki-laki',
                        'Perempuan' => 'Perempuan',
                    ])
                    ->placeholder('Pilih jenis kelamin')
                    ->native(false)
                    ->required(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([

                InfolistSection::make()
                    ->description('Data Jas Almamater & Olah Raga')
                    ->schema([
                        TextEntry::make('no_registrasi')
                            ->label('No Registrasi'),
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
                        TextEntry::make('status_olahraga')
                            ->label('Olah Raga')
                            ->getStateUsing(function ($record) {
                                $sudah =\App\Models\PengOlahRaga::where('nim', $record->nim)->exists();
                                return $sudah ? 'Sudah Ambil' :
                                    'Belum Ambil';
                            }),
                        TextEntry::make('status_almamater')
                            ->label('Jas Almamater')
                            ->getStateUsing(function ($record) {
                                $sudah =\App\Models\PengAlmamater::where('nim', $record->nim)->exists();
                                return $sudah ? 'Sudah Ambil' : 'Belum Ambil';
                            }),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no_registrasi')
                    ->label('No Registrasi')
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
                Tables\Columns\TextColumn::make('status_olahraga')
                    ->label('Olah Raga')
                    ->getStateUsing(function ($record) {
                        $sudah = \App\Models\PengOlahRaga::where('nim', $record->nim)->exists();
                        return $sudah ? 'Sudah Ambil' : 'Belum Ambil';
                    })
                    ->colors([
                        'success' => 'Sudah Ambil',
                        'danger' => 'Belum Ambil',
                    ]),

                Tables\Columns\TextColumn::make('status_almamater')
                    ->label('Jas Almamater')
                    ->getStateUsing(function ($record) {
                        $sudah = \App\Models\PengAlmamater::where('nim', $record->nim)->exists();
                        return $sudah ? 'Sudah Ambil' : 'Belum Ambil';
                    })
                    ->colors([
                        'success' => 'Sudah Ambil',
                        'danger' => 'Belum Ambil',
                    ]),
            ])
            ->filters([
                Tables\Filters\Filter::make('belum_ambil_olahraga')
                    ->label('Belum Ambil Olah Raga')
                    ->query(function ($query) {
                        $nimSudah = \App\Models\PengOlahRaga::pluck('nim');
                        return $query->whereNotIn('nim', $nimSudah);
                    }),

                Tables\Filters\Filter::make('belum_ambil_almamater')
                    ->label('Belum Ambil Jas Almamater')
                    ->query(function ($query) {
                        $nimSudah = \App\Models\PengAlmamater::pluck('nim');
                        return $query->whereNotIn('nim', $nimSudah);
                    }),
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
            'index' => Pages\ListDataMahasiswas::route('/'),
            'create' => Pages\CreateDataMahasiswa::route('/create'),
            'view' => Pages\ViewDataMahasiswa::route('/{record}'),
            'edit' => Pages\EditDataMahasiswa::route('/{record}/edit'),
        ];
    }
}
