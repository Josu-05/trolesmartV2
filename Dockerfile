# ==========================================
# TROLESMART V2 - DOCKERFILE PARA RENDER
# ==========================================

FROM php:8.2-apache

# Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libicu-dev \
    libzip-dev \
    && rm -rf /var/lib/apt/lists/*

# Instalar extensiones PHP necesarias
RUN docker-php-ext-install \
    mysqli \
    pdo \
    pdo_mysql \
    intl \
    zip

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Directorio de trabajo
WORKDIR /var/www/html

# Copiar archivos del proyecto
COPY . .

# Instalar dependencias de CodeIgniter 4
RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction

# Configurar permisos de escritura
RUN chown -R www-data:www-data writable \
    && chmod -R 775 writable

# ==========================================
# CONFIGURACION DE APACHE
# ==========================================

# Habilitar mod_rewrite
RUN a2enmod rewrite

# Configurar directorio publico
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# Configurar VirtualHost
RUN sed -ri \
    's#DocumentRoot /var/www/html#DocumentRoot /var/www/html/public#g' \
    /etc/apache2/sites-available/000-default.conf

# Permitir reglas .htaccess de CodeIgniter
RUN printf '<Directory /var/www/html/public>\n\
    Options FollowSymLinks\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>\n' \
    > /etc/apache2/conf-available/codeigniter.conf

# Habilitar configuracion
RUN a2enconf codeigniter

# Configurar Apache para reconocer index.php
RUN printf 'DirectoryIndex index.php index.html\n' \
    > /etc/apache2/conf-available/directory-index.conf

RUN a2enconf directory-index

# Verificar sintaxis de Apache
RUN apache2ctl -t

# ==========================================
# PUERTO DE RENDER
# ==========================================

EXPOSE 80

# Iniciar Apache
CMD ["apache2-foreground"]