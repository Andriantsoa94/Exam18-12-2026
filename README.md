# Exam 18-12-2026 — FlightPHP

Base reprise de Min-Blog/Mini-blog (Flight 3 + Twig + Tracy + Bootstrap), épurée.

## Démarrer
    composer install
    cp app/config/config_sample.php app/config/config.php   # déjà fait
    composer start            # http://localhost:8000

## Base de données
- MySQL (par défaut) : `mysql -u root < database/schema.sql`, identifiants dans `app/config/config.php`.
- SQLite : mettre `'driver' => 'sqlite'` dans config.php (ou `DB_DRIVER=sqlite`).

## Ajouter une page
1. Modèle `app/models/XxxModel.php` (namespace `app\models`, reçoit `Flight::db()`).
2. Contrôleur `app/controllers/XxxController.php` → `Flight::render('xxx', [...])`.
3. Vue `app/views/xxx.twig` qui `{% extends 'base.twig' %}`.
4. Route dans `app/config/routes.php` + lien dans le `menu` de `base.twig`.

Messages flash : `Flash::succes('...')` / `Flash::erreur('...')` puis `Flight::redirect(...)`.
