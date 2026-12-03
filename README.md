# Harborgate

In Kathmandu, Harborgate runs Client Billing Lawyer as the daily book of the office, from the first quote to the paid invoice.

![Dashboard of Harborgate](docs/screenshots/dashboard.svg)

Client Billing Lawyer is the professional services desk Harborgate runs in Kathmandu, Nepal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NPR. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Harborgate
- Admin at `/admin` with a dashboard that counts every book in NPR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HARB-0602`
- Three roles: owner, lead, and floor
- Sample rows that name Harborgate and are not the rows of another app
- Chat on the public site
- Nepal profile: NPR, VAT 13%, timezone Asia/Kathmandu, locale ne_NP, address 702 Durbar Marg
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Harborgate uses Client Billing Lawyer to keep the day's work in Kathmandu: the main record, the people who pay, the money in NPR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HARB-0602`

This copy is seeded for Nepal (NPR, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Harborgate only.

## Books

### Client Billing Lawyer

Table `b0602_record`.

- **Matter** (`matter_code`, string)
- **Client** (`client_name`, string)
- **Amount** (`money_amount`, decimal)
- **Window end** (`window_end`, datetime)
- **Tax** (`tax_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Client Billing Lawyer record 1 · Amina Hossain Harborgate · Harborgate · 1878.00
- Client Billing Lawyer record 2 · Yusuf Sultana Harborgate · Harborgate · 1902.00
- Client Billing Lawyer record 3 · Noor Hossain Harborgate · Harborgate · 1926.00
- Client Billing Lawyer record 4 · Farid Sultana Harborgate · Harborgate · 1950.00

### Accounts · Client Billing Lawyer

Table `b0602_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Opened** (`opened_on`, date)
- **Handler** (`handler_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Client Billing Lawyer party 1 · Hana Hossain Harborgate · Harborgate · 1889.00
- Client Billing Lawyer party 2 · Imran Sultana Harborgate · Harborgate · 1913.00
- Client Billing Lawyer party 3 · Sadia Hossain Harborgate · Harborgate · 1937.00
- Client Billing Lawyer party 4 · Rahim Sultana Harborgate · Harborgate · 1961.00

### Money · Harborgate

Table `b0602_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Client Billing Lawyer cash 1 · Lamia Hossain Harborgate · Harborgate · 1900.00
- Client Billing Lawyer cash 2 · Kabir Sultana Harborgate · Harborgate · 1924.00
- Client Billing Lawyer cash 3 · Nusrat Hossain Harborgate · Harborgate · 1948.00
- Client Billing Lawyer cash 4 · Tariq Sultana Harborgate · Harborgate · 1972.00

### Crew · Kathmandu

Table `b0602_crew`.

- **Person** (`crew_name`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Client Billing Lawyer crew 1 · Amina Hossain Harborgate · Harborgate · 1911.00
- Client Billing Lawyer crew 2 · Yusuf Sultana Harborgate · Harborgate · 1935.00
- Client Billing Lawyer crew 3 · Noor Hossain Harborgate · Harborgate · 1959.00
- Client Billing Lawyer crew 4 · Farid Sultana Harborgate · Harborgate · 1983.00

### Suppliers · Client Billing Lawyer

Table `b0602_supply`.

- **Supplier** (`supplier_name`, string)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Client Billing Lawyer supply 1 · Hana Hossain Harborgate · Harborgate · 1922.00
- Client Billing Lawyer supply 2 · Imran Sultana Harborgate · Harborgate · 1946.00
- Client Billing Lawyer supply 3 · Sadia Hossain Harborgate · Harborgate · 1970.00
- Client Billing Lawyer supply 4 · Rahim Sultana Harborgate · Harborgate · 1994.00

### Diary · Harborgate

Table `b0602_diary`.

- **Entry** (`entry_title`, string)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Client Billing Lawyer diary 1 · Lamia Hossain Harborgate · Harborgate · 1933.00
- Client Billing Lawyer diary 2 · Kabir Sultana Harborgate · Harborgate · 1957.00
- Client Billing Lawyer diary 3 · Nusrat Hossain Harborgate · Harborgate · 1981.00
- Client Billing Lawyer diary 4 · Tariq Sultana Harborgate · Harborgate · 2005.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Harborgate Owner | admin@example.com | password | Every book, settings, and users |
| Amina Hossain Harborgate | manager@client-billing-lawyer.test | password | Money, crew, and suppliers |
| Yusuf Sultana Harborgate | staff@client-billing-lawyer.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Client Billing Lawyer**. The first sample already there is “Client Billing Lawyer record 1 · Amina Hossain Harborgate · Harborgate”.
3. The lead checks **Money · Harborgate** and marks what was paid.
4. Crew changes go on **Crew · Kathmandu**. Supplier changes go on **Suppliers · Client Billing Lawyer**.
5. The day closes with a line on **Diary · Harborgate**.
6. Settings is where the owner changes the logo, the Nepal tax, or the NPR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Harborgate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Harborgate uses it for the desk assistant: draft a reply, summarize **Diary · Harborgate**, or turn a professional services note into a customer message in the language of Nepal.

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

Harborgate uses it when a NPR document has to print in the script Kathmandu actually uses. An invoice prefix `HARB-0602`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Client Billing Lawyer stay readable in the local script. A post, a knowledge article, or a record title from **Client Billing Lawyer** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Harborgate in Kathmandu
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in NPR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nepal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

