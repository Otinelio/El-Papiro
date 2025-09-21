
## 4. Composant pour le menu utilisateur

<!-- Panier -->
<li class="nav-item me-2">
    <a class="nav-link position-relative" href="{{ route('panier.index') }}">
        <i class="bi bi-cart-fill"></i>
        @if (isset($totalProduitPanier) && $totalProduitPanier > 0)
            <span class="badge rounded-circle bg-danger text-white">
                {{ $totalProduitPanier }}
                <span class="visually-hidden">Produits dans le panier</span>
            </span>
        @endif
    </a>
</li>

<!-- Favoris -->
<li class="nav-item me-2">
    <a class="nav-link position-relative" href="{{ route('favoris.index') }}">
        <i class="bi bi-heart-fill"></i>
        @if (isset($totalProduitFavoris) && $totalProduitFavoris > 0)
            <span class="badge rounded-circle bg-danger text-white">
                {{ $totalProduitFavoris }}
                <span class="visually-hidden">Produits favoris</span>
            </span>
        @endif
    </a>
</li>

