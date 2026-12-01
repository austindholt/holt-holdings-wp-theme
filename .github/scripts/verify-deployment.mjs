import {readFile} from 'node:fs/promises';
import {createHash} from 'node:crypto';
import {pathToFileURL} from 'node:url';

export const digest = text => createHash('sha256').update(text.replaceAll('\r\n', '\n')).digest('hex');
export function themeVersion(html) {
  for (const tag of html.match(/<meta\b[^>]*>/gi) || []) {
    const attrs = Object.fromEntries([...tag.matchAll(/([\w-]+)\s*=\s*(?:"([^"]*)"|'([^']*)'|([^\s>]+))/g)].map(m => [m[1].toLowerCase(), m[2] ?? m[3] ?? m[4]]));
    if (attrs.name === 'holt-theme-version') return attrs.content || '';
  }
  return '';
}

// A successful webhook is not proof that WordPress applied the release.
export async function verifyDeployment({version, stylesheet, fetcher = fetch, sleep = ms => new Promise(r => setTimeout(r, ms)), attempts = 12, run = 'local', log = console.log}) {
  for (let attempt = 1; attempt <= attempts; attempt++) {
    const probe = `${run}-${attempt}-${Date.now()}`;
    const read = async path => {
      try {
        const response = await fetcher(`https://holtholdings.us${path}?deploy_verify=${encodeURIComponent(probe)}`, {
          headers: {'user-agent': 'Holt Holdings deployment verification', 'cache-control': 'no-cache'},
          signal: AbortSignal.timeout(15000)
        });
        const body = await response.text();
        return {status: response.status, type: response.headers.get('content-type') || '', body};
      } catch { return {status: 'network-error', type: '', body: ''}; }
    };
    const page = await read('/');
    const live = themeVersion(page.body);
    // Fetch the actual source asset, independent of WordPress optimization URLs.
    const asset = live === version && page.status === 200 ? await read('/wp-content/themes/holt-holdings-wp-theme/style.css') : null;
    const matches = asset?.status === 200 && digest(asset.body) === digest(stylesheet);
    log(`Check ${attempt}/${attempts}: HTTP ${page.status}; type=${page.type}; bytes=${Buffer.byteLength(page.body)}; version=${live || 'missing'}; stylesheet=${asset ? (matches ? 'matches' : 'mismatch') : 'not checked'}`);
    if (page.status === 200 && live === version && matches) return true;
    if (attempt < attempts) await sleep(Math.min(attempt * 5000, 30000));
  }
  throw new Error('Production version and stylesheet could not both be verified. Inspect the public site and Deployer status before retrying; an absent marker alone does not prove deployment failed.');
}

if (import.meta.url === pathToFileURL(process.argv[1]).href) {
  const stylesheet = await readFile('style.css', 'utf8');
  const version = stylesheet.match(/^Version:\s*(\S+)/m)?.[1];
  if (!version) throw new Error('Theme version is missing');
  await verifyDeployment({version, stylesheet, run: `${process.env.GITHUB_SHA || 'local'}-${process.env.GITHUB_RUN_ID || '0'}-${process.env.GITHUB_RUN_ATTEMPT || '0'}`});
}
