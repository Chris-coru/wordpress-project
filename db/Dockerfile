FROM debian:bookworm-slim

RUN apt update && apt install -y mariadb-server \
&& apt clean \
&& rm -rf /var/lib/apt/lists/*

RUN sed -i "s/^bind-address.*/bind-address = 0.0.0.0/" /etc/mysql/mariadb.conf.d/50-server.cnf

COPY setup.sql /setup.sql
COPY backup.sql /backup.sql

EXPOSE 3306

#CMD ["mysqld_safe"]
CMD bash -c "service mariadb start && sleep 10 && mysql < /setup.sql && mysql wordpress < /backup.sql && tail -f /dev/null"

