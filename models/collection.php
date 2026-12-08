<?php

function get_collection($id_user)
{
    $req = get_bdd()->prepare(
        'SELECT musique.*, collection.note
         FROM collection
         JOIN musique ON musique.id_mu = collection.id_mu
         WHERE collection.id_user = ?
         ORDER BY musique.titre'
    );
    $req->execute([$id_user]);
    return $req->fetchAll();
}

function get_ids_collection($id_user)
{
    $req = get_bdd()->prepare('SELECT id_mu FROM collection WHERE id_user = ?');
    $req->execute([$id_user]);
    return $req->fetchAll(PDO::FETCH_COLUMN);
}

function est_dans_collection($id_user, $id_mu)
{
    $req = get_bdd()->prepare('SELECT COUNT(*) FROM collection WHERE id_user = ? AND id_mu = ?');
    $req->execute([$id_user, $id_mu]);
    return $req->fetchColumn() > 0;
}

function ajouter_a_collection($id_user, $id_mu)
{
    if (est_dans_collection($id_user, $id_mu)) {
        return false; 
    }
    $req = get_bdd()->prepare('INSERT INTO collection (id_user, id_mu, note) VALUES (?, ?, 0)');
    return $req->execute([$id_user, $id_mu]);
}

function noter_musique($id_user, $id_mu, $note)
{
    $req = get_bdd()->prepare('UPDATE collection SET note = ? WHERE id_user = ? AND id_mu = ?');
    return $req->execute([$note, $id_user, $id_mu]);
}

function retirer_de_collection($id_user, $id_mu)
{
    $req = get_bdd()->prepare('DELETE FROM collection WHERE id_user = ? AND id_mu = ?');
    return $req->execute([$id_user, $id_mu]);
}