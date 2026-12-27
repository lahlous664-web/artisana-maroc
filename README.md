# Artisana Maroc

Plateforme e-commerce dédiée à l'artisanat marocain, construite avec Laravel 11. Permet aux artisans de créer leur boutique en ligne, gérer leurs produits, et recevoir des commandes directement des clients — sans intermédiaire ni commission.

🇲🇦 **Bilingue FR / AR** avec support RTL natif  
🔐 **Authentification hybride** (Laravel + Firebase)  
🚀 **Déploiement automatisé** avec `bootstrap.sh` + Cloudflare Tunnel  
📱 **Responsive mobile-first**, audit `ov=0`

---

## 📸 Aperçu

| Page | Description |
|------|-------------|
| **Accueil** | Hero, catégories vedettes, sélection du moment |
| **Explorer** | Catalogue avec filtres (catégorie, ville, prix) |
| **Fiche produit** | Détail produit, contact direct (WhatsApp / Téléphone / Email) |
| **Profil artisan** | Vitrine publique avec bannière, avatar, créations |
| **Espace vendeur** | Dashboard, gestion produits, profil, assistance |

---

## ✨ Fonctionnalités

### Pour les clients (visiteurs & connectés)
- 🔍 Navigation par catégorie, ville, plage de prix
- 🔎 Recherche en temps réel (live search)
- 📄 Fiche produit détaillée avec produits associés
- 👤 Profil public des artisans avec coordonnées
- 💬 Contact direct : WhatsApp, téléphone, e-mail (tracé en base)
- 🌐 Bascule FR ↔ AR avec RTL natif
- 🔐 Inscription / connexion (compte client)

### Pour les artisans (vendeurs)
- 🏪 Création de boutique en ligne (nom atelier, spécialité, ville, bio)
- 📦 CRUD complet des produits (ajouter, modifier, supprimer)
- 🖼️ Upload de photos produits (JPG/PNG, 4 Mo max)
- 📊 Tableau de bord avec KPI (produits publiés, vues, contacts reçus)
- ✅ Badge "Profil vérifié"
- ❓ Centre d'assistance (FAQ)

### Technique
- 🟢 Laravel 11 + PHP 8.3 + MariaDB
- 🔥 Firebase Auth (téléphone / WhatsApp) + Laravel (email)
- 🎨 CSS Vanilla (pas de framework CSS), design system propre
- ⚡ Blade templates, rendu côté serveur (SEO-friendly)
- 📦 Migrations + Seeders (données de démo incluses)
- 🚀 Script `bootstrap.sh` pour déploiement idempotent sur Ubuntu
- ☁️ Cloudflare Tunnel (HTTPS, WAF, sans IP publique)
- 📱 Responsive mobile-first, accessible (skip link, focus-visible)

---

## 🛠️ Stack technique

| Couche | Technologie | Rôle |
|--------|-------------|------|
| Backend | Laravel 11, PHP 8.3 | Routing, ORM, auth, validation, mail |
| Base de données | MariaDB 10.11 | Utilisateurs, produits, catégories, contacts |
| Frontend | Blade, CSS Vanilla, JS Vanilla | Rendu UI, interactivité légère |
| Auth | Firebase Auth + Laravel | Connexion téléphone/email, OTP |
| Déploiement | Nginx, PHP-FPM, Cloudflare Tunnel | Serveur web, HTTPS, WAF |
| Tests | Pest PHP, Playwright | Tests unitaires, E2E, audit mobile |

---

## 📦 Installation en local

### Prérequis
- PHP 8.3+
- Composer
- MariaDB / MySQL
- Node.js & npm (pour Vite, optionnel)

### Étapes

```bash
# 1. Cloner le repo
git clone https://github.com/VOTRE-USERNAME/artisana-maroc.git
cd artisana-maroc

# 2. Installer les dépendances PHP
composer install

# 3. Copier le fichier d'environnement
cp .env.example .env

# 4. Générer la clé d'application
php artisan key:generate

# 5. Configurer la base de données dans .env
# DB_DATABASE=artisana_maroc
# DB_USERNAME=votre_user
# DB_PASSWORD=votre_mot_de_passe

# 6. Lancer les migrations et les seeders
php artisan migrate --seed

# 7. Lier le stockage public
php artisan storage:link

# 8. Lancer le serveur de développement
php artisan serve
```

