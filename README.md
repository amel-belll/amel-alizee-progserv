# Zoomy

Blog communautaire à l'esthétique des années 2000 (Skyblog, MSN, MySpace,
Frutiger Aero) avec des articles, des quiz de personnalité, des musiques du
moment et une galerie d'images.

> Projet réalisé dans le cadre du cours Programmation serveur 2 (ProgServ2) à la
> [HEIG-VD](https://heig-vd.ch), année académique 2026-2027.

🌐 **Site en ligne : <https://progserv2.amelontour.ch>**

## Table des matières

- [Présentation du projet](#présentation-du-projet)
- [Membres du groupe](#membres-du-groupe)
- [Documentation du projet](#documentation-du-projet)
- [Technologies utilisées](#technologies-utilisées)
- [Structure du dépôt](#structure-du-dépôt)
- [Fonctionnement de l'application](#fonctionnement-de-lapplication)
- [Lancer le projet en local](#lancer-le-projet-en-local)
- [Déployer le projet sur Infomaniak](#déployer-le-projet-sur-infomaniak)
- [Organisation du travail](#organisation-du-travail)
- [Utilisation de l'IA](#utilisation-de-lia)
- [Conclusion](#conclusion)

## Présentation du projet

Zoomy propose :

- des **articles** classés par catégorie (Mode, Voyages, Design) ;
- un **quiz de personnalité** dont le résultat révèle un « aesthetic » des
  années 2000 ;
- une sélection de **musiques du moment** avec un lecteur YouTube intégré (et un
  iPod cliquable sur la page d'accueil) ;
- une **galerie d'images** d'inspiration.

Il existe trois façons d'utiliser le site :

| Rôle | Ce qu'il ou elle peut faire |
| --- | --- |
| Visiteur·euse | Consulter les articles, les musiques et la galerie, jouer au quiz, créer un compte |
| Membre | Valider son compte par e-mail, se connecter, retrouver ses résultats de quiz, mettre des musiques et des images en favoris, personnaliser son profil (avatar Mii, humeur, description), réinitialiser son mot de passe oublié, supprimer son compte |
| Administrateur·ice | Gérer les articles, le quiz (questions, réponses, aesthetics), les musiques, les images et le rôle des utilisateur·ices |

Tout le site est disponible en **français** et en **anglais**.

Le détail des fonctionnalités se trouve dans le
[cahier des charges](./cahier-charges.md).

## Membres du groupe

| Membre | Rôles et contributions |
| --- | --- |
| Amel Bellal | Cahier des charges, Maquette Figma, diagrammes de la base de données, données de test, déploiement sur Infomaniak, liste et déroulement du quiz, résultats du quiz, page d'accueil, sécurité (requêtes préparées, `htmlspecialchars`, gestion des erreurs), inscription et connexion, administration des articles, du quiz, des aesthetics, des questions et des images, Mon espace et avatars Mii, favoris dans Mon espace et favoris des musiques, traduction des catégories, envoi d'e-mails avec PHPMailer et validation du compte par e-mail, page 403, relecture des PR |
| Alizée de Landerset | Cahier des charges, diagrammes de la base de données, schéma de la base de données, classe `Database` et autoloader, page des musiques, pages des articles, galerie d'images, mise en page commune (en-tête, menu, pied de page, décor) et style Frutiger Aero, gestion multilingue (FR/EN), validation des formulaires, protection des pages selon le rôle, administration des musiques, traduction des articles et du quiz, favoris des images, mot de passe oublié, administration des utilisateurs, amélioration des formulaires, relecture des PR |

## Documentation du projet

- [Cahier des charges](./cahier-charges.md)
- [Maquette Figma](https://scuff-global-39594034.figma.site)
- Schéma de la base de données :
  - [Modèle conceptuel (MCD)](./docs/mcd.png)
  - [Modèle logique (MLD)](./docs/mld.png)
  - [Modèle physique (MPD)](<./docs/mpd(1).png>)
  - [Script de création des tables](./src/db/script.sql)
  - [Données de test](./src/db/donnees-test.sql)

## Technologies utilisées

- **PHP 8.5**, sans framework, en programmation orientée objet
- **MariaDB** pour la base de données (avec PDO et des requêtes préparées)
- **HTML et CSS** (style Frutiger Aero d'après la maquette)
- **PHPMailer 7.0.0** pour l'envoi des e-mails (installé à la main, comme dans
  le cours)
- **Docker Compose** pour l'environnement de développement (Apache, MariaDB,
  phpMyAdmin et Mailpit), fourni par le template du cours
- **Infomaniak** pour l'hébergement en production et l'envoi des e-mails (SMTP)

## Structure du dépôt

```text
.
├── docs/                          Diagrammes de la base de données (MCD, MLD, MPD)
├── src/
│   ├── classes/                   Classes PHP (chargées automatiquement)
│   │   ├── Database.php           Connexion à la base de données (lit database.ini)
│   │   ├── DatabaseInterface.php
│   │   ├── Articles/              Article et ArticlesManager
│   │   ├── Images/                Image et ImagesManager (avec les favoris)
│   │   ├── Musiques/              Musique et MusiquesManager (avec les favoris)
│   │   ├── Quiz/                  Quiz, Question, Reponse, Aesthetic, ResultatQuiz et QuizManager
│   │   ├── Utilisateurs/          Utilisateur et UtilisateursManager (comptes, profil, rôles, jetons)
│   │   ├── Mail/                  Courriel : envoi et mise en forme des e-mails
│   │   └── PHPMailer/             Bibliothèque PHPMailer
│   ├── components/                Parties communes à toutes les pages
│   │   ├── head.php               Balise <head> (titre, CSS)
│   │   ├── header.php             En-tête, menu et choix de la langue
│   │   ├── footer.php             Pied de page
│   │   └── backdrop.php           Décor de fond Frutiger Aero
│   ├── config/
│   │   ├── database.ini.example   Modèle de la configuration de la base de données
│   │   └── mail.ini.example       Modèle de la configuration des e-mails
│   ├── db/
│   │   ├── script.sql             Création des tables
│   │   └── donnees-test.sql       Données de test
│   ├── lang/
│   │   ├── fr.php                 Textes en français
│   │   └── en.php                 Textes en anglais
│   ├── public/                    Pages accessibles depuis le navigateur
│   │   ├── index.php              Page d'accueil
│   │   ├── 403.php                Page « Accès interdit »
│   │   ├── articles/              Liste et détail des articles
│   │   ├── quiz/                  Liste, déroulement et résultat du quiz
│   │   ├── musiques/              Musiques du moment et favoris
│   │   ├── galerie/               Galerie d'images et favoris
│   │   ├── auth/                  Inscription, connexion, déconnexion, validation, mot de passe oublié
│   │   ├── membre/                Mon espace, profil, mes résultats, mes images, mes musiques
│   │   ├── admin/                 Administration (articles, quiz, aesthetics, questions, musiques, images, utilisateurs)
│   │   ├── css/style.css          Style du site
│   │   └── images/                Images du site (avatars, articles, galerie, pochettes…)
│   └── utils/
│       ├── autoloader.php         Chargement automatique des classes
│       ├── langue.php             Choix de la langue (cookie) et chargement des textes
│       └── roles.php              exigerConnexion() et exigerAdmin()
├── cahier-charges.md              Cahier des charges
├── compose.yaml                   Configuration Docker Compose
└── README.md                      Ce fichier
```

Seul le dossier `src/public` est accessible depuis le navigateur. Les autres
dossiers (configuration avec les mots de passe, classes, composants, scripts
SQL) ne sont pas publics.

## Fonctionnement de l'application

Ce résumé permet de retrouver rapidement où se trouve chaque partie du code.

- **Programmation orientée objet** : chaque type de contenu a une classe qui
  représente une ligne de la base (par exemple `Article`) et un _Manager_ qui
  contient les requêtes SQL (par exemple `ArticlesManager`). Les classes sont
  rangées dans des namespaces et chargées automatiquement par
  `utils/autoloader.php`.
- **Base de données** : la classe `Database` lit `config/database.ini` et crée
  la connexion PDO. Toutes les requêtes sont préparées (`prepare`, `bindValue`,
  `execute`).
- **Sécurité** : tout ce qui est affiché passe par `htmlspecialchars` (contre le
  XSS). Les données reçues sont validées côté client (attributs HTML) et côté
  serveur (méthodes `valider...` des Managers), et les identifiants reçus dans
  l'adresse sont convertis en nombres avec `(int)`.
- **Multilingue** : `utils/langue.php` choisit la langue (paramètre `?langue=`,
  puis cookie) et charge `lang/fr.php` ou `lang/en.php` dans `$textes`. Les
  contenus de la base (articles, quiz) ont des colonnes `_en`. Si la traduction
  est vide, le français est affiché.
- **Comptes et sessions** : les mots de passe sont hachés avec `password_hash`
  et vérifiés avec `password_verify`. Après la connexion, `$_SESSION` contient
  l'id, le pseudo et le rôle de la personne.
- **Rôles** : `utils/roles.php` contient `exigerConnexion()` (sinon redirection
  vers la connexion) et `exigerAdmin()` (sinon page `403.php`). Chaque page
  protégée appelle l'une de ces fonctions en haut du fichier.
- **E-mails** : la classe `Mail\Courriel` lit `config/mail.ini` et envoie les
  e-mails avec PHPMailer par SMTP (Mailpit en local, Infomaniak en ligne). Elle
  sert à la validation du compte et au mot de passe oublié. Les liens contiennent
  un jeton secret aléatoire (`bin2hex(random_bytes(32))`), effacé après usage.
  Celui du mot de passe oublié expire après une heure.

## Lancer le projet en local

### Prérequis

- [Docker Desktop](https://www.docker.com/products/docker-desktop/)
- [Visual Studio Code](https://code.visualstudio.com/) avec l'extension Dev
  Containers

### Étapes

1. Cloner le dépôt et ouvrir le dossier du projet (celui qui contient ce
   fichier) dans Visual Studio Code, puis accepter d'ouvrir le projet dans le
   conteneur de développement.

2. Créer les deux fichiers de configuration en copiant les modèles :

   ```sh
   cp src/config/database.ini.example src/config/database.ini
   cp src/config/mail.ini.example src/config/mail.ini
   ```

   Les valeurs par défaut correspondent à la base de données Docker et à Mailpit
   et n'ont pas besoin d'être modifiées. Ces fichiers sont ignorés par Git.

3. Démarrer les services Docker :

   ```sh
   docker compose up -d
   ```

4. Ouvrir phpMyAdmin sur <http://localhost:9090> (utilisateur `username`, mot de
   passe `password`), sélectionner la base `my_database`, puis exécuter dans
   l'onglet SQL :
   - le script `src/db/script.sql` (création des tables) ;
   - le script `src/db/donnees-test.sql` (données de test, facultatif).

5. Ouvrir le site sur <http://localhost:8080/src/public/>.

6. Créer un compte depuis la page d'inscription. L'e-mail de validation arrive
   dans **Mailpit** sur <http://localhost:8025>. Mailpit est un faux serveur
   SMTP qui capture les e-mails sans les envoyer. Cliquer sur le lien pour
   activer le compte.

7. Pour avoir un compte administrateur, changer la colonne `role` du compte en
   `admin` dans phpMyAdmin. Ensuite, les rôles peuvent être modifiés directement
   depuis la page **Administration → Utilisateurs**.

Pour arrêter les services :

```sh
docker compose down
```

## Déployer le projet sur Infomaniak

### Première mise en ligne

1. Dans le Manager Infomaniak, créer une base de données MariaDB et un
   utilisateur avec les droits de lecture, d'écriture et d'administration. Noter
   l'hôte, le nom de la base, l'utilisateur et le mot de passe.
2. Ouvrir le phpMyAdmin d'Infomaniak, sélectionner la base et exécuter le script
   `src/db/script.sql`, en remplaçant d'abord la ligne `USE my_database;` par le
   nom de la base Infomaniak.
3. Ajouter un site PHP sur l'hébergement, choisir la dernière version de PHP
   (onglet « PHP | Apache ») et définir `src/public` comme répertoire racine
   (onglet « Général » des paramètres avancés).
4. Téléverser le dossier `src` dans le dossier du site avec un client SFTP (par
   exemple FileZilla) ou avec le FTP Web d'Infomaniak.
5. Sur le serveur, créer `src/config/database.ini` avec les informations de
   connexion d'Infomaniak.
6. Créer une adresse e-mail chez Infomaniak, puis créer sur le serveur
   `src/config/mail.ini` avec :

   ```ini
   host = "mail.infomaniak.com"
   port = 465
   authentication = true
   username = "adresse@votre-domaine.ch"
   password = "mot de passe de cette adresse"
   from_email = "adresse@votre-domaine.ch"
   from_name = "Zoomy"
   site_url = "https://votre-site.ch"
   ```

   `from_email` doit être la même adresse que `username` : Infomaniak refuse
   d'envoyer au nom d'une autre adresse.
7. Ouvrir l'adresse du site, créer un compte et vérifier que l'e-mail de
   validation arrive.

### Mises à jour suivantes

- Envoyer uniquement les dossiers modifiés (`classes/`, `components/`, `lang/`,
  `utils/` et les dossiers de `public/`). Avec le FTP Web d'Infomaniak, si un
  fichier existe déjà, il faut d'abord le supprimer sur le serveur.
- Ne jamais renvoyer le dossier `src/config/` : il écraserait les identifiants
  d'Infomaniak.
- Ne pas supprimer `src/public/images/` sur le serveur : il contient les images
  ajoutées en ligne.
- Ne jamais réexécuter `script.sql` sur une base qui contient déjà des
  données. Pour ajouter une colonne, utiliser `ALTER TABLE ... ADD COLUMN IF
  NOT EXISTS ...`, qui ne supprime rien.

> [!WARNING]
>
> Les fichiers `database.ini` et `mail.ini` contiennent des mots de passe. Ils
> ne doivent jamais être envoyés sur GitHub (ils sont dans le `.gitignore`).

## Organisation du travail

Le travail est organisé avec GitHub :

- chaque tâche fait l'objet d'une **issue** ;
- chaque issue est réalisée sur une **branche** dédiée, créée depuis `main` à
  jour ;
- le travail est intégré à `main` par une **pull request** qui ferme l'issue
  (`Closes #...`) et explique comment tester ;
- chaque pull request est relue, testée et approuvée par l'autre membre du
  groupe avant d'être fusionnée ;
- la branche `main` est protégée : une approbation est obligatoire avant toute
  fusion.

Chaque semaine, l'avancement a été présenté au corps enseignant à l'aide des
pull requests correspondantes.

## Utilisation de l'IA

| Date | Outil | Utilisation | Pourquoi |
| --- | --- | --- | --- |
| Octobre 2026 | Claude | Génération du fichier de données de test, aide à la configuration et au déploiement sur Infomaniak | Tester la base avant de coder en PHP et suivre pas à pas les étapes du cours |
| Novembre 2026 | Claude | Aide à la protection des pages (sessions, rôles) | Comprendre et appliquer le chapitre 08 du cours |
| Novembre 2026 | Claude | Rédaction des données du quiz (questions, réponses et aesthetics), détourage et retouche des avatars Mii du profil | Avoir un vrai quiz jouable et des avatars au style de la maquette |
| Novembre 2026 | Claude | Traduction en anglais du contenu des articles et du quiz | Avoir un contenu bilingue |
| Décembre 2026 | Claude | Aide à l'envoi d'e-mails avec PHPMailer (validation du compte, mise en forme) et à la page 403 | Appliquer les chapitres 08 et 10 du cours |
| Tout le projet | Claude | Aide à Git et GitHub, au déploiement par FTP, à la préparation des présentations et à la documentation (README, cahier des charges final) | Respecter le workflow et savoir expliquer notre travail |

Le code généré ou proposé par l'IA a été relu, compris et testé par l'équipe
avant d'être intégré au projet.

## Conclusion

Zoomy est en ligne et propose toutes les fonctionnalités principales prévues dans
le cahier des charges : articles, quiz, musiques, galerie, comptes avec
validation par e-mail, espace membre, favoris, administration complète et site
bilingue français-anglais.

### Difficultés rencontrées et solutions

- **Conflits Git** : en travaillant à deux sur les mêmes fichiers (en-tête,
  traductions), nous avons eu des conflits lors des fusions. Nous avons appris à
  les résoudre en gardant les deux versions, puis à toujours créer nos branches
  depuis `main` à jour. Quand un commit a été fait sur `main` par erreur, nous
  l'avons déplacé sur une branche.
- **Base de données locale et base en ligne** : les deux bases sont séparées.
  Une fois le vrai contenu ajouté en ligne, nous ne pouvions plus recréer la
  base. Nous avons utilisé `ALTER TABLE` pour ajouter des colonnes (traductions,
  date d'expiration du jeton) sans rien effacer.
- **Mise en ligne par FTP** : le FTP Web d'Infomaniak refuse de remplacer un
  fichier existant. Nous supprimons d'abord le fichier sur le serveur, en
  faisant attention à ne jamais toucher au dossier `config/`.
- **Différences entre macOS et le serveur** : un nom d'image avec des
  majuscules fonctionnait sur Mac mais pas en ligne. Nous avons renommé les
  fichiers en minuscules.
- **Envoi d'e-mails** : en local, les e-mails n'arrivent que dans Mailpit. Il a
  fallu configurer le serveur SMTP d'Infomaniak dans un `mail.ini` séparé pour
  recevoir les vrais e-mails.
- **Envoi d'images** : le cours ne traite pas l'envoi de fichiers. Les images
  sont donc envoyées par FTP, et l'administration enregistre seulement leur nom
  de fichier.

### Bilan

#### Alizée

**Ce que ce projet m'a apporté**

Le plus grand apport de ce projet, c'est de m'avoir familiarisée avec l'environnement de GitHub. C'était un objectif que je voulais vraiment atteindre : j'ai appris à bien écrire des issues, à travailler une issue à la fois dans sa propre branche, à ouvrir des pull requests et à faire relire mon travail avant de l'intégrer. J'ai pris l'habitude de travailler proprement, et je me sens beaucoup plus à l'aise avec cette façon de collaborer.

**Ma motivation**

Je ne suis pas une personne qui aime le code, et ce n'est pas une de mes matières préférées. Mais travailler sur un projet qui nous ressemble nous a donné beaucoup plus envie de nous y mettre. C'était gratifiant de voir le site avancer de semaine en semaine et ressembler de plus en plus à ce que nous avions imaginé.

**Les difficultés**

Au début, comme je n'étais pas encore familiarisée avec GitHub, j'ai eu quelques soucis avec les issues, et il m'est arrivé de tomber sur des conflits de code. Mais cela s'est réglé très vite : une fois que j'ai compris comment ça fonctionnait, je n'ai plus eu de vraies difficultés.

**En conclusion**

J'ai beaucoup aimé travailler sur ce projet, ce qui m'a un peu surprise vu que ce n'est pas ma matière favorite.

#### Amel

**Ce que ce projet m'a apporté**
Ce que j'ai le plus aimé, c'est de comprendre comment toutes les parties s'imbriquent pour fonctionner ensemble. En cours, on voit surtout les notions une par une. Dans ce projet, tout a pris sens en même temps : une requête SQL dans un Manager, une page qui l'utilise, la session qui garde la personne connectée et les rôles qui protègent les pages. J'ai conçu la base de données, je l'ai déployée sur Infomaniak, puis j'ai développé une grande partie des fonctionnalités : les articles, le quiz, l'administration, l'espace membre et l'envoi d'e-mails.

Penser toute l'architecture m'a aussi demandé beaucoup de réflexion : comment former la base de données avec le MCD et le MLD, ou comment organiser le quiz entre les questions, les réponses, les aesthetics et les résultats. Il fallait tout prévoir avant de commencer à coder.

**Git et le travail à deux**
Je me suis beaucoup familiarisée avec Git et GitHub. J'ai pris l'habitude de créer une branche par issue à partir de `main` à jour, de faire des commits clairs et d'ouvrir une pull request qui explique comment tester. Travailler à deux m'a appris à me répartir les tâches, à relire et tester le travail de l'autre avant de l'approuver, et à résoudre les conflits quand nous modifiions les mêmes fichiers. C'est une façon de travailler que je pourrai réutiliser dans d'autres projets.

**Ma motivation**
Faire un site sur un sujet qui nous attirait toutes les deux nous a beaucoup aidées. Nous étions vraiment motivées, et ce n'était pas du tout une corvée : c'était un plaisir de penser au style, aux améliorations et aux petits détails qui rendaient le site plus vivant.

**Les difficultés**
La première difficulté a été de gérer deux environnements séparés : la base locale et la base en ligne. Une fois le vrai contenu ajouté en ligne, je ne pouvais plus recréer la base, et j'ai dû apprendre à la modifier avec `ALTER TABLE` sans rien effacer.

Du côté de Git, gérer les conflits n'a pas toujours été simple : quand nous modifiions toutes les deux les mêmes fichiers, comme l'en-tête ou les traductions, il fallait comprendre quelle version garder sans rien perdre.

Enfin, le projet a beaucoup grandi : plusieurs dizaines de pages, de classes et de fichiers de traduction, avec beaucoup de noms à retenir. Vers la fin, il devenait difficile de s'y retrouver. Nous avons pu nous appuyer sur une structure de dossiers claire (une classe et un Manager par type de contenu, un dossier par partie du site) et sur des noms cohérents. Avec le recul, j'aurais fixé ces règles de nommage encore plus tôt.

**En conclusion**
Je suis fière de voir Zoomy en ligne, avec des comptes, des e-mails qui arrivent vraiment et un site entièrement en français et en anglais. Ce projet m'a donné confiance en ma capacité à construire une application complète et à la faire évoluer proprement en équipe.
