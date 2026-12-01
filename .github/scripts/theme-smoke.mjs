// Focused theme regression checks. Run with a local preview or public site origin.
import assert from 'node:assert/strict';
const base = (process.argv[2] || 'http://localhost:8787').replace(/\/$/, '');
const routes = ['/', '/businesses-projects/', '/digital-products/', '/tools-resources/', '/merch/', '/about/', '/contact/'];
const pages = new Map();
for (const route of routes) {
  const response = await fetch(base + route, {signal: AbortSignal.timeout(20000)});
  assert.equal(response.status, 200, route);
  const html = await response.text();
  pages.set(route, html);
  assert.equal((html.match(/<h1\b/g) || []).length, 1, route + ': one main heading');
  assert(!/dirty\s*dumps|dirtydumps|vercel\.app|Fatal error|Parse error/i.test(html), route + ': hidden content or runtime error');
  for (const match of html.matchAll(/href="(https:\/\/lowvoltvault\.com[^"<>]*)"/g)) {
    const url = new URL(match[1].replace(/&(?:amp|#0*38|#x0*26);/gi, '&'));
    assert.equal(url.searchParams.get('utm_source'), 'holtholdings.us');
    assert.equal(url.searchParams.get('utm_medium'), 'referral');
    assert(['', '/', '/library', '/pricing'].includes(url.pathname));
  }
  for (const anchor of html.match(/<a\b[^>]*>/g) || []) {
    if (!/href="https:\/\/lowvoltvault\.com(?:[/?"])/.test(anchor)) continue;
    assert(!/\brel="[^"]*\bnoreferrer\b/.test(anchor), route + ': product origin referral is not suppressed');
    if (anchor.includes('target="_blank"')) {
      assert(anchor.includes('rel="noopener"'), route + ': opener isolation retained');
      assert(anchor.includes('referrerpolicy="strict-origin"'), route + ': product referrer excludes source path/query');
    }
  }
}
const home = pages.get('/');
assert(/class="hero-actions"><a class="button" href="https:\/\/lowvoltvault\.com\?/.test(home), 'Primary hero destination');
const graph = JSON.parse(home.match(/<script type="application\/ld\+json">([^<]+)<\/script>/)[1]);
const application = graph['@graph'].find(item => item['@type'] === 'SoftwareApplication');
assert.equal(application.url, 'https://lowvoltvault.com');
assert(application.creator['@id'].endsWith('/#organization'));
assert(!graph['@graph'].some(item => item['@type'] === 'ItemList'), 'No off-page catalog schema');
assert(home.includes('home_product_image'), 'Product screenshot has a distinct referral placement');
assert(home.includes('low-voltage-access-control-panel-field-photo-768x1024.jpg'), 'Authentic field derivative retained');
assert(home.includes('<picture>') && home.includes('low-volt-vault-library-mobile-'), 'Mobile product screenshot is art-directed');
assert(pages.get('/about/').includes('austin-holt-768.webp'), 'Portrait uses optimized responsive image');
for(const route of ['/', '/about/', '/businesses-projects/']) {
  const html=pages.get(route);
  for(const image of html.match(/<img\b[^>]*>/g)||[]) {
    if(!image.includes('authentic-image'))continue;
    assert(/\bwidth="\d+"/.test(image)&&/\bheight="\d+"/.test(image),route+': image dimensions reserved');
    assert(/\balt="[^"]+"/.test(image)&&image.includes('srcset='),route+': accessible responsive media');
  }
}
assert.equal((pages.get('/digital-products/').match(/href="https:\/\/payhip\.com\//g) || []).length, 13, 'Download destinations retained');
const merch = pages.get('/merch/');
for (const field of ['holt_merch_nonce', 'admin-post.php', 'name="website"']) assert(merch.includes(field), 'Form protection retained: ' + field);
assert.equal((merch.match(/class="merch-card"/g) || []).length, 6);
assert(pages.get('/contact/').includes('mailto:holtholdingsllc@outlook.com'));
console.log('PASS: seven routes, flagship CTA, hidden Dirty Dumps, production attribution URLs, truthful schema, existing downloads, merchandise and contact paths.');
