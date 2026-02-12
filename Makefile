composer:
	docker run --rm -it -v $$(pwd):/app -w /app composer:2 sh -lc "git config --global --add safe.directory /app && composer install"

test:
	docker run --rm -it -v $$(pwd):/app -w /app -e CHROME_HEADLESS=true chilio/laravel-dusk-ci:php-8.1 /app/tests.sh
