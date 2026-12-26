ARG drupalversion='11.x-dev'
ARG phpversion='8.5'
ARG pgsqlversion="18"
FROM tripalproject/tripaldocker:drupal${drupalversion}-php${phpversion}-pgsql${pgsqlversion}

## Redefine the global args so that they are within the build scope.
ARG drupalversion

LABEL org.opencontainers.image.source="https://github.com/NAL-i5K/tripal_eutils"
LABEL org.opencontainers.image.description="This module connects to the NCBI EUtils API to load in accessions for the Assembly, BioProject, and BioSample databases. Primary, as well as linked, records are loaded into Chado."
LABEL org.opencontainers.image.licenses="GPL-3.0-or-later"

COPY . /var/www/drupal/web/modules/contrib/tripal_eutils

WORKDIR /var/www/drupal

## Set correct config based on versions.
RUN cd web/modules/contrib/tripal_eutils \
  && rm -f ./phpunit.xml \
  && bash /var/www/drupal/web/modules/contrib/tripal/set_phpunit_config.sh

## Enable module
RUN service postgresql start \
  && if [ "${drupalversion%.*}" = "11.4" ]; then \
       drush en tripal_eutils --yes; \
     else \
       /var/www/drupal/vendor/bin/dr en tripal_eutils -n; \
     fi \
  && service postgresql stop

## Set files directory permissions
RUN chown -R www-data:www-data /var/www/drupal \
  && chmod 775 -R /var/www/drupal/web/sites/default/files \
  && usermod -g www-data root
