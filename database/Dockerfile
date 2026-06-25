FROM mysql

COPY *.sql /docker-entrypoint-initdb.d/

HEALTHCHECK --interval=30s --timeout=30s --start-period=5s --retries=3 \
    CMD mysqladmin ping -h localhost -u root -p"$MYSQL_ROOT_PASSWORD"