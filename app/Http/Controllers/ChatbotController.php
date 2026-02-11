<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\ChatbotLog; 
use Illuminate\Support\Str;
use App\Models\Professionnel;
use App\Models\Prestation;
use App\Models\Produit;
use App\Services\ChatbotService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ChatbotController extends Controller
{
    protected $chatbotService;

    public function __construct(ChatbotService $chatbotService)
    {
        $this->chatbotService = $chatbotService;
    }

    public function ask(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'text',
                'content' => "Je n'ai pas compris votre message (vide ou trop long)."
            ]);
        }

        try {
            $message = strip_tags($request->input('message'));

            $response = $this->chatbotService->ask($message);

            if (!is_array($response)) {
                $response = ['type' => 'text', 'content' => "Erreur de format de réponse."];
            }

            return response()->json($response);

        } catch (\Exception $e) {
            Log::error("Chatbot Controller Error: " . $e->getMessage());
            
            return response()->json([
                'type' => 'text',
                'content' => "Oups, une erreur technique est survenue. (Code: 500)"
            ]);
        }
    }

    public function features(): JsonResponse
    {
        return response()->json([
            'roles' => [
                'visiteur' => [
                    'Accéder aux pages publiques',
                    'Se connecter',
                    'Faire une demande "Devenir partenaire"',
                ],
                'client' => [
                    'Accéder à son espace client',
                    'Gérer son profil',
                    'Gérer ses animaux',
                    'Réserver / consulter / annuler des rendez-vous',
                    'Consulter ses factures',
                    'Utiliser des codes promotionnels',
                    'Accéder au guide utilisateur',
                ],
                'professionnel' => [
                    'Accéder à l’espace professionnel (après validation)',
                    'Gérer l’agenda / disponibilités',
                    'Gérer les prestations',
                    'Consulter les rendez-vous',
                ],
                'admin' => [
                    'Valider les professionnels',
                    'Gérer employés et postes',
                    'Gérer la facturation (RDV, absences, journées)',
                    'Accéder aux rapports BI',
                ],
            ],
            'support_contact' => 'support@hunimalis.com',
        ]);
    }

    public function pages(): JsonResponse
    {
        return response()->json([
            'public' => [
                ['label' => 'Accueil', 'url' => '/'],
                ['label' => 'Connexion', 'url' => '/login'],
                ['label' => 'Devenir partenaire', 'url' => '/devenir-partenaire'],
            ],
            'client' => [
                ['label' => 'Profil client', 'url' => '/client/profil'],
                ['label' => 'Mes animaux', 'url' => '/client/animaux'],
                ['label' => 'Rendez-vous', 'url' => '/client/rendezvous'],
                ['label' => 'Factures', 'url' => '/client/factures'],
                ['label' => 'Guide utilisateur', 'url' => '/client/guide'],
            ],
            'professionnel' => [
                ['label' => 'Espace pro', 'url' => '/pro'],
                ['label' => 'Agenda', 'url' => '/pro/agenda'],
                ['label' => 'Prestations', 'url' => '/pro/prestations'],
                ['label' => 'Rendez-vous', 'url' => '/pro/rendezvous'],
            ],
            'admin' => [
                ['label' => 'Validation professionnels', 'url' => '/admin/validation'],
                ['label' => 'Employés', 'url' => '/admin/employes'],
                ['label' => 'Postes', 'url' => '/admin/postes'],
                ['label' => 'Facturation', 'url' => '/admin/facturation'],
                ['label' => 'Rapports BI', 'url' => '/bi-reports'],
            ],
        ]);
    }

    public function stats(): JsonResponse
    {
        return response()->json([
            'professionnels_valides' => Professionnel::where('statut_validation', 'Validé')->count(),
            'prestations_total' => Prestation::count(),
            'produits_total' => Produit::count(),
            'generated_at' => now()->toIso8601String(),
        ]);
    }
}