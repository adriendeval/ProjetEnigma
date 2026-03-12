# ProjetEnigma

Jeu d'énigmes pédagogique sur l'Intelligence Artificielle pour des élèves de 3ème, lors d'une journée de découverte du BTS SIO.

## 🎯 Fonctionnalités

### Pour les élèves (sans connexion requise)
- **Création d'équipe** : Choisir un nom et un avatar (emoji)
- **Salle d'attente** : Mise à jour automatique toutes les 5 secondes
- **Jeu d'énigmes** : Questions/réponses textuelles avec indice optionnel
- **Code final** : Code secret remis par le prof pour valider le score
- **Page de félicitations** : Classement + explication sur la machine Enigma d'Alan Turing

### Pour les professeurs (connexion requise)
- **Tableau de bord** : Suivi en temps réel des équipes (progression, statut)
- **Lancer / Arrêter / Réinitialiser** la partie en un clic
- **Gestion des énigmes** : Créer, modifier, activer/désactiver, supprimer
- **Paramètres** : Titre du jeu, message d'accueil, code secret final

## 🛠️ Technologies

- **Backend** : Symfony 7.4 (PHP 8.2+)
- **Base de données** : SQLite (aucun serveur requis)
- **Frontend** : Twig + [PicoCSS](https://picocss.com) (via CDN)
- **JavaScript** : Vanilla JS minimal (polling toutes les 5/10 secondes)

> **Pourquoi SQLite ?** Pour cet usage (session de 30-40 min, ~20 équipes max en réseau local), SQLite est parfait : aucune configuration de serveur, fichier unique, et largement suffisant en termes de performances et de sécurité.

## 📋 Prérequis

- PHP 8.2 ou supérieur (avec extension `pdo_sqlite`)
- Composer

## 🚀 Installation

### 1. Cloner le projet

```bash
git clone https://github.com/adriendeval/ProjetEnigma.git
cd ProjetEnigma
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Créer la base de données et charger les données initiales

```bash
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console doctrine:fixtures:load --no-interaction
```

Cela créera :
- Un compte professeur : `prof@enigma.fr` / `prof123`
- 5 énigmes de démonstration sur le thème IA & Alan Turing
- Le code secret par défaut : `3NiGMA`

### 4. Lancer le serveur de développement

```bash
php -S localhost:8000 -t public
```

Accédez à l'application sur `http://localhost:8000`

## 📖 Utilisation

### Côté élèves

1. Visitez `/` pour créer une équipe (nom + avatar)
2. Attendez sur la page de salle d'attente
3. Une fois la partie lancée, résolvez les énigmes une par une
4. Demandez le code secret au professeur et entrez-le pour valider votre rang
5. Lisez la page de félicitations sur la machine Enigma !

### Côté professeur

1. Connectez-vous sur `/login` avec `prof@enigma.fr` / `prof123`
2. Configurez vos énigmes via `/admin/enigmas` (activer/désactiver selon le temps disponible)
3. Modifiez les paramètres du jeu (titre, message, code) via `/admin/settings`
4. Lancez la partie depuis le tableau de bord `/admin`
5. Suivez la progression des équipes, actualisez manuellement ou auto toutes les 10s

## 📁 Structure du projet

```
ProjetEnigma/
├── config/               # Configuration Symfony
├── migrations/           # Migrations de base de données
├── public/               # Fichiers publics (index.php, images)
├── src/
│   ├── Controller/       # HomeController, AdminController, SecurityController
│   ├── Entity/           # User, Game, Enigma, Team
│   ├── Repository/       # Repositories Doctrine
│   └── DataFixtures/     # Données initiales
├── templates/
│   ├── admin/            # Dashboard, énigmes, paramètres
│   ├── home/             # Accueil, salle d'attente
│   ├── play/             # Énigmes, finish, félicitations
│   ├── security/         # Login
│   └── base.html.twig    # Template de base (PicoCSS)
└── var/data.db           # Base de données SQLite
```

## 🗄️ Schéma de la base de données

| Table    | Description |
|----------|-------------|
| `user`   | Comptes professeurs (email, mot de passe, rôle ROLE_ADMIN) |
| `game`   | Configuration de la partie (titre, message, code, statut) |
| `enigma` | Énigmes (titre, consigne, réponse, indice, ordre, actif) |
| `team`   | Équipes d'élèves (nom, avatar, progression, position finale) |

## 🔐 Sécurité

- Les élèves ne se connectent jamais (équipe identifiée par session PHP)
- Les professeurs ont des comptes protégés avec `ROLE_ADMIN`
- Toutes les routes `/admin/*` sont protégées par le pare-feu Symfony
- Mots de passe hashés avec bcrypt (auto)
- Protection CSRF sur le formulaire de connexion

## 📝 Commandes utiles

```bash
# Exécuter les migrations
php bin/console doctrine:migrations:migrate

# Charger les données initiales
php bin/console doctrine:fixtures:load

# Vider le cache
php bin/console cache:clear

# Lister les routes
php bin/console debug:router
```

## 🆘 Support

Pour toute question, vérifiez les logs Symfony dans `var/log/dev.log`.
