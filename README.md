# Holt Holdings WordPress Theme

A custom lightweight WordPress theme for `holtholdings.us`, built as Austin Holt's multi-page portfolio for businesses, public projects, digital products, field guides, affiliate resources, merchandise, and Holt Holdings LLC updates.

Current release: **1.25.1**. This focused privacy/reliability follow-up preserves the completed 1.25.0 visual modernization, grouped navigation and owner-supplied project stories. The earlier story-facts requests below are historical and resolved. Jewelry Making is intentionally removed from Holt Holdings; Amazon storefront curation remains untouched. See [December 11 verification and remaining work](docs/review-2026-12-11.md).

**Security follow-up, December 8:** SiteGround account 2FA is complete, confirmed by the owner. Host-wide HTTPS/login enforcement, HTTP `siteurl`, readme protection and software updates still need authorized admin/recovery access. See [current hosting/security handoff](docs/security-review-2026-12-08.md). No production configuration or software changed in this pass.

**December 11 access boundary:** Do not retry SiteGround browser access or request mini-PC setup during repository work. Hosting controls, restore/staging verification, plugin/stock-theme updates and SSH are explicitly deferred. Do not use a theme/database workaround for `siteurl` or static-file protection.

For current link editing and reporting, see [Link maintenance and reporting](docs/link-maintenance.md). Release history and the retained owner/admin backlog follow below.

## Public site architecture

The current theme uses a concise homepage plus seven dedicated pages:

- `/businesses-projects/` — operating businesses, public projects, and clearly labeled works in progress
- `/digital-products/` — Low Volt Vault, Payhip, and the categorized guide catalog
- `/tools-resources/` — tools, technology, business resources, and affiliate disclosure
- `/merch/` — merchandise catalog and secure request form
- `/links/` — branded creator links, Amazon directory and featured Low Volt Vault
- `/about/` — Austin Holt, field experience and public social links
- `/contact/` — general inquiries, collaborations, product support, and merchandise routing

The theme creates a missing managed page by slug but never overwrites an existing page. Templates keep content sourced from the existing configuration arrays in `functions.php`, and the homepage intentionally previews rather than duplicates the full catalogs.

## Repository Structure

This repository is intended to be the source of truth for the WordPress theme. The editable theme files live at the repository root for Git deployment compatibility.

The root includes:

- `style.css`
- `functions.php`
- `index.php`
- `header.php`
- `footer.php`
- `front-page.php`
- `page.php`
- `assets/`
- `README.md`
- `screenshot.png`

The WordPress theme header is in the top-level `style.css`. The theme name is **Holt Holdings**.

## Git Deployment

For Deployer for Git or a similar WordPress Git deployment plugin, use this repository URL placeholder:

`https://github.com/<YOUR-GITHUB-USERNAME>/holt-holdings-wp-theme`

Current GitHub repository for this theme:

`https://github.com/austindholt/holt-holdings-wp-theme`

Recommended deployment target inside WordPress:

`wp-content/themes/holt-holdings`

If the GitHub repo is private, the deployment plugin may require authentication, a deploy key, a GitHub token, or a Pro/private-repo feature. Do not commit SiteGround credentials, WordPress admin credentials, API keys, tokens, or private deployment secrets to this repository.

## GitHub Actions Deployment

This repo is connected to WordPress through the Deployer for Git plugin. The GitHub Actions workflow at `.github/workflows/deploy-wordpress-theme.yml` triggers the WordPress theme update after pushes to the `main` branch.

Required GitHub Actions repository secret:

- `WP_DEPLOY_URL`

`WP_DEPLOY_URL` should contain the Deployer for Git Push to Deploy URL. The deploy URL must never be committed to this repository, printed in docs, or stored in code.

The workflow also supports manual runs from the **Actions** tab in GitHub using **Deploy WordPress Theme > Run workflow**.

To manually trigger a deploy from GitHub:

1. Open the repository on GitHub.
2. Go to **Actions**.
3. Select **Deploy WordPress Theme**.
4. Click **Run workflow**.
5. Choose the `main` branch and confirm.

The workflow logs should show that the Deployer for Git endpoint was called and should display the HTTP status code without printing the secret URL.

## Installation

1. In WordPress, go to **Appearance > Themes > Add New > Upload Theme**.
2. Upload `holt-holdings.zip`.
3. Activate **Holt Holdings**.
4. Go to **Settings > Reading** if you want to assign a static homepage.
5. Go to **Appearance > Menus** and assign menus to **Primary Menu** and **Footer Menu**.

## Editing Site Content

The main homepage copy and public links can be edited in **Appearance > Customize > Holt Holdings Home**. The source defaults live in the centralized `holt_holdings_home_config()` section of `functions.php`.

- Hero headline and subheadline
- Low Volt Crash Course link
- DIY Website Builder / Website Launch Kit link
- Camera Systems Field Guide link
- ExacqVision Storage Server Setup Checklist / Field SOP link
- Money product bundle link
- Homeowner AC Tips / Home Cooling Guide link
- BitReady Index project and GitHub links
- LowVoltHolt Payhip Store and field guide links
- Low Volt Vault growing resource library link
- Amazon affiliate/resource links
- Contact email
- Business links
- Social links, including Linktree, Facebook, Instagram, YouTube, TikTok, and Hands On Idaho social links

General Holt Holdings / Austin Holt contact uses `holtholdingsllc@outlook.com`. Merchandise notifications use the separate **Merch Request Notification Email** Customizer setting, which defaults to the same address. Business-specific contact details, such as Hands On Idaho phone/email details, stay with their own business pages or sections.

Unknown public links are kept empty so the theme hides them or renders non-clickable Coming Soon / Under Construction labels instead of misleading placeholder buttons.

### Low Volt Vault and Payhip

Low Volt Vault (`https://lowvoltvault.com`) is a live subscription web application developed by Holt Holdings LLC for low-voltage technicians, with Free and Pro resources. The homepage and portfolio feature it directly. Payhip remains available for individual downloads. Current Pro pricing lives on the product website; this company site does not duplicate pricing tables.

Amazon affiliate links use `rel="sponsored noopener noreferrer"` and include a visible disclosure near the resource cards and in the footer.

## Google Analytics 4

GA4 support is optional and disabled by default. To enable it:

1. In WordPress, go to **Appearance > Customize > Holt Holdings Home**.
2. Add your GA4 Measurement ID in **GA4 Measurement ID**.
3. Use an ID that starts with `G-`, such as `G-XXXXXXXXXX`.
4. Publish the Customizer change.

If the field is blank or invalid, the theme outputs no Google Analytics script. The theme also skips the GA4 tag for logged-in admins who can manage options, so admin browsing is less likely to pollute analytics.

To verify GA4:

1. Open your site in a private/incognito browser window.
2. Visit **Reports > Realtime** in Google Analytics.
3. Click a Payhip, Amazon, or business link and watch for the `outbound_click` event.

Google Analytics can take a little time to start showing data outside Realtime.

## Weekly Audits

The workflow at `.github/workflows/weekly-site-audit.yml` runs every Monday morning and can also be triggered manually from GitHub Actions with **Weekly Site Audit > Run workflow**.

It runs `.github/scripts/site-audit.mjs` against the live site at `https://holtholdings.us` and checks:

- homepage HTTP 200
- Holt Holdings title/content
- correct Holt Holdings contact email and mailto link
- old `hello@holtholdings.us` email is not present
- required Payhip, Amazon, business, and social links are present
- BitReady project and GitHub links are present
- no empty clickable social links or fake `href="#"` links
- internal same-page anchor destinations exist
- Amazon links use `rel="sponsored noopener noreferrer"` and open in a new tab
- affiliate disclosure is visible
- footer portfolio disclaimer is visible and the deployment version meta tag is present in page source
- internal links are reachable
- external links are checked where practical, with bot-protected third-party failures deduplicated as warnings
- title tag, meta description, Open Graph tags, canonical URL, one H1, and image alt basics
- `https://holtholdings.us/sitemap.xml`
- `https://holtholdings.us/robots.txt`
- a lightweight responsive smoke audit at mobile, tablet, and desktop widths

Critical failures cause the workflow to fail: live site unreachable, wrong/old contact email, required links missing, affiliate disclosure missing, sitemap/robots unavailable, missing basic SEO tags, or broken internal links.

Warnings do not fail the workflow: external link check issues, missing image alt text, or optional Lighthouse score concerns.

