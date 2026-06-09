.PHONY: help setup dev build up down logs seed

help:
	@echo "Targets:"
	@echo "  setup   - Primera vez: copia .env, genera key, migra, compila"
	@echo "  dev     - Levanta app + MySQL + Vite en Docker"
	@echo "  up      - Levanta app + MySQL en Docker (producción)"
	@echo "  down    - Detiene todos los contenedores"
	@echo "  logs    - Sigue los logs"
	@echo "  seed    - Ejecuta demo:seed dentro del contenedor"
	@echo "  build   - Compila assets de producción"

setup:
	cp .env.example .env
	docker compose run --rm app php artisan key:generate
	docker compose up -d mysql
	sleep 5
	docker compose run --rm app php artisan migrate --path=Modules/Central/database/migrations --force
	docker compose run --rm app php artisan demo:seed
	npm install
	npm run build

dev:
	docker compose --profile dev up -d --build

up:
	docker compose up -d --build

down:
	docker compose down

logs:
	docker compose logs -f --tail=200

seed:
	docker compose run --rm app php artisan demo:seed

build:
	npm run build
