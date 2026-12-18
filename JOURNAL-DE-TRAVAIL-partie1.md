# Journal de travail : TD E-commerce FlightPHP, partie 1 (site public)

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL-partie1.md`. La partie 2 aura son propre journal.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | DSP6 / ETU5014-ETU5025|
| Date du TD | 17/12/26|
| Dépôt Git (URL) | https://github.com/ETU5014/TD-ecommerce-FlightPHP.git|
| Branche rendue | `main` |
| Dernier commit rendu (hash) | |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/ETU5014/TD-ecommerce-FlightPHP|

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | ANDRIANARINIAVO| Tojotiana Idéalinirina|ETU005014 | idealrdideal@gmai.com| ETU5014 / idealrdideal@gmai.com|
| 2 | DESY-Tam| Martelin| ETU005025| desytammartelin@gmai.com| desytammartelin-cell / desytammartelin@gmail.com|

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape de la partie 1 (étapes 0 à 3). Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, extraction du CSS (`style.css`), chemins `/assets/images` | ETU5025| IA| fait| Test|
| 1 | Table `categorie`, menu, bande, vignettes et footer issus de la base | ETU5025| | fait| MVC|
| 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil | ETU5025| IA| en cours| MVC|
| 3 | Fiche produit dynamique (prix, quantité et total), produits similaires |ETU5014 | | IA| termine|

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
<<<<<<< HEAD
| | | | | | | | | |
=======
| *Exemple* 17/12/2026 | 08:30 | 09:10 | Prénom NOM | 1 | Création de `categorie`, fonction `liste_categories()`, menu et 
| 17/12/2026 | 09:30 | 10:10 | Martelin DESY-Tam | 1 | Intégration de la page d'accueil Hexashop dans FlightPHP MVC. Affichage des catégories et des nouveautés depuis SQLite. Reproduction des sections Hero, catégories, nouveautés, maroquinerie et newsletter. Séparation du HTML/PHP et du CSS. | home.php,styles.css | ' Mise en jour Home' | OK |
>>>>>>> ab7278b (JOURNAL)
| | | | | | | | | |
| | | | | | | | | |
| 17/12/2026 | 11:20| 11:37 | Ideal | 1 | Création de la fiche produit dynamique : affichage des informations du produit, de sa catégorie et des produits similaires. Ajout de la gestion de quantité avec les boutons + et − et du calcul automatique du prix total. Correction de la politique CSP pour permettre le chargement du fichier JavaScript externe. | `app/models/ProduitsModel.php`, `app/controllers/ProduitsController.php`, `app/views/fiche.php`, `public/js/fiche.js`, `app/middlewares/SecurityHeadersMiddleware.php` | Hash du commit à compléter | OK |
---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **17/12/2026 – 09:48 :**
- **Martelin: DESY Tam** Prénom NOM
- **ChatGPT-Gemini :** (exemple : Claude Sonnet, ChatGPT, GitHub Copilot)
- **Mise en jour Home,MVC :**
- **Objectif visé :**

**Prompt envoyé :**

```text
Can you tell me what's wrong with this MVC structure,tell me what's wrong and I will just modify my existing MVC ?Is this problem of routes ?
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**
L'IA a proposé une organisation du code selon l'architecture MVC de FlightPHP. Elle a présenté les modèles, contrôleurs, routes et vues nécessaires à la gestion des catégories et des produits avec SQLite, en précisant les emplacements des fichiers.
> ...

### Prompt n° 2

- **17/12/2026 – 09:48 :**
- **Martelin: DESY Tam** Prénom NOM
- **ChatGPT-Gemini :** (exemple : Claude Sonnet, ChatGPT, GitHub Copilot)
- **Mise en jour Home,MVC :**
- **Objectif visé :**

**Prompt envoyé :**

