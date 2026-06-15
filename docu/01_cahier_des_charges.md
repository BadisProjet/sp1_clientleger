# Cahier des charges — Toto École

**Projet :** Application web de gestion d'auto-école
**Type :** Client léger (application web hébergée)
**Contexte :** Projet E6 — BTS SIO (option SLAM)
**Version du document :** 1.1

---

## 1. Présentation du projet

### 1.1 Contexte

L'auto-école « Toto École » gère son activité (élèves, moniteurs, véhicules, leçons,
plannings et examens) à l'aide d'outils dispersés (papier, tableurs). Cette organisation
provoque des erreurs de planification (deux cours sur le même créneau pour un moniteur,
cours programmés après un examen déjà passé) et une perte de temps.

Le projet consiste à fournir une application web centralisée, accessible depuis un
navigateur, permettant de piloter l'ensemble de l'activité administrative et pédagogique.

### 1.2 Objectifs

- Centraliser les données de l'auto-école dans une base unique.
- Donner à chaque profil (responsable, moniteur, candidat) un accès adapté à son rôle.
- Empêcher automatiquement les conflits de planning (règles métier).
- Sécuriser l'accès (authentification, mots de passe hachés, contrôle des droits).
- Offrir une interface simple, claire et utilisable sans formation lourde.

### 1.3 Périmètre

L'application couvre la **gestion interne** de l'auto-école. Ce n'est pas un site vitrine
public : il n'y a pas d'inscription en ligne par les internautes, ni de paiement.

---

## 2. Acteurs et rôles

| Acteur | Description | Droits principaux |
|--------|-------------|-------------------|
| **Administrateur** | Compte technique / gérant | Droits de gestion (équivalent responsable au niveau des écritures) |
| **Responsable** | Gérant / secrétariat | Gestion complète : candidats, moniteurs, responsables, véhicules, leçons, plannings, examens |
| **Moniteur** | Enseignant de la conduite | Consultation des candidats et des plannings |
| **Candidat** | Élève de l'auto-école | Consultation de ses propres cours et examens à venir |

---

## 3. Besoins fonctionnels

### 3.1 Authentification et sécurité
- **F1** : connexion par e-mail + mot de passe.
- **F2** : mots de passe stockés hachés (SHA-256).
- **F3** : déconnexion.
- **F4** : affichage des menus et actions selon le rôle de l'utilisateur connecté.

### 3.2 Gestion des candidats
- **F5** : lister, rechercher (filtre), ajouter, modifier, supprimer un candidat.
- **F6** : consulter l'aperçu d'un candidat (cours et examens à venir) via une fenêtre modale.

### 3.3 Gestion des moniteurs et responsables
- **F7** : CRUD (créer, lire, modifier, supprimer) des moniteurs.
- **F8** : CRUD des responsables.
- **F9** : aperçu des cours et examens d'un moniteur.

### 3.4 Gestion des ressources
- **F10** : CRUD des véhicules.
- **F11** : CRUD des leçons (types de séances).

### 3.5 Gestion des plannings
- **F12** : CRUD des plannings (cours) reliant un candidat, un moniteur, une leçon, un créneau horaire.
- **F13** : états d'un cours (en attente, validé, annulé).

### 3.6 Gestion des examens
- **F14** : CRUD des examens, reliant un candidat, un moniteur, un véhicule et un type de permis.

### 3.7 Espace candidat
- **F15** : un candidat consulte ses prochains rendez-vous (cours + examens).

### 3.8 Règles métier (contraintes automatiques)
- **R1** : un cours ne peut pas chevaucher l'examen d'un élève.
- **R2** : aucun cours ne peut être programmé pour un élève **après** un examen déjà passé.
- **R3** : un moniteur ne peut pas avoir deux activités (cours ou examens) sur un même créneau.
- **R4** : la date de fin d'un cours doit être postérieure à la date de début.
- **R5** : un examen doit obligatoirement être rattaché à un moniteur.

Ces règles sont appliquées **deux fois** : côté application (PHP, pour le message
utilisateur) et côté base de données (déclencheurs SQL, pour l'intégrité).

---

## 4. Besoins non fonctionnels

| Code | Exigence |
|------|----------|
| **NF1 — Sécurité** | Requêtes préparées (anti-injection SQL), échappement HTML (anti-XSS), contrôle d'accès par rôle. |
| **NF2 — Portabilité** | Fonctionne sur tout serveur PHP/MySQL (XAMPP, WAMP, MAMP, hébergement). La connexion est **auto-adaptative** : le fichier `config.php` teste plusieurs profils de connexion jusqu'à ce qu'un fonctionne, sans modifier le code. |
| **NF3 — Ergonomie** | Interface responsive, charte graphique cohérente, navigation claire. |
| **NF4 — Maintenabilité** | Architecture MVC, code commenté, base documentée. |
| **NF5 — Compatibilité** | Navigateurs modernes (Chrome, Firefox, Edge, Safari). |
| **NF6 — Déploiement** | Installation « plug & play » : un unique script SQL (`sql/totoecole.sql`) et un dossier à déposer dans le répertoire web. |

---

## 5. Contraintes techniques

- **Langage serveur :** PHP 8.x
- **Base de données :** MySQL / MariaDB
- **Architecture :** MVC (Modèle – Vue – Contrôleur)
- **Accès base :** PDO (PHP Data Objects)
- **Front-end :** HTML5, CSS3, Bootstrap 5, JavaScript (sans framework)
- **Serveur web :** Apache (environnement XAMPP en développement)

---

## 6. Livrables

1. Le code source de l'application (client léger).
2. Le fichier de configuration de connexion (`config.php`).
3. Le script d'installation de la base (`sql/totoecole.sql`).
4. La documentation (utilisateur, technique, juridique/sécurité, prestataire).
5. Les fiches de suivi d'incidents.

---

## 7. Critères d'acceptation

- Les quatre profils peuvent se connecter et n'accèdent qu'à leurs fonctions.
- Les opérations CRUD fonctionnent sur toutes les entités.
- Les règles métier R1 à R5 sont effectivement bloquantes.
- Aucune erreur de syntaxe ni d'exécution sur un parcours nominal.
- L'application s'installe sur une machine vierge à partir des livrables fournis,
  sans modification du code (connexion auto-adaptative via `config.php`).
