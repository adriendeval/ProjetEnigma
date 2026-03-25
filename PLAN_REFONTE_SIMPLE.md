# Plan de Refonte Simple - Projet Enigma

## Vue d'ensemble

Recréer le projet Enigma de façon plus simple et maintenable, avec un périmètre réduit aux fonctionnalités essentielles et une architecture épurée.

**Durée estimée**: 4 semaines (en parallèle d'autres activités)  
**Langue**: HTML/CSS/JS/PHP français, interfaces francophones

---

## 1. Périmètre MVP (Minimum Viable Product)

### ✅ Inclus dans le MVP

- **Flux élève**
  - Création d'équipe (nom + avatar)
  - Page d'attente avant lancement
  - Règles du jeu
  - Énigmes progressives (1→2→3...)
  - Validation des réponses
  - Code final pour terminer
  - Affichage du résultat et temps réalisé

- **Flux admin**
  - Authentification admin (login/logout)
  - Gestion des thèmes (créer, modifier)
  - Gestion des énigmes (ajouter, modifier, supprimer)
  - Lancement d'une session de jeu
  - Suivi du classement en direct
  - Arrêt de la session

- **Types d'énigmes**
  - Photo pair (identifier la vraie photo)
  - Timeline (classer par ordre chronologique)
  - MCQ (questions à choix multiples)

- **Fonctionnalités transversales**
  - Chronomètre global (25 min par défaut)
  - Classement basé sur l'heure de fin
  - Données de démo (fixtures)

### ❌ Hors MVP (phase 2+)

- Temps réel WebSocket
- Gestion de plusieurs sessions simultanées
- Historique détaillé des parties
- Statistiques élèves
- Édition en ligne de JSON
- Droits granulaires (prof / admin)
- Thème personnalisable
- Vidéos/animations complexes

---

## 2. Stack Technique (Minimaliste)

| Composant | Choix | Raison |
|-----------|-------|--------|
| **Backend** | Symfony 7 (PHP 8.3) | Simple, stable, bien documenté |
| **Frontend** | Twig + CSS Tailwind | Pas de build step, pas de dépendance lourde |
| **JS** | Vanilla JS + Sortable.js | Juste assez pour le drag&drop timelines |
| **Base données** | MySQL 8.0 | Standard, simple à maintenir |
| **Déploiement dev** | PHP serveur intégré + Docker compose pour MySQL | Zéro config externe |

**Pas de**: Vue/React, webpack, npm complexe, microservices

---

## 3. Modèle de Données

```sql
Users (admin seulement)
├─ id, email, password, role

Games (thèmes)
├─ id, title, welcomeMsg, welcomeImg, createdAt

Enigmas
├─ id, gameId, order, title, type, instruction, data (JSON)

Types
├─ id, label (photo/timeline/mcq)

Settings
├─ id, gameDuration (min)

Sessions
├─ id, gameId, startedAt, endedAt, code (code final)

Teams
├─ id, name, avatarId, status (waiting/playing/finished)

TeamProgress
├─ id, teamId, sessionId, currentEnigmaOrder, finishedAt, position

Avatars
├─ id, filename
```

**Stockage JSON dans `Enigmas.data`**
```json
// Type 'photo'
{
  "pairs": [
    {"id": 0, "image1": "file1.jpg", "image2": "file2.jpg", "correct": 0}
  ]
}

// Type 'timeline'
{
  "items": [
    {"id": 1, "text": "Événement 1", "date": "2020"},
    {"id": 2, "text": "Événement 2", "date": "2021"}
  ]
}

// Type 'mcq'
{
  "questions": [
    {"question": "Q?", "answers": ["A", "B", "C"], "correct": 1}
  ]
}
```

---

## 4. Routes & Pages (Flux Simple)

### 4.1 Routes Publiques (Élèves)

| Route | Méthode | Page | Action |
|-------|---------|------|--------|
| `/` | GET | home | Créer/rejoindre équipe |
| `/waiting/{teamId}` | GET | waiting | Attendre lancement |
| `/play` | GET | rules | Lire les règles |
| `/play/enigma/{order}` | GET | enigma | Afficher énigme |
| `/api/validate-enigma` | POST | - | Valider réponse (JSON) |
| `/play/finish` | GET | finish | Code final |
| `/api/validate-code` | POST | - | Vérifier code (JSON) |
| `/result/{teamId}` | GET | result | Voir son résultat |

### 4.2 Routes Admin

| Route | Méthode | Page | Action |
|-------|---------|------|--------|
| `/login` | GET/POST | login | Authentication |
| `/logout` | GET | - | Logout |
| `/admin` | GET | dashboard | Tableaux de bord |
| `/admin/games` | GET | games/list | Lister les thèmes |
| `/admin/games/create` | GET/POST | games/form | Créer thème |
| `/admin/games/{id}/edit` | GET/POST | games/form | Modifier thème |
| `/admin/games/{id}/delete` | POST | - | Supprimer thème |
| `/admin/enigmas` | GET | enigmas/list | Lister énigmes |
| `/admin/enigmas/create` | GET/POST | enigmas/form | Créer énigma |
| `/admin/enigmas/{id}/edit` | GET/POST | enigmas/form | Modifier énigma |
| `/admin/enigmas/{id}/delete` | POST | - | Supprimer énigma |
| `/admin/session` | GET | session/index | Gérer session |
| `/admin/session/start` | POST | - | Lancer partie |
| `/admin/session/stop` | POST | - | Arrêter partie |
| `/api/teams-progress` | GET | - | Refresh classement (JSON) |

**Règle simple**: pas de pagination, pas de filtres au MVP, juste lister tout.

---

## 5. Incréments de développement

### **Incrément 1: Fondation (Jours 1-3)**
✅ Génère : structure Symfony, migrations, entités, fixtures simples

- [ ] Créer projet Symfony (make:project)
- [ ] Modèle de données (entités + migrations)
- [ ] Chargement des fixtures (avatars, types)
- [ ] Routes admin: login/logout + CRUD games
- [ ] CRUD enigmas (juste CRUD, pas de validation spéciale)
- [ ] Template base + CSS minimal (Tailwind CDN)

**Contrôle**: admin peut créer/modifier/supprimer un thème et une énigme

---

### **Incrément 2: Parcours Élève Simple (Jours 4-6)**
✅ Génère : flux complet sans validation backend

- [ ] Route `/`: créer équipe, stocker en session
- [ ] Route `/waiting`: page d'attente (F5 manuel)
- [ ] Route `/play`: règles du jeu
- [ ] Route `/play/enigma/{order}`: afficher énigma (3 templates selon type)
- [ ] Session Symfony: stocker progression d'équipe en mémoire
- [ ] Route `/play/finish`: obtenir le code final

**Contrôle**: créer une équipe, passer au jeu, voir 3 énigmes vides, accéder au code final

---

### **Incrément 3: Validations d'Énigmes (Jours 7-9)**
✅ Génère : endpoints `/api/*` + JavaScript de validation

- [ ] `/api/validate-enigma` (POST JSON): vérifie réponse photo/timeline/mcq
  - Photo: comparer index de paire
  - Timeline: comparer ordre d'IDs
  - MCQ: comparer index réponse
- [ ] Retour JSON: `{success: bool, message: string}`
- [ ] Frontend JS: afficher messages (correct/incorrect), bloquer passage avant validation
- [ ] Progression: stocker en session quelle énigme est complétée
- [ ] `/api/validate-code` (POST JSON): vérifier code final

**Contrôle**: répondre correctement à une photo/timeline/mcq, avancer à la suivante; mauvaise réponse = message d'erreur

---

### **Incrément 4: Chrono & Classement (Jours 10-12)**
✅ Génère : timer global + calcul de position

- [ ] Stocker `startedAt` quand équipe lance `/play`
- [ ] Timer JS côté élève (compte à rebours visible)
- [ ] Calcul d'`elapsedTime` côté serveur
- [ ] Route `/result/{teamId}`: affiche temps + position
- [ ] Admin `/api/teams-progress`: retour JSON avec `elapsed`, `position`, `finished`
- [ ] Route `/admin/session`: affiche liste équipes + refresh AJAX 5s

**Contrôle**: timer compte, classement marche, première équipe qui termine est 1ère

---

### **Incrément 5: Robustesse & Qualité (Jours 13-15)**
✅ Génère : code prod-ready, doc + tests manuels

- [ ] Valider toutes les entrées (équipes, enigmas, codes)
- [ ] Messages d'erreur clairs (pas d'erreur 500 visible)
- [ ] Logs utiles (création équipe, validation enigma, session start/stop)
- [ ] Documentation court README (sans redondance) + guide d'utilisation admin
- [ ] Fixtures complètes (données démo valides)
- [ ] Test manuel complet: équipe créée → attente → jeu complet → résultat

