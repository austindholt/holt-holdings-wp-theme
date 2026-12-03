import test from 'node:test';
import assert from 'node:assert/strict';
import {classifyDestination,auditSummary} from './audit-report.mjs';
test('only recognized anti-bot responses are inconclusive, not ordinary HTTP errors',()=>{
  assert.equal(classifyDestination('https://payhip.com/b/example',{status:403}).reason,'automation-block');
  for(const status of [404,410,500,503]) assert.equal(classifyDestination('https://payhip.com/b/example',{status}).level,'failed');
  assert.equal(classifyDestination('https://example.com/',{status:403}).level,'failed');
  assert.equal(classifyDestination('https://notpayhip.com/',{status:403}).level,'failed');
  assert.equal(classifyDestination('https://example.com/',{status:'timeout/error'}).reason,'network-or-timeout');
  assert.equal(classifyDestination('https://holtholdings.us/',{status:'timeout/error'}).level,'failed');
});
test('retail fallback is inconclusive, business landing and ordinary redirects pass',()=>{
  assert.equal(classifyDestination('https://amzn.to/example',{ok:true,status:200,final:'https://www.amazon.com/'}).reason,'generic-homepage');
  assert.equal(classifyDestination('https://amzn.to/example',{ok:true,status:200,final:'https://business.amazon.com/'}).level,'passed');
  assert.equal(classifyDestination('https://example.com/',{ok:true,status:200,final:'https://example.com/new'}).reason,'redirected');
});
test('summary exposes exact affected destination and separates inconclusive from failures',()=>{
  const summary=auditSummary({passes:['ok'],failures:['real failure'],warnings:['blocked'],destinations:[{url:'https://payhip.com/b/example',status:403,level:'inconclusive',reason:'automation-block'}]});
  assert.match(summary,/1 passed · 1 failed · 1 inconclusive/);
  assert.match(summary,/https:\/\/payhip.com\/b\/example/);
  assert.match(summary,/automation-block/); assert.match(summary,/real failure/);
});
