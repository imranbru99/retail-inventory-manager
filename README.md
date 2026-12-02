# Northlane

Retail Inventory Manager is the operating desk Northlane uses in Dhaka for retail work: customers, stock, money, and the people on the shop.

![Dashboard of Northlane](docs/screenshots/dashboard.svg)

Retail Inventory Manager is the retail desk Northlane runs in Dhaka, Bangladesh. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BDT. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Northlane
- Admin at `/admin` with a dashboard that counts every book in BDT
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NORT-0001`
- Three roles: owner, lead, and floor
- Sample rows that name Northlane and are not the rows of another app
- Chat on the public site
- Bangladesh profile: BDT, VAT 15%, timezone Asia/Dhaka, locale bn_BD, address 101 Gulshan Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Northlane uses Retail Inventory Manager to keep the day's work in Dhaka: the main record, the people who pay, the money in BDT, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NORT-0001`

This copy is seeded for Bangladesh (BDT, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Northlane only.

## Books

### Retail Inventory Manager

Table `b0001_record`.

- **SKU** (`sku_code`, string)
- **Bin** (`bin_code`, string)
- **On hand** (`on_hand`, int)
- **Reorder at** (`reorder_at`, int)
- **Unit cost** (`unit_cost`, decimal)
- **Expiry** (`expiry_on`, date)

Sample rows already loaded:

- Retail Inventory Manager record 1 · Amina Rahman · Northlane · 59.00
- Retail Inventory Manager record 2 · Yusuf Khan · Northlane · 83.00
- Retail Inventory Manager record 3 · Noor Rahman · Northlane · 107.00
- Retail Inventory Manager record 4 · Farid Khan · Northlane · 131.00

### Accounts · Retail Inventory Manager

Table `b0001_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Spend** (`lifetime_spend`, decimal)
- **Account** (`account_name`, string)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Retail Inventory Manager party 1 · Hana Rahman · Northlane · 70.00
- Retail Inventory Manager party 2 · Imran Khan · Northlane · 94.00
- Retail Inventory Manager party 3 · Sadia Rahman · Northlane · 118.00
- Retail Inventory Manager party 4 · Rahim Khan · Northlane · 142.00

### Money · Northlane

Table `b0001_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Retail Inventory Manager cash 1 · Lamia Rahman · Northlane · 81.00
- Retail Inventory Manager cash 2 · Kabir Khan · Northlane · 105.00
- Retail Inventory Manager cash 3 · Nusrat Rahman · Northlane · 129.00
- Retail Inventory Manager cash 4 · Tariq Khan · Northlane · 153.00

### Crew · Dhaka

Table `b0001_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Retail Inventory Manager crew 1 · Amina Rahman Northlane · Northlane · 92.00
- Retail Inventory Manager crew 2 · Yusuf Khan Northlane · Northlane · 116.00
- Retail Inventory Manager crew 3 · Noor Rahman Northlane · Northlane · 140.00
- Retail Inventory Manager crew 4 · Farid Khan Northlane · Northlane · 164.00

### Suppliers · Retail Inventory Manager

Table `b0001_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Retail Inventory Manager supply 1 · Hana Rahman Northlane · Northlane · 103.00
- Retail Inventory Manager supply 2 · Imran Khan Northlane · Northlane · 127.00
- Retail Inventory Manager supply 3 · Sadia Rahman Northlane · Northlane · 151.00
- Retail Inventory Manager supply 4 · Rahim Khan Northlane · Northlane · 175.00

### Diary · Northlane

Table `b0001_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Retail Inventory Manager diary 1 · Lamia Rahman Northlane · Northlane · 114.00
- Retail Inventory Manager diary 2 · Kabir Khan Northlane · Northlane · 138.00
- Retail Inventory Manager diary 3 · Nusrat Rahman Northlane · Northlane · 162.00
- Retail Inventory Manager diary 4 · Tariq Khan Northlane · Northlane · 186.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Northlane Owner | admin@example.com | password | Every book, settings, and users |
| Amina Rahman Northlane | manager@retail-inventory-manager.test | password | Money, crew, and suppliers |
| Yusuf Khan Northlane | staff@retail-inventory-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Inventory Manager**. The first sample already there is “Retail Inventory Manager record 1 · Amina Rahman · Northlane”.
3. The lead checks **Money · Northlane** and marks what was paid.
4. Crew changes go on **Crew · Dhaka**. Supplier changes go on **Suppliers · Retail Inventory Manager**.
5. The day closes with a line on **Diary · Northlane**.
6. Settings is where the owner changes the logo, the Bangladesh tax, or the BDT label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Northlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Northlane uses it for the desk assistant: draft a reply, summarize **Diary · Northlane**, or turn a retail note into a customer message in the language of Bangladesh.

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

Northlane uses it when a BDT document has to print in the script Dhaka actually uses. An invoice prefix `NORT-0001`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Inventory Manager stay readable in the local script. A post, a knowledge article, or a record title from **Retail Inventory Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Northlane in Dhaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in BDT
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Bangladesh and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

