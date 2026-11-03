#!/bin/sh
# Waits for the database, brings its schema up to date (db/migrate.php), then starts Apache.
set -e
cd /var/www/html

tries=0
until php -r 'require "config.php"; $c = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT); exit($c ? 0 : 1);'; do
    tries=$((tries + 1))
    if [ "$tries" -ge 60 ]; then
        echo "bmis: database not reachable after 60 tries" >&2
        exit 1
    fi
    sleep 2
done

php db/migrate.php
exec "$@"
