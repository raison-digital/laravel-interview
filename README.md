

## Raison Laravel Test


### Запуск через Laravel Sail (Требуется Docker)
Выполнить команды

`php artisan sail:install`

`./vendor/bin/sail up`


### Запуск на Docker
`docker compose up`

`docker compose exec app composer install`

`docker compose exec app php artisan migrate:fresh --seed`

Открыть
http://0.0.0.0:8000
