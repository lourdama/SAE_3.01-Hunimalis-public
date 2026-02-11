<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Facture N° {{ $facture->numfacture }}</title>
    <style nonce="{{ $cspNonce }}">
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }
        
        .layout-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .layout-table td {
            vertical-align: top;
        }

        .company-col {
            width: 50%;
            padding-right: 20px;
        }
        .logo-img {
            max-height: 80px;
            max-width: 250px;
            margin-bottom: 15px;
            display: block;
        }
        .logo h1 {
            margin: 0;
            color: #4F46E5; 
            font-size: 24px;
            margin-bottom: 10px;
        }
        .company-info {
            font-size: 11px;
            line-height: 1.4;
            color: #555;
        }
        .company-name {
            font-size: 14px;
            font-weight: bold;
            color: #4F46E5; /* Bleu Hunimalis */
            margin-bottom: 5px;
            display: block;
        }

        .client-col {
            width: 50%;
            text-align: right;
        }
        .invoice-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .invoice-date {
            font-size: 12px;
            color: #555;
            margin-bottom: 10px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border: 1px solid;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            border-radius: 4px;
            margin-bottom: 20px; /* Espace avant la boite client */
        }
        .status-paid {
            color: #10B981; /* Vert */
            border-color: #10B981;
            background-color: #ECFDF5;
        }
        .status-unpaid {
            color: #EF4444; /* Rouge */
            border-color: #EF4444;
            background-color: #FEF2F2;
        }
        .status-draft {
            color: #F59E0B; /* Orange */
            border-color: #F59E0B;
            background-color: #FFFBEB;
        }

        .client-box {
            background-color: #f9fafb; /* Gris très clair */
            border: 1px solid #e5e7eb;
            padding: 15px;
            text-align: left; /* Le texte dans la boite reste à gauche */
            width: 220px; /* Largeur fixe pour la boite client */
            float: right; 
        }
        .client-box-label {
            font-size: 10px;
            text-transform: uppercase;
            color: #6B7280;
            margin-bottom: 5px;
            display: block;
        }
        .client-name-text {
            font-size: 13px;
            font-weight: bold;
            color: #111;
            margin-bottom: 3px;
            display: block;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            margin-bottom: 20px;
            clear: both; 
        }
        .items-table th {
            background-color: #F3F4F6; /* Gris clair comme sur votre image */
            color: #374151; /* Texte gris foncé */
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
            padding: 10px;
            text-align: left;
            border-bottom: 2px solid #E5E7EB;
        }
        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            font-size: 11px;
        }
        
        .col-right, .text-right { text-align: right; }
        .col-center, .text-center { text-align: center; }

        .totals-table {
            width: 40%;
            margin-left: auto; /* Aligner à droite */
            margin-top: 20px;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 5px 0;
            text-align: right;
            font-size: 12px;
        }
        .total-label {
            color: #555;
            padding-right: 15px;
            font-weight: bold;
        }
        .total-value {
            color: #333;
        }
        
        .final-row td {
            padding-top: 10px;
            border-top: 1px solid #eee;
        }
        .net-to-pay-label {
            color: #4F46E5;
            font-weight: bold;
            font-size: 14px;
            padding-right: 15px;
        }
        .net-to-pay-value {
            color: #4F46E5;
            font-weight: bold;
            font-size: 16px;
        }

        .footer {
            position: fixed;
            bottom: -30px;
            left: 0; right: 0;
            height: 40px;
            text-align: center;
            font-size: 9px;
            color: #9CA3AF;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>
<body>
@php
    $sommeTheoriqueTTC = 0;
    foreach($facture->achats as $achat) {
        $sommeTheoriqueTTC += $achat->prixht * $achat->quantiteachetee * (1 + $achat->taxeapplicable/100);
    }
    foreach($facture->prestation as $presta) {
        $qte = $presta->pivot->quantitereserver ?? 1;
        $taxe = $presta->taxeapplicable ?? 20;
        $sommeTheoriqueTTC += $presta->prixht * $qte * (1 + $taxe/100);
    }
    $deductionSolde = $sommeTheoriqueTTC - $facture->montanttotal;
@endphp

    <table class="layout-table">
        <tr>
            <td class="company-col">
                @if(isset($logoBase64) && $logoBase64)
                    <img src="{{ $logoBase64 }}" class="logo-img" alt="Logo">
                @else
                    <div class="logo">
                        <h1>{{ $pro->nometablissement ?? 'Hunimalis' }}</h1>
                    </div>
                @endif

                <div class="company-info">
                    <span class="company-name">{{ $pro->nometablissement }}</span>
                    {{ $pro->prenompro ?? '' }} {{ $pro->nompro ?? '' }}<br>
                    {{ $pro->adresserue }}<br>
                    {{ $pro->adressecp }} {{ $pro->adresseville }}<br>
                    Tél : {{ $pro->telpro }} | Email : {{ $pro->emailpro }}<br>
                    SIRET : {{ $pro->siretpro }}
                </div>
            </td>

            <td class="client-col">
                <div class="invoice-title">FACTURE N° {{ $facture->numfacture }}</div>
                <div class="invoice-date">Date : {{ \Carbon\Carbon::parse($facture->datefacture)->format('d/m/Y') }}</div>

                @if($facture->statutpaiement == 'Payé')
                    <div class="status-badge status-paid">PAYÉE</div>
                @elseif($facture->statutpaiement == 'En attente')
                    <div class="status-badge status-draft">BROUILLON</div>
                @else
                    <div class="status-badge status-unpaid">À RÉGLER</div>
                @endif

                <div class="client-box">
                    <span class="client-box-label">FACTURÉ À :</span>
                    <span class="client-name-text">
                        {{ $facture->client->personne->prenompersonne ?? '' }} 
                        {{ $facture->client->personne->nompersonne ?? ($facture->client->nompersonne ?? 'Client') }}
                    </span>
                    <div style="font-size: 11px; color: #444; line-height: 1.3;">
                        {{ $facture->client->adresserue }}<br>
                        {{ $facture->client->adressecp }} {{ $facture->client->adresseville }}<br>
                        {{ $facture->client->adressepays ?? 'FRANCE' }}
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th width="45%">DÉSIGNATION</th>
                <th class="col-center" width="10%">QTÉ</th>
                <th class="col-right" width="15%">PRIX UNIT. HT</th>
                <th class="col-center" width="10%">TVA</th>
                <th class="col-right" width="20%">TOTAL HT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($facture->achats as $achat)
            <tr>
                <td>{{ $achat->produit->nomproduit ?? 'Produit' }}</td>
                <td class="col-center">{{ $achat->quantiteachetee }}</td>
                <td class="col-right">{{ number_format($achat->prixht, 2, ',', ' ') }} €</td>
                <td class="col-center">{{ $achat->taxeapplicable }}%</td>
                <td class="col-right">{{ number_format($achat->prixht * $achat->quantiteachetee, 2, ',', ' ') }} €</td>
            </tr>
            @endforeach

            @foreach($facture->prestation as $presta)
            <tr>
                <td>{{ $presta->nomprestation }}</td>
                
                <td class="text-center">{{ $presta->pivot->quantitereserver ?? 1 }}</td>
                <td class="text-right">{{ number_format($presta->prixht, 2) }} €</td>
                <td class="text-center">{{ $presta->taxeapplicable ?? 20 }}%</td>
                <td class="text-right">{{ number_format($presta->prixht * ($presta->pivot->quantitereserver ?? 1), 2) }} €</td>
            </tr>
            @endforeach

            @if($deductionSolde > 0.01)
            <tr>
                <td>Déduction Solde Client</td>
                <td class="text-center">1</td>
                <td class="text-right">-{{ number_format($deductionSolde / 1.20, 2) }} €</td>
                <td class="text-center">20%</td>
                <td class="text-right">-{{ number_format($deductionSolde / 1.20, 2) }} €</td>
            </tr>
            @endif
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <td class="total-label">Total H.T :</td>
            <td class="total-value">
                @php $totalHT = $facture->montanttotal / 1.20; @endphp
                {{ number_format($totalHT, 2, ',', ' ') }} €
            </td>
        </tr>
        <tr>
            <td class="total-label">Total TVA (20%) :</td>
            <td class="total-value">{{ number_format($facture->montanttotal - $totalHT, 2, ',', ' ') }} €</td>
        </tr>

        @if(!is_null($fraisPercent ?? null))
                <tr>
                    <td style="border: none;" class="text-right">Montant de base (TTC) :</td>
                    <td style="border: none;" class="text-right">{{ number_format($montantBase, 2, ',', ' ') }} €</td>
                </tr>
                <tr>
                    <td style="border: none;" class="text-right">Frais d'annulation :</td>
                    <td style="border: none;" class="text-right">{{ number_format($fraisPercent, 2, ',', ' ') }} %</td>
                </tr>
                @if(!empty($motif ?? null))
                <tr>
                    <td style="border: none;" class="text-right">Motif :</td>
                    <td style="border: none;" class="text-right">{{ $motif }}</td>
                </tr>
                @endif
        @endif

        <tr class="final-row">
            <td class="net-to-pay-label">Net à payer :</td>
            <td class="net-to-pay-value">{{ number_format($facture->montanttotal, 2, ',', ' ') }} €</td>
        </tr>
    </table>

    <div class="footer">
        {{ $pro->nometablissement }} - {{ $pro->adresserue }} {{ $pro->adressecp }} {{ $pro->adresseville }}<br>
        Tél : {{ $pro->telpro }} - Email : {{ $pro->emailpro }} - SIRET : {{ $pro->siretpro }}
    </div>

</body>
</html>