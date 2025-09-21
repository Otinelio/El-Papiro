## 8. Composant pour les scripts JavaScript

<!-- Forgot Password Modal (amélioré) -->
<div id="forgot-password-modal" class="unified-modal">
    <div class="unified-modal-dialog">
        <a href="#" class="unified-modal-close" aria-label="Fermer">&times;</a>
        <div class="unified-modal-header">
            <h5 class="unified-modal-title">
                <i class="bi bi-key"></i>
                Réinitialiser le mot de passe
            </h5>
        </div>
        <div class="unified-modal-body">
            <div id="fp-step-1">
                <p class="text-muted mb-4" style="font-size: 1.05rem;">Choisissez la méthode de réinitialisation et
                    envoyez le code de vérification.</p>

                <form id="fp-send-form" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Méthode de réinitialisation</label>
                            <select id="fp-method" name="method" class="form-control" required>
                                <option value="email" {{ old('email') ? 'selected' : '' }}>Email</option>
                                <option value="phone" {{ old('phone') ? 'selected' : '' }}>Téléphone (SMS / WhatsApp)
                                </option>
                            </select>
                        </div>

                        <div class="col-12" id="fp-email-wrap">
                            <label class="form-label">Adresse email</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', optional(Auth::user())->email) }}" required>
                        </div>

                        <div class="col-12 d-none" id="fp-phone-wrap">
                            <div class="row g-3">
                                <div class="col-12 col-md-7">
                                    <label class="form-label">Numéro de téléphone</label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ old('phone', optional(Auth::user())->phone) }}"
                                        placeholder="Ex: +228XXXXXXXX" required>
                                </div>
                                <div class="col-12 col-md-5">
                                    <label class="form-label">Canal de communication</label>
                                    <select name="channel" class="form-control" required>
                                        <option value="sms" {{ old('channel') === 'sms' ? 'selected' : '' }}>SMS
                                        </option>
                                        <option value="whatsapp" {{ old('channel') === 'whatsapp' ? 'selected' : '' }}>
                                            WhatsApp</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="unified-modal-footer">
                        <a href="#" class="btn btn-light" onclick="closeForgotPasswordModal()">Annuler</a>
                        <button type="submit" class="btn btn-brand" id="fp-send-btn">
                            <span class="btn-text">Envoyer le code</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>
                    </div>
                </form>
            </div>

            <div id="fp-step-2" class="d-none">
                <div class="alert alert-info mb-4">
                    <i class="bi bi-info-circle me-2"></i>
                    <span id="fp-sent-message">Un code de vérification a été envoyé à votre email.</span>
                </div>

                <form id="fp-reset-form" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Code de vérification</label>
                            <input type="text" name="code" class="form-control" placeholder="6 chiffres" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Confirmer le nouveau mot de passe</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>

                    <div class="unified-modal-footer">
                        <a href="#" class="btn btn-light" onclick="backToStep1()">Retour</a>
                        <button type="submit" class="btn btn-brand" id="fp-reset-btn">
                            <span class="btn-text">Réinitialiser le mot de passe</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
