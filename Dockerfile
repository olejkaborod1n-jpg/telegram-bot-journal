FROM php:8.2-fpm

# Устанавливаем Nginx
RUN apt-get update && apt-get install -y nginx

COPY . /var/www/html
WORKDIR /var/www/html

# Конфиг NGINX
RUN echo "server {
    listen 10000;
    root /var/www/html;

    location / {
        try_files \$uri /bot.php;
    }

}" > /etc/nginx/sites-enabled/default

CMD service nginx start && php-fpm
