# Fiche de suivi d'incidents — Toto École

Ce document recense les incidents rencontrés en exploitation, leur diagnostic et leur
résolution. Il sert d'historique et d'aide au dépannage.

---

## Modèle de fiche

| Champ | Description |
|-------|-------------|
| N° incident | Identifiant unique (INC-AAAA-NNN) |
| Date / heure | Date de signalement |
| Déclarant | Personne ayant signalé l'incident |
| Module concerné | Partie de l'application |
| Criticité | Faible / Moyenne / Élevée / Bloquante |
| Description | Symptôme constaté |
| Diagnostic | Cause identifiée |
| Résolution | Actions correctives appliquées |
| Statut | Ouvert / En cours / Résolu / Clôturé |
| Durée d'indisponibilité | Temps d'interruption |
| Actions préventives | Mesures pour éviter la récidive |

---

## Incident n° INC-2026-001

| Champ | Valeur |
|-------|--------|
| **N° incident** | INC-2026-001 |
| **Date / heure** | 14/06/2026 — 09h15 |
| **Déclarant** | Responsable de l'auto-école |
| **Module concerné** | Connexion à la base de données (global) |
| **Criticité** | Bloquante |
| **Statut** | Clôturé |
| **Durée d'indisponibilité** | ~40 minutes |

**Description**
Au lancement de l'application, plus aucune page ne s'affiche. Le message
« Erreur critique de connexion à la BDD » apparaît à la place de la page de connexion.
L'incident est survenu après le déplacement de l'application vers un nouveau poste/serveur.

**Diagnostic**
Les paramètres de connexion étaient à l'époque **codés en dur** dans
`modele/modele.class.php` (hôte, utilisateur, mot de passe) et ne correspondaient plus au
nouveau serveur MySQL. La classe `Modele` échouait à instancier l'objet PDO et déclenchait
le `die()` du bloc `catch`.
Causes possibles vérifiées :
- service MySQL non démarré ;
- adresse du serveur erronée ;
- identifiants MySQL invalides sur la nouvelle machine.

**Résolution**
1. Vérification que le service MySQL était bien démarré.
2. **Refonte de la connexion** : les identifiants ont été sortis du code vers un fichier
   **`config.php`** contenant une liste de profils, désormais essayés automatiquement par
   la classe `Modele` (le premier profil qui répond est retenu).
3. Test de connexion à l'application : retour à la normale.

**Actions préventives**
- Connexion **auto-adaptative** via `config.php` : plus besoin de modifier le code à
  chaque changement de serveur (prévention mise en œuvre).
- Étape de **vérification de la connexion BDD** ajoutée à la procédure de déploiement.
- En production, **journaliser** l'erreur plutôt que de l'afficher à l'utilisateur.

---

## Incident n° INC-2026-002

| Champ | Valeur |
|-------|--------|
| **N° incident** | INC-2026-002 |
| **Date / heure** | 14/06/2026 — 14h30 |
| **Déclarant** | Un candidat (élève) |
| **Module concerné** | Authentification / Plannings |
| **Criticité** | Moyenne |
| **Statut** | Résolu |
| **Durée d'indisponibilité** | Aucune (incident fonctionnel ponctuel) |

**Description**
Le responsable signale deux symptômes liés :
1. Un ancien candidat n'arrive plus à se connecter avec son mot de passe habituel, alors
   que ses identifiants sont corrects.
2. Lors de la création d'un cours pour ce candidat, l'application refuse l'enregistrement
   avec le message « Impossible : cet élève a un examen à ce créneau ou a déjà passé son
   examen (aucun cours après). ».

**Diagnostic**
1. **Connexion** : le compte du candidat datait d'avant la migration des mots de passe en
   SHA-256 ; son mot de passe était encore stocké dans l'ancien format. La compatibilité
   SHA-1 fonctionne, mais le hachage en base était incohérent (saisie initiale différente).
2. **Refus de cours** : comportement **normal** et attendu. La règle métier R2 interdit de
   programmer un cours après un examen déjà passé par l'élève. Le candidat avait un
   `passage_examen` à une date antérieure à aujourd'hui ; ce n'est donc pas un bug mais une
   règle de gestion.

**Résolution**
1. Réinitialisation du mot de passe du candidat depuis sa fiche (le hachage SHA-256 est
   alors régénéré automatiquement) — connexion rétablie. Alternative SQL :
   ```sql
   UPDATE candidat SET mdp = SHA2('nouveauMdp', 256) WHERE email = 'eleve@totoecole.com';
   ```
2. Explication de la règle métier au responsable : pour reprogrammer un cours, l'examen
   concerné doit être à venir (ou la situation de l'élève corrigée). Aucune modification de
   code nécessaire.

**Actions préventives**
- Lancer une **campagne de migration** des mots de passe restants vers SHA-256.
- Documenter les **règles métier** dans la documentation utilisateur (déjà fait) pour
  éviter de confondre une règle volontaire avec un bug.
- Étudier la mise en place d'une **réinitialisation de mot de passe** en libre-service.

---

## Incident n° INC-2026-003

| Champ | Valeur |
|-------|--------|
| **N° incident** | INC-2026-003 |
| **Date / heure** | 15/06/2026 — 17h45 |
| **Déclarant** | Développeur (mise en place d'un environnement local) |
| **Module concerné** | Connexion à la base de données (global) |
| **Criticité** | Bloquante (poste de développement) |
| **Statut** | Clôturé |
| **Durée d'indisponibilité** | ~15 minutes |

**Description**
Lors de la récupération du site (hébergé sur le serveur de l'école) pour le faire tourner
en **localhost** sous XAMPP (macOS), l'application affiche :
« Erreur critique de connexion à la BDD : SQLSTATE[HY000] [1698] Access denied for user
'user_site'@'…' ». Le site fonctionnait pourtant correctement sur le serveur de l'école.

**Diagnostic**
La connexion tentait d'utiliser le compte du serveur de l'école (`user_site`), inexistant
sur l'installation MySQL locale. Sous XAMPP, MySQL utilise par défaut le compte **`root`
sans mot de passe** sur `localhost` : les identifiants de l'école ne sont donc pas valides
en local.

**Résolution**
1. Mise en place du fichier **`config.php`** listant plusieurs profils de connexion
   (XAMPP `root`, MAMP, serveur de l'école), essayés automatiquement par la classe
   `Modele`.
2. Import de la base via phpMyAdmin (`sql/totoecole.sql`).
3. Sur le poste local, le profil XAMPP (`127.0.0.1`, `root`, sans mot de passe) est retenu
   automatiquement : l'application se connecte sans aucune modification de code.

**Actions préventives**
- Portabilité « un clic » documentée (documentation utilisateur §2) : déposer le dossier,
  importer le SQL, ouvrir le navigateur.
- **Retirer le profil contenant le mot de passe du serveur de l'école avant toute
  publication** du code (GitHub public / partage Drive) — voir documentation juridique §1.7.

---

## Journal de synthèse

| N° | Date | Module | Criticité | Statut |
|----|------|--------|-----------|--------|
| INC-2026-001 | 14/06/2026 | Connexion BDD | Bloquante | Clôturé |
| INC-2026-002 | 14/06/2026 | Authentification / Plannings | Moyenne | Résolu |
| INC-2026-003 | 15/06/2026 | Connexion BDD (localhost) | Bloquante | Clôturé |
