# Changelog

## 1.25.1 — Optional analytics privacy and audit coverage

- Applies public-URL/title and origin-only referrer safeguards to the optional GA4 initializer, including its initial pageview. DNT/GPC prevent loading the optional tag; it remains disabled when no valid Measurement ID is configured.
- Preserves affiliate URLs, LVV campaign placements, existing consent mechanisms and production analytics settings. No tracker or dependency is added.
- Tests the actual PHP-rendered initialization with offline fixtures, including disabled/admin visits, privacy opt-outs and private URL data.
- Extends the weekly browser audit to reject uncaught JavaScript errors, failed page responses and broken loaded images. Existing affiliate warning classifications remain unchanged.
- Retains the 1.25.0 visual design, factual stories, imagery, navigation and working form pipeline.

## 1.25.0 — Visual modernization

- Refines the shared typography, spacing, buttons, borders and surfaces without replacing the navy/warm-white/mint identity.
- Compacts the header to 64 px; preserves the grouped, scrollable, keyboard and no-JavaScript menu.
- Opens up the mobile Low Volt Vault feature and gives its real interface imagery a restrained product frame.
- Brings the founder portrait into the About introduction; adds the existing optimized portrait to Austin’s Links.
- Simplifies the footer, preserves navigation and Amazon identification, and retains near-link disclosures.
- Keeps project stories, affiliate destinations, referral tags, analytics privacy, forms and deployment architecture intact.
- Navigation regression now measures the actual header boundary instead of assuming an 80 px header.

## 1.23.1 — Links navigation and maintenance

- Adds native category shortcuts within Amazon services; targets clear the sticky header and work without JavaScript.
- Uses one storefront default across the hub, Resources and its working Customizer control. Removes three obsolete service controls without deleting saved settings.
- Removes unused duplicate service configuration and Resources' positional array slicing. Filters empty hub groups before rendering navigation or sections.
- Extends regression coverage for unique placement/destination IDs, retained storefront overrides, exact affiliate URLs and category anchors. No tracking, form, imagery or infrastructure changes.

## 1.23.0 — Branded links hub

- Adds `/links/` with Low Volt Vault first, a categorized Amazon directory, visible affiliate disclosures, and native keyboard-friendly link rows.
- Preserves all 13 exact supplied short URLs and the existing storefront; centralizes their configuration and protects them with regression checks.
- Links the hub from Resources/footer without expanding primary navigation. Resources remains curated.
- Uses existing optional outbound analytics with static placement/group identifiers; no new trackers, cookies, imagery or libraries.
- Extends public-page/link audits and diagnoses generic Amazon homepage redirects without replacing affiliate URLs.

## 1.22.0 — Interior-page refinement

- Gives Contact a clear direct-email panel while preserving the existing address and support/merchandise routes.
- Recasts downloads as categorized editorial rows with native jump links, a proper heading hierarchy, and shorter descriptions. Keeps all 13 Payhip destinations.
- Moves the existing LVV library link above the affiliate directory on Resources, retaining its placement identifier and the affiliate disclosure.
- Compacts the six-item merchandise catalog, adds a direct form jump, and groups the unchanged inputs into accessible contact/request fieldsets with a distinct request area. No submission, nonce, cache, storage or mail-routing changes.
- Adds shared spacing/focus/control/transition tokens and restrained hover/focus feedback with reduced-motion support. Removes retired topic-panel/placeholder styles and unused card-rendering helpers.
- Keeps homepage/About imagery, the flagship hierarchy, 404 and social artwork; softens BitReady's link to a concept overview without promoting commercial availability.
- Strengthens rendered referral tests with the canonical placement list and records the remaining story/hosting work.

## 1.21.1 — Consistent product referrals

- Allows only an origin-level referrer on HTTPS Low Volt Vault buttons while retaining `noopener`, placement tags and other destinations' existing privacy attributes. Previously the shared helper suppressed referrers on feature/product buttons but not the hero or footer, undercounting some destination referral visits.
- Adds regression coverage for exact-host matching, opener isolation and rendered referral attributes. No new analytics scripts, cookies or destination changes.
- Replaces the generic BitReady summary with its publicly documented drill-bit storage/lubrication/cleaning concept; keeps it secondary and in development, without commercialization or patent claims.
- Documents observed destination analytics behavior, an existing-GA4 reporting path, factual-story placements and the retained hosting backlog. Preserves design, media and verified merchandise handling.

