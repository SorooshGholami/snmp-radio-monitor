FROM php:8.2-cli-alpine

RUN apk add --no-cache \
      bash \
      curl \
      mariadb-client \
      net-snmp-tools \
      sysstat \
      python3 \
      iputils \
  && docker-php-ext-install pdo_mysql

WORKDIR /opt/snmp-monitor
COPY . /opt/snmp-monitor

RUN chmod +x monitor/*.sh monitor/lib/*.sh tools/*.php tools/mock-lab/*.sh docker/entrypoint.sh \
 && mkdir -p /opt/snmp-monitor/var/state

EXPOSE 8090
ENTRYPOINT ["/opt/snmp-monitor/docker/entrypoint.sh"]
