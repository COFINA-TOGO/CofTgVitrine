# Changelog

Toutes les évolutions notables du site vitrine COFINA Togo.

## [Non publié] — refonte en attente de validation
### Modifié
- Accueil, en-tête, menu et pied de page refaits sur le modèle des filiales Côte d'Ivoire et Sénégal.
- « Nous connaître » : comité de direction, sous-menus, réseau du Groupe. Titres plus sobres, animations retirées.
### Ajouté
- Pages Actualités et FAQ, bloc Marchés financiers sur l'accueil.
- Page PI (paiement instantané de la BCEAO) et bandeau sur l'accueil.
- Saisie au clavier et boutons − / + dans les simulateurs, à la place des curseurs.
- Menu « Nos offres d'emploi » ; numéro du service client dans le Flash info.
- Tous les produits d'un profil sur une seule page, avec filtre par famille.
### Corrigé
- Récupération des cours BRVM (bibliothèque manquante), lien LinkedIn.
### Retiré
- Visuels générés par IA, section Espace Premium de l'accueil.

## [1.0.2] - 2026-12-21

### Corrigé
- Retours de Lydia : textes FAQ Espace Premium, titre « Un espace à la hauteur de vos ambitions », un seul numéro sur la page Contact, « Pack » au singulier, phrase d'introduction sur une ligne, photos des bandeaux recadrées (têtes visibles), « Crédit de campagne » (base de données).

## [1.0.1] - 2026-12-15

### Corrigé
- Site en production : le build embarquait `VITE_API_URL=http://localhost:8000/api`, donc aucune donnée ne se chargeait (slider, services, blog, FAQ, offres d'emploi). Assets reconstruits avec `VITE_API_URL=/api`.

## [1.0.0] - 2026-12-08

Première version numérotée : application des retours « RETOURS SITE WEB TOGO_V2 ».

### Ajouté
- Accueil : section « Comment devenir client chez COFINA Togo ? » (3 étapes illustrées + bouton Devenir client).
- Accueil : section d'introduction « Espace Premium » (ouvre l'Espace Premium dans un nouvel onglet ; URL dans `ESPACE_PREMIUM_URL`).
- Menu : onglet « Nous rejoindre » (vers /carrieres).
- Pied de page : filiales CSF, FERILI, LOGILIS et FIN'Elle avec leurs logos.
- Page contact : défilement automatique vers la section agences (`/contact#map`).

### Modifié
- Bandeau du haut en gris clair, icônes réseaux lisibles, logo COFINA Mobile+ non déformé, texte défilant affiché en entier.
- Logo officiel en couleurs sur fond blanc dans la barre de menu.
- Hero : hauteurs adaptées à chaque écran, cadrage qui préserve les visages, texte à gauche avec dégradé ; boutons « Découvrir nos produits » (/services) et « Trouver une agence ».
- Bannière « Téléchargez COFINA Mobile+ » avec le nouveau texte ; « Un projet en tête ? » placé juste après.
- FAQ plus compacte (intro à gauche, accordéon à droite).
- Page Nous connaître : texte allégé, illustrée de photos (Vision, Mission, Symboles, Valeurs), sur le modèle du site COFINA Côte d'Ivoire.

### Retiré
- Boutons Espace Premium et Marché financier de la barre de menu (routes conservées).
- Sections « Nous connaître » et bannière « Devenir Cofinois.e » de l'accueil.
- « Groupe COFINA » de la bande des filiales.
