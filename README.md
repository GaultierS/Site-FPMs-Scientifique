<div align="center">

# 🔬 Site du Cercle Scientifique F.P.Ms

Site web du Cercle Scientifique de la Faculté Polytechnique de Mons.

![Astro](https://img.shields.io/badge/Frontend-Astro-BC52EE?logo=astro&logoColor=white)
![PHP](https://img.shields.io/badge/Backend-PHP-777BB4?logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/BD-PostgreSQL-4169E1?logo=postgresql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?logo=docker&logoColor=white)

</div>

---

## 📑 Sommaire

- [Aperçu](#-aperçu)
- [Technologies](#-technologies)
- [Structure du projet](#-structure-du-projet)
- [Installation](#-installation)
- [Lancer le projet](#-lancer-le-projet)
- [Références](#-références)

---

## 🌍 Aperçu

Ce projet est composé de trois parties :

- un **frontend** (Astro) qui affiche les pages du site ;
- un **backend** (fichiers PHP) qui lit et modifie la base de données et répond en JSON ;
- une **base de données** PostgreSQL.

Le backend et la base de données tournent dans Docker, avec le dépôt Docker du TP4 ([postgresql_container](https://github.com/guttadauriaa/postgresql_container)), installé à côté de ce projet comme au TP4.1.

## 🛠️ Technologies

| Partie          | Outil        | Port   | URL                     |
| :-------------- | :----------- | :----- | :---------------------- |
| Frontend        | Astro        | `4321` | http://localhost:4321/  |
| Backend         | PHP (Apache) | `8000` | http://localhost:8000/  |
| Base de données | PostgreSQL   | `5432` |                         |
| Gestion de la BD| pgAdmin      | `5050` | https://localhost:5050/ |

### Astro

Framework pour le frontend du site. Il permet de créer sans trop de difficultés des pages similaires à celles des sites fédé déjà existants. Le template utilisé est le plus simple de ceux mis à disposition par Astro (*Basics*).

Les pages sont rendues côté serveur (adaptateur `@astrojs/node`) : quand on envoie un formulaire, c'est le haut du fichier `.astro` qui le reçoit et qui appelle le PHP, comme un formulaire HTML envoyé à un fichier PHP au TP.

### PHP + PostgreSQL

Comme au TP4 : chaque fichier PHP se connecte à PostgreSQL avec PDO (`connexion.php`), exécute une requête préparée et renvoie le résultat en JSON. Les tables sont écrites en SQL dans `database/` puis exécutées à la main dans pgAdmin (Query Tool), comme au TP4.2.

## 📁 Structure du projet

```text
/
├── database                  # nos scripts SQL (à lancer dans pgAdmin)
│   └── 01_schema.sql
├── backend                   # fichiers PHP (servis sur le port 8000)
│   └── connexion.php
└── frontend
    ├── public/
    ├── src
    │   ├── assets
    │   ├── components
    │   ├── layouts
    │   └── pages
    └── package.json
```

## ⚙️ Installation

### Frontend

```sh
cd frontend
npm install
```

### Backend et base de données

Comme au TP4.1, dans son dossier personnel (à côté de `Site-FPMs-Scientifique`) :

```sh
cd ~
git clone https://github.com/guttadauriaa/postgresql_container.git
```

Puis, dans `~/postgresql_container/docker-compose-full-18.yml`, service `web`, remplacer la ligne `- ./src:/var/www/html:z` par :

```yaml
- ../Site-FPMs-Scientifique/backend:/var/www/html:z
```

Apache sert alors les fichiers PHP de notre dossier `backend/`.

## 🚀 Lancer le projet

**Terminal 1 : Docker (base de données + PHP)**, mêmes commandes qu'au TP4

```sh
cd ~/postgresql_container
docker compose -f docker-compose-full-18.yml build
docker compose -f docker-compose-full-18.yml up -d
```

➡️ PHP : http://localhost:8000/

➡️ pgAdmin : https://localhost:5050/ (pglab@umons.ac.be / pgchangeme). Le serveur « Pglab » est déjà ajouté (utilisateur `pglab`, mot de passe `userchangeme`). Clic droit sur `pglab_database` → Query Tool, puis exécuter `database/01_schema.sql`.

Pour arrêter : `docker compose -f docker-compose-full-18.yml down`

**Terminal 2 : Astro (frontend)**

```sh
cd frontend
npm run dev
```

➡️ Disponible sur http://localhost:4321/

### Commandes Astro utiles

| Commande          | Action                                        |
| :---------------- | :-------------------------------------------- |
| `npm install`     | Installe les dépendances                      |
| `npm run dev`     | Lance le serveur de développement             |
| `npm run build`   | Génère le site de production dans `./dist/`   |
| `npm run preview` | Prévisualise le build avant le déploiement    |

## 🔗 Références

- [Site fédé](https://github.com/CommissionWebFPMsAdmin/site-fpms) : utilise uniquement Astro, car il n'y a pas de base de données.
- [Site des cartes fédé](https://github.com/theau-pauwels/carte-fede/tree/main)
- [Documentation Astro](https://docs.astro.build)
- [Documentation PHP PDO](https://www.php.net/manual/fr/book.pdo.php)
- [Documentation PostgreSQL](https://www.postgresql.org/docs/)
