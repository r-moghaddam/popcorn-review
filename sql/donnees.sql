--  Popcorn Review - Fichier 2/2 : données de test
--
--  Comptes test (même mot de passe pour tous : Popcorn123!)
--
--  Rôles : 1 = utilisateur, 2 = critique, 3 = administrateur

USE popcorn_review;

--  Données de test

INSERT INTO utilisateur (id_utilisateur, pseudo, email, mot_de_passe, role) VALUES
(1, 'Admin',  'admin@popcorn.fr',  '$2y$10$eKLkVUvrpXomDuK2YU4rUelWMQjLhsjlpWnzh/wOs/qyfHq4XlYU6', 3),
(2, 'Ines',   'ines@popcorn.fr',   '$2y$10$eKLkVUvrpXomDuK2YU4rUelWMQjLhsjlpWnzh/wOs/qyfHq4XlYU6', 2),
(3, 'Hugo',   'hugo@popcorn.fr',   '$2y$10$eKLkVUvrpXomDuK2YU4rUelWMQjLhsjlpWnzh/wOs/qyfHq4XlYU6', 2),
(4, 'Sarah',  'sarah@popcorn.fr',  '$2y$10$eKLkVUvrpXomDuK2YU4rUelWMQjLhsjlpWnzh/wOs/qyfHq4XlYU6', 2),
(5, 'Lucas',  'lucas@popcorn.fr',  '$2y$10$eKLkVUvrpXomDuK2YU4rUelWMQjLhsjlpWnzh/wOs/qyfHq4XlYU6', 1),
(6, 'Emma',   'emma@popcorn.fr',   '$2y$10$eKLkVUvrpXomDuK2YU4rUelWMQjLhsjlpWnzh/wOs/qyfHq4XlYU6', 1),
(7, 'Nathan', 'nathan@popcorn.fr', '$2y$10$eKLkVUvrpXomDuK2YU4rUelWMQjLhsjlpWnzh/wOs/qyfHq4XlYU6', 1),
(8, 'Chloe',  'chloe@popcorn.fr',  '$2y$10$eKLkVUvrpXomDuK2YU4rUelWMQjLhsjlpWnzh/wOs/qyfHq4XlYU6', 1);

INSERT INTO categorie (id_categorie, nom) VALUES
(1,  'Action'),
(2,  'Animation'),
(3,  'Comédie'),
(4,  'Crime'),
(5,  'Drame'),
(6,  'Horreur'),
(7,  'Musical'),
(8,  'Romance'),
(9,  'Science-fiction'),
(10, 'Thriller');

INSERT INTO film (id_film, titre, realisateur, annee, synopsis, affiche) VALUES
(1,  'Pulp Fiction', 'Quentin Tarantino', 1994,
     'Plusieurs histoires de truands de Los Angeles s''entrecroisent dans le désordre : deux tueurs à gages, un boxeur en fuite et un couple de braqueurs.',
     'assets/img/affiches/pulp-fiction.jpg'),
(2,  'Parasite', 'Bong Joon-ho', 2019,
     'Une famille pauvre de Séoul s''infiltre peu à peu au service d''une famille très riche, jusqu''à ce que tout dérape.',
     'assets/img/affiches/parasite.jpg'),
(3,  'Le Voyage de Chihiro', 'Hayao Miyazaki', 2001,
     'Une petite fille se retrouve piégée dans un monde peuplé d''esprits et doit travailler dans des bains pour sauver ses parents.',
     'assets/img/affiches/le-voyage-de-chihiro.jpg'),
(4,  'Titanic', 'James Cameron', 1997,
     'À bord du célèbre paquebot, une jeune femme de la haute société et un artiste sans le sou tombent amoureux avant le naufrage.',
     'assets/img/affiches/titanic.jpg'),
(5,  'Les Gardiens de la Galaxie', 'James Gunn', 2014,
     'Un aventurier de l''espace s''allie à une bande de marginaux pour protéger un objet convoité par un redoutable ennemi.',
     'assets/img/affiches/les-gardiens-de-la-galaxie.jpg'),
(6,  'Vice-Versa', 'Pete Docter', 2015,
     'Dans la tête d''une fillette qui vient de déménager, ses émotions personnifiées tentent de gérer ce grand bouleversement.',
     'assets/img/affiches/vice-versa.jpg'),
