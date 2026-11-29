.PHONY: help up down build shell migrate seed fresh test pint logs

DOCKER_EXEC = docker compose exec app

help: ## Show this help
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

up: ## Start all containers in detached mode
	docker compose up -d

down: ## Stop and remove containers
	docker compose down

build: ## Build containers from scratch
	docker compose build --no-cache

shell: ## Open a bash shell in the app container
	$(DOCKER_EXEC) bash

logs: ## Tail all container logs
	docker compose logs -f

# Laravel

setup: ## First-time setup: copy .env, install deps, generate key, migrate+seed
	cp -n .env.example .env || true
	$(DOCKER_EXEC) composer install
	$(DOCKER_EXEC) php artisan key:generate
	$(DOCKER_EXEC) php artisan migrate --seed
	$(DOCKER_EXEC) php artisan storage:link
	$(DOCKER_EXEC) php artisan filament:upgrade
	@echo "\n✅ Done. Visit http://localhost:8080\n"

migrate: ## Run database migrations
	$(DOCKER_EXEC) php artisan migrate

seed: ## Seed the database with portfolio content
	$(DOCKER_EXEC) php artisan db:seed

fresh: ## Drop all tables and re-migrate + seed
	$(DOCKER_EXEC) php artisan migrate:fresh --seed

tinker: ## Open Laravel Tinker REPL
	$(DOCKER_EXEC) php artisan tinker

cache: ## Clear and cache config/routes/views for production
	$(DOCKER_EXEC) php artisan config:cache
	$(DOCKER_EXEC) php artisan route:cache
	$(DOCKER_EXEC) php artisan view:cache

clear: ## Clear all caches
	$(DOCKER_EXEC) php artisan cache:clear
	$(DOCKER_EXEC) php artisan config:clear
	$(DOCKER_EXEC) php artisan route:clear
	$(DOCKER_EXEC) php artisan view:clear

# Assets

dev: ## Start Vite dev server inside the container
	$(DOCKER_EXEC) npm run dev

build-assets: ## Build production assets
	$(DOCKER_EXEC) npm run build

# Code quality

pint: ## Run Laravel Pint code formatter
	$(DOCKER_EXEC) ./vendor/bin/pint

test: ## Run Pest test suite
	$(DOCKER_EXEC) ./vendor/bin/pest

test-coverage: ## Run tests with coverage report
	$(DOCKER_EXEC) ./vendor/bin/pest --coverage

# Filament

admin: ## Create a Filament admin user
	$(DOCKER_EXEC) php artisan make:filament-user
