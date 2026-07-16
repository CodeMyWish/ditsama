<?php

namespace App\Filament\Resources;

// Import halaman-halaman terkait resource ini (List, Create, View, Edit)
use App\Filament\Resources\VideotronResource\Pages;
// Import model Videotron yang jadi sumber data resource ini
use App\Models\Videotron;
// Import namespace Forms secara umum, dipakai untuk akses banyak komponen sekaligus (Forms\Components\...)
use Filament\Forms;
// Import komponen DateTimePicker secara langsung (dipakai tanpa prefix "Forms\Components\")
use Filament\Forms\Components\DateTimePicker;
// Import class Form, dipakai sebagai return type di method form()
use Filament\Forms\Form;
// Import class Notification, dipakai untuk menampilkan pesan sukses/gagal ke user
use Filament\Notifications\Notification;
// Import class dasar Resource yang harus di-extend
use Filament\Resources\Resource;
// Import namespace Tables secara umum, dipakai untuk akses komponen tabel (Tables\Columns\..., dst)
use Filament\Tables;
// Import ActionGroup — untuk mengelompokkan beberapa action jadi 1 tombol dropdown
use Filament\Tables\Actions\ActionGroup;
// Import DeleteAction — tombol aksi hapus data bawaan Filament
use Filament\Tables\Actions\DeleteAction;
// Import EditAction — tombol aksi edit data bawaan Filament
use Filament\Tables\Actions\EditAction;
// Import ViewAction — tombol aksi lihat detail data bawaan Filament
use Filament\Tables\Actions\ViewAction;
// Import class Table, dipakai sebagai return type di method table()
use Filament\Tables\Table;

// Class utama resource — mendefinisikan seluruh tampilan CRUD untuk model Videotron
class VideotronResource extends Resource
{
    // Menentukan model Eloquent yang dipakai resource ini
    protected static ?string $model = Videotron::class;

    // Ikon yang muncul di sidebar menu (pakai icon set Heroicons, versi outline "o-")
    protected static ?string $navigationIcon = 'heroicon-o-computer-desktop';
    // Mengelompokkan menu ini ke dalam grup "Videotron" di sidebar
    protected static ?string $navigationGroup = 'Videotron';

