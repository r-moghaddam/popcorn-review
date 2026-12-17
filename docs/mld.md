# MLD – Popcorn Review

Clé primaire <u>soulignée</u>, clé étrangère précédée d'un **#**.

**UTILISATEUR** (<u>id_utilisateur</u>, pseudo, email, mot_de_passe, role)

**FILM** (<u>id_film</u>, titre, realisateur, annee, synopsis, affiche)

**CATEGORIE** (<u>id_categorie</u>, nom)

**CRITIQUE** (id_critique, titre, contenu, note, date_creation, epinglee, #id_utilisateur, #id_film)

**AIMER** (<u>#id_utilisateur</u>, <u>#id_critique</u>)

**APPARTENIR** (<u>#id_film</u>, <u>#id_categorie</u>)

## Clés étrangères

Toutes les clés étrangères sont `NOT NULL`.

| Clé étrangère | Vient de | ON DELETE |
|---|---|---|
| critique.id_utilisateur | ÉCRIRE (1:N) | CASCADE |
| critique.id_film | CONCERNER (1:N) | RESTRICT |
| aimer.id_utilisateur / id_critique | AIMER (N:N) | CASCADE |
| appartenir.id_film | APPARTENIR (N:N) | CASCADE |
| appartenir.id_categorie | APPARTENIR (N:N) | RESTRICT |
