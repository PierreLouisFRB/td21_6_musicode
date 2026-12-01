Procéder pour utiliser git :
  à chaque fois que le projet est réouvert/repris mettre à jour : git pull
  pour envoyer des modifs ou nouveautés suivre :
    Ajoutez les fichiers
        git add [nom_fichier ou ./]
        git commit -m "Message"
        git push

Pour éviter les conflits de gits, vérifier que nous ne ne modifions pas le même fichier avant de push

commande sympa à connaitre :
    si besoin de enlever modifs d'un fichier : git restore [nom_fichier] ou si tu veux tout restore tu mets git restore ./
    