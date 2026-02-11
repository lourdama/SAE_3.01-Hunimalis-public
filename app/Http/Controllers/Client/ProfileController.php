<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\PhotoClient;
use Barryvdh\DomPDF\Facade\Pdf;

class ProfileController extends Controller
{
    public function show()
    {
        $client = Auth::guard('client')->user();
        
        $client->load([
            'personne', 
            'photos', 
            'facture', 
            'facture.produits',
            'facture.prestation',
            'animaux.espece', 
            'animaux.race', 
            'rendezVous.animal' 
        ]);
    
        $historiqueFactures = $client->facture->sortByDesc('datefacture');
        $prochainsRdv = $client->rendezVous->where('daterdv', '>=', now())->sortBy('daterdv');
        $historiqueRdv = $client->rendezVous->where('daterdv', '<', now())->sortByDesc('daterdv');

        return view('clients.profil.show', compact('client', 'prochainsRdv', 'historiqueRdv', 'historiqueFactures'));
    }

    public function edit()
    {
        return redirect()->route('client.profil.show');
    }

    public function update(Request $request)
    {
        $client = Auth::guard('client')->user();
        $personne = $client->personne;

        $request->validate([
            'prenom' => 'required|string|max:100',
            'nom'    => 'required|string|max:100',
            'tel'    => 'nullable|string|max:20',
            'rue'    => 'nullable|string|max:255',
            'cp'     => 'nullable|string|max:10',
            'ville'  => 'nullable|string|max:100',
        ]);

        if ($personne) {
            $personne->update([
                'prenompersonne' => $request->input('prenom'),
                'nompersonne'    => $request->input('nom'),
            ]);
        }

        $client->update([
            'telclient'    => $request->input('tel'),
            'adresserue'   => $request->input('rue'),
            'adressecp'    => $request->input('cp'),
            'adresseville' => $request->input('ville'),
        ]);

        return redirect()
            ->route('client.profil.show')
            ->with('success', 'Vos informations ont été mises à jour avec succès.');
    }

    public function updatePhoto(Request $request)
    {
        $client = Auth::guard('client')->user();
    
        $request->validate([
            'photo' => 'required|image|max:2048',
        ]);
    
        if ($client->photoprofil && Storage::disk('public')->exists($client->photoprofil)) {
            Storage::disk('public')->delete($client->photoprofil);
        }
    
        $file = $request->file('photo');
        $filename = 'clients/' . $client->idclient . '/profil_' . time() . '.' . $file->getClientOriginalExtension();
        
        Storage::disk('public')->put($filename, file_get_contents($file));
    
        $client->update([
            'photoprofil' => $filename,
        ]);
    
        return redirect()->route('client.profil.show')->with('success', 'Photo de profil mise à jour.');
    }

    public function storePhotos(Request $request)
    {
        $client = Auth::guard('client')->user();
        $request->validate([ 'photo' => 'required|image|max:5120' ]);
        $file = $request->file('photo');
        $path = $file->store('clients/'.$client->idclient.'/galerie', 'public');
        PhotoClient::create([ 'idclient' => $client->idclient, 'cheminphoto' => $path, 'legende' => null ]);
        return redirect()->route('client.profil.show')->with('success', 'Photo ajoutée à la galerie.');
    }
    
    public function destroyPhoto($idphotoclient)
    {
        $client = Auth::guard('client')->user();
        $photo = PhotoClient::where('idphotoclient', $idphotoclient)
            ->where('idclient', $client->idclient)->firstOrFail();
        if ($photo->cheminphoto && Storage::disk('public')->exists($photo->cheminphoto)) {
            Storage::disk('public')->delete($photo->cheminphoto);
        }
        $photo->delete();
        return redirect()->route('client.profil.show')->with('success', 'Photo supprimée de la galerie.');
    }

    public function exportData()
    {
        $client = Auth::guard('client')->user();
        
        $client->load([
            'personne', 'photos', 'rendezVous', 
            'facture.produits', 'facture.prestation', 
            'animaux.race', 'animaux.espece'
        ]);

        $client->setRelation('facture', $client->facture->sortByDesc('datefacture'));

        $pdf = Pdf::loadView('clients.profil.pdf_export', compact('client'));
        
        $pdf->setOptions(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

        return $pdf->download('mes_donnees_hunimalis_' . date('Y-m-d') . '.pdf');
    }

    public function requestDelete()
    {
        $client = Auth::guard('client')->user();
        $filePath = 'rgpd_requests.json';
        $requests = Storage::exists($filePath) ? json_decode(Storage::get($filePath), true) : [];
        $alreadyRequested = collect($requests)->contains('id', $client->idclient);

        if (!$alreadyRequested) {
            $requests[] = [
                'id' => $client->idclient,
                'nom' => $client->personne->prenompersonne . ' ' . $client->personne->nompersonne,
                'email' => $client->email,
                'date' => now()->format('d/m/Y H:i'),
                'motif' => 'Demande client via espace personnel'
            ];
            Storage::put($filePath, json_encode($requests, JSON_PRETTY_PRINT));
        }
        return back()->with('success', 'Votre demande de suppression a été transmise à notre secrétariat.');
    }
}