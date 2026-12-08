<?php

function get_musiques()
{
    $req = get_bdd()->query('SELECT * FROM musique ORDER BY titre');
    return $req->fetchAll();
}

function get_musique($id_mu)
{
    $req = get_bdd()->prepare('SELECT * FROM musique WHERE id_mu = ?');
    $req->execute([$id_mu]);
    return $req->fetch(); 
}

function ajouter_musique($titre, $auteur, $duree, $album)
{
    $req = get_bdd()->prepare('INSERT INTO musique (titre, auteur, duree, album) VALUES (?, ?, ?, ?)');
    return $req->execute([$titre, $auteur, $duree, $album]);
}

function formater_duree($duree)
{
    list($heures, $minutes, $secondes) = explode(':', $duree);
    $minutes = (int) $heures * 60 + (int) $minutes;
    return sprintf("%02d''%02d''", $minutes, (int) $secondes);
}