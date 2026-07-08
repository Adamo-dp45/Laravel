.PHONY: helpers # Pour signifier que ça ne correspond pas à un dossier qu'on veut créer ou un résultat de build

helpers: # Pour générer les helpers pour notre éditeur
	php artisan ide-helper:models -M
	php artisan ide-helper:generate

# Permet de builder les sources en local
deploy: public/build/manifest.json
	ssh ...

install: vendor/autoload.php .env public/storage
	php artisan cache:clear
	php artisan migrate

.env:
	cp .env.example .env
	php artisan key:generate

# Pour créer le lien symbolique si le dossier n'existe pas
public/storage:
	php artisan storage:link

# Pour lmettre à jour la date de dernière modification du autoload.php
vendor/autoload.php: composer.lock
	composer install
	touch vendor/autoload.php

# On veut que ce fichier soit plus récent que le package.json
public/build/manifest.json: package.json
	npm i
	npm run build