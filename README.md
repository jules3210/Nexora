# Nexora — CRM d'entreprise

> Application web de gestion de la relation client développée avec Symfony 7.4. Centralisez vos clients, prospects, commandes, stock et équipes dans un tableau de bord analytique unifié.

---

## Présentation

Nexora est un CRM généraliste conçu pour accompagner les équipes commerciales et de gestion au quotidien. Il offre une vue consolidée de l'activité de l'entreprise : pipeline clients, suivi des commandes, gestion du stock, organisation des tâches et communication interne — le tout dans une interface sécurisée et multi-utilisateurs.

---

## Fonctionnalités

### Dashboard
- Indicateurs clés : nombre de clients, prospects, chiffre d'affaires total
- Graphique des ventes et du nombre de commandes sur 7 jours
- Graphique du panier moyen journalier
- Graphique des mouvements de stock (entrées / sorties) sur 9 semaines
- To-do list personnelle par jour et par utilisateur
- Affichage des derniers prospects ajoutés
- Historique des 4 dernières activités de l'utilisateur connecté

### Clients & Prospects
- Liste filtrée par nom, état (client / prospect) et entreprise
- Création avec étape de confirmation avant enregistrement
- Édition des informations de contact
- Historique des activités liées à chaque client

### Gestion des commandes
- Suivi des commandes par client
- Détail des lignes de commande
- Calcul du total par commande et global

### Stock
- Catalogue produits avec prix, stock actuel et seuil minimum
- Enregistrement des mouvements (entrées / sorties)
- Visualisation hebdomadaire des flux de stock

### Équipe & Employés
- Création de comptes employés avec génération automatique d'un mot de passe sécurisé
- Envoi automatique des identifiants par e-mail à la création
- Gestion des rôles et des accès

### Messagerie interne
- Système de conversations entre utilisateurs
- Gestion des participants par conversation

### Sécurité
- Authentification par e-mail / mot de passe (Symfony Security)
- Gestion des rôles utilisateurs
- Protection CSRF sur les formulaires (Stimulus)
- Comptes activables / désactivables

---

## Stack technique

| Catégorie | Technologie |
|---|---|
| Framework | Symfony 7.4 |
| Langage | PHP 8.2 |
| ORM | Doctrine ORM 3.x + Migrations |
| Base de données | MySQL |
| Frontend | Twig, HTML, CSS, JavaScript |
| Assets | Webpack Encore |
| Graphiques | Chart.js via UX ChartJS |
| JS interactif | Stimulus (Symfony UX) |
| Mailing | Symfony Mailer |
| Outils dev | Web Profiler, Maker Bundle |

---

## Structure du projet

```
nexora/
├── assets/              # JS/CSS sources (Webpack Encore)
├── config/              # Configuration Symfony (routes, sécurité, packages)
├── migrations/          # Migrations Doctrine
├── public/              # Point d'entrée web + assets compilés
├── src/
│   ├── Controller/      # Contrôleurs (Home, Client, Employee, Incident…)
│   ├── Entity/          # Entités Doctrine (User, Client, Commande, Produit…)
│   ├── Form/            # Formulaires Symfony
│   └── Repository/      # Requêtes base de données
└── templates/           # Vues Twig
```

---

## Prérequis

- PHP 8.2 ou supérieur
- Composer
- Node.js + npm
- MySQL
- Symfony CLI (recommandé)

---

## Installation

```bash
# Cloner le dépôt
git clone https://github.com/votre-utilisateur/nexora.git
cd nexora

# Installer les dépendances PHP
composer install

# Installer les dépendances JS
npm install

# Configurer l'environnement
cp .env .env.local
# Éditer .env.local avec vos identifiants de base de données et SMTP

# Créer la base de données et appliquer les migrations
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

# Compiler les assets
npm run build

# Lancer le serveur de développement
symfony server:start
```

---

## Équipe

Projet développé en équipe dans le cadre d'un projet professionnel.
