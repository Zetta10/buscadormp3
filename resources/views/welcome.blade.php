<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rhola | Descarga Música Gratis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #121212; }
        .glass-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="text-gray-200 font-sans">

    <div class="fixed inset-0 -z-10 overflow-hidden">
        <img 
            src="{{ asset('images/background.png') }}"
            class="w-full h-full object-cover opacity-30 blur-sm"
            alt="Fondo musical"
        >
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-zinc-900/80 to-zinc-900"></div>
    </div>

    <header class="p-6">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-3xl font-bold tracking-tighter text-white">
                Rho<span class="text-red-500">la</span>
            </div>
            
            <div class="flex gap-4">
                <a href="#" class="hover:text-green-500 transition"><i class="fab fa-whatsapp text-xl"></i></a>
                <a href="#" class="hover:text-blue-400 transition"><i class="fab fa-twitter text-xl"></i></a>
            </div>
        </div>
    </header>

    <section class="py-12 px-4">
        <div class="container mx-auto max-w-3xl text-center">
            <h1 class="text-4xl font-black text-white mb-8">Descargar Música MP3 Gratis</h1>
            
            <form action="{{ route('search') }}" method="GET" class="relative group">
                <input 
                    type="text" 
                    name="q" 
                    required
                    placeholder="Busca tu artista, canción o álbum..." 
                    class="w-full bg-zinc-800 border-2 border-zinc-700 py-4 px-6 pr-16 rounded-full focus:outline-none focus:border-red-500 transition-all text-lg shadow-2xl text-white"
                >
                <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 bg-red-500 hover:bg-red-600 p-3 rounded-full transition shadow-lg">
                    <i class="fas fa-search text-white"></i>
                </button>
            </form>
        </div>
    </section>

    <main class="container mx-auto px-4 pb-20 max-w-4xl">
        
        <div class="mb-12">
            <h3 class="text-xl font-semibold mb-6 flex items-center gap-2 text-white">
                <i class="fas fa-fire text-orange-500"></i> Lo más buscado por la gente
            </h3>
            
            <div class="flex flex-wrap gap-3">
                @forelse($popularSearches as $item)
                    <a href="{{ route('search', ['q' => $item->query]) }}" 
                       class="bg-white/5 hover:bg-red-600 border border-white/10 px-4 py-2 rounded-xl text-sm transition-all hover:scale-105 flex items-center gap-2">
                        <span class="text-white/30 text-xs">#</span>
                        {{ ucfirst($item->query) }}
                    </a>
                @empty
                    <p class="text-gray-500 italic">No hay búsquedas recientes aún.</p>
                @endforelse
            </div>
        </div>

        @if(session('error'))
        <div class="bg-red-900/20 border border-red-500/50 p-6 rounded-2xl text-center mb-10">
            <p class="text-red-400">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </p>
        </div>
        @endif

        <div class="glass-card p-8 rounded-3xl border border-white/5 text-center">
            <h4 class="text-white font-bold mb-2">¿Buscas música nueva?</h4>
            <p class="text-gray-400 text-sm mb-4">Explora las tendencias actuales y descarga en alta calidad 320kbps.</p>
            <a href="#" class="inline-block bg-zinc-700 hover:bg-zinc-600 text-white text-xs font-bold py-2 px-6 rounded-full transition">
                VER EL TOP 100 MÚSICA NUEVA
            </a>
        </div>

    </main>

    <footer class="border-t border-zinc-800 py-8">
        <div class="container mx-auto px-4 text-center text-gray-500 text-sm">
            <p>&copy; 2026 Rhola | Hecho con Laravel</p>
            <div class="mt-2 flex justify-center gap-6">
                <a href="#" class="hover:text-white">TOP MÚSICA</a>
                <a href="#" class="hover:text-white">ENGLISH</a>
                <a href="#" class="hover:text-white">DMCA</a>
            </div>
        </div>
    </footer>

</body>
</html>