There is also a source-level workflow at `.github/workflows/weekly-link-audit.yml` that checks the theme repository for required URLs and blocked placeholder regressions.

## Search Console

Google Search Console setup is manual:

1. Add `holtholdings.us` to Google Search Console.
2. Submit the sitemap: `https://holtholdings.us/sitemap.xml`.
3. Check indexing and search performance periodically.

## Logo

The theme supports the WordPress custom logo feature. Add the Holt Holdings logo in **Appearance > Customize > Site Identity > Logo**. If no custom logo is uploaded, the header falls back to the text `Holt Holdings.`.

The uploaded logo is also included in the theme at `assets/images/holt-holdings-logo.jpeg` for convenience.

## Fallback Zip Build

Git deployment should be the primary update path going forward. If you need a manual upload package, run this from the repository root in PowerShell:

```powershell
.\build-theme-zip.ps1
```

This creates `holt-holdings.zip` as a fallback upload artifact. The zip file is ignored by git and should not be treated as the source of truth.

## Included Files

- `style.css`
- `functions.php`
- `index.php`
- `header.php`
- `footer.php`
- `front-page.php`
- `page.php`
- `assets/js/navigation.js`
- `assets/images/holt-holdings-logo.jpeg`
- `screenshot.png`

## Notes

- No paid plugins are required.
- The theme registers Primary and Footer menu locations.
- Unknown business, product, and social links should stay empty until a real URL is ready.
- The design is mobile-first, responsive, and intentionally lightweight.

## Changelog

### 1.12.0

- Added and organized newer Payhip products into Featured Products, Free Field Guides and Resources, and Money and Business Resources.
- Added current Hands On Idaho, Dirty Dumps, personal social, Amazon storefront, and BitReady links while preserving existing valid Payhip, Amazon affiliate, review, and social links.
- Kept Wireman public but non-clickable as Under Construction because the public URL did not return a normal success status during testing.
- Added homepage JSON-LD for Austin Holt, Holt Holdings LLC, the website, and the rendered hub item list.
- Improved mobile button stacking, focus indicators, skip-to-content support, social accessible labels, and contact mailto rendering.
- Expanded the weekly live-site audit for required rendered links, placeholder href regressions, canonical/Open Graph metadata, footer disclaimer, deployment marker, internal anchors, and responsive smoke checks.

### 1.11.4

- Added dedicated canonical URL support for the homepage and singular WordPress pages.
- Updated the weekly site audit to verify the homepage canonical URL and accept normal canonical tag attribute ordering.
- Kept third-party Payhip, Amazon, and social platform request failures as warnings while continuing to require those links in the homepage HTML.

### 1.11.3

- Added optional GA4 Measurement ID support through the WordPress Customizer.
- Added outbound click event tracking for Payhip, Amazon, and business/social links when GA4 is configured.
- Added a weekly live-site audit workflow for availability, required links, affiliate disclosure, SEO basics, sitemap, robots.txt, and practical broken-link checks.
- Added Search Console setup notes.
- Updated the fallback zip build script to exclude local bookkeeping/script folders from manual theme packages.

### 1.11.2

- Fixed the general Holt Holdings contact email to `holtholdings@outlook.com`.
- Updated the contact CTA to use the exact `mailto:holtholdings@outlook.com` link.
- Added compatibility handling so an older saved `hello@holtholdings.us` Customizer value is treated as `holtholdings@outlook.com`.
- Confirmed current Payhip, Amazon, business, and social links remain centralized in `functions.php`.

### 1.11.0

- Repositioned the homepage as an Austin Holt / Holt Holdings personal-brand hub instead of a local service site.
- Added current LowVoltHolt Payhip store and field guide products.
- Added Amazon Storefront, Prime, Audible, and Amazon Business resource links with affiliate disclosure.
- Added Dirty Dumps, Hands-On Idaho Google Review, and updated Hands-On Idaho Facebook links.
- Added lightweight homepage SEO/Open Graph tags and a Resources navigation path.
- Updated the weekly link audit for the current Payhip, Amazon, business, and social URLs.

### 1.10.0

- Replaced placeholder social buttons with real Linktree, Instagram, YouTube, TikTok, Facebook, Hands On Idaho, and Payhip product links.
- Added the ExacqVision Storage Server Setup Checklist / Field SOP digital product.
- Hid unknown social links instead of rendering empty clickable placeholders.
- Kept Dirty Dumps disabled from the public homepage and Wireman/Drill Bit Index as non-clickable Coming Soon items.
- Added a weekly GitHub Actions link audit for required public URLs and blocked placeholder regressions.

### 1.9.0

- Improved GitHub Actions deploy logging without exposing the Push to Deploy URL.
- Added clearer curl failure behavior and retry handling for Deployer for Git.
- Added an auto deploy workflow test HTML comment.

### 1.8.0

- Hardcoded the known public URLs for Hands On Idaho, DIY Website Builder, and Low Volt Crash Course in the rendered homepage config.
- Removed old product hash fallback values from the rendered homepage data path.
- Added a visible footer Payhip test link and source comment for live verification.

### 1.7.0

- Forced known external product/business links to their real URLs even when older WordPress Customizer hash placeholders are saved.
- Added a visible footer verification line for the external product link fix.
- Added an external product links deployment verification HTML comment.

### 1.6.0

- Fixed external link rendering so known external URLs open in a new tab with safe `noopener noreferrer` attributes.
- Added helper functions for external link detection and button link output.
- Changed unknown social placeholders into non-clickable Coming Soon items instead of misleading hash links.
- Added an external-link deployment verification HTML comment.

### 1.5.0

- Reworked the homepage into a personal link tree / portfolio hub.
- Added Featured Links for Hands On Idaho, DIY Website Builder, Low Volt Crash Course, and Wireman.
- Added real product URLs for DIY Website Builder and Low Volt Crash Course.
- Kept Dirty Dumps in disabled internal config only; it is not rendered publicly.
- Updated Wireman and Drill Bit Index copy to stay intentionally limited and non-active.
- Added a rendered theme version HTML comment for GitHub-to-WordPress deployment checks.

### 1.4.0

- Added GitHub Actions deployment automation for Deployer for Git.
- Documented the required `WP_DEPLOY_URL` repository secret and manual workflow trigger.
- Added a footer HTML comment for deploy automation verification.

### 1.3.0

- Updated the theme color palette to match the Holt Holdings navy and white logo direction.
- Added a stronger Follow the Build social section with Facebook and other placeholder links.
- Added the DIY Website Builder / Website Launch Kit digital product card.
- Kept Wireman positioned as a family tool project under construction.
- Added a footer HTML comment for testing the Deployer for Git workflow.

### 1.2.0

- Moved the editable WordPress theme source to the repository root for Git deployment.
- Added Git deployment notes and fallback zip build process.
- Added `Update URI` theme header pointing at the future GitHub repo path.

### 1.1.0

- Updated positioning so Holt Holdings reads as a portfolio and project hub.
- Clarified Wireman as a family tool project under construction.
- Added footer disclaimer and improved custom logo fallback behavior.
## Version 1.13.0

- Adds a responsive `#merch` catalog for Holt Holdings, Low Volt Holt, and Hands On Idaho hats and shirts.
- Adds a secure merchandise inquiry form with WordPress nonce validation, server-side sanitization, a honeypot, allow-listed products, and `wp_mail` delivery to the configured Holt Holdings contact email. The form does not collect payment or reserve inventory.
- Keeps merchandise inventory in the `merchandise` array returned by `holt_holdings_home_config()`. Add photos, confirmed shirt prices, colors, sizes, availability, and future checkout URLs there.
- Preserves Payhip as the price and checkout source of truth. Product cards use the existing configured Payhip URLs and do not cache prices.
- Replaces hardcoded live-audit link inventories with rendered-card validation, one warning per bot-protected host, explicit `#products`/`#merch` checks, and repository-versus-live version matching.
- Makes deployment fail when the webhook responds but production does not report the committed theme version after retries.

### Merchandise request flow

Requests post to WordPress `admin-post.php`, are sanitized and validated, and are emailed through the site's configured mail system. Successful delivery depends on working WordPress mail configuration. Availability and final totals are confirmed manually; submission is not a reservation.

As of version `1.13.1`, every validated request is first stored as a private **Merch Request** in the WordPress dashboard. The request records the configured destination and whether WordPress accepted or rejected the email handoff. A successful `wp_mail()` return does not prove inbox delivery, so the public confirmation no longer claims that an email was delivered.

Version `1.15.0` limits request review to administrators, adds customer/product/fulfillment/request-status columns, and rejects rapid duplicates, excessive submissions, invalid fulfillment values, oversized fields, and header-injection input. Merchandise entries support separate square front and angled photos plus optional design, item color, logo/thread color, price, quantity, reorder, style/closure, and size fields; empty values stay hidden publicly.

Form storage in WordPress confirms the form works. If a request appears under **WordPress Admin → Merch Requests** but no notification email arrives, the remaining issue is WordPress mail deliverability/SMTP, not the form itself.

To test manually, submit the public merchandise form with a monitored requester email and note the request number in the confirmation. Open **WordPress Admin → Merch Requests**, find the same request number, and confirm the attempted destination is `holtholdingsllc@outlook.com`. The list and request details will show either **Accepted by WordPress mail** or **Email handoff failed**. “Accepted” confirms only that `wp_mail()` handed the message to the configured mail system; verify the Outlook inbox and junk folder separately.

### Deployment troubleshooting

The deploy workflow sends Deployer for Git a GitHub-compatible `push` event payload, then polls the public homepage for the `holt-theme-version` meta tag. If the webhook is green but the marker remains stale, open **WordPress Admin → Deployer for Git → Holt Holdings theme → Update Theme**, then rerun the deploy and weekly site audits. The secret deployment URL is never printed.

### Audit behavior

Confirmed HTTP 404/410 responses and broken internal links fail. Payhip and other known bot-protected hosts returning 401, 403, 405, 429, or a timeout produce one deduplicated warning per host when the rendered anchor itself is valid.



## Version 1.17.0 review workflow

This batch preserves WordPress and all existing routes, integrations, mail handling, and Customizer link settings. Low Volt Vault is now featured as a live Holt Holdings LLC product on the homepage, portfolio, Digital Products, About, and footer. Merchandise and individual download catalogs stay on their dedicated pages.

Production still deploys from `main`. Do not merge or manually run the production workflow before review and WordPress staging validation.

For a local visual preview (PHP 8+), run from the repository root:

```powershell
php -S localhost:8787 scripts/preview-router.php
```

Open http://localhost:8787. The router renders the actual templates with a minimal WordPress compatibility shim and default settings. It has no database or mail system, emits noindex metadata, and blocks submissions. It is excluded from the theme ZIP. It does not verify WordPress plugin behavior, saved Customizer settings, stored requests, SMTP delivery, or analytics collection.

Before production release, apply this branch to a WordPress staging copy and verify the existing merchandise form, saved Customizer settings, site identity, analytics and metadata/plugin interactions there. Clear site caching after the approved release and check the theme version marker is 1.17.0.

## Version 1.18.0 release notes

The November 30 follow-up uses `improve/parent-brand-november` and the existing `main` → GitHub Actions → Deployer for Git release path. The owner authorized safe deployment after local/public QA and reported a fresh SiteGround production backup and staging copy. Those SiteGround restore points were not independently verified through the code workflow; no staging deployment target was exposed by the connected site list. Local previews do not replace a full WordPress staging test.

Rollback: revert this release commit on `main`, give that rollback a new theme version for the deploy verifier, and push through the same workflow. The pre-release source is `08a898d34c6a644710d3ceaba2c5a7583fd28f5d`. This release does not migrate the database or change saved settings. Dirty Dumps remains in the configuration with its business visibility set to false and its social status set to hidden. Restore those flags to feature it again.

Low Volt Vault links include fixed UTM labels (`utm_source=holtholdings.us`, `utm_medium=referral`, `utm_campaign=company_site`, plus placement). They add no visitor identifiers, cookies, or third-party scripts. Destination analytics must report campaign traffic for totals to be visible. The existing optional GA4 outbound handler also covers the hero, About, and footer links and suppresses its events when Do Not Track or Global Privacy Control is enabled. GA4 was not configured on the public site during this release; no collection or reporting is claimed.

Run focused regression checks with `node .github/scripts/theme-smoke.mjs http://localhost:8787` (or the production origin). Existing `.github/scripts/site-audit.mjs` also checks the hidden project and accepts production campaign URLs. Keep the merchandise POST handler and contact routing unchanged; a public form-render check does not establish inbox delivery.

## Reliability and conversion follow-up (1.19–1.20)

