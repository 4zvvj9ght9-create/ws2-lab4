# WS2 Lab4 — Site d'offres d'emploi - Saguenay–Lac-Saint-Jean (SLSJ)

Projet Laravel pour LAB4 **Dév. Web Serveur 2**, Collège Multihexa.

## Aperçu

![Page publique](screenshots/SSpagePublic.png)
![Page publique 2](screenshots/SSpagePublic2.png)
![Formulaire de candidature](screenshots/SSformCandidature.png)
![Interface admin](screenshots/SSinterfaceAdmin.png)

## Fonctionnalités

- Liste des offres d'emploi avec carte Leaflet interactive du Saguenay–Lac-Saint-Jean
- Filtres par mot-clé et par ville (synchronisés avec la carte)
- Fiche détaillée d'une offre
- Formulaire de candidature avec téléversement de CV (PDF/DOC/DOCX,TXT, RTF, ODT max 2 Mo)
- Administration des offres avec CRUD 
- Consultation des candidatures par offre

## Technologies

***

* [PHP / Laravel](https://laravel.com/docs/12.x): Version 12.x
* [SQLite](https://www.sqlite.org): Base de données locale
* [Tailwind CSS](https://tailwindcss.com): Version 4
* [Leaflet](https://leafletjs.com): Version 1.9.4
* [Vite](https://vite.dev): Outil de build frontend

## Installation

```bash
# 1. Cloner et installer les dépendances
composer install    # télécharge les packages PHP
npm install         # télécharge les packages JS 

# 2. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 3. Créer la base de données SQLite **Dans VS Code tu ouvres un terminal et tu tapes la commande**
# PowerShell 
New-Item -ItemType File -Force database/database.sqlite   
# Linux/Mac
touch database/database.sqlite                      

# 4. Migrer 
# crée les tables + insère les 15 offres tests
php artisan migrate:fresh --seed

# 5. pour les CV téléversés, tu dois lié le stockage public
php artisan storage:link

# 6. Démarrer *Utiliser 2 terminaux et les laisser ouverts
npm run dev          # dans un terminal 
php artisan serve    # dans un autre terminal
```

L'application est accessible à `http://localhost:8000`.

## Structure des routes

| Méthode | URL | Nom | Description |

| GET | `/emplois` | `emplois.index` | Liste des offres + carte |
| GET | `/emplois/{id}` | `emplois.show` | Fiche d'une offre |
| GET | `/emplois/{id}/postuler` | `candidatures.create` | Formulaire de candidature |
| POST | `/emplois/{id}/postuler` | `candidatures.store` | Soumettre une candidature |
| GET | `/admin/offres` | `admin.offres.index` | Admin — liste des offres |
| GET | `/admin/offres/create` | `admin.offres.create` | Admin — créer une offre |
| POST | `/admin/offres` | `admin.offres.store` | Admin — enregistrer une offre |
| GET | `/admin/offres/{id}/edit` | `admin.offres.edit` | Admin — modifier une offre |
| PUT | `/admin/offres/{id}` | `admin.offres.update` | Admin — enregistrer la modif |
| DELETE | `/admin/offres/{id}` | `admin.offres.destroy` | Admin — supprimer une offre |
| GET | `/admin/offres/{id}/candidatures` | `admin.offres.candidatures.index` | Admin — candidatures |

## Produit par

Isabelle Bruneau — Collège Multihexa, 2026
