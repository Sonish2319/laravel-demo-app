@echo off
echo Clearing laravel cache ...

php artisan cache:clear || echo Skipping cache:clear due to error
php artisan config:cache || echo Skipping config:cache due to error
php artisan config:clear || echo Skipping config:clear due to error
php artisan route:clear || echo Skipping route:clear due to error
php artisan view:clear || echo Skipping view:clear due to error
php artisan optimize || echo Skipping optimize due to error
php artisan optimize:clear || echo Skipping optimize:clear due to error
php artisan event:clear || echo Skipping event:clear due to error
php artisan clear-compiled || echo Skipping clear-compiled due to error

echo Laravel cache clearing process completed!
pause
