# Acces Tours

[![CI](https://github.com/ASSIAbouamir/accestours/actions/workflows/ci.yml/badge.svg)](https://github.com/ASSIAbouamir/accestours/actions/workflows/ci.yml)
![PHP](https://img.shields.io/badge/PHP-8-777BB4)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1)

A PHP and MySQL web app for a travel agency that organises group trips for children. Parents follow the programme, their child's activities and health alerts. [Version française](README.fr.md)

<details>
<summary>Screenshot</summary>

<img src="https://github.com/user-attachments/assets/b1df5486-43ad-499c-9067-ccd372289cd2" alt="Acces Tours page" width="700">

</details>

## Features

- Animated login page and parent profile
- Child cards with a behaviour radar chart (Chart.js)
- Child registration, allergy and medical alerts
- Weekly programme with an interactive map (Leaflet)
- French and English interface
- Contact form sent by e-mail (PHPMailer)

## Architecture

```mermaid
flowchart LR
    U[Parent] --> P[PHP pages]
    P --> D[doa.php<br/>data access, PDO]
    D --> M[(MySQL)]
    P --> S[send.php<br/>PHPMailer]
    C[.env] --> F[config.php]
    F --> D
    F --> S
```

| File | Role |
| --- | --- |
| `index.php`, `about.php`, `contact.php` | Public pages |
| `login.php`, `connexion.php`, `logout.php` | Login |
| `profile.php`, `listChilds.php`, `yourchild.php`, `admin.php` | Parent area |
| `planning.php`, `plan.php`, `days.php`, `time.php` | Programme |
| `doa.php` | Database access |
| `config.php` | Settings |
| `sqlDump/trp.sql` | Database with demo data |

## Quick start

Requires PHP 8 with `pdo_mysql`, and MySQL or MariaDB.

```bash
git clone https://github.com/ASSIAbouamir/accestours.git
cd accestours
mysql -u root -p -e "CREATE DATABASE trp"
mysql -u root -p trp < sqlDump/trp.sql
php -S localhost:8000
```

Open `http://localhost:8000/login.php`. Demo account: `demo@example.com` / `demo2026`.

To change the database access or turn on the contact form, copy `.env.example` to `.env` and edit it. Make sure your web server does not serve `.env`.

## Security

- Passwords are hashed. Old plain-text passwords are hashed at the next login.
- Login and child records use prepared statements.
- A parent can only open their own children's records.
- Credentials stay in `.env`, outside the repository.

**Not ready for production:** forms have no CSRF protection, and login attempts are not limited.

## Tests

```bash
php tests/auth_test.php
```

GitHub Actions also checks the syntax, imports the database and logs in with the demo account.

## Author

**Assia Bouamir** · [GitHub](https://github.com/ASSIAbouamir) · [LinkedIn](https://www.linkedin.com/in/assiabouamir)

No license has been chosen yet, so all rights are reserved for now. PHPMailer keeps its own LGPL license.
