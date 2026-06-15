# Documentation juridique et sécurité — Toto École

Ce document décrit les mesures de **sécurité** de l'application, le **traitement des
données personnelles** et la **conformité RGPD / CNIL**.

---

## 1. Sécurité du programme

### 1.1 Authentification

- L'accès à l'application nécessite une **connexion** (e-mail + mot de passe).
- Tant qu'un utilisateur n'est pas authentifié, seule la page de connexion est servie ;
  toutes les pages de gestion sont conditionnées à l'existence d'une **session** valide.
- La session est ouverte côté serveur (`session_start()`) et détruite à la déconnexion
  (`session_destroy()`).

### 1.2 Mots de passe

- Les mots de passe ne sont **jamais stockés en clair**.
- Ils sont **hachés en SHA-256** avant enregistrement (fonction `hasherMdp`).
- À la connexion, le mot de passe saisi est haché puis comparé au hachage stocké : le mot
  de passe en clair ne transite donc pas en base.
- Une compatibilité avec l'ancien format (SHA-1) est conservée le temps de la migration
  des comptes historiques.

> **Piste d'amélioration** documentée : migrer vers `password_hash()` / `password_verify()`
> (bcrypt/argon2) avec sel automatique, plus robuste que SHA-256 pour des mots de passe.

### 1.3 Protection contre les injections SQL

- **Toutes** les requêtes utilisent **PDO avec des requêtes préparées** et des paramètres
  liés (`:param`). Les valeurs saisies par l'utilisateur ne sont jamais concaténées
  directement dans le SQL.

  ```php
  $requete = "SELECT * FROM candidat WHERE idcandidat = :idcandidat";
  $exec = $this->unPdo->prepare($requete);
  $exec->execute([':idcandidat' => $idCandidat]);
  ```

### 1.4 Protection contre les failles XSS

- Les données affichées dans les vues sont échappées avec **`htmlspecialchars()`** avant
  d'être insérées dans le HTML, ce qui neutralise les balises/scripts injectés.

### 1.5 Contrôle d'accès (autorisations)

- Une fonction centrale **`peutGererContenu()`** détermine si l'utilisateur connecté a le
  droit de créer/modifier/supprimer (réservé aux rôles ADMIN et RESPONSABLE).
- Les menus et les boutons d'action sont masqués selon le rôle, et les contrôleurs
  vérifient à nouveau le droit avant toute écriture (défense en profondeur).

### 1.6 Intégrité des données (règles métier)

- Des **déclencheurs SQL** (triggers) empêchent, au niveau de la base elle-même, les
  incohérences de planning (chevauchements, cours après examen passé). Même une écriture
  hors application resterait conforme aux règles.
- Des **clés étrangères** garantissent la cohérence des liens entre tables.

### 1.7 Configuration de connexion et dépôt du code

- Les identifiants de connexion à la base sont regroupés dans **`config.php`** (et non plus
  codés en dur dans le modèle).
