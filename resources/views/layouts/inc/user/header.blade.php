<header>
    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-2" href="{{ route('user.index') }}">
                El-Papiro
            </a>
            <div class="d-flex align-items-center d-lg-none">
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse pt-2 pb-2" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item mx-1">
                        <a class="nav-link @yield('accueil')" aria-current="page"
                            href="{{ route('user.index') }}">Accueil</a>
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
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <div class="d-flex">
                        <style>
                            :root {
                                --primary-color: #C70039;
                                --secondary-color: #FFC300;
                                --modal-backdrop: rgba(0, 0, 0, 0.5);
                                --modal-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
                                --transition-base: all 0.2s ease-in-out;
                            }

                            /* Surcharge des couleurs Bootstrap */
                            .bg-primary {
                                background-color: var(--primary-color) !important;
                            }

                            .btn-primary {
                                background-color: var(--primary-color);
                                border-color: var(--primary-color);
                            }

                            .btn-primary:hover {
                                background-color: #a5002d;
                                border-color: #a5002d;
                            }

                            /* Style personnalisé pour les boutons de fermeture */
                            .btn-close-white {
                                filter: invert(1) grayscale(100%) brightness(200%);
                                opacity: 0.8;
                                transition: opacity 0.2s;
                            }

                            .btn-close-white:hover {
                                opacity: 1;
                            }

                            /* Effet de flou pour l'arrière-plan des modales */
                            .modal-backdrop.show {
                                backdrop-filter: blur(4px);
                                -webkit-backdrop-filter: blur(4px);
                                opacity: 0.8 !important;
                            }

                            /* Animation d'ouverture des modales */
                            .modal.fade .modal-dialog {
                                transform: translateY(-20px);
                                transition: transform 0.3s ease-out, opacity 0.15s ease-in-out;
                                opacity: 0;
                            }

                            .modal.show .modal-dialog {
                                transform: translateY(0);
                                opacity: 1;
                            }

                            /* Base styles */
                            .nav-link {
                                position: relative;
                                transition: var(--transition-base);
                                padding: 0.5rem 1rem;
                            }

                            .nav-link:hover {
                                color: var(--primary-color) !important;
                                transform: translateY(-1px);
                            }

                            .nav-link .badge {
                                position: absolute;
                                top: 0;
                                right: 0;
                                font-size: 0.65rem;
                                padding: 0.25em 0.5em;
                                transform: translate(25%, -25%);
                            }

                            .nav-link.active {
                                color: var(--primary-color) !important;
                                font-weight: 600;
                                position: relative;
                            }

                            .nav-link.active::after {
                                content: '';
                                position: absolute;
                                bottom: -2px;
                                left: 1rem;
                                right: 1rem;
                                height: 2px;
                                background: var(--primary-color);
                                border-radius: 2px;
                            }

                            /* Badge animation */
                            @keyframes pulse {
                                0% {
                                    transform: scale(1);
                                }

                                50% {
                                    transform: scale(1.15);
                                }

                                100% {
                                    transform: scale(1);
                                }
                            }

                            .badge {
                                animation: pulse 2s infinite;
                                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                            }

                            /* User menu dropdown */
                            .user-menu {
                                position: relative;
                            }

                            .user-menu .user-popup {
                                position: absolute;
                                top: calc(100% + 8px);
                                right: 0;
                                width: 300px;
                                background: #fff;
                                border: 1px solid rgba(0, 0, 0, 0.08);
                                border-radius: 12px;
                                box-shadow: var(--modal-shadow);
                                padding: 0.75rem 0;
                                opacity: 0;
                                visibility: hidden;
                                transform: translateY(10px);
                                transition: var(--transition-base);
                                z-index: 1050;
                            }

                            .user-menu:focus-within .user-popup,
                            .user-menu:hover .user-popup {
                                opacity: 1;
                                visibility: visible;
                                transform: translateY(0);
                            }

                            /* Account card in dropdown */
                            .account-card {
                                padding: 1rem 1.25rem;
                            }

                            .avatar-circle {
                                width: 44px;
                                height: 44px;
                                border-radius: 50%;
                                background: linear-gradient(135deg, var(--primary-color) 0%, #ff6a88 100%);
                                color: #fff;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-weight: 600;
                                font-size: 1.25rem;
                                box-shadow: 0 2px 8px rgba(199, 0, 57, 0.2);
                            }

                            .account-name {
                                font-weight: 600;
                                color: #2d3748;
                                margin-bottom: 0.15rem;
                            }

                            .account-id {
                                color: #6b7280;
                                font-size: 0.85rem;
                            }

                            .menu-sep {
                                border-top: 1px solid rgba(0, 0, 0, 0.05);
                                margin: 0.75rem 0;
                            }

                            .menu-actions .btn {
                                width: 100%;
                                text-align: left;
                                padding: 0.5rem 1.25rem;
                                border-radius: 0;
                                color: #4b5563;
                                font-size: 0.9rem;
                                transition: var(--transition-base);
                            }

                            .menu-actions .btn:hover {
                                background: #f9fafb;
                                color: var(--primary-color);
                                padding-left: 1.5rem;
                            }

                            /* Modal styles */
                            .modal-backdrop {
                                position: fixed;
                                top: 0;
                                left: 0;
                                z-index: 1040;
                                width: 100vw;
                                height: 100vh;
                                background-color: var(--modal-backdrop);
                                backdrop-filter: blur(4px);
                                display: none;
                            }

                            .modal {
                                position: fixed;
                                top: 0;
                                left: 0;
                                z-index: 1050;
                                width: 100%;
                                height: 100%;
                                overflow-x: hidden;
                                overflow-y: auto;
                                outline: 0;
                                display: none;
                            }

                            .modal.show {
                                display: block;
                            }

                            .modal-dialog {
                                position: relative;
                                width: auto;
                                max-width: 500px;
                                margin: 1.75rem auto;
                                pointer-events: none;
                            }

                            .modal-content {
                                position: relative;
                                display: flex;
                                flex-direction: column;
                                width: 100%;
                                pointer-events: auto;
                                background-color: #fff;
                                background-clip: padding-box;
                                border: none;
                                border-radius: 12px;
                                box-shadow: var(--modal-shadow);
                                outline: 0;
                            }

                            .modal-header {
                                display: flex;
                                align-items: center;
                                justify-content: space-between;
                                padding: 1.25rem 1.5rem;
                                border-bottom: 1px solid #f0f0f0;
                            }

                            .modal-title {
                                margin: 0;
                                font-size: 1.25rem;
                                font-weight: 600;
                                color: var(--primary-color);
                            }

                            .modal-body {
                                position: relative;
                                flex: 1 1 auto;
                                padding: 1.5rem;
                                max-height: 70vh;
                                overflow-y: auto;
                            }

                            .modal-footer {
                                display: flex;
                                flex-wrap: wrap;
                                align-items: center;
                                justify-content: flex-end;
                                padding: 1rem 1.5rem;
                                border-top: 1px solid #f0f0f0;
                                gap: 0.5rem;
                            }

                            .btn-close {
                                padding: 0.5rem;
                                margin: -0.5rem -0.5rem -0.5rem auto;
                                background-color: transparent;
                                border: 0;
                                border-radius: 0.25rem;
                                opacity: 0.5;
                                transition: var(--transition-base);
                            }

                            .btn-close:hover {
                                opacity: 0.75;
                                background-color: rgba(0, 0, 0, 0.05);
                            }

                            /* Form elements */
                            .form-label {
                                font-weight: 500;
                                margin-bottom: 0.5rem;
                                color: #4b5563;
                                font-size: 0.875rem;
                            }

                            .form-control {
                                border-radius: 8px;
                                padding: 0.5rem 0.75rem;
                                border: 1px solid #e5e7eb;
                                transition: var(--transition-base);
                            }

                            .form-control:focus {
                                border-color: var(--primary-color);
                                box-shadow: 0 0 0 3px rgba(199, 0, 57, 0.1);
                            }

                            .form-text-muted {
                                color: #6b7280;
                                font-size: 0.8125rem;
                                margin-top: 0.25rem;
                            }

                            /* Buttons */
                            .btn {
                                padding: 0.5rem 1.25rem;
                                border-radius: 8px;
                                font-weight: 500;
                                transition: var(--transition-base);
                                display: inline-flex;
                                align-items: center;
                                justify-content: center;
                                gap: 0.5rem;
                            }

                            .btn-sm {
                                padding: 0.375rem 0.75rem;
                                font-size: 0.8125rem;
                            }

                            .btn-brand {
                                background-color: var(--primary-color);
                                border-color: var(--primary-color);
                                color: #fff;
                            }

                            .btn-brand:hover {
                                background-color: #b0002f;
                                border-color: #b0002f;
                                transform: translateY(-1px);
                                box-shadow: 0 4px 12px rgba(199, 0, 57, 0.15);
                            }

                            .btn-outline-secondary {
                                border: 1px solid #e5e7eb;
                                color: #4b5563;
                                background-color: #fff;
                            }

                            .btn-outline-secondary:hover {
                                color: var(--primary-color);
                                border-color: var(--primary-color);
                                background-color: #fff;
                            }

                            .btn-light {
                                background-color: #f9fafb;
                                color: #4b5563;
                            }

                            .btn-light:hover {
                                background-color: #f3f4f6;
                            }
                        </style>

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
                        <!-- Utilisateur (popup CSS-only, sans flèche) -->
                        <li class="nav-item user-menu">
                            <button class="nav-link position-relative" type="button" aria-haspopup="true"
                                aria-expanded="false">
                                <i class="bi bi-person-fill" style="color: #C70039 !important;"></i>
                            </button>
                            <div class="user-popup">
                                @guest
                                    <div class="mb-2 px-1 small text-muted">Bienvenue !</div>
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('client.login') }}" class="btn btn-sm btn-brand">Se connecter</a>
                                        <a href="{{ route('client.register') }}"
                                            class="btn btn-sm btn-outline-secondary">S'inscrire</a>
                                    </div>
                                @endguest
                                @auth
                                    <div class="account-card px-1">
                                        <div class="d-flex align-items-center gap-2 mb-2">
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
                                            <a href="#profile-modal" class="btn btn-sm btn-outline-secondary">Profil</a>
                                            <a href="#orders-modal" class="btn btn-sm btn-outline-secondary">Historique des
                                                commandes</a>
                                        </div>
                                        <div class="menu-sep"></div>
                                        <form method="POST" action="{{ route('client.logout') }}" class="mt-1">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-brand w-100">Se
                                                déconnecter</button>
                                        </form>
                                    </div>
                                @endauth
                            </div>
                        </li>
                    </div>
                </ul>


            </div>
        </div>
    </nav>
