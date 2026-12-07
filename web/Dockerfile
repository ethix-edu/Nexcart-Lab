FROM php:8.1-apache

# Classic LAMP-stack extensions used by the app
RUN apt-get update && apt-get install -y --no-install-recommends \
        default-mysql-client \
        unzip \
        libzip-dev \
    && docker-php-ext-install mysqli zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Deliberately old-looking, verbose PHP config (A05/A06 flavor for recon)
COPY php.ini-overrides.ini /usr/local/etc/php/conf.d/zzz-nexcart-overrides.ini
COPY apache-config/000-default.conf /etc/apache2/sites-available/000-default.conf

RUN a2enmod rewrite headers

# Pristine copy of the site, kept OUTSIDE the webroot so it can be
# restored on container (re)start - this is what makes "reset" trivial.
COPY src/ /opt/nexcart-pristine/
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# A file only reachable from the server's own filesystem (NOT under
# /var/www/html) - this is the "hidden" evidence a webshell can reach
# once the attacker gets code execution via the upload vulnerability.
RUN mkdir -p /var/www/secret
COPY secret/.hidden_admin_notice /var/www/secret/.hidden_admin_notice

EXPOSE 80
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
