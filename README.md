# Plateforme de gestion des sujets PFE (PHP 8, PDO, Sessions, Cookies)

## Installation
1. Démarrer Apache et MySQL (XAMPP).
2. Dans phpMyAdmin, onglet « Importer », importer `sql/schema.sql`
   (il crée la base `lsi_pfe_db`, les tables, les comptes de test et des sujets d'exemple).
3. Placer le dossier du projet dans `htdocs`.
4. Ouvrir `http://localhost/<chemin>/pfe_projet/public/login.php`.

Connexion à la base : `config/database.php` (utilisateur `root`, mot de passe vide : développement local uniquement).

## Comptes de test (mot de passe : Test1234)
| Rôle | Email |
|---|---|
| Encadrant | mahboub@encadrant.ma |
| Étudiant | ba-jalloul@etudiant.ma |

## Structure
- `config/` : connexion PDO (`database.php`), contrôle d'accès (`auth.php`), préférences (`preferences.php`), gabarit HTML (`layout.php`).
- `public/` : pages accessibles (login, logout, index, sujets, publier, modifier, supprimer, reserver, mon_sujet, preferences) ainsi que `css/` et `js/` (Bootstrap).
- `sql/` : script SQL (`schema.sql`).

## Choix d'implémentation

### Transactions PDO (réservation d'un sujet)
- `beginTransaction()`, puis `SELECT ... FOR UPDATE` sur le sujet de l'étudiant et sur
  le sujet demandé, `UPDATE`, `commit()`. En cas de refus ou d'erreur : `rollBack()`.
- Le verrou de ligne force une seconde réservation concurrente à attendre ; elle lit
  ensuite le statut `reserve` et est refusée (pas de race condition).
- Seconde protection : contrainte `UNIQUE` sur `etudiant_id` (un sujet par étudiant).
- PDO : `ERRMODE_EXCEPTION`, `EMULATE_PREPARES=false`, aucune concaténation SQL.

### Sécurisation des sessions
- `session_regenerate_id(true)` à la connexion et à la restauration automatique.
- Cookie de session : `httponly`, `samesite=Lax` (via `session_set_cookie_params`).
- Expiration après 15 minutes d'inactivité vers `login.php?timeout=1`. À l'expiration,
  le jeton `remember_me` est révoqué (base et cookie), sinon l'utilisateur serait reconnecté automatiquement.
- Rôle vérifié côté serveur avant toute opération d'écriture (403 sinon).
- Un encadrant ne modifie ou supprime que ses sujets `disponible` (condition dans le `WHERE`).

### Sécurisation des cookies
- `setcookie()` avec tableau d'options : `httponly`, `samesite=Lax`.
- `remember_me` : jeton `bin2hex(random_bytes(32))` ; seul son hash SHA-256 est stocké
  en base (`users.remember_token`) ; révoqué à la déconnexion et à l'expiration par inactivité.
- Cookies `theme` et `lang` : valeurs validées par liste blanche, durée 30 jours.
  La page de retour après changement de préférence est validée par liste blanche (pas de redirection ouverte).
- Mots de passe : `password_hash` / `password_verify`.
- Toutes les sorties sont échappées avec `htmlspecialchars($val, ENT_QUOTES, 'UTF-8')`.

## Limites connues
- La durée de 7 jours du « Se souvenir de moi » est appliquée côté cookie uniquement
  (le schéma imposé ne contient pas de date d'expiration en base).
- Pas de jeton CSRF (non exigé par le cahier des charges).
- Traduction fr/en partielle (menu et page d'accueil).