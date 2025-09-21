// Actualisation automatique des notifications toutes les 5 minutes
setInterval(function () {
    // Recharger la page pour mettre à jour les notifications
    // Ou faire un appel AJAX si vous voulez plus de sophistication
    if (document.visibilityState === "visible") {
        location.reload();
    }
}, 300000); // 5 minutes
