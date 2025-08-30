docker system prune --force
docker-compose up -d
docker-compose stop supervisor
docker-compose exec -T php composer install
docker-compose exec -T php php artisan migrate --force --seed
docker-compose exec -T php php artisan schedule:run
docker-compose start supervisor