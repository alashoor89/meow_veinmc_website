# Modes: serve, queue and schedule

echo "Clearing caches..."
php artisan optimize:clear

echo "Rebuilding caches..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache


echo "Starting the server..."
exec frankenphp php-server -r /app/public/
