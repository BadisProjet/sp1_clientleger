# Documentation utilisateur — Toto École

Guide pour **comprendre, installer et utiliser** l'application de gestion d'auto-école.

---

## 1. Comprendre l'application

### 1.1 À quoi sert-elle ?

Toto École est une application web qui permet à une auto-école de gérer en un seul endroit :

- ses **candidats** (élèves),
- ses **moniteurs** et **responsables**,
- ses **véhicules** et ses **leçons**,
- ses **plannings** de cours,
- ses **examens**.

Chaque utilisateur se connecte avec un compte et ne voit que ce qui le concerne.

### 1.2 Les profils

| Profil | Ce qu'il peut faire |
|--------|---------------------|
| **Responsable / Admin** | Tout gérer : ajouter, modifier, supprimer dans toutes les rubriques. |
| **Moniteur** | Consulter les candidats et les plannings. |
| **Candidat** | Voir ses prochains cours et examens. |

---

## 2. Installer l'application

### 2.1 Prérequis

- Un serveur web avec **PHP 8.x** (extension PDO MySQL activée).
- **MySQL** ou **MariaDB**.
- Un serveur **Apache** (le plus simple : installer **XAMPP**).

### 2.2 Étapes

1. **Copier** le dossier `toto_ecole` dans le répertoire web du serveur
   (par exemple `htdocs/` pour XAMPP, ou `www/` pour WAMP).
2. **Démarrer** Apache et MySQL (depuis le panneau de contrôle XAMPP).
3. **Importer la base de données** : la totalité du schéma, des données de
   démonstration et des règles métier tient dans un seul fichier.

   En ligne de commande :
   ```bash
   mysql -u root -p < sql/totoecole.sql
   ```
   Ou via **phpMyAdmin** : onglet *Importer* → choisir `sql/totoecole.sql` → *Exécuter*.

4. **La connexion à la base est automatique.** Le fichier `config.php`, à la racine du
   projet, contient une liste de profils de connexion (XAMPP, MAMP, serveur de l'école)
   que l'application essaie l'un après l'autre jusqu'à ce qu'un fonctionne.

   > En général, **rien à modifier** : sur une installation XAMPP standard
   > (`root` sans mot de passe), l'application se connecte toute seule.
   > Si votre serveur MySQL utilise d'autres identifiants, ajoutez simplement un
   > profil dans `config.php` :
   >
   > ```php
   > array('host' => '127.0.0.1', 'port' => 3306, 'user' => 'root', 'mdp' => ''),
   > ```

5. **Ouvrir** l'application dans un navigateur :
   ```
   http://localhost/toto_ecole
   ```

---

## 3. Se connecter

1. Ouvrir l'application : la page de connexion s'affiche.
2. Saisir son **e-mail** et son **mot de passe**.
3. Cliquer sur **Connexion**.

### Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Responsable | responsable@totoecole.com | resp123 |
| Candidat | eleve@totoecole.com | eleve123 |
| Moniteur | moniteur1@totoecole.com | moniteur123 |
| Admin | a@gmail.com | admin123 |

> En cas d'identifiants erronés, le message « Veuillez vérifier vos identifiants. »
> s'affiche.

---

## 4. Utiliser l'application

### 4.1 Le tableau de bord

Après connexion, le **tableau de bord** présente des cartes d'accès rapide vers les
rubriques autorisées pour votre profil. Le menu de navigation en haut permet
d'atteindre chaque module.

### 4.2 Gérer une rubrique (candidats, moniteurs, véhicules, leçons, examens…)

Le fonctionnement est identique pour toutes les rubriques (responsable/admin) :

- **Lister** : la liste s'affiche par défaut.
- **Rechercher** : saisir un mot-clé dans le champ *Filtrer par* puis *Filtrer*.
- **Ajouter** : menu de la rubrique → *Ajouter*, remplir le formulaire, *Valider*.
- **Modifier** : icône crayon sur la ligne, modifier, *Modifier*.
- **Supprimer** : icône corbeille sur la ligne.

### 4.3 Voir l'aperçu d'un candidat ou d'un moniteur

Dans la liste des candidats (ou des moniteurs) :

- **Cliquer sur une ligne** (ou sur le lien *Voir →*) ouvre une **fenêtre** affichant
  les **cours et examens à venir** de la personne.
- Fermer la fenêtre avec la croix, la touche **Échap**, ou en cliquant à l'extérieur.

### 4.4 Créer un cours (planning)

1. Menu **Plannings → Ajouter**.
2. Choisir le **candidat**, le **moniteur**, la **leçon**, la **date/heure de début**
   (et de fin), l'**état**.
3. *Valider*.

L'application **refuse** automatiquement l'enregistrement et affiche un message si :
- le moniteur a déjà une activité sur ce créneau,
- l'élève a un examen sur ce créneau ou a déjà passé son examen,
- la date de fin est antérieure à la date de début.

### 4.5 Créer un examen

1. Menu **Examens → Ajouter**.
2. Renseigner la **date/heure**, le **véhicule**, le **type de permis**, le **candidat**
   et le **moniteur** (obligatoire).
3. *Valider*.

### 4.6 Espace candidat — « Mes rendez-vous »

Un candidat connecté accède à **Mes rendez-vous** : la liste de ses cours et examens à venir.

### 4.7 Se déconnecter

Cliquer sur **Déconnexion** dans le menu. La session est fermée et l'on revient à la
page de connexion.

---

## 5. Aide / Questions fréquentes

**Je n'arrive pas à me connecter.**
Vérifier l'e-mail et le mot de passe (sensibles à la casse). S'assurer que MySQL est
démarré et que la base a bien été importée.

**Le message « Erreur critique de connexion à la BDD » apparaît.**
Aucun profil de `config.php` n'a pu se connecter. Vérifier que **MySQL est démarré** et que
la base **`totoecole`** a bien été importée (`sql/totoecole.sql`). Si votre serveur utilise
des identifiants particuliers, ajoutez le bon profil (hôte / port / utilisateur / mot de
passe) dans `config.php`.

**Je ne vois pas le menu « Ajouter ».**
Seuls les profils Responsable/Admin disposent des actions de gestion. Les moniteurs et
candidats ont un accès en consultation.

**Impossible d'enregistrer un cours / un examen.**
Un message rouge précise la raison (conflit de créneau, examen déjà passé, etc.). Modifier
le créneau ou la personne concernée.

**La fenêtre d'aperçu ne s'ouvre pas.**
Vérifier que JavaScript est activé dans le navigateur et recharger la page.

**J'ai oublié mon mot de passe.**
Il n'y a pas de réinitialisation en libre-service : contacter le responsable, qui peut
modifier le compte depuis la fiche de la personne.
