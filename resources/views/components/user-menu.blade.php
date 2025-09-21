## 5. Composant pour le modal de profil

<!-- Utilisateur (popup CSS-only, sans flèche) -->
<li class="nav-item user-menu">
    <button class="nav-link position-relative" type="button" aria-haspopup="true" aria-expanded="false">
        <i class="bi bi-person-fill" style="color: #C70039 !important;"></i>
    </button>
    <div class="user-popup">
        @guest
            <div class="mb-3 px-1 text-center">
                <div class="text-muted mb-3" style="font-size: 1rem;">Bienvenue sur El-Papiro !</div>
                <div class="d-grid gap-2">
                    <a href="{{ route('client.login') }}" class="btn btn-sm btn-brand">Se connecter</a>
                    <a href="{{ route('client.register') }}" class="btn btn-sm btn-outline-secondary">S'inscrire</a>
                </div>
            </div>
        @endguest
        @auth
            <div class="account-card px-1">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="avatar-circle">
                        {{ strtoupper(\Illuminate\Support\Str::of(Auth::user()->name)->substr(0, 1)) }}
                    </div>
                    <div>
                        <div class="account-name">{{ Auth::user()->name }}</div>
                        <div class="account-id small">
                            {{ Auth::user()->phone ?? Auth::user()->email }}</div>
                    </div>
                </div>
                <div class="menu-sep"></div>
                <div class="menu-actions d-grid gap-2">
                    <a href="#profile-modal" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-person me-2"></i>Profil
                    </a>
                    <a href="#orders-modal" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-clock-history me-2"></i>Historique des commandes
                    </a>
                </div>
                <div class="menu-sep"></div>
                <form method="POST" action="{{ route('client.logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-brand w-100">
                        <i class="bi bi-box-arrow-right me-2"></i>Se déconnecter
                    </button>
                </form>
            </div>
        @endauth
    </div>
</li>