</header>

@auth
    <!-- Profile Modal -->
    <div class="modal fade" id="profile-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title mb-0">
                        <i class="bi bi-person-gear me-2" style="color:white !important;"> Informations personnelles</i>
                    </h5>
                    <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal"
                        aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('client.profile.update') }}" class="needs-validation"
                        novalidate>
                        @csrf
                        <div class="mb-4">
                            <h6 class="mb-3 text-muted">Informations de base</h6>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="name" class="form-label">Nom complet</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ old('name', Auth::user()->name) }}" required>
                                    <div class="invalid-feedback">
                                        Veuillez entrer votre nom complet.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Adresse email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ old('email', Auth::user()->email) }}" required>
                                    <div class="form-text">Votre email est utilisé pour les notifications.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Téléphone</label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                        value="{{ old('phone', Auth::user()->phone) }}"
                                        placeholder="Ex: +228 90 12 34 56">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="mb-3 text-muted">Changer le mot de passe</h6>
                            <div class="alert alert-info small">
                                <i class="bi bi-info-circle me-2"></i>Laissez ces champs vides pour conserver votre mot de
                                passe actuel.
                            </div>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="current_password" class="form-label">Mot de passe actuel</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="current_password"
                                            name="current_password" autocomplete="current-password">
                                        <button class="btn btn-outline-secondary toggle-password" type="button">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    <div class="form-text">Obligatoire uniquement pour changer le mot de passe.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="password" class="form-label">Nouveau mot de passe</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="password" name="password"
                                            autocomplete="new-password">
                                        <button class="btn btn-outline-secondary toggle-password" type="button">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label">Confirmer le mot de
                                        passe</label>
                                    <input type="password" class="form-control" id="password_confirmation"
                                        name="password_confirmation" autocomplete="new-password">
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #e9ecef;">
                            <button type="button" class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn" style="background-color: #C70039; color: white;">
                                <i class="bi bi-save me-1"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endauth

