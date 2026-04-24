# AI Project Guide

## Project Overview

This repository is a PHP pizza service web project for EWA labs. It runs with Docker Compose and serves the `src` directory through an Apache/PHP container. MariaDB and phpMyAdmin are included for database-backed exercises.

## Runtime

- Web app: `http://localhost`
- phpMyAdmin: `http://localhost:8085`
- Apache/PHP container: `ewa_lab_php_apache`
- MariaDB container: `ewa_lab_mariadb`
- phpMyAdmin container: `ewa_lab_phpmyadmin`
- Database host from PHP: `mariadb`
- Default non-root database user: `public`
- Default non-root database password: `public`
- Default database: `ewa`

## Common Commands

- Start containers: `docker compose up -d` or `make start`
- Stop containers: `docker compose down` or `make stop`
- Open Apache container shell: `make console`
- Rebuild containers and database: `make build`

## Important Paths

- Main served directory: `src/`
- Current pizza framework: `src/EWA_Framework/`
- Praktikum 5 version: `src/Praktikum/Prak5/`
- Database setup scripts: `mariadb/mariadb.setup/`
- Docker Compose config: `docker-compose.yml`

## Development Notes

- Prefer editing the active practical folder the user asks about. If unclear, ask whether the target is `src/EWA_Framework/` or `src/Praktikum/Prak5/`.
- Keep PHP changes compatible with the Docker image in this project. Do not assume Composer or npm is installed unless the repo is updated to include those workflows.
- Use the existing MVC-style folders when modifying the framework:
  - Controllers: `App/Controller/`
  - Models: `App/Model/`
  - Views: `App/View/`
  - Shared view partials: `App/View/partials/`
- Database changes that should persist across rebuilds belong in `mariadb/mariadb.setup/`.
- Avoid committing real credentials. `env.txt` is ignored and should stay local.

## Testing Checklist

- For PHP syntax checks, use `php -l path/to/file.php` inside the PHP container if local PHP is not available.
- After UI changes, verify the page at `http://localhost` or the relevant path under `src/`.
- For database features, confirm the MariaDB container is running and use the `public` database credentials unless root access is explicitly needed.

## AI Collaboration Preferences

- Be concise and practical.
- Explain which files were changed and how to run or verify the result.
- Do not rewrite unrelated lab/exam materials.
- Preserve the existing educational project structure unless the user asks for a broader refactor.
