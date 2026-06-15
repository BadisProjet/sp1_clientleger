# Documentation prestataire — Guide de maintenance — Toto École

Document destiné au prestataire chargé de l'**exploitation** et de la **maintenance** de
l'application.

---

## 1. Présentation de l'environnement

| Élément | Valeur |
|---------|--------|
| Type d'application | Client léger web (PHP / MySQL, architecture MVC) |
| Serveur web | Apache (PHP 8.x, module PDO MySQL) |
| Base de données | MySQL / MariaDB (testé sous MariaDB 10.4) |
| Front-end | HTML5, CSS3, Bootstrap 5, JavaScript |
| Point d'entrée | `index.php` |
| Fichier de connexion | `config.php` (profils de connexion) |
| Base de données par défaut | `totoecole` |

### Arborescence

```text
toto_ecole/
├── index.php          # Routeur / contrôleur frontal
├── config.php         # Profils de connexion à la base (auto-adaptatif)
├── controleur/        # Contrôleurs (logique applicative)
├── modele/            # Accès base de données (PDO)
├── vue/               # Templates d'affichage
├── css/ js/ images/   # Ressources statiques (js : modale d'aperçu)
├── sql/totoecole.sql  # Script d'installation complet
└── docu/              # Documentation du projet (md + pdf)
```

---

## 2. Installation et déploiement

### 2.1 Mise en place

1. Déposer les fichiers dans le répertoire web.
2. Créer / importer la base : `mysql -u root -p < sql/totoecole.sql`.
3. Vérifier la connexion : dans la plupart des cas, **aucune configuration n'est
   nécessaire** (voir §3). Au besoin, ajuster `config.php`.
4. Vérifier l'accès via le navigateur et tester une connexion.

### 2.2 Déploiement sur un autre serveur

Le script `sql/totoecole.sql` est **autonome** : il (re)crée la base, les tables, les
données de démonstration, les mots de passe et les déclencheurs. Il suffit de l'importer
sur le serveur cible. La connexion étant auto-adaptative, le déploiement ne demande
généralement **aucune modification de code**.

---

## 3. Configuration de la connexion à la base

La connexion est centralisée dans **`config.php`** (à la racine du projet). Ce fichier
renvoie le nom de la base et une **liste de profils** que la classe `Modele` essaie dans
l'ordre, jusqu'à ce qu'une connexion aboutisse. Le premier profil qui répond est utilisé.

```php
return array(
    'bdd' => 'totoecole',
    'profils' => array(
        // XAMPP / la plupart des installations locales : root sans mot de passe
        array('host' => '127.0.0.1', 'port' => 3306, 'user' => 'root', 'mdp' => ''),
        array('host' => 'localhost', 'port' => 3306, 'user' => 'root', 'mdp' => ''),

        // MAMP (Mac) : root / root, souvent sur le port 8889
        array('host' => '127.0.0.1', 'port' => 8889, 'user' => 'root', 'mdp' => 'root'),

        // Serveur dédié (à ajouter en local, ne pas versionner de mot de passe réel)
        array('host' => 'mon-serveur.example', 'port' => 3306, 'user' => 'mon_user', 'mdp' => '********'),
    ),
);
```

**Pour adapter à un nouveau serveur :** ajouter (ou modifier) un profil avec l'hôte, le
port, l'utilisateur et le mot de passe corrects. Aucune autre modification n'est requise.

> **Sécurité :** si un profil contient le mot de passe d'un serveur réel, le retirer
> avant toute publication du code (GitHub public, partage Drive). Voir la documentation
> juridique et sécurité (§1.7).

---

## 4. Sauvegarde et restauration

### 4.1 Sauvegarde de la base (à planifier régulièrement)

```bash
mysqldump -u root -p totoecole > sauvegarde_totoecole_AAAA-MM-JJ.sql
```

### 4.2 Restauration

```bash
mysql -u root -p totoecole < sauvegarde_totoecole_AAAA-MM-JJ.sql
```

### 4.3 Transfert vers un serveur distant (SSH)

```bash
# 1. Sauvegarder en local
mysqldump -u root -p totoecole > totoecole.sql

# 2. Copier le fichier vers le serveur
scp totoecole.sql utilisateur@serveur:/chemin/

# 3. Sur le serveur, importer
mysql -u root -p totoecole < /chemin/totoecole.sql
```

> Recommandation : conserver plusieurs sauvegardes datées et tester régulièrement une
> restauration.

---

## 5. Opérations de maintenance courantes

### 5.1 Réinitialiser le mot de passe d'un utilisateur

Les mots de passe sont en **SHA-256**. Pour fixer un nouveau mot de passe :

```sql
-- Exemple : nouveau mot de passe "nouveauMdp"
UPDATE candidat
SET mdp = SHA2('nouveauMdp', 256)
WHERE email = 'exemple@totoecole.com';
```
(Adapter la table : `candidat`, `moniteur`, `responsable`, `user`.)

Plus simple : le responsable modifie la fiche depuis l'application (le hachage est
automatique).

### 5.2 Vérifier les déclencheurs (règles métier)

```sql
SELECT trigger_name FROM information_schema.triggers
WHERE trigger_schema = 'totoecole';
```
Doivent être présents : `tr_plannings_before_insert`, `tr_plannings_before_update`,
`tr_passage_examen_before_insert`, `tr_passage_examen_before_update`.

### 5.3 Purge / archivage

Supprimer les données obsolètes selon la politique de conservation (voir documentation
juridique). Toujours **sauvegarder avant** toute suppression massive.

---

## 6. Supervision et journalisation

| À surveiller | Où / comment |
|--------------|--------------|
| Erreurs PHP | Journal d'erreurs d'Apache/PHP (`error.log`). |
| Disponibilité MySQL | Service MySQL démarré ; message « Erreur critique de connexion à la BDD » côté application. |
| Espace disque | Croissance de la base et des sauvegardes. |
| Accès | Mettre en place des logs d'accès Apache. |

> En développement, l'affichage des erreurs peut être activé ; **en production**, il faut
> masquer les erreurs à l'utilisateur et les écrire dans un journal.

---

## 7. Procédure de mise à jour du code

1. **Sauvegarder** la base et l'ancienne version des fichiers.
2. Déployer les nouveaux fichiers.
3. Appliquer les éventuels scripts SQL de migration.
4. Vérifier la connexion et un parcours fonctionnel (connexion + une opération CRUD).
5. En cas de problème, **revenir** à la sauvegarde précédente (rollback).

---

## 8. Contacts et niveaux d'intervention

| Niveau | Type d'intervention | Acteur |
|--------|---------------------|--------|
| N1 | Assistance utilisateur, réinitialisation de compte | Responsable auto-école |
| N2 | Exploitation (sauvegarde, restauration, config serveur) | Prestataire / administrateur |
| N3 | Correction de code, évolutions | Développeur |

Toute intervention doit être **tracée** dans la fiche de suivi d'incidents (voir document
dédié).
