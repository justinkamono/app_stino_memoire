# ==========================================
# Étape 1 : Construction des assets (Node.js)
# ==========================================
FROM node:20-alpine AS node_builder

WORKDIR /app

# Copier les fichiers de dépendances Node
COPY package.json package-lock.json* ./
RUN npm install

# Copier le reste du projet et compiler les assets Vite
COPY . .
RUN npm run build


# ==========================================
# Étape 2 : Image de production (PHP 8.4 + Apache)
# ==========================================
FROM php:8.4-apache

# Installer les dépendances système requises pour Laravel et PostgreSQL
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libpq-dev \
    zip \
    unzip \
    git \
    curl \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Installer les extensions PHP (incluant pdo_pgsql pour PostgreSQL)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_pgsql pgsql mbstring exif pcntl bcmath gd zip

# Activer le module Apache mod_rewrite (essentiel pour Laravel)
RUN a2enmod rewrite

# Modifier le DocumentRoot d'Apache pour pointer vers le dossier public/ de Laravel
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Installer Composer globalement
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Définir le répertoire de travail
WORKDIR /var/www/html

# Copier les fichiers de l'application
COPY . .

# Copier les assets compilés depuis l'étape Node.js
COPY --from=node_builder /app/public/build ./public/build

# Installer les dépendances PHP (sans les dépendances de dev)
RUN composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev

# Configurer les permissions correctes pour Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Exposer le port 80
EXPOSE 80

# Script de démarrage pour éventuellement lancer les migrations ou le cache
# Note: Sur Contabo, il vaut mieux faire un script entrypoint, mais par défaut apache2-foreground suffit.
CMD ["apache2-foreground"]
