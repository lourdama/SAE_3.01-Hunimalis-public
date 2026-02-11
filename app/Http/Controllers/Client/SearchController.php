<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Professionnel;
use App\Models\Service;

class SearchController extends Controller
{
    public function autocomplete(Request $request)
    {
        $search = $request->get('term');
        $response = Http::get('https://api-adresse.data.gouv.fr/search/', [
            'q' => $search, 'limit' => 5, 'autocomplete' => 1
        ]);

        $results = [];
        if ($response->successful()) {
            foreach ($response->json()['features'] as $feature) {
                if (in_array($feature['properties']['type'], ['municipality', 'locality'])) {
                    $results[] = [
                        'label' => $feature['properties']['label'],
                        'value' => $feature['properties']['city'],
                    ];
                }
            }
        }
        return response()->json($results);
    }

    public function autocompleteService(Request $request)
    {
        $search = $request->get('term');

        $services = Service::where('nomservice', 'ILIKE', "%{$search}%")
                           ->select('nomservice')
                           ->distinct()
                           ->limit(5)
                           ->get();

        $results = [];
        foreach ($services as $service) {
            $results[] = [
                'label' => $service->nomservice,
                'value' => $service->nomservice
            ];
        }

        return response()->json($results);
    }

    public function index(Request $request)
    {
        $centerPoint = ['lat' => 46.603354, 'long' => 1.888334];
        $zoomLevel = 6;
        $markers = [];

        $query = Professionnel::query();

        if ($request->has('ville') && !empty($request->ville)) {
            $ville = $request->ville;
            $query->where(function($q) use ($ville) {
                $q->where('adresseville', 'ILIKE', "%{$ville}%") 
                  ->orWhere('adressecp', 'ILIKE', "%{$ville}%"); 
            });

            try {
                $response = Http::withUserAgent('HunimalisApp/1.0')
                    ->get('https://nominatim.openstreetmap.org/search', ['q' => $ville, 'format' => 'json', 'limit' => 1]);
                if (!empty($response->json())) {
                    $centerPoint = ['lat' => $response->json()[0]['lat'], 'long' => $response->json()[0]['lon']];
                    $zoomLevel = 13;
                }
            } catch (\Exception $e) {}
        }

        if ($request->has('prestation') && !empty($request->prestation)) {
            $prestation = $request->prestation;
            $query->whereHas('services', function($q) use ($prestation) {
                $q->where('nomservice', 'ILIKE', "%{$prestation}%");
            });
        }

        $pros = $query->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->where('statut_validation', 'Validé')
        ->limit(50)
        ->get();

        foreach ($pros as $pro) {
            $urlDetail = route('client.details', [
                'id' => $pro->idpro,
                'ville' => $request->ville,
                'prestation' => $request->prestation
            ]);

            $markers[] = [
                'lat' => $pro->latitude,
                'long' => $pro->longitude,
                'popup' => "<div style='text-align:center;'>
                                <b>{$pro->nometablissement}</b><br>
                                <span style='font-size:0.9em;color:#666;'>{$pro->adresserue}</span><br>
                                <a href='{$urlDetail}' style='display:inline-block;margin-top:5px;background:#2563EB;color:white;padding:2px 8px;border-radius:4px;text-decoration:none;'>Voir la fiche</a>
                            </div>",
                'title' => $pro->nometablissement
            ];
        }

        return view('clients.recherche', [
            'centerPoint' => $centerPoint,
            'zoomLevel'   => $zoomLevel,
            'markers'     => $markers,
            'pros'        => $pros,
            'searchQuery' => $request->ville,
            'serviceQuery' => $request->prestation
        ]);
    }
}