    // Method wajib — mendefinisikan tampilan FORM (dipakai di halaman Create & Edit)
    public static function form(Form $form): Form
    {
        return $form->schema([

            // Field penunjuk waktu ping terakhir videotron (read-only, cuma info)
            DateTimePicker::make('last_ping')
                ->default(now())          // nilai default = waktu sekarang
                ->disabled()              // tidak bisa diedit user
                ->hiddenLabel()           // label "Last Ping" disembunyikan (pakai prefix saja)
                ->dehydrated()            // tetap ikut dikirim/disimpan walau disabled
                ->prefix('Last Ping:')    // teks "Last Ping:" muncul di depan value
                ->columnSpanFull(),       // lebar field penuh 1 baris

            // Pilihan radio button untuk menentukan mode tampil videotron
            Forms\Components\Radio::make('mode')
                ->label('Mode Tampil')
                ->options([
                    'single'   => '1 Video Berulang',   // value: 'single', label: '1 Video Berulang'
                    'playlist' => '3 Video Berulang',   // value: 'playlist', label: '3 Video Berulang'
                ])
                ->default('single')       // pilihan default saat form baru dibuka
                ->required()              // wajib dipilih
                ->live()                  // setiap kali diganti, form langsung update reaktif (penting untuk visible() di bawah)
                ->inline()                // opsi radio ditampilkan sejajar horizontal, bukan menumpuk vertikal
                ->columnSpanFull(),

            // ===== BAGIAN FORM UNTUK MODE 'single' =====
            Forms\Components\Section::make('Video') // kotak section dengan judul "Video"
                ->schema([
                    // Input nama video
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Video')
                        ->required()
                        ->maxLength(255), // batas maksimal karakter

                    // Upload file video
                    Forms\Components\FileUpload::make('video_url')
                        ->label('Upload Video')
                        ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg']) // hanya izinkan 3 format ini
                        ->disk('public')             // disimpan di disk 'public' (storage/app/public)
                        ->directory('videotron')     // masuk ke sub-folder 'videotron'
                        ->visibility('public')       // file bisa diakses lewat URL publik
                        ->fetchFileInformation(false) // skip pengecekan metadata file (mempercepat upload)
                        ->required(),

                    // Input teks berjalan (running text) saat video tayang
                    Forms\Components\Textarea::make('running_text')
                        ->label('Teks Berjalan')
                        ->placeholder('Teks yang akan berjalan saat video ini tayang...') // teks contoh abu-abu
                        ->rows(2)               // tinggi textarea 2 baris
                        ->columnSpanFull(),
                ])
                // Section ini HANYA muncul kalau field 'mode' bernilai 'single'
                ->visible(fn (Forms\Get $get) => $get('mode') === 'single'),

            // ===== BAGIAN FORM UNTUK MODE 'playlist' (3 VIDEO SEKALIGUS) =====
            Forms\Components\Section::make('Upload 3 Video Playlist')
                ->schema([
                    // --- Grup Video ke-1 ---
                    Forms\Components\Group::make([
                        Forms\Components\TextInput::make('name_1')
                            ->label('Nama Video 1')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('video_url_1')
                            ->label('Upload Video 1')
                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
                            ->disk('public')
                            ->directory('videotron')
                            ->visibility('public')
                            ->fetchFileInformation(false)
                            ->required(),
                        Forms\Components\Textarea::make('running_text_1')
                            ->label('Teks Berjalan Video 1')
                            ->default('')       // default string kosong (bukan null)
                            ->dehydrated()       // pastikan tetap dikirim walau kosong
                            ->rows(2),
                    ]),
                    // --- Grup Video ke-2 (struktur identik dengan Video 1) ---
                    Forms\Components\Group::make([
                        Forms\Components\TextInput::make('name_2')
                            ->label('Nama Video 2')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('video_url_2')
                            ->label('Upload Video 2')
                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
                            ->disk('public')
                            ->directory('videotron')
                            ->visibility('public')
                            ->fetchFileInformation(false)
                            ->required(),
                        Forms\Components\Textarea::make('running_text_2')
                            ->label('Teks Berjalan Video 2')
                            ->default('')
                            ->dehydrated()
                            ->rows(2),
                    ]),
                    // --- Grup Video ke-3 (struktur identik dengan Video 1 & 2) ---
                    Forms\Components\Group::make([
                        Forms\Components\TextInput::make('name_3')
                            ->label('Nama Video 3')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('video_url_3')
                            ->label('Upload Video 3')
                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
                            ->disk('public')
                            ->directory('videotron')
                            ->visibility('public')
                            ->fetchFileInformation(false)
                            ->required(),
                        Forms\Components\Textarea::make('running_text_3')
                            ->label('Teks Berjalan Video 3')
                            ->default('')
                            ->dehydrated()
                            ->rows(2),
                    ]),
                ])
                ->columns(3) // 3 grup video ditampilkan sejajar dalam 3 kolom
                // Section ini HANYA muncul kalau field 'mode' bernilai 'playlist'
                ->visible(fn (Forms\Get $get) => $get('mode') === 'playlist'),

            // ===== BAGIAN JADWAL TAYANG (berlaku untuk kedua mode) =====
            Forms\Components\Section::make('Jadwal Tayang')
                ->schema([
                    Forms\Components\DateTimePicker::make('start_at')
                        ->label('Mulai Tayang')
                        ->required(),
                    Forms\Components\DateTimePicker::make('end_at')
                        ->label('Selesai Tayang')
                        ->required()
                        ->after('start_at'), // validasi: end_at harus setelah start_at
                ])->columns(2), // 2 field sejajar dalam 2 kolom

            // Toggle status aktif/nonaktif videotron
            Forms\Components\Toggle::make('status')
                ->label('Aktif')
                ->required()
                // Saat form dibuka (load data lama), ubah representasi string 'online'/'offline'
                // menjadi boolean true/false supaya toggle tampil sesuai
                ->afterStateHydrated(function (Forms\Components\Toggle $component, $state): void {
                    $component->state($state === 'online');
                })
                // Saat form disubmit, ubah kembali boolean true/false
                // menjadi string 'online'/'offline' sebelum disimpan ke database
                ->dehydrateStateUsing(fn ($state) => $state ? 'online' : 'offline'),
        ]);
    }

