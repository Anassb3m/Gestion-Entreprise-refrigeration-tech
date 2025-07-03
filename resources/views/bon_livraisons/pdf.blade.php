<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>BON DE LIVRAISON</title>
    <style>
        .pdf-container { width: 100%; max-width: 800px; margin: 0 auto; font-family: Arial, sans-serif; font-size: 14px; }
        .header { text-align: left; margin-bottom: 20px; }
        .header img { max-width: 120px; margin-bottom: 10px; }
        .header h1 { margin: 0; font-size: 22px; }
        .header p { margin: 2px 0; }
        .table-section { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table-section th, .table-section td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        .table-section th { background-color: #f2f2f2; }
        .footer { text-align: center; font-size: 12px; color: #888; margin-top: 20px; }
        .flex-row { display: flex; justify-content: space-between; align-items: flex-start; }
        .signature-section { text-align: right; margin-top: 30px; width: 100%; display: flex; justify-content: flex-end; }
        .signature-box { border: 1px solid #111; width: 250px; height: 100px; margin-top: 10px; margin-left: auto; }
    </style>
</head>
<body>
    <div class="pdf-container">
        <div class="header">
            <img src="{{ public_path('logo.png') }}" alt="Logo">
            <div><strong>FATTAH-ISOLATION</strong></div>
            <div>www.isolationfatah.ma</div>
            <div>Casablanca, MAROC</div>
            <div>ICE : 003577548000065</div>
        </div>
        <div class="content">
            <h2>BON DE LIVRAISON</h2>
            <p><strong>Numéro :</strong> {{ $bonLivraison->numero }}</p>
            <p><strong>Date :</strong> {{ $bonLivraison->date->format('d/m/Y') }}</p>
            <p><strong>Client :</strong> {{ $bonLivraison->nom_client }}</p>
            <p><strong>Adresse :</strong> {{ $bonLivraison->adresse_client }}</p>
            <p><strong>ICE :</strong> {{ $bonLivraison->ice_client }}</p>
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
                    @foreach($bonLivraison->products as $product)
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
            <div class="flex-row">
                <div></div>
                <div style="text-align: right; font-size: 1.2em; font-weight: bold;">Total : {{ number_format($bonLivraison->total, 2) }} MAD</div>
            </div>
            <div class="signature-section">
                <div>
                    <div style="font-style: italic; font-weight: bold;">Bon pour accord</div>
                    <div style="margin-top: 10px; font-size: 0.95rem;">* Signature et cachet:</div>
                    <div class="signature-box"></div>
                </div>
            </div>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} FATTAH-ISOLATION. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html>
