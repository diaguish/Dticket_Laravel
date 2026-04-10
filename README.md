# dTicket — Application de gestion de tickets

dTicket est une application web de gestion de tickets et de suivi de temps, développée avec Laravel. Elle permet à une agence de gérer ses projets clients, d'assigner des tickets à des collaborateurs, et de suivre le temps passé sur chaque tâche.

---

## Stack technique

- **Backend** : Laravel 10 + Breeze (authentification)
- **Frontend** : Blade (vues serveur), CSS custom, JavaScript (fetch API)
- **Base de données** : MySQL (MariaDB 10.4) via XAMPP, port 3308
- **Assets** : Vite
- **Police** : Figtree (Google Fonts)

---

## Installation

### Prérequis
- PHP 8.1+
- Composer
- Node.js + npm
- XAMPP avec MySQL sur le port 3308

### Étapes

```bash
# 1. Cloner le projet
git clone https://github.com/ton-repo/dticket.git
cd dticket

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances JS
npm install

# 4. Copier le fichier d'environnement
cp .env.example .env

# 5. Générer la clé d'application
php artisan key:generate
```

### Configuration `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3308
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### Lancer les migrations

```bash
php artisan migrate
```

### Créer le compte admin

```bash
php artisan tinker
```

```php
App\Models\User::create([
    'name'     => 'Admin',
    'email'    => 'admin@dticket.com',
    'password' => bcrypt('password123'),
    'role'     => 'admin',
]);
```

### Lancer le projet

```bash
# Terminal 1 — serveur Laravel
php artisan serve

# Terminal 2 — assets Vite
npm run dev
```

Accès : [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## Structure de la base de données

### Table `users`
| Colonne | Type | Description |
|---|---|---|
| id | bigint | Clé primaire |
| name | varchar | Nom complet |
| email | varchar | Email unique |
| password | varchar | Mot de passe hashé |
| role | enum | `admin`, `client`, `collaborateur` |
| company_name | varchar | Nom de l'entreprise (optionnel) |
| phone | varchar | Téléphone (optionnel) |

### Table `projects`
| Colonne | Type | Description |
|---|---|---|
| id | bigint | Clé primaire |
| client_id | bigint | Clé étrangère → users |
| name | varchar | Nom du projet |
| description | text | Description (optionnel) |
| status | enum | `actif`, `archive` |

### Table `tickets`
| Colonne | Type | Description |
|---|---|---|
| id | bigint | Clé primaire |
| project_id | bigint | Clé étrangère → projects |
| assigned_to_user_id | bigint | Collaborateur assigné (optionnel) |
| created_by_user_id | bigint | Créateur du ticket |
| title | varchar | Titre |
| description | text | Description (optionnel) |
| status | enum | `Nouveau`, `Assigné`, `En cours`, `En test` |
| priority | enum | `Low`, `Medium`, `Urgent` |
| billing_type | enum | `Inclus`, `Facturable` |
| estimated_minutes | integer | Temps estimé en minutes (optionnel) |

### Table `time_entries`
| Colonne | Type | Description |
|---|---|---|
| id | bigint | Clé primaire |
| ticket_id | bigint | Clé étrangère → tickets |
| user_id | bigint | Collaborateur qui a saisi |
| work_date | date | Date du travail |
| minutes | integer | Durée en minutes |
| comment | text | Description du travail (optionnel) |

### Relations
```
User ──< Project         (un client a plusieurs projets)
Project ──< Ticket       (un projet a plusieurs tickets)
User ──< Ticket          (un collaborateur a plusieurs tickets assignés)
Ticket ──< TimeEntry     (un ticket a plusieurs saisies de temps)
User ──< TimeEntry       (un collaborateur a plusieurs saisies de temps)
```

---

## Les rôles

### Admin
- Accès complet à toute l'application
- Crée et gère les projets (en choisissant le client)
- Crée et assigne les tickets aux collaborateurs
- Consulte tous les temps saisis
- Accède aux listes clients et collaborateurs

### Client
- Voit uniquement ses propres projets et tickets
- Consulte le détail des tickets de ses projets
- Ne peut pas créer ni modifier de tickets

### Collaborateur
- Voit uniquement les tickets qui lui sont assignés
- Peut changer le statut d'un ticket :
  - `Assigné` → `En cours` (quand il commence)
  - `En cours` → `En test` (quand il a terminé)
- Saisit son temps de travail sur chaque ticket
- Peut supprimer ses propres saisies de temps

---

## Fonctionnalités

### Gestion des projets
- Création d'un projet avec sélection du client
- Statut actif / archivé
- Vue détaillée avec liste des tickets chargée via API

### Gestion des tickets
- Création avec : titre, description, projet, assignation, statut, priorité, facturation, temps estimé
- Suivi du statut en temps réel par le collaborateur
- Redirection intelligente vers le projet d'origine après création

### Saisie de temps (Time Entries)
- Le collaborateur saisit : date, durée en minutes, description du travail
- Total des minutes affiché sur la page ticket
- Suppression possible par le créateur de la saisie ou l'admin

### Authentification
- Inscription avec choix du rôle (client ou collaborateur)
- Connexion par session (Laravel Breeze)
- Page paramètres : modification du profil, changement de mot de passe, suppression du compte

### API REST
Les routes API retournent du JSON et sont accessibles via session :

| Méthode | URL | Description |
|---|---|---|
| GET | `/api/tickets` | Liste tous les tickets |
| GET | `/api/tickets/{id}` | Détail d'un ticket |
| GET | `/api/projects/{id}/tickets` | Tickets d'un projet |

Exemple de réponse `/api/projects/1/tickets` :
```json
{
  "projet": "Site Web e-commerce",
  "tickets": [
    {
      "id": 1,
      "title": "Architecture",
      "status": "En cours",
      "priority": "Urgent",
      "assigne_a": "Collaborateur Naby"
    }
  ]
}
```

---

## Structure des fichiers

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/TicketApiController.php
│   │   ├── Auth/RegisteredUserController.php
│   │   ├── AdminController.php
│   │   ├── DashboardController.php
│   │   ├── ProfileController.php
│   │   ├── ProjectController.php
│   │   ├── TicketController.php
│   │   └── TimeEntryController.php
│   └── Middleware/
│       └── RoleMiddleware.php
├── Models/
│   ├── User.php
│   ├── Project.php
│   ├── Ticket.php
│   └── TimeEntry.php
resources/views/
├── layouts/app.blade.php
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── dashboard/
│   ├── admin.blade.php
│   ├── client.blade.php
│   └── collaborateur.blade.php
├── projects/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
├── tickets/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
└── profile/
    └── edit.blade.php
routes/
├── web.php
└── api.php
```

---

## Design

Palette de couleurs personnalisée :

| Nom | Couleur | Usage |
|---|---|---|
| `--tropical-rain` | `#008471` | Couleur principale, boutons primaires |
| `--tomato-jam` | `#C45F3F` | Erreurs, urgent, danger |
| `--autumn-lavender` | `#D1CAEA` | Accents, boutons secondaires |
| `--airplane-view` | `#B0B0E8` | Badge "Assigné" |
| `--limeade` | `#D6D35F` | Badge "En test" |
| `--pure-sun` | `#F5E642` | Badge "En cours" |
| `--peony-bundle` | `#FFC0C0` | Badge "Nouveau", Medium |
| `--bg` | `#F9F8F6` | Fond de page |

Style : minimaliste épuré, cards avec ombre légère, badges colorés, boutons en forme de pilule (`border-radius: 999px`), police Figtree.

---

## Auteur

Projet développé dans le cadre d'un cours de développement web Laravel.