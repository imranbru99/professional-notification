# Oakgate

Open Oakgate when the office in Warsaw needs Professional Notification handled beside payroll, vendors, and the week's cash.

![Dashboard of Oakgate](docs/screenshots/dashboard.svg)

Professional Notification is the professional services desk Oakgate runs in Warsaw, Poland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PLN. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Oakgate
- Admin at `/admin` with a dashboard that counts every book in PLN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `OAKG-0621`
- Three roles: owner, lead, and floor
- Sample rows that name Oakgate and are not the rows of another app
- Chat on the public site
- Poland profile: PLN, VAT 23%, timezone Europe/Warsaw, locale pl_PL, address 721 Nowy Swiat
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Oakgate uses Professional Notification to keep the day's work in Warsaw: the main record, the people who pay, the money in PLN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `OAKG-0621`

This copy is seeded for Poland (PLN, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Oakgate only.

## Books

### Professional Notification

Table `b0621_record`.

- **Matter** (`matter_code`, string)
- **Client** (`client_name`, string)
- **Window end** (`window_end`, datetime)
- **Approved** (`approved_flag`, bool)
- **Condition** (`condition_note`, text)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Professional Notification record 1 · Elena Berg Oakgate · Oakgate · 2239.00
- Professional Notification record 2 · Jonas Rossi Oakgate · Oakgate · 2263.00
- Professional Notification record 3 · Ines Berg Oakgate · Oakgate · 2287.00
- Professional Notification record 4 · Hugo Rossi Oakgate · Oakgate · 2311.00

### Accounts · Professional Notification

Table `b0621_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Channel** (`channel_name`, string)
- **Window start** (`window_start`, datetime)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Professional Notification party 1 · Greta Berg Oakgate · Oakgate · 2250.00
- Professional Notification party 2 · Luca Rossi Oakgate · Oakgate · 2274.00
- Professional Notification party 3 · Freya Berg Oakgate · Oakgate · 2298.00
- Professional Notification party 4 · Mateo Rossi Oakgate · Oakgate · 2322.00

### Money · Oakgate

Table `b0621_cash`.

- **Money record** (`money_title`, string)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Professional Notification cash 1 · Clara Berg Oakgate · Oakgate · 2261.00
- Professional Notification cash 2 · Soren Rossi Oakgate · Oakgate · 2285.00
- Professional Notification cash 3 · Petra Berg Oakgate · Oakgate · 2309.00
- Professional Notification cash 4 · Nolan Rossi Oakgate · Oakgate · 2333.00

### Crew · Warsaw

Table `b0621_crew`.

- **Person** (`crew_name`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Professional Notification crew 1 · Elena Berg Oakgate · Oakgate · 2272.00
- Professional Notification crew 2 · Jonas Rossi Oakgate · Oakgate · 2296.00
- Professional Notification crew 3 · Ines Berg Oakgate · Oakgate · 2320.00
- Professional Notification crew 4 · Hugo Rossi Oakgate · Oakgate · 2344.00

### Suppliers · Professional Notification

Table `b0621_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Professional Notification supply 1 · Greta Berg Oakgate · Oakgate · 2283.00
- Professional Notification supply 2 · Luca Rossi Oakgate · Oakgate · 2307.00
- Professional Notification supply 3 · Freya Berg Oakgate · Oakgate · 2331.00
- Professional Notification supply 4 · Mateo Rossi Oakgate · Oakgate · 2355.00

### Diary · Oakgate

Table `b0621_diary`.

- **Owner** (`owner_name`, string)
- **Severity** (`severity`, select)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Professional Notification diary 1 · Clara Berg Oakgate · Oakgate · 2294.00
- Professional Notification diary 2 · Soren Rossi Oakgate · Oakgate · 2318.00
- Professional Notification diary 3 · Petra Berg Oakgate · Oakgate · 2342.00
- Professional Notification diary 4 · Nolan Rossi Oakgate · Oakgate · 2366.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Oakgate Owner | admin@example.com | password | Every book, settings, and users |
| Elena Berg Oakgate | manager@professional-notification.test | password | Money, crew, and suppliers |
| Jonas Rossi Oakgate | staff@professional-notification.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Notification**. The first sample already there is “Professional Notification record 1 · Elena Berg Oakgate · Oakgate”.
3. The lead checks **Money · Oakgate** and marks what was paid.
4. Crew changes go on **Crew · Warsaw**. Supplier changes go on **Suppliers · Professional Notification**.
5. The day closes with a line on **Diary · Oakgate**.
6. Settings is where the owner changes the logo, the Poland tax, or the PLN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Oakgate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Oakgate uses it for the desk assistant: draft a reply, summarize **Diary · Oakgate**, or turn a professional services note into a customer message in the language of Poland.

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

Oakgate uses it when a PLN document has to print in the script Warsaw actually uses. An invoice prefix `OAKG-0621`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Notification stay readable in the local script. A post, a knowledge article, or a record title from **Professional Notification** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Oakgate in Warsaw
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in PLN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Poland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

