# ── Base image ──────────────────────────────────────────────────────────────
FROM php:8.2-apache

# ── Metadata ─────────────────────────────────────────────────────────────────
LABEL maintainer="CTF Author"
LABEL challenge="The Divine Alignment"
LABEL version="1.0"

# ── Copie des fichiers sources ────────────────────────────────────────────────
COPY index.php  /var/www/html/index.php
COPY setup.sh   /setup.sh

# ── Permissions & génération des wordlists ────────────────────────────────────
RUN chmod +x /setup.sh \
    && bash /setup.sh \
    && chown www-data:www-data /var/www/html/users.txt /var/www/html/passwords.txt \
    && chmod 644 /var/www/html/users.txt /var/www/html/passwords.txt

# ── Active mod_rewrite (optionnel, bonne pratique) ───────────────────────────
RUN a2enmod rewrite

# ── Expose le port HTTP ───────────────────────────────────────────────────────
EXPOSE 80

# ── Commande de démarrage ─────────────────────────────────────────────────────
CMD ["apache2-foreground"]
