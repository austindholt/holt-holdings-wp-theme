import assert from 'node:assert/strict';
import fs from 'node:fs';
import test from 'node:test';
import { auditConfiguration } from './link-config-audit.mjs';

const auditWith = (file, transform) => auditConfiguration((path, encoding) => {
  const source = fs.readFileSync(path, encoding);
  return path === file ? transform(source) : source;
});

test('current configuration passes without depending on editorial heading copy', () => {
  assert.deepEqual(auditConfiguration().failures, []);
  assert.deepEqual(auditWith('page-digital-products.php', s => s.replace('Individual downloads', 'Download library')).failures, []);
});

test('removing or disconnecting the actual download catalog fails', () => {
  for (const transform of [s => s.replace('holt_holdings_product_catalog', 'removed_catalog'), s => s.replace("$config['digital_products']", "$config['unrelated']")]) {
    assert.ok(auditWith('page-digital-products.php', transform).failures.some(s => s.includes('configured download catalog')));
  }
});

test('missing production product URL and missing homepage route still fail', () => {
  assert.ok(auditWith('functions.php', s => s.replaceAll('https://lowvoltvault.com', 'https://invalid.example')).failures.some(s => s.includes('LowVolt Vault')));
  assert.ok(auditWith('front-page.php', s => s.replaceAll('/contact/', '/removed/')).failures.some(s => s.includes('/contact/')));
});

test('missing nonce validation or request storage still fails', () => {
  assert.ok(auditWith('functions.php', s => s.replaceAll('wp_verify_nonce', 'removed_validation')).failures.some(s => s.includes('nonce validation')));
  assert.ok(auditWith('functions.php', s => s.replaceAll('wp_insert_post(', 'removed_storage(')).failures.some(s => s.includes('backup storage')));
});

test('missing template is not accepted', () => {
  assert.ok(auditConfiguration(fs.readFileSync, path => path !== 'page-contact.php' && fs.existsSync(path)).failures.some(s => s.includes('templates are missing')));
});

test('links hub preserves supplied Amazon URLs and conspicuous disclosure', () => {
  assert.ok(auditWith('template-parts/links-hub.php', s => s.replace('https://amzn.to/4u1geBb', 'https://amzn.to/4u1aeBb')).failures.some(s => s.includes('Amazon destination')));
  assert.ok(auditWith('page-links.php', s => s.replace('As an Amazon Associate I earn from qualifying purchases.', '')).failures.some(s => s.includes('disclosure')));
  assert.ok(auditWith('page-links.php', s => s.replaceAll('holt_holdings_affiliate_rows', 'removed_rows')).failures.some(s => s.includes('directory rendering')));
});

test('Amazon diagnostics distinguish generic retail fallback from intended business destination', async () => {
  const {isGenericAmazonFallback} = await import('./site-audit.mjs');
  assert.equal(isGenericAmazonFallback('https://amzn.to/4u1geBb', 'https://www.amazon.com/'), true);
  assert.equal(isGenericAmazonFallback('https://amzn.to/4wY2e6H', 'https://business.amazon.com/?tag=austindholt-20'), false);
  assert.equal(isGenericAmazonFallback('https://amzn.to/49wATxR', 'https://www.amazon.com/gp/wedding/homepage'), false);
  assert.equal(isGenericAmazonFallback('https://amzn.to/4u1geBb', undefined), false);
});