**Contrôle**: aucun crash, messages explicites, prêt diffusion test

---

## 6. Règles Métier Simples

### Session
- Une session = un thème lancé à un moment donné
- Une seule session active à la fois
- Démarrage admin: fixer le code final, heure de début
- Arrêt admin: faire basculer toutes les équipes non terminées en "finished"

### Équipes
- Créée anonymement (nom + avatar)
- Stocker en session PHP (pas de compte)
- Progression linéaire stricte: énigma 1 → valider → énigma 2, etc.
- Fin quand code final entré correctement

### Énigmes
- Validées une à une via API
- Simple JSON en base, parsé au besoin
- Instruction courte (1-2 lignes max)

### Classement
- Basé sur `finishedAt - startedAt` (temps écoulé)
- Seules les équipes avec `finishedAt not null` sont classées
- Position = rank() sur temps

---

## 7. Qualité & Tests

### Tests Manuels Prioritaires

1. **Authentification admin**
   - [ ] Login invalide → erreur
   - [ ] Login valide → redirection dashboard
   - [ ] Logout → retour page d'accueil

2. **CRUD Thème & Énigma**
   - [ ] Créer thème valide
   - [ ] Modifier ordre énigma
   - [ ] Supprimer énigma → confirmer
   - [ ] Valider JSON d'énigma (alert si invalide)

