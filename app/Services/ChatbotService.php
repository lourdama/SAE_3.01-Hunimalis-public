<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use OpenAI;
use Illuminate\Support\Facades\Session;
use App\Models\Produit;

class ChatbotService
{
    private $client;

    public function __construct()
    {
        $apiKey = env('OPENAI_API_KEY');
        if ($apiKey) {
            $this->client = OpenAI::client($apiKey);
        }
    }

    /**
     * Point d'entrée appelé par ton controller.
     * Retour attendu par le front:
     * - ['type' => 'html', 'content' => '<p>...</p>']
     * - ['type' => 'redirect', 'url' => '/...', 'content' => '...']
     */
    public function ask(string $userMessage): array
    {
        $userMessage = trim(strip_tags($userMessage));
    
        if ($userMessage === '') {
            return ['type' => 'text', 'content' => "Je n'ai pas reçu de message 🤔"];
        }
    
        // On calcule le contexte AVANT toute logique
        $ctx = $this->resolveContext();
    
        // --- CONTEXTE CONVERSATION (SESSION) ---
        // On isole chaque utilisateur : si connecté => id, sinon => id de session (visiteur)
        $scopeId = ($ctx['id'] ?? 0);
        if ($scopeId === 0) {
            $scopeId = session()->getId();
        }
    
        $sessionKeyHistory = 'chatbot.history.' . ($ctx['role'] ?? 'visiteur') . '.' . $scopeId;

        $sessionKeyHistory = 'chatbot.history.' . ($ctx['role'] ?? 'visiteur') . '.' . $scopeId;
        $history = Session::get($sessionKeyHistory, []);
        
        $sessionKeyLastEntity = 'chatbot.last_entity.' . ($ctx['role'] ?? 'visiteur') . '.' . $scopeId;
        $lastEntity = Session::get($sessionKeyLastEntity, null);
        
        $sessionKeyLastProduct = 'chatbot.last_product.' . ($ctx['role'] ?? 'visiteur') . '.' . $scopeId;
        $lastProduct = Session::get($sessionKeyLastProduct, null);
        
        $sessionKeyAwaitAdd = 'chatbot.await_add_to_cart.' . ($ctx['role'] ?? 'visiteur') . '.' . $scopeId;
        $awaitAddToCart = (bool) Session::get($sessionKeyAwaitAdd, false);

        // Helper: sauvegarder une réponse assistant dans l'historique
        $saveAssistant = function (string $content) use (&$history, $sessionKeyHistory) {
            $history[] = ['role' => 'assistant', 'content' => $content];
            $history = array_slice($history, -10);
            \Illuminate\Support\Facades\Session::put($sessionKeyHistory, $history);
        };
    
        // On ajoute le message utilisateur dans l'historique
        $history[] = ['role' => 'user', 'content' => $userMessage];
        $history = array_slice($history, -10);
        \Illuminate\Support\Facades\Session::put($sessionKeyHistory, $history);
    
        $lower = mb_strtolower(trim($userMessage));

        $intentHints = [];
    
        // --- COMMANDE FRONT : add_to_cart:<id> ---
        if (preg_match('/^add_to_cart\s*:\s*(\d+)$/i', trim($userMessage), $m)) {
            $idProduit = (int) $m[1];

            $toolResult = $this->executeTool('add_to_cart', [
                'idproduit' => $idProduit,
                'quantity' => 1,
            ], $ctx);

            if (!empty($toolResult['need_login'])) {
                return [
                    'type' => 'action',
                    'content' => $toolResult['error'] ?? "Veuillez vous connecter.",
                    'actions' => [
                        ['label' => 'Connexion client', 'url' => '/client/login', 'style' => 'primary'],
                    ],
                ];
            }

            return [
                'type' => 'action',
                'content' => "Ajouté au panier ✅",
                'actions' => [
                    ['label' => 'Voir le panier', 'url' => '/client/panier', 'style' => 'primary'],
                    ['label' => 'Continuer mes achats', 'url' => '/client/boutique', 'style' => 'secondary'],
                ],
            ];
        }

        // --- INTENT: produit similaire => repartir du dernier produit trouvé ---
        if ((str_contains($lower, 'similaire') || str_contains($lower, 'équivalent') || str_contains($lower, 'equivalent'))
        && is_array($lastEntity) && ($lastEntity['type'] ?? null) === 'product' && !empty($lastEntity['name'])) {

        // On force une nouvelle recherche basée sur le nom du dernier produit
        $intentHints[] = "L'utilisateur veut un produit SIMILAIRE. Utilise search_produits avec un terme proche de : " . $lastEntity['name'] . " (sans reprendre les factures/rdv/animaux).";
        }

        // --- INTENT: "article" / "fiche" => se baser sur le dernier objet trouvé ---
        if ((str_contains($lower, 'article') || str_contains($lower, 'fiche')) && is_array($lastEntity) && !empty($lastEntity['type']) && !empty($lastEntity['id'])) {

            if ($lastEntity['type'] === 'pro') {
                $resp = [
                    'type' => 'action',
                    'content' => "<p>Voici la fiche du professionnel <strong>" . ($lastEntity['name'] ?? '') . "</strong> 🙂</p>",
                    'actions' => [
                        ['label' => 'Voir la fiche professionnelle', 'url' => '/client/details?id=' . (int)$lastEntity['id'], 'style' => 'primary'],
                    ],
                ];
                return $resp;
            }

            if ($lastEntity['type'] === 'product') {
                $resp = [
                    'type' => 'action',
                    'content' => "<p>Voici la fiche du produit <strong>" . ($lastEntity['name'] ?? '') . "</strong> 🙂</p>",
                    'actions' => [
                        ['label' => 'Voir la fiche produit', 'url' => '/client/produit?id=' . (int)$lastEntity['id'], 'style' => 'primary'],
                    ],
                ];
                return $resp;
            }
        }

        // --- INTENT: FICHE / SOCIÉTÉ / PRO ---
        $proHints = ['professionnel', 'pro', 'salon', 'société', 'societe', 'entreprise', 'fiche', 'établissement', 'etablissement'];

        $wantsPro = false;
        foreach ($proHints as $kw) {
            if (str_contains($lower, $kw)) { $wantsPro = true; break; }
        }

        if ($wantsPro) {
            $intentHints[] = "Cette demande concerne un PROFESSIONNEL / SOCIÉTÉ (pas un produit). Utilise search_professionnels. Ne pas utiliser search_produits.";
        }      
    
        // --- INTENT: FICHE (priorité PRO > PRESTATION > PRODUIT) ---
        if (str_contains($lower, 'fiche')) {
            $intentHints[] =
                "L'utilisateur demande une FICHE. Priorité de recherche stricte : " .
                "1) professionnel/établissement (search_professionnels via nometablissement), " .
                "2) prestation/service (search_prestations), " .
                "3) produit (search_produits). " .
                "Ne pas répondre 'aucun produit' tant que search_professionnels n'a pas été essayé.";
        }

        // --- INTENT: CONNEXION (choix Client/Pro) ---
        if (str_contains($lower, 'connect') || str_contains($lower, 'connexion') || str_contains($lower, 'login')) {
    
            if (($ctx['role'] ?? 'visiteur') === 'client') {
                $resp = [
                    'type' => 'action',
                    'content' => "Vous êtes déjà connecté en tant que client 🙂",
                    'actions' => [
                        ['label' => 'Aller au tableau de bord', 'url' => '/client/dashboard', 'style' => 'primary'],
                    ],
                ];
                $saveAssistant($resp['content']);
                return $resp;
            }
    
            if (($ctx['role'] ?? 'visiteur') === 'professionnel' || ($ctx['role'] ?? 'visiteur') === 'employe') {
                $resp = [
                    'type' => 'action',
                    'content' => "Vous êtes déjà connecté 🙂",
                    'actions' => [
                        ['label' => 'Aller au tableau de bord', 'url' => '/dashboard', 'style' => 'primary'],
                    ],
                ];
                $saveAssistant($resp['content']);
                return $resp;
            }
    
            $resp = [
                'type' => 'action',
                'content' => "D’accord 🙂 Vous souhaitez vous connecter en tant que :",
                'actions' => [
                    ['label' => 'Client', 'url' => '/client/login', 'style' => 'primary'],
                    ['label' => 'Professionnel', 'url' => '/login', 'style' => 'secondary'],
                ],
            ];
            $saveAssistant($resp['content']);
            return $resp;
        }
    
        // Petites réponses instantanées
        $kb = $this->matchKnowledgeBase($userMessage);
        if ($kb && ($ctx['role'] ?? 'visiteur') === 'visiteur') {
            // On stocke aussi dans l'historique
            $saveAssistant($kb);
            return ['type' => 'html', 'content' => $kb];
        }
    
        if (!$this->client) {
            $resp = ['type' => 'text', 'content' => "⚠️ Clé API OpenAI manquante côté serveur (OPENAI_API_KEY)."];
            $saveAssistant($resp['content']);
            return $resp;
        }
    
        // -----------------------
        // INTENT HINTS (à injecter APRÈS la création de $messages)
        // -----------------------
        $intentHints = [];
    
        // Alimentation chat => proposer produits boutique (search_produits)
        if (str_contains($lower, 'chat') && (
            str_contains($lower, 'manger')
            || str_contains($lower, 'nourr')
            || str_contains($lower, 'aliment')
            || str_contains($lower, 'donner a manger')
            || str_contains($lower, 'donner à manger')
        )) {
            $intentHints[] = "Cette question porte sur l'ALIMENTATION d'un chat. Propose des PRODUITS de la boutique adaptés (croquettes/pâtées) via search_produits. Ne liste PAS factures/rdv/animaux sauf demande explicite.";
        }
    
        // Achat / produit
        $buyKeywords = [
            'acheter', 'achat', 'commander', 'commande', 'panier', 'produit', 'boutique',
            'croquette', 'croquettes', 'pâtée', 'patee', 'friandise', 'graines'
        ];
        foreach ($buyKeywords as $kw) {
            if (str_contains($lower, $kw)) {
                $intentHints[] = "IMPORTANT: Cette demande concerne un PRODUIT boutique. Utilise search_produits (et/ou get_produit_details). N'utilise pas get_my_animaux/get_my_rendezvous/get_my_factures sauf demande explicite.";
                break;
            }
        }
    
        // Shortcut: si intention d'achat détectée, on fait la recherche produits côté serveur
        // (ne dépend pas d'OpenAI, donc on peut toujours afficher les boutons)
        $wantsBuy = false;
        foreach ($buyKeywords as $kw) {
            if (str_contains($lower, $kw)) { $wantsBuy = true; break; }
        }

        if ($wantsBuy) {
            // On essaie d'extraire un terme utile (sinon on garde le message entier)
            $q = preg_replace('/\b(j\'?aimerais|je veux|je voudrais|peux-tu|svp|s\'?il te plait|s\'?il vous plait)\b/i', '', $userMessage);
            $q = preg_replace('/\b(acheter|achat|commander|commande|mettre au panier|ajouter au panier|panier|un|une|des|du|de la|de l\'|d\')\b/i', ' ', $q);
            $q = trim(preg_replace('/\s+/', ' ', $q));
            if ($q === '') $q = $userMessage;

            $toolResult = $this->executeTool('search_produits', [
                'q' => $q,
                'limit' => 5,
            ], $ctx);

            if (!empty($toolResult['ok']) && !empty($toolResult['items']) && is_array($toolResult['items'])) {

                // On prend jusqu'à 3 produits, et on retourne TOUJOURS des boutons
                $items = array_slice($toolResult['items'], 0, 3);
            
                // mémoriser le 1er produit en "dernier produit"
                $first = $items[0] ?? null;
                if (is_array($first) && !empty($first['idproduit'])) {
                    Session::put($sessionKeyLastEntity, [
                        'type' => 'product',
                        'id' => (int)$first['idproduit'],
                        'name' => $first['nomproduit'] ?? '',
                    ]);
            
                    Session::put($sessionKeyLastProduct, [
                        'idproduit' => (int)$first['idproduit'],
                        'nomproduit' => $first['nomproduit'] ?? '',
                    ]);
            
                    // on désactive définitivement l'ancien "oui/non"
                    Session::put($sessionKeyAwaitAdd, false);
                }
            
                $html = "<p>Voici des produits disponibles :</p><ul>";
                $actions = [];
            
                foreach ($items as $p) {
                    if (!is_array($p) || empty($p['idproduit'])) continue;
            
                    $id = (int)$p['idproduit'];
                    $nom = $p['nomproduit'] ?? 'Produit';
                    $desc = $p['description'] ?? '';
                    $prixTtc = isset($p['prix_ttc']) ? number_format((float)$p['prix_ttc'], 2, ',', ' ') : null;
                    $stock = (int)($p['stock_dispo'] ?? 0);
                    $rupture = !empty($p['is_out_of_stock']);
                    $etab = $p['pro']['etablissement'] ?? 'Établissement';
            
                    $html .= "<li><strong>" . htmlspecialchars((string)$nom, ENT_QUOTES, 'UTF-8') . "</strong>"
                        . ($desc ? " — " . htmlspecialchars((string)$desc, ENT_QUOTES, 'UTF-8') : "")
                        . ($prixTtc ? " — {$prixTtc} € TTC" : "")
                        . " — " . ($rupture ? "⚠️ Rupture" : "En stock ({$stock})")
                        . " — " . htmlspecialchars((string)$etab, ENT_QUOTES, 'UTF-8')
                        . "</li>";
            
                    // bouton fiche
                    $actions[] = [
                        'label' => "Voir : " . $nom,
                        'url' => '/client/boutique?search=' . urlencode($nom),
                        'style' => 'secondary',
                    ];
            
                    // bouton ajout panier seulement si en stock
                    if (!$rupture) {
                        $actions[] = [
                            'label' => "Ajouter au panier : " . $nom,
                            'send_message' => 'add_to_cart:' . $id,
                            'style' => 'primary',
                        ];
                    }
                }
            
                $html .= "</ul>";
            
                $resp = [
                    'type' => 'action',
                    'content' => $html,
                    'actions' => $actions,
                ];
            
                $saveAssistant($resp['content']);
                return $resp;
            }
            
        }

        // Si plusieurs produits trouvés : on propose une liste + boutons "Ajouter"
        // Ne doit s'exécuter QUE si $toolResult existe et contient items
        if (isset($toolResult) && is_array($toolResult) && !empty($toolResult['items']) && is_array($toolResult['items']) && count($toolResult['items']) > 1) {
            $items = array_slice($toolResult['items'], 0, 5);

            $html = "<p>J'ai trouvé plusieurs produits :</p><ul>";
            $actions = [];

            foreach ($items as $p) {
                $pid = (int)($p['idproduit'] ?? 0);
                $pnom = $p['nomproduit'] ?? 'Produit';

                $html .= "<li><strong>" . htmlspecialchars($pnom, ENT_QUOTES, 'UTF-8') . "</strong></li>";

                if ($pid > 0) {
                    $actions[] = [
                        'name' => 'Ajouter : ' . $pnom,
                        'label' => 'Ajouter : ' . $pnom,
                        'send_message' => 'add_to_cart:' . $pid,
                        'style' => 'primary',
                    ];                    
                }
            }

            $html .= "</ul>";

            $actions[] = [
                'name' => 'Voir le panier',
                'label' => 'Voir le panier',
                'url' => '/client/panier',
                'style' => 'secondary',
            ];

            $resp = [
                'type' => 'action',
                'content' => $html,
                'actions' => $actions,
            ];

            $saveAssistant($resp['content']);
            return $resp;
        }


        // Tool-calling loop (max 4 itérations)
        // IMPORTANT : on n'envoie à OpenAI que des messages valides (user/assistant)
        $historyForAi = array_values(array_filter($history, function ($m) {
            return is_array($m)
                && isset($m['role'], $m['content'])
                && in_array($m['role'], ['user', 'assistant'], true)
                && is_string($m['content']);
        }));
    
        $systemPrompt =
    "Tu es l'assistant Hunimalis (support + info + RDV).
    RÈGLES STRICTES :
    - N'invente jamais de données (prix, rdv, stock, etc.)
    - Pour les données dynamiques (RDV / animaux / commandes / détails produits/prestations), utilise les tools.
    - Ne divulgue jamais d'informations d'un autre utilisateur.
    - Réponds en HTML SIMPLE (p, ul, li, strong, br). Pas de <script>, pas de CSS.
    - Si le message contient une intention d'achat (acheter, commander, panier, croquettes, produit, shampoing), tu DOIS appeler search_produits (et/ou get_produit_details).
    - N'appelle get_my_animaux/get_my_rendezvous/get_my_factures QUE si l'utilisateur demande explicitement.
    
    CONTEXTE:
    - Date: " . now()->format('d/m/Y') . "
    - Rôle: " . ($ctx['role'] ?? 'visiteur') . "
    - Identifiant (selon rôle): " . ($ctx['id'] ?? 0);
    
        $messages = array_merge(
            [['role' => 'system', 'content' => $systemPrompt]],
            $historyForAi
        );
    
        // Injection des consignes d'intention (maintenant que $messages existe)
        foreach ($intentHints as $hint) {
            $messages[] = ['role' => 'user', 'content' => $hint];
        }
    
        $tools = $this->getToolsSchema();
    
        try {
            for ($i = 0; $i < 4; $i++) {
    
                $response = $this->client->chat()->create([
                    'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
                    'messages' => $messages,
                    'tools' => $tools,
                    'tool_choice' => 'auto',
                    'temperature' => 0.2,
                ]);
    
                $msg = $response->choices[0]->message;
    
                // A) Appels de tools
                if (!empty($msg->toolCalls)) {
                    foreach ($msg->toolCalls as $toolCall) {
                        $toolName = $toolCall->function->name ?? null;
                        $argsJson = $toolCall->function->arguments ?? '{}';
    
                        $args = json_decode($argsJson, true);
                        if (!is_array($args)) $args = [];
    
                        $toolResult = $this->executeTool($toolName, $args, $ctx);                       
    
                        // Si le tool demande une connexion client
                        if (!empty($toolResult['need_login'])) {
                            $resp = [
                                'type' => 'action',
                                'content' => $toolResult['error'] ?? "Veuillez vous connecter.",
                                'actions' => [
                                    ['label' => 'Connexion client', 'url' => '/client/login', 'style' => 'primary'],
                                ],
                            ];
                            $saveAssistant($resp['content']);
                            return $resp;
                        }
    
                        if (
                            $toolName === 'search_produits'
                            && !empty($toolResult['ok'])
                            && !empty($toolResult['items'])
                            && is_array($toolResult['items'])
                        ) {
                            // On prend jusqu'à 3 produits max, et on affiche des boutons pour chacun
                            $items = array_slice($toolResult['items'], 0, 3);
                        
                            // Si on a au moins 1 produit, on mémorise le "meilleur" (le 1er) en dernier produit
                            $first = $items[0] ?? null;
                            if (is_array($first) && !empty($first['idproduit'])) {
                                Session::put($sessionKeyLastEntity, [
                                    'type' => 'product',
                                    'id' => (int)$first['idproduit'],
                                    'name' => $first['nomproduit'] ?? '',
                                ]);
                        
                                Session::put($sessionKeyLastProduct, [
                                    'idproduit' => (int)$first['idproduit'],
                                    'nomproduit' => $first['nomproduit'] ?? '',
                                ]);
                            }
                        
                            $html = "<p>Voici des produits disponibles :</p><ul>";
                        
                            $actions = [];
                        
                            foreach ($items as $p) {
                                if (!is_array($p) || empty($p['idproduit'])) continue;
                        
                                $id = (int)$p['idproduit'];
                                $nom = $p['nomproduit'] ?? 'Produit';
                                $rupture = !empty($p['is_out_of_stock']);
                                $prixTtc = isset($p['prix_ttc'])
                                    ? number_format((float)$p['prix_ttc'], 2, ',', ' ')
                                    : null;
                        
                                $html .= "<li><strong>" . htmlspecialchars((string)$nom, ENT_QUOTES, 'UTF-8') . "</strong>"
                                    . ($prixTtc ? " — {$prixTtc} € TTC" : "")
                                    . ($rupture ? " — ⚠️ Rupture" : "")
                                    . "</li>";
                        
                                // Bouton fiche
                                $actions[] = [
                                    'label' => "Voir : " . $nom,
                                    'url' => '/client/boutique?search=' . urlencode($nom),
                                    'style' => 'secondary',
                                ];
                        
                                // Bouton ajout panier si en stock
                                if (!$rupture) {
                                    $actions[] = [
                                        'label' => "Ajouter : " . $nom,
                                        'send_message' => 'ADD_TO_CART:' . $id,
                                        'style' => 'primary',
                                    ];
                                }
                            }
                        
                            $html .= "</ul>";
                        
                            // Si aucun produit exploitable
                            if (empty($actions)) {
                                $saveAssistant("Aucun produit exploitable trouvé.");
                                return ['type' => 'text', 'content' => "Je n'ai trouvé aucun produit exploitable. Pouvez-vous préciser ?"];
                            }
                        
                            $resp = [
                                'type' => 'action',
                                'content' => $html,
                                'actions' => $actions,
                            ];
                        
                            $saveAssistant($resp['content']);
                            return $resp;
                        }                                                                      
                        
                        if ($toolName === 'search_professionnels' && !empty($toolResult['ok']) && !empty($toolResult['items']) && is_array($toolResult['items'])) {
                            if (count($toolResult['items']) === 1) {
                                $one = $toolResult['items'][0];
                        
                                $nom = $one['nometablissement'] ?? 'Établissement';
                                $contact = $one['nom_contact'] ?? null;
                                $tel = $one['tel'] ?? null;
                                $email = $one['email'] ?? null;
                                $adresse = $one['adresse'] ?? null;
                                $statut = $one['statut_validation'] ?? null;
                        
                                $html = "<p><strong>Professionnel trouvé :</strong> {$nom}</p><ul>";
                                if ($contact) $html .= "<li><strong>Contact :</strong> {$contact}</li>";
                                if ($tel) $html .= "<li><strong>Téléphone :</strong> {$tel}</li>";
                                if ($email) $html .= "<li><strong>Email :</strong> {$email}</li>";
                                if ($adresse) $html .= "<li><strong>Adresse :</strong> {$adresse}</li>";
                                if ($statut) $html .= "<li><strong>Statut :</strong> {$statut}</li>";
                                $html .= "</ul>";
                        
                                // stocker contexte "dernier objet" (pro)
                                Session::put('chatbot.last_entity.' . ($ctx['role'] ?? 'visiteur') . '.' . $scopeId, [
                                    'type' => 'pro',
                                    'id' => (int)($one['idpro'] ?? 0),
                                    'name' => $nom,
                                ]);
                        
                                return [
                                    'type' => 'action',
                                    'content' => $html,
                                    'actions' => [
                                        ['label' => 'Voir la fiche professionnelle', 'url' => $one['fiche_url'], 'style' => 'primary'],
                                    ],
                                ];
                            }
                        }                                                
    
                        // Navigation explicite via bouton
                        if ($toolName === 'redirect' && !empty($toolResult['url'])) {
                            $resp = [
                                'type' => 'action',
                                'content' => $toolResult['message'] ?? "D’accord 🙂 Cliquez sur le bouton ci-dessous :",
                                'actions' => [[
                                    'label' => $toolResult['label'] ?? 'Ouvrir la page',
                                    'url' => $toolResult['url'],
                                    'style' => 'primary',
                                ]],
                            ];
                            $saveAssistant($resp['content']);
                            return $resp;
                        }
    
                        // On ajoute l'appel tool au fil de discussion
                        $messages[] = [
                            'role' => 'assistant',
                            'content' => null,
                            'tool_calls' => [[
                                'id' => $toolCall->id,
                                'type' => 'function',
                                'function' => [
                                    'name' => $toolName,
                                    'arguments' => $argsJson,
                                ],
                            ]],
                        ];
    
                        // On ajoute la sortie tool au fil
                        $messages[] = [
                            'role' => 'tool',
                            'tool_call_id' => $toolCall->id,
                            'content' => json_encode($toolResult, JSON_UNESCAPED_UNICODE),
                        ];
                    }
    
                    // Continue la boucle: on redemande au modèle avec les résultats des tools
                    continue;
                }
    
                // B) Réponse finale
                $final = $msg->content ?? "Je n'ai pas compris, pouvez-vous reformuler ?";

                // Si le modèle termine par une question "ajouter au panier", on force un bouton à la place
                if (
                    is_string($final)
                    && (
                        stripos($final, "souhaitez-vous l'ajouter à votre panier") !== false
                        || stripos($final, "souhaites-tu l'ajouter à ton panier") !== false
                        || stripos($final, "souhaitez-vous l’ajouter à votre panier") !== false // apostrophe typographique
                    )
                ) {
                    $idProduit = (int) ($lastProduct['idproduit'] ?? 0);

                    // Si on n'a pas d'id produit mémorisé, on ne peut pas proposer le bouton
                    if ($idProduit <= 0) {
                        $saveAssistant($final);
                        return ['type' => 'html', 'content' => $final];
                    }

                    // 1) On supprime la question du texte
                    $finalNoQuestion = preg_replace("/<br\s*\/?>\s*Souhaitez-vous.*?panier\s*\?\s*/i", "", $final);
                    $finalNoQuestion = preg_replace("/Souhaitez-vous.*?panier\s*\?\s*/i", "", $finalNoQuestion);

                    // 2) Nettoyage final (évite HTML cassé)
                    $finalClean = trim($finalNoQuestion);

                    $resp = [
                        'type' => 'action',
                        'content' => $finalClean,
                        'actions' => [
                            [
                                'label' => 'Ajouter au panier',
                                'send_message' => 'add_to_cart:' . $idProduit,
                                'style' => 'primary',
                            ],
                            [
                                'label' => 'Voir le panier',
                                'url' => '/client/panier',
                                'style' => 'secondary',
                            ],
                        ],
                    ];

                    // Historique
                    $saveAssistant($resp['content']);
                    return $resp;

                }

                // On enregistre la réponse assistant dans l'historique
                $saveAssistant($final);

                return ['type' => 'html', 'content' => $final];
            }
    
            $fallback = "Je n'ai pas pu finaliser la demande. Pouvez-vous reformuler ?";
            $saveAssistant($fallback);
            return ['type' => 'text', 'content' => $fallback];
    
        } catch (\Throwable $e) {
            \Log::error('[Chatbot] ask() error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
    
            return ['type' => 'text', 'content' => "Oups, erreur technique côté serveur. (500)"];
        }
    }    

    // ======================================================================
    // TOOLS SCHEMA
    // ======================================================================

    private function getToolsSchema(): array
    {
        return [
            [
                'type' => 'function',
                'function' => [
                    'name' => 'search_prestations',
                    'description' => "Recherche des prestations (services) par mot-clé. Renvoie nom, prix HT/TTC, durée.",
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'q' => ['type' => 'string', 'description' => 'Mot-clé (ex: tonte, bain, griffes)'],
                            'limit' => ['type' => 'integer', 'default' => 5],
                        ],
                        'required' => ['q'],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'get_prestation_details',
                    'description' => "Détails d'une prestation par idprestation.",
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'idprestation' => ['type' => 'integer'],
                        ],
                        'required' => ['idprestation'],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'search_produits',
                    'description' => "Recherche des produits boutique par mot-clé. Renvoie nom, prix HT/TTC.",
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'q' => ['type' => 'string', 'description' => 'Mot-clé (ex: shampoing, croquettes)'],
                            'limit' => ['type' => 'integer', 'default' => 5],
                        ],
                        'required' => ['q'],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'get_produit_details',
                    'description' => "Détails d'un produit par idproduit.",
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'idproduit' => ['type' => 'integer'],
                        ],
                        'required' => ['idproduit'],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'add_to_cart',
                    'description' => "Ajoute un produit au panier du client connecté (via la session).",
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'idproduit' => ['type' => 'integer', 'description' => "ID du produit"],
                            'quantity' => ['type' => 'integer', 'description' => "Quantité", 'default' => 1],
                        ],
                        'required' => ['idproduit'],
                    ],
                ],
            ],            
            [
                'type' => 'function',
                'function' => [
                    'name' => 'get_my_rendezvous',
                    'description' => "Liste les rendez-vous du client connecté (passés/futurs).",
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'when' => ['type' => 'string', 'enum' => ['future', 'past', 'all'], 'default' => 'future'],
                            'limit' => ['type' => 'integer', 'default' => 5],
                        ],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'cancel_my_rendezvous',
                    'description' => "Annule un RDV du client connecté (si possible).",
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'idreservation' => ['type' => 'integer'],
                            'reason' => ['type' => 'string'],
                        ],
                        'required' => ['idreservation'],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'get_my_animaux',
                    'description' => "Liste les animaux du client connecté.",
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'limit' => ['type' => 'integer', 'default' => 10],
                        ],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'get_my_factures',
                    'description' => "Liste les factures du client connecté (paiements).",
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'limit' => ['type' => 'integer', 'default' => 5],
                        ],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'redirect',
                    'description' => "Redirige l'utilisateur vers une page du site Hunimalis.",
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'keyword' => [
                                'type' => 'string',
                                'description' => "Ex: 'panier', 'boutique', 'profil', 'animaux', 'rdv', 'factures', 'dashboard', 'guide', 'login', 'accueil'"
                            ],
                        ],
                        'required' => ['keyword'],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'search_professionnels',
                    'description' => "Recherche un professionnel (établissement) par nom (nometablissement).",
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'q' => ['type' => 'string', 'description' => "Nom (ou partie du nom) du professionnel/établissement"],
                            'limit' => ['type' => 'integer', 'description' => "Nombre max de résultats", 'default' => 5],
                        ],
                        'required' => ['q'],
                    ],
                ],
            ],
            
              
        ];
    }

    // ======================================================================
    // TOOL EXECUTION
    // ======================================================================

    private function executeTool(?string $name, array $args, array $ctx): array
    {
        $name = $name ?: '';

        return match ($name) {
            'search_prestations' => $this->toolSearchPrestations($args),
            'get_prestation_details' => $this->toolGetPrestationDetails($args),
            'search_produits' => $this->toolSearchProduits($args),
            'get_produit_details' => $this->toolGetProduitDetails($args),
            'get_my_rendezvous' => $this->toolGetMyRendezVous($args, $ctx),
            'cancel_my_rendezvous' => $this->toolCancelMyRendezVous($args, $ctx),
            'get_my_animaux' => $this->toolGetMyAnimaux($args, $ctx),
            'get_my_factures' => $this->toolGetMyFactures($args, $ctx),
            'add_to_cart' => $this->toolAddToCart($args, $ctx),
            'search_professionnels' => $this->toolSearchProfessionnels($args, $ctx),
            'redirect' => $this->toolRedirect($args, $ctx),
            default => ['ok' => false, 'error' => "Tool inconnue: $name"],
        };
    }

    // ======================================================================
    // TOOLS IMPLEMENTATIONS (DB-safe)
    // ======================================================================

    private function toolSearchPrestations(array $args): array
    {
        $q = trim((string)($args['q'] ?? ''));
        $limit = max(1, min(10, (int)($args['limit'] ?? 5)));

        if ($q === '') return ['ok' => false, 'error' => "Mot-clé manquant."];

        $rows = DB::table('prestation')
            ->select('idprestation', 'nomprestation', 'prixht', 'taxeapplicable', 'dureeenminute', 'tailleanimal', 'taillepoils', 'idstatut')
            ->where('nomprestation', 'ILIKE', "%{$q}%")
            ->limit($limit)
            ->get()
            ->map(function ($p) {
                $prixHt = (float)($p->prixht ?? 0);
                $tva = (float)($p->taxeapplicable ?? 0);
                $ttc = $prixHt * (1 + ($tva / 100));

                return [
                    'idprestation' => (int)$p->idprestation,
                    'nomprestation' => $p->nomprestation,
                    'prix_ht' => round($prixHt, 2),
                    'tva' => round($tva, 2),
                    'prix_ttc' => round($ttc, 2),
                    'duree_min' => (int)($p->dureeenminute ?? 0),
                    'taille_animal' => $p->tailleanimal,
                    'taille_poils' => $p->taillepoils,
                    'idstatut' => (int)($p->idstatut ?? 0),
                ];
            });

        return ['ok' => true, 'items' => $rows];
    }

    private function toolGetPrestationDetails(array $args): array
    {
        $id = (int)($args['idprestation'] ?? 0);
        if ($id <= 0) return ['ok' => false, 'error' => "idprestation invalide."];

        $p = DB::table('prestation')
            ->where('idprestation', $id)
            ->first();

        if (!$p) return ['ok' => false, 'error' => "Prestation introuvable."];

        $statut = null;
        if (!empty($p->idstatut)) {
            $statut = DB::table('statutprestation')->where('idstatut', $p->idstatut)->value('statut');
        }

        $prixHt = (float)($p->prixht ?? 0);
        $tva = (float)($p->taxeapplicable ?? 0);
        $ttc = $prixHt * (1 + ($tva / 100));

        return [
            'ok' => true,
            'item' => [
                'idprestation' => (int)$p->idprestation,
                'nomprestation' => $p->nomprestation,
                'prix_ht' => round($prixHt, 2),
                'tva' => round($tva, 2),
                'prix_ttc' => round($ttc, 2),
                'duree_min' => (int)($p->dureeenminute ?? 0),
                'taille_animal' => $p->tailleanimal,
                'taille_poils' => $p->taillepoils,
                'statut' => $statut,
            ],
        ];
    }

    private function toolSearchProduits(array $args): array
    {
        $q = trim((string)($args['q'] ?? ''));
        $limit = max(1, min(10, (int)($args['limit'] ?? 5)));
    
        if ($q === '') return ['ok' => false, 'error' => "Mot-clé manquant."];
    
        $rows = Produit::query()
            ->with('professionnel:idpro,nometablissement,nompro,prenompro')
            ->where('nomproduit', 'ILIKE', "%{$q}%")
            ->limit($limit)
            ->get()
            ->map(function (Produit $p) {
                $prixHt = (float)($p->prixht ?? 0);
                $tva = (float)($p->taxeapplicable ?? 0);
                $ttc = $prixHt * (1 + ($tva / 100));
    
                $stockDispo = (int)($p->stock_previsionnel ?? 0);
    
                return [
                    'idproduit' => (int)$p->idproduit,
                    'nomproduit' => $p->nomproduit,
                    'description' => $p->description,
                    'prix_ht' => round($prixHt, 2),
                    'tva' => round($tva, 2),
                    'prix_ttc' => round($ttc, 2),
                    'stock_dispo' => $stockDispo,
                    'is_out_of_stock' => $stockDispo <= 0,
                    'pro' => [
                        'idpro' => (int)($p->idpro ?? 0),
                        'etablissement' => optional($p->professionnel)->nometablissement,
                    ],
                ];
            });
    
        return ['ok' => true, 'items' => $rows];
    }    

    private function toolGetProduitDetails(array $args): array
    {
        $id = (int)($args['idproduit'] ?? 0);
        if ($id <= 0) return ['ok' => false, 'error' => "idproduit invalide."];
    
        $p = Produit::query()
            ->with('professionnel:idpro,nometablissement,nompro,prenompro')
            ->find($id);
    
        if (!$p) return ['ok' => false, 'error' => "Produit introuvable."];
    
        $prixHt = (float)($p->prixht ?? 0);
        $tva = (float)($p->taxeapplicable ?? 0);
        $ttc = $prixHt * (1 + ($tva / 100));
        $stockDispo = (int)($p->stock_previsionnel ?? 0);
    
        return [
            'ok' => true,
            'item' => [
                'idproduit' => (int)$p->idproduit,
                'nomproduit' => $p->nomproduit,
                'description' => $p->description,
                'numserie' => $p->numserie,
                'numlot' => $p->numlot,
                'prix_ht' => round($prixHt, 2),
                'tva' => round($tva, 2),
                'prix_ttc' => round($ttc, 2),
                'stock_dispo' => $stockDispo,
                'is_out_of_stock' => $stockDispo <= 0,
                'pro' => [
                    'idpro' => (int)($p->idpro ?? 0),
                    'etablissement' => optional($p->professionnel)->nometablissement,
                    'contact_nom' => trim((optional($p->professionnel)->prenompro ?? '') . ' ' . (optional($p->professionnel)->nompro ?? '')),
                ],
            ],
        ];
    }    

    private function toolAddToCart(array $args, array $ctx): array
    {
        if ($ctx['role'] !== 'client') {
            return [
                'ok' => false,
                'need_login' => true,
                'error' => "Pour ajouter au panier, vous devez être connecté en tant que client.",
            ];
        }
    
        $idProduit = (int)($args['idproduit'] ?? 0);
        $qty = (int)($args['quantity'] ?? 1);
        $qty = max(1, min(20, $qty));
    
        if ($idProduit <= 0) {
            return ['ok' => false, 'error' => "idproduit invalide."];
        }
    
        // Vérifier existence produit
        $prod = DB::table('produit')
            ->where('idproduit', $idProduit)
            ->select('idproduit', 'nomproduit', 'prixht', 'taxeapplicable')
            ->first();
    
        if (!$prod) {
            return ['ok' => false, 'error' => "Produit introuvable."];
        }
    
        // Panier en session (clé par client)
        $sessionKey = 'cart.client.' . $ctx['id'];
        $cart = Session::get($sessionKey, []);
    
        if (!isset($cart[$idProduit])) {
            $cart[$idProduit] = [
                'idproduit' => (int)$prod->idproduit,
                'nomproduit' => $prod->nomproduit,
                'prixht' => (float)$prod->prixht,
                'taxeapplicable' => (float)$prod->taxeapplicable,
                'quantity' => 0,
            ];
        }
    
        $cart[$idProduit]['quantity'] += $qty;
        Session::put($sessionKey, $cart);
    
        return [
            'ok' => true,
            'message' => "C’est ajouté ✅",
            'product' => [
                'idproduit' => (int)$prod->idproduit,
                'nomproduit' => $prod->nomproduit,
            ],
            'quantity_added' => $qty,
            'cart_count' => array_sum(array_map(fn($i) => (int)$i['quantity'], $cart)),
            'next_action' => [
                'label' => 'Voir le panier',
                'url' => '/client/panier',
            ],
        ];
    }    

    private function toolGetMyRendezVous(array $args, array $ctx): array
    {
        if ($ctx['role'] !== 'client') {
            return ['ok' => false, 'error' => "Cette action nécessite d'être connecté en tant que client."];
        }
    
        $when = (string)($args['when'] ?? 'future');
        $limit = max(1, min(10, (int)($args['limit'] ?? 5)));
    
        $rows = DB::table('reserver as l')
            ->join('reservation as r', 'r.idreservation', '=', 'l.idreservation')
            ->join('prestation as p', 'p.idprestation', '=', 'l.idprestation')
            ->where('l.idclient', $ctx['id'])
            ->select([
                'l.idreservation',
                'r.datereservation',
                'r.heurereservation',
                'p.idprestation',
                'p.nomprestation',
                'p.prixht',
                'p.taxeapplicable',
                'p.idstatut',
            ])
            ->orderBy('r.datereservation', 'desc')
            ->orderBy('r.heurereservation', 'desc')
            ->get();
    
        $today = now()->toDateString();
    
        $filtered = $rows->filter(function ($x) use ($when, $today) {
            if (!$x->datereservation) return false;
            if ($when === 'all') return true;
            if ($when === 'future') return $x->datereservation >= $today;
            if ($when === 'past') return $x->datereservation < $today;
            return true;
        })->take($limit)->values()->map(function ($x) {
            $prixHt = (float)($x->prixht ?? 0);
            $tva = (float)($x->taxeapplicable ?? 0);
            $ttc = $prixHt * (1 + ($tva / 100));
    
            $statut = null;
            if (!empty($x->idstatut)) {
                $statut = DB::table('statutprestation')->where('idstatut', $x->idstatut)->value('statut');
            }
    
            return [
                'idreservation' => (int)$x->idreservation,
                'date' => $x->datereservation,
                'heure' => $x->heurereservation,
                'prestation' => [
                    'idprestation' => (int)$x->idprestation,
                    'nom' => $x->nomprestation,
                    'prix_ht' => round($prixHt, 2),
                    'prix_ttc' => round($ttc, 2),
                    'statut' => $statut,
                ],
            ];
        });
    
        return ['ok' => true, 'items' => $filtered];
    }    

    private function toolCancelMyRendezVous(array $args, array $ctx): array
    {
        if ($ctx['role'] !== 'client') {
            return ['ok' => false, 'error' => "Cette action nécessite d'être connecté en tant que client."];
        }

        $idReservation = (int)($args['idreservation'] ?? 0);
        if ($idReservation <= 0) return ['ok' => false, 'error' => "idreservation invalide."];

        // Vérifier appartenance (client -> reserver -> reservation)
        $link = DB::table('reserver as l')
            ->join('reservation as r', 'r.idreservation', '=', 'l.idreservation')
            ->where('l.idclient', $ctx['id'])
            ->where('l.idreservation', $idReservation)
            ->select('l.idprestation', 'r.datereservation', 'r.heurereservation')
            ->first();

        if (!$link) {
            return ['ok' => false, 'error' => "RDV introuvable pour votre compte."];
        }

        $date = $link->datereservation;
        $heure = $link->heurereservation;

        // Règle MVP: annulation possible si RDV est dans le futur ET reste au moins 24h
        $rdvAt = Carbon::parse($date . ' ' . $heure);
        $hoursRemaining = now()->diffInHours($rdvAt, false);

        if ($hoursRemaining <= 0) {
            return ['ok' => false, 'error' => "Annulation impossible : le rendez-vous est déjà passé."];
        }
        if ($hoursRemaining < 24) {
            return ['ok' => false, 'error' => "Annulation impossible : moins de 24h avant le rendez-vous."];
        }

        // Statut "Annulation client"
        $idStatutAnnulation = DB::table('statutprestation')
            ->whereRaw("LOWER(statut) LIKE '%annulation client%'")
            ->value('idstatut');

        if (!$idStatutAnnulation) {
            return ['ok' => false, 'error' => "Statut 'Annulation client' introuvable en base."];
        }

        // On passe la prestation liée en Annulation client
        DB::table('prestation')
            ->where('idprestation', $link->idprestation)
            ->update(['idstatut' => $idStatutAnnulation]);

        return [
            'ok' => true,
            'message' => "C’est bon ✅ Votre rendez-vous du {$date} à {$heure} est annulé.",
        ];
    }

    private function toolGetMyAnimaux(array $args, array $ctx): array
    {
        if ($ctx['role'] !== 'client') {
            return ['ok' => false, 'error' => "Cette action nécessite d'être connecté en tant que client."];
        }

        $limit = max(1, min(20, (int)($args['limit'] ?? 10)));

        $rows = DB::table('animal')
            ->where('idclient', $ctx['id'])
            ->select('idanimal', 'nomanimal', 'datenaissanceanimal', 'poids', 'taille', 'temperature')
            ->limit($limit)
            ->get()
            ->map(function ($a) {
                return [
                    'idanimal' => (int)$a->idanimal,
                    'nom' => $a->nomanimal,
                    'naissance' => $a->datenaissanceanimal,
                    'poids' => $a->poids !== null ? (float)$a->poids : null,
                    'taille' => $a->taille !== null ? (float)$a->taille : null,
                    'temperature' => $a->temperature !== null ? (float)$a->temperature : null,
                ];
            });

        return ['ok' => true, 'items' => $rows];
    }

    private function toolGetMyFactures(array $args, array $ctx): array
    {
        if ($ctx['role'] !== 'client') {
            return ['ok' => false, 'error' => "Cette action nécessite d'être connecté en tant que client."];
        }

        $limit = max(1, min(10, (int)($args['limit'] ?? 5)));

        $rows = DB::table('facture')
            ->where('idclient', $ctx['id'])
            ->orderBy('datefacture', 'desc')
            ->limit($limit)
            ->get(['numfacture', 'datefacture', 'dateecheance', 'montanttotal', 'statutpaiement'])
            ->map(function ($f) {
                return [
                    'numfacture' => (int)$f->numfacture,
                    'date' => $f->datefacture,
                    'echeance' => $f->dateecheance,
                    'montant' => $f->montanttotal !== null ? (float)$f->montanttotal : null,
                    'statut' => $f->statutpaiement,
                ];
            });

        return ['ok' => true, 'items' => $rows];
    }

    private function toolSearchProfessionnels(array $args, array $ctx): array
    {
        $q = trim((string)($args['q'] ?? ''));
        $limit = max(1, min(10, (int)($args['limit'] ?? 5)));
    
        if ($q === '') {
            return ['ok' => false, 'error' => "Terme de recherche vide."];
        }
    
        $qLower = mb_strtolower($q);
    
        $rows = DB::table('professionnel');

        // Accent-insensitive via TRANSLATE (sans extension, sans modif DB)
        $accentFrom = "àáâäãåçèéêëìíîïñòóôöõùúûüýÿÀÁÂÄÃÅÇÈÉÊËÌÍÎÏÑÒÓÔÖÕÙÚÛÜÝ";
        $accentTo   = "aaaaaaceeeeiiiinooooouuuuyyAAAAAACEEEEIIIINOOOOOUUUUY";

        $needle = '%' . $qLower . '%';

        $rows = DB::table('professionnel')
            ->whereRaw(
                "TRANSLATE(LOWER(nometablissement), ?, ?) LIKE TRANSLATE(?, ?, ?)",
                [$accentFrom, $accentTo, $needle, $accentFrom, $accentTo]
            )
            ->select([
                'idpro',
                'nometablissement',
                'nompro',
                'prenompro',
                'civilite',
                'telpro',
                'emailpro',
                'adresserue',
                'adressecp',
                'adresseville',
                'adressepays',
                'statut_validation',
            ])
            ->limit($limit)
            ->get();
    
        $items = $rows->map(function ($x) {
            return [
                'idpro' => (int)$x->idpro,
                'nometablissement' => $x->nometablissement,
                'nom_contact' => trim(($x->civilite ?? '') . ' ' . ($x->prenompro ?? '') . ' ' . ($x->nompro ?? '')),
                'tel' => $x->telpro ?? null,
                'email' => $x->emailpro ?? null,
                'adresse' => trim(($x->adresserue ?? '') . ', ' . ($x->adressecp ?? '') . ' ' . ($x->adresseville ?? '') . ', ' . ($x->adressepays ?? '')),
                'statut_validation' => $x->statut_validation ?? null,
                'fiche_url' => '/client/details?id=' . (int)$x->idpro,
            ];
        })->values();
    
        return ['ok' => true, 'items' => $items];
    }    

    private function toolRedirect(array $args, array $ctx): array
    {
        $keyword = strtolower(trim((string)($args['keyword'] ?? '')));

        // Adapte ces routes à tes vraies routes Laravel
        $clientRoutes = [
            'panier' => '/client/panier',
            'boutique' => '/client/boutique',
            'profil' => '/client/profil',
            'animaux' => '/client/animaux',
            'rdv' => '/client/mes-rendez-vous',
            'rendezvous' => '/client/mes-rendez-vous',
            'factures' => '/client/mes-commandes',
            'dashboard' => '/client/dashboard',
            'guide' => '/client/guide-utilisation',
        ];

        $publicRoutes = [
            'accueil' => '/',
        
            // Connexions
            'login' => '/login',
            'connexion' => '/login',
        
            // IMPORTANT : à adapter selon tes routes réelles
            'login_client' => '/client/login',
            'connexion_client' => '/client/login',
        
            'login_pro' => '/login',
            'connexion_pro' => '/login',
        ];            

        $url = null;

        if ($ctx['role'] === 'client') {
            $url = $clientRoutes[$keyword] ?? null;
        }
        $url ??= $publicRoutes[$keyword] ?? null;

        if (!$url) {
            return ['ok' => false, 'error' => "Page inconnue pour: {$keyword}"];
        }

        if ($url && !str_starts_with($url, '/')) {
            $url = '/' . $url;
        }        

        return [
            'ok' => true,
            'url' => $url,
            'label' => $this->labelForRedirect($keyword),
            'message' => "D’accord 🙂 Cliquez sur le bouton ci-dessous :",
        ];
    }

    // ======================================================================
    // HELPERS
    // ======================================================================
    private function labelForRedirect(string $keyword): string
    {
        return match ($keyword) {
            'login', 'connexion', 'se connecter', 'connecter', 'connection' => 'Se connecter',
            'boutique' => 'Aller à la boutique',
            'panier' => 'Voir le panier',
            'profil' => 'Ouvrir mon profil',
            'animaux' => 'Voir mes animaux',
            'rdv', 'rendezvous' => 'Voir mes rendez-vous',
            'factures' => 'Voir mes factures',
            'dashboard' => 'Aller au tableau de bord',
            'guide' => 'Ouvrir le guide',
            'connexion client', 'login client' => 'Connexion client',
            'connexion pro', 'login pro' => 'Connexion professionnel',
            default => 'Ouvrir la page',
        };
    }    

    private function resolveContext(): array
    {
        // Adapte les guards à ton app
        if (Auth::guard('client')->check()) {
            return ['role' => 'client', 'id' => (int)Auth::guard('client')->id()];
        }
        if (Auth::guard('web')->check()) {
            $u = Auth::guard('web')->user();
            $id = (int)($u->id ?? 0);
            return ['role' => 'professionnel', 'id' => $id];
        }
        if (Auth::guard('employe')->check()) {
            $u = Auth::guard('employe')->user();
            $id = (int)($u->idemploye ?? 0);
            return ['role' => 'employe', 'id' => $id];
        }

        return ['role' => 'visiteur', 'id' => 0];
    }

    private function matchKnowledgeBase(string $message): ?string
    {
        $kb = config('chatbot.knowledge_base', []);
        $m = mb_strtolower($message);

        foreach ($kb as $entry) {
            $keywords = $entry['keywords'] ?? [];
            foreach ($keywords as $kw) {
                $kw = mb_strtolower((string)$kw);
                if ($kw !== '' && mb_stripos($m, $kw) !== false) {
                    return (string)($entry['answer'] ?? null);
                }
            }
        }
        return null;
    }
}
