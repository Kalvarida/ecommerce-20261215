# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | P19 |
| Date du TD | 15 DECEMBRE 2026 |
| Dépôt Git (URL) | https://github.com/Kalvarida/ecommerce-20261215.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | ddb435d |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/Kalvarida/ecommerce-20261215.git |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | RABARISON | Tsiky Fameno | ETU005057 | rabarisontsiky1@gmail.com | GracioF rabarisontsiky1@gmail.com |
| 2 | RALISON | Anthoniaut Kalvarida | ETU004631 | anthoniautr@gmail.com | kalvarida anthoniautr@gmail.com |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | Anthoniaut | Tsiky | terminé | `ef587c9`, `f705fea` |
| 1 | Table `categorie`, menu issu de la base | Tsiky | Anthoniaut | terminé | `2fa69ae`, `b403e51`, `f705fea` |
| 2 | Table `produit`, liste des produits d'une catégorie | Tsiky | Anthoniaut | terminé | `2fa69ae`, `b403e51`, `ddb435d` |
| 3 | Fiche produit | Anthoniaut | Tsiky | terminé | `b403e51`, `ddb435d` |
| 4 | Backoffice : ajout et liste | Anthoniaut | IA | terminé | `3bf502c`, `1eb688d` |
| 5 | Backoffice : modification | Anthoniaut | IA | terminé | `3bf502c`, `1eb688d` |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 15/12/2026 | 14:54 | 15:02 | Kalvarida | 0 | Installation | `public/index.php`, `routes/admin.php` | `Squelette FlightPHP` (`ef587c9`) | partiel (bloqué, non fini) |
| 15/12/2026 | 15:20 | 15:32 | Tsiky | 1 (préparation) | Création de la base SQLite | `sql/schema.sql` | `Create schema.sql` (`2fa69ae`) | OK |
| 15/12/2026 | | | Anthoniaut | 0 | Création de tous les fichiers (vides) du projet, front et admin, sur la branche `feature/front` | fichiers de `app/` et `routes/` | `3f459aa` | OK |
| 15/12/2026 | | | Anthoniaut | 1, 2, 3 | Modèles catégories et produits (lecture) : `liste_categories()`, `produits_par_categorie()`, `fiche_produit()` | `app/models/categorie.php`, `app/models/produit.php` | `b403e51` | OK |
| 15/12/2026 | | | Anthoniaut | 0, 1 | Layout, header dynamique (menu issu de la base) et footer | `app/views/layout.php`, `app/views/partials/header.php`, `app/views/partials/footer.php` | `f705fea` | OK |
| 15/12/2026 | | | Anthoniaut | 2, 3 | Pages accueil, liste par catégorie et fiche produit | `app/views/home.php`, `app/views/produits.php`, `app/views/fiche.php` | `ddb435d` | OK |
| 15/12/2026 | | | Anthoniaut | 2, 3 | Routes publiques | `routes/front.php` | `f84bbbe` | OK |
| 15/12/2026 | | | [à vérifier avec git log] | 4, 5 | Modèles admin : produits (ajout, modification, photos) et catégories | `app/models/produit_admin.php`, `app/models/categorie_admin.php` | `3bf502c` | OK |
| 15/12/2026 | | | [à vérifier avec git log] | 4, 5 | Routes du backoffice | `routes/admin.php` | `1eb688d` | OK |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**.

### Prompt n° 1

- **Date et heure :** 15/12/2026, [heure à compléter]
- **Auteur :** Anthoniaut RALISON
- **Outil et modèle :** Claude (Claude Sonnet 5.5, claude.ai)
- **Étape concernée :** Organisation générale du TD (Git, répartition)
- **Objectif visé :** Obtenir les étapes à suivre à deux avec Git (fichier joint : `TD-ecommerce-etudiant.zip`)

**Prompt envoyé :**

