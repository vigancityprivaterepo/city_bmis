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

# BMIS_DEMO_DATA=1 also loads the demo records into a brand-new database (for testing).
if [ "${BMIS_DEMO_DATA:-0}" = "1" ]; then
    php db/migrate.php --with-demo
else
    php db/migrate.php
fi
# The central list of barangays (one database each, at .../<code>/), and new migrations
# for every barangay in it. Add barangays with: php db/barangay.php add <code> "<Name>"
php db/barangay.php init
php db/barangay.php migrate-all
exec "$@"
