# Documentation technique — Toto École

Document destiné aux développeurs. Il décrit l'architecture, le modèle de données, le
fonctionnement interne et les choix techniques.

---

## 1. Pile technique

| Couche | Technologie |
|--------|-------------|
| Serveur | PHP 8.x |
| Base de données | MySQL / MariaDB (testé MariaDB 10.4) |
| Accès données | PDO (requêtes préparées) |
| Serveur web | Apache (XAMPP en dev) |
| Présentation | HTML5, CSS3, Bootstrap 5 |
| Interactivité | JavaScript natif (fetch / AJAX), pas de framework |

---

## 2. Architecture MVC

L'application suit le patron **Modèle – Vue – Contrôleur**.

```
Navigateur
    │  (HTTP : index.php?page=N)
    ▼
index.php  ──────────────► Contrôleur frontal / routeur
    │                         - démarre la session
    │                         - gère la connexion / déconnexion
    │                         - aiguille vers le bon contrôleur de page
    ▼
controleur/                 Logique applicative
    ├── controleur.class.php   (façade vers le modèle)
    └── gestion_*.php          (un fichier par module)
    │
    ▼
modele/modele.class.php     Accès base (PDO, requêtes, règles métier)
    │   (lit config.php pour la connexion)
    ▼
Base de données « totoecole »
    │
    ▼
vue/*.php                   Génération du HTML affiché
```

### 2.1 Rôle de chaque couche

- **`index.php`** : point d'entrée unique. Il initialise la session, traite le formulaire
  de connexion, gère la déconnexion, expose l'endpoint AJAX, puis inclut la vue/contrôleur
  correspondant au paramètre `page`.
- **`config.php`** : renvoie le nom de la base et la liste des profils de connexion testés
  par le modèle (connexion auto-adaptative, voir §9).
- **`controleur/controleur.class.php`** : classe `Controleur`, façade qui relaie les appels
  vers le `Modele` et porte quelques agrégations (ex. `getApercuPersonne`).
- **`controleur/gestion_*.php`** : contrôleurs de page (un par module) ; lisent les
  paramètres (`$_GET`, `$_POST`), appellent le contrôleur et incluent les vues.
- **`modele/modele.class.php`** : classe `Modele`, unique point de contact avec la base via
  PDO. Contient aussi la **validation des règles métier** et le **hachage des mots de passe**.
- **`vue/*.php`** : templates qui produisent le HTML (listes, formulaires, modale).

---

## 3. Routage

Le paramètre `page` de l'URL (`index.php?page=N`) sélectionne le module.

| `page` | Contrôleur inclus | Module |
|--------|-------------------|--------|
| 1 (défaut) | `home.php` | Tableau de bord |
| 2 | `gestion_candidats.php` | Candidats |
| 3 | `gestion_moniteurs.php` | Moniteurs |
| 4 | `gestion_responsables.php` | Responsables |
| 5 | `gestion_vehicules.php` | Véhicules |
| 6 | `gestion_lecons.php` | Leçons |
| 7 | `gestion_plannings.php` | Plannings |
| 8 | `gestion_examens.php` | Examens |
| 9 | — | Déconnexion (`session_destroy`) |
| 10 | `mes_rendez_vous.php` | Espace candidat |
| `ajax=apercu` | `ajax_apercu.php` | Endpoint JSON (modale) |

Les actions CRUD passent par des paramètres complémentaires :
`?page=2&action=edit&idcandidat=5`, `?page=2&action=sup&idcandidat=5`,
`?page=2&vue=ajout`, et les soumissions `POST` (`Valider`, `Modifier`, `Filtrer`).

---

## 4. Modèle de données

Base : **`totoecole`** (utf8mb4).

### 4.1 Tables principales

**`candidat`**
| Champ | Type | Note |
|-------|------|------|
| idcandidat | int, PK, auto | |
| nom, prenom | varchar(32) | |
| age | int | |
| email | varchar(32) | |
| mdp | varchar(64) | SHA-256 |
| type_user | enum('CANDIDAT') | |
| numero_telephone | varchar(32) | |

**`moniteur`** : idmoniteur (PK), nom, prenom, email, mdp, type_user('MONITEUR'),
numero_telephone, **idresponsable** (FK → responsable).

**`responsable`** : idresponsable (PK), nom, prenom, email, mdp, type_user('responsable'),
numero_telephone.

**`user`** : iduser (PK), nom, prenom, email, mdp, **role**
enum('admin','user','responsable','MONITEUR','CANDIDAT'). Table d'authentification
centralisée.

**`vehicule`** : idvehicule (PK), marque, modele, immatriculation.

**`lecon`** : idlecon (PK), type_de_lecon, description, titre.

**`examen`** : idexamen (PK), date_et_heure_examen, vehicule, type_de_permis.

**`passage_examen`** : idpassage_examen (PK), **idexamen** (FK → examen),
**idcandidat** (FK → candidat), **idmoniteur**, date_et_heure_examen (datetime).
Table de liaison qui rattache un examen à un candidat et à un moniteur.

**`plannings`** : idplanning (PK), **idlecon** (FK → lecon), **idcandidat** (FK → candidat),
**idmoniteur** (FK → moniteur), dateheuredebut, dateheuref, etat
enum('annule','valide','en attente').

> Tables annexes présentes dans le schéma : `formule`, `km_effectuer`, `mois` (héritage du
> schéma initial, non exploitées par les écrans actuels).

### 4.2 Relations

```
responsable 1 ──── n moniteur
moniteur    1 ──── n plannings
candidat    1 ──── n plannings ──── n 1 lecon
candidat    1 ──── n passage_examen ──── n 1 examen
moniteur    1 ──── n passage_examen
```

