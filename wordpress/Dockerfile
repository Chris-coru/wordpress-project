FROM debian:bookworm-slim

RUN apt update && apt install -y \
apache2 \
php \
php-mysql \
wget \
tar \
curl \
&& apt clean \
&& rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

RUN rm -f /var/www/html/index.html && \
wget https://wordpress.org/latest.tar.gz && \
tar -xzf latest.tar.gz && \
cp -r wordpress/* /var/www/html/ && \
rm -rf wordpress latest.tar.gz

COPY wp-config.php /var/www/html/wp-config.php
COPY .htaccess /var/www/html/.htaccess
COPY uploads /var/www/html/wp-content/uploads

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

CMD ["apachectl", "-D", "FOREGROUND"]




