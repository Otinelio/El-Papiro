@extends('layouts.admin')

@section('title')
    Détails de l'utilisateur
@endsection

@section('utilisateurs')
    collapsed
@endsection

@section('section')
    <div class="container-fluid px-4">
        <!-- En-tête avec informations de base -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-user me-1"></i>
                    Détails de l'utilisateur
                </div>
                <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Retour
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Informations utilisateur -->
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-user-circle me-2"></i>Informations personnelles
                                </h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold text-muted">Nom :</td>
                                        <td>{{ $user->name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Email :</td>
                                        <td>{{ $user->email }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Téléphone :</td>
                                        <td>{{ $user->phone ?? 'Non renseigné' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Inscrit le :</td>
                                        <td>{{ $user->created_at->format('d/m/Y à H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-shield-alt me-2"></i>Statut du compte
                                </h6>
                                <div class="mb-3">
                                    <span class="fw-bold text-muted">Statut :</span>
                                    @if ($user->is_banned ?? false)
                                        <span class="badge bg-danger ms-2">
                                            <i class="fas fa-ban me-1"></i>Banni
                                        </span>
                                    @else
                                        <span class="badge bg-success ms-2">
                                            <i class="fas fa-check me-1"></i>Actif
                                        </span>
                                    @endif
                                </div>
                                @if ($user->is_banned ?? false)
                                    <div class="mb-2">
                                        <span class="fw-bold text-muted">Banni le :</span>
                                        <span
                                            class="text-dark">{{ $user->banned_at->format('d/m/Y à H:i') ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="fw-bold text-muted">Raison :</span>
                                        <span class="text-dark">{{ $user->banned_reason ?? 'N/A' }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Actions et avatar -->
                    <div class="col-md-4">
                        <div class="text-center">
                            <div
                                class="avatar-lg bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <h5 class="mb-1">{{ $user->name }}</h5>
                            <p class="text-muted mb-3">Utilisateur #{{ $user->id }}</p>

                            <!-- Actions -->
                            <div class="d-grid gap-2">
                                @if ($user->is_banned ?? false)
                                    <form action="{{ route('admin.utilisateurs.unban', $user) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm"
                                            onclick="return confirm('Êtes-vous sûr de vouloir débannir cet utilisateur ?')">
                                            <i class="fas fa-unlock me-1"></i> Débannir
                                        </button>
                                    </form>
                                @else
                                    <div>
                                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#banModal">
                                            <i class="fas fa-ban me-1">Bannir</i>
                                        </button>
                                    </div>
                                @endif

                                <form action="{{ route('admin.utilisateurs.destroy', $user) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                        <i class="fas fa-trash me-1"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historique des commandes -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-shopping-cart me-1"></i>
                    Historique des commandes
                </div>
                <span class="badge bg-primary">{{ $user->commandes->count() }} commande(s)</span>
            </div>
            <div class="card-body">
                @if ($user->commandes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>N° Commande</th>
                                    <th>Date</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($user->commandes as $commande)
                                    <tr>
                                        <td class="fw-bold">#{{ $commande->numero_commande ?? $commande->id }}</td>
                                        <td>{{ $commande->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="text-success fw-bold">{{ number_format($commande->total, 0, ',', ' ') }}
                                            FCFA</td>
                                        <td>
                                            <span
                                                class="badge bg-{{ $commande->statut === 'livree' ? 'success' : 'warning' }}">
                                                {{ ucfirst($commande->statut) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('commande.show', $commande) }}" class="btn btn-info btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Aucune commande pour cet utilisateur</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal de bannissement -->
    <div class="modal fade" id="banModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bannir l'utilisateur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.utilisateurs.ban', $user) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Vous êtes sur le point de bannir l'utilisateur <strong>{{ $user->name }}</strong>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Raison du bannissement <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="reason" rows="3"
                                placeholder="Expliquez pourquoi cet utilisateur est banni..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Bannir l'utilisateur</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .avatar-lg {
            width: 80px;
            height: 80px;
            font-size: 32px;
            font-weight: bold;
        }
    </style>
@endsection
