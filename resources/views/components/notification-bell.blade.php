@php
    $nouvelles_commandes = \App\Models\Commande::where('statut', 'en_attente')
        ->where('created_at', '>=', now()->subDays(7))
        ->count();

    $commandes_en_attente = \App\Models\Commande::where('statut', 'en_attente')
        ->where('created_at', '<', now()->subDays(7))
        ->count();

    $total_notifications = $nouvelles_commandes + $commandes_en_attente;
@endphp

<li class="nav-item dropdown">
    <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-bell"></i>
        @if ($total_notifications > 0)
            <span class="badge bg-danger badge-number">{{ $total_notifications }}</span>
        @endif
    </a>

    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
        <li class="dropdown-header">
            <i class="bi bi-bell-fill me-2"></i>
            Notifications
            @if ($total_notifications > 0)
                <span class="badge bg-primary ms-2">{{ $total_notifications }}</span>
            @endif
        </li>
        <li>
            <hr class="dropdown-divider">
        </li>

        @if ($nouvelles_commandes > 0)
            <li class="notification-item">
                <i class="bi bi-exclamation-circle text-warning"></i>
                <div>
                    <h4>{{ $nouvelles_commandes }} nouvelle(s) commande(s)</h4>
                    <p>Commandes reçues cette semaine</p>
                    <p class="text-muted small">{{ now()->subDays(7)->format('d/m/Y') }} - {{ now()->format('d/m/Y') }}
                    </p>
                </div>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>
        @endif

        @if ($commandes_en_attente > 0)
            <li class="notification-item">
                <i class="bi bi-clock text-danger"></i>
                <div>
                    <h4>{{ $commandes_en_attente }} commande(s) en attente</h4>
                    <p>Commandes en attente depuis plus d'une semaine</p>
                    <p class="text-muted small">Nécessitent une attention urgente</p>
                </div>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>
        @endif

        @if ($total_notifications == 0)
            <li class="notification-item">
                <i class="bi bi-check-circle text-success"></i>
                <div>
                    <h4>Aucune notification</h4>
                    <p>Toutes les commandes sont à jour</p>
                </div>
            </li>
        @endif

        <li class="dropdown-footer">
            <a href="{{ route('commande.index') }}" class="btn btn-primary btn-sm text-decoration-none">
                <i class="bi bi-eye me-1 text-white ">Voir toutes les commandes</i>
            </a>
        </li>
    </ul>
</li>

<style>
    .notification-item {
        display: flex;
        align-items: flex-start;
        padding: 1rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-item i {
        font-size: 1.5rem;
        margin-right: 1rem;
        margin-top: 0.25rem;
    }

    .notification-item div h4 {
        margin: 0;
        font-size: 0.9rem;
        font-weight: 600;
        color: #333;
    }

    .notification-item div p {
        margin: 0.25rem 0 0 0;
        font-size: 0.8rem;
        color: #666;
    }

    .badge-number {
        position: absolute;
        top: -8px;
        right: -8px;
        font-size: 0.7rem;
        padding: 0.25rem 0.5rem;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1);
        }
    }

    .dropdown-menu.notifications {
        min-width: 350px;
        max-width: 400px;
    }

    .dropdown-header {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #495057;
        padding: 0.75rem 1rem;
        margin: 0;
        border-bottom: 1px solid #dee2e6;
    }

    .dropdown-footer {
        padding: 0.75rem 1rem;
        text-align: center;
        background-color: #f8f9fa;
    }
</style>
