@extends('layouts.admin')

@section('title')
    Commandes
@endsection

@section('commande')
    collapsed
@endsection

@section('section')
    <section class="py-5">
        <div class="container">
            <div class="card border-0 shadow rounded-4">
                <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3 px-4">
                    <div class="d-flex align-items-center">
                        <h5 class="mb-0 fw-semibold text-secondary me-3">📋 Commandes</h5>
                        <span class="badge bg-primary">{{ $commandes->total() }}</span>
                    </div>
                </div>

                <div class="card-body p-0">
                    @if ($keyWord)
                        <div class="alert alert-info m-3">
                            <i class="fas fa-search me-2"></i>
                            Résultats de recherche pour : <strong>"{{ $keyWord }}"</strong>
                            <a href="{{ route('commande.index') }}" class="btn btn-sm btn-outline-primary ms-2">
                                <i class="fas fa-times me-1"></i>Effacer la recherche
                            </a>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-borderless table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small text-uppercase text-center">
                                <tr>
                                    <th>#CMD</th>
                                    <th>Client</th>
                                    <th>Montant</th>
                                    <th>Moyen de paiement</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($commandes as $commande)
                                    <tr class="text-center border-top">
                                        <td class="fw-medium text-dark">{{ $commande->numero_commande }}</td>
                                        <td>{{ $commande->nom_client }}</td>
                                        <td class="fw-bold">{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA
                                        </td>
                                        <td>
                                            @php
                                                $paymentMethods = [
                                                    'especes' => 'Espèces',
                                                    'orange-money' => 'Orange Money',
                                                    'wave' => 'Wave',
                                                    'free-money' => 'Free Money',
                                                ];
                                            @endphp
                                            <span class="badge bg-info bg-opacity-25 text-info fw-semibold">
                                                {{ $paymentMethods[$commande->mode_paiement] ?? ucfirst($commande->mode_paiement) }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'en_attente' => 'warning',
                                                    'terminee' => 'success',
                                                    'annulee' => 'danger',
                                                ];
                                                $color = $statusColors[$commande->statut] ?? 'secondary';
                                            @endphp
                                            <span
                                                class="badge bg-{{ $color }} bg-opacity-25 text-{{ $color }} fw-semibold">
                                                {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
                                            </span>
                                        </td>
                                        <td class="text-muted">{{ $commande->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('commande.show', $commande) }}"
                                                    class="btn btn-sm btn-light border text-primary">
                                                    Voir
                                                </a>
                                                <a href="{{ route('commande.edit', $commande) }}"
                                                    class="btn btn-sm btn-light border text-warning">
                                                    Modifier
                                                </a>
                                                <form action="{{ route('commande.destroy', $commande) }}" method="POST"
                                                    onsubmit="return confirm('Supprimer cette commande ?')"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light border text-danger">
                                                        Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            @if ($keyWord)
                                                <div class="py-4">
                                                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                                                    <h5 class="text-muted">Aucun résultat trouvé</h5>
                                                    <p class="text-muted">Aucune commande ne correspond à votre recherche
                                                        "{{ $keyWord }}"</p>
                                                    <a href="{{ route('commande.index') }}" class="btn btn-primary">
                                                        <i class="fas fa-arrow-left me-1"></i>Voir toutes les commandes
                                                    </a>
                                                </div>
                                            @else
                                                <div class="py-4">
                                                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                                    <h5 class="text-muted">Aucune commande trouvée</h5>
                                                    <p class="text-muted">Aucune commande n'a été passée pour le moment.</p>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($commandes->hasPages())
                    <div class="card-footer bg-white text-center py-3">
                        {{ $commandes->appends(['search' => $keyWord])->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
