<?php

namespace App\Filament\Resources\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RequestsRelationManager extends RelationManager
{
    protected static string $relationship = 'requests';
    protected static ?string $title = 'Request Video';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('requester_name')
                ->label('Nama Peminta')
                ->required(),

            Forms\Components\TextInput::make('video_name')
                ->label('Judul Video')
                ->required(),

            Forms\Components\FileUpload::make('video_url')
                ->label('Upload Video Request')
                ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
                ->disk('public')
                ->directory('videotron/requests')
                ->visibility('public')
                ->fetchFileInformation(false)
                ->required(),

            Forms\Components\DateTimePicker::make('play_at')
                ->label('Waktu Tayang (opsional)'),

            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Pending',
                    'playing' => 'Sedang Diputar',
                    'done' => 'Selesai',
                    'rejected' => 'Ditolak',
                ])
                ->default('pending')
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('requester_name')->label('Peminta')->searchable(),
                Tables\Columns\TextColumn::make('video_name')->label('Video')->searchable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'playing',
                        'gray' => 'done',
                        'danger' => 'rejected',
                    ]),
                Tables\Columns\TextColumn::make('play_at')->label('Jadwal Tayang')->dateTime(),
                Tables\Columns\TextColumn::make('created_at')->label('Dikirim')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'playing' => 'Sedang Diputar',
                        'done' => 'Selesai',
                        'rejected' => 'Ditolak',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Tambah Request'),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn($record) => $record->status === 'pending')
                    ->action(fn($record) => $record->update(['status' => 'playing', 'played_at' => now()])),

                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->visible(fn($record) => $record->status === 'pending')
                    ->action(fn($record) => $record->update(['status' => 'rejected'])),

                Tables\Actions\Action::make('done')
                    ->label('Selesai')
                    ->icon('heroicon-o-check-circle')
                    ->color('gray')
                    ->visible(fn($record) => $record->status === 'playing')
                    ->action(fn($record) => $record->update(['status' => 'done'])),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}

