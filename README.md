## Page de connexion
<br>
Projet PHP/MySQL qui permet de :
- créer un compte (inscription)
- se connecter avec un email + mot de passe
- accéder à une page *dashboard* uniquement si l’utilisateur est connecté (via session)
- se déconnecter

Les mots de passe sont **hashés** (jamais stockés en clair) et une vérification de conformité du mot de passe peut être appliquée via un service.

### Pages
- `signin.php` : création de compte (inscription)
- `login.php` : connexion
- `dashboard.php` : page protégée, affiche l’email de l’utilisateur connecté
- `logout.php` : déconnexion (destruction de session)
- `db.php` : connexion à la base de données

### Base de données
Table `users` :
- `id` (auto-incrément)
- `email` (unique)
- `password_hash` (hash du mot de passe)

### Installation (local)
1. Installer XAMPP et démarrer **Apache** + **MySQL**
2. Placer le projet dans `C:\xampp\htdocs\`
3. Créer la base de données dans phpMyAdmin : `http://localhost/phpmyadmin`
4. Créer la table `users`
5. Mettre à jour les identifiants et le nom de la BDD dans `db.php`
6. Accéder au projet :
   - `http://localhost/nom_du_dossier/login.php`

### Stack
- PHP
- MySQL