---

## 5. Authentification

Méthode `Modele::verifConnexion($email, $mdp)` :

1. Calcule le hachage **SHA-256** du mot de passe saisi (+ fallback **SHA-1** pour les
   comptes non migrés).
2. Recherche d'abord dans la table **`user`** (jointures vers `responsable`, `moniteur`,
   `candidat` par e-mail pour récupérer l'identifiant métier).
3. À défaut, recherche dans `responsable`, puis `moniteur`, puis `candidat`.
4. Retourne le tuple utilisateur (avec `type_user`) ou `false`.

Dans `index.php`, à la connexion réussie, on stocke en session : `nom`, `prenom`, `email`,
`type_user`/`role` (normalisés en majuscules) et `iduser` (identifiant métier selon le
profil).

Contrôle d'accès : `peutGererContenu()` renvoie `true` pour les rôles **ADMIN** et
**RESPONSABLE** ; l'administrateur dispose donc des droits d'écriture au niveau des
contrôleurs.

---

## 6. Règles métier (double validation)

Les règles sont implémentées **deux fois** :

### 6.1 Côté PHP (modèle)

- `validerPlanning()` et `validerExamen()` renvoient un **message d'erreur** (string) ou
  `null`. Les méthodes `insertPlanning/updatePlanning/insertExamen/updateExamen` appellent
  ces validateurs et **interrompent** l'écriture en cas d'erreur.
- Helpers : `normaliserDateTime()` (gère le format `datetime-local`),
  `finEffectiveCreneau()` (durée par défaut d'un créneau = 1 h),
  `verifierCoursContreExamensCandidat()`, `verifierDisponibiliteMoniteur()`.
- Le contrôleur de page récupère le message et l'affiche ; le formulaire est ré-affiché
  avec les valeurs saisies.

### 6.2 Côté base (déclencheurs SQL)

Quatre triggers `BEFORE INSERT/UPDATE` sur `plannings` et `passage_examen` utilisent
`SIGNAL SQLSTATE '45000'` pour rejeter une écriture non conforme :

- cours qui chevauche un examen de l'élève, ou cours après examen passé ;
- moniteur déjà occupé (cours ou examen) sur le créneau ;
- date de fin antérieure à la date de début.

Cette double barrière garantit l'intégrité même en cas d'accès direct à la base.

---

## 7. Fonctionnalité « aperçu » (AJAX)

Permet d'afficher, dans une **modale**, les cours/examens à venir d'un candidat ou d'un
moniteur sans recharger la page.

```
Clic sur une ligne (vue_select_*.php, data-apercu-type / data-apercu-id)
        │
        ▼
js/apercu-modal.js  ──fetch──►  index.php?ajax=apercu&type=...&id=...
        │                              │
        │                              ▼
        │                       controleur/ajax_apercu.php
        │                              │  getApercuPersonne()
        │                              ▼
        │                       réponse JSON { personne, cours, examens }
        ▼
Rendu HTML dans la modale (vue_modal_apercu.php)
```

- L'endpoint vérifie la **session** (`401` si non connecté) et renvoie `404` si la personne
  est introuvable.
- Données récupérées via `selectPlanningsByCandidat / selectExamensByCandidat`
  (et équivalents moniteur).

---

## 8. Sécurité (synthèse technique)

| Mesure | Implémentation |
|--------|----------------|
| Injection SQL | PDO + requêtes préparées partout |
| XSS | `htmlspecialchars()` sur les sorties |
| Mots de passe | SHA-256 (`hash('sha256', …)`), compat SHA-1 |
| Sessions | `session_start()` / `session_destroy()` |
| Autorisations | `peutGererContenu()` + masquage des actions par rôle |
| Intégrité | clés étrangères + triggers de règles métier |

---

## 9. Configuration de la connexion

La connexion à la base est **auto-adaptative**, centralisée dans **`config.php`** (racine
du projet). Le fichier renvoie :

- `bdd` : le nom de la base (`totoecole`) ;
- `profils` : une liste de profils `{ host, port, user, mdp }`.

Au démarrage, le constructeur de `Modele` parcourt les profils dans l'ordre et tente une
connexion PDO ; **le premier profil qui répond est retenu**. Si aucun ne fonctionne, un
message clair invite à démarrer MySQL et à importer la base.

```php
// modele/modele.class.php — extrait
$config = require(__DIR__ . '/../config.php');
foreach ($config['profils'] as $profil) {
    try {
        $this->unPdo = new PDO("mysql:host={$profil['host']};port={$profil['port']};"
            . "dbname={$config['bdd']};charset=utf8mb4", $profil['user'], $profil['mdp']);
        return; // connexion réussie
    } catch (PDOException $e) { /* on essaie le profil suivant */ }
}
```

Cette approche rend l'application **portable** d'un poste à l'autre (XAMPP, MAMP, WAMP,
serveur dédié) sans modifier le code : il suffit, le cas échéant, d'ajouter un profil.

---

## 10. Conventions de code

- Nommage en français (cohérent avec l'existant) : `unControleur`, `unModele`, `selectAll*`,
  `insert*`, `update*`, `delete*`, `selectWhere*`.
- Une méthode du contrôleur = une méthode du modèle (façade simple), sauf agrégations.
- Vues sans logique métier : uniquement de l'affichage et de l'échappement.

---

## 11. Pistes d'évolution

- Migration des mots de passe vers `password_hash()` (bcrypt/argon2).
- Déploiement HTTPS et durcissement (limitation des tentatives de connexion).
- Pagination des listes volumineuses.
- Journalisation applicative (audit des actions sensibles).
- Réinitialisation de mot de passe en libre-service (avec e-mail).
