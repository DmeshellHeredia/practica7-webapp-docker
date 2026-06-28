# Imagen base con PHP 8.2 y servidor Apache ya integrado.
FROM php:8.2-apache

# Instalar la extensión PDO de MySQL para poder conectar la app a la base de datos.
RUN docker-php-ext-install pdo_mysql

# Copiar el código fuente de la aplicación al directorio que sirve Apache.
COPY src/ /var/www/html/

# Apache escucha en el puerto 80 dentro del contenedor.
EXPOSE 80
