<style>
    :root {
        --primary-color: #C70039;
        --secondary-color: #FFC300;
        --modal-width: 720px;
        --modal-max-height: 85vh;
    }

    .nav-link {
        position: relative;
        transition: color 0.3s ease;
        font-size: 1rem;
        font-weight: 500;
    }

    .nav-link:hover {
        color: #C70039 !important;
    }

    .nav-link .badge {
        position: absolute;
        top: 5px;
        right: -5px;
        font-size: 0.75rem;
        padding: 0.25em 0.6em;
    }

    /* Lien actif */
    .nav-link.active {
        color: #C70039 !important;
        font-weight: 500;
    }

    /* Animation badge (pulsation) */
    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.2);
        }

        100% {
            transform: scale(1);
        }
    }

    .badge {
        animation: pulse 2s infinite;
    }

    /* Popup utilisateur: carte style Google (CSS-only) */
    .user-menu {
        position: relative;
    }

    .user-menu .user-popup {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 320px;
        background: #fff;
        border: 1px solid rgba(0, 0, 0, .06);
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, .15);
        padding: 16px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-8px);
        transition: all .25s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1050;
    }

    .user-menu:focus-within .user-popup,
    .user-menu:hover .user-popup {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .account-card {
        padding: 8px 12px 12px;
    }

    .avatar-circle {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #C70039 0%, #ff6a88 100%);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.1rem;
        box-shadow: 0 4px 12px rgba(199, 0, 57, 0.3);
    }

    .account-name {
        font-weight: 600;
        font-size: 1rem;
    }

    .account-id {
        color: #6c757d;
        font-size: 0.9rem;
    }

    .menu-sep {
        border-top: 1px solid rgba(0, 0, 0, .08);
        margin: 12px 0;
    }

    .menu-actions .btn {
        text-align: left;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 0.95rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .btn-brand {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: #fff;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.95rem;
        padding: 10px 16px;
    }

    .btn-brand:hover {
        filter: brightness(0.95);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(199, 0, 57, 0.3);
    }

    .btn-outline-secondary {
        border-radius: 8px;
        border-color: #e9ecef;
        color: #495057;
        font-weight: 500;
    }

    .btn-outline-secondary:hover {
        color: #C70039;
        border-color: #C70039;
        background-color: rgba(199, 0, 57, 0.05);
        transform: translateY(-1px);
    }

    /* Modals unifiés avec design moderne */
    .unified-modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .4);
        display: none;
        z-index: 2000;
        backdrop-filter: blur(4px);
    }

    .unified-modal:target {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .unified-modal-dialog {
        position: relative;
        width: var(--modal-width);
        max-width: 95vw;
        max-height: var(--modal-max-height);
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, .25);
        overflow: hidden;
        transform: scale(0.9);
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .unified-modal:target .unified-modal-dialog {
        transform: scale(1);
    }

    .unified-modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid rgba(0, 0, 0, .08);
        background: linear-gradient(135deg, #fafafa 0%, #f8f9fa 100%);
        position: relative;
    }

    .unified-modal-title {
        margin: 0;
        font-weight: 700;
        font-size: 1.5rem;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .unified-modal-title i {
        font-size: 1.3rem;
        opacity: 0.8;
    }

    .unified-modal-body {
        padding: 24px;
        max-height: calc(var(--modal-max-height) - 140px);
        overflow-y: auto;
        font-size: 1.05rem;
    }

    .unified-modal-footer {
        padding: 16px 24px;
        border-top: 1px solid rgba(0, 0, 0, .08);
        background: #fafafa;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }

    .unified-modal-close {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        text-decoration: none;
        color: #6c757d;
        font-size: 1.5rem;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s ease;
    }

    .unified-modal-close:hover {
        color: #C70039;
        background-color: rgba(199, 0, 57, 0.1);
        transform: translateY(-50%) scale(1.1);
    }

    .form-text-muted {
        color: #6c757d;
        font-size: 0.9rem;
    }

    /* Amélioration des formulaires */
    .form-control {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 14px 18px;
        transition: all 0.2s ease;
        font-size: 1rem;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(199, 0, 57, 0.1);
    }

    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 10px;
        font-size: 1rem;
    }

    /* Amélioration des cartes de commande */
    .order-card {
        border: 1px solid #e9ecef;
        border-radius: 12px;
        margin-bottom: 16px;
        overflow: hidden;
        transition: all 0.2s ease;
        background: #fff;
    }

    .order-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, .1);
        transform: translateY(-2px);
    }

    .order-card-header {
        padding: 20px;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-bottom: 1px solid #e9ecef;
    }

    .order-card-body {
        padding: 20px;
    }

    /* Badges améliorés */
    .badge {
        font-size: 0.8rem;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 500;
    }

    /* Boutons améliorés */
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.2s ease;
        font-size: 0.95rem;
        padding: 10px 16px;
    }

    .btn:hover {
        transform: translateY(-1px);
    }

    .btn-sm {
        font-size: 0.9rem;
        padding: 8px 14px;
    }

    /* Alertes améliorées */
    .alert {
        font-size: 1rem;
        padding: 12px 16px;
    }

    /* Table améliorée */
    .table th {
        font-weight: 600;
        font-size: 0.95rem;
    }

    .table td {
        font-size: 0.95rem;
    }

    /* Messages d'état vides */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
    }

    .empty-state i {
        font-size: 3rem;
        color: #6c757d;
        margin-bottom: 16px;
    }

    .empty-state .text-muted {
        font-size: 1.1rem;
    }
</style>
