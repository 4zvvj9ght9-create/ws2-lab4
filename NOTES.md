# NOTES — WS2 Lab4
## Fait par: Isabelle Bruneau
## Le : 15 juin 2026

## Commandes à exécuter après clonage / premier setup

```bash
# Migrations + données de test
php artisan migrate:fresh --seed

# Lien symbolique pour accéder aux CV téléversés (à faire UNE seule fois)
php artisan storage:link

# Lancer le serveur de développement
npm run dev       # terminal 1 — garder ouvert
php artisan serve # terminal 2
```

## Téléversement de CV

- Les CV sont stockés dans `storage/app/public/cvs/`
- `php artisan storage:link` crée le lien `public/storage → storage/app/public`
- Les fichiers sont ensuite accessibles via `/storage/cvs/nom-du-fichier`
- Validation : formats PDF, DOC, DOCX TXT, RTF, ODT · taille max 2 Mo
- Validation côté client (JS) + côté serveur (Laravel)

## Structure des fichiers créés

```
app/
  Http/Controllers/
    CandidatureController.php
    Admin/
      OffreEmploiController.php
      CandidatureOffreController.php
  Models/
    OffreEmploi.php     ← fillable + hasMany(Candidature)
    Candidature.php     ← fillable + belongsTo(OffreEmploi)

database/
  migrations/
    2026_06_14_000001_create_candidatures_table.php
  seeders/
    DatabaseSeeder.php  ← 15 offres Saguenay–Lac-Saint-Jean(SLSJ) + candidatures de test

resources/views/
  components/
    alert.blade.php     ← succès, erreur, liste de validation
  emplois/
    show.blade.php
  candidatures/
    create.blade.php    ← form. + drag & drop CV
  admin/offres/
    index.blade.php
    create.blade.php
    edit.blade.php
    _form.blade.php     ← form. partagé create/edit
    candidatures.blade.php

routes/
  web.php               ← toutes les routes
```
## Design UI/UX avec Tailwind CSS v4

Couleur →                 usage dans l'interface

Teal `#4aba94` →          Boutons CTA, liens actifs, bordures de carte, cercles Leaflet, badges
Orange-rouge `#d0542d` →  Accents, badges salaire, icônes d'alerte, hover
Jaune clair `#ffedb7` →   Texte sur fond sombre (navbar, hero), logo, badges ville
Brun `#685b53` →          Texte secondaire, étiquettes, icônes, métadonnées
Vert forêt `#2b3a39` →    Navbar sticky, en-têtes de panneaux, hero gradient, fond des tables

- Navbar sticky avec menus déroulants JS (Espace recruteur / Espace candidat) et lien Admin. * AUTHENTIFICATION à venir
- Hero avec gradient et barre de recherche intégrée sur la page liste.
- Grille responsive : 1 colonne mobile → 2 colonnes tablette (MD) → 3 colonnes Desktop (XL) (grid-cols).
- Hover sur les cartes : translateY(-4px) + shadow-md pour effet de surélévation.
- Formulaires : bordure rouge sur champ invalide, message d'erreur rouge sous le champ.
- Zone d'upload CV : drag & drop - au survol rgba dynamique.


## Points importants

- Ne jamais committer `.env`, `vendor/`, `node_modules/`, `public/build/`
- Toujours travailler sur une branche `feature/IB-...`
- `php artisan route:list` pour vérifier les routes
- `php artisan migrate:fresh --seed` repart de zéro va supprimer tout


## ref. web

- [icônes SVG ] (https://heroicons.com/)
- [styler les éléments avec Tailwind] (https://tailwindcss.com/docs/styling-with-utility-classes)

### carte intérractive
-[Doc complète] (https://leafletjs.com/reference.html)
* [L.map('map').setView([48.45, -71.15], 8)] (https://leafletjs.com/reference.html#map)
* [Titlelayer] (https://leafletjs.com/reference.html#tilelayer)
* [L.circle([lat, lng], { radius })] (https://leafletjs.com/reference.html#circle)
* [.on('mouseover') / .on('mouseout')] (https://leafletjs.com/reference.html#evented-on)


