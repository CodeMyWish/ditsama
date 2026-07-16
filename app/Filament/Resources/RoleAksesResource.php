<?php

namespace App\Filament\Resources; // Namespace tempat resource Filament disimpan

use App\Filament\Resources\RoleAksesResource\Pages; // Memanggil halaman-halaman resource seperti list, create, dan edit
use Spatie\Permission\Models\Role; // Model Role dari package Spatie untuk mengelola role
use Spatie\Permission\Models\Permission; // Model Permission dari package Spatie untuk mengelola hak akses
use Filament\Forms\Form; // Class untuk membangun form Filament
use Filament\Resources\Resource; // Class induk untuk resource Filament
use Filament\Tables; // Library tabel Filament
use Filament\Tables\Table; // Class untuk membangun tabel Filament
use Filament\Tables\Columns\TextColumn; // Kolom teks pada tabel
use Filament\Tables\Columns\ToggleColumn; // Kolom toggle on/off
use Filament\Tables\Columns\IconColumn; // Kolom icon pada tabel
use Filament\Tables\Actions\Action; // Action/tombol custom
use Filament\Tables\Actions\DeleteAction; // Action untuk menghapus data

class RoleAksesResource extends Resource
{
    protected static ?string $model = Role::class; // Menentukan model yang digunakan adalah Role
    protected static ?string $navigationIcon = 'heroicon-o-shield-check'; // Ikon menu di sidebar
    protected static ?string $navigationLabel = 'Konfigurasi Role Akses'; // Nama menu yang tampil di sidebar
    protected static ?string $navigationGroup = 'Settings'; // Grup menu di sidebar
    protected static ?int $navigationSort = 1; // Urutan menu di sidebar
    protected static ?string $modelLabel = 'Role Akses'; // Nama satu data
    protected static ?string $pluralModelLabel = 'Konfigurasi Role Akses'; // Nama jamak data
    protected static ?string $slug = 'konfigurasi-role-akses'; // URL resource

    public static function form(Form $form): Form
    {
        return $form->schema([
            \Filament\Forms\Components\TextInput::make('name') // Input untuk nama role
                ->required() // Wajib diisi
                ->unique(ignoreRecord: true), // Nama harus unik, tetapi data lama yang sedang diedit tidak dihitung
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->heading('Konfigurasi Role Akses') // Judul tabel
            ->description('Pengaturan Role Akses') // Deskripsi tabel
            ->columns([
                TextColumn::make('id') // Kolom menampilkan ID
                    ->label('NO') // Label kolom menjadi NO
                    ->rowIndex(), // Menampilkan nomor urut baris

                TextColumn::make('name') // Kolom nama role
                    ->label('ROLE') // Label kolom
                    ->searchable() // Bisa dicari
                    ->sortable() // Bisa diurutkan
                    ->icon('heroicon-m-user') // Menambahkan icon user
                    ->iconColor('primary') // Warna icon
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)), // Huruf pertama dibuat kapital

                ToggleColumn::make('can_create') // Toggle untuk permission create
                    ->label('C') // Label singkat untuk Create
                    ->getStateUsing(fn (Role $record) => $record->permissions()->where('name', 'like', 'create_%')->exists()) // Cek apakah role punya permission create
                    ->updateStateUsing(function (Role $record, $state) { // Menjalankan saat toggle diubah
                        $permissions = Permission::where('name', 'like', 'create_%')->pluck('name'); // Ambil semua permission create
                        $state ? $record->givePermissionTo($permissions) : $record->revokePermissionTo($permissions); // Jika ON beri permission, jika OFF hapus permission
                    })
                    ->onColor('success'), // Warna toggle saat aktif

                ToggleColumn::make('can_read') // Toggle untuk permission read/view
                    ->label('R')
                    ->getStateUsing(fn (Role $record) => $record->permissions()->where('name', 'like', 'view_%')->exists()) // Cek permission view
                    ->updateStateUsing(function (Role $record, $state) {
                        $permissions = Permission::where('name', 'like', 'view_%')->pluck('name'); // Ambil permission view
                        $state ? $record->givePermissionTo($permissions) : $record->revokePermissionTo($permissions); // ON beri, OFF hapus
                    })
                    ->onColor('success'),

                ToggleColumn::make('can_update') // Toggle untuk permission update
                    ->label('U')
                    ->getStateUsing(fn (Role $record) => $record->permissions()->where('name', 'like', 'update_%')->exists()) // Cek permission update
                    ->updateStateUsing(function (Role $record, $state) {
                        $permissions = Permission::where('name', 'like', 'update_%')->pluck('name'); // Ambil permission update
                        $state ? $record->givePermissionTo($permissions) : $record->revokePermissionTo($permissions); // ON beri, OFF hapus
                    })
                    ->onColor('success'),

                ToggleColumn::make('can_delete') // Toggle untuk permission delete
                    ->label('D')
                    ->getStateUsing(fn (Role $record) => $record->permissions()->where('name', 'like', 'delete_%')->exists()) // Cek permission delete
                    ->updateStateUsing(function (Role $record, $state) {
                        $permissions = Permission::where('name', 'like', 'delete_%')->pluck('name'); // Ambil permission delete
                        $state ? $record->givePermissionTo($permissions) : $record->revokePermissionTo($permissions); // ON beri, OFF hapus
                    })
                    ->onColor('success'),

                TextColumn::make('permissions_count') // Menampilkan jumlah permission
                    ->label('TOTAL HAK') // Label kolom
                    ->counts('permissions') // Menghitung relasi permission
                    ->badge() // Ditampilkan sebagai badge
                    ->color('info'), // Warna badge

                IconColumn::make('status') // Kolom status berupa icon
                    ->label('STATUS') // Label kolom
                    ->icon('heroicon-o-check-circle') // Icon status
                    ->color('success') // Warna icon
                    ->default(true) // Nilai default jika tidak ada data
                    ->boolean(), // Menampilkan sebagai status boolean
            ])
            ->actions([
                Action::make('kelola_menu') // Tombol custom untuk kelola menu
                    ->icon('heroicon-s-cog-8-tooth') // Icon pengaturan
                    ->color('info') // Warna tombol
                    ->tooltip(fn (Role $record): string => "Kelola Menu untuk role {$record->name}") // Tooltip saat hover
                    ->button() // Ditampilkan sebagai tombol
                    ->url(fn (Role $record): string => static::getUrl('edit', ['record' => $record])), // Mengarah ke halaman edit role

                DeleteAction::make() // Tombol hapus data
                    ->icon('heroicon-o-trash') // Icon hapus
                    ->color('danger') // Warna merah
                    ->button() // Ditampilkan sebagai tombol
                    ->label(''), // Tanpa teks label
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRoleAkses::route('/'), // Halaman daftar role
            'create' => Pages\CreateRoleAkses::route('/create'), // Halaman tambah role
            'edit' => Pages\EditRoleAkses::route('/{record}/edit'), // Halaman edit role
        ];
    }
}
