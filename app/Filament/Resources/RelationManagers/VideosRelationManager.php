<?php

namespace App\Filament\Resources\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class VideosRelationManager extends RelationManager
{
    protected static string $relationship = 'videos';
    protected static ?string $title = 'Daftar Video';

    public function form(Form $form): Form
    {
        // Cek mode channel untuk batasi jumlah video
        $channel = $this->getOwnerRecord();
        $maxVideos = $channel->mode === 'playlist' ? 3 : 1;

        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Video')
                ->required()
                ->maxLength(255),

            Forms\Components\FileUpload::make('video_url')
                ->label('Upload Video')
                ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
                ->disk('public')
                ->directory('videotron/videos')
                ->visibility('public')
                ->fetchFileInformation(false)
                ->required(),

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

            Forms\Components\TextInput::make('order')
                ->label('Urutan')
                ->numeric()
                ->default(0)
                ->visible(fn() => $channel->mode === 'playlist')
                ->helperText('Urutan tampil dalam playlist (0, 1, 2)'),

            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'online' => 'Online',
                    'offline' => 'Offline',
                ])
                ->default('online')
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('order')
            ->columns([
                Tables\Columns\TextColumn::make('order')->label('#')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Nama Video')->searchable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors(['success' => 'online', 'danger' => 'offline']),
                Tables\Columns\TextColumn::make('start_at')->label('Mulai')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('end_at')->label('Selesai')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('last_ping')->label('Last Ping')->dateTime()->sortable(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->before(function (array $data) {
                        $channel = $this->getOwnerRecord();
                        $maxVideos = $channel->mode === 'playlist' ? 3 : 1;
                        $count = $channel->videos()->count();
                        if ($count >= $maxVideos) {
                            \Filament\Notifications\Notification::make()
                                ->title("Maksimal {$maxVideos} video untuk mode " . ucfirst($channel->mode))
                                ->danger()
                                ->send();
                            $this->halt();
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
