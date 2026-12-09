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

Le backend et la base de données tournent dans Docker, de la même façon qu'au TP4 du cours de bases de données (PostgreSQL + pgAdmin + Apache/PHP).

## 🛠️ Technologies

| Partie          | Outil        | Port   | URL                     |
| :-------------- | :----------- | :----- | :---------------------- |
| Frontend        | Astro        | `4321` | http://localhost:4321/  |
| Backend         | PHP (Apache) | `8000` | http://localhost:8000/  |
| Base de données | PostgreSQL   | `5432` |                         |
| Gestion de la BD| pgAdmin      | `5050` | http://localhost:5050/  |

### Astro

Framework pour le frontend du site. Il permet de créer sans trop de difficultés des pages similaires à celles des sites fédé déjà existants. Le template utilisé est le plus simple de ceux mis à disposition par Astro (*Basics*).

Les pages sont rendues côté serveur (adaptateur `@astrojs/node`) : quand on envoie un formulaire, c'est le haut du fichier `.astro` qui le reçoit et qui appelle le PHP, comme un formulaire HTML envoyé à un fichier PHP au TP.

### PHP + PostgreSQL

Comme au TP4 : chaque fichier PHP se connecte à PostgreSQL avec PDO (`connexion.php`), exécute une requête préparée et renvoie le résultat en JSON. Les tables sont écrites directement en SQL dans `database/`.

## 📁 Structure du projet

```text
/
├── docker-compose.yml        # lance postgres, pgadmin et web (PHP)
├── docker
│   └── Dockerfile-php        # image PHP + Apache avec pdo_pgsql
├── database                  # exécuté automatiquement au 1er démarrage
│   └── 01_schema.sql         # création des tables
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

Il faut avoir Docker Desktop (comme pour le TP4). Rien d'autre à installer : l'image PHP est construite au premier lancement.

⚠️ Arrêter d'abord les conteneurs du TP4 s'ils tournent, sinon les ports 5432 et 5050 sont déjà pris.

## 🚀 Lancer le projet

**Terminal 1 : Docker (base de données + PHP)**, à la racine du projet

```sh
docker compose up -d
```

➡️ PHP : http://localhost:8000/

➡️ pgAdmin : http://localhost:5050/ (pglab@umons.ac.be / pgchangeme). Pour ajouter le serveur : hôte `postgres`, utilisateur `pglab`, mot de passe `userchangeme`.

Les fichiers de `database/` ne sont exécutés qu'à la première création de la base. Pour tout recréer après une modification du SQL :

```sh
docker compose down -v
docker compose up -d
```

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