- Ce fichier peut contenir un profil pointant vers un serveur réel (ex. serveur de l'école)
  avec un mot de passe. **Avant tout dépôt sur un GitHub public**, il faut retirer ce profil
  (ou l'externaliser), pour ne pas exposer d'identifiants.

### 1.8 Limites connues / recommandations

| Risque | Recommandation |
|--------|----------------|
| Transport en clair (HTTP) | Déployer derrière **HTTPS/TLS** en production. |
| Hachage SHA-256 sans sel | Migrer vers `password_hash()` (bcrypt/argon2). |
| Identifiants de base par défaut | Créer un compte MySQL dédié à privilèges limités, mot de passe fort. |
| Identifiants présents dans `config.php` | Retirer le profil contenant un mot de passe réel avant publication (GitHub public, Drive partagé). |
| Absence de limitation des tentatives | Ajouter un verrouillage / délai après échecs répétés. |
| Journalisation | Mettre en place des journaux d'accès et d'erreurs en production. |

---

## 2. Traitement des données personnelles

### 2.1 Données collectées

| Personne | Données traitées |
|----------|------------------|
| Candidat | nom, prénom, âge, e-mail, téléphone, mot de passe (haché) |
| Moniteur | nom, prénom, e-mail, téléphone, mot de passe (haché) |
| Responsable | nom, prénom, e-mail, téléphone, mot de passe (haché) |
| Activité | plannings (cours) et examens rattachés aux personnes |

> Aucune donnée dite **sensible** au sens du RGPD (santé, opinions, etc.) n'est collectée.

### 2.2 Finalité

Les données sont collectées et traitées dans le seul but de **gérer l'activité de
l'auto-école** : suivi pédagogique des élèves, organisation des cours et des examens,
gestion des moniteurs et des ressources.

### 2.3 Base légale

Le traitement repose sur l'**exécution du contrat** entre l'auto-école et l'élève
(formation à la conduite) et sur l'**intérêt légitime** de l'établissement pour la
gestion interne.

### 2.4 Durée de conservation

Les données sont conservées le temps de la **relation contractuelle**, puis archivées ou
supprimées selon les obligations légales applicables (durée à fixer par l'auto-école dans
sa politique de conservation).

### 2.5 Destinataires

Les données sont accessibles **uniquement au personnel habilité** de l'auto-école
(responsable, moniteurs pour la partie pédagogique). Elles ne sont ni cédées ni vendues à
des tiers.

---

## 3. Conformité RGPD

Le **RGPD** (Règlement Général sur la Protection des Données, applicable depuis mai 2018)
impose plusieurs obligations, prises en compte comme suit :

| Principe RGPD | Mise en œuvre dans le projet |
|---------------|------------------------------|
| **Licéité, finalité** | Données utilisées uniquement pour la gestion de l'auto-école. |
| **Minimisation** | Seules les données utiles sont collectées (pas de surplus). |
| **Exactitude** | Le responsable peut corriger une fiche à tout moment (mise à jour). |
| **Sécurité (art. 32)** | Mots de passe hachés, requêtes préparées, contrôle d'accès, HTTPS recommandé. |
| **Conservation limitée** | Possibilité de supprimer une personne (droit à l'effacement). |
| **Droits des personnes** | Accès, rectification, effacement assurés via les fonctions CRUD. |

### 3.1 Droits des personnes concernées

Toute personne enregistrée peut exercer :
- un **droit d'accès** (consulter ses données),
- un **droit de rectification** (corriger),
- un **droit à l'effacement** (suppression),
- un **droit d'opposition / limitation**.

Dans l'application, ces droits sont matériellement assurés par les opérations de
consultation, modification et suppression des fiches par le responsable.

### 3.2 Registre des traitements

L'auto-école doit tenir un **registre des activités de traitement** (obligation RGPD pour
le responsable de traitement) décrivant ce traitement « Gestion des élèves et de la
formation ».

---

## 4. Rôle de la CNIL

La **CNIL** (Commission Nationale de l'Informatique et des Libertés) est l'autorité
française chargée de veiller à l'application du RGPD.

- L'auto-école, en tant que **responsable de traitement**, doit respecter les
  recommandations de la CNIL (sécurité, information des personnes, conservation).
- Les personnes concernées peuvent **saisir la CNIL** en cas de manquement.
- Selon la taille et la nature des traitements, la désignation d'un **DPO** (Délégué à la
  Protection des Données) peut être pertinente.
- En cas de **violation de données** (fuite, accès non autorisé), une notification à la
  CNIL sous **72 heures** est obligatoire si elle présente un risque pour les personnes.

### 4.1 Mentions d'information

Les personnes doivent être informées, lors de la collecte, de :
l'identité du responsable, la finalité, la base légale, la durée de conservation, leurs
droits et la possibilité de saisir la CNIL. Une **mention d'information** (charte de
confidentialité) doit être communiquée aux élèves et au personnel.
