<?php
/**
 * Configuration de la connexion à la base de données.
 *
 * Le site essaie chaque profil dans l'ordre jusqu'à ce qu'une connexion
 * réussisse. Cela permet de faire fonctionner le site « tel quel » sur la
 * plupart des installations locales (XAMPP, MAMP, WAMP) sans rien modifier :
 * il suffit de glisser le dossier dans htdocs et d'importer le SQL.
 *
 * Si besoin, ajoutez/modifiez simplement un profil ci-dessous.
 */

return array(
    // Nom de la base (identique à celui créé par sql/totoecole.sql)
    'bdd' => 'totoecole',

    // Profils de connexion testés dans l'ordre
    'profils' => array(
        // XAMPP / Linux / la plupart des installations locales : root sans mot de passe
        array('host' => '127.0.0.1', 'port' => 3306, 'user' => 'root', 'mdp' => ''),
        array('host' => 'localhost', 'port' => 3306, 'user' => 'root', 'mdp' => ''),

        // MAMP (Mac) : root / root, souvent sur le port 8889
        array('host' => '127.0.0.1', 'port' => 8889, 'user' => 'root', 'mdp' => 'root'),
        array('host' => '127.0.0.1', 'port' => 3306, 'user' => 'root', 'mdp' => 'root'),

        // Serveur de production : ajouter un profil ici en local uniquement (ne pas versionner).
    ),
);
