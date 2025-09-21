@auth
    <!-- Modal Profil (unifié) -->
    <div id="profile-modal" class="unified-modal">
        <div class="unified-modal-dialog">
            <a href="#" class="unified-modal-close" aria-label="Fermer">&times;</a>
            <div class="unified-modal-header">
                <h6 class="unified-modal-title">
                    <i class="bi bi-person-circle"></i>
                    Informations personnelles
                </h6>
            </div>
            <div class="unified-modal-body">
                @if (session('success'))
                    <div class="alert alert-success py-3 px-4 mb-4 rounded-3">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger py-3 px-4 mb-4 rounded-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('client.profile.update') }}">
                    @csrf
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label">Nom complet</label>
                            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                                class="form-control" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                                class="form-control" required>
                            <div class="form-text-muted">Votre email est utilisé pour les notifications.</div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}"
                                class="form-control" placeholder="Optionnel">
                        </div>
                    </div>
                    <div class="menu-sep my-4"></div>
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label">Mot de passe actuel</label>
                            <input type="password" name="current_password" class="form-control"
                                placeholder="Requis pour changer le mot de passe">
                            <div class="d-flex justify-content-between mt-2">
                                <div class="form-text-muted">Obligatoire uniquement si vous changez le mot de passe.</div>
                                <a href="#" onclick="openForgotPasswordModal()"
                                    class="small text-decoration-underline">Mot de passe
                                    oublié ?</a>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control"
                                placeholder="Laisser vide pour ne pas changer">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Confirmer le mot de passe</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                    <div class="unified-modal-footer">
                        <a href="#" class="btn btn-light">Annuler</a>
                        <button type="submit" class="btn btn-brand">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endauth
