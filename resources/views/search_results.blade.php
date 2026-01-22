<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados: {{ $query }} | Rhola</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #121212; }
        .glass-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="text-gray-200 font-sans">

    <div class="fixed inset-0 -z-10 overflow-hidden">
        <img src="{{ asset('images/background.png') }}" class="w-full h-full object-cover opacity-20 blur-sm" alt="Fondo">
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-zinc-900/80 to-zinc-900"></div>
    </div>

    <header class="p-6">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-3xl font-bold tracking-tighter text-white">
                Rho<span class="text-red-500">la</span>
            </a>
            <form action="{{ route('search') }}" method="GET" class="hidden md:block w-1/3 relative">
                <input type="text" name="q" value="{{ $query }}" class="w-full bg-zinc-800 border border-zinc-700 py-2 px-4 rounded-full focus:outline-none focus:border-red-500 text-sm">
                <button class="absolute right-3 top-2 text-zinc-500"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </header>

    <main class="container mx-auto px-4 py-10 max-w-4xl">
        <h2 class="text-2xl font-bold mb-8 text-white flex items-center gap-3">
            <i class="fas fa-search text-red-500"></i> Resultados para: <span class="text-red-500">{{ $query }}</span>
        </h2>

        <div class="grid grid-cols-1 gap-3">
            @foreach($results as $video)
            <div class="flex items-center gap-4 bg-white/5 p-4 rounded-2xl border border-white/5 hover:bg-white/10 transition-all group">
                <div class="relative overflow-hidden rounded-lg w-20 h-20 shadow-xl">
                    <img src="{{ $video['thumbnail'] }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer" onclick="playSong('{{ $video['id'] }}', '{{ addslashes($video['title']) }}')">
                        <i class="fas fa-play text-white"></i>
                    </div>
                </div>
                
                <div class="flex-1">
                    <h4 class="text-white font-semibold line-clamp-1">{{ $video['title'] }}</h4>
                    <p class="text-zinc-500 text-xs uppercase tracking-widest mt-1">Alta Calidad MP3</p>
                </div>

                <div class="flex items-center gap-2">
                    <button 
                        onclick="playSong('{{ $video['id'] }}', '{{ addslashes($video['title']) }}')"
                        class="bg-zinc-800 hover:bg-red-600 text-white w-10 h-10 rounded-full flex items-center justify-center transition shadow-lg">
                        <i class="fas fa-play text-sm"></i>
                    </button>

<button 
    onclick="downloadSong('{{ $video['id'] }}', '{{ addslashes($video['title']) }}')"
    class="bg-red-600 hover:bg-red-500 text-white w-10 h-10 rounded-full flex items-center justify-center transition shadow-lg group-hover:scale-110">
    <i class="fas fa-download text-sm"></i>
</button>                    
                </div>
            </div>
            @endforeach
        </div>
    </main>

    <div id="player-container" class="fixed bottom-0 left-0 right-0 bg-zinc-950/95 backdrop-blur-lg border-t border-red-500/50 p-4 transform translate-y-full transition-transform duration-500 z-50 shadow-2xl">
        <div class="container mx-auto flex items-center justify-between gap-4">
            
            <div class="flex items-center gap-3 w-1/3">
                <div class="bg-red-600 w-12 h-12 rounded-lg flex items-center justify-center shadow-lg">
                    <i class="fas fa-compact-disc text-white text-2xl fa-spin"></i>
                </div>
                <div class="overflow-hidden">
                    <p id="player-title" class="text-white text-sm font-bold truncate">Selecciona una canción</p>
                    <p class="text-red-500 text-xs font-bold uppercase animate-pulse">En línea</p>
                </div>
            </div>

            <div class="flex-1 flex flex-col items-center">
                <div id="player"></div> <div class="flex items-center gap-8 text-2xl">
                     <button onclick="stopSong()" class="text-zinc-500 hover:text-white transition"><i class="fas fa-stop-circle"></i></button>
                     <button onclick="togglePlay()" id="play-pause-btn" class="text-white bg-red-600 hover:bg-red-500 w-12 h-12 rounded-full flex items-center justify-center shadow-lg transition-transform hover:scale-110">
                        <i class="fas fa-pause" id="play-pause-icon"></i>
                     </button>
                     <button class="text-zinc-500 hover:text-white transition"><i class="fas fa-forward-step"></i></button>
                </div>
            </div>

            <div class="w-1/3 flex justify-end">
                <button onclick="closePlayer()" class="bg-zinc-800 text-zinc-400 hover:text-white w-10 h-10 rounded-full transition flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>

