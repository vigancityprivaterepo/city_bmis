#!/bin/sh
# Runs once, on the first start with an empty data volume. The image already created
# MARIADB_USER with rights on MARIADB_DATABASE; this also lets it create and use the
# other bmis_* databases (one per barangay, later). It gets no rights on anything else.
set -e
mariadb -uroot -p"$MARIADB_ROOT_PASSWORD" <<SQL
GRANT ALL PRIVILEGES ON \`bmis\_%\`.* TO '$MARIADB_USER'@'%';
FLUSH PRIVILEGES;
SQL
