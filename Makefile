COMPOSE_FILE := docker-compose.yaml
DOCKER_COMPOSE := docker compose -f $(COMPOSE_FILE)
APP_SERVICE := app

RUN := $(DOCKER_COMPOSE) exec -it $(APP_SERVICE)

test: ## Run PHPUnit test suite
	$(RUN) php artisan test

install: ## Install PHP dependencies inside the app container
	$(RUN) composer install

up: ## Start local Docker stack
	$(DOCKER_COMPOSE) up -d

down: ## Stop local Docker stack
	$(DOCKER_COMPOSE) down

start: ## Bootstrap local environment (env, deps, key, migrate+seed)
	@cp -n ./.env.example .env || true
	$(MAKE) up
	$(RUN) composer install
	$(RUN) php artisan key:generate
	$(RUN) php artisan storage:link || true
	$(RUN) php artisan migrate --seed

artisan-%: ## Run an Artisan command, e.g. make artisan-migrate
	$(RUN) php artisan $*


remove:
	$(DOCKER_COMPOSE) down -v --remove-orphans
