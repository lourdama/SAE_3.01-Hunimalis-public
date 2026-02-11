<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Client;
use App\Models\Animal;
use App\Models\Facture; 
use App\Models\Produit;
use App\Models\Employe;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {

        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        
        $user = Auth::user();
        $proId = $user->idpro ?? $user->id;
        
        $nbEmployes = Employe::where('idpro', $proId)->count();

        $nbProduits = Produit::where('idpro', $proId)->count(); 

        $nbClients = Client::whereHas('professionnels', function($q) use ($proId) {
            $q->where('client_pro.idpro', $proId);
        })->count();

        $nbAnimaux = Animal::whereHas('client', function($clientQ) use ($proId) {
            $clientQ->whereHas('professionnels', function($proQ) use ($proId) {
                $proQ->where('client_pro.idpro', $proId);
            });
        })->count();

        $prestationsJour = Reservation::query()
            ->join('employe', 'reservation.idemploye', '=', 'employe.idemploye')
            ->where('employe.idpro', $proId)
            ->whereDate('reservation.datereservation', '=', $today->toDateString())
            ->where('reservation.statut', '!=', 'ANNULE')
            ->count();

        $recettesJour = Facture::where('idpro', $proId)
            ->whereDate('datefacture', $today)
            ->where('statutpaiement', 'Payé')
            ->sum('montanttotal');

        $recettesMois = Facture::where('idpro', $proId)
            ->whereBetween('datefacture', [$startOfMonth, $endOfMonth])
            ->where('statutpaiement', 'Payé')
            ->sum('montanttotal');

        $derniersClients = Client::join('facture', 'client.idclient', '=', 'facture.idclient')
            ->where('facture.idpro', $proId)
            ->orderBy('facture.datefacture', 'desc')
            ->select('client.*', 'facture.datefacture') 
            ->get() 
            ->unique('idclient') 
            ->take(5);

        $graphData = Facture::selectRaw('datefacture as date, SUM(montanttotal) as total')
            ->where('idpro', $proId)
            ->whereBetween('datefacture', [$startOfMonth, $endOfMonth])
            ->where('statutpaiement', 'Payé')
            ->groupBy('datefacture')
            ->orderBy('datefacture')
            ->get();

        $chartLabels = $graphData->pluck('date');
        $chartValues = $graphData->pluck('total');

        return view('dashboard', compact(
            'nbEmployes', 'nbClients', 'nbAnimaux', 'nbProduits',
            'prestationsJour', 'recettesJour', 'recettesMois', 
            'derniersClients', 'chartLabels', 'chartValues'
        ));
    }
}