<!-- Orders History Modal -->
<div class="modal fade" id="orders-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title mb-0">
                    <i class="bi bi-clock-history me-2" style="color:white !important;"> Historique des commandes</i>
                </h5>
                <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal"
                    aria-label="Fermer"></button>
            </div>
            <div class="modal-body p-0">
                @auth
                    @php
                        $orders = Auth::user()
                            ->commandes()
                            ->latest()
                            ->with(['produits.produit.categorie', 'notification'])
                            ->limit(5)
                            ->get();
                    @endphp

                    @if ($orders->isEmpty())
                        <div class="text-muted">Aucune commande trouvée.</div>
                    @else
                        @foreach ($orders as $cmd)
                            <div class="border rounded-3 mb-3">
                                <div class="p-3 d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-semibold" style="color: var(--primary-color);">Commande
                                            #{{ $cmd->id }}</div>
                                        <div class="small text-muted">Le {{ $cmd->created_at->format('d/m/Y H:i') }}</div>
                                        <div class="small">
                                            @switch($cmd->mode_paiement)
                                                @case('delivery')
                                                    <i class="bi bi-cash me-1"></i>Paiement à la livraison
                                                @break

                                                @case('pickup')
                                                    <i class="bi bi-shop me-1"></i>Retrait en boutique
                                                @break

                                                @case('cinetpay')
                                                    <i class="bi bi-credit-card me-1"></i>Paiement en ligne
                                                @break
                                            @endswitch
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div>
                                            @switch($cmd->statut)
                                                @case('pending')
                                                    <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>En
                                                        attente</span>
                                                @break

                                                @case('pay-on-delivery')
                                                    <span class="badge bg-info"><i class="bi bi-truck me-1"></i>Livraison</span>
                                                @break

                                                @case('pickup')
                                                    <span class="badge bg-primary"><i class="bi bi-shop me-1"></i>À retirer</span>
                                                @break

                                                @case('completed')
                                                    <span class="badge bg-success"><i
                                                            class="bi bi-check-circle me-1"></i>Terminée</span>
                                                @break

                                                @default
                                                    <span class="badge bg-secondary">{{ $cmd->statut }}</span>
                                            @endswitch
                                        </div>
                                        <div class="fw-semibold mt-2">
                                            {{ number_format($cmd->montant_total, 0, ',', ' ') }}
                                            FCFA</div>
                                    </div>
                                </div>

                                <div class="px-3 pb-3">
                                    @php $items = $cmd->produits; @endphp
                                    @if ($items->isEmpty())
                                        <div class="small text-muted">Aucun produit</div>
                                    @else
                                        <div class="table-responsive">
                                            <table class="table table-sm align-middle mb-2">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Produit</th>
                                                        <th>PU</th>
                                                        <th>Qté</th>
                                                        <th class="text-end">Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($items as $it)
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <img src="{{ asset('assets/produits/' . ($it->produit->image ?? '')) }}"
                                                                        alt="{{ $it->produit->name ?? '' }}"
                                                                        class="img-thumbnail me-2"
                                                                        style="width:40px;height:40px;object-fit:cover;">
                                                                    <div>
                                                                        <div>{{ $it->produit->name ?? 'Produit' }}</div>
                                                                        @if (optional($it->produit->categorie)->name)
                                                                            <small
                                                                                class="text-muted">{{ $it->produit->categorie->name }}</small>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>{{ number_format($it->prix, 0, ',', ' ') }} FCFA</td>
                                                            <td>{{ $it->quantite }}</td>
                                                            <td class="text-end">
                                                                {{ number_format($it->prix * $it->quantite, 0, ',', ' ') }}
                                                                FCFA</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="d-flex justify-content-between small">
                                            <span>Total produits</span>
                                            <span>{{ $items->sum('quantite') }} article(s)</span>
                                        </div>
                                    @endif

                                    {{-- Notifications --}}
                                    @if ($cmd->notification)
                                        <div class="mt-2">
                                            <small class="fw-semibold">Notifications envoyées :</small>
                                            <div class="d-flex gap-2 mt-1">
                                                <span
                                                    class="badge {{ $cmd->notification->whatsapp_sent ? 'bg-success' : 'bg-secondary' }}">
                                                    <i class="bi bi-whatsapp me-1"></i> WhatsApp
                                                </span>
                                                <span
                                                    class="badge {{ $cmd->notification->email_sent ? 'bg-success' : 'bg-secondary' }}">
                                                    <i class="bi bi-envelope me-1"></i> Email
                                                </span>
                                                <span
                                                    class="badge {{ $cmd->notification->sms_sent ? 'bg-success' : 'bg-secondary' }}">
                                                    <i class="bi bi-chat-left-text me-1"></i> SMS
                                                </span>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-end mt-2">
                                        <a href="{{ route('checkout.resume', $cmd->numero_commande) }}"
                                            class="btn btn-sm btn-outline-secondary">Détails</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="text-end">
                            <a href="{{ route('user.commandes.index') }}" class="btn btn-brand btn-sm">Voir tout
                                l'historique</a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bi bi-person-x fs-1 text-muted"></i>
                        </div>
                        <h5 class="text-muted">Session requise</h5>
                        <p class="text-muted mb-4">Veuillez vous connecter pour voir votre historique de commandes.</p>
                        <a href="{{ route('client.login') }}" class="btn btn-brand">Se connecter</a>
                    </div>
                @endauth
            </div>
            <div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #e9ecef;">
                <form method="POST" action="{{ route('user.commandes.clear') }}" class="me-auto"
                    onsubmit="return confirm('Voulez-vous vraiment vider votre historique (hors commandes terminées) ?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="bi bi-trash3 me-1"></i> Vider l'historique
                    </button>
                </form>
                <a href="{{ route('user.commandes.index') }}" class="btn"
                    style="background-color: #FFC300; color: #000;">
                    <i class="bi bi-list-ul me-1"></i> Voir tout
                </a>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Toggle password visibility
    document.addEventListener('DOMContentLoaded', function() {
        // Gestion de l'affichage des mots de passe
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const input = this.previousElementSibling;
                const icon = this.querySelector('i');
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                icon.classList.toggle('bi-eye');
                icon.classList.toggle('bi-eye-slash');
            });
        });

        // Gestion des modales via hash dans l'URL
        function handleHashChange() {
            const modalId = window.location.hash.substring(1);
            const modal = document.getElementById(modalId);

            if (modal) {
                const bsModal = new bootstrap.Modal(modal);
                bsModal.show();

                // Nettoyer l'URL après l'ouverture de la modale
                history.replaceState('', document.title, window.location.pathname + window.location.search);
            }
        }

        // Écouter les changements de hash
        window.addEventListener('hashchange', handleHashChange);

        // Vérifier le hash au chargement de la page
        if (window.location.hash) {
            handleHashChange();
        }

        // Validation des formulaires
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    });
</script>