3. **Flux Équipe Complet**
   - [ ] Créer équipe → session PHP créée
   - [ ] Attendre → F5 ne crée pas doublette
   - [ ] Lancer session admin → équipe bascule en "playing"
   - [ ] Répondre correctement photo → avance
   - [ ] Répondre mal → message, reste sur page
   - [ ] Timeline: drag & drop marche
   - [ ] MCQ: radio buttons bien cochés
   - [ ] Code final incorrect → erreur
   - [ ] Code final correct → résultat s'affiche

4. **Classement & Temps**
   - [ ] Timer compte à rebours
   - [ ] 2 équipes terminent → classement OK (première est 1ère)
   - [ ] Équipe timeout → liste admin show "Temps écoulé"

### Logs Utiles
```
[session] Team "Blue" created
[session] Team "Blue" started session 1
[enigma] Team "Blue" validated enigma 1 (photo) ✓
[enigma] Team "Blue" validated enigma 1 (photo) ✗ (retry)
[session] Team "Blue" finished in 12:34
[session] Team "Blue" ranked #1
```

---

## 8. Documentation & Maintenance

### Au Lancement du Projet (README)
```
# Projet Enigma - Version Simple

## Installation rapide
1. git clone ...
2. composer install
3. docker compose up -d
4. php bin/console doctrine:database:create
5. php bin/console doctrine:migrations:migrate
6. php bin/console doctrine:fixtures:load
7. php -S localhost:8000 -t public

## Admin
- Login: admin@enigma.fr / admin123
- Route: http://localhost:8000/admin

## Élèves
- Lien: http://localhost:8000
- Pas de compte, juste équipes

## Première partie
1. Admin: créer un thème + 3 énigmes (voir guide)
2. Admin: /admin/session → Lancer
3. Élèves: /waiting → attendre
4. Admin: Valider démarrage (si prêts)
5. Élèves: jeu commence

## Guide Énigmes
Voir GUIDE_ENIGMAS.md pour formats JSON
```