1.19 was deployed from `eed3ae5` and passed the new verifier on its first attempt. Public HTTP GET/HEAD requests now receive a no-store 302 to the matching HTTPS path/query. WordPress admin, POST, staging domains and static files are outside this theme redirect. The remaining host-wide step is **Site Tools → Security → HTTPS Enforce → holtholdings.us → On**, followed by checking static files and login routes. Do not change DNS or add HSTS until all host behavior is verified. See [SiteGround's instructions](https://www.siteground.com/kb/how-do-i-enforce-https).

Only `/merch/` and its results bypass shared caching, keeping nonces fresh. A single deliberately incomplete production POST confirmed a fresh nonce passed validation before required-field rejection, with no request stored or email sent. Offline handler tests exercise simulated private storage, mail failure, duplicates, rate limits and malformed inputs; they are not proof of real database persistence or inbox delivery. Browser tests intercept POSTs and cover expired forms, retained entries, failures, confirmation, product selection, keyboard focus and no-JavaScript fallbacks.

The 1.18 failed workflow attempt received no version marker eight times after a successful webhook. Its response body/type was not logged, so the exact server cause cannot be established. A later retry worked without source changes. The new verifier uses a fresh URL each attempt, bounded requests/backoff, status/type/size diagnostics, and requires both a matching version and matching stylesheet hash. It still fails on stale assets, error responses, missing markers and network failure. Production jobs are serialized. No deployment secret or response body is logged.

Run `node --test .github/scripts/verify-deployment.test.mjs` and `php .github/scripts/theme-behavior.test.php` for offline regressions. Run the live verifier only when the repository version is expected to be deployed. Roll back through Git by reverting the relevant release commits and incrementing the version for verification; no database migration is involved.

### Referral reporting

The existing Jetpack Stats connection exposes outbound click reports, and its current click event contains the full tagged destination. In **WordPress.com → Stats → Traffic → Clicks**, choose the period and expand Low Volt Vault. These are clicks, not unique visitors or confirmed arrivals; dashboard retention of every query-parameter breakdown is not established. Small counts may include release testing, so exclude QA windows when assessing real engagement. See [Jetpack's metric definitions](https://jetpack.com/support/jetpack-stats/traffic-dashboard/#clicks).

Every theme link uses `utm_source=holtholdings.us`, `utm_medium=referral`, `utm_campaign=company_site` and `utm_content=<page>_<placement>`. Examples: `home_hero`, `home_feature`, `home_feature_library`, `businesses-projects_feature`, `digital-products_product`, `about_about`, and page-specific footer values. The final Low Volt Vault URL must retain all four values after redirect. No visitor IDs or new tracking libraries/cookies are added.

To answer **visitors who arrived**, confirm later that Low Volt Vault's existing analytics captures landing-page campaign parameters and reports users/sessions filtered to source `holtholdings.us`, medium `referral`, campaign `company_site`, grouped by content. Count users/sessions according to that product's consent and bot-filtering rules; do not label click counts as people. No destination configuration was changed. Holt Holdings' optional GA4 event also now includes `link_placement` and `source_path`; it remains inactive unless the existing measurement ID setting is configured. Do not add a second tracker merely to duplicate Jetpack counts.

### Remaining hosting, compatibility and editorial work

- The connected site list exposes production, but no accessible Holt Holdings staging destination. Confirm the staging URL/deployment target and backup restore access; never push the staging database wholesale over production.
- SiteGround CDN (Free only), Memcached plus Speed Optimizer connection, cache utilization, and Security Optimizer settings still require SiteGround/admin access. Preserve all four essential plugins: Deployer for Git, Jetpack, Security Optimizer and Speed Optimizer.
- No theme code depends on the SiteGround AI Agent. The [official changelog](https://wordpress.org/plugins/sg-ai-studio/#developers) lists 2.0.1 (November 30) after 2.0.0's execution/UI feature changes; compatibility with this site's authenticated workflows is untested. Update it on staging first rather than bundling a production plugin update with theme work. SiteGround Central likewise remains untouched. No additional published posts were found; the default Sample Page remains Draft.
- Dedicated SSH/WP-CLI is still unconfigured. Later create a site-scoped SSH key/user from the mini PC, verify the host fingerprint and document the specific Holt Holdings paths. Do not reuse credentials, put private keys in this repository, or include Wireman in scripts.
- **COMPLETE, owner-confirmed December 1:** production merchandise request #29 was stored in WordPress and its notification arrived with correct submitted data. No additional live submissions are needed unless a future handler change warrants one controlled regression test.

### Authentic assets and factual stories to supply later

- **About:** a natural portrait of Austin at a workbench or on a job, portrait 4:5, roughly 1200 px or more. No customer/security-sensitive details.
- **Low Volt Vault feature:** a real desktop screenshot of the public library or a representative public guide, landscape 16:10, around 1600 px wide, without account/customer data.
- **Homepage company section:** a genuine landscape photo of field notes, a workbench, or cabling/tools in use, with permission to publish.
- **Ventures:** one photo of an actual prototype or finished Hands On Idaho project, clearly labeled with its true status and permission to show it.

For each short project story, supply: the concrete problem, what Austin personally built/did, why that approach was chosen, what exists today, and one specific lesson or verified outcome. For Low Volt Vault, explain what prompted the library and how field material is selected/reviewed. For secondary ventures, confirm present availability before changing their status. No factual placeholders or fabricated imagery are published.

### Resume verification and accessibility follow-up (1.20.2)

The interrupted 1.20.1 release was already committed as `37ed4ef3e57f6ccf6b4083218c533ff26344823e`, on both `main` and `improve/reliability-conversion-119`. Deployment run `46570312147` and the subsequent weekly audit passed. No uncommitted or newly created repository files remained at resume. That release was preserved, not redeployed needlessly.

Repeated production checks passed for all seven public pages at 320, 375, 768 and 1440 px: no horizontal overflow, broken images, browser exceptions or console errors. HTTP public-page requests redirect to HTTPS without loops; canonical URLs are HTTPS; ordinary pages show cache hits while the merchandise form remains uncached. All tagged Low Volt Vault URLs returned 200 and preserved their campaign values, including library links; pricing also returned 200. Sitemap, robots, social image, contact links and the hidden Sample Page passed. Offline tests retain editor style handles on ordinary WordPress content pages; a full authenticated WordPress staging test remains outstanding.

Measured homepage HTML fell from 31,517 bytes at 1.18 to 16,988 bytes at 1.20.1 (46% smaller). In the same browser harness, visible navigation-plus-resource transfer fell from 25,139 to 22,798 bytes (9%); cross-origin resources without timing permission may not be included. These are individual QA measurements, not field Core Web Vitals or a Lighthouse score. System fonts remain local; no new libraries or tracking scripts were added.

The next small patch fixes observed usability gaps: product links had placed the form heading beneath the sticky header and native anchor navigation displaced the intended input focus. Missing URLs also showed an empty-content message. 1.20.2 adds unobscured form anchors, explicit required-field guidance, stronger field focus, mobile menu dismissal, and a real 404 recovery template. It does not redirect missing URLs to successful pages; see [Google's guidance on helpful 404 responses](https://developers.google.com/search/docs/crawling-indexing/troubleshoot-crawling-errors).

The local form/browser suite intercepts submissions before they reach WordPress. It covers nonce refresh, retained entries, keyboard feedback, network/storage/mail-failure messages, duplicate-click prevention and no-JavaScript fallbacks. Production storage and delivery were subsequently confirmed by the owner for request #29 on December 1. No automated live submission was needed.

### Editorial placements for the next factual additions

| Location | Real asset and preferred shape | Why it helps | Facts needed for the accompanying short story |
| --- | --- | --- | --- |
| About, beside the company introduction | Austin working at a bench or on site; portrait 4:5, at least 1200 px | Puts a real person behind the company | Your role, relevant field experience, and why you began building products |
| Homepage Low Volt Vault feature | Public library or representative guide screenshot; landscape 16:10, about 1600 px wide | Shows the working product rather than an abstract illustration | The recurring field problem that prompted it, what you built, and how material is selected/reviewed |
| Homepage company section | Your actual notes, bench or cabling work; landscape 3:2 | Connects the practical approach to real work | One concrete problem, your approach, and a specific lesson you can substantiate |
| Ventures secondary-project story | An actual finished Hands On Idaho job or prototype; landscape 4:3 | Gives secondary work a factual example without equal billing to Low Volt Vault | Which project, permission to show it, your contribution, current status/availability and a verified result |

Remove customer details, credentials, site-security details and third-party material you do not have permission to publish from supplied assets. These are editorial plans only; no fake images, invented outcomes or public placeholders have been added.

## December 1 visual release — 1.21.0

Baseline: live 1.20.2, commit `aec59b01bf4eeb5758d4d5a63a1ad2ed1a48c502`. Work continues on `improve/authentic-visual-121`, using the existing main → GitHub → Deployer for Git workflow. The owner's November 30 backup and Git history remain the rollback path; authenticated staging/restore verification remains open. This release writes no database/settings migrations and uploads no media.

The earlier missing-imagery limitation is resolved. Existing uploads were inspected through the WordPress connector. The homepage now combines an editorial introduction, a dark full-width Low Volt Vault feature, a field-image story, secondary project/resource links and a compact contact row. About pairs Austin's portrait with a short first-person introduction. Ventures gives Low Volt Vault the main visual feature and presents BitReady Index, Hands On Idaho and the existing Wireman description as quieter rows. No Wireman site or infrastructure was accessed.

### Media source and placement

| Media | Used where | Delivery |
| --- | --- | --- |
| #30, Low Volt Vault desktop homepage | Homepage and Ventures, wide-screen flagship feature | Existing 300/768/1024/1536 px WordPress derivatives; desktop-only responsive preload |
| #31, Low Volt Vault mobile library | Same feature at widths up to 600 px | Native picture source using existing mobile derivatives, lazy loaded; CSS frames the product UI and excludes phone/browser chrome |
| #32, access-control panel | Homepage field-experience section | Existing 225/768 px derivatives, lazy loaded; no client/job identification |
| #34, Austin portrait | About introduction | 384/768 px WebP sources (18,034/48,052 bytes), with existing WordPress PNG derivatives as fallback; eager/high priority and reserved dimensions |
| #33, SALTO cabinet | Not used | Preserved in media library; a second similar field photo would add little to this page flow |

`assets/images/media-manifest.json` records only the approved public attachment derivative URLs, dimensions and alt text. The renderer retains WordPress's image filters when available and uses those bounded sources in the local preview. Full originals are excluded from source sets. WordPress-generated sizes follow [the core responsive-image API](https://developer.wordpress.org/reference/functions/wp_get_attachment_image/). If these attachments are deliberately replaced, refresh the manifest and portrait renditions rather than uploading duplicates.

The portrait WebPs are deterministic format/size conversions of #34's existing 768×960 PNG derivative, using Sharp quality 84; no AI image generation, retouching or content alteration. Original uploads and metadata are unchanged. System fonts, existing JS and tracker configuration remain unchanged.

### Validation and reporting

Local PHP lint, handler/verifier regressions, seven-route smoke checks, mocked form recovery, input retention, keyboard and no-JavaScript behavior passed. The visual harness covers 320/375/393/430/768/1440 px. Separate DPR-2 checks cover image selection, dimensions, payloads, portrait WebP delivery, single art-directed product download and layout stability. The local observed layout-shift total stayed below 0.001; this is a lab check, not field Core Web Vitals.

The photography adds useful transfer bytes compared with the previous almost text-only site. At DPR 2 the inspected homepage screenshot is about 185–209 KB and the field photo 102 KB; the portrait is at most 48 KB in WebP-capable browsers. No claim is made that the image-rich homepage is lighter than 1.20.2. Production network measurements are recorded with the release QA.

Existing campaign parameters are retained. Clicking product imagery adds `home_product_image` or `businesses-projects_product_image`. To confirm arriving users later, Low Volt Vault's existing analytics must capture landing-page UTM parameters and report users/sessions for source `holtholdings.us`, medium `referral`, campaign `company_site`, grouped by content. Jetpack click counts remain clicks, not arrivals or unique people. No destination analytics/infrastructure was changed and no new tracker was added.

### Remaining facts and infrastructure

- **Merchandise storage/email: COMPLETE.** Owner verified request #29 and correct notification contents. Form code is unchanged in this design release; automated browser POSTs are mocked locally.
- **Stories:** for Low Volt Vault, BitReady Index and Hands On Idaho, supply only the problem, what Austin did, current status, and a factual result or lesson. Existing layouts can accommodate short stories once those facts are supplied; no placeholder stories are published.
- **Additional imagery:** an actual BitReady prototype photo would add the most value to the project index. Clear merchandise photos can wait until merchandise becomes a priority. More founder or field photography is not needed for this release.
- **Hosting/admin:** host-wide HTTPS enforcement, Free CDN, Memcached, security review, staging/restore validation and a staged SiteGround AI Agent compatibility review remain open.
- **SSH/WP-CLI:** still unconfigured; retain dedicated site-scoped access setup from the mini PC as future work.

Highest-value next steps: confirm destination referral reporting; add short factual product stories and a BitReady photo; validate staging/restore access before hosting/plugin changes.

## December 1 production verification and Weekly Link Audit repair

Production 1.21.0 from `b91b9f9412baeff44565d50d3ee24820b85d114c` deployed successfully in [run 46601716929](https://github.com/austindholt/holt-holdings-wp-theme/actions/runs/46601716929). The resumed branch was clean and matched remote main. This follow-up preserves its public design, images, forms and theme version; changes are limited to CI checks and documentation.

### Exact audit failure

[Weekly Link Audit #34, run 46583193032](https://github.com/austindholt/holt-holdings-wp-theme/actions/runs/46583193032), at `37ed4ef`, failed with `FAIL: Digital product positioning is missing.` Its static check required the literal heading `Individual Guide Downloads`. Release commit `86125cf` had shortened the heading to `Individual downloads` while retaining the configured catalog. There was **no failed URL or network request in that workflow**, and 1.21.0 still carried the stale assertion. This was a copy-dependent test defect, not DNS, redirects, query parameters, rate limiting or a deployment failure.

The configuration checks now live in `.github/scripts/link-config-audit.mjs`, with all previous safeguards retained. The repaired assertion checks that the Digital Products template renders `holt_holdings_product_catalog( $config['digital_products'] )`, independently of the heading. Regression mutations prove that removing/disconnecting the catalog, removing the production product URL, removing a homepage route, nonce validation, request storage or a required template fails. The configuration audit and its tests run before deployment as well as in the weekly workflow. Network retries were not added to a static check. Live HTTP destinations remain covered by the separate Weekly Site Audit.

### Production evidence

- All 42 route/width combinations passed at 320, 375, 393, 430, 768 and 1440 px; zero browser exceptions, console errors, broken images or horizontal overflow. Desktop/mobile screenshots were reviewed. The editorial hierarchy, dark flagship section, authentic field context, quieter project rows and portrait composition remain intact; no additional visual changes were justified.
- Twelve DPR-2 image checks passed. Maximum observed layout shift was 0.000994. Product art direction downloaded one screenshot, not both. At 393 px the selected product image was 186,353 bytes and field image 101,646 bytes; the portrait was 48,052 bytes WebP, without downloading the original PNG. The image-rich homepage intentionally costs more than the old text-only design. No new fonts, JS, trackers or cookies were added.
- Seven-page smoke checks, navigation/keyboard/no-JS behavior, HTTP-to-HTTPS/no-loop checks, HTTPS canonicals, metadata/social previews, sitemap/robots, true 404/noindex and hidden Dirty Dumps passed. Ordinary pages still cache; merchandise remains no-store. All Low Volt Vault destinations, including tagged image placements, returned 200 with tags preserved. No production form submissions were made; owner-confirmed request #29 remains COMPLETE.
- The separate live-site audit returned 31 PASS, 1 WARN, 0 FAIL. Payhip returned 403 to automated requests, so its live availability is inconclusive; the 13 configured/rendered URLs remain intact. This warning is distinct from #34's static assertion failure and is not claimed as a successful Payhip checkout test.

### Destination reporting: exact later check

No Low Volt Vault settings or infrastructure were accessed or changed. If Vercel Web Analytics is already collecting production traffic, open the **Low Volt Vault project → Analytics**, select **Production**, hostname `lowvoltvault.com`, and the desired date range; filter **Referrers → holtholdings.us** and record the dashboard's visitor and pageview metrics separately. This measures recorded referral arrivals, not Jetpack outbound clicks or verified individual people.

For placement attribution, use the existing **UTM** panel, if available: source `holtholdings.us`, medium `referral`, campaign `company_site`, then split/group by **Content** (for example `home_hero`, `home_feature`, `home_product_image`). Vercel documents UTM filtering as a Web Analytics Plus/Enterprise feature; the Pages panel excludes query strings. If the existing plan does not expose UTMs, referrer totals alone cannot distinguish two links on the same Holt Holdings page. Do not purchase an upgrade or install another tracker for this task. Confirm whether an already-configured destination analytics source captures `utm_content`; if not, placement-level arrival reporting remains unavailable. Our origin-only cross-site referrer policy deliberately does not transmit the source page path.

References: [Vercel filtering](https://vercel.com/docs/analytics/filtering), [dashboard dimensions](https://vercel.com/docs/analytics/using-web-analytics). These document capabilities, not confirmation that Low Volt Vault currently has analytics enabled or a particular plan. Jetpack's existing tagged click events remain the available outbound measure.

Retained next priorities: confirm destination reporting; obtain the problem, Austin's contribution, current status and factual result/lesson for Low Volt Vault, BitReady Index and Hands On Idaho; validate staging/restore and dedicated mini-PC SSH/WP-CLI before hosting changes. Free CDN, Memcached, hosting security and staged AI Agent compatibility review remain admin-only backlog items. No further founder/field images are needed now; an authentic BitReady prototype photo would add useful evidence.

## Road-mode follow-up — 1.21.1

Started from clean `improve/authentic-visual-121` at `61c70ee`, live theme 1.21.0 with an exact stylesheet match. Deployment and Weekly Link Audit were green. The old #34 incident is resolved; it was not re-investigated. The live design review again covered seven pages at 320/375/393/430/768/1440 px. The hero, flagship screenshot, field context, founder portrait and quieter secondary projects remain strong. No redesign, extra sections, photography, animations or unused story components were added.

### One measured referral defect fixed on Holt Holdings

Before this patch, real browser requests from the hero carried only `https://holtholdings.us/`, but the feature and Digital Products buttons carried no referrer because the shared helper added `noreferrer`. This made a destination **referrer-based** report incomplete even though UTM tags were present. It did not necessarily prevent campaign attribution in analytics that retained UTMs.

HTTPS links to the exact `lowvoltvault.com` host now retain `noopener` and explicitly use `referrerpolicy="strict-origin"`. Other destinations keep their previous attributes. No source path/query, visitor identifier, new cookie or new script is added. Browser tests intercept both destination requests and telemetry; they verify origin-only referrers, placement tags, and no private query leakage with and without JavaScript. PHP tests cover lookalike hosts, HTTP links and retained affiliate safeguards. Rendered-page smoke checks protect the new attributes.

### Referral reporting: implementation evidence supersedes the earlier Vercel-only plan

Read-only inspection of the current public Low Volt Vault page and its client bundle found:

- Vercel Web Analytics integration with a `beforeSend` callback that removes the URL query string and excludes account/admin/auth routes. Therefore, a plan upgrade alone would not recover placement UTMs stripped by the current client implementation. Existing referrer totals may still be available.
- An optional Google Analytics consent panel, off until allowed. Public code sends page views with a query-free `page_location` and explicit sanitized `campaign_source`, `campaign_medium`, `campaign_name`, `campaign_content` and `campaign_term`. Holt Holdings' fixed placement labels fit the accepted character/length validation.
- An existing `/api/attribution` call. Its server-side storage/reporting behavior was not inspected; its presence is not evidence of a usable reporting dashboard. Do not build a second collector before reviewing this existing mechanism.

No consent choice, analytics configuration, account, database, deployment or destination infrastructure was changed. Public implementation proves a reporting path exists; it does **not** prove that historical events arrived in the correct GA4 property, that retained data exists, or that a dashboard can currently show a total. Those points need one read-only property check when access is available.

**Lowest-complexity reporting check:** use the existing Low Volt Vault GA4 property, not a new tracker or Vercel purchase. Open Explore → Free form. Import dimensions **Session manual source**, **Session manual medium**, **Session manual campaign name**, **Session manual ad content** and **Hostname**. Use **Sessions** and **Total users** as separate metrics. Filter source `holtholdings.us`, medium `referral`, campaign `company_site`, hostname `lowvoltvault.com`; use **Session manual ad content** as rows. Choose a date range with known organic traffic after tagging was introduced. Inspect values such as `home_hero`, `home_feature`, `home_product_image` and `digital-products_product`. These are recorded consenting sessions/users, not all visitors or an exact count of people; a session can include multiple clicks and user totals across rows need not be additive.

If content is `(not set)`, first verify the existing campaign fields are reaching GA4 and mapped into session acquisition dimensions. Check consent timing: a visitor who moves away from the tagged landing URL before allowing analytics may lose its query-based campaign values unless the existing attribution implementation restores them. No change to that behavior is authorized here. Missing historical events cannot be backfilled from present-day tags. Google's [manual campaign dimensions](https://support.google.com/analytics/answer/11242870) and [campaign field reference](https://developers.google.com/analytics/devguides/collection/ga4/reference/config) describe the intended mapping; receipt in this property remains unverified.

For a simpler aggregate cross-check, use Vercel Analytics → Production → hostname `lowvoltvault.com` → Referrers `holtholdings.us`. Compare a common date window, but expect consent, blocking, session definitions and the old button suppression to make totals differ from GA4 or Jetpack. Jetpack remains an outbound-click measure, not proof of arrival. Vercel's [filtering guide](https://vercel.com/docs/analytics/filtering) explains the referrer view.

**First-party fallback, recommendation only:** review the existing attribution endpoint/reporting first. If no existing source can report placements, a future destination-owned aggregate landing counter could retain only date bucket plus allowlisted campaign/placement, with consent/privacy behavior explicitly defined, short retention, bot/rate filtering and no stored IP, full URL, cookie identifier, account linkage or fingerprint. It could measure recorded arrivals by placement, not unique people without a separate identity mechanism. A Holt-only redirect/click counter cannot prove arrival and would duplicate Jetpack. No such counter was implemented.

### Story placements and exact owner questions

Use short visible editorial summaries in the existing layouts rather than hidden accordions, new thin pages or another homepage section. Do not publish filler while facts are missing.

| Subject | Best placement and treatment | Four facts needed later |
| --- | --- | --- |
| Low Volt Vault | About's existing field-to-product section, about 80–120 words; homepage remains a concise feature linking to the real product | **PROBLEM:** What recurring field problem prompted it? **WHAT I DID:** What did you personally build/do? **CURRENT STATUS:** What exists today? **RESULT / LESSON:** What factual milestone or lesson can be stated? |
| BitReady Index | Expand its existing Ventures row to 60–90 words once facts/photo are ready; one landscape 4:3 real prototype photo, if available | **PROBLEM:** What drill-bit handling problem prompted it? **WHAT I DID:** What did you personally design/build/test? **CURRENT STATUS:** What physically exists today? **RESULT / LESSON:** What verified result or lesson can be stated? |
| Hands On Idaho | Existing secondary Ventures row, 50–70 words focused on operating experience, without a services pitch | **PROBLEM:** What customer/business problem prompted it? **WHAT I DID:** What did you personally do? **CURRENT STATUS:** What is its actual operating status? **RESULT / LESSON:** What concrete business lesson or result can be stated? |

### BitReady and imagery recommendation

The linked public BitReady site describes a drill-bit storage concept combining organization, lubrication and cleaning. The Holt Holdings row now says that directly instead of the generic "tool project" wording, with **In development** retained. No patent, commercialization, manufacturing, sales or licensing-success claims were added. The public destination still shows a concept-image placeholder and `Contact: [add preferred email here]`; its form delivery was not tested or modified. Keep it secondary until those destination details and a real prototype image are ready. Source: [BitReady Index](https://bitreadyindex.com/), public inspection December 1.

Existing assets #30/#31/#32/#34 remain sufficient and unchanged; #33 stays unused. More founder/field pictures would add repetition. The one useful next image is a real BitReady prototype, landscape 4:3, at least 1200 px wide, with an accurate stage/date caption and no sensitive background details. Earlier asset wishlists above are historical and superseded by the supplied WordPress media.

### Preserved work and next owner-assisted actions

No CSS-layout or JS changes, new requests, global WordPress asset removals, form/delivery changes, new plugin dependencies or speculative cleanup. Merchandise #29 remains verified COMPLETE. Payhip automation remains inconclusive if blocked with 403; legitimate links stay intact. The established deployment/verifier and strict weekly configuration checks remain in place.

Retain: SiteGround staging/restore validation, Free CDN review, Memcached/Speed Optimizer connection, hosting-security review, staged AI Agent compatibility review and dedicated mini-PC SSH/WP-CLI setup. None blocks this theme patch. Highest-value next actions are (1) the read-only GA4 reporting check above, (2) the four story facts for each project plus a real BitReady photo, and (3) staging/restore validation before hosting/plugin changes. No purchases, DNS/email changes, Wireman access or Low Volt Vault infrastructure modifications were performed.


## December 2 interior refinement — 1.22.0

Continued from clean `improve/authentic-visual-121`, production 1.21.1 / `37d15cc`; deployment and link-audit runs were green. The substantive changes are Contact's direct-email panel, a grouped merchandise request area and compact catalog, a categorized download index with native jump links, shorter download copy, and a Resources opening that gives LVV priority over affiliate links. BitReady stays secondary and in development; its link is now labeled "Read the concept overview." No destination content was changed.

The Contact page is intentionally **email-based**, not a newly added contact form. Existing email addresses, merchandise field names/values/required rules, nonce recovery, duplicate protection, input retention, notification/storage pipeline and no-store policy are unchanged. Request #29 remains owner-verified COMPLETE; tests use local mocked submissions. Optional item metadata and image slots remain supported, while the redundant displayed Type row is removed (underlying configuration is retained).

The design uses shared spacing, focus-color, control-radius and 140 ms transition tokens. Interactions change borders, backgrounds and underlines, with no movement/entrance effects or new libraries; reduced-motion overrides remain effective. Two unused legacy card renderers and retired topic-panel/fake-merch-image styles were removed after checking repository references. Current catalog CSS replaces its old equal-column rules. Ordinary WordPress content styles are preserved. No temporary QA screenshots or browser scripts are bundled in the theme.

The existing 1200×630 social artwork remains accurate, legible and aligned with the navy/green parent brand, so it was retained. Homepage, About, field/product photography and the 404 composition remain intact. No duplicate uploads, additional images, fonts, JS, cookies or analytics scripts were added.

Local checks cover 42 page/width combinations, 12 DPR-2 image cases, keyboard selection of all six merchandise items, category anchors clearing the sticky header, no-JS catalog/navigation, email tap target, reduced motion, mocked form recovery and retained inputs. PHP syntax/handler tests and deployment-verifier/configuration regressions also pass. At 375 px, the merchandise page fell from 4,595 to 4,071 px in the comparison capture (about 11% less scrolling), with a direct form shortcut near the collection opening. CSS grew from 35,279 to 40,437 bytes before transport compression; the estimated compressed increase is about 0.8 KB. This is a modest design tradeoff, not a speed-score claim. Image payloads and JS are unchanged.

### Canonical Low Volt Vault placements

Every link uses production `https://lowvoltvault.com` (or `/library`), `utm_source=holtholdings.us`, `utm_medium=referral`, `utm_campaign=company_site`. `utm_content` values below are stable; moving an existing CTA within its page does not rename its measurement series. The rendered smoke suite checks complete sets on the seven normal pages; the 404 recovery test checks its recovery placement.

| Page | Placement identifiers |
| --- | --- |
| Homepage | `home_hero`, `home_feature`, `home_feature_library`, `home_product_image`, `home_footer` |
| Ventures | `businesses-projects_feature`, `businesses-projects_feature_library`, `businesses-projects_product_image`, `businesses-projects_footer` |
| Digital Products | `digital-products_product`, `digital-products_footer` |
| Resources | `tools-resources_resource_library`, `tools-resources_footer` |
| Merchandise | `merch_footer` |
| About | `about_about`, `about_footer` |
| Contact | `contact_footer` |
| 404 | `not-found_recovery`, `not-found_footer` |

Existing GA4 reporting remains the first destination-side check; see the implementation evidence/report instructions above. Nothing in Low Volt Vault was changed.

### Story readiness and preserved backlog

Use the existing `.about-practice` two-column treatment for an 80–120 word LVV story and `.project-row` for brief BitReady/Hands On Idaho stories. These already provide responsive typography, spacing and hierarchy. Adding an unused PHP component or empty story containers now would create maintenance work without improving the current site; none were added.

For **each** project, supply only **Problem**, **What I personally did**, **Current status**, and **Factual result or lesson**. BitReady would benefit from one real prototype/product image, landscape 4:3 and roughly 1200 px wide, accurately captioned with its actual stage; do not imply manufacturing, licensing deals or sales. Its separate site's placeholder contact/image content still warrants review before increasing promotion.

Retain the owner/admin backlog: confirm GA4 reports; supply story facts and optional BitReady imagery; validate SiteGround staging/restore; review Free CDN, Memcached, hosting security and AI Agent compatibility; configure dedicated mini-PC SSH/WP-CLI. No infrastructure, DNS, billing, email hosting, Wireman or Low Volt Vault changes were made.


## Branded links hub — 1.23.0

Continued the interrupted `improve/branded-links-hub` changes from production 1.22.0 / `09b70e8`. `/links/` is an indexed utility page with a factual title/description, HTTPS canonical and existing social artwork. It uses the established missing-page bootstrap (new versioned transient), never overwrites existing WordPress pages, and uses normal WordPress page/sitemap handling. No database migration, new plugin or infrastructure change.

### Maintenance and destination inventory

`template-parts/links-hub.php` is the central directory. Each group has `title` and `items`; each stable item key has `label`, `description`, `url`. Add/reorder a row or group there, with no template/CSS change. Empty service groups are not rendered. Shop is the first group, then listening/reading, video, memberships/access, and business/registries. Keep item keys stable because they identify analytics placements. No empty tools/tech/home categories or invented URLs were published.

All owner-supplied destinations are retained **exactly**: Audible `4twRitV`, Kindle `3VvI3z0`, Music `4Bvif5N`, Prime Video `4i6vORm`, video add-ons `4B1NNOi`, Business `4wY2e6H`, young adults `4tZeSj3`, Prime `4u1geBb`, Prime Access `3vcDfig`, Baby Registry `4u95Wle`, Wedding Registry `49wATxR`, Amazon Access `4AtBCvW`, Jewelry Making `3RwMCXP` (each prefixed `https://amzn.to/`). The existing storefront is `https://www.amazon.com/shop/austindholt`, with its existing Customizer override supported. The supplied service URLs are authoritative over legacy Prime/Audible/Business theme settings; saved settings are not deleted. The obsolete Prime default `4u1aeBb` is no longer rendered. To intentionally change an owner-approved URL, update both the directory and `.github/scripts/amazon-links.expected.json` in a reviewed commit. No short-link expansion, appended parameters, cloaking or individualized IDs.

During December 2/3 checks, all 14 destinations reached HTTP 200 after redirects. **Prime, Prime Access, Prime Video, video add-ons and Baby Registry landed on the generic Amazon homepage**, so their intended destination/affiliate attribution is unconfirmed. Exact user URLs remain published; do not silently substitute links. The live audit now warns about this fallback separately from connection errors, 403/429 bot blocking and genuine 404/410 failures. Recheck these five in Amazon's normal link tools/account later. Other untranscribed category/storefront URLs remain an owner-input item; none invented.

### Disclosure, integration and analytics

The exact Associate identification and plain commission disclosure appear before the first affiliate row, with visible Amazon/domain/paid-link labels on every row. No Amazon logos, sponsorship language, static prices, bounty amounts or guaranteed earnings claims. Basis: [Amazon's disclosure guidance](https://affiliate-program.amazon.com/help/node/topic/GPXFHVYZMTGPUMPE). Resources retains its near-link disclosure and the footer identification remains. Social content promoting affiliate resources still needs its own appropriate disclosures; this page does not replace those.

Resources now keeps LVV, the existing storefront and a downloads route, linking to the broader directory instead of duplicating its service list. Footer adds **Austin's links**; primary navigation and homepage priorities are unchanged. Existing external/new-tab convention is retained with `sponsored noopener noreferrer`, descriptive labels and accessible new-tab text. No private source path/query is sent to Amazon.

LVV adds `links_featured` and `links_footer`, with existing source `holtholdings.us`, medium `referral`, campaign `company_site`. Affiliate links use static `data-link-placement="links_<item-key>"` and `data-link-group`; these never modify destinations. The existing optional GA4 `outbound_click` handler consumes these fields and retains DNT/GPC guards. No analytics service enabled, no new cookie/script, no destination-side LVV changes. Jetpack still sees the exact outbound URL; analytics delivery/report availability is not claimed. Confirm the existing account/report before interpreting counts.

### QA and remaining work

Checks cover eight public pages, six widths (320/375/393/430/768/1440), exact URLs, headings, disclosure placement, keyboard/focus, native anchors, no-JS, reduced motion, isolated popup/referrer/event tests and existing mocked form recovery. PHP bootstrap tests verify only missing pages are created and existing draft/content pages remain untouched. Deployment verifier and strict configured-link regressions remain required. Production merchandise request #29 stays verified COMPLETE; no new real submissions.

No added images/fonts/frameworks. Compact HTML lists and shared CSS are the only page assets; existing optimized imagery remains elsewhere. Preserve prior backlog: read-only GA4 reporting confirmation, factual LVV/BitReady/Hands On Idaho stories (problem / personal work / current status / factual result or lesson), real BitReady prototype photo, SiteGround staging/restore, Free CDN, Memcached, hosting security, AI Agent compatibility, and dedicated mini-PC SSH/WP-CLI. None blocks the hub. Next owner actions: verify the five generic-homepage Amazon redirects, provide remaining exact category URLs, and use `/links/` as the branded social destination with appropriate social disclosures.


Production verification: 1.23.0 hub release `f41155e` deployed on its first attempt; eight pages × six widths (48) passed without runtime/console errors, overflow or broken imagery. The hub-specific keyboard/no-JS/referrer/exact-link tests passed. WordPress created page #35 through the existing safe bootstrap; `/links/` is in the sitemap and HTTPS redirects/canonical metadata work. Measured hub CLS was zero; other image pages remained below 0.001. Live CSS encoded payload was about 8.4 KB, with no new page imagery/fonts/frameworks. The subsequent audit-only correction excludes the legitimate `business.amazon.com/` landing page from generic retail-homepage warnings and has its own regression test. All five retail-homepage warnings remain; supplied URLs were not changed.


## December 3 refinement — 1.23.1

Baseline: clean `bd50269`, live 1.23.0, successful deployment/link audit. Production visual review found the strong homepage/About/Ventures/form compositions still consistent; no redesign warranted. The hub's long service list now has native shortcuts for its four populated groups. Links have 44 px minimum tap height; scroll targets clear the sticky header. Empty shop/service groups no longer leave a heading or dead category link behind. No destination, placement key or disclosure text changed.

**Maintenance correction:** legacy Prime/Audible/Business Customizer controls were misleading because approved directory URLs already took precedence. Those three controls are no longer registered; saved theme settings are untouched. The working storefront control remains and uses the single `HOLT_HOLDINGS_AMAZON_STOREFRONT` default. Resources and the hub both read that same configured storefront. Unused duplicate service entries were removed from home configuration; Resources now renders its actual curated array instead of silently taking only its first element. Regression tests cover the live control, retained stored values, unique placements/destinations and consistent storefront output.

No new assets, JS, tracker, cookies, font or library. Shared CSS grows by roughly 80 compressed bytes. This is navigation/maintenance work, not a claimed speed improvement. Existing imagery, forms, mail routing, no-store policy, HTTPS/SEO, reduced-motion rules and primary navigation remain intact. No ordinary WordPress content assets were removed.

### Reporting check to run later

1. Open the **existing LVV GA4 property**, Explore → Free form. Use Sessions and Total users; filter Session manual source `holtholdings.us`, medium `referral`, campaign name `company_site`, and hostname `lowvoltvault.com`. Rows: Session manual ad content (placement). Use a date range with known consenting visits. Check `links_featured` alongside `home_hero` and other existing placements. `(not set)` requires checking campaign receipt/consent timing; it is not proof of zero traffic. No property access or actual reporting receipt verified here.
2. For Holt Holdings hub outbound reporting, first confirm whether its optional GA4 is configured. The existing `outbound_click` event sends `link_placement` and `link_group`. If GA4 does not already expose these in reports, register event-scoped custom dimensions for those exact parameters in the existing property; this is a future admin action, not performed in this pass. Do not assume historical custom-parameter data will be available in these reports. See [Google’s custom event-parameter reporting guidance](https://developers.google.com/analytics/devguides/collection/ga4/event-parameters). Jetpack's destination totals can still show outbound clicks, but cannot establish destination arrivals or distinguish identical destinations on different pages by itself.
3. Keep outbound clicks separate from LVV arrivals. Do not infer all visitors from consent-dependent measurements or treat Vercel's query-stripped data as placement reporting. No tracker, consent or LVV infrastructure change is required for the read-only check.

### Current owner/admin backlog (retained)

- Manually verify Prime `4u1geBb`, Prime Access `3vcDfig`, Prime Video `4i6vORm`, video add-ons `4B1NNOi`, Baby Registry `4u95Wle`; all exact URLs remain published. Automated retail-homepage redirects and Payhip 403 responses remain inconclusive, not evidence for replacing links.
- Supply remaining exact Amazon category URLs; no missing URLs were invented.
- Confirm existing GA4 reporting as above.
- Stories: for each LVV, BitReady and Hands On Idaho, provide **problem / what I personally did / current status / factual result or lesson**. Retain About's field-to-product area for LVV and existing secondary Ventures rows for BitReady/Hands On Idaho. Existing layout components suffice; no empty UI or speculative copy added.
- Supply a real BitReady prototype/product photo if available (landscape 4:3, roughly 1200 px wide, accurate stage caption). Keep project In development and its concept-overview CTA soft.
- Validate SiteGround staging/restore; review Free CDN, Memcached, hosting security and AI Agent update compatibility.
- Dedicated mini-PC SSH/WP-CLI is still unconfigured. No login/hosting/DNS/email/billing/Wireman/LVV infrastructure work was attempted.


## Link integrity and reporting readiness — 1.23.2

Baseline: clean `0951180`, live 1.23.1; deployment and Weekly Link Audit successful. This patch preserves page composition, exact destinations, disclosures, forms and media. The optional analytics listener now removes destination queries/fragments from its event payload only, validates placement labels, and limits source paths to public theme routes. Actual clickable URLs, LVV campaign tags, affiliate tracking and existing consent/privacy signals remain unchanged. One `internal_click` placement, `resources_links_hub`, measures the existing Resources → Links transition when the existing optional analytics is available.

A PHP directory contract validates parsed data and literal duplicate keys (which PHP would otherwise overwrite), with negative regression cases. The existing single Amazon fixture remains authoritative; the brittle line-format assertion is removed. Rendered checks validate category/placement integrity without freezing the number of future categories. Deployment and Weekly Link Audit run these checks before publication. Live-audit output and its GitHub summary distinguish anti-bot blocks, generic retail-homepage redirects, network uncertainty and genuine HTTP failures. Ordinary 4xx/5xx responses, including 404/410 on affiliate hosts, fail; expected anti-bot responses remain inconclusive. No additional network retries or probes were introduced.

The short [maintenance/reporting guide](docs/link-maintenance.md) is the current operational handoff. No traffic totals or successful GA4 receipt are claimed. Existing owner/admin backlog above remains unchanged, including the five Amazon destination checks, story facts, BitReady imagery, SiteGround controls and unconfigured SSH/WP-CLI. Merchandise request #29 remains verified; no real form submission is needed for this release.

Local verification: PHP lint and behavior tests, directory negative cases, 19 Node regressions, eight-route rendered smoke checks, 48 route/width checks, hub keyboard/no-JS/native-anchor checks and mocked form recovery passed. Browser click tests intercepted all destinations and analytics, verifying the internal transition and sanitized event context. Navigation JS grows by about 442 gzip bytes; no CSS layout, image, font or request dependency was added. This is a privacy/reliability release, not a claimed speed improvement.


## Owner mobile review and project stories — 1.24.0

Started from clean `e3136a1` / live 1.23.2. This pass responds to the owner's mobile review, not another general redesign.

- **Discovery:** the Menu disclosure now works at every width. Projects: Low Volt Vault (external, direct, tagged `<page>_navigation`) and Ventures. Resources: Digital Products, Tools & Resources, Austin’s Links and Merch. Company: About and Contact. The logo remains Home. Desktop uses three columns inside the open panel; narrow phones use groups in one scrollable panel. Its height tracks the dynamic viewport, with safe-area padding. No-JS renders all groups in normal page flow. Escape returns focus; Tab can leave; width changes return focus if necessary; mobile browser-chrome height changes keep the menu open.
- **Naming/curation:** Austin’s Links is consistent in the menu, H1, metadata, Resources and footer. Ventures naming is aligned. Jewelry Making was removed at the owner's explicit request from both centralized directory and approved-link fixture. Twelve supplied Amazon service URLs and the shared storefront remain unchanged. No Amazon account/storefront edit took place, no replacement category was invented, and the five manual-verification items remain open.
- **Stories:** About's existing field-to-product section now explains how finding technical information and helping technicians led to LVV, which remains live and actively developed. Ventures uses short first-person accounts for BitReady's ladder/drill/bits/lubricant problem and granted utility patent, and Hands On Idaho's experience creating work and running jobs. BitReady remains In development, with no prototype, manufacturing, licensing or availability claim. The homepage's existing field-image section connects those projects in two brief paragraphs. Existing portrait/screenshots/photos stay unchanged. No family, employer, customer or confidential site details were published.
- **Regression coverage:** offline PHP now renders/asserts the complete grouped menu; browser tests exercise actual Tab scrolling at nine sizes, including 320×360, 393×400 and 768×320, plus no-JS at three widths. Weekly Site Audit uses that browser test with its existing Playwright dependency. Exact remaining affiliate destinations, privacy events, forms, canonical/HTTPS and genuine audit failure handling are retained.

Story facts are now COMPLETE for this scope. Optional future evidence: the public patent number/link if the owner wants the milestone linked; a genuine BitReady photo only if/when a prototype exists. Do not require another four-question story interview. GA4 confirmation, the five Amazon checks, further exact category URLs, SiteGround staging/restore/CDN/Memcached/security/AI Agent review and dedicated mini-PC SSH/WP-CLI remain deferred.

Local QA: all 48 page/width combinations passed, plus the expanded menu at nine viewport/height combinations and no-JS navigation at three widths. Mocked forms, privacy events, 19 Node regressions, PHP lint/behavior/directory checks, story rendering, exact remaining Amazon URLs, media checks and the 404 recovery path passed. No console/runtime errors, broken images or overflow. CSS and navigation JS together add approximately 343 gzip bytes; no new image, font, dependency, cookie or tracker.


## Visual modernization — 1.25.0

Resumed the interrupted `improve/visual-system-125` branch from 06446f8/live 1.24.0. Preserved the existing seven edited files and completed the mobile LVV/open layout, portrait-first About introduction, tighter hero/section rhythm, and tablet footer correction. Baseline production screenshots remain outside the deployed theme in `.preview-runtime/qa/before125*`.

The shared visual layer now uses a compact 64 px header, contemporary system typography, selective technical labels, lighter dividers, restrained mint surfaces, small-radius controls and clearer primary/secondary actions. The real LVV screenshot provides product evidence; mobile copy sits directly on the page. About uses a 120 px portrait alongside its phone introduction and a larger desktop portrait. Austin’s Links reuses the existing 18 KB WebP as a small profile image. Footer navigation/disclosures remain readable with much less copy. Factual project stories, grouped navigation, affiliate directory/URLs, mail/storage, privacy behavior and infrastructure are unchanged.

No new fonts, libraries, trackers or cookies. CSS adds about 0.7 KB gzip compared with 1.24.0; the Links portrait is the only additional image request (18,034 bytes, already in the theme). Homepage media assets are unchanged. Local responsive media checks measured maximum CLS below 0.0005 without duplicate screenshot downloads. The navigation regression measures the actual header edge, retaining unobscured-focus assertions instead of freezing an old header height.

PHP lint/behavior/directory checks, 19 Node regressions, eight-route smoke, mocked form recovery, privacy/referrer tests, six-width hub checks, native category navigation and nine-size/short-height menu checks passed. All 48 page/width combinations were captured for visual review, including 320/375/393/430/768/1440 px. No production form submission is needed.

See [December 4 security review](docs/security-review-2026-12-04.md) for the exact software inventory, verified signals, limits and deferred updates. Story facts remain complete; Amazon Business joins the five previously recorded manual offer-destination checks. SiteGround account 2FA is owner-only. Hosting backup/restore validation, CDN, Memcached, security settings, AI Agent/stock-theme updates and SSH/WP-CLI remain explicit follow-up work rather than blockers for this Git-backed visual release.