(7,  'Backrooms', 'Kane Parsons', 2026,
     'Une thérapeute part à la recherche d''un patient disparu dans une dimension étrange faite de couloirs vides à l''infini.',
     'assets/img/affiches/backrooms.jpg'),
(8,  'Shin Godzilla', 'Hideaki Anno et Shinji Higuchi', 2016,
     'Une créature géante surgit dans la baie de Tokyo et le gouvernement japonais, englué dans sa bureaucratie, doit réagir.',
     'assets/img/affiches/shin-godzilla.jpg'),
(9,  'Interstella 5555', 'Kazuhisa Takenouchi', 2003,
     'Film d''animation sans dialogues sur l''album Discovery de Daft Punk : un groupe de musiciens extraterrestres est enlevé et emmené sur Terre.',
     'assets/img/affiches/interstella-5555.jpg'),
(10, 'Léon', 'Luc Besson', 1994,
     'Un tueur à gages solitaire de New York recueille une adolescente dont la famille vient d''être assassinée.',
     'assets/img/affiches/leon.jpg'),
(11, 'La La Land', 'Damien Chazelle', 2016,
     'À Los Angeles, une apprentie actrice et un pianiste de jazz tombent amoureux tout en poursuivant leurs rêves.',
     'assets/img/affiches/la-la-land.jpg'),
(12, 'Fight Club', 'David Fincher', 1999,
     'Un employé insomniaque rencontre un vendeur de savon charismatique, et ensemble ils créent un club de combat clandestin.',
     'assets/img/affiches/fight-club.jpg'),
(13, 'Alien', 'Ridley Scott', 1979,
     'L''équipage d''un vaisseau commercial répond à un signal inconnu et ramène à bord une créature mortelle.',
     'assets/img/affiches/alien.jpg'),
(14, 'Matrix', 'Lana et Lilly Wachowski', 1999,
     'Un pirate informatique découvre que le monde qu''il connaît est une simulation et rejoint la résistance contre les machines.',
     'assets/img/affiches/matrix.jpg'),
(15, 'Intouchables', 'Olivier Nakache et Éric Toledano', 2011,
     'Un riche aristocrate devenu tétraplégique engage comme aide à domicile un jeune de banlieue que rien ne prédestinait à ce poste.',
     'assets/img/affiches/intouchables.jpg');

INSERT INTO appartenir (id_film, id_categorie) VALUES
(1, 4), (1, 10),                    -- Pulp Fiction : Crime, Thriller
(2, 10), (2, 5), (2, 3),            -- Parasite : Thriller, Drame, Comédie
(3, 2),                             -- Le Voyage de Chihiro : Animation
(4, 8), (4, 5),                     -- Titanic : Romance, Drame
(5, 1), (5, 9), (5, 3),             -- Les Gardiens de la Galaxie : Action, SF, Comédie
(6, 2), (6, 3),                     -- Vice-Versa : Animation, Comédie
(7, 6), (7, 9),                     -- Backrooms : Horreur, SF
(8, 9), (8, 1),                     -- Shin Godzilla : SF, Action
(9, 2), (9, 7), (9, 9),             -- Interstella 5555 : Animation, Musical, SF
(10, 1), (10, 4), (10, 5),          -- Léon : Action, Crime, Drame
(11, 7), (11, 8), (11, 5),          -- La La Land : Musical, Romance, Drame
(12, 5), (12, 10),                  -- Fight Club : Drame, Thriller
(13, 6), (13, 9),                   -- Alien : Horreur, SF
(14, 1), (14, 9),                   -- Matrix : Action, SF
(15, 3), (15, 5);                   -- Intouchables : Comédie, Drame

