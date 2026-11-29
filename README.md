# Plateforme de gestion des sujets PFE (PHP 8, PDO, Sessions, Cookies)

## Installation
1. Démarrer Apache et MySQL (XAMPP).
2. Dans phpMyAdmin, importer `sql/lsi_pfe_db.sql`.
3. Placer le dossier du projet dans `htdocs`.
4. Ouvrir `http://localhost/<chemin>/pfe_projet/public/login.php`.

Connexion à la base : `config/database.php` (utilisateur `root`, mot de passe vide).

## Comptes de test (mot de passe : Test1234)
| Rôle | Email |
|---|---|
| Encadrant | mahboub@encadrant.ma |
| Étudiant | ba-jalloul@etudiant.ma |

## Structure
- `config/` : connexion PDO (`database.php`), contrôle d'accès (`auth.php`), préférences (`preferences.php`).
- `public/` : pages accessibles (login, logout, index, sujets, publier, modifier, supprimer, reserver, mon_sujet, preferences).
- `sql/` : scripts SQL.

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
- Expiration après 15 minutes d'inactivité vers `login.php?timeout=1`.
- Rôle vérifié côté serveur avant toute opération d'écriture (403 sinon).
- Un encadrant ne modifie ou supprime que ses sujets `disponible` (condition dans le `WHERE`).

### Sécurisation des cookies
- `setcookie()` avec tableau d'options : `httponly`, `samesite=Lax`.
- `remember_me` : jeton `bin2hex(random_bytes(32))` ; seul son hash SHA-256 est stocké
  en base (`users.remember_token`) ; révoqué à la déconnexion.
- Cookies `theme` et `lang` : valeurs validées par liste blanche, durée 30 jours.
- Mots de passe : `password_hash` / `password_verify`.
- Toutes les sorties sont échappées avec `htmlspecialchars($val, ENT_QUOTES, 'UTF-8')`.