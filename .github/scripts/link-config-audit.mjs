import fs from 'node:fs';
import { pathToFileURL } from 'node:url';

// Configuration contract, not a network link checker. Live destinations are checked by site-audit.mjs.
export function auditConfiguration(read = fs.readFileSync, exists = fs.existsSync) {
  const source = read('functions.php', 'utf8');
  const homepage = read('front-page.php', 'utf8');
  const components = read('template-parts/site-components.php', 'utf8');
  const products = read('page-digital-products.php', 'utf8');
  const merch = read('page-merch.php', 'utf8');
  const pages = ['page-businesses-projects.php', 'page-digital-products.php', 'page-tools-resources.php', 'page-merch.php', 'page-about.php', 'page-contact.php', 'page-links.php'];
  const failures = [];
  const hub = read('page-links.php', 'utf8');
  if (!source.includes("'links'") || !hub.includes('holt_holdings_affiliate_rows') || !hub.includes('holt_holdings_amazon_directory')) failures.push('Links hub route or directory rendering is missing.');
  if (!hub.includes('As an Amazon Associate I earn from qualifying purchases.') || !hub.includes('Some links are affiliate links.')) failures.push('Links hub affiliate disclosure is missing.');
  if (source.includes('https://amzn.to/4u1aeBb')) failures.push('Superseded Prime URL remains in theme source.');
  const payhip = [...source.matchAll(/https:\/\/payhip\.com\/(?:LowVoltHolt|b\/[A-Za-z0-9]+)/g)].map((m) => m[0]);
  const uniquePayhip = [...new Set(payhip)];
  
  if (uniquePayhip.length < 13) failures.push(`Expected at least 13 configured Payhip URLs; found ${uniquePayhip.length}.`);
  if (!pages.every((file) => exists(file))) failures.push('One or more required page templates are missing.');
  if (!source.includes('holt_holdings_site_pages') || !source.includes('businesses-projects') || !source.includes('digital-products')) failures.push('Managed WordPress page creation is incomplete.');
  if (!source.includes('https://lowvoltvault.com') || !products.includes('holt_holdings_product_portals')) failures.push('LowVolt Vault product page is missing.');
  if (!/holt_holdings_product_catalog\s*\(\s*\$config\s*\[\s*['"']digital_products['"']\s*\]\s*\)/.test(products)) failures.push('page-digital-products.php: configured download catalog is not rendered (holt_holdings_product_catalog).');
  if (!merch.includes('holt_holdings_merch_form') || !components.includes('data-merch-status')) failures.push('Dedicated merchandise catalog is incomplete.');
  if (!components.includes('holt_merch_nonce') || !source.includes("wp_verify_nonce")) failures.push('Merchandise nonce validation is missing.');
  if (!components.includes('name="website"')) failures.push('Merchandise honeypot is missing.');
  if (homepage.includes('holt_holdings_merch_form')) failures.push('Homepage duplicates the full merchandise form.');
  for (const route of ['/businesses-projects/', '/digital-products/', '/tools-resources/', '/merch/', '/about/', '/contact/']) {
    if (!homepage.includes(route)) failures.push(`Homepage is missing curated link to ${route}.`);
  }
  if (!source.includes("register_post_type( 'holt_merch_request'") || !source.includes("wp_insert_post(")) failures.push('WordPress merchandise request backup storage is missing.');
  if (!source.includes("wp_mail(")) failures.push('Merchandise email delivery is missing.');
  if (!source.includes("'merch_recipient_email'") || !source.includes("'holtholdingsllc@outlook.com'")) failures.push('Correct merchandise recipient setting is missing.');
  if (!source.includes("'_email_destination'") || !source.includes("'_email_status'") || !source.includes("'_email_error'")) failures.push('Merchandise mail audit metadata is incomplete.');
  if (!source.includes("'merch_customer'") || !source.includes("'merch_product'") || !source.includes('Email handoff details')) failures.push('Merchandise request admin visibility is incomplete.');
  if (!source.includes('holt_merch_rate_') || !source.includes('holt_merch_dup_')) failures.push('Merchandise rate/duplicate protection is missing.');
  if (source.includes('View GitHub') || source.includes('bitready_github')) failures.push('BitReady GitHub promotion remains in public theme configuration.');
  if (/deploy test|deploy automation active|weekly audit enabled/i.test(read('footer.php', 'utf8'))) failures.push('Legacy deployment/test comments remain in footer.php.');
  return { failures, uniquePayhip };
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  const { failures, uniquePayhip } = auditConfiguration();
  for (const failure of failures) console.error(`FAIL: ${failure}`);
  console.log(`Configured Payhip URLs: ${uniquePayhip.length}`);
  console.log(`Configuration audit: ${failures.length} failure(s). Live HTTP checks run separately in Weekly Site Audit.`);
  if (process.env.GITHUB_STEP_SUMMARY) fs.appendFileSync(process.env.GITHUB_STEP_SUMMARY, `## Configured link audit

${failures.length ? 'FAILED' : 'PASSED'}: ${failures.length} configuration failures; ${uniquePayhip.length} configured Payhip destinations.

This is an offline configuration check. External availability and inconclusive anti-bot responses are reported separately by Weekly Site Audit.
${failures.map(f => '- '+f).join('\n')}
`);
  if (failures.length) process.exitCode = 1;
}
