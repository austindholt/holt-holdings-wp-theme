// Focused theme regression checks. Run with a local preview or public site origin.
import assert from 'node:assert/strict';
import {readFile} from 'node:fs/promises';
const base = (process.argv[2] || 'http://localhost:8787').replace(/\/$/, '');
const routes = ['/', '/businesses-projects/', '/digital-products/', '/tools-resources/', '/merch/', '/about/', '/contact/', '/links/'];
const expectedPlacements = {
  '/': ['home_hero', 'home_feature', 'home_feature_library', 'home_product_image', 'home_footer'],
  '/businesses-projects/': ['businesses-projects_feature', 'businesses-projects_feature_library', 'businesses-projects_product_image', 'businesses-projects_footer'],
  '/digital-products/': ['digital-products_product', 'digital-products_footer'],
  '/tools-resources/': ['tools-resources_resource_library', 'tools-resources_footer'],
  '/links/': ['links_featured', 'links_footer'],
  '/merch/': ['merch_footer'], '/about/': ['about_about', 'about_footer'], '/contact/': ['contact_footer']
};
const pages = new Map();
for (const route of routes) {
  const response = await fetch(base + route, {signal: AbortSignal.timeout(20000)});
  assert.equal(response.status, 200, route);
  const html = await response.text();
  pages.set(route, html);
  assert.equal((html.match(/<h1\b/g) || []).length, 1, route + ': one main heading');
  assert(!/dirty\s*dumps|dirtydumps|vercel\.app|Fatal error|Parse error/i.test(html), route + ': hidden content or runtime error');
  const placements = new Set();
  for (const match of html.matchAll(/href="(https:\/\/lowvoltvault\.com[^"<>]*)"/g)) {
    const url = new URL(match[1].replace(/&(?:amp|#0*38|#x0*26);/gi, '&'));
    assert.equal(url.searchParams.get('utm_source'), 'holtholdings.us');
    assert.equal(url.searchParams.get('utm_medium'), 'referral');
    assert.equal(url.searchParams.get('utm_campaign'), 'company_site');
    placements.add(url.searchParams.get('utm_content'));
    assert(['', '/', '/library', '/pricing'].includes(url.pathname));
  }
  assert.deepEqual([...placements].sort(), [...expectedPlacements[route], (route==='/'?'home':route.split('/')[1])+'_navigation'].sort(), route + ': canonical referral placements');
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
const downloads = pages.get('/digital-products/');
for (const match of downloads.matchAll(/href="#(downloads-[^"]+)"/g)) assert(downloads.includes(`id="${match[1]}"`), 'Category anchor resolves');
assert.equal((downloads.match(/<h3 class="product-group-title">/g) || []).length, 3, 'Three catalog groups retained');
const merch = pages.get('/merch/');
assert.equal((merch.match(/<fieldset class="form-group">/g) || []).length, 2, 'Form fields grouped accessibly');
assert(merch.includes('<legend>Your details</legend>') && merch.includes('<legend>Your request</legend>'));

for (const field of ['holt_merch_nonce', 'admin-post.php', 'name="website"']) assert(merch.includes(field), 'Form protection retained: ' + field);
assert.equal((merch.match(/class="merch-card"/g) || []).length, 6);
assert(pages.get('/contact/').includes('mailto:holtholdingsllc@outlook.com'));
console.log('PASS: eight routes, flagship CTA, hidden Dirty Dumps, production attribution URLs, truthful schema, existing downloads, merchandise and contact paths.');

const hub = pages.get('/links/');
const expectedAmazon = JSON.parse(await readFile(new URL('./amazon-links.expected.json', import.meta.url), 'utf8'));
for (const [id, code] of Object.entries(expectedAmazon)) {
  const anchor = (hub.match(/<a\b[^>]*>/g) || []).find(tag => tag.includes(`data-link-placement="links_${id}"`));
  assert(anchor?.includes(`href="https://amzn.to/${code}"`), id + ': exact affiliate destination');
  assert(anchor.includes('rel="sponsored noopener noreferrer"') && anchor.includes('target="_blank"'), id + ': safe external convention');
}
assert((hub.match(/class="hub-link"/g)||[]).length >= Object.keys(expectedAmazon).length + 1, 'Approved links plus existing storefront retained');
assert(hub.indexOf('As an Amazon Associate I earn from qualifying purchases.') < hub.indexOf('class="hub-link"'), 'Disclosure precedes affiliate links');
assert(hub.includes('Some links are affiliate links.') && hub.includes('paid link'));
assert(pages.get('/tools-resources/').includes('/links/'), 'Curated resources link to the hub');
console.log('PASS: links hub exact affiliate URLs, disclosures, placements and integration.');

const serviceLinks = [...hub.matchAll(/href="#(service-[^"]+)"/g)];
const serviceTargets = [...hub.matchAll(/id="(service-[^"]+)"/g)].map(m=>m[1]);
assert.deepEqual(serviceLinks.map(m=>m[1]).sort(), serviceTargets.sort(), 'Every rendered service category has exactly one matching shortcut');
for (const [,id] of serviceLinks) assert(hub.includes(`id="${id}"`), 'Service shortcut resolves');
const affiliateAnchors = hub.match(/<a[^>]+class="hub-link"[^>]*>/g) || [];
const destinations = affiliateAnchors.map(tag => tag.match(/href="([^"]+)"/)[1]);
assert.equal(new Set(destinations).size, destinations.length, 'No duplicate affiliate rows');
const storefront = affiliateAnchors.find(tag => tag.includes('links_storefront'))?.match(/href="([^"]+)"/)[1];
assert(pages.get('/tools-resources/').includes(`href="${storefront}"`), 'Storefront stays consistent across hub and Resources');

assert(pages.get('/tools-resources/').includes('data-link-placement="resources_links_hub"'), 'Resources transition has a stable event placement');
const placements = affiliateAnchors.map(tag=>tag.match(/data-link-placement="([^"]+)"/)?.[1]);
assert(placements.every(id=>/^links_[a-z0-9-]+$/.test(id)), 'All affiliate rows have static placements');
assert.equal(new Set(placements).size, placements.length, 'Rendered placements are unique');
assert(affiliateAnchors.every(tag=>/data-link-group="[a-z0-9-]+"/.test(tag)), 'Every affiliate row belongs to a category');

for(const [route,html] of pages) {
 const menu = html.match(/<nav id="site-navigation"[\s\S]*?<\/nav>/)?.[0] || '';
 for(const path of routes.filter(path=>path!=='/')) assert(menu.includes(path),route+': menu discovers '+path);
 assert.equal((menu.match(/class="menu-group"/g)||[]).length,3,'Three organized navigation groups');
 assert(menu.includes('Low Volt Vault') && menu.includes('external website'),'Direct external LVV navigation');
 assert(!/Jewelry Making|3RwMCXP/.test(html),'Owner-removed Amazon promotion absent');
 assert(!/Austin(?:&#0?39;|&apos;|’|')s links/.test(html),'Consistent public Links capitalization');
}
assert(hub.includes('<h1>Austin’s Links</h1>'),'Canonical links-page name');
assert(pages.get('/about/').includes('id="low-volt-vault-story"'),'LVV story is present');
const ventures=pages.get('/businesses-projects/');
assert(ventures.includes('id="bitready-story"') && ventures.includes('Utility patent granted') && ventures.includes('In development'),'Factual patent milestone with development status');
assert(ventures.includes('id="hands-on-story"'),'Operating-experience story is present');
assert(!/hospital|daughter|InventHelp/i.test(ventures),'Unneeded private/family/process details excluded');
console.log('PASS: grouped discovery, curated directory and owner-supplied stories.');