```text
c'est une TP par moi et mon binome , en utilisant git  , Donne nous tous les étapes que moi et mon copain  doit faire . c'est une TP a rendre a 16 h ;donc fait vite
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Lecture de l'énoncé, puis plan en 7 parties : règles pour éviter les conflits, création du dépôt, une branche par personne (`feature/front` et `feature/admin`), répartition des étapes, routine Git, fusion finale, vérification et rendu.

**Utilisation de la réponse :** `utilisée telle quelle` (organisation en deux branches et messages de commit repris)

- **Modifications faites par l'étudiant et raison :** [à compléter]
- **Vérification :** [à compléter]
- **Fichier(s) et commit concernés :** branches `feature/front` et `feature/admin`
- **Explication personnelle :** [à compléter par l'étudiant]

### Prompt n° 2

- **Date et heure :** 15/12/2026, [heure à compléter]
- **Auteur :** Anthoniaut RALISON
- **Outil et modèle :** Claude (Claude Sonnet 5.5, claude.ai)
- **Étape concernée :** 0 à 7 (code de départ)
- **Objectif visé :** Obtenir le code du projet pour gagner du temps

**Prompt envoyé :**

```text
prépare toutes les codes a faire pour ne pas perder du temps
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Fourniture d'un projet FlightPHP complet (`ecommerce.zip`) : layout, header et footer, modèles, routes front et admin, vues du backoffice, `schema.sql`, guide Git. L'IA a testé le code sur un serveur PHP avant de le fournir.

**Utilisation de la réponse :** [à compléter : `utilisée telle quelle` / `utilisée après modification`]

