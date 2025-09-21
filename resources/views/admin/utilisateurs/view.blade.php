@extends('layouts.admin')

@section('title')
    Gestion des Utilisateurs
@endsection

@section('utilisateurs')
    collapsed
@endsection

@section('section')
    <div class="container-fluid px-4">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-users me-1"></i>
                    Liste des Utilisateurs
                    <span class="badge bg-primary">{{ $utilisateurs->total() }}</span>
                </div>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($keyWord)
                    <div class="alert alert-info">
                        <i class="fas fa-search me-2"></i>
                        Résultats de recherche pour : <strong>"{{ $keyWord }}"</strong>
                        <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-sm btn-outline-primary ms-2">
                            <i class="fas fa-times me-1"></i>Effacer la recherche
                        </a>
                    </div>
                @endif

                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Statut</th>
                            <th>Commandes</th>
                            <th>Date d'inscription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($utilisateurs as $utilisateur)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">

                                        <div>
                                            <div class="fw-bold">{{ $utilisateur->name }}</div>
                                            <small class="text-muted">ID: #{{ $utilisateur->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $utilisateur->email }}</td>
                                <td>{{ $utilisateur->phone ?? 'Non renseigné' }}</td>
                                <td>
                                    @if ($utilisateur->is_banned ?? false)
                                        <span class="badge bg-danger">
                                            <i class="fas fa-ban me-1"></i>Banni
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Actif
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $utilisateur->commandes_count ?? 0 }} commande(s)</span>
                                </td>
                                <td>{{ $utilisateur->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.utilisateurs.show', $utilisateur) }}"
                                            class="btn btn-info btn-sm me-2" title="Voir les détails">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        @if ($utilisateur->is_banned ?? false)
                                            <form action="{{ route('admin.utilisateurs.unban', $utilisateur) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm me-2" title="Débannir"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir débannir cet utilisateur ?')">
                                                    <i class="bi bi-unlock"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-warning btn-sm me-2"
                                                data-bs-toggle="modal" data-bs-target="#banModal{{ $utilisateur->id }}"
                                                title="Bannir">
                                                <i class="bi bi-ban"></i>
                                            </button>
                                        @endif

                                        <form action="{{ route('admin.utilisateurs.destroy', $utilisateur) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')"
                                                title="Supprimer">
                                                <i class="bi bi-archive"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    @if ($keyWord)
                                        <div class="py-4">
                                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">Aucun résultat trouvé</h5>
                                            <p class="text-muted">Aucun utilisateur ne correspond à votre recherche
                                                "{{ $keyWord }}"</p>
                                            <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-primary">
                                                <i class="fas fa-arrow-left me-1"></i>Voir tous les utilisateurs
                                            </a>
                                        </div>
                                    @else
                                        <div class="py-4">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">Aucun utilisateur trouvé</h5>
                                            <p class="text-muted">Commencez par ajouter des utilisateurs à votre plateforme.
                                            </p>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($utilisateurs->hasPages())
                <div class="card-footer">
                    <div class="d-flex justify-content-center">
                        {{ $utilisateurs->appends(['search' => $keyWord])->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Modals de bannissement pour chaque utilisateur -->
    @foreach ($utilisateurs as $utilisateur)
        @if (!($utilisateur->is_banned ?? false))
            <div class="modal fade" id="banModal{{ $utilisateur->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Bannir l'utilisateur</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('admin.utilisateurs.ban', $utilisateur) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Vous êtes sur le point de bannir l'utilisateur
                                    <strong>{{ $utilisateur->name }}</strong>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Raison du bannissement <span
                                            class="text-danger">*</span></label>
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
        @endif
    @endforeach

    <style>
        .avatar-sm {
            width: 35px;
            height: 35px;
            font-size: 14px;
            font-weight: bold;
        }
    </style>
@endsection
