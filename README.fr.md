[English version](README.md)

<img width="1908" height="4579" alt="image" src="https://github.com/user-attachments/assets/b1df5486-43ad-499c-9067-ccd372289cd2" /># 🌍 Acces Tours — Gestion Voyageur & Suivi Activités

**Acces Tours** est une application web PHP/MySQL moderne, interactive et responsive conçue pour les agences réceptives de voyage et de tourisme. Elle offre une plateforme complète pour l'authentification interactive des utilisateurs, la gestion des profils parent/voyageur, le suivi comportemental et statistique des enfants, la planification d'activités hebdomadaires avec cartographie interactive, et un portail de déclarations/alertes.

---

## 🌟 Fonctionnalités Clés

### 🔒 1. Espace Membre & Profils (Sécurisé & Animé)
*   **Connexion Interactive ("Yeti/Panda" Effect) :** Interface de connexion moderne dotée d'un avatar interactif qui suit la saisie de l'email avec ses yeux et se cache les yeux lors de la saisie du mot de passe.
*   **Profil Voyageur Symétrique :** Une page de profil harmonieuse et symétrique avec des badges turquoise. Affiche les détails personnels (Nom, Prénom, Téléphone, Ville, Rôle "Parent & Développeuse", Biographie, Date de création, Dernière connexion) ainsi que des statistiques calculées (durée du voyage, nombre d'enfants).

### 📊 2. Suivi & Statistiques des Enfants
*   **Grille de Cartes Responsive :** Liste des enfants associés au parent sous forme de cartes élégantes avec avatars et tags de statut "Suivi Actif".
*   **Tableau de Bord Comportemental :** Visualisation dynamique des compétences et des traits (Curiosité, Créativité, Concentration, Esprit d'équipe, etc.) grâce à un graphique radar **Chart.js** personnalisé avec un thème clair moderne et des contrastes optimisés.

### ⚠️ 3. Portail de Déclarations & Alertes (Espace Parent)
*   **Ajout d'Enfants :** Formulaire direct permettant d'enregistrer un nouvel enfant lié au compte du parent en base de données.
*   **Gestion des Alertes Médicales :** Formulaire sécurisé permettant de déclarer des allergies, des restrictions alimentaires ou des traitements médicaux d'urgence pour chaque enfant.

### 📅 4. Programme de la Semaine & Activités (Weekly Planner)
*   **Navigation Hexagonale :** Menu en grille hexagonale stylisée avec effets de transition turquoise/bleu pour sélectionner le jour de la semaine.
*   **Ligne du Temps & Cartographie Leaflet :** Timeline d'activités et carte interactive **Leaflet.js** personnalisée avec le style premium *Light Voyager* et un marqueur turquoise pour localiser les événements.

### 🏢 5. Pages Institutionnelles & Contact
*   **À Propos (Refondée) :** Page enrichie décrivant l'histoire de l'agence (timeline horizontale), ses valeurs, des compteurs statistiques animés, des témoignages clients et une présentation de l'équipe.
*   **Contact :** Formulaire fonctionnel pour joindre l'administration, avec intégration sécurisée de PHPMailer.

---

## 📁 Structure du Projet

```text
accestours-main/
├── .vscode/               # Configuration de l'éditeur
├── assets/                # Assets globaux (polices, icônes)
├── pic/                   # Images et avatars de l'application
├── sqlDump/               # Fichier SQL pour l'initialisation de la base de données
│   └── trp.sql            # Dump de la base de données MySQL
├── about.php              # Page À propos avec timeline et compteurs
├── admin.php              # Portail Parent : Déclarations & Alertes
├── connexion.php          # Contrôleur d'authentification
├── contact.php            # Formulaire de contact client
├── days.php               # Détails des activités d'un jour spécifique
├── doa.php                # Data Access Object (Abstraction Base de Données)
├── footer.php             # Pied de page partagé et dynamique
├── index.php              # Page d'accueil / Tableau de bord principal
├── lang.php               # Système multilingue (Français/Anglais)
├── listChilds.php         # Grille responsive des enfants
├── login.php              # Formulaire de connexion animé
├── logout.php             # Script de déconnexion et destruction de session
├── menu.php               # Barre de navigation partagée
├── planning.php           # Planning hebdomadaire et carte Leaflet
├── profile.php            # Page de profil parent / développeur
├── send.php               # Script d'envoi d'email de contact
├── services.html          # Présentation des prestations
├── task.md                # Liste des tâches et améliorations terminées
├── yourchild.php          # Visualisation Chart.js des performances de l'enfant
└── [Fichiers CSS]         # Stylesheets spécifiques (S.css, plan.css, etc.)
```

---

## 🛠️ Stack Technique

*   **Backend :** PHP (Architecture procédurale, PDO sécurisé, intégration DAO).
*   **Base de données :** MySQL / MariaDB.
*   **Frontend :** HTML5, CSS3 personnalisé, Chart.js, Leaflet.js, Polices Google Fonts (Outfit, Roboto), Icônes FontAwesome 6, animations CSS.
*   **Mailing :** PHPMailer (pour l'envoi d'emails).

---

## 🚀 Guide d'Installation Local

### 1. Prérequis
Assurez-vous de disposer d'un serveur Web local supportant PHP et MySQL (ex. Laragon, XAMPP ou serveur PHP autonome).

### 2. Cloner le Projet
```bash
git clone https://github.com/ASSIAbouamir/accestours.git
```

### 3. Configurer la Base de Données
1. Lancez votre serveur MySQL/MariaDB.
2. Créez une base de données nommée `trp`.
3. Importez le fichier SQL situé dans `sqlDump/trp.sql` :
   ```bash
   mysql -u root -p trp < sqlDump/trp.sql
   ```
4. Si votre base n'utilise pas `root` sans mot de passe, copiez `.env.example` vers `.env` et modifiez les valeurs `DB_...`. Pour le formulaire de contact, remplissez aussi les valeurs `SMTP_...`.

### 4. Lancer l'Application
Démarrez le serveur intégré de PHP à la racine du projet :
```bash
php -S localhost:8000
```
Puis accédez à l'application dans votre navigateur via : `http://localhost:8000/login.php`

---

## 🔑 Identifiants de Test

Utilisez ces identifiants de test pour explorer la plateforme avec des données complètes :
*   **Identifiant / Email :** `demo@example.com`
*   **Mot de passe :** `demo2026`

<img width="1920" height="4209" alt="image" src="https://github.com/user-attachments/assets/3389131c-003f-48a1-84bd-c9bb392525a5" />
<img width="1908" height="5353" alt="image" src="https://github.com/user-attachments/assets/dfeb4dfc-307a-4977-bfd8-0dd90a057446" />
<img width="1908" height="1318" alt="image" src="https://github.com/user-attachments/assets/239f4b43-b7c7-4cd9-87e3-b521632877c7" />
<img width="1908" height="2346" alt="image" src="https://github.com/user-attachments/assets/a1320ee9-90f7-4d56-8bf8-4aa79b4135d3" />
<img width="1908" height="9166" alt="image" src="https://github.com/user-attachments/assets/76b475f6-9fe9-4d6d-9604-8ca0274a8d40" />
<img width="1908" height="1632" alt="image" src="https://github.com/user-attachments/assets/c696b259-e2cb-428f-874f-46acacdbe529" />
<img width="1908" height="3967" alt="image" src="https://github.com/user-attachments/assets/277a0b4f-606e-4f1d-9981-30c3dc149971" />
<img width="1908" height="2736" alt="image" src="https://github.com/user-attachments/assets/16ebdb5a-3b31-45f7-9487-73d0ccd224fd" />
<img width="1908" height="1852" alt="image" src="https://github.com/user-attachments/assets/17ab970a-cf1f-447a-9866-98ea89720013" />
<img width="1908" height="2130" alt="image" src="https://github.com/user-attachments/assets/49a2f577-1f17-4f28-aca6-8a48d3dccf9b" />











