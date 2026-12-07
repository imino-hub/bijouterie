# Éclat Bijoux — application web de vente de bijoux

## Installation (XAMPP)
1. Copier le dossier `bijouterie` dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL, puis importer `database/bijouterie.sql` dans phpMyAdmin.
3. Ouvrir http://localhost/bijouterie/

## Comptes de test (mot de passe : `password`)
- Administrateur : admin@bijouterie.ma
- Clients : sara@mail.com, omar@mail.com

## Configuration
- Connexion MySQL : `config/database.php`
- Si le site n'est pas dans `htdocs/bijouterie`, modifier `BASE` dans `includes/init.php`.
- Les images des produits sont envoyées depuis l'admin (dossier `uploads/`).
