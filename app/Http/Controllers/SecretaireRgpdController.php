<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Client;

class SecretaireRgpdController extends Controller
{
    private $filePath = 'rgpd_requests.json';

    public function index()
    {
        $requests = Storage::exists($this->filePath) ? json_decode(Storage::get($this->filePath), true) : [];
        return view('secretaire.rgpd.index', compact('requests'));
    }

    public function delete($id)
    {
        try {
            DB::beginTransaction();

            $client = Client::findOrFail($id);

            $hasAccountingData = $client->facture()->exists() || $client->commandes()->exists();

            if ($hasAccountingData) {
                $this->cleanClientData($client);

                if ($client->personne) {
                    $client->personne->update([
                        'nompersonne' => 'ANONYME',
                        'prenompersonne' => 'Client #' . $client->idclient,
                    ]);
                }
                $client->update([
                    'email' => 'deleted_' . $client->idclient . '_' . Str::random(5) . '@hunimalis.anonyme',
                    'telclient' => null,
                    'adresserue' => null,
                    'adressecp' => null,
                    'adresseville' => null,
                    'adressepays' => null,
                    'mdp' => bcrypt(Str::random(20)),
                    'photoprofil' => null
                ]);

                $message = "Le client possédait des factures. Il a été ANONYMISÉ (Données personnelles effacées) mais les factures sont conservées.";

            } else {
                $this->cleanClientData($client);
                $client->delete(); 
                
                $message = "Le client et toutes ses données ont été DÉFINITIVEMENT SUPPRIMÉS.";
            }
            $this->removeRequestFromJson($id);

            DB::commit();

            return back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors du traitement : ' . $e->getMessage());
        }
    }
    private function cleanClientData($client)
    {
        foreach($client->photos as $photo) {
            if($photo->cheminphoto) Storage::disk('public')->delete($photo->cheminphoto);
            $photo->delete();
        }
        if($client->photoprofil) Storage::disk('public')->delete($client->photoprofil);
        if(method_exists($client, 'rendezVous')) {
            foreach($client->rendezVous as $rdv) {
                try {
                    $rdv->delete();
                } catch(\Exception $e) {
                }
            }
        }

        foreach($client->animaux as $animal) {
            $animal->taillePelages()->detach(); 
            $animal->behaviors()->detach();
            DB::table('historiquemesuresanimal')->where('idanimal', $animal->idanimal)->delete();
            $animal->delete();
        }
    }

    public function reject($id)
    {
        $this->removeRequestFromJson($id);
        return back()->with('info', 'Demande ignorée.');
    }

    private function removeRequestFromJson($id)
    {
        $requests = Storage::exists($this->filePath) ? json_decode(Storage::get($this->filePath), true) : [];
        $newRequests = array_filter($requests, fn($r) => $r['id'] != $id);
        Storage::put($this->filePath, json_encode(array_values($newRequests), JSON_PRETTY_PRINT));
    }
}