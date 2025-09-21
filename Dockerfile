# 

# Étape 1 : choisir l'image PHP officielle avec extensions nécessaires
FROM php:8.2-fpm

# Installer les dépendances système
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    npm \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Installer Composer globalement
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Définir le répertoire de travail
WORKDIR /var/www/html

# Copier le code du projet
COPY . .

# Installer les dépendances PHP via Composer
RUN composer install --no-dev --optimize-autoloader

# Copier le fichier nginx.conf plus tard si besoin
# COPY nginx.conf /etc/nginx/conf.d/default.conf

# Exposer le port 80 pour Render
EXPOSE 80

# Commande par défaut au démarrage
CMD ["php-fpm"]
