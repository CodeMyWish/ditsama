<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Videotron</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: black;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
        }

        video {
            width: 100%;
            height: 100vh;
            object-fit: cover;
            display: block;
        }

        .no-video {
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-size: 2rem;
            font-family: Arial;
        }

        #overlay {
            position: fixed;
            inset: 0;
            z-index: 999;
            cursor: pointer;
            background: transparent;
        }

        /* Running text */
        #running-text {
            position: fixed;
            bottom: 60px;
            left: 0;
            width: 100%;
            height: 50px;
            background: rgba(0, 0, 0, 0.6);
            overflow: hidden;
            z-index: 1000;
            display: flex;
            align-items: center;
        }

        #running-text span {
            display: inline-block;
            white-space: nowrap;
            color: #fff;
            font-size: 1.5rem;
            font-family: Arial, sans-serif;
            font-weight: bold;
            padding-left: 100%;
            animation: marquee 20s linear infinite;
        }

        @keyframes marquee {
            from { transform: translateX(0); }
            to   { transform: translateX(-100%); }
        }
    </style>
</head>

<body>

    @if ($videos->isEmpty())
        <div class="no-video">Tidak ada video yang ditayangkan saat ini.</div>
        <script>
            setTimeout(() => location.reload(), 30 * 1000);
        </script>
    @else
        <video autoplay playsinline id="videotron-player"></video>

        {{-- Teks berjalan, ganti sesuai video yang tayang --}}
        <div id="running-text">
            <span id="running-text-content"></span>
        </div>

        {{-- Overlay transparan untuk membantu autoplay pada beberapa browser --}}
        <div id="overlay"></div>

        <script>
            const player = document.getElementById('videotron-player');
            const overlay = document.getElementById('overlay');
            const runningTextEl = document.getElementById('running-text-content');

            const videos = @json($videos->map(fn($v) => [
                'url'  => $v->video_url,
                'text' => $v->running_text ?? '',
            ])->values());

            let current = 0;

            function setRunningText(text) {
                runningTextEl.style.animation = 'none';
                runningTextEl.textContent = text;
                void runningTextEl.offsetWidth;
                runningTextEl.style.animation = 'marquee 20s linear infinite';
            }

            function playVideo(index) {
                const video = videos[index];
                player.src = '/storage/' + video.url;
                player.load();
                player.muted = false;
                player.play().catch(() => {});
                setRunningText(video.text || '');
            }

            overlay.addEventListener('click', function() {
                player.muted = false;
                player.play();
                overlay.remove();
            }, {
                once: true
            });

            player.addEventListener('ended', function() {
                current = (current + 1) % videos.length;
                playVideo(current);
            });

            player.addEventListener('error', function() {
                console.warn('Gagal load video:', videos[current].url);
                current = (current + 1) % videos.length;
                playVideo(current);
            });

            setTimeout(() => location.reload(), 10 * 60 * 1000);

            playVideo(0);
        </script>
    @endif

</body>

</html>
