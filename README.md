# Goodlife — Installation portable

But: rendre le projet exécutable sur n'importe quel PC. Deux méthodes : Docker (recommandé) ou Composer (classique).

## Méthode recommandée — Docker (portable)

Pré-requis : `docker` et `docker compose` installés.

1. Démarrer les conteneurs :

```bash
docker compose up -d
```

2. Importer la base (si nécessaire) :

```bash
# si vous n'êtes pas dans le groupe docker, précédez par sudo
docker exec -i goodlife_db mysql -u root -prootpass goodlife < base.sql
```

3. Ouvrir l'application : http://localhost:8080

Notes :
- Si vous obtenez `permission denied` sur `/var/run/docker.sock`, ajoutez votre utilisateur au groupe `docker` :

```bash
sudo usermod -aG docker $USER
# puis reconnectez-vous ou faites `newgrp docker`
```

## Méthode alternative — Composer (si vous préférez ne pas utiliser Docker)

Pré-requis : PHP >= 8.2, Composer, MySQL/MariaDB, extensions PHP (`pdo_mysql`, `mbstring`, `xml`, `curl`, `zip`, `gd`).

1. Installer les dépendances :

```bash
composer install
```

2. Copier l'exemple d'environnement et éditer les paramètres DB :

```bash
cp .env.example .env
# modifier .env pour renseigner DB_HOST, DB_USER, DB_PASS, etc.
```

3. Créer/Importer la base :

```bash
mysql -u root -p goodlife < base.sql
```

4. Permissions :

```bash
chmod -R 775 writable
```

5. Lancer le serveur de développement :

```bash
php spark serve
```

## Option « vendorize » (si vous voulez zéro dépendance sur la machine cible)

Vous pouvez committer le dossier `vendor/` dans le dépôt ou fournir une archive release contenant `vendor/`. Avantage : aucun Composer requis sur la machine cible. Inconvénient : gros dépôt et mises à jour plus lourdes.

## Remarques pratiques
- Évitez les espaces et caractères spéciaux (par ex. `#`) dans le chemin du projet — certains outils/shells posent problème.
- `docker-compose.yml` et `.env.example` sont fournis. Si vous voulez, je peux créer une image Docker buildée (avec dépendances préinstallées) ou committer `vendor/`.

---
Si vous voulez que je mette en place l'une des options suivantes automatiquement, dites laquelle :

- **A** : Committer `vendor/` dans le dépôt (vendorize)
- **B** : Créer une image Docker buildée et publier un `Dockerfile` + mise à jour `docker-compose.yml`
- **C** : Générer une release ZIP contenant `vendor/`
# CodeIgniter 4 Application Starter

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds a composer-installable app starter.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Installation & updates

`composer create-project codeigniter4/appstarter` then `composer update` whenever
there is a new release of the framework.

When updating, check the release notes to see if there are any changes you might need to apply
to your `app` folder. The affected files can be copied or merged from
`vendor/codeigniter4/framework/app`.

## Setup

Copy `env` to `.env` and tailor for your app, specifically the baseURL
and any database settings.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Server Requirements

PHP version 8.2 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - The end of life date for PHP 8.1 was December 31, 2025.
> - If you are still using below PHP 8.2, you should upgrade immediately.
> - The end of life date for PHP 8.2 will be December 31, 2026.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library
