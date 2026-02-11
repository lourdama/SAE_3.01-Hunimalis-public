<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\Facture;
use App\Models\CodePromo;
use App\Models\Produit;
use App\Models\Prestation;
use App\Models\TypePrestation;
use App\Models\Acheter;
use App\Models\Reserver;
use App\Models\Reservation;
use App\Models\Client;
use App\Models\SousCategorieProduit;
use App\Models\ModeReglement;
use App\Models\Employe;
use App\Models\Professionnel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class FactureController extends Controller
{

    private function getLogoFile($idpro)
    {
        $directory = public_path('storage/logos');
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }
        $files = glob($directory . '/logo_' . $idpro . '.*');
        return (count($files) > 0) ? $files[0] : null;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $idPro = $user->idpro ?? $user->id;

        $query = Facture::with(['client.personne'])
                        ->where('idpro', $idPro)
                        ->orderBy('datefacture', 'desc');

        if ($search = $request->input('search')) {
            $allFactures = $query->get(); 
            $search = strtolower(trim($search));
        
            $factures = $allFactures->filter(function ($facture) use ($search) {
                $nom = strtolower($facture->client->personne->nompersonne ?? $facture->client->nompersonne ?? '');
                $prenom = strtolower($facture->client->personne->prenompersonne ?? $facture->client->prenompersonne ?? '');
                $num = (string) $facture->numfacture;
                $fullName = $prenom . ' ' . $nom; 
                $fullNameRev = $nom . ' ' . $prenom;

                return str_contains($num, $search) || 
                       str_contains($fullName, $search) || 
                       str_contains($fullNameRev, $search);
            });
        } else {
            $factures = $query->get();
        }
    
        return view('factures.index', compact('factures'));
    }

    public function create($idclient)
    {
        $lastClientId = Session::get('active_invoice_client');
        if ($lastClientId != $idclient) {
            Session::forget('lignes_facture');
            Session::forget('form_facture_data');
            Session::forget('code_promo'); 
            Session::put('active_invoice_client', $idclient);
        }

        $pro = Auth::user();
        $produits = Produit::orderBy('nomproduit')->get();
        $prestations = Prestation::orderBy('nomprestation')->get();
        $typeprestation = TypePrestation::orderBy('tpeprestation')->get(); 
        $client = Client::findOrFail($idclient);
        $categories = SousCategorieProduit::all();
        $modereglement = ModeReglement::orderBy('modereglement')->get();
        
        $lignes = Session::get('lignes_facture', []);
        $totalTTC = 0;
        
        foreach($lignes as $ligne) {
            $totalTTC += $ligne['total_ligne'];
        }

        $montantReduction = 0;
        $codePromo = Session::get('code_promo');

        if ($codePromo) {
            if ($codePromo->typepromo == 'Fixe') {
                $montantReduction = $codePromo->valeur;
            } elseif ($codePromo->typepromo == 'Pourcentage') {
                $montantReduction = $totalTTC * ($codePromo->valeur / 100);
            }
        }

        if ($montantReduction > $totalTTC) {
            $montantReduction = $totalTTC;
        }

        $totalAPayer = $totalTTC - $montantReduction;

        $formData = Session::get('form_facture_data', []);
        
        return view('factures.create', compact(
            'produits', 'prestations', 'client', 'categories', 
            'modereglement', 'typeprestation', 'totalTTC', 'lignes', 'pro', 'formData',
            'codePromo', 'montantReduction', 'totalAPayer'
        ));
    }

    public function appliquerCodePromo(Request $request)
    {
        $request->validate([
            'code_promo' => 'required|string'
        ]);

        $codeStr = $request->input('code_promo');
        $idPro = Auth::user()->idpro;

        $code = CodePromo::where('contenucode', $codeStr)
                         ->where('idpro', $idPro)
                         ->first();

        if (!$code) {
            return back()->with('error', 'Ce code promo n\'existe pas ou n\'est pas valide.');
        }

        Session::put('code_promo', $code);

        return back()->with('success', 'Code promo appliqué : ' . $code->contenucode);
    }

    public function enleverCodePromo()
    {
        Session::forget('code_promo');
        return back()->with('success', 'Code promo retiré.');
    }

    public function annuler($id)
    {
        $facture = Facture::with('client')->findOrFail($id);

        if ($facture->statutpaiement === 'Annulée') {
            return back()->with('error', 'Cette facture est déjà annulée.');
        }

        $client = $facture->client;
        
        if ($client) {
            $client->solde = ($client->solde ?? 0) + $facture->montanttotal;
            $client->save();
        }

        $facture->statutpaiement = 'Annulée';
        $facture->save();

        return back()->with('success', 'Facture annulée. Un avoir de ' . number_format($facture->montanttotal, 2) . ' € a été crédité sur le solde du client.');
    }

    public function ajouterLigne(Request $request)
    {
        $qte = $request->input('qte', 1);
        if ($request->filled('idproduit')) {
            $item = Produit::find($request->idproduit);
            $type = 'produit';
            $nom = $item->nomproduit;
            $prixHT = $item->prixht; 
            $taxe = $item->taxeapplicable ?? 20;
        } elseif ($request->filled('idprestation')) {
            $item = Prestation::find($request->idprestation);
            $type = 'prestation';
            $nom = $item->nomprestation;
            $prixHT = $item->prixht ?? $item->prixHTC ?? 0;
            $taxe = $item->taxeApplicable ?? 20;
        } else {
            return back()->with('error', 'Rien sélectionné');
        }

        $montantTaxe = $prixHT * ($taxe / 100);
        $prixTTC = $prixHT + $montantTaxe;
        $totalLigneTTC = $prixTTC * $qte;

        $nouvelleLigne = [
            'id' => $item->idproduit ?? $item->idprestation,
            'type' => $type,
            'nom' => $nom,
            'qte' => $qte,
            'pu_ht' => $prixHT,
            'pu_ttc' => $prixTTC,
            'taxe_taux' => $taxe,
            'reduction' => 0,
            'total_ligne' => $totalLigneTTC
        ];

        Session::put('form_facture_data', [
            'date_creation' => $request->input('date_creation'),
            'date_echeance' => $request->input('date_echeance'),
            'idmodereglement' => $request->input('idmodereglement'),
            'filter_category' => $request->input('filter_category'),
            'filter_type'     => $request->input('filter_type'),
        ]);

        Session::push('lignes_facture', $nouvelleLigne);
        return back();
    }

    public function viderPanier() {
        Session::forget('lignes_facture');
        return back();
    }

    public function supprimerLigne($index)
    {
        $lignes = Session::get('lignes_facture', []);
        if (isset($lignes[$index])) { unset($lignes[$index]); }
        $lignes = array_values($lignes);
        Session::put('lignes_facture', $lignes);
        return back()->with('success', 'Ligne supprimée');
    }

    public function store(Request $request) {
        $lignes = Session::get('lignes_facture', []);
        if (empty($lignes)) return back()->with('error', 'La facture ne peut pas être vide.');
        
        $formData = Session::get('form_facture_data', []);
        
        $codeString = $request->input('code_promo_actif'); 
        $codePromo = null;
        if ($codeString) {
            $codePromo = CodePromo::where('contenucode', $codeString)->first();
        }

        if ($codePromo) {
            if ($codePromo->typepromo === 'Pourcentage') {
                $multiplier = 1 - ($codePromo->valeur / 100);
                
                foreach ($lignes as $index => $ligne) {
                    $lignes[$index]['pu_ht'] = $ligne['pu_ht'] * $multiplier;
                    $lignes[$index]['total_ligne'] = $ligne['total_ligne'] * $multiplier;
                    
                    if (isset($lignes[$index]['pu_ttc'])) {
                        $lignes[$index]['pu_ttc'] = $ligne['pu_ttc'] * $multiplier;
                    }
                }
            } elseif ($codePromo->typepromo === 'Fixe') {
                $discountAmount = $codePromo->valeur;
                
                $targetIndex = null;
                $maxTotal = -1;
                foreach ($lignes as $index => $ligne) {
                    if ($ligne['total_ligne'] > $maxTotal) {
                        $maxTotal = $ligne['total_ligne'];
                        $targetIndex = $index;
                    }
                }

                if ($targetIndex !== null) {
                    if ($lignes[$targetIndex]['total_ligne'] < $discountAmount) {
                        $discountAmount = $lignes[$targetIndex]['total_ligne'];
                    }

                    $newTotalLineTTC = $lignes[$targetIndex]['total_ligne'] - $discountAmount;
                    $newUnitTTC = $newTotalLineTTC / $lignes[$targetIndex]['qte'];
                    
                    $taxRate = $lignes[$targetIndex]['taxe_taux'] / 100;
                    $newUnitHT = $newUnitTTC / (1 + $taxRate);

                    $lignes[$targetIndex]['pu_ht'] = $newUnitHT;
                    $lignes[$targetIndex]['total_ligne'] = $newTotalLineTTC;
                }
            }
        }

        $rawDateFacture = $request->input('date_creation') ?? ($formData['date_creation'] ?? now()->toDateString());
        $rawDateEcheance = $request->input('date_echeance') ?? ($formData['date_echeance'] ?? \Carbon\Carbon::parse($rawDateFacture)->addDays(30)->toDateString());

        try {
            $cDateFacture = \Carbon\Carbon::parse($rawDateFacture);
            $cDateEcheance = \Carbon\Carbon::parse($rawDateEcheance);
        } catch (\Exception $e) {
            $cDateFacture = now();
            $cDateEcheance = now()->addDays(30);
        }

        if ($cDateEcheance->lt($cDateFacture)) $cDateFacture = $cDateEcheance->copy();

        $dateFactureFinal = $cDateFacture->format('Y-m-d');
        $dateEcheanceFinal = $cDateEcheance->format('Y-m-d');

        $totalTTC = 0;
        foreach($lignes as $ligne) { $totalTTC += $ligne['total_ligne']; }

        $idpro = Auth::user()->idpro ?? Auth::user()->id; 

        $facture = Facture::create([
            'idclient' => $request->idclient,
            'datefacture' => $dateFactureFinal,
            'dateecheance' => $dateEcheanceFinal,
            'montanttotal' => $totalTTC,
            'statutpaiement' => 'En attente',
            'idmodereglement' => $request->idmodereglement ?? 1,
            'idpro' => $idpro,
        ]);

        foreach ($lignes as $ligne) {
            if ($ligne['type'] === 'produit') {
                Acheter::create([
                    'numfacture' => $facture->numfacture,
                    'idproduit' => $ligne['id'],
                    'quantiteachetee' => $ligne['qte'],
                    'prixht' => $ligne['pu_ht'], 
                    'taxeapplicable' => $ligne['taxe_taux'],
                ]);
            } elseif ($ligne['type'] === 'prestation') {
                 $employe = Employe::first(); 
                 
                 $reservation = Reservation::create([
                    'idemploye' => $employe->idemploye ?? 1,
                    'datereservation' => $dateFactureFinal,
                    'heurereservation' => now()->format('H:i:s'),
                    'statut' => 'Confirmé' 
                ]);

                Reserver::create([
                    'idclient' => $request->idclient,
                    'idreservation' => $reservation->idreservation,
                    'idprestation' => $ligne['id'],
                    'numfacture' => $facture->numfacture,
                    'quantitereserver' => $ligne['qte']
                ]);
            }
        }
        
        Session::forget('lignes_facture');
        Session::forget('form_facture_data');
        Session::forget('active_invoice_client');
        Session::forget('code_promo');
        
        return redirect()->route('factures.show', $facture->numfacture)->with('success', 'Facture créée avec succès !');
    }

    public function show($id)
    {
        $facture = Facture::with(['client.personne', 'achats.produit', 'prestation'])->findOrFail($id);
        
        if ($facture->statutpaiement === 'En attente') {
            $facture->update(['statutpaiement' => 'Non payée']);
        }
        $pro = Auth::user();
        $prestations = $facture->prestation;
        if ($prestations && !($prestations instanceof \Illuminate\Support\Collection)) {
            $prestations = collect([$prestations]);
        }
        if (!$prestations) { $prestations = collect(); }

        $montantBase = round($prestations->sum(fn($p) => (float) $p->prix_ttc), 2);
        $fraisPercent = null;
        if ($montantBase > 0) {
            if ((float) $facture->montanttotal <= 0) {
                $fraisPercent = 0;
            } else {
                $fraisPercent = round(((float) $facture->montanttotal / $montantBase) * 100, 2);
            }
        }

        $motif = null;
        if ($fraisPercent !== null) {
            if ($fraisPercent >= 99.99) $motif = 'Client absent (>15 min)';
            elseif ($fraisPercent >= 29.99) $motif = 'Annulation client < 24h';
            elseif ($fraisPercent <= 0.01) $motif = 'Annulation sans frais';
            else $motif = 'Frais d’annulation';
        }

        $logoPath = null;
        $fullPath = $this->getLogoFile($pro->idpro);
        if ($fullPath) {
            $logoPath = asset('storage/logos/' . basename($fullPath));
        }

        return view('factures.show', compact('facture', 'pro', 'montantBase', 'fraisPercent', 'motif', 'logoPath'));
    }


    public function validerPaiement(Request $request, $id)
    {
        $facture = Facture::with('client')->findOrFail($id);
        
        if ($request->has('use_solde') && $facture->client->solde > 0) {
            
            $reste_a_payer = $facture->montanttotal;
            $solde_dispo = $facture->client->solde;
            $montant_utilise_ttc = min($reste_a_payer, $solde_dispo);

            $facture->client->solde -= $montant_utilise_ttc;
            $facture->client->save();

            $facture->montanttotal -= $montant_utilise_ttc;
            
            if ($facture->montanttotal < 0) $facture->montanttotal = 0;
            
            $facture->save();
        }

        $facture->update(['statutpaiement' => 'Payé']);

        return back()->with('success', 'Paiement validé avec succès !');
    }

    public function genererPdf($id)
    {
        $facture = Facture::with(['client.personne', 'achats.produit', 'prestation', 'professionnel'])->findOrFail($id);
        
        $pro = $facture->professionnel;

        if (!$pro && $facture->idpro) {
            $pro = Professionnel::find($facture->idpro);
        }

        if (!$pro && Auth::check() && Auth::user() instanceof Professionnel) {
             $pro = Auth::user();
        }

        if (!$pro) {
             return back()->with('error', 'Impossible de trouver le professionnel associé à cette facture.');
        }

        if (empty($pro->adresserue) || empty($pro->adressecp) || empty($pro->adresseville) || empty($pro->siretpro)) {
            if (Auth::check() && Auth::id() === $pro->idpro && Auth::user() instanceof Professionnel) {
                return redirect()->route('factures.header.edit')
                    ->with('error', '⚠️ Action requise : Vos informations (Adresse ou SIRET) sont incomplètes.');
            }
        }

        if ($facture->statutpaiement === 'En attente') {
            $facture->update(['statutpaiement' => 'Non payée']);
        }

        $prestations = $facture->prestation ? (is_iterable($facture->prestation) ? $facture->prestation : collect([$facture->prestation])) : collect();
        $montantBase = round($prestations->sum(fn($p) => (float) $p->prix_ttc), 2);
        
        $fraisPercent = null;
        if ($montantBase > 0 && (float) $facture->montanttotal > 0) {
             $fraisPercent = round(((float) $facture->montanttotal / $montantBase) * 100, 2);
        }
        $motif = null;
        if ($fraisPercent !== null) {
            if ($fraisPercent >= 99.99) $motif = 'Client absent (>15 min)';
            elseif ($fraisPercent >= 29.99) $motif = 'Annulation client < 24h';
            elseif ($fraisPercent <= 0.01) $motif = 'Annulation sans frais';
            else $motif = 'Frais d’annulation';
        }

        $logoBase64 = null;
        $logoPath = $this->getLogoFile($pro->idpro);
        
        if ($logoPath && file_exists($logoPath)) {
            try {
                $type = pathinfo($logoPath, PATHINFO_EXTENSION);
                $data = file_get_contents($logoPath);
                $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            } catch (\Exception $e) {
            }
        }

        $pdf = Pdf::loadView('factures.pdf', compact('facture', 'pro', 'montantBase', 'fraisPercent', 'motif', 'logoBase64'));
        $pdf->setOptions(['isRemoteEnabled' => true, 'defaultFont' => 'sans-serif']);
        
        return $pdf->stream('facture-'.$facture->numfacture.'.pdf');
    }

    public function editHeader()
    {
        $pro = Auth::user();
        
        $logoUrl = null;
        $fullPath = $this->getLogoFile($pro->idpro);
        if ($fullPath) {
            $logoUrl = asset('storage/logos/' . basename($fullPath));
        }

        return view('factures.editheader', compact('pro', 'logoUrl'));
    }

    public function updateHeader(Request $request)
    {
        $pro = Auth::user();

        $validated = $request->validate([
            'nometablissement' => 'required|string|max:255',
            'adresserue'       => 'required|string|max:255',
            'adressecp'        => 'required|string|max:10',
            'adresseville'     => 'required|string|max:255',
            
            'emailpro'         => 'required|email:filter|max:255',
            
            'siretpro'         => ['required', 'string', 'size:14', 'regex:/^[0-9]+$/'],
            
            'telpro'           => 'nullable|string|min:10|max:20',
            
            'numtva'           => 'nullable|string|max:20',
            'logo'             => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'emailpro.email'   => "L'adresse email doit être valide (avec @ et .).",
            'siretpro.size'    => "Le SIRET doit faire 14 chiffres exactement.",
            'siretpro.regex'   => "Le SIRET ne doit contenir que des chiffres.",
            'telpro.min'       => "Le numéro de téléphone est trop court.",
        ]);

        if ($request->has('delete_logo') && $request->delete_logo == '1') {
            $currentLogo = $this->getLogoFile($pro->idpro);
            if ($currentLogo && File::exists($currentLogo)) {
                unlink($currentLogo);
            }
        }

        if ($request->hasFile('logo')) {
            $image = $request->file('logo');
            $filename = 'logo_' . $pro->idpro . '.' . $image->getClientOriginalExtension();
            $directory = public_path('storage/logos');
            
            if (!File::exists($directory)) { File::makeDirectory($directory, 0755, true); }
            $oldFiles = glob($directory . '/logo_' . $pro->idpro . '.*');
            foreach($oldFiles as $file) { if (is_file($file)) unlink($file); }

            $image->move($directory, $filename);
        }

        $dataToUpdate = collect($validated)->except(['logo', 'delete_logo'])->toArray();
        
        try {
            $pro->update($dataToUpdate);
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', "Erreur : Une information (SIRET ou Email) est déjà utilisée ou invalide.");
        }

        return redirect()->route('factures.index')
                         ->with('success', "Informations mises à jour avec succès.");
    }

    public function autocompleteAddress(Request $request)
    {
        $term = $request->get('term');
        $adresses = Client::select('adresserue as label', 'adressecp', 'adresseville')
                    ->where('adresserue', 'LIKE', '%' . $term . '%')
                    ->distinct()->take(5)->get();
        return response()->json($adresses);
    }

    public function autocompleteSiret(Request $request)
    {
        $term = $request->get('term');
        $sirets = Professionnel::select('siretpro as value')
                    ->where('siretpro', 'LIKE', $term . '%')
                    ->distinct()->take(5)->pluck('value');
        return response()->json($sirets);
    }
}