# Projet REVIEWEO – Énoncé

**BTC 1ʳᵉ année – IPSSI**

> Version texte de l'énoncé du projet (`Projet-Web-PRS-BTC1-29.1.pptx`).

## Sommaire

1. [Introduction](#1-introduction)
2. [Présentation du projet](#2-présentation-du-projet)
3. [Composition du site](#3-composition-du-site)
4. [Outils et langages](#4-outils-et-langages)
5. [Base de données](#5-base-de-données)
6. [Suivi](#6-suivi)
7. [Soutenance](#7-soutenance)

---

## 1. Introduction

Cette UE se conclut par un projet en **mode piscine**.

Vous allez développer une application web, rédiger un support de présentation et le défendre lors d'une soutenance devant votre référent pédagogique.

| Livrable | Contenu | Note |
|---|---|---|
| Application web | Développement complet front, back et README | /6 |
| Support de présentation | Support de présentation | /4 |
| Soutenance orale | Présentation | /10 |

⚠️ Sans soutenance, la validation de l'UE ne pourra pas être accordée.

---

## 2. Présentation du projet

**REVIEWEO** : une plateforme de critiques et notations en ligne.

Chaque équipe choisit librement sa thématique : films, jeux vidéo, livres, séries, albums de musique…
Les utilisateurs peuvent consulter les critiques, les noter et en publier.

**Thématiques possibles**
- Films et cinéma
- Jeux vidéo
- Livres et romans
- Séries TV
- Albums de musique

**3 types d'utilisateurs**
- Utilisateur
- Critique
- Administrateur

---

## 3. Composition du site

Chaque rôle donne accès à un périmètre différent de l'application.

### Utilisateur
- Page de listing des critiques
- Lire une critique complète
- Inscription et connexion
- Liker une critique *(bonus)*

### Critique
- Toutes les pages utilisateurs
- Rédiger et publier une critique
- Modifier et supprimer ses propres critiques
- Voir son tableau de bord

### Administrateur
- Toutes les pages critique
- Gérer l'intégralité des critiques
- Gérer tous les utilisateurs
- Modérer les contenus
- Épingler des critiques en avant *(bonus)*

---

## 4. Outils et langages

Les langages et outils à utiliser obligatoirement :

| Langage / outil | Utilisation |
|---|---|
| HTML, CSS, Bootstrap *(bonus)* | Interface et mise en page du frontend |
| JavaScript | Interactions et filtrage dynamique (AJAX pour les likes) |
| PHP | Backend et CRUD complet |
| MySQL | Base de données relationnelle |
| Git et GitHub | Versioning et travail en équipe |

---

## 5. Base de données

Vous devrez modéliser et créer la base de données à partir du schéma suivant. Faites votre **MLD** et votre **MCD**.

**User**
| Champ | Type |
|---|---|
| id | int |
| pseudo | string |
| email | string |
| password | string |
| role | int |

**Critique**
| Champ | Type |
|---|---|
| id | int |
| titre | string |
| contenu | text |
| note | int |
| date_creation | date |
| id_user | int |

**Categorie**
| Champ | Type |
|---|---|
| id | int |
| nom | string |

**Like**
| Champ | Type |
|---|---|
| id_user | int |
| id_critique | int |

**Critique_Categorie**
| Champ | Type |
|---|---|
| id_critique | int |
| id_categorie | int |

---

## 6. Suivi

Vous serez suivis tout au long du projet.

**Jour 1 : lancement du projet**
- 10h00 : présentation, échanges et constitution des groupes
- 11h30 : validation des groupes et création des canaux Teams
- 12h00 : lancement du projet en autonomie

**Jours de suivi de projet**
- 10h00 à 13h00 : point d'avancement groupe par groupe

**Jour de soutenance**
- Présentations individuelles devant le référent pédagogique

---

## 7. Soutenance

La soutenance se déroulera devant votre référent pédagogique.

**Première slide obligatoire**
- Numéro de groupe
- Nom et prénom des membres
- Titre bref du projet

**Structure du discours**
1. Présenter le contexte
2. Présenter le groupe et le rôle de chacun
3. Présenter la problématique travaillée
4. Présenter la solution développée
5. Conclusion et retour d'expérience

💡 Faites le lien entre ce que vous avez vu en cours et ce que vous avez réalisé.

---

*À vos claviers, prêts ? Go !*
