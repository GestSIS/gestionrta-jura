# GestionRTA Jura

Application de gestion RTA pour le Jura.

## 🔗 Accès rapide

### URLs de l'application

- **Frontend** : http://localhost:9090
- **API Backend** : http://localhost:9091
- **Documentation** : http://localhost:9092

### Identifiants de connexion

> ⚠️ **Identifiants par dev local**

**Compte Administrateur**
- **Email** : admin@jura.ch
- **Mot de passe** : 123456

**Compte Utilisateur**
- **Email** : sis@jura.ch
- **Mot de passe** : 123456

## 📋 Prérequis

- Docker et Docker Compose
- Git

## 🚀 Lancement de l'application en local

### 1. Cloner le projet

```bash
git clone <url-du-repo>
cd gestionrta-jura
```

### 2. Configuration du backend (Laravel)

Créez le fichier `.env.docker` dans le dossier `backend/` :

```bash
cp backend/.env.example backend/.env.docker
```

Modifiez les paramètres de connexion à la base de données si nécessaire :

```env
DB_CONNECTION=mysql
DB_HOST=rta-db
DB_PORT=3306
DB_DATABASE=rta
DB_USERNAME=rta
DB_PASSWORD=pwd
```

### 3. Démarrer l'application

```bash
docker-compose up -d
```

Cette commande va :
- Construire et démarrer tous les services
- Installer les dépendances backend (Composer)
- Installer les dépendances frontend (Yarn)
- Démarrer les serveurs de développement

### 4. Accéder à l'application

- **Frontend** : http://localhost:9090
- **API Backend** : http://localhost:9091
- **Documentation** : http://localhost:9092

### 5. Initialiser la base de données (première fois)

Si vous lancez l'application pour la première fois, vous devrez exécuter les migrations et seeders :

```bash
docker exec -it rta-api php artisan migrate:fresh --seed
```

## 🛠️ Commandes utiles

### Voir les logs

```bash
# Tous les services
docker-compose logs -f

# Un service spécifique
docker-compose logs -f rta-app
docker-compose logs -f rta-api
docker-compose logs -f rta-db
```

### Arrêter l'application

```bash
docker-compose down
```

### Redémarrer un service

```bash
docker-compose restart rta-app
docker-compose restart rta-api
```

### Accéder au terminal d'un conteneur

```bash
# Backend
docker exec -it rta-api bash

# Frontend
docker exec -it rta-app sh

# Base de données
docker exec -it rta-db mysql -u rta -p
```

## 📦 Structure du projet

- `backend/` - Application Laravel (PHP 8.4)
- `frontend/` - Application Vue.js 3
- `doc/` - Documentation (Retype)
- `docker-compose.yaml` - Configuration Docker

## 🔧 Technologies

- **Backend** : Laravel 12, PHP 8.4
- **Frontend** : Vue.js 3, Bootstrap 5, Vite
- **Base de données** : MySQL 8.3
- **Documentation** : Retype

## 📝 Licence

AGPL-3.0
