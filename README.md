# Beaconandco

Beaconandco in Austin: For healthcare in Austin, Beaconandco uses Clinic White Label instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Beaconandco](docs/screenshots/dashboard.svg)

Clinic White Label is the healthcare desk Beaconandco runs in Austin, United States. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in USD. Tax is seeded as Sales tax at 8.25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Beaconandco
- Admin at `/admin` with a dashboard that counts every book in USD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BEAC-0328`
- Three roles: owner, lead, and floor
- Sample rows that name Beaconandco and are not the rows of another app
- Chat on the public site
- United States profile: USD, Sales tax 8.25%, timezone America/Chicago, locale en_US, address 428 Congress Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Beaconandco uses Clinic White Label to keep the day's work in Austin: the main record, the people who pay, the money in USD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Sales tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BEAC-0328`

This copy is seeded for United States (USD, Sales tax 8.25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Beaconandco only.

## Books

### Clinic White Label

Table `b0328_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Priority** (`priority_band`, select)
- **Location** (`location_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Clinic White Label record 1 · Mateo Fernandes Beaconandco · Beaconandco · 1472.00
- Clinic White Label record 2 · Sofia Ibarra Beaconandco · Beaconandco · 1496.00
- Clinic White Label record 3 · Camila Fernandes Beaconandco · Beaconandco · 1520.00
- Clinic White Label record 4 · Andre Ibarra Beaconandco · Beaconandco · 1544.00

### Accounts · Clinic White Label

Table `b0328_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **Due** (`due_on`, date)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Clinic White Label party 1 · Lucia Fernandes Beaconandco · Beaconandco · 1483.00
- Clinic White Label party 2 · Diego Ibarra Beaconandco · Beaconandco · 1507.00
- Clinic White Label party 3 · Valentina Fernandes Beaconandco · Beaconandco · 1531.00
- Clinic White Label party 4 · Noah Ibarra Beaconandco · Beaconandco · 1555.00

### Money · Beaconandco

Table `b0328_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Clinic White Label cash 1 · Isabella Fernandes Beaconandco · Beaconandco · 1494.00
- Clinic White Label cash 2 · Leo Ibarra Beaconandco · Beaconandco · 1518.00
- Clinic White Label cash 3 · Maya Fernandes Beaconandco · Beaconandco · 1542.00
- Clinic White Label cash 4 · Owen Ibarra Beaconandco · Beaconandco · 1566.00

### Crew · Austin

Table `b0328_crew`.

- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Clinic White Label crew 1 · Mateo Fernandes Beaconandco · Beaconandco · 1505.00
- Clinic White Label crew 2 · Sofia Ibarra Beaconandco · Beaconandco · 1529.00
- Clinic White Label crew 3 · Camila Fernandes Beaconandco · Beaconandco · 1553.00
- Clinic White Label crew 4 · Andre Ibarra Beaconandco · Beaconandco · 1577.00

### Suppliers · Clinic White Label

Table `b0328_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Clinic White Label supply 1 · Lucia Fernandes Beaconandco · Beaconandco · 1516.00
- Clinic White Label supply 2 · Diego Ibarra Beaconandco · Beaconandco · 1540.00
- Clinic White Label supply 3 · Valentina Fernandes Beaconandco · Beaconandco · 1564.00
- Clinic White Label supply 4 · Noah Ibarra Beaconandco · Beaconandco · 1588.00

### Diary · Beaconandco

Table `b0328_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Clinic White Label diary 1 · Isabella Fernandes Beaconandco · Beaconandco · 1527.00
- Clinic White Label diary 2 · Leo Ibarra Beaconandco · Beaconandco · 1551.00
- Clinic White Label diary 3 · Maya Fernandes Beaconandco · Beaconandco · 1575.00
- Clinic White Label diary 4 · Owen Ibarra Beaconandco · Beaconandco · 1599.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Beaconandco Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Fernandes Beaconandco | manager@clinic-white-label.test | password | Money, crew, and suppliers |
| Sofia Ibarra Beaconandco | staff@clinic-white-label.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Clinic White Label**. The first sample already there is “Clinic White Label record 1 · Mateo Fernandes Beaconandco · Beaconandco”.
3. The lead checks **Money · Beaconandco** and marks what was paid.
4. Crew changes go on **Crew · Austin**. Supplier changes go on **Suppliers · Clinic White Label**.
5. The day closes with a line on **Diary · Beaconandco**.
6. Settings is where the owner changes the logo, the United States tax, or the USD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Beaconandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Beaconandco uses it for the desk assistant: draft a reply, summarize **Diary · Beaconandco**, or turn a healthcare note into a customer message in the language of United States.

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

Beaconandco uses it when a USD document has to print in the script Austin actually uses. An invoice prefix `BEAC-0328`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Clinic White Label stay readable in the local script. A post, a knowledge article, or a record title from **Clinic White Label** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Beaconandco in Austin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in USD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United States and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

