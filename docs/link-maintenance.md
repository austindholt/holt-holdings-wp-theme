# Link maintenance and reporting

Current operational guide; older README release notes are historical. No analytics account or arrival totals have been verified. Do not change Low Volt Vault infrastructure to perform these checks.

## Editing the creator directory

1. **Source:** `template-parts/links-hub.php`, function `holt_holdings_amazon_directory()`. Resources and Links share its storefront default and existing WordPress storefront setting. Do not duplicate URLs in templates.
2. **Category:** add a unique lowercase hyphenated key with `title` and `items`. Populated service groups automatically receive headings and shortcuts. `shop` is the existing shopping group. Empty groups are omitted. Do not publish empty categories or speculative links.
3. **Link:** add a globally unique item key under its category, with `label`, short factual `description` and the exact owner-approved `url`. Follow an existing row. No pricing, bounty, guaranteed trial or endorsement claims. The current renderer identifies Amazon paid links: a future non-Amazon category needs an explicit renderer/disclosure review, not just a pasted URL.
4. **Remove/deactivate:** remove the item from the array in a reviewed Git change; Git retains the previous configuration. There is no hidden `enabled` flag. Remove an empty group or leave it empty; neither produces public UI. Removing an approved affiliate requires an intentional update to the approval fixture in the same reviewed change.
5. **Identifiers:** item `kindle` becomes placement `links_kindle`; category `listening-reading` becomes `link_group`. Keep IDs stable when editing labels or moving an item. Item/category keys use lowercase letters, digits and hyphens; generated placement length is at most 80 characters. Never assign IDs per visitor.
6. **Disclosure:** preserve “As an Amazon Associate I earn from qualifying purchases.” and the nearby commission disclosure above affiliate links. Keep Amazon/paid-link identification and `sponsored noopener noreferrer` attributes. No cloaking or extra shortener. The current renderer escapes URLs, text and attributes.
7. **Test:** run the commands below from the repository. PHP validates actual directory values and catches duplicate literal keys before PHP silently overwrites them. The single `.github/scripts/amazon-links.expected.json` fixture protects the 12 currently published supplied short URLs. Rendered smoke checks also verify disclosures, placements and category targets. Editorial titles may change without rewriting assertions.
8. **Network audit:** Weekly Link Audit is the offline configuration check. Weekly Site Audit checks production HTTP destinations and writes a GitHub summary. Known anti-bot 401/403/405/429 responses are inconclusive; generic Amazon retail-home redirects are inconclusive; external network/timeouts are inconclusive. Real HTTP failures (including affiliate 404/410/5xx) fail. Own-site network failures fail. Existing bounded HEAD→GET fallback remains; do not repeatedly probe blocked services.
9. **Never automatically change:** approved affiliate URLs, tracking parameters, credentials, saved WordPress settings, or the approval fixture to satisfy a failing test. Do not replace a legitimate URL because a bot receives 403 or a generic homepage. Obtain the owner's exact replacement before updating both directory and fixture.

```sh
php .github/scripts/link-directory.test.php
php .github/scripts/theme-behavior.test.php
node --test .github/scripts/*.test.mjs
node .github/scripts/link-config-audit.mjs
node --check assets/js/navigation.js
node --check assets/js/merch.js
php -S 127.0.0.1:8787 scripts/preview-router.php
# In a second terminal; local preview has no database or live submission pipeline:
node .github/scripts/theme-smoke.mjs http://localhost:8787
```

On the mini PC, PHP currently lives at `../.preview-runtime/php/php.exe`. Before release, inspect 320/375/393/430/768/1440 px, keyboard focus, native category jumps below the sticky header, no-JavaScript navigation and disclosures. Keep QA screenshots outside the theme. Run the live network audit once after deployment: `node .github/scripts/site-audit.mjs`.

Jewelry Making was intentionally removed from the directory and approval fixture at the owner’s request in 1.24.0. Do not restore it or import Amazon storefront categories automatically. The Amazon storefront itself was not modified.

## Existing Holt Holdings click events

Events use the existing optional `window.gtag`; none is installed by the listener. DNT/GPC suppress these events. No tracker, cookie, consent change or form-data collection is added. `link_url` contains origin/path only; query strings and fragments are omitted from the event, **not from the actual link**. `source_path` is restricted to the eight public routes; other paths become `/other/`. The custom click event also overrides its default page location/referrer with a query-free public path and HTTP(S) referrer origin. Labels/groups are static theme configuration and must never contain personal data.

