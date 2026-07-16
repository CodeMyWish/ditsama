<?php

namespace App\Filament\Resources\VideotronRequestsResource\Pages;

use App\Filament\Resources\VideotronRequestsResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components;

class ViewVideotronRequests extends ViewRecord
{
    protected static string $resource = VideotronRequestsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->visible(fn() => $this->record->isPending()),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([

            // MODE SINGLE
            Components\Section::make('Informasi Video')
                ->schema([
                    Components\TextEntry::make('name')
                        ->label('Nama Video'),

                    Components\TextEntry::make('video_url')
                        ->label('File Video')
                        ->formatStateUsing(fn($state) => basename($state)),
                ])
                ->columns(2)
                ->visible(fn($record) => $record->mode === 'single'),

            // MODE PLAYLIST - 3 kolom sejajar
            Components\Section::make('3 Video Playlist')
                ->schema([
                    // Video 1
                    Components\Group::make([
                        Components\TextEntry::make('name')
                            ->label('Nama Video 1'),
                        Components\TextEntry::make('video_url')
                            ->label('File Video 1')
                            ->formatStateUsing(fn($state) => basename($state ?? '-')),
                    ]),

                    // Video 2
                    Components\Group::make([
                        Components\TextEntry::make('name_2')
                            ->label('Nama Video 2')
                            ->placeholder('-'),
                        Components\TextEntry::make('video_url_2')
                            ->label('File Video 2')
                            ->formatStateUsing(fn($state) => $state ? basename($state) : '-'),
                    ]),

                    // Video 3
                    Components\Group::make([
                        Components\TextEntry::make('name_3')
                            ->label('Nama Video 3')
                            ->placeholder('-'),
                        Components\TextEntry::make('video_url_3')
                            ->label('File Video 3')
                            ->formatStateUsing(fn($state) => $state ? basename($state) : '-'),
                    ]),
                ])
                ->columns(3)
                ->visible(fn($record) => $record->mode === 'playlist'),

            Components\Section::make('Jadwal Tayang')
                ->schema([
                    Components\TextEntry::make('start_at')
                        ->label('Mulai Tayang')
                        ->dateTime('d M Y H:i'),

                    Components\TextEntry::make('end_at')
                        ->label('Selesai Tayang')
                        ->dateTime('d M Y H:i'),
                ])->columns(2),

            Components\Section::make('Status')
                ->schema([
                    Components\TextEntry::make('status')
                        ->label('Status')
                        ->badge()
                        ->color(fn(string $state): string => match ($state) {
                            'pending'  => 'warning',
                            'approved' => 'success',
                            'rejected' => 'danger',
                        }),

                    Components\TextEntry::make('approvedBy.name')
                        ->label('Diproses Oleh')
                        ->placeholder('-'),

                    Components\TextEntry::make('approved_at')
                        ->label('Diproses Pada')
                        ->formatStateUsing(fn($state) => $state ? $state->format('d M Y H:i') : '-'),

                    Components\TextEntry::make('rejection_reason')
                        ->label('Alasan Penolakan')
                        ->placeholder('-')
                        ->columnSpanFull()
                        ->visible(fn($record) => $record->isRejected()),
                ])->columns(3),
        ]);
    }
}