L'application sera accessible sur `http://localhost:8000`.

### Comptes de démo (après seeder)

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Client | bouchra.mallouk@example.com | demo1234 |
| Vendeur | youssef.atelier@example.com | demo1234 |
| Vendeur | fatima.poterie@example.com | demo1234 |
| Vendeur | hassan.tapis@example.com | demo1234 |
| Vendeur | karim.bijoux@example.com | demo1234 |
| Vendeur | salima.zellige@example.com | demo1234 |

---

## 🗄️ Base de données

Tables principales :
- `users` — Clients et vendeurs (rôle `client` / `vendeur`)
- `categories` — Catégories de produits (Poterie, Tapis, Maroquinerie, Zellige, Bijoux, Décoration)
- `products` — Produits des artisans
- `contact_events` — Contacts clients → artisans (WhatsApp, téléphone, email)

Pour regénérer les données de démo :
```bash
php artisan migrate:fresh --seed
```

---

## 🔐 Authentification

Le projet utilise une authentification **hybride** :

- **Laravel** : inscription/connexion email + mot de passe, sessions
- **Firebase** : connexion par téléphone / WhatsApp, réinitialisation de mot de passe

Les routes d'authentification sont protégées par le middleware `guest` (invité) ou `auth` (connecté). L'espace vendeur est réservé aux utilisateurs ayant le rôle `vendeur` via le middleware `EnsureVendeur`.

---

## 🚀 Déploiement en production

Le projet inclut un script `bootstrap.sh` qui provisionne entièrement un serveur Ubuntu :

```bash
# Sur le serveur cible (Ubuntu 22.04+)
sudo ./bootstrap.sh
```

Le script installe et configure :
- Nginx + PHP-FPM 8.3
- MariaDB (base de données + utilisateur)
- Déploiement du code Laravel
- `key:generate`, `storage:link`, `migrate --force`, `db:seed --force`
- Cloudflare Tunnel (HTTPS, certificats TLS gérés, WAF)

Déploiement idempotent : relançable sans casser l'existant.

---

## 🧪 Tests

```bash
# Tests unitaires et d'intégration (Pest)
./vendor/bin/pest

# Audit mobile (Playwright)
npx playwright test
```

---

## 📁 Structure du projet

```
artisana-maroc/
├── app/
│   ├── Http/Controllers/    # Contrôleurs (Auth, Seller, Product, Catalog, etc.)
│   ├── Models/              # Modèles Eloquent (User, Product, Category, ContactEvent)
│   ├── Middleware/          # EnsureVendeur, Localization, etc.
│   └── Support/helpers.php  # Helpers personnalisés
├── database/
│   ├── migrations/          # Schéma de base de données
│   └── seeders/             # Données de démo (8 produits, 6 artisans, 1 client)
├── resources/
│   ├── views/               # Vues Blade (accueil, explorer, produit, artisan, seller, auth)
│   ├── css/app.css          # Design system (Bordeaux / Slate / Cream)
│   └── js/app.js            # JavaScript vanilla
├── routes/
│   └── web.php              # Routes nommées (publique, auth, vendeur, API)
├── public/assets/           # Assets compilés (CSS, JS, Firebase)
└── bootstrap.sh             # Script de déploiement automatisé
```

---

## 🤝 Contribution

Les contributions sont les bienvenues ! Pour contribuer :

1. Forkez le repository
2. Créez une branche (`git checkout -b feature/ma-fonctionnalite`)
3. Commitez vos changements (`git commit -m 'feat: ajoute ma fonctionnalite'`)
4. Poussez la branche (`git push origin feature/ma-fonctionnalite`)
5. Ouvrez une Pull Request

Merci de respecter la charte graphique (Bordeaux `#5C232E`, Slate `#1E4363`, Cream `#FAF8F5`) et le design mobile-first.

---

## 📄 License

Ce projet est sous licence [MIT](LICENSE).

---

## 📞 Contact

- **Auteur :** Bouchra Mallouk
- **Email :** bouchra.mallouk@example.com
- **Projet :** Artisana Maroc — L'Art du Fait Main

---

<p align="center">
  <b>Fait avec ❤️ pour l'artisanat marocain</b>
</p>