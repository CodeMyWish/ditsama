<?php
namespace App\Filament\Resources; // Namespace untuk menyimpan resource Filament
use App\Filament\Resources\UserResource\Pages; // Memanggil halaman-halaman resource (list, create, view, edit)
use App\Models\User; // Model User dari aplikasi
use Filament\Forms; // Memanggil komponen form Filament
use Filament\Forms\Form; // Class untuk membangun form
use Filament\Resources\Resource; // Class induk untuk semua resource Filament
use Filament\Tables; // Memanggil komponen tabel Filament
use Filament\Tables\Table; // Class untuk membangun tabel
use Illuminate\Database\Eloquent\Model; // Base model Eloquent

class UserResource extends Resource
{
    protected static ?string $model = User::class; // Menentukan model yang digunakan resource ini adalah User

    protected static ?string $navigationIcon = 'heroicon-o-users'; // Ikon menu di sidebar
    protected static ?string $activeNavigationIcon = 'heroicon-s-users'; // Ikon menu saat aktif
    protected static ?string $navigationGroup = 'Config'; // Grup menu di sidebar
    protected static ?int $navigationSort = 6; // Urutan menu di sidebar

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'email']; // Field yang bisa dicari lewat global search
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            'Name' => $record->name ?? 'N/A', // Menampilkan nama user di hasil pencarian
            'Email' => $record->email ?? 'N/A', // Menampilkan email user di hasil pencarian
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name') // Input untuk nama user
                    ->required() // Wajib diisi
                    ->maxLength(255), // Batas maksimal karakter

                Forms\Components\TextInput::make('email') // Input untuk email user
                    ->email() // Format harus email
                    ->required() // Wajib diisi
                    ->maxLength(255), // Batas maksimal karakter

                Forms\Components\DateTimePicker::make('email_verified_at'), // Input waktu verifikasi email

                Forms\Components\TextInput::make('password') // Input password
                    ->password() // Disembunyikan seperti password
                    ->required() // Wajib diisi
                    ->maxLength(255), // Batas maksimal karakter

                Forms\Components\Select::make('roles') // Select untuk memilih role user
                    ->relationship('roles', 'name') // Mengambil data dari relasi roles, menampilkan nama role
                    ->multiple() // Bisa pilih lebih dari satu role
                    ->preload() // Memuat data lebih awal
                    ->searchable(), // Bisa dicari
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name') // Kolom nama user
                    ->searchable(), // Bisa dicari

                Tables\Columns\TextColumn::make('email') // Kolom email user
                    ->searchable(), // Bisa dicari

                Tables\Columns\TextColumn::make('roles.name') // Menampilkan nama role user
                    ->badge() // Ditampilkan sebagai badge
                    ->searchable(), // Bisa dicari

                Tables\Columns\TextColumn::make('created_at') // Kolom tanggal dibuat
                    ->dateTime() // Format tanggal dan jam
                    ->sortable() // Bisa diurutkan
                    ->toggleable(isToggledHiddenByDefault: true), // Disembunyikan default, bisa ditampilkan manual

                Tables\Columns\TextColumn::make('updated_at') // Kolom tanggal update terakhir
                    ->dateTime() // Format tanggal dan jam
                    ->sortable() // Bisa diurutkan
                    ->toggleable(isToggledHiddenByDefault: true), // Disembunyikan default, bisa ditampilkan manual
            ])
            ->filters([
                // Tempat filter tabel, saat ini belum digunakan
            ])
            ->actions([
                Tables\Actions\ViewAction::make(), // Tombol untuk melihat detail data user
                Tables\Actions\EditAction::make(), // Tombol untuk mengedit data user
                Tables\Actions\DeleteAction::make(), // Tombol untuk menghapus data user
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([ // Grup aksi massal
                    Tables\Actions\DeleteBulkAction::make(), // Hapus banyak data sekaligus
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // Tempat untuk relasi tambahan, saat ini belum digunakan
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'), // Halaman daftar user
            'create' => Pages\CreateUser::route('/create'), // Halaman tambah user
            'view' => Pages\ViewUser::route('/{record}'), // Halaman lihat detail user
            'edit' => Pages\EditUser::route('/{record}/edit'), // Halaman edit user
        ];
    }
}
