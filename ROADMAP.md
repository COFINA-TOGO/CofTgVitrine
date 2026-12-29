# Feuille de route — site vitrine COFINA Togo

## Versions terminées
- [x] v1.0.0 (08/12/2026) — retours client V2 : en-tête, menu, accueil réorganisé, Espace Premium, FAQ, page Nous connaître illustrée, filiales.
- [x] v1.0.1 (15/12/2026) — correctif : URL de l'API du build de production (`/api`).

## Phase 2 — Refonte demandée par le Groupe (en cours)
- [x] Accueil et menu sur le modèle des filiales Côte d'Ivoire et Sénégal (validation sur tmp.cofinatogo.mawena.cloud).
- [x] Produits accessibles depuis le menu, pages Actualités et FAQ.
- [x] Images générées par IA remplacées par des photos réelles du projet.
- [x] Marchés financiers mis en avant sur l'accueil (récupération des cours BRVM réparée).
- [x] Espace Premium retiré de l'accueil et du menu, lien « Accès Premium ».
- [x] Rubrique « Nous connaître » réorganisée avec le comité de direction (fiches provisoires).
- [x] Retours sur la maquette : numéro dans le Flash info, Packs, Épargne et Crédits sur l'accueil, saisie dans les simulateurs, « Nos offres d'emploi », SPI-PI.
- [ ] Validation, puis mise en production : `composer install`, build, `php database/refonte/bannieres.php` et `annonce.php`, tâche quotidienne `php artisan brvm:scrape`.

## Phase 3 — Contenus à fournir par COFINA
- [ ] SPI-PI : confirmer les modalités d’activation chez COFINA Togo (appli, agence) pour la page `/pi`.
- [ ] CODIR : noms, fonctions et photos (`resources/js/data/codir.ts`).
- [ ] Photos réelles de la filiale et confirmation des droits sur les photos utilisées (dont celles du site Côte d'Ivoire).
- [ ] Corriger le texte de l'annonce défilante dans l'admin (« UMOA », « n° 002 », point final).

## Phase 4 — Espace Premium
- [ ] Sous-domaine réservé aux clients concernés (variable `VITE_PREMIUM_URL`).
- [ ] Contenu et accès réservé (dont le détail des marchés financiers, à confirmer).
- [ ] Revoir le design de la page Premium.

