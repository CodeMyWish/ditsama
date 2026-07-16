<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            📺 Siaran Videotron Hari Ini
        </x-slot>

        @if($videos->isEmpty())
            <div class="flex items-center gap-3 p-4 rounded-lg bg-gray-100 dark:bg-gray-800">
                <x-heroicon-o-signal-slash class="w-6 h-6 text-gray-400" />
                <span class="text-gray-500 dark:text-gray-400">Tidak ada video yang sedang tayang saat ini.</span>
            </div>
        @else
            <div class="mb-3 flex items-center gap-2">
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-medium
                    {{ $mode === 'single' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300' : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300' }}">
                    <span class="w-2 h-2 rounded-full animate-pulse {{ $mode === 'single' ? 'bg-blue-500' : 'bg-yellow-500' }}"></span>
                    {{ $mode === 'single' ? 'Mode: 1 Video Berulang' : 'Mode: 3 Video Playlist' }}
                </span>
            </div>

            <div class="grid gap-4 {{ $videos->count() > 1 ? 'grid-cols-1 md:grid-cols-3' : 'grid-cols-1 md:grid-cols-2' }}">
                @foreach($videos as $video)
                    <div class="rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                        <div class="bg-black aspect-video flex items-center justify-center">
                            <video
                                src="{{ asset('storage/' . $video->video_url) }}"
                                class="w-full h-full object-cover"
                                muted
                                autoplay
                                loop
                                playsinline>
                            </video>
                        </div>

                        <div class="p-3 bg-white dark:bg-gray-900">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-semibold text-sm text-gray-800 dark:text-gray-200">
                                    {{ $video->name }}
                                </span>
                                @if($video->playlist_order)
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-500">
                                        Urutan {{ $video->playlist_order }}
                                    </span>
                                @endif
                            </div>

                            @if($video->running_text)
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 truncate">
                                    🗒 {{ $video->running_text }}
                                </p>
                            @endif

                            <div class="mt-2 grid grid-cols-2 gap-1 text-xs text-gray-400">
                                <span>▶ {{ $video->start_at?->format('d M H:i') }}</span>
                                <span>⏹ {{ $video->end_at?->format('d M H:i') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
