import assert from 'node:assert/strict';
import fs from 'node:fs';
import vm from 'node:vm';
import test from 'node:test';
import {execFileSync} from 'node:child_process';

const script = fs.readFileSync('assets/js/navigation.js', 'utf8');
function click({href = 'https://lowvoltvault.com/?utm_content=links_featured&email=private@example.com#secret', attrs = {}, privacy = {}, path = '/links/', analytics = true} = {}) {
  const listeners = [], events = [];
  const element = {classList:{contains:()=>false}, addEventListener(){}, contains:()=>true};
  const link = {href, textContent:'Low Volt Vault', getAttribute:name=>attrs[name] || null};
  const context = {
    URL, navigator:privacy,
    document:{referrer:'https://example.com/private@example.com?email=private@example.com',querySelector:()=>element, addEventListener:(name,fn)=>{if(name==='click')listeners.push(fn)}},
    window:{location:{origin:'https://holtholdings.us',pathname:path, href:'https://holtholdings.us'+path+'?email=private@example.com'}, addEventListener(){}, ...(analytics ? {gtag:(...args)=>events.push(args)} : {})}
  };
  vm.runInNewContext(script, context);
  for(const listener of listeners) listener({target:{closest:()=>link}});
  return {events:JSON.parse(JSON.stringify(events)), href:link.href};
}
test('outbound event retains placement but excludes query, fragment and private source path', () => {
  const result = click({path:'/private@example.com/'});
  assert.equal(result.events.length,1);
  assert.equal(result.events[0][1],'outbound_click');
  assert.equal(result.events[0][2].link_placement,'links_featured');
  assert.equal(result.events[0][2].link_url,'https://lowvoltvault.com/');
  assert.equal(result.events[0][2].source_path,'/other/');
  assert.equal(result.events[0][2].page_location,'https://holtholdings.us/other/');
  assert.equal(result.events[0][2].page_referrer,'https://example.com');
  assert(!JSON.stringify(result.events).includes('private@example.com'));
  assert(result.href.includes('utm_content=links_featured&email='),'Navigation URL must not be rewritten');
});
test('configured Amazon labels/group survive without touching affiliate destination', () => {
  const href='https://www.amazon.com/shop/austindholt?tag=approved-tag';
  const {events,href:after}=click({href,attrs:{'data-link-placement':'links_storefront','data-link-group':'shop','data-link-label':"Austin's Amazon storefront",'data-link-category':'amazon'}});
  assert.equal(after,href); assert.equal(events[0][2].link_group,'shop');
  assert.equal(events[0][2].link_placement,'links_storefront');
  assert.equal(events[0][2].link_url,'https://www.amazon.com/shop/austindholt');
});
test('Resources transition has one distinct internal event and no outbound event', () => {
  const {events}=click({href:'https://holtholdings.us/links/',path:'/tools-resources/',attrs:{'data-track':'internal-link','data-link-placement':'resources_links_hub'}});
  assert.equal(events.length,1); assert.equal(events[0][1],'internal_click');
  assert.equal(events[0][2].link_placement,'resources_links_hub');
});
test('privacy signals and missing optional analytics suppress collection', () => {
  for(const options of [{privacy:{doNotTrack:'1'}},{privacy:{globalPrivacyControl:true}},{analytics:false}]) assert.deepEqual(click(options).events,[]);
});
test('invalid destinations fail closed; arbitrary placement values are excluded', () => {
  for(const href of ['https://[invalid','mailto:private@example.com','javascript:alert(1)','https://user:password@example.com']) assert.deepEqual(click({href}).events,[]);
  assert.equal(click({attrs:{'data-link-placement':'private@example.com'}}).events[0][2].link_placement,'other');
});

const bootstraps = JSON.parse(execFileSync(process.env.PHP_BINARY || 'php', ['.github/scripts/analytics-bootstrap.fixture.php'], {encoding:'utf8'}));
function bootstrap(name = 'links', privacy = {}, referrer = 'https://example.com/private?email=fixture@example.invalid#secret') {
  const scripts = [], queue = [];
  const context = {URL, navigator:privacy, window:{dataLayer:queue}, document:{
    referrer, createElement:()=>({}), head:{appendChild:script=>scripts.push(script)}
  }};
  const inline = bootstraps[name].match(/<script>([\s\S]*?)<\/script>/)?.[1];
  if(inline) vm.runInNewContext(inline, context);
  return {scripts, events:JSON.parse(JSON.stringify(queue.map(args=>Array.from(args))))};
}

test('optional initial pageview uses public metadata and origin-only referrer', () => {
  const {scripts, events} = bootstrap();
  assert.equal(scripts.length,1);
  assert.equal(scripts[0].src,'https://www.googletagmanager.com/gtag/js?id=G-TEST1234');
  assert.equal(scripts[0].async,true);
  assert.equal(events.filter(event=>event[0]==='config').length,1,'One config sends one default pageview');
  assert.deepEqual(events[1],['config','G-TEST1234',{
    page_location:'https://holtholdings.us/links/', page_title:'Austin’s Links | Holt Holdings', page_referrer:'https://example.com'
  }]);
  assert(!JSON.stringify(events).includes('fixture@example.invalid'));
  assert.equal(bootstrap('home').events[1][2].page_location,'https://holtholdings.us/');
  assert.equal(bootstrap('other').events[1][2].page_location,'https://holtholdings.us/other/');
  assert.equal(bootstrap('other').events[1][2].page_title,'Holt Holdings');
});

test('disabled/admin analytics and privacy opt-outs never load or configure the tag', () => {
  for(const name of ['disabled','invalid','admin']) {
    assert.equal(bootstraps[name],'');
    assert.deepEqual(bootstrap(name),{scripts:[],events:[]});
  }
  for(const privacy of [{doNotTrack:'1'},{globalPrivacyControl:true}]) assert.deepEqual(bootstrap('links',privacy),{scripts:[],events:[]});
});

test('empty, malformed and non-web referrers are omitted from initial analytics', () => {
  for(const referrer of ['', 'not a URL', 'file:///private', 'about:blank']) {
    assert.equal(bootstrap('links',{},referrer).events[1][2].page_referrer,'');
  }
});