### Guide d'Utilisation Admin
```markdown
## Créer une partie

1. Allez sur /admin
2. Créez un thème (ex: "IA 2024")
3. Ajoutez 3-5 énigmes
4. Allez à /admin/session
5. Cliquez "Lancer" → fixez code final
6. Élèves se connectent à /
7. Cliquez "Démarrer" quand tous prêts
8. Consultez le classement en direct
9. Cliquez "Arrêter" à la fin
```

### Guide d'Énigmes (Exemples JSON)
```markdown
## Photo Pair

```json
{
  "pairs": [
    {
      "id": 0,
      "image1": "photo_reelle.jpg",
      "image2": "photo_ia.jpg",
      "correct": 0
    }
  ]
}
```

## Timeline

```json
{
  "items": [
    {"id": 1, "text": "ChatGPT lancé", "date": "2022"},
    {"id": 2, "text": "GPT-4", "date": "2023"},
    {"id": 3, "text": "Gemini", "date": "2023"}
  ]
}
```

## MCQ

```json
{
  "questions": [
    {
      "question": "Quelle année GPT-3 ?",
      "answers": ["2020", "2021", "2022"],
      "correct": 1
    }
  ]
}
```

---

## 9. Timeline Recommandée

| Semaine | Focus | Jours | Livrables |
|---------|-------|-------|-----------|
| **1** | Fondation | 1-3 | Projet Symfony, BDD, fixtures, CRUD admin |
| **2** | Parcours élève | 4-7 | Routes `/`, `/waiting`, `/play/*`, templates |
| **3** | Validations | 8-11 | API validations, JS, progression, code final |
| **4** | Finition | 12-15 | Chrono, classement, documentation, tests |

---

## 10. Checklist de Recette (Avant Déploiement)

- [ ] Base de données vierge → fixtures → pas d'erreur
- [ ] Admin login/logout OK
- [ ] Créer thème → apparaît en liste
- [ ] Créer énigma (photo) → stockage JSON validé
- [ ] Créer équipe → session PHP OK
- [ ] Attendre lancement → F5 ne duplique pas
- [ ] Lancer session → équipes basculent en "playing"
- [ ] Énigma s'affiche → instruction visible
- [ ] Répondre correctement → avance
- [ ] Répondre mal → message d'erreur
- [ ] Timeline: glisser-déposer marche
- [ ] MCQ: sélection radio unique
- [ ] Code final: incorrect = erreur, correct = résultat
- [ ] Temps visible et compte à rebours OK
- [ ] Classement: ordre correct par temps
- [ ] Arrêter session → équipes passent en "finished"
- [ ] README lisible et instructions testées

---

## 11. Points d'Attention

### Sécurité Minimaliste
- ✅ Hash passwords admin (bcrypt)
- ✅ Routes `/admin/*` en `#[IsGranted('ROLE_ADMIN')]`
- ✅ CSRF tokens sur formulaires
- ❌ Pas de CORS (inutile en SPA less)
- ❌ Pas de 2FA (overkill MVP)

### Scalabilité
- ✅ Session PHP → OK pour 20-30 équipes
- ❌ Pour 100+ équipes: passer à DB au lieu de session
- ❌ Temps réel WebSocket: phase 2

### Performance
- ✅ Peut supporter 30 utilisateurs simultanés
- ✅ Cache mineur (fixtures)
- ❌ Pas de pagination (OK si < 100 énigmas)

---

## 12. Dépendances Minimales

```
composer.json
- symfony/framework-bundle
- symfony/orm-pack (Doctrine)
- symfony/security-bundle
- symfony/form
- symfony/mailer (optionnel)
- symfony/console

assets:
- Tailwind CSS (CDN)
- Sortable.js (CDN)
```

---

## 13. Ressources & Références

- **Symfony Docs**: https://symfony.com/doc
- **Doctrine**: https://www.doctrine-project.org/
- **Tailwind**: https://tailwindcss.com/
- **Sortable.js**: https://sortablejs.github.io/Sortable/