## 1.21.0 — Authentic media and editorial design

- Reworks the homepage into a split company introduction, full-width flagship feature with real UI, field-photo story and restrained project/resource index.
- Adds existing WordPress media #30/#31 to the homepage and Ventures feature, #32 to the homepage field story, and #34 to About. No duplicate media uploads; #33 remains available but unused.
- Uses WordPress-generated responsive image derivatives with explicit dimensions and native lazy loading. Adds a desktop-only product-image preload and 18/48 KB WebP portrait renditions from the existing 768 px derivative.
- Strengthens the brand wordmark, typography, technical labels, neutral/green/navy palette and page rhythm. Ventures now distinguishes the live flagship from development and local-business work.
- Preserves referral tags and adds a distinct product-image placement. No additional analytics scripts, cookies, fonts or JavaScript dependencies.
- Records owner-confirmed production merchandise storage and delivered notification for request #29 as complete. No further production submissions made.
- Retains form logic, cache/HTTPS rules, SEO, rollback and deployment-verification safeguards.

## 1.20.2 — Navigation and recovery polish

- Keeps merchandise headings and form feedback clear of the sticky header, makes required fields explicit, and gives field focus a stronger visible outline. Product links retain keyboard focus in the selected form instead of losing it to native anchor navigation.
- Closes the mobile menu when focus or a click moves outside it and resets its state at the desktop breakpoint. Without JavaScript the expanded header scrolls normally.
- Replaces the empty missing-page fallback with useful homepage, ventures and tagged Low Volt Vault links; preserves HTTP 404, adds noindex, and omits the theme's canonical for nonexistent pages.
- Retains the 1.20.1 template-scoped style savings and all existing contact, mail, storage and analytics configuration.

## 1.20.1

- Applies the same managed-template style cleanup to WordPress's late footer enqueue, including its global-style placeholder. Ordinary WordPress content pages remain unchanged.

## 1.20.0 — Contact and conversion follow-up

- Simplifies Contact into one clear email destination with quieter support/request paths; trims generic copy on Ventures, Digital Products, Resources and Merch.
- Gives Low Volt Vault the primary Digital Products action, turns resource/download cards into restrained lists, and consolidates footer social links. Full social destinations remain on About.
- Adds keyboard-accessible form feedback, product preselection, repeat-submit prevention, and input-preserving error/expired-nonce recovery. Enhancements load only on Merch; native submission remains available without JavaScript. No input is placed in local/session storage or cookies.
- Adds usable mobile navigation without JavaScript and explicit placement/source-path fields to the existing optional outbound event.
- Removes unused block-editor CSS from the seven hand-written templates, retaining it on ordinary WordPress content pages. No fonts, libraries, or third-party scripts were added.

## 1.19.0 — Reliability follow-up

- Adds an uncached, reversible HTTP-to-HTTPS redirect for public GET/HEAD pages on the production domain only; excludes admin, POST and staging hosts. Production canonical and Open Graph URLs stay HTTPS.
- Prevents shared caching of the merchandise form and its expiring nonce; result URLs are noindex. Other public pages remain cacheable.
- Rejects malformed form arrays, non-integer/negative quantities and invalid raw email addresses; distinguishes expired forms and retains private storage before mail handoff.
- Gives Low Volt Vault referral tags both a source page and placement.
- Serializes production deployments, bounds network calls, and replaces repeated same-URL polling with fresh probes/backoff. Verification requires both the expected version and a matching source stylesheet, with status/type/size diagnostics.
- Adds offline tests for redirect/cache/form behavior and deployment success/failure scenarios. No production test requests or emails are stored by these tests.

## 1.18.0 — November 30, 2026

