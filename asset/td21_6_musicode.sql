CREATE DATABASE IF NOT EXISTS musicode;
USE musicode;

CREATE TABLE utilisateur(
    id_user int AUTO_INCREMENT primary key, 
	email varchar(100) not null unique,
	pseudo varchar(100) not null,
	mdp varchar(100) not null
);

CREATE TABLE musique(
	id_mu int AUTO_INCREMENT primary key,
	titre varchar(100),
	auteur varchar(100),
	duree TIME,
	album varchar(100)
);

CREATE TABLE collection(
	id_col int AUTO_INCREMENT primary key,
	note int default 0 check(note between 0 AND 5),
	id_mu int,
	id_user int,
	foreign key (id_mu) references musique(id_mu),
	foreign key (id_user) references utilisateur(id_user)
);

INSERT INTO utilisateur (email, pseudo, mdp)
VALUES ('guillaume.marcel@univ-lemans.fr', 'MGui', '123456');

INSERT INTO musique (titre, auteur, duree, album)
VALUES
('Blinding Lights', 'The Weeknd', '00:03:20', 'After Hours'),
('Shape of You', 'Ed Sheeran', '00:03:53', 'Divide'),
('Numb', 'Linkin Park', '00:03:07', 'Meteora'),
('Starboy', 'The Weeknd', '00:03:50', 'Starboy'),
('Bohemian Rhapsody', 'Queen', '00:05:55', 'A Night at the Opera'),
('Billie Jean', 'Michael Jackson', '00:04:54', 'Thriller'),
('Lose Yourself', 'Eminem', '00:05:26', '8 Mile'),
('One Dance', 'Drake', '00:02:54', 'Views'),
('Smells Like Teen Spirit', 'Nirvana', '00:05:01', 'Nevermind'),
('Dernière danse', 'Indila', '00:03:32', 'Mini World');

INSERT INTO collection (note, id_mu, id_user)
VALUES
(5, 1, 1),
(4, 2, 1);