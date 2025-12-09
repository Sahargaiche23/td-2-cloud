# Dockerfile pour l'application Blog PHP
# Image de base : PHP 8.2 avec Apache
FROM php:8.2-apache

# Installer les extensions PHP nécessaires (mysqli pour MySQL)
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Activer le module rewrite d'Apache (utile pour les URL propres)
RUN a2enmod rewrite

# Définir le répertoire de travail
WORKDIR /var/www/html

# Copier les fichiers de l'application dans le conteneur
COPY . /var/www/html/

# Installer Composer pour les dépendances PHP
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Installer les dépendances PHP (phpdotenv)
RUN composer install --no-dev --optimize-autoloader

# Donner les permissions appropriées
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Exposer le port 80 pour Apache
EXPOSE 80

# Commande par défaut : démarrer Apache
CMD ["apache2-foreground"]