```text
Why did you propose me CategireModel and ProduitsModels istead of just ProduitsModels,,what the difference ?
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**
L'IA a expliqué que CategorieModel gère les données de la table categorie, tandis que ProduitsModel gère les données de la table produit. Elle a également expliqué leur relation avec la clé étrangère categorie_id.
> ...

**Utilisation de la réponse :** `utilisée telle quelle` / `utilisée après modification` / `rejetée`

- **Modifications faites par l'étudiant et raison :**
- **Vérification :** comment la réponse a été testée (exécution, comparaison avec la page correspondante de `template/version-A` dans le navigateur, lecture du code)
- **Fichier(s) et commit concernés :**
- **Explication personnelle :** expliquer en 2 phrases le fonctionnement du code obtenu, avec les mots de l'étudiant

### Prompt n° 2

- **Date et heure :**
- **Auteur :**
- **Outil et modèle :**
- **Étape concernée :**
- **Objectif visé :**

**Prompt envoyé :**

```text
```

**Réponse de l'IA (résumé) :**

> ...

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :**
- **Vérification :**
- **Fichier(s) et commit concernés :**
- **Explication personnelle :**

### Prompt n° 3

- Date et heure : 17/12/2026 11:30

Auteur : Ideal

Outil et modèle : ChatGPT

Étape concernée : Développement de la fiche produit dynamique.

Objectif visé : Afficher les informations détaillées d'un produit, proposer des produits similaires et permettre à l'utilisateur de modifier la quantité avec un calcul automatique du prix total.

Prompt envoyé :

Je travaille sur un projet e-commerce avec FlightPHP et SQLite.
Je veux créer une fiche produit dynamique.

Je souhaite :
- afficher les informations du produit sélectionné ;
- afficher le nom de sa catégorie ;
- afficher trois produits similaires ;
- ajouter des boutons + et - pour modifier la quantité ;
- calculer automatiquement le prix total en JavaScript.

Aide-moi étape par étape, sans me donner directement tout le code.
Explique les modifications à faire dans le modèle, le contrôleur et la vue.

Réponse de l'IA (résumé en 2 à 5 lignes) :

L'IA m'a guidé pour récupérer les informations du produit et sa catégorie avec une requête SQL JOIN. Elle m'a aidé à organiser les données dans le modèle et le contrôleur, puis à les afficher dans la vue fiche.php. Enfin, elle m'a guidé pour ajouter les boutons de quantité et le calcul automatique du prix total avec JavaScript.

Utilisation de la réponse : utilisée après modification

Modifications faites par l'étudiant et raison : Adaptation du code à la structure existante du projet et utilisation d'un fichier JavaScript externe fiche.js. Modification de la politique CSP pour autoriser le chargement du fichier JavaScript externe.

Vérification : Test de la page http://localhost:8007/produit/10 dans le navigateur. Vérification de l'affichage des informations du produit, des produits similaires, du fonctionnement des boutons + et − et du calcul automatique du total.

Fichier(s) et commit concernés : app/models/ProduitsModel.php, app/controllers/ProduitsController.php, app/views/fiche.php, public/js/fiche.js, app/middlewares/SecurityHeadersMiddleware.php. Commit à compléter.

Explication personnelle : Le contrôleur récupère les informations du produit choisi et les transmet à la vue pour les afficher. Le JavaScript permet de changer la quantité et de recalculer automatiquement le prix total sans recharger la page.
*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | | | | |
| 2 | | | | |
| 3 | Ideal | Création de la fiche produit dynamique : détails, produits similaires et gestion de quantité avec calcul automatique du total | Utilisée après modification |  Fiche produit dynamique | 

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| | | | | | | |
|17/12/2026 | Ideal | Fiche produit dynamique | Content-Security-Policy: blocked script-src-elem | La directive 'strict-dynamic' dans la politique CSP empêchait le chargement du fichier JavaScript | Suppression de 'strict-dynamic' dans SecurityHeadersMiddleware.php, puis actualisation de la page. Les boutons + et − et le calcul du total ont fonctionné| 

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| | | | |
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/images/...` du template ont-ils été remplacés par `/assets/images/...` ? | | Le / indique que le chemin commence depuis la racine du site.|
| Pourquoi les styles écrits en ligne dans les pages du template ont-ils été regroupés dans `style.css` avec des variables CSS ? | | Les variables CSS permettent de réutiliser facilement les mêmes couleurs et valeurs.|
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | Elle permet de transmettre l'identifiant séparément de la requête SQL.|
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | Le JavaScript des boutons + et −, car il fallait recalculer automatiquement le prix total.|

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | Oui | |
| 1 | Oui | |
| 2 | Oui | |
| 3 | Oui | limites connues |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test (catégories et produits)
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les pages d'accueil, de liste et de fiche sont fidèles à `index.html`, `products.html` et `single-product.html` (couleurs, polices, images)
- [ ] Les chemins des images et des feuilles CSS commencent par `/` et les styles sont dans `public/assets/css/`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées