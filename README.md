# Multilingual WordPress Portfolio & Lead Capture

**Custom WordPress theme for a business-automation and web-development studio:** service cards, a filterable portfolio, reusable case pages and inquiry forms in English, Ukrainian and Russian.

![WordPress](https://img.shields.io/badge/WordPress-custom%20theme-21759B?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-vanilla-F7DF1E?logo=javascript&logoColor=black)
![Polylang](https://img.shields.io/badge/i18n-Polylang%20·%20EN%20UA%20RU-0F7B6C)
![Status](https://img.shields.io/badge/status-live-success)

![Cover](docs/screenshots/cover.png)

> **Live project, personal business.** Contact details, analytics IDs and domain names in the code are replaced with placeholders (`example.com`, `hello@example.com`, `GTM-XXXXXXX`).

---

This is my own studio site, so I could make the call I would make for a client: every visitor should end up at a specific inquiry rather than a vague "hello". That shaped the service cards that explain scope, the single case-page template, and the rule that every email link opens the form. The detailed anti-spam logic stays private on purpose; the published code shows the nonce check, sanitisation, escaping and headers.

## At a glance

| | |
|---|---|
| **Business outcome** | A service website that turns visitors into specific, qualified inquiries: each visitor sees what a service includes, a matching case and a short form with a topic. |
| **Core business rules** | Three-step journey: service → relevant case → inquiry · every case page uses one template, so new cases need no code · every `mailto:` link opens the form, so no inquiry leaves the tracked funnel · the live site adds a private anti-spam layer that fails open, so a real lead is never dropped (not published here). |
| **Security by design** | Nonce-verified AJAX form · server-side sanitisation of every field and escaping of every output · security headers (HSTS with a short max-age while rolling out, X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy) with CSP in report-only mode · consent before analytics. |
| **Quality evidence** | Live in three languages with a shared structure · 350+ escaping calls (`esc_html`, `esc_attr`, `esc_url`) across templates · no secrets or contact data in the code. |
| **Start reading here** | [`theme/functions.php`](theme/functions.php) (form handler) → [`theme/single-project.php`](theme/single-project.php) → [`components/services/`](components/services) → [`components/seo/headers-block.php`](components/seo/headers-block.php) |

---

## The problem

A one-person studio offers several different services: process automation, Telegram bots, AI assistants and landing pages. Visitors need to understand quickly what each service includes, see a relevant example, and send a specific request instead of a vague "hi".

## The solution

A site structured around three steps: **see the service → explore relevant work → start an inquiry**.

- **Expandable service cards** keep the overview compact and reveal the scope and tools of each service on demand.
- **Filterable portfolio** (automation, landing pages, monitoring systems) with one-click category filters.
- **Reusable project template:** every case page has the same structure (challenge, solution, stack, desktop and mobile galleries), so new cases are published without new code.
- **Three languages** (EN / UA / RU) with Polylang: translated navigation, content and forms, plus a language switcher in the mobile menu.
- **Inline and pop-up inquiry forms** with a topic selector and privacy consent, sent via WordPress AJAX with nonce verification. Every `mailto:` link opens the form instead of the mail client.
- **Lead protection (private module, not in this repository):** the live site runs honeypot, link-spam and rate-limit checks that fail open, so a real lead is never lost.
- **Technical SEO & privacy:** structured data and meta per language, `llms.txt`, security headers (CSP in report-only mode), cookie consent, Google Tag Manager events for site interactions.

## Screenshots

| Built around inquiries | Service cards |
|---|---|
| ![](docs/screenshots/Slide_01.png) | ![](docs/screenshots/Slide_02.png) |
| **Portfolio filters** | **Case page** |
| ![](docs/screenshots/Slide_03.png) | ![](docs/screenshots/Slide_04.png) |
| **Desktop, mobile, 3 languages** | **Inquiry forms** |
| ![](docs/screenshots/Slide_05.png) | ![](docs/screenshots/Slide_06.png) |
| **One structure, different projects** | |
| ![](docs/screenshots/Slide_07.png) | |

## Architecture

```mermaid
flowchart LR
    V[Visitor] --> FP[Front page<br/>hero · services · portfolio · contact]
    FP --> SC[Service cards<br/>services-data.php]
    FP --> PF[Portfolio filter]
    PF --> CP[Case page<br/>single-project.php template]
    FP & CP --> F[Inline / pop-up form]
    F -->|AJAX + nonce| H[Contact handler<br/>nonce · validation]
    H --> M[wp_mail → inbox]
    PL[Polylang EN · UA · RU] -.-> FP & CP & F
    GTM[Google Tag Manager events] -.-> FP & F
```

## What's in this repository

```
theme/                 Base custom theme (templates, template parts, CSS, JS, contact handler)
  functions.php        Theme setup, Polylang helpers, project post type helpers, AJAX contact form
  single-project.php   Reusable case-study template with desktop/mobile galleries
  template-parts/      Hero, services, portfolio, process, about, contact, pop-up form
components/            Production additions developed later for the live theme
  services/            Expandable service cards and the Services page, data-driven per language
  portfolio/           Filterable portfolio section with language-aware project lookup
  forms/               mailto → pop-up form routing
  seo/                 Meta and structured data, llms.txt, security headers, internal links
  cookie-consent/      Lightweight, language-aware cookie consent
  contact-button/      Floating contact button styles
docs/screenshots/      Portfolio slides
```

> Images, the database and hosting configuration are not included. The anti-spam module is described above but not published, so that it cannot be studied to bypass it.

## Security & privacy

| Threat or failure | Control in this build |
|---|---|
| Forged form submissions (CSRF) | The AJAX handler accepts a request only with a valid WordPress nonce. |
| Malicious input in the form | Every field is sanitised on the server (`sanitize_text_field`, `sanitize_textarea_field`, custom contact sanitiser) before it is emailed. |
| Cross-site scripting through content | Output in templates is escaped with `esc_html`, `esc_attr` and `esc_url`. |
| Clickjacking, MIME sniffing, downgrade attacks | Security headers: `Strict-Transport-Security`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`; `Content-Security-Policy` in report-only mode with hashed inline scripts. |
| Spam bots | Handled on the live site by a private module (honeypot, link-spam and rate-limit checks) that is deliberately not published, so it cannot be studied to bypass it. The published handler provides the nonce check, sanitisation and consent. |
| Privacy | Consent checkbox on every form, cookie consent before analytics, a dedicated privacy policy page. |

## Tech stack

WordPress · PHP · JavaScript · HTML · CSS · Polylang · WordPress AJAX · Google Tag Manager · Rank Math SEO

## My role

Site structure and user journey, WordPress theme development, responsive layouts, multilingual setup, interactive components, inquiry forms, SEO and technical setup.

I built it with Claude Code as my pair programmer. The requirements, business rules, design decisions and testing are mine.

---

*This repository is a portfolio showcase. See [LICENSE](LICENSE).*
