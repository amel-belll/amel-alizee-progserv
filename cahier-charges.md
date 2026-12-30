# Cahier des charges – Zoomy

> Projet réalisé dans le cadre du cours ProgServ2 à la [HEIG-VD](https://heig-vd.ch), 2026-2027.

## 1. Équipe

- Amel Bellal
- Alizée de Landerset

## Lien maquette : https://scuff-global-39594034.figma.site/

## 2. Présentation

C'est un blog à l'esthétique des années 2000 (Skyblog, MSN, MySpace) qui propose
des articles (mode, voyages, design), des quiz de personnalité et une sélection
de musiques du moment. Avec un compte, chaque membre retrouve ses résultats de
quiz, ses musiques et images favorites et un profil personnalisable.

**Rôles :** visiteur·euse (consulte les contenus publics), membre (passe les
quiz, gère ses favoris et son profil), administrateur·ice (gère tous les
contenus).

## 3. Fonctionnalités principales

- **Comptes :** inscription avec validation par e-mail, connexion/déconnexion,
  mot de passe oublié, modification du profil (pseudo, avatar rétro, humeur
  façon MSN), suppression du compte.
- **Articles :** liste publique filtrable par catégorie (Mode, Voyages, Design)
  et page de détail. Gestion par l'administration.
- **Quiz :** chaque quiz est composé de questions à choix multiples ; le
  résultat final révèle l'aesthetic associé. Réservé aux membres, le résultat
  est enregistré et consultable dans « Mes résultats ». Gestion par
  l'administration.
- **Musiques du moment :** liste publique avec lecteur YouTube/Spotify intégré ;
  les membres peuvent les mettre en favoris. Gestion par l'administration.
- **Galerie d'images :** images d'inspiration consultables publiquement, à
  l'image de Pinterest ; les membres peuvent les mettre en favoris. Gestion par
  l'administration.
- **Langues :** site disponible en français et en anglais.

## 4. Pages

- **Publiques :** accueil, articles, quiz, musiques, galerie,
  inscription/connexion.
- **Membres :** mon espace, passer un quiz, mes résultats, mes musiques
  favorites, mes images favorites, mon profil.
- **Administration :** gestion des articles, quiz, musiques et images.

## 5. Fonctionnalités optionnelles (si le temps le permet)

- Recherche par mot-clé dans les articles.
- Thèmes de couleur pour son espace personnel (rose paillettes, bleu MSN, noir
  emo…).
- Commentaires « Poste un com' ! » sous les articles.

## 6. Fonctionnalités réellement implémentées

Toutes les fonctionnalités principales des sections 3 et 4 ont été réalisées et
sont en ligne sur <https://progserv2.amelontour.ch>.

### Réalisé comme prévu

- **Comptes :** inscription avec validation par e-mail (lien avec un jeton
  secret), connexion et déconnexion, mot de passe oublié (lien valable une
  heure), modification du profil (pseudo, avatar Mii, humeur, description),
  suppression du compte.
- **Articles :** liste publique filtrable par catégorie, page de détail,
  derniers articles sur l'accueil, gestion dans l'administration.
- **Quiz :** questions à choix multiples affichées une par une, résultat qui
  révèle l'aesthetic, enregistrement du résultat dans « Mes résultats »,
  gestion du quiz, des questions, des réponses et des aesthetics dans
  l'administration.
- **Musiques :** liste publique avec lecteur YouTube intégré, favoris pour les
  membres, gestion dans l'administration.
- **Galerie :** images consultables publiquement, favoris pour les membres,
  gestion dans l'administration.
- **Espace membre :** Mon espace (avatar, humeur, à propos, dernier résultat de
  quiz, favoris récents), mes résultats, mes musiques, mes images, mon profil.
- **Langues :** tout le site en français et en anglais (textes du site,
  catégories, articles et quiz). Si un contenu n'a pas de traduction, le
  français est affiché.

### Différences avec le cahier des charges initial

- **Quiz :** le quiz est finalement ouvert à tout le monde pour donner envie de
  créer un compte. Le résultat n'est enregistré que pour les membres connecté·es.
- **Lecteur de musique :** seul le lecteur YouTube a été intégré. Spotify n'a
  pas été ajouté, car YouTube suffisait et ne demande pas de compte.

### Ajouté en plus

- Administration des utilisateur·ices : changer le rôle (membre ou admin)
  depuis le site plutôt que dans la base de données.
- Page « Accès interdit » (erreur 403) quand un membre essaie d'ouvrir une page
  d'administration.
- E-mails mis en forme au style Zoomy.
- Amélioration des formulaires : confirmation du mot de passe et mot de passe oublié

### Fonctionnalités optionnelles non réalisées

La recherche dans les articles, les thèmes de couleur de l'espace personnel et
les commentaires n'ont pas été réalisés, faute de temps. Nous avons préféré
terminer et soigner les fonctionnalités principales.

## 7. Conclusion

Le projet respecte le cahier des charges initial : toutes les fonctionnalités
principales sont réalisées, et les quelques différences sont expliquées
ci-dessus. Les difficultés rencontrées et les solutions apportées sont décrites
dans la conclusion du [README](./README.md#conclusion).
