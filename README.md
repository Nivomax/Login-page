## Page de connexion
<br>
Projet PHP/MySQL qui permet de :
- créer un compte (inscription)
- se connecter avec un email + mot de passe
- afficher un message *“Bien connecté”* après authentification
- retourner un JWT lors d’une authentification par requête AJAX

Les mots de passe sont **hashés** (jamais stockés en clair) et une vérification de conformité du mot de passe peut être appliquée via un service.

### Pages
- `signin.php` : création de compte (inscription)
- `login.php` : connexion (retourne un JWT en AJAX)
- `logout.php` : redirection vers `login.php`
- `db.php` : connexion à la base de données
- `PasswordPolicyService.php` : validation de la robustesse du mot de passe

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
- JWT
- AJAX
