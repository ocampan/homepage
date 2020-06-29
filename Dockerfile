FROM php:7.4-apache
MAINTAINER Maxwell Power <max@maxtpower.com>
RUN a2enmod rewrite
COPY public_html/ /var/www/html/
