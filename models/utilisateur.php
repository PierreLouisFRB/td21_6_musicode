<?php

function get_utilisateur_par_email($email)
{
    $req = get_bdd()->prepare('SELECT * FROM utilisateur WHERE email = ?');
    $req->execute([$email]);
    return $req->fetch(); 
}

function get_utilisateur_par_id($id_user)
{
    $req = get_bdd()->prepare('SELECT * FROM utilisateur WHERE id_user = ?');
    $req->execute([$id_user]);
    return $req->fetch();
}

function creer_utilisateur($email, $pseudo, $mdp)
{
    $mdp_hache = password_hash($mdp, PASSWORD_DEFAULT);
    $req = get_bdd()->prepare('INSERT INTO utilisateur (email, pseudo, mdp) VALUES (?, ?, ?)');
    return $req->execute([$email, $pseudo, $mdp_hache]);
}

function modifier_utilisateur($id_user, $pseudo, $mdp = null)
{
    if ($mdp === null) {
        $req = get_bdd()->prepare('UPDATE utilisateur SET pseudo = ? WHERE id_user = ?');
        return $req->execute([$pseudo, $id_user]);
    }

    $mdp_hache = password_hash($mdp, PASSWORD_DEFAULT);
    $req = get_bdd()->prepare('UPDATE utilisateur SET pseudo = ?, mdp = ? WHERE id_user = ?');
    return $req->execute([$pseudo, $mdp_hache, $id_user]);
}