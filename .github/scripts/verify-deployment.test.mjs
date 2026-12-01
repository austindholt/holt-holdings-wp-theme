import test from 'node:test';
import assert from 'node:assert/strict';
import {themeVersion, verifyDeployment} from './verify-deployment.mjs';
const css = 'Version: 1.19.0\nbody { color: black; }\n';
const marker = '<meta content="1.19.0" name="holt-theme-version">';
const options = {version:'1.19.0', stylesheet:css, attempts:3, sleep:async()=>{}, log:()=>{}};
test('recognizes HTML attribute order and quoting', () => {
  for (const html of [marker, "<meta name='holt-theme-version' content='1.19.0'>", '<meta name=holt-theme-version content=1.19.0>']) assert.equal(themeVersion(html), '1.19.0');
  assert.equal(themeVersion('<title>1.19.0</title>'), '');
});
test('recovers from a transient missing marker using a new probe URL', async () => {
  const urls=[];
  const fetcher=async url=>{urls.push(url);return new Response(url.includes('style.css')?css:urls.length===1?'<html>Temporarily unavailable</html>':marker);};
  assert(await verifyDeployment({...options,fetcher}));
  assert.notEqual(urls[0],urls[1]);
});
test('rejects stale versions, error responses, missing markers and network failures', async () => {
  for (const fetcher of [async()=>new Response(marker.replace('1.19.0','1.18.0')), async()=>new Response(marker,{status:503}), async()=>new Response('no marker'), async()=>{throw new Error('offline');}]) {
    await assert.rejects(verifyDeployment({...options,fetcher}),/could not both be verified/);
  }
});
test('a matching version cannot hide a stale stylesheet', async () => {
  await assert.rejects(verifyDeployment({...options,fetcher:async url=>new Response(url.includes('style.css')?'old CSS':marker)}),/could not both be verified/);
});
test('accepts only matching version and stylesheet, normalizing line endings', async () => {
  assert(await verifyDeployment({...options,fetcher:async url=>new Response(url.includes('style.css')?css.replaceAll('\n','\r\n'):marker)}));
});
