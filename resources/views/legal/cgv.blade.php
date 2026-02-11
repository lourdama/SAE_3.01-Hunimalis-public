@extends('layouts.app')

@section('header', 'Conditions Générales de Vente et d\'Utilisation')

@section('content')
<div class="max-w-5xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow-xl rounded-lg overflow-hidden border border-gray-100">
        <div class="p-8 md:p-12">
            
            <div class="text-center mb-12">
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">Conditions Générales de Vente et d'Utilisation</h1>
                <div class="w-24 h-1 bg-indigo-600 mx-auto rounded"></div>
                <p class="mt-4 text-sm text-gray-500 uppercase tracking-wide">
                    En vigueur au 08 Décembre 2025
                </p>
            </div>

            <div class="prose prose-indigo max-w-none text-gray-600 text-justify leading-relaxed">

                
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 border-b border-gray-200 pb-2 mb-4">Article 1 - Objet et Champ d'application</h3>
                    <p>
                        Les présentes Conditions Générales de Vente et d'Utilisation (ci-après « CGV/CGU ») ont pour objet de définir les modalités de mise à disposition des services du site <strong>Hunimalis.fr</strong> (ci-après « le Site ») et les conditions d'utilisation du Service par l'Utilisateur.
                    </p>
                    <p class="mt-2">
                        Elles s'appliquent à toute commande de produits passée sur le Site ainsi qu'à l'utilisation des services de mise en relation et de gestion. L'accès au Site, sa consultation et son utilisation sont subordonnés à l'acceptation sans réserve des présentes CGV/CGU.
                    </p>
                </div>

                
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 border-b border-gray-200 pb-2 mb-4">Article 2 - Description des Services</h3>
                    <p>Le Site propose les services suivants :</p>
                    <ul class="list-disc pl-5 mt-2 space-y-1">
                        <li>
                            <strong>Boutique en ligne :</strong> Vente de produits alimentaires, accessoires et équipements pour animaux de compagnie.
                        </li>
                        <li>
                            <strong>Annuaire et Géolocalisation :</strong> Service permettant de rechercher et localiser des professionnels (vétérinaires, toiletteurs, etc.) à proximité de l'Utilisateur, grâce à l'intégration de la cartographie <strong>OpenStreetMap</strong>.
                        </li>
                        <li>
                            <strong>Prise de Rendez-vous :</strong> Module de réservation en ligne de prestations auprès des professionnels inscrits.
                        </li>
                        <li>
                            <strong>Espace Professionnel (SaaS) :</strong> Outils de gestion (planning, facturation, CRM) destinés aux professionnels abonnés.
                        </li>
                    </ul>
                </div>

                
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 border-b border-gray-200 pb-2 mb-4">Article 3 - Prix et Modalités de Paiement</h3>
                    <p>
                        Les prix de nos produits sont indiqués en <strong>Euros (€)</strong> toutes taxes comprises (TTC), hors participation aux frais de traitement et d'expédition. Hunimalis se réserve le droit de modifier ses prix à tout moment, mais le produit sera facturé sur la base du tarif en vigueur au moment de la validation de la commande.
                    </p>
                    <p class="mt-2">
                        Le règlement de vos achats s'effectue par carte bancaire grâce au système sécurisé <strong>Stripe</strong>. Le débit de la carte est effectué au moment de la validation de la commande. En acceptant les présentes CGV, l'utilisateur certifie être le titulaire de la carte bancaire utilisée.
                    </p>
                </div>

                
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 border-b border-gray-200 pb-2 mb-4">Article 4 - Droit de Rétractation</h3>
                    <div class="bg-gray-50 p-4 rounded border border-gray-200">
                        <h4 class="font-bold text-gray-800 mb-2">4.1. Pour les Produits (E-commerce)</h4>
                        <p class="text-sm">
                            Conformément aux dispositions de l'article L.221-18 du Code de la Consommation, vous disposez d'un délai de <strong>14 jours</strong> à compter de la réception de vos produits pour exercer votre droit de rétractation sans avoir à justifier de motifs ni à payer de pénalité. Les frais de retour sont à votre charge.
                        </p>
                    </div>
                    <div class="mt-4">
                        <h4 class="font-bold text-gray-800 mb-2">4.2. Pour les Prestations de Service</h4>
                        <p>
                            Concernant la réservation de prestations (toilettage, consultation), le droit de rétractation ne peut être exercé si la prestation a été pleinement exécutée avant la fin du délai de rétractation et dont l'exécution a commencé après accord préalable exprès du consommateur et renoncement exprès à son droit de rétractation.
                        </p>
                    </div>
                </div>

                
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 border-b border-gray-200 pb-2 mb-4">Article 5 - Responsabilité et Force Majeure</h3>
                    <p>
                        La responsabilité de la société Hunimalis ne saurait être engagée pour tous les inconvénients ou dommages inhérents à l'utilisation du réseau Internet, notamment une rupture de service, une intrusion extérieure ou la présence de virus informatiques.
                    </p>
                    <p class="mt-2">
                        <strong>Hébergement :</strong> Le Site est hébergé chez OVHcloud. Bien que nous ayons souscrit à des services de haute disponibilité et de protection contre les attaques (Mitigation DDoS), Hunimalis n'est tenu qu'à une obligation de moyens concernant la continuité de l'accès au service. Nous ne saurions être tenus responsables d'une indisponibilité due à un cas de force majeure ou à une maintenance technique indispensable.
                    </p>
                </div>

                
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 border-b border-gray-200 pb-2 mb-4">Article 6 - Données Personnelles</h3>
                    <p>
                        L'utilisation du Site entraîne le traitement de données personnelles. Ce traitement est soumis au Règlement Général sur la Protection des Données (RGPD).
                    </p>
                    <p class="mt-2">
                        En cochant la case d'acceptation des CGV lors de la commande ou de l'inscription, vous reconnaissez avoir lu et accepté notre 
                        <a href="{{ route('legal.conditions') }}" class="text-indigo-600 font-bold hover:underline">Politique de Confidentialité</a>, qui détaille vos droits et l'utilisation de vos données (y compris via OpenStreetMap pour la géolocalisation).
                    </p>
                </div>

                
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 border-b border-gray-200 pb-2 mb-4">Article 7 - Propriété Intellectuelle</h3>
                    <p>
                        Tous les éléments du site Hunimalis (textes, logos, images, charte graphique, bases de données) sont et restent la propriété intellectuelle et exclusive de la société Hunimalis SARL. Nul n'est autorisé à reproduire, exploiter, rediffuser, ou utiliser à quelque titre que ce soit, même partiellement, des éléments du site.
                    </p>
                </div>

                
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 border-b border-gray-200 pb-2 mb-4">Article 8 - Droit applicable et Litiges</h3>
                    <p>
                        Les présentes conditions sont soumises à la loi française. En cas de litige, une solution amiable sera recherchée en priorité. À défaut d'accord amiable, le litige sera porté devant les tribunaux compétents du ressort de la Cour d'Appel d'Annecy.
                    </p>
                </div>

            </div>

            <div class="mt-12 pt-8 border-t border-gray-100 flex justify-between items-center">
                 <a href="{{ url()->previous() }}" class="text-gray-600 hover:text-gray-900 font-medium transition flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Retour
                </a>
                <a href="{{ route('legal.conditions') }}" class="text-indigo-600 hover:text-indigo-800 font-bold text-sm">
                    Voir la Politique de Confidentialité &rarr;
                </a>
            </div>
            
        </div>
    </div>
</div>
@endsection