<script>
    var player = null;

    // Cargamos el API de YouTube
    var tag = document.createElement('script');
    tag.src = "https://www.youtube.com/iframe_api";
    var firstScriptTag = document.getElementsByTagName('script')[0];
    firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

    function onYouTubeIframeAPIReady() {
        console.log("YouTube API Lista");
    }

    function playSong(videoId, title) {
        const container = document.getElementById('player-container');
        const titleElement = document.getElementById('player-title');
        const icon = document.getElementById('play-pause-icon');
        
        // 1. Mostrar la barra y actualizar título
        titleElement.innerText = title;
        container.classList.remove('translate-y-full');
        icon.className = "fas fa-pause";

        // 2. DESTRUIR PLAYER ANTERIOR (Esto soluciona que siempre suene la misma)
        if (player) {
            player.destroy();
        }

        // 3. CREAR NUEVO PLAYER
        player = new YT.Player('player', {
            height: '1', // Un tamaño mínimo ayuda a evitar bloqueos de VEVO
            width: '1',
            videoId: videoId,
            playerVars: { 
                'autoplay': 1, 
                'controls': 0,
                'origin': window.location.origin 
            },
            events: {
                'onReady': onPlayerReady,
                'onStateChange': onPlayerStateChange,
                'onError': onPlayerError
            }
        });
    }

    function onPlayerReady(event) {
        event.target.playVideo();
    }

    function onPlayerError(event) {
    // Si el video da error (101/150 son restricciones de copyright)
    if (event.data == 101 || event.data == 150 || event.data == 5) {
        console.log("Video con restricciones, saltando o avisando.");
        // Opcional: Puedes ocultar la barra automáticamente
        document.getElementById('player-title').innerText = "Contenido no disponible por Copyright";
        setTimeout(() => { closePlayer(); }, 2000);
    }
}
    function onPlayerStateChange(event) {
        const icon = document.getElementById('play-pause-icon');
        if (event.data == YT.PlayerState.PLAYING) {
            icon.className = "fas fa-pause";
        } else {
            icon.className = "fas fa-play";
        }
    }

    function togglePlay() {
        if (!player) return;
        const state = player.getPlayerState();
        if (state === 1) { player.pauseVideo(); } else { player.playVideo(); }
    }

    function stopSong() { if (player) player.stopVideo(); }

    function closePlayer() {
        if (player) {
            player.stopVideo();
            player.destroy();
            player = null;
        }
        document.getElementById('player-container').classList.add('translate-y-full');
    }
    function downloadSong(videoId, title) {
    // 1. Cambiamos el texto del player para avisar al usuario
    const statusText = document.getElementById('player-status');
    if(statusText) {
        statusText.innerText = "Preparando MP3...";
        statusText.classList.add('text-green-500');
    }
    // 2. Usamos un servicio de conversión (ejemplo: mp3-now o ddownr)
    // Nota: Estos servicios externos pueden cambiar, pero este es un estándar:
    const downloadUrl = `https://loader.to/api/card/?url=https://www.youtube.com/watch?v=${videoId}&f=mp3`;
    // 3. Abrimos la descarga en una pestaña nueva
    window.open(downloadUrl, '_blank');
    // 4. Restauramos el estado después de unos segundos
    setTimeout(() => {
        if(statusText) statusText.innerText = "Reproduciendo";
    }, 3000);
}
</script>
</body>
</html>