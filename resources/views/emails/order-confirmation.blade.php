<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résumé de la commande</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { max-width: 640px; margin: 0 auto; padding: 16px; }
        .header { background: #C70039; color: #fff; padding: 16px; border-radius: 6px; }
        .card { border: 1px solid #eee; border-radius: 6px; padding: 16px; margin-top: 16px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .table th, .table td { text-align: left; padding: 8px; border-bottom: 1px solid #f0f0f0; }
        .total { font-size: 18px; font-weight: bold; color: #C70039; }
        a.button { display: inline-block; background: #C70039; color: #fff !important; padding: 10px 16px; border-radius: 4px; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Merci pour votre commande {{ $commande->numero_commande }}</h2>
        <p>Bonjour {{ $commande->nom_client }}, voici le récapitulatif de votre commande.</p>
    </div>

    <div class="card">
        <h3>Détails</h3>
        <p><strong>Adresse:</strong> {{ $commande->adresse }}, {{ $commande->ville }}, {{ $commande->pays }}</p>
        @if(!empty($commande->telephone_client))
            <p><strong>Téléphone:</strong> {{ $commande->telephone_client }}</p>
        @endif
        @if(!empty($commande->email_client))
            <p><strong>Email:</strong> {{ $commande->email_client }}</p>
        @endif
    </div>

    <div class="card">
        <h3>Produits</h3>
        <table class="table">
            <thead>
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix</th>
                <th>Total</th>
            </tr>
            </thead>
            <tbody>
            @foreach($items as $it)
                <tr>
                    <td>{{ $it['produit']['name'] ?? '' }}</td>
                    <td>{{ $it['quantite'] }}</td>
                    <td>{{ number_format($it['prix'], 0, ',', ' ') }} FCFA</td>
                    <td>{{ number_format($it['prix'] * $it['quantite'], 0, ',', ' ') }} FCFA</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <p class="total">Total: {{ number_format($total, 0, ',', ' ') }} FCFA</p>
    </div>

    <div class="card" style="text-align:center;">
        <p>Vous pouvez consulter votre commande à tout moment:</p>
        <p><a href="{{ $orderLink }}" class="button">Voir le résumé</a></p>
    </div>

    <p style="font-size:12px;color:#777;">Cet email a été envoyé automatiquement par El Papiro.</p>
</div>
</body>
</html>
