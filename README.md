# Goldenbarn

Open Goldenbarn when the garage in Shanghai needs Review Manager Auto handled beside payroll, vendors, and the week's cash.

![Dashboard of Goldenbarn](docs/screenshots/dashboard.svg)

Review Manager Auto is the automotive desk Goldenbarn runs in Shanghai, China. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CNY. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Goldenbarn
- Admin at `/admin` with a dashboard that counts every book in CNY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GOLD-0773`
- Three roles: owner, lead, and floor
- Sample rows that name Goldenbarn and are not the rows of another app
- Chat on the public site
- China profile: CNY, VAT 13%, timezone Asia/Shanghai, locale zh_CN, address 873 Nanjing Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Goldenbarn uses Review Manager Auto to keep the day's work in Shanghai: the main record, the people who pay, the money in CNY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GOLD-0773`

This copy is seeded for China (CNY, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Goldenbarn only.

## Books

### Review Manager Auto

Table `b0773_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Due** (`due_on`, date)
- **External reference** (`external_ref`, string)
- **Renewal** (`renewal_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Review Manager Auto record 1 · Hana Park Goldenbarn · Goldenbarn · 327.00
- Review Manager Auto record 2 · Kenji Kim Goldenbarn · Goldenbarn · 351.00
- Review Manager Auto record 3 · Mei Park Goldenbarn · Goldenbarn · 375.00
- Review Manager Auto record 4 · Sora Kim Goldenbarn · Goldenbarn · 399.00

### Accounts · Review Manager Auto

Table `b0773_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Priority** (`priority_band`, select)
- **Location** (`location_name`, string)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Review Manager Auto party 1 · Minh Park Goldenbarn · Goldenbarn · 338.00
- Review Manager Auto party 2 · Aya Kim Goldenbarn · Goldenbarn · 362.00
- Review Manager Auto party 3 · Wei Park Goldenbarn · Goldenbarn · 386.00
- Review Manager Auto party 4 · Haruto Kim Goldenbarn · Goldenbarn · 410.00

### Money · Goldenbarn

Table `b0773_cash`.

- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Review Manager Auto cash 1 · Linh Park Goldenbarn · Goldenbarn · 349.00
- Review Manager Auto cash 2 · Jiwoo Kim Goldenbarn · Goldenbarn · 373.00
- Review Manager Auto cash 3 · An Park Goldenbarn · Goldenbarn · 397.00
- Review Manager Auto cash 4 · Riku Kim Goldenbarn · Goldenbarn · 421.00

### Crew · Shanghai

Table `b0773_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Review Manager Auto crew 1 · Hana Park Goldenbarn · Goldenbarn · 360.00
- Review Manager Auto crew 2 · Kenji Kim Goldenbarn · Goldenbarn · 384.00
- Review Manager Auto crew 3 · Mei Park Goldenbarn · Goldenbarn · 408.00
- Review Manager Auto crew 4 · Sora Kim Goldenbarn · Goldenbarn · 432.00

### Suppliers · Review Manager Auto

Table `b0773_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Review Manager Auto supply 1 · Minh Park Goldenbarn · Goldenbarn · 371.00
- Review Manager Auto supply 2 · Aya Kim Goldenbarn · Goldenbarn · 395.00
- Review Manager Auto supply 3 · Wei Park Goldenbarn · Goldenbarn · 419.00
- Review Manager Auto supply 4 · Haruto Kim Goldenbarn · Goldenbarn · 443.00

### Diary · Goldenbarn

Table `b0773_diary`.

- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Review Manager Auto diary 1 · Linh Park Goldenbarn · Goldenbarn · 382.00
- Review Manager Auto diary 2 · Jiwoo Kim Goldenbarn · Goldenbarn · 406.00
- Review Manager Auto diary 3 · An Park Goldenbarn · Goldenbarn · 430.00
- Review Manager Auto diary 4 · Riku Kim Goldenbarn · Goldenbarn · 454.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Goldenbarn Owner | admin@example.com | password | Every book, settings, and users |
| Hana Park Goldenbarn | manager@review-manager-auto.test | password | Money, crew, and suppliers |
| Kenji Kim Goldenbarn | staff@review-manager-auto.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Review Manager Auto**. The first sample already there is “Review Manager Auto record 1 · Hana Park Goldenbarn · Goldenbarn”.
3. The lead checks **Money · Goldenbarn** and marks what was paid.
4. Crew changes go on **Crew · Shanghai**. Supplier changes go on **Suppliers · Review Manager Auto**.
5. The day closes with a line on **Diary · Goldenbarn**.
6. Settings is where the owner changes the logo, the China tax, or the CNY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Goldenbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Goldenbarn uses it for the desk assistant: draft a reply, summarize **Diary · Goldenbarn**, or turn a automotive note into a customer message in the language of China.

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

Goldenbarn uses it when a CNY document has to print in the script Shanghai actually uses. An invoice prefix `GOLD-0773`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Review Manager Auto stay readable in the local script. A post, a knowledge article, or a record title from **Review Manager Auto** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Goldenbarn in Shanghai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in CNY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for China and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

