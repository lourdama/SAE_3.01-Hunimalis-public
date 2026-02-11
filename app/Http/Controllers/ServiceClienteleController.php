<?php

namespace App\Http\Controllers;

use App\Models\Professionnel;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use App\Mail\CreationCompteValideeMail;
use App\Mail\CreationCompteRefuseeMail;
use App\Services\SmsService;

class ServiceClienteleController extends Controller
{
    public function index()
    {
        $prosEnAttente = Professionnel::where('statut_creation', 'En attente')
            ->orderBy('idpro', 'desc')
            ->get();

        return view('service_clientele.validation.index', compact('prosEnAttente'));
    }

    public function valider($id, SmsService $smsService)
    {
        $pro = Professionnel::findOrFail($id);

        if (empty($pro->latitude) || empty($pro->longitude) || $pro->latitude == 0) {
            
            $adresseComplete = $pro->adresserue . ' ' . $pro->adressecp . ' ' . $pro->adresseville . ', France';
            
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'HunimalisAppAdmin/1.0'
                ])->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $adresseComplete,
                    'format' => 'json',
                    'limit' => 1
                ]);

                $data = $response->json();

                if ($response->successful() && !empty($data)) {
                    $pro->latitude = $data[0]['lat'];
                    $pro->longitude = $data[0]['lon'];
                } else {
                    return redirect()->back()->with(
                        'error', 
                        "IMPOSSIBLE DE VALIDER : L'adresse du professionnel est introuvable par le GPS ($adresseComplete). Veuillez modifier son adresse avant de valider."
                    );
                }

            } catch (\Exception $e) {
                return redirect()->back()->with('error', "Erreur technique GPS : " . $e->getMessage());
            }
        }

        $pro->update([
            'statut_creation'   => 'Validé', 
            'statut_validation' => 'Valide',  
            'date_validation'   => now(),     
            'latitude'          => $pro->latitude, 
            'longitude'         => $pro->longitude
        ]);

        if (!empty($pro->emailpro)) {
            try {
                Mail::to($pro->emailpro)->send(new CreationCompteValideeMail($pro));
            } catch (\Exception $e) {
            }
        }

        if (!empty($pro->telpro)) {
            try {
                $smsService->envoyerSmsValidation(
                    $pro->telpro,
                    "Bonjour {$pro->prenompro} {$pro->nompro}, votre demande de création de compte Hunimalis a été validée. Vous pouvez maintenant vous connecter à votre espace professionnel."
                );
            } catch (\Exception $e) {
            }
        }

        return redirect()->back()->with(
            'success',
            'Le compte professionnel a été validé avec succès (Coordonnées GPS vérifiées).'
        );
    }

    public function refuser($id, SmsService $smsService)
    {
        $pro = Professionnel::findOrFail($id);

        $pro->update([
            'statut_creation' => 'Refusé',
        ]);

        if (!empty($pro->emailpro)) {
            Mail::to($pro->emailpro)->send(new CreationCompteRefuseeMail($pro));
        }

        if (!empty($pro->telpro)) {
            $smsService->envoyerSmsRefus(
                $pro->telpro,
                "Bonjour {$pro->prenompro} {$pro->nompro}, votre demande de création de compte Hunimalis a été refusée. Pour plus d'informations, veuillez contacter le service clientèle."
            );
        }

        return redirect()->back()->with(
            'success',
            'La demande de création de compte a été refusée et le mail + SMS ont été envoyés.'
        );
    }
}