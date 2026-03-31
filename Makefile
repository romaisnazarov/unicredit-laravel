init: down pull build up
build: docker-build
pull: docker-pull
up: docker-up
down: docker-down
restart: down up
cli && php: docker-php-cli
php-public: docker-php-public
php-private: docker-php-private
local-1: cluster-local-bash-dc1
local-2: cluster-local-bash-dc2
front: front-build
local-auth-up: cluster-local-auth

include .env

docker-up:
	docker compose up -d

docker-down:
	docker compose down --remove-orphans

docker-pull:
	docker compose pull

docker-build:
	docker compose build --no-cache

docker-php-cli:
	docker exec -ti ${DOCKER_PROJECT_NAME}-cli bash

docker-php-public:
	docker exec -ti ${DOCKER_PROJECT_NAME}-public bash

docker-php-private:
	docker exec -ti ${DOCKER_PROJECT_NAME}-private bash

front-build:
	docker compose -f docker-compose.node.yml run --rm node sh -c "npm install && npm run prod"

cluster-dev-build:
	docker compose --env-file ./.env -f ./docker-dev/docker-compose.yml build --no-cache

cluster-dev-restart: cluster-dev-down cluster-dev-up

cluster-dev-up:
	docker compose --env-file ./.env -f ./docker-dev/docker-compose.yml up -d $(ARGS)

cluster-dev-down:
	docker compose --env-file ./.env -f ./docker-dev/docker-compose.yml down --remove-orphans

cluster-dev-bash-dc1-cmd:
	docker compose --env-file ./.env -f ./docker-dev/docker-compose.yml run --rm cli-dc1 bash -c "set -e; $(CMD)"

cluster-dev-bash-dc2-cmd:
	docker compose --env-file ./.env -f ./docker-dev/docker-compose.yml run --rm cli-dc2 bash -c "set -e; $(CMD)"

cluster-dev-bash-dc1:
	docker compose --env-file ./.env -f ./docker-dev/docker-compose.yml exec -ti cli-dc1 bash

cluster-dev-bash-dc2:
	docker compose --env-file ./.env -f ./docker-dev/docker-compose.yml exec -ti cli-dc2 bash

cluster-local-restart: cluster-local-down cluster-local-up

cluster-local-build:
	docker compose --env-file ./.env -f ./docker-local/docker-compose.yml build --no-cache

cluster-local-up:
	docker compose --env-file ./.env -f ./docker-local/docker-compose.yml up -d --build

cluster-local-down:
	docker compose --env-file ./.env -f ./docker-local/docker-compose.yml down --remove-orphans

cluster-local-bash-dc1:
	docker compose --env-file ./.env -f ./docker-local/docker-compose.yml run --rm cli-dc1 bash

cluster-local-bash-dc2:
	docker compose --env-file ./.env -f ./docker-local/docker-compose.yml run --rm cli-dc2 bash

cluster-local-auth:
	docker compose -f ./docker-local/docker-compose.auth.yml up -d

deploy-dev:
	echo "💻 Установка зависимостей composer"
	make cluster-dev-bash-dc1-cmd CMD="composer install --no-scripts --no-interaction --no-progress"

	echo "⚡ Очистка компиляций"
	make cluster-dev-bash-dc1-cmd CMD="php artisan clear-compiled"

	echo "🛠 Миграции"
	make cluster-dev-bash-dc1-cmd CMD="php artisan migrate --force"

	echo "🎨 Сборка и обновление спрайта"
	make cluster-dev-bash-dc1-cmd CMD="php artisan sprite:load"

	echo "🧹 Очистка кеша"
	make cluster-dev-bash-dc1-cmd CMD="php artisan optimize:clear"
	make cluster-dev-bash-dc2-cmd CMD="php artisan optimize:clear"

	echo "🔄 Перезапуск очередей"
	make cluster-dev-bash-dc1-cmd CMD="php artisan queue:restart"
	make cluster-dev-bash-dc2-cmd CMD="php artisan queue:restart"

	echo "⏱ Прерывание schedule"
	make cluster-dev-bash-dc1-cmd CMD="php artisan schedule:interrupt"
	make cluster-dev-bash-dc2-cmd CMD="php artisan schedule:interrupt"

	echo "♻️ Перезагрузка кластера"
	make cluster-dev-restart
