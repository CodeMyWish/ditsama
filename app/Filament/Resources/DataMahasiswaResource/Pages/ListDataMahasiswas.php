<?php

namespace App\Filament\Resources\DataMahasiswaResource\Pages;

use App\Filament\Resources\DataMahasiswaResource;
use App\Models\DataMahasiswa;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Pages\ListRecords;
use Rap2hpoutre\FastExcel\FastExcel;

class ListDataMahasiswas extends ListRecords
{
    protected static string $resource = DataMahasiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Tombol Export Excel Per Fakultas
            Actions\Action::make('export')
                ->label('Export Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('warning')
                ->form([
                    Forms\Components\Select::make('fakultas')
                        ->label('Pilih Fakultas')
                        ->options([
                            'semua' => 'Semua Fakultas',
                            'FMIPA' => 'FMIPA',
                            'SITH'  => 'SITH',
                            'SF'    => 'SF',
                            'FITB'  => 'FITB',
                            'SBM'   => 'SBM',
                            'FTTM'  => 'FTTM',
                            'FTI'   => 'FTI',
                            'STEI'  => 'STEI',
                            'FTMD'  => 'FTMD',
                            'FTSL'  => 'FTSL',
                            'FSRD'  => 'FSRD',
                            'SAPPK' => 'SAPPK',
                        ])
                        ->required()
                        ->native(false)
                        ->placeholder('Pilih fakultas yang ingin di export'),
                ])
                ->action(function (array $data) {
                    $query = DataMahasiswa::query();

                    if ($data['fakultas'] !== 'semua') {
                        $query->where('fakultas', $data['fakultas']);
                    }

                    $mahasiswa = $query->get()->map(function ($row) {
                        return [
                            'no_registrasi'    => $row->no_registrasi,
                            'nim'              => $row->nim,
                            'name'             => $row->name,
                            'fakultas'         => $row->fakultas,
                            'jalur_penerimaan' => $row->jalur_penerimaan,
                            'program_kelas'    => $row->program_kelas,
                            'nomor_telepon'    => $row->nomor_telepon,
                            'size'             => $row->size,
                            'jenis_Kelamin'    => $row->jenis_Kelamin,
                        ];
                    });

                    $namaFile = $data['fakultas'] === 'semua'
                        ? 'data-mahasiswa-semua.xlsx'
                        : 'data-mahasiswa-' . $data['fakultas'] . '.xlsx';

                    return (new FastExcel($mahasiswa))->download($namaFile);
                }),

            // Tombol Import Excel
            Actions\Action::make('import')
                ->label('Import Excel')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->form([
                    FileUpload::make('file')
                        ->label('Pilih File Excel')
                        ->acceptedFileTypes([
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        ])
                        ->required(),
                ])
                ->action(function (array $data) {
                    $path = storage_path('app/public/' . $data['file']);

                    (new FastExcel)->import($path, function ($line) {
                        DataMahasiswa::create([
                            'no_registrasi'    => $line['no_registrasi'],
                            'nim'              => $line['nim'],
                            'name'             => $line['name'],
                            'fakultas'         => $line['fakultas'],
                            'jalur_penerimaan' => $line['jalur_penerimaan'],
                            'program_kelas'    => $line['program_kelas'],
                            'nomor_telepon'    => $line['nomor_telepon'],
                            'size'             => $line['size'],
                            'jenis_Kelamin'    => $line['jenis_Kelamin'],
                        ]);
                    });

                    unlink($path);
                }),

            // Tombol New Data (paling pojok kanan)
            Actions\CreateAction::make(),
        ];
    }
}
