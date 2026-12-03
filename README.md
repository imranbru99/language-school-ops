# Riverhall

Open Riverhall when the desk in Johannesburg needs Language School handled beside payroll, vendors, and the week's cash.

![Dashboard of Riverhall](docs/screenshots/dashboard.svg)

Language School is the local business desk Riverhall runs in Johannesburg, South Africa. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ZAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Riverhall
- Admin at `/admin` with a dashboard that counts every book in ZAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIVE-0861`
- Three roles: owner, lead, and floor
- Sample rows that name Riverhall and are not the rows of another app
- Chat on the public site
- South Africa profile: ZAR, VAT 15%, timezone Africa/Johannesburg, locale en_ZA, address 961 Rivonia Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Riverhall uses Language School to keep the day's work in Johannesburg: the main record, the people who pay, the money in ZAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIVE-0861`

This copy is seeded for South Africa (ZAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Riverhall only.

## Books

### Language School

Table `b0861_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Due** (`due_on`, date)
- **Approved** (`approved_flag`, bool)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Language School record 1 · Amara Okeke Riverhall · Riverhall · 1999.00
- Language School record 2 · Chika Mwangi Riverhall · Riverhall · 2023.00
- Language School record 3 · Kwame Okeke Riverhall · Riverhall · 2047.00
- Language School record 4 · Amina Mwangi Riverhall · Riverhall · 2071.00

### Accounts · Language School

Table `b0861_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)
- **Balance** (`balance_due`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Language School party 1 · Jelani Okeke Riverhall · Riverhall · 2010.00
- Language School party 2 · Zuri Mwangi Riverhall · Riverhall · 2034.00
- Language School party 3 · Kofi Okeke Riverhall · Riverhall · 2058.00
- Language School party 4 · Ayo Mwangi Riverhall · Riverhall · 2082.00

### Money · Riverhall

Table `b0861_cash`.

- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Language School cash 1 · Imani Okeke Riverhall · Riverhall · 2021.00
- Language School cash 2 · Thabo Mwangi Riverhall · Riverhall · 2045.00
- Language School cash 3 · Nia Okeke Riverhall · Riverhall · 2069.00
- Language School cash 4 · Sefu Mwangi Riverhall · Riverhall · 2093.00

### Crew · Johannesburg

Table `b0861_crew`.

- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Language School crew 1 · Amara Okeke Riverhall · Riverhall · 2032.00
- Language School crew 2 · Chika Mwangi Riverhall · Riverhall · 2056.00
- Language School crew 3 · Kwame Okeke Riverhall · Riverhall · 2080.00
- Language School crew 4 · Amina Mwangi Riverhall · Riverhall · 2104.00

### Suppliers · Language School

Table `b0861_supply`.

- **Tax number** (`tax_number`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Language School supply 1 · Jelani Okeke Riverhall · Riverhall · 2043.00
- Language School supply 2 · Zuri Mwangi Riverhall · Riverhall · 2067.00
- Language School supply 3 · Kofi Okeke Riverhall · Riverhall · 2091.00
- Language School supply 4 · Ayo Mwangi Riverhall · Riverhall · 2115.00

### Diary · Riverhall

Table `b0861_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Language School diary 1 · Imani Okeke Riverhall · Riverhall · 2054.00
- Language School diary 2 · Thabo Mwangi Riverhall · Riverhall · 2078.00
- Language School diary 3 · Nia Okeke Riverhall · Riverhall · 2102.00
- Language School diary 4 · Sefu Mwangi Riverhall · Riverhall · 2126.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Riverhall Owner | admin@example.com | password | Every book, settings, and users |
| Amara Okeke Riverhall | manager@language-school-ops.test | password | Money, crew, and suppliers |
| Chika Mwangi Riverhall | staff@language-school-ops.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Language School**. The first sample already there is “Language School record 1 · Amara Okeke Riverhall · Riverhall”.
3. The lead checks **Money · Riverhall** and marks what was paid.
4. Crew changes go on **Crew · Johannesburg**. Supplier changes go on **Suppliers · Language School**.
5. The day closes with a line on **Diary · Riverhall**.
6. Settings is where the owner changes the logo, the South Africa tax, or the ZAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Riverhall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Riverhall uses it for the desk assistant: draft a reply, summarize **Diary · Riverhall**, or turn a local business note into a customer message in the language of South Africa.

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

Riverhall uses it when a ZAR document has to print in the script Johannesburg actually uses. An invoice prefix `RIVE-0861`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Language School stay readable in the local script. A post, a knowledge article, or a record title from **Language School** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Riverhall in Johannesburg
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in ZAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Africa and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

