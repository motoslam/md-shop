COMPOSE_FILE = docker-compose.yaml
PROJECT_NAME = shop_api

up:
	docker compose -f $(COMPOSE_FILE) up -d

down:
	docker compose -f $(COMPOSE_FILE) down

restart:
	docker compose -f $(COMPOSE_FILE) restart

rebuild:
	docker compose -f $(COMPOSE_FILE) up -d --build

logs:
	docker compose -f $(COMPOSE_FILE) logs -f

shell:
	docker compose -f $(COMPOSE_FILE) exec app bash

test:
	docker compose -f $(COMPOSE_FILE) exec app php artisan test

pest:
	docker compose -f $(COMPOSE_FILE) exec app ./vendor/bin/pest

stan:
	docker compose -f $(COMPOSE_FILE) exec app phpstan analyse

format:
	docker compose -f $(COMPOSE_FILE) exec app ./vendor/bin/pint

install:
	@echo "🚀 Starting installation..."
	docker compose -f $(COMPOSE_FILE) up -d --build
	@echo "⏳ Waiting for DB to be ready..."
	@sleep 5
	docker compose -f $(COMPOSE_FILE) exec app composer install
	docker compose -f $(COMPOSE_FILE) exec app cp .env.example .env
	docker compose -f $(COMPOSE_FILE) exec app php artisan key:generate
	docker compose -f $(COMPOSE_FILE) exec app php artisan storage:link
	docker compose -f $(COMPOSE_FILE) exec app php artisan migrate:fresh --seed
	@echo "✅ Installation complete! Visit http://localhost:8080"

.PHONY: up down restart logs shell test pest stan format install rebuild