- **Modifications faites par l'étudiant et raison :** [à compléter]
- **Vérification :** [à compléter : test dans le navigateur, exécution]
- **Fichier(s) et commit concernés :** `b403e51`, `f705fea`, `ddb435d`, `f84bbbe`, `3bf502c`, `1eb688d`
- **Explication personnelle :** [à compléter par l'étudiant, avec ses propres mots]

### Prompt n° 3

- **Date et heure :** 15/12/2026, [heure à compléter]
- **Auteur :** Anthoniaut RALISON
- **Outil et modèle :** Claude (Claude Sonnet 5.5, claude.ai)
- **Étape concernée :** Répartition des fichiers entre les deux membres
- **Objectif visé :** Savoir quels fichiers chacun doit faire

**Prompt envoyé :**

```text
je suis sur le 2 creations de branch , je veux que tu me donne les fichiers que moi je dois faire et mon copain , juste le nom du ficher pas le déroulement a l'intérieir
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Deux listes de noms de fichiers : 10 fichiers pour la personne A (front, branche `feature/front`) et 8 fichiers pour la personne B (backoffice, branche `feature/admin`).

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** aucune
- **Vérification :** [à compléter]
- **Fichier(s) et commit concernés :** `3f459aa`
- **Explication personnelle :** sans objet (liste de fichiers)

### Prompt n° 4

- **Date et heure :** 15/12/2026, [heure à compléter]
- **Auteur :** Anthoniaut RALISON
- **Outil et modèle :** Claude (Claude Sonnet 5.5, claude.ai)
- **Étape concernée :** 4 à 7 (fichiers du backoffice)
- **Objectif visé :** Obtenir les fichiers de B pour les transmettre au binôme

**Prompt envoyé :**

```text
donne moi toutes les fichiers de B pour que je le puisse le donner
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Création du zip `fichiers-B-admin.zip` contenant les 8 fichiers de B rangés dans les bons dossiers, avec les commandes Git à lancer pour les commiter.

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** aucune
- **Vérification :** [à compléter]
- **Fichier(s) et commit concernés :** `3bf502c`, `1eb688d`
- **Explication personnelle :** sans objet (transmission de fichiers)

### Prompt n° 5

- **Date et heure :** 15/12/2026, [heure à compléter]
- **Auteur :** Anthoniaut RALISON
- **Outil et modèle :** Claude (Claude Sonnet 5.5, claude.ai)
- **Étape concernée :** 0 à 3 (fichiers du front)
- **Objectif visé :** Obtenir mes propres fichiers dans un zip

**Prompt envoyé :**

```text
pour moi aussi
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Création du zip `fichiers-A-front.zip` avec les 10 fichiers de A, et les commandes Git pour les commiter et pousser `feature/front`.

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** aucune
- **Vérification :** [à compléter]
- **Fichier(s) et commit concernés :** `b403e51`, `f705fea`, `ddb435d`, `f84bbbe`
- **Explication personnelle :** sans objet (transmission de fichiers)

### Prompt n° 6

- **Date et heure :** 15/12/2026, [heure à compléter]
- **Auteur :** Anthoniaut RALISON
- **Outil et modèle :** Claude (Claude Sonnet 5.5, claude.ai)
- **Étape concernée :** Git (push de la branche `feature/front`)
- **Objectif visé :** Corriger l'erreur « no upstream branch » (capture d'écran jointe)

**Prompt envoyé :**

```text
j'ai creer toutes les fichier vides d'abord , puis j'iamerais le push pour que mon copain complete juste mais iil y a un errreru
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> L'erreur n'est pas grave : la branche n'est pas encore liée à la branche distante. Commande : `git push --set-upstream origin feature/front`. Conseil de vérifier `git status` et de commiter avant le push.

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** aucune
- **Vérification :** [à compléter]
- **Fichier(s) et commit concernés :** `3f459aa`
- **Explication personnelle :** [à compléter par l'étudiant]

### Prompt n° 7

- **Date et heure :** 15/12/2026, [heure à compléter]
- **Auteur :** Anthoniaut RALISON
- **Outil et modèle :** Claude (Claude Sonnet 5.5, claude.ai)
- **Étape concernée :** Git (travail à deux sur les branches)
- **Objectif visé :** Résoudre le fait que les fichiers vides de B ont été créés dans `feature/front`

**Prompt envoyé :**

```text
problème  : j'ai aussi creer les fichier vides de mon copain dans ma branche feature/front  et j'ai fait  push ,
et dans sans machine il n'a pas encore creer , masi juste la version de création du base . Quel est la solution$
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Le binôme crée sa branche `feature/admin` à partir de `origin/feature/front` (`git fetch origin` puis `git checkout -b feature/admin origin/feature/front`), remplit ses fichiers, puis fusion dans `main`. Pas de conflit attendu.

**Utilisation de la réponse :** `utilisée telle quelle` (voir les fusions de `feature/front` dans `feature/admin` dans l'historique)

- **Modifications faites par l'étudiant et raison :** [à compléter]
- **Vérification :** [à compléter]
- **Fichier(s) et commit concernés :** `79e3571`, `9eb546d`, `e0180f8`
- **Explication personnelle :** [à compléter par l'étudiant]

### Prompt n° 8

- **Date et heure :** 15/12/2026, [heure à compléter]
- **Auteur :** Anthoniaut RALISON
- **Outil et modèle :** Claude (Claude Sonnet 5.5, claude.ai)
- **Étape concernée :** Rendu (journal de travail)
- **Objectif visé :** Compléter ce journal (fichier `JOURNAL-DE-TRAVAIL.md` et sortie de `git log --oneline` joints)

**Prompt envoyé :**

```text
complète en suivant ce logique , ne met pas ce que n'est pas fait , rendue ce fichier avec les modification
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Ce fichier complété : étapes terminées, commits issus du `git log`, journal des prompts, difficultés rencontrées. Les informations inconnues sont marquées `[à compléter]`.

**Utilisation de la réponse :** `utilisée après modification` (à confirmer par l'étudiant après vérification)

- **Modifications faites par l'étudiant et raison :** [à compléter]
- **Vérification :** comparaison avec `git log` [à compléter]
- **Fichier(s) et commit concernés :** `JOURNAL-DE-TRAVAIL.md`
- **Explication personnelle :** sans objet

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | Anthoniaut | Organisation Git | telle quelle | — |
| 2 | Anthoniaut | 0 à 7 (code) | [à compléter] | `b403e51`, `f705fea`, `ddb435d`, `f84bbbe`, `3bf502c`, `1eb688d` |
| 3 | Anthoniaut | Répartition des fichiers | telle quelle | `3f459aa` |
| 4 | Anthoniaut | 4 à 7 (fichiers de B) | telle quelle | `3bf502c`, `1eb688d` |
| 5 | Anthoniaut | 0 à 3 (fichiers de A) | telle quelle | `b403e51`, `f705fea`, `ddb435d`, `f84bbbe` |
| 6 | Anthoniaut | Git (push) | telle quelle | `3f459aa` |
| 7 | Anthoniaut | Git (branches) | telle quelle | `79e3571`, `9eb546d`, `e0180f8` |
| 8 | Anthoniaut | Rendu (journal) | modifiée (à confirmer) | `JOURNAL-DE-TRAVAIL.md` |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| 15/12/2026 | Anthoniaut | Git (push de `feature/front`) | `fatal: The current branch feature/front has no upstream branch.` | La branche locale n'était pas encore liée à une branche distante | `git push --set-upstream origin feature/front` | IA (Claude) |
| 15/12/2026 | Anthoniaut | Git (organisation des branches) | Les fichiers vides du binôme avaient été créés et poussés dans `feature/front`, alors que le binôme n'avait que la version de création de la base | Les fichiers de B avaient été commités dans la branche de A | Le binôme crée `feature/admin` à partir de `origin/feature/front`, puis fusion des branches | IA (Claude) |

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
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | oui | |
| 1 | oui | |
| 2 | oui | |
| 3 | oui | |
| 4 | oui | |
| 5 | oui | |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [x] Les lignes d'exemple ont été supprimées