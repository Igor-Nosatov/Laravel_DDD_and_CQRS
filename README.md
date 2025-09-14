docker-compose exec app php artisan passport:client --personal

php artisan passport:client --personal

docker stop $(docker ps -q)
docker rm $(docker ps -a -q)
docker volume rm $(docker volume ls -q) -f
docker volume prune
docker system prune -f

docker-compose exec app php artisan config:clear
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:cache

docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed

docker-compose exec app composer dump-autoload
docker-compose exec app php artisan optimize

docker-compose up -d --build

DDD + Hexagon + TDD+ CQRS

https://claude.ai/chat/088a8c57-a4d2-40b6-aac7-93354ee6212f DDD + Hexagon + TDD+ CQRS
# Laravel_DDD_and_CQRS
