# Konferenční systém – Správa příspěvků a recenzního řízení

Webová aplikace pro správu vědecké konference, odevzdávání PDF příspěvků a jejich recenzní řízení. Aplikace je napsána v čistém PHP podle architektury **MVC** s využitím **PDO**, (MySQL/MariaDB), **Bootstrap** a **JavaScriptu**.

## Popis adresářové struktury

```text
.
├── config/
│   └── database.php        # Konfigurace připojení k databázi (host, dbname, user, pass)
├── public/                 # Veřejný kořen webového serveru (Document Root)
│   ├── assets/             # Statické soubory a obrázky
│   ├── js/
│   │   └── app.js          # Klientský JavaScript (živý filtr publikací, počítadlo znaků, auto-dismiss alertů)
│   └── index.php           # Front Controller – vstupní bod, autoloader, kontrola session/blokace, router
├── sql/
│   └── scheme.sql          # SQL skript pro vytvoření struktury databáze (tabulky, cizí klíče, indexy)
├── src/                    # Zdrojové kódy aplikace (PSR-4 namespace App\)
│   ├── Controllers/        # Řadiče zpracovávající požadavky a oprávnění (RBAC)
│   │   ├── AdminController.php   # Správa uživatelů, změna rolí, blokace, přiřazování recenzentů, publikování/zamítání
│   │   ├── AuthController.php    # Registrace, přihlášení (password_verify, session_regenerate_id), odhlášení
│   │   ├── HomeController.php    # Úvodní stránka a veřejný přehled publikací
│   │   ├── PaperController.php   # CRUD operace nad články autora, validace PDF (finfo) a bezpečné stahování (readfile)
│   │   └── ReviewController.php  # Odesílání a úprava recenzí, přehled přiřazených úkolů recenzenta
│   ├── Core/               # Jádro aplikace
│   │   ├── Database.php    # Singleton pro vytvoření a správu PDO připojení k databázi
│   │   └── View.php        # Šablonovací třída – render() přes ob_start/ob_get_clean a e() (htmlspecialchars proti XSS)
│   ├── Models/             # Databázová vrstva (SQL dotazy přes PDO prepared statements)
│   │   ├── PaperModel.php  # Práce s tabulkou papers (články, stavy, vazby na autory)
│   │   ├── ReviewModel.php # Práce s tabulkou reviews (přiřazení, hodnocení, průměry)
│   │   └── UserModel.php   # Práce s tabulkou users (registrace, vyhledávání, role, is_blocked)
│   └── Views/              # HTML šablony rozhraní (Bootstrap 5)
│       ├── layouts/
│       │   ├── partials/
│       │   │   ├── footer.php  # Patička stránky
│       │   │   └── header.php  # Navigační lišta přizpůsobená roli uživatele
│       │   └── main.php        # Hlavní kostra HTML dokumentu (vkládá $content)
│       ├── admin_panel.php     # Administrátorské rozhraní (správa uživatelů a příspěvků)
│       ├── home.php            # Úvodní stránka konference
│       ├── login.php           # Přihlašovací formulář
│       ├── my_papers.php       # Přehled příspěvků přihlášeného autora a jejich hodnocení
│       ├── my_reviews.php      # Přehled přiřazených úkolů a vlastních recenzí recenzenta
│       ├── paper_detail.php    # Detail článku s průměrným hodnocením a komentáři recenzentů
│       ├── paper_form.php      # Formulář pro vytvoření a úpravu příspěvku (včetně nahrání PDF)
│       ├── papers.php          # Přehled článků
│       ├── publications.php    # Seznam publikovaných/hodnocených příspěvků s JS filtrem
│       └── register.php        # Registrační formulář
├── storage/
│   └── uploads/            # Úložiště nahraných PDF souborů (mimo public/ kvůli bezpečnosti)
├── vendor/                 # Vygenerovaný Composer PSR-4 autoloader
├── .gitignore              # Soubor definující položky ignorované systémem Git
├── composer.json           # Konfigurace Composeru (mapování namespace App\ -> src/)
├── README.md               
└── seed.php                # Skript pro naplnění databáze testovacími daty a ukázkovými PDF

```

## Požadavky na prostředí
PHP 8.1 nebo novější (s rozšířeními pdo_mysql, fileinfo, mbstring)
MySQL 8.0+ / MariaDB 10.4+
Webový server Apache XAMPP nebo vestavěný PHP server.

## Postup instalace a spuštění
Vytvoření databáze:
Vytvořte prázdnou databázi (např. konference s kódováním utf8mb4_unicode_ci) a naimportujte do ní soubor sql/scheme.sql (např. přes phpMyAdmin nebo příkazovou řádku).
Nastavení připojení k databázi:
V souboru config/database.php upravte přístupové údaje podle vašeho lokálního prostředí (host, dbname, user, pass).
Naplnění testovacími daty:
V kořenovém adresáři projektu spusťte v terminálu skript:php seed.php

## Spuštění webu:
Přes Apache / XAMPP: Umístěte projekt do htdocs/ a v prohlížeči otevřete http://localhost/<nazev-slozky>/public/.

## Testovací uživatelské účty
Všechny testovací účty vytvořené skriptem seed.php mají společné heslo: heslo123
| Role | E-mail | Popis |
| :--- | :--- | :--- |
| **Superadmin** | `superadmin@konference.cz` | Plná správa včetně jmenování administrátorů |
| **Admin** | `admin@konference.cz` | Správa uživatelů, přiřazování recenzentů, publikování/zamítání článků |
| **Recenzent** | `recenzent1@konference.cz` | Plnění přiřazených úkolů a psaní recenzí |
| **Autor** | `autor1@konference.cz` | Nahrávání, úprava a mazání vlastních příspěvků |

## Externí služby
Aplikace nevyužívá žádné placené ani přihlášením chráněné externí služby. Bootstrap 5 (CSS/JS) je načítán přes veřejné CDN (cdn.jsdelivr.net), nejsou tedy vyžadovány žádné externí přístupové údaje ani API klíče.
