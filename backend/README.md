# Documentation - Backend API Laboratoire de Recherche
## IUT Fotso Victor de Bandjoun, Cameroun

---

## 📋 SOMMAIRE

1. [Présentation du projet](#présentation-du-projet)
2. [Architecture technique](#architecture-technique)
3. [Installation et déploiement](#installation-et-déploiement)
4. [Modèles de données](#modèles-de-données)
5. [Routes API](#routes-api)
6. [Sécurité](#sécurité)
7. [Guide d'utilisation](#guide-dutilisation)

---

## 🎯 PRÉSENTATION DU PROJET

Ce backend API permet la gestion complète du site web du laboratoire de recherche de l'IUT Fotso Victor. Il offre une interface RESTful pour :

- Gérer les profils des chercheurs
- Publier des publications scientifiques
- Suivre les projets de recherche
- Organiser des événements scientifiques
- Diffuser des actualités
- Gérer les partenaires institutionnels
- Animer une newsletter

### Public cible
- **Administrateurs** : Gestion complète du site
- **Éditeurs** : Création et modification de contenu
- **Chercheurs** : Gestion de leur profil et publications
- **Public** : Consultation du contenu publié

---

## 🏗️ ARCHITECTURE TECHNIQUE

### Stack technologique
- **Framework** : Laravel 10.x (PHP 8.1+)
- **Base de données** : MySQL 8.0+
- **Authentification** : JWT (tymon/jwt-auth)
- **Stockage fichiers** : Système de fichiers local
- **Serveur web** : Apache avec PHP-FPM
- **OS cible** : Ubuntu 22.04 LTS

### Structure du projet
```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/           # Contrôleurs API REST
│   │   │   └── Admin/         # Contrôleurs panel admin
│   │   └── Middleware/        # Middlewares personnalisés
│   └── Models/                # Modèles Eloquent
├── database/
│   └── migrations/            # Migrations de base de données
├── routes/
│   └── api.php                # Routes API
├── storage/
│   └── app/public/            # Fichiers uploadés
└── .env.example               # Variables d'environnement
```

---

## 🚀 INSTALLATION ET DÉPLOIEMENT

### Prérequis serveur
- PHP 8.1 ou supérieur
- MySQL 8.0 ou supérieur
- Composer
- Apache avec mod_rewrite activé
- Certificat SSL (Let's Encrypt recommandé)

### Étapes d'installation

#### 1. Cloner le projet
```bash
cd /var/www
git clone <repository-url> lab-recherche
cd lab-recherche/backend
```

#### 2. Installer les dépendances PHP
```bash
composer install --no-dev --optimize-autoloader
```

#### 3. Configurer l'environnement
```bash
cp .env.example .env
php artisan key:generate
```

#### 4. Modifier le fichier .env
```env
APP_NAME="Laboratoire IUT Fotso Victor"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=lab_recherche_db
DB_USERNAME=lab_user
DB_PASSWORD=<mot_de_passe_fort>

JWT_SECRET=<généré_automatiquement>
```

#### 5. Créer la base de données
```bash
mysql -u root -p
CREATE DATABASE lab_recherche_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'lab_user'@'localhost' IDENTIFIED BY '<mot_de_passe_fort>';
GRANT ALL PRIVILEGES ON lab_recherche_db.* TO 'lab_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### 6. Exécuter les migrations
```bash
php artisan migrate --force
```

#### 7. Configurer le stockage
```bash
php artisan storage:link
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

#### 8. Configurer Apache
Créer un fichier de virtualhost `/etc/apache2/sites-available/lab-recherche.conf` :

```apache
<VirtualHost *:80>
    ServerName votre-domaine.com
    ServerAlias www.votre-domaine.com
    DocumentRoot /var/www/lab-recherche/backend/public
    
    <Directory /var/www/lab-recherche/backend/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/lab-error.log
    CustomLog ${APACHE_LOG_DIR}/lab-access.log combined
</VirtualHost>
```

#### 9. Activer le site et SSL
```bash
a2ensite lab-recherche.conf
a2enmod rewrite
a2enmod ssl
systemctl restart apache2

# Installer Let's Encrypt
apt install certbot python3-certbot-apache
certbot --apache -d votre-domaine.com -d www.votre-domaine.com
```

---

## 📊 MODÈLES DE DONNÉES

### Utilisateur (users)
| Champ | Type | Description |
|-------|------|-------------|
| id | BIGINT | Identifiant unique |
| name | VARCHAR | Nom complet |
| email | VARCHAR | Email unique |
| password | VARCHAR | Mot de passe hashé |
| role | ENUM | ADMIN, EDITEUR, CHERCHEUR, LECTEUR |
| is_active | BOOLEAN | Statut du compte |
| last_login | DATETIME | Dernière connexion |

### Chercheur (chercheurs)
| Champ | Type | Description |
|-------|------|-------------|
| id | BIGINT | Identifiant unique |
| nom | VARCHAR | Nom de famille |
| prenom | VARCHAR | Prénom |
| grade | ENUM | Professeur, MCF, Doctorant, etc. |
| photo | VARCHAR | Chemin de la photo |
| biographie_fr | TEXT | Biographie en français |
| biographie_en | TEXT | Biographie en anglais |
| email_institutionnel | VARCHAR | Email professionnel |
| axe_de_recherche_id | BIGINT | FK vers axes_recherche |
| statut | BOOLEAN | Actif/Inactif |

### Publication (publications)
| Champ | Type | Description |
|-------|------|-------------|
| id | BIGINT | Identifiant unique |
| titre_fr/en | VARCHAR | Titre bilingue |
| resume_fr/en | TEXT | Résumé bilingue |
| annee | INT | Année de publication |
| type | ENUM | Article, Thèse, Conférence, Rapport |
| fichier_pdf | VARCHAR | Chemin du PDF |
| lien_doi | VARCHAR | DOI ou URL externe |
| visible | BOOLEAN | Visibilité publique |

### Projet (projets)
| Champ | Type | Description |
|-------|------|-------------|
| id | BIGINT | Identifiant unique |
| titre_fr/en | VARCHAR | Titre bilingue |
| date_debut | DATE | Date de début |
| date_fin | DATE | Date de fin |
| statut | ENUM | En cours, Terminé, À venir |
| budget | DECIMAL | Budget du projet |

### Événement (evenements)
| Champ | Type | Description |
|-------|------|-------------|
| id | BIGINT | Identifiant unique |
| titre_fr/en | VARCHAR | Titre bilingue |
| type | ENUM | Séminaire, Atelier, Conférence |
| date_debut | DATETIME | Début de l'événement |
| archive | BOOLEAN | Archivage automatique |

---

## 🔌 ROUTES API

### Authentification
| Méthode | Endpoint | Description | Auth |
|---------|----------|-------------|------|
| POST | `/api/auth/login` | Connexion | Non |
| POST | `/api/auth/logout` | Déconnexion | Oui |
| POST | `/api/auth/refresh` | Rafraîchir token | Oui |
| GET | `/api/auth/me` | Profil utilisateur | Oui |
| PUT | `/api/auth/password` | Changer mot de passe | Oui |

### Chercheurs
| Méthode | Endpoint | Description | Rôle |
|---------|----------|-------------|------|
| GET | `/api/chercheurs` | Liste chercheurs | Public |
| GET | `/api/chercheurs/{id}` | Détail chercheur | Public |
| POST | `/api/chercheurs` | Créer chercheur | ADMIN, EDITEUR |
| PUT | `/api/chercheurs/{id}` | Modifier chercheur | ADMIN, EDITEUR |
| DELETE | `/api/chercheurs/{id}` | Supprimer chercheur | ADMIN |

### Publications
| Méthode | Endpoint | Description | Rôle |
|---------|----------|-------------|------|
| GET | `/api/publications` | Liste publications | Public |
| GET | `/api/publications/{id}` | Détail publication | Public |
| GET | `/api/publications/search` | Recherche | Public |
| POST | `/api/publications` | Créer publication | ADMIN, EDITEUR |
| PUT | `/api/publications/{id}` | Modifier publication | ADMIN, EDITEUR |
| DELETE | `/api/publications/{id}` | Supprimer publication | ADMIN |

### Recherche globale
```
GET /api/search?q=mot_clé&type=all|publication|chercheur|projet
```

---

## 🔒 SÉCURITÉ

### Mesures implémentées

1. **Authentification JWT**
   - Token d'accès : 15 minutes
   - Token de rafraîchissement : 7 jours
   - Blacklist des tokens révoqués

2. **Contrôle d'accès par rôle (RBAC)**
   - ADMIN : Accès total
   - EDITEUR : Création/modification contenu
   - CHERCHEUR : Profil personnel uniquement
   - LECTEUR : Lecture seule

3. **Protection des fichiers**
   - Upload limité par type et taille
   - Stockage hors racine web
   - URLs signées pour téléchargements

4. **Rate Limiting**
   - 60 requêtes/minute sur l'API
   - 5 tentatives de connexion/minute

5. **HTTPS obligatoire**
   - Redirection HTTP → HTTPS
   - Certificat SSL Let's Encrypt

### Checklist de sécurité

- [x] Mots de passe hashés (bcrypt)
- [x] Protection CSRF
- [x] Validation des entrées
- [x] Échappement des sorties
- [x] Logs d'erreurs
- [x] Headers de sécurité HTTP
- [x] CORS configuré

---

## 📖 GUIDE D'UTILISATION

### Premier administrateur

Après installation, créer le premier administrateur :

```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'Admin Principal',
    'email' => 'admin@iut-fotso.cm',
    'password' => Hash::make('MotDePasseSecure123!'),
    'role' => 'ADMIN',
    'is_active' => true
]);
```

### Exemples de requêtes API

#### Connexion
```bash
curl -X POST https://api.iut-fotso.cm/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@iut-fotso.cm","password":"MotDePasseSecure123!"}'
```

#### Récupérer les chercheurs
```bash
curl -X GET https://api.iut-fotso.cm/api/chercheurs \
  -H "Accept: application/json"
```

#### Créer une publication (authentifié)
```bash
curl -X POST https://api.iut-fotso.cm/api/publications \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "titre_fr": "Titre de la publication",
    "annee": 2024,
    "type": "Article",
    "visible": true
  }'
```

---

## 📞 SUPPORT

Pour toute question ou problème :
- Email : support@iut-fotso.cm
- Documentation complète : /docs/

---

*Document généré pour le Laboratoire de Recherche - IUT Fotso Victor de Bandjoun*
*Dernière mise à jour : 2024*
