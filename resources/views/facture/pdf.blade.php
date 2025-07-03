<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>FACTURE</title>
    <style>
        .pdf-container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .header p {
            margin: 5px 0;
        }

        .table-section {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table-section th, .table-section td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .table-section th {
            background-color: #f2f2f2;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #888;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="pdf-container">
        <div class="header">
            <img src="{{ public_path('logo.png') }}" alt="Logo" style="max-width: 150px;">
            <h1>FATTAH-ISOLATION</h1>
            <p>www.isolationfatah.ma</p>
            <p>Casablanca, MAROC</p>
            <p>ICE : 003577548000065</p>
        </div>
        <div class="content">
            <h2>FACTURE</h2>
            <p><strong>Numéro :</strong> {{ $facture->numero }}</p>
            <p><strong>Date :</strong> {{ $facture->date->format('d/m/Y') }}</p>
            <p><strong>Client :</strong> {{ $facture->nom_client }}</p>
            <p><strong>Adresse :</strong> {{ $facture->adresse_client }}</p>
            <p><strong>ICE :</strong> {{ $facture->ice_client }}</p>
            <p><strong>Trimestre :</strong> {{ $facture->trimestre->nom ?? '' }}</p>
            <table class="table-section">
                <thead>
                    <tr>
                        <th>Réf</th>
                        <th>DÉSIGNATION</th>
                        <th>Unité</th>
                        <th>Quantité</th>
                        <th>Prix Unitaire</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($facture->products as $product)
                    <tr>
                        <td>{{ $product->reference }}</td>
                        <td>{{ $product->designation }}</td>
                        <td>{{ $product->unite }}</td>
                        <td>{{ $product->quantite }}</td>
                        <td>{{ number_format($product->prix_unitaire, 2) }}</td>
                        <td>{{ number_format($product->quantite * $product->prix_unitaire, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="text-align: right; font-size: 1.2em; font-weight: bold;">Total : {{ number_format($facture->total, 2) }} MAD</div>
            <div class="section" style="margin-top: 30px;">
                <div style="font-style: italic; font-weight: bold;">Bon pour accord</div>
                <div style="margin-top: 10px; font-size: 0.95rem;">* Signature et cachet:</div>
                <div style="border: 1px solid #111; width: 250px; height: 100px; margin-top: 10px;"></div>
            </div>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} FATTAH-ISOLATION. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html>
