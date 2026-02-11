<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Client;
use App\Models\Produit;
use App\Models\Acheter;
use App\Models\CodePromo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SecretaireCommandeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $statut = $request->input('statut');
        
        $proId = Auth::guard('employe')->user()->idpro;

        $query = Commande::with(['client.personne'])
            ->where('idpro', $proId) 
            ->has('lignes')
            ->orderBy('datefacture', 'desc');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('numfacture', 'like', "%{$search}%")
                  ->orWhereHas('client.personne', function($subQ) use ($search) {
                      $subQ->where('nompersonne', 'like', "%{$search}%")
                           ->orWhere('prenompersonne', 'like', "%{$search}%");
                  });
            });
        }

        if ($statut) {
            $query->where('statut_livraison', $statut);
        }

        $commandes = $query->paginate(10);

        return view('secretaire.commandes.index', compact('commandes', 'search', 'statut'));
    }

    public function create()
    {
        $clients = Client::with('personne')->get();
        return view('secretaire.commandes.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idclient' => 'required|exists:client,idclient'
        ]);

        $proId = Auth::guard('employe')->user()->idpro;

        $commande = new Commande();
        $commande->idclient = $request->idclient;
        $commande->idpro = $proId;
        $commande->datefacture = now();
        $commande->idmodereglement = 1; 
        $commande->statutpaiement = 'en_attente'; 
        $commande->statut_livraison = 'non_livree'; 
        $commande->montanttotal = 0;
        $commande->save();

        return redirect()->route('secretaire.commandes.edit', $commande->numfacture);
    }

    public function edit($id)
    {
        $proId = Auth::guard('employe')->user()->idpro;
        $commande = Commande::with(['client.personne', 'lignes.produit'])->where('idpro', $proId)->findOrFail($id);
        
        if($commande->statutpaiement == 'payee') {
            return redirect()->route('secretaire.commandes.show', $id);
        }

        $produits = Produit::where('idpro', $proId)->where('stock', '>', 0)->get();

        return view('secretaire.commandes.edit', compact('commande', 'produits'));
    }

    public function ajouterProduit(Request $request, $id)
    {
        $request->validate([
            'idproduit' => 'required|exists:produit,idproduit',
            'quantite' => 'required|integer|min:1'
        ]);

        $proId = Auth::guard('employe')->user()->idpro;
        $commande = Commande::where('idpro', $proId)->findOrFail($id);
        $produit = Produit::where('idpro', $proId)->findOrFail($request->idproduit);

        if($produit->stock < $request->quantite) {
            return back()->with('error', 'Stock insuffisant pour ce produit.');
        }

        $exist = Acheter::where('numfacture', $id)->where('idproduit', $produit->idproduit)->first();
        if($exist) {
            $exist->quantiteachetee += $request->quantite;
            $exist->save();
        } else {
            $ligne = new Acheter();
            $ligne->numfacture = $id;
            $ligne->idproduit = $produit->idproduit;
            $ligne->quantiteachetee = $request->quantite;
            $ligne->prixht = $produit->prixht;
            $ligne->taxeapplicable = $produit->taxeapplicable;
            $ligne->save();
        }

        $this->recalculerTotal($commande);

        return back()->with('success', 'Produit ajouté.');
    }

    public function supprimerProduit($id, $idproduit)
    {
        $proId = Auth::guard('employe')->user()->idpro;
        $commande = Commande::where('idpro', $proId)->findOrFail($id);
        
        Acheter::where('numfacture', $id)->where('idproduit', $idproduit)->delete();
        
        $this->recalculerTotal($commande);

        return back()->with('success', 'Produit retiré.');
    }

    public function appliquerCodePromo(Request $request, $id)
    {
        $request->validate(['code' => 'required|string']);
        $proId = Auth::guard('employe')->user()->idpro;
        $commande = Commande::where('idpro', $proId)->findOrFail($id);  
        $code = CodePromo::where('contenucode', strtoupper($request->code))
                         ->where('idpro', $proId)
                         ->first();

        if(!$code) {
            return back()->with('error', 'Code promo invalide.');
        }

        $this->recalculerTotal($commande); 
        
        $reduction = 0;
        if($code->typepromo == 'Pourcentage') {
            $reduction = $commande->montanttotal * ($code->valeur / 100);
        } else {
            $reduction = $code->valeur;
        }

        $commande->montanttotal = max(0, $commande->montanttotal - $reduction);
        $commande->save();

        return back()->with('success', 'Code promo appliqué.');
    }

    public function validerCommande($id)
    {
        $proId = Auth::guard('employe')->user()->idpro;
        $commande = Commande::where('idpro', $proId)->findOrFail($id);

        $commande->statutpaiement = 'payee';
        $commande->save();

        return redirect()->route('secretaire.commandes.show', $id)->with('success', 'Commande validée et facturée.');
    }

    private function recalculerTotal($commande)
    {
        $total = 0;
        foreach($commande->lignes as $ligne) {
            $produit = $ligne->produit;
            $prixTtc = $ligne->prixht * (1 + ($ligne->taxeapplicable / 100));
            $total += $prixTtc * $ligne->quantiteachetee;
        }
        $commande->montanttotal = $total;
        $commande->save();
    }

    public function show($id)
    {
        $proId = Auth::guard('employe')->user()->idpro;

        $commande = Commande::with(['client.personne', 'lignes.produit'])
            ->where('idpro', $proId) 
            ->findOrFail($id);

        return view('secretaire.commandes.show', compact('commande'));
    }

    public function marquerLivree($id)
    {
        DB::beginTransaction();
        try {
            $proId = Auth::guard('employe')->user()->idpro;

            $commande = Commande::with('lignes.produit')
                ->where('idpro', $proId) 
                ->lockForUpdate()
                ->findOrFail($id);

            if ($commande->statut_livraison === 'livree') {
                DB::rollBack();
                return back()->with('error', 'Cette commande est déjà livrée.');
            }

            foreach ($commande->lignes as $ligne) {
                if ($ligne->produit) {
                    $produit = $ligne->produit()->lockForUpdate()->first();
                    
                    if ($produit->stock < $ligne->quantiteachetee) {
                        DB::rollBack();
                        return back()->with('error', "Stock réel insuffisant en entrepôt pour : " . $produit->nomproduit);
                    }
                }
            }

            foreach ($commande->lignes as $ligne) {
                if ($ligne->produit) {
                    $ligne->produit->decrement('stock', $ligne->quantiteachetee);
                }
            }

            $commande->statut_livraison = 'livree';
            $commande->save();

            DB::commit();
            
            return redirect()->route('secretaire.commandes.show', $id)
                             ->with('success', 'Livraison validée et stock réel déduit.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur technique : ' . $e->getMessage());
        }
    }
}