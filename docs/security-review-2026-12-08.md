# Hosting/security follow-up — December 8, 2026

## Outcome and scope

SiteGround account **2FA is COMPLETE**, confirmed by the owner. Production remains theme **1.25.0 / 92e1e837449960382366edf890c7b6d423749bbd**. The theme, forms, affiliate links, database, plugin settings, hosting configuration and deployment architecture were not changed. This is a documentation-only branch, not another theme release.

The latest deployment and December 7 Weekly Link Audit / Weekly Site Audit succeeded. The repository was clean at the start. Git is a theme-code rollback point, not a backup of plugin/database changes.

## Highest-priority finding: HTTPS does not cover login

Live WordPress settings still show `home=https://holtholdings.us` and `siteurl=http://holtholdings.us`.

Read-only probes found:

| Request | Observed response |
| --- | --- |
| HTTP homepage | 302 to matching HTTPS URL |
| HTTPS homepage | 200; cache HIT |
| HTTP /wp-admin/ | 302 to **HTTP** wp-login.php |
| HTTP /wp-login.php | **200**, not redirected |
| HTTPS /wp-admin/ | 302 to HTTPS wp-login.php |
| HTTPS /wp-login.php | 200; form action uses HTTPS |
| HTTP and HTTPS /readme.html | 200, static HTML |
| HTTP and HTTPS /wp-content/debug.log | 403 |
| HTTP and HTTPS /.git/HEAD | 403 |

Use only the HTTPS login address while this remains open. No credentials were entered and no form was submitted. These results do not prove whether credentials have ever been submitted over HTTP.

The connector can read these options but its settings-update contract does **not** expose `siteurl` or `home`. It also has no root-file or SiteGround security settings operation. No arbitrary-option workaround, theme migration hook, root-file deletion or theme-based simulation of hosting HTTPS was introduced.

The repository contains no hard-coded HTTP dependency for deployment: the webhook URL is an existing GitHub secret, and verification uses HTTPS. The secret was not retrieved or printed, so its scheme and remote Deployer configuration remain unverified. Before changing host redirects, verify the configured webhook uses HTTPS without disclosing its token; preserve POST handling and test deployment afterwards.

Next authorized admin steps, after verifying access/rollback:

1. Site Tools → Security → HTTPS Enforce → select **holtholdings.us** → enable. Verify both login/admin and static-file HTTP requests redirect without a loop. Do not apply this to another site, DNS or email.
2. WordPress → Settings → General: set WordPress Address (`siteurl`) to `https://holtholdings.us`; Site Address (`home`) is already correct. Confirm the login session remains usable, HTTPS form actions/assets, API/Jetpack and Deployer behavior. Do not perform a broad database search/replace.
3. WordPress → Security Optimizer → Site Security: inspect/use the existing readme removal protection; verify /readme.html is denied/not found after cache handling. It is a static WordPress core file, so theme redirects do not govern it. Recheck after core updates.

## Security signals

- Six installed plugins, all active; no newly unknown plugin. One owner administrator, no additional users. No unexpected changes in the recent 20 activity entries; this is not a complete forensic history.
- Registration disabled, default role subscriber.
- Jetpack Account Protection **active**; Jetpack brute-force `protect_module` **active**. Jetpack WAF and automatic rules inactive; do not conflate this with SiteGround's server firewall. No duplicate firewall/rule system enabled.
- Security Optimizer 1.7.1 remains active. Its file-editor restriction, login limits, system-folder settings and XML-RPC settings are not exposed by the connector.
- WP_DEBUG / WP_DEBUG_DISPLAY / log locations / DISALLOW_FILE_EDIT and server file permissions remain unverified. A 403 at one log URL does not establish debug mode is disabled.
- Prefer Security Optimizer's existing editor restriction or `DISALLOW_FILE_EDIT` in wp-config.php when access is available. **Do not use DISALLOW_FILE_MODS**: it can prevent software updates and interfere with the Git deployment mechanism. Do not disable XML-RPC/REST globally; Jetpack and management integrations may depend on them.
- Existing theme nonce, validation, honeypot, rate/duplicate control, private merchandise storage, escaping and privacy-event tests pass. No live merchandise request was sent; request #29 remains verified.
- No full malware scan, server filesystem inspection, core/plugin checksums or authenticated admin screen test was possible. No malware-free certification is made.

## Software inventory and action