Since 1.25.1, the theme's optional GA4 initializer also uses the managed page's public URL/title (or `/other/` and a generic title) and an HTTP(S) referrer origin. It strips queries/fragments before the initial pageview, and DNT/GPC prevent loading the optional Google tag at all. Blank/invalid Measurement IDs and owner-admin visits still output no tag. No Measurement ID was added or enabled. This intentionally excludes incoming query-based campaign values from the theme's page URL; do not add arbitrary UTM values back without a separate privacy review. Outgoing LVV/affiliate URLs remain unchanged. Third-party plugins, GA4 Enhanced Measurement and property settings are outside this theme guarantee and still need the existing account-side review. See [Google's page location/referrer configuration](https://developers.google.com/analytics/devguides/collection/ga4/reference/config).

| Question | Event | Filter / grouping |
| --- | --- | --- |
| Which hub category gets clicks? | `outbound_click` | `source_path=/links/`, group by `link_group` |
| LVV clicks from the hub? | `outbound_click` | `link_placement=links_featured` (footer separately: `links_footer`) |
| Storefront clicks from the hub? | `outbound_click` | `link_placement=links_storefront`, `link_group=shop` |
| Individual Amazon service clicks? | `outbound_click` | `link_placement=links_<item-key>` from the directory |
| Resources → Links transition? | `internal_click` | `link_placement=resources_links_hub`, `link_group=resources` |

The grouped primary menu adds a direct LVV destination with `utm_content=<page>_navigation` (for example `links_navigation`, `home_navigation`). Existing `outbound_click` handling reads that fixed placement; no extra tracker is needed.

Canonical hub groups: `shop`, `listening-reading`, `video`, `memberships-access`, `business-registries`. Canonical Amazon placements are generated from directory IDs; that file is the definitive list, not a second manually maintained table.

Later, confirm optional GA4 is actually configured on **Holt Holdings**. In that existing property, use Explore → Free form with Event count and rows for Event name, `link_group`, `link_placement`; filter `source_path=/links/` for the hub. If these event parameters are not exposed, an authorized admin can register event-scoped custom dimensions for `link_group`, `link_placement` and `source_path`. Realtime/DebugView can verify receipt; reporting availability can lag and is not retroactive evidence of historical collection. See [Google's event-parameter guide](https://developers.google.com/analytics/devguides/collection/ga4/event-parameters). Jetpack destination clicks remain a separate outbound measure, not proof of arrival. Do not sum Jetpack and GA4 counts.

## Later: confirm Low Volt Vault arrivals in its existing GA4 property

1. Open the **Low Volt Vault** GA4 property (not Holt Holdings) → **Explore → Free form**. Select a date range containing known consenting visits after referral tags were introduced.
2. Import dimensions **Session manual source**, **Session manual medium**, **Session manual campaign name**, **Session manual ad content**, **Hostname**. Import metrics **Sessions** and **Total users**.
3. Set Rows to **Session manual ad content**. Set Values to Sessions and Total users. Apply exact-match filters: source `holtholdings.us`, medium `referral`, campaign name `company_site`, hostname `lowvoltvault.com`.
4. Success: recorded sessions appear with placements such as `home_hero`, `home_feature`, `links_featured` or `links_footer`. Read the total and placement rows separately. These are recorded consenting sessions/users, not every visitor or a count of unique people across all systems. Users across placement rows may overlap.
5. If empty or `(not set)`, verify correct property/date range and receipt of the existing campaign fields in Realtime/DebugView before concluding zero traffic. Check consent timing: the tagged landing URL may be gone before consent is given. Missing historical placement data cannot be reconstructed from current links. No new custom dimension is needed for Google's built-in **Session manual ad content**; it maps `utm_content`. [Google's manual traffic-source dimensions](https://support.google.com/analytics/answer/11242870) explain the mapping.

The actual destination code/reporting still needs that read-only confirmation. Existing Vercel referrer totals may provide an aggregate cross-check, but its currently observed query-stripping implementation cannot answer placement attribution. No destination changes or upgrade are recommended just to run this check.

## Outstanding owner checks

- Manually confirm intended offer and attribution for Prime, Prime Access, Prime Video, Prime Video Add-On Subscriptions and Baby Registry; also review Amazon Business based on the owner’s normal-device experience. Their exact supplied short links remain unchanged; automated retail-homepage redirects do not settle this.
- Supply any remaining exact Amazon/category URLs. No substitute affiliate URLs will be invented.
- Story facts were supplied and published in 1.24.0; do not ask for them again. A real BitReady image remains optional future work only if one exists. Keep SiteGround staging/restore, Free CDN, Memcached, security, AI Agent compatibility and dedicated mini-PC SSH/WP-CLI deferred. Merchandise request #29 storage and delivery are already verified.
