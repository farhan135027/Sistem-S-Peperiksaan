FROM php

RUN docker-php-ext-install mysqli

COPY . /var/www/html/

WORKDIR /var/www/html/
CMD ["php", "-S", "0.0.0.0:8000"]