| Component | Installed | Site-offered update | State | Action |
| --- | --- | --- | --- | --- |
| AI Agent by SiteGround | 1.3.3 | **2.0.2** | Active | Pending verified recovery and staged/admin compatibility check |
| Twenty Twenty-Five | 1.4 | 1.5 | Inactive | Pending; retain as current fallback after update |
| Twenty Twenty-Four | 1.4 | 1.6 | Inactive | Pending; no deletion |
| Twenty Twenty-Three | 1.6 | 1.7 | Inactive | Pending; no deletion |

Stock-theme offers were corroborated by the latest December 5 update-available activity. No stock theme is a parent of the standalone Holt Holdings theme. Do not run the WordPress updater against the Git-managed custom theme.

The official AI Agent changelog also lists **2.0.3, December 8**, with asset-loading improvements, while this site's update response still offers 2.0.2. Refresh availability when actually updating; do not pin the obsolete 2.0.1 target or claim 2.0.3 is already installed/offered. The 2.x series changes its admin execution/UI, so no blanket compatibility guarantee is appropriate. No theme code calls AI Agent; it is optional to the current Git/Jetpack workflow. If the owner does not use it, assess deactivation later after recovery verification, rather than enabling more features or deleting its data now.

Other active plugins remain Deployer for Git 1.2.0, Jetpack 16.4, Security Optimizer 1.7.1, SiteGround Central 3.4.9 and Speed Optimizer 7.8.6; no updates offered in the current inventory.

## Recovery/access boundary

The owner confirms daily SiteGround backups, a November 30 manual backup and a staging copy. **Current visibility, restore controls and staging operations are not independently verified.** Jetpack Backup reports unavailable (`no_site_found`) and exposes no restore preflight; that does not indicate a failed SiteGround backup.

Browser access is unavailable as a dedicated tab surface. Automatic approval review rejected binding the current Chrome window because it displays unrelated ServiceTitan content, which could expose private unrelated data. No workaround was attempted. Requested next action: open a dedicated Chrome window on SiteGround → Websites → holtholdings.us → Site Tools, complete normal sign-in/2FA, and allow inspection of that window.

Then inspect only:
- Security → Backups: latest daily date, retained manual backup and available restore actions. **Do not click Restore.**
- WordPress → Staging: named Holt Holdings copy and available recovery/management controls. **Do not push staging live.**

No duplicate backup, restore, staging synchronization or plugin/theme update was performed.

## Memcached and CDN

**Memcached:** current host/plugin toggle and connection cannot be read. Existing public pages show cache HIT; /merch/ correctly remains no-store. Object caching is a candidate for uncached/admin/database work, not a promised improvement to already cached pages. Once recovery/admin access exists: record uncached timings and current settings, enable Site Tools → Speed → Caching → Memcached, then Speed Optimizer → Caching → Memcached; verify connection, scoped cache purge, admin/login/dynamic forms and request behavior, compare results, and disable again if regressions or no useful benefit. Do not infer object-cache status from page-cache headers.

**Free CDN:** public nameservers are already `ns1.siteground.net` / `ns2.siteground.net`, matching SiteGround's documented prerequisite. No DNS changes were made. The actual CDN state/plan controls remain unverified. Review Site Tools → Speed → CDN; select Free only if available and no DNS/billing action is required. Static media delivery is the likely benefit. Validate SSL, image URLs, bypass behavior and measured requests afterwards. Do not purchase Premium CDN.

Site Scanner and hourly Premium Backups remain optional paid services, not detected failures. No evidence here establishes a need to buy either. Improve login HTTPS and verified restore access first. Dedicated mini-PC SSH/WP-CLI remains unconfigured.

## Verification performed

Read-only public HTTP/HTTPS/admin/login/static probes; eight public route/canonical checks; homepage cache HIT and isolated merchandise no-store; exact Links affiliate URLs/disclosures/referral checks; story/schema/contact/merch rendering; offline PHP behavior/directory regressions; 19 Node privacy, link and deployment regression tests. All applicable assertions passed, with the HTTP login and readme findings explicitly open above. Latest scheduled link/site audits already passed; no repeated Amazon probing or redundant visual redesign QA was needed because production code/configuration did not change.

## Primary references

- [SiteGround HTTPS enforcement](https://www.siteground.com/kb/how-do-i-enforce-https/)
- [Security Optimizer site security/readme protection](https://www.siteground.com/tutorials/wordpress/security-optimizer/site-security)
- [WordPress dashboard editor restriction](https://developer.wordpress.org/advanced-administration/security/hardening/)
- [SiteGround Memcached](https://www.siteground.com/tutorials/supercacher/memcached)
- [SiteGround CDN requirements](https://www.siteground.com/kb/manage-cdn)
- [AI Agent official changelog](https://wordpress.org/plugins/sg-ai-studio/#developers)
