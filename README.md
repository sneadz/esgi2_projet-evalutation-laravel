# Room 107 — Escape Game Campus

> Plateforme de réservation d'escape games sur le thème du campus universitaire.
> Chaque salle cache un secret. Aurez-vous le courage d'entrer ?

---

## Stack technique

- **Framework** : Laravel 13
- **Auth** : Laravel Breeze (Blade stack)
- **Base de données** : SQLite
- **Frontend** : Bootstrap 5.3

---

## Installation

```bash
# 1. Cloner le dépôt
git clone <url-du-repo>
cd room107

# 2. Installer les dépendances PHP
composer install

# 3. Copier le fichier d'environnement
cp .env.example .env

# 4. Générer la clé applicative
php artisan key:generate

# 5. Créer la base de données SQLite
touch database/database.sqlite

# 6. Lancer les migrations et peupler la BDD
php artisan migrate:fresh --seed

# 7. Installer les dépendances JS et compiler les assets
npm install && npm run build

# 8. Lancer le serveur de développement
php artisan serve
```

L'application est accessible sur **http://localhost:8000**

---

## Identifiants de test

| Rôle | Email | Mot de passe |
|------|-------|-------------|
| **Admin** | admin@room107.fr | password |
| **Utilisateur** | user@room107.fr | password |

---

## Fonctionnalités

### Côté utilisateur
- Consultation des salles d'escape game disponibles
- Réservation d'une salle (date, créneau horaire, nombre de joueurs)
- Consultation et gestion de ses propres réservations
- Annulation d'une réservation

### Côté administrateur
- Gestion complète des salles (CRUD)
- Gestion des thèmes (CRUD) avec couleur personnalisée
- Consultation de toutes les réservations
- Modification du statut des réservations (en attente / confirmée / annulée)

---

## Structure de la base de données

```
users               Comptes utilisateurs (role: user | admin)
escape_rooms        Salles d'escape game
themes              Thèmes/étiquettes (Horreur, Cyber, Mystère…)
escape_room_theme   Pivot N:N (salle ↔ thème)
reservations        Réservations (user → salle, date, créneau, statut)
```

### Relations
- `User` **1:N** `Reservation`
- `EscapeRoom` **1:N** `Reservation`
- `EscapeRoom` **N:N** `Theme` *(via escape_room_theme)*

---

## Transparence & mentions

### Contenu généré par IA
Les textes de présentation des salles ainsi que les illustrations ont été générés par intelligence artificielle (Google Gemini) dans un souci de rapidité et pour disposer d'un contenu cohérent et thématique dès le départ.

### Assistance au développement
Certaines parties du code ont été développées avec l'assistance de **Claude** (Anthropic), notamment pour les migrations et les modèles Eloquent. Cette mention est faite dans un souci de transparence vis-à-vis de l'évaluateur.

---

## Hors périmètre

Par manque de temps, les fonctionnalités suivantes n'ont pas été implémentées ou sont restées à l'état minimal :

- **Page de profil** : la page existe (fournie par Breeze) mais n'a pas été personnalisée ni intégrée à la charte graphique du projet
- **Gestion des utilisateurs** : aucun panel admin pour lister, modifier ou supprimer les comptes utilisateurs
- **Vérification des créneaux** : aucune vérification côté serveur qu'un créneau est déjà réservé pour une salle donnée (doublon possible)
- **Pagination** : les listes de salles et de réservations ne sont pas paginées
- **Upload d'images via l'interface** : les images sont déposées manuellement dans `public/images/rooms/`, le formulaire d'upload admin n'est pas fonctionnel
- **Emails de confirmation** : aucun envoi d'e-mail lors d'une réservation ou d'un changement de statut
