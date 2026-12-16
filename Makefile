.PHONY: build install test shell clean
IMAGE := factic-php
RUN := docker run --rm --user $$(id -u):$$(id -g) -v "$(CURDIR)":/app $(IMAGE)

build:
	docker build -t $(IMAGE) .

install: build
	$(RUN) composer install

test: install
	$(RUN) vendor/bin/phpunit RepartirTest.php --testdox

shell: build
	docker run --rm -it -v "$(CURDIR)":/app $(IMAGE) sh

clean:
	rm -rf vendor .phpunit.cache
