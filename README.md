# 🎓 Bulletin Académique — Application Laravel

Application web développée avec **Laravel 12** pour la gestion des notes, la structuration des classes/matières et l'impression de bulletins scolaires au format PDF.

---

## ⚡ Fonctionnalités principales

- **Élèves & Classes :** Inscription des étudiants et répartition par niveau.
- **Matières & Coefficients :** Configuration des coefficients et affectation des cours.
- **Notes & Appréciations :** Saisie des résultats semestriels et des observations.
- **Export PDF :** Génération directe des bulletins via `barryvdh/laravel-dompdf`.
- **Tableau de bord :** Vue d'ensemble avec statistiques clés et graphiques.

---

## 🛠️ Installation rapide

### 1. Prérequis

- **PHP** >= 8.2
- **Composer** & **Node.js**
- **Base de données :** MySQL, MariaDB ou SQLite

### 2. Procédure d'installation

#### 1. Cloner le projet

```bash
git clone [https://github.com/andriamiarintsoaKevin/Laravel_bulletin_projetAcademique](https://github.com/andriamiarintsoaKevin/Laravel_bulletin_projetAcademique)
cd Laravel_bulletin_projetAcademique

#### 2. Installer les dépendances
composer install
npm install

#### 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate

#### 4. Configurer la base de données dans le fichier .env, puis migrer :
php artisan migrate --seed

#### 5. Lancer l'application
npm run dev
php artisan serve

## 📂 Aperçu des dossiers clés
​app/Http/Controllers/ : Logique de gestion (élèves, bulletins).
​app/Models/ : Modèles de données Eloquent (Étudiants, Bulletins, Matières).
​resources/views/ : Vues Blade et modèle du bulletin PDF (pdf.blade.php).
​routes/web.php : Définition des accès et routes web.
​Accès local : [http://127.0.0.1:8000](http://127.0.0.1:8000)
```
