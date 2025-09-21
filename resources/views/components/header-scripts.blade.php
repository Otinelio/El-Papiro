<script>
    // Variables globales pour la gestion des modals
    let currentModal = null;
    let forgotPasswordStep = 1;

    // Fonction pour ouvrir le modal de mot de passe oublié
    function openForgotPasswordModal() {
        // Fermer le modal de profil s'il est ouvert
        if (currentModal === 'profile') {
            history.replaceState(null, '', window.location.pathname + window.location.search);
        }

        // Ouvrir le modal de mot de passe oublié
        history.replaceState(null, '', window.location.pathname + window.location.search + '#forgot-password-modal');
        currentModal = 'forgot-password';
        forgotPasswordStep = 1;
        resetForgotPasswordForm();
        toggleHashModals();
    }

    // Fonction pour fermer le modal de mot de passe oublié
    function closeForgotPasswordModal() {
        history.replaceState(null, '', window.location.pathname + window.location.search);
        currentModal = null;
        forgotPasswordStep = 1;
        resetForgotPasswordForm();
        toggleHashModals();
    }

    // Fonction pour réinitialiser le formulaire de mot de passe oublié
    function resetForgotPasswordForm() {
        document.getElementById('fp-step-1').classList.remove('d-none');
        document.getElementById('fp-step-2').classList.add('d-none');
        document.getElementById('fp-send-form').reset();
        document.getElementById('fp-reset-form').reset();
        forgotPasswordStep = 1;
    }

    // Fonction pour revenir à l'étape 1
    function backToStep1() {
        document.getElementById('fp-step-1').classList.remove('d-none');
        document.getElementById('fp-step-2').classList.add('d-none');
        forgotPasswordStep = 1;
    }

    // Modal visibility (hash-based)
    function toggleHashModals() {
        const id = window.location.hash;
        document.querySelectorAll('.unified-modal').forEach(m => {
            m.style.display = (id && '#' + m.id === id) ? 'flex' : 'none';
        });
    }

    // Gestion des événements
    window.addEventListener('hashchange', function() {
        const hash = window.location.hash;
        if (hash === '#profile-modal') {
            currentModal = 'profile';
        } else if (hash === '#orders-modal') {
            currentModal = 'orders';
        } else if (hash === '#forgot-password-modal') {
            currentModal = 'forgot-password';
        } else {
            currentModal = null;
        }
        toggleHashModals();
    });

    window.addEventListener('load', function() {
        toggleHashModals();
    });

    // Close actions
    document.addEventListener('click', function(e) {
        const closeBtn = e.target.closest('.unified-modal-close');
        if (closeBtn) {
            e.preventDefault();
            history.replaceState(null, '', window.location.pathname + window.location.search);
            currentModal = null;
            forgotPasswordStep = 1;
            resetForgotPasswordForm();
            toggleHashModals();
        }
        const backdrop = e.target.closest('.unified-modal');
        if (backdrop && e.target === backdrop) {
            history.replaceState(null, '', window.location.pathname + window.location.search);
            currentModal = null;
            forgotPasswordStep = 1;
            resetForgotPasswordForm();
            toggleHashModals();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && currentModal) {
            history.replaceState(null, '', window.location.pathname + window.location.search);
            currentModal = null;
            forgotPasswordStep = 1;
            resetForgotPasswordForm();
            toggleHashModals();
        }
    });

    // Gestion du formulaire de mot de passe oublié
    (function() {
        const method = document.getElementById('fp-method');
        const emailWrap = document.getElementById('fp-email-wrap');
        const phoneWrap = document.getElementById('fp-phone-wrap');
        const sendForm = document.getElementById('fp-send-form');
        const resetForm = document.getElementById('fp-reset-form');

        // Gestion du changement de méthode
        function applyMethodUI() {
            const isEmail = method.value === 'email';
            emailWrap.classList.toggle('d-none', !isEmail);
            phoneWrap.classList.toggle('d-none', isEmail);

            const emailInput = sendForm.querySelector('input[name="email"]');
            const phoneInput = sendForm.querySelector('input[name="phone"]');
            const channelSelect = sendForm.querySelector('select[name="channel"]');

            emailInput.toggleAttribute('required', isEmail);
            phoneInput.toggleAttribute('required', !isEmail);
            channelSelect.toggleAttribute('required', !isEmail);
        }

        method.addEventListener('change', applyMethodUI);
        applyMethodUI();

        // Gestion de l'envoi du code
        sendForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const btn = sendForm.querySelector('button[type="submit"]');
            const btnText = btn.querySelector('.btn-text');
            const spinner = btn.querySelector('.spinner-border');

            // Désactiver le bouton et afficher le spinner
            btn.disabled = true;
            btnText.classList.add('d-none');
            spinner.classList.remove('d-none');

            const isEmail = method.value === 'email';
            const url = isEmail ?
                sendForm.dataset.urlSendEmail || '{{ route('client.password.forgot.send') }}' :
                sendForm.dataset.urlSendPhone || '{{ route('client.password.forgot.phone.send') }}';

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content') || '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        method: method.value,
                        email: isEmail ? sendForm.querySelector('input[name="email"]').value :
                            null,
                        phone: !isEmail ? sendForm.querySelector('input[name="phone"]').value :
                            null,
                        channel: !isEmail ? sendForm.querySelector('select[name="channel"]')
                            .value : null
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Passer à l'étape 2
                        document.getElementById('fp-step-1').classList.add('d-none');
                        document.getElementById('fp-step-2').classList.remove('d-none');

                        const message = isEmail ?
                            `Un code de vérification a été envoyé à ${sendForm.querySelector('input[name="email"]').value}` :
                            `Un code de vérification a été envoyé via ${sendForm.querySelector('select[name="channel"]').value} au ${sendForm.querySelector('input[name="phone"]').value}`;

                        document.getElementById('fp-sent-message').textContent = message;
                        forgotPasswordStep = 2;
                    } else {
                        alert(data.message || 'Erreur lors de l\'envoi du code');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Erreur lors de l\'envoi du code. Veuillez réessayer.');
                })
                .finally(() => {
                    // Réactiver le bouton
                    btn.disabled = false;
                    btnText.classList.remove('d-none');
                    spinner.classList.add('d-none');
                });
        });

        // Gestion de la réinitialisation
        resetForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const btn = resetForm.querySelector('button[type="submit"]');
            const btnText = btn.querySelector('.btn-text');
            const spinner = btn.querySelector('.spinner-border');

            // Désactiver le bouton et afficher le spinner
            btn.disabled = true;
            btnText.classList.add('d-none');
            spinner.classList.remove('d-none');

            const isEmail = method.value === 'email';
            const url = isEmail ?
                resetForm.dataset.urlResetEmail || '{{ route('client.password.reset') }}' :
                resetForm.dataset.urlResetPhone || '{{ route('client.password.reset.phone') }}';

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content') || '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        method: method.value,
                        email: isEmail ? sendForm.querySelector('input[name="email"]').value :
                            null,
                        phone: !isEmail ? sendForm.querySelector('input[name="phone"]').value :
                            null,
                        channel: !isEmail ? sendForm.querySelector('select[name="channel"]')
                            .value : null,
                        code: resetForm.querySelector('input[name="code"]').value,
                        password: resetForm.querySelector('input[name="password"]').value,
                        password_confirmation: resetForm.querySelector(
                            'input[name="password_confirmation"]').value
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Mot de passe réinitialisé avec succès !');
                        closeForgotPasswordModal();
                        // Optionnel: rediriger vers la page de connexion
                        // window.location.href = '{{ route('client.login') }}';
                    } else {
                        alert(data.message || 'Erreur lors de la réinitialisation');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Erreur lors de la réinitialisation. Veuillez réessayer.');
                })
                .finally(() => {
                    // Réactiver le bouton
                    btn.disabled = false;
                    btnText.classList.remove('d-none');
                    spinner.classList.add('d-none');
                });
        });
    })();
</script>
