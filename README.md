# Yarrowdesk

Santiago is where Yarrowdesk put Food Business Control Panel. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Yarrowdesk](docs/screenshots/dashboard.svg)

Food Business Control Panel is the restaurant desk Yarrowdesk runs in Santiago, Chile. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CLP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Yarrowdesk
- Admin at `/admin` with a dashboard that counts every book in CLP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `YARR-0150`
- Three roles: owner, lead, and floor
- Sample rows that name Yarrowdesk and are not the rows of another app
- Chat on the public site
- Chile profile: CLP, IVA 19%, timezone America/Santiago, locale es_CL, address 250 Avenida Providencia
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Yarrowdesk uses Food Business Control Panel to keep the day's work in Santiago: the main record, the people who pay, the money in CLP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `YARR-0150`

This copy is seeded for Chile (CLP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Yarrowdesk only.

## Books

### Food Business Control Panel

Table `b0150_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Course** (`course_name`, string)
- **Bill** (`bill_total`, decimal)
- **Balance** (`balance_due`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Food Business Control Panel record 1 · Mateo Cunha Yarrowdesk · Yarrowdesk · 2890.00
- Food Business Control Panel record 2 · Sofia Duarte Yarrowdesk · Yarrowdesk · 2914.00
- Food Business Control Panel record 3 · Camila Cunha Yarrowdesk · Yarrowdesk · 2938.00
- Food Business Control Panel record 4 · Andre Duarte Yarrowdesk · Yarrowdesk · 2962.00

### Accounts · Food Business Control Panel

Table `b0150_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Contact** (`contact_name`, string)
- **Account note** (`account_note`, text)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Food Business Control Panel party 1 · Lucia Cunha Yarrowdesk · Yarrowdesk · 2901.00
- Food Business Control Panel party 2 · Diego Duarte Yarrowdesk · Yarrowdesk · 2925.00
- Food Business Control Panel party 3 · Valentina Cunha Yarrowdesk · Yarrowdesk · 2949.00
- Food Business Control Panel party 4 · Noah Duarte Yarrowdesk · Yarrowdesk · 2973.00

### Money · Yarrowdesk

Table `b0150_cash`.

- **Money record** (`money_title`, string)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Food Business Control Panel cash 1 · Isabella Cunha Yarrowdesk · Yarrowdesk · 2912.00
- Food Business Control Panel cash 2 · Leo Duarte Yarrowdesk · Yarrowdesk · 2936.00
- Food Business Control Panel cash 3 · Maya Cunha Yarrowdesk · Yarrowdesk · 2960.00
- Food Business Control Panel cash 4 · Owen Duarte Yarrowdesk · Yarrowdesk · 2984.00

### Crew · Santiago

Table `b0150_crew`.

- **Person** (`crew_name`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Food Business Control Panel crew 1 · Mateo Cunha Yarrowdesk · Yarrowdesk · 2923.00
- Food Business Control Panel crew 2 · Sofia Duarte Yarrowdesk · Yarrowdesk · 2947.00
- Food Business Control Panel crew 3 · Camila Cunha Yarrowdesk · Yarrowdesk · 2971.00
- Food Business Control Panel crew 4 · Andre Duarte Yarrowdesk · Yarrowdesk · 2995.00

### Suppliers · Food Business Control Panel

Table `b0150_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Food Business Control Panel supply 1 · Lucia Cunha Yarrowdesk · Yarrowdesk · 2934.00
- Food Business Control Panel supply 2 · Diego Duarte Yarrowdesk · Yarrowdesk · 2958.00
- Food Business Control Panel supply 3 · Valentina Cunha Yarrowdesk · Yarrowdesk · 2982.00
- Food Business Control Panel supply 4 · Noah Duarte Yarrowdesk · Yarrowdesk · 3006.00

### Diary · Yarrowdesk

Table `b0150_diary`.

- **Owner** (`owner_name`, string)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Food Business Control Panel diary 1 · Isabella Cunha Yarrowdesk · Yarrowdesk · 2945.00
- Food Business Control Panel diary 2 · Leo Duarte Yarrowdesk · Yarrowdesk · 2969.00
- Food Business Control Panel diary 3 · Maya Cunha Yarrowdesk · Yarrowdesk · 2993.00
- Food Business Control Panel diary 4 · Owen Duarte Yarrowdesk · Yarrowdesk · 3017.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Yarrowdesk Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Cunha Yarrowdesk | manager@food-business-control-panel.test | password | Money, crew, and suppliers |
| Sofia Duarte Yarrowdesk | staff@food-business-control-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Food Business Control Panel**. The first sample already there is “Food Business Control Panel record 1 · Mateo Cunha Yarrowdesk · Yarrowdesk”.
3. The lead checks **Money · Yarrowdesk** and marks what was paid.
4. Crew changes go on **Crew · Santiago**. Supplier changes go on **Suppliers · Food Business Control Panel**.
5. The day closes with a line on **Diary · Yarrowdesk**.
6. Settings is where the owner changes the logo, the Chile tax, or the CLP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Yarrowdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Yarrowdesk uses it for the desk assistant: draft a reply, summarize **Diary · Yarrowdesk**, or turn a restaurant note into a customer message in the language of Chile.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Yarrowdesk uses it when a CLP document has to print in the script Santiago actually uses. An invoice prefix `YARR-0150`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Food Business Control Panel stay readable in the local script. A post, a knowledge article, or a record title from **Food Business Control Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Yarrowdesk in Santiago
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in CLP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Chile and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