-- Critiques écrites par les critiques (id 2, 3, 4)
INSERT INTO critique (id_critique, titre, contenu, note, date_creation, id_utilisateur, id_film) VALUES
(1,  'Un puzzle culte', 'Les dialogues sont savoureux et le montage dans le désordre rend chaque scène surprenante. Un classique qui n''a pas pris une ride.', 5, '2026-11-02 20:10:00', 2, 1),
(2,  'Brillant mais bavard', 'Certaines scènes sont géniales, d''autres traînent un peu. Le style est unique, mais il faut aimer les longues discussions.', 3, '2026-11-05 14:30:00', 3, 1),
(3,  'Une claque totale', 'Le film change de ton plusieurs fois sans jamais se perdre. La critique sociale est forte et la mise en scène millimétrée.', 5, '2026-11-08 20:10:00', 4, 2),
(4,  'La maison des secrets', 'Tendu, drôle puis glaçant. Le scénario surprend jusqu''à la fin. Une Palme d''or bien méritée.', 5, '2026-11-10 14:30:00', 2, 2),
(5,  'Un rêve éveillé', 'Chaque image est une œuvre d''art. Un voyage poétique qui plaît autant aux enfants qu''aux adultes.', 5, '2026-11-12 14:30:00', 3, 3),
(6,  'Trop long pour moi', 'Les effets spéciaux sont impressionnants, mais l''histoire d''amour est très prévisible et le film dure plus de trois heures.', 2, '2026-11-14 20:10:00', 4, 4),
(7,  'Le naufrage le plus émouvant', 'On connaît la fin, et pourtant on est captivé. La reconstitution du paquebot est spectaculaire.', 4, '2026-11-15 09:15:00', 2, 4),
(8,  'Fun et rythmé', 'Une bande de héros attachants, de l''humour et une bande-son géniale. Le divertissement parfait.', 4, '2026-11-17 18:45:00', 3, 5),
(9,  'Les émotions en couleurs', 'Une idée de départ brillante qui parle à tout le monde. On rit, on pleure, on réfléchit.', 5, '2026-11-19 09:15:00', 4, 6),
(10, 'Angoisse liminale', 'L''ambiance des couloirs vides fonctionne très bien sur grand écran. Un peu lent au début, mais vraiment oppressant.', 4, '2026-11-21 14:30:00', 3, 7),
(11, 'Effrayant mais confus', 'L''atmosphère est réussie, mais l''histoire laisse beaucoup de questions sans réponse.', 3, '2026-11-22 18:45:00', 2, 7),
(12, 'Un Godzilla politique', 'Plus qu''un film de monstre : une satire de l''administration. Original et souvent drôle.', 4, '2026-11-24 09:15:00', 4, 8),
(13, 'Un clip géant', 'Aucune parole, seulement la musique de Daft Punk et des images superbes. Une expérience à part.', 4, '2026-11-26 18:45:00', 3, 9),
(14, 'Un duo inoubliable', 'La relation entre les deux personnages principaux est touchante. Un film d''action avec beaucoup de cœur.', 5, '2026-11-28 20:10:00', 2, 10),
(15, 'Une déclaration au cinéma', 'Des couleurs magnifiques, des chansons entraînantes et une fin douce-amère qui reste en tête.', 5, '2026-12-01 18:45:00', 4, 11),
(16, 'Un twist mémorable', 'Sombre et dérangeant, avec une fin qui oblige à revoir tout le film autrement.', 4, '2026-12-03 14:30:00', 3, 12),
(17, 'La peur dans l''espace', 'Un modèle de tension. Même des décennies plus tard, la créature fait toujours aussi peur.', 5, '2026-12-05 20:10:00', 4, 13),
(18, 'Révolutionnaire', 'Les scènes d''action ont changé le cinéma. Le scénario pose aussi de vraies questions sur la réalité.', 5, '2026-12-07 18:45:00', 2, 14),
(19, 'Un peu daté', 'Les idées restent fortes, mais certains effets ont vieilli. À voir quand même pour sa culture.', 3, '2026-12-08 09:15:00', 4, 14),
(20, 'Drôle et touchant', 'Le duo d''acteurs fonctionne à merveille. Un film qui fait du bien, sans tomber dans le mélo.', 4, '2026-12-10 09:15:00', 3, 15);

-- Likes / qui aime quelle critique (et un critique n'aime jamais sa propre critique)
INSERT INTO aimer (id_utilisateur, id_critique) VALUES
(5, 1), (5, 3), (5, 9), (5, 18),
(6, 3), (6, 5), (6, 15), (6, 20),
(7, 1), (7, 10), (7, 14), (7, 17), (7, 18),
(8, 4), (8, 5), (8, 9), (8, 15),
(2, 13), (3, 3), (4, 18), (1, 9), (1, 17);


-- Une critique épinglée par l'admin (exemple)
UPDATE critique SET epinglee = 1 WHERE id_critique = 3;