<!-- Forgot Password Modal (single, simple form) -->
<div id="forgot-password-modal" class="custom-modal" aria-hidden="true"
    style="position:fixed; inset:0; z-index:1050; display:none;">
    <div class="custom-modal-backdrop" style="position:fixed; inset:0; background:rgba(0,0,0,.45);"></div>
    <div class="custom-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="fp-title"
        style="max-width:560px; margin:8vh auto; background:#fff; border-radius:12px; box-shadow:0 16px 40px rgba(0,0,0,.2); overflow:hidden; position:relative; font-size: calc(1rem + 6px);">
        <div class="custom-modal-header"
            style="display:flex; align-items:center; justify-content:space-between; padding:14px 18px; border-bottom:1px solid #eee; background:#fafafa;">
            <h5 id="fp-title" class="m-0" style="font-size: calc(1rem + 6px); color: var(--primary-color);">
                Réinitialiser le mot de passe</h5>
            <a href="#" aria-label="Fermer"
                style="text-decoration:none; color:#666; font-size:22px; line-height:1;">&times;</a>
        </div>
        <div class="custom-modal-body" style="padding:16px 18px; max-height:70vh; overflow-y:auto;">
            <p class="text-muted" style="margin:0 0 12px;">Choisissez la méthode, envoyez le code, puis réinitialisez.
            </p>

            <form id="fp-form" method="POST" data-url-send-email="{{ route('client.password.forgot.send') }}"
                data-url-send-phone="{{ route('client.password.forgot.phone.send') }}"
                data-url-reset-email="{{ route('client.password.reset') }}"
                data-url-reset-phone="{{ route('client.password.reset.phone') }}">
                @csrf

                <div class="row g-2">
                    <div class="col-12">
                        <label class="form-label small mb-1">Méthode</label>
                        <select id="fp-method" name="method" class="form-select form-select-sm" required>
                            <option value="email" {{ old('email') ? 'selected' : '' }}>Email</option>
                            <option value="phone" {{ old('phone') ? 'selected' : '' }}>Téléphone (SMS / WhatsApp)
                            </option>
                        </select>
                    </div>

                    <div class="col-12" id="fp-email-wrap">
                        <label class="form-label small mb-1">Email</label>
                        <input type="email" name="email" class="form-control form-control-sm"
                            value="{{ old('email', optional(Auth::user())->email) }}">
                    </div>

                    <div class="col-12 d-none" id="fp-phone-wrap">
                        <div class="row g-2">
                            <div class="col-12 col-md-7">
                                <label class="form-label small mb-1">Téléphone</label>
                                <input type="text" name="phone" class="form-control form-control-sm"
                                    value="{{ old('phone', optional(Auth::user())->phone) }}"
                                    placeholder="Ex: +228XXXXXXXX">
                            </div>
                            <div class="col-12 col-md-5">
                                <label class="form-label small mb-1">Canal</label>
                                <select name="channel" class="form-select form-select-sm">
                                    <option value="sms" {{ old('channel') === 'sms' ? 'selected' : '' }}>SMS
                                    </option>
                                    <option value="whatsapp" {{ old('channel') === 'whatsapp' ? 'selected' : '' }}>
                                        WhatsApp</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small mb-1">Code</label>
                        <input type="text" name="code" class="form-control form-control-sm"
                            placeholder="6 chiffres">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small mb-1">Nouveau mot de passe</label>
                        <input type="password" name="password" class="form-control form-control-sm">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small mb-1">Confirmer</label>
                        <input type="password" name="password_confirmation" class="form-control form-control-sm">
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-sm btn-outline-secondary" data-action="send">Envoyer le
                        code</button>
                    <button type="submit" class="btn btn-sm btn-brand" data-action="reset">Réinitialiser</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Modal visibility (hash-based)
    function toggleHashModals() {
        const id = window.location.hash;
        document.querySelectorAll('.custom-modal').forEach(m => {
            m.style.display = (id && '#' + m.id === id) ? 'block' : 'none';
        });
    }
    window.addEventListener('hashchange', toggleHashModals);
    window.addEventListener('load', toggleHashModals);

    // Close actions
    document.addEventListener('click', function(e) {
        const closeBtn = e.target.closest('#forgot-password-modal .custom-modal-header a[aria-label="Fermer"]');
        if (closeBtn) {
            e.preventDefault();
            history.replaceState(null, '', window.location.pathname + window.location.search);
            toggleHashModals();
        }
        const backdrop = e.target.closest('.custom-modal-backdrop');
        if (backdrop) {
            history.replaceState(null, '', window.location.pathname + window.location.search);
            toggleHashModals();
        }
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && window.location.hash === '#forgot-password-modal') {
            history.replaceState(null, '', window.location.pathname + window.location.search);
            toggleHashModals();
        }
    });

    // Single form logic
    (function() {
        const form = document.getElementById('fp-form');
        if (!form) return;
        const method = document.getElementById('fp-method');
        const emailWrap = document.getElementById('fp-email-wrap');
        const phoneWrap = document.getElementById('fp-phone-wrap');

        const emailInput = form.querySelector('input[name="email"]');
        const phoneInput = form.querySelector('input[name="phone"]');
        const channelSelect = form.querySelector('select[name="channel"]');
        const codeInput = form.querySelector('input[name="code"]');
        const passInput = form.querySelector('input[name="password"]');
        const passConf = form.querySelector('input[name="password_confirmation"]');

        function applyMethodUI() {
            const isEmail = method.value === 'email';
            emailWrap.classList.toggle('d-none', !isEmail);
            phoneWrap.classList.toggle('d-none', isEmail);

            // Requireds for send/reset flows will be toggled at submit time; keep minimal here
            emailInput.toggleAttribute('required', isEmail);
            phoneInput.toggleAttribute('required', !isEmail);
            channelSelect.toggleAttribute('required', !isEmail);
        }
        method.addEventListener('change', applyMethodUI);
        applyMethodUI();

        // Decide endpoint based on clicked button and method
        form.addEventListener('submit', function(e) {
            const btn = form._clickedBtn;
            if (!btn) {
                return;
            }
            const action = btn.dataset.action; // send | reset
            const isEmail = method.value === 'email';

            // Toggle required fields depending on action
            if (action === 'send') {
                codeInput.removeAttribute('required');
                passInput.removeAttribute('required');
                passConf.removeAttribute('required');
            } else {
                codeInput.setAttribute('required', 'required');
                passInput.setAttribute('required', 'required');
                passConf.setAttribute('required', 'required');
            }

            const url = (action === 'send') ?
                (isEmail ? form.dataset.urlSendEmail : form.dataset.urlSendPhone) :
                (isEmail ? form.dataset.urlResetEmail : form.dataset.urlResetPhone);
            form.setAttribute('action', url);
        });

        // Capture which submit button was used
        form.querySelectorAll('button[type="submit"]').forEach(b => {
            b.addEventListener('click', function() {
                form._clickedBtn = this;
            });
        });
    })();
</script>
