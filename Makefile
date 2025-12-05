.PHONY: *

up:
	docker compose up

down:
	docker compose down

migrate:
	docker compose exec app php artisan migrate:fresh

seed:
	docker compose exec app php artisan db:seed

shell:
	docker compose exec app bash

run:
	docker compose exec app npm install
	docker compose exec app npm run dev
