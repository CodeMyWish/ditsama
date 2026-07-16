<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VideotronRequestsResource\Pages;
use App\Models\Videotron;
use App\Models\VideotronRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;


class VideotronRequestsResource extends Resource
{
    protected static ?string $model = VideotronRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Videotron';
    protected static ?string $navigationLabel = 'Request Mode Penayangan';
     protected static ?string $title = 'Reques Mode Penayangan';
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

    public static function form(Form $form): Form
    {
        return $form->schema([

            // Pilihan Mode
            Forms\Components\Radio::make('mode')
                ->label('Mode Tampil')
                ->options([
                    'single' => '1 Video Berulang',
                    'playlist' => '3 Video Berulang',
                ])
                ->default('single')
                ->required()
                ->live()
                ->inline()
                ->columnSpanFull(),

            // MODE SINGLE
            Forms\Components\Section::make('Informasi Video')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Video')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\FileUpload::make('video_url')
                        ->label('Upload Video')
                        ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
                        ->disk('public')
                        ->directory('videotron-requests')
                        ->visibility('public')
                        ->fetchFileInformation(false)
                        ->required(),

                    Forms\Components\Textarea::make('running_text')
                        ->label('Teks Berjalan')
                        ->placeholder('Teks yang akan berjalan saat video ini tayang...')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->visible(fn(Forms\Get $get) => $get('mode') === 'single'),

            // MODE PLAYLIST - 3 video sejajar
            Forms\Components\Section::make('Upload 3 Video Playlist')
                ->schema([
                    Forms\Components\Group::make([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Video 1')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('video_url')
                            ->label('Upload Video 1')
                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
                            ->disk('public')
                            ->directory('videotron-requests')
                            ->visibility('public')
                            ->fetchFileInformation(false)
                            ->required(),
                        Forms\Components\Textarea::make('running_text')
                            ->label('Teks Berjalan Video 1')
                            ->rows(2),
                    ]),
                    Forms\Components\Group::make([
                        Forms\Components\TextInput::make('name_2')
                            ->label('Nama Video 2')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('video_url_2')
                            ->label('Upload Video 2')
                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
                            ->disk('public')
                            ->directory('videotron-requests')
                            ->visibility('public')
                            ->fetchFileInformation(false)
                            ->required(),
                        Forms\Components\Textarea::make('running_text_2')
                            ->label('Teks Berjalan Video 2')
                            ->rows(2),
                    ]),
                    Forms\Components\Group::make([
                        Forms\Components\TextInput::make('name_3')
                            ->label('Nama Video 3')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('video_url_3')
                            ->label('Upload Video 3')
                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
                            ->disk('public')
                            ->directory('videotron-requests')
                            ->visibility('public')
                            ->fetchFileInformation(false)
                            ->required(),
                        Forms\Components\Textarea::make('running_text_3')
                            ->label('Teks Berjalan Video 3')
                            ->rows(2),
                    ]),
                ])
                ->columns(3)
                ->visible(fn(Forms\Get $get) => $get('mode') === 'playlist'),

            // Jadwal & Status
            Forms\Components\Section::make('Jadwal Tayang')
                ->schema([
                    Forms\Components\DateTimePicker::make('start_at')
                        ->label('Mulai Tayang')
                        ->required(),
                    Forms\Components\DateTimePicker::make('end_at')
                        ->label('Selesai Tayang')
                        ->required()
                        ->after('start_at'),
                ])->columns(2),

            Forms\Components\Section::make('Status Request')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'pending' => 'Pending',
                            'approved' => 'Approved',
                            'rejected' => 'Rejected',
                        ])
                        ->default('pending')
                        ->disabled()
                        ->dehydrated(),

                    Forms\Components\Textarea::make('rejection_reason')
                        ->label('Alasan Penolakan')
                        ->nullable()
                        ->visible(fn($record) => $record?->isRejected()),
                ])->visibleOn('view'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Video')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('mode')
                    ->label('Mode')
                    ->colors([
                        'primary' => 'single',
                        'warning' => 'playlist',
                    ])
                    ->formatStateUsing(fn($state) => match ($state) {
                        'single' => '1 Video',
                        'playlist' => '3 Video',
                        default => '-',
                    }),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('start_at')
                    ->label('Mulai Tayang')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_at')
                    ->label('Selesai Tayang')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('approvedBy.name')
                    ->label('Diproses Oleh')
                    ->placeholder('-')
                    ->sortable(),

                Tables\Columns\TextColumn::make('approved_at')
                    ->label('Diproses Pada')
                    ->formatStateUsing(fn($state) => $state ? $state->format('d M Y H:i') : '-')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
                Tables\Filters\SelectFilter::make('mode')
                    ->label('Mode')
                    ->options([
                        'single' => '1 Video',
                        'playlist' => '3 Video',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn(VideotronRequest $record) => $record->isPending())
                    ->requiresConfirmation()
                    ->modalHeading('Approve Request')
                    ->modalDescription('Request ini akan di-approve. Video akan langsung tampil di videotron dan menggantikan yang sebelumnya.')
                    ->modalSubmitActionLabel('Ya, Approve')
                    ->action(function (VideotronRequest $record) {
                        $record->update([
                            'status' => 'approved',
                            'approved_by' => Auth::id(),
                            'approved_at' => now(),
                        ]);

                        if ($record->isSingle()) {
                            // Nonaktifkan semua videotron yang aktif
                            Videotron::where('is_active', true)->update(['is_active' => false]);

                            Videotron::create([
                                'name' => $record->name,
                                'video_url' => $record->video_url,
                                'running_text' => $record->running_text,
                                'mode' => 'single',
                                'is_active' => true,
                                'status' => 'online',
                                'start_at' => $record->start_at,
                                'end_at' => $record->end_at,
                                'last_ping' => now(),
                            ]);
                        } else {
                            // Playlist — hapus playlist lama, buat 3 baru
                            Videotron::where('mode', 'playlist')->delete();
                            Videotron::where('is_active', true)->update(['is_active' => false]);

                            $videos = [
                                1 => ['name' => $record->name, 'url' => $record->video_url, 'text' => $record->running_text],
                                2 => ['name' => $record->name_2, 'url' => $record->video_url_2, 'text' => $record->running_text_2],
                                3 => ['name' => $record->name_3, 'url' => $record->video_url_3, 'text' => $record->running_text_3],
                            ];

                            foreach ($videos as $order => $video) {
                                Videotron::create([
                                    'name' => $video['name'],
                                    'video_url' => $video['url'],
                                    'running_text' => $video['text'],
                                    'mode' => 'playlist',
                                    'is_active' => true,
                                    'playlist_order' => $order,
                                    'status' => 'online',
                                    'start_at' => $record->start_at,
                                    'end_at' => $record->end_at,
                                    'last_ping' => now(),
                                ]);
                            }
                        }

                        Notification::make()
                            ->title('Request Approved!')
                            ->body("Video \"{$record->name}\" berhasil ditambahkan ke Videotron.")
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn(VideotronRequest $record) => $record->isPending())
                    ->form([
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Alasan Penolakan')
                            ->required()
                            ->placeholder('Tuliskan alasan penolakan request ini...'),
                    ])
                    ->modalHeading('Reject Request')
                    ->modalSubmitActionLabel('Ya, Reject')
                    ->action(function (VideotronRequest $record, array $data) {
                        $record->update([
                            'status' => 'rejected',
                            'rejection_reason' => $data['rejection_reason'],
                            'approved_by' => Auth::id(),
                            'approved_at' => now(),
                        ]);

                        Notification::make()
                            ->title('Request Ditolak')
                            ->body("Video \"{$record->name}\" telah ditolak.")
                            ->warning()
                            ->send();
                    }),

                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make()
                        ->visible(fn(VideotronRequest $record) => $record->isPending()),
                    Tables\Actions\DeleteAction::make(),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVideotronRequests::route('/'),
            'create' => Pages\CreateVideotronRequests::route('/create'),
            'view' => Pages\ViewVideotronRequests::route('/{record}'),
            'edit' => Pages\EditVideotronRequests::route('/{record}/edit'),
        ];
    }
}
