## 3. Composant pour les icônes d'action (panier, favoris)

<ul class="navbar-nav mx-auto mb-2 mb-lg-0">
    <li class="nav-item mx-1">
        <a class="nav-link @yield('accueil')" aria-current="page" href="{{ route('user.index') }}">Accueil</a>
    </li>
    <li class="nav-item mx-1">
        <a class="nav-link @yield('boutique')" href="{{ route('user.boutique') }}">Boutique</a>
    </li>
    {{-- <li class="nav-item mx-1">
        <a class="nav-link @yield('detailboutique')" href="{{ route(" user.detailboutique", ) }}">Détail de la
          Boutique</a>
    </li> --}}
    <li class="nav-item mx-1">
        <a class="nav-link @yield('panier')" href="{{ route('panier.index') }}">Panier</a>
    </li>
    <li class="nav-item mx-1">
        <a class="nav-link @yield('checkout')" href="{{ route('user.checkout') }}">Check-out</a>
    </li>
</ul>
