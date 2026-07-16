{{-- resources/views/filament/videotron/request-list.blade.php --}}
<div class="divide-y divide-gray-100 dark:divide-gray-700">
    @foreach ($requests as $req)
        <div class="flex items-start gap-4 px-4 py-3">

            {{-- Status badge --}}
            <div class="mt-0.5 shrink-0">
                @if ($req->status === 'playing')
                    <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold text-green-700">
                        ▶ Sedang Tayang
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-semibold text-yellow-700">
                        ⏳ Menunggu
                    </span>
                @endif
            </div>

            {{-- Detail --}}
            <div class="flex-1 text-sm">
                <div class="font-semibold text-gray-800 dark:text-gray-100">
                    {{ $req->requester_name ?? 'Admin' }}
                </div>
                <div class="text-gray-500 dark:text-gray-400">
                    Mode: <strong>{{ $req->requested_mode === 'single' ? '1 Video' : '3 Video' }}</strong>
                    @if ($req->slot)
                        &nbsp;·&nbsp; Slot <strong>{{ $req->slot }}</strong>
                    @endif
                    @if ($req->video_url)
                        &nbsp;·&nbsp;
                        <span class="text-green-600">✔ Video tersedia</span>
                    @else
                        &nbsp;·&nbsp;
                        <span class="text-red-500">✘ Belum ada video</span>
                    @endif
                </div>
                @if ($req->note)
                    <div class="mt-0.5 italic text-gray-400">{{ $req->note }}</div>
                @endif
                <div class="mt-0.5 text-xs text-gray-400">
                    {{ $req->created_at->format('d M Y, H:i') }}
                </div>
            </div>

        </div>
    @endforeach
</div>
