CREATE DATABASE IF NOT EXISTS musicode;
USE musicode;

CREATE TABLE Utilisateur(
    id_user int AUTO_INCREMENT primary key, 
	email varchar(100) not null unique,
	nom_affichage varchar(100),
	mdp varchar(100) not null
);

CREATE TABLE Musique(
	id_mu int AUTO_INCREMENT primary key,
	titre varchar(100),
	auteur varchar(100),
	duree TIME,
	album varchar(100)
);

CREATE TABLE Collection(
	id_col int AUTO_INCREMENT primary key,
	note int default 0 check(note between 0 AND 5),
	id_mu int,
	id_user int,
	foreign key (id_mu) references musique(id_mu),
	foreign key (id_user) references utilisateur(id_user)
);