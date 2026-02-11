@extends('layouts.app')

@section('header', 'Politique de Confidentialité')

@section('content')
<div class="max-w-5xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow-xl rounded-lg overflow-hidden border border-gray-100">
        <div class="p-8 md:p-12">
            
            <div class="text-center mb-12">
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">Politique de protection des données personnelles</h1>
                <div class="w-24 h-1 bg-indigo-600 mx-auto rounded"></div>
                <p class="mt-4 text-sm text-gray-500 uppercase tracking-wide">
                    Conformité RGPD - CNIL - ANSSI
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Dernière mise à jour : 8 Décembre 2025
                </p>
            </div>
            
            <div class="prose prose-indigo max-w-none text-gray-600 text-justify leading-relaxed space-y-10">
                
                
                <section>
                    <p class="text-lg">
                        Chez <strong>Hunimalis</strong>, la confiance de nos clients, partenaires et visiteurs est une priorité absolue. Cette politique vise à expliquer de manière claire et détaillée les engagements d’Hunimalis en matière de confidentialité, conformément au Règlement (UE) 2016/679 (RGPD) et à la loi française « Informatique et Libertés ».
                    </p>
                </section>

                
                <section>
                    <h3 class="flex items-center text-xl font-bold text-gray-900 mb-4">
                        <span class="bg-indigo-100 text-indigo-700 w-8 h-8 flex items-center justify-center rounded-full mr-3 text-sm">1</span>
                        Responsable du traitement et DPO
                    </h3>
                    <p>Le responsable du traitement des données personnelles collectées via le site internet Hunimalis.fr est la société :</p>
                    <div class="bg-gray-50 p-5 rounded-lg border border-gray-200 mt-3">
                        <p class="font-bold text-gray-900 uppercase">Hunimalis SARL</p>
                        <p>9 Rue de l’Arc en Ciel, 74940 Annecy, France</p>
                        <p class="mt-4">
                            <strong>Délégué à la Protection des Données (DPO) :</strong><br>
                            M. Denis HODZIC<br>
                            Courriel : <a href="mailto:contact@hunimalis.fr" class="text-indigo-600 hover:underline">contact@hunimalis.fr</a>
                        </p>
                    </div>
                </section>

                
                <section>
                    <h3 class="flex items-center text-xl font-bold text-gray-900 mb-4">
                        <span class="bg-indigo-100 text-indigo-700 w-8 h-8 flex items-center justify-center rounded-full mr-3 text-sm">2</span>
                        Données collectées et finalités
                    </h3>
                    <p>
                        Hunimalis s’engage à ne collecter que les informations strictement nécessaires à la fourniture et à l’amélioration de ses services (« Minimisation des données »). Les données sont collectées pour les finalités suivantes :
                    </p>
                    <ul class="list-disc pl-5 space-y-2 mt-2">
                        <li><strong>Gestion des commandes :</strong> Traitement du panier, facturation, livraison et suivi des produits achetés.</li>
                        <li><strong>Mise en relation et Agenda :</strong> Gestion des rendez-vous entre les propriétaires d'animaux et les professionnels (Vétérinaires, Toiletteurs).</li>
                        <li><strong>Service Client :</strong> Support technique, réponses via le Chatbot, gestion des réclamations.</li>
                        <li><strong>Géolocalisation :</strong> Affichage des professionnels à proximité via OpenStreetMap (nécessite l'activation de la géolocalisation sur votre appareil).</li>
                    </ul>
                    <p class="mt-4">
                        <strong>Catégories de données traitées :</strong> Identité (Nom, Prénom), Coordonnées (Adresse, Email, Téléphone), Données relatives aux animaux (Espèce, Race, Comportement), Données financières (Historique de paiements - <em>Note : Les numéros de carte bancaire sont traités par Stripe et ne sont pas stockés en clair sur nos serveurs</em>).
                    </p>
                    <p class="mt-2">
                        <strong>Connexion via Google :</strong> Si vous choisissez de vous connecter via votre compte Google, nous recevons votre adresse e-mail, votre nom et votre photo de profil afin de créer ou d'identifier votre compte sur Hunimalis. Ces données sont traitées uniquement à des fins d'authentification.
                    </p>
                </section>

                
                <section>
                    <h3 class="flex items-center text-xl font-bold text-gray-900 mb-4">
                        <span class="bg-indigo-100 text-indigo-700 w-8 h-8 flex items-center justify-center rounded-full mr-3 text-sm">3</span>
                        Hébergement et Sécurité des Données
                    </h3>
                    <p>
                        L'intégralité des données est hébergée en <strong>France</strong> sur les serveurs dédiés de notre partenaire <strong>OVHcloud</strong>. Aucun transfert de données hors de l'Union Européenne n'est effectué, garantissant la souveraineté de vos informations.
                    </p>
                    
                    <div class="mt-6 bg-blue-50 border-l-4 border-blue-600 p-6 rounded-r-lg">
                        <h4 class="font-bold text-blue-900 text-lg mb-3">Sécurité Avancée et Continuité de Service</h4>
                        <p class="text-blue-800 mb-4 leading-relaxed">
                            Conscients de l'importance critique de l'agenda pour nos clients professionnels, nous avons souscrit à des clauses de sécurité spécifiques dans notre contrat d'hébergement :
                        </p>
                        
                        <div class="space-y-4">
                            <div>
                                <h5 class="font-bold text-blue-900">🛡️ Protection Anti-DDoS (Mitigation - Article 6)</h5>
                                <p class="text-sm text-blue-800 text-justify">
                                    Afin de garantir la continuité de l'activité même en cas de cyberattaque massive, OVHcloud met en œuvre une solution de <strong>mitigation</strong>. Ce système agit comme un filtre intelligent (« Vacuum ») qui s'active automatiquement en cas de détection d'un trafic anormal. Il trie les requêtes pour rejeter le trafic malveillant tout en laissant passer les utilisateurs légitimes (clients et professionnels).
                                </p>
                            </div>
                            
                            <div>
                                <h5 class="font-bold text-blue-900">⏱️ Engagement de Niveau de Service (SLA - Article 7)</h5>
                                <p class="text-sm text-blue-800 text-justify">
                                    Nous bénéficions d'une garantie de fiabilité matérielle. En cas d'incident sur le serveur, l'hébergeur s'engage sur des délais stricts :
                                </p>
                                <ul class="list-disc pl-5 mt-1 text-sm text-blue-800">
                                    <li><strong>GTI (Garantie de Temps d'Intervention) :</strong> Prise en charge technique immédiate.</li>
                                    <li><strong>GTR (Garantie de Temps de Rétablissement) :</strong> Engagement de remise en service sous 4 heures maximum.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                
                <section>
                    <h3 class="flex items-center text-xl font-bold text-gray-900 mb-4">
                        <span class="bg-indigo-100 text-indigo-700 w-8 h-8 flex items-center justify-center rounded-full mr-3 text-sm">4</span>
                        Gestion des Cookies et Traceurs
                    </h3>
                    <p>
                        Conformément au principe de <strong>« Privacy by Default »</strong> recommandé par la CNIL, aucun cookie non essentiel (publicitaire, analytique) n'est déposé sur votre terminal sans votre consentement actif.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div class="border border-gray-200 rounded-lg p-5 bg-gray-50">
                            <div class="flex items-center mb-3">
                                <span class="text-2xl mr-2">🍪</span>
                                <h4 class="font-bold text-gray-900">Cookies Techniques (Requis)</h4>
                            </div>
                            <p class="text-sm">
                                Ces cookies sont indispensables au fonctionnement du site. Ils permettent la sécurisation des paiements, la conservation de votre session connectée et la gestion de votre panier d'achat. Ils ne peuvent être désactivés.
                            </p>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-5 bg-gray-50">
                            <div class="flex items-center mb-3">
                                <span class="text-2xl mr-2">🗺️</span>
                                <h4 class="font-bold text-gray-900">Services Tiers (Cartographie)</h4>
                            </div>
                            <p class="text-sm">
                                Nous utilisons <strong>OpenStreetMap</strong> pour vous permettre de localiser les professionnels. L'affichage de la carte interactive peut nécessiter le dépôt de cookies techniques par ce service tiers.
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 text-center p-6 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                        <p class="mb-4 font-medium text-gray-700">Vous pouvez modifier vos préférences à tout moment :</p>
                        <button onclick="openCookieModal()" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                            Gérer mes préférences cookies
                        </button>
                    </div>
                </section>

                
                <section>
                    <h3 class="flex items-center text-xl font-bold text-gray-900 mb-4">
                        <span class="bg-indigo-100 text-indigo-700 w-8 h-8 flex items-center justify-center rounded-full mr-3 text-sm">5</span>
                        Durée de conservation des données
                    </h3>
                    <p class="mb-4">
                        Les données personnelles sont conservées pendant une durée limitée qui n’excède pas la durée nécessaire aux finalités de collecte. Voici les durées appliquées dans notre registre des traitements :
                    </p>
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Type de donnée</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Durée de conservation</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Justification légale</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Données Clients (Achats)</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">5 ans</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Prescription légale (Code de commerce)</td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Données Prospects</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">3 ans</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">À compter du dernier contact</td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Consentement Cookies</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">6 mois</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Recommandation CNIL</td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Logs de connexion</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">12 mois</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Obligation légale de sécurité</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                
                <section>
                    <h3 class="flex items-center text-xl font-bold text-gray-900 mb-4">
                        <span class="bg-indigo-100 text-indigo-700 w-8 h-8 flex items-center justify-center rounded-full mr-3 text-sm">6</span>
                        Vos droits (Article 15-21 RGPD)
                    </h3>
                    <p>
                        Conformément à la réglementation européenne en vigueur, vous disposez des droits suivants :
                    </p>
                    <ul class="list-disc pl-5 mt-2 space-y-1 mb-4">
                        <li><strong>Droit d'accès :</strong> Pour savoir quelles données nous détenons sur vous.</li>
                        <li><strong>Droit de rectification :</strong> Pour corriger des informations inexactes.</li>
                        <li><strong>Droit à l'effacement (« Droit à l'oubli ») :</strong> Pour demander la suppression de vos données.</li>
                        <li><strong>Droit à la limitation :</strong> Pour geler temporairement l'utilisation de vos données.</li>
                        <li><strong>Droit à la portabilité :</strong> Pour récupérer vos données dans un format structuré.</li>
                        <li><strong>Droit d'opposition :</strong> Pour refuser l'utilisation de vos données à des fins de prospection.</li>
                    </ul>
                    
                    <div class="bg-indigo-50 p-4 rounded-md border border-indigo-100">
                        <p class="font-semibold text-indigo-900">Comment exercer vos droits ?</p>
                        <p class="text-indigo-800 text-sm mt-1">
                            Vous pouvez contacter notre Délégué à la Protection des Données (DPO) par courriel à <a href="mailto:contact@hunimalis.fr" class="underline font-bold">contact@hunimalis.fr</a> ou par courrier postal à l'adresse du siège social. Une réponse vous sera apportée sous 30 jours maximum.
                        </p>
                        <p class="text-indigo-800 text-sm mt-2">
                            Si vous estimez que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL sur <a href="https://www.cnil.fr" target="_blank" class="underline">www.cnil.fr</a>.
                        </p>
                    </div>
                </section>

            </div>
            
            <div class="mt-12 pt-8 border-t border-gray-100 flex justify-center">
                <a href="{{ url('/') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Retour à l'accueil
                </a>
            </div>

        </div>
    </div>
</div>
@endsection