<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Mes Données Personnelles - Hunimalis</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #333; line-height: 1.4; }
        
        /* En-tête */
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #6366f1; padding-bottom: 20px; }
        .header img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; border: 3px solid #f3f4f6; }
        .header h1 { margin: 5px 0; color: #6366f1; text-transform: uppercase; font-size: 20px; }
        .header p { margin: 0; color: #777; font-size: 10px; }

        /* Titres */
        .section-title { background-color: #f3f4f6; padding: 8px 10px; border-left: 5px solid #6366f1; font-weight: bold; font-size: 13px; margin-top: 25px; margin-bottom: 15px; text-transform: uppercase; }
        
        /* Tableaux Info & Animaux (On garde les tableaux pour les petits contenus) */
        .info-table, .data-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .info-table td { padding: 4px; vertical-align: top; }
        .label { width: 130px; font-weight: bold; color: #555; }
        
        .data-table th, .data-table td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; font-size: 11px; }
        .data-table th { background-color: #6366f1; color: white; font-weight: bold; }
        .data-table tr:nth-child(even) { background-color: #f9fafb; }

        /* --- NOUVEAU STYLE : BLOCS FACTURES (Anti-coupure) --- */
        .invoice-header {
            background-color: #6366f1; color: white; font-weight: bold; padding: 8px; font-size: 11px;
            display: block; margin-bottom: 0;
        }
        .invoice-row {
            border-bottom: 1px solid #e5e7eb; padding: 10px 5px; 
            page-break-inside: avoid; /* C'est ICI que ça marche mieux sur les DIV */
            display: block;
            width: 100%;
        }
        .invoice-row:nth-child(even) { background-color: #f9fafb; }
        
        /* Colonnes simulées avec inline-block */
        .col { display: inline-block; vertical-align: top; }
        .col-date { width: 15%; }
        .col-desc { width: 55%; }
        .col-amount { width: 15%; }
        .col-status { width: 12%; text-align: right; }

        /* Badges */
        .badge { display: inline-block; padding: 3px 8px; border-radius: 99px; font-size: 9px; font-weight: bold; text-transform: uppercase; }
        .badge-green { background-color: #d1fae5; color: #065f46; }
        .badge-red { background-color: #fee2e2; color: #991b1b; }
        .badge-yellow { background-color: #fef3c7; color: #92400e; }
        .badge-gray { background-color: #f3f4f6; color: #374151; }

        /* Galerie */
        .gallery { width: 100%; margin-top: 10px; }
        .gallery-item { display: inline-block; width: 30%; margin-right: 2%; margin-bottom: 15px; vertical-align: top; text-align: center; }
        .gallery-item img { width: 100%; height: 120px; object-fit: cover; border: 1px solid #ddd; border-radius: 4px; background-color: #f9fafb; }
        .gallery-meta { font-size: 9px; color: #999; margin-top: 2px; }

        /* Footer */
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 9px; color: #aaa; border-top: 1px solid #eee; padding-top: 10px; background-color: white; }
    </style>
</head>
<body>

    <div class="header">
        @php
            $profilePicBase64 = null;
            if ($client->photoprofil) {
                $path = public_path('storage/'.$client->photoprofil);
                if (file_exists($path)) {
                    $type = pathinfo($path, PATHINFO_EXTENSION);
                    $data = file_get_contents($path);
                    $profilePicBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                }
            }
        @endphp

        @if($profilePicBase64)
            <img src="{{ $profilePicBase64 }}" alt="Photo de profil">
        @else
            <div style="width:80px; height:80px; background:#f3f4f6; border-radius:50%; margin:0 auto 10px auto; line-height:80px; font-size:24px; color:#9ca3af; border: 3px solid #e5e7eb; font-weight:bold;">
                {{ substr($client->personne->prenompersonne, 0, 1) }}
            </div>
        @endif

        <h1>{{ $client->personne->prenompersonne }} {{ $client->personne->nompersonne }}</h1>
        <p>Rapport complet des données personnelles (RGPD)</p>
        <p>Généré le {{ date('d/m/Y à H:i') }}</p>
    </div>

    <div class="section-title">1. Informations Personnelles</div>
    <table class="info-table">
        <tr><td class="label">Numéro Client :</td><td>#{{ $client->idclient }}</td></tr>
        <tr><td class="label">Email :</td><td>{{ $client->email }}</td></tr>
        <tr><td class="label">Téléphone :</td><td>{{ $client->telclient }}</td></tr>
        <tr><td class="label">Adresse postale :</td><td>{{ $client->adresserue }}<br>{{ $client->adressecp }} {{ $client->adresseville }}</td></tr>
        <tr><td class="label">Date d'inscription :</td><td>{{ $client->created_at ? $client->created_at->format('d/m/Y') : 'N/A' }}</td></tr>
    </table>

    <div class="section-title">2. Mes Animaux ({{ $client->animaux->count() }})</div>
    @if($client->animaux->count() > 0)
        <table class="data-table">
            <thead>
                <tr><th width="30%">Nom</th><th width="40%">Espèce / Race</th><th width="30%">Né(e) le</th></tr>
            </thead>
            <tbody>
                @foreach($client->animaux as $animal)
                <tr style="page-break-inside: avoid;">
                    <td style="font-weight:bold;">{{ $animal->nomanimal }}</td>
                    <td>{{ $animal->espece->espece ?? 'Inconnue' }} <br> <span style="color:#666; font-size:10px;">{{ $animal->race->raceanimal ?? '' }}</span></td>
                    <td>{{ $animal->datenaissanceanimal ? \Carbon\Carbon::parse($animal->datenaissanceanimal)->format('d/m/Y') : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color:#777; font-style:italic; padding:10px;">Aucun animal enregistré.</p>
    @endif

    <div class="section-title">3. Historique Achats & Soins</div>
    
    
    @if($client->facture->count() > 0)
        
        
        <div class="invoice-header">
            <span class="col col-date">Date</span>
            <span class="col col-desc">Désignation</span>
            <span class="col col-amount">Montant</span>
            <span class="col col-status">Statut</span>
        </div>

        
        <div>
            @foreach($client->facture as $facture)
            <div class="invoice-row">
                <div class="col col-date">
                    {{ \Carbon\Carbon::parse($facture->datefacture)->format('d/m/Y') }}
                </div>
                
                <div class="col col-desc">
                    @php $details = []; @endphp
                    @foreach($facture->prestation as $p) @php $details[] = $p->nomprestation ?? 'Soin'; @endphp @endforeach
                    @foreach($facture->produits as $p) @php $details[] = $p->nomproduit ?? 'Produit'; @endphp @endforeach

                    @if(count($details) > 0)
                        {{ implode(', ', $details) }}
                    @else
                        Facture #{{ $facture->numfacture }}
                    @endif
                </div>
                
                <div class="col col-amount">
                    <strong>{{ number_format($facture->montanttotal, 2) }} €</strong>
                </div>
                
                <div class="col col-status">
                    @php $st = strtolower($facture->statutpaiement); @endphp
                    @if(in_array($st, ['payé','paye','payée','payee']))
                        <span class="badge badge-green">Payé</span>
                    @elseif(in_array($st, ['annulée','annulee','annulé']))
                        <span class="badge badge-red">Annulé</span>
                    @elseif(in_array($st, ['en_attente','non réglée','non payée']))
                        <span class="badge badge-yellow">{{ $facture->statutpaiement }}</span>
                    @else
                        <span class="badge badge-gray">{{ $facture->statutpaiement }}</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

    @else
        <p style="color:#777; font-style:italic; padding:10px;">Aucune facture disponible.</p>
    @endif

    <div class="section-title">4. Galerie Photos ({{ $client->photos->count() }})</div>
    <div class="gallery">
        @forelse($client->photos as $photo)
            @php
                $photoPath = public_path('storage/'.$photo->cheminphoto);
                $photoBase64 = null;
                if(file_exists($photoPath)) {
                    $type = pathinfo($photoPath, PATHINFO_EXTENSION);
                    $data = file_get_contents($photoPath);
                    $photoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                }
            @endphp
            @if($photoBase64)
                <div class="gallery-item">
                    <div style="page-break-inside: avoid;">
                        <img src="{{ $photoBase64 }}">
                        <div class="gallery-meta">IMG #{{ $photo->idphotoclient }}</div>
                    </div>
                </div>
            @endif
        @empty
            <p style="color:#777; font-style:italic; padding:10px;">Votre galerie est vide.</p>
        @endforelse
    </div>

    <div class="footer">
        <p>Ce document contient des données personnelles confidentielles.<br>Hunimalis Inc. - Conformément au RGPD, ce document est généré à la demande exclusive de l'utilisateur.</p>
    </div>

</body>
</html>