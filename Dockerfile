# Usa immagine PHP ufficiale con Apache
FROM php:8.2-apache

# Abilita il modulo rewrite di Apache (utile per navigazione URL)
RUN a2enmod rewrite

# Imposta la directory di lavoro del container
WORKDIR /var/www/html

# Copia i file del progetto nella directory web di Apache
COPY src/ .
COPY assets/ assets/

# Espone la porta 80 (default HTTP)
EXPOSE 80

# Apache viene avviato automaticamente come processi principale
