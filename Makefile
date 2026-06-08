DOCKER_COMPOSE ?= docker compose
PHP_SERVICE ?= php81
UID := $(shell id -u)
GID := $(shell id -g)
export UID GID

.PHONY: docker-build composer install update lint cs-fix cs-check phpstan test all shell

docker-build:
	$(DOCKER_COMPOSE) build $(PHP_SERVICE)

composer:
	$(DOCKER_COMPOSE) run --rm $(PHP_SERVICE) composer $(ARGS)

install:
	$(DOCKER_COMPOSE) run --rm $(PHP_SERVICE) composer install

update:
	$(DOCKER_COMPOSE) run --rm $(PHP_SERVICE) composer update --with-all-dependencies

lint:
	$(DOCKER_COMPOSE) run --rm $(PHP_SERVICE) composer lint

cs-fix:
	$(DOCKER_COMPOSE) run --rm $(PHP_SERVICE) composer cs:fix

cs-check:
	$(DOCKER_COMPOSE) run --rm $(PHP_SERVICE) composer cs:check

phpstan:
	$(DOCKER_COMPOSE) run --rm $(PHP_SERVICE) composer phpstan

test:
	$(DOCKER_COMPOSE) run --rm $(PHP_SERVICE) composer test

all:
	$(DOCKER_COMPOSE) run --rm $(PHP_SERVICE) composer all

shell:
	$(DOCKER_COMPOSE) run --rm $(PHP_SERVICE) bash
