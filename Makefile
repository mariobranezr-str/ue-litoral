# Atajos de desarrollo. El README trae el equivalente de cada uno en docker compose.
DC := docker compose

.PHONY: up down build logs shell psql migrate fresh seed test dev assets

up:      ; $(DC) up -d
down:    ; $(DC) down
build:   ; $(DC) up -d --build
logs:    ; $(DC) logs -f
shell:   ; $(DC) exec app bash
psql:    ; $(DC) exec postgres sh -c 'psql -U "$$POSTGRES_USER" -d "$$POSTGRES_DB"'
migrate: ; $(DC) exec app php artisan migrate
fresh:   ; $(DC) exec app php artisan migrate:fresh --seed
seed:    ; $(DC) exec app php artisan db:seed
test:    ; $(DC) exec app php artisan test
dev:     ; $(DC) exec node npm run dev
assets:  ; $(DC) exec node npm run build