- Makes Low Volt Vault the homepage's primary action, with a shorter company introduction and a quieter secondary Hands On Idaho mention.
- Simplifies primary navigation and the homepage; refines mobile resource lists, typography, About, ventures, and footer layouts.
- Hides Dirty Dumps business and social entries reversibly; retains their configuration and URLs.
- Adds fixed, non-personal UTM referral labels to Low Volt Vault links. Destination analytics must support campaign reporting to measure them; no additional cookies or analytics scripts are introduced.
- Extends existing outbound events to footer/About product links and respects Do Not Track and Global Privacy Control for these events.
- Removes the homepage schema's catalog of products that are not displayed there; retains the company/product relationship and separate Low Volt Vault identity.
- Corrects the WordPress logo's responsive image slot size so browsers can select the existing small image variants instead of downloading a full-width logo.
- Preserves WordPress content, contact routing, merchandise submissions, analytics configuration, and the GitHub deployment workflow.

## 1.17.0

- Introduced the live Low Volt Vault feature, distinct page metadata, sharing image, and company/product structured data.

## 1.16.3

- Corrected the HTTP status returned with WordPress core sitemap XML.
- Updated the weekly live-site audit to validate the canonical `/wp-sitemap.xml` endpoint and its XML content.

## 1.16.2

- Cache-busts production version checks by commit SHA so a stale homepage cache cannot create a false deployment failure.

## 1.16.1

- Prevents intrinsic card and hero content widths from causing horizontal overflow on 320 px and 375 px homepages.

## 1.16.0

- Converts the long homepage hub into a curated homepage and six dedicated portfolio pages.
- Adds real page navigation for Businesses & Projects, Digital Products, Tools & Resources, Merch, About, and Contact.
- Preserves centralized business, product, resource, social, merchandise, form-storage, and notification configuration.
- Moves the complete merchandise catalog and secure request form to `/merch/` while retaining WordPress-first storage.
- Gives every managed page unique title, description, canonical, Open Graph, and Twitter metadata.
- Expands live and responsive audits across all seven public routes.

## 1.15.0

- Removes the public BitReady GitHub button and legacy deployment/test comments from customer-facing HTML.
- Prepares merchandise cards for square front/angled photos and optional design, color, inventory, reorder, style, and size details.
- Restricts merchandise requests to administrator review and expands the request list with customer, product, fulfillment, request, and notification status.
- Adds duplicate submission detection, per-origin rate limiting, stricter field limits, fulfillment allow-listing, and explicit header-injection rejection.
- Keeps request storage authoritative even when the WordPress email handoff fails.
- Sends a GitHub-compatible push payload to Deployer for Git and verifies deployment with a non-customer-facing version meta tag.

## 1.14.0

- Positions LowVolt Vault as the growing primary library for low-voltage field guides, checklists, troubleshooting notes, and technician resources.
- Keeps Payhip prominent for individual guide downloads and preserves every existing product link.
- Adds live and source audit coverage for both resource-library paths without duplicating the products section.

## 1.13.2

- Corrects Holt Holdings and merchandise-request email defaults to `holtholdingsllc@outlook.com`.
- Adds a dedicated Customizer setting for merchandise notifications with safe legacy-address fallback.
- Shows the attempted destination in the **Merch Requests** list and full mail handoff details on each request.
- Documents manual request testing and the difference between WordPress storage, mail handoff, and inbox delivery.

## 1.13.1

- Retains every validated merchandise request privately in WordPress before email is attempted.
- Adds an admin-visible **Merch Requests** list with customer and email-handoff status.
- Replaces the ambiguous “request was sent” notice with separate storage and mail-handoff results.
- Records the email destination, attempt time, return status, and any `wp_mail_failed` error.
- Adds a visible direct-email fallback beneath the form.

## 1.13.0

- Added the merchandise catalog and secure order-request form.
- Added responsive merchandise cards and branded placeholders.
- Added Merch to homepage shortcuts, fallback navigation, and footer navigation.
- Hardened deployment verification against webhook-only false positives.
- Reworked live and source audits around rendered/configured items.
- Deduplicated Payhip bot-protection warnings and retained confirmed 404/410 failures.
- Added responsive checks at 320, 375, 768, 1024, and 1280 pixels.
