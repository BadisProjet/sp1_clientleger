# Toto École

Application web de gestion d'auto-école (PHP / MySQL, MVC).

## Contenu du dépôt

```text
toto_ecole/
├── index.php          # Point d'entrée
├── config.php         # Profils de connexion à la base (auto-adaptatif)
├── controleur/        # Logique applicative
├── modele/            # Accès base de données
├── vue/               # Templates HTML
├── css/               # Styles
├── js/                # Modale aperçu candidat/moniteur
├── images/            # Logos et icônes
├── sql/
│   └── totoecole.sql  # Installation BDD complète
├── docu/              # Documentation (markdown + pdf)
└── README.md
```

## Prérequis

- PHP 8.x (sessions, PDO MySQL)
- MySQL ou MariaDB
- Serveur web (Apache via XAMPP, WAMP, MAMP, ou hébergement PHP)

## Installation

1. Copier le dossier dans le répertoire web (`htdocs/toto_ecole`, `www`, etc.).
2. Démarrer Apache et MySQL.
3. Importer la base :

```bash
mysql -u root -p < sql/totoecole.sql
```

Ou via **phpMyAdmin** : onglet *Importer* → choisir `sql/totoecole.sql` → *Exécuter*.

4. **La connexion est automatique.** Le fichier `config.php` teste plusieurs profils
   (XAMPP, MAMP, serveur dédié) jusqu'à ce qu'un fonctionne — en général, rien à modifier.
   Si votre serveur MySQL utilise d'autres identifiants, ajoutez un profil dans `config.php` :

```php
array('host' => '127.0.0.1', 'port' => 3306, 'user' => 'root', 'mdp' => ''),
```

5. Ouvrir : `http://localhost/toto_ecole`

## Comptes de démonstration

Mot de passe en clair (stockés en SHA-256 en base) :

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Responsable | responsable@totoecole.com | resp123 |
| Candidat | eleve@totoecole.com | eleve123 |
| Moniteur | moniteur1@totoecole.com | moniteur123 |
| Admin | a@gmail.com | admin123 |

Autres candidats / moniteurs en base : mot de passe `eleve123` ou `moniteur123` selon le rôle.

## Fonctionnalités

- **Responsable** : candidats, moniteurs, responsables, véhicules, leçons, plannings, examens
- **Moniteur** : candidats, plannings
- **Candidat** : mes rendez-vous (cours et examens à venir)
- Clic sur un candidat/moniteur : modale cours + examens
- Règles métier (triggers) : pas de cours pendant/après examen passé, disponibilité moniteur

## Documentation

La documentation complète se trouve dans le dossier [`docu/`](docu/) (sources Markdown,
lisibles directement sur GitHub, et versions PDF dans [`docu/pdf/`](docu/pdf/)).

| # | Document | Markdown | PDF |
|---|----------|----------|-----|
| 1 | Cahier des charges | [01_cahier_des_charges.md](docu/01_cahier_des_charges.md) | [PDF](docu/pdf/1_cahier_des_charges_clileger.pdf) |
| 2 | Documentation utilisateur | [02_documentation_utilisateur.md](docu/02_documentation_utilisateur.md) | [PDF](docu/pdf/2_docu_utilisateur_clileger.pdf) |
| 3 | Documentation juridique &amp; sécurité | [03_documentation_juridique_securite.md](docu/03_documentation_juridique_securite.md) | [PDF](docu/pdf/3_docu_juridique_et_secu_clileger.pdf) |
| 4 | Documentation prestataire | [04_documentation_prestataire.md](docu/04_documentation_prestataire.md) | [PDF](docu/pdf/4_docu_prestataire_clileger.pdf) |
| 5 | Documentation technique | [05_documentation_technique.md](docu/05_documentation_technique.md) | [PDF](docu/pdf/5_docu_technique_clileger.pdf) |
| 6 | Fiche de suivi d'incidents | [06_fiche_suivi_incidents.md](docu/06_fiche_suivi_incidents.md) | [PDF](docu/pdf/6_fiche_suivi_incidents_clileger.pdf) |

## Sécurité

`config.php` peut contenir un profil avec le mot de passe d'un serveur réel. **Avant un
dépôt GitHub public**, retirer ce profil pour ne pas exposer d'identifiants.

## Licence

À définir (MIT recommandé pour GitHub).
