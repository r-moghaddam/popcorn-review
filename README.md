# 🍿 Popcorn Review

Plateforme de critiques et de notations de films.
Projet Web BTC1 – IPSSI.

Les utilisateurs consultent et likent les critiques, les critiques publient leurs avis sur les films, et l'administrateur gère l'ensemble du site.

---

## Technologies

- **HTML, CSS** : interface du site
- **JavaScript** : filtres et likes en AJAX
- **PHP** : back-end et CRUD (avec PDO)
- **MySQL** : base de données relationnelle
- **Git et GitHub** : versioning et travail en équipe

---

## Installation (avec WampServer)

1. **Cloner le dépôt** dans le dossier `www` de WAMP :
   ```bash
   cd C:/wamp64/www
   git clone https://github.com/r-moghaddam/popcorn-review.git
   ```

2. **Créer la base de données** dans phpMyAdmin (http://localhost/phpmyadmin), onglet **Importer**, dans cet ordre :
   1. `sql/creation.sql` : crée la base `popcorn_review` et ses tables
   2. `sql/donnees.sql` : ajoute les données de test

3. **Ouvrir le site** : http://localhost/popcorn-review

---

## Comptes de test

Mot de passe pour tous les comptes : **`Popcorn123!`**

| Email | Rôle |
|---|---|
| admin@popcorn.fr | Administrateur |
| hugo@popcorn.fr | Critique |
| lucas@popcorn.fr | Utilisateur |

---

## Les rôles

| Rôle | Valeur en base | Ce qu'il peut faire |
|---|---|---|
| Utilisateur | 1 | Voir et lire les critiques, s'inscrire, se connecter, liker |
| Critique | 2 | Tout ce que fait l'utilisateur, plus écrire, modifier et supprimer ses critiques, et voir son tableau de bord |
| Administrateur | 3 | Tout ce que fait le critique, plus gérer les films, les critiques, les utilisateurs et les genres |

---

## Base de données

```
UTILISATEUR (id_utilisateur, pseudo, email, mot_de_passe, role)
FILM (id_film, titre, realisateur, annee, synopsis, affiche)
CATEGORIE (id_categorie, nom)
CRITIQUE (id_critique, titre, contenu, note, date_creation, #id_utilisateur, #id_film)
AIMER (#id_utilisateur, #id_critique)
APPARTENIR (#id_film, #id_categorie)
```

Par rapport au schéma de l'énoncé, nous avons ajouté une table **Film** : les critiques d'un même film sont reliées entre elles et on peut calculer sa note moyenne. Les genres sont donc rattachés au film (table `appartenir`) et non plus à la critique.

Le MCD est dans `docs/mcd.png`.

---

## Structure du projet

```
popcorn-review/
├── config/        connexion à la base (PDO)
├── includes/      header, footer, vérification des rôles
├── assets/
│   ├── css/       style.css
│   ├── js/        filtres et likes
│   └── img/       affiches des films
├── critique/      pages du critique
├── admin/         pages de l'administrateur
├── sql/           scripts de création et de données
├── docs/          MCD et MLD
└── index.php      accueil : liste des critiques
```

---

##  Organisation Git

- `main` : version stable du projet
- Une branche par fonctionnalité : `feature/front`, `feature/auth`, `feature/critiques`, `feature/admin`
- Fusion dans `main` par Pull Request

# Popcorn Review – Plateforme de critiques de films

Application web développée dans le cadre du projet Revieweo (BTC 1ère année – IPSSI).

## Fonctionnalités par rôle

- **Utilisateur (rôle 1)** : Consulter les films et les critiques, s'inscrire, se connecter, liker des critiques en AJAX.
- **Critique (rôle 2)** : Rédiger, modifier et supprimer ses propres critiques, accéder à son tableau de bord.
- **Administrateur (rôle 3)** : Gérer les utilisateurs (changement de rôle, suppression), gérer les films et leurs genres, modérer et épingler des critiques.

## Installation locale (WAMP)

1. Cloner le dépôt dans `C:/wamp64/www/popcorn-review`.
2. Démarrer **WAMP** (icône verte) et ouvrir `http://localhost/phpmyadmin`.
3. Importer `sql/creation.sql` puis `sql/donnees.sql`.
4. Exécuter `ALTER TABLE critique ADD COLUMN epingle TINYINT(1) NOT NULL DEFAULT 0;` pour activer l'épinglage des critiques.
5. Ouvrir `http://localhost/popcorn-review/`.

## Comptes de test (Mot de passe : `Popcorn123!`)

| Email | Rôle |
|---|---|
| `admin@popcorn.fr` | Administrateur (3) |
| `ines@popcorn.fr` | Critique (2) |
| `lucas@popcorn.fr` | Utilisateur (1) |

