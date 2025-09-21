@extends('layouts.staff')

@section('title')
    Paiement
@endsection

@section('paiement')
    collapsed
@endsection

@section('section')
    <section class="py-5">
        <div class="container">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 px-4 border-bottom">
                    <div class="d-flex align-items-center">
                        <h5 class="mb-0 fw-bold text-secondary me-3">
                            💳 Liste des paiements
                        </h5>
                        <span class="badge bg-primary">{{ $paiements->total() }}</span>
                    </div>
                </div>
                <div class="card-body px-4 py-4">
                    @if ($keyWord)
                        <div class="alert alert-info mb-3">
                            <i class="fas fa-search me-2"></i>
                            Résultats de recherche pour : <strong>"{{ $keyWord }}"</strong>
                            <a href="{{ route('paiement.index') }}" class="btn btn-sm btn-outline-primary ms-2">
                                <i class="fas fa-times me-1"></i>Effacer la recherche
                            </a>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-center small text-uppercase">
                                <tr>
                                    <th>Montant payé</th>
                                    <th>Méthode</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Commande liée</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($paiements as $paiement)
                                    <tr class="text-center border-top">
                                        <td class="fw-bold text-dark">{{ number_format($paiement->montant, 0, ',', ' ') }}
                                            FCFA</td>
                                        <td>
                                            <span class="badge bg-info bg-opacity-25 text-info fw-semibold">
                                                {{ ucfirst(str_replace('_', ' ', $paiement->methode)) }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'effectue' => 'success',
                                                    'en_attente' => 'warning',
                                                    'echoue' => 'danger',
                                                ];
                                                $color = $statusColors[$paiement->statut] ?? 'secondary';
                                            @endphp
                                            <span
                                                class="badge bg-{{ $color }} bg-opacity-25 text-{{ $color }} fw-semibold">
                                                {{ ucfirst($paiement->statut) }}
                                            </span>
                                        </td>
                                        <td class="text-muted">{{ $paiement->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('commande.show', $paiement->commande_id) }}"
                                                class="btn btn-sm btn-light border text-primary">
                                                #{{ $paiement->commande->numero_commande ?? $paiement->commande_id }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            @if ($keyWord)
                                                <div class="py-4">
                                                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                                                    <h5 class="text-muted">Aucun résultat trouvé</h5>
                                                    <p class="text-muted">Aucun paiement ne correspond à votre recherche
                                                        "{{ $keyWord }}"</p>
                                                    <a href="{{ route('paiement.index') }}" class="btn btn-primary">
                                                        <i class="fas fa-arrow-left me-1"></i>Voir tous les paiements
                                                    </a>
                                                </div>
                                            @else
                                                <div class="py-4">
                                                    <i class="fas fa-credit-card fa-3x text-muted mb-3"></i>
                                                    <h5 class="text-muted">Aucun paiement trouvé</h5>
                                                    <p class="text-muted">Aucun paiement n'a été effectué pour le moment.
                                                    </p>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($paiements->hasPages())
                        <div class="card-footer bg-white text-center py-3">
                            {{ $paiements->appends(['search' => $keyWord])->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