    // Method wajib — mendefinisikan tampilan TABEL (dipakai di halaman List/index)
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Kolom nama video, bisa dicari & diurutkan
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Video')
                    ->searchable()
                    ->sortable(),

                // Kolom teks berjalan, dipotong maksimal 40 karakter biar rapi di tabel
                Tables\Columns\TextColumn::make('running_text')
                    ->label('Teks Berjalan')
                    ->limit(40)
                    ->placeholder('-'), // tampil '-' kalau datanya kosong/null

                // Kolom status, ditampilkan sebagai badge berwarna
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'online',  // hijau kalau value = 'online'
                        'danger'  => 'offline', // merah kalau value = 'offline'
                    ]),

                // Kolom mode, juga badge berwarna dengan teks yang diformat ulang
                Tables\Columns\BadgeColumn::make('mode')
                    ->label('Mode')
                    ->colors([
                        'primary' => 'single',
                        'warning' => 'playlist',
                    ])
                    ->formatStateUsing(fn ($state) => match($state) {
                        'single'   => '1 Video',           // ubah tampilan 'single' jadi lebih deskriptif
                        'playlist' => '3 Video Playlist',
                        default    => '-',
                    }),

                // Kolom urutan playlist (hanya relevan kalau mode = playlist)
                Tables\Columns\TextColumn::make('playlist_order')
                    ->label('Urutan')
                    ->placeholder('-')
                    ->sortable(),

                // Kolom jadwal mulai tayang, diformat jadi format tanggal Indonesia
                Tables\Columns\TextColumn::make('start_at')
                    ->label('Mulai Tayang')
                    ->dateTime('d M Y H:i')       // format: 09 Jul 2026 10:43
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true), // kolom ini disembunyikan default, user bisa tampilkan manual

                // Kolom jadwal selesai tayang
                Tables\Columns\TextColumn::make('end_at')
                    ->label('Selesai Tayang')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // Kolom waktu ping terakhir videotron
                Tables\Columns\TextColumn::make('last_ping')
                    ->label('Last Ping')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            // Filter dropdown di atas tabel — user bisa filter data berdasarkan mode
            ->filters([
                Tables\Filters\SelectFilter::make('mode')
                    ->label('Mode')
                    ->options([
                        'single'   => '1 Video',
                        'playlist' => '3 Video Playlist',
                    ]),
            ])
            // Daftar tombol aksi per baris data
            ->actions([

                // Tombol custom "Request" — untuk mengganti video yang sedang tayang
                Tables\Actions\Action::make('request')
                    ->label('Request')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->color('warning') // warna kuning/oranye
                    // Form yang muncul di dalam modal saat tombol ini diklik
                    ->form(fn (Videotron $record) => [
                        Forms\Components\TextInput::make('name')
                            // Label form berubah dinamis tergantung mode videotron
                            ->label($record->mode === 'playlist'
                                ? "Nama Video Ke-{$record->playlist_order} (Pengganti)"
                                : 'Nama Video Baru')
                            ->default($record->name) // isi otomatis dengan nama video saat ini
                            ->required()
                            ->maxLength(255),

                        Forms\Components\FileUpload::make('video_url')
                            ->label($record->mode === 'playlist'
                                ? "Upload Video Ke-{$record->playlist_order} (Pengganti)"
                                : 'Upload Video Pengganti')
                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
                            ->disk('public')
                            ->directory('videotron')
                            ->visibility('public')
                            ->fetchFileInformation(false)
                            ->required(),

                        Forms\Components\Textarea::make('running_text')
                            ->label('Teks Berjalan')
                            ->default($record->running_text) // isi otomatis dengan teks berjalan saat ini
                            ->rows(2),

                        Forms\Components\DateTimePicker::make('start_at')
                            ->label('Mulai Tayang')
                            ->default($record->start_at)
                            ->required(),

                        Forms\Components\DateTimePicker::make('end_at')
                            ->label('Selesai Tayang')
                            ->default($record->end_at)
                            ->required(),
                    ])
                    // Judul modal yang muncul, dinamis tergantung mode
                    ->modalHeading(fn (Videotron $record) => $record->mode === 'playlist'
                        ? "Ganti Video Ke-{$record->playlist_order}: {$record->name}"
                        : "Ganti Video: {$record->name}")
                    ->modalSubmitActionLabel('Ganti Video') // teks tombol submit di modal
                    // Fungsi yang dijalankan saat modal disubmit
                    ->action(function (Videotron $record, array $data) {

                        // Fungsi kecil untuk mengambil path file dari hasil FileUpload
                        // (FileUpload kadang mengembalikan array, kadang string langsung)
                        $resolveUpload = function (mixed $value): ?string {
                            if (is_array($value)) {
                                return array_values($value)[0] ?? null; // ambil elemen pertama array
                            }
                            return $value ?: null; // kalau string, langsung dipakai (atau null kalau kosong)
                        };

                        $videoUrl = $resolveUpload($data['video_url']);

                        // Update data videotron yang diklik dengan data baru dari form modal
                        $record->update([
                            'name'         => $data['name'],
                            'video_url'    => $videoUrl,
                            'running_text' => $data['running_text'] ?? null,
                            'start_at'     => $data['start_at'],
                            'end_at'       => $data['end_at'],
                        ]);

                        // Kalau mode-nya playlist, sinkronkan jadwal tayang
                        // ke SEMUA videotron playlist lain yang aktif (biar seragam)
                        if ($record->mode === 'playlist') {
                            Videotron::where('mode', 'playlist')
                                ->where('is_active', true)
                                ->where('id', '!=', $record->id) // kecuali dirinya sendiri
                                ->update([
                                    'start_at' => $data['start_at'],
                                    'end_at'   => $data['end_at'],
                                ]);
                        }

                        // Tampilkan notifikasi sukses ke user setelah selesai
                        Notification::make()
                            ->title('Video Berhasil Diganti!')
                            ->body("Video \"{$data['name']}\" langsung tayang di videotron.")
                            ->success()
                            ->send();
                    }),

                // Kelompokkan 3 aksi standar (View, Edit, Delete) jadi 1 tombol dropdown "..."
                // supaya tampilan tabel tidak terlalu ramai tombol
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            // Aksi massal (bulk) — bisa dipilih banyak baris sekaligus lalu jalankan aksi
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(), // hapus banyak data sekaligus
                ]),
            ]);
    }

    // Method wajib — daftar relasi yang ditampilkan sebagai tab tambahan
    // (kosong berarti tidak ada relation manager terpasang)
    public static function getRelations(): array
    {
        return [];
    }

    // Method wajib — mendaftarkan semua halaman (routing) milik resource ini
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListVideotrons::route('/'),           // halaman daftar/list
            'create' => Pages\CreateVideotron::route('/create'),    // halaman tambah data
            'view'   => Pages\ViewVideotron::route('/{record}'),    // halaman detail 1 data
            'edit'   => Pages\EditVideotron::route('/{record}/edit'), // halaman edit 1 data
        ];
    }
}
