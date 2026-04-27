# Task API — Backend Laravel 12

API REST complète pour la gestion de tâches personnelles.
Construite avec **Laravel 12** et **Laravel Sanctum** pour l'authentification par token.

---

## Technologies

- PHP 8.2+
- Laravel 12
- Laravel Sanctum (authentification Bearer token)
- SQLite (base de données)

---

## Installation

```bash
# 1. Cloner le projet
git clone https://github.com/VOTRE_USERNAME/task-api-backend.git
cd task-api-backend

# 2. Installer les dépendances PHP
composer install

# 3. Copier le fichier d'environnement
cp .env.example .env

# 4. Générer la clé de l'application
php artisan key:generate

# 5. Créer la base de données et lancer les migrations
touch database/database.sqlite
php artisan migrate

# 6. Lancer le serveur
php artisan serve
```

L'API sera disponible sur : `http://127.0.0.1:8000`

---

## Endpoints

### Authentification (sans token)

| Méthode |      URL      |           Description         |
|---------|---------------|-------------------------------|
|  POST   |`/api/register`| Créer un compte               |
|  POST   | `/api/login`  | Se connecter, reçoit un token |

### Tâches (token Bearer requis)

| Méthode |      URL        | Description        |
|---------|-----------------|--------------------|
|  POST   |`/api/logout`    | Révoquer le token  |
|  GET    |`/api/tasks`     | Lister ses tâches  |
|  POST   |`/api/tasks`     | Créer une tâche    |
|  PUT    |`/api/tasks/{id}`| Modifier une tâche |
|  DELETE |`/api/tasks/{id}`| Supprimer une tâche|

---

## Exemples de requêtes

### Register
```json
POST /api/register
{
  "name": "Alice Dupont",
  "email": "alice@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

### Login
```json
POST /api/login
{
  "email": "alice@example.com",
  "password": "password123"
}
```

Réponse :
```json
{
  "user": { "id": 1, "name": "Alice Dupont", "email": "alice@example.com" },
  "access_token": "1|abc123...",
  "token_type": "Bearer"
}
```

### Créer une tâche
```json
POST /api/tasks
Authorization: Bearer 1|abc123...

{
  "title": "Finir le rapport",
  "description": "Rapport Q3 à envoyer vendredi"
}
```

---

## Structure du projet

```
app/
├── Http/Controllers/
│   ├── AuthController.php   ← Register, Login, Logout
│   └── TaskController.php   ← CRUD des tâches
└── Models/
    ├── User.php             ← Modèle utilisateur
    └── Task.php             ← Modèle tâche

routes/
└── api.php                  ← Toutes les routes API

database/migrations/
└── create_tasks_table.php   ← Structure de la table
```

---

## Auteur

Projet réalisé avec Laravel 12 — 2026