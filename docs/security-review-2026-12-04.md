# Security review — December 4, 2026

Historical snapshot. **December 8 update: SiteGround account 2FA is enabled, confirmed by the owner; that action is complete.** See [current follow-up](security-review-2026-12-08.md) for current software offers and the HTTP login finding.

Scope: Holt Holdings only. Live read-only WordPress/Jetpack inventory, recent activity, public responses and Git-managed theme source. No server filesystem, wp-config.php, SiteGround settings, full malware scan, or restore test was available. No credentials, accounts, plugins, themes or hosting settings were changed during this review.

## Software inventory

| Component | Installed | Offered | Status | Assessment / next step |
| --- | --- | --- | --- | --- |
| AI Agent by SiteGround | 1.3.3 | 2.0.1 | Active | Admin AI/content-management integration. Not called by this theme. Major 2.0 feature release; update after confirming a usable hosting restore point and staging/admin behavior. |
| Deployer for Git | 1.2.0 | None reported | Active | Required deployment integration; preserved. |
| Jetpack | 16.4 | None reported | Active | Connected management/analytics; preserved. |
| Security Optimizer | 1.7.1 | None reported | Active | Hosting security integration; internal toggles not exposed by this connector. |
| SiteGround Central | 3.4.9 | None reported | Active | SiteGround onboarding/management; no removal without dependency/settings review. |
| Speed Optimizer | 7.8.6 | None reported | Active | Performance/cache integration; preserved. |
| Twenty Twenty-Five | 1.4 | 1.5 | Inactive | Standard fallback candidate; update and retain. |
| Twenty Twenty-Four | 1.4 | 1.6 | Inactive | No active-theme dependency; updating is preferable to uncertain permanent deletion. |
| Twenty Twenty-Three | 1.6 | 1.7 | Inactive | No active-theme dependency; update rather than delete in this pass. |

Installed versions/status came from live plugin/theme tools. Offered theme versions came from the December 4 WordPress update-available activity event. Six active plugins, no inactive plugins, four installed themes. Holt Holdings is the active standalone classic theme: its style.css has no Template parent header, and its includes/assets are local to its own directory. None of the three stock themes is its parent. Never run a WordPress marketplace update/replacement on the Git-managed Holt Holdings theme.

The [official AI Agent changelog](https://wordpress.org/plugins/sg-ai-studio/#developers) describes a new execution/activity engine in 2.0.0 and prompt-detail continuation in 2.0.1. It lists WordPress 5.0+ and PHP 7.4+ requirements. This is not evidence of an active compromise or a confirmed urgent vulnerability in installed 1.3.3. Public templates have no direct dependency, but admin integration and plugin/database changes need separate validation. No plugin update was attempted because a usable recent host restore point could not be independently confirmed. Git can roll back the custom theme, not plugin database changes. Theme-update tooling is not exposed by the current connector.

## Verified and limited findings

- Site public; search engines not discouraged. Public HTTPS redirects/canonicals are supplied by the existing theme protections.
- Jetpack Account Protection active. Jetpack downtime Monitor inactive; no notification settings changed. A separate hosting monitor may exist and was not inspected.
- One local administrator returned; no additional users. Last-login history and pending invites are unavailable for this Jetpack-connected site. No roles or credentials changed.
- Registration disabled; default role subscriber. Default comments/pingbacks are open, with previously approved authors allowed. The custom public templates do not display comment forms. Review defaults before future blog publishing; no global comment changes made.
- WordPress general settings still report siteurl as HTTP while home is HTTPS. Public routing/canonical checks pass, but host-wide HTTPS/admin URL normalization remains an admin task with a verified backup. Do not infer every admin/API route is protected by the public-template redirect.
- Public HEAD checks: /wp-content/debug.log and /.git/HEAD return 403; /readme.html returns 200. No debug/config contents downloaded. These responses do not prove WP_DEBUG is off or that other log locations are protected. readme protection belongs in hosting/Security Optimizer, not a template redirect for static files.
- Homepage sends X-Content-Type-Options: nosniff and Referrer-Policy: strict-origin-when-cross-origin. No HSTS or X-Frame-Options observed there. Do not add HSTS blindly while broader hosting HTTPS/subdomain behavior remains unchecked.
- Current theme PHP review found no eval/base64-decoding/shell-execution obfuscation or unexplained modified PHP files. All working changes correspond to the visual release. Output URLs/text/attributes use escaping helpers. This is a bounded code review, not a malware-free certification or core/plugin checksum scan.
- Merchandise uses POST checks, nonce validation, honeypot, scalar/length/email/product/quantity validation, rate/duplicate controls, private admin-only storage, nonpublic REST configuration, and escaped admin output. Regression doubles cover failures and recovery. Delivery routing unchanged; real request #29 remains verified. No production submissions sent.
- Optional analytics retains privacy signal guards and sanitizes query/fragment/private-path data. Exact affiliate destinations and LVV attribution stay unchanged.
- Recent 20 activity entries match known media/page work and stock-theme update notices; no unexpected administrator/theme-switch event in that limited window. This is not complete incident forensics.
- Security Optimizer login limits, file-editor restriction, system-folder protection, XSS/XML-RPC configuration, server permissions, WP_DEBUG and core checksums remain unverified. Preserve XML-RPC/Jetpack/deployment compatibility when reviewing later.

## Backup and access boundary

Owner’s current SiteGround report says daily automatic backups, core autoupdates, active Security Optimizer and no active incidents PASS. The November 30 manual pre-Codex backup and staging copy are recorded from the owner’s prior confirmation. Their current retention, contents and restore usability could not be read through Jetpack. Jetpack Backup is not on this site's plan; that says nothing about SiteGround backups. Jetpack Scan is unavailable; no scan was run or purchased.

A single SiteGround browser access check reached the login page. On resuming, the connected site exposed no reviewed backup or staging abilities; no additional hosting rollback access was available. No sign-in, credentials, restore, staging synchronization or account security change was attempted. Existing Git commit 06446f8 is the prior visual rollback point; the 1.25.0 release is deployed only through the established GitHub → WordPress workflow.

## User/admin follow-up

1. **COMPLETE December 8:** owner enabled SiteGround account 2FA. No further authenticator action requested. The disabled state above was the December 4 snapshot.
2. With SiteGround access, verify the most recent daily backup and retained manual backup, then validate staging/restore. Update AI Agent 1.3.3 → 2.0.1 and the three stock themes individually, preserving at least Twenty Twenty-Five as a current fallback. Re-run public/form/navigation checks after each logical update. Do not switch the active theme.
3. Review host-wide HTTPS, HTTP siteurl, Security Optimizer settings/readme exposure, server file permissions/core integrity, Free CDN and Memcached.
4. Dedicated mini-PC SSH/WP-CLI remains unconfigured; use it later for scoped inventory/checksums and recovery, not as a prerequisite for theme work.

Site Scanner and hourly Premium Backups are optional paid services. Missing subscriptions are not detected malware or a failed daily backup. Nothing found in this limited review establishes a need to buy either now. Continue daily backups and improve verified restore/access protection first. No purchases or upgrades authorized or made.
