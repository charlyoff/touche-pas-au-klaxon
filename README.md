# Touche pas au klaxon

Application intranet de covoiturage entre les sites de l'entreprise.

Les employés y publient les trajets qu'ils effectuent entre deux agences, avec
les places disponibles dans leur véhicule. Les collègues qui font le même
trajet le même jour peuvent ainsi les contacter plutôt que de partir chacun
dans leur voiture.

---

## Sommaire

1. [Ce que fait l'application](#1-ce-que-fait-lapplication)
2. [Prérequis](#2-prérequis)
3. [Installation](#3-installation)
4. [Comptes de démonstration](#4-comptes-de-démonstration)
5. [Utilisation](#5-utilisation)
6. [Organisation du code](#6-organisation-du-code)
7. [Commandes utiles](#7-commandes-utiles)
8. [Choix techniques](#8-choix-techniques)

---

## 1. Ce que fait l'application

| Qui | Peut |
|---|---|
| **Visiteur** (non connecté) | Consulter la liste des trajets à venir où il reste des places |
| **Employé** (connecté) | Tout ce qui précède, plus : voir les coordonnées de la personne à contacter, proposer un trajet, modifier et supprimer **ses propres** trajets |
| **Administrateur** | Tout consulter, gérer la liste des agences, supprimer n'importe quel trajet |

Les employés proviennent du système RH : l'application ne permet pas d'en
créer, d'en modifier ni d'en supprimer.

---

## 2. Prérequis

| Outil | Version |
|---|---|
| PHP | 8.1 ou supérieure |
| MySQL ou MariaDB | MySQL 8 / MariaDB 10.4+ |
| Composer | 2.x |
| Node.js et npm | uniquement pour recompiler le CSS |

Sous Windows, WampServer 3.4 fournit PHP et MariaDB. Composer s'installe
séparément depuis getcomposer.org.

---

## 3. Installation

### 3.1 Récupérer le projet et ses dépendances

```bash
git clone <url-du-depot> touche-pas-au-klaxon
cd touche-pas-au-klaxon
composer install
```

### 3.2 Créer la base de données

Les deux scripts se lancent **dans cet ordre**, avec un compte administrateur
du SGBD :

```bash
mysql -u root -p < sql/01_creation.sql
mysql -u root -p < sql/02_jeu_essais.sql
```

Sous Windows, on peut aussi les ouvrir dans MySQL Workbench et cliquer sur
l'éclair, en respectant le même ordre.

Le premier script crée la base `klaxon`, les trois tables et un compte
applicatif `klaxon` limité à cette seule base. Le second insère le jeu
d'essais : 12 agences, 20 employés et 15 trajets.

### 3.3 Renseigner la configuration

Les identifiants de connexion se trouvent dans `config/config.php`. Les
valeurs par défaut correspondent au compte créé par le script :

```php
'host' => '127.0.0.1',
'name' => 'klaxon',
'user' => 'klaxon',
'pass' => 'Klaxon@2026!',
```

> En production, ces valeurs seraient lues depuis des variables
> d'environnement plutôt que depuis un fichier versionné.

### 3.4 Lancer l'application

Le dossier `public/` est la **racine web** : c'est lui qu'il faut exposer, et
lui seul. Tout le reste du projet doit rester hors de portée du navigateur.

Pour un essai rapide, le serveur intégré de PHP suffit :

```bash
php -S localhost:8000 -t public public/index.php
```

Puis ouvrir <http://localhost:8000>.

Sous Apache (WampServer), créer un hôte virtuel dont le `DocumentRoot` pointe
vers `public/`, et vérifier que le module `rewrite` est activé : le fichier
`public/.htaccess` redirige toutes les URL vers `index.php`.

---

## 4. Comptes de démonstration

Le jeu d'essais crée vingt employés. Tous ont le même mot de passe.

| Rôle | Adresse email | Mot de passe |
|---|---|---|
| **Administrateur** | `alexandre.martin@email.fr` | `Klaxon2026!` |
| **Employé** | `sophie.dubois@email.fr` | `Klaxon2026!` |

Les dix-huit autres employés sont également des comptes `utilisateur`, avec le
même mot de passe. Leurs adresses figurent dans `sql/02_jeu_essais.sql`.

> Ces comptes n'existent que pour la démonstration. Sur un déploiement réel,
> les mots de passe viendraient de l'import RH.

---

## 5. Utilisation

**Consulter les trajets.** La page d'accueil liste les trajets à venir où il
reste au moins une place, du plus proche au plus lointain. Les trajets déjà
partis et les trajets complets n'y figurent pas.

**Se connecter.** Bouton « Connexion » en haut à droite.

**Voir qui contacter.** Une fois connecté, l'icône œil ouvre une fenêtre avec
le nom, le téléphone et l'email de la personne qui propose le trajet, ainsi
que le nombre total de places.

**Proposer un trajet.** Bouton « Créer un trajet ». Les coordonnées sont
reprises de la fiche employé et ne sont pas modifiables. Le formulaire refuse
les trajets incohérents : même agence au départ et à l'arrivée, arrivée avant
le départ, plus de places libres que de places au total.

**Modifier ou supprimer.** Les icônes crayon et corbeille n'apparaissent que
sur les trajets dont on est l'auteur, et le serveur revérifie ce droit à
chaque fois.

**Administrer.** L'administrateur arrive sur un tableau de bord donnant accès
aux employés, aux agences et à tous les trajets. Une agence encore utilisée
par un trajet ne peut pas être supprimée : l'application le signale au lieu de
laisser remonter une erreur SQL.

---

## 6. Organisation du code

Pour reprendre le projet, l'ordre de lecture le plus rapide est :
`public/index.php` → le contrôleur concerné → le modèle → la vue.

```
touche-pas-au-klaxon/
├── public/              ← SEUL dossier exposé au navigateur
│   ├── index.php            point d'entrée : session + table des routes
│   ├── .htaccess            redirige toutes les URL vers index.php
│   └── assets/css/app.css   CSS compilé (ne pas éditer : voir scss/)
│
├── src/
│   ├── Core/
│   │   ├── Database.php     connexion PDO, créée une seule fois
│   │   └── Controller.php   classe mère : vues, redirections, flash,
│   │                        contrôle d'accès, protection CSRF
│   ├── Controllers/         un par domaine : Home, Auth, Trajet, Admin
│   ├── Models/              accès aux données : Agence, Utilisateur, Trajet
│   └── Services/
│       └── ValidateurTrajet.php   règles de cohérence métier
│
├── views/               gabarits PHP/HTML
│   ├── layout/              en-tête et pied de page communs
│   ├── trajet/_formulaire.php   formulaire partagé création / modification
│   └── admin/               pages du tableau de bord
│
├── scss/app.scss        source du CSS : surcharge les variables Bootstrap
├── sql/                 création et alimentation de la base
├── tests/               Unit (sans base) et Integration (avec base)
├── docs/                MCD (png, pdf) et MLD (texte)
├── phpstan.neon         configuration de l'analyse statique
└── phpunit.xml          configuration des tests
```

### Où intervenir selon le besoin

| Pour… | Aller dans… |
|---|---|
| Ajouter une page | `public/index.php` (route) puis le contrôleur et la vue |
| Changer une requête SQL | `src/Models/` |
| Modifier une règle de cohérence | `src/Services/ValidateurTrajet.php` |
| Changer les couleurs | `scss/app.scss`, bloc « palette », puis `composer build-css` |
| Modifier un écran | `views/` |
| Toucher aux droits d'accès | `src/Core/Controller.php` (`exigerConnexion`, `exigerAdmin`) |

### Deux règles à respecter en reprenant le code

1. **Un contrôleur ne fait pas de SQL.** Il lit la requête, appelle un modèle
   ou un service, choisit la vue. Les requêtes vivent dans `src/Models/`.
2. **Toute écriture passe par POST, avec un jeton CSRF.** Les formulaires
   contiennent `<input type="hidden" name="csrf">`, et le contrôleur appelle
   `verifierCsrf()` avant d'écrire quoi que ce soit.

---

## 7. Commandes utiles

```bash
composer test        # lance toute la suite de tests
composer analyse     # analyse statique PHPStan (niveau 6)
composer build-css   # recompile scss/app.scss vers public/assets/css/app.css
```

### Tests

```bash
vendor/bin/phpunit                          # tout
vendor/bin/phpunit --testsuite Unitaires    # sans base de données
vendor/bin/phpunit --testsuite Integration  # avec base de données
```

Les tests d'intégration écrivent réellement en base. Ils travaillent sur une
base **dédiée**, `klaxon_test`, jamais sur la base de développement. À créer
une fois :

```sql
CREATE DATABASE klaxon_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON klaxon_test.* TO 'klaxon'@'localhost';
```

Le schéma y est recréé avant chaque test : leur ordre d'exécution n'a aucune
importance.

### CSS

`public/assets/css/app.css` est un fichier **généré** : le modifier
directement serait perdu à la compilation suivante. La source est
`scss/app.scss`.

```bash
npm install                        # une seule fois (sass et bootstrap)
npm run watch                      # recompile à chaque enregistrement
```

---

## 8. Choix techniques

**Routeur.** `izniburak/router`, recommandé par le cahier des charges. Toutes
les requêtes passent par `public/index.php`, qui les distribue aux
contrôleurs.

**Pas de framework complet.** Le projet reste volontairement léger : un
routeur, PDO, et une organisation MVC écrite à la main. C'est aussi ce qui
rend le code lisible pour un stagiaire qui le reprendrait.

**Sass plutôt que du CSS écrit à la main.** La palette du client est déclarée
une seule fois, en haut de `scss/app.scss`, et branchée sur les variables de
Bootstrap avant son import. Les futurs sites de l'intranet n'auront qu'à
changer ces six valeurs.

**Sécurité.** Les points mis en place :

- requêtes préparées partout, sans émulation PDO, donc pas d'injection SQL ;
- mots de passe hachés (`password_hash`) et vérifiés (`password_verify`) ;
- identifiant de session renouvelé à la connexion ;
- cookie de session en `HttpOnly` et `SameSite=Lax` ;
- jeton CSRF sur toutes les écritures ;
- aucune écriture en GET ;
- contrôle du **rôle** côté serveur sur toutes les pages d'administration ;
- contrôle de **propriété** avant toute modification ou suppression d'un
  trajet, et pas seulement un bouton masqué dans la vue ;
- sorties échappées avec `htmlspecialchars` ;
- validation des entrées côté serveur, doublée de contraintes `CHECK` en base.

**Documentation du code.** Les classes et les méthodes publiques portent un
DocBlock. Les commentaires dans le corps du code expliquent **pourquoi** une
ligne est là quand ce n'est pas évident, et pas ce qu'elle fait.
