<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Base de Connaissances du Chatbot Hunimalis
    |--------------------------------------------------------------------------
    |
    | Ce tableau contient les associations entre mots-clés et réponses.
    | L'algorithme cherche si un des mots-clés est présent dans la phrase
    | de l'utilisateur pour déclencher la réponse correspondante.
    |
    */

    'knowledge_base' => [
    ],

    /*
    |--------------------------------------------------------------------------
    | Réponse par défaut (Fallback)
    |--------------------------------------------------------------------------
    |
    | C'est la réponse envoyée si l'IA ne trouve aucun mot-clé correspondant.
    | Elle doit être polie et guider l'utilisateur.
    |
    */
    'fallback' => "Je ne suis pas sûr de bien comprendre votre demande 🤔.<br><br>Je peux vous aider sur ces sujets :<br>🔹 <strong>Vos animaux</strong> (ajout, modification)<br>🔹 <strong>Vos rendez-vous</strong> (prise de RDV, annulation)<br>🔹 <strong>La boutique</strong> (commandes, produits)<br>🔹 <strong>Espace Pro</strong> (inscription, planning)<br><br>Essayez de reformuler avec des mots simples comme <em>'Comment prendre rdv ?'</em> ou <em>'Voir mes factures'</em>.",
]; 