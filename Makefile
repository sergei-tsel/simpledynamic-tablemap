start:
	php -S localhost:8000 public/index.php

cli-list:
	php public/index.php list

migrate-create-db:
	php public/index.php migrate:create-db

migrate-run:
	php public/index.php migrate:run

migrate-rollback-all:
	php public/index.php migrate:rollback

migrate-rollback-one:
	php public/index.php migrate:rollback --batch --last-count=1

mago:
	vendor/bin/mago lint --fix --unsafe --potentially-unsafe --dry-run
	vendor/bin/mago analyze --fix --unsafe --potentially-unsafe --dry-run

clear-logs:
	 @find ./logs -name "error_*.log" -type f -mtime +7 -delete
	 @find ./logs -name "php_errors_*.log" -type f -mtime +7 -delete
