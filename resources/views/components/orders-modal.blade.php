## 7. Composant pour le modal de réinitialisation de mot de passe

<!-- Orders History Modal (unifié) -->
<div id="orders-modal" class="unified-modal">
    <div class="unified-modal-dialog">
        <a href="#" class="unified-modal-close" aria-label="Fermer">&times;</a>
        <div class="unified-modal-header">
            <h6 class="unified-modal-title">
                <i class="bi bi-clock-history"></i>
                Historique des commandes
            </h6>
        </div>
        <div class="unified-modal-body">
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
                    <div class="empty-state">
                        <i class="bi bi-cart-x"></i>
                        <div class="text-muted">Aucune commande trouvée.</div>
                    </div>
                @else
                    @foreach ($orders as $cmd)
                        <div class="order-card">
                            <div class="order-card-header">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-bold fs-5" style="color: var(--primary-color);">Commande
                                            #{{ $cmd->id }}</div>
                                        <div class="text-muted small">Le {{ $cmd->created_at->format('d/m/Y H:i') }}</div>
                                        <div class="small mt-1">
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
                                        <div class="mb-2">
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
                                        <div class="fw-bold fs-5 text-primary">
                                            {{ number_format($cmd->montant_total, 0, ',', ' ') }} FCFA</div>
                                    </div>
                                </div>
                            </div>

                            <div class="order-card-body">
                                @php $items = $cmd->produits; @endphp
                                @if ($items->isEmpty())
                                    <div class="text-muted text-center py-3">Aucun produit</div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle mb-3">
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
                                                                    class="img-thumbnail me-3"
                                                                    style="width:50px;height:50px;object-fit:cover;border-radius:8px;">
                                                                <div>
                                                                    <div class="fw-medium">
                                                                        {{ $it->produit->name ?? 'Produit' }}</div>
                                                                    @if (optional($it->produit->categorie)->name)
                                                                        <small
                                                                            class="text-muted">{{ $it->produit->categorie->name }}</small>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>{{ number_format($it->prix, 0, ',', ' ') }} FCFA</td>
                                                        <td><span
                                                                class="badge bg-light text-dark">{{ $it->quantite }}</span>
                                                        </td>
                                                        <td class="text-end fw-medium">
                                                            {{ number_format($it->prix * $it->quantite, 0, ',', ' ') }}
                                                            FCFA</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="d-flex justify-content-between small text-muted">
                                        <span>Total produits</span>
                                        <span>{{ $items->sum('quantite') }} article(s)</span>
                                    </div>
                                @endif

                                {{-- Notifications --}}
                                @if ($cmd->notification)
                                    <div class="mt-3 pt-3 border-top">
                                        <small class="fw-semibold text-muted">Notifications envoyées :</small>
                                        <div class="d-flex gap-2 mt-2">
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

                                <div class="d-flex justify-content-end mt-3">
                                    <a href="{{ route('checkout.resume', $cmd->numero_commande) }}"
                                        class="btn btn-outline-primary btn-sm">Voir les détails</a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="text-center mt-4">
                        <a href="{{ route('user.commandes.index') }}" class="btn btn-brand">Voir tout l'historique</a>
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <i class="bi bi-person-x"></i>
                    <div class="text-muted">Veuillez vous connecter pour voir vos commandes.</div>
                </div>
            @endauth
        </div>
    </div>
</div>
