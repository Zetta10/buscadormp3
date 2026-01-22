<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Search;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function home()
{
    // Obtenemos los datos de la tabla que acabamos de probar en Tinker
    $popularSearches = \App\Models\Search::orderBy('count', 'desc')
                        ->take(15)
                        ->get();
    // Pasamos los datos a la vista 'welcome'
    return view('welcome', compact('popularSearches'));
}

public function index(Request $request)
{
    $query = $request->input('q');
    if (!$query || strlen($query) < 3) return redirect()->route('home');

    // Guardar en historial (lo que ya tenías)
    try {
        \App\Models\Search::updateOrCreate(
            ['query' => strtolower(trim($query))],
            ['count' => \DB::raw('count + 1')]
        );
    } catch (\Exception $e) {}

    // SCRAPING MEJORADO
    try {
        $response = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0 Safari/537.36'
        ])->withoutVerifying()->get("https://www.youtube.com/results?search_query=" . urlencode($query) . "&sp=EgIQAQ%253D%253D");

        $html = $response->body();

        // Buscamos el bloque JSON donde YouTube guarda los datos de los videos
        preg_match('/ytInitialData = (\{.*?\});/', $html, $script);
        
        $results = [];
        if (isset($script[1])) {
            $data = json_decode($script[1], true);
            
            // Navegamos en el JSON de YouTube (Ruta estándar de la web)
            $contents = $data['contents']['twoColumnSearchResultsRenderer']['primaryContents']['sectionListRenderer']['contents'][0]['itemSectionRenderer']['contents'] ?? [];

            foreach ($contents as $item) {
                if (isset($item['videoRenderer'])) {
                    $video = $item['videoRenderer'];
                    $videoId = $video['videoId'];
                    $title = $video['title']['runs'][0]['text'];
                    
                    // FILTRO DE COPYRIGHT / OFICIALES
                    // Si el canal tiene la palabra "VEVO" o "Topic", solemos tener problemas de bloqueo
                    $channelName = $video['ownerText']['runs'][0]['text'] ?? '';
                    if (str_contains(strtolower($channelName), 'vevo') || str_contains(strtolower($channelName), 'topic')) {
                        continue; // Saltamos este video para evitar bloqueos de reproducción
                    }

                    $results[] = [
                    'id' => $videoId,
                    'title' => $title,
                    'thumbnail' => "https://i.ytimg.com/vi/{$videoId}/mqdefault.jpg",
                    'url' => "https://www.youtube.com/watch?v={$videoId}" // Agregamos la URL completa
];
                }
                if (count($results) >= 15) break;
            }
        }
    } catch (\Exception $e) { $results = []; }

    return view('search_results', compact('results', 'query